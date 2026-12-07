<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePublicUser
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->route('portal.login');
        }

        if ($request->user()->role !== 'User') {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
