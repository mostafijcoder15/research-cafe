<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use App\Models\HostManagement;
use App\Models\Event;
use App\Models\SeatReservationMembership;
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
            
        }elseif($name=="campus_community_details"){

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
