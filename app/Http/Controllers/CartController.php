<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. MENAMPILKAN HALAMAN KERANJANG
    public function index()
    {
        // Ambil item keranjang milik user yang login + sekalian ambil data bunganya
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        return view('cart', compact('cartItems'));
    }

    // 2. FUNGSI MENAMBAH BUNGA KE KERANJANG
    public function tambah(Request $request, $id)
    {
        // Cek apakah bunga ini sudah pernah dimasukkan sebelumnya oleh user ini
        $existingCart = Cart::where('user_id', Auth::id())
                            ->where('product_id', $id)
                            ->first();

        if ($existingCart) {
            // Jika sudah ada, tinggal tambah jumlahnya (quantity)
            $existingCart->increment('quantity');
        } else {
            // Jika belum ada, buat baris baru di database
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'quantity' => 1
            ]);
        }

        // Ini akan terbaca oleh alert hijau yang kita pasang di halaman detail produk tadi!
        return back()->with('success', 'Bunga pilihanmu berhasil dimasukkan ke keranjang! 🌸');
    }

    // 3. FUNGSI MENGHAPUS BUNGA DARI KERANJANG
    public function hapus($id)
    {
        // Cari item di database berdasarkan ID keranjang dan pastikan milik user yang login
        $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->first();

        if ($cartItem) {
            $cartItem->delete(); // Hapus permanen dari database carts
            return back()->with('success', 'Bunga berhasil dihapus dari keranjang.');
        }

        return back()->with('error', 'Produk tidak ditemukan atau bukan milik Anda.');
    }
}