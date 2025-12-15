<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; 
use Illuminate\Foundation\Auth\ResetsPasswords; 
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Str;
 
 

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    // use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    // protected $redirectTo = '/applicant/dashboard';
    //protected $redirectTo;

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showResetForm(Request $request, $token_email = null)
    {
        $decoded = base64_decode($token_email);
        [$originalToken, $originalEmail] = explode('::', $decoded);

        $data['token'] =$originalToken; 
        $data['email'] =$originalEmail;

        return view('auth.passwords.reset_new',$data);
    }

    // public function broker()
    // {
    //     return Password::broker('users');
    // }

    public function newPasswordSet(Request $request){
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $status = Password::broker('users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($researchcafes, $password) {
                $researchcafes->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        ); 
        

        if ($status === Password::PASSWORD_RESET) {   
            return redirect()->route('all-login')->with('success', 'Password reset successful. Please login here.');
        } else { 

            return back()->withErrors(['email' => [__($status)]]);
            
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Get the guard to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    // protected function guard()
    // {
    //     return Auth::user();
    // }

    // protected function resetPassword($user, $password)
    // {
    //     $user->password = Hash::make($password);
    
    //     $user->setRememberToken(Str::random(60));
    
    //     $user->save();
    
    //     event(new PasswordReset($user));
    
    //     //you should comment below and redirect any route you want like:
    //     //   return redirect('http://example.com');
    //     //$this->guard()->login($user);
    //     return redirect()->route('home');
    // }

    // protected function resetPassword($user, $password)
    // {
    //     $user->password = Hash::make($password);
    
    //     $user->setRememberToken(Str::random(60));
    
    //     $user->save();
    
    //     event(new PasswordReset($user));
    
    //     return redirect()->route('/');
    // }

}
