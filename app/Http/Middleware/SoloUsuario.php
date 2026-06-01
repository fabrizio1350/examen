<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoloUsuario
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->rol !== 'user') {
            abort(403, 'Acceso denegado. Esta función es solo para usuarios registrados.');
        }
        return $next($request);
    }
}
