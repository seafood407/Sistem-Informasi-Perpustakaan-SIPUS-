<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KepsekOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'kepsek') {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses sebagai Kepala Sekolah.');
    }
}
