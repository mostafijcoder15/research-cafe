<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\User;
use App\Models\MarketCountry;
use App\Models\University;
use App\Models\Department;
use App\Models\ReferUser;
use App\Models\ResearchInterest;
use App\Models\Requirement;
use App\Models\Publication;
use App\Models\Supervisor;
use App\Models\RequirementComment;
use App\Models\MyProjectDocumentRequirement;
use App\Models\ResearchCafe;
use App\Models\MyProject;
use App\Models\EmailVerificationOtp;
use App\Models\ResearchProjectKeyword;
use App\Models\SavedAdvert;
use App\Models\Contact;
use App\Models\PaymentReference;
use App\StudentProposal;
use App\Proposal;
use App\Institution;
use App\Score;
use App\Workexperience;
use Carbon\Carbon;
use Session;
use Mail;
use Auth;
use Hash;
use DB;
use Illuminate\Support\Str;
use Stripe;


class AjaxController extends Controller
{
    public function get($name, Request $req)
	{
		if($name=='available_ref_no_search') {

		}elseif(empty($name)){
            return response([
            'msg'=>'Invalid request please insert correct value!.'
            ], 403);
        }
	}

	public function post($name, Request $req)
	{
        $carbon=new \Carbon\Carbon;

		if($name=="update_profile"){

            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
                'university_id'=>'required',
                'department'=>'required',
                'designation'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data = User::find($req->id);
            $data->first_name =$req->first_name;
            $data->last_name =$req->last_name;
            $data->university_id =$req->university_id;
            $data->university_name =NULL;
            $data->department =$req->department;
            $data->others_department =NULL;
            $data->designation =$req->designation;
            $data->update();

            return response(
                ['msg'=>'Saved successfully.']
            );
        }elseif($name=="save_student_refer_friend"){
            $user =Auth::user();
            $validator=\Validator::make($req->all(), [
                'name'=>'required',
                'email'=>'required|email|max:255'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $std_proposal =StudentProposal::where(
                'student_id',$user->id
            )->where(
                'proposal_submit_status',1
            )->first();

            if(empty($std_proposal)){
                return response(
                    ['msg'=>'Sorry! you have to submit a proposal first.'],403
                );
            }

            $user_data = new User;
            $user_data->first_name = $req->name;
            $user_data->email =$req->email;
            $user_data->invitation_date =now();
            $user_data->user_type =1;
            $user_data->register_type =6; // 6= student refer a friend  for a application proposal
            $user_data->created_by =$user->id;
            $user_data->save();

            $refer =new ReferUser;
            $refer->name =$req->name;
            $refer->email =$req->email;
            $refer->student_id =$user->id;
            $refer->teacher_id =$std_proposal->teacher_id;
            $refer->save();

            if($refer->save()){
                $data['name'] = $refer->name;
                $data['teacher_id'] = $refer->teacher_id;
                $data['student_id'] = $user_data->id;
                $data['std_email'] = $refer->email;
                $data['applicant_name'] = $user->first_name.' '.$user->last_name;
                $data['receive_email']=$refer->email;
                $user_mail = $refer->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.refer_a_friend_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('Recommendation - Research Admission Platform for Finding a Research Supervisor.');
                });
            }

            return response(
                ['msg'=>'Saved successfully.']
            );
        }elseif($name=="student_q_form"){

            $validator=\Validator::make($req->all(), [
                'name'=>'required|max:50|regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u',
                'email'=>'required|email|max:255'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }


            $isNotVerified =User::where(
                'email',$req->email
            )->where(
                'email_verification',0
            )->first();

            if($isNotVerified){
                return response(
                    ['msg'=>'You have already an invitation'],403
                );
            }

            $applicant_exists =User::where(
                'email',$req->email
            )->first();

            $student =User::where('email',$req->email)->first();
            $supervisor =Supervisor::find($req->id);

            if($applicant_exists){
                // if Not Interest or Not Rejected


                $refer_user_exists =ReferUser::where(
                    'teacher_id', $req->id
                )->where(
                    'student_id',$student->id
                )->where(
                    'email',$req->email
                )->exists();

                if($refer_user_exists){

                    $isPending =ReferUser::where(
                        'teacher_id', $req->id
                    )->where(
                        'student_id',$student->id
                    )->where(
                        'email',$req->email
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
                        'email',$req->email
                    )->where(
                        'invitaion_exp_date','<',$carbon->now()
                    )->exists();

                    if($over_expired_date){
                        $refer =ReferUser::where(
                            'teacher_id', $req->id
                        )->where(
                            'student_id',$student->id
                        )->where(
                            'email',$req->email
                        )->where(
                            'invitaion_exp_date','<',$carbon->now()
                        )->where(
                            'invited_status',0
                        )->first();

                        $refer->name =$req->name;
                        $refer->email =$req->email;
                        $refer->student_id =$student->id;
                        $refer->teacher_id =$req->id;
                        $refer->q_form_status =1;
                        $refer->invited_status =0;
                        $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                        $refer->update();

                    }else{
                        $refer =new ReferUser;
                        $refer->name =$req->name;
                        $refer->email =$req->email;
                        $refer->student_id =$student->id;
                        $refer->teacher_id =$req->id;
                        $refer->q_form_status =1;
                        $refer->invited_status =0;
                        $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                        $refer->save();

                    }

                    if($student){
                        \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                    }


                }else{
                    $refer =new ReferUser;
                    $refer->name =$req->name;
                    $refer->email =$req->email;
                    $refer->student_id =$student->id;
                    $refer->teacher_id =$req->id;
                    $refer->q_form_status =1;
                    $refer->invited_status =0;
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->save();

                    if($student){
                        \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                    }

                }

            }else{
                $user_data =new User;
                $user_data->first_name =$req->name;
                $user_data->email =$req->email;
                $user_data->user_type =1;
                $user_data->status =0;
                $user_data->register_type =3; // 1=invitation ; 2= landing/wishlish; 3 =q_form ; 4=student_wishlist
                $user_data->invitation_date =now();
                $user_data->save();


                $refer =new ReferUser;
                $refer->name =$req->name;
                $refer->email =$req->email;
                $refer->student_id =$user_data->id;
                $refer->teacher_id =$req->id;
                $refer->q_form_status =1;
                $refer->invited_status =0;
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                }


            }

            $teacher = Supervisor::find($refer->teacher_id);

            if($teacher->others_department){
                $department =$teacher->others_department;
            }else{
                $department = cn($teacher,'department_name.name','');
            }

            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }


            $data['name'] = $refer->name;
            $data['student_id'] = $refer->student_id;
            $data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
            $data['arn'] = $teacher->ref_no;
            $data['designation'] = $teacher->designation;
            $data['department'] = $department;
            $data['university'] = $university;
            $data['email'] =$refer->email;
            $data['receive_email']=$refer->email;
            $user_mail = $refer->email;
            $teacher_name = $data['teacher'];
            $from = 'notification@researchadmission.com';

            Mail::send('email.q_form_email',$data, function ($message) use ($user_mail,$from,$teacher_name) {
                $message->from($from);
                $message->to($user_mail)->subject("{$teacher_name} has invited you to submit your proposal for pre-screening");
            });
            return response(
                ['msg'=>'Saved successfully.']
            );
        }elseif($name=="q_apply_wishlist_registration_save"){

            $new_rules=[
                'first_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'last_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'nationality'=>'required',
                'dob'=>'required',
                'gender'=>'required',
                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
                'password_confirmation'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules, [
                'first_name.required'=>'First name field is required.',
                'last_name.required'=>'Last name field is required.',
                'nationality.required'=>'Nationality field is required',
                'dob.required'=>'Date of birth field is required.',
                'gender.required'=>'Gender field is required',
                'password.required'=>'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'password_confirmation.required'=>'Confirm password field is required',
            ], [
                'password.regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'first_name.regex' => 'The first name may only contain letters, spaces, hyphens, and apostrophes.',
                'last_name.regex' => 'The last name may only contain letters, spaces, hyphens, and apostrophes.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $token =Str::random(64);

            $isSignUp = User::where(
                'id',$req->id
            )->where(
                'sign_up',1
            )->first();


            if($isSignUp){
               return response(
                ['msg'=>'You are already registered.'], 403

                );
            }

            $user_data = User::find($req->id);
            $user_data->first_name =$req->first_name;
            $user_data->last_name =$req->last_name;
            $user_data->first_name =$req->first_name;
            $user_data->nationality =$req->nationality;
            $user_data->dob =\Carbon\Carbon::parse($req->dob)->format('Y-m-d');
            $user_data->gender =$req->gender;
            $user_data->password =Hash::make($req->password);
            $user_data->status =0;
            $user_data->sign_up =1;
            $user_data->registered_date =now();
            //$user_data->email_verification=1;
            $user_data->remember_token=$token;
            //$user_data->email_verified_at=now();
            $user_data->update();


            $data['name'] = $user_data->first_name .' '.$user_data->last_name;
            $data['token']=$token;
            $data['receive_email']=$user_data->email;
            $user_mail = $user_data->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.q_apply_wishlist_registration_email',$data, function ($message) use ($user_mail,$from) {
                $message->from($from);
                $message->to($user_mail)->subject('Email Verification Required: Complete your Registration');
            });

            return response(
                ['msg'=>'Successfully saved. Please check your email for verify.']
            );

        }elseif($name=="invite_applicant_signup_save"){

            $new_rules=[
                'first_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'last_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'nationality'=>'required',
                'dob'=>'required',
                'gender'=>'required',
                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
                'password_confirmation'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules, [
                'first_name.required'=>'First name field is required.',
                'last_name.required'=>'Last name field is required.',
                'nationality.required'=>'Nationality field is required',
                'dob.required'=>'Date of birth field is required.',
                'gender.required'=>'Gender field is required',
                'password.required'=>'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'password_confirmation.required'=>'Confirm password field is required',
            ], [
                'password.regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'first_name.regex' => 'The first name may only contain letters, spaces, hyphens, and apostrophes.',
                'last_name.regex' => 'The last name may only contain letters, spaces, hyphens, and apostrophes.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $token =Str::random(64);

            $isSignUp = User::where(
                'id',$req->id
            )->where(
                'sign_up',1
            )->first();


            if($isSignUp){

               return response(
                ['msg'=>'You are already registered.'], 403

                );
            }

            $user_data = User::find($req->id);
            $user_data->first_name =$req->first_name;
            $user_data->last_name =$req->last_name;
            $user_data->first_name =$req->first_name;
            $user_data->nationality =$req->nationality;
            $user_data->dob =\Carbon\Carbon::parse($req->dob)->format('Y-m-d');
            $user_data->gender =$req->gender;
            $user_data->password =Hash::make($req->password);
            $user_data->status =0;
            $user_data->sign_up =1;
            $user_data->registered_date =now();
            //$user_data->email_verification=1;
            $user_data->remember_token=$token;
            //$user_data->email_verified_at=now();
            $user_data->update();


            $data['name'] = $user_data->first_name .' '.$user_data->last_name;
            $data['token']=$token;
            $data['receive_email']=$user_data->email;
            $user_mail = $user_data->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.invite_applicant_signup_verify_email',$data, function ($message) use ($user_mail,$from) {
                $message->from($from);
                $message->to($user_mail)->subject('Email Verification Required: Complete your Registration');
            });

            return response(
                ['msg'=>'Successfully saved. Please check your email for verify.']
            );
        }elseif($name=="delete_doc_required"){
            $requirements=Requirement::find($req->delete_id);
            $requirements->delete();
            return response([
                'msg'=>'Deleted Successfully.'
            ]);
        }elseif($name=="document_required_upload_save"){

            $rules=[
                'id'=>'required',
                'document_file' => 'required',
            ];

            $validator=\Validator::make($req->all(), $rules);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data=Requirement::find($req->id);
            $std_ref = StudentProposal::find($data->std_proposal_id);

            if($req->document_file){
                $destinationPath =   public_path('/uploads/required_doc');
                $file = $req->document_file;
                $ext = $file->getClientOriginalExtension();
                $fileName = 'document_file_'.$std_ref->student_apply_ref.'.'.$ext;
                if(file_exists($destinationPath.'/'.$fileName)){
                    @unlink($destinationPath.'/'.$fileName);
                }
                $file->move($destinationPath, $fileName);

                $data->document_file = $fileName;

            }

            $data->update();

            return response([
                'msg'=>'Successfully uploaded.'
            ]);

        }elseif($name=="update_applicant_proposal"){
            $user=auth_user();

            if(empty($req->project_id)){
                $validator=\Validator::make($req->all(), [
                    'title'=>'required',
                    'methology'=>'required',
                    'department'=>'required',
                ]);
            }else{
                $validator=\Validator::make($req->all(), [
                    'title'=>'required',
                    'documentfile'=>'required|mimes:pdf,docx',
                ], [
                    'title.required' => 'The file is required.',
                    'documentfile.required' => 'Proposal document file is required.',
                    'documentfile.mimes' => 'Only PDF and Word documents are allowed.',
                ]);
            }

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $proposal =Proposal::find($req->edit_id);
            $proposal->title =$req->title;
            $proposal->methology= $req->methology;
            $proposal->department= $req->department;
            $proposal->status= $req->funding_status;

            if(!empty($req->document_file)){
                if($proposal->document_file){
                    delete_aws_media($proposal->document_file);
                }
            }

            if($req->documentfile instanceof \Illuminate\Http\UploadedFile){

                $file=$req->documentfile;
                $ext=$file->getClientOriginalExtension();

                if($ext=='docx' || $ext=='doc'){

                    $domPdfPath = base_path('vendor/dompdf/dompdf');
                    \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);
                    \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');
                    $Content=\PhpOffice\PhpWord\IOFactory::load($file->getPathName());
                    $PDFWriter=\PhpOffice\PhpWord\IOFactory::createWriter($Content,'PDF');

                    $rand_file_name=uniqid().'.pdf';

                    //$PDFWriter->save(public_path("tmp_files/{$rand_file_name}")); // local
                    $PDFWriter->save(modified_public_path("tmp_files/{$rand_file_name}"));

                    //$new_file = new \Illuminate\Http\UploadedFile(public_path("tmp_files/{$rand_file_name}"), $rand_file_name); //local
                    $new_file = new \Illuminate\Http\UploadedFile(modified_public_path("tmp_files/{$rand_file_name}"), $rand_file_name);

                    $media=upload_aws_media($new_file,[
                       'model' =>get_class($proposal),
                       'model_id'=>$proposal->id,
                       'document_type'=>'applicant_proposal_document'
                    ]);

                    $proposal->document_file=$media->id;

                 }else{

                    $media=upload_aws_media($req->documentfile,[
                        'model' =>get_class($proposal),
                        'model_id'=>$proposal->id,
                        'document_type'=>'applicant_proposal_document'
                    ]);

                   $proposal->document_file=$media->id;

                 }
            }

            $proposal->update();

            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="edit_register_teacher_save"){
            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
                'university'=>'required',
                'department'=>'required',
                'designation'=>'required',
                'destination'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user_data = User::find($req->edit_id);
            $user_data->first_name =$req->first_name;
            $user_data->last_name =$req->last_name;
            $user_data->university_id =$req->university;
            $user_data->university_name = NULL;
            $user_data->department =$req->department;
            $user_data->others_department = NULL;
            $user_data->designation =$req->designation;
            $user_data->nationality =$req->destination;
            $user_data->update();
            return response(
                ['msg'=>'Successfully updated.']
            );
        }elseif($name=="landing_invitation_email_send"){
            $user_data =User::find($req->id);
            $user_data->invitation_date =now();
            $user_data->update();

            if($user_data->update()){
                $data['name'] = $user_data->first_name .' '.$user_data->last_name;
                $data['receive_email']=$user_data->email;
                $user_mail = $user_data->email;
                $data['teacher_id'] = $user_data->id;
                $data['email'] = $user_data->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.invitation_to_supervisor_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('Manage Doctoral Applicants with Ease - You’re invited!');
                });
            }

            return response(
                ['msg'=>'Invitation sent successfully.']
            );


        }elseif($name=="delete_research_info"){
            $user=Auth::guard('teacher')->user();
            $data =ResearchInterest::find($req->delete_id);
            $data->delete();
            return response([
                'msg'=>'Successfully Deleted'
            ]);
        }elseif($name=="edit_research_save"){
            $user=Auth::guard('teacher')->user();
            $validator=\Validator::make($req->all(), [
                'research'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data =ResearchInterest::find($req->edit_id);
            $data->research =$req->research;
            $data->update();
            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="add_proposal_publication"){
            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'publication'=>'required',
                'status'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data =new Publication;
            $data->student_id = $student->id;
            $data->publication = $req->publication;
            $data->journal_name = $req->journal_name;
            $data->status = $req->status;
            $data->save();
            return response([
                'msg'=>'Successfully saved.'
            ]);
        }elseif($name=="update_publication"){
            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'publication'=>'required',
                'status'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data =Publication::find($req->edit_id);
            $data->student_id  = $student->id;
            $data->publication = $req->publication;
            $data->journal_name = $req->journal_name;
            $data->status = $req->status;
            $data->update();
            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="delete_publication_info"){
            $data =Publication::find($req->delete_id);
            $data->delete();
            return response([
                'msg'=>'Successfully deleted.'
            ]);
        }elseif($name=="is_attended_conference_status"){

            $data =User::find($req->uid);
            if($req->checked =='yes'){
                $data->is_attended_conference =1; // 1=yes
            }else{
                $data->is_attended_conference =2; // 2=no
            }

            $data->update();

            return response([
                'msg'=>'Successfully saved.'
            ]);

        }elseif($name=="work_experience_status_update"){
            $data =User::find($req->uid);
            if($req->value =='yes'){
                $data->is_work_experience =1; // 1=yes
            }else{
                $data->is_work_experience =2; // 2=no
            }

            $data->update();

            return response([
                'msg'=>'Successfully saved.'
            ]);
        }elseif($name=="publication_status_update"){
            $data =User::find($req->uid);
            if($req->value =='yes'){
                $data->is_publication =1; // 1=yes
            }else{
                $data->is_publication =2; // 2=no
            }

            $data->update();

            return response([
                'msg'=>'Successfully saved.'
            ]);

        }elseif($name=="education_status_update"){
            $data =User::find($req->uid);
            if($req->value =='yes'){
                $data->is_education =1; // 1=yes
            }else{
                $data->is_education =2; // 2=no
            }

            $data->update();

            return response([
                'msg'=>'Successfully saved.'
            ]);
        }elseif($name=="update_education_history"){
            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'academiclevel'=>'required',
                'subject'=>'required',
                'institution'=>'required',
                'passingyear'=>'required',
                'result'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $institution= Institution::find($req->edit_id);
            $institution->student_id= $student->id;
            $institution->academic_level= $req->academiclevel;
            $institution->subject= $req->subject;
            $institution->institution= $req->institution;
            $institution->passing_year= $req->passingyear;
            $institution->result= $req->result;
            $institution->update();
            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="delete_education_info"){
            $data =Institution::find($req->delete_id);
            $data->delete();
            return response([
                'msg'=>'Successfully deleted.'
            ]);
        }elseif($name=="update_english_languge_proficiency"){
            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'testdate'=>'required',
                'expirationdate'=>'required',
                'testname'=>'required',
                'overallscore'=>'required',
                'listening'=>'required',
                'speaking'=>'required',
                'writing'=>'required',
                'reading'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $score= Score::find($req->edit_id);
            $score->student_id= $student->id;
            $score->test_date= Carbon::parse($req->testdate)->format('Y-m-d');
            $score->expiration_date= Carbon::parse($req->expirationdate)->format('Y-m-d');
            $score->test_name= $req->testname;
            $score->overall_score= $req->overallscore;
            $score->listening= $req->listening;
            $score->writing= $req->speaking;
            $score->reading= $req->writing;
            $score->speaking= $req->reading;
            $score->update();
            return response([
                'msg'=>'Successfully updated.'
            ]);

        }elseif($name=="delete_score_info"){
            $data =Score::find($req->delete_id);
            $data->delete();
            return response([
                'msg'=>'Successfully deleted.'
            ]);
        }elseif($name=="add_work_experience"){

            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'companyname'=>'required',
                'designation'=>'required',
                'startdate'=>'required',
                'startmonth'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->currentlyworking !=1){

                $validator=\Validator::make($req->all(), [
                    'enddate'=>'required',
                    'endmonth'=>'required',
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }
            }

            $work_experience= new Workexperience;
            $work_experience->student_id= $student->id;
            $work_experience->company_name= $req->companyname;
            $work_experience->designation= $req->designation;
            if($req->currentlyworking !=1){
                $work_experience->currently_working=1;
                $work_experience->end_date= date($req->enddate.'-'.$req->endmonth.'-01');
            }else{
                $work_experience->currently_working=0;
                $work_experience->end_date= NULL;
            }

            $work_experience->start_date= date($req->startdate.'-'.$req->startmonth.'-01');

            $work_experience->save();

            return response([
                'msg'=>'Successfully saved.'
            ]);
        }elseif($name=="update_work_experience"){
            $student=Auth::user();

            $validator=\Validator::make($req->all(), [
                'companyname'=>'required',
                'designation'=>'required',
                'startdate'=>'required',
                'startmonth'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->currently_working !=1){

                $validator=\Validator::make($req->all(), [
                    'enddate'=>'required',
                    'endmonth'=>'required',
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }
            }

            $work_experience= Workexperience::find($req->edit_id);
            $work_experience->student_id= $student->id;
            $work_experience->company_name= $req->companyname;
            $work_experience->designation= $req->designation;
            if($req->currently_working !=1){
                $work_experience->currently_working=1;
                $work_experience->end_date= date($req->enddate.'-'.$req->endmonth.'-01');
            }else{
                $work_experience->currently_working=0;
                $work_experience->end_date= NULL;
            }

            $work_experience->start_date= date($req->startdate.'-'.$req->startmonth.'-01');

            $work_experience->update();

            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="delete_work_experience_info"){
            $data =Workexperience::find($req->delete_id);
            $data->delete();
            return response([
                'msg'=>'Successfully deleted.'
            ]);
        }elseif($name=="test_score_status_update"){
            $data =User::find($req->uid);
            if($req->value =='yes'){
                $data->is_test_score = 1; // 1 = yes
            }elseif($req->value =='no'){
                $data->is_test_score = 2; // 2 = no
            }else{
                $data->is_test_score = 3; // 3 = not required
            }

            $data->update();

            return response([
                'msg'=>'Successfully saved.'
            ]);
        }elseif($name=="all_publication_delete"){
            Publication::where('student_id',$req->uid)->delete();
            return response([
                'msg'=>'Successfully delete.'
            ]);

        }elseif($name=="all_education_history_delete"){
            Institution::where('student_id',$req->uid)->delete();
            return response([
                'msg'=>'Successfully delete.'
            ]);

        }elseif($name=="all_work_experience_delete"){
            Workexperience::where('student_id',$req->uid)->delete();
            return response([
                'msg'=>'Successfully delete.'
            ]);

        }elseif($name=="all_test_score_delete"){
            $update_status = User::find($req->uid);
            if($update_status){
                $update_status->is_test_score = 0;
                $update_status->update();
            }
            Score::where('student_id',$req->uid)->delete();

            return response([
                'msg'=>'Successfully delete.'
            ]);

        }elseif($name=="update_feedback_msg"){
            $data =StudentProposal::find($req->edit_id);
            $data->feedback_msg =$req->feedback_msg;
            $data->update();

            return response(['msg'=>'Updated successfully.']);

        }elseif($name=="delete_student_feedback_msg"){
            $data =StudentProposal::find($req->delete_id);
            $data->feedback_msg =NULL;
            $data->update();

            return response(['msg'=>'Deleted successfully.']);

        }elseif($name=="request_for_draft"){

            $update_info = ReferUser::find($req->id);
            $update_info->invited_status =1; //1= Accept Invite
            $update_info->invited_date = now(); //1= Accept Invite
            $update_info->update();
            $payment_amount = $update_info->payment_amount;

            if(!empty($req->project_id)){ // My Project

                $myProject = model('MyProject')::find($req->project_id);

                if($myProject && $myProject->proposal_required_status == 1){
                    $proposal= new  Proposal;
                    $proposal->student_id= $req->student_id;
                    $proposal->proposal_ref= proposalRefNoGenerate($req->student_id);
                    $proposal->title= $myProject->project_title;
                    //$proposal->department= $req->department;
                    $proposal->status= $myProject->funding_status;
                    $proposal->project_id = $myProject->id;
                    $proposal->save();
                }
            }

            $student_proposal =new StudentProposal;
            $student_proposal->invite_id =$update_info->id;
            $student_proposal->student_id =$req->student_id;
            $student_proposal->teacher_id =$req->teacher_id;
            $student_proposal->draft_status =1;
            $student_proposal->project_id = !empty($req->project_id) ? $req->project_id : NULL;
            if(isset($payment_amount)){
                $student_proposal->payment_amount =$payment_amount;
            }
            $student_proposal->save();

            if(isset($payment_amount)){
                return response(['msg'=>'This application requires a fees.']);
            }else{
                return response(['msg'=>'Saved successfully.']);
            }

        }elseif($name=="update_applicant_requirement_document"){
            $user=\Auth::user();
            $validator=\Validator::make($req->all(), [
                'document_file'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $req_doc = Requirement::find($req->edit_id);

            $requirement_title = $req_doc->requirement_title;

            if($req_doc->document_file){
                delete_aws_media($req_doc->document_file);
            }

            if($req->document_file instanceof \Illuminate\Http\UploadedFile){
                $media=upload_aws_media($req->document_file,[
                     'model' =>get_class($req_doc),
                     'model_id'=>$req_doc->id,
                     'document_type'=>'document_required'
                    ]);

                $req_doc->document_file=$media->id;
            }

            $req_doc->update();

            $student_proposal = StudentProposal::find($req_doc->std_proposal_id);
            $supervisor_id = $student_proposal->teacher_id;
            $proposal_submit_status = $student_proposal->proposal_submit_status;
            $proposal_status = $student_proposal->proposal_status;

            $supervisorNotify =Supervisor::find($supervisor_id);

            if(!empty($supervisorNotify->university_name)){
                $university =$supervisorNotify->university_name;
            }else{
                $university = cn($supervisorNotify,'university.name','');
            }

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title = $proposal->title;

            $sign_up_check =  $supervisorNotify->sign_up;
            $user_type =  $supervisorNotify->premium_type;

            if($proposal_submit_status == 1 && in_array($proposal_status, [1, 2, 3, 4])){

                if($sign_up_check == 1 && $user_type == 0){ // Premium

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']= $supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['requirement_title'] = $requirement_title;
                    $doc_info = 'Documents';
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $applicant_full_name =  $user->first_name .' '.$user->last_name;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.premium_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail, $from, $apply_ref, $doc_info, $applicant_full_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$apply_ref} : {$applicant_full_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_doc, $student_proposal, 'document', $user));

                }elseif($sign_up_check == 1 && $user_type == 1){ // Basic

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']=$supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['requirement_title'] = $requirement_title;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['application_id'] = $student_proposal->id;
                    $student_name = $user->first_name .' '.$user->last_name;
                    $doc_info = 'Documents';
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.basic_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail, $from, $apply_ref, $doc_info, $student_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$student_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_doc, $student_proposal, 'document', $user));
                }
            }

            return response([
                'msg'=>'Successfully Saved.'
            ]);

        }elseif($name=="requirement_info_comments_save"){
            $user=\Auth::user();
            $validator=\Validator::make($req->all(), [
                'remarks'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $req_info =Requirement::find($req->edit_id);
            $req_info->remarks =$req->remarks;
            $req_info->remarks_date =now();
            $req_info->save();

            $requirement_title = $req_info->requirement_title;

            $student_proposal = StudentProposal::find($req_info->std_proposal_id);
            $supervisor_id = $student_proposal->teacher_id;
            $proposal_status = $student_proposal->proposal_status;
            $proposal_submit_status = $student_proposal->proposal_submit_status;

            $supervisorNotify =Supervisor::find($supervisor_id);
            if(!empty($supervisorNotify->university_name)){
                $university =$supervisorNotify->university_name;
            }else{
                $university = cn($supervisorNotify,'university.name','');
            }

            $sign_up_check =  $supervisorNotify->sign_up;
            $user_type =  $supervisorNotify->premium_type;

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title = $proposal->title;

            if($proposal_submit_status == 1 && in_array($proposal_status, [1, 2, 3, 4])){

                if($sign_up_check == 1 && $user_type == 0){ // Premium

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']=$supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['requirement_title'] = $requirement_title;
                    $doc_info = 'Information';
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $applicant_full_name =  $user->first_name .' '.$user->last_name;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.premium_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail, $from, $apply_ref, $doc_info, $applicant_full_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$apply_ref} : {$applicant_full_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_info,$student_proposal,'information',$user));

                }elseif($sign_up_check == 1 && $user_type == 1) { // Basic

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']=$supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['application_id'] = $student_proposal->id;
                    $data['requirement_title'] = $requirement_title;
                    $student_name = $user->first_name .' '.$user->last_name;
                    $doc_info = 'Information';
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.basic_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail,$from,$apply_ref,$doc_info,$student_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$student_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_info,$student_proposal,'information',$user));
                }
            }


            return response([
                'msg'=>'Successfully Saved.'
            ]);
        }elseif($name=="requirement_info_comments_update"){

            $user=\Auth::user();

            $validator=\Validator::make($req->all(), [
                'remarks'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $req_info =Requirement::find($req->req_id);
            $req_info->remarks =$req->remarks;
            $req_info->remarks_date =now();
            $req_info->update();

            $requirement_title = $req_info->requirement_title;

            $student_proposal = StudentProposal::find($req_info->std_proposal_id);
            $supervisor_id = $student_proposal->teacher_id;
            $proposal_status = $student_proposal->proposal_status;
            $proposal_submit_status = $student_proposal->proposal_submit_status;

            $supervisorNotify =Supervisor::find($supervisor_id);
            if(!empty($supervisorNotify->university_name)){
                $university =$supervisorNotify->university_name;
            }else{
                $university = cn($supervisorNotify,'university.name','');
            }

            $sign_up_check =  $supervisorNotify->sign_up;
            $user_type =  $supervisorNotify->premium_type;

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title = $proposal->title;

            if($proposal_submit_status == 1 && in_array($proposal_status, [1, 2, 3, 4])){

                if($sign_up_check == 1 && $user_type == 0){ // Premium

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']=$supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['requirement_title'] = $requirement_title;
                    $doc_info = 'Information';
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $applicant_full_name = $user->first_name .' '.$user->last_name;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.premium_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail, $from,$apply_ref, $doc_info, $applicant_full_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$apply_ref} : {$applicant_full_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_info,$student_proposal,'information',$user));

                }elseif($sign_up_check == 1 && $user_type == 1) { // Basic

                    $data['supervisor'] = $supervisorNotify->first_name .' '.$supervisorNotify->last_name;
                    $data['university'] = $university;
                    $data['std_name'] = $user->first_name .' '.$user->last_name;
                    $data['receive_email']=$supervisorNotify->email;
                    $data['student_apply_ref'] = $student_proposal->student_apply_ref;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['application_id'] = $student_proposal->id;
                    $data['requirement_title'] = $requirement_title;
                    $doc_info = 'Information';
                    $student_name = $user->first_name .' '.$user->last_name;
                    $apply_ref = $student_proposal->student_apply_ref;
                    $user_mail = $supervisorNotify->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.basic_sp_requirement_doc_info_email',$data, function ($message) use ($user_mail,$from,$apply_ref,$doc_info,$student_name) {
                        $message->from($from);
                        $message->to($user_mail)->subject("{$student_name} - {$doc_info} Received");
                    });

                    \Notification::send($supervisorNotify, new \App\Notifications\RequirementDocInfoNotification($req_info,$student_proposal,'information',$user));
                }
            }

            return response([
                'msg'=>'Successfully updated.'
            ]);

        }elseif($name=="update_profile_info"){
            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
                'nationality'=>'required',
                'dob'=>'required',
                'gender'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $applicant =User::find($req->id);
            $applicant->first_name =$req->first_name;
            $applicant->last_name =$req->last_name;
            $applicant->nationality =$req->nationality;
            $applicant->dob =date('Y-m-d', strtotime($req->dob));
            $applicant->gender =$req->gender;
            $applicant->update();
            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="update_password_reset_info"){

            $applicant =User::find($req->id);
            $validator=\Validator::make($req->all(), [
                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
                'password_confirmation'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $token = Str::random(64);

             \DB::table('password_resets')->insert([
                'email' => $applicant->email,
                'token' => bcrypt($token),
                'created_at' => Carbon::now()
            ]);

            $data['new_password'] = $req->password;
            $data['name'] = $applicant->first_name .' '.$applicant->last_name;
            $data['receive_email']=$applicant->email;
            $user_mail = $applicant->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.password_verify_email',$data, function ($message) use ($user_mail,$from) {
                  $message->from($from);
                  $message->to($user_mail)->subject('Reset Password Verification Required: Complete your Verification');
            });

            return response([
                'msg'=>'Your password reset link sent to registered emails inbox.'
            ]);


        }elseif($name=="update_email_reset_info"){

            $applicant =User::find($req->id);

            $validator=\Validator::make($req->all(), [
                'email'=>'required',
                're_type_email'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $change_email = $req->email;
            $retype_email =$req->re_type_email;

            if($applicant->email == $req->re_type_email){
                return response(['msg'=>'Please use a different email address'], 403);
            }

            if($req->email != $req->re_type_email){
                return response(['msg'=>'Please use a same email address'], 403);
            }

            $token = Str::random(64);

            $email_token = \DB::table('email_resets')->insert([
                'email' => $req->email,
                'token' => bcrypt($token),
                'created_at' => Carbon::now()
            ]);

            if($email_token){
                $change_token = \DB::table('email_resets')->where('email',$req->email)->first();
                //dd($change_token);
                $remember_token = $change_token->token;

                $applicant->remember_token =$remember_token;
                $applicant->update();
            }


            $data['name'] = $applicant->first_name .' '.$applicant->last_name;
            $data['receive_email']=$req->email;
            $data['token']=$remember_token;
            $user_mail = $req->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.verify_email',$data, function ($message) use ($user_mail,$from) {
                  $message->from($from);
                  $message->to($user_mail)->subject('Reset Email Verification Required: Complete your Verification');
            });

            return response([
                'msg'=>'Your email reset link sent to new emails inbox.'
            ]);
        }elseif($name=="application_withdrawn_status"){
            $student_proposal =StudentProposal::find($req->id);
            $student_proposal->proposal_status =8;// 8 =withdrawn application
            $student_proposal->update();

            $profile_update_permission =User::find($student_proposal->student_id);
            if($profile_update_permission){
                $profile_update_permission->freez_profile =0;
                $profile_update_permission->update();
            }

            $userNotify =Supervisor::find( $student_proposal->teacher_id);
            if($userNotify){
              \Notification::send($userNotify, new \App\Notifications\WithdrawnNotification($student_proposal,$profile_update_permission));
            }

            return response(['msg'=>'Saved successfully.']);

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
                    $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                    $refer->save();

                }

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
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
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                }

            }

            return response(['msg'=>'Saved successfully.']);

        }elseif($name=="my_project_application_submit"){

            $user = Auth::user();

            $myProject = MyProject::where('id',$req->project_id)->first();

            if($myProject && $myProject->proposal_required_status == 1){

                $proposalDocument = Proposal::where('student_id',$req->student_id)
                 ->where('project_id',$req->project_id)->whereNull('document_file')->first();

                if($proposalDocument){
                    return response(
                        ['msg'=>'Please upload the proposal to proceed with the application.'],403
                    );
                }
            }



            $myProjectDocInfoRequired = MyProjectDocumentRequirement::where('project_id', $req->project_id)
                ->where(function($query) {
                    $query->where(function($query) {
                        $query->where('requirement_type', 1)
                            ->where('required_type', 1)
                            ->whereNull('document_file_id');
                    });
                    $query->orWhere(function($query) {
                        $query->where('requirement_type', 2)
                            ->where('required_type', 1)
                            ->whereNull('remarks');
                    });
                })
                ->exists();

            if($myProjectDocInfoRequired){
                return response(
                    ['msg'=>'Please attach the required documents and information'],403
                );
            }

            $userQuery = User::where('id',$req->student_id);

            $isProfileExists = $userQuery->where(function($query){
                    $query->where('is_publication',0)
                        ->orWhere('is_work_experience',0)
                        ->orWhere('is_education',0)
                        ->orWhere('is_test_score',0);
                })->exists();

            if($isProfileExists){
                return response(['msg'=>'you didn\'t complete your profile.'],403);
            }

            $isPublicationYes = $userQuery->where('is_publication',1)->first();

            if($isPublicationYes){
                $isPublicationExist = Publication::where('student_id',$req->student_id)->doesntExist();

                if($isPublicationExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }

            $isExperienceYes = $userQuery->where('is_work_experience',1 )->first();

            if($isExperienceYes){
                $isWorkExist = Workexperience::where('student_id',$req->student_id)->doesntExist();

                if($isWorkExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }

            $isScoreYes = $userQuery->where('is_test_score',1)->first();

            if($isScoreYes){
                $isScoreExist = Score::where('student_id',$req->student_id)->doesntExist();

                if($isScoreExist){
                    return response(['msg'=>'you didn\'t complete your profile.'],403);
                }
            }

            $studentProposalQuery = StudentProposal::where('student_id',$req->student_id)
                ->where('teacher_id',$req->teacher_id)
                ->where('project_id',$req->project_id)
                ->where('proposal_submit_status',1);

            $approved_proposal = $studentProposalQuery->where('proposal_status',5)->exists(); // 5 = interest

            if($approved_proposal){
                return response(['msg'=>'Already Selected proposal has been submitted'],403);
            }

            $awaiting = $studentProposalQuery->whereIn('proposal_status',[1,2,3,4])->exists(); // 1 =New; 2 =In Review; 3=Push; 4=Hold;

            if($awaiting){
                return response(['msg'=>'Application you have submitted that are currently awaiting decisions'],403);
            }

            $active = StudentProposal::where([
                    ['student_id', $req->student_id],
                    ['teacher_id', $req->teacher_id],
                    ['proposal_submit_status', 1],
                ])
                ->whereIn('proposal_status',[1,2,3,4])
                ->exists();

            if($active){
                return response(['msg'=>'You have already an active invite that are currently awaiting decision'],403);
            }

            $is_rejected = $studentProposalQuery->where('proposal_status', 6)->exists();// 6=rejected;

            if($is_rejected){
                return response(['msg'=>'Your application is rejected. You wont be able to submit this proposal.'],403);
            }

            $proposalData = Proposal::where('student_id',$req->student_id)
            ->where('project_id',$req->project_id)->first();

            $student_proposal = StudentProposal::find($req->id);
            $student_proposal->proposal_id = $proposalData->id ?? NULL;
            $student_proposal->student_apply_ref =studentRefNoGenerate();
            $student_proposal->proposal_submit_status = 1;
            $student_proposal->submitted_date = now();
            $student_proposal->created_by =$req->student_id;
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

            // If My project Document Required
            $reqDocs = MyProjectDocumentRequirement::where('project_id',$req->project_id)->get();
            if($reqDocs){
                $reqDocs->each(function($reqDoc) { // each is collection method
                    $reqDoc->document_status = 1;
                    $reqDoc->update();
                });
            }

            $teacher = Supervisor::find($student_proposal->teacher_id);

            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }

            $premium = " ";
            if($student_proposal->payment_status ==1){
                $premium = 'Premium';
            }

            $projectTitle = model('MyProject')::find($req->project_id);

            if($proposalData){
                $title = $proposalData->title;
                $proposal_type = 'proposal';
                $proposalDetails = $proposalData;
            }else{
                $title = $projectTitle->project_title;
                $proposal_type = 'project';
                $proposalDetails = $projectTitle;
            }

			if($student_data){
				$data['name'] = $student_data->first_name.' '.$student_data->last_name;
				$data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['receive_email']=$student_data->email;
                $data['proposal_title'] = $title;
                $data['premium'] = $premium;
                $data['proposal_type'] = $proposal_type;
                $data['proposalDetails'] = $proposalDetails;
                $data['designation']=$teacher->designation;
				$user_mail =$student_data->email;
				$from = 'notification@researchadmission.com';
				Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
					$message->from($from);
					$message->to($user_mail)->subject('Apply Ref:' .$student_proposal->student_apply_ref. '- Proposal has been submitted successfully ');
				});

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$student_data));
			}

            $proposal = Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            if($proposal){
                $pro_title = $proposal->title;
                $proposal_type = 'proposal';
            }else{
                $pro_title = $projectTitle->project_title;
                $proposal_type = 'project';
            }


            $registered_supervisor = $teacher->sign_up;

            if($registered_supervisor == 1){
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] = $pro_title;
                $data['proposal_type'] = $proposal_type;
                $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['receive_email']=$teacher->email;
                $data['premium']=$premium;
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
                $data['proposal_title'] = $pro_title;
                $data['proposal_type'] = $proposal_type;
                $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['application_id']= $student_proposal->id;
                $data['receive_email']= $teacher->email;
                $data['premium']= $premium;
                $student_name = $student_data->first_name.' '.$student_data->last_name;
                $user_mail = $teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.direct_supervisor_email',$data, function ($message) use ($user_mail,$from,$student_name) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Action Required : Research Admission – New proposal received");
                });
            }

            return response(['msg'=>'Successfully updated.']);


        }elseif($name=="update_my_project_requirement_document"){
            $user=\Auth::user();
            $validator=\Validator::make($req->all(), [
                'document_file'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $req_doc = MyProjectDocumentRequirement::find($req->edit_id);
            if($req_doc->document_file_id){
                delete_aws_media($req_doc->document_file_id);
            }

            if($req->document_file instanceof \Illuminate\Http\UploadedFile){
                $file = $req->document_file;
                $ext  = $file->getClientOriginalExtension();
                if($ext=='docx'){
                    $domPdfPath = base_path('vendor/dompdf/dompdf');
                    \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);
                    \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');
                    $Content=\PhpOffice\PhpWord\IOFactory::load($file->getPathName());
                    $PDFWriter=\PhpOffice\PhpWord\IOFactory::createWriter($Content,'PDF');
                    $rand_file_name = uniqid().'.pdf';
                   // $PDFWriter->save(public_path("tmp_files/{$rand_file_name}")); // Local
                    $PDFWriter->save(modified_public_path("tmp_files/{$rand_file_name}"));
                   // $file = new \Illuminate\Http\UploadedFile(public_path("tmp_files/{$rand_file_name}"), $rand_file_name); // local
                    $file = new \Illuminate\Http\UploadedFile(modified_public_path("tmp_files/{$rand_file_name}"), $rand_file_name);

                    $media=upload_aws_media($file,[
                        'model' =>get_class($req_doc),
                        'model_id'=>$req_doc->id,
                        'document_type'=>'my_project_document_required'
                    ]);

                    $req_doc->document_file_id = $media->id;

                }else{

                    $media=upload_aws_media($req->document_file,[
                     'model' =>get_class($req_doc),
                     'model_id'=>$req_doc->id,
                     'document_type'=>'my_project_document_required'
                    ]);

                   $req_doc->document_file_id = $media->id;
                }
            }

            $req_doc->update();

            return response(['msg'=>'Successfully uploaded.']);

        }elseif($name=="update_my_project_requirement_info_comments") {

            $user=\Auth::user();

            $validator=\Validator::make($req->all(), [
                'remarks'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $req_info =MyProjectDocumentRequirement::find($req->edit_id);
            $req_info->remarks =$req->remarks;
            $req_info->remarks_date =now();
            $req_info->update();

            return response([
                'msg'=>'Successfully updated.'
            ]);
        }elseif($name=="delete_project_requirement_document"){
            $requirementDcument = MyProjectDocumentRequirement::find($req->id);
            if($requirementDcument->document_file_id){
                delete_aws_media($requirementDcument->document_file_id);
                $requirementDcument->document_file_id = NULL;
                $requirementDcument->update();
            }

            return response(['msg'=>'Successfully deleted.']);

        }elseif($name=="delete_project_requirement_info"){
            $requirementDcument = MyProjectDocumentRequirement::find($req->id);
            $requirementDcument->delete();

            return response(['msg'=>'Successfully deleted.']);

        }elseif($name=="project_wise_application_OLD"){

            $validator=\Validator::make($req->all(), [
                'name'=>'required',
                'email'=>'required|email|max:255'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $project = model('MyProject')::find($req->project_id);

            $student = User::where('email',$req->email)->first();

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
                    $refer->project_id =$project->id;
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
                    $refer->project_id =$project->id;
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
                $refer->project_id =$project->id;
                $refer->q_form_status =3;
                $refer->invited_status =0;
                $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
                $refer->invitaion_exp_date =$carbon->now()->addDays(90);
                $refer->save();

                if($student){
                    \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification', NULL));
                }
            }
            return response(['msg' => 'Succesfully saved'], 200);

        }elseif($name=="project_wise_application"){

            $validator=\Validator::make($req->all(), [
                'name'=>'required',
                'email'=>'required|email|max:255'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $project = model('MyProject')::find($req->project_id);

            $student = User::where('email',$req->email)->first();

            if (!$student) {
                return response(['msg' => 'User not found'], 404);
            }

            $supervisor = Supervisor::find($req->teacher_id);


            $referUserExists = ReferUser::query()
                ->where('project_id', $project->id)
                ->where('teacher_id', $supervisor->id)
                ->where('student_id', $student->id)
                ->where('email', $student->email)
                ->exists();

            if ($referUserExists) {
                return response(['msg' => 'This applicant already has an active invite'], 403);
            }

            $refer =new ReferUser;
            $refer->name =$student->first_name .''. $student->last_name;
            $refer->email =$student->email;
            $refer->student_id =$student->id;
            $refer->teacher_id =$supervisor->id;
            $refer->project_id =$project->id;
            $refer->q_form_status =3;
            $refer->invited_status =0;
            $refer->find_apply_status =3; // 1=Apply; 2=QApply 3= My-Project
            $refer->invitaion_exp_date =$carbon->now()->addDays(90);
            $refer->save();

            if($student){
                \Notification::send($student, new \App\Notifications\NewInviteNotification($supervisor,'new_qapply_invite_notification',$project));
            }


        }elseif($name=="student_register_signup"){
            $validator=\Validator::make($req->all(), [
                'givenname'  => [
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'familyname' => [
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u'
                ],

                'email'           => 'required|email|unique:users',
                'nationality'     => 'required|integer',
                'dob'             => 'required',
                'optradio'      => 'required|string|max:25',

                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
                'password_confirmation'=>'required',
            ],[

                'givenname.required' => 'The given name field is required.',
                'givenname.regex' => 'The given name may only contain letters, spaces, hyphens, and apostrophes.',
                'familyname.required' => 'The family name field is required.',
                'familyname.regex' => 'The family name may only contain letters, spaces, hyphens, and apostrophes.',
                'email.required' => 'The email field is required.',
                'email.email' => 'Please provide a valid email address.',
                'password.required'=>'The Password field is required',
                'password.regex'=>'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'password_confirmation.required'=>'Confirm password field is required',
                'nationality.required' => 'The nationality field is required.',
                'nationality.integer' => 'The nationality field must be a valid integer.',
                'dob.required' => 'The date of birth field is required.',
                'optradio.required' => 'The gender field is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }


            $token =Str::random(64);

            $userInfo =User::where('email',$req->email)->first();

            if($userInfo){
                $isSignUp = User::where(
                    'email',$req->email
                )->where(
                    'sign_up',1
                )->first();

                if($isSignUp){

                    return response([
                        'msg'=>'You are already registered. Please login.'
                    ]);
                }

                $user_update = User::find($userInfo->id);
                $user_update->first_name = $req->givenname;
                $user_update->last_name  = $req->familyname;
                $user_update->email      = $req->email;
                $user_update->nationality= $req->nationality;
                $user_update->dob        = \Carbon\Carbon::parse($req->dob)->format('Y-m-d');
                $user_update->gender     = $req->optradio;
                $user_update->password   = Hash::make($req->password);
                $user_update->status     = 0;
                $user_update->remember_token  = $token;
                $user_update->sign_up         = 1;
                $user_update->register_type   = 5; // Normal Register
                $user_update->registered_date = now();
                $user_update->update();

            }else{

                 User::create([
                    'first_name' => $req->givenname,
                    'last_name' => $req->familyname,
                    'email' => $req->email,
                    'nationality' => $req->nationality,
                    'dob' => \Carbon\Carbon::parse($req->dob)->format('Y-m-d'),
                    'gender' => $req->optradio,
                    'user_type' => 1,
                    'password' => Hash::make($req->password),
                    'status' => 0,
                    'remember_token' => $token,
                    'sign_up' =>1,
                    'register_type' =>5, // Normal registration
                    'registered_date' =>now(),
                ]);

            }


            $data['token'] = $token;
            $data['name'] = $req->givenname .' '.$req->familyname;
            $data['receive_email']=$req->email;
            $user_mail = $req->email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.student_signup_verify_email',$data, function ($message) use ($user_mail,$from) {
                $message->from($from);
                $message->to($user_mail)->subject('Email Verification Required: Complete your Registration');
            });

            return response([
                'msg'=>'Your registration is successful. Please check your email to verify your account.'
            ]);
        }elseif($name=="cafe_become_a_member_signup"){
            $validator=\Validator::make($req->all(), [
                'first_name'  => [
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'last_name' => [
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u'
                ],
                'email'           => 'required|email',
                'dob'             => 'required',
                'nationality'     => 'required|integer',
                'gender'          => 'required',
                'present_location'=> 'required',
                'university'      => 'required|string|max:50',
                'academic_level'  => 'required',
                //'joining_purpose' => 'required|array',
            ],[

                'first_name.required' => 'The first name field is required.',
                'first_name.regex' => 'The first name may only contain letters, spaces, hyphens, and apostrophes.',
                'last_name.required' => 'The last name field is required.',
                'last_name.regex' => 'The last name may only contain letters, spaces, hyphens, and apostrophes.',
                'email.required' => 'The email field is required.',
                'email.email' => 'Please provide a valid email address.',
                'dob.required' => 'The Date of Birth field is required.',
                'nationality.required' => 'The nationality field is required.',
                'nationality.integer' => 'The nationality field must be a valid integer.',
                'gender.required' => 'The gender field is required.',
                'present_location.required' => 'The present location field is required.',
                'university.required' => 'The Institute field is required.',
                'university.string' => 'The Institute name must be a valid string.',
                'academic_level.required' => 'The academic level field is required.',
                //'joining_purpose.required' => 'The joining purpose field is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }


            $cafeData = new ResearchCafe;
            $cafeData->first_name =$req->first_name;
            $cafeData->last_name =$req->last_name;
            $cafeData->email =$req->email;
            $cafeData->dob = $req->dob ? date('Y-m-d', strtotime($req->dob)) : NULL;
            $cafeData->nationality = $req->nationality;
            $cafeData->gender = $req->gender;
            $cafeData->present_location = $req->present_location;
            $cafeData->university  = $req->university;
            $cafeData->academic_level = $req->academic_level;
            $cafeData->is_academic = $req->is_academic;
            $cafeData->is_research_professional = $req->is_research_professional;
            $cafeData->membership_number = membershipNumber($req->academic_level, $req->is_academic, $req->is_research_professional);
            $cafeData->joining_purpose = $req->joining_purpose ?  json_encode($req->joining_purpose, true) : '';
            $cafeData->save();

            Mail::to($req->email)
                    ->bcc("hadiur@researchadmission.com")
                    ->send(new \App\Mail\CafeSignupPasswordResetLink($cafeData));

            session(['res_cafe_id'=>$cafeData->id]);

            return response([
                'msg'=>'Your registration is successful. Please check your email to verify your account.'
            ]);
        }elseif($name=="applicant_signin"){

            $validator=\Validator::make($req->all(), [
                'email' => 'required|email',
                'password'=> 'required',
            ],[
               'password.required'=>'The Password field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $student = User::where('user_type',1)
                    ->where('email',$req->email)
                    ->where('sign_up',1)
                    ->first();

            if(!$student){
                return response(['msg'=>'Unknown Email address!'], 403);
            }

            if($student->status == 0){
                return response(['msg'=>'This account is block!'],403);
            }

            if($student->email_verification == 0){
                return response(['msg'=>'This account is not verified!. Please check your email.!'],403);
            }

            if(!Hash::check($req->password, $student->password)){
                return response(['msg'=>'Wrong Email/Password combination'], 403);
            }

            $credentials = [
                'email' => $req->email,
                'password' => $req->password,
                'status' => '1',
                'email_verification'=>'1',
                'sign_up'=>'1',
            ];

            if (Auth::attempt($credentials)) {

                // Terminate previous session if exists
                if ($student->last_session_id) {
                    DB::table('sessions')->where('id', $student->last_session_id)->delete();
                }

                // Save current session ID
                $student->last_session_id = Session::getId();

                $student->last_logged_timezone=$req->last_logged_timezone;
                $student->last_logged_at=now();
                $student->update();

                return response([
                    'msg'=>"You’re successfully logged in."
                ]);

            }else{
                return response(['msg'=>'Wrong Email/Password combination'], 403);
            }


        }elseif($name=="cafe_signin"){

            $validator=\Validator::make($req->all(), [
                'email' => 'required|email',
                'password'=> 'required',
            ],[
               'password.required'=>'The Password field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $cafeUser = ResearchCafe::where('email',$req->email)
                    ->where('status',1)
                    ->first();

            if(!$cafeUser){
                return response(['msg'=>'Unknown Email address!'], 403);
            }else{
                if($cafeUser->status == 0){
                    return response(['msg'=>'This account is not verified!. Please check your email.!'],403);
                }else{
                    $cafeCredentials = [
                        'email' => $req->email,
                        'password' => $req->password,
                        'status' => '1',
                    ];

                    if (Auth::guard('researchcafe')->attempt($cafeCredentials)) {

                        // Terminate previous session if exists
                        if ($cafeUser->last_session_id && $cafeUser->last_session_id !== Session::getId()) {
                            DB::table('sessions')->where('id', $cafeUser->last_session_id)->delete();
                        }

                        // Save current session ID
                        $cafeUser->last_session_id = Session::getId();

                        $cafeUser->last_logged_timezone=$req->last_logged_timezone;
                        $cafeUser->last_logged_at=now();
                        $cafeUser->update();

                        return response([
                            'msg'=>"You'r successfully login."
                        ]);

                    }else{
                        return response(['msg'=>'Wrong Email/Password combination'], 403);
                    }
                }
            }
        }elseif($name=="save_adverts_find_project"){
            $student = \Auth::user();

            if($req->status == 1){
                $advert = new SavedAdvert;
                $advert->student_id = $student->id;
                $advert->project_id = $req->id;
                $advert->saved_status = 1;
                $advert->save();
            }else{
                $advert = SavedAdvert::where('student_id',$student->id)
                    ->where('project_id',$req->id)
                    ->first();
                if($advert){
                    $advert->delete();
                }
            }
            return response(['msg'=>'Status updated successfully.']);

        }elseif($name=="apply_project_supervisor_invite_v1"){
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

        }elseif($name=="update_personal_info"){

            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $data = User::find($req->id);
            $data->first_name =$req->first_name;
            $data->last_name =$req->last_name;
            $data->nationality =$req->nationality;
            $data->current_location =$req->current_location;
            $data->dob = $req->dob ? Carbon::parse($req->dob)->format('Y-m-d') : NULL;
            $data->gender =$req->gender;
            $data->update();

            return response(
                ['msg'=>'Saved successfully.']
            );
        }elseif($name=="student_email_change_v1"){

            $validator=\Validator::make($req->all(), [
                'new_email' => [
                    'required',
                    'email',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'max:255',
                ],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $student = User::find($req->id);

            $otp = rand(10000, 99999);

            $expiry = Carbon::now()->addDays(7); // OTP valid for 7 days

            EmailVerificationOtp::create([
                'email' => $req->new_email,
                'otp' => $otp,
                'expires_at' => $expiry,
                'user_id' => $student->id,
                'user_type' => 'applicant',
            ]);

            $data['student'] = $student;
            $data['otp'] = $otp;
            $user_new_mail = $req->new_email;
            $from = 'notification@researchadmission.com';

            Mail::send('email.new_email_verification_otp',$data, function ($message) use ($user_new_mail,$from) {
                $message->from($from);
                $message->to($user_new_mail)->subject("OTP Verification");
            });

            return response(
                ['msg'=>'Please check your email. We have sent you an email to OTP your new email address.']
            );
        }elseif($name=="student_email_otp_verification"){

            $validator=\Validator::make($req->all(), [
                'otp1' =>'required',
                'otp2' =>'required',
                'otp3' =>'required',
                'otp4' =>'required',
                'otp4' =>'required',
            ],
            [
                'otp1.required'=>'Each Otp field is required',
                'otp2.required'=>'Each Otp field is required',
                'otp3.required'=>'Each Otp field is required',
                'otp4.required'=>'Each Otp field is required',
                'otp5.required'=>'Each Otp field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $otp = $req->otp1 . $req->otp2 . $req->otp3 . $req->otp4 . $req->otp5;

            $verify_otp = EmailVerificationOtp::where('otp', $otp)->first();

            if (!$verify_otp) {
                return response([
                    'msg' => 'Invalid OTP'
                ], 403);
            }

            if ($otp == $verify_otp->otp) {
                // Check if OTP is expired
                if (Carbon::now()->lt($verify_otp->expires_at)) {
                    $student = User::find($req->id);
                    $student->email = $verify_otp->email;
                    $student->update();

                    $verify_otp->update([
                        'is_verified' => 1,
                    ]);

                    $data['student'] = $student;
                    $user_new_mail = $verify_otp->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.applicant_email_change_confirmation',$data, function ($message) use ($user_new_mail,$from) {
                        $message->from($from);
                        $message->to($user_new_mail)->subject("Research Admission - Email Change Confirmation");
                    });

                    return response([
                        'msg' => 'OTP verified successfully',
                    ]);
                } else {
                    return response([
                        'msg' => 'OTP has expired'
                    ], 403);
                }
            }
        }elseif($name =='student_change_password') {

			$validator=\Validator::make($req->all(), [
                'old_password'=>'required',
                'new_password_confirmation'=>'required',
                'new_password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ]
            ], [
                'regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = User::find($req->id);

            if(Hash::check($req->old_password, $user->password)) {

                $user->password= Hash::make($req->new_password);
                $user->update();

                return ['msg'=>'Your login password updated successfully!. Please use your new password for next time login.'];

            }else{

                return response(
                    ['msg'=>'Sorry!, old password does not match with login credential.'],
                    403
                );

            }

		}elseif($name=="email_verification_code_sent"){
            $validator=\Validator::make($req->all(), [
                'email' => [
                    'required',
                    'email',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'max:255',
                ],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = User::where('email', $req->email)->first();

            if($user){
                return response(['msg'=>'This email is already registered.'], 403);
            }

            $otp = rand(10000, 99999);

            $expiry = Carbon::now()->addMinutes(15); // OTP valid for 15 minutes

            EmailVerificationOtp::create([
                'email' => $req->email,
                'otp' => $otp,
                'expires_at' => $expiry,
                'user_type' => 'new_applicant',
            ]);

            $data['otp'] = $otp;
            // $data['applicant_name'] = $user->first_name .' '. $user->last_name;

            $request_email = $req->email;
			$from = 'notification@researchadmission.com';

            Mail::send('email.email_verification_code',$data, function ($message) use ($request_email,$from) {
                $message->from($from);
                $message->to($request_email)->subject('Your One-Time Verification Code');
            });

            return response()->json([
                'msg'=>'Please check your email. We have sent you a verification code your email address.',
                'data' => [
                    'req_email' => $req->email,
                ]
            ]);
        }elseif($name=="email_verification_code_verify"){
            $validator=\Validator::make($req->all(), [
                'otp1' =>'required',
                'otp2' =>'required',
                'otp3' =>'required',
                'otp4' =>'required',
                'otp4' =>'required',
            ],
            [
                'otp1.required'=>'Each Otp field is required',
                'otp2.required'=>'Each Otp field is required',
                'otp3.required'=>'Each Otp field is required',
                'otp4.required'=>'Each Otp field is required',
                'otp5.required'=>'Each Otp field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $otp = $req->otp1 . $req->otp2 . $req->otp3 . $req->otp4 . $req->otp5;

            $verify_otp = EmailVerificationOtp::where('otp', $otp)->first();

            if (!$verify_otp) {
                return response([
                    'msg' => 'Invalid OTP'
                ], 403);
            }

            if ($otp == $verify_otp->otp) {
                // Check if OTP is expired
                if (Carbon::now()->lt($verify_otp->expires_at)) {
                    $verify_otp->update([
                        'is_verified' => 1,
                    ]);

                    return response([
                        'msg' => 'OTP verified successfully',
                        'data'=>[
                            'req_email' => $verify_otp->email,
                        ]
                    ]);
                } else {
                    return response([
                        'msg' => 'OTP has expired'
                    ], 403);
                }
            }
        }elseif($name=="applicant_password_set"){
            $new_rules=[
                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
                'password_confirmation'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules, [
                'password.required'=>'The :attribute must contain at least one lowercase, uppercase, digit and special character.',
                'password_confirmation.required'=>'Confirm password field is required',
            ], [
                'password.regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $password = $req->password;
            $email = $req->email;

            if($req->password != $req->password_confirmation){
                return response([
                    'msg' => 'Password and confirm password does not match'
                ], 403);
            }

            return response()->json([
                'msg' => 'Password successfully saved',
                'data'=>[
                    'req_email' => $email,
                    'req_pw' => $password,
                ]
            ]);
        }elseif($name=="onboard_applicant_signup"){
            $new_rules=[
                'first_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'last_name'=>[
                    'required',
                    'string',
                    'max:50',
                    'regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u' // Allows letters, spaces, hyphens, and apostrophes
                ],
                'nationality'=>'required',
                'dob'=>'required',
                'gender'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules, [
                'first_name.required'=>'First name field is required.',
                'last_name.required'=>'Last name field is required.',
                'nationality.required'=>'Nationality field is required',
                'dob.required'=>'Date of birth field is required.',
                'gender.required'=>'Gender field is required',
            ], [
                'first_name.regex' => 'The first name may only contain letters, spaces, hyphens, and apostrophes.',
                'last_name.regex' => 'The last name may only contain letters, spaces, hyphens, and apostrophes.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user_data = new User;
            $user_data->first_name =$req->first_name;
            $user_data->last_name =$req->last_name;
            $user_data->email =$req->email;
            $user_data->nationality =$req->nationality;
            $user_data->current_location =$req->current_location;
            $user_data->dob =\Carbon\Carbon::parse($req->dob)->format('Y-m-d');
            $user_data->gender =$req->gender;
            $user_data->password = Hash::make($req->password);
            $user_data->user_type =1;
            $user_data->status =1;
            $user_data->sign_up =1;
            $user_data->registered_date = now();
            $user_data->email_verification=1;
            //$user_data->remember_token=$token;
            $user_data->email_verified_at = now();
            $user_data->save();

            \Auth::login($user_data);

            return response()->json([
                'msg' => 'Thank you! Your information has been successfully saved.',
                'data' => [
                    'redirect_url' => route('home'),
                ]
            ]);

        }elseif($name=="get_invite_premium_apply"){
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

            $select_package = $req->payment_amount;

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

            return response(['msg'=>'Primium apply saved successfully.']);

        }elseif($name=="research_projects_keywords_save"){
            $validator=\Validator::make($req->all(), [
                'keywords'=>'required',

            ], [
                'keywords.required' => 'Keywords field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }


            $student =Auth::user();

            if($req->keywords){
                $app_keywords =ResearchProjectKeyword::where('student_id',$student->id)->delete();
                $keywords = explode(",", $req->keywords);
                foreach($keywords as $keyword){
                    $app_keywords = new ResearchProjectKeyword;
                    $app_keywords->student_id =$student->id;
                    $app_keywords->keyword =$keyword;
                    $app_keywords->save();
                }
            }

            return response(
                ['msg'=>'Keywords saved successfully.']
            );

        }elseif($name=="add_test_score"){

            $student = Auth::user();

            $score= New Score;
            $score->student_id= $student->id;
            $score->test_date= Carbon::parse($req->testdate)->format('Y-m-d');
            $score->expiration_date= Carbon::parse($req->expirationdate)->format('Y-m-d');
            $score->test_name= $req->testname;
            $score->overall_score= $req->overallscore;
            $score->listening= $req->listening;
            $score->writing= $req->speaking;
            $score->reading= $req->writing;
            $score->speaking= $req->reading;
            $score->save();

            return response(
                ['msg'=>'Saved successfully.']
            );
        }elseif($name=="update_student_proposal"){
            $new_rules=[
                'proposal_id'=>'required',
                'startmonth'=>'required',
                'startdate'=>'required',
            ];

            $validator=\Validator::make($req->all(),$new_rules,[
                'proposal_id.required'=>'Please select a proposal to submit',
                'startmonth.required'=>'Please select preferred start month',
                'startdate.required'=>'Please select preferred start year',
            ]);

            if($validator->fails()){

                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::user();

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

            $active = StudentProposal::where([
                    ['student_id',$req->student_id],
                    ['teacher_id',$req->teacher_id],
                    ['proposal_submit_status', 1],
                ])->whereIn('proposal_status',[1,2,3,4]) // 1 =New; 2 =In Review; 3=Push; 4=Hold;
                ->exists();

            if($active){
                return response(['msg'=>'You have already an active invite that are currently awaiting decision'],403);
            }

            $awaiting = StudentProposal::where([
                    ['student_id', $req->student_id],
                    ['teacher_id', $req->teacher_id],
                    ['proposal_id', $req->proposal_id],
                    ['proposal_submit_status', 1],
                ])->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
                )->exists();

            if($awaiting){
                return response(['msg'=>'Application you have submitted that are currently awaiting decisions'],403);
            }

            $approved_proposal = StudentProposal::where([
                    ['student_id', $req->student_id],
                    ['teacher_id', $req->teacher_id],
                    ['proposal_id', $req->proposal_id],
                    ['proposal_submit_status', 1],
                    ['proposal_status', 5], // Interested
                ])->exists();

            if($approved_proposal){
                return response(['msg'=>'Already Selected proposal has been submitted'], 403);
            }

            $is_rejected = StudentProposal::where([
                    ['student_id', $req->student_id],
                    ['teacher_id', $req->teacher_id],
                    ['proposal_id', $req->proposal_id],
                    ['proposal_submit_status', 1],
                    ['proposal_status', 6 ],
                ])->exists();

            if($is_rejected){
                return response(['msg'=>'Your application is rejected. You wont be able to submit this proposal.'],403);
            }


            $currentYear = date('Y');
            $currentMonth = date('m');
            $selectedMonth =$req->startmonth;

            if($currentYear ==$req->startdate && $currentMonth >= $selectedMonth){
                return response(['msg'=>'Current or previous month is not supported'],403);
            }

            $payment = StudentProposal::where(
                    'id',$req->id
                )->whereNotNull(
                    'payment_amount'
                )->whereIn(
                    'proposal_status',[1,2,3,4] // 1 =New; 2 =In Review; 3=Push; 4=Hold;
            )->exists();

            if($payment){
                return response(['msg'=>'This application requires a fees.'],403);
            }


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

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title = $proposal->title;
            $proposal_type = 'proposal';

            $premium = "";
            if($student_proposal->payment_status ==1){
                $premium = 'Premium';
            }

			if($student_data){
				$data['name'] = $student_data->first_name.' '.$student_data->last_name;
				$data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['premium'] = $premium;
                $data['designation']= $teacher->designation;
                $data['proposal_title']= $proposal_title;
                $data['proposal_type']= $proposal_type;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['proposalDetails'] = $proposal;
                $data['receive_email']=$student_data->email;
				$user_mail =$student_data->email;
				$from = 'notification@researchadmission.com';
				Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
					$message->from($from);
					$message->to($user_mail)->subject('Apply Ref:' .$student_proposal->student_apply_ref. '- Proposal has been submitted successfully ');
				});

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$user));
			}


            $registered_supervisor = $teacher->sign_up;
            $supervisor_type = $teacher->premium_type;

            if($registered_supervisor == 1){ // 1 = Basic; 0 = Premium
                // Basic Supervisor
                if($supervisor_type == 1){
                    $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                    $data['ref_no'] = $teacher->ref_no;
                    $data['university'] = $university;
                    $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                    $data['proposal_title'] = $proposal_title;
                    $data['premium'] = $premium;
                    $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['apply_ref'] = $student_proposal->student_apply_ref;
                    $data['receive_email']=$teacher->email;
                    $data['application_id']=$student_proposal->id;
                    $user_mail =$teacher->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.basic_supervisor_proposal_submit_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('New Proposal Received – Awaiting Your Review');
                    });

                    \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));

                }else{
                    // Premium Supervisor
                    $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                    $data['ref_no'] = $teacher->ref_no;
                    $data['university'] = $university;
                    $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['premium'] = $premium;
                    $data['student_apply_ref']= $student_proposal->student_apply_ref;
                    $data['receive_email']=$teacher->email;
                    $user_mail =$teacher->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.premium_supervisor_proposal_submit_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('New Proposal Received – Awaiting Your Review');
                    });

                    \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));
                }
            }else{
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['ref_no'] = $teacher->ref_no;
                $data['university'] = $university;
                $data['apply_ref'] = $student_proposal->student_apply_ref;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] = $proposal_title;
                $data['proposal_type']= $proposal_type;
                $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['application_id']=$student_proposal->id;
                $data['receive_email']=$teacher->email;
                $student_name = $student_data->first_name.' '.$student_data->last_name;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.direct_supervisor_email',$data, function ($message) use ($user_mail,$from,$student_name) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Self-Funded PhD Candidate – Request for Pre-assessment");
                });
            }


            return response(['msg'=>'Successfully updated.']);

        }elseif($name=="login_to_apply"){

            $validator=\Validator::make($req->all(),[
                'email'=>'required|email|max:255',
                'password'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $student = User::where('user_type',1)
                ->where('email',$req->email)
                ->where('sign_up',1)
                ->first();

            if(!$student){

                return response(['msg' => 'Unknown Email address!'], 403);

            }else{
                if($student->email_verification == 0){
                    return response(['msg' => 'This account is not verified!. Please check your email.'], 403);
                }else{
                    $credentials = [
                        'email' => $req->email,
                        'password' => $req->password,
                        'status' => '1',
                        'email_verification'=>'1',
                        'sign_up'=>'1',
                    ];

                    if (Auth::attempt($credentials)) {

                        $student->last_logged_timezone=$req->last_logged_timezone;
                        $student->last_logged_at=now();
                        $student->update();

                        return response([
                            'msg' => "You're succesfully Logged in"
                        ], 200);

                      }
                      else{
                        return response(['msg' => 'Wrong Email/Password combination'], 403);
                    }
                }
            }
        }elseif($name=="send_invite_v3"){
            $student    = Auth::user();
            $supervisor = Supervisor::findOrFail($req->id);
            $carbon     = Carbon::now();

            // Common query conditions
            $conditions = [
                'teacher_id' => $req->id,
                'student_id' => $student->id,
                'email'      => $student->email,
            ];

            $referQuery = ReferUser::where($conditions);

            if ($referQuery->exists()) {
                //  Step 1: Check if still pending
                $isPending = (clone $referQuery)
                    ->where('invitaion_exp_date', '>', $carbon)
                    ->where('invited_status', 0)
                    ->exists();

                if ($isPending) {
                    return response(['msg' => 'This applicant already has an active invite'], 403);
                }

                //  Step 2: Check if student already has proposal (only if no pending invite)
                $isProposalExists = StudentProposal::where([
                        'teacher_id' => $req->id,
                        'student_id' => $student->id,
                    ])
                    ->whereIn('proposal_status', [1, 2, 3, 4]) // 1=New, 2=In Review, 3=Push, 4=Hold
                    ->exists();

                 //dd($supervisor);

                if ($isProposalExists) {
                    return response(['msg' => 'You already have an active application'], 403);
                }

                //  Step 3: If expired, update invitation
                $expiredInvite = (clone $referQuery)
                    ->where('invitaion_exp_date', '<', $carbon)
                    ->where('invited_status', 0)
                    ->first();

                if ($expiredInvite) {
                    $expiredInvite->update([
                        'name'               => $student->first_name . ' ' . $student->last_name,
                        'email'              => $student->email,
                        'student_id'         => $student->id,
                        'teacher_id'         => $req->id,
                        'q_form_status'      => 3,
                        'invited_status'     => 0,
                        'invitaion_exp_date' => $carbon->copy()->addDays(90),
                    ]);

                    $refer = $expiredInvite;
                } else {
                    $refer = ReferUser::create([
                        'name'               => $student->first_name . ' ' . $student->last_name,
                        'email'              => $student->email,
                        'student_id'         => $student->id,
                        'teacher_id'         => $req->id,
                        'q_form_status'      => 3,
                        'invited_status'     => 0,
                        'invitaion_exp_date' => $carbon->copy()->addDays(90),
                    ]);
                }

            } else {
                //  Step 4: Fresh invite
                $refer = ReferUser::create([
                    'name'               => $student->first_name . ' ' . $student->last_name,
                    'email'              => $student->email,
                    'student_id'         => $student->id,
                    'teacher_id'         => $req->id,
                    'q_form_status'      => 3,
                    'invited_status'     => 0,
                    'invitaion_exp_date' => $carbon->copy()->addDays(90),
                ]);
            }

            //  Step 5: Send notification
            if ($student) {
                \Notification::send($student, new \App\Notifications\NewInviteNotification(
                    $supervisor,
                    'new_qapply_invite_notification',
                    null
                ));
            }

            return response(['msg' => 'Invitation sent successfully'], 200);

        }elseif($name=="contact_us"){

            $validator = \Validator::make($req->all(), [
                'full_name' => 'required|max:60|regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\' -]+$/u',
                'email' => [
                    'required',
                    'email:rfc,dns',
                    'max:255'
                ],
                'phone_number' => [
                    'required',
                    'regex:/^\+?[0-9]{1,15}$/'
                ],
                'query_type' => 'required',
                'message' => [
                    'required',
                    'string',
                    'min:10',
                    'max:2000',
                    'not_regex:/<\s*script/iu'  // Prevent XSS/script injection
                ]
            ], [
                'full_name.required' => 'Full name is required.',
                'full_name.max' => 'Full name must not exceed 60 characters.',
                'full_name.regex' => 'Full name can only contain letters, spaces, apostrophes, and hyphens.',

                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'Email must not exceed 255 characters.',

                'phone_number.required' => 'Phone number is required.',
                'phone_number.regex' => 'Phone number must contain only digits (max 15) and may start with a plus (+) sign.',

                'query_type.required' => 'Please select a query type.',

                'message.required' => 'Message field is required.',
                'message.min' => 'Message must be at least 10 characters.',
                'message.max' => 'Message must not exceed 2000 characters.',
                'message.not_regex' => 'Invalid characters found in the message.'
            ]);


            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $contact= Contact::create($req->all());
            return response(['msg'=>'Your message has been sent successfully.'], 200);
        }elseif($name=="new_payment_reference_no_submit"){

            $user = Auth()->user();

            $datePart = date('ymd'); // d = day, m = month, y = 2-digit year
            // Generate 3 random digits
            $randomPart = str_pad(random_int(0, 999), 3, '0', STR_PAD_LEFT);
            // Combine
            $reference = 'PRN' . $datePart . $randomPart;

            $newRef = new PaymentReference;
            $newRef->user_id = $user->id;
            $newRef->payment_ref_no = $reference;
            $newRef->save();

            return response(['msg' => 'Payment reference no saved successful!'], 200);
        }
    }
}
