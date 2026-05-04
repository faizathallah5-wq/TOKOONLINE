<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    if (auth()->check() && auth()->user()->role == 2) {
        return $next($request);
    }

    // Sudah login tapi bukan customer
    if (auth()->check()) {
        return redirect()->route('beranda')->with('msgError', 'Anda bukan customer');
    }

    // Belum login sama sekali
    return redirect()->route('auth.redirect')->with('msgError', 'Anda harus login sebagai customer');
}
}
