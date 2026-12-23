<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Models\EventAudience;
use App\Models\EventAudienceCountry;
use App\Models\EventLanguage;
use App\Models\EventLearning;
use App\Models\EventRequirement;
use App\Models\EventSession;
use App\Models\EventSkill;
use App\Models\EventSpeaker;
use App\Models\EventTag;
use App\Models\SeatReservationMembership;
use App\Models\HostManagement;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\CommunityViewTrack;
use App\Models\CampusSuggestion;
use App\Models\CafeWallet;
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

    public function cafeWallet()
    {
        $cafeUser = Auth::guard('researchcafe')->user();
        abort_unless((int) $cafeUser->has_cafe_wallet_access === 1, 403);

        $wallet = CafeWallet::where('member_id', $cafeUser->id)->first();

        $spentThisMonth = 0.0;
        $totalRefunded = 0.0;
        $bookingsPaid = 0;
        $openHoldsCount = 0;

        if ($wallet) {
            // Outgoing money this month; includes open seat holds (matches the
            // "Out" total of the Transaction History list for the same month).
            $spentThisMonth = (float) $wallet->transactions()
                ->where('status', 'completed')
                ->whereIn('type', ['debit', 'hold'])
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount');

            $totalRefunded = (float) $wallet->transactions()
                ->where('status', 'completed')
                ->where('type', 'refund')
                ->sum('amount');

            $bookingsPaid = (int) $wallet->transactions()
                ->where('status', 'completed')
                ->where('type', 'debit')
                ->where('source_type', 'seat_booking')
                ->distinct()
                ->count('source_id');

            // Holds that still have an unsettled remainder.
            $holds = $wallet->transactions()
                ->where('status', 'completed')
                ->where('type', 'hold')
                ->get(['id', 'amount']);

            if ($holds->isNotEmpty()) {
                $settled = $wallet->transactions()
                    ->where('status', 'completed')
                    ->whereIn('type', ['hold_release', 'hold_capture'])
                    ->whereIn('related_transaction_id', $holds->pluck('id'))
                    ->selectRaw('related_transaction_id, SUM(amount) as settled_amount')
                    ->groupBy('related_transaction_id')
                    ->pluck('settled_amount', 'related_transaction_id');

                foreach ($holds as $hold) {
                    if ((float) $hold->amount > (float) ($settled[$hold->id] ?? 0)) {
                        $openHoldsCount++;
                    }
                }
            }
        }

        $walletSince = $wallet?->activated_at ?? $wallet?->created_at;

        $walletStats = [
            'available_balance' => (float) ($wallet->balance ?? 0),
            'held_balance' => (float) ($wallet->held_balance ?? 0),
            'open_holds_count' => $openHoldsCount,
            'spent_this_month' => $spentThisMonth,
            'month_name' => now()->format('F'),
            'total_refunded' => $totalRefunded,
            'bookings_paid' => $bookingsPaid,
            'since' => $walletSince ? $walletSince->format('d M Y') : null,
        ];

        return view('research_cafe.cafe_wallet', [
            'wallet' => $wallet,
            'walletStats' => $walletStats,
            'history' => app(\App\Services\CafeWalletHistory::class)->build($wallet),
        ]);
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
        ->where('action_type', Event::ACTION_PUBLISH)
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

        // $myMembershipPosition = ResearchCafe::where('status', 1)
        //     ->where('created_at', '<=', $cafeUser->created_at)
        //     ->count();

        $myMembershipPosition = ResearchCafe::where('id', '<=', $cafeUser->id)->count();

        $member_science = Carbon::parse($cafeUser->created_at)->format('F Y');

        $workshopSessionQuery = Event::with([
            'languages',
            'audiences',
            'hostMember',
            'hostCompany',
            'speakers',
        ])
        ->withCount('event_reg_members')
        ->where('action_type', 'publish')
        ->where('create_type', 'workshop')
        ->whereIn('session_type', [
            Event::SESSION_TYPE_ESPRESSO,
            Event::SESSION_TYPE_DOUBLE_SHOT,
            Event::SESSION_TYPE_CAFE_TALK,
        ])
        ->where('status', 1);

        $latestWorkshopSession = (clone $workshopSessionQuery)
            ->where('featured_status', 1)
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00.
            ->where('end_date', '>=', now()->startOfMinute())
            ->orderBy('start_date', 'desc')
            ->first();

        $upcomingWorkshopSession = (clone $workshopSessionQuery)
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now())
            ->when($latestWorkshopSession, fn($q) => $q->where('id', '!=', $latestWorkshopSession->id))
            ->orderBy('start_date', 'asc')
            ->get();

        $baseQuery = Event::with([
            'languages',
            'audiences',
            'hostMember',
            'hostCompany',
            'speakers',
        ])
        ->withCount('event_reg_members')
        ->whereIn('action_type', \App\Models\Event::liveActionTypes())
        ->where(function ($q) {
            $q->whereNull('session_type')
                ->orWhereNotIn('session_type', [
                    Event::SESSION_TYPE_ESPRESSO,
                    Event::SESSION_TYPE_DOUBLE_SHOT,
                    Event::SESSION_TYPE_CAFE_TALK,
                ]);
        })
        ->where('status', 1);

        $latestEvent = (clone $baseQuery)
            ->where('create_type', Event::TYPE_EVENT)
            ->where('featured_status', 1)
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00.
            ->where('end_date', '>=', now()->startOfMinute())
            ->orderBy('start_date', 'desc')
            ->first();

        $hasEventBooked = false;
        if (!empty($cafeUser?->id) && !empty($latestEvent?->id)) {
            $hasEventBooked = DB::table('seat_reservation_memberships')
                ->where('member_id', $cafeUser->id)
                ->where('event_id', $latestEvent->id)
                ->exists();
        }

        $upcomingEvents = (clone $baseQuery)
            ->where('create_type', Event::TYPE_EVENT)
            //->whereDate('start_date', '>', Carbon::today())
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now()) // check full date & time
            ->when($latestEvent, fn($q) => $q->where('id', '!=', $latestEvent->id))
            ->orderBy('start_date', 'asc')
            ->get();

        $latestCourse = (clone $baseQuery)
            ->where('create_type', Event::TYPE_COURSE)
            ->where('featured_status', 1)
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00.
            ->where('end_date', '>=', now()->startOfMinute())
            ->orderBy('start_date', 'desc')
            ->first();

        $hasCourseBooked = false;
        if (!empty($cafeUser?->id) && !empty($latestCourse?->id)) {
            $hasCourseBooked = DB::table('seat_reservation_memberships')
                ->where('member_id', $cafeUser->id)
                ->where('event_id', $latestCourse->id)
                ->exists();
        }

        $upcomingCourse = (clone $baseQuery)
            ->where('create_type', Event::TYPE_COURSE)
            //->whereDate('start_date', '>', Carbon::today())
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now())
            ->when($latestCourse, fn($q) => $q->where('id', '!=', $latestCourse->id))
            ->orderBy('start_date', 'asc')
            ->get();

        $latestWorkshop = (clone $baseQuery)
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->where('featured_status', 1)
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00.
            ->where('end_date', '>=', now()->startOfMinute())
            ->orderBy('start_date', 'desc')
            ->first();

        $hastWorkshopBooked = false;
        if (!empty($cafeUser?->id) && !empty($latestWorkshop?->id)) {
            $hastWorkshopBooked = DB::table('seat_reservation_memberships')
                ->where('member_id', $cafeUser->id)
                ->where('event_id', $latestWorkshop->id)
                ->exists();
        }

        $upcomingWorkshop = (clone $baseQuery)
            ->where('create_type', Event::TYPE_WORKSHOP)
            //->whereDate('start_date', '>', Carbon::today())
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now())
            ->when($latestWorkshop, fn($q) => $q->where('id', '!=', $latestWorkshop->id))
            ->orderBy('start_date', 'asc')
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
            'hasEventBooked' => $hasEventBooked,
            'hasCourseBooked' => $hasCourseBooked,
            'hastWorkshopBooked' => $hastWorkshopBooked,
            'latestWorkshopSession' => $latestWorkshopSession,
            'upcomingWorkshopSession' => $upcomingWorkshopSession,
        ];
        return view('research_cafe.dashboard_new', $data);
    }


    public function researchEventDetails(){
        return view('research_cafe.event_details');
    }

    public function researchAllEvent(Request $request){

        $cafeUser = Auth::guard('researchcafe')->user();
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
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where('start_date', '>', now())
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00 (applicant portal).
            ->where('end_date', '>=', now()->startOfMinute());

        if ($request->filled('search_text')) {
            $search = trim($request->search_text);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%')
                    ->orWhereHas('tags', function ($tagQuery) use ($search) {
                        $tagQuery->where('tag', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('format')) {
            $baseQuery->where('session_format', $request->format);
        }

        if ($request->filled('admission_type')) {
            $baseQuery->where('admission_type', $request->admission_type);
        }

        if ($request->filled('audience_country')) {
            $countryId = (int) $request->audience_country;
            $baseQuery->where(function ($q) use ($countryId) {
                $q->where('audience_country', $countryId)
                    ->orWhere('audience_country', 1000);
            });
        }

        if ($request->filled('suitable_for')) {
            $audienceId = (int) $request->suitable_for;
            $baseQuery->whereHas('audiences', function ($q) use ($audienceId) {
                $q->where('audience', $audienceId);
            });
        }

        if ($request->filled('date_range')) {
            $parts = preg_split('/\s+to\s+/i', trim($request->date_range));
            try {
                if (count($parts) >= 2) {
                    $startDate = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $endDate = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->toDateString();
                    $baseQuery->whereDate('start_date', '>=', $startDate)
                        ->whereDate('start_date', '<=', $endDate);
                } elseif (!empty(trim($parts[0] ?? ''))) {
                    $date = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $baseQuery->whereDate('start_date', $date);
                }
            } catch (\Exception $e) {
                // Ignore invalid date range input
            }
        }

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

        $totalUpcoming = (clone $baseQuery)->count();

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->count();

        $page_sl = new PageSL($events);

        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
            'countries' => $countries,
            'cafeUser' => $cafeUser,
        ];

        return view('research_cafe.all_event', $data);
    }

    public function researchAllCourse(Request $request){
        $cafeUser = Auth::guard('researchcafe')->user();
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
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where('start_date', '>', now())
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00 (applicant portal).
            ->where('end_date', '>=', now()->startOfMinute());

        if ($request->filled('search_text')) {
            $search = trim($request->search_text);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%')
                    ->orWhereHas('tags', function ($tagQuery) use ($search) {
                        $tagQuery->where('tag', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('format')) {
            $baseQuery->where('session_format', $request->format);
        }

        if ($request->filled('admission_type')) {
            $baseQuery->where('admission_type', $request->admission_type);
        }

        if ($request->filled('audience_country')) {
            $countryId = (int) $request->audience_country;
            $baseQuery->where(function ($q) use ($countryId) {
                $q->where('audience_country', $countryId)
                    ->orWhere('audience_country', 1000);
            });
        }

        if ($request->filled('suitable_for')) {
            $audienceId = (int) $request->suitable_for;
            $baseQuery->whereHas('audiences', function ($q) use ($audienceId) {
                $q->where('audience', $audienceId);
            });
        }

        if ($request->filled('date_range')) {
            $parts = preg_split('/\s+to\s+/i', trim($request->date_range));
            try {
                if (count($parts) >= 2) {
                    $startDate = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $endDate = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->toDateString();
                    $baseQuery->whereDate('start_date', '>=', $startDate)
                        ->whereDate('start_date', '<=', $endDate);
                } elseif (!empty(trim($parts[0] ?? ''))) {
                    $date = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $baseQuery->whereDate('start_date', $date);
                }
            } catch (\Exception $e) {
                // Ignore invalid date range input
            }
        }

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

        $totalUpcoming = (clone $baseQuery)->count();

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->count();

        $page_sl = new PageSL($events);

        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
            'countries' => $countries,
            'cafeUser' => $cafeUser,
        ];
        return view('research_cafe.all_course', $data);
    }

    public function researchAllWorkshop(Request $request){
        $cafeUser = Auth::guard('researchcafe')->user();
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
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where(function ($q) {
                $q->whereNull('session_type')
                    ->orWhereNotIn('session_type', [
                        Event::SESSION_TYPE_ESPRESSO,
                        Event::SESSION_TYPE_DOUBLE_SHOT,
                        Event::SESSION_TYPE_CAFE_TALK,
                    ]);
            })
            ->where('start_date', '>', now())
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00 (applicant portal).
            ->where('end_date', '>=', now()->startOfMinute());

        if ($request->filled('search_text')) {
            $search = trim($request->search_text);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%')
                    ->orWhereHas('tags', function ($tagQuery) use ($search) {
                        $tagQuery->where('tag', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('format')) {
            $baseQuery->where('session_format', $request->format);
        }

        if ($request->filled('admission_type')) {
            $baseQuery->where('admission_type', $request->admission_type);
        }

        if ($request->filled('audience_country')) {
            $countryId = (int) $request->audience_country;
            $baseQuery->where(function ($q) use ($countryId) {
                $q->where('audience_country', $countryId)
                    ->orWhere('audience_country', 1000);
            });
        }

        if ($request->filled('suitable_for')) {
            $audienceId = (int) $request->suitable_for;
            $baseQuery->whereHas('audiences', function ($q) use ($audienceId) {
                $q->where('audience', $audienceId);
            });
        }

        if ($request->filled('date_range')) {
            $parts = preg_split('/\s+to\s+/i', trim($request->date_range));
            try {
                if (count($parts) >= 2) {
                    $startDate = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $endDate = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->toDateString();
                    $baseQuery->whereDate('start_date', '>=', $startDate)
                        ->whereDate('start_date', '<=', $endDate);
                } elseif (!empty(trim($parts[0] ?? ''))) {
                    $date = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $baseQuery->whereDate('start_date', $date);
                }
            } catch (\Exception $e) {
                // Ignore invalid date range input
            }
        }

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

        $totalUpcoming = (clone $baseQuery)->count();

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->count();

        $page_sl = new PageSL($events);

        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
            'countries' => $countries,
            'cafeUser' => $cafeUser,
        ];
        return view('research_cafe.all_workshop', $data);
    }

    public function researchAllWorkshopSessionType(Request $request){
        $cafeUser = Auth::guard('researchcafe')->user();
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
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->whereIn('session_type', [
                Event::SESSION_TYPE_ESPRESSO,
                Event::SESSION_TYPE_DOUBLE_SHOT,
                Event::SESSION_TYPE_CAFE_TALK,
            ])
            ->where('start_date', '>', now())
            // End 12:15:00 stays visible through 12:15:59 and hides at 12:16:00 (applicant portal).
            ->where('end_date', '>=', now()->startOfMinute());

        if ($request->filled('search_text')) {
            $search = trim($request->search_text);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%')
                    ->orWhereHas('tags', function ($tagQuery) use ($search) {
                        $tagQuery->where('tag', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('format')) {
            $baseQuery->where('session_format', $request->format);
        }

        if ($request->filled('session_type')) {
            $sessionType = normalize_event_session_type($request->session_type);
            if ($sessionType !== null) {
                $baseQuery->where('session_type', $sessionType);
            }
        }

        if ($request->filled('audience_country')) {
            $countryId = (int) $request->audience_country;
            $baseQuery->where(function ($q) use ($countryId) {
                $q->where('audience_country', $countryId)
                    ->orWhere('audience_country', 1000);
            });
        }

        if ($request->filled('suitable_for')) {
            $audienceId = (int) $request->suitable_for;
            $baseQuery->whereHas('audiences', function ($q) use ($audienceId) {
                $q->where('audience', $audienceId);
            });
        }

        if ($request->filled('date_range')) {
            $parts = preg_split('/\s+to\s+/i', trim($request->date_range));
            try {
                if (count($parts) >= 2) {
                    $startDate = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $endDate = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->toDateString();
                    $baseQuery->whereDate('start_date', '>=', $startDate)
                        ->whereDate('start_date', '<=', $endDate);
                } elseif (!empty(trim($parts[0] ?? ''))) {
                    $date = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $baseQuery->whereDate('start_date', $date);
                }
            } catch (\Exception $e) {
                // Ignore invalid date range input
            }
        }

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(30)
                ->appends($request->query());

        $totalUpcoming = (clone $baseQuery)->count();

        $todayUpcoming = (clone $baseQuery)
            ->whereDate('start_date', Carbon::today())
            ->count();

        $thisWeekUpcoming = (clone $baseQuery)
            ->whereBetween('start_date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->count();

        $page_sl = new PageSL($events);

        $countries = Country::where('status', 1)->orderBy('name', 'asc')->get();

        $data = [
            'events'=> $events,
            'page_sl' => $page_sl,
            'totalUpcoming' => $totalUpcoming,
            'todayUpcoming' => $todayUpcoming,
            'thisWeekUpcoming' => $thisWeekUpcoming,
            'countries' => $countries,
            'cafeUser' => $cafeUser,
        ];
        return view('research_cafe.all_workshop_session_type', $data);
    }

    public function researchEventDetailsNew($id){

        if (!Auth::guard('researchcafe')->check()) {
            $loginUrl = trim((string) config('cafe.applicant_login_url'));

            return redirect()->away(rtrim($loginUrl ?: 'https://researchadmission.com/login', '/'));
        }

        $cafeUser = Auth::guard('researchcafe')->user();

        if ($id === null || $id === '') {
            return redirect()->route('cafe-dashboard');
        }

        $eventDetails = Event::with([
            'languages',
            'audiences',
            'audienceCountry',
            'hostMember.host_member',
            'hostMember.instituteCountry',
            'hostCompany',
            'learnings',
            'skills',
            'requirements',
            'sessions',
            'speakers',
        ])->withCount(['event_reg_members as event_reg_members_count' => function ($query) {
            $query->holdingSeat();
        }])->find($id);

        if (!$eventDetails) {
            return redirect()->route('cafe-dashboard');
        }

        $isCreator = $cafeUser
            && !empty($eventDetails->host_member_id)
            && (int) $eventDetails->host_member_id === (int) $cafeUser->id;

        // Creator/host: can open details for all statuses.
        // Other members: only published sessions.
        $isPublicPublished = $eventDetails->action_type === Event::ACTION_PUBLISH
            && (int) $eventDetails->status === 1;

        if (!$isCreator && !$isPublicPublished) {
            return redirect()->route('cafe-dashboard');
        }

        $data =[
            'cafeUser'=> $cafeUser,
            'eventDetails' => $eventDetails,
            'isCreator' => (bool) $isCreator,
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

    public function researchByAllEvent(Request $request){

        $cafeUser = Auth::guard('researchcafe')->user();
        $baseQuery = Event::with([
            'languages',
            'audiences',
            'hostMember',
            'hostCompany',
            'speakers',
        ])
        ->whereIn('action_type', \App\Models\Event::liveActionTypes())
        ->where('status', 1);

        $latestEvent = (clone $baseQuery)
            ->where('create_type', Event::TYPE_EVENT)
            ->where('featured_status', 1)
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->first();

        $hasEventBooked = $latestEvent?->id
                ? SeatReservationMembership::where('member_id', $cafeUser->id)
                    ->where('event_id', $latestEvent->id)
                    ->exists()
                : false;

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
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now());

        $this->applyByAllSessionFilters($baseQuery, $request);

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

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
            'latestEvent' => $latestEvent,
            'hasEventBooked' => $hasEventBooked,
            'cafeUser' => $cafeUser,
        ];

        return view('research_cafe.by_all_event', $data);
    }

    public function researchByAllWorkshop(Request $request){

        $cafeUser = Auth::guard('researchcafe')->user();
        $baseQuery = Event::with([
            'languages',
            'audiences',
            'hostMember',
            'hostCompany',
            'speakers',
        ])
        ->withCount('event_reg_members')
        ->whereIn('action_type', \App\Models\Event::liveActionTypes())
        ->where('status', 1);

        $latestWorkshop = (clone $baseQuery)
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->where('featured_status', 1)
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->first();

        $hastWorkshopBooked =  $latestWorkshop?->id
            ? SeatReservationMembership::where('member_id', $cafeUser->id)
                ->where('event_id', $latestWorkshop->id)
                ->exists()
            : false;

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
            ->withCount('event_reg_members')
            ->where('create_type', Event::TYPE_WORKSHOP)
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now());

        $this->applyByAllSessionFilters($baseQuery, $request);

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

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
            'latestWorkshop' => $latestWorkshop,
            'hastWorkshopBooked' => $hastWorkshopBooked,
            'cafeUser' => $cafeUser,
        ];

        return view('research_cafe.by_all_workshop', $data);
    }

    public function researchByAllCourse(Request $request){

        $cafeUser = Auth::guard('researchcafe')->user();
        $baseQuery = Event::with([
            'languages',
            'audiences',
            'hostMember',
            'hostCompany',
            'speakers',
        ])
        ->withCount('event_reg_members')
        ->whereIn('action_type', \App\Models\Event::liveActionTypes())
        ->where('status', 1);

        $latestCourse = (clone $baseQuery)
            ->where('create_type', Event::TYPE_COURSE)
            ->where('featured_status', 1)
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->first();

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
            ->withCount('event_reg_members')
            ->where('create_type', Event::TYPE_COURSE)
            ->whereIn('action_type', \App\Models\Event::liveActionTypes())
            ->where('status', 1)
            ->where('start_date', '>', now())
            ->where('end_date', '>=', now());

        $this->applyByAllSessionFilters($baseQuery, $request);

        $events = (clone $baseQuery)
                ->orderBy('start_date', 'asc')
                ->paginate(10)
                ->appends($request->query());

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
            'latestCourse' => $latestCourse,
            'cafeUser' => $cafeUser,
        ];

        return view('research_cafe.by_all_course', $data);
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
        ])->withCount(['event_reg_members as event_reg_members_count' => function ($query) {
            $query->holdingSeat();
        }])->findOrFail($id);

        if (is_event_registration_closed($featuredEvent)) {
            return redirect('/event/details/' . $id)
                ->with('error', 'Registration has closed for this session.');
        }

        $isFreeSession = strtolower(trim((string) ($featuredEvent->admission_type ?? ''))) === 'free';
        $absenceYear = (int) now()->year;
        if ($isFreeSession && $cafeUser && member_blocked_from_free_sessions($cafeUser->id, $absenceYear)) {
            return redirect('/event/details/' . $id)
                ->with('error', free_session_absence_block_message(
                    $absenceYear,
                    member_absent_count_for_year($cafeUser->id, $absenceYear)
                ));
        }

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();

        $cafeWallet = $cafeUser
            ? CafeWallet::where('member_id', $cafeUser->id)->where('status', 'active')->first()
            : null;
        $walletAccessible = (int) ($cafeUser->has_cafe_wallet_access ?? 0) === 1 && $cafeWallet !== null;

        $data =[
            'cafeUser'=> $cafeUser,
            'featuredEvent' => $featuredEvent,
            'countries' => $countries,
            'walletAccessible' => $walletAccessible,
            'cafeWallet' => $cafeWallet,
        ];

        return view('research_cafe.reserve_a_seat_new', $data);
    }

    public function researchMyBooking(){

        $userId = Auth::guard('researchcafe')->user()->id;

        $stats = DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->where('sr.member_id', $userId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->selectRaw("
                COUNT(*) as total_bookings,
                COALESCE(SUM(sr.quantity), 0) as total_seats,
                COALESCE(
                    SUM(
                        CASE
                            WHEN sr.payment_status = 'paid'
                            THEN sr.paid_amount
                            ELSE 0
                        END
                    ), 0
                ) as total_paid,
                COALESCE(
                    SUM(
                        CASE
                            WHEN e.start_date > NOW()
                            THEN 1
                            ELSE 0
                        END
                    ), 0
                ) as upcoming_bookings,
                COALESCE(
                    SUM(
                        CASE
                            WHEN e.start_date < NOW()
                            AND e.end_date < NOW()
                            THEN 1
                            ELSE 0
                        END
                    ), 0
                ) as past_bookings,
                COALESCE(SUM(CASE WHEN e.create_type = 'event' THEN 1 ELSE 0 END), 0) as event_bookings,
                COALESCE(SUM(CASE WHEN e.create_type = 'workshop' THEN 1 ELSE 0 END), 0) as workshop_bookings,
                COALESCE(SUM(CASE WHEN e.create_type = 'course' THEN 1 ELSE 0 END), 0) as course_bookings,
                MAX(sr.currency) as currency
            ")
            ->first();

        $totalPaid = (float) $stats->total_paid;
        $currency  =  $stats->currency;

        $formattedPaid = $totalPaid > 0
            ? ($currency . ' ' . rtrim(rtrim(number_format($totalPaid, 2), '0'), '.'))
            : '0';

        $nextBooking = DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->where('sr.member_id', $userId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->where('e.start_date', '>', now())
            ->where('e.start_date', '<=', now()->addHours(48))
            ->orderBy('e.start_date', 'asc')
            ->select(
                'sr.id as reservation_id',
                'sr.event_id',
                'sr.paid_amount',
                'sr.ref_no',
                'e.start_date',
                'e.id as e_id',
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
                'e.venue_post_code',
                'e.venue_country',
                'vc.name as venue_country_name',
                'e.admission_type',
            )
            ->leftJoin('countries as vc', 'vc.id', '=', 'e.venue_country')
            ->first();

        $now = now();

        $tabBooking = DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->where('sr.member_id', $userId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN e.end_date >= ?
                            THEN 1
                            ELSE 0
                        END
                    ), 0
                ) as all_tab_bookings,
                COALESCE(
                    SUM(
                        CASE
                            WHEN e.start_date > ?
                            THEN 1
                            ELSE 0
                        END
                    ), 0
                ) as upcoming_tab_bookings,
                COALESCE(
                    SUM(
                        CASE
                            WHEN e.end_date < ?
                            THEN 1
                            ELSE 0
                        END
                    ), 0
                ) as past_tab_bookings
            ", [$now, $now, $now])
            ->first();


        $bookingDates = DB::table('seat_reservation_memberships as sr')
            ->join('events as e', 'e.id', '=', 'sr.event_id')
            ->where('sr.member_id', $userId)
            ->whereIn('e.action_type', ['publish', 'updated'])
            ->selectRaw("DATE(e.start_date) as date, COUNT(*) as total")
            ->groupByRaw("DATE(e.start_date)")
            ->pluck('total', 'date') // key => value
            ->toArray();

        $data = [
            'totalBookings'   => $stats->total_bookings,
            'totalSeats'      => $stats->total_seats,
            'formattedPaid'       => $formattedPaid,

            'upcomingBooking' => $stats->upcoming_bookings,
            'pastBooking'     => $stats->past_bookings,

            'totalEventBooking'    => $stats->event_bookings ?? 0,
            'totalWorkshopBooking' => $stats->workshop_bookings ?? 0,
            'totalCourseBooking'   => $stats->course_bookings ?? 0,
            'allTabBookings'       => $tabBooking->all_tab_bookings,
            'upcomingTabBooking'   => $tabBooking->upcoming_tab_bookings,
            'pastTabBooking'       => $tabBooking->past_tab_bookings,
            'nextBooking'          => $nextBooking,
            'bookingDates'         => $bookingDates,
        ];
        return view('research_cafe.my_booking', $data);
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

    public function researchMyCommunityNew(){
        $cafeUser = Auth::guard('researchcafe')->user();
        $cafeUser->loadMissing(['presentLocation', 'instituteCountry']);

        $userLevel = (int) ($cafeUser->current_level ?? 0);
        $presentCountryId = (int) ($cafeUser->present_location ?? 0);
        $userUniversity = trim((string) ($cafeUser->university ?? ''));

        $audienceLabels = [
            1 => 'Student',
            2 => 'PhD Applicant',
            3 => 'PhD Candidate',
            4 => 'Post Doctoral Researcher',
            5 => 'Academic Faculty',
            6 => 'Research Professional',
        ];

        // Country / campus profile match, plus campus communities the user already requested or joined.
        $communities = Community::query()
                ->with([
                    'country:id,name,iso_3166_2',
                    'advisor',
                    'advisors.advisor',
                    'secretary',
                    'ambassador',
                    'audiences',
                    'groupMembers' => function ($q) use ($cafeUser) {
                        $q->where('member_id', $cafeUser->id);
                    },
                    'events' => function ($q) {
                        $q->where('action_type', Event::ACTION_PUBLISH)
                            ->where('status', 1)
                            ->where('start_date', '>=', Carbon::now())
                            ->orderBy('start_date', 'asc');
                    },
                ])
                ->withCount([
                    'groupMembers as members_count' => function ($q) {
                        $q->where('status', 1);
                    },
                    'events as events_count' => function ($q) {
                        $q->where('action_type', Event::ACTION_PUBLISH)
                            ->where('status', 1);
                    },
                ])
                ->where('status', 'published')
                ->where(function ($q) use ($presentCountryId, $userUniversity, $cafeUser) {
                    if ($presentCountryId > 0) {
                        $q->orWhere(function ($countryQ) use ($presentCountryId) {
                            $countryQ->where('community_type', 'country')
                                ->where('country_id', $presentCountryId);
                        });
                    }

                    if ($userUniversity !== '') {
                        $q->orWhere(function ($campusQ) use ($userUniversity) {
                            $campusQ->where('community_type', 'campus')
                                ->whereRaw('LOWER(TRIM(institute)) = ?', [strtolower($userUniversity)]);
                        });
                    }

                    $q->orWhere(function ($requestedCampusQ) use ($cafeUser) {
                        $requestedCampusQ->where('community_type', 'campus')
                            ->whereHas('groupMembers', function ($memberQ) use ($cafeUser) {
                                $memberQ->where('member_id', $cafeUser->id)
                                    ->whereIn('status', [0, 1]);
                            });
                    });
                })
                // public → all users in matched country/campus
                // unlisted → only users whose current_level is in selected audiences
                ->where(function ($q) use ($userLevel) {
                    $q->where('visibility', 'public')
                        ->orWhere(function ($unlistedQ) use ($userLevel) {
                            $unlistedQ->where('visibility', 'unlisted');

                            if ($userLevel >= 1) {
                                $unlistedQ->whereHas('audiences', function ($audienceQ) use ($userLevel) {
                                    $audienceQ->where('audience', $userLevel);
                                });
                            } else {
                                // No level → never match unlisted audience communities
                                $unlistedQ->whereRaw('1 = 0');
                            }
                        });
                })
                ->orderByRaw("FIELD(community_type, 'country', 'campus')")
                ->orderBy('community_name')
                ->get()
                ->unique('id')
                ->values();

        $communityIds = $communities->pluck('id')->all();
        $lastViewedByCommunity = collect();
        if (!empty($communityIds)) {
            $lastViewedByCommunity = CommunityViewTrack::query()
                ->where('member_id', $cafeUser->id)
                ->whereIn('community_id', $communityIds)
                ->selectRaw('community_id, MAX(viewed_at) as last_viewed_at')
                ->groupBy('community_id')
                ->get()
                ->keyBy('community_id');
        }

        $communities->each(function (Community $community) use ($lastViewedByCommunity) {
            $lastViewed = optional($lastViewedByCommunity->get($community->id))->last_viewed_at;

            $postsQuery = CommunityPost::query()
                ->where('community_id', $community->id)
                ->where('status', CommunityPost::STATUS_ACTIVE)
                ->where(function ($typeQ) {
                    $typeQ->where('type', CommunityPost::TYPE_POST)
                        ->orWhereNull('type')
                        ->orWhere('type', '');
                });

            if ($lastViewed) {
                $postsQuery->where('created_at', '>', $lastViewed);
            }

            $community->new_posts_count = (int) $postsQuery->count();
        });

        $countries = Country::where('status', 1)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'iso_3166_2']);

        $showCampusSearchSection = $communities->where('community_type', 'campus')->isEmpty();

        $pendingCampusSuggestion = CampusSuggestion::query()
            ->where('member_id', $cafeUser->id)
            ->where('status', CampusSuggestion::STATUS_PENDING)
            ->latest('id')
            ->first();

        $declinedCampusSuggestion = null;
        if (!$pendingCampusSuggestion) {
            $declinedCampusSuggestion = CampusSuggestion::query()
                ->where('member_id', $cafeUser->id)
                ->where('status', CampusSuggestion::STATUS_DENIED)
                ->latest('id')
                ->first();
        }

        // Hide campus search while suggestion is pending or approved; show again if denied / none
        $blockCampusSearchBySuggestion = CampusSuggestion::query()
            ->where('member_id', $cafeUser->id)
            ->whereIn('status', [
                CampusSuggestion::STATUS_PENDING,
                CampusSuggestion::STATUS_APPROVED,
            ])
            ->exists();

        return view('research_cafe.my_community_new', [
            'cafeUser' => $cafeUser,
            'communities' => $communities,
            'audienceLabels' => $audienceLabels,
            'countries' => $countries,
            'showCampusSearchSection' => $showCampusSearchSection,
            'pendingCampusSuggestion' => $pendingCampusSuggestion,
            'declinedCampusSuggestion' => $declinedCampusSuggestion,
            'blockCampusSearchBySuggestion' => $blockCampusSearchBySuggestion,
        ]);
    }

    public function researchCommunityGroup($id)
    {
        $community = Community::with(['advisor', 'advisors.advisor', 'secretary', 'ambassador', 'audiences'])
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
                'groupMembers as approval_waiting_count' => function ($query) {
                    $query->where('status', 0);
                },
                'groupMembers as approved_members_count' => function ($query) {
                    $query->where('status', 1);
                },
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

        if (!$community->allowsMemberViewAccess()) {
            return redirect()
                ->route('cafe-my-community-new')
                ->with('error', 'This community is not available right now.');
        }

        $community_type = $community->community_type;

        if ($community_type == 'country') {
            $type = 'Country';
        } else {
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

        $cafeUser = Auth::guard('researchcafe')->user();
        $registerMemberId = $cafeUser ? (int) $cafeUser->id : null;
        $isCommunityAmbassador = community_member_is_ambassador($cafeUser, $community);
        $isCommunityAdvisor = community_member_is_advisor($cafeUser, $community);
        $isCommunityLeader = $isCommunityAmbassador || $isCommunityAdvisor;

        $audienceLabels = [
            1 => 'Student',
            2 => 'PhD Applicant',
            3 => 'PhD Candidate',
            4 => 'Post Doctoral Researcher',
            5 => 'Academic Faculty',
            6 => 'Research Professional',
        ];

        $data = [
            'community' => $community,
            'type' => $type,
            'upcommingEvents' => $upcommingEvents,
            'cafeUser' => $cafeUser,
            'registerMemberId' => $registerMemberId,
            'isCommunityAmbassador' => $isCommunityAmbassador,
            'isCommunityAdvisor' => $isCommunityAdvisor,
            'isCommunityLeader' => $isCommunityLeader,
            'audienceLabels' => $audienceLabels,
        ];

        return view('research_cafe.my_community_group', $data);
    }

    public function researchCommunityEventDetails()
    {
        return view('research_cafe.my_community_event_details');
    }

    public function researchHostDashboard(){

        $user = Auth::guard('researchcafe')->user();

        if($user->host_dashboard_access != 2){
            return redirect()->route('cafe-dashboard');
        }

        $hostUser = HostManagement::with('user')->where('user_id', $user->id)->first();

        $hostUserId = $hostUser->user_id;

        if (!$hostUserId) {

            $data = [
                'hostUser' => null,
                'totalSession' => 0,
                'allCount' => 0,
                'eventCount' => 0,
                'workshopCount' => 0,
                'courseCount' => 0,
                'approvalAwaitingCount' => 0,
                'archiveCount' => 0,
                'draftCount' => 0,
                'totalUpcoming' => 0,
                'totalUpcomingCurrentMonth' => 0,
                'nextUpcomingDate' => null,
            ];

            return view('research_cafe.cafe_host.host_dashboard', $data);
        }

        // End 12:15 stays current through 12:15 and is archived at 12:16.
        $archiveBefore = now()->startOfMinute();

        $counts = Event::query()
            ->where('host_member_id', $hostUserId)
            ->where('status', 1)
            ->selectRaw("
                SUM(CASE
                    WHEN action_type = 'publish'
                    AND end_date >= ?
                    THEN 1 ELSE 0
                    END
                ) as allCount,

                SUM(
                    CASE
                        WHEN create_type = 'event'
                        AND action_type = 'publish'
                        AND end_date >= ?
                        THEN 1 ELSE 0
                    END
                ) as eventCount,

                SUM(
                    CASE
                        WHEN create_type = 'workshop'
                        AND action_type = 'publish'
                        AND end_date >= ?
                        THEN 1 ELSE 0
                    END
                ) as workshopCount,

                SUM(
                    CASE
                        WHEN create_type = 'course'
                        AND action_type = 'publish'
                        AND end_date >= ?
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
            ", [
                $archiveBefore,
                $archiveBefore,
                $archiveBefore,
                $archiveBefore,
                $archiveBefore,
            ])
            ->first();

        // Total Sessions = all host content (any workflow status)
        $totalSession = Event::where('host_member_id', $hostUserId)
            ->where('status', 1)
            ->whereIn('action_type', ['publish', 'draft', 'pending', 'updated'])
            ->count();

        // Upcoming = published & not started/ended yet
        $upcomingQuery = Event::where('host_member_id', $hostUserId)
            ->where('status', 1)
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


        $data = [

            'hostUser' => $hostUser,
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
        ];


        return view('research_cafe.cafe_host.host_dashboard', $data);
    }

    public function researchHostDashboardV2(){
        return view('research_cafe.host_dashboard_design');
    }

    public function manageSessionDetails($id){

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
            'cafeUser' => Auth::guard('researchcafe')->user(),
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

        return view('research_cafe.cafe_host.manage_session_details', $data);
    }

    public function researchHostEarnings(){
        return view('research_cafe.host_earnings');
    }

    public function researchHostInvoiceDetails(){
        return view('research_cafe.host_invoice_details');
    }

    public function researchConsultantAgreement(){
        $user = Auth::guard('researchcafe')->user();

        if ($user->host_dashboard_access != 2) {
            return redirect()->route('cafe-dashboard');
        }

        $hostUser = HostManagement::with('user')->where('user_id', $user->id)->first();

        // Show Founding Consultant offer only while fewer than 50 hosts are approved.
        // Once approved count reaches 50, hide this block for all users.
        $approvedHostCount = HostManagement::where('status', 1)->count();
        $isFoundingConsultant = $approvedHostCount < 50;

        $data = [
            'hostUser' => $hostUser,
            'member' => $user,
            'isFoundingConsultant' => $isFoundingConsultant,
        ];
        return view('research_cafe.consultant_agreement', $data);
    }

    public function researchCreateWorkshopGuide(){
        return view('research_cafe.create_workshop_guide');
    }

    public function researchCreateCourseGuide(){
        return view('research_cafe.create_course_guide');
    }

    public function researchCommunityGuideline(){
        return view('research_cafe.research_community_guideline');
    }

    public function researchHostRegistration(){
        $hostUser = Auth::guard('researchcafe')->user();

        // $existingApplication = HostManagement::where('user_id', $hostUser->id)->first();
        // if ($existingApplication) {
        //     return redirect()->route('cafe-dashboard');
        // }

        $data = [
            'hostUser' => $hostUser,
        ];
        return view('research_cafe.cafe_host.host_registration', $data);
    }


    public function hostCourseCreate(){
        $user = Auth::guard('researchcafe')->user();

        if ($user->host_dashboard_access != 2) {
            return redirect()->route('cafe-dashboard');
        }

        $hostUser = HostManagement::where('user_id', $user->id)->first();
        if (!$hostUser || (int) $hostUser->like_to_host_course !== 1) {
            return redirect()->route('cafe-dashboard');
        }

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];
        return view('research_cafe.cafe_host.course.create_course_new', $data);
    }


    public function hostCourseEdit($id){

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

        $skillList = $editCourse->skills->pluck('skill')->implode(',') ?? '';

        $countries = Country::where('status',1)
            ->orderBy('name','ASC')
            ->get();

        // Only published content locks the crossed fields for host edit
        $isPublished = $editCourse->action_type === 'publish';

        $data = [
            'editCourse' => $editCourse,
            'languageList' => $languageList,
            'countries' => $countries,
            'selectedAudiences' => $selectedAudiences,
            'learningList' => $learningList,
            'requirementList' => $requirementList,
            'sessionsBreakdownList' => $sessionsBreakdownList,
            'skillList'    => $skillList,
            'tags'    => $tags,
            'isPublished'    => $isPublished,
        ];

        return view('research_cafe.cafe_host.course.edit_course_new', $data);
    }

    public function hostWorkshopCreate(){
        $user = Auth::guard('researchcafe')->user();

        if ($user->host_dashboard_access != 2) {
            return redirect()->route('cafe-dashboard');
        }

        $hostUser = HostManagement::where('user_id', $user->id)->first();
        if (!$hostUser || (int) $hostUser->like_to_host_workshop !== 1) {
            return redirect()->route('cafe-dashboard');
        }

        $countries = Country::where('status',1)->orderBy('name','ASC')->get();
        $data = [
            'countries'=> $countries,
        ];
        return view('research_cafe.cafe_host.workshop.create_workshop_new', $data);
    }

    public function hostWorkshopEdit($id){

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

        $skillList = $editEvent->skills->pluck('skill')->implode(',') ?? '';

        $countries = Country::where('status',1)
            ->orderBy('name','ASC')
            ->get();

        // Only published content locks the crossed fields for host edit
        $isPublished = $editEvent->action_type === 'publish';

        $data = [
            'editEvent' => $editEvent,
            'languageList' => $languageList,
            'countries' => $countries,
            'selectedAudiences' => $selectedAudiences,
            'learningList' => $learningList,
            'requirementList' => $requirementList,
            'sessionsBreakdownList' => $sessionsBreakdownList,
            'skillList'    => $skillList,
            'tags'    => $tags,
            'isPublished'    => $isPublished,
        ];

        return view('research_cafe.cafe_host.workshop.edit_workshop_new', $data);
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

    public function become_a_peer(){
        return view('research_cafe.become_a_peer');
    }

    public function cafeHome()
    {
        return redirect()->route('cafe-dashboard');
    }

    public function cafeLogout(Request $request)
    {
        $cafeUser = Auth::guard('researchcafe')->user();

        if ($cafeUser) {
            ResearchCafe::where('id', $cafeUser->id)->update(['last_session_id' => null]);

            try {
                $this->destroyApplicantSession($request, $cafeUser->email);
            } catch (\Throwable $e) {
                // The applicant app may not share this schema; never block the logout over it.
                \Log::warning('Cafe logout could not clear the applicant session: ' . $e->getMessage());
            }
        }

        foreach (['researchcafe', 'admin', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        // invalidate() flushes the data and deletes the row from the sessions table
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $applicantCookie = config('cafe.applicant_session_cookie');

        if ($applicantCookie) {
            cookie()->queue(cookie()->forget(
                $applicantCookie,
                config('session.path'),
                config('session.domain')
            ));
        }

        $loginUrl = trim((string) config('cafe.applicant_login_url'));

        return redirect()->away($loginUrl ?: 'https://researchadmission.com/login');
    }

    /**
     * Shared list filters for by-all event / workshop / course pages.
     */
    private function applyByAllSessionFilters($baseQuery, Request $request)
    {
        if ($request->filled('search_text')) {
            $search = trim($request->search_text);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%')
                    ->orWhereHas('tags', function ($tagQuery) use ($search) {
                        $tagQuery->where('tag', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('format')) {
            $baseQuery->where('session_format', $request->format);
        }

        if ($request->filled('admission_type')) {
            $baseQuery->where('admission_type', $request->admission_type);
        }

        if ($request->filled('date_range')) {
            $parts = preg_split('/\s+to\s+/i', trim($request->date_range));
            try {
                if (count($parts) >= 2) {
                    $startDate = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $endDate = Carbon::createFromFormat('d-m-Y', trim($parts[1]))->toDateString();
                    $baseQuery->whereDate('start_date', '>=', $startDate)
                        ->whereDate('start_date', '<=', $endDate);
                } elseif (!empty(trim($parts[0] ?? ''))) {
                    $date = Carbon::createFromFormat('d-m-Y', trim($parts[0]))->toDateString();
                    $baseQuery->whereDate('start_date', $date);
                }
            } catch (\Exception $e) {
                // Ignore invalid date range input
            }
        }

        return $baseQuery;
    }

    /**
     * The applicant app stores its sessions in the same table as this app, so a
     * member who logs out here would otherwise still be signed in over there and
     * get bounced away from the login page.
     */
    private function destroyApplicantSession(Request $request, $email)
    {
        $applicantId = DB::table('users')->where('email', $email)->value('id');

        if (!$applicantId) {
            return;
        }

        $loginKey = Auth::guard(config('cafe.applicant_guard'))->getName();

        $staleSessions = DB::table('sessions')
            ->where('payload', 'like', '%' . $loginKey . '%')
            ->get(['id', 'payload']);

        $ids = [];

        foreach ($staleSessions as $session) {
            $payload = @unserialize(base64_decode($session->payload));

            if (is_array($payload) && isset($payload[$loginKey]) && (int) $payload[$loginKey] === (int) $applicantId) {
                $ids[] = $session->id;
            }
        }

        if ($ids) {
            DB::table('sessions')->whereIn('id', $ids)->delete();
        }
    }

}
