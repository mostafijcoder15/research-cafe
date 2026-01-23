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

        $user = null;
        $cafeProfile = null;
        $pendingVerifiyOtp = false;
        $newEmail = '';
        
        // Check if user is authenticated via researchcafe guard
        if (Auth::guard('researchcafe')->check()) {
            $user = Auth::guard('researchcafe')->user();
            $cafeProfile = ResearchCafe::find($user->id);
            
            // Get pending OTP for cafe user
            $pendingVerifiyOtpRecord = EmailVerificationOtp::where('user_id', $user->id)
                ->where('user_type', 'cafe')
                ->orderBy('id', 'desc')
                ->first();
            
            $newEmail = $pendingVerifiyOtpRecord->email ?? '';
            
            if ($pendingVerifiyOtpRecord &&
                $pendingVerifiyOtpRecord->expires_at &&
                Carbon::now()->lt($pendingVerifiyOtpRecord->expires_at) &&
                $pendingVerifiyOtpRecord->is_verified == 0
            ) {
                $pendingVerifiyOtp = true;
            } else {
                $pendingVerifiyOtp = false;
            }
        }
        elseif (Auth::guard('admin')->check()) {
            $adminUser = Auth::guard('admin')->user();
            if ($adminUser->type == 2) { 
                $cafeProfile = $adminUser;
                $pendingVerifiyOtp = false;
            }
        }
        
        // Get countries
        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();
        
        $view->with('cafeProfile', $cafeProfile);
        $view->with('countries', $countries);
        $view->with('pendingVerifiyOtp', $pendingVerifiyOtp);
        $view->with('newEmail', $newEmail); 
       
    }
}

?>
