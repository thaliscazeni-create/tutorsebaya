<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MahasiswaOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_if(! $request->user() || $request->user()->isAdmin(), 403, 'Halaman khusus mahasiswa.');

        return $next($request);
    }
}
