<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\ResearchCafe; 
use Auth;
use Illuminate\Support\Facades\Hash;

class ResearchCafLoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    //use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = RouteServiceProvider::HOME;
    public $redirectTo = '/cafe/profile';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('researchcafe.guest')->except('logout');
    }


    public function showCafeLoginForm()
    {    

        return view('auth.cafe_login');
    }



    public function cafeLogin232(Request $request)
    {
        $cafeUser = ResearchCafe::where('email',$request->email)
                ->where('status',1)
                ->first();

        if($cafeUser){ 
            if($cafeUser->status == 0){
                return redirect('/cafe/login')->with('error', 'This account is not verified!. Please check your email.');
            }else{
                $cafeCredentials = [
                    'email' => $request->email,
                    'password' => $request->password,
                    'status' => '1', 
                ];  
               
                if (Auth::guard('researchcafe')->attempt($cafeCredentials)) {
                  
                    $cafeUser->last_logged_timezone=$request->last_logged_timezone;
                    $cafeUser->last_logged_at=now();
                    $cafeUser->update();  

                    return redirect('cafe/profile'); 
                     
                }else{
                    return redirect('/cafe/login')->with('error','Wrong Email/Password combination');
                }
            }
        }else{
            return redirect('/cafe/login')->with('error','Wrong Email/Password combination');
        }
        
    } 
}
