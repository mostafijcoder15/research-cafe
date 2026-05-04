<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Country;
use Auth;
use DB;
use Carbon\Carbon;
use \App\Helpers\PageSL;

class ResearchCafeController extends Controller
{
    public function __construct()
    {
       $this->middleware('cafe.auth');
    }

    public function researchCafeProfile(){  

        $cafeUser = Auth::guard('researchcafe')->user();
        $data['cafeUser'] = $cafeUser; 
        
        return view('research_cafe.cafe_profile',$data);
    }

    public function researchDashboard(){ 

        $cafeUser = Auth::guard('researchcafe')->user(); 

        $baseQuery = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])
        ->where('status', 1);    

        $latestEvent = (clone $baseQuery)
            ->where('create_type', 'event')
            ->where('featured_status', 1)
            ->orderBy('created_at', 'desc')
            ->first();

        $upcomingEvents = (clone $baseQuery)
            ->where('create_type', 'event')
            ->whereDate('start_date', '>=', Carbon::today())
            ->when($latestEvent, fn($q) => $q->where('id', '!=', $latestEvent->id))
            ->orderBy('start_date', 'asc')
            ->get();  

        $courseQuery = (clone $baseQuery)
            ->where('create_type', 'course') 
            ->orderBy('created_at', 'desc') 
            ->get();


        $workshopQuery = (clone $baseQuery)
            ->where('create_type', 'workshop')
            ->orderBy('created_at', 'desc')  
            ->get();


        $data = [
            'cafeUser' => $cafeUser,
            'latestEvent' => $latestEvent,
            'upcomingEvents' => $upcomingEvents,
            'courseContent' => $courseQuery,
            'workshopContent' => $workshopQuery,
        ];
        return view('research_cafe.dashboard', $data);
    }

    public function researchDashboardNew(){ 

        $cafeUser = Auth::guard('researchcafe')->user(); 

        $myMembershipPosition = ResearchCafe::where('status', 1)
            ->where('created_at', '<=', $cafeUser->created_at)
            ->count();

        $member_science = Carbon::parse($cafeUser->created_at)->format('F Y');

        $baseQuery = Event::with([
            'languages',
            'audiences', 
            'hostMember',
            'hostCompany', 
            'speakers',
        ])
        ->where('action_type', 'publish')
        ->where('status', 1);    

        $latestEvent = (clone $baseQuery)
            ->where('create_type', Event::TYPE_EVENT) 
            ->where('featured_status', 1)
            ->orderBy('start_date', 'desc')
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC") 
            ->first();

        $upcomingEvents = (clone $baseQuery)
            ->where('create_type', Event::TYPE_EVENT) 
            ->whereDate('start_date', '>', Carbon::today())
            ->when($latestEvent, fn($q) => $q->where('id', '!=', $latestEvent->id))
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC") 
            ->orderBy('start_date', 'desc')
            ->limit(3) 
            ->get();  

        $latestCourse = (clone $baseQuery)
            ->where('create_type', Event::TYPE_COURSE)  
            ->where('featured_status', 1)
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC") 
            ->orderBy('start_date', 'desc') 
            ->first();

        $upcomingCourse = (clone $baseQuery)
            ->where('create_type', Event::TYPE_COURSE) 
            ->whereDate('start_date', '>', Carbon::today())
            ->when($latestCourse, fn($q) => $q->where('id', '!=', $latestCourse->id))
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC") 
            ->orderBy('start_date', 'desc')
            ->limit(3) 
            ->get(); 

        $latestWorkshop = (clone $baseQuery)
            ->where('create_type', Event::TYPE_WORKSHOP)  
            ->where('featured_status', 1)
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC")  
            ->orderBy('start_date', 'desc')
            ->first();

        $upcomingWorkshop = (clone $baseQuery)
            ->where('create_type', Event::TYPE_WORKSHOP) 
            ->whereDate('start_date', '>', Carbon::today())
            ->when($latestWorkshop, fn($q) => $q->where('id', '!=', $latestWorkshop->id))
            //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') DESC")
            ->orderBy('start_date', 'desc')
            ->limit(3) 
            ->get(); 


        $data = [
            'cafeUser' => $cafeUser,
            'myMembershipPosition' => $myMembershipPosition,
            'member_science' => $member_science,
            'latestEvent'    => $latestEvent,
            'upcomingEvents' => $upcomingEvents,
            'latestCourse'   => $latestCourse,
            'upcomingCourse' => $upcomingCourse,
            'latestWorkshop' => $latestWorkshop,
            'upcomingWorkshop'=> $upcomingWorkshop,
        ];
        return view('research_cafe.dashboard_new', $data);
    }

    public function researchEventDetails(){ 
        return view('research_cafe.event_details');
    }

    public function researchAllEvent(){  

        $now = Carbon::now();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $baseQuery = Event::with([
                'languages',
                'audiences', 
                'hostMember',
                'hostCompany', 
                'speakers',
            ])
            ->where('create_type', Event::TYPE_EVENT)
            ->where('action_type', 'publish')
            ->where('status', 1)
            ->where('start_date', '>=', $now);
            //->whereRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') >= ?", [$now]); 

        $events = (clone $baseQuery)
                //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') ASC")
                ->orderBy('start_date', 'asc')
                ->paginate(10);

        $totalUpcoming = (clone $baseQuery)->count(); 

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())  
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]) 
            ->count();

        $page_sl = new PageSL($events);

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
        ];

        return view('research_cafe.all_event', $data);
    }

    public function researchAllCourse(){ 
        $now = Carbon::now();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $baseQuery = Event::with([
                'languages',
                'audiences', 
                'hostMember',
                'hostCompany', 
                'speakers',
            ])
            ->where('create_type', Event::TYPE_COURSE)
            ->where('action_type', 'publish')
            ->where('status', 1)
            ->where('start_date', '>=', $now);
            //->whereRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') >= ?", [$now]); 

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') ASC")
                ->paginate(10);

        $totalUpcoming = (clone $baseQuery)->count(); 

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())  
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]) 
            ->count();

        $page_sl = new PageSL($events);

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
        ];
        return view('research_cafe.all_course', $data);
    }

    public function researchAllWorkshop(){ 
        $now = Carbon::now();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $baseQuery = Event::with([
                'languages',
                'audiences', 
                'hostMember',
                'hostCompany', 
                'speakers',
            ])
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->where('action_type', 'publish')
            ->where('status', 1)
            ->where('start_date', '>=', $now);
            //->whereRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') >= ?", [$now]); 

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                //->orderByRaw("STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') ASC")
                ->paginate(10);

        $totalUpcoming = (clone $baseQuery)->count(); 

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())  
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]) 
            ->count();

        $page_sl = new PageSL($events);

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
        ];
        return view('research_cafe.all_workshop', $data);
    }

    public function researchEventDetailsNew($id){ 

        $cafeUser = Auth::guard('researchcafe')->user();

        $eventDetails = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->findOrFail($id);  

        $data =[
            'cafeUser'=> $cafeUser,
            'eventDetails' => $eventDetails, 
        ];
        return view('research_cafe.event_details_new',$data);
    }

    public function researchQuestionCategory(){ 
        return view('research_cafe.question_category');
    }

    public function researchQuestionList(){ 
        return view('research_cafe.question_list');
    }

    public function researchQuestionAnswer(){ 
        return view('research_cafe.question_answer');
    }

    public function researchMyEvent(){ 
        return view('research_cafe.my_event');
    }

    public function researchMyWorkshop(){ 
        return view('research_cafe.my_workshop');
    }

    public function researchMyCourse(){ 
        return view('research_cafe.my_course');
    }

    public function researchMyService(){ 
        return view('research_cafe.my_service');
    }

    public function researchManageEvent(){ 
        return view('research_cafe.manage_event');
    }

    public function researchManageWorkshop(){ 
        return view('research_cafe.manage_workshop');
    }

    public function researchManageCourse(){ 
        return view('research_cafe.manage_course');
    }

    public function researchManageService(){ 
        return view('research_cafe.manage_service');
    }  

    public function researchReserveSeat(){ 
        return view('research_cafe.reserve_a_seat'); 
    }

    public function researchReserveSeatNew($id){ 

        $cafeUser = Auth::guard('researchcafe')->user(); 

        $featuredEvent = Event::with([ 
            'hostMember',
            'hostCompany',  
        ])->findOrFail($id); 

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();

        $data =[
            'cafeUser'=> $cafeUser,
            'featuredEvent' => $featuredEvent,
            'countries' => $countries,
        ];
        return view('research_cafe.reserve_a_seat_new', $data); 
    }
  
    public function researchCreateWorkshop(){ 
        return view('research_cafe.create_workshop'); 
    }

    public function researchCreateCourse(){ 
        return view('research_cafe.create_course'); 
    }

    public function researchManageEventDetails(){ 
        return view('research_cafe.manage_event_details'); 
    }

    public function researchMyCommunity(){ 
        return view('research_cafe.my_community'); 
    }

    public function researchMyCommunityDetails(){ 
        return view('research_cafe.my_community_details'); 
    }

    public function researchMyBooking(){ 
        return view('research_cafe.my_booking'); 
    }

    public function header_resource_modal(){
        return view('research_cafe.header_resource_modal');
    }

    public function book_service_modal(){
        return view('research_cafe.book_service_modal');
    }

    public function consult_mentor_modal(){
        return view('research_cafe.consult_mentor_modal');
    }

    public function consult_peer_modal(){
        return view('research_cafe.consult_peer_modal');
    }

    public function cafeLogout(Request $request)
    {
        // Logout from both guards   
        Auth::guard('researchcafe')->logout(); 
        
        $request->session()->invalidate();
        $request->session()->regenerate();
        $request->session()->regenerateToken(); 
         
        return redirect('https://researchadmission.com/login');
    }

}
