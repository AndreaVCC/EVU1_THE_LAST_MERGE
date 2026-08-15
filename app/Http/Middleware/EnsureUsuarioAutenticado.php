<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUsuarioAutenticado
{
    /**
     * Valida que exista un usuario autenticado en la sesión antes de
     * continuar con la petición; de lo contrario redirige al login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('usuario_autenticado')) {
            return redirect('/login')->with('error', 'Debes iniciar sesión para continuar.');
        }

        return $next($request);
    }
}
