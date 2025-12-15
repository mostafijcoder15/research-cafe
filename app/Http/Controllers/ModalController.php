<?php

namespace App\Http\Controllers;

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
        $user = Auth::user();
        $carbon=new \Carbon\Carbon;

        $data=[
            'name'=>$name,
            'carbon'=>$carbon
        ];

        if($name=="apply_student_proposal"){
            $student =Auth::user();
            $data['teacher'] = Supervisor::find($req->t_id);
            $data['student'] = User::find($student->id);
            $data['proposal']= Proposal::where('student_id',$user->id)->get();
        }elseif($name=="update_student_proposal"){
            $data['std_proposal'] =StudentProposal::find($req->id);
            $data['teacher'] = Supervisor::find($req->teacher_id);
            $data['student'] = User::find($req->student_id);
            $data['proposal']= Proposal::where('student_id',$req->student_id)->get();
            $data['years']=range((int)date('Y'), date('Y')+1);

        }elseif($name=="view_apply_proposal"){
            $data['user'] =Auth::user();
            $data['std_proposal'] =StudentProposal::find($req->id);

        }elseif($name=="view_proposal_document"){
            $data['proposal']= Proposal::where(
                    'student_id',$user->id
                )->where(
                    'id',$req->id
                )->first();

        }elseif($name=="student_personal_info_update"){
            $data['student'] = User::find($req->id); 
            $data['countries'] = Country::where('status',1)->orderBy('name','ASC')->get();
            
        }elseif($name=="student_email_change"){
            $data['student'] = User::find($req->id);
            
            $pendingVerifiyOtp= EmailVerificationOtp::where('user_id', $data['student']->id) 
                ->where('user_type','applicant')
                ->orderBy('id','desc')
                ->first();

            $data['newEmail'] = $pendingVerifiyOtp->email ?? '';
            
            if ($pendingVerifiyOtp &&
                $pendingVerifiyOtp->expires_at &&
                \Carbon\Carbon::now()->lt($pendingVerifiyOtp->expires_at) &&
                $pendingVerifiyOtp->is_verified == 0
            ) {
                $pendingVerifiyOtp = true; // OTP is still valid and unverified
            } else {
                $pendingVerifiyOtp = false; // OTP is expired or verified
            }

            $data['pendingVerifiyOtp'] = $pendingVerifiyOtp;

        }elseif($name=="student_password_change"){
            $data['student'] = User::find($req->id);
        }elseif($name=="add_destination"){

        }elseif($name=="add_doc_required"){
            $data['std_proposal']=StudentProposal::find($req->id);
        }elseif($name=="edit_doc_required"){
            $data['requirements']=Requirement::find($req->id);
        }elseif($name=="view_requirement_document"){
            $data['requirements']=Requirement::find($req->id);
        }elseif($name=="profile_setting"){

        }elseif($name=="apply_find_supervisor"){
            $data['supervisor'] =Supervisor::find($req->id);

        }elseif($name=="quick_apply_invite_form"){
            $data['supervisor'] =Supervisor::find($req->id);
        }elseif($name=="apply_find_a_project"){
            $applyProject = MyProject::find($req->id); 
            $currentDate = \Carbon\Carbon::now()->startOfDay();  
            $deadlineDate = \Carbon\Carbon::parse($applyProject->deadline_date)->startOfDay(); 
            $data['daysLeft'] = $currentDate->diffInDays($deadlineDate, false);  
            $data['applyProject'] = $applyProject;

        }elseif($name=="select_suitable_package"){

        }elseif($name=="view_my_project_description"){
            $data['projectDescription'] = MyProjectBatchEmailSection::where('my_project_id',$req->id)
                ->orderBy('id','ASC')
                ->get();

        }elseif($name=="view_project_requirement_document"){
            $data['myRequirementsDoc'] = MyProjectDocumentRequirement::find($req->id);
        }elseif($name=="login_to_apply"){

        }elseif($name=="project_wise_application"){  
            $data['project'] = model('MyProject')::find($req->id);
        }elseif($name=="upload_project_proposal_document"){
            $data['proposal'] = Proposal::find($req->proposal_id);
			$data['departments'] = Department::where('status',1)->orderBy('name','ASC')->get();
            $data['fundingStatus'] = FundingStatus::where('status',1)->orderBy('f_name','ASC')->get();
            
        }else $name='default';


        return view("modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        $user=Auth::user();
        $carbon=new \Carbon\Carbon;

        if($name=='apply_student_proposal'){

            $new_rules=[
                'proposal_id'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules,[
                'proposal_id.required'=>'Please select a proposal to submit',
                'startdate'=>'required',
                'startmonth'=>'required',
            ]);

            if($validator->fails()){

                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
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


            $awaiting = StudentProposal::where(
                'student_id',$req->student_id
            )->where(
                'proposal_id',$req->proposal_id
            )->where(
                'teacher_id',$req->teacher_id
            )->where(
                'proposal_submit_status',1
            )->whereIn(
                'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            )->exists();

            if($awaiting){
                return response(['msg'=>'Application you have submitted that are currently awaiting decisions'],403);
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
                return response(['msg'=>'Application you have submitted that are approved'],403);
            }

            $active = StudentProposal::where(
                'student_id',$req->student_id
            )->where(
                'proposal_submit_status',1
            )->whereIn(
                'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            )->exists();

            if($active){
                return response(['msg'=>'You have already an active invite that are currently awaiting decision'],403);
            }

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
            $selectedMonth =$req->startmonth;

            if($currentYear ==$req->startdate && $currentMonth >= $selectedMonth){
                return response(['msg'=>'Current or previous month is not supported'],403);
            }

            $student_proposal =new StudentProposal;
            $student_proposal->student_id =$req->student_id;
            $student_proposal->teacher_id =$req->teacher_id;
            $student_proposal->proposal_id =$req->proposal_id;
            $student_proposal->start_year =$req->startdate;
            $student_proposal->start_month =$req->startmonth;
            $student_proposal->preferred_start_date =$req->startdate.'-'.$req->startmonth.'-'.'01';
            $student_proposal->student_apply_ref =studentRefNoGenerate();
            $student_proposal->proposal_submit_status = 1;
            $student_proposal->draft_status =1;
            $student_proposal->submitted_date = now();
            $student_proposal->created_by =$req->student_id;
            $student_proposal->save();

            $student_data =User::find($req->student_id);
            if($student_data){
                $student_data->freez_profile =1;
                $student_data->update();
            }


            $teacher =Supervisor::find($req->teacher_id);
            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first(); 

            $premium = " ";
            if($student_proposal->payment_status ==1){
                $premium = 'Premium';
            }

			if($student_data){
				$data['name'] = $student_data->first_name.' '.$student_data->last_name;
				$data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                //$data['submission_date'] = $student_data->created_at;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['receive_email']=$student_data->email;
				$data['proposal_title'] = $proposal->title;
                $data['proposal_type']= 'proposal';
                $data['proposalDetails'] = $proposal;
                $data['premium']=$premium;
				$user_mail =$student_data->email;
				$from = 'notification@researchadmission.com';
				Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
					$message->from($from);
					$message->to($user_mail)->subject('Research Admission (Apply Ref: ' .$student_proposal->student_apply_ref. ') - Application submission confirmation');
				});

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$user));

			}

             if($teacher){
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                // $data['university'] = $teacher->university;
                $data['university'] = $university;
                $data['std_name'] = $user->first_name.' '.$user->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['premium']=$premium;
                $data['submission_date']=$student_proposal->submitted_date;
                $data['receive_email']=$teacher->email;
				$user_mail =$teacher->email;
				$from = 'notification@researchadmission.com';
				Mail::send('email.teacher_proposal_email',$data, function ($message) use ($user_mail,$from) {
					$message->from($from);
					$message->to($user_mail)->subject('New Proposal Received - Action Required');
				});

                \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$user));

             }


            return response(['msg'=>'Proposal send successfully.']);

        }elseif($name=="update_student_proposal"){

            $user = Auth::user();

            $new_rules=[
                'proposal_id'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules,[
                'proposal_id.required'=>'Please select a proposal to submit',
                'startdate'=>'required',
                'startmonth'=>'required',
            ]);

            if($validator->fails()){

                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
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

            $active = StudentProposal::where(
                    'student_id',$req->student_id
                )->where(
                    'proposal_submit_status',1
                )->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            )->exists();

            if($active){
                return response(['msg'=>'You have already an active invite that are currently awaiting decision'],403);
            }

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
            $selectedMonth =$req->startmonth;

            if($currentYear ==$req->startdate && $currentMonth >= $selectedMonth){
                return response(['msg'=>'Current or previous month is not supported'],403);
            }

            // $payment = StudentProposal::where(
            //         'id',$req->id
            //     )->whereNotNull(
            //         'payment_amount'
            //     )->whereIn(
            //         'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            // )->exists();

            // if($payment){
            //     return response(['msg'=>'This application requires a fees.'],403);
            // }


            $student_proposal =StudentProposal::find($req->id);
            $student_proposal->proposal_id =$req->proposal_id;
            $student_proposal->start_year =$req->startdate;
            $student_proposal->start_month =$req->startmonth;
            $student_proposal->preferred_start_date =$req->startdate.'-'.$req->startmonth.'-'.'01';
            $student_proposal->student_apply_ref =studentRefNoGenerate();
            $student_proposal->proposal_submit_status = 1;
            $student_proposal->submitted_date = now();
            $student_proposal->created_by =$req->student_id;
            $student_proposal->draft_status =1; // Q-Form
            $student_proposal->update();


            $exp_date_update = ReferUser::find($student_proposal->invite_id);
            if($exp_date_update){
                $exp_date_update->invitaion_exp_date = NULL;
                $exp_date_update->update();
            }

            $student_data =User::find($req->student_id);
            if($student_data){
                $student_data->freez_profile =1;
                $student_data->update();
            }

            $teacher =Supervisor::find($student_proposal->teacher_id);

            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }

			if($student_data){
				$data['name'] = $student_data->first_name.' '.$student_data->last_name;
				$data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['receive_email']=$student_data->email;
                //$data['proposalDetails'] = $proposal;
                $data['proposal_type']= 'proposal';
				$user_mail =$student_data->email;
				$from = 'notification@researchadmission.com';
				Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
					$message->from($from);
					$message->to($user_mail)->subject('Apply Ref:' .$student_proposal->student_apply_ref. '- Proposal has been submitted successfully ');
				});

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$user));
			}

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();


            $registered_supervisor = $teacher->sign_up;

            if($registered_supervisor == 1){
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['submission_date']=$student_proposal->submitted_date;
                $data['receive_email']=$teacher->email;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.teacher_proposal_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('New Proposal Received - Action Required');
                });

                \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));

            }else{
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['apply_ref'] = $student_proposal->student_apply_ref;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['submission_date']=$student_proposal->submitted_date;
                $data['application_id']=$student_proposal->id;
                $data['receive_email']=$teacher->email;
                $student_name = $student_data->first_name.' '.$student_data->last_name;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.direct_supervisor_email',$data, function ($message) use ($user_mail,$from,$student_name) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Action Required : Research Admission – New proposal received");
                });
            }


            return response(['msg'=>'Successfully updated.']);

        }elseif($name=="add_doc_required"){
            $user=auth_user();

            $new_rules=[
                'others'=>'required|array',
                'others.*.requirement_title'=>'required',
            ];
            $validator=\Validator::make($req->all(),$new_rules,[
                'others.*.requirement_title.required'=>'Please!, fill-up all requirement field.'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $std_proposal=StudentProposal::find($req->id);

            foreach($req->others as $row){
                   Requirement::create([
                    'std_proposal_id'=>$std_proposal->id,
                    'requirement_title'=>$row['requirement_title'],
                    'need_upload'=>$row['need_upload'],
                    'created_by'=>$user->id
                ]);
            }

            return response([
                'msg'=>'Successfully Saved.'
            ]);

        }elseif($name=="edit_doc_required"){
            $requirements=Requirement::find($req->id);
            $requirements->requirement_title =$req->requirement_title;
            $requirements->need_upload =$req->need_upload;
            $requirements->update();

            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="send_email_document_information"){

            $data['teacher']=Supervisor::find($req->teacher_id);
            $data['student']=User::find($req->student_id);
            $data['std_proposal']=StudentProposal::find($req->id);
            $data['doc_requirement_list']=Requirement::where('std_proposal_id',$req->id)->get();
            $student =$data['student'];
            $user_mail = $student->email;
            $data['receive_email']=$student->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.send_email_document_information',$data, function ($message) use ($user_mail,$from) {
                $message->from($from);
                $message->to($user_mail)->subject('Further Information Required');
            });

            return response(
                ['msg'=>'Send email successfully.']
            );

        }elseif($name=="apply_find_supervisor"){

            $student = \Auth::user();

            $supervisor =Supervisor::find($req->id);

            $refer_user_exists =ReferUser::where(
                'teacher_id', $req->id
            )->where(
                'student_id',$student->id
            )->where(
                'email',$student->email
            )->exists();

            if($refer_user_exists){

                $isPending =ReferUser::where(
                    'teacher_id', $req->id
                )->where(
                    'student_id',$student->id
                )->where(
                    'email',$student->email
                )->where(
                    'invitaion_exp_date','>',$carbon->now()
                )->where(
                    'invited_status',0
                )->exists();

                if($isPending){
                    return response(
                        ['msg'=>'This applicant already has an active invite'],403
                    );
                }

                $is_student_proposal_exists =StudentProposal::where(
                    'teacher_id',$req->id
                )->where(
                    'student_id',$student->id
                )->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
                )->exists();

                if($is_student_proposal_exists){
                    return response(
                        ['msg'=>'You already have an active application'],403
                    );
                }


                $over_expired_date =ReferUser::where(
                    'teacher_id', $req->id
                )->where(
                    'student_id',$student->id
                )->where(
                    'email',$student->email
                )->where(
                    'invitaion_exp_date','<',$carbon->now()
                )->exists();

                if($over_expired_date){
                    $refer =ReferUser::where(
                        'teacher_id', $req->id
                    )->where(
                        'student_id',$student->id
                    )->where(
                        'email',$student->email
                    )->where(
                        'invitaion_exp_date','<',$carbon->now()
                    )->where(
                        'invited_status',0
                    )->first();

                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$req->id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =1; // 1=Apply; 2=QApply
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->update();

                }else{
                    $refer =new ReferUser;
                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$req->id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =1; // 1=Apply; 2=QApply
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->save();

                }

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',NULL));
                }


            }else{
                //info('ok');
                $refer =new ReferUser;
                $refer->name =$student->first_name .''. $student->last_name;
                $refer->email =$student->email;
                $refer->student_id =$student->id;
                $refer->teacher_id =$req->id;
                $refer->q_form_status =3;
                $refer->invited_status =0;
                $refer->find_apply_status =1; // 1=Apply; 2=QApply
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',NULL));
                }

            }

            return response(['msg'=>'Saved successfully.']);

        }elseif($name=="quick_apply_invite_form"){

            $new_rules=[
                'payment_amount'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules,[
                'payment_amount.required'=>'Please select a package to proceed',
            ]);

            if($validator->fails()){

                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $student = \Auth::user();
            $supervisor =Supervisor::find($req->id);

            $select_package =$req->payment_amount;
            if($select_package ==100){
                $package =1; // 10 days decision : £100
            }elseif($select_package==50){
                $package =2; //20 days decision : £50
            }else{
                $package =3; //30 days decision : £30
            }

            $refer_user_exists =ReferUser::where(
                'teacher_id', $req->id
            )->where(
                'student_id',$student->id
            )->where(
                'email',$student->email
            )->exists();

            if($refer_user_exists){

                $isPending =ReferUser::where(
                    'teacher_id', $req->id
                )->where(
                    'student_id',$student->id
                )->where(
                    'email',$student->email
                )->where(
                    'invitaion_exp_date','>',$carbon->now()
                )->where(
                    'invited_status',0
                )->exists();

                if($isPending){
                    return response(
                        ['msg'=>'This applicant already has an active invite'],403
                    );
                }

                $is_student_proposal_exists =StudentProposal::where(
                    'teacher_id',$req->id
                )->where(
                    'student_id',$student->id
                )->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
                )->exists();

                if($is_student_proposal_exists){
                    return response(
                        ['msg'=>'You already have an active application'],403
                    );
                }


                $over_expired_date =ReferUser::where(
                    'teacher_id', $req->id
                )->where(
                    'student_id',$student->id
                )->where(
                    'email',$student->email
                )->where(
                    'invitaion_exp_date','<',$carbon->now()
                )->exists();

                if($over_expired_date){
                    $refer =ReferUser::where(
                        'teacher_id', $req->id
                    )->where(
                        'student_id',$student->id
                    )->where(
                        'email',$student->email
                    )->where(
                        'invitaion_exp_date','<',$carbon->now()
                    )->where(
                        'invited_status',0
                    )->first();

                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$req->id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =2; // 1=Apply; 2=QApply
                    $refer->payment_amount =$req->payment_amount;
                    $refer->package_status =$package;
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->update();

                }else{
                    $refer =new ReferUser;
                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$req->id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =2; // 1=Apply; 2=QApply
                    $refer->payment_amount =$req->payment_amount;
                    $refer->package_status =$package;
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->save();

                }

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',NULL));
                }


            }else{
                $refer =new ReferUser;
                $refer->name =$student->first_name .''. $student->last_name;
                $refer->email =$student->email;
                $refer->student_id =$student->id;
                $refer->teacher_id =$req->id;
                $refer->q_form_status =3;
                $refer->invited_status =0;
                $refer->find_apply_status =2; // 1=Apply; 2=QApply
                $refer->payment_amount =$req->payment_amount;
                $refer->package_status =$package;
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                }

            }

            return response(['msg'=>'Package saved successfully.']);

        }elseif($name=="apply_find_a_project_old"){
            
            $student = \Auth::user();
            $supervisor = Supervisor::find($req->teacher_id);

            $referUserQuery  = ReferUser::where('teacher_id', $supervisor->id)
                ->where('student_id', $student->id)
                ->where('email', $student->email); 

            $referUserExists = $referUserQuery->exists();

            if ($referUserExists) {
                $isPending = $referUserQuery->where('invitaion_exp_date', '>', $carbon->now())
                    ->where('invited_status', 0)
                    ->exists();

                if ($isPending) {
                    return response(['msg' => 'This applicant already has an active invite'], 403);
                }

                $isStudentProposalExists = StudentProposal::where('teacher_id', $supervisor->id)
                    ->where('student_id', $student->id)
                    ->whereIn('proposal_status', [1, 2, 3, 4]) // 1 = New; 2 = In Review; 3 = Push; 4 = Hold;
                    ->exists();

                if ($isStudentProposalExists) {
                    return response(['msg' => 'You already have an active application'], 403);
                } 

                $overExpiredDateQuery  = $referUserQuery->where( 'invitaion_exp_date','<',$carbon->now());

                if($overExpiredDateQuery->exists()){
                    $refer = $overExpiredDateQuery->where(
                        'invited_status',0
                    )->first();

                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$supervisor->id;
                    $refer->project_id =$req->project_id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->update();

                }else{
                    $refer =new ReferUser;
                    $refer->name =$student->first_name .''. $student->last_name;
                    $refer->email =$student->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$supervisor->id;
                    $refer->project_id =$req->project_id;
                    $refer->q_form_status =3;
                    $refer->invited_status =0;
                    $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->save();

                }

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                }
            }else{
                $refer =new ReferUser;
                $refer->name =$student->first_name .''. $student->last_name;
                $refer->email =$student->email;
                $refer->student_id =$student->id;
                $refer->teacher_id =$supervisor->id;
                $refer->project_id =$req->project_id;
                $refer->q_form_status =3;
                $refer->invited_status =0;
                $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',NULL));
                }
            }
            return response(['msg' => 'Succesfully saved'], 200);
            
        }elseif($name=="apply_find_a_project"){

            $student = \Auth::user();
            $supervisor = Supervisor::find($req->teacher_id); 

            $project = model('MyProject')::find($req->project_id);
                
            $referUserExists = ReferUser::query()
                ->where('project_id', $req->project_id)
                ->where('teacher_id', $supervisor->id)
                ->where('student_id', $student->id)
                ->where('email', $student->email)
                ->exists();

            if ($referUserExists) {    
                return response(['msg' => 'This applicant already has an active invite'], 403);  
            }else{
                $refer =new ReferUser;
                $refer->name =$student->first_name .''. $student->last_name;
                $refer->email =$student->email;
                $refer->student_id =$student->id;
                $refer->teacher_id =$supervisor->id;
                $refer->project_id =$req->project_id;
                $refer->q_form_status =3;
                $refer->invited_status =0;
                $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save(); 
    
                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',$project));
                }
            } 
            
            return response(['msg' => 'Succesfully saved'], 200);
            
        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
