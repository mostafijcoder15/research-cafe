<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            Auth::guard('researchcafe')->logout();
            return redirect('/');
        }

        return $next($request);
    }
}
