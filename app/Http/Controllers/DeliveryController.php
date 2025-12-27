<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\ProdukBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeliveryController extends Controller
{
    public function download(Request $request, Invoice $invoice, ProdukBerkas $berkas)
    {
        // Minimal validasi: invoice harus lunas
        abort_if($invoice->status !== 'lunas', 403, 'Invoice belum lunas.');

        // berkas harus aktif
        abort_if(! $berkas->aktif, 404);

        // File harus ada
        abort_if(! Storage::disk('public')->exists($berkas->path), 404);

        return Storage::disk('public')->download($berkas->path);
    }
}
