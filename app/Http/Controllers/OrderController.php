<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. MENAMPILKAN HALAMAN RIWAYAT PESANAN PEMBELI
    public function riwayat()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data semua pesanan milik user yang sedang login
        $orders = DB::table('orders')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('riwayat', compact('orders'));
    }

    // 2. MENAMPILKAN DETAIL BUKTI PESANAN TERTENTU
    public function detailPesanan($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari data order berdasarkan ID dan pastikan milik user yang login
        $order = DB::table('orders')
                    ->where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();

        // Jika data pesanan tidak ditemukan
        if (!$order) {
            return redirect()->route('riwayat.pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        // DISESUAIKAN: Memanggil view dengan nama detail_pesanan (underscore)
        return view('detail_pesanan', compact('order'));
    }
}