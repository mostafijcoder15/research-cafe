<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\ResearchCafe;
use App\Models\HostManagement;
use App\Country;
use Carbon\Carbon;
 
 

class AdminCafeHeaderInformationComposer{

    public function compose(View $view){ 
         
        if (Auth::guard('admin')->check()) {
            $adminUser = Auth::guard('admin')->user();  
        } 
        
        $view->with('adminUser', $adminUser);
        $view->with('hostCount', HostManagement::where('status', 0)->count());
        $view->with('memberCount', ResearchCafe::where('status', 1)->count());
        
       
    }
}

?>
