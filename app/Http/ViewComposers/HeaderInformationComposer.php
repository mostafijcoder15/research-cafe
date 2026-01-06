<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\ResearchCafe;
use App\Country;
 
 

class HeaderInformationComposer{

    public function compose(View $view){

		$user = Auth::guard('researchcafe')->user();

        $cafeProfile = ResearchCafe::find($user->id); 
        $countries = Country::where('status', 1)->orderBy('name','asc')->get();

        $view->with('cafeProfile',$cafeProfile);
        $view->with('countries',$countries);
       
    }
}

?>
