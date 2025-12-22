<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CanteenProductController extends Controller
{
    /**
     * LIST BARANG (FILTER BY CANTEEN_ID)
     */
    public function index()
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $products = Product::with('category')
            ->where('canteen_id', $canteenId)
            ->orderBy('name')
            ->get();

        return view('canteen.barang.index', compact('products'));
    }

    /**
     * FORM TAMBAH BARANG
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        $canteenId = auth('kantin')->user()->canteen_id;

        $last = Product::where('canteen_id', $canteenId)
            ->orderBy('id', 'DESC')
            ->first();

        $nextNumber = $last ? $last->id + 1 : 1;

        $kodePreview = 'BRG-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('canteen.barang.create', compact('categories', 'kodePreview'));
    }

    /**
     * SIMPAN BARANG BARU
     */
    public function store(Request $request)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $request->validate([
            'kode'        => 'required|string|max:50|unique:products,kode',
            'name'        => 'required|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Upload gambar → folder produk (FIX)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produk', 'public');
        }

        Product::create([
            'kode'        => $request->kode,
            'canteen_id'  => $canteenId,
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image'       => $imagePath,
        ]);

        return redirect()->route('kantin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * FORM EDIT BARANG
     */
    public function edit($id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $product = Product::where('canteen_id', $canteenId)->findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('canteen.barang.edit', compact('product', 'categories'));
    }

    /**
     * UPDATE BARANG
     */
    public function update(Request $request, $id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;
        $product   = Product::where('canteen_id', $canteenId)->findOrFail($id);

        $request->validate([
            'kode'        => 'required|string|max:50|unique:products,kode,' . $product->id,
            'name'        => 'required|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Upload foto baru → folder produk (FIX)
        if ($request->hasFile('image')) {

            // Hapus foto lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->image = $request->file('image')->store('produk', 'public');
        }

        $product->update([
            'kode'        => $request->kode,
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return redirect()->route('kantin.barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * HAPUS BARANG
     */
    public function destroy($id)
    {
        $canteenId = auth('kantin')->user()->canteen_id;
        $product   = Product::where('canteen_id', $canteenId)->findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Barang berhasil dihapus!');
    }
}
