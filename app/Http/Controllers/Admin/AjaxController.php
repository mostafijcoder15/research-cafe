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
use App\Models\CommunityGroupMember;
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
use App\Models\EventTag;
use App\Models\Community;
use App\Models\CommunityAudience;
use App\Models\CommunityAdvisor;
use App\Models\CommunityPost;
use App\Models\CommunityPostComment;
use App\Models\CommunityPostLike;
use App\Models\HostManagement;
use App\Models\CampusSuggestion;
use App\Models\PayoutInvoice;
use App\Country;
use Carbon\Carbon;
use Illuminate\Support\Arr;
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
            $bannerMinWidth = 1200;
            $bannerMinHeight = 630;
            $rules = [
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'event_by'    => 'required|string|max:255',
                'banner'      => 'nullable|image|dimensions:min_width='.$bannerMinWidth.',min_height='.$bannerMinHeight,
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
                $rules['registration_deadline_online'] = 'nullable|date|before:start_date_online';

                $rules['venue_session_link'] = 'required|url';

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
                'banner.dimensions' => 'Banner must be at least '.$bannerMinWidth.'x'.$bannerMinHeight.' pixels.',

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

                'host_type.required' => 'Host type field is required.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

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

            $sessionType = normalize_event_session_type($req->input('session_type'));
            if ($req->filled('session_type') && $sessionType === null) {
                return response(['msg' => 'Please select a valid session type.'], 422);
            }
            if ($durationError = validate_event_session_type_duration($sessionType, $start_datetime, $end_datetime)) {
                return response(['msg' => $durationError], 422);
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
                'session_type' => $sessionType,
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


            return response([
                'msg'=>'Saved as draft successfully.',
                'content_id' => $eventId
            ]);

        }elseif($name=="update_content"){
            $bannerMinWidth = 1200;
            $bannerMinHeight = 630;

            $rules = [
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'event_by'    => 'required|string|max:255',
                'banner'      => 'nullable|image|dimensions:min_width='.$bannerMinWidth.',min_height='.$bannerMinHeight,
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
                $rules['registration_deadline_online'] = 'nullable|date|before:start_date_online';

                $rules['venue_session_link'] = 'required|url';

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
                'banner.dimensions' => 'Banner must be at least '.$bannerMinWidth.'x'.$bannerMinHeight.' pixels.',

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

                $reg_datetime = null;
                if ($req->filled('registration_deadline_online')) {
                    $regTime = $req->registration_deadline_time_online ?: '23:59:59';
                    $reg_datetime = Carbon::parse($req->registration_deadline_online . ' ' . $regTime)
                        ->format('Y-m-d H:i:s');
                }

                // $registration_deadline = $req->registration_deadline_online
                //             ? Carbon::parse($req->registration_deadline_online)->format('Y-m-d')
                //                 : null;

                // $registration_deadline_time = $req->registration_deadline_time_online;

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

            $sessionType = normalize_event_session_type($req->input('session_type'));
            if ($req->filled('session_type') && $sessionType === null) {
                return response(['msg' => 'Please select a valid session type.'], 422);
            }
            if ($durationError = validate_event_session_type_duration($sessionType, $start_datetime, $end_datetime)) {
                return response(['msg' => $durationError], 422);
            }

            if($req->featured_status == 'on'){
                $featured_status = 1;
            }

            $editEvent = Event::findOrFail($req->id);

            $updatePayload = [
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
                'session_type' => $sessionType,
                'featured_status' => $featured_status ?? 0,
                'audience_country' => $req->audience_country,
                'updated_by'=> $user->id,
            ];

            // Only stamp published_at when Admin publishes (pending or updated → publish)
            if ($req->action_type === 'publish') {
                $updatePayload['published_at'] = Carbon::now();

                // Prefer host's pending start date if still recorded (approve replaces live start)
                if (!empty($editEvent->pending_start_date)) {
                    $pendingStart = Carbon::parse($editEvent->pending_start_date)->format('Y-m-d H:i:s');
                    $formStart = $start_datetime
                        ? Carbon::parse($start_datetime)->format('Y-m-d H:i:s')
                        : null;
                    $liveStart = $editEvent->start_date
                        ? Carbon::parse($editEvent->start_date)->format('Y-m-d H:i:s')
                        : null;

                    // If admin left the old live start in the form, apply pending instead
                    if ($formStart === null || $formStart === $liveStart) {
                        $updatePayload['start_date'] = $pendingStart;
                    }
                }

                $updatePayload['pending_start_date'] = null;
            }

            $editEvent->update($updatePayload);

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

        }elseif($name=="publish_content"){

            $event = Event::findOrFail($req->publish_id);

            $event->action_type = 'publish';
            if (empty($event->published_at)) {
                $event->published_at = Carbon::now();
            }
            $event->save();

            return response(
                ['msg'=>'Published successfully.']
            );

        }elseif($name=="update_content_action_status"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:events,id',
                'action_type' => 'required|in:draft,pending',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            $event = Event::where('id', $req->id)
                ->whereIn('create_type', ['event', 'workshop', 'course'])
                ->firstOrFail();

            $event->action_type = $req->action_type;
            $event->updated_by = $user->id;
            $event->save();

            $label = $req->action_type === 'draft' ? 'Draft' : 'Pending';
            $typeLabel = match ($event->create_type) {
                'workshop' => 'Workshop',
                'course' => 'Course',
                default => 'Event',
            };

            return response([
                'msg' => "{$typeLabel} status changed to {$label}.",
                'action_type' => $req->action_type,
            ]);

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

            SeatReservationMembership::create([
                'event_id'=> $req->event_id,
                'member_id'=> $req->member_id,
                'inline_payment'=> $req->inline_payment,
                'attendance_status'=> 'pending',
                'comments'=> $req->comments,
                'created_by'=> $adminUser->id,
            ]);

            return response(
                ['msg'=>'Member created successfully.']
            );
        }elseif($name=="delete_event_membership"){

            $eventMembership = SeatReservationMembership::find($req->delete_id);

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
        }elseif($name=="community_ambassador_advisor_settings"){

            $member = ResearchCafe::find($req->id);

            if (!$member) {
                return response()->json([
                    'msg' => 'Member not found!'
                ], 404);
            }

            $status = (int) $req->status;
            if (!in_array($status, [0, 1], true)) {
                return response(['msg' => 'Invalid permission value.'], 422);
            }

            $member->has_community_ambassador_access = $status;
            $member->has_community_advisor_access = $status;
            $member->save();

            return response()->json([
                'msg' => $status === 1
                    ? 'Ambassador and Advisor community access enabled.'
                    : 'Ambassador and Advisor community access disabled.',
            ]);
        }elseif($name=="community_ambassador_settings"){

            $member = ResearchCafe::find($req->id);

            if (!$member) {
                return response()->json([
                    'msg' => 'Member not found!'
                ], 404);
            }

            $status = (int) $req->status;
            if (!in_array($status, [0, 1], true)) {
                return response(['msg' => 'Invalid permission value.'], 422);
            }

            $member->has_community_ambassador_access = $status;
            $member->save();

            return response()->json([
                'msg' => $status === 1
                    ? 'Ambassador community access enabled.'
                    : 'Ambassador community access disabled.',
            ]);
        }elseif($name=="community_advisor_settings"){

            $member = ResearchCafe::find($req->id);

            if (!$member) {
                return response()->json([
                    'msg' => 'Member not found!'
                ], 404);
            }

            $status = (int) $req->status;
            if (!in_array($status, [0, 1], true)) {
                return response(['msg' => 'Invalid permission value.'], 422);
            }

            $member->has_community_advisor_access = $status;
            $member->save();

            return response()->json([
                'msg' => $status === 1
                    ? 'Advisor community access enabled.'
                    : 'Advisor community access disabled.',
            ]);
        }elseif($name=="community_secretary_settings"){

            $member = ResearchCafe::find($req->id);

            if (!$member) {
                return response()->json([
                    'msg' => 'Member not found!'
                ], 404);
            }

            $status = (int) $req->status;
            if (!in_array($status, [0, 1], true)) {
                return response(['msg' => 'Invalid permission value.'], 422);
            }

            $member->has_community_secretary_access = $status;
            $member->save();

            return response()->json([
                'msg' => $status === 1
                    ? 'Secretary access enabled.'
                    : 'Secretary access disabled.',
            ]);
        }elseif($name=="cafe_wallet_access_settings"){

            $member = ResearchCafe::find($req->id);

            if (!$member) {
                return response()->json([
                    'msg' => 'Member not found!'
                ], 404);
            }

            $status = (string) $req->input('status');
            if (!in_array($status, ['0', '1'], true)) {
                return response(['msg' => 'Invalid permission value.'], 422);
            }

            $member->has_cafe_wallet_access = (int) $status;
            $member->save();

            return response()->json([
                'msg' => $status === '1'
                    ? 'Café Wallet access enabled.'
                    : 'Café Wallet access disabled.',
            ]);
        }elseif($name=="host_dashboard_settings"){

            $host = ResearchCafe::find($req->id);

            if (!$host) {
                return response()->json([
                    'msg' => 'Host not found!'
                ], 404);
            }

            $hosrUser = HostManagement::where('user_id', $host->id)->first();

            if (!$hosrUser) {
                return response()->json([
                    'msg' => 'Host not found!'
                ], 404);
            }

            // Only approved applications can be Active / Suspended.
            if ((int) $hosrUser->status !== 1) {
                return response()->json([
                    'msg' => 'Active / Suspend is only available for approved hosts.'
                ], 422);
            }

            // 1 = Active (dashboard access); 2 = Suspended (blocked)
            $status = (int) $req->status;
            if (!in_array($status, [1, 2], true)) {
                return response()->json([
                    'msg' => 'Invalid host access status.'
                ], 422);
            }

            $isActive = ($status === 1);
            $host_dashboard_access = $isActive ? 2 : 0;

            $host->host_dashboard_access = $host_dashboard_access;
            if ($isActive && empty($host->host_approved_at)) {
                $host->host_approved_at = now();
            }

            // Keep application approved (status = 1) for both Active and Suspend.
            $host->save();

            return response()->json([
                'msg' => $isActive
                    ? 'Host access set to Active.'
                    : 'Host access Suspended. Dashboard blocked.',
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

            $req->merge([
                'audience' => collect(Arr::wrap($req->input('audience', [])))
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn ($id) => $id >= 1 && $id <= 6)
                    ->unique()
                    ->values()
                    ->all(),
                'advisor_id' => collect(Arr::wrap($req->input('advisor_id', [])))
                    ->filter(fn ($id) => filled($id))
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->all(),
                'secretary_id' => filled($req->input('secretary_id')) ? $req->input('secretary_id') : null,
                'ambassador_id' => filled($req->input('ambassador_id')) ? $req->input('ambassador_id') : null,
            ]);

            $rules = [

                'community_type'    => 'required|in:country,campus',

                'community_name'    => 'required|string|max:255',

                'short_description' => 'required|string|max:120',

                'community_bio'     => 'required|string',

                'country_id'        => 'required|integer|exists:countries,id',

                'institute'         => 'nullable|required_if:community_type,campus|string|max:255',
                'city'              => 'nullable|required_if:community_type,campus|string|max:150',

                'audience'          => 'required|array|min:1',

                'advisor_id'        => 'nullable|array',
                'advisor_id.*'      => 'nullable|integer|distinct|exists:research_cafes,id',

                'secretary_id'      => 'nullable|integer|exists:research_cafes,id',
                'ambassador_id'     => 'nullable|integer|exists:research_cafes,id',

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
                'city.required_if' => 'City is required for campus communities.',
                'city.max'      => 'City name must not exceed 150 characters.',

                'audience.required' => 'Please select at least one audience.',
                'audience.min'      => 'Please select at least one audience.',

                'advisor_id.*.distinct' => 'This advisor has already been selected.',
                'advisor_id.*.exists'   => 'Selected advisor is invalid.',

                'secretary_id.exists'   => 'Selected secretary is invalid.',
                'ambassador_id.exists'  => 'Selected ambassador is invalid.',

                'join_policy.required' => 'Join policy is required.',
                'join_policy.in'       => 'Invalid join policy selected.',
            ];

            $validator = \Validator::make(
                $req->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $advisorIds = collect($req->advisor_id)
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->values();

            // Country can have multiple advisors; campus keeps a single advisor
            if ($req->community_type === 'campus') {
                $advisorIds = $advisorIds->take(1)->values();
            }

            \DB::beginTransaction();
            try {
                $community = Community::create([
                    'community_type' => $req->community_type,
                    'community_name' => $req->community_name,
                    'slug' => \Str::slug($req->community_name),
                    'short_description' => $req->short_description,
                    'community_bio' => $req->community_bio,
                    'country_id' => $req->country_id,
                    'institute' => $req->institute,
                    'city' => $req->city ?: null,
                    'advisor_id' => $advisorIds->first(),
                    'secretary_id' => $req->filled('secretary_id') ? (int) $req->secretary_id : null,
                    'ambassador_id' => $req->filled('ambassador_id') ? (int) $req->ambassador_id : null,
                    'join_policy' => $req->join_policy,
                    'visibility' => $req->visibility,
                    'welcome_msg' => $req->welcome_msg,
                    'status' => $req->action_type,
                ]);

                foreach ($advisorIds as $advisorId) {
                    CommunityAdvisor::create([
                        'community_id' => $community->id,
                        'advisor_id'   => $advisorId,
                    ]);
                }

                if ($req->filled('audience') && is_array($req->audience)) {
                    foreach ($req->audience as $audience) {
                        $audienceId = (int) $audience;
                        if ($audienceId < 1 || $audienceId > 6) continue;
                        CommunityAudience::create([
                            'community_id' => $community->id,
                            'audience' => $audienceId,
                        ]);
                    }
                }

                \DB::commit();
            } catch (\Throwable $e) {
                \DB::rollBack();
                return response(['msg' => 'Failed to save community.'], 500);
            }

            return response(
                ['msg'=>'Saved successfully.']
            );

        }elseif($name=="delete_community"){

            $community = Community::findOrFail($req->delete_id);
            $community->audiences()->delete();
            $community->advisors()->delete();
            $community->delete();
            return response(
                ['msg'=>'Deleted successfully.']
            );
        }elseif($name=="update_community_view_btn_access"){

            $validator = \Validator::make($req->all(), [
                'community_id'    => 'required|integer|exists:communities,id',
                'view_btn_access' => 'required|in:1,0',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $community = Community::findOrFail($req->community_id);

            if (($community->status ?? '') !== 'published') {
                return response(['msg' => 'View access can only be changed for published communities.'], 422);
            }

            $community->view_btn_access = (int) $req->view_btn_access;
            $community->save();

            $isActive = (int) $community->view_btn_access === Community::VIEW_BTN_ACCESS_ACTIVE;

            return response([
                'msg' => $isActive
                    ? 'View button access set to Active.'
                    : 'View button access suspended for members.',
                'view_btn_access' => (int) $community->view_btn_access,
            ]);
        }elseif($name=="update_community"){

            $req->merge([
                'advisor_id' => collect(Arr::wrap($req->input('advisor_id', [])))
                    ->filter(fn ($id) => filled($id))
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->all(),
                'secretary_id' => filled($req->input('secretary_id')) ? $req->input('secretary_id') : null,
                'ambassador_id' => filled($req->input('ambassador_id')) ? $req->input('ambassador_id') : null,
            ]);

            $rules = [
                'community_id'      => 'required|exists:communities,id',
                'community_type'    => 'required|in:country,campus',
                'community_name'    => 'required|string|max:255',
                'short_description' => 'required|string|max:120',
                'community_bio'     => 'required|string',
                'country_id'        => 'required|integer|exists:countries,id',
                'institute'         => 'nullable|required_if:community_type,campus|string|max:255',
                'city'              => 'nullable|required_if:community_type,campus|string|max:150',
                'audience'          => 'required|array|min:1',
                'advisor_id'        => 'nullable|array',
                'advisor_id.*'      => 'nullable|integer|distinct|exists:research_cafes,id',
                'secretary_id'      => 'nullable|integer|exists:research_cafes,id',
                'ambassador_id'     => 'nullable|integer|exists:research_cafes,id',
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

                'city.required_if' => 'City is required for campus communities.',
                'city.max'      => 'City name must not exceed 150 characters.',

                'audience.required' => 'Please select at least one audience.',
                'audience.min'      => 'Please select at least one audience.',

                'advisor_id.*.distinct' => 'This advisor has already been selected.',
                'advisor_id.*.exists'   => 'Selected advisor is invalid.',

                'secretary_id.exists'   => 'Selected secretary is invalid.',
                'ambassador_id.exists'  => 'Selected ambassador is invalid.',

                'join_policy.required' => 'Join policy is required.',
                'join_policy.in'       => 'Invalid join policy selected.',
            ];

            $validator = \Validator::make(
                $req->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $advisorIds = collect($req->advisor_id)
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->unique()
                ->values();

            // Country can have multiple advisors; campus keeps a single advisor
            if ($req->community_type === 'campus') {
                $advisorIds = $advisorIds->take(1)->values();
            }

            $community = Community::findOrFail($req->community_id);

            \DB::beginTransaction();
            try {
                $community->update([
                    'community_name' => $req->community_name,
                    'slug' => \Str::slug($req->community_name),
                    'short_description' => $req->short_description,
                    'community_bio' => $req->community_bio,
                    'country_id' => $req->country_id,
                    'institute' => $req->institute,
                    'city' => $req->city ?: null,
                    'advisor_id' => $advisorIds->first(),
                    'secretary_id' => $req->filled('secretary_id') ? (int) $req->secretary_id : null,
                    'ambassador_id' => $req->filled('ambassador_id') ? (int) $req->ambassador_id : null,
                    'join_policy' => $req->join_policy,
                    'visibility' => $req->visibility,
                    'welcome_msg' => $req->welcome_msg,
                    'status' => $req->action_type,
                ]);

                CommunityAdvisor::where('community_id', $community->id)->delete();
                foreach ($advisorIds as $advisorId) {
                    CommunityAdvisor::create([
                        'community_id' => $community->id,
                        'advisor_id'   => $advisorId,
                    ]);
                }

                // Remove old audiences
                CommunityAudience::where('community_id', $community->id)->delete();

                // Save new audiences
                foreach ($req->audience as $audience) {
                    $audienceId = (int) $audience;
                    if ($audienceId < 1 || $audienceId > 6) {
                        continue;
                    }

                    CommunityAudience::create([
                        'community_id' => $community->id,
                        'audience'     => $audienceId,
                    ]);
                }

                \DB::commit();
            } catch (\Throwable $e) {
                \DB::rollBack();
                return response(['msg' => 'Failed to update community.'], 500);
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
        }elseif($name=="community_event_store"){
            $rules = [
                'title'              => 'required|string|max:255',
                'summary'            => 'required|string',
                'description'        => 'required|string',
                'start_date_online'  => 'required|date',
                'start_time_online'  => 'required',
                'end_date_online'    => 'required|date|after_or_equal:start_date_online',
                'end_time_online'    => 'required',
                'registration_deadline_online' => 'nullable|date|before:start_date_online',
                'session_format'     => 'required|in:online,in_person',
                'admission_type'     => 'required|in:free,paid',
                'banner'             => 'nullable|image|dimensions:min_width=1200,min_height=630',
            ];

            if($req->admission_type == 'paid'){
                $rules['admission_amount'] = 'required|numeric';
                $rules['admission_currency'] = 'required';
            }

            if ($req->session_format == 'online') {
                $rules['venue_session_link'] = 'required|url';
            } else {
                $rules['venue_name']    = 'required';
            }

            $validator = \Validator::make($req->all(), $rules,[
                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',
                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'start_date_online.required' => 'Start date is required.',
                'start_time_online.required' => 'Start time is required.',
                'end_date_online.required'   => 'End date is required.',
                'end_date_online.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_online.before' => 'Registration deadline must be before the start date.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',
                // Venue
                'venue_session_link.required' => 'Session link is required for online event.',
                'venue_session_link.url'      => 'Please enter a valid URL.',
                'venue_name.required'    => 'Venue name is required.',
                'admission_type.required' => 'Admission type is required.',
                'admission_amount.required' => 'Ticket price field is required.',
                'admission_currency.required' => 'Currency field is required.',
                'banner.image' => 'Banner must be an image file.',
                'banner.dimensions' => 'Banner must be at least 1200×630 pixels.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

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

            $user = Auth::guard('admin')->user();

            $event = Event::create([
                'create_type'  => $req->create_type,
                'community_id'  => $req->community_id,
                //'generate_code'=> $generateCode['code'],
               // 'content_serial'=> $generateCode['serial'],
                'action_type'  => 'publish',
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,
                'session_format' => $req->session_format,
                'venue_session_link'=> $req->venue_session_link,
                'venue_name'    => $req->venue_name,
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'registration_deadline' => $reg_datetime,
                'capacity' => $req->capacity,
                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,
                'created_by'=> $user->id,
            ]);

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

            if ($req->banner instanceof \Illuminate\Http\UploadedFile) {
                $media = upload_aws_media($req->banner, [
                    'model' => get_class($event),
                    'model_id' => $event->id,
                    'document_type' => 'event_banner',
                ]);
                $event->update(['banner' => $media->id]);
            }

            return response([
                'msg'=>'Community event saved successfully.',
            ]);

        }elseif($name=="community_event_update"){

            $rules = [
                'title'              => 'required|string|max:255',
                'summary'            => 'required|string',
                'description'        => 'required|string',
                'start_date_online'  => 'required|date',
                'start_time_online'  => 'required',
                'end_date_online'    => 'required|date|after_or_equal:start_date_online',
                'end_time_online'    => 'required',
                'registration_deadline_online' => 'nullable|date|before:start_date_online',
                'session_format'     => 'required|in:online,in_person',
                'admission_type'     => 'required|in:free,paid',
                'banner'             => 'nullable|image|dimensions:min_width=1200,min_height=630',
                'remove_banner'      => 'nullable|in:0,1',
            ];

            if($req->admission_type == 'paid'){
                $rules['admission_amount'] = 'required|numeric';
                $rules['admission_currency'] = 'required';
            }

            if ($req->session_format == 'online') {
                $rules['venue_session_link'] = 'required|url';
            } else {
                $rules['venue_name']    = 'required';
            }

            $validator = \Validator::make($req->all(), $rules,[
                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',
                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'start_date_online.required' => 'Start date is required.',
                'start_time_online.required' => 'Start time is required.',
                'end_date_online.required'   => 'End date is required.',
                'end_date_online.after_or_equal' => 'End date cannot be before start date.',
                'registration_deadline_online.before' => 'Registration deadline must be before the start date.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',
                // Venue
                'venue_session_link.required' => 'Session link is required for online event.',
                'venue_session_link.url'      => 'Please enter a valid URL.',
                'venue_name.required'    => 'Venue name is required.',
                'admission_type.required' => 'Admission type is required.',
                'admission_amount.required' => 'Ticket price field is required.',
                'admission_currency.required' => 'Currency field is required.',
                'banner.image' => 'Banner must be an image file.',
                'banner.dimensions' => 'Banner must be at least 1200×630 pixels.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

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

            $user = Auth::guard('admin')->user();

            $editEvent = Event::findOrFail($req->id);

            $editEvent->update([
                'title'        => $req->title,
                'summary'      => $req->summary,
                'description'  => $req->description,
                'session_format' => $req->session_format,
                'venue_session_link'=> $req->venue_session_link,
                'venue_name'    => $req->venue_name,
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'registration_deadline' => $reg_datetime,
                'capacity' => $req->capacity,
                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,
                'updated_by'=> $user->id,
            ]);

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

            if ($req->banner instanceof \Illuminate\Http\UploadedFile) {
                if ($editEvent->banner) {
                    delete_aws_media($editEvent->banner);
                }

                $media = upload_aws_media($req->banner, [
                    'model' => get_class($editEvent),
                    'model_id' => $editEvent->id,
                    'document_type' => 'event_banner',
                ]);

                $editEvent->update(['banner' => $media->id]);
            } elseif ((string) $req->input('remove_banner') === '1') {
                if ($editEvent->banner) {
                    delete_aws_media($editEvent->banner);
                }

                $editEvent->update(['banner' => null]);
            }

            return response([
                'msg'=>'Community event updated successfully.',
            ]);

        }elseif($name=="delete_community_event"){

            $event = Event::findOrFail($req->delete_id);
            $event->audiences()->delete();
            $event->delete();

            return response(
                ['msg'=>'Deleted successfully.']
            );
        }elseif($name=="community_event_register_free"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
                'member_id' => 'nullable|integer|exists:research_cafes,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $adminUser = Auth::guard('admin')->user();
            if (!$adminUser) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $event = Event::where('id', $req->event_id)
                ->where('create_type', 'community_event')
                ->where('status', 1)
                ->where('action_type', 'publish')
                ->first();

            if (!$event) {
                return response(['msg' => 'Event not found or not available.'], 404);
            }

            $admissionType = strtolower(trim((string) ($event->admission_type ?? 'free')));
            if ($admissionType === 'paid') {
                return response(['msg' => 'Paid events must be booked via Reserve a Seat.'], 422);
            }

            if (is_event_registration_closed($event)) {
                return response(['msg' => 'Registration has closed for this event.'], 422);
            }

            $memberId = $req->filled('member_id') ? (int) $req->member_id : null;
            $member = $memberId ? ResearchCafe::find($memberId) : null;

            if ($memberId && !$member) {
                return response(['msg' => 'Member not found.'], 404);
            }

            if ($member) {
                $alreadyBooked = SeatReservationMembership::where('event_id', $event->id)
                    ->where('member_id', $member->id)
                    ->exists();

                if ($alreadyBooked) {
                    return response([
                        'msg' => 'You are already registered for this event.',
                        'registered' => true,
                        'event_id' => (int) $event->id,
                        'registrations_count' => (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count(),
                    ], 422);
                }
            }

            $maxCapacity = (int) ($event->capacity ?? 0);
            $currentReg = (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count();
            if ($maxCapacity > 0 && $currentReg >= $maxCapacity) {
                return response(['msg' => 'This event is full.'], 422);
            }

            $refType = normalize_event_session_type($event->session_type ?? null)
                ?: (in_array($event->create_type, ['event', 'workshop', 'course'], true)
                    ? $event->create_type
                    : 'event');
            $bookingRef = bookingRefNumber($refType, $event->content_serial, 'free');

            SeatReservationMembership::create([
                'event_id' => $event->id,
                'member_id' => $member?->id,
                'ref_no' => $bookingRef,
                'quantity' => 1,
                'currency' => null,
                'total_amount' => null,
                'paid_amount' => null,
                'payment_status' => 'free',
                'payment_method' => null,
                'transaction_id' => null,
                'inline_payment' => null,
                'attendance_status' => 'pending',
                'reserved_at' => Carbon::now(),
                'created_by' => $adminUser->id,
            ]);

            $registrationsCount = (int) SeatReservationMembership::holdingSeat()->where('event_id', $event->id)->count();

            return response([
                'msg' => 'Successfully registered for this event.',
                'registered' => true,
                'event_id' => (int) $event->id,
                'member_id' => $member?->id,
                'registrations_count' => $registrationsCount,
            ]);
        }elseif($name=="campus_suggestion_review"){

            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $decision = (int) $req->status;

            $rules = [
                'id' => 'required|integer|exists:campus_suggestions,id',
                'status' => 'required|in:1,2',
            ];

            if ($decision === 2) {
                $rules['rejection_remarks'] = 'required|string|max:2000';
            }

            $validator = \Validator::make($req->all(), $rules, [
                'rejection_remarks.required' => 'Please add rejection remarks.',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $suggestion = CampusSuggestion::findOrFail($req->id);

            if ((int) $suggestion->status !== CampusSuggestion::STATUS_PENDING) {
                return response(['msg' => 'This request has already been reviewed.'], 422);
            }

            if ($decision === 2) {
                $suggestion->status = CampusSuggestion::STATUS_DENIED;
                $suggestion->rejection_remarks = trim((string) $req->rejection_remarks);
                $suggestion->reviewed_by = $admin->id;
                $suggestion->reviewed_at = now();
                $suggestion->save();

                return response([
                    'msg' => 'Community request declined successfully.',
                    'status' => CampusSuggestion::STATUS_DENIED,
                ]);
            }

            $suggestion->status = CampusSuggestion::STATUS_APPROVED;
            $suggestion->reviewed_by = $admin->id;
            $suggestion->reviewed_at = now();
            $suggestion->save();

            return response([
                'msg' => 'Community request approved successfully.',
                'status' => CampusSuggestion::STATUS_APPROVED,
            ]);

        }elseif($name=="delete_campus_suggestion"){

            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $validator = \Validator::make($req->all(), [
                'delete_id' => 'required|integer|exists:campus_suggestions,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            CampusSuggestion::whereKey($req->delete_id)->delete();

            return response([
                'msg' => 'Community request deleted successfully.',
            ]);

        }elseif($name=="host_dashboard_approved"){

            $user = Auth::guard('admin')->user();

            $host = HostManagement::find($req->id);
            if (!$host) {
                return response(['msg' => 'Host application not found.'], 404);
            }

            $hostType = (int) $req->host_type; // 1 for approved ; 2 for reject
            if (!in_array($hostType, [1, 2], true)) {
                return response(['msg' => 'Invalid review decision.'], 422);
            }

            if ((int) $host->status === 1) {
                return response([
                    'msg' => 'This host is already approved. Use Active / Suspend instead.'
                ], 422);
            }

            $host->status      = $hostType;
            $host->host_notes  = $req->host_notes;
            $host->host_share  = $req->host_share;
            $host->research_share  = $req->research_share;
            $host->approved_at = now();
            $host->approved_by = $user->id;
            $host->save();

            $hostUser = ResearchCafe::find($host->user_id);

            if($hostType === 1){

                $status = 2; // approved
                ResearchCafe::where('id', $host->user_id)->update([
                    'host_dashboard_access' => $status,
                    'host_approved_at'      => now(),
                ]);

                $data['name'] = $hostUser->first_name.' '.$hostUser->last_name;
                $data['receive_email'] = $hostUser->email;
                $data['university'] = $hostUser->university;
                $user_mail = $hostUser->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.host_approved_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('You\'ve been approved as a Research Café consultant');
                });

            }else{

                $status = 0; // rejected
                ResearchCafe::where('id', $host->user_id)->update([
                    'host_dashboard_access' => $status,
                    'host_approved_at'=> null,
                ]);

                $data['name'] = $hostUser->first_name.' '.$hostUser->last_name;
                $data['receive_email'] = $hostUser->email;
                $data['university'] = $hostUser->university;
                $user_mail = $hostUser->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.host_rejected_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('Update on your Research Café consultant application');
                });
            }


            return response([
                'msg' => $hostType === 1
                    ? 'Host application approved successfully.'
                    : 'Host application rejected successfully.'
            ]);
        }elseif($name=="host_profile_update"){
            // try {
                $validator = \Validator::make($req->all(), [
                    'field_of_research' => 'required|string',
                    'like_to_host_workshop'=> 'nullable|string|required_without:like_to_host_course',
                    'like_to_host_course'  => 'nullable|string|required_without:like_to_host_workshop',
                    'about_yourself' => ['required', 'string', function ($attribute, $value, $fail) {
                        $words = preg_split('/\s+/', trim((string) $value), -1, PREG_SPLIT_NO_EMPTY);
                        if (count($words) > 150) {
                            $fail('Short bio must be 150 words or fewer.');
                        }
                    }],
                ],[
                    'field_of_research.required'=>'Field of research field is required.',
                    'like_to_host_workshop.required_without' => 'Please select either workshop or course.',
                    'like_to_host_course.required_without'   => 'Please select either workshop or course.',
                    'about_yourself.required'=>'Bio field is required.',
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                 }

                $user = Auth::guard('admin')->user();

                $hostUser = HostManagement::find($req->id);
                $hostUser->field_of_research = $req->field_of_research;
                $hostUser->about_yourself = $req->about_yourself;
                $hostUser->like_to_host_workshop = $req->like_to_host_workshop;
                $hostUser->like_to_host_course = $req->like_to_host_course;
                $hostUser->academic_profile_linkedin = $req->academic_profile_linkedin;
                $hostUser->university_profile_link = $req->university_profile_link;
                // Posted as "_link": live ModSecurity returns 406 for any param ending in "id" whose value is a URL
                $hostUser->academic_profile_orcid = $req->input('academic_profile_orcid_link', $req->academic_profile_orcid);
                $hostUser->academic_profile_google_scholar = $req->academic_profile_google_scholar;
                $hostUser->host_notes = $req->host_notes;
                $hostUser->host_share  = $req->host_share;
                $hostUser->research_share  = $req->research_share;
                $hostUser->save();

                return response([
                    'msg' => 'Host application updated successfully.',
                ]);
            // } catch (\Throwable $e) {
            //     \Log::error('Host profile update failed: ' . $e->getMessage());
            //     return response(['msg' => 'Failed to update host application.'], 500);
            // }
        }elseif($name=="update_meeting_link"){
            try {
                $validator = \Validator::make($req->all(), [
                    'id' => 'required|integer|exists:events,id',
                    'venue_session_link' => 'required|url',
                ], [
                    'venue_session_link.required' => 'Meeting link is required.',
                    'venue_session_link.url' => 'Please enter a valid URL.',
                ]);

                if ($validator->fails()) {
                    $errors = $validator->errors()->all();
                    return response(['msg' => $errors[0]], 422);
                }

                $event = Event::findOrFail($req->id);
                $event->venue_session_link = $req->venue_session_link;
                $event->save();

                return response([
                    'msg' => 'Meeting link updated successfully.',
                ]);
            } catch (\Throwable $e) {
                \Log::error('Meeting link update failed: ' . $e->getMessage());
                return response(['msg' => 'Failed to update meeting link.'], 500);
            }
        }elseif($name=="delete_host_member"){

            $host = HostManagement::find($req->delete_id);

            ResearchCafe::where('id', $host->user_id)->update([
                'host_dashboard_access' => 0,
                'member_type'           => 0,
            ]);

            $host->delete();

            return response(
                ['msg'=>'Host member permanently deleted successfully.']
            );
        }elseif($name=="community_post_store"){

            $type = strtolower(trim((string) $req->type));
            // normalize common typo / whitespace
            if (in_array($type, ['resourse', 'resources'], true)) {
                $type = CommunityPost::TYPE_RESOURCE;
            }
            if (!in_array($type, [CommunityPost::TYPE_POST, CommunityPost::TYPE_RESOURCE], true)) {
                $type = CommunityPost::TYPE_POST;
            }
            $req->merge(['type' => $type]);

            $rules = [
                'community_id' => 'required|exists:communities,id',
                'type'         => 'required|in:post,resource',
                'title'        => 'nullable|string|max:255',
                'body'         => 'nullable|string',
                'link_url'     => 'nullable|url|max:500',
                'file'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            ];

            if ($type === CommunityPost::TYPE_RESOURCE) {
                $rules['link_url'] = 'required|url|max:500';
            }

            $validator = \Validator::make($req->all(), $rules, [
                'type.required'     => 'Please select Post or Resource.',
                'link_url.required' => 'Resource link is required.',
                'link_url.url'      => 'Please enter a valid URL.',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $plainBody = trim(strip_tags($req->body ?? ''));
            if ($plainBody === '' && !$req->filled('title') && !$req->hasFile('file') && !$req->filled('link_url')) {
                return response(['msg' => 'Please write something before posting.'], 422);
            }

            $user = Auth::guard('admin')->user();
            $imageId = null;

            if ($req->hasFile('file')) {
                $media = upload_aws_media($req->file('file'), [
                    'model' => CommunityPost::class,
                    'document_type' => 'community_post_image',
                ]);
                $imageId = $media->id;
            }

            CommunityPost::create([
                'community_id' => $req->community_id,
                'created_by'   => $user->id,
                'updated_by'   => $user->id,
                'type'         => $type,
                'title'        => $req->title,
                'body'         => $req->body,
                'image'        => $imageId,
                'link_url'     => $req->link_url,
                'is_pinned'    => $type === CommunityPost::TYPE_POST
                    ? (int) ((bool) $req->is_pinned)
                    : 0,
                'status'       => CommunityPost::STATUS_ACTIVE,
            ]);

            $msg = $type === CommunityPost::TYPE_RESOURCE
                ? 'Resource shared successfully.'
                : 'Posted successfully.';

            return response(['msg' => $msg]);

        }elseif($name=="community_post_update"){

            $type = strtolower(trim((string) $req->type));
            if (in_array($type, ['resourse', 'resources'], true)) {
                $type = CommunityPost::TYPE_RESOURCE;
            }
            if (!in_array($type, [CommunityPost::TYPE_POST, CommunityPost::TYPE_RESOURCE], true)) {
                $type = CommunityPost::TYPE_POST;
            }
            $req->merge(['type' => $type]);

            $rules = [
                'post_id'      => 'required|integer|exists:community_posts,id',
                'community_id' => 'required|exists:communities,id',
                'type'         => 'required|in:post,resource',
                'title'        => 'nullable|string|max:255',
                'body'         => 'nullable|string',
                'link_url'     => 'nullable|url|max:500',
                'file'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            ];

            if ($type === CommunityPost::TYPE_RESOURCE) {
                $rules['link_url'] = 'required|url|max:500';
            }

            $validator = \Validator::make($req->all(), $rules, [
                'type.required'     => 'Please select Post or Resource.',
                'link_url.required' => 'Resource link is required.',
                'link_url.url'      => 'Please enter a valid URL.',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $post = CommunityPost::active()
                ->where('community_id', $req->community_id)
                ->findOrFail($req->post_id);

            $plainBody = trim(strip_tags($req->body ?? ''));
            $hasExistingImage = !empty($post->image);
            if (
                $plainBody === ''
                && !$req->filled('title')
                && !$req->hasFile('file')
                && !$hasExistingImage
                && !$req->filled('link_url')
            ) {
                return response(['msg' => 'Please write something before updating.'], 422);
            }

            if ($req->hasFile('file')) {
                $media = upload_aws_media($req->file('file'), [
                    'model' => CommunityPost::class,
                    'document_type' => 'community_post_image',
                ]);
                $post->image = $media->id;
            }

            $post->type = $type;
            $post->title = $req->title;
            $post->body = $req->body;
            $post->link_url = $req->link_url;
            $post->is_pinned = $type === CommunityPost::TYPE_POST
                ? (int) ((bool) $req->is_pinned)
                : 0;
            $post->updated_by = $user->id;
            $post->save();

            $msg = $type === CommunityPost::TYPE_RESOURCE
                ? 'Resource updated successfully.'
                : 'Post updated successfully.';

            return response([
                'msg' => $msg,
                'post_id' => (int) $post->id,
            ]);

        }elseif($name=="community_post_like_toggle"){

            $validator = \Validator::make($req->all(), [
                'post_id' => 'required|integer|exists:community_posts,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $post = CommunityPost::active()->findOrFail($req->post_id);

            $existing = CommunityPostLike::where('community_post_id', $post->id)
                ->where('admin_id', $user->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $liked = false;
            } else {
                CommunityPostLike::create([
                    'community_post_id' => $post->id,
                    'admin_id' => $user->id,
                    'member_id' => null,
                ]);
                $liked = true;
            }

            $post->likes_count = CommunityPostLike::where('community_post_id', $post->id)->count();
            $post->save();

            return response([
                'msg' => $liked ? 'Liked.' : 'Like removed.',
                'liked' => $liked,
                'likes_count' => (int) $post->likes_count,
                'post_id' => (int) $post->id,
            ]);

        }elseif($name=="community_post_comment_store"){

            $validator = \Validator::make($req->all(), [
                'post_id' => 'required|integer|exists:community_posts,id',
                'body' => 'required|string|max:2000',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $post = CommunityPost::active()->findOrFail($req->post_id);

            $comment = CommunityPostComment::create([
                'community_post_id' => $post->id,
                'admin_id' => $user->id,
                'member_id' => null,
                'body' => trim($req->body),
                'status' => CommunityPostComment::STATUS_ACTIVE,
            ]);

            $post->comments_count = CommunityPostComment::where('community_post_id', $post->id)
                ->active()
                ->count();
            $post->save();

            $comment->load(['admin', 'member']);

            $community = Community::with(['advisors'])->find($post->community_id);
            $feedLocalTz = local_tz($user, 'Europe/London');
            $feedDateFormat = 'd M Y, g:i A';

            return response([
                'msg' => 'Comment posted.',
                'post_id' => (int) $post->id,
                'comments_count' => (int) $post->comments_count,
                'html' => view('research_cafe.cafe_admin.sub_contents.partials.community_post_comment_row', [
                    'comment' => $comment,
                    'community' => $community,
                    'adminUser' => $user,
                    'feedLocalTz' => $feedLocalTz,
                    'feedDateFormat' => $feedDateFormat,
                ])->render(),
            ]);

        }elseif($name=="community_post_comment_update"){

            $validator = \Validator::make($req->all(), [
                'comment_id' => 'required|integer|exists:community_post_comments,id',
                'body' => 'required|string|max:2000',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $comment = CommunityPostComment::active()->findOrFail($req->comment_id);
            if ((int) $comment->admin_id !== (int) $user->id) {
                return response(['msg' => 'You can only edit your own comments.'], 403);
            }

            $comment->body = trim($req->body);
            $comment->save();

            return response([
                'msg' => 'Comment updated.',
                'comment_id' => (int) $comment->id,
                'body' => $comment->body,
                'post_id' => (int) $comment->community_post_id,
            ]);

        }elseif($name=="community_post_comment_delete"){

            $validator = \Validator::make($req->all(), [
                'comment_id' => 'required|integer|exists:community_post_comments,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $comment = CommunityPostComment::active()->findOrFail($req->comment_id);
            if ((int) $comment->admin_id !== (int) $user->id) {
                return response(['msg' => 'You can only delete your own comments.'], 403);
            }

            $comment->status = CommunityPostComment::STATUS_DELETED;
            $comment->save();

            $post = CommunityPost::find($comment->community_post_id);
            if ($post) {
                $post->comments_count = CommunityPostComment::where('community_post_id', $post->id)
                    ->active()
                    ->count();
                $post->save();
            }

            return response([
                'msg' => 'Comment deleted.',
                'comment_id' => (int) $comment->id,
                'post_id' => (int) $comment->community_post_id,
                'comments_count' => (int) ($post->comments_count ?? 0),
            ]);

        }elseif($name=="community_post_delete"){

            $validator = \Validator::make($req->all(), [
                'post_id' => 'required|integer|exists:community_posts,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            if (!$user) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $post = CommunityPost::active()->findOrFail($req->post_id);

            $post->status = CommunityPost::STATUS_HIDDEN;
            $post->updated_by = $user->id;
            $post->save();

            CommunityPostComment::where('community_post_id', $post->id)
                ->where('status', CommunityPostComment::STATUS_ACTIVE)
                ->update(['status' => CommunityPostComment::STATUS_DELETED]);

            return response([
                'msg' => 'Post deleted successfully.',
                'post_id' => (int) $post->id,
                'community_id' => (int) $post->community_id,
            ]);

        }elseif($name=="community_member_approve"){
            // status: 0 = Pending; 1 = Approved; 2 = Denied
            $groupMember = CommunityGroupMember::findOrFail($req->id);
            $groupMember->status = $req->status;
            if ((int) $req->status === 1) {
                $groupMember->approved_at = now();
                $groupMember->joined_at = $groupMember->joined_at ?? now();
            }
            $groupMember->save();

            $statusLabel = (int) $req->status === 1 ? 'approved' : 'denied';
            return response([
                'msg' => "Member {$statusLabel} successfully.",
            ]);
        }elseif($name=="community_member_delete"){
            $groupMember = CommunityGroupMember::findOrFail($req->id);
            $groupMember->delete();

            return response(
                ['msg'=>'Member permanently deleted successfully.']
            );
        }elseif($name=="update_session_status"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:events,id',
                'status' => 'required|in:completed,cancelled',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            $event = Event::where('id', $req->id)->firstOrFail();

            // status: 1 = Active; 2 = Completed; 3 = Cancelled
            $event->session_status = $req->status === 'completed' ? 2 : 3;
            $event->updated_by = $user->id;
            $event->save();

            $label = $req->status === 'completed' ? 'Completed' : 'Cancelled';

            return response([
                'msg' => "Session marked as {$label} successfully.",
                'status' => $req->status,
            ]);

        }elseif($name=="save_session_attendance_bulk"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
                'items' => 'required|array|min:1',
                'items.*.id' => 'required|integer|exists:seat_reservation_memberships,id',
                'items.*.attendance_status' => 'required|in:attended,absent,pending,withdrawn,refund',
                'items.*.host_fee' => 'nullable|numeric|min:0',
                'items.*.refund_reason' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();

            $event = Event::where('id', $req->event_id)->firstOrFail();

            $refundIds = collect($req->items)
                ->filter(fn ($item) => ($item['attendance_status'] ?? '') === 'refund')
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
            if ($refundIds) {
                $freeRefund = SeatReservationMembership::where('event_id', $event->id)
                    ->whereIn('id', $refundIds)
                    ->where('payment_status', 'free')
                    ->exists();
                if ($freeRefund) {
                    return response(['msg' => 'This registration is free, so it cannot be refunded.'], 422);
                }
            }

            foreach ($req->items as $item) {
                if (($item['attendance_status'] ?? '') === 'refund' && trim((string) ($item['refund_reason'] ?? '')) === '') {
                    return response(['msg' => 'A reason is required before saving a refund.'], 422);
                }
            }

            $saved = 0;
            foreach ($req->items as $item) {
                $data = ['attendance_status' => $item['attendance_status']];
                $data['refund_reason'] = $item['attendance_status'] === 'refund'
                    ? trim((string) ($item['refund_reason'] ?? ''))
                    : null;
                if (array_key_exists('host_fee', $item)) {
                    $data['host_fee'] = $item['host_fee'] === '' || $item['host_fee'] === null
                        ? null
                        : $item['host_fee'];
                }
                if ($item['attendance_status'] === 'pending') {
                    $data['status'] = 'active';
                    $data['cancelled_at'] = null;
                } elseif ($item['attendance_status'] === 'withdrawn') {
                    $data['status'] = 'cancelled';
                    $existing = SeatReservationMembership::where('id', $item['id'])
                        ->where('event_id', $event->id)
                        ->first(['cancelled_at']);
                    if ($existing && empty($existing->cancelled_at)) {
                        $data['cancelled_at'] = now();
                    }
                }

                $updated = SeatReservationMembership::where('id', $item['id'])
                    ->where('event_id', $event->id)
                    ->update($data);

                if ($updated) {
                    $saved++;
                }
            }

            return response([
                'msg' => "Attendance saved for {$saved} member" . ($saved !== 1 ? 's' : '') . '.',
                'saved' => $saved,
                'host_fee_total' => (float) SeatReservationMembership::where('event_id', $event->id)->sum('host_fee'),
            ]);

        }elseif($name=="save_session_attendance"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:seat_reservation_memberships,id',
                'attendance_status' => 'required|in:attended,absent,pending,withdrawn,refund',
                'host_fee' => 'nullable|numeric|min:0',
                'refund_reason' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            $reservation = SeatReservationMembership::where('id', $req->id)->firstOrFail();

            if ($req->attendance_status === 'refund' && ($reservation->payment_status ?? '') === 'free') {
                return response(['msg' => 'This registration is free, so it cannot be refunded.'], 422);
            }

            if ($req->attendance_status === 'refund' && trim((string) $req->refund_reason) === '') {
                return response(['msg' => 'A reason is required before saving a refund.'], 422);
            }

            $reservation->attendance_status = $req->attendance_status;
            $reservation->refund_reason = $req->attendance_status === 'refund'
                ? trim((string) $req->refund_reason)
                : null;
            if ($req->attendance_status === 'pending') {
                $reservation->status = 'active';
                $reservation->cancelled_at = null;
            } elseif ($req->attendance_status === 'withdrawn') {
                $reservation->status = 'cancelled';
                if (empty($reservation->cancelled_at)) {
                    $reservation->cancelled_at = now();
                }
            }
            if ($req->has('host_fee')) {
                $reservation->host_fee = $req->host_fee === '' || $req->host_fee === null
                    ? null
                    : $req->host_fee;
            }
            $reservation->save();

            return response([
                'msg' => 'Attendance saved successfully.',
                'id' => $reservation->id,
                'attendance_status' => $reservation->attendance_status,
                'host_fee' => $reservation->host_fee,
                'host_fee_total' => (float) SeatReservationMembership::where('event_id', $reservation->event_id)->sum('host_fee'),
            ]);

        }elseif($name=="delete_session_member"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:seat_reservation_memberships,id',
                'event_id' => 'required|integer|exists:events,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $reservation = SeatReservationMembership::where('id', $req->id)
                ->where('event_id', $req->event_id)
                ->first();

            if (! $reservation) {
                return response(['msg' => 'Member registration was not found for this session.'], 404);
            }

            $reservation->delete();

            return response([
                'msg' => 'Member removed from the session successfully.',
                'id' => $req->id,
            ]);

        }elseif($name=="accept_session_earnings"){

            $validator = \Validator::make($req->all(), [
                'id' => 'required|integer|exists:events,id',
                'accepted' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $user = Auth::guard('admin')->user();
            $event = Event::where('id', $req->id)->firstOrFail();

            $accepted = (int) $req->accepted;
            $event->earnings_accepted = $accepted;
            $event->updated_by = $user->id;
            $event->save();

            return response([
                'msg' => $accepted
                    ? 'Earnings are now visible to the host.'
                    : 'Earnings are now hidden from the host.',
                'earnings_accepted' => (bool) $accepted,
            ]);

        }elseif($name=="update_payout_approval_status"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
                'approval_status' => 'required|in:pending,hold,approved',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $event = Event::where('id', $req->event_id)
                ->where('status', 1)
                ->where('action_type', Event::ACTION_PUBLISH)
                ->whereIn('create_type', ['event', 'course', 'workshop'])
                ->where('admission_type', Event::ADMISSION_PAID)
                ->whereNotNull('host_member_id')
                ->first();

            if (! $event) {
                return response(['msg' => 'This session is not available for payout approval.'], 404);
            }

            // Only the event row is updated here - no payout_invoices record is created.
            $event->payout_invoice_status = $req->approval_status;
            $event->updated_by = optional(Auth::guard('admin')->user())->id;
            $event->save();

            $invoice = PayoutInvoice::where('event_id', $event->id)->first();

            $messages = [
                'pending' => 'Status saved as Pending.',
                'hold' => 'Status saved as Hold.',
                'approved' => 'Status saved as Approved. You can create the invoice now.',
            ];

            return response([
                'msg' => $messages[$event->payout_invoice_status],
                'approval_status' => $event->payout_invoice_status,
                'payout_invoice_status' => $event->payout_invoice_status,
                'invoice_no' => $invoice->invoice_no ?? null,
                'invoice_id' => $invoice->id ?? null,
            ]);

        }elseif($name=="update_payout_invoice_payment_date"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
                'payment_date' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $invoice = PayoutInvoice::where('event_id', $req->event_id)->first();

            if (! $invoice || ! $invoice->invoice_no) {
                return response(['msg' => 'Create the invoice before saving the payment date.'], 422);
            }

            $paymentDate = trim((string) $req->payment_date);
            $invoice->payment_date = $paymentDate !== '' ? $paymentDate : null;
            $invoice->save();

            return response([
                'msg' => $invoice->payment_date
                    ? 'Payment date saved as '.$invoice->payment_date->format('d M Y').'.'
                    : 'Payment date cleared.',
                'payment_date' => $invoice->payment_date ? $invoice->payment_date->format('d-m-Y') : null,
            ]);

        }elseif($name=="update_payout_invoice_approval_status"){

            $validator = \Validator::make($req->all(), [
                'invoice_id' => 'required|integer|exists:payout_invoices,id',
                'approval_status' => 'required|in:pending,paid',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            // Only saved invoices can be marked paid; the invoice number is the guard.
            $invoice = PayoutInvoice::where('id', $req->invoice_id)
                ->whereNotNull('invoice_no')
                ->first();

            if (! $invoice) {
                return response(['msg' => 'This invoice is not available for status update.'], 404);
            }

            $invoice->approval_status = $req->approval_status;
            $invoice->save();

            return response([
                'msg' => $invoice->approval_status === PayoutInvoice::APPROVAL_PAID
                    ? 'Invoice '.$invoice->invoice_no.' marked as Paid.'
                    : 'Invoice '.$invoice->invoice_no.' saved as Pending.',
                'approval_status' => $invoice->approval_status,
            ]);

        }elseif($name=="delete_payout_invoice"){

            $admin = Auth::guard('admin')->user();
            if (! $admin) {
                return response(['msg' => 'Unauthorized.'], 401);
            }

            $validator = \Validator::make($req->all(), [
                'invoice_id' => 'required|integer|exists:payout_invoices,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $invoice = PayoutInvoice::where('id', $req->invoice_id)->first();

            if (! $invoice || ! $invoice->invoice_no) {
                return response(['msg' => 'This invoice was not found.'], 404);
            }

            $invoiceNo = $invoice->invoice_no;
            $invoice->delete();

            return response([
                'msg' => 'Invoice '.$invoiceNo.' deleted successfully.',
                'invoice_id' => (int) $req->invoice_id,
            ]);

        }elseif($name=="create_payout_invoice"){

            $validator = \Validator::make($req->all(), [
                'event_id' => 'required|integer|exists:events,id',
            ]);

            if ($validator->fails()) {
                return response(['msg' => $validator->errors()->first()], 422);
            }

            $event = Event::query()
                ->withSum('event_reg_members', 'host_fee')
                ->where('id', $req->event_id)
                ->where('status', 1)
                ->where('action_type', Event::ACTION_PUBLISH)
                ->whereIn('create_type', ['event', 'course', 'workshop'])
                ->where('admission_type', Event::ADMISSION_PAID)
                ->whereNotNull('host_member_id')
                ->first();

            if (! $event) {
                return response(['msg' => 'This session is not available for an invoice.'], 404);
            }

            $invoice = PayoutInvoice::where('event_id', $event->id)->first();

            // Invoice can only be created when the event payout status is approved.
            if ($event->payout_invoice_status !== PayoutInvoice::APPROVAL_APPROVED) {
                return response(['msg' => 'Approve this payout before creating an invoice.'], 422);
            }

            if ($invoice && $invoice->invoice_no) {
                return response(['msg' => 'An invoice already exists for this session.'], 422);
            }

            // The payout_invoices record is created here (only on invoice creation).
            // Invoice date and amount are derived from the approved session so the
            // one-click action always uses the same values shown in the payouts table.
            $hostCredit = (float) ($event->event_reg_members_sum_host_fee ?? 0);
            $hostManagement = HostManagement::where('user_id', $event->host_member_id)->first();
            $hostShare = $hostManagement && $hostManagement->host_share !== null
                ? (float) $hostManagement->host_share
                : 0.0;
            $amount = $hostCredit;

            $invoice = $invoice ?: new PayoutInvoice();
            $invoice->event_id = $event->id;

            // Invoice number is auto generated (e.g. INV-2026-0001)
            $invoiceNo = PayoutInvoice::generateInvoiceNo();

            $invoice->host_id = $event->host_member_id;
            $invoice->invoice_no = $invoiceNo;
            $invoice->invoice_date = now()->toDateString();
            $invoice->amount = $amount;
            $invoice->currency = $event->admission_currency ?: '£';
            $invoice->approval_status = PayoutInvoice::APPROVAL_PENDING;
            $invoice->save();

            // Keep the event row in sync (events.payout_invoice_status)
            $event->payout_invoice_status = PayoutInvoice::APPROVAL_APPROVED;
            $event->updated_by = optional(Auth::guard('admin')->user())->id;
            $event->save();

            return response([
                'msg' => 'Invoice '.$invoice->invoice_no.' saved.',
                'invoice_no' => $invoice->invoice_no,
                'invoice_id' => (int) $invoice->id,
                'invoice_date' => optional($invoice->invoice_date)->format('d M Y'),
                'amount' => number_format((float) $invoice->amount, 2, '.', ''),
                'currency' => $invoice->currency,
                'approval_status' => $invoice->approval_status,
                'payout_invoice_status' => $event->payout_invoice_status,
            ]);

        }
    }
}
