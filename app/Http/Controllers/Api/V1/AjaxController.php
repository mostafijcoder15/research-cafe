<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Publication;
use App\Workexperience;
use App\StudentProposal;
use App\Models\Supervisor;
use App\Models\UniversityAdmin;
use App\Score;
use App\User;
use Illuminate\Support\Facades\Hash;
 

class AjaxController extends Controller
{
  

    public function post(Request $req, $name){

        if($name=="proposal_form_validation"){

            if(empty($req->proposal_id)){
                
                return response(['msg'=>'Please select a proposal to submit'],403);
            }

            if(empty($req->start_date) || empty($req->month)){
                
                return response(['msg'=>'Please select propose start year & month'],403);
            }
            
            $isProfileExists =User::where('id',$req->student_id)->where(function($q){
                $q->where(
                    'is_publication',0
                )->orWhere(
                    'is_work_experience',0
                )->orWhere(
                    'is_education',0
                )->orWhere(
                    'is_test_score',0
                );
            })->exists();


            if($isProfileExists){
                return response(['msg'=>'you didn\'t complete your profile.'],403);
            }


            $isPublicationYes =User::where(
                'id',$req->student_id
            )->where(
                'is_publication',1
            )->first();

            if($isPublicationYes){
                $isPublicationExist = Publication::where(
                    'student_id',$req->student_id
                )->doesntExist();

                if($isPublicationExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }

            $isExperienceYes =User::where(
                'id',$req->student_id
            )->where(
                'is_work_experience',1
            )->first();

            if($isExperienceYes){
                $isWorkExist = Workexperience::where(
                    'student_id',$req->student_id
                )->doesntExist();

                if($isWorkExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }

            $isScoreYes =User::where(
                'id',$req->student_id
            )->where(
                'is_test_score',1
            )->first();

            if($isScoreYes){

                $isScoreExist = Score::where(
                    'student_id',$req->student_id
                )->doesntExist();

                if($isScoreExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }


            $approved_proposal = StudentProposal::where(
                    'student_id',$req->student_id
                )->where(
                    'teacher_id',$req->teacher_id
                )->where(
                    'proposal_id',$req->proposal_id
                )->where(
                    'proposal_submit_status',1
                )->where(
                    'proposal_status',5 // 5=interest;
            )->exists();

            if($approved_proposal){
                return response(['msg'=>'Already Selected proposal has been submitted'],403);
            }

            $awaiting = StudentProposal::where(
                    'student_id',$req->student_id
                )->where(
                    'teacher_id',$req->teacher_id
                )->where(
                    'proposal_id',$req->proposal_id
                )->where(
                    'proposal_submit_status',1
                )->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            )->exists();

            if($awaiting){
                return response(['msg'=>'Application you have submitted that are currently awaiting decisions'],403);
            }

            // $active = StudentProposal::where(
            //         'student_id',$req->student_id
            //     )->where(
            //         'proposal_submit_status',1
            //     )->whereIn(
            //         'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            // )->exists();

            // if($active){
            //     return response(['msg'=>'You have already an active invite that are currently awaiting decision'],403);
            // }

            $is_rejected = StudentProposal::where(
                    'student_id',$req->student_id
                )->where(
                    'teacher_id',$req->teacher_id
                )->where(
                    'proposal_id',$req->proposal_id
                )->where(
                    'proposal_submit_status',1
                )->where(
                    'proposal_status',6 // 6=rejected;
            )->exists();

            if($is_rejected){
                return response(['msg'=>'Your application is rejected. You wont be able to submit this proposal.'],403);
            }

            $currentYear = date('Y');
            $currentMonth = date('m');
            $selectedMonth =$req->month;

            if($currentYear ==$req->start_date && $currentMonth >= $selectedMonth){
                return response(['msg'=>'Current or previous month is not supported'],403);
            }

            return response(['msg'=>'Proposal validation success']);

        }elseif($name=="package_form_validation"){ 
            
            // if($req->package_amount !=50 && $req->package_amount !=100){ 
            if($req->package_amount !=50){ 
                return response(['msg'=>'Please select a package to submit'],403);
            }

            //$user_package_selected = User::find($req->user_id);
            

            // if($req->package_amount ==50){ 
            //     $package_status = 1; 
            // }elseif($req->package_amount ==50){
            //     $package_status = 2; 
            // } 
             
            // if($user_package_selected->suitable_package_status ==1 &&  $package_status ==1){

            //     return response(['msg'=>'Not possible to select downgrade package'],403);
            // }

            // if($user_package_selected->suitable_package_status ==2 &&  $package_status ==1){

            //     return response(['msg'=>'Not possible to downgrade package'],403);
            // }
  

            return response(['msg'=>'package validation success']);

        }elseif($name=="supervisor_sigin_form_validation"){
            
            $generalSupervisor = Supervisor::where('email', $req->email)
            ->where('premium_type', 1) // 1 = general supervisor
            ->first();

            if (!$generalSupervisor) { 
                
                $premiumSupervisor = Supervisor::where('email', $req->email)
                    ->where('premium_type', 0) // 0 = Premium ; 1 = general
                    ->first();

                if (!$premiumSupervisor) {
                    return response(['msg'=>'Unknown Email address!'], 403);
                }else if ($premiumSupervisor->sign_up == 0) {
                    return response(['msg'=>'This account is not yet activated'], 403);
                } elseif ($premiumSupervisor->apply_status == 0) {
                    return response(['msg'=>'Account is still under review.'], 403);  
                }

                if (!Hash::check($req->password, $premiumSupervisor->password)) {
                    return response(['msg' => 'Incorrect password.'], 403);
                } 
                
            }else{ 
                if($req->email != $generalSupervisor->email){
                    return response(['msg'=>'Unknown Email address!'], 403);
                }else if ($generalSupervisor->sign_up == 0) {
                    return response(['msg'=>'This account is not yet activated'], 403);
                }elseif ($generalSupervisor->apply_status == 0) {
                    return response(['msg'=>'Account is still under review.'], 403);  
                }

                if (!Hash::check($req->password, $generalSupervisor->password)) {
                    return response(['msg' => 'Incorrect password.'], 403);
                }
                
            }

            return response(['msg'=>'Supervisor validation Success']);


        }elseif($name=="department_sigin_form_validation"){ 
            
            $admin = UniversityAdmin::where('primary_email',$req->email)->first(); 

            if (empty($req->email) || empty($req->password)) {
                return response(['msg' => 'Email and password are required.'], 403);
            }

            if (!$admin) {  
                return response(['msg'=>'Unknown Email address!'], 403);  
            } 
            
            if ($admin->status == 0) {
                return response(['msg'=>'This account is not yet activated'], 403);
            }  

            if ($req->email != $admin->primary_email) {  
                return response(['msg'=>'Unknown Email address!'], 403);  
            }

            if (!Hash::check($req->password, $admin->password)) {
                return response(['msg' => 'Incorrect password.'], 403);
            }  

            return response(['msg'=>'Department validation Success']);
        }
    }
}
