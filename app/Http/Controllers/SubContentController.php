<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Models\HostManagement;
use App\Models\SeatReservationMembership;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\ConsultantConversation;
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

            // $nextBooking = DB::table('seat_reservation_memberships as sr')
            //     ->join('events as e', 'e.id', '=', 'sr.event_id')
            //     ->where('sr.member_id', $userId)
            //     ->where('e.action_type', 'publish')
            //     ->where('e.start_date', '>', now())
            //     ->where('e.start_date', '<=', now()->addHours(48))
            //     ->orderBy('e.start_date', 'asc')
            //     ->select('sr.id')
            //     ->first(); 


            // $allBookingList = DB::table('seat_reservation_memberships as sr')
            //     ->join('events as e', 'e.id', '=', 'sr.event_id')
            //     ->where('sr.member_id', $userId)
            //     ->where('e.action_type', 'publish')
            //     // Default tab: expired events hide
            //     ->when(empty($req->filter_status), function ($q) {
            //         $q->where('e.end_date', '>=', now());
            //     })
            //     // ->when($nextBooking, function ($query) use ($nextBooking) {
            //     //     $query->where('sr.id', '!=', $nextBooking->id);
            //     // })
            //     ->when($req->filled('search_value'), function ($q) use ($req) {
            //         $q->where('e.title', 'like', '%' . $req->search_value . '%');
            //     })->when($req->filter_status === 'upcoming', function ($q) {
            //         $q->where('e.start_date', '>', now());
            //             //->where('e.start_date', '<=', now()->addHours(48));
            //     })->when($req->filter_status === 'past', function ($q) {
            //         $q->where('e.start_date', '<', now())
            //             ->where('e.end_date', '<', now());
            //     })->when($req->type === 'event', function ($q) {
            //         $q->where('e.create_type', 'event');
            //     })->when($req->type === 'course', function ($q) {
            //         $q->where('e.create_type', 'course'); 
            //     })->when($req->type === 'workshop', function ($q) {
            //         $q->where('e.create_type', 'workshop');
            //     })->when($req->format === 'online', function ($q) {
            //         $q->where('e.session_format', 'online');
            //     })->when($req->format === 'in_person', function ($q) {
            //         $q->where('e.session_format', 'in_person');
            //     })->orderBy('e.start_date', 'desc')
            //         ->select(
            //             'sr.event_id',
            //             'sr.paid_amount',
            //             'sr.currency',
            //             'sr.ref_no',
            //             'e.id', 
            //             'e.start_date', 
            //             'e.end_date', 
            //             'e.title',
            //             'e.create_type',
            //             'e.session_format',
            //             'e.host_type',
            //             'e.host_member_id',
            //             'e.host_company_id',
            //             'e.venue_session_link',
            //             'e.venue_name',
            //             'e.venue_address',
            //             'e.venue_city',
            //             'e.venue_country', 
            //             'e.level', 
            //             'e.admission_type',  
            //         )->get();

            $allBookingList = DB::table('seat_reservation_memberships as sr')
                    ->join('events as e', 'e.id', '=', 'sr.event_id')
                    // Join research_cafes table for host names
                    ->leftJoin('research_cafes as m', 'm.id', '=', 'e.host_member_id')
                    // Join companies table for company names
                    ->leftJoin('companies as c', 'c.id', '=', 'e.host_company_id')
                    ->leftJoin('countries as vc', 'vc.id', '=', 'e.venue_country')
                    ->where('sr.member_id', $userId)
                    ->whereIn('e.action_type', ['publish', 'updated'])
                    ->when($req->filled('search_value'), function ($q) use ($req) {
                        $q->where('e.title', 'like', '%' . $req->search_value . '%');
                    })
                    // All tab: hide expired
                    ->when(empty($req->filter_status) || $req->filter_status === 'all', function ($q) {
                        $q->where('e.end_date', '>=', now());
                    })
                    ->when($req->filter_status === 'upcoming', function ($q) {
                        $q->where('e.start_date', '>', now());
                    })->when($req->filter_status === 'past', function ($q) {
                        $q->where('e.end_date', '<', now());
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
                    })
                    ->orderBy('e.start_date', 'desc')
                    ->select(
                        'sr.event_id', 'sr.paid_amount', 'sr.currency', 'sr.ref_no',
                        'sr.payment_status', 'sr.attendance_status',
                        'e.id', 'e.start_date', 'e.end_date', 'e.time_zone', 'e.title', 'e.create_type', 'e.session_type',
                        'e.session_format', 'e.host_type', 'e.host_member_id', 'e.host_company_id','e.admission_type',
                        'e.level','e.venue_session_link',
                        'e.venue_name',
                        'e.venue_address',
                        'e.venue_city',
                        'e.venue_post_code',
                        'e.venue_country',
                        'vc.name as venue_country_name',
                        'm.first_name as member_first_name', 
                        'm.last_name as member_last_name',
                        'm.designation as member_designation',
                        'm.university as member_university',
                        'm.profile_photo as member_profile_photo',
                        'c.name as company_name',
                        'c.logo as company_logo'
                    )->get();

            $data['allBookingList'] = $allBookingList; 
            
        }elseif($name=="manage_host_tab_list"){
            
            $user = Auth::guard('researchcafe')->user();

            $hostUserIds = HostManagement::where('user_id', $user->id)
                ->pluck('user_id')
                ->toArray();

            $adminHostIds = Event::where('host_member_id', $user->id)
                ->pluck('host_member_id')
                ->toArray();

            $userIds = array_unique(array_merge($hostUserIds, $adminHostIds));

            $hostEvents = Event::query()
            ->where('status', 1)
            ->withCount('event_reg_members')
            ->withSum('event_reg_members', 'host_fee')

            ->when(!empty($userIds), function ($q) use ($userIds) {
                $q->whereIn('host_member_id', $userIds);
            }) 

            ->when($req->filled('search_value'), function ($q) use ($req) {
                $q->where('title', 'like', '%' . $req->search_value . '%');
            })

            ->when($req->status_value === 'upcoming', function ($q) {
                $q->where('action_type', 'publish')
                ->where(function ($status) {
                    $status->whereNull('session_status')->orWhereNotIn('session_status', [2, 3]);
                })
                ->where('start_date', '>', now())
                ->where('end_date', '>=', now());
            })

            ->when($req->status_value === 'ongoing', function ($q) {
                $q->where('action_type', 'publish')
                ->where(function ($status) {
                    $status->whereNull('session_status')->orWhereNotIn('session_status', [2, 3]);
                })
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now());
            })

            ->when($req->status_value === 'completed', function ($q) {
                $q->where('action_type', 'publish')
                ->where(function ($status) {
                    $status->where('session_status', 2)
                    ->orWhere(function ($ended) {
                        $ended->where('end_date', '<', now())
                        ->where(function ($open) {
                            $open->whereNull('session_status')
                            ->orWhere('session_status', '!=', 3);
                        });
                    });
                });
            })

            ->when($req->status_value === 'draft', function ($q) {
                $q->where('action_type', 'draft');
            })

            ->when($req->status_value === 'cancelled', function ($q) {
                $q->where('action_type', 'publish')
                ->where('session_status', 3);
            })

            ->when(in_array($req->filter_status, ['event','course','workshop']), function ($q) use ($req) {
                $q->where('create_type', $req->filter_status);
            })

            ->when($req->filter_status === 'archive', function ($q) {
                $q->where('action_type', 'publish')
                ->where('end_date', '<', now()->startOfMinute());
            })

            ->when($req->filter_status === 'draft', function ($q) {
                $q->where('action_type', 'draft');
            })

            ->when($req->filter_status === 'paid', function ($q) {
                $q->where('admission_type', 'paid')
                ->where('action_type', 'publish');
            })

            ->when($req->filter_status === 'approval_awaiting', function ($q) {
                $q->whereIn('action_type', ['pending', 'updated']);
            })

            // Active tabs (All / Events / Courses / Workshops): published & not ended.
            // Completed / Cancelled filters must still include sessions that have ended.
            ->when(!in_array($req->filter_status, ['draft', 'archive', 'approval_awaiting'], true)
                && !in_array($req->status_value, ['draft', 'completed', 'cancelled'], true), function ($q) {
                $q->where('action_type', 'publish')
                 ->where('end_date', '>=', now()->startOfMinute());
            })

            ->orderByRaw("
                CASE
                    WHEN start_date <= NOW() AND end_date >= NOW() THEN 0
                    WHEN start_date > NOW() THEN 1
                    ELSE 2
                END
            ")
            ->orderBy('start_date', 'asc')
            ->with('venueCountry')
            ->get();

            // Same earnings math as admin host-tracker / manage-session-details:
            // host share = sum(host_fee) × host_share%
            $hostShareByUser = HostManagement::whereIn(
                'user_id',
                $hostEvents->pluck('host_member_id')->filter()->unique()->values()
            )->pluck('host_share', 'user_id');

            $hostEvents->each(function ($event) use ($hostShareByUser) {
                $gross = (float) ($event->event_reg_members_sum_host_fee ?? 0);
                $rawShare = $hostShareByUser[$event->host_member_id] ?? null;
                $hostSharePercent = ($rawShare !== null && $rawShare !== '')
                    ? (float) $rawShare
                    : 0.0;
                $event->host_earnings = $gross * ($hostSharePercent / 100);
            });

            $data['hostEvents'] = $hostEvents;

           // dd($data['hostEvents']);

        }elseif($name=="course_content_review_publish_section"){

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
            ])->findOrFail($req->event_id);


            $completion = [
                'title_summary'      => !empty($editCourse->title) && !empty($editCourse->summary),
                'description'        => !empty($editCourse->description),
                'date_time'          => !empty($editCourse->start_date) && !empty($editCourse->end_date),
                'session_format'     => !empty($editCourse->session_format),
                'host_info'          => !empty($editCourse->host_member_id) || !empty($editCourse->host_company_id),
                'audience_access'    => !empty($editCourse->audience) || !empty($editCourse->audience_country),
                'learning_outcomes'  => $editCourse->learnings()->count() > 0, 
                'banner'             => !empty($editCourse->banner),
                'session_breakdown'  => $editCourse->sessions()->count() > 0,
                'event_tags'         => $editCourse->tags()->count() > 0,
            ];

            // count completed
            $total = count($completion);
            $completed = collect($completion)->filter()->count();
            $percentage = round(($completed / $total) * 100);


            $data = [
                'editCourse'=> $editCourse,
                'total'     => $total,
                'completed' => $completed,
                'percentage'=> $percentage,
                'completion'=> $completion,
                'agreementSigned' => HostManagement::where('user_id', Auth::guard('researchcafe')->id())
                    ->whereNotNull('consultant_signed_at')
                    ->exists(),
            ];
        }elseif($name=="workshop_content_review_publish_section"){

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
            ])->findOrFail($req->event_id);


            $completion = [
                'title_summary'      => !empty($editEvent->title) && !empty($editEvent->summary),
                'description'        => !empty($editEvent->description),
                'date_time'          => !empty($editEvent->start_date) && !empty($editEvent->end_date),
                'session_format'     => !empty($editEvent->session_format),
                'host_info'          => !empty($editEvent->host_member_id) || !empty($editEvent->host_company_id),
                'audience_access'    => !empty($editEvent->audience) || !empty($editEvent->audience_country),
                'learning_outcomes'  => $editEvent->learnings()->count() > 0, 
                'banner'             => !empty($editEvent->banner),
                'session_breakdown'  => $editEvent->sessions()->count() > 0,
                'event_tags'               => $editEvent->tags()->count() > 0,
            ];

            // count completed
            $total = count($completion);
            $completed = collect($completion)->filter()->count();
            $percentage = round(($completed / $total) * 100); 

            $data = [
                'editEvent' => $editEvent,
                'total'    => $total,
                'completed' => $completed,
                'percentage'=> $percentage,
                'completion'=> $completion,
                'agreementSigned' => HostManagement::where('user_id', Auth::guard('researchcafe')->id())
                    ->whereNotNull('consultant_signed_at')
                    ->exists(),
            ];
        }elseif($name=="session_member_list"){

            $user = Auth::guard('researchcafe')->user();

            $event = Event::where('id', $req->event_id)
                ->where('host_member_id', $user->id)
                ->firstOrFail();

            $levelNameToId = [
                'Student' => 1,
                'PhD Applicant' => 2,
                'PhD Student' => 3,
                'Postdoctoral Researcher' => 4,
                'Academic Faculty' => 5,
                'Research Professional' => 6,
            ];

            $sessionMembers = SeatReservationMembership::with(['member.presentLocation'])
                ->where('event_id', $event->id)
                ->when($req->filled('search'), function ($query) use ($req) {
                    $search = $req->search;
                    $query->whereHas('member', function ($q) use ($search) {
                        $q->where(function ($q2) use ($search) {
                            $q2->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ["%{$search}%"])
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('membership_number', 'like', "%{$search}%");
                        });
                    });
                })
                ->when($req->filled('type') && isset($levelNameToId[$req->type]), function ($query) use ($req, $levelNameToId) {
                    $query->whereHas('member', function ($q) use ($req, $levelNameToId) {
                        $q->where('current_level', $levelNameToId[$req->type]);
                    });
                })
                ->when($req->filled('payment'), function ($query) use ($req) {
                    if ($req->payment === 'paid') {
                        $query->where('payment_status', 'paid');
                    } elseif ($req->payment === 'free') {
                        $query->where('payment_status', 'free');
                    } elseif ($req->payment === 'waived') {
                        $query->where('payment_status', 'waived');
                    } elseif ($req->payment === 'pending') {
                        $query->where(function ($q) {
                            $q->where('payment_status', 'pending')
                                ->orWhereNull('payment_status');
                        });
                    }
                })
                ->orderByDesc('created_at')
                ->paginate(20);

            $paidCount = SeatReservationMembership::where('event_id', $event->id)
                ->where('payment_status', 'paid')
                ->count();

            $waivedCount = SeatReservationMembership::where('event_id', $event->id)
                ->where('payment_status', 'waived')
                ->count();

            $conversationStats = [];
            $pageMemberIds = $sessionMembers->pluck('member_id')->filter()->all();
            if (!empty($pageMemberIds)) {
                $conversations = ConsultantConversation::withCount('messages')
                    ->where('event_id', $event->id)
                    ->whereIn('member_id', $pageMemberIds)
                    ->get();
                foreach ($conversations as $conv) {
                    $conversationStats[$conv->member_id] = [
                        'count' => (int) $conv->messages_count,
                        'unread' => $conv->unreadForAdmin(),
                    ];
                }
            }

            $data = [
                'sessionMembers' => $sessionMembers,
                'event' => $event,
                'paidCount' => $paidCount,
                'waivedCount' => $waivedCount,
                'conversationStats' => $conversationStats,
            ];
        } elseif ($name === 'manage_community_event_list') {

            $cafeUser = Auth::guard('researchcafe')->user();

            $community_events = Event::where('community_id', $req->community_id)
                ->where('status', 1)
                ->where('create_type', 'community_event')
                ->when($req->filled('search_value'), function ($q) use ($req) {
                    $q->where('title', 'like', '%' . $req->search_value . '%');
                })
                ->when($req->filter_status === 'publish', function ($q) {
                    $q->where('action_type', 'publish');
                })
                ->when($req->filter_status === 'draft', function ($q) {
                    $q->where('action_type', 'draft');
                })
                ->when($req->filter_status === 'paid', function ($q) {
                    $q->where('admission_type', 'paid');
                })
                ->when($req->filter_status === 'free', function ($q) {
                    $q->where('admission_type', 'free');
                })
                ->when($req->filter_status === 'in_person', function ($q) {
                    $q->where('session_format', 'in_person');
                })
                ->when($req->filter_status === 'online', function ($q) {
                    $q->where('session_format', 'online');
                })
                ->orderByDesc('created_at')
                ->paginate(50);

            $data = [
                'community_events' => $community_events,
                'page_sl' => new PageSL($community_events),
                'cafeUser' => $cafeUser,
            ];
        } elseif ($name === 'edit_community_event_form') {

            $data['editEvent'] = Event::find($req->edit_id);
            $data['selectedAudiences'] = $data['editEvent']->audiences->pluck('audience')->toArray();
        } elseif ($name === 'community_feed_tab_section') {
            $community = Community::with(['advisor', 'advisors', 'ambassador', 'secretary'])
                ->findOrFail($req->community_id);

            $posts = CommunityPost::with([
                'member',
                'createdBy',
                'activeComments.admin',
                'activeComments.member',
            ])
                ->where('community_id', $community->id)
                ->active()
                ->get();

            $cafeUser = Auth::guard('researchcafe')->user();
            $likedPostIds = [];
            if ($cafeUser && $posts->isNotEmpty()) {
                $likedPostIds = \App\Models\CommunityPostLike::whereIn('community_post_id', $posts->pluck('id'))
                    ->where('member_id', $cafeUser->id)
                    ->pluck('community_post_id')
                    ->all();
            }

            $communityEvents = Event::with([
                'added_by',
                'audiences',
                'hostMember',
                'hostCompany',
                'event_reg_members' => function ($q) {
                    $q->with('member')->limit(4);
                },
            ])
                ->withCount('event_reg_members')
                ->where('community_id', $community->id)
                ->where('status', 1)
                ->where('action_type', 'publish')
                ->where('create_type', 'community_event')
                ->get();

            $feedItems = collect();

            foreach ($posts as $post) {
                $postType = strtolower(trim((string) $post->type));
                if (in_array($postType, ['resourse', 'resources'], true)) {
                    $postType = CommunityPost::TYPE_RESOURCE;
                }

                if ($postType === CommunityPost::TYPE_RESOURCE) {
                    $kind = 'resource';
                } elseif ($post->is_pinned) {
                    $kind = 'announcement';
                } else {
                    $kind = 'post';
                }

                $feedItems->push((object) [
                    'kind' => $kind,
                    'sort_at' => $post->created_at,
                    'post' => $post,
                    'event' => null,
                ]);
            }

            foreach ($communityEvents as $event) {
                $feedItems->push((object) [
                    'kind' => 'event',
                    'sort_at' => $event->created_at ?? $event->start_date,
                    'post' => null,
                    'event' => $event,
                ]);
            }

            $feedItems = $feedItems
                ->sort(function ($a, $b) {
                    $aPinned = $a->kind === 'announcement' ? 1 : 0;
                    $bPinned = $b->kind === 'announcement' ? 1 : 0;
                    if ($aPinned !== $bPinned) {
                        return $bPinned <=> $aPinned;
                    }

                    return (optional($b->sort_at)->timestamp ?? 0) <=> (optional($a->sort_at)->timestamp ?? 0);
                })
                ->values();

            $registerContext = $this->communityEventRegisterContext();

            $data = [
                'community' => $community,
                'feedItems' => $feedItems,
                'likedPostIds' => $likedPostIds,
                'cafeUser' => $cafeUser,
                'allFeedCount' => $feedItems->count(),
                'announcementsCount' => $feedItems->where('kind', 'announcement')->count(),
                'postsCount' => $feedItems->where('kind', 'post')->count(),
                'eventsCount' => $feedItems->where('kind', 'event')->count(),
                'resourcesCount' => $feedItems->where('kind', 'resource')->count(),
                'registerMemberId' => $registerContext['registerMemberId'],
                'bookedEventIds' => $registerContext['bookedEventIds'],
            ];
        } elseif ($name === 'community_event_tab_section') {
            $community = Community::findOrFail($req->community_id);
            $cafeUser = Auth::guard('researchcafe')->user();

            $communityEvents = Event::where('community_id', $community->id)
                ->where('status', 1)
                ->where('action_type', 'publish')
                ->where('create_type', 'community_event')
                ->where('end_date', '>=', now())
                ->with([
                    'audiences',
                    'added_by',
                    'hostMember',
                    'event_reg_members' => function ($q) {
                        $q->with('member')->limit(4);
                    },
                ])
                ->withCount('event_reg_members')
                ->orderBy('start_date', 'asc')
                ->get();

            $registerContext = $this->communityEventRegisterContext();

            $data = [
                'community' => $community,
                'cafeUser' => $cafeUser,
                'communityEvents' => $communityEvents,
                'allEventsCount' => $communityEvents->count(),
                'onlineEventsCount' => $communityEvents->where('session_format', 'online')->count(),
                'inPersonEventsCount' => $communityEvents->where('session_format', 'in_person')->count(),
                'registerMemberId' => $registerContext['registerMemberId'],
                'bookedEventIds' => $registerContext['bookedEventIds'],
            ];
        } elseif ($name === 'community_member_tab_section') {
            $community = Community::with([
                'advisor',
                'advisors.advisor',
                'ambassador',
                'secretary',
                'groupMembers' => function ($q) {
                    $q->where('status', 1)->with('member');
                },
            ])
                ->findOrFail($req->community_id);

            $data = [
                'community' => $community,
            ];
        } elseif ($name === 'community_about_tab_section') {
            $community = Community::findOrFail($req->community_id);
            $data = [
                'community' => $community,
            ];
        } elseif ($name === 'community_approval_tab_section') {
            $community = Community::with(['groupMembers' => function ($q) {
                $q->where('status', 0)->with('member');
            }])
                ->findOrFail($req->community_id);

            $data = [
                'community' => $community,
            ];
        } elseif ($name === 'campus_community_search_results') {

            $cafeUser = Auth::guard('researchcafe')->user();
            $userLevel = (int) ($cafeUser->current_level ?? 0);
            $search = trim((string) $req->input('search', ''));
            $countryId = (int) $req->input('country_id', 0);

            $campusCommunities = collect();

            if ($search !== '') {
                $campusCommunities = Community::query()
                    ->with(['country:id,name,iso_3166_2'])
                    ->withCount([
                        'groupMembers as members_count' => function ($q) {
                            $q->where('status', 1);
                        },
                        'events as upcoming_events_count' => function ($q) {
                            $q->where('action_type', Event::ACTION_PUBLISH)
                                ->where('status', 1)
                                ->where('start_date', '>=', Carbon::now());
                        },
                    ])
                    ->where('status', 'published')
                    ->where('community_type', 'campus')
                    ->where(function ($titleQ) use ($search) {
                        $titleQ->where('community_name', 'like', '%' . $search . '%')
                            ->orWhere('institute', 'like', '%' . $search . '%');
                    })
                    ->where(function ($policyQ) {
                        $policyQ->whereNull('join_policy')
                            ->orWhereIn('join_policy', ['request', 'open']);
                    })
                    ->whereDoesntHave('groupMembers', function ($memberQ) use ($cafeUser) {
                        $memberQ->where('member_id', $cafeUser->id)
                            ->whereIn('status', [0, 1]);
                    })
                    ->when($countryId > 0, function ($q) use ($countryId) {
                        $q->where('country_id', $countryId);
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
                    ->orderBy('community_name')
                    ->get();
            }

            $data['campusCommunities'] = $campusCommunities;
        }

		else $name='default';
		 
		return view("research_cafe.sub_contents.{$name}", $data);

	}

    private function communityEventRegisterContext(): array
    {
        $memberId = Auth::guard('researchcafe')->check()
            ? (int) Auth::guard('researchcafe')->id()
            : null;

        $bookedEventIds = $memberId
            ? SeatReservationMembership::where('member_id', $memberId)
                ->pluck('event_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];

        return [
            'registerMemberId' => $memberId,
            'bookedEventIds' => $bookedEventIds,
        ];
    }
}
