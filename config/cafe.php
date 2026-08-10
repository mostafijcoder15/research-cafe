<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Applicant App
    |--------------------------------------------------------------------------
    |
    | Research Cafe is a separate Laravel app that shares a domain and the
    | "sessions" table with the applicant app. These values describe that app so
    | a member can be sent back to its login screen and signed out of it.
    |
    | Keep these in config rather than calling env() from application code:
    | config:cache is run in production, and env() returns null there.
    |
    */

    'applicant_login_url' => env('APPLICANT_LOGIN_URL', 'https://researchadmission.com/login'),

    // Session cookie name used by the applicant app. Only has an effect when
    // both apps run on the same domain (live), where cookies are shared.
    'applicant_session_cookie' => env('APPLICANT_SESSION_COOKIE'),

    'applicant_guard' => env('APPLICANT_GUARD', 'web'),

];
