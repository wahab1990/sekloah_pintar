<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\TiketBalasan;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    /**
     * List tiket pelanggan
     */
    public function index()
    {
        $pelangganId = session('pelanggan_id');

        $tikets = Tiket::where('pelanggan_id', $pelangganId)
            ->latest()
            ->get();

        return view('member.support.index', compact('tikets'));
    }

    /**
     * Form buat tiket
     */
    public function create()
    {
        return view('member.support.create');
    }

    /**
     * Simpan tiket baru
     */
    public function store(Request $request)
    {
        $pelangganId = session('pelanggan_id');

        $request->validate([
            'subjek'     => 'required|string|max:255',
            'deskripsi'  => 'required|string',
            'prioritas'  => 'required|in:rendah,normal,tinggi,urgent',
        ]);

        $tiket = Tiket::create([
            'kode'         => $this->generateKodeTiket(),
            'pelanggan_id' => $pelangganId,
            'subjek'       => $request->subjek,
            'deskripsi'    => $request->deskripsi,
            'prioritas'    => $request->prioritas,
            'status'       => 'open',
        ]);

        // balasan pertama
        TiketBalasan::create([
            'tiket_id' => $tiket->id,
            'pengirim' => 'pelanggan',
            'pesan'    => $request->deskripsi,
        ]);

        return redirect()
            ->route('member.support.show', $tiket->id)
            ->with('success', 'Tiket berhasil dibuat');
    }

    /**
     * Detail tiket
     */
    public function show(Tiket $tiket)
    {
        $pelangganId = session('pelanggan_id');

        abort_if($tiket->pelanggan_id !== $pelangganId, 403);

        $tiket->load(['balasan' => function ($q) {
            $q->orderBy('created_at');
        }]);

        return view('member.support.show', compact('tiket'));
    }

    /**
     * Kirim balasan
     */
    public function reply(Request $request, Tiket $tiket)
    {
        $pelangganId = session('pelanggan_id');

        abort_if($tiket->pelanggan_id !== $pelangganId, 403);

        if ($tiket->status === 'ditutup') {
            return back()->with('error', 'Tiket sudah ditutup');
        }

        $request->validate([
            'pesan' => 'required|string|min:2',
        ]);

        TiketBalasan::create([
            'tiket_id' => $tiket->id,
            'pengirim' => 'pelanggan',
            'pesan'    => $request->pesan,
        ]);

        if ($tiket->status === 'open') {
            $tiket->update(['status' => 'proses']);
        }

        return back();
    }

    /**
     * Tutup tiket
     */
    public function close(Tiket $tiket)
    {
        $pelangganId = session('pelanggan_id');

        abort_if($tiket->pelanggan_id !== $pelangganId, 403);

        $tiket->update([
            'status' => 'ditutup',
        ]);

        return redirect()
            ->route('member.support.index')
            ->with('success', 'Tiket berhasil ditutup');
    }

    /**
     * Generate kode tiket
     */
    protected function generateKodeTiket(): string
    {
        $date = now()->format('Ymd');

        $last = Tiket::whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();

        $number = $last
            ? str_pad(((int) Str::afterLast($last->kode, '-')) + 1, 4, '0', STR_PAD_LEFT)
            : '0001';

        return "TKT-{$date}-{$number}";
    }
}
