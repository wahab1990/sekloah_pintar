<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProductController extends Controller
{
    public function index()
{
    $products = Produk::aktif()
        ->with(['paket' => fn ($q) => $q->aktif()])
        ->get();

    return view('member.products.index', compact('products'));
}


    public function show($id)
    {
        $produk = Produk::aktif()
            ->with(['paket' => fn($q) => $q->aktif()])
            ->findOrFail($id);

        return view('member.products.show', compact('produk'));
    }
}
