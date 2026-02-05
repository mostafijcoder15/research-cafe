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

		}elseif($name=="cafe_email_verification_code_sent"){

            $validator=\Validator::make($req->all(), [
                'current_level' => 'required',
                'email' => [
                    'required',
                    'email',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'max:255',
                ],

            ],
                [
                    'current_level.required' =>  'Please select a current level.',
                    'email.regex' => 'Please enter a valid email address.',
                ]
            );

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $cafeUser = ResearchCafe::where('email', $req->email)->first();

            if($cafeUser){
                return response(['msg'=>'This email is already registered in cafe portal.'], 403);
            }

            if($req->current_level == 2 || $req->current_level == 3){ //PhD Applicant || Student

                $existsApplicant = User::where('email', $req->email)->exists();

                if($existsApplicant){
                        return response()->json([
                        'msg'=>'An account already exists in the applicant portal with this email address.',
                        'data' => [
                            'req_email' => $req->email,
                            'already_exists' => 'yes',
                            'current_level'=> $req->current_level
                        ]
                    ]);
                }
            }

            if($req->current_level == 5){ //Academic / Supervisor

                $existsSupervisor = Supervisor::where('email', $req->email)->exists();

                if($existsSupervisor){
                        return response()->json([
                        'msg'=>'An account already exists in the supervisor portal with this email address.',
                        'data' => [
                            'req_email' => $req->email,
                            'already_exists' => 'yes',
                            'current_level'=> $req->current_level
                        ]
                    ]);
                }
            }

            $otp = random_int(10000, 99999);
            $expiry = Carbon::now()->addMinutes(15); // OTP valid for 15 minutes

            EmailVerificationOtp::updateOrCreate(
                ['email' => $req->email, 'user_type' => 'cafe_user'],
                ['otp' => $otp, 'expires_at' => $expiry]
            );

            $data['otp'] = $otp;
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
                    'already_exists' => 'no',
                    'current_level'=> $req->current_level
                ]
            ]);


        }elseif($name=="cafe_email_verification_code_verify"){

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

            //  // Active OTP exists check
            // $activeOtp = EmailVerificationOtp::where('email', $email)
            //     ->where('user_type', 'new_supervisor')
            //     ->where('expires_at', '>', now())
            //     ->first();

            // if ($activeOtp) {
            //     return response([
            //         'msg' => 'OTP already sent. Please wait before requesting again.'
            //     ], 429);
            // }

            // // ⏱ Hourly limit (max 3)
            // $hourlyCount = EmailVerificationOtp::where('email', $email)
            //     ->where('created_at', '>=', now()->subHour())
            //     ->count();

            // if ($hourlyCount >= 2) {
            //     return response([
            //         'msg' => 'Too many OTP requests. Try again after 1 hour.'
            //     ], 429);
            // }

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
                            'current_level'=> $req->current_level
                        ]
                    ]);
                } else {
                    return response([
                        'msg' => 'OTP has expired'
                    ], 403);
                }
            }

        }elseif($name=="cafe_password_set"){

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
                    'current_level'=> $req->current_level
                ]
            ]);
        }elseif($name=="cafe_email_existing_account"){

            if($req->check_exists_email == 1){

                if($req->current_level == 2 || $req->current_level == 3 || $req->current_level == 5){ //PhD Applicant / Student

                    return response()->json([
                        'msg'=>'Successfully complete this step. Please setup your existing password',
                        'data' => [
                            'req_email' => $req->email,
                            'current_level'=> $req->current_level,
                            'already_exists' => 'yes',
                        ]
                    ]);
                }
            }

            if($req->check_exists_email == 2){

                $otp = random_int(10000, 99999);

                $expiry = Carbon::now()->addMinutes(15); // OTP valid for 15 minutes

                EmailVerificationOtp::updateOrCreate(
                    ['email' => $req->email, 'user_type' => 'cafe_user'],
                    ['otp' => $otp, 'expires_at' => $expiry]
                );

                $data['otp'] = $otp;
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
                        'already_exists' => 'no',
                        'current_level'=> $req->current_level
                    ]
                ]);
            }
        }elseif($name=="verified_password_matching_form"){

            if($req->current_level == 2 || $req->current_level == 3){ //PhD Applicant / Student

                $userData = User::where('email', $req->email)->firstOrFail();

                if(Hash::check($req->password, $userData->password)) {
                    return response()->json([
                        'msg'=>'This password is matching successfully.',
                        'data' => [
                            'req_email' => $req->email,
                            'current_level'=> $req->current_level,
                            'already_exists' => 'yes',
                            'first_name'=> $userData->first_name,
                            'last_name'=> $userData->last_name,
                            'phone_number'=> $userData->phone_number,
                            'dob'=> date('d-m-Y', strtotime($userData->dob)),
                            'nationality'=> $userData->nationality,
                            'gender'=> $userData->gender,
                            'current_location'=> $userData->current_location,
                        ]
                    ]);
                }else{
                    return response()->json([
                        'msg'=>'This password is not matching',
                        'data' => [
                            'req_email' => $req->email,
                            'current_level'=> $req->current_level,
                            'already_exists' => 'no',
                        ]
                    ]);
                }
            }

            if($req->current_level == 5){// Academic / Supervisor

                $userData = Supervisor::where('email', $req->email)->firstOrFail();

                if(Hash::check($req->password, $userData->password)) {
                    return response()->json([
                        'msg'=>'This password is matching successfully.',
                        'data' => [
                            'req_email' => $req->email,
                            'current_level'=> $req->current_level,
                            'already_exists' => 'yes',
                            'first_name'=> $userData->first_name,
                            'last_name'=> $userData->last_name,
                            'phone_number'=> $userData->phone_number,
                            'dob'=> null,
                            'nationality'=> $userData->nationality,
                            'gender'=> null,
                            'current_location'=> null,
                        ]
                    ]);
                }else{
                    return response()->json([
                        'msg'=>'This password is not matching',
                        'data' => [
                            'req_email' => $req->email,
                            'current_level'=> $req->current_level,
                            'already_exists' => 'no',
                        ]
                    ], 403);
                }
            }

        }elseif($name=="cafe_personal_information"){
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

            $validator=\Validator::make($req->all(), $new_rules, [
                'first_name.required' => 'The Given name field is required.',
                'first_name.regex' => 'The Given name may only contain letters, spaces, hyphens, and apostrophes.',
                'last_name.required' => 'The Family name field is required.',
                'last_name.regex' => 'The Family name may only contain letters, spaces, hyphens, and apostrophes.',
                'email.required' => 'The email field is required.',
                'email.email' => 'Please provide a valid email address.',
                'nationality.required' => 'The nationality field is required.',
                'nationality.integer' => 'The nationality field must be a valid integer.',
                'dob.required' => 'The Date of Birth field is required.',
                'gender.required' => 'The gender field is required.',
                'current_location.required' => 'Personal location field is required.',
                'current_location.integer' => 'Personal location field must be a valid integer.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $location_name = NULL;

             if($req->current_location){
               $location = Country::find($req->current_location);
               $location_name = $location->name;
             }

            return response()->json([
                'msg' => 'Personal information successfully saved.',
                'data' => [
                    'current_level'=> $req->current_level,
                    'email'      => $req->email,
                    'password'   => $req->password,
                    'first_name' => $req->first_name,
                    'last_name'  => $req->last_name,
                    'nationality'=> $req->nationality,
                    'current_location'=> $req->current_location,
                    'pregent_location'=> $location_name,
                    'dob'        => $req->dob,
                    'gender'     => $req->gender,
                ]
            ]);

        }elseif($name=="onboard_cafe_signup"){

            $rules = [
                'height_academic_level' => 'required|in:00,01,02,03,04,05,06,07,08,09',
            ];

            // university required only for level 1,3,5
            if (in_array($req->current_level, [1, 3, 4, 5, 6])) {
                $rules['university'] = 'required|string|max:50';
            }

            $validator=\Validator::make($req->all(), $rules, [
                'university.required'      => 'The Institute field is required.',
                'university.string'        => 'The Institute name must be a valid string.',
                'university.max'           => 'The Institute name may not be greater than 50 characters.',

                'height_academic_level.required'  => 'The academic level field is required.',
                'height_academic_level.string'    => 'The academic level must be a valid value.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $cafeData = new ResearchCafe;
            $cafeData->current_level = $req->current_level;
            $cafeData->first_name = $req->first_name;
            $cafeData->last_name = $req->last_name;
            $cafeData->email = $req->email;
            $cafeData->password = Hash::make($req->password);
            $cafeData->dob = $req->dob ? Carbon::parse($req->dob)->format('Y-m-d') : NULL;
            $cafeData->nationality = $req->nationality;
            $cafeData->gender = $req->gender;
            $cafeData->present_location = $req->current_location;
            $cafeData->university  = $req->university;
            $cafeData->institute_country  = $req->institute_country;
            $cafeData->height_academic_level = $req->height_academic_level;
            //$cafeData->is_academic = $req->is_academic;
            $cafeData->is_research_professional = $req->is_research_professional;
            $cafeData->membership_number = membershipNumber($req->current_level, null);
            $cafeData->joining_purpose = $req->joining_purpose ?  json_encode($req->joining_purpose, true) : '';
            $cafeData->others_joining_purpose_reaseons = $req->others_joining_purpose_reaseons;
            $cafeData->save();

            // Mail::to($req->email)
            //         ->bcc("hadiur@researchadmission.com")
            //         ->send(new \App\Mail\CafeSignupPasswordResetLink($cafeData));

            // \Auth::login($user_data);

            return response()->json([
                'msg' => 'Thank you! Your information has been successfully saved.',
                // 'data' => [
                //     'redirect_url' => route('home'),
                // ]
            ]);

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
        }elseif($name=="create_event"){

            $validator=\Validator::make($req->all(), [

                // Basic info
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'description' => 'required|string',

                // Event format & venue
                'session_format' => 'required|in:in_person,online',

                'venue_session_link'=> 'nullable|string|',
                // 'venue_address'  => 'required_if:session_format,in_person|string|max:255',
                // 'venue_city'     => 'required_if:session_format,in_person|string|max:100',
                'venue_post_code'=> 'nullable|string|max:20',
                // 'venue_country'  => 'required|integer',

                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

                'registration_deadline'       => 'required|date_format:d-m-Y',
                'registration_deadline_time'  => 'required|date_format:H:i',

                // Event properties
                'level'    => 'required|in:beginner,intermediate,advanced',
                'capacity' => 'required|integer|min:1',
                'max_reservation' => 'required|integer',

                // Language
                //'language'   => 'required|array|min:1',
                //'language.*' => 'string|max:50',

                // Audience
                //'audience'      => 'required|array|min:1',
                //'audience.*'    => 'integer',

               // 'aud_country'   => 'required|array|min:1',
               // 'aud_country.*' => 'integer|exists:countries,id',

                // Admission
                'admission_type' => 'required|in:free,paid',
                'admission_currency' => 'required_if:admission_type,paid|string|max:5',
                'admission_amount'   => 'required_if:admission_type,paid|numeric|min:0',

                // Learning & skills
                'learning'   => 'required|array|min:1',
                'learning.*' => 'string|max:255',

                //'skills'     => 'required|array|min:1',
                //'skills.*'   => 'string|max:255',

                // Requirements
                'requirements'   => 'nullable|array',
                'requirements.*' => 'string',

                // Session info
                'session'      => 'required|array|min:1',
                'session.*'    => 'string|max:20',

                'session_time'   => 'required|array|min:1',
                'session_time.*' => 'date_format:H:i',

                // Speakers
                'speakers.name'        => 'required|array|min:1',
                'speakers.name.*'      => 'required|string|max:255',

                'speakers.designation' => 'required|array|min:1',
                'speakers.designation.*' => 'required|string|max:255',

                'speakers.university'  => 'required|array|min:1',
                'speakers.university.*'=> 'required|string|max:255',

                'speakers.country_id'  => 'required|array|min:1',
                'speakers.country_id.*'=> 'required|integer|exists:countries,id',

                // Certificates
                'certificate_completion'   => 'nullable|boolean',
                'certificate_participation'=> 'nullable|boolean',

                // Host
               // 'host_type' => 'required|in:company,member',
               // 'ref_id'    => 'required|integer',

            ], [ 

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',

                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                'venue_address.required_if' => 'Venue address is required for in-person events.',
                'venue_city.required_if'    => 'Venue city is required for in-person events.',

                'venue_country.required' => 'Venue country is required.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

                //'registration_deadline.before_or_equal' =>
                    //'Registration deadline must be on or before the event start date.',

                'level.required' => 'Please select an event level.',

                'capacity.required' => 'Event capacity is required.',
                'capacity.min'      => 'Event capacity must be at least 1.',

                'max_reservation.gte' =>
                    'Maximum reservation must be greater than or equal to capacity.',

               // 'language.required' => 'Please select at least one language.',

                //'audience.required' => 'Please select at least one audience type.',

                //'aud_country.required' => 'Please select at least one audience country.',

                'admission_type.required' => 'Please select admission type.',
                'admission_currency.required_if' =>
                    'Admission currency is required for paid events.',
                'admission_amount.required_if' =>
                    'Admission amount is required for paid events.',

                'learning.required' => 'Please add at least one learning outcome.',
                //'skills.required'   => 'Please add at least one skill.',

                'session.required' => 'Please select at least one session year.',
                'session_time.required' => 'Please provide session time.',

                'speakers.name.required' => 'At least one speaker is required.',
                'speakers.name.*.required' => 'Speaker name is required.',

                //'host_type.required' => 'Host type is required.',
                //'ref_id.required' => 'Host reference is required.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('admin')->user();

            $event = Event::create([
                'create_type'  => $req->create_type,
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,

                'session_format' => $req->session_format,

                'venue_session_link'=> $req->venue_session_link,
                'venue_address' => $req->venue_address,
                'venue_city'    => $req->venue_city,
                'venue_post_code'=> $req->venue_post_code,
                'venue_country' => $req->venue_country,

                'start_date' => \Carbon\Carbon::createFromFormat('d-m-Y', $req->start_date)->format('Y-m-d'),
                'start_time' => $req->start_time,

                'end_date'   => \Carbon\Carbon::createFromFormat('d-m-Y', $req->end_date)->format('Y-m-d'),
                'end_time'   => $req->end_time,

                'registration_deadline' =>
                    \Carbon\Carbon::createFromFormat('d-m-Y', $req->registration_deadline)->format('Y-m-d'),
                'registration_deadline_time' => $req->registration_deadline_time,

                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,

                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,

                'certificate_completion' => $req->certificate_completion ?? 0,
                'certificate_participation' => $req->certificate_participation ?? 0,

                'host_type' => $req->host_type,
                'host_member_id'  => $req->host_member_id,
                'host_company_id' => $req->host_company_id,
                'created_by'=> $user->id,
            ]); 

            
            $languages = array_filter(array_map('trim', explode(',', $req->language)));  
         
            foreach ($languages as $lang) {
                EventLanguage::create([
                    'event_id' => $event->id,
                    'language' => $lang,
                ]);
            } 

            foreach ($req->audience as $aud) {
                EventAudience::create([
                    'event_id' => $event->id,
                    'audience' => $aud,
                ]);
            }

            foreach ($req->aud_country as $country) {
                EventAudienceCountry::create([
                    'event_id' => $event->id,
                    'country_id' => $country,
                ]);
            }

            foreach ($req->learning as $learn) {
                EventLearning::create([
                    'event_id' => $event->id,
                    'learning' => $learn,
                ]);
            }

         
            $skills = array_filter(array_map('trim', explode(',', $req->skills)));
         
            foreach ($skills as $skill) {
                EventSkill::create([
                    'event_id' => $event->id,
                    'skill' => $skill,
                ]);
            } 
            

            if ($req->requirements) {
                foreach ($req->requirements as $reqItem) {
                    EventRequirement::create([
                        'event_id' => $event->id,
                        'requirement' => $reqItem,
                    ]);
                }
            }


            foreach ($req->session as $key => $session) {
                EventSession::create([
                    'event_id' => $event->id,
                    'session'  => $session,
                    'session_time'=> $req->session_time[$key] ?? null,
                ]);
            }


            foreach ($req->speakers['name'] as $key => $name) {
                EventSpeaker::create([
                    'event_id'    => $event->id,
                    'name'        => $name,
                    'designation' => $req->speakers['designation'][$key],
                    'university'  => $req->speakers['university'][$key],
                    'country_id'  => $req->speakers['country_id'][$key],
                ]);
            }


            return response(
                    ['msg'=>'Saved successfully.']
                ); 
        }elseif($name=="update_event"){

            $validator=\Validator::make($req->all(), [

                // Basic info
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'description' => 'required|string',

                // Event format & venue
                'session_format' => 'required|in:in_person,online',

                'venue_session_link'=> 'nullable|string|',
                // 'venue_address'  => 'required_if:session_format,in_person|string|max:255',
                // 'venue_city'     => 'required_if:session_format,in_person|string|max:100',
                'venue_post_code'=> 'nullable|string|max:20',
                // 'venue_country'  => 'required|integer',

                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

                'registration_deadline'       => 'required|date_format:d-m-Y',
                'registration_deadline_time'  => 'required|date_format:H:i',

                // Event properties
                'level'    => 'required|in:beginner,intermediate,advanced',
                'capacity' => 'required|integer|min:1',
                'max_reservation' => 'required|integer',

                // Language
                'language'   => 'required|array|min:1',
                'language.*' => 'string|max:50',

                // Audience
                //'audience'      => 'required|array|min:1',
                //'audience.*'    => 'integer',

               // 'aud_country'   => 'required|array|min:1',
               // 'aud_country.*' => 'integer|exists:countries,id',

                // Admission
                'admission_type' => 'required|in:free,paid',
                'admission_currency' => 'required_if:admission_type,paid|string|max:5',
                'admission_amount'   => 'required_if:admission_type,paid|numeric|min:0',

                // Learning & skills
                'learning'   => 'required|array|min:1',
                'learning.*' => 'string|max:255',

                'skills'     => 'required|array|min:1',
                'skills.*'   => 'string|max:255',

                // Requirements
                //'requirements'   => 'nullable|array',
               // 'requirements.*' => 'string',

                // Session info
                'session'      => 'required|array|min:1',
                'session.*'    => 'string|max:20',

                'session_time'   => 'required|array|min:1',
                'session_time.*' => 'date_format:H:i',

                // Speakers
                'speakers.name'        => 'required|array|min:1',
                'speakers.name.*'      => 'required|string|max:255',

                'speakers.designation' => 'required|array|min:1',
                'speakers.designation.*' => 'required|string|max:255',

                'speakers.university'  => 'required|array|min:1',
                'speakers.university.*'=> 'required|string|max:255',

                'speakers.country_id'  => 'required|array|min:1',
                'speakers.country_id.*'=> 'required|integer|exists:countries,id',

                // Certificates
                'certificate_completion'   => 'nullable|boolean',
                'certificate_participation'=> 'nullable|boolean',

                // Host
               // 'host_type' => 'required|in:company,member',
               // 'ref_id'    => 'required|integer',

            ], [ 

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',

                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                'venue_address.required_if' => 'Venue address is required for in-person events.',
                'venue_city.required_if'    => 'Venue city is required for in-person events.',

                'venue_country.required' => 'Venue country is required.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

                // 'registration_deadline.before_or_equal' =>
                //     'Registration deadline must be on or before the event start date.',

                'level.required' => 'Please select an event level.',

                'capacity.required' => 'Event capacity is required.',
                'capacity.min'      => 'Event capacity must be at least 1.',

                'max_reservation.gte' =>
                    'Maximum reservation must be greater than or equal to capacity.',

               'language.required' => 'Please select at least one language.',

                //'audience.required' => 'Please select at least one audience type.',

                //'aud_country.required' => 'Please select at least one audience country.',

                'admission_type.required' => 'Please select admission type.',
                'admission_currency.required_if' =>
                    'Admission currency is required for paid events.',
                'admission_amount.required_if' =>
                    'Admission amount is required for paid events.',

                'learning.required' => 'Please add at least one learning outcome.',
                'skills.required'   => 'Please add at least one skill.',

                'session.required' => 'Please select at least one session year.',
                'session_time.required' => 'Please provide session time.',

                'speakers.name.required' => 'At least one speaker is required.',
                'speakers.name.*.required' => 'Speaker name is required.',

                // 'host_type.required' => 'Host type is required.',
                 

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('admin')->user();

            $editEvent = Event::findOrFail($req->id);

            $editEvent->update([
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,

                'session_format' => $req->session_format,

                'venue_session_link'=> $req->venue_session_link,
                'venue_address' => $req->venue_address,
                'venue_city'    => $req->venue_city,
                'venue_post_code'=> $req->venue_post_code,
                'venue_country' => $req->venue_country,

                'start_date' => \Carbon\Carbon::createFromFormat('d-m-Y', $req->start_date)->format('Y-m-d'),
                'start_time' => $req->start_time,

                'end_date'   => \Carbon\Carbon::createFromFormat('d-m-Y', $req->end_date)->format('Y-m-d'),
                'end_time'   => $req->end_time,

                'registration_deadline' =>
                    \Carbon\Carbon::createFromFormat('d-m-Y', $req->registration_deadline)->format('Y-m-d'),
                'registration_deadline_time' => $req->registration_deadline_time,

                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,

                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,

                'certificate_completion' => $req->certificate_completion ?? 0,
                'certificate_participation' => $req->certificate_participation ?? 0,

                'host_type' => $req->host_type,
                'host_member_id'  => $req->host_member_id,
                'host_company_id' => $req->host_company_id, 
            ]);

            // Update Languages
            $languages = array_filter(array_map('trim', explode(',', $req->language)));

            // Remove existing languages first
            EventLanguage::where('event_id', $editEvent->id)->delete();

            // Insert new languages
            foreach ($languages as $lang) {
                EventLanguage::create([
                    'event_id' => $editEvent->id,
                    'language' => $lang,
                ]);
            }

            // Update Audience
            EventAudience::where('event_id', $editEvent->id)->delete();

            foreach ($req->audience as $aud) {
                EventAudience::create([
                    'event_id' => $editEvent->id,
                    'audience' => $aud,
                ]);
            }

            // Update Audience Countries
            EventAudienceCountry::where('event_id', $editEvent->id)->delete();

            foreach ($req->aud_country as $country) {
                EventAudienceCountry::create([
                    'event_id' => $editEvent->id,
                    'country_id' => $country,
                ]);
            }

            // Update Learning
            EventLearning::where('event_id', $editEvent->id)->delete();

            foreach ($req->learning as $learn) {
                EventLearning::create([
                    'event_id' => $editEvent->id,
                    'learning' => $learn,
                ]);
            }

            // Update Skills
            $skills = array_filter(array_map('trim', explode(',', $req->skills)));

            EventSkill::where('event_id', $editEvent->id)->delete();

            foreach ($skills as $skill) {
                EventSkill::create([
                    'event_id' => $editEvent->id,
                    'skill' => $skill,
                ]);
            }

            // Update Sessions
            EventSession::where('event_id', $editEvent->id)->delete();

            foreach ($req->session as $key => $session) {
                EventSession::create([
                    'event_id'    => $editEvent->id,
                    'session'     => $session,
                    'session_time'=> $req->session_time[$key] ?? null,
                ]);
            }

            // Update requirements
            EventRequirement::where('event_id', $editEvent->id)->delete(); 

            foreach ($req->requirements as $reqItem) {
                EventRequirement::create([
                    'event_id' => $editEvent->id,
                    'requirement' => $reqItem,
                ]);
            }


            // Update requirements
            EventSpeaker::where('event_id', $editEvent->id)->delete(); 

            foreach ($req->speakers['name'] as $key => $name) {
                EventSpeaker::create([
                    'event_id'    => $editEvent->id,
                    'name'        => $name,
                    'designation' => $req->speakers['designation'][$key],
                    'university'  => $req->speakers['university'][$key],
                    'country_id'  => $req->speakers['country_id'][$key],
                ]);
            } 


            return response(
                ['msg'=>'Updated successfully.']
            );


        }elseif($name=="delete_event"){

            $event = Event::findOrFail($req->delete_id);

            // Delete related data first
            $event->audiences()->delete();
            $event->audienceCountries()->delete();
            $event->languages()->delete();
            $event->learnings()->delete();
            $event->requirements()->delete();
            $event->sessions()->delete();
            $event->skills()->delete();
            $event->speakers()->delete();

            // Finally delete event
            $event->delete();

            return response(
                ['msg'=>'Deleted successfully.']
            );
        }elseif($name=="create_membership_event"){
            $validator=\Validator::make($req->all(), [
                'member_id' =>'required', 
            ],[
                'member_id.required'=>'Membership No field is required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $adminUser = Auth::guard('admin')->user();

            EventMembership::create([
                'event_id'=> $req->event_id,
                'member_id'=> $req->member_id,
                'comments'=> $req->comments,
                'created_by'=> $adminUser->id,
            ]);

            return response(
                ['msg'=>'Member created successfully.']
            );
        }elseif($name=="delete_event_membership"){
            
            $eventMembership = EventMembership::findOrFail($req->delete_id);

            $eventMembership->delete();

            return response(
                ['msg'=>'Member deleted successfully.']
            );
        }elseif($name=="delete_membership"){

            $membership = ResearchCafe::findOrFail($req->delete_id);

            $membership->delete();

            return response(
                ['msg'=>'Member deleted successfully.']
            );
        }
    }
}
