<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class KepsekOrAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array(auth()->user()->role, ['kepsek', 'petugas', 'admin'])) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
