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



    public function cafeLogin_old(Request $request)
    {
        $cafeUser = ResearchCafe::where('email',$request->email)
                ->where('status',1)
                ->first(); 

        // Both user (Admin + Cafe)
        $adminUser = Admin::where('email', $request->email)
            ->where('type', 2)
            ->where('status', 1)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Cafe User Login
        |--------------------------------------------------------------------------
        */

        if($cafeUser){

            $cafeCredentials = [
                'email' => $request->email,
                'password' => $request->password,
                'status' => 1,
            ];

            if (Auth::guard('researchcafe')->attempt($cafeCredentials)) {

                $request->session()->regenerate();

                if ($cafeUser->last_session_id && $cafeUser->last_session_id !== Session::getId()) {
                    DB::table('sessions')->where('id', $cafeUser->last_session_id)->delete();
                }

                $cafeUser->last_session_id = Session::getId();

                $cafeUser->last_logged_timezone=$request->last_logged_timezone;
                $cafeUser->last_logged_at = now();
                $cafeUser->update(); 

                return redirect()->route('cafe-dashboard'); 

            }
        } 


        /*
        |--------------------------------------------------------------------------
        | Both User Login (Admin + Cafe)
        |--------------------------------------------------------------------------
        */
        if ($adminUser) {

            $credentials = [
                'email'    => $request->email,
                'password' => $request->password,
                'status'   => 1,
            ]; 

            if (Auth::guard('researchcafe')->attempt($credentials)) {

                $request->session()->regenerate();

                $adminUser->last_session_id = Session::getId(); 
                $adminUser->last_logged_timezone=$request->last_logged_timezone;
                $adminUser->last_logged_at = now();
                $adminUser->update();

                // redirect wherever BOTH user should go
                return redirect()->route('cafe-dashboard');
            }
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
            ->first();

        if ($cafeUser && Hash::check($password, $cafeUser->password)) {
            // Login using researchcafe guard
            Auth::guard('admin')->logout();
            Auth::guard('researchcafe')->login($cafeUser);
            
            $request->session()->regenerate();
            
            // Remove old session if exists
            // if ($cafeUser->last_session_id && $cafeUser->last_session_id !== Session::getId()) {
            //     DB::table('sessions')->where('id', $cafeUser->last_session_id)->delete();
            // }

            $cafeUser->last_session_id = Session::getId();
            $cafeUser->last_logged_timezone = $request->last_logged_timezone;
            $cafeUser->last_logged_at = now();
            $cafeUser->save();

            return redirect()->route('cafe-dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | Try Admin Login (type=2 only)
        |--------------------------------------------------------------------------
        */
        $adminUser = Admin::where('email', $email)
            ->where('type', 2) // শুধুমাত্র টাইপ 2 Admin
            ->where('status', 1)
            ->first();

        if ($adminUser && Hash::check($password, $adminUser->password)) {
            Auth::guard('researchcafe')->logout();
            // Login using admin guard
            Auth::guard('admin')->login($adminUser, true);
            
            $request->session()->regenerate();
            
            // Remove old session if exists
            // if ($adminUser->last_session_id && $adminUser->last_session_id !== Session::getId()) {
            //     DB::table('sessions')->where('id', $adminUser->last_session_id)->delete();
            // }

            $adminUser->last_session_id = Session::getId();
            $adminUser->last_logged_timezone = $request->last_logged_timezone;
            $adminUser->last_logged_at = now();
            $adminUser->save();

            return redirect()->route('cafe-admin-dashboard');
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
