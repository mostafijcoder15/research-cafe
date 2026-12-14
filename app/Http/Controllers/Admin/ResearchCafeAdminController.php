<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\ResearchCafe;
use App\Country;
use App\Models\Event;
use App\Models\EventAudience;
use App\Models\EventAudienceCountry;
use App\Models\EventHost;
use App\Models\EventLanguage;
use App\Models\EventLearning;
use App\Models\EventRequirement;
use App\Models\EventSession;
use App\Models\EventSkill;
use App\Models\EventSpeaker;
use App\Models\SeatReservationMembership;
use App\Models\Company;
use App\Models\Community;
use App\Models\CommunityAudience;
use App\Models\CommunityPost;
use App\Models\HostManagement;
use App\Models\CampusSuggestion;
use App\Models\PayoutInvoice;
use App\Models\CafeWallet;
use Auth;
use DB;
use Carbon\Carbon;
use \App\Helpers\PageSL;

class ResearchCafeAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin.auth');
    }

    public function researchCafeDashboardAdmin(){

        $adminUser = Auth::guard('admin')->user();


        $totalMembers = ResearchCafe::where('status', 1)->count();

        // Host Memberes
        $totalConsultants = HostManagement::count();

        $totalConsultantsThisMonth = HostManagement::whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->count();

        $totalMembersThisMonth = ResearchCafe::where('status', 1)
            ->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])->count();



        $totalEvents = Event::where('create_type', Event::TYPE_EVENT)->count();
        $totalCourses = Event::where('create_type', Event::TYPE_COURSE)->count();
        $totalWorkshops = Event::where('create_type', Event::TYPE_WORKSHOP)->count();
        $totalCommunities = Community::count();
        $totalCommunityCountries = Community::where('community_type','country')->where('status','published')->count();
        $totalEventsThisMonth = Event::where('create_type', '!=','community_event')
            ->whereBetween('start_date', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])->count();


        $upcomingSessions = Event::withCount('event_reg_members')
            ->where('create_type', '!=','community_event')
            ->where('action_type', 'publish')
            ->whereBetween('start_date', [
                now()->startOfDay(),
                now()->addDays(14)->endOfDay(),
            ])
            ->orderBy('start_date', 'asc')
            ->get();

        $approvalWaitingSessions = Event::where('host_status', 1)
            ->whereIn('action_type', ['pending', 'updated'])
            ->orderBy('start_date', 'asc')
            ->get();

        $upcomingEvents = Event::withCount('event_reg_members')
            ->where('create_type', '!=', 'community_event')
            ->whereIn('action_type', Event::liveActionTypes())
            ->whereBetween('start_date', [
                now()->startOfDay(),
                now()->addDays(30)->endOfDay(),
            ])
            ->orderBy('start_date', 'asc')
            ->get();

        $communities = Community::withCount('events')
            ->with([
                'advisor:id,first_name,last_name',
                'secretary:id,first_name,last_name',
                'ambassador:id,first_name,last_name',
                'country:id,name,iso_3166_2',
            ])->orderByDesc('created_at')
            ->get();



        $recentMembers = ResearchCafe::where('status', 1)
            //->where('member_type', 0)
            ->latest('created_at')
            ->limit(10)
            ->get();

        $levelCounts = ResearchCafe::where('status', 1)
            //->where('member_type', 0)
            ->whereNotNull('current_level')
            ->groupBy('current_level')
            ->selectRaw('current_level, COUNT(*) as total')
            ->pluck('total', 'current_level')
            ->mapWithKeys(fn ($total, $level) => [(int) $level => (int) $total])
            ->toArray();



        $topCountries = ResearchCafe::where('status', 1)
            //->where('member_type', 0)
            ->whereNotNull('present_location')
            ->with('presentLocation:id,name,iso_3166_2') // adjust relation name
            ->groupBy('present_location')
            ->selectRaw('present_location, COUNT(*) as total')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $memberQuery = ResearchCafe::where('status', 1);

        $memberStats = [
            'total' => (clone $memberQuery)->count(),
            'thisMonth'=> (clone $memberQuery)->whereBetween('created_at', [
                            now()->startOfMonth(), now()->endOfMonth(),
                        ])->count(),
            'thisWeek' => (clone $memberQuery)->whereBetween('created_at', [
                            now()->startOfWeek(), now()->endOfWeek(),
                        ])->count(),
            'today' => (clone $memberQuery)->whereDate('created_at', today())->count(),
        ];

        // $consultantQuery = ResearchCafe::where('status', 1)
        // ->where('member_type', 1)
        // ->where('host_dashboard_access', 1);

        $consultantQuery = HostManagement::query();

        $consultantStats = [
            'total'      => (clone $consultantQuery)->count(),
            'last30Days' => (clone $consultantQuery)->where('created_at', '>=', now()->subDays(30))->count(),
        ];


         return view('research_cafe.cafe_admin.admin_dashboard', compact(
            'adminUser',
            'totalMembers',
            'totalMembersThisMonth',
            'totalEvents',
            'totalCourses',
            'totalWorkshops',
            'totalCommunities',
            'totalCommunityCountries',
            'totalEventsThisMonth',
            'upcomingSessions',
            'totalConsultants',
            'totalConsultantsThisMonth',
            'approvalWaitingSessions',
            'communities',
            'recentMembers',
            'topCountries',
            'memberStats',
            'upcomingEvents',
            'levelCounts',
            'consultantStats',
        ));
    }

    public function researchCafeDashboardAdminNew(){

        return view('research_cafe.cafe_admin.admin_dashboard_new');
    }

    public function researchRegisteredMemberListAdmin(Request $request){

        $adminUser = Auth::guard('admin')->user();

        $members = ResearchCafe::where('status',1)
            ->select('institute_country', 'current_level')
            ->get();

        $totalMembers = $members->count();
        $totalCountries = $members->pluck('institute_country')
                          ->filter(fn($c) => !is_null($c) && $c !== '')
                          ->unique()
                          ->count();
        $totalUserTypes = $members->pluck('current_level')->unique()->count();

        $data = [
            'adminUser' => $adminUser,
            'totalMembers' => $totalMembers,
            'totalCountries' => $totalCountries,
            'totalUserTypes' => $totalUserTypes,
        ];
        return view('research_cafe.cafe_admin.registered_member_list', $data);
    }

    public function deleteRegMember(Request $request)
    {
        $adminUser = Auth::guard('admin')->user();
        ResearchCafe::findOrFail($request->delete_id)->delete();

        return redirect()->route('admin.cafe-registered-member-list')
            ->with('success', 'Member deleted successfully');
    }


    public function researchMemberProfileAdmin($id){
        $data['adminUser'] = Auth::guard('admin')->user();
        $data['registeredMember'] = ResearchCafe::with(['host_member', 'presentLocation'])->find($id);
        $data['cafeWallet'] = CafeWallet::with(['transactions' => function ($query) {
            $query->latest()->limit(100);
        }])->where('member_id', $id)->first();
        $data['cafeWalletSummary'] = $data['cafeWallet']
            ? $data['cafeWallet']->transactions()->where('status', 'completed')->selectRaw(
                "COALESCE(SUM(CASE WHEN type IN ('activation_credit', 'credit') THEN amount ELSE 0 END), 0) as total_credited,
                 COALESCE(SUM(CASE WHEN type IN ('debit', 'hold_capture') THEN amount ELSE 0 END), 0) as total_spent,
                 COALESCE(SUM(CASE WHEN type = 'refund' THEN amount ELSE 0 END), 0) as total_refunded,
                 COUNT(*) as transaction_count,
                 COALESCE(SUM(CASE WHEN type IN ('activation_credit', 'credit') THEN 1 ELSE 0 END), 0) as credit_count,
                 COALESCE(SUM(CASE WHEN type = 'debit' THEN 1 ELSE 0 END), 0) as debit_count,
                 COALESCE(SUM(CASE WHEN type = 'refund' THEN 1 ELSE 0 END), 0) as refund_count,
                 COALESCE(SUM(CASE WHEN type IN ('hold', 'hold_release', 'hold_capture') THEN 1 ELSE 0 END), 0) as hold_count"
            )->first()
            : (object) ['total_credited' => 0, 'total_spent' => 0, 'total_refunded' => 0, 'transaction_count' => 0, 'credit_count' => 0, 'debit_count' => 0, 'refund_count' => 0, 'hold_count' => 0];

        $bookingStats = DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->where('sr.member_id', $id)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN e.create_type = 'event' THEN 1 ELSE 0 END), 0) as event_bookings,
                COALESCE(SUM(CASE WHEN e.create_type = 'workshop' THEN 1 ELSE 0 END), 0) as workshop_bookings,
                COALESCE(SUM(CASE WHEN e.create_type = 'course' THEN 1 ELSE 0 END), 0) as course_bookings
            ")
            ->first();

        $data['totalEventBooking'] = (int) ($bookingStats->event_bookings ?? 0);
        $data['totalWorkshopBooking'] = (int) ($bookingStats->workshop_bookings ?? 0);
        $data['totalCourseBooking'] = (int) ($bookingStats->course_bookings ?? 0);

        return view('research_cafe.cafe_admin.member_profile', $data);
    }


    public function manageEvent(){

        $adminUser = Auth::guard('admin')->user();

        $startOfWeek = Carbon::now()->startOfWeek(); // Monday
        $endOfWeek   = Carbon::now()->endOfWeek();   // Sunday
        $nowUtc      = Carbon::now('UTC');

        // ---------------------------
        // Main Event Counts
        // ---------------------------
        $counts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('create_type', Event::TYPE_EVENT)
            ->selectRaw("
                COUNT(*) as allEventCount,
                SUM(CASE WHEN action_type = 'publish' THEN 1 ELSE 0 END) as activeEventCount,
                SUM(CASE WHEN action_type = 'draft' THEN 1 ELSE 0 END) as draftEventCount,
                SUM(CASE WHEN admission_type = 'paid' THEN 1 ELSE 0 END) as paidEventCount,
                SUM(CASE WHEN admission_type = 'free' THEN 1 ELSE 0 END) as freeEventCount,
                SUM(CASE WHEN session_format = 'in_person' THEN 1 ELSE 0 END) as inPersonEventCount,
                SUM(CASE WHEN session_format = 'online' THEN 1 ELSE 0 END) as onlineEventCount,
                SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as thisWeekEventCount
            ", [$startOfWeek, $endOfWeek])
            ->first();

        // ---------------------------
        // Registered Members
        // ---------------------------
        $registeredMemberCount = SeatReservationMembership::count();

        $todayRegisteredMemberCount = SeatReservationMembership::whereBetween('created_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay()
            ])
            ->count();

        // ---------------------------
        // Live Events + Members
        // ---------------------------
        $events = Event::where('status', 1)
            //->where('created_by', $adminUser->id)
            ->where('create_type', Event::TYPE_EVENT)
            ->get(['id','start_date','end_date','time_zone','action_type']);

        // Published events whose session end has not passed.
        $activeEventCount = $events->filter(function ($event) use ($nowUtc) {
            return $event->action_type === Event::ACTION_PUBLISH
                && ! event_session_has_ended($event, $nowUtc);
        })->count();

        // Filter live events
        $liveEventIds = $events->filter(function ($event) use ($nowUtc) {
            $tz = $event->time_zone ?? 'UTC';

            $start = Carbon::parse($event->start_date, $tz)->utc();
            $end   = Carbon::parse($event->end_date, $tz)->utc();

            return $nowUtc->between($start, $end);
        })->pluck('id');

        $liveEventCount = $liveEventIds->count();
        $liveEventMemberCount = SeatReservationMembership::whereIn('event_id', $liveEventIds)->count();

        // ---------------------------
        // Prepare Data for View
        // ---------------------------
        $data = [
            'allEventCount'            => $counts->allEventCount,
            'thisWeekEventCount'       => $counts->thisWeekEventCount,
            'activeEventCount'         => $activeEventCount,
            'draftEventCount'          => $counts->draftEventCount,
            'paidEventCount'           => $counts->paidEventCount,
            'freeEventCount'           => $counts->freeEventCount,
            'inPersonEventCount'       => $counts->inPersonEventCount,
            'onlineEventCount'         => $counts->onlineEventCount,
            'registeredMemberCount'    => $registeredMemberCount,
            'todayRegisteredMemberCount'=> $todayRegisteredMemberCount,
            'liveEventCount'           => $liveEventCount,
            'liveEventMemberCount'     => $liveEventMemberCount,
            'adminUser'                => $adminUser,
        ];

        return view('research_cafe.cafe_admin.event.manage_event_new', $data);
    }


    public function createEvent(){

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];
        return view('research_cafe.cafe_admin.event.create_event_new', $data);
    }


    public function editEvent($id){

        $editEvent = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'tags',
            'hostMember',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->findOrFail($id);

        $languageList = $editEvent->languages->pluck('language')->implode(',') ?? '';
        $tags = $editEvent->tags->pluck('tag')->implode(',') ?? '';
        $selectedAudiences = $editEvent->audiences->pluck('audience')->toArray();
        //$selectedCountries = $editEvent->audienceCountries->pluck('country_id')->toArray();

        $learningList = $editEvent->learnings
            ->pluck('learning', 'id')
            ->toArray();

        $requirementList = $editEvent->requirements
            ->pluck('requirement', 'id')
            ->toArray();

        $sessionsBreakdownList = $editEvent->sessions
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'session' => $item->session,
                    'start_time' => $item->start_time,
                    'end_time'   => $item->end_time,
                    'description' => $item->description,
                ];
            });

        $sessionsSpeakerList = $editEvent->speakers
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'designation' => $item->designation,
                    'university' => $item->university,
                    'bio' => $item->bio,
                    'social_link' => $item->social_link,
                    'photo' => $item->photo ? tmp_aws_media($item->photo) : null,
                ];
            });

        $skillList = $editEvent->skills->pluck('skill')->implode(',') ?? '';

        $countries = Country::where('status',1)
            ->orderBy('name','ASC')
            ->get();


        $data = [
            'editEvent' => $editEvent,
            'languageList' => $languageList,
            'countries' => $countries,
            'selectedAudiences' => $selectedAudiences,
            'learningList' => $learningList,
            'requirementList' => $requirementList,
            'sessionsBreakdownList' => $sessionsBreakdownList,
            'sessionsSpeakerList' => $sessionsSpeakerList,
            'skillList'    => $skillList,
            'tags'    => $tags,
        ];

        return view('research_cafe.cafe_admin.event.edit_event_new', $data);
    }

    public function manageEventDetails($id){
        $adminUser = Auth::guard('admin')->user();

        $eventDetails = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember',
            'hostMember.instituteCountry',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->withCount('event_reg_members')->findOrFail($id);

        $data =[
            'adminUser'=> $adminUser,
            'eventDetails' => $eventDetails,
        ];

        return view('research_cafe.cafe_admin.event.manage_event_details_new', $data);
    }

    // Typeahead Search Member
    public function searchMember(Request $request){

        $search = trim($request->search_terms);

        return ResearchCafe::where('status', 1)
            ->where(function ($query) use ($search) {

                // First name
                $query->where('first_name', 'LIKE', "%{$search}%")

                    // Last name
                    ->orWhere('last_name', 'LIKE', "%{$search}%")

                    // Full name (first + last)
                    ->orWhereRaw(
                        "CONCAT(first_name, ' ', last_name) LIKE ?",
                        ["%{$search}%"]
                    );
            })
            ->select('id', 'first_name', 'last_name', 'email', 'membership_number')
            ->get();
    }

    // Typeahead Search Company
    public function searchCompany(Request $request)
    {
        $search = trim($request->search_terms);

        return Company::where('status', 1)
            ->where('name', 'LIKE', "%{$search}%")
            ->select('id','name','email')
            ->get();
    }

    // Typeahead Search Company
    public function searchByMemberNo(Request $request)
    {
        $search = trim($request->search_terms);

        return ResearchCafe::where('status', 1)
            ->where(function ($query) use ($search) {
                // Membership Number
                $query->where('membership_number', 'LIKE', "%{$search}%");
            })
            ->select('id', 'first_name', 'last_name', 'membership_number')
            ->get();
    }


    public function moderatorPlatform()
    {
        $adminUser = Auth::guard('admin')->user();

        $now = Carbon::now('UTC');
        $today       = $now->toDateString();

        $startOfWeek = $now->copy()->startOfWeek(); // Monday
        $endOfWeek   = $now->copy()->endOfWeek();   // Sunday

        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth   = $now->copy()->endOfMonth();


        $counts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->selectRaw("
                COUNT(*) as totalEvents,
                SUM(CASE WHEN action_type = 'draft' THEN 1 ELSE 0 END) as totalDraft,
                SUM(CASE
                    WHEN action_type = 'publish'
                        AND end_date >= ?
                    THEN 1 ELSE 0
                END) as totalPublish,
                SUM(CASE WHEN start_date BETWEEN ? AND ? THEN 1 ELSE 0 END) as thisWeekEventCount
            ", [$now, $startOfWeek, $endOfWeek])
            ->first();

        $eventCounts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->where('create_type', Event::TYPE_EVENT)
            ->where('end_date', '>=', $now) // exclude expired
            ->selectRaw("
                COUNT(*) as activeEventCount,

                SUM(CASE
                    WHEN start_date BETWEEN ? AND ?
                    THEN 1 ELSE 0
                END) as thisMonthEventCount,

                SUM(CASE
                    WHEN start_date BETWEEN ? AND ?
                        AND start_date >= ?
                    THEN 1 ELSE 0
                END) as thisWeekUpcomingEventCount,

                SUM(CASE
                    WHEN DATE(start_date) = ?
                    THEN 1 ELSE 0
                END) as todayUpcomingEventCount
            ", [
                $startOfMonth,
                $endOfMonth,

                $startOfWeek,
                $endOfWeek,
                $now,

                $today
            ])
            ->first();

        $workshopCounts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->where('end_date', '>=', $now) // exclude expired
            ->selectRaw("
                COUNT(*) as activeWorkshopCount,

                SUM(CASE
                    WHEN start_date BETWEEN ? AND ?
                    THEN 1 ELSE 0
                END) as thisMonthWorkshopCount
            ", [
                $startOfMonth,
                $endOfMonth
            ])
            ->first();

        $courseCounts = Event::query()
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->where('create_type', Event::TYPE_COURSE)
            ->where('end_date', '>=', $now) // exclude expired
            ->selectRaw("
                COUNT(*) as activeCourseCount,

                SUM(CASE
                    WHEN start_date BETWEEN ? AND ?
                    THEN 1 ELSE 0
                END) as thisMonthCourseCount
            ", [
                $startOfMonth,
                $endOfMonth
            ])
            ->first();

        $latestEvents = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('action_type', 'publish')
            //->orderByRaw("STR_TO_DATE(registration_deadline), '%Y-%m-%d %H:%i:%s') DESC")
            ->orderBy('registration_deadline', 'asc')
            ->limit(4)
            ->get();


        $totalRegistrations = SeatReservationMembership::count();
        $todayRegistrations = SeatReservationMembership::whereDate('created_at', Carbon::today())
            ->count();

        $baseQuery = Event::withCount('event_reg_members')
            ->with([
                'hostMember:id,first_name,last_name',
                'hostCompany:id,name',
            ])
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            //->where('action_type', 'publish')
            ->where('end_date', '>=', now()) // hide expired (past end_date)
            ->orderBy('start_date', 'asc');

        return view('research_cafe.cafe_admin.moderator_new', [
            'upcomingEvents'   => (clone $baseQuery)->where('create_type', Event::TYPE_EVENT)->limit(5)->get(),
            'upcomingWorkshop' => (clone $baseQuery)->where('create_type', Event::TYPE_WORKSHOP)->limit(5)->get(),
            'upcomingCourse'   => (clone $baseQuery)->where('create_type', Event::TYPE_COURSE)->limit(5)->get(),
            'totalEvents'      => $counts->totalEvents,   //  publish + draft
            'totalPublish'     => $counts->totalPublish,
            'totalDraft'       => $counts->totalDraft,
            'thisWeekEventCount'=> $counts->thisWeekEventCount,
            'totalRegistrations'=> $totalRegistrations,
            'todayRegistrations'=> $todayRegistrations,
            'activeEventCount' => $eventCounts->activeEventCount,
            'thisMonthEventCount' => $eventCounts->thisMonthEventCount,
            'thisWeekUpcomingEventCount' => $eventCounts->thisWeekUpcomingEventCount,
            'todayUpcomingEventCount' => $eventCounts->todayUpcomingEventCount,
            'activeWorkshopCount' => $workshopCounts->activeWorkshopCount,
            'thisMonthWorkshopCount' => $workshopCounts->thisMonthWorkshopCount,
            'activeCourseCount'    => $courseCounts->activeCourseCount,
            'thisMonthCourseCount' => $courseCounts->thisMonthCourseCount,
            'latestEvents'         => $latestEvents,
            'adminUser'            => $adminUser,
        ]);

    }

    public function researchEventDetailsAdmin(){
        return view('research_cafe.cafe_admin.event.event_details');
    }

    public function researchAllEventAdmin(){

        $adminUser = Auth::guard('admin')->user();

        $allEvents = Event::with([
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
        ->where('status', 1)
        ->where('create_type', '=', 'event') // Enent
        ->orderBy('created_at', 'desc')
        ->paginate(50);

        $data =[
            'allEvents' => $allEvents,
            'adminUser'=> $adminUser,
        ];

        return view('research_cafe.cafe_admin.all_event', $data);
    }

    public function researchAllCourseAdmin(){

        $adminUser = Auth::guard('admin')->user();

        $allCourse = Event::with([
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
        ->where('status', 1)
        ->where('create_type', '=', 'course')
        ->orderBy('created_at', 'desc')
        ->paginate(50);

        $data =[
            'allCourse' => $allCourse,
            'adminUser'=> $adminUser,
        ];

        return view('research_cafe.cafe_admin.all_course', $data);
    }

    public function researchAllWorkshopAdmin(){

        $adminUser = Auth::guard('admin')->user();

        $allWorkshop = Event::with([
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
        ->where('status', 1)
        ->where('create_type', Event::TYPE_WORKSHOP)
        ->orderBy('created_at', 'desc')
        ->paginate(50);

        $data =[
            'allWorkshop' => $allWorkshop,
            'adminUser'=> $adminUser,
        ];

        return view('research_cafe.cafe_admin.all_workshop', $data);
    }

    public function researchEventDetailsNewAdmin($id){
        $adminUser = Auth::guard('admin')->user();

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
            'adminUser'=> $adminUser,
            'eventDetails' => $eventDetails,
        ];
        return view('research_cafe.cafe_admin.event.event_details_new',$data);
    }

    public function researchQuestionCategoryAdmin(){
        return view('research_cafe.cafe_admin.question_category');
    }

    public function researchQuestionListAdmin(){
        return view('research_cafe.cafe_admin.question_list');
    }

    public function researchQuestionAnswerAdmin(){
        return view('research_cafe.cafe_admin.question_answer');
    }

    public function researchMyEventAdmin(){
        return view('research_cafe.cafe_admin.my_event');
    }

    public function researchMyWorkshopAdmin(){
        return view('research_cafe.cafe_admin.my_workshop');
    }

    public function researchMyCourseAdmin(){
        return view('research_cafe.cafe_admin.my_course');
    }

    public function researchMyServiceAdmin(){
        return view('research_cafe.cafe_admin.my_service');
    }

    // public function researchManageEventAdmin(){

    //     $adminUser = Auth::guard('admin')->user();
    //     $events = Event::where('status', 1)
    //         ->where('create_type',  '=', 'event') // Event
    //         ->orderBy('created_at','DESC')
    //         ->paginate(20);

    //     $page_sl = new PageSL($events);

    //     $data = [
    //         'events'  => $events,
    //         'page_sl' => $page_sl,
    //         'adminUser' => $adminUser,
    //     ];

    //     return view('research_cafe.cafe_admin.event.manage_event', $data);
    // }


    public function createWorkshop(){
        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];
        return view('research_cafe.cafe_admin.workshop.create_workshop_new', $data);
    }

    public function editWorkshop($id){

        $editEvent = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'tags',
            'hostMember',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->findOrFail($id);

        $languageList = $editEvent->languages->pluck('language')->implode(',') ?? '';
        $tags = $editEvent->tags->pluck('tag')->implode(',') ?? '';
        $selectedAudiences = $editEvent->audiences->pluck('audience')->toArray();


        $learningList = $editEvent->learnings
            ->pluck('learning', 'id')
            ->toArray();

        $requirementList = $editEvent->requirements
            ->pluck('requirement', 'id')
            ->toArray();

        $sessionsBreakdownList = $editEvent->sessions
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'session' => $item->session,
                    'start_time' => $item->start_time,
                    'end_time'   => $item->end_time,
                    'description' => $item->description,
                ];
            });

        $sessionsSpeakerList = $editEvent->speakers
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'designation' => $item->designation,
                    'university' => $item->university,
                    'bio' => $item->bio,
                    'social_link' => $item->social_link,
                    'photo' => $item->photo ? tmp_aws_media($item->photo) : null,
                ];
            });

        $skillList = $editEvent->skills->pluck('skill')->implode(',') ?? '';

        $countries = Country::where('status',1)
            ->orderBy('name','ASC')
            ->get();


        $data = [
            'editEvent' => $editEvent,
            'languageList' => $languageList,
            'countries' => $countries,
            'selectedAudiences' => $selectedAudiences,
            'learningList' => $learningList,
            'requirementList' => $requirementList,
            'sessionsBreakdownList' => $sessionsBreakdownList,
            'sessionsSpeakerList' => $sessionsSpeakerList,
            'skillList'=> $skillList,
            'tags'    => $tags,
        ];

        return view('research_cafe.cafe_admin.workshop.edit_workshop_new', $data);
    }

    public function manageWorkshop(){

        $adminUser = Auth::guard('admin')->user();

        $startOfWeek = Carbon::now()->startOfWeek(); // Monday
        $endOfWeek   = Carbon::now()->endOfWeek();   // Sunday
        $nowUtc      = Carbon::now('UTC');

        // ---------------------------
        // Main Event Counts
        // ---------------------------
        $counts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->selectRaw("
                COUNT(*) as allEventCount,
                SUM(CASE WHEN action_type = 'publish' THEN 1 ELSE 0 END) as activeEventCount,
                SUM(CASE WHEN action_type = 'draft' THEN 1 ELSE 0 END) as draftEventCount,
                SUM(CASE WHEN admission_type = 'paid' THEN 1 ELSE 0 END) as paidEventCount,
                SUM(CASE WHEN admission_type = 'free' THEN 1 ELSE 0 END) as freeEventCount,
                SUM(CASE WHEN session_format = 'in_person' THEN 1 ELSE 0 END) as inPersonEventCount,
                SUM(CASE WHEN session_format = 'online' THEN 1 ELSE 0 END) as onlineEventCount,
                SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as thisWeekEventCount
            ", [$startOfWeek, $endOfWeek])
            ->first();

        // ---------------------------
        // Registered Members
        // ---------------------------
        $registeredMemberCount = SeatReservationMembership::count();

        $todayRegisteredMemberCount = SeatReservationMembership::whereBetween('created_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay()
            ])
            ->count();

        // ---------------------------
        // Live Events + Members
        // ---------------------------
        $events = Event::where('status', 1)
            //->where('created_by', $adminUser->id)
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->get(['id','start_date','end_date','time_zone','action_type']);

        // Published workshops whose session end has not passed.
        $activeEventCount = $events->filter(function ($event) use ($nowUtc) {
            return $event->action_type === Event::ACTION_PUBLISH
                && ! event_session_has_ended($event, $nowUtc);
        })->count();

        // Filter live events
        $liveEventIds = $events->filter(function ($event) use ($nowUtc) {
            $tz = $event->time_zone ?? 'UTC';

            $start = Carbon::parse($event->start_date, $tz)->utc();
            $end   = Carbon::parse($event->end_date, $tz)->utc();

            return $nowUtc->between($start, $end);
        })->pluck('id');

        $liveEventCount = $liveEventIds->count();
        $liveEventMemberCount = SeatReservationMembership::whereIn('event_id', $liveEventIds)->count();

        // ---------------------------
        // Prepare Data for View
        // ---------------------------
        $data = [
            'allEventCount'            => $counts->allEventCount,
            'thisWeekEventCount'       => $counts->thisWeekEventCount,
            'activeEventCount'         => $activeEventCount,
            'draftEventCount'          => $counts->draftEventCount,
            'paidEventCount'           => $counts->paidEventCount,
            'freeEventCount'           => $counts->freeEventCount,
            'inPersonEventCount'       => $counts->inPersonEventCount,
            'onlineEventCount'         => $counts->onlineEventCount,
            'registeredMemberCount'    => $registeredMemberCount,
            'todayRegisteredMemberCount'=> $todayRegisteredMemberCount,
            'liveEventCount'           => $liveEventCount,
            'liveEventMemberCount'     => $liveEventMemberCount,
            'adminUser'                => $adminUser,
        ];

        return view('research_cafe.cafe_admin.workshop.manage_workshop_new', $data);
    }

    public function manageWorkshopDetails($id){

        $adminUser = Auth::guard('admin')->user();

        $workshopDetails = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember',
            'hostMember.instituteCountry',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->withCount('event_reg_members')->findOrFail($id);

        $isCreator = $adminUser
            && !empty($workshopDetails->host_member_id)
            && (int) $workshopDetails->host_member_id === (int) $adminUser->id;

        $data =[
            'adminUser'=> $adminUser,
            'workshopDetails' => $workshopDetails,
            'isCreator' => $isCreator,
        ];

        return view('research_cafe.cafe_admin.workshop.manage_workshop_details_new', $data);
    }


    // Course

    public function manageCourse(){

        $adminUser = Auth::guard('admin')->user();

        $startOfWeek = Carbon::now()->startOfWeek(); // Monday
        $endOfWeek   = Carbon::now()->endOfWeek();   // Sunday
        $nowUtc      = Carbon::now('UTC');

        // ---------------------------
        // Main Event Counts
        // ---------------------------
        $counts = Event::query()
            //->where('created_by', $adminUser->id)
            ->where('status', 1)
            ->where('create_type', Event::TYPE_COURSE)
            ->selectRaw("
                COUNT(*) as allEventCount,
                SUM(CASE WHEN action_type = 'publish' THEN 1 ELSE 0 END) as activeEventCount,
                SUM(CASE WHEN action_type = 'draft' THEN 1 ELSE 0 END) as draftEventCount,
                SUM(CASE WHEN admission_type = 'paid' THEN 1 ELSE 0 END) as paidEventCount,
                SUM(CASE WHEN admission_type = 'free' THEN 1 ELSE 0 END) as freeEventCount,
                SUM(CASE WHEN session_format = 'in_person' THEN 1 ELSE 0 END) as inPersonEventCount,
                SUM(CASE WHEN session_format = 'online' THEN 1 ELSE 0 END) as onlineEventCount,
                SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as thisWeekEventCount
            ", [$startOfWeek, $endOfWeek])
            ->first();

        // ---------------------------
        // Registered Members
        // ---------------------------
        $registeredMemberCount = SeatReservationMembership::count();

        $todayRegisteredMemberCount = SeatReservationMembership::whereBetween('created_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay()
            ])
            ->count();

        // ---------------------------
        // Live Events + Members
        // ---------------------------
        $events = Event::where('status', 1)
            //->where('created_by', $adminUser->id)
            ->where('create_type', Event::TYPE_COURSE)
            ->get(['id','start_date','end_date','time_zone','action_type']);

        // Published courses whose session end has not passed.
        $activeEventCount = $events->filter(function ($event) use ($nowUtc) {
            return $event->action_type === Event::ACTION_PUBLISH
                && ! event_session_has_ended($event, $nowUtc);
        })->count();

        // Filter live events
        $liveEventIds = $events->filter(function ($event) use ($nowUtc) {
            $tz = $event->time_zone ?? 'UTC';

            $start = Carbon::parse($event->start_date, $tz)->utc();
            $end   = Carbon::parse($event->end_date, $tz)->utc();

            return $nowUtc->between($start, $end);
        })->pluck('id');

        $liveEventCount = $liveEventIds->count();
        $liveEventMemberCount = SeatReservationMembership::whereIn('event_id', $liveEventIds)->count();

        // ---------------------------
        // Prepare Data for View
        // ---------------------------
        $data = [
            'allEventCount'            => $counts->allEventCount,
            'thisWeekEventCount'       => $counts->thisWeekEventCount,
            'activeEventCount'         => $activeEventCount,
            'draftEventCount'          => $counts->draftEventCount,
            'paidEventCount'           => $counts->paidEventCount,
            'freeEventCount'           => $counts->freeEventCount,
            'inPersonEventCount'       => $counts->inPersonEventCount,
            'onlineEventCount'         => $counts->onlineEventCount,
            'registeredMemberCount'    => $registeredMemberCount,
            'todayRegisteredMemberCount'=> $todayRegisteredMemberCount,
            'liveEventCount'           => $liveEventCount,
            'liveEventMemberCount'     => $liveEventMemberCount,
            'adminUser'                => $adminUser,
        ];
        return view('research_cafe.cafe_admin.course.manage_course_new', $data);
    }

    public function createCourse(){

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];

        return view('research_cafe.cafe_admin.course.create_course_new',$data);
    }

    public function editCourse($id){

        $editCourse = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'tags',
            'hostMember',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->findOrFail($id);

        $languageList = $editCourse->languages->pluck('language')->implode(',') ?? '';
        $tags = $editCourse->tags->pluck('tag')->implode(',') ?? '';
        $selectedAudiences = $editCourse->audiences->pluck('audience')->toArray();


        $learningList = $editCourse->learnings
            ->pluck('learning', 'id')
            ->toArray();

        $requirementList = $editCourse->requirements
            ->pluck('requirement', 'id')
            ->toArray();

        $sessionsBreakdownList = $editCourse->sessions
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'session' => $item->session,
                    'start_time' => $item->start_time,
                    'end_time'   => $item->end_time,
                    'description' => $item->description,
                ];
            });

        $sessionsSpeakerList = $editCourse->speakers
            ->map(function($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'designation' => $item->designation,
                    'university' => $item->university,
                    'bio' => $item->bio,
                    'social_link' => $item->social_link,
                    'photo' => $item->photo ? tmp_aws_media($item->photo) : null,
                ];
            });

        $skillList = $editCourse->skills->pluck('skill')->implode(',') ?? '';

        $countries = Country::where('status',1)
            ->orderBy('name','ASC')
            ->get();


        $data = [
            'editCourse' => $editCourse,
            'languageList' => $languageList,
            'countries' => $countries,
            'selectedAudiences' => $selectedAudiences,
            'learningList' => $learningList,
            'requirementList' => $requirementList,
            'sessionsBreakdownList' => $sessionsBreakdownList,
            'sessionsSpeakerList' => $sessionsSpeakerList,
            'skillList'=> $skillList,
            'tags'    => $tags,
        ];

        return view('research_cafe.cafe_admin.course.edit_course_new', $data);
    }

    public function manageCourseDetails($id){

        $adminUser = Auth::guard('admin')->user();

        $courseDetails = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember',
            'hostMember.instituteCountry',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->withCount('event_reg_members')->findOrFail($id);

        $data =[
            'adminUser'=> $adminUser,
            'courseDetails' => $courseDetails,
        ];

        return view('research_cafe.cafe_admin.course.manage_course_details_new', $data);
    }

    public function researchManageServiceAdmin(){
        return view('research_cafe.cafe_admin.manage_service');
    }

    public function researchReserveSeatAdmin(){
        return view('research_cafe.cafe_admin.reserve_a_seat');
    }

    public function researchReserveSeatNew(){
        return view('research_cafe.cafe_admin.reserve_a_seat_new');
    }

    public function researchMyCommunityAdmin(){
        return view('research_cafe.cafe_admin.my_community');
    }

    public function researchMyCommunityDetailsAdmin(){
        return view('research_cafe.my_community_details');
    }

    public function researchManageCommunityAdmin(){

        $counts = Community::query()
            ->selectRaw("
                COUNT(*) as allCount,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as activeCount,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draftCount
            ")
            ->first();
        $data =[
                'activeCount'=> $counts->activeCount,
                'draftCount'=> $counts->draftCount,
                'allCount'=> $counts->allCount,
            ];
        return view('research_cafe.cafe_admin.manage_community', $data);
    }

    public function researchEventRegisteredMemberAdmin($id){
        $adminUser = Auth::guard('admin')->user();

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
            'adminUser'=> $adminUser,
            'eventDetails' => $eventDetails,
        ];
        return view('research_cafe.cafe_admin.event_registered_member', $data);
    }

    public function researchCommunityCreateAdmin(){

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];
        return view('research_cafe.cafe_admin.community_create', $data);
    }

    public function researchCommunityEditAdmin($id){

        $community = Community::with(['advisors.advisor'])->findOrFail($id);

        $selectedAudiences = CommunityAudience::where('community_id', $id)
        ->pluck('audience')
        ->toArray();

        $selectedAdvisors = $community->advisors
            ->map(function ($row) {
                $advisor = $row->advisor;
                if (!$advisor) {
                    return null;
                }
                return [
                    'id' => $advisor->id,
                    'name' => trim(($advisor->first_name ?? '') . ' ' . ($advisor->last_name ?? '')),
                ];
            })
            ->filter()
            ->values()
            ->all();

        // Fallback for older communities that only have communities.advisor_id
        if (empty($selectedAdvisors) && $community->advisor_id && $community->advisor) {
            $selectedAdvisors = [[
                'id' => $community->advisor->id,
                'name' => trim(($community->advisor->first_name ?? '') . ' ' . ($community->advisor->last_name ?? '')),
            ]];
        }

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'community'=> $community,
            'countries'=> $countries,
            'selectedAudiences'=> $selectedAudiences,
            'selectedAdvisors'=> $selectedAdvisors,
        ];
        return view('research_cafe.cafe_admin.community_edit', $data);
    }


    public function researchCommunityGroup($id){

        $community = Community::with(['advisor', 'advisors.advisor', 'secretary', 'ambassador'])
            ->withCount([
                'events as all_events_count' => function ($query) {
                    $query->where('status', 1);
                },
                'events as active_events_count' => function ($query) {
                    $query->where('action_type', 'publish');
                    $query->where('status', 1);
                },

                'events as draft_events_count' => function ($query) {
                    $query->where('action_type', 'draft');
                    $query->where('status', 1);
                },

                'events as paid_events_count' => function ($query) {
                    $query->where('admission_type', 'paid');
                    $query->where('status', 1);
                },

                'events as free_events_count' => function ($query) {
                    $query->where('admission_type', 'free');
                    $query->where('status', 1);
                },

                'events as online_events_count' => function ($query) {
                    $query->where('session_format', 'online');
                    $query->where('status', 1);
                },

                'events as in_person_events_count' => function ($query) {
                    $query->where('session_format', 'in_person');
                    $query->where('status', 1);
                },

                'events as upcoming_events_count' => function ($query) {
                    $query->where('status', 1)
                        ->where('action_type', 'publish')
                        ->where('create_type', 'community_event')
                        ->where('end_date', '>=', now());
                },

                // status: 0 = Pending; 1 = Approved; 2 = Denied
                'groupMembers as approval_waiting_count' => function ($query) {
                    $query->where('status', 0);
                },

                'groupMembers as approved_members_count' => function ($query) {
                    $query->where('status', 1);
                },

                // Feed tab = active posts + published community events
                'posts as feed_posts_count' => function ($query) {
                    $query->where('status', 1);
                },

                'posts as community_posts_count' => function ($query) {
                    $query->where('status', 1)
                        ->where(function ($q) {
                            $q->where('type', CommunityPost::TYPE_POST)
                                ->orWhereNull('type')
                                ->orWhere('type', '');
                        });
                },

                'posts as resources_shared_count' => function ($query) {
                    $query->where('status', 1)
                        ->whereIn('type', [
                            CommunityPost::TYPE_RESOURCE,
                            'resourse',
                            'resources',
                        ]);
                },

                'events as feed_events_count' => function ($query) {
                    $query->where('status', 1)
                        ->where('action_type', 'publish')
                        ->where('create_type', 'community_event');
                },
            ])
            ->findOrFail($id);

        $community_type = $community->community_type;

        if($community_type == 'country'){
            $type = 'Country';
        }else{
            $type = 'Campus';
        }

        $upcommingEvents = Event::where('community_id', $id)
            ->where('status', 1)
            ->where('action_type', 'publish')
            ->where('create_type', 'community_event')
            ->whereDate('start_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->get();

        $community->feed_count = (int) ($community->feed_posts_count ?? 0)
            + (int) ($community->feed_events_count ?? 0);

        $registerMemberId = null;
        if (Auth::guard('researchcafe')->check()) {
            $registerMemberId = (int) Auth::guard('researchcafe')->id();
        } else {
            $adminUser = Auth::guard('admin')->user();
            if ($adminUser && !empty($adminUser->email)) {
                $linkedMember = ResearchCafe::where('email', $adminUser->email)->first();
                if ($linkedMember) {
                    $registerMemberId = (int) $linkedMember->id;
                }
            }
        }

        $data = [
            'community'=> $community,
            'type'=> $type,
            'upcommingEvents'=> $upcommingEvents,
            'registerMemberId' => $registerMemberId,
        ];
        return view('research_cafe.cafe_admin.community_group', $data);
    }

    public function researchHostVerification(){

        $baseQuery = HostManagement::query();

        $totalCount = (clone $baseQuery)->count();

        $pendingCount = (clone $baseQuery)
            ->where('status', 0) // pending
            ->count();

        $approvedCount = (clone $baseQuery)
            ->where('status', 1) // approved
            ->count();

        $rejectedCount = (clone $baseQuery)
            ->where('status', 2) // rejected
            ->count();

        $data = [
            'totalCount'=> $totalCount,
            'pendingCount'=> $pendingCount,
            'approvedCount'=> $approvedCount,
            'rejectedCount'=> $rejectedCount,
        ];

        return view('research_cafe.cafe_admin.host_verfication', $data);
    }

    public function researchCommunityRequest()
    {
        $baseQuery = CampusSuggestion::query();

        $totalCount = (clone $baseQuery)->count();
        $pendingCount = (clone $baseQuery)->where('status', CampusSuggestion::STATUS_PENDING)->count();
        $approvedCount = (clone $baseQuery)->where('status', CampusSuggestion::STATUS_APPROVED)->count();
        $deniedCount = (clone $baseQuery)->where('status', CampusSuggestion::STATUS_DENIED)->count();

        return view('research_cafe.cafe_admin.community_request', [
            'totalCount' => $totalCount,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'deniedCount' => $deniedCount,
        ]);
    }

    public function researchHostTracker(){

        $user = Auth::guard('admin')->user();

        // Same instant the archive list uses (app timezone), not MySQL NOW().
        $archiveBefore = now()->toDateTimeString();

        $counts = Event::query()
            ->where('status', 1)
            ->whereIn('create_type', ['event', 'course', 'workshop'])
            ->selectRaw("
                SUM(CASE
                    WHEN action_type = 'publish'
                    AND end_date > NOW()
                    THEN 1 ELSE 0
                    END
                ) as allCount,

                SUM(
                    CASE
                        WHEN create_type = 'event'
                        AND action_type = 'publish'
                        AND end_date > NOW()
                        THEN 1 ELSE 0
                    END
                ) as eventCount,

                SUM(
                    CASE
                        WHEN create_type = 'workshop'
                        AND action_type = 'publish'
                        AND end_date > NOW()
                        THEN 1 ELSE 0
                    END
                ) as workshopCount,

                SUM(
                    CASE
                        WHEN create_type = 'course'
                        AND action_type = 'publish'
                        AND end_date > NOW()
                        THEN 1 ELSE 0
                    END
                ) as courseCount,

                SUM(CASE
                    WHEN action_type IN ('pending', 'updated')
                    THEN 1 ELSE 0 END
                ) as approvalAwaitingCount,

                SUM(CASE
                    WHEN action_type = 'draft'
                    THEN 1 ELSE 0
                    END
                ) as draftCount,

                SUM(
                    CASE
                        WHEN action_type = 'publish'
                        AND end_date < ?
                        THEN 1 ELSE 0
                    END
                ) as archiveCount
            ", [$archiveBefore])
            ->first();

        // Total Sessions = all host content (any workflow status)
        $totalSession = Event::where('status', 1)
            ->whereIn('create_type', ['event', 'course', 'workshop'])
            ->whereIn('action_type', ['publish', 'draft', 'pending', 'updated'])
            ->count();

        // Upcoming = published & not started/ended yet
        $upcomingQuery = Event::where('status', 1)
            ->whereIn('create_type', ['event', 'course', 'workshop'])
            ->where('action_type', 'publish')
            ->where('start_date', '>', now())
            ->where('end_date', '>', now());

        $totalUpcoming = (clone $upcomingQuery)->count();

        $totalUpcomingCurrentMonth = (clone $upcomingQuery)
            ->whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year)
            ->count();

        $nextUpcomingDate = (clone $upcomingQuery)
            ->orderBy('start_date', 'asc')
            ->value('start_date');

        // Total host earnings = sum(host_fee) × each host's host_share%
        // Same formula as manage-session-details / manage_host_tab_list
        $earningsEvents = Event::query()
            ->where('status', 1)
            ->whereIn('create_type', ['event', 'course', 'workshop'])
            ->withSum('event_reg_members', 'host_fee')
            ->get(['id', 'host_member_id', 'admission_currency']);

        $hostShareByUser = HostManagement::whereIn(
            'user_id',
            $earningsEvents->pluck('host_member_id')->filter()->unique()->values()
        )->pluck('host_share', 'user_id');

        $totalEarnings = 0.0;
        $totalGross = 0.0;
        $earningsCurrency = '£';

        foreach ($earningsEvents as $event) {
            $gross = (float) ($event->event_reg_members_sum_host_fee ?? 0);
            if ($gross <= 0) {
                continue;
            }

            $rawShare = $hostShareByUser[$event->host_member_id] ?? null;
            $hostSharePercent = ($rawShare !== null && $rawShare !== '')
                ? (float) $rawShare
                : 0.0;

            $totalGross += $gross;
            $totalEarnings += $gross * ($hostSharePercent / 100);

            if (! empty($event->admission_currency)) {
                $earningsCurrency = $event->admission_currency;
            }
        }

        $earningsSharePercent = $totalGross > 0
            ? round(($totalEarnings / $totalGross) * 100, 2)
            : 0.0;


        $data = [

            'totalSession' => $totalSession,

            'allCount' => $counts->allCount ?? 0,
            'eventCount' => $counts->eventCount ?? 0,
            'workshopCount' => $counts->workshopCount ?? 0,
            'courseCount' => $counts->courseCount ?? 0,
            'approvalAwaitingCount' => $counts->approvalAwaitingCount ?? 0,
            'archiveCount' => $counts->archiveCount ?? 0,
            'draftCount' => $counts->draftCount ?? 0,

            'totalUpcoming' => $totalUpcoming,
            'totalUpcomingCurrentMonth' => $totalUpcomingCurrentMonth,
            'nextUpcomingDate' => $nextUpcomingDate,

            'totalEarnings' => $totalEarnings,
            'earningsCurrency' => $earningsCurrency,
            'earningsSharePercent' => $earningsSharePercent,
        ];

        return view('research_cafe.cafe_admin.host_tracker', $data);
    }

    public function researchManageSessionDetails($id){

        $sessionDetails = Event::with([
            'languages',
            'audiences',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'hostMember',
            'hostCompany',
            'venueCountry',
        ])
            ->withCount('event_reg_members')
            ->findOrFail($id);

        $paidCount = SeatReservationMembership::where('event_id', $sessionDetails->id)
            ->where('payment_status', 'paid')
            ->count();

        $waivedCount = SeatReservationMembership::where('event_id', $sessionDetails->id)
            ->where('payment_status', 'waived')
            ->count();

        $feePerMember = (float) ($sessionDetails->admission_amount ?? 0);
        $isPaidSession = ($sessionDetails->admission_type ?? '') === 'paid';
        if (! $isPaidSession) {
            $feePerMember = 0;
        }

        $currency = $sessionDetails->admission_currency ?: '£';
        $gross = (float) SeatReservationMembership::where('event_id', $sessionDetails->id)->sum('host_fee');

        $hostManagement = HostManagement::where('user_id', $sessionDetails->host_member_id)->first();
        $hostSharePercent = (float) (($hostManagement->host_share ?? null) !== null && ($hostManagement->host_share ?? '') !== ''
            ? $hostManagement->host_share
            : 0);
        $commissionPercent = (float) (($hostManagement->research_share ?? null) !== null && ($hostManagement->research_share ?? '') !== ''
            ? $hostManagement->research_share
            : 0);

        $commission = $gross * ($commissionPercent / 100);
        $hostShare = $gross * ($hostSharePercent / 100);

        $data = [
            'sessionDetails' => $sessionDetails,
            'earnings' => [
                'currency' => $currency,
                'fee_per_member' => $feePerMember,
                'is_paid' => $isPaidSession,
                'paid_count' => $paidCount,
                'waived_count' => $waivedCount,
                'gross' => $gross,
                'commission' => $commission,
                'host_share' => $hostShare,
                'commission_percent' => $commissionPercent,
                'host_share_percent' => $hostSharePercent,
            ],
        ];

        return view('research_cafe.cafe_admin.manage_session_details', $data);
    }

    public function researchPayouts()
    {
        return view('research_cafe.cafe_admin.payouts');
    }

    public function researchInvoices($eventId)
    {
        $eventId = (int) $eventId;

        $payoutInvoices = PayoutInvoice::with(['event', 'host'])
            ->whereNotNull('invoice_no')
            ->when($eventId > 0, function ($query) use ($eventId) {
                $query->where('event_id', $eventId);
            })
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->get();

        return view('research_cafe.cafe_admin.invoices', [
            'payoutInvoices' => $payoutInvoices,
            'filterEventId' => $eventId,
        ]);
    }

    /**
     * Host invoice document for one payout_invoices row.
     *
     * Money follows the same source the payouts approval table and the
     * create_payout_invoice ajax use: gross = sum(total_amount), the stored
     * invoice amount is the host credit (net payout) and the platform keeps
     * the difference as commission.
     */
    public function researchInvoiceDetails($id)
    {
        $invoice = PayoutInvoice::with(['event', 'host.host_member', 'host.instituteCountry'])
            ->whereNotNull('invoice_no')
            ->findOrFail($id);

        $event = $invoice->event;
        $host = $invoice->host ?: ($event->hostMember ?? null);
        $hostManagement = $host->host_member ?? HostManagement::where('user_id', $invoice->host_id)->first();

        $reservations = SeatReservationMembership::where('event_id', $invoice->event_id);
        $registrations = (clone $reservations)->count();
        $attended = (clone $reservations)->where('attendance_status', 'attended')->count();
        $grossRecorded = (float) (clone $reservations)->sum('total_amount');
        $hostCredit = (float) (clone $reservations)->sum('host_fee');

        // The invoiced amount is authoritative; fall back to the live host credit
        // for rows created before amount was captured.
        $netPayout = (float) ($invoice->amount ?? 0);
        if ($netPayout <= 0) {
            $netPayout = $hostCredit;
        }

        // Never let a later refund push the gross below the amount already invoiced.
        $gross = max($grossRecorded, $netPayout);
        $platformFee = round(max(0.0, $gross - $netPayout), 2);
        $platformFeePercent = $gross > 0
            ? round(($platformFee / $gross) * 100, 2)
            : (float) ($hostManagement->research_share ?? 0);

        $approvalStatus = strtolower(trim((string) ($invoice->approval_status ?? PayoutInvoice::APPROVAL_PENDING)));
        if (! in_array($approvalStatus, PayoutInvoice::approvalStatuses(), true)) {
            $approvalStatus = PayoutInvoice::APPROVAL_PENDING;
        }

        // Session label follows the payouts table: session type first, else create_type.
        $rawSessionType = $event?->session_type;
        $rawCreateType = $event?->create_type;
        if (in_array(\Illuminate\Support\Str::lower((string) $rawSessionType), ['', 'none', 'null'], true)) {
            $rawSessionType = null; // legacy rows stored the literal 'none'
        }
        $sessionType = normalize_event_session_type($rawSessionType);
        $createTypeLabels = [
            Event::TYPE_EVENT => 'Event',
            Event::TYPE_WORKSHOP => 'Workshop',
            Event::TYPE_COURSE => 'Course',
            'community_event' => 'Community Event',
        ];
        $sessionTypeLabel = $sessionType
            ? event_session_type_label($sessionType)
            : ($createTypeLabels[$rawCreateType] ?? trim(str_replace('_', ' ', (string) $rawCreateType)));

        $data = [
            'invoice' => $invoice,
            'invoiceEvent' => $event,
            'invoiceHost' => $host,
            'hostManagement' => $hostManagement,
            'approvalStatus' => $approvalStatus,
            'totals' => [
                'currency' => $invoice->currency ?: ($event->admission_currency ?? '£'),
                'registrations' => $registrations,
                'attended' => $attended,
                'create_type' => $rawCreateType ?: null,
                'session_type' => $sessionType ?: $rawSessionType,
                'session_type_label' => $sessionTypeLabel,
                'gross' => $gross,
                'platform_fee' => $platformFee,
                'platform_fee_percent' => $platformFeePercent,
                'net' => $netPayout,
            ],
        ];

        return view('research_cafe.cafe_admin.invoice_details', $data);
    }


    // public function cafeAdminLogout(Request $request)
    // {
    //     $adminUser = Auth::guard('admin')->user();

    //     if ($adminUser) {
    //         $adminUser->last_session_id = null;
    //         $adminUser->save();
    //     }

    //     Auth::guard('admin')->logout();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     //cookie()->queue(cookie()->forget(Auth::guard('admin')->getRecallerName()));

    //     return redirect('https://researchadmission.com/login');
    // }

    public function cafeAdminLogout(Request $request)
    {
        $adminUser = Auth::guard('admin')->user();

        if ($adminUser) {
            Admin::where('id', $adminUser->id)->update(['last_session_id' => null]);
        }

        // The admin guard logs in with "remember me", so logout() must run to drop
        // the recaller cookie; invalidating the session alone would sign them back in.
        foreach (['admin', 'researchcafe', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin-login-form');
    }
}
