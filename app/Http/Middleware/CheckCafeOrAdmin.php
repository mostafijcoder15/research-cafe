<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCafeOrAdmin
{
  
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated via researchcafe guard
        if (Auth::guard('researchcafe')->check()) {
            return $next($request);
        }
        
        // Check if user is authenticated via admin guard AND has type=2
        if (Auth::guard('admin')->check()) {
            $adminUser = Auth::guard('admin')->user();
            
            // Only allow admin users with type=2 to access cafe routes
            if ($adminUser->type == 2) {
                return $next($request);
            }
        }

        // If neither guard has a valid user, redirect to login
        // return redirect('https://researchadmission.com/login')->withErrors([
        return redirect('http://research_applicant.test/login')->withErrors([
            'email' => 'Please login to access this page.',
        ]);
    }
}