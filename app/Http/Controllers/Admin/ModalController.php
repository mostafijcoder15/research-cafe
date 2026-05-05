<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Proposal;
use App\User;
use App\StudentProposal;
use App\Country;
use App\Models\ReferUser;
use App\Models\Admin;
use App\Models\Requirement;
use App\Models\University;
use App\Models\Publication;
use App\Models\FeedbackReason;
use App\Models\Supervisor;
use App\Models\MyProject;
use App\Models\MyProjectBatchEmailSection;
use App\Models\MyProjectDocumentRequirement;
use App\Models\Department;
use App\Models\FundingStatus;
use App\Models\EmailVerificationOtp;
use App\Workexperience;
use App\Institution;
use App\Score;
use Hash;
use DB;
use Session;
use Auth;
use Mail;
Use Carbon\Carbon;


class ModalController extends Controller{

    public function get(Request $req, $name){
        //$user = Auth::user();
        $carbon=new \Carbon\Carbon;

        $data=[
            'name'=>$name,
            'carbon'=>$carbon
        ];

        if($name=="apply_student_proposal"){
           
        }elseif($name=="community_approval"){
            
        }elseif($name=="manage_user"){
            
        }elseif($name=="event_create"){
            
        }elseif($name=="cafe_booking_confirmation"){

        }elseif($name=="cafe_booking_entry_pass"){

        }elseif($name=="manage_community_view"){

        }else $name='default';


        return view("modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::user();
        $carbon=new \Carbon\Carbon;

        if($name=='apply_student_proposal'){ 

        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
