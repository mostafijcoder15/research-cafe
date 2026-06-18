<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use App\Country;
use App\Models\ReferUser; 
use App\Models\ResearchCafe; 
use App\Models\Event; 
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

        }elseif($name=="host_management"){
            $data['host_user'] = ResearchCafe::find($req->id);
        }elseif($name=="community_evant_details"){

            $data['community_events'] = Event::find($req->id); 

        }else $name='default';


        return view("modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::user();*
        $carbon=new \Carbon\Carbon;

        if($name=='host_member_approved'){ 
            $host_user = ResearchCafe::find($req->id);
            $host_user->host_approved_at = now();
            $host_user->host_dashboard_access = 2; // 2 for approved, 3  for rejected
            $host_user->save();

            // Send approval email to the host user
            // Mail::send('emails.host_approval', ['user' => $host_user], function ($message) use ($host_user) {
            //     $message->to($host_user->email)
            //         ->subject('Your Host Application has been Approved');
            // });

            return response(['msg'=>'Host member approved successfully.']);
        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
