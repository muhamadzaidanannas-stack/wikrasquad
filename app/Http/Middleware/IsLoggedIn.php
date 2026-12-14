<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            // Jika sudah, izinkan lanjut ke halaman tujuan
            return $next($request);
        }

        // Jika belum login, tendang ke halaman login dengan pesan error
        return redirect()->route('home')->with('error', 'Silakan login terlebih dahulu!');
    }
}
