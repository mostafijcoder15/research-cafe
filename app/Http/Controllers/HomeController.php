<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Models\Department;
use App\Models\University;
use App\Models\Supervisor;
use App\Models\ResearchInterest;
use App\Models\ResearchInterestDetail;
use App\Models\MyProject;
use App\Models\ResearchCafe;
use App\Models\Category;
use App\Models\MarketCountry;
use App\Models\ReferUser;
use App\StudentProposal;
use App\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Auth;

class HomeController extends Controller
{ 

    public function becomeMemberSignup(){
        $data['market_countries'] = Country::where(
            'status', 1
        )->orderBy('name','asc')->get();
        return view('research_cafe.become_a_member_signup',$data);
    }

    public function sign_up(){
        $data['market_countries'] = Country::where(
            'status', 1
        )->orderBy('name','asc')->get();
        return view('research_cafe.signup_form',$data);
    }

    public function welcomeResearchCafe(){
        $res_cafe_id  = session('res_cafe_id');
        $data['res_cafe'] = ResearchCafe::find($res_cafe_id);
        return view('research_cafe.research_cafe_welcome_portal',$data);
    } 

    public function signupFormCafe(){
        return view('auth.signup_form_cafe');
    }

    public function signupFormCafeDemo(){
        $data['countries'] = Country::where('status', 1)->orderBy('name','asc')->get();
        return view('auth.signup_form_cafe_demo', $data);
    }  


}
