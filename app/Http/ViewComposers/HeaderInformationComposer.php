<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\ResearchCafe;
 
 

class HeaderInformationComposer{

    public function compose(View $view){

		$user = Auth::guard('researchcafe')->user();

        $cafeProfile = ResearchCafe::find($user->id);

        $view->with('cafeProfile',$cafeProfile);
       
    }
}

?>
