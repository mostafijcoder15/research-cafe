<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Country;
use App\Models\ReferUser;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Models\HostManagement;
use App\Models\PayoutInvoice;
use App\Models\SeatReservationMembership;
use App\Models\CampusSuggestion;
use App\Models\CommunityPost;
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

        if($name=="community_approval"){

        }elseif($name=="manage_user"){

        }elseif($name=="event_create"){

        }elseif($name=="cafe_booking_confirmation"){

        }elseif($name=="cafe_booking_entry_pass"){

        }elseif($name=="manage_community_view"){

        }elseif($name=="payout_approval_details"){

            $event = Event::with(['hostMember.host_member'])
                ->withCount('event_reg_members')
                ->withSum('event_reg_members', 'host_fee')
                ->withSum('event_reg_members', 'total_amount')
                ->where('status', 1)
                ->where('action_type', Event::ACTION_PUBLISH)
                ->whereIn('create_type', ['event', 'course', 'workshop'])
                ->where('admission_type', Event::ADMISSION_PAID)
                ->whereNotNull('host_member_id')
                ->findOrFail($req->id);

            $attendedCount = SeatReservationMembership::where('event_id', $event->id)
                ->where('attendance_status', 'attended')
                ->count();

            $hostManagement = HostManagement::where('user_id', $event->host_member_id)->first();
            $gross = (float) ($event->event_reg_members_sum_total_amount ?? 0);
            $hostCredit = (float) ($event->event_reg_members_sum_host_fee ?? 0);
            $hostSharePercent = ($hostManagement && $hostManagement->host_share !== null && $hostManagement->host_share !== '')
                ? (float) $hostManagement->host_share
                : 0.0;
            $researchSharePercent = ($hostManagement && $hostManagement->research_share !== null && $hostManagement->research_share !== '')
                ? (float) $hostManagement->research_share
                : 0.0;

            $payoutInvoice = PayoutInvoice::where('event_id', $event->id)->first();

            $approvalStatus = $event->payout_invoice_status ?: Event::PAYOUT_STATUS_PENDING;
            if (! in_array($approvalStatus, Event::payoutStatuses(), true)) {
                $approvalStatus = Event::PAYOUT_STATUS_PENDING;
            }

            $data['event'] = $event;
            $data['host'] = $event->hostMember;
            $data['hostManagement'] = $hostManagement;
            $data['attendedCount'] = $attendedCount;
            $data['approvalStatus'] = $approvalStatus;
            $data['payoutInvoice'] = $payoutInvoice;
            $data['earnings'] = [
                'currency' => $event->admission_currency ?: '£',
                'gross' => $gross,
                'platform_fee' => $hostCredit,
                'wallet_credit' => $gross - $hostCredit,
                'host_share' => $hostSharePercent,
                'commission_percent' => $researchSharePercent,
                'host_share_percent' => $hostSharePercent,
            ];

        }elseif($name=="host_management"){
            $data['host_user'] = HostManagement::with('user')->find($req->id);

        }elseif($name=="campus_suggestion_review"){
            $data['campusSuggestion'] = CampusSuggestion::with(['member.presentLocation'])->findOrFail($req->id);
            $data['openRejectionPanel'] = $req->input('focus') === 'rejection';

        }elseif($name=="host_profile_edit"){
            $data['hostUser'] = HostManagement::with('user')->find($req->id);
        }elseif($name=="edit_meeting_link"){
            $data['event'] = Event::findOrFail($req->id);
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

        }elseif($name=="member_workshop_bookings"){
            $memberId = (int) $req->id;

            $data['bookings'] = SeatReservationMembership::query()
                ->select('seat_reservation_memberships.*')
                ->join('events as e', 'e.id', '=', 'seat_reservation_memberships.event_id')
                ->where('seat_reservation_memberships.member_id', $memberId)
                ->where('e.create_type', Event::TYPE_WORKSHOP)
                ->whereIn('e.action_type', [Event::ACTION_PUBLISH, Event::ACTION_UPDATED])
                ->with('event')
                ->orderByDesc('e.start_date')
                ->orderByDesc('seat_reservation_memberships.id')
                ->get();

        }elseif($name=="admin_session_member_messages"){
            $event = Event::where('id', $req->event_id)->firstOrFail();
            $participant = ResearchCafe::findOrFail($req->member_id);
            $booking = SeatReservationMembership::where('event_id', $event->id)
                ->where('member_id', $participant->id)
                ->firstOrFail();

            $end = event_session_end($event);
            $lockAt = $end ? $end->copy()->utc()->addDays(10) : null;
            $locked = $lockAt !== null && Carbon::now('UTC')->greaterThanOrEqualTo($lockAt);

            $data['event'] = $event;
            $data['participant'] = $participant;
            $data['conversationLocked'] = $locked;
            $data['threadUrl'] = route('admin.consultant-conversation.show', [$event->id, $participant->id]);
            $data['sendUrl'] = route('admin.consultant-conversation.send', [$event->id, $participant->id]);
        }else $name='default';


        return view("modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::user();*
        $carbon=new \Carbon\Carbon;

        if($name=='host_member_approved2'){

        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
