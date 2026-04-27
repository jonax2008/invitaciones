<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->rol !== 'administrador' && $role === 'admin') {
            abort(403, 'No tienes acceso a esta sección.');
        }

        return $next($request);
    }
}
