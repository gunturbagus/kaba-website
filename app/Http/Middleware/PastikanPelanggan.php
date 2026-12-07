<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Halaman keranjang, riwayat, langganan, dan feedback hanya untuk akun pelanggan. */
class PastikanPelanggan
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'pelanggan') {
            return redirect('/admin')->with('info', 'Akun admin mengelola data dari panel admin.');
        }

        return $next($request);
    }
}
