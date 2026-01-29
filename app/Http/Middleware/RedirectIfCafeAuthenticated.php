<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfCafeAuthenticated
{
    public function handle($request, Closure $next)
    {
        if (Auth::guard('researchcafe')->check()) {
            return redirect()->route('cafe-dashboard');
        }

        return $next($request);
    }
}
