<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsCaptain
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 'Captain') {
            return $next($request);
        } else {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki izin akses');
        }
    }
}
