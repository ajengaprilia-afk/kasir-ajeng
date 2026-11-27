<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/admin/dashboard')
                ->with('error', 'Maaf, halaman tersebut hanya dapat diakses oleh administrator.');
        }

        return $next($request);
    }
}