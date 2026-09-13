<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;  
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\ResearchCafe; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Str;
 
 

class ResearchCafePasswordResetController extends Controller
{
   

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function resetPwEmailRequestForm()
    {
        return view('auth.passwords.cafe_reset_pw_request_email_form');
    }

    public function sendCafeResetLinkEmail(Request $request){

        $request->validate([
            'email'=>'required|email|exists:research_cafes'
        ]);

        $cafeData= ResearchCafe::where('email', $request->email)->first();
        if (empty($cafeData)) {
            return back()->with('error','Unknown Email address!');
        }else{
            \Mail::to(
            $request->email
            )->send(
                new \App\Mail\ResearchCafePasswordResetLink($cafeData)
            );

            return back()->with('success', "We've sent a password reset link to your registered email.");
        }
        

    }

    public function passwordResetForm(Request $request, $token_email = null)
    { 
        $decoded = base64_decode($token_email);
        [$originalToken, $originalEmail] = explode('::', $decoded);

        $data['token'] =$originalToken; 
        $data['email'] =$originalEmail;  
        
        return view('auth.passwords.research_cafe_password_reset',$data);
    }

    public function resetPassword(Request $request){ 
        $request->validate([
            'email' => 'required|email|exists:research_cafes,email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $status = Password::broker('researchcafes')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($researchcafes, $password) {
                $researchcafes->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        ); 
        

        if ($status === Password::PASSWORD_RESET) {   
            $message = 'Cafe Password reset successful. Please login here.';

            return redirect()->away('https://researchadmission.com/login?' . http_build_query([
                'success' => $message,
            ]));
        } else { 

            return back()->withErrors(['email' => [__($status)]]);
            
        }

        return back()->withErrors(['email' => [__($status)]]);
    } 
   
    protected function guard()
    {
        return Auth::guard('guest');
    }

    

}
