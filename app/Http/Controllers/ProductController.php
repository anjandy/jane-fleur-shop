<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // ==========================================
    // SISI PEMBELI (CUSTOMER SIDE)
    // ==========================================

    // Menampilkan Halaman Produk (Katalog Bunga)
    public function index()
    {
        $products = Product::all();
        return view('produk', compact('products'));
    }

    // Menampilkan Halaman Detail Produk berdasarkan ID
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('detail', compact('product'));
    }


    // ==========================================
    // SISI ADMIN (ADMIN SIDE)
    // ==========================================

    // Menampilkan Halaman Kelola Produk Admin
    public function adminIndex()
    {
        $products = Product::all();
        return view('admin.products', compact('products')); // Sesuaikan dengan nama file blade admin kamu
    }

    // Menyimpan Produk Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = new Product();
        $product->nama_produk = $request->nama_produk;
        $product->harga = $request->harga;
        $product->stok = $request->stok;
        $product->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $product->gambar = $filename;
        }

        $product->save();

        return redirect()->back()->with('success', 'Bunga baru berhasil ditambahkan ke katalog!');
    }

    // Mengubah / Update Data Produk (Ini Solusi Halaman Kosong Kamu!)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable agar gambar tidak wajib diisi ulang
        ]);

        $product = Product::findOrFail($id);
        $product->nama_produk = $request->nama_produk;
        $product->harga = $request->harga;
        $product->stok = $request->stok;
        $product->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari folder public/images jika ada ganti baru
            $oldImagePath = public_path('images/' . $product->gambar);
            if (File::exists($oldImagePath) && !empty($product->gambar)) {
                File::delete($oldImagePath);
            }

            // Upload gambar baru
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $product->gambar = $filename;
        }

        $product->save();

        // Mengembalikan halaman ke tempat semula dengan pesan sukses (Mencegah halaman putih kosong)
        return redirect()->back()->with('success', 'Katalog bunga berhasil diperbarui!');
    }

    // Menghapus Produk dari Katalog
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Hapus file gambar dari penyimpanan
        $imagePath = public_path('images/' . $product->gambar);
        if (File::exists($imagePath) && !empty($product->gambar)) {
            File::delete($imagePath);
        }

        $product->delete();

        return redirect()->back()->with('success', 'Bunga berhasil dihapus dari katalog!');
    }
}