<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use App\Country;
use App\Models\ReferUser; 
use App\Models\ResearchCafe; 
use App\Models\Event; 
use App\Models\HostManagement; 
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
