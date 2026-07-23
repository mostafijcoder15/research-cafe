<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CafeAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('researchcafe')->check()) {
            $loginUrl = rtrim(env('APPLICANT_LOGIN_URL', 'https://researchadmission.com/login'), '/');

            return redirect($loginUrl);
        }

        return $next($request);
    }
}
