<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchCafe;
use Auth;
use DB;
use Carbon\Carbon;

class ResearchCafeController extends Controller
{
    public function __construct()
    {
        $this->middleware('researchcafe');
    }

    public function researchCafeProfile(){  

        $cafeUser = Auth::guard('researchcafe')->user(); 
        $data['cafeUser'] = $cafeUser; 
        
        return view('research_cafe.cafe_profile',$data);
    }

    public function researchDashboard(){ 
        return view('research_cafe.dashboard');
    }

    public function researchEventDetails(){ 
        return view('research_cafe.event_details');
    }

    public function researchAllEvent(){ 
        return view('research_cafe.all_event');
    }

    public function researchAllCourse(){ 
        return view('research_cafe.all_course');
    }

    public function researchAllWorkshop(){ 
        return view('research_cafe.all_workshop');
    }

    public function researchEventDetailsNew(){ 
        return view('research_cafe.event_details_new');
    }

    public function researchQuestionCategory(){ 
        return view('research_cafe.question_category');
    }

    public function researchQuestionList(){ 
        return view('research_cafe.question_list');
    }

    public function researchQuestionAnswer(){ 
        return view('research_cafe.question_answer');
    }

    public function researchMyEvent(){ 
        return view('research_cafe.my_event');
    }

    public function researchMyWorkshop(){ 
        return view('research_cafe.my_workshop');
    }

    public function researchMyCourse(){ 
        return view('research_cafe.my_course');
    }

    public function researchMyService(){ 
        return view('research_cafe.my_service');
    }

    public function researchManageEvent(){ 
        return view('research_cafe.manage_event');
    }

    public function researchManageWorkshop(){ 
        return view('research_cafe.manage_workshop');
    }

    public function researchManageCourse(){ 
        return view('research_cafe.manage_course');
    }

    public function researchManageService(){ 
        return view('research_cafe.manage_service');
    }

    public function researchModerator(){ 
        return view('research_cafe.moderator');
    }

    public function researchReserveSeat(){ 
        return view('research_cafe.reserve_a_seat'); 
    }

    public function researchRegisteredMemberList(){ 
        return view('research_cafe.registered_member_list'); 
    }

    public function researchMemberProfile(){ 
        return view('research_cafe.member_profile'); 
    }

    public function researchCreateEvent(){ 
        return view('research_cafe.create_event'); 
    }

    public function researchCreateWorkshop(){ 
        return view('research_cafe.create_workshop'); 
    }

    public function researchCreateCourse(){ 
        return view('research_cafe.create_course'); 
    }

    public function researchManageEventDetails(){ 
        return view('research_cafe.manage_event_details'); 
    }

    public function cafeLogout(){
        Auth::guard('researchcafe')->logout();
        request()->session()->invalidate();
        return redirect('/login');

    }
}
