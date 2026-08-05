<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        if (!auth()->check() || auth()->user()->role !== $role) {
            if ($role === 'admin') {
                abort(403, 'Access denied.');
            }
            return redirect()->route('home');
        }
        return $next($request);
    }
}
