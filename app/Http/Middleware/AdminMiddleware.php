<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login DAN is_admin bernilai 1
        if (auth()->check() && auth()->user()->is_admin == 1) {
            return $next($request);
        }

        // Jika bukan admin, tendang balik ke home dengan pesan error
        return redirect('/home')->with('error', 'Akses ditolak! Anda bukan Admin.');
    }
}