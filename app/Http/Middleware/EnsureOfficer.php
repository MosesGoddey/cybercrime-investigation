<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOfficer
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->role === 'User') {
            return redirect()->route('portal.dashboard');
        }

        return $next($request);
    }
}
