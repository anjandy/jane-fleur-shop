<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function home()
    {
        // Mengarah ke file resources/views/home.blade.php atau index.blade.php kamu
        // Jika nama file view halaman depanmu bukan 'home', ganti tulisan 'home' di bawah ini
        return view('home'); 
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function kirimPesan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        // Logika kirim pesan opsional, sementara kita kembalikan dengan pesan sukses
        return back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}