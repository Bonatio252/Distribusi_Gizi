<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckKurir
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu');
        }

        if (auth()->user()->role !== 'kurir') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Halaman khusus kurir.');
        }

        return $next($request);
    }
}
