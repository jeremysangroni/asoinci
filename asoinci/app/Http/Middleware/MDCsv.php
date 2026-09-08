<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class MDCsv
{
    /**
     * Permite el acceso al módulo de exportación de tabla CSV únicamente a usuarios con rol ADMIN o CSV.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $usuario = Auth::user();

        if (!$usuario || (strtoupper(trim($usuario->rol)) !== 'ADMIN' && strtoupper(trim($usuario->rol)) !== 'CSV')) {
            return redirect('home');
        }

        return $next($request);
    }
}
