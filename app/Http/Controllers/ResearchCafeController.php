<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchCafe;
use App\Country;
use Auth;
use DB;
use Carbon\Carbon;
use \App\Helpers\PageSL;

class ResearchCafeController extends Controller
{
    public function __construct()
    {
        $this->middleware('cafe.or.admin');
    }

    public function researchCafeProfile(){  

        $cafeUser = auth_user();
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

        if (
            Auth::guard('admin')->check() &&
            Auth::guard('admin')->user()->type == 2
        ) {
            $cafeUser = auth_user(); 

            $registeredMemberList = ResearchCafe::where('status',1)
            ->orderBy('created_at','DESC')
            ->paginate(30);

            $page_sl = new PageSL($registeredMemberList);

            $data = [
                'cafeUser' => $cafeUser,
                'registeredMemberList' => $registeredMemberList,
                'page_sl' => $page_sl
            ];
            return view('research_cafe.registered_member_list', $data);  
        }
        
        abort(403);
        
    }

    public function researchMemberProfile($id){ 

        if (
            Auth::guard('admin')->check() &&
            Auth::guard('admin')->user()->type == 2
        ) {
            $data['cafeUser'] = auth_user();
            $data['registeredMember'] = ResearchCafe::find($id);
            return view('research_cafe.member_profile', $data); 
        }

        abort(403);
    }

    public function researchCreateEvent(){ 
        if (
            Auth::guard('admin')->check() &&
            Auth::guard('admin')->user()->type == 2
        ) {
            $countries = Country::where('status',1)->orderBy('name','ASC')->get();
            $data = [
                'countries'=> $countries,
            ];
            return view('research_cafe.create_event', $data); 
        }

        abort(403);
       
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

    public function researchMyCommunity(){ 
        return view('research_cafe.my_community'); 
    }

    public function researchMyCommunityDetails(){ 
        return view('research_cafe.my_community_details'); 
    }

    public function cafeLogout(Request $request)
    {
        // Logout from both guards
        if (Auth::guard('researchcafe')->check()) {
            Auth::guard('researchcafe')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('https://researchadmission.com/login');
    }

}
