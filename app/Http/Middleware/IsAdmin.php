<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Jika belum login, arahkan ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Jika sudah login dan role = admin, lanjutkan
        if (Auth::user()->role === 'admin') {
            return $next($request);
        }

        // 3. Jika bukan admin, kembalikan ke beranda
        return redirect()->route('home')->with('error', 'Anda tidak memiliki hak akses Admin.');
    }
}
