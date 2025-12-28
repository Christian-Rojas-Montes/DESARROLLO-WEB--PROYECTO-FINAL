<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $current = session('role', 'guest');
        if (!in_array($current, $roles)) {
            return redirect()->route('home')->with('error', 'Acceso restringido para el rol actual.');
        }
        return $next($request);
    }
}