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
use App\Models\SeatReservationMembership;
use App\Country;
use Carbon\Carbon;
use Session;
use Mail;
use Auth;
use Hash;
use DB;
use Illuminate\Support\Str;
use Stripe;


class BasicController extends Controller
{
      public function ajax_get($name, Request $req)
	{
		if($name=='available_ref_no_search') {

		}elseif(empty($name)){
            return response([
            'msg'=>'Invalid request please insert correct value!.'
            ], 403);
        }
	}

	public function ajax_post($name, Request $req)
	{
            $carbon=new \Carbon\Carbon;

		if($name=="cafe_become_a_member_signup"){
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

                  $normalizedEmail = normalize_research_cafe_email($req->email);
                  if(research_cafe_email_exists($normalizedEmail)){
                        return response(['msg' => 'This email is already registered. Please log in or use a different email.'], 422);
                  }

                  $cafeData = new ResearchCafe;
                  $cafeData->first_name =$req->first_name;
                  $cafeData->last_name =$req->last_name;
                  $cafeData->email = $normalizedEmail;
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

                  Mail::to($normalizedEmail)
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

                  $normalizedEmail = normalize_research_cafe_email($req->email);

                  if(research_cafe_email_exists($normalizedEmail)){
                        return response(['msg'=>'This email is already registered in cafe portal.'], 403);
                  }

                  if($req->current_level == 2 || $req->current_level == 3){ //PhD Applicant || Student

                        $existsApplicant = User::whereRaw('LOWER(TRIM(email)) = ?', [$normalizedEmail])->exists();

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

                        $existsSupervisor = Supervisor::whereRaw('LOWER(TRIM(email)) = ?', [$normalizedEmail])->exists();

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
                        ['email' => $normalizedEmail, 'user_type' => 'cafe_user'],
                        ['otp' => $otp, 'expires_at' => $expiry]
                  );

                  $data['otp'] = $otp;
                  $request_email = $normalizedEmail;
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

                  $validator=\Validator::make($req->all(), [
                        'new_email' => [
                              'required',
                              'email',
                              'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                              'max:255',
                        ],
                        'email' => 'required|email',
                        'current_level' => 'required',
                  ], [
                        'new_email.required' => 'Please enter a new email address.',
                        'new_email.email' => 'Please enter a valid email address.',
                        'new_email.regex' => 'Please enter a valid email address.',
                  ]);

                  if($validator->fails()){
                        $errors=$validator->errors()->all();
                        return response(['msg'=>$errors[0]], 422);
                  }

                  $newEmail = strtolower(trim($req->new_email));
                  $oldEmail = strtolower(trim($req->email));

                  if($newEmail === $oldEmail){
                        return response(['msg'=>'Please enter a different email address from your existing one.'], 422);
                  }

                  if(ResearchCafe::where('email', $newEmail)->exists()){
                        return response(['msg'=>'This email is already registered in cafe portal.'], 403);
                  }

                  if(in_array((int) $req->current_level, [2, 3], true) && User::where('email', $newEmail)->exists()){
                        return response(['msg'=>'An account already exists in the applicant portal with this email address.'], 403);
                  }

                  if((int) $req->current_level === 5 && Supervisor::where('email', $newEmail)->exists()){
                        return response(['msg'=>'An account already exists in the supervisor portal with this email address.'], 403);
                  }

                  $otp = random_int(10000, 99999);
                  $expiry = Carbon::now()->addMinutes(15);

                  EmailVerificationOtp::updateOrCreate(
                        ['email' => $newEmail, 'user_type' => 'cafe_user'],
                        ['otp' => $otp, 'expires_at' => $expiry]
                  );

                  $data['otp'] = $otp;
                  $request_email = $newEmail;
                  $from = 'notification@researchadmission.com';

                  Mail::send('email.email_verification_code',$data, function ($message) use ($request_email,$from) {
                        $message->from($from);
                        $message->to($request_email)->subject('Your One-Time Verification Code');
                  });

                  return response()->json([
                        'msg'=>'Please check your email. We have sent you a verification code your email address.',
                        'data' => [
                              'req_email' => $newEmail,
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
                        ], 403);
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
                  'email' => 'required|email|max:255',
                  'height_academic_level' => 'required|in:00,01,02,03,04,05,06,07,08,09,10',
            ];

            // university required only for level 1,3,5,6
            if (in_array($req->current_level, [1, 3, 5, 6])) {
                  $rules['university'] = 'required|string|max:50';
            }

            if (in_array($req->current_level, [4,5,6])) {
                  $rules['designation'] = 'required|string|max:50';
            }

            $validator=\Validator::make($req->all(), $rules, [
                  'university.required'      => 'The Institute field is required.',
                  'university.string'        => 'The Institute name must be a valid string.',
                  'university.max'           => 'The Institute name may not be greater than 50 characters.',

                  'designation.required'      => 'The designation field is required.',

                  'height_academic_level.required'  => 'The academic level field is required.',
                  'height_academic_level.string'    => 'The academic level must be a valid value.',
            ]);

            if($validator->fails()){
                  $errors=$validator->errors()->all();
                  return response(['msg'=>$errors[0]], 422);
            }

            if($req->current_level == 1){
                $designation = 'Student';
            }elseif($req->current_level == 2){
                $designation = 'PhD Applicant';
            }elseif($req->current_level == 3){
                $designation = 'PhD Student';
            }elseif(in_array($req->current_level, [4,5,6])){
                $designation = $req->designation;
            }

            $normalizedEmail = normalize_research_cafe_email($req->email);
            if(research_cafe_email_exists($normalizedEmail)){
                  return response(['msg' => 'This email is already registered. Please log in or use a different email.'], 422);
            }

            try {
                  $cafeData = DB::transaction(function () use ($req, $normalizedEmail, $designation) {
                        $exists = ResearchCafe::whereRaw('LOWER(TRIM(email)) = ?', [$normalizedEmail])
                              ->lockForUpdate()
                              ->exists();
                        if ($exists) {
                              throw new \RuntimeException('duplicate_research_cafe_email');
                        }

                        $cafeData = new ResearchCafe;
                        $cafeData->current_level = $req->current_level;
                        $cafeData->first_name = $req->first_name;
                        $cafeData->last_name = $req->last_name;
                        $cafeData->email = $normalizedEmail;
                        $cafeData->password = Hash::make($req->password);
                        $cafeData->dob = $req->dob ? Carbon::parse($req->dob)->format('Y-m-d') : NULL;
                        $cafeData->nationality = $req->nationality;
                        $cafeData->gender = $req->gender;
                        $cafeData->present_location = $req->current_location;
                        $cafeData->university  = $req->university;
                        $cafeData->designation  = $designation;
                        $cafeData->institute_country  = $req->institute_country;
                        $cafeData->height_academic_level = $req->height_academic_level;
                        $cafeData->is_research_professional = $req->is_research_professional;
                        $cafeData->membership_number = membershipNumber($req->current_level, null);
                        $cafeData->joining_purpose = $req->joining_purpose ?  json_encode($req->joining_purpose, true) : '';
                        $cafeData->others_joining_purpose_reaseons = $req->others_joining_purpose_reaseons;
                        $cafeData->save();

                        return $cafeData;
                  });
            } catch (\RuntimeException $e) {
                  if ($e->getMessage() === 'duplicate_research_cafe_email') {
                        return response(['msg' => 'This email is already registered. Please log in or use a different email.'], 422);
                  }
                  throw $e;
            }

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

            }
      }
}
