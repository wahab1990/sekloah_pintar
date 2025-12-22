<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Yayasan;
use App\Services\TripayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\KasTransaksi;

class TagihanPaymentController extends Controller
{
    public function index(Request $request)
    {
        $wali = auth()->guard('ortu')->user();

        $daftarSiswa = Siswa::with('kelas')->where('wali_id', $wali->id)->get();
        if ($daftarSiswa->isEmpty()) {
            return back()->with('error', 'Belum ada data siswa terhubung.');
        }

        // ✅ Ambil siswa aktif
        $siswa = $daftarSiswa->first();
        if ($request->has('siswa_id')) {
            $siswa = $daftarSiswa->where('id', $request->siswa_id)->first() ?? $siswa;
        }

        session(['selected_siswa_id' => $siswa->id]);

        // ✅ Tagihan siswa aktif
        $tagihans = Tagihan::with(['jenisTagihan', 'siswa'])
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal_tagih')
            ->paginate(15);

        // ✅ Riwayat pembayaran siswa aktif
        $riwayat = Pembayaran::with('tagihan.jenisTagihan')
            ->where('user_id', $wali->id)                      // dibayar oleh wali ini
            ->whereHas('tagihan', fn($q) => $q->where('siswa_id', $siswa->id)) // milik siswa aktif
            ->orderByDesc('tanggal_bayar')
            ->take(10)
            ->get();

        return view('ortu.tagihan.index', [
            'siswa' => $siswa,
            'daftarSiswa' => $daftarSiswa,
            'tagihans' => $tagihans,
            'riwayat' => $riwayat, // ✅ kirim ke view
        ]);
    }


    public function show(Tagihan $tagihan)
    {
        $wali = auth()->guard('ortu')->user();

        // Pastikan tagihan ini milik anak dari wali yang login
        abort_unless(Siswa::where('wali_id', $wali->id)->where('id', $tagihan->siswa_id)->exists(), 403);

        // Info progress bayar
        $sisa = max(0, (int) $tagihan->total_tagihan - (int) $tagihan->telah_dibayar);
        $riwayat = Pembayaran::where('tagihan_id', $tagihan->id)
            ->orderBy('tanggal_bayar', 'desc')
            ->get();
        return view('ortu.tagihan.show', compact('tagihan', 'sisa', 'riwayat'));
    }

    public function channels(Tagihan $tagihan)
    {
        $wali = auth()->guard('ortu')->user();
        abort_unless(Siswa::where('wali_id', $wali->id)->where('id', $tagihan->siswa_id)->exists(), 403);

        $yayasan = Yayasan::firstOrFail();
        $tripay  = TripayService::fromYayasan($yayasan);
        $channels = $tripay->getChannels();

        $amount = request('amount', $tagihan->jumlah - $tagihan->dibayar);

        return view('ortu.tagihan.channels', compact('tagihan', 'channels', 'amount'));
    }

    public function pay(Request $request, Tagihan $tagihan)
    {
        $wali = auth()->guard('ortu')->user();
        abort_unless(
            Siswa::where('wali_id', $wali->id)
                ->where('id', $tagihan->siswa_id)->exists(),
            403
        );

        $sisa = max(0, $tagihan->jumlah - $tagihan->dibayar);

        // kalau belum pilih channel → arahkan ke halaman pilih channel
        if (!$request->has('channel')) {
            $request->validate([
                'amount' => 'required|integer|min:1000|max:' . $sisa,
            ]);

            return redirect()->route('ortu.tagihan.channels', [
                'tagihan' => $tagihan->id,
                'amount'  => $request->amount,
            ]);
        }

        $request->validate([
            'channel'     => 'required|string|max:20',
            'amount'      => 'required|integer|min:1000|max:' . $sisa,
            'customer_hp' => 'nullable|string|max:20',
        ], [
            'amount.max' => 'Nominal pembayaran tidak boleh lebih dari sisa tagihan.',
        ]);

        $amount       = (int) $request->amount;
        $tanggalBayar = now(); // ✅ dipakai untuk pembayaran & kas

        /**
         * =========================================================
         * 🟣 PEMBAYARAN MENGGUNAKAN SALDO SISWA
         * =========================================================
         */
        if ($request->channel === 'saldo') {

            $siswa = $tagihan->siswa;

            if ($amount > $siswa->saldo_tabungan) {
                return back()->with('error', 'Saldo siswa tidak cukup.');
            }

            DB::beginTransaction();

            try {
                // 1) Kurangi saldo siswa
                $siswa->decrement('saldo_tabungan', $amount);

                // 2) Tambah ke pembayaran tagihan
                $tagihan->increment('dibayar', $amount);

                // 3) Update status tagihan
                $tagihan->update([
                    'status' => $tagihan->dibayar >= $tagihan->jumlah ? 'lunas' : 'menunggu',
                ]);

                // 4) Simpan record pembayaran
                $pembayaran = Pembayaran::create([
                    'tagihan_id'    => $tagihan->id,
                    'user_id'       => $wali->id,
                    'tanggal_bayar' => $tanggalBayar,
                    'metode'        => 'saldo',
                    'channel'       => 'saldo',
                    'jumlah'        => $amount,
                    'fee'           => 0,
                    'total_bayar'   => $amount,
                    'status'        => 'berhasil',
                ]);

                // 5) Cek & simpan ke kas_transaksi (ANTI DOUBLE)
                $kasExists = KasTransaksi::where('sumber', 'PembayaranSaldo')
                    ->where('referensi_id', $pembayaran->id)
                    ->exists();

                if (! $kasExists) {
                    $lembaga = $tagihan->siswa->lembaga;
                    $yayasan = $lembaga->yayasan;

                    KasTransaksi::create([
                        'yayasan_id'   => $yayasan->id ?? 1,
                        'lembaga_id'   => $lembaga->id,
                        'tanggal'      => $tanggalBayar, // datetime
                        'tipe'         => 'masuk',
                        'kategori'     => 'Pembayaran Tagihan',
                        'sumber'       => 'PembayaranSaldo', // penanda dari saldo
                        'referensi_id' => $pembayaran->id,
                        'deskripsi'    => "Pembayaran {$tagihan->jenis} oleh {$siswa->nama} (saldo siswa)",
                        'nominal'      => $amount,
                        'metode'       => 'saldo',
                        'status'       => 'disetujui',
                        'dibuat_oleh'  => $wali->id,
                        'disetujui_oleh' => null,
                        'bukti'        => null,
                    ]);
                }

                // 6) Kirim WA
                \App\Services\WhatsappService::sendPaymentMessage(
                    $tagihan->siswa,
                    $tagihan->jenisTagihan->nama_jenis ?? $tagihan->jenis,
                    $amount,
                    'berhasil'
                );

                DB::commit();

                return redirect()->route('ortu.tagihan.show', $tagihan->id)
                    ->with('success', '✅ Pembayaran menggunakan saldo berhasil.');

            } catch (\Throwable $e) {
                DB::rollBack();
                \Log::error('Error pembayaran saldo / kas_transaksi: ' . $e->getMessage());

                return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran saldo.');
            }
        }

        /**
         * =========================================================
         * 🟡 PEMBAYARAN MANUAL (UPLOAD BUKTI TRANSFER)
         * =========================================================
         * → Tidak langsung ke kas, menunggu verifikasi admin
         */
        if ($request->channel === 'manual') {
            return redirect()->route('ortu.tagihan.manual', [
                'tagihan' => $tagihan->id,
                'amount'  => $amount,
            ]);
        }

        /**
         * =========================================================
         * 🔴 PEMBAYARAN VIA TRIPAY
         * =========================================================
         * → Kas akan ditambah saat callback Tripay (status berhasil)
         */
        $service  = new TripayService();
        $channels = $service->getChannels();
        $selected = collect($channels)->firstWhere('code', $request->channel);

        $fee = 0;
        if ($selected && isset($selected['fee_customer'])) {
            $feeFlat    = (int) ($selected['fee_customer']['flat'] ?? 0);
            $feePercent = (float) ($selected['fee_customer']['percent'] ?? 0);
            $fee        = $feeFlat + ceil($amount * $feePercent / 100);
        }

        $totalBayar = $amount + $fee;

        $result = $service->createBillPayment($tagihan, $wali, $request->channel, $amount, $fee);

        if (! $result['success']) {
            return back()->with('error', 'Tripay Error: ' . ($result['message'] ?? 'Tidak diketahui'));
        }

        $paymentUrl  = $result['data']['checkout_url'] ?? null;
        $merchantRef = $result['merchant_ref'];

        Pembayaran::create([
            'tagihan_id'    => $tagihan->id,
            'user_id'       => $wali->id,
            'tanggal_bayar' => $tanggalBayar,
            'metode'        => 'tripay',
            'channel'       => $request->channel,
            'jumlah'        => $amount,
            'fee'           => $fee,
            'total_bayar'   => $totalBayar,
            'bukti'         => $merchantRef,
            'payment_url'   => $paymentUrl,
            'status'        => 'pending',
        ]);

        \App\Services\WhatsappService::sendPaymentMessage(
            $tagihan->siswa,
            $tagihan->jenisTagihan->nama_jenis ?? $tagihan->jenis,
            $totalBayar,
            'pending',
            $paymentUrl
        );

        return redirect()->away($paymentUrl);
    }
    
    public function manual(Request $request, Tagihan $tagihan)
    {
        $yayasan = Yayasan::first();
        $amount = (int) ($request->amount ?? max(0, $tagihan->jumlah - $tagihan->dibayar));

        return view('ortu.tagihan.transfer', compact('tagihan', 'amount', 'yayasan'));
    }

    public function manualStore(Request $request, Tagihan $tagihan)
    {
        $wali = auth('ortu')->user();

        // Nominal disertakan di form (hidden input)
        $request->validate([
            'amount' => 'required|integer|min:1000',
            'bukti'  => 'required|image|max:2048',
        ]);

        $path = $request->file('bukti')->store('bukti-transfer', 'public');

        Pembayaran::create([
            'tagihan_id'    => $tagihan->id,
            'user_id'       => $wali->id,
            'tanggal_bayar' => now(),
            'metode'        => 'transfer',
            'channel'       => 'manual',
            'jumlah'        => $request->amount,
            'fee'           => 0,
            'total_bayar'   => $request->amount,
            'bukti'         => $path,
            'status'        => 'pending', // ✅ tunggu admin
        ]);

        return redirect()->route('ortu.tagihan.show', $tagihan->id)
            ->with('success', '✅ Bukti transfer berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function transferSubmit(Request $request, Tagihan $tagihan)
    {
        $wali = auth('ortu')->user();

        $request->validate([
            'amount' => 'required|integer|min:1000|max:' . ($tagihan->jumlah - $tagihan->dibayar),
            'bukti'  => 'required|image|max:2048',
        ], [
            'amount.max' => 'Nominal tidak boleh lebih dari sisa tagihan.',
        ]);

        $path = $request->file('bukti')->store('bukti-transfer', 'public');

        Pembayaran::create([
            'tagihan_id'    => $tagihan->id,
            'user_id'       => $wali->id,
            'tanggal_bayar' => now(),
            'metode'        => 'transfer',
            'channel'       => 'manual',
            'jumlah'        => $request->amount,
            'fee'           => 0,
            'total_bayar'   => $request->amount,
            'bukti'         => $path,
            'status'        => 'pending', // ✅ Tunggu diverifikasi admin
        ]);

        return redirect()->route('ortu.tagihan.show', $tagihan->id)
            ->with('success', '✅ Bukti transfer berhasil dikirim. Menunggu verifikasi admin.');
    }


    public function history()
    {
        $wali = auth('ortu')->user();
        $siswaIds = $wali->siswas->pluck('id');

        $payments = Pembayaran::with(['tagihan.siswa'])
            ->whereIn('tagihan_id', Tagihan::whereIn('siswa_id', $siswaIds)->pluck('id'))
            ->latest()
            ->paginate(10);

        return view('ortu.tagihan.history', compact('payments'));
    }

    public function transferForm(Tagihan $tagihan)
    {
        $wali = auth('ortu')->user();
        abort_unless($tagihan->siswa->wali_id == $wali->id, 403);

        return view('ortu.tagihan.transfer', compact('tagihan'));
    }

    
    public function cetakKwitansi(Pembayaran $pembayaran)
    {
        $wali = auth()->guard('ortu')->user();

        // ✅ Pastikan pembayaran ini milik wali yang sedang login
        abort_unless($pembayaran->user_id == $wali->id, 403);

        $siswa  = $pembayaran->tagihan->siswa;
        $tagihan = $pembayaran->tagihan;
        $yayasan = \App\Models\Yayasan::first();

        $pdf = Pdf::loadView('ortu.tagihan.kwitansi', compact('pembayaran', 'siswa', 'tagihan', 'yayasan'))
            ->setPaper('A5', 'portrait');

        return $pdf->stream('Kwitansi-Tagihan-' . $pembayaran->id . '.pdf');
    }

    public function return(Request $request, $payment)
    {
        // Halaman sukses/menunggu setelah redirect dari Tripay
        // Status final tetap menunggu callback agar akurat
        return view('ortu.tagihan.return');
    }
}
