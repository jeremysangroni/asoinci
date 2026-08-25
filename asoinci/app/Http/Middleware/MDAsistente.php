<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
class MDAsistente
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $usuario=\Auth::user();
        if($usuario->rol != 'ASISTENTE' && $usuario->rol != 'ADMIN'){
            //return ("messages.rejected")->with("message","Seccion visible solo para Administradores y Asistentes.");
            return redirect('login');
        }
        return $next($request);
    }
}
