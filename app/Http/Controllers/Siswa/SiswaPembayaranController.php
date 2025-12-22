<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\{Tagihan, Pembayaran, Yayasan};
use Illuminate\Support\Facades\Log;

class SiswaPembayaranController extends Controller
{
    /**
     * 🔹 Tampilkan halaman pembayaran
     */
    public function show($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $yayasan = Yayasan::first();

        return view('siswa.pembayaran', compact('tagihan', 'yayasan'));
    }

    /**
     * 🔹 Proses pembayaran
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1000',
            'metode' => 'required|in:transfer,all',
            'bukti_transfer' => 'nullable|image|max:2048',
        ]);

        $siswa   = auth('siswa')->user();
        $tagihan = Tagihan::findOrFail($id);
        $yayasan = Yayasan::first();
        $jumlah  = (int)$request->jumlah;

        $sisaTagihan = max(0, $tagihan->jumlah - $tagihan->dibayar);
        $jumlah = (float) $request->jumlah;

        // 🚫 Validasi nominal
        if ($jumlah <= 0) {
            return back()->with('error', 'Nominal pembayaran tidak boleh nol.');
        }

        if ($jumlah > $sisaTagihan) {
            return back()->with(
                'error',
                'Nominal pembayaran tidak boleh melebihi sisa tagihan sebesar Rp ' .
                    number_format($sisaTagihan, 0, ',', '.')
            );
        }

        // ===================== TRANSFER MANUAL =====================
        if ($request->metode === 'transfer') {

            if (!$request->hasFile('bukti_transfer')) {
                return back()->with('error', 'Upload bukti transfer wajib untuk metode transfer manual.');
            }

            $path = $request->file('bukti_transfer')->store('bukti-transfer', 'public');

            Pembayaran::create([
                'tagihan_id'    => $tagihan->id,
                'user_id'       => $siswa->id,
                'tanggal_bayar' => now(),
                'metode'        => 'transfer',
                'jumlah'        => $jumlah,
                'bukti'         => $path,
                'status'        => 'pending',
            ]);

            $tagihan->update(['status' => 'menunggu']);

            return back()->with('success', 'Pembayaran berhasil diunggah dan menunggu verifikasi admin.');
        }

        // ===================== ALL CHANNEL DUITKU =====================
        if ($request->metode === 'all') {

            $request->validate([
                'channel'     => 'required|string|max:10',
                'fee'         => 'required|numeric|min:0',
                'total_bayar' => 'required|numeric|min:1',
            ], [
                'channel.required' => 'Silakan pilih metode pembayaran.',
            ]);

            $channel     = $request->channel;
            $fee         = (int) $request->fee;
            $totalBayar  = (int) $request->total_bayar; // ✅ pakai total setelah fee
            $amountInput = (int) $jumlah; // nominal asli user

            $merchantCode    = $yayasan->duitku_merchant_code;
            $apiKey          = $yayasan->duitku_api_key;
            $isSandbox       = $yayasan->duitku_sandbox;
            $merchantOrderId = 'TG-' . $tagihan->id . '-' . strtoupper(Str::random(6));

            // ✅ SIGNATURE BENAR: merchantCode + merchantOrderId + paymentAmount + apiKey
            $signature = md5($merchantCode . $merchantOrderId . $totalBayar . $apiKey);

            $payload = [
                "merchantCode"     => $merchantCode,
                "paymentAmount"    => $totalBayar,   // ✅ pakai total bayar (bukan jumlah asli)
                "paymentMethod"    => $channel,
                "merchantOrderId"  => $merchantOrderId,
                "productDetails"   => $tagihan->jenis,
                "customerVaName"   => $siswa->nama,
                "email"            => $siswa->email ?: "siswa-{$siswa->id}@sekolah.com",
                "phoneNumber"      => $this->normalizePhone($siswa->no_hp),
                "callbackUrl"      => route('duitku.callback'),
                "returnUrl"        => route('siswa.pembayaran.show', $tagihan->id),
                "signature"        => $signature,
                "expiryPeriod"     => 60
            ];

            try {
                $apiUrl = $isSandbox
                    ? "https://sandbox.duitku.com/webapi/api/merchant/v2/inquiry"
                    : "https://passport.duitku.com/webapi/api/merchant/v2/inquiry";

                $response = Http::withHeaders(['Content-Type' => 'application/json'])
                    ->post($apiUrl, $payload);

                $data = $response->json();
                Log::info('DUITKU RESPONSE:', $data);

                if (empty($data['paymentUrl'])) {
                    return back()->with('error', $data['StatusMessage'] ?? 'Gagal memulai pembayaran.');
                }

                Pembayaran::create([
                    'tagihan_id'     => $tagihan->id,
                    'user_id'        => $siswa->id,
                    'tanggal_bayar'  => now(),
                    'metode'         => 'duitku',
                    'jumlah'         => $amountInput,   // nominal asli
                    'fee'            => $fee,           // ✅ simpan biaya layanan
                    'total_bayar'    => $totalBayar,    // ✅ simpan total yang dibayar
                    'bukti'          => $data['paymentUrl'],
                    'status'         => 'pending',
                    'kode_transaksi' => $merchantOrderId,
                    'channel'        => $channel,
                ]);

                $tagihan->update(['status' => 'menunggu']);

                return redirect()->away($data['paymentUrl']);
            } catch (\Throwable $e) {
                Log::error('DUITKU ALL CHANNEL ERROR: ' . $e->getMessage());
                return back()->with('error', 'Terjadi kesalahan saat memulai pembayaran.');
            }
        }
    }

    private function normalizePhone($no)
    {
        if (!$no) return '62';
        $no = preg_replace('/[^0-9]/', '', $no);
        if (substr($no, 0, 1) === '0') return '62' . substr($no, 1);
        if (substr($no, 0, 2) === '62') return $no;
        return '62' . $no;
    }

    public function getDuitkuChannels(Request $request)
    {
        $amount = (int) ($request->amount ?? 10000);
        if ($amount < 1000) $amount = 1000;

        $yayasan = \App\Models\Yayasan::first();

        $merchantCode = $yayasan->duitku_merchant_code;
        $apiKey       = $yayasan->duitku_api_key;
        $datetime     = now()->format('Y-m-d H:i:s');
        $signature    = hash('sha256', $merchantCode . $amount . $datetime . $apiKey);

        $payload = [
            "merchantcode" => $merchantCode,
            "amount"       => (string) $amount,
            "datetime"     => $datetime,
            "signature"    => $signature,
        ];

        $url = $yayasan->duitku_sandbox
            ? "https://sandbox.duitku.com/webapi/api/merchant/paymentmethod/getpaymentmethod"
            : "https://passport.duitku.com/webapi/api/merchant/paymentmethod/getpaymentmethod";

        $response = Http::asJson()->post($url, $payload)->json();

        // ✅ Ambil daftar channel lokal aktif
        $local = \App\Models\PaymentChannel::where('aktif', 1)
            ->get()
            ->keyBy('code'); // index berdasar code agar mudah dicocokkan

        $channels = collect($response['paymentFee'] ?? [])
            ->map(function ($ch) use ($local) {

                $loc = $local[$ch['paymentMethod']] ?? null;

                return [
                    'paymentMethod' => $ch['paymentMethod'],
                    'paymentName'   => $loc->name ?? $ch['paymentName'],
                    'paymentImage'  => $loc?->image ? asset('storage/' . $loc->image) : $ch['paymentImage'],
                    'feeType'       => $loc->fee_type ?? 'fixed',
                    'totalFee'      => $loc->fee_value ?? 0,
                ];
            })
            ->values(); // reset index

        return response()->json(['paymentFee' => $channels]);
    }

    /**
     * 🔹 Fallback jika API bermasalah → tampilkan data lokal agar siswa tetap bisa memilih channel
     */
    private function fallbackChannels()
    {
        $channels = \App\Models\PaymentChannel::where('aktif', 1)->get()->map(function ($item) {
            return [
                'paymentMethod' => $item->code,
                'local_name'    => $item->name,
                'local_image'   => $item->image ? asset('storage/' . $item->image) : null,
                'local_fee'     => $item->fee_type === 'percent'
                    ? $item->fee_value . '%'
                    : 'Rp ' . number_format($item->fee_value, 0, ',', '.'),
                'fee_display'   => $item->fee_type === 'percent'
                    ? $item->fee_value . '%'
                    : 'Rp ' . number_format($item->fee_value, 0, ',', '.'),
            ];
        });

        return response()->json([
            'paymentFee' => $channels
        ]);
    }


    public function showDuitku($id)
    {
        $tagihan = Tagihan::findOrFail($id);

        $pembayaran = Pembayaran::where('tagihan_id', $id)
            ->where('metode', 'all')
            ->latest()
            ->first();

        if (! $pembayaran || empty($pembayaran->bukti)) {
            return redirect()->route('siswa.pembayaran.show', $id)
                ->with('error', 'Belum ada transaksi pembayaran DUITKU.');
        }

        return view('siswa.duitku', [
            'tagihan' => $tagihan,
            'pembayaran' => $pembayaran,
            'link' => $pembayaran->bukti,
            'expired' => now()->addMinutes(60)->timestamp,
        ]);
    }

    /**
     * 🔹 Halaman QRIS
     */
    public function showQris($id)
    {
        $tagihan = Tagihan::findOrFail($id);

        $pembayaran = Pembayaran::where('tagihan_id', $id)
            ->where('metode', 'qris')
            ->latest()
            ->first();

        if (!$pembayaran) {
            return redirect()->route('siswa.pembayaran.show', $id)
                ->with('error', 'Belum ada transaksi QRIS.');
        }

        return view('siswa.qris', [
            'tagihan' => $tagihan,
            'qris_url' => $pembayaran->bukti,
            'status' => $pembayaran->status,
        ]);
    }

    // public function cekStatusQris($id)
    // {
    //     $setting = Setting::first();
    //     $pembayaran = Pembayaran::where('tagihan_id', $id)
    //         ->where('metode', 'qris')
    //         ->latest()
    //         ->first();

    //     if (! $pembayaran) {
    //         return response()->json(['status' => 'NOT_FOUND', 'message' => 'Belum ada transaksi QRIS.']);
    //     }

    //     $merchantCode = $setting->duitku_merchant_code;
    //     $apiKey       = $setting->duitku_api_key;
    //     $merchantOrderId = $pembayaran->kode_transaksi;

    //     $signature = md5($merchantCode . $merchantOrderId . $apiKey);

    //     $url = $setting->duitku_sandbox
    //         ? "https://sandbox.duitku.com/webapi/api/merchant/transactionStatus"
    //         : "https://passport.duitku.com/webapi/api/merchant/transactionStatus";

    //     $response = Http::asJson()->post($url, [
    //         "merchantCode"     => $merchantCode,
    //         "merchantOrderId"  => $merchantOrderId,
    //         "signature"        => $signature,
    //     ]);

    //     $data = $response->json();
    //     $status = strtoupper($data['statusCode'] ?? 'UNKNOWN');

    //     $message = match ($status) {
    //         '00' => '✅ Pembayaran berhasil.',
    //         '01' => '⏳ Menunggu pembayaran.',
    //         '02' => '⛔ Pembayaran dibatalkan atau expired.',
    //         default => '❓ Status tidak diketahui.',
    //     };

    //     return response()->json([
    //         'status' => $status,
    //         'message' => $message,
    //     ]);
    // }

    // public function downloadQris($id)
    // {
    //     $pembayaran = Pembayaran::where('tagihan_id', $id)
    //         ->where('metode', 'qris')
    //         ->latest()
    //         ->first();

    //     if (! $pembayaran) {
    //         return back()->with('error', 'QRIS tidak ditemukan.');
    //     }

    //     try {
    //         $imageContent = file_get_contents($pembayaran->bukti);
    //         return response($imageContent)
    //             ->header('Content-Type', 'image/png')
    //             ->header('Content-Disposition', 'attachment; filename="QRIS-' . $id . '.png"');
    //     } catch (\Throwable $e) {
    //         return back()->with('error', 'Gagal mengunduh QRIS.');
    //     }
    // }


    // ============================================================
    // 🔹 Kirim Notifikasi Fonnte
    // ============================================================
    private function kirimNotifikasiFonnte($siswa, $setting, $pesan)
    {
        if (!$setting->fonnte_aktif || empty($setting->fonnte_token)) return;

        try {
            $phone = $this->formatNomor($siswa->orangtua_phone);
            if (!$phone) return;

            Http::withHeaders([
                'Authorization' => $setting->fonnte_token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target'  => $phone,
                'message' => $pesan,
            ]);

            Log::info("✅ Fonnte terkirim ke {$phone} : {$pesan}");
        } catch (\Throwable $e) {
            Log::error("Fonnte Error: " . $e->getMessage());
        }
    }

    // ============================================================
    // 🔹 Format Nomor Telepon ke 62
    // ============================================================
    private function formatNomor($nomor)
    {
        if (!$nomor) return null;
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return $nomor;
    }
}
