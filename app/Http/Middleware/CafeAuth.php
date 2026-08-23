<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CafeAuth
{
    /**
     * Sending an unauthenticated member to the applicant login can ping-pong:
     * that app bounces anyone it still considers logged in back to /cafe. After
     * this many bounces in BOUNCE_WINDOW seconds we stop and show a page instead
     * of letting the browser hit ERR_TOO_MANY_REDIRECTS.
     */
    const BOUNCE_LIMIT = 2;
    const BOUNCE_WINDOW = 30;

    public function handle($request, Closure $next)
    {
        if (Auth::guard('researchcafe')->check()) {
            $cafeUser = Auth::guard('researchcafe')->user();

            if ((int) $cafeUser->account_status === 2) {
                Auth::guard('researchcafe')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->away($this->applicantLoginUrl())->withErrors([
                    'email' => 'Your account has been suspended. Please contact support.',
                ]);
            }

            $request->session()->forget('cafe.login_bounce');

            return $next($request);
        }

        $loginUrl = $this->applicantLoginUrl();

        if ($this->bounceCount($request) >= self::BOUNCE_LIMIT) {
            $request->session()->forget('cafe.login_bounce');

            return response()->view('errors.cafe_session_expired', ['loginUrl' => $loginUrl], 503);
        }

        return redirect()->away($loginUrl);
    }

    private function bounceCount($request)
    {
        $bounce = $request->session()->get('cafe.login_bounce');
        $count = 0;

        if (is_array($bounce) && (time() - $bounce['at']) <= self::BOUNCE_WINDOW) {
            $count = $bounce['count'];
        }

        $request->session()->put('cafe.login_bounce', ['count' => $count + 1, 'at' => time()]);

        return $count;
    }

    /**
     * Falls back to the live URL so a stale config cache can never produce an
     * empty Location header, which browsers resolve to the current page.
     */
    private function applicantLoginUrl()
    {
        $url = trim((string) config('cafe.applicant_login_url'));

        return rtrim($url ?: 'https://researchadmission.com/login', '/');
    }
}
