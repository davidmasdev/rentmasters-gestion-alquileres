<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAuthentication
{
    public function handle(Request $request, Closure $next)
    {
        $publicRoutes = ['/', 'login', 'registry', 'registry/success'];

        if (!Auth::check() && !in_array($request->path(), $publicRoutes)) {
            return redirect('/login');
        }

        return $next($request);
    }
}
