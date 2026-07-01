<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    // ==========================================
    // 1. DASHBOARD UTAMA ADMIN (DENGAN LIST INTEGRASI)
    // ==========================================
    public function dashboard()
    {
        $totalProduk = DB::table('products')->count();
        $totalPesanan = DB::table('orders')->count();
        $totalPendapatan = DB::table('orders')->where('status', 'Selesai')->sum('total_pembayaran');
        $totalPelanggan = DB::table('users')->where('role', 'customer')->count();

        $pesananTerbaru = DB::table('orders')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        return view('admin.dashboard', compact('totalProduk', 'totalPesanan', 'totalPendapatan', 'totalPelanggan', 'pesananTerbaru'));
    }

    // ==========================================
    // 2. HALAMAN DAFTAR SEMUA ORDERAN MASUK
    // ==========================================
    public function orders()
    {
        $orders = DB::table('orders')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.orders', compact('orders'));
    }

    // ==========================================
    // 3. FUNGSI UPDATE STATUS PESANAN
    // ==========================================
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $updated = DB::table('orders')
                    ->where('id', $id)
                    ->update([
                        'status' => $request->status,
                        'updated_at' => now()
                    ]);

        if ($updated) {
            return redirect()->back()->with('success', 'Status pesanan #' . $id . ' berhasil diperbarui ke: ' . $request->status);
        }

        return redirect()->back()->with('error', 'Gagal memperbarui status pesanan.');
    }

    // ==========================================
    // 4. CRUD PRODUCTS (LOGIKA SUDAH DIISI LENGKAP)
    // ==========================================
    public function products()
    {
        $products = DB::table('products')->orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $filename = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
        }

        DB::table('products')->insert([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $filename,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Bunga baru berhasil ditambahkan ke katalog!');
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Ambil data produk lama untuk cek gambar
        $product = DB::table('products')->where('id', $id)->first();
        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $filename = $product->gambar; // Default pakai gambar lama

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
        }

        DB::table('products')->where('id', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $filename,
            'updated_at' => now(),
        ]);

        // Mencegah halaman kosong, langsung dialihkan kembali ke halaman produk admin
        return redirect()->route('admin.products')->with('success', 'Katalog bunga berhasil diperbarui!');
    }

    public function deleteProduct($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // Hapus file gambar dari public/images
        $imagePath = public_path('images/' . $product->gambar);
        if (File::exists($imagePath) && !empty($product->gambar)) {
            File::delete($imagePath);
        }

        DB::table('products')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Bunga berhasil dihapus dari katalog!');
    }
}