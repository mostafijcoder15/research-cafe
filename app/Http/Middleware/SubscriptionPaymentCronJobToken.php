<?php

namespace App\Http\Middleware;

use Closure;

class SubscriptionPaymentCronJobToken
{
    public function handle($request, Closure $next)
    {
        $cron_job_token =$request->header('RA-Subscription-Payment-Token');

        if($cron_job_token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZr'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
