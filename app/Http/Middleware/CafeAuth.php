<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CafeAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('researchcafe')->check()) {
            return redirect()->away(rtrim(config('cafe.applicant_login_url'), '/'));
        }

        return $next($request);
    }
}
