<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Siswa;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\WhatsappSetting;
use App\Models\Yayasan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CanteenTransactionController extends Controller
{
    /**
     * Halaman input transaksi kantin (kasir).
     */
    public function index()
    {
        $staff = auth('kantin')->user();
        $canteenId = $staff->canteen_id;

        // Produk berdasarkan kantin
        $products = Product::with('category')
            ->where('canteen_id', $canteenId)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        // Kategori global
        $categories = Category::orderBy('name')->get();

        // Siswa tetap global
        $siswas = Siswa::orderBy('nama')->get();

        return view('canteen.transactions.index', compact(
            'siswas',
            'products',
            'categories',
            'staff'
        ));
    }

    /**
     * Simpan transaksi baru.
     */

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'items'      => 'required|json',
            'pin'        => 'required|digits:6',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        // 🔐 Validasi PIN siswa
        if (!Hash::check($request->pin, $siswa->pin)) {
            return back()->withErrors(['pin' => '❌ PIN salah!'])->withInput();
        }

        // 🧮 Parse keranjang
        $items = json_decode($request->items, true);
        if (empty($items)) {
            return back()->withErrors(['items' => '⚠️ Keranjang tidak boleh kosong!'])->withInput();
        }

        // 💰 Hitung total transaksi
        $total = collect($items)->sum(fn($i) => (int) $i['price'] * (int) $i['qty']);

        // 💵 Cek saldo siswa
        $saldo = (float) $siswa->saldo_tabungan;
        if ($saldo < $total) {
            return back()->withErrors([
                'saldo' => '⚠️ Saldo siswa tidak mencukupi! (Saldo: Rp ' . number_format($saldo, 0, ',', '.') .
                    ', Total: Rp ' . number_format($total, 0, ',', '.') . ')'
            ]);
        }

        // 🧍 Ambil orang tua siswa (1 siswa = 1 orang tua)
        $parent = $siswa->parent;

        // ⚙️ Hitung total transaksi hari ini
        $todayTotal = $siswa->transactions()
            ->whereDate('created_at', now()->toDateString())
            ->sum('total');

        $newTotal = $todayTotal + $total;

        // 🔒 Cek batas harian orang tua (jika diatur)
        if ($parent && $parent->daily_limit && $newTotal > $parent->daily_limit) {
            // 🔔 Kirim WA ke ortu tentang limit tercapai
            if (!empty($parent->telp)) {
                $this->sendWhatsappNotification(
                    $parent->telp,
                    "⚠️ *Batas Transaksi Harian Tercapai*\n\n" .
                        "Anak: *{$siswa->nama}*\n" .
                        "Kelas: *{$siswa->kelas}*\n" .
                        "Batas harian: *Rp " . number_format($parent->daily_limit, 0, ',', '.') . "*\n" .
                        "Total hari ini: *Rp " . number_format($todayTotal, 0, ',', '.') . "*\n\n" .
                        "Transaksi baru tidak dapat diproses hari ini."
                );
            }

            return back()->withErrors([
                'limit' => '❌ Batas transaksi harian anak (' . $siswa->nama . ') telah tercapai. 
            (Limit: Rp ' . number_format($parent->daily_limit, 0, ',', '.') .
                    ', Pengeluaran Hari Ini: Rp ' . number_format($todayTotal, 0, ',', '.') . ')'
            ]);
        }

        try {
            DB::beginTransaction();

            // 🧾 Buat transaksi utama
            $trx = Transaction::create([
                'siswa_id'   => $siswa->id,
                'processed_by' => auth('kantin')->id(),
                'canteen_id'   => auth('kantin')->user()->canteen_id ?? null,
                'total'        => $total,
            ]);

            // 🛍️ Tambahkan item transaksi & kurangi stok
            foreach ($items as $item) {
                $product = Product::findOrFail($item['id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->name} tidak cukup!");
                }

                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $product->id,
                    'quantity'       => $item['qty'],
                    'price'          => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                ]);

                $product->decrement('stock', $item['qty']);
            }

            // 💳 Kurangi saldo siswa
            $siswa->decrement('saldo_tabungan', $total);

            DB::commit();

            // ✅ Kirim notifikasi transaksi berhasil ke orang tua
            $setting = Yayasan::first();

            if ($setting && $setting->pesan_transaksi && $parent && !empty($parent->telp)) {
                $pesan = str_replace(
                    ['{nama_siswa}', '{kelas}', '{total}', '{saldo}'],
                    [
                        $siswa->nama,
                        $siswa->kelas ?? '-',
                        'Rp ' . number_format($total, 0, ',', '.'),
                        'Rp ' . number_format($siswa->fresh()->saldo_tabungan, 0, ',', '.'),
                    ],
                    $setting->pesan_transaksi
                );

                $this->sendWhatsappNotification($parent->telp, $pesan);
            }

            return redirect()->route('kantin.transaksi.nota', $trx->id)
                ->with('success', '✅ Transaksi berhasil! Nota siap dicetak.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Transaksi kantin gagal: " . $e->getMessage());

            return back()->withErrors([
                'transaksi' => '❌ Gagal menyimpan transaksi: ' . $e->getMessage()
            ]);
        }
    }


    /**
     * Fungsi kirim WA (dummy)
     */
    private function sendWhatsappNotification($phone, $message)
    {
        // isi integrasi Fonnte / API lain kamu di sini
        Log::info("WA to {$phone}: {$message}");
    }

    /**
     * Riwayat transaksi.
     * - Kasir: hanya transaksi yang dia proses hari ini.
     * - Manager: bisa lihat semua transaksi (dengan filter).
     */
    public function history(Request $request)
{
    $canteenId = auth('kantin')->user()->canteen_id;

    $start = $request->input('start', now()->startOfMonth()->toDateString());
    $end   = $request->input('end', now()->toDateString());

    $transactions = Transaction::with(['siswa', 'staff', 'canteen'])
        ->where('canteen_id', $canteenId)   // <= FILTER PENTING
        ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

    return view('canteen.transactions.history', [
        'transactions' => $transactions,
        'start' => $start,
        'end' => $end,
    ]);
}


    public function show($id)
    {
        $trx = Transaction::with(['items.product', 'siswa', 'staff'])->findOrFail($id);

        return view('canteen.transactions.show', compact('trx'));
    }
    public function print($id)
    {
        $trx = Transaction::with(['items.product', 'siswa', 'staff'])->findOrFail($id);

        return view('canteen.transactions.print', compact('trx'));
    }

    public function nota($id)
    {
        $trx = \App\Models\Transaction::with(['items.product', 'siswa'])->findOrFail($id);
        $setting = \App\Models\Setting::first();

        return view('canteen.nota', compact('trx', 'setting'));
    }

    /**
     * Laporan transaksi bulanan untuk manager.
     */
    public function report(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $filterCashier = $request->input('cashier_id'); // <= NEW
        $canteenId = auth('kantin')->user()->canteen_id;
        $role = auth('kantin')->user()->jabatan;

        $start = Carbon::parse("$month-01")->startOfMonth();
        $end   = Carbon::parse("$month-01")->endOfMonth();

        $query = Transaction::with(['siswa', 'staff', 'canteen'])
            ->where('canteen_id', $canteenId)
            ->whereBetween('created_at', [$start, $end]);

        // FILTER KASIR JIKA DIISI
        if ($filterCashier) {
            $query->where('processed_by', $filterCashier);
        }

        // AMBIL DATA
        $transactions = $query->orderBy('created_at')->get();
        $total = $transactions->sum('total');

        // LABEL chart
        $chartData = $transactions
            ->groupBy(fn($trx) => $trx->created_at->format('d'))
            ->map(fn($d) => $d->sum('total'));

        // DATA KASIR untuk dropdown
        $cashiers = \App\Models\CanteenStaff::where('canteen_id', $canteenId)->get();

        return view('canteen.transactions.report', compact(
            'transactions',
            'total',
            'chartData',
            'month',
            'cashiers',
            'filterCashier',
            'role'
        ));
    }

    public function pin(Request $request)
    {
        $siswa = Siswa::findOrFail($request->siswa_id);
        $items = json_decode($request->items, true);
        $total = $request->total;

        return view('kantin.transactions.pin', compact('siswa', 'items', 'total'));
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'pin'      => 'required|digits:6',
            'items'    => 'required',
            'total'    => 'required|numeric|min:1',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        // 🧠 LOG AWAL REQUEST
        Log::info('KANTIN: Permintaan konfirmasi transaksi', [
            'siswa_id' => $siswa->id,
            'total'    => $request->total,
            'items'    => $request->items,
            'kasir'    => auth('kantin')->id(),
        ]);

        // 🔐 VALIDASI PIN (menggunakan hash)
        if (!Hash::check($request->pin, $siswa->pin)) {
            Log::warning("KANTIN: PIN salah", ['siswa_id' => $siswa->id]);
            return back()->withErrors(['pin' => '❌ PIN salah, coba lagi.'])->withInput();
        }

        // 💰 CEK SALDO
        if ($siswa->saldo_tabungan < $request->total) {
            Log::warning("KANTIN: Saldo tidak cukup", [
                'siswa_id' => $siswa->id,
                'saldo'    => $siswa->saldo_tabungan,
                'total'    => $request->total
            ]);
            return back()->withErrors(['saldo' => '⚠️ Saldo tidak cukup'])->withInput();
        }

        // ✅ PROSES TRANSAKSI DENGAN TRANSACTION (JIKA ERROR → UNDO)
        try {
            DB::beginTransaction();

            // Kurangi saldo siswa
            $siswa->decrement('saldo_tabungan', $request->total);

            // Buat transaksi utama
            $trx = Transaction::create([
                'siswa_id'     => $siswa->id,
                'processed_by' => auth('kantin')->id(),
                'canteen_id'   => auth('kantin')->user()->canteen_id,
                'total'        => $request->total,
            ]);

            // Simpan item transaksi
            foreach (json_decode($request->items, true) as $item) {

                // Cek stok sebelum dipotong
                $product = Product::find($item['id']);
                if (!$product || $product->stock < $item['qty']) {
                    DB::rollBack();
                    Log::error("KANTIN: Stok habis!", [
                        'product_id' => $item['id'],
                        'stok_sisa'  => $product->stock ?? 0,
                        'diminta'    => $item['qty']
                    ]);
                    return back()->with('error', '❗ Stok tidak cukup untuk produk: ' . ($product->name ?? 'Unknown'));
                }

                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $item['id'],
                    'quantity'       => $item['qty'],
                    'price'          => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                ]);

                // Kurangi stok
                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            Log::info("KANTIN: Transaksi sukses", ['trx_id' => $trx->id]);

            return redirect()->route('kantin.transaksi.nota', $trx->id)
                ->with('success', '✅ Transaksi berhasil! Nota siap dicetak.');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error("KANTIN: ERROR TRANSAKSI", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat memproses transaksi. Coba lagi.');
        }
    }


    public function getStudent($nis)
    {
        $siswa = Siswa::with('kelas')->where('nis', $nis)->first();

        if (!$siswa) {
            return response()->json(['success' => false]);
        }

        $todayTotal = $siswa->transactions()
            ->whereDate('created_at', now()->toDateString())
            ->sum('total');

        $dailyLimit = $siswa->parent->daily_limit ?? 0;

        return response()->json([
            'success'      => true,
            'id'           => $siswa->id,
            'nama'         => $siswa->nama,
            'kelas'        => $siswa->kelas->nama_kelas ?? '-',
            'balance'      => $siswa->saldo_tabungan,
            'foto'         => $siswa->foto,
            'daily_limit'  => $dailyLimit,
            'today_total'  => $todayTotal,
        ]);
    }
}
