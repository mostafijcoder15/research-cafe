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

            info($req->all());

            $validator=\Validator::make($req->all(), [

                // Basic info
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'description' => 'required|string',

                // Event format & venue
                'session_format' => 'required|in:in_person,online',

                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

            ], [

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',

                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth::guard('admin')->user();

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


            return response(
                    ['msg'=>'Saved successfully.']
                );
        }elseif($name=="update_content"){

            $validator=\Validator::make($req->all(), [

                // Basic info
                'title'       => 'required|string|max:255',
                'summary'     => 'required|string',
                'description' => 'required|string',

                // Event format & venue
                'session_format' => 'required|in:in_person,online',
                // Date & time
                'start_date' => 'required|date_format:d-m-Y',
                'start_time' => 'required|date_format:H:i',

                'end_date'   => 'required|date_format:d-m-Y|after_or_equal:start_date',
                'end_time'   => 'required|date_format:H:i',

            ], [

                'title.required' => 'Event title is required.',
                'title.max'      => 'Event title must not exceed 255 characters.',

                'summary.required' => 'Event summary is required.',
                'description.required' => 'Event description is required.',

                'session_format.required' => 'Please select a session format.',
                'session_format.in'       => 'Invalid session format selected.',

                'start_date.required' => 'Start date is required.',
                'start_date.date_format' => 'Start date must be in DD-MM-YYYY format.',

                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in HH:MM format.',

                'end_date.required' => 'End date is required.',
                'end_date.after_or_equal' => 'End date cannot be before start date.',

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

                'registration_deadline' => !empty($req->registration_deadline)
                        ? \Carbon\Carbon::createFromFormat('d-m-Y', $req->registration_deadline)->toDateString()
                        : null,

                'registration_deadline_time' => $req->registration_deadline_time,

                'level' => $req->level,
                'capacity' => $req->capacity,
                'max_reservation' => $req->max_reservation,

                'admission_type' => $req->admission_type,
                'admission_currency' => $req->admission_currency,
                'admission_amount' => $req->admission_amount,

                'certificate_completion' => $req->certificate_completion,
                'certificate_participation' => $req->certificate_participation,

                'host_type' => $req->host_type,
                'host_member_id'  => $req->host_member_id,
                'host_company_id' => $req->host_company_id,
                'featured_status' => $req->featured_status,
            ]);

            // Update Languages

            $languages = [];

            if (!empty($req->language)) {
                $languages = array_filter(array_map('trim', explode(',', $req->language)));
            }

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

            if ($req->filled('audience') && is_array($req->audience)) {
                foreach ($req->audience as $aud) {
                    EventAudience::create([
                        'event_id' => $editEvent->id,
                        'audience' => $aud,
                    ]);
                }
            }

            // Update Audience Countries
            EventAudienceCountry::where('event_id', $editEvent->id)->delete();

            if ($req->filled('aud_country') && is_array($req->aud_country)) {

                foreach ($req->aud_country as $country) {
                    EventAudienceCountry::create([
                        'event_id' => $editEvent->id,
                        'country_id' => $country,
                    ]);
                }
            }


            // Update Learning
            EventLearning::where('event_id', $editEvent->id)->delete();

            if ($req->filled('learning') && is_array($req->learning)) {
                foreach ($req->learning as $learn) {
                    EventLearning::create([
                        'event_id' => $editEvent->id,
                        'learning' => $learn,
                    ]);
                }
            }

            // Update Skills

            $skills = [];

            if (!empty($req->skills)) {
                $skills = array_filter(array_map('trim', explode(',', $req->skills)));
            }

            EventSkill::where('event_id', $editEvent->id)->delete();

            foreach ($skills as $skill) {
                EventSkill::create([
                    'event_id' => $editEvent->id,
                    'skill' => $skill,
                ]);
            }

            // Update Sessions
            EventSession::where('event_id', $editEvent->id)->delete();

            if (!empty($req->session) && is_array($req->session)) {
                foreach ($req->session as $key => $session) {
                    if (!$session) continue;

                    EventSession::create([
                        'event_id'     => $editEvent->id,
                        'session'      => trim($session),
                        'session_time' => $req->session_time[$key] ?? null,
                    ]);
                }
            }
            // Update requirements
            EventRequirement::where('event_id', $editEvent->id)->delete();

            if ($req->filled('requirements') && is_array($req->requirements)) {
                foreach ($req->requirements as $reqItem) {
                    EventRequirement::create([
                        'event_id' => $editEvent->id,
                        'requirement' => $reqItem,
                    ]);
                }
            }

            // Update requirements
            EventSpeaker::where('event_id', $editEvent->id)->delete();

            if (!empty($req->speakers) && !empty($req->speakers['name'])) {
                foreach ($req->speakers['name'] as $key => $name) {
                    if (!$name) continue;

                    EventSpeaker::create([
                        'event_id'    => $editEvent->id,
                        'name'        => trim($name),
                        'designation' => $req->speakers['designation'][$key] ?? null,
                        'university'  => $req->speakers['university'][$key] ?? null,
                        'country_id'  => $req->speakers['country_id'][$key] ?? null,
                    ]);
                }
            }

            return response(
                ['msg'=>'Updated successfully.']
            );


        }elseif($name=="delete_content"){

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
        }
    }
}
