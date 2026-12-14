<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        // Jika sudah login, arahkan sesuai role agar tidak bentrok dengan halaman home
        $role = Auth::user()->role;
        if ($role == 'Coach') {
            return redirect()->route('coach.dashboard');
        } elseif ($role == 'Captain') {
            return redirect()->route('captain.dashboard');
        } elseif ($role == 'Player') {
            return redirect()->route('player.dashboard');
        }
        return $next($request);

        // if ($role == 'coach') {
        //     return redirect()->route('coach.dashboard');
        // } elseif ($role == 'captain') {
        //     return redirect()->route('captain.dashboard');
        // } elseif ($role == 'player') {
        //     return redirect()->route('player.dashboard');
        // } else {
        //     abort(403, 'Role di database saat ini: ' . (Auth::user()->role ?? 'KOSONG'));
        // }
    }
}
