<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use App\Models\HostManagement;
use App\Models\Event;
use App\Models\SeatReservationMembership;
use App\Models\ResearchCafe;
use App\Models\Community;
use Hash;
use DB;
use Session;
use Auth;
use Mail;
Use Carbon\Carbon;


class ModalController extends Controller{

    public function get(Request $req, $name){
        //$user = Auth::user();
        $carbon=new \Carbon\Carbon;

        $data=[
            'name'=>$name,
            'carbon'=>$carbon
        ];

        if($name=="apply_student_proposal"){
           
        }elseif($name=="community_approval"){
            
        }elseif($name=="manage_user"){
            
        }elseif($name=="event_create"){
            
        }elseif($name=="cafe_booking_confirmation"){

            $data['bookingConfirmation'] =  Event::with([ 
                'hostMember.country',
                'hostCompany',  
            ])->findOrFail($req->id);

            $data['bookingRefNumber'] = SeatReservationMembership::where('event_id', $req->id)
                ->where('member_id', Auth::guard('researchcafe')->id())
                ->first();

        }elseif($name=="cafe_booking_entry_pass"){
            $data['user'] = Auth::guard('researchcafe')->user();
            $data['bookingEntryPass'] =  Event::with([ 
                'hostMember.country',
                'hostCompany',
                'venueCountry',
            ])->findOrFail($req->id);

            $data['bookingRefNumber'] = SeatReservationMembership::where('event_id', $req->id)
                ->where('member_id', Auth::guard('researchcafe')->id())
                ->first();

        }elseif($name=="manage_community_view"){

        }elseif($name=="community_post_liked"){
            $postId = (int) ($req->id ?: $req->post_id);
            $likes = collect();

            if ($postId > 0) {
                $likes = \App\Models\CommunityPostLike::with(['admin', 'member'])
                    ->where('community_post_id', $postId)
                    ->orderByDesc('created_at')
                    ->get();
            }

            $data['post_id'] = $postId;
            $data['likes'] = $likes;

        }elseif($name=="community_evant_details"){

            $data['community_events'] = Event::find($req->id);

        }elseif($name=="basic_guide"){

        }elseif($name=="session_details_guide"){

        }elseif($name=="audience_access_guide"){

        }elseif($name=="certificates_guide"){

        }elseif($name=="search_keywords_guide"){

        }elseif($name=="host_pereference"){
            $user = Auth::guard('researchcafe')->user();
            $data['hostUser'] = HostManagement::where('user_id', $user->id)->first();

        }elseif($name=="consultancy_terms"){
            
        }elseif($name=="suggest_a_campus"){
            $cafeUser = Auth::guard('researchcafe')->user();
            if ($cafeUser) {
                $cafeUser->load('presentLocation:id,name');
            }
            $data['cafeUser'] = $cafeUser;

        }elseif($name=="campus_community_details"){

            $cafeUser = Auth::guard('researchcafe')->user();
            $userLevel = (int) ($cafeUser->current_level ?? 0);
            $userUniversity = trim((string) ($cafeUser->university ?? ''));

            $community = Community::query()
                ->with(['country:id,name,iso_3166_2'])
                ->where('id', (int) $req->input('community_id'))
                ->where('status', 'published')
                ->where('community_type', 'campus')
                ->when($userUniversity !== '', function ($q) use ($userUniversity) {
                    $q->whereRaw('LOWER(TRIM(institute)) = ?', [strtolower($userUniversity)]);
                }, function ($q) {
                    $q->whereRaw('1 = 0');
                })
                ->where(function ($q) use ($userLevel) {
                    $q->where('visibility', 'public')
                        ->orWhere(function ($unlistedQ) use ($userLevel) {
                            $unlistedQ->where('visibility', 'unlisted');

                            if ($userLevel >= 1) {
                                $unlistedQ->whereHas('audiences', function ($audienceQ) use ($userLevel) {
                                    $audienceQ->where('audience', $userLevel);
                                });
                            } else {
                                $unlistedQ->whereRaw('1 = 0');
                            }
                        });
                })
                ->firstOrFail();

            $data['community'] = $community;

        }elseif($name=="my_community_event_details"){

        }elseif($name=="session_member_messages"){

            $host = Auth::guard('researchcafe')->user();
            $event = Event::where('id', $req->event_id)
                ->where('host_member_id', $host->id)
                ->firstOrFail();
            $booking = SeatReservationMembership::where('event_id', $event->id)
                ->where('member_id', $req->member_id)
                ->firstOrFail();
            $participant = ResearchCafe::findOrFail($req->member_id);

            $end = event_session_end($event);
            $lockAt = $end ? $end->copy()->utc()->addDays(10) : null;
            $locked = $lockAt !== null && Carbon::now('UTC')->greaterThanOrEqualTo($lockAt);

            $data['event'] = $event;
            $data['participant'] = $participant;
            $data['conversationLocked'] = $locked;
            $data['threadUrl'] = route('cafe.consultant-conversation.host-show', [$event->id, $participant->id]);
            $data['sendUrl'] = route('cafe.consultant-conversation.host-send', [$event->id, $participant->id]);

        }else $name='default';

        return view("modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::user();
        $carbon=new \Carbon\Carbon;

        if($name=='apply_student_proposal'){ 

        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
