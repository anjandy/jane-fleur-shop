<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        // Ambil item keranjang user yang login beserta data produknya
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('produk')->with('error', 'Keranjang Anda masih kosong.');
        }

        // Hitung grand total untuk ditampilkan di halaman checkout
        $grandTotal = 0;
        foreach ($cartItems as $item) {
            $grandTotal += $item->product->harga * $item->quantity;
        }

        return view('checkout', compact('cartItems', 'grandTotal'));
    }

    public function success(Request $request)
    {
        // 1. Validasi input form checkout
        $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nomor_hp'       => 'required|string|max:20',
            'alamat'         => 'required|string',
            'kota'           => 'required|string|max:100',
            'kode_pos'       => 'required|string|max:10',
            'payment_method' => 'required|string',
        ]);

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = auth()->user()->id;

        // 2. Ambil item keranjang + data produk untuk hitung total
        $cartItems = Cart::where('user_id', $userId)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('produk')->with('error', 'Keranjang Anda masih kosong.');
        }

        // 3. Hitung subtotal produk awal
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->product->harga * $item->quantity;
        }

        // --- TAMBAHAN LOGIKA ONGKIR 20K ---
        $ongkir = 20000;
        $totalPembayaran = $subtotal + $ongkir; // Total akhir sudah plus ongkir dimasukkan ke database
        // ----------------------------------

        // 4. Generate Nomor Pesanan Unik
        $nomorPesanan = 'JF' . date('Ymd') . strtoupper(Str::random(4));

        // 5. Simpan ke tabel orders
        DB::table('orders')->insert([
            'user_id'          => $userId,
            'nomor_pesanan'    => $nomorPesanan,
            'nama_lengkap'     => $request->nama_lengkap,
            'nomor_hp'         => $request->nomor_hp,
            'alamat'           => $request->alamat,
            'kota'             => $request->kota,
            'kode_pos'         => $request->kode_pos,
            'payment_method'   => $request->payment_method,
            'total_pembayaran' => $totalPembayaran, // Menyimpan nilai 270.000 ke database
            'status'           => 'Diproses',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // 6. Kosongkan keranjang belanja
        Cart::where('user_id', $userId)->delete();

        // 7. Simpan data order ke session untuk halaman sukses (Menggunakan nilai yang sudah ditambah ongkir)
        session([
            'order_nomor'   => $nomorPesanan,
            'order_total'   => $totalPembayaran,
            'order_name'    => $request->nama_lengkap,
            'order_payment' => $request->payment_method,
        ]);

        return view('success', [
            'nomorPesanan'     => $nomorPesanan,
            'totalPembayaran' => $totalPembayaran, // Dilempar ke blade berupa nilai 270.000
            'namaPemesan'      => $request->nama_lengkap,
            'metodePembayaran'=> $request->payment_method,
        ]);
    }

    public function proses(Request $request)
    {
        return $this->success($request);
    }
}