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
use App\Models\SeatReservationCancellationLog;
use App\Models\EventTag;
use App\Models\HostManagement;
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

        }elseif($name=="create_course_workshop"){
            $rules = [
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'event_by'    => 'required|string|max:255',
                'banner'      => 'nullable|image|dimensions:min_width=1200,min_height=630',
                'description' => 'required|string',
                'session_format' => 'required|in:online,in_person',
                'admission_type' => 'required|in:free,paid',
                //'host_type' => 'required|in:member,company',
            ];

            if ($req->session_format == 'online') {

                $rules['start_date_online'] = 'required|date';
                $rules['start_time_online'] = 'required';
                $rules['end_date_online']   = 'required|date|after_or_equal:start_date_online';
                $rules['end_time_online']   = 'required';
                $rules['registration_deadline_online'] = 'nullable|date|before:start_date_online';

                $rules['venue_session_link'] = 'nullable|url';

            } else {

                $rules['start_date_ip'] = 'required|date';
                $rules['start_time_ip'] = 'required';
                $rules['end_date_ip']   = 'required|date|after_or_equal:start_date_ip';
                $rules['end_time_ip']   = 'required';
                $rules['registration_deadline_ip'] = 'nullable|date|before:start_date_ip';

                $rules['venue_name']    = 'required';
                $rules['venue_address'] = 'required';
                $rules['venue_city']    = 'required';
                $rules['venue_post_code']= 'required';
                $rules['venue_country'] = 'required';
            }

            if($req->admission_type == 'paid'){
                $rules['admission_amount'] = 'required|numeric';
                $rules['admission_currency'] = 'required';
            }

            $validator = \Validator::make($req->all(), $rules,[

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',
                'summary.required' => 'Event summary is required.',
                // Banner
                'banner.image' => 'Banner must be an image file.',
                'banner.dimensions' => 'Banner must be at least 1200x630 pixels.',

                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                // ONLINE
                'start_date_online.required' => 'Start date is required.',
                'start_time_online.required' => 'Start time is required.',
                'end_date_online.required'   => 'End date is required.',
                'end_date_online.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_online.before' => 'Registration deadline must be before the start date.',

                // IN PERSON
                'start_date_ip.required' => 'Start date is required.',
                'start_time_ip.required' => 'Start time is required.',
                'end_date_ip.required'   => 'End date is required.',
                'end_date_ip.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_ip.before' => 'Registration deadline must be before the start date.',

                // Venue
                'venue_session_link.required' => 'Session link is required for online event.',
                'venue_session_link.url'      => 'Please enter a valid URL.',

                'venue_name.required'    => 'Venue name is required.',
                'venue_address.required' => 'Venue address is required.',
                'venue_city.required'    => 'City is required.',
                'venue_post_code.required'=> 'Post code is required.',
                'venue_country.required' => 'Country is required.',

                'admission_type.required' => 'Admission type is required.',
                'admission_amount.required' => 'Ticket price field is required.',
                'admission_currency.required' => 'Currency field is required.',

                //'host_type.required' => 'Host type field is required.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

        

            $user = Auth::guard('researchcafe')->user();

            if (($req->action_type ?? '') === 'pending') {
                $agreementSigned = HostManagement::where('user_id', $user->id)
                    ->whereNotNull('consultant_signed_at')
                    ->exists();
                if (!$agreementSigned) {
                    return response(['msg' => 'Please sign the consultant agreement before submitting for review.'], 422);
                }
            }

            if ($req->session_format == 'online') {

                $start_datetime = ($req->start_date_online && $req->start_time_online)
                    ? Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_online && $req->end_time_online)
                    ? Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $reg_datetime = null;
                if ($req->filled('registration_deadline_online')) {
                    $regTime = $req->registration_deadline_time_online ?: '23:59:59';
                    $reg_datetime = Carbon::parse($req->registration_deadline_online . ' ' . $regTime)
                        ->format('Y-m-d H:i:s');
                }

                $time_zone = $req->time_zone_online;

            } else {

                $start_datetime = ($req->start_date_ip && $req->start_time_ip)
                    ? Carbon::parse($req->start_date_ip . ' ' . $req->start_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_ip && $req->end_time_ip)
                    ? Carbon::parse($req->end_date_ip . ' ' . $req->end_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;

                $reg_datetime = null;
                if ($req->filled('registration_deadline_ip')) {
                    $regTime = $req->registration_deadline_time_ip ?: '23:59:59';
                    $reg_datetime = Carbon::parse($req->registration_deadline_ip . ' ' . $regTime)
                        ->format('Y-m-d H:i:s');
                }

                $time_zone = $req->time_zone_ip;
            } 

            $createType = $req->create_type;

            $year = Carbon::now()->format('Y');

            $yearPrefix = now()->format('y');

            // Current Month => 03
            $monthPrefix = now()->format('m');


            $lastSerial = DB::table('events')
                ->where('create_type', $createType)
                ->whereYear('created_at', $year)
                ->max('content_serial');

            $next = $lastSerial ? $lastSerial + 1 : 1;

            $formattedSequence = str_pad($next, 3, '0', STR_PAD_LEFT);

            $prefix = strtoupper(substr($createType, 0, 3));

            $generateCode = [
                'code' => "{$prefix}-{$yearPrefix}{$monthPrefix}-{$formattedSequence}",
                'serial' => $next
            ];

            $event = Event::create([
                'create_type'  => $req->create_type, // 2 = Workshop; 3 = Course
                'generate_code'=> $generateCode['code'],
                'content_serial'=> $generateCode['serial'],
                // New content always starts as draft (submit-for-review → pending; admin approve → publish)
                'action_type'  => in_array($req->action_type, ['draft', 'pending'], true) ? $req->action_type : 'draft',
                'event_by'     => $req->event_by ?? 'Research Café',
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,
                'session_format' => $req->session_format,
                'venue_session_link'=> $req->venue_session_link,
                'venue_name'    => $req->venue_name,
                'venue_address' => $req->venue_address,
                'venue_city'    => $req->venue_city,
                'venue_post_code'=> $req->venue_post_code,
                'venue_country' => $req->venue_country,
                'start_date'    => $start_datetime,
                'pending_start_date' => null,
                'end_date'      => $end_datetime, 
                'registration_deadline' => $reg_datetime, 
                'time_zone' => $time_zone,
                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,
                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,
                'certificate_completion' => $req->certificate_completion,
                'certificate_participation' => $req->certificate_participation,
                'host_type'        => 'member',
                'host_member_id'   =>$user->id, 
                'event_category'   => $req->event_category,
                'featured_status'  => 0,
                'audience_country' => $req->audience_country,
                'created_by'=> $user->id,
                'host_status'=> 1,
            ]);

            if($req->banner instanceof \Illuminate\Http\UploadedFile){

                $media = upload_aws_media($req->banner,[
                    'model' =>get_class($event),
                    'model_id'=>$event->id,
                    'document_type'=>'event_banner'
                ]);

                $event_data = Event::find($event->id);
                $event_data->banner = $media->id;
                $event_data->update();
            }

            $eventId = $event->id;

            if ($req->filled('audience') && is_array($req->audience)) {
                foreach ($req->audience as $aud) {
                    if (empty(trim($aud))) continue;
                    EventAudience::create([
                        'event_id' => $eventId,
                        'audience' => $aud,
                    ]);
                }
            }

            if ($req->filled('languages') && is_array($req->languages)) {
                foreach ($req->languages as $lang) {
                    if (empty(trim($lang))) continue;
                    EventLanguage::create([
                        'event_id' => $eventId,
                        'language' => $lang,
                    ]);
                }
            }

            if ($req->filled('tags') && is_array($req->tags)) {
                foreach ($req->tags as $tag) {
                    if (empty(trim($tag))) continue;
                    EventTag::create([
                        'event_id' => $eventId,
                        'tag' => $tag,
                    ]);
                }
            } 
                

            return response([
                'msg'=>'Saved as draft successfully.',
                'content_id' => $eventId
            ]); 

        }elseif($name=="update_course_workshop"){

            $rules = [
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'event_by'    => 'required|string|max:255',
                'banner'      => 'nullable|image|dimensions:min_width=1200,min_height=630',
                'description' => 'required|string',
                'session_format' => 'required|in:online,in_person',
                'admission_type' => 'required|in:free,paid', 
            ];

            if ($req->session_format == 'online') {

                $rules['start_date_online'] = 'required|date';
                $rules['start_time_online'] = 'required';
                $rules['end_date_online']   = 'required|date|after_or_equal:start_date_online';
                $rules['end_time_online']   = 'required';
                $rules['registration_deadline_online'] = 'nullable|date|before:start_date_online';

                $rules['venue_session_link'] = 'nullable|url';

            } else {

                $rules['start_date_ip'] = 'required|date';
                $rules['start_time_ip'] = 'required';
                $rules['end_date_ip']   = 'required|date|after_or_equal:start_date_ip';
                $rules['end_time_ip']   = 'required';
                $rules['registration_deadline_ip'] = 'nullable|date|before:start_date_ip';
            }

            if($req->admission_type == 'paid'){
                $rules['admission_amount'] = 'required|numeric';
                $rules['admission_currency'] = 'required';
            }

            $validator = \Validator::make($req->all(), $rules,[

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',
                'summary.required' => 'Event summary is required.',
                // Banner
                'banner.image' => 'Banner must be an image file.',
                'banner.dimensions' => 'Banner must be at least 1200x630 pixels.',

                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                // ONLINE
                'start_date_online.required' => 'Start date is required.',
                'start_time_online.required' => 'Start time is required.',
                'end_date_online.required'   => 'End date is required.',
                'end_date_online.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_online.before' => 'Registration deadline must be before the start date.',

                // IN PERSON
                'start_date_ip.required' => 'Start date is required.',
                'start_time_ip.required' => 'Start time is required.',
                'end_date_ip.required'   => 'End date is required.',
                'end_date_ip.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_ip.before' => 'Registration deadline must be before the start date.',

                // Venue
                'venue_session_link.required' => 'Session link is required for online event.',
                'venue_session_link.url'      => 'Please enter a valid URL.',

                'admission_type.required' => 'Admission type is required.',
                'admission_amount.required' => 'Ticket price field is required.',
                'admission_currency.required' => 'Currency field is required.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            if ($req->session_format == 'online') { 

                $start_datetime = ($req->start_date_online && $req->start_time_online)
                    ? Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_online && $req->end_time_online)
                    ? Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $reg_datetime = null;
                if ($req->filled('registration_deadline_online')) {
                    $regTime = $req->registration_deadline_time_online ?: '23:59:59';
                    $reg_datetime = Carbon::parse($req->registration_deadline_online . ' ' . $regTime)
                        ->format('Y-m-d H:i:s');
                }

                $time_zone = $req->time_zone_online;

            } else { 
                $start_datetime = ($req->start_date_ip && $req->start_time_ip)
                    ? Carbon::parse($req->start_date_ip . ' ' . $req->start_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_ip && $req->end_time_ip)
                    ? Carbon::parse($req->end_date_ip . ' ' . $req->end_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;


                $reg_datetime = null;
                if ($req->filled('registration_deadline_ip')) {
                    $regTime = $req->registration_deadline_time_ip ?: '23:59:59';
                    $reg_datetime = Carbon::parse($req->registration_deadline_ip . ' ' . $regTime)
                        ->format('Y-m-d H:i:s');
                }

                $time_zone = $req->time_zone_ip;
            }       

            $editEvent = Event::findOrFail($req->id);
            $previousAction = $editEvent->action_type;
            $requestedAction = $req->input('action_type', $previousAction ?: 'draft');
            $step = (int) $req->current_step;

            // Intermediate step saves must keep the current workflow status
            if (in_array($step, [2, 3], true)) {
                $requestedAction = $previousAction ?: 'draft';
            } else {
                // Hosts can never publish directly
                if ($requestedAction === 'publish') {
                    $requestedAction = in_array($previousAction, ['publish', 'updated'], true)
                        ? 'updated'
                        : 'pending';
                }

                // Any review-panel save on live content requires re-approval
                if (in_array($previousAction, ['publish', 'updated'], true)
                    && in_array($requestedAction, ['draft', 'pending', 'updated'], true)) {
                    $requestedAction = 'updated';
                }
            }

            $liveStart = $editEvent->start_date
                ? Carbon::parse($editEvent->start_date)->format('Y-m-d H:i:s')
                : null;
            $proposedStart = $start_datetime
                ? Carbon::parse($start_datetime)->format('Y-m-d H:i:s')
                : null;

            /*
             | Workflow:
             |   create → draft
             |   submit for review → pending
             |   admin approve → publish
             |   AFTER publish only:
             |     - any host change → action_type = updated
             |     - start date/time changed → also store pending_start_date (keep live start_date)
             |     - start date/time NOT changed → do NOT write pending_start_date
             |   draft / pending: always write start_date directly, never pending_start_date
             */
            $isAfterPublish = in_array($previousAction, ['publish', 'updated'], true);
            $startDatePayload = $proposedStart ?: $editEvent->start_date;
            $pendingStartPayload = null;

            if ($isAfterPublish) {
                $startDateChanged = $proposedStart && $proposedStart !== $liveStart;

                if ($startDateChanged) {
                    // Keep published live start; record the new start for admin approval
                    $startDatePayload = $editEvent->start_date;
                    $pendingStartPayload = $proposedStart;
                    if (!in_array($step, [2, 3], true)) {
                        $requestedAction = 'updated';
                    }
                } elseif ($proposedStart && $proposedStart === $liveStart) {
                    // Start unchanged / reverted to live — no pending record
                    $startDatePayload = $editEvent->start_date;
                    $pendingStartPayload = null;
                } else {
                    // No start in request — preserve current live + any existing pending
                    $startDatePayload = $editEvent->start_date;
                    $pendingStartPayload = $editEvent->pending_start_date;
                }
            }
            // else draft/pending: $startDatePayload = proposed start, $pendingStartPayload = null

            $isFirstSubmitForReview = $requestedAction === 'pending'
                && !in_array($previousAction, ['pending', 'publish', 'updated'], true);

            if ($isFirstSubmitForReview) {
                $agreementSigned = HostManagement::where('user_id', $user->id)
                    ->whereNotNull('consultant_signed_at')
                    ->exists();
                if (!$agreementSigned) {
                    return response(['msg' => 'Please sign the consultant agreement before submitting for review.'], 422);
                }
            }

            $editEvent->update([
                'action_type'  => $requestedAction,
                'event_by'     => $req->event_by ?? 'Research Café', 
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,
                'session_format' => $req->session_format,
                'venue_session_link'=> $req->venue_session_link,
                'venue_name'    => $req->venue_name,
                'venue_address' => $req->venue_address,
                'venue_city'    => $req->venue_city,
                'venue_post_code'=> $req->venue_post_code,
                'venue_country' => $req->venue_country,
                'start_date'    => $startDatePayload,
                'pending_start_date' => $pendingStartPayload,
                'end_date'      => $end_datetime, 
                'registration_deadline' => $reg_datetime, 
                'time_zone' => $time_zone,
                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,
                'admission_type'  => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount'   => $req->admission_amount,
                'certificate_completion'    => $req->certificate_completion,
                'certificate_participation' => $req->certificate_participation,
                'host_type'        => 'member',
                'host_member_id'   => $user->id, 
                'event_category'   => $req->event_category,
                'featured_status'  => 0,
                'audience_country' => $req->audience_country,
                'updated_by'   => $user->id,
               // 'host_status'=> 1,

            ]);

            // CASE 1: New image upload
            if ($req->banner instanceof \Illuminate\Http\UploadedFile) {

                // delete old image
                if ($editEvent->banner) {
                    delete_aws_media($editEvent->banner);
                }

                // upload new image
                $media = upload_aws_media($req->banner, [
                    'model' => get_class($editEvent),
                    'model_id' => $editEvent->id,
                    'document_type' => 'event_banner'
                ]);

                $editEvent->update([
                    'banner' => $media->id
                ]);
            }

            // CASE 2: Remove button clicked (from frontend)
            elseif ($req->remove_banner == "1") {

                if ($editEvent->banner) {
                    delete_aws_media($editEvent->banner);
                }

                $editEvent->update([
                    'banner' => null
                ]);
            }

            // CASE 3: Do nothing (keep old image)

            $eventId = $editEvent->id;

            // Audience
            $newAudience = collect($req->audience)
                ->filter(fn($aud) => !empty(trim($aud)))
                ->map(fn($aud) => trim($aud))
                ->unique()
                ->values();

            $existingAudience = EventAudience::where('event_id', $eventId)
                ->pluck('audience');

                // Delete removed ones
            EventAudience::where('event_id', $eventId)
                ->whereNotIn('audience', $newAudience)
                ->delete();

            // Insert new ones
            foreach ($newAudience as $aud) {
                if (!$existingAudience->contains($aud)) {
                    EventAudience::create([
                        'event_id' => $eventId,
                        'audience' => $aud,
                    ]);
                }
            }

            // Languages
            $newLanguages = collect($req->languages)
                ->filter(fn($lang) => !empty(trim($lang)))
                ->map(fn($lang) => trim($lang))
                ->unique()
                ->values();

            $existingLanguages = EventLanguage::where('event_id', $eventId)
                ->pluck('language');

            // Delete removed ones
            EventLanguage::where('event_id', $eventId)
                ->whereNotIn('language', $newLanguages)
                ->delete();

            // Insert new ones
            foreach ($newLanguages as $lang) {
                if (!$existingLanguages->contains($lang)) {
                    EventLanguage::create([
                        'event_id' => $eventId,
                        'language' => $lang,
                    ]);
                }
            }

            // Tags
            $newTags = collect($req->tags)
                ->filter(fn($tag) => !empty(trim($tag)))
                ->map(fn($tag) => trim($tag))
                ->unique()
                ->values();

            $existingTags = EventTag::where('event_id', $eventId)
                ->pluck('tag')
                ->map(fn($tag) => trim($tag));

            // Delete removed
            EventTag::where('event_id', $eventId)->get()->each(function ($item) use ($newTags) {
                if (!$newTags->contains(trim($item->tag))) {
                    $item->delete();
                }
            });

            // Insert new
            foreach ($newTags as $tag) {
                if (!$existingTags->contains($tag)) {
                    EventTag::create([
                        'event_id' => $eventId,
                        'tag' => $tag,
                    ]);
                }
            }


            // Event Learning
            $newLearning = collect($req->learning)
                ->filter(fn($learn) => !empty(trim($learn)))
                ->map(fn($learn) => trim($learn))
                ->unique()
                ->values();

            $existingLearning = EventLearning::where('event_id', $eventId)
                ->pluck('learning');

            // Delete removed ones
            EventLearning::where('event_id', $eventId)
                ->whereNotIn('learning', $newLearning)
                ->delete();

            // Insert new ones
            foreach ($newLearning as $learn) {
                if (!$existingLearning->contains($learn)) {
                    EventLearning::create([
                        'event_id' => $eventId,
                        'learning' => $learn,
                    ]);
                }
            }

            // Event Skill
            $newSkils = collect($req->skills)
                ->filter(fn($skill) => !empty(trim($skill)))
                ->map(fn($skill) => trim($skill))
                ->unique()
                ->values();

            $existingSkils = EventSkill::where('event_id', $eventId)
                ->pluck('skill');

            // Delete removed ones
            EventSkill::where('event_id', $eventId)
                ->whereNotIn('skill', $newSkils)
                ->delete();

            // Insert new ones
            foreach ($newSkils as $skill) {
                if (!$existingSkils->contains($skill)) {
                    EventSkill::create([
                        'event_id' => $eventId,
                        'skill' => $skill,
                    ]);
                }
            }


            // Event Requirement
            $newRequirement = collect($req->requirements)
                ->filter(fn($reqItem) => !empty(trim($reqItem)))
                ->map(fn($reqItem) => trim($reqItem))
                ->unique()
                ->values();

            $existingRequirement = EventRequirement::where('event_id', $eventId)
                ->pluck('requirement');

            // Delete removed ones
            EventRequirement::where('event_id', $eventId)
                ->whereNotIn('requirement', $newRequirement)
                ->delete();

            // Insert new ones
            foreach ($newRequirement as $reqItem) {
                if (!$existingRequirement->contains($reqItem)) {
                    EventRequirement::create([
                        'event_id' => $eventId,
                        'requirement' => $reqItem,
                    ]);
                }
            }

            $ids          = $req->input('session_id', []); // existing session IDs
            $titles       = $req->input('session_title', []);
            $shours       = $req->input('from_hour', []);
            $sminutes     = $req->input('from_minute', []);
            $ehours       = $req->input('to_hour', []);
            $eminutes     = $req->input('to_minute', []);
            $descriptions = $req->input('session_description', []);

            DB::transaction(function() use ($eventId, $ids, $titles, $shours, $sminutes, $ehours, $eminutes, $descriptions) {

                $keepIds = []; //  track IDs to keep

                foreach ($titles as $index => $title) {

                    if (empty($title)) continue;

                    $start = sprintf('%02d:%02d:00', $shours[$index] ?? 0, $sminutes[$index] ?? 0);
                    $end = sprintf('%02d:%02d:00', $ehours[$index] ?? 0, $eminutes[$index] ?? 0);

                    if (!empty($ids[$index])) {
                        // Update existing session
                        EventSession::where('id', $ids[$index])
                                    ->update([
                                        'session'    => $title,
                                        'start_time' => $start,
                                        'end_time'   => $end,
                                        'description'=> $descriptions[$index] ?? null,
                                    ]);

                        $keepIds[] = $ids[$index]; // keep existing ID

                    } else {
                        // Create new session
                        $session = EventSession::create([
                            'event_id'   => $eventId,
                            'session'    => $title,
                            'start_time' => $start,
                            'end_time'   => $end,
                            'description'=> $descriptions[$index] ?? null,
                        ]);

                        $keepIds[] = $session->id; //  include new ID
                    }
                }

                // delete removed sessions
                EventSession::where('event_id', $eventId)
                            ->whereNotIn('id', $keepIds)
                            ->delete();
            }); 

            if ($req->current_step == 2) {
                return response(['msg' => 'Now proceed to the next step.']);
            }

            if ($req->current_step == 3) {
                return response(['msg' => 'Please review and publish it.']);
            }

            if (in_array($requestedAction, ['draft', 'pending', 'publish', 'updated'], true)) {

                if ($requestedAction === 'draft') {
                    $message = 'Saved as draft successfully.';
                } elseif ($requestedAction === 'pending') {
                    $message = $previousAction === 'pending'
                        ? 'Changes saved. Still in review.'
                        : 'Submitted for review successfully.';
                } elseif ($requestedAction === 'updated') {
                    $message = 'Changes saved. Waiting for Admin approval. The previous published version remains live until approved.';
                } else {
                    $message = 'Updated successfully.';
                }

                return response([
                    'msg' => $message,
                    'action_type' => $requestedAction,
                ]);
            }

        }elseif($name=="delete_host_course_workshop"){

            $event = Event::findOrFail($req->delete_id); 
            // Delete related data first
            $event->audiences()->delete(); 
            $event->languages()->delete();
            $event->learnings()->delete();
            $event->requirements()->delete();
            $event->sessions()->delete();
            $event->skills()->delete(); 
            $event->tags()->delete();
            $event->event_reg_members()->delete();

            // Finally delete event
            $event->delete();
            return response(
                ['msg'=>'Deleted successfully.']
            );

        }elseif($name=="update_session_status"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:events,id',
                'status' => 'required|in:completed,cancelled',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('researchcafe')->user();
            $event = Event::where('id', $req->id)
                ->where('host_member_id', $user->id)
                ->firstOrFail();

            // status: 1 = Active; 2 = Completed; 3 = Cancelled
            $event->session_status = $req->status === 'completed' ? 2 : 3;
            $event->updated_by = $user->id;
            $event->save();

            $label = $req->status === 'completed' ? 'Completed' : 'Cancelled';

            return response([
                'msg' => "Session marked as {$label} successfully.",
                'status' => $req->status,
            ]);

        }elseif($name=="save_session_attendance"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:seat_reservation_memberships,id',
                'attendance_status' => 'required|in:attended,absent,pending,withdrawn',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            $reservation = SeatReservationMembership::where('id', $req->id)
                ->whereHas('event', function ($q) use ($user) {
                    $q->where('host_member_id', $user->id);
                })
                ->firstOrFail();

            $currentAttendance = $reservation->attendance_status ?? '';
            if (!in_array($currentAttendance, ['withdrawn', 'refund'], true)) {
                $reservation->attendance_status = $req->attendance_status;
                $reservation->save();
            }

            $withdrawnAtLabel = null;
            if (($reservation->attendance_status ?? '') === 'withdrawn') {
                $withdrawnAt = $reservation->cancelled_at ?: $reservation->updated_at;
                if ($withdrawnAt) {
                    $withdrawnAtLabel = \Carbon\Carbon::parse($withdrawnAt)
                        ->timezone(local_tz($user))
                        ->format('d M Y, h:i A');
                }
            }

            return response([
                'msg' => 'Attendance saved successfully.',
                'id' => $reservation->id,
                'attendance_status' => $reservation->attendance_status,
                'withdrawn_at_label' => $withdrawnAtLabel,
            ]);

        }elseif($name=="save_session_attendance_bulk"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
                'items' => 'required|array|min:1',
                'items.*.id' => 'required|integer|exists:seat_reservation_memberships,id',
                'items.*.attendance_status' => 'required|in:attended,absent,pending,withdrawn',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            $event = Event::where('id', $req->event_id)
                ->where('host_member_id', $user->id)
                ->firstOrFail();

            $saved = 0;
            $withdrawnIds = [];
            foreach ($req->items as $item) {
                if (($item['attendance_status'] ?? '') === 'refund') {
                    continue;
                }
                $updated = SeatReservationMembership::where('id', $item['id'])
                    ->where('event_id', $event->id)
                    ->where(function ($q) {
                        $q->whereNull('attendance_status')
                            ->orWhereNotIn('attendance_status', ['withdrawn', 'refund']);
                    })
                    ->update([
                        'attendance_status' => $item['attendance_status'],
                    ]);

                if ($updated) {
                    $saved++;
                    if ($item['attendance_status'] === 'withdrawn') {
                        $withdrawnIds[] = $item['id'];
                    }
                }
            }

            $viewerTz = local_tz($user);
            $withdrawn = SeatReservationMembership::where('event_id', $event->id)
                ->whereIn('id', $withdrawnIds ?: [0])
                ->get()
                ->map(function ($reservation) use ($viewerTz) {
                    $withdrawnAt = $reservation->cancelled_at ?: $reservation->updated_at;
                    return [
                        'id' => $reservation->id,
                        'withdrawn_at_label' => $withdrawnAt
                            ? \Carbon\Carbon::parse($withdrawnAt)->timezone($viewerTz)->format('d M Y, h:i A')
                            : '',
                    ];
                })
                ->values();

            return response([
                'msg' => "Attendance saved for {$saved} member" . ($saved !== 1 ? 's' : '') . '.',
                'saved' => $saved,
                'withdrawn' => $withdrawn,
            ]);

        }elseif($name=="update_about_yourself"){

            $validator = \Validator::make($req->all(), [
                'about_yourself' => ['required', 'string', function ($attribute, $value, $fail) {
                    $words = preg_split('/\s+/', trim((string) $value), -1, PREG_SPLIT_NO_EMPTY);
                    if (count($words) > 60) {
                        $fail('Short bio must be 60 words or fewer.');
                    }
                }],
            ],[
                'about_yourself.required'=>'The about yourself field is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
             }

             $user = Auth::guard('researchcafe')->user();

             HostManagement::where('user_id', $user->id)->update([
                 'about_yourself' => $req->about_yourself,
             ]);

             return response([
                 'msg' => 'Updated successfully.',
                 'about_yourself' => $req->about_yourself,
             ]);

        }elseif($name=="host_registration"){

            try {
                $validator = \Validator::make($req->all(), [
                    'field_of_research' => 'required|string',
                    'like_to_host_workshop'=> 'nullable|string|required_without:like_to_host_course',
                    'like_to_host_course'  => 'nullable|string|required_without:like_to_host_workshop',
                    'about_yourself' => ['required', 'string', function ($attribute, $value, $fail) {
                        $words = preg_split('/\s+/', trim((string) $value), -1, PREG_SPLIT_NO_EMPTY);
                        if (count($words) > 60) {
                            $fail('Short bio must be 60 words or fewer.');
                        }
                    }],
                    'terms_condition' => 'accepted',
                ],[
                    'field_of_research.required'=>'Field of research field is required.', 
                    'like_to_host_workshop.required_without' => 'Please select either workshop or course.',
                    'like_to_host_course.required_without'   => 'Please select either workshop or course.',
                    'about_yourself.required'=>'Bio field is required.',
                    'terms_condition.accepted' => 'Please accept the terms and conditions.',
                    ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                 }

                $user = Auth::guard('researchcafe')->user();

                if (HostManagement::where('user_id', $user->id)->exists()) {
                    return response(['msg' => 'You have already submitted a consultant application.'], 422);
                }

                $lastHost = HostManagement::latest('id')->first();

                if ($lastHost && $lastHost->host_code) {
                    // Extract the numeric part (assuming format is always RCH-XXX)
                    $number = (int) str_replace('RCH-', '', $lastHost->host_code);
                    // Increment and pad with leading zeros (e.g., 002)
                    $nextCode = 'RCH-' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    
                    $nextCode = 'RCH-001';
                }

                $hostUser = new HostManagement;
                $hostUser->user_id = $user->id;
                $hostUser->host_code = $nextCode;
                $hostUser->field_of_research = $req->field_of_research;
                $hostUser->about_yourself = $req->about_yourself;
                $hostUser->like_to_host_workshop = $req->like_to_host_workshop;
                $hostUser->like_to_host_course = $req->like_to_host_course;
                $hostUser->academic_profile_linkedin = $req->academic_profile_linkedin;
                $hostUser->university_profile_link = $req->university_profile_link;
                // Posted as "_link": live ModSecurity returns 406 for any param ending in "id" whose value is a URL
                $hostUser->academic_profile_orcid = $req->input('academic_profile_orcid_link', $req->academic_profile_orcid);
                $hostUser->academic_profile_google_scholar = $req->academic_profile_google_scholar;
                $hostUser->terms_condition = 1;  
                $hostUser->host_submitted_at = now();
                $hostUser->status = 0; // pending
                $hostUser->save();
            
                $userUpdate = [
                    'host_dashboard_access' => 1, // 1 = pending
                    'member_type'           => 1, // 1 = Host User
                ];

                // Auto-set designation for student levels (same name, different current_level ids)
                if (in_array((int) $user->current_level, [1, 2, 3], true)) {
                    $userUpdate['designation'] = 'PhD Student';
                }

                ResearchCafe::where('id', $user->id)->update($userUpdate);
              
                 return response([
                    'msg' => 'Application saved successfully.Your Application is Under Review', 
                 ]);
            } catch (\Throwable $e) {
                \Log::error('Host registration failed: ' . $e->getMessage());
                return response(['msg' => 'Failed to submit host application.'], 500);
            }

        }elseif($name=="consultant_signature"){

            $validator = \Validator::make($req->all(), [
                'signature' => 'required|string|max:255',
                'full_name' => 'required|string|max:255',
            ],[
                'signature.required' => 'Signature field is required.',
                'full_name.required' => 'Full name field is required.',
            ]);

            if($validator->fails()){
                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            if(!$user || (int) $user->host_dashboard_access !== 2){
                return response(['msg' => 'You are not authorised to sign this agreement.'], 403);
            }

            $hostUser = HostManagement::where('user_id', $user->id)->first();

            if(!$hostUser){
                return response(['msg' => 'Host profile not found.'], 404);
            }

            if(!empty($hostUser->consultant_signed_at)){
                return response(['msg' => 'Signature already saved and locked.'], 422);
            }

            $registeredName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            $normalizeName = function ($value) {
                return strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
            };

            if($normalizeName($req->full_name) !== $normalizeName($registeredName)){
                return response([
                    'msg' => 'Full name does not match your registered name. Please type: ' . $registeredName,
                ], 422);
            }

            $hostUser->consultant_signature = $req->signature;
            $hostUser->consultant_full_name = $registeredName;
            $hostUser->consultant_signature_date = Carbon::today()->format('Y-m-d');
            $hostUser->consultant_signed_at = now();
            $hostUser->save();

            return response([
                'msg' => 'Consultant signature saved successfully.',
            ]);
        }elseif($name=="host_pereference"){

            $validator = \Validator::make($req->all(), [
                'like_to_host_workshop'=> 'nullable|required_without:like_to_host_course',
                'like_to_host_course'  => 'nullable|required_without:like_to_host_workshop',
            ],[
                'like_to_host_workshop.required_without' => 'Please select at least one service.',
                'like_to_host_course.required_without'   => 'Please select at least one service.',
            ]);

            if($validator->fails()){
                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $user = Auth::guard('researchcafe')->user();

            if(!$user || (int) $user->host_dashboard_access !== 2){
                return response(['msg' => 'You are not authorised to update preferences.'], 403);
            }

            $hostUser = HostManagement::where('user_id', $user->id)->first();

            if(!$hostUser){
                return response(['msg' => 'Host profile not found.'], 404);
            }

            $hostUser->like_to_host_workshop = $req->filled('like_to_host_workshop') ? 1 : 0;
            $hostUser->like_to_host_course = $req->filled('like_to_host_course') ? 1 : 0;
            $hostUser->save();

            return response([
                'msg' => 'Service preferences updated successfully.',
            ]);

        }elseif($name=="suggest_a_campus"){

            $validator = \Validator::make($req->all(), [
                'programmes' => 'required|array|min:1',
                'programmes.*' => 'in:bachelor,masters,mphil,phd',
                'faculty_name' => 'nullable|string|max:255',
                'faculty_designation' => 'nullable|string|max:255',
                'faculty_email' => 'nullable|email|max:255',
                'interested_students' => 'nullable|integer|min:0|max:999999',
                'additional_notes' => 'nullable|string|max:5000',
            ], [
                'programmes.required' => 'Please select at least one programme.',
                'programmes.min' => 'Please select at least one programme.',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('researchcafe')->user();
            if (!$user) {
                return response(['msg' => 'Please login to submit a campus suggestion.'], 401);
            }

            $user->loadMissing('presentLocation:id,name');

            $activeRequestExists = \App\Models\CampusSuggestion::where('member_id', $user->id)
                ->whereIn('status', [
                    \App\Models\CampusSuggestion::STATUS_PENDING,
                    \App\Models\CampusSuggestion::STATUS_APPROVED,
                ])
                ->exists();

            if ($activeRequestExists) {
                return response([
                    'msg' => 'You already have a community request under review or approved.',
                ], 422);
            }

            \App\Models\CampusSuggestion::create([
                'member_id' => $user->id,
                'university_name' => trim((string) $user->university) ?: null,
                'country_id' => $user->present_location ?: null,
                'country_name' => optional($user->presentLocation)->name,
                'member_name' => trim("{$user->first_name} {$user->last_name}") ?: null,
                'member_email' => $user->email,
                'programmes' => array_values($req->input('programmes', [])),
                'faculty_name' => $req->input('faculty_name'),
                'faculty_designation' => $req->input('faculty_designation'),
                'faculty_email' => $req->input('faculty_email'),
                'interested_students' => $req->filled('interested_students') ? (int) $req->interested_students : null,
                'additional_notes' => $req->input('additional_notes'),
                'status' => \App\Models\CampusSuggestion::STATUS_PENDING,
            ]);

            return response([
                'msg' => 'Campus suggestion submitted successfully. Our team will review it shortly.',
            ]);

        } elseif ($name == 'cancel_free_reservation') {

            $user = Auth::guard('researchcafe')->user();
            if (!$user) {
                return response(['msg' => 'Please sign in again.'], 401);
            }

            $validator = \Validator::make($req->all(), [
                'reservation_id' => 'required|integer',
                'membership_number' => 'required|string|max:100',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $reservation = SeatReservationMembership::where('id', $req->reservation_id)
                ->where('member_id', $user->id)
                ->first();

            if (!$reservation) {
                return response(['msg' => 'Booking not found.'], 404);
            }

            if (($reservation->attendance_status ?? '') === 'withdrawn' || ($reservation->status ?? '') === 'cancelled') {
                return response(['msg' => 'This reservation is already cancelled.'], 422);
            }

            $event = Event::find($reservation->event_id);
            if (!$event || strtolower(trim((string) ($event->admission_type ?? ''))) !== 'free') {
                return response(['msg' => 'Only free reservations can be cancelled here.'], 422);
            }

            $start = event_session_start($event);
            $memberTz = local_tz($user);
            $cancelBefore = $start ? $start->copy()->subHours(24)->setTimezone($memberTz) : null;
            if (!$cancelBefore || Carbon::now($memberTz)->greaterThanOrEqualTo($cancelBefore)) {
                return response(['msg' => 'This reservation can no longer be cancelled.'], 422);
            }

            $givenNumber = strtolower(trim((string) $req->membership_number));
            $actualNumber = strtolower(trim((string) ($user->membership_number ?? '')));
            if ($actualNumber === '' || $givenNumber !== $actualNumber) {
                return response(['msg' => 'Membership number does not match.'], 422);
            }

            $cancelledAt = Carbon::now('UTC');

            DB::transaction(function () use ($reservation, $user, $cancelledAt) {
                SeatReservationCancellationLog::create([
                    'reservation_id' => $reservation->id,
                    'event_id' => $reservation->event_id,
                    'member_id' => $user->id,
                    'ref_no' => $reservation->ref_no,
                    'cancelled_at' => $cancelledAt,
                ]);

                $reservation->attendance_status = 'withdrawn';
                $reservation->status = 'cancelled';
                $reservation->cancelled_at = $cancelledAt;
                $reservation->save();
            });

            return response([
                'msg' => 'Your booking ' . $reservation->ref_no . ' has been cancelled successfully.',
                'ref_no' => $reservation->ref_no,
                'cancelled_at_label' => $cancelledAt->copy()->setTimezone($memberTz)->format('j M Y, h:i A'),
            ]);

        } else {
            $communityHandler = new CafeCommunityGroupAjaxHandler();
            if ($communityHandler->handles($name)) {
                return $communityHandler->handle($name, $req);
            }
        }

        if ($name == 'community_view_track') {
            $validator = \Validator::make($req->all(), [
                'community_id' => 'required|integer|exists:communities,id',
            ]);

            if ($validator->fails()) {
                return response(['ok' => false], 422);
            }

            $user = Auth::guard('researchcafe')->user();
            if (!$user) {
                return response(['ok' => false], 401);
            }

            $community = \App\Models\Community::find($req->community_id);
            if (!$community || !$community->allowsMemberViewAccess()) {
                return response(['ok' => false], 403);
            }

            \App\Models\CommunityViewTrack::create([
                'community_id' => (int) $community->id,
                'member_id' => (int) $user->id,
                'viewed_at' => now(),
            ]);

            return response(['ok' => true]);
        }

        if ($name == 'community_join_request') {
            $validator = \Validator::make($req->all(), [
                'community_id' => 'required|integer|exists:communities,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('researchcafe')->user();
            if (!$user) {
                return response(['msg' => 'Please login to join this community.'], 401);
            }

            $community = \App\Models\Community::where('id', $req->community_id)
                ->where('status', 'published')
                ->first();

            if (!$community) {
                return response(['msg' => 'Community not found.'], 404);
            }

            $joinPolicy = $community->join_policy ?? 'request';

            if ($joinPolicy === 'invite') {
                return response(['msg' => 'This community is invite only.'], 403);
            }

            // open → auto-approved (status 1); request → pending admin approval (status 0)
            $isOpen = $joinPolicy === 'open';
            $newStatus = $isOpen ? 1 : 0;

            $existing = \App\Models\CommunityGroupMember::where('community_id', $community->id)
                ->where('member_id', $user->id)
                ->first();

            if ($existing) {
                if ((int) $existing->status === 1) {
                    return response([
                        'msg' => 'You are already a member of this community.',
                        'membership_status' => 1,
                    ], 422);
                }
                if ((int) $existing->status === 0 && !$isOpen) {
                    return response([
                        'msg' => 'Your join request is already awaiting approval.',
                        'membership_status' => 0,
                    ]);
                }

                $existing->status = $newStatus;
                $existing->joined_at = $existing->joined_at ?? now();
                $existing->approved_at = $isOpen ? now() : null;
                $existing->save();

                return response([
                    'msg' => $isOpen
                        ? 'Joined community successfully.'
                        : 'Join request submitted successfully.',
                    'membership_status' => $newStatus,
                ]);
            }

            \App\Models\CommunityGroupMember::create([
                'community_id' => $community->id,
                'member_id' => $user->id,
                'joined_at' => now(),
                'approved_at' => $isOpen ? now() : null,
                'status' => $newStatus,
            ]);

            return response([
                'msg' => $isOpen
                    ? 'Joined community successfully.'
                    : 'Join request submitted successfully.',
                'membership_status' => $newStatus,
            ]);
        }

        return response(['msg' => 'No name argument found.'], 403);
    }
}
