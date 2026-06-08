<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use App\Models\EventTag;
use App\Models\Community;
use App\Models\CommunityAudience;
use App\Country;
use Carbon\Carbon;
use Session;
use Mail;
use Auth;
use Hash;
use DB;
use Illuminate\Support\Str;



class AjaxController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('admin.auth');
    // }

    public function ajax_get($name, Request $req)
	{
		if(empty($name)){
            return response([
            'msg'=>'Invalid request please insert correct value!.'
            ], 403);
        }
	}

	public function ajax_post($name, Request $req)
	{

        $carbon= new \Carbon\Carbon;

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


        }elseif($name=="store_content"){

            // if($req->action_type == 'draft'){

                // if($req->current_step == 1){
                    $rules = [
                        'title'       => 'required|string|max:255',
                        'summary'     => 'required|string',
                        'event_by'    => 'required|string|max:255',
                        'banner'      => 'nullable|image|dimensions:width=1200,height=360',
                        'description' => 'required|string',
                        'session_format' => 'required|in:online,in_person',
                        'admission_type' => 'required|in:free,paid',
                        'host_type' => 'required|in:member,company',
                    ];

                    if ($req->session_format == 'online') {

                        $rules['start_date_online'] = 'required|date';
                        $rules['start_time_online'] = 'required';
                        $rules['end_date_online']   = 'required|date|after_or_equal:start_date_online';
                        $rules['end_time_online']   = 'required';

                        $rules['venue_session_link'] = 'required|url';

                    } else {

                        $rules['start_date_ip'] = 'required|date';
                        $rules['start_time_ip'] = 'required';
                        $rules['end_date_ip']   = 'required|date|after_or_equal:start_date_ip';
                        $rules['end_time_ip']   = 'required';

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
                        'banner.dimensions' => 'Banner size must be 1200x360 pixels.',

                        'description.required' => 'Event description is required.',

                        'session_format.required' => 'Please select a session format.',
                        'session_format.in'       => 'Invalid session format selected.',

                        // ONLINE
                        'start_date_online.required' => 'Start date is required.',
                        'start_time_online.required' => 'Start time is required.',
                        'end_date_online.required'   => 'End date is required.',
                        'end_date_online.after_or_equal' => 'End date cannot be before start date.',

                        // IN PERSON
                        'start_date_ip.required' => 'Start date is required.',
                        'start_time_ip.required' => 'Start time is required.',
                        'end_date_ip.required'   => 'End date is required.',
                        'end_date_ip.after_or_equal' => 'End date cannot be before start date.',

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

                        'host_type.required' => 'Host type field is required.',

                    ]);

                    if($validator->fails()){
                        $errors=$validator->errors()->all();
                        return response(['msg'=>$errors[0]], 422);
                    }

                // }

                $user = Auth::guard('admin')->user();

                if ($req->session_format == 'online') {

                    $start_datetime = ($req->start_date_online && $req->start_time_online)
                        ? Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)
                            ->format('Y-m-d H:i:s')
                        : null;

                    $end_datetime = ($req->end_date_online && $req->end_time_online)
                        ? Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)
                            ->format('Y-m-d H:i:s')
                        : null;

                    $reg_datetime = ($req->registration_deadline_online && $req->registration_deadline_time_online)
                                ? Carbon::parse($req->registration_deadline_online . ' ' . $req->registration_deadline_time_online)
                                    ->format('Y-m-d H:i:s')
                                : null;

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

                    $reg_datetime = ($req->registration_deadline_ip && $req->registration_deadline_time_ip)
                                ? Carbon::parse($req->registration_deadline_ip . ' ' . $req->registration_deadline_time_ip)
                                    ->format('Y-m-d H:i:s')
                                : null;

                    $time_zone = $req->time_zone_ip;
                }

                if($req->featured_status == 'on'){
                    $featured_status = 1;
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
                    'create_type'  => $req->create_type, // 1= Event; 2 = Workshop; 3 = Course
                    'generate_code'=> $generateCode['code'],
                    'content_serial'=> $generateCode['serial'],
                    'action_type'  => $req->action_type,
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
                    //'start_time' => $start_time,
                    'end_date'      => $end_datetime,
                    //'end_time'   => $end_time,
                    'registration_deadline' => $reg_datetime,
                    //'registration_deadline_time' => $registration_deadline_time,
                    'time_zone' => $time_zone,
                    'level' => $req->level,
                    'capacity' => $req->capacity,
                    'max_reservation' => $req->max_reservation,
                    'admission_type' => $req->admission_type,
                    'admission_currency' => $req->admission_currency,
                    'admission_amount' => $req->admission_amount,
                    'certificate_completion' => $req->certificate_completion,
                    'certificate_participation' => $req->certificate_participation,
                    'host_type'       => $req->host_type,
                    'host_member_id'  => $req->host_member_id,
                    'host_company_id' => $req->host_company_id,
                    'event_category' => $req->event_category,
                    'featured_status' => $featured_status ?? 0,
                    'audience_country' => $req->audience_country,
                    'created_by'=> $user->id,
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

                // if ($req->filled('learning') && is_array($req->learning)) {
                //     foreach ($req->learning as $learn) {
                //         if (empty(trim($learn))) continue;
                //         EventLearning::create([
                //             'event_id' => $eventId,
                //             'learning' => $learn,
                //         ]);
                //     }
                // }

                // if ($req->filled('skills') && is_array($req->skills)) {
                //    foreach ($req->skills as $skill) {
                //        if (empty(trim($skill))) continue;
                //         EventSkill::create([
                //             'event_id' => $eventId,
                //             'skill' => $skill,
                //         ]);
                //     }
                // }

                // if ($req->filled('requirements') && is_array($req->requirements)) {

                //     foreach ($req->requirements as $reqItem) {

                //         if (empty(trim($reqItem))) continue;

                //         EventRequirement::create([
                //             'event_id' => $eventId,
                //             'requirement' => $reqItem,
                //         ]);
                //     }
                // }


                // $titles = $req->input('session_title', []);
                // $hours  = $req->input('session_hour', []);
                // $minutes= $req->input('session_time', []);
                // $descriptions = $req->input('session_description', []);

                // DB::transaction(function() use ($eventId, $titles, $hours, $minutes, $descriptions) {

                //     foreach ($titles as $index => $title) {

                //         if (empty($title)) continue;

                //         $duration = sprintf('%02d:%02d:00', $hours[$index] ?? 0, $minutes[$index] ?? 0);

                //         EventSession::create([
                //             'event_id'     => $eventId,
                //             'session'      => $title,
                //             'session_time' => $duration,
                //             'description' => $descriptions[$index] ?? null,
                //         ]);
                //     }
                // });



                // $names = $req->input('speakers_name', []);
                // $designations = $req->input('speakers_designation', []);
                // $organisations = $req->input('speakers_organisation', []);
                // $emails = $req->input('speakers_email', []);
                // $bios = $req->input('speakers_bio', []);
                // $socials = $req->input('speakers_social_link', []);

                // DB::transaction(function() use ($eventId, $names, $designations, $organisations, $emails, $bios, $socials) {
                //     foreach ($names as $index => $name) {

                //         if (empty(trim($name))) continue;

                //         EventSpeaker::create([
                //             'event_id'    => $eventId,
                //             'name'        => $name,
                //             'designation' => $designations[$index] ?? null,
                //             'university'  => $organisations[$index] ?? null,
                //             'email'       => $emails[$index] ?? null,
                //             'bio'         => $bios[$index] ?? null,
                //             'social_link' => $socials[$index] ?? null,
                //         ]);
                //     }
                // });

                return response([
                    'msg'=>'Saved as draft successfully.',
                    'content_id' => $eventId
                ]);



            // $validator=\Validator::make($req->all(), [

            //     // Basic info
            //     'title'       => 'required|string|max:255',
            //     'summary'     => 'required|string',
            //     'description' => 'required|string',

            //     // Event format & venue
            //     'session_format' => 'required|in:in_person,online',

            //     // Date & time
            //     'start_date' => 'required|date_format:d-m-Y',
            //     'start_time' => 'required|date_format:H:i',

            //     'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
            //     'end_time'   => 'required|date_format:H:i',

            // ], [

            //     'title.required' => 'Event title is required.',
            //     'title.max'      => 'Event title must not exceed 255 characters.',

            //     'summary.required' => 'Event summary is required.',
            //     'description.required' => 'Event description is required.',

            //     'session_format.required' => 'Please select a session format.',
            //     'session_format.in'       => 'Invalid session format selected.',

            //     'start_date.required' => 'Start date is required.',
            //     'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

            //     'start_time.required' => 'Start time is required.',
            //     'start_time.date_format' => 'Start time must be in HH:MM format.',

            //     'end_date.required' => 'End date is required.',
            //     'end_date.after_or_equal' => 'End date cannot be before start date.',

            // ]);

            // if($validator->fails()){
            //     $errors=$validator->errors()->all();
            //     return response(['msg'=>$errors[0]], 422);
            // }

            // $user = Auth::guard('admin')->user();

            // $event = Event::create([
            //     'create_type'  => $req->create_type, // 1= Event; 2 = Workshop; 3 = Course
            //     'title'        => $req->title,
            //     'summary'      => $req->summary,
            //     'description'  => $req->description,

            //     'session_format' => $req->session_format,

            //     'venue_session_link'=> $req->venue_session_link,
            //     'venue_address' => $req->venue_address,
            //     'venue_city'    => $req->venue_city,
            //     'venue_post_code'=> $req->venue_post_code,
            //     'venue_country' => $req->venue_country,

            //     'start_date' => \Carbon\Carbon::createFromFormat('d-m-Y', $req->start_date)->format('Y-m-d'),
            //     'start_time' => $req->start_time,

            //     'end_date'   => \Carbon\Carbon::createFromFormat('d-m-Y', $req->end_date)->format('Y-m-d'),
            //     'end_time'   => $req->end_time,

            //     'registration_deadline' => !empty($req->registration_deadline)
            //             ? \Carbon\Carbon::createFromFormat('d-m-Y', $req->registration_deadline)->toDateString()
            //             : null,

            //     'registration_deadline_time' => $req->registration_deadline_time,

            //     'level' => $req->level,
            //     'capacity' => $req->capacity,
            //     'max_reservation' => $req->max_reservation,

            //     'admission_type' => $req->admission_type,
            //     'admission_currency' => $req->admission_currency,
            //     'admission_amount' => $req->admission_amount,

            //     'certificate_completion' => $req->certificate_completion,
            //     'certificate_participation' => $req->certificate_participation,

            //     'host_type' => $req->host_type,
            //     'host_member_id'  => $req->host_member_id,
            //     'host_company_id' => $req->host_company_id,
            //     'featured_status' => $req->featured_status,
            //     'created_by'=> $user->id,
            // ]);


            // $languages = [];

            // if (!empty($req->language)) {
            //     $languages = array_filter(array_map('trim', explode(',', $req->language)));
            // }

            // foreach ($languages as $lang) {
            //     EventLanguage::create([
            //         'event_id' => $event->id,
            //         'language' => $lang,
            //     ]);
            // }


            // if ($req->filled('audience') && is_array($req->audience)) {
            //     foreach ($req->audience as $aud) {
            //         EventAudience::create([
            //             'event_id' => $event->id,
            //             'audience' => $aud,
            //         ]);
            //     }
            // }


            // if ($req->filled('aud_country') && is_array($req->aud_country)) {

            //     foreach ($req->aud_country as $country) {
            //         EventAudienceCountry::create([
            //             'event_id' => $event->id,
            //             'country_id' => $country,
            //         ]);
            //     }
            // }

            // if ($req->filled('learning') && is_array($req->learning)) {
            //     foreach ($req->learning as $learn) {
            //         EventLearning::create([
            //             'event_id' => $event->id,
            //             'learning' => $learn,
            //         ]);
            //     }
            // }


            // $skills = [];

            // if (!empty($req->skills)) {
            //     $skills = array_filter(array_map('trim', explode(',', $req->skills)));
            // }

            // foreach ($skills as $skill) {
            //     EventSkill::create([
            //         'event_id' => $event->id,
            //         'skill' => $skill,
            //     ]);
            // }


            // if ($req->filled('requirements') && is_array($req->requirements)) {
            //     foreach ($req->requirements as $reqItem) {
            //         EventRequirement::create([
            //             'event_id' => $event->id,
            //             'requirement' => $reqItem,
            //         ]);
            //     }
            // }

            // if (!empty($req->session) && is_array($req->session)) {
            //     foreach ($req->session as $key => $session) {
            //         if (!$session) continue;

            //         EventSession::create([
            //             'event_id'     => $event->id,
            //             'session'      => trim($session),
            //             'session_time' => $req->session_time[$key] ?? null,
            //         ]);
            //     }
            // }


            // if (!empty($req->speakers) && !empty($req->speakers['name'])) {
            //     foreach ($req->speakers['name'] as $key => $name) {
            //         if (!$name) continue;

            //         EventSpeaker::create([
            //             'event_id'    => $event->id,
            //             'name'        => trim($name),
            //             'designation' => $req->speakers['designation'][$key] ?? null,
            //             'university'  => $req->speakers['university'][$key] ?? null,
            //             'country_id'  => $req->speakers['country_id'][$key] ?? null,
            //         ]);
            //     }
            // }


            // return response(
            //         ['msg'=>'Saved successfully.']
            //     );
        }elseif($name=="update_content"){

            $rules = [
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'event_by'    => 'required|string|max:255',
                'banner'      => 'nullable|image|dimensions:width=1200,height=630',
                'description' => 'required|string',
                'session_format' => 'required|in:online,in_person',
                'admission_type' => 'required|in:free,paid',
                'host_type' => 'required|in:member,company',
            ];

            if ($req->session_format == 'online') {

                $rules['start_date_online'] = 'required|date';
                $rules['start_time_online'] = 'required';
                $rules['end_date_online']   = 'required|date|after_or_equal:start_date_online';
                $rules['end_time_online']   = 'required';

                $rules['venue_session_link'] = 'required|url';

            } else {

                $rules['start_date_ip'] = 'required|date';
                $rules['start_time_ip'] = 'required';
                $rules['end_date_ip']   = 'required|date|after_or_equal:start_date_ip';
                $rules['end_time_ip']   = 'required';

                // $rules['venue_name']    = 'required';
                // $rules['venue_address'] = 'required';
                // $rules['venue_city']    = 'required';
                // $rules['venue_post_code']= 'required';
                // $rules['venue_country'] = 'required';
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
                'banner.dimensions' => 'Banner size must be 1200x630 pixels.',

                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                // ONLINE
                'start_date_online.required' => 'Start date is required.',
                'start_time_online.required' => 'Start time is required.',
                'end_date_online.required'   => 'End date is required.',
                'end_date_online.after_or_equal' => 'End date cannot be before start date.',

                // IN PERSON
                'start_date_ip.required' => 'Start date is required.',
                'start_time_ip.required' => 'Start time is required.',
                'end_date_ip.required'   => 'End date is required.',
                'end_date_ip.after_or_equal' => 'End date cannot be before start date.',

                // Venue
                'venue_session_link.required' => 'Session link is required for online event.',
                'venue_session_link.url'      => 'Please enter a valid URL.',

                // 'venue_name.required'    => 'Venue name is required.',
                // 'venue_address.required' => 'Venue address is required.',
                // 'venue_city.required'    => 'City is required.',
                // 'venue_post_code.required'=> 'Post code is required.',
                // 'venue_country.required' => 'Country is required.',

                'admission_type.required' => 'Admission type is required.',
                'admission_amount.required' => 'Ticket price field is required.',
                'admission_currency.required' => 'Currency field is required.',

                'host_type.required' => 'Host type field is required.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            // }

            $user = Auth::guard('admin')->user();

            if ($req->session_format == 'online') {

                // $start_date = $req->start_date_online
                //     ? Carbon::parse($req->start_date_online)->format('Y-m-d')
                //     : null;

                // $start_time = $req->start_time_online;

                // $end_date = $req->end_date_online
                //     ? Carbon::parse($req->end_date_online)->format('Y-m-d')
                //     : null;

                // $end_time = $req->end_time_online;

                $start_datetime = ($req->start_date_online && $req->start_time_online)
                    ? Carbon::parse($req->start_date_online . ' ' . $req->start_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_online && $req->end_time_online)
                    ? Carbon::parse($req->end_date_online . ' ' . $req->end_time_online)
                        ->format('Y-m-d H:i:s')
                    : null;

                $reg_datetime = ($req->registration_deadline_online && $req->registration_deadline_time_online)
                            ? Carbon::parse($req->registration_deadline_online . ' ' . $req->registration_deadline_time_online)
                                ->format('Y-m-d H:i:s')
                            : null;

                // $registration_deadline = $req->registration_deadline_online
                //             ? Carbon::parse($req->registration_deadline_online)->format('Y-m-d')
                //                 : null;

                // $registration_deadline_time = $req->registration_deadline_time_online;

                $time_zone = $req->time_zone_online;

            } else {

                // $start_date = $req->start_date_ip
                //     ? Carbon::parse($req->start_date_ip)->format('Y-m-d')
                //     : null;

                // $start_time = $req->start_time_ip;

                // $end_date = $req->end_date_ip
                //     ? Carbon::parse($req->end_date_ip)->format('Y-m-d')
                //     : null;

                // $end_time = $req->end_time_ip;

                $start_datetime = ($req->start_date_ip && $req->start_time_ip)
                    ? Carbon::parse($req->start_date_ip . ' ' . $req->start_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;

                $end_datetime = ($req->end_date_ip && $req->end_time_ip)
                    ? Carbon::parse($req->end_date_ip . ' ' . $req->end_time_ip)
                        ->format('Y-m-d H:i:s')
                    : null;


                $reg_datetime = ($req->registration_deadline_ip && $req->registration_deadline_time_ip)
                            ? Carbon::parse($req->registration_deadline_ip . ' ' . $req->registration_deadline_time_ip)
                                ->format('Y-m-d H:i:s')
                            : null;


                // $registration_deadline = $req->registration_deadline_ip
                //             ? Carbon::parse($req->registration_deadline_ip)->format('Y-m-d')
                //                 : null;

                // $registration_deadline_time = $req->registration_deadline_time_ip;

                $time_zone = $req->time_zone_ip;
            }



            if($req->featured_status == 'on'){
                $featured_status = 1;
            }

            if($req->action_type == 'publish'){
                $published_at = Carbon::now();
            }


            $editEvent = Event::findOrFail($req->id);


            $editEvent->update([
                'action_type'  => $req->action_type,
                'event_by'     => $req->event_by ?? 'Research Café',
                'published_at' => $published_at ?? null,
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
                //'start_time' => $start_time,
                'end_date'      => $end_datetime,
                //'end_time'   => $end_time,
                'registration_deadline' => $reg_datetime,
                //'registration_deadline_time' => $registration_deadline_time,
                'time_zone' => $time_zone,
                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,
                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,
                'certificate_completion' => $req->certificate_completion,
                'certificate_participation' => $req->certificate_participation,
                'host_type'       => $req->host_type,
                'host_member_id'  => $req->host_member_id,
                'host_company_id' => $req->host_company_id,
                'event_category' => $req->event_category,
                'featured_status' => $featured_status ?? 0,
                'audience_country' => $req->audience_country,
                'updated_by'=> $user->id,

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

            $speakerIds    = $req->input('speakers_id', []);
            $names         = $req->input('speakers_name', []);
            $designations  = $req->input('speakers_designation', []);
            $organisations = $req->input('speakers_organisation', []);
            $emails        = $req->input('speakers_email', []);
            $bios          = $req->input('speakers_bio', []);
            $socials       = $req->input('speakers_social_link', []);
            $photos        = $req->file('speakers_photo', []);

            DB::transaction(function() use ($eventId, $speakerIds, $names, $designations, $organisations, $emails, $bios, $socials, $photos) {

                $keepIds = []; //  track IDs to keep

                foreach ($names as $index => $name) {

                    if (empty(trim($name))) continue;

                    $photoFile = $photos[$index] ?? null;
                    $photoId = null;

                    if ($photoFile instanceof \Illuminate\Http\UploadedFile) {

                        $media = upload_aws_media($photoFile, [
                            'model' => EventSpeaker::class,
                            'model_id' => $eventId,
                            'document_type' => 'speaker_photo'
                        ]);

                        $photoId = $media->id;
                    }

                    if (!empty($speakerIds[$index])) {

                        $speaker = EventSpeaker::find($speakerIds[$index]);

                        if ($speaker) {

                            // delete old photo if new uploaded
                            if ($photoId && $speaker->photo) {
                                delete_aws_media($speaker->photo);
                            }

                            $speaker->update([
                                'name'        => $name,
                                'designation' => $designations[$index] ?? null,
                                'university'  => $organisations[$index] ?? null,
                                'email'       => $emails[$index] ?? null,
                                'bio'         => $bios[$index] ?? null,
                                'social_link' => $socials[$index] ?? null,
                                'photo'       => $photoId ?? $speaker->photo,
                            ]);

                            $keepIds[] = $speaker->id;
                        }

                        // Update
                        // EventSpeaker::where('id', $speakerIds[$index])
                        //             ->update([
                        //                 'name'        => $name,
                        //                 'designation' => $designations[$index] ?? null,
                        //                 'university'  => $organisations[$index] ?? null,
                        //                 'email'       => $emails[$index] ?? null,
                        //                 'bio'         => $bios[$index] ?? null,
                        //                 'social_link' => $socials[$index] ?? null,
                        //             ]);

                        // $keepIds[] = $speakerIds[$index]; // keep existing ID

                    } else {

                        // Create
                        $speaker = EventSpeaker::create([
                            'event_id'    => $eventId,
                            'name'        => $name,
                            'designation' => $designations[$index] ?? null,
                            'university'  => $organisations[$index] ?? null,
                            'email'       => $emails[$index] ?? null,
                            'bio'         => $bios[$index] ?? null,
                            'social_link' => $socials[$index] ?? null,
                            'photo'       => $photoId,
                        ]);

                        $keepIds[] = $speaker->id; //  include new ID
                    }
                }

                // Now safe delete
                EventSpeaker::where('event_id', $eventId)
                            ->whereNotIn('id', $keepIds)
                            ->delete();
            });

            if ($req->current_step == 2) {
                return response(['msg' => 'Now proceed to the next step.']);
            }

            if ($req->current_step == 3) {
                return response(['msg' => 'Please review and publish it.']);
            }

            if (in_array($req->action_type, ['draft', 'publish'])) {
                $message = $req->action_type === 'draft'
                    ? 'Saved as draft successfully.'
                    : 'Published successfully.';

                return response([
                    'msg' => $message,
                    'action_type' => $req->action_type
                ]);
            }

            //  return response([
            //     'msg'=>'Updated successfully.',
            //     'action_type' => $req->action_type
            // ]
            // );

            // $validator=\Validator::make($req->all(), [

            //     // Basic info
            //     'title'       => 'required|string|max:255',
            //     'summary'     => 'required|string',
            //     'description' => 'required|string',

            //     // Event format & venue
            //     'session_format' => 'required|in:in_person,online',
            //     // Date & time
            //     'start_date' => 'required|date_format:d-m-Y',
            //     'start_time' => 'required|date_format:H:i',

            //     'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
            //     'end_time'   => 'required|date_format:H:i',

            // ], [

            //     'title.required' => 'Event title is required.',
            //     'title.max'      => 'Event title must not exceed 255 characters.',

            //     'summary.required' => 'Event summary is required.',
            //     'description.required' => 'Event description is required.',

            //     'session_format.required' => 'Please select a session format.',
            //     'session_format.in'       => 'Invalid session format selected.',

            //     'start_date.required' => 'Start date is required.',
            //     'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

            //     'start_time.required' => 'Start time is required.',
            //     'start_time.date_format' => 'Start time must be in HH:MM format.',

            //     'end_date.required' => 'End date is required.',
            //     'end_date.after_or_equal' => 'End date cannot be before start date.',

            // ]);

            // if($validator->fails()){
            //     $errors=$validator->errors()->all();
            //     return response(['msg'=>$errors[0]], 422);
            // }

            // $user = Auth::guard('admin')->user();

            // $editEvent = Event::findOrFail($req->id);

            // $editEvent->update([
            //     'title'        => $req->title,
            //     'summary'      => $req->summary,
            //     'description'  => $req->description,

            //     'session_format' => $req->session_format,

            //     'venue_session_link'=> $req->venue_session_link,
            //     'venue_address' => $req->venue_address,
            //     'venue_city'    => $req->venue_city,
            //     'venue_post_code'=> $req->venue_post_code,
            //     'venue_country' => $req->venue_country,

            //     'start_date' => \Carbon\Carbon::createFromFormat('d-m-Y', $req->start_date)->format('Y-m-d'),
            //     'start_time' => $req->start_time,

            //     'end_date'   => \Carbon\Carbon::createFromFormat('d-m-Y', $req->end_date)->format('Y-m-d'),
            //     'end_time'   => $req->end_time,

            //     'registration_deadline' => !empty($req->registration_deadline)
            //             ? \Carbon\Carbon::createFromFormat('d-m-Y', $req->registration_deadline)->toDateString()
            //             : null,

            //     'registration_deadline_time' => $req->registration_deadline_time,

            //     'level' => $req->level,
            //     'capacity' => $req->capacity,
            //     'max_reservation' => $req->max_reservation,

            //     'admission_type' => $req->admission_type,
            //     'admission_currency' => $req->admission_currency,
            //     'admission_amount' => $req->admission_amount,

            //     'certificate_completion' => $req->certificate_completion,
            //     'certificate_participation' => $req->certificate_participation,

            //     'host_type' => $req->host_type,
            //     'host_member_id'  => $req->host_member_id,
            //     'host_company_id' => $req->host_company_id,
            //     'featured_status' => $req->featured_status,
            // ]);

            // // Update Languages

            // $languages = [];

            // if (!empty($req->language)) {
            //     $languages = array_filter(array_map('trim', explode(',', $req->language)));
            // }

            // // Remove existing languages first
            // EventLanguage::where('event_id', $editEvent->id)->delete();
            // // Insert new languages
            // foreach ($languages as $lang) {
            //     EventLanguage::create([
            //         'event_id' => $editEvent->id,
            //         'language' => $lang,
            //     ]);
            // }

            // // Update Audience
            // EventAudience::where('event_id', $editEvent->id)->delete();

            // if ($req->filled('audience') && is_array($req->audience)) {
            //     foreach ($req->audience as $aud) {
            //         EventAudience::create([
            //             'event_id' => $editEvent->id,
            //             'audience' => $aud,
            //         ]);
            //     }
            // }

            // // Update Audience Countries
            // EventAudienceCountry::where('event_id', $editEvent->id)->delete();

            // if ($req->filled('aud_country') && is_array($req->aud_country)) {

            //     foreach ($req->aud_country as $country) {
            //         EventAudienceCountry::create([
            //             'event_id' => $editEvent->id,
            //             'country_id' => $country,
            //         ]);
            //     }
            // }


            // // Update Learning
            // EventLearning::where('event_id', $editEvent->id)->delete();

            // if ($req->filled('learning') && is_array($req->learning)) {
            //     foreach ($req->learning as $learn) {
            //         EventLearning::create([
            //             'event_id' => $editEvent->id,
            //             'learning' => $learn,
            //         ]);
            //     }
            // }

            // // Update Skills

            // $skills = [];

            // if (!empty($req->skills)) {
            //     $skills = array_filter(array_map('trim', explode(',', $req->skills)));
            // }

            // EventSkill::where('event_id', $editEvent->id)->delete();

            // foreach ($skills as $skill) {
            //     EventSkill::create([
            //         'event_id' => $editEvent->id,
            //         'skill' => $skill,
            //     ]);
            // }

            // // Update Sessions
            // EventSession::where('event_id', $editEvent->id)->delete();

            // if (!empty($req->session) && is_array($req->session)) {
            //     foreach ($req->session as $key => $session) {
            //         if (!$session) continue;

            //         EventSession::create([
            //             'event_id'     => $editEvent->id,
            //             'session'      => trim($session),
            //             'session_time' => $req->session_time[$key] ?? null,
            //         ]);
            //     }
            // }
            // // Update requirements
            // EventRequirement::where('event_id', $editEvent->id)->delete();

            // if ($req->filled('requirements') && is_array($req->requirements)) {
            //     foreach ($req->requirements as $reqItem) {
            //         EventRequirement::create([
            //             'event_id' => $editEvent->id,
            //             'requirement' => $reqItem,
            //         ]);
            //     }
            // }

            // // Update requirements
            // EventSpeaker::where('event_id', $editEvent->id)->delete();

            // if (!empty($req->speakers) && !empty($req->speakers['name'])) {
            //     foreach ($req->speakers['name'] as $key => $name) {
            //         if (!$name) continue;

            //         EventSpeaker::create([
            //             'event_id'    => $editEvent->id,
            //             'name'        => trim($name),
            //             'designation' => $req->speakers['designation'][$key] ?? null,
            //             'university'  => $req->speakers['university'][$key] ?? null,
            //             'country_id'  => $req->speakers['country_id'][$key] ?? null,
            //         ]);
            //     }
            // }




        }elseif($name=="delete_content"){

            $event = Event::findOrFail($req->delete_id);

            // Delete related data first
            $event->audiences()->delete();
            //$event->audienceCountries()->delete();
            $event->languages()->delete();
            $event->learnings()->delete();
            $event->requirements()->delete();
            $event->sessions()->delete();
            $event->skills()->delete();
            $event->speakers()->delete();
            $event->tags()->delete();
            $event->event_reg_members()->delete();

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
                'inline_payment'=> $req->inline_payment,
                'comments'=> $req->comments,
                'created_by'=> $adminUser->id,
            ]);

            return response(
                ['msg'=>'Member created successfully.']
            );
        }elseif($name=="delete_event_membership"){

            $eventMembership = EventMembership::find($req->delete_id);

            $eventMembership->delete();
            return response(
                ['msg'=>'Member deleted successfully.']
            );
        }elseif($name=="update_member_personal_info"){

            $member = ResearchCafe::find($req->id);
            $member->first_name = $req->first_name;
            $member->last_name = $req->last_name;
            $member->email = $req->email;
            $member->dob = Carbon::parse($req->dob)->format('Y-m-d');
            $member->nationality = $req->nationality;
            $member->gender = $req->gender;
            $member->save();

            return response(
                ['msg'=>'Member updated successfully.']
            );
        }elseif($name=="update_member_academic_info"){

            $member = ResearchCafe::find($req->id);
            $member->university = $req->university;
            $member->designation = $req->designation;
            $member->institute_country = $req->institute_country;
            $member->current_level = $req->current_level;
            $member->height_academic_level = $req->height_academic_level;
            $member->study_field = $req->study_field;
            $member->target_phd_country = $req->target_phd_country;
            $member->joining_purpose = $req->joining_purpose ?  json_encode($req->joining_purpose, true) : '';
            $member->others_joining_purpose_reaseons = $req->others_joining_purpose_reaseons;
            $member->update();

            return response(
                ['msg'=>'Member academic updated successfully.']
            );
        }elseif($name=="change_moderator_status"){

            $moderator = ResearchCafe::find($req->id);
            $moderator->moderator_status = $req->status;
            $moderator->save();

            return response(
                ['msg'=>'Member status updated successfully.']
            );

        }elseif($name=="change_member_status"){

            $moderator = ResearchCafe::find($req->id);
            $moderator->account_status = $req->status;
            $moderator->update();

            return response(
                ['msg'=>'Member type status updated successfully.']
            );
        }elseif($name=="staff_member_settings"){

            $staff = ResearchCafe::find($req->id);
            $staff->is_staff_member = $req->status;
            $staff->update();

            return response(
                ['msg'=>'Staff member status updated successfully.']
            );
        }elseif($name=="staff_role_settings"){

            $staff = ResearchCafe::find($req->id);

            if (!$staff) {
                return response()->json([
                    'msg' => 'Staff not found!'
                ], 404);
            }

            $staff->staff_role_type = $req->status;
            $staff->save();

            return response()->json([
                'msg' => 'Staff role updated successfully.'
            ]);
        }elseif($name=="moderator_portal_settings"){

            $moderator = ResearchCafe::find($req->id);

            if (!$moderator) {
                return response()->json([
                    'msg' => 'Moderator not found!'
                ], 404);
            }

            $moderator->has_moderator_portal_access = $req->status;
            $moderator->has_ambassador_portal_access = 0;
            $moderator->save();

            return response()->json([
                'msg' => 'Moderator updated successfully.'
            ]);
        }elseif($name=="ambassador_portal_settings"){

            $ambassador = ResearchCafe::find($req->id);

            if (!$ambassador) {
                return response()->json([
                    'msg' => 'Ambassador not found!'
                ], 404);
            }

            $ambassador->has_ambassador_portal_access = $req->status;
            $ambassador->has_moderator_portal_access = 0;
            $ambassador->save();

            return response()->json([
                'msg' => 'Ambassador updated successfully.'
            ]);
        }elseif($name=="member_admin_note"){

            $validator=\Validator::make($req->all(), [
                'note'       => 'required|string',
            ], [
                'note.required' => 'Admin note is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $member = ResearchCafe::find($req->id);
            $member->admin_notes = $req->note;
            $member->save();

            return response(
                ['msg'=>'Admin note saved successfully.']
            );
        }elseif($name=="store_community"){


            $rules = [

                'community_type'    => 'required|in:country,campus',

                'community_name'    => 'required|string|max:255',

                'short_description' => 'required|string|max:120',

                'community_bio'     => 'required|string',

                'country_id'        => 'required|integer|exists:countries,id',

                'institute'         => 'nullable|required_if:community_type,campus|string|max:255',
                'city'              => 'required|string|max:150',

                'audience'          => 'required|array|min:1',

                'advisor_id'        => 'required|integer|exists:users,id',

                'secretary_id'      => 'required|integer|exists:users,id',

                'join_policy'       => 'required|in:request,open,invite',
            ];

            $messages = [

                'community_type.required' => 'Community type is required.',
                'community_type.in'       => 'Invalid community type selected.',

                'community_name.required' => 'Community name is required.',
                'community_name.max'      => 'Community name must not exceed 255 characters.',

                'short_description.required' => 'Short description is required.',
                'short_description.max'      => 'Short description must not exceed 120 characters.',

                'community_bio.required' => 'Community bio is required.',

                'country_id.required' => 'Country is required.',
                'country_id.exists'   => 'Selected country is invalid.',

                'institute.required_if' => 'Institute is required for campus communities.',
                'city.required' => 'City is required.',
                'city.max'      => 'City name must not exceed 150 characters.',

                'audience.required' => 'Please select at least one audience.',
                'audience.min'      => 'Please select at least one audience.',

                'advisor_id.required' => 'Community advisor is required.',
                'advisor_id.exists'   => 'Selected advisor is invalid.',

                'secretary_id.required' => 'Community secretary is required.',
                'secretary_id.exists'   => 'Selected secretary is invalid.',

                'join_policy.required' => 'Join policy is required.',
                'join_policy.in'       => 'Invalid join policy selected.',
            ];

            $validator = \Validator::make(
                $req->all(),
                $rules,
                $messages
            );

            $community = Community::create([
                'community_type' => $req->community_type,
                'community_name' => $req->community_name,
                'slug' => \Str::slug($req->community_name),
                'short_description' => $req->short_description,
                'community_bio' => $req->community_bio,
                'country_id' => $req->country_id,
                'institute' => $req->institute,
                'city' => $req->city,
                'advisor_id' => $req->advisor_id,
                'secretary_id' => $req->secretary_id,
                'ambassador_id' => $req->ambassador_id,
                'join_policy' => $req->join_policy,
                'visibility' => $req->visibility,
                'welcome_msg' => $req->welcome_msg,
                'status' => $req->action_type,
            ]);

            if ($req->filled('audience') && is_array($req->audience)) {
                foreach ($req->audience as $audience) {
                    if (empty(trim($audience))) continue;
                    CommunityAudience::create([
                        'community_id' => $community->id,
                        'audience' => $audience,
                    ]);
                }
            }

            return response(
                ['msg'=>'Saved successfully.']
            );

        }elseif($name=="delete_community"){

            $community = Community::findOrFail($req->delete_id);
            $community->audiences()->delete();
            $community->delete();
            return response(
                ['msg'=>'Deleted successfully.']
            );
        }elseif($name=="update_community"){


            $rules = [
                'community_id'      => 'required|exists:communities,id',
                'community_type'    => 'required|in:country,campus',
                'community_name'    => 'required|string|max:255',
                'short_description' => 'required|string|max:120',
                'community_bio'     => 'required|string',
                'country_id'        => 'required|integer|exists:countries,id',
                'institute'         => 'nullable|required_if:community_type,campus|string|max:255',
                'city'              => 'required|string|max:150',
                'audience'          => 'required|array|min:1',
                'advisor_id'        => 'required|integer|exists:users,id',
                'secretary_id'      => 'required|integer|exists:users,id',
                'join_policy'       => 'required|in:request,open,invite',
            ];

            $messages = [

                'community_type.required' => 'Community type is required.',
                'community_type.in'       => 'Invalid community type selected.',

                'community_name.required' => 'Community name is required.',
                'community_name.max'      => 'Community name must not exceed 255 characters.',

                'short_description.required' => 'Short description is required.',
                'short_description.max'      => 'Short description must not exceed 120 characters.',

                'community_bio.required' => 'Community bio is required.',

                'country_id.required' => 'Country is required.',
                'country_id.exists'   => 'Selected country is invalid.',

                'institute.required_if' => 'Institute is required for campus communities.',

                'city.required' => 'City is required.',
                'city.max'      => 'City name must not exceed 150 characters.',

                'audience.required' => 'Please select at least one audience.',
                'audience.min'      => 'Please select at least one audience.',

                'advisor_id.required' => 'Community advisor is required.',
                'advisor_id.exists'   => 'Selected advisor is invalid.',

                'secretary_id.required' => 'Community secretary is required.',
                'secretary_id.exists'   => 'Selected secretary is invalid.',

                'join_policy.required' => 'Join policy is required.',
                'join_policy.in'       => 'Invalid join policy selected.',
            ];

            $validator = \Validator::make(
                $req->all(),
                $rules,
                $messages
            );

            $community = Community::findOrFail($req->community_id);

            $community->update([
                'community_name' => $req->community_name,
                'slug' => \Str::slug($req->community_name),
                'short_description' => $req->short_description,
                'community_bio' => $req->community_bio,
                'country_id' => $req->country_id,
                'institute' => $req->institute,
                'city' => $req->city,
                'advisor_id' => $req->advisor_id,
                'secretary_id' => $req->secretary_id,
                'ambassador_id' => $req->ambassador_id,
                'join_policy' => $req->join_policy,
                'visibility' => $req->visibility,
                'welcome_msg' => $req->welcome_msg,
                'status' => $req->action_type,
            ]);

            // Remove old audiences
            CommunityAudience::where('community_id', $community->id)->delete();

            // Save new audiences
            foreach ($req->audience as $audience) {
                if (empty(trim($audience))) {
                    continue;
                }

                CommunityAudience::create([
                    'community_id' => $community->id,
                    'audience'     => $audience,
                ]);
            }

            return response(
                ['msg'=>'Updated successfully.']
            );

        }elseif($name=="profile_photo_upload"){

            $member = ResearchCafe::find($req->id);

            if($req->profile_photo instanceof \Illuminate\Http\UploadedFile){

                if ($member->profile_photo) {
                    delete_aws_media($member->profile_photo);
                }

                $media = upload_aws_media($req->profile_photo,[
                    'model' =>get_class($member),
                    'model_id'=>$member->id,
                    'document_type'=>'profile_photo'
                ]);

                ResearchCafe::where('id', $member->id)->update([
                    'profile_photo' => $media->id
                ]);
            }

            return response([
                'msg' => 'Profile photo uploaded successfully.',
            ]);
        }
    }
}
