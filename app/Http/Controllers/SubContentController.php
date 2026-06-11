<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\ResearchCafe;
use App\Models\Event; 
use App\Country;
use Carbon\Carbon;
use Auth;
use DB;

class SubContentController extends Controller
{
    public function get(Request $req, $name){


		$carbon=new \Carbon\Carbon;

		$data=[
			'carbon'=>$carbon,
			'name'=>$name
		];

		if($name=="booking_list"){

             
            $userId = Auth::guard('researchcafe')->user()->id;

            $nextBooking = DB::table('seat_reservations as sr')
                ->join('events as e', 'e.id', '=', 'sr.event_id')
                ->where('sr.user_id', $userId)
                ->where('e.action_type', 'publish')
                ->where('e.start_date', '>', now())
                ->orderBy('e.start_date', 'asc')
                ->select('sr.id')
                ->first();

            $allBookingList = DB::table('seat_reservations as sr')
                ->join('events as e', 'e.id', '=', 'sr.event_id')
                ->where('sr.user_id', $userId)
                ->where('e.action_type', 'publish')
                ->when($nextBooking, function ($query) use ($nextBooking) {
                    $query->where('sr.id', '!=', $nextBooking->id);
                })->when($req->filled('search_value'), function ($q) use ($req) {
                    $q->where('e.title', 'like', '%' . $req->search_value . '%');
                })->when($req->filter_status === 'upcoming', function ($q) {
                    $q->where('e.start_date', '>', now());
                })->when($req->filter_status === 'past', function ($q) {
                    $q->where('e.start_date', '<', now())
                        ->where('e.end_date', '<', now());
                })->when($req->type === 'event', function ($q) {
                    $q->where('e.create_type', 'event');
                })->when($req->type === 'course', function ($q) {
                    $q->where('e.create_type', 'course'); 
                })->when($req->type === 'workshop', function ($q) {
                    $q->where('e.create_type', 'workshop');
                })->when($req->format === 'online', function ($q) {
                    $q->where('e.session_format', 'online');
                })->when($req->format === 'in_person', function ($q) {
                    $q->where('e.session_format', 'in_person');
                })->orderBy('e.start_date', 'desc')
                    ->select(
                        'sr.event_id',
                        'sr.paid_amount',
                        'sr.currency',
                        'sr.ref_no',
                        'e.id', 
                        'e.start_date', 
                        'e.end_date', 
                        'e.title',
                        'e.create_type',
                        'e.session_format',
                        'e.host_type',
                        'e.host_member_id',
                        'e.host_company_id',
                        'e.venue_session_link',
                        'e.venue_name',
                        'e.venue_address',
                        'e.venue_city',
                        'e.venue_country', 
                        'e.level', 
                        'e.admission_type',  
                    )->get();

            $data['allBookingList'] = $allBookingList; 
            
        }elseif($name=="manage_host_tab_list"){
            
            $hostUser = Auth::guard('researchcafe')->user();

            $hostEvents = Event::where('host_member_id', $hostUser->id)
                // ->whereIn('create_type', ['workshop', 'course'])
                // ->when($req->filled('search_value'), function ($q) use ($req) {
                //     $q->where('title', 'like', '%' . $req->search_value . '%');
                // }) 
                ->when($req->filter_status === 'event', function ($q) {
                    $q->where('create_type', 'event');
                })
                ->when($req->filter_status === 'course', function ($q) {
                    $q->where('create_type', 'course');
                })
                ->when($req->filter_status === 'workshop', function ($q) {
                    $q->where('create_type', 'workshop');
                }) 
                ->when($req->filter_status === 'archive', function ($q) {
                    $q->where('action_type', 'publish');
                }) 
                ->when($req->filter_status === 'draft', function ($q) {
                    $q->where('action_type', 'draft');
                }) 
                ->when($req->filter_status === 'paid', function ($q) {
                    $q->where('admission_type', 'paid');
                }) 
                ->orderByDesc('created_at')
                ->get();

            $data['hostEvents'] = $hostEvents;
        }

		else $name='default';
		 
		return view("research_cafe.sub_contents.{$name}", $data);

	}
}
