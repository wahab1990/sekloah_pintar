<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Deposit;
use App\Models\Yayasan;
use App\Models\WaliSantri;
use App\Services\TripayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TopupController extends Controller
{
    public function index()
    {
        $wali = auth()->guard('ortu')->user();

        if (!$wali) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $yayasan = Yayasan::first();

        // ✅ Ambil semua siswa milik wali ini
        $daftarSiswa = Siswa::with('kelas')
            ->where('wali_id', $wali->id)
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return back()->with('error', 'Belum ada siswa yang terhubung.');
        }

        // ✅ Tentukan siswa yang aktif (dari URL atau default anak pertama)
        $siswa = Siswa::with('kelas')->find(request('siswa_id'))
            ?? $daftarSiswa->first();

        session(['siswa_id' => $siswa->id]);

        $tripay = new \App\Services\TripayService();
        $channels = $tripay->getChannels();

        return view('ortu.topup.index', compact('yayasan', 'wali', 'siswa', 'daftarSiswa', 'channels'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'amount'  => 'required|numeric|min:1000',
            'method'  => 'required|in:manual,tripay',
            'channel' => 'required_if:method,tripay',
            'proof'   => 'nullable|image|max:2048',
        ]);

        $wali = auth()->guard('ortu')->user();
        $siswa = Siswa::find(session('siswa_id'));

        if (!$siswa) {
            return redirect()->route('ortu.dashboard')->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $deposit = Deposit::create([
            'siswa_id'     => $siswa->id,
            'deposited_by' => $wali->id,
            'amount'       => $request->amount,
            'method'       => $request->method,
            'status'       => 'pending',
            'keterangan'   => $request->keterangan,
        ]);

        if ($request->method === 'manual') {
            if ($request->hasFile('proof')) {
                $deposit->proof = $request->file('proof')->store('deposit', 'public');
                $deposit->save();
            }

            return redirect()->route('ortu.topup.history')
                ->with('success', 'Menunggu konfirmasi admin.');
        }

        return $this->payTripay($request, $deposit);
    }

    public function getTripayChannels(Request $request)
    {
        $yayasan = Yayasan::first();
        $sandbox = $yayasan->tripay_sandbox ? 'api-sandbox' : 'api';
        $apiKey = $yayasan->tripay_api_key;

        $amount = max(1000, (int) ($request->amount ?? 10000));

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey
        ])->get("https://tripay.co.id/{$sandbox}/merchant/payment-channel", [
            'amount' => $amount
        ]);

        \Log::info("TRIPAY CHANNEL RAW RESPONSE", [
            'status' => $response->status(),
            'body'   => $response->body()
        ]);

        if (!$response->successful()) {
            return response()->json(['paymentChannels' => []]);
        }

        $channels = $response->json()['data'] ?? [];

        $formatted = collect($channels)
            ->where('active', true)
            ->map(function ($ch) {
                $flat  = $ch['fee_customer']['flat'] ?? 0;
                $percent = $ch['fee_customer']['percent'] ?? 0;

                return [
                    'paymentMethod' => $ch['code'],
                    'paymentName'   => $ch['name'],
                    'paymentImage'  => $ch['icon_url'],
                    'group'         => $ch['group'],
                    'flat_fee'      => $flat,
                    'percent_fee'   => $percent,
                ];
            })
            ->values();


        return response()->json(['paymentChannels' => $formatted]);
    }

    public function payTripay(Request $request, Deposit $deposit)
    {
        $request->validate([
            'channel' => 'required'
        ]);

        $wali  = auth()->guard('ortu')->user();
        $siswa = $deposit->siswa;

        $tripay = new TripayService();
        $response = $tripay->createTransaction($deposit, $siswa, $wali, $request->channel);

        if (!$response || !isset($response['data']['checkout_url'])) {
            return back()->with('error', 'Gagal membuat transaksi. Periksa pengaturan Tripay.');
        }

        // ✅ Simpan reference & URL pembayaran
        $deposit->update([
            'reference'   => $response['data']['reference'],
            'payment_url' => $response['data']['checkout_url'],
            'channel'     => $request->channel,
            'status'      => 'pending',
        ]);

        return redirect($response['data']['checkout_url']);
    }

    public function return(Deposit $deposit)
    {
        return redirect()->route('ortu.topup.history')
            ->with('info', 'Status pembayaran sedang dicek...');
    }

    public function history()
    {
        $wali = auth()->guard('ortu')->user();

        if (!$wali) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $yayasan = Yayasan::first();

        // ✅ Ambil semua siswa milik wali ini
        $daftarSiswa = Siswa::with('kelas')
            ->where('wali_id', $wali->id)
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return back()->with('error', 'Belum ada siswa yang terhubung.');
        }

        // ✅ Tentukan siswa yang aktif (dari URL atau default anak pertama)
        $siswa = Siswa::with('kelas')->find(request('siswa_id'))
            ?? $daftarSiswa->first();


        $siswa = Siswa::find(session('siswa_id'));

        if (!$siswa) {
            return redirect()->route('ortu.dashboard')->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $deposits = Deposit::where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('ortu.topup.history', compact('yayasan', 'siswa', 'deposits'));
    }
}
