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
use App\Models\Event;
use App\Models\EventAudience;
use App\Models\EventAudienceCountry;
use App\Models\EventLanguage;
use App\Models\EventLearning;
use App\Models\EventRequirement;
use App\Models\EventSession;
use App\Models\EventSkill;
use App\Models\EventSpeaker;
use App\Models\EventMembership;
use App\Country;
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

		if($name=="update_password_reset_info"){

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
        }elseif($name=='student_change_password') {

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

		}elseif($name=="personal_information_update"){

            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            $cafeData = ResearchCafe::find($user->id);
            $cafeData->first_name =$req->first_name;
            $cafeData->last_name =$req->last_name;
            $cafeData->dob = $req->dob ? Carbon::parse($req->dob)->format('Y-m-d') : NULL;
            $cafeData->nationality = $req->nationality;
            $cafeData->gender = $req->gender;
            $cafeData->present_location = $req->present_location;
            $cafeData->update();

            return response([
                'msg'=>'Personal Information Saved successfully.',
                // 'data'=>[
                //     'first_name' => $req->first_name,
                //     'last_name' => $req->last_name,
                // ]
            ]);
        }elseif($name=="institut_currently_updated"){

            $validator=\Validator::make($req->all(), [
                //'institute_name'=>'required',
                //'institute_country'=>'required',
                'current_level'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            $cafeData = ResearchCafe::find($user->id);
            $cafeData->university = $req->institute_name;
            $cafeData->designation = $req->designation;
            $cafeData->institute_country = $req->institute_country;
            $cafeData->current_level = $req->current_level;
            $cafeData->height_academic_level = $req->height_academic_level;
            $cafeData->joining_purpose = $req->joining_purpose ?  json_encode($req->joining_purpose, true) : '';
            $cafeData->others_joining_purpose_reaseons = $req->others_joining_purpose_reaseons;
            $cafeData->update();

            return response([
                'msg'=>'Personal Information Saved successfully.'
            ]);
        }elseif($name=="profile_new_email_otp_send"){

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

            $user = Auth::guard('researchcafe')->user();

            $cafe = ResearchCafe::find($user->id);

            $otp = rand(10000, 99999);

            $expiry = Carbon::now()->addDays(7); // OTP valid for 7 days

            EmailVerificationOtp::create([
                'email' => $req->new_email,
                'otp' => $otp,
                'expires_at' => $expiry,
                'user_id' => $cafe->id,
                'user_type' => 'cafe',
            ]);

            $data['cafe_user'] = $cafe;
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
        }elseif($name=="cafe_email_otp_verification"){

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

            $user = Auth::guard('researchcafe')->user();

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
                    $cafe = ResearchCafe::find($user->id);
                    $cafe->email = $verify_otp->email;
                    $cafe->update();

                    $verify_otp->update([
                        'is_verified' => 1,
                    ]);

                    $data['user'] = $user;
                    $user_new_mail = $verify_otp->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.cafe_email_change_confirmation',$data, function ($message) use ($user_new_mail,$from) {
                        $message->from($from);
                        $message->to($user_new_mail)->subject("Research Cafe - Email Change Confirmation");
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
        }elseif($name=="profile_photo_upload"){

            //info($req->all());

            $user = Auth::guard('researchcafe')->user();

            if($req->profile_photo instanceof \Illuminate\Http\UploadedFile){

                if ($user->profile_photo) {
                    delete_aws_media($user->profile_photo);
                }

                $media = upload_aws_media($req->profile_photo,[
                    'model' =>get_class($user),
                    'model_id'=>$user->id,
                    'document_type'=>'profile_photo'
                ]);



                ResearchCafe::where('id', $user->id)->update([
                    'profile_photo' => $media->id
                ]);
            }

            return response([
                'msg' => 'Profile photo uploaded successfully.',
            ]);
        }
    }
}
