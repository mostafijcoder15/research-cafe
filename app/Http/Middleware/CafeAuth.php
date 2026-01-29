<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CafeAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('researchcafe')->check()) {
            return redirect('/');
        }

        return $next($request);
    }
}
