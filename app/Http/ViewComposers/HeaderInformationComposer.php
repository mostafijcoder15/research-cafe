<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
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
        $upcomingBooking = 0;
        
        // Check if user is authenticated via researchcafe guard
        if (Auth::guard('researchcafe')->check()) {
            $user = Auth::guard('researchcafe')->user();
            $cafeProfile = ResearchCafe::with('host_member')->find($user->id);
            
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

            // Same upcoming booking count as my-booking page
            $upcomingBooking = (int) DB::table('seat_reservation_memberships as sr')
                ->join('events as e', 'e.id', '=', 'sr.event_id')
                ->where('sr.member_id', $user->id)
                ->whereIn('e.action_type', ['publish', 'updated'])
                ->where('e.start_date', '>', now())
                ->count();
        } 
        
        // Get countries
        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();
        
        $view->with('cafeProfile', $cafeProfile);
        $view->with('countries', $countries);
        $view->with('pendingVerifiyOtp', $pendingVerifiyOtp);
        $view->with('newEmail', $newEmail);
        $view->with('upcomingBooking', $upcomingBooking);
       
    }
}

?>
