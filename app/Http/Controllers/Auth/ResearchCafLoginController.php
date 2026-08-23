<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\ResearchCafe;
use App\Models\Admin;
use Auth;
use Illuminate\Support\Facades\Hash;
use Session;
use DB;

class ResearchCafLoginController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = RouteServiceProvider::HOME;
    public $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('cafe.guest')->except('logout');
    }


    public function showCafeLoginForm()
    {

        return view('auth.cafe_login');
    } 
    

    public function cafeLogin(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        /*
        |--------------------------------------------------------------------------
        | Try ResearchCafe Login First
        |--------------------------------------------------------------------------
        */
        $cafeUser = ResearchCafe::where('email', $email)
            ->where('status', 1)
            ->where('account_status','!=', 2)
            ->first();

        if ($cafeUser && Hash::check($password, $cafeUser->password)) {

            Auth::guard('researchcafe')->login($cafeUser);

            // THEN regenerate session (IMPORTANT)
            $request->session()->regenerate();

            /*
            |----------------------------------------------------------------------
            | Kill old session safely BEFORE login
            |----------------------------------------------------------------------
            */
            $oldSessionId = $cafeUser->last_session_id;

            if ($oldSessionId && $oldSessionId !== Session::getId()) {
                DB::table('sessions')->where('id', $oldSessionId)->delete();
            }

            $cafeUser->last_session_id = Session::getId();
            $cafeUser->last_logged_timezone = $request->last_logged_timezone;
            $cafeUser->last_logged_at = now();
            $cafeUser->save();

            // dd($cafeUser);

           // return redirect()->route('cafe-dashboard');
            return redirect()->intended(route('cafe-dashboard'));
        }
        /*
        |--------------------------------------------------------------------------
        | Login Failed
        |--------------------------------------------------------------------------
        */
        return back()->withErrors([
            'email' => 'Invalid credentials or account inactive.',
        ]);
    }

}
