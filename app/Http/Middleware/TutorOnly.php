<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TutorOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isTutor(), 403, 'Ajukan diri sebagai tutor terlebih dahulu dan tunggu verifikasi admin.');

        return $next($request);
    }
}
