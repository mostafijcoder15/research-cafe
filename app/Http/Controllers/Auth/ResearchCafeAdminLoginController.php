<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Admin;
use Auth;
use Illuminate\Support\Facades\Hash;
use Session;
use DB;

class ResearchCafeAdminLoginController extends Controller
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
        $this->middleware('admin.guest')->except('logout');
    }


    public function cafeAdminLoginForm()
    {
        return view('auth.cafe_admin_login');
    }




    public function cafeAdminLogin(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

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
