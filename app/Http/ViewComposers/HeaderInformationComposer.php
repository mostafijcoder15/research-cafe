<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\ResearchCafe;
use App\Models\EmailVerificationOtp;
use App\Country;
use Carbon\Carbon;
 
 

class HeaderInformationComposer{

    public function compose(View $view){

		$user = Auth::guard('researchcafe')->user();

        $cafeProfile = ResearchCafe::find($user->id); 
        $countries = Country::where('status', 1)->orderBy('name','asc')->get();

        $pendingVerifiyOtp= EmailVerificationOtp::where('user_id', $user->id) 
                ->where('user_type','cafe')
                ->orderBy('id','desc')
                ->first();

        $newEmail = $pendingVerifiyOtp->email ?? '';
        
        if ($pendingVerifiyOtp &&
            $pendingVerifiyOtp->expires_at &&
            Carbon::now()->lt($pendingVerifiyOtp->expires_at) &&
            $pendingVerifiyOtp->is_verified == 0
        ) {
            $pendingVerifiyOtp = true; // OTP is still valid and unverified
        } else {
            $pendingVerifiyOtp = false; // OTP is expired or verified
        } 

        $view->with('cafeProfile',$cafeProfile);
        $view->with('countries',$countries);
        $view->with('pendingVerifiyOtp',$pendingVerifiyOtp);
        $view->with('newEmail',$newEmail);
       
    }
}

?>
