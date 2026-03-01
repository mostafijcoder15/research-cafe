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

        $adminUser = Admin::where('email', $email)
            ->where('type', 2)
            ->where('status', 1)
            ->first();

        if ($adminUser && Hash::check($password, $adminUser->password)) {

            // Login FIRST
            Auth::guard('admin')->login($adminUser, true);

            // THEN regenerate session (IMPORTANT)
            $request->session()->regenerate();

            // Kill old session (optional but safe)
            $oldSessionId = $adminUser->last_session_id;

            if ($oldSessionId && $oldSessionId !== Session::getId()) {
                DB::table('sessions')->where('id', $oldSessionId)->delete();
            }

            $adminUser->last_session_id = Session::getId();
            $adminUser->last_logged_timezone = $request->last_logged_timezone;
            $adminUser->last_logged_at = now();
            $adminUser->save();

            return redirect()->route('cafe-admin-dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or account inactive.',
        ]);
    }

}
