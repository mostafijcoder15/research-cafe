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


class AjaxCafeAdminController extends Controller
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


        }elseif($name=="create_event"){

            $validator=\Validator::make($req->all(), [

                // Basic info
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'description' => 'required|string',

                // Event format & venue
                'session_format' => 'required|in:in_person,online',

                //'venue_session_link'=> 'nullable|string|',
                // 'venue_address'  => 'required_if:session_format,in_person|string|max:255',
                // 'venue_city'     => 'required_if:session_format,in_person|string|max:100',
                //'venue_post_code'=> 'nullable|string|max:20',
                // 'venue_country'  => 'required|integer',

                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

                //'registration_deadline'       => 'required|date_format:d-m-Y',
                //'registration_deadline_time'  => 'required|date_format:H:i',

                // Event properties
                //'level'    => 'required|in:beginner,intermediate,advanced',
                //'capacity' => 'required|integer|min:1',
                //'max_reservation' => 'required|integer',

                // Language
                //'language'   => 'required|array|min:1',
                //'language.*' => 'string|max:50',

                // Audience
                //'audience'      => 'required|array|min:1',
                //'audience.*'    => 'integer',

               // 'aud_country'   => 'required|array|min:1',
               // 'aud_country.*' => 'integer|exists:countries,id',

                // Admission
                //'admission_type' => 'required|in:free,paid',
                //'admission_currency' => 'required_if:admission_type,paid|string|max:5',
                //'admission_amount'   => 'required_if:admission_type,paid|numeric|min:0',

                // Learning & skills
                //'learning'   => 'required|array|min:1',
                //'learning.*' => 'string|max:255',

                //'skills'     => 'required|array|min:1',
                //'skills.*'   => 'string|max:255',

                // Requirements
                // 'requirements'   => 'nullable|array',
                // 'requirements.*' => 'string',

                // Session info
                // 'session'      => 'required|array|min:1',
                // 'session.*'    => 'string|max:20',

                // 'session_time'   => 'required|array|min:1',
                // 'session_time.*' => 'date_format:H:i',

                // Speakers
                // 'speakers.name'        => 'required|array|min:1',
                // 'speakers.name.*'      => 'required|string|max:255',

                // 'speakers.designation' => 'required|array|min:1',
                // 'speakers.designation.*' => 'required|string|max:255',

                // 'speakers.university'  => 'required|array|min:1',
                // 'speakers.university.*'=> 'required|string|max:255',

                // 'speakers.country_id'  => 'required|array|min:1',
                // 'speakers.country_id.*'=> 'required|integer|exists:countries,id',

                // // Certificates
                // 'certificate_completion'   => 'nullable|boolean',
                // 'certificate_participation'=> 'nullable|boolean',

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

                // 'venue_address.required_if' => 'Venue address is required for in-person events.',
                // 'venue_city.required_if'    => 'Venue city is required for in-person events.',

                // 'venue_country.required' => 'Venue country is required.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

                //'registration_deadline.before_or_equal' =>
                    //'Registration deadline must be on or before the event start date.',

                // 'level.required' => 'Please select an event level.',

                // 'capacity.required' => 'Event capacity is required.',
                // 'capacity.min'      => 'Event capacity must be at least 1.',

                // 'max_reservation.gte' =>
                //     'Maximum reservation must be greater than or equal to capacity.',

               // 'language.required' => 'Please select at least one language.',

                //'audience.required' => 'Please select at least one audience type.',

                //'aud_country.required' => 'Please select at least one audience country.',

                // 'admission_type.required' => 'Please select admission type.',
                // 'admission_currency.required_if' =>
                //     'Admission currency is required for paid events.',
                // 'admission_amount.required_if' =>
                //     'Admission amount is required for paid events.',

                // 'learning.required' => 'Please add at least one learning outcome.',
                //'skills.required'   => 'Please add at least one skill.',

                // 'session.required' => 'Please select at least one session year.',
                // 'session_time.required' => 'Please provide session time.',

                // 'speakers.name.required' => 'At least one speaker is required.',
                // 'speakers.name.*.required' => 'Speaker name is required.',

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

                // 'venue_session_link'=> 'nullable|string|',
                // 'venue_address'  => 'required_if:session_format,in_person|string|max:255',
                // 'venue_city'     => 'required_if:session_format,in_person|string|max:100',
                //'venue_post_code'=> 'nullable|string|max:20',
                // 'venue_country'  => 'required|integer',

                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

                // 'registration_deadline'       => 'required|date_format:d-m-Y',
                // 'registration_deadline_time'  => 'required|date_format:H:i',

                // Event properties
                // 'level'    => 'required|in:beginner,intermediate,advanced',
                // 'capacity' => 'required|integer|min:1',
                // 'max_reservation' => 'required|integer',

                // Language
                //'language'   => 'required|array|min:1',
                //'language.*' => 'string|max:50',

                // Audience
                //'audience'      => 'required|array|min:1',
                //'audience.*'    => 'integer',

               // 'aud_country'   => 'required|array|min:1',
               // 'aud_country.*' => 'integer|exists:countries,id',

                // Admission
                // 'admission_type' => 'required|in:free,paid',
                // 'admission_currency' => 'required_if:admission_type,paid|string|max:5',
                // 'admission_amount'   => 'required_if:admission_type,paid|numeric|min:0',

                // Learning & skills
                // 'learning'   => 'required|array|min:1',
                // 'learning.*' => 'string|max:255',

                // 'skills'     => 'required',
                // 'skills.*'   => 'string|max:255',

                // Requirements
                //'requirements'   => 'nullable|array',
               // 'requirements.*' => 'string',

                // Session info
                // 'session'      => 'required|array|min:1',
                // 'session.*'    => 'string|max:20',

                // 'session_time'   => 'required|array|min:1',
                // 'session_time.*' => 'date_format:H:i',

                // // Speakers
                // 'speakers.name'        => 'required|array|min:1',
                // 'speakers.name.*'      => 'required|string|max:255',

                // 'speakers.designation' => 'required|array|min:1',
                // 'speakers.designation.*' => 'required|string|max:255',

                // 'speakers.university'  => 'required|array|min:1',
                // 'speakers.university.*'=> 'required|string|max:255',

                // 'speakers.country_id'  => 'required|array|min:1',
                // 'speakers.country_id.*'=> 'required|integer|exists:countries,id',

                // Certificates
                // 'certificate_completion'   => 'nullable|boolean',
                // 'certificate_participation'=> 'nullable|boolean',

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

                // 'venue_address.required_if' => 'Venue address is required for in-person events.',
                // 'venue_city.required_if'    => 'Venue city is required for in-person events.',

                // 'venue_country.required' => 'Venue country is required.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

                // 'registration_deadline.before_or_equal' =>
                //     'Registration deadline must be on or before the event start date.',

                // 'level.required' => 'Please select an event level.',

                // 'capacity.required' => 'Event capacity is required.',
                // 'capacity.min'      => 'Event capacity must be at least 1.',

                // 'max_reservation.gte' =>
                //     'Maximum reservation must be greater than or equal to capacity.',

               //'language.required' => 'Please select at least one language.',

                //'audience.required' => 'Please select at least one audience type.',

                //'aud_country.required' => 'Please select at least one audience country.',

                // 'admission_type.required' => 'Please select admission type.',
                // 'admission_currency.required_if' =>
                //     'Admission currency is required for paid events.',
                // 'admission_amount.required_if' =>
                //     'Admission amount is required for paid events.',

                // 'learning.required' => 'Please add at least one learning outcome.',
                // 'skills.required'   => 'Please add at least one skill.',

                // 'session.required' => 'Please select at least one session year.',
                // 'session_time.required' => 'Please provide session time.',

                // 'speakers.name.required' => 'At least one speaker is required.',
                // 'speakers.name.*.required' => 'Speaker name is required.',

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

        }elseif($name=="delete_reg_member"){

            $membership = ResearchCafe::find($req->delete_id);

            if (!$membership) {
                return response()->json(['msg' => 'Data not found'], 404);
            }

            $membership->delete();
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

            $eventMembership = EventMembership::find($req->delete_id);

            $eventMembership->delete();
            return response(
                ['msg'=>'Member deleted successfully.']
            );
        }
    }
}
