<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Models\SeatReservationMembership;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Models\ConsultantConversation;
use App\Models\HostManagement;
use App\Models\CampusSuggestion;
use App\Models\PayoutInvoice;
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

		if($name=="register_member_table"){

            $adminUser = Auth::guard('admin')->user();

            $query = ResearchCafe::where('status',1);

            if($req->search){
                $search = $req->search;
                $query->where(function($q) use ($search){

                    $q->where('first_name','like','%'.$search.'%')
                    ->orWhere('last_name','like','%'.$search.'%')
                    ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ['%'.$search.'%'])
                    ->orWhere('email','like','%'.$search.'%')
                    ->orWhere('membership_number','like','%'.$search.'%')
                    ->orWhere('university','like','%'.$search.'%');

                });
            }

            // Filter by joining date (created_at)
            if($req->filled('joining_date')){
                $query->whereDate('created_at', $req->joining_date);
            }

            // Filter by last login date (last_logged_at)
            if($req->filled('login_date')){
                $query->whereDate('last_logged_at', $req->login_date);
            }

            if($req->sort == 'name'){
                $query->orderBy('first_name','ASC');
            }
            elseif($req->sort == 'role'){
                $query->orderBy('current_level','ASC');
            }
            elseif($req->sort == 'university'){
                $query->orderBy('university','ASC');
            }
            else{
                $query->orderBy('created_at','DESC'); // default
            }
            $registeredMemberList = $query->paginate(50);

            $page_sl = new PageSL($registeredMemberList);

            $data = [
                'adminUser' => $adminUser,
                'registeredMemberList' => $registeredMemberList,
                'page_sl' => $page_sl
            ];
        }elseif($name=="edit_member_personal_form"){
            $data['editData']= ResearchCafe::find($req->id);
            $data['countries'] = Country::where('status',1)->orderBy('name','ASC')->get();
        }elseif($name=="edit_member_academic_form"){
            $data['editData']= ResearchCafe::find($req->id);
            $data['countries'] = Country::where('status',1)->orderBy('name','ASC')->get();
        }elseif($name=="member_events_tab"){

        }elseif($name=="member_workshops_tab"){

        }elseif($name=="member_courses_tab"){

        }elseif($name=="manage_event_list"){

            $adminUser = Auth::guard('admin')->user();

            $timezone = local_tz($adminUser); // user timezone
            $now = Carbon::now($timezone);

            $events =Event::withCount('event_reg_members')
            ->with([
                'hostMember:id,first_name,last_name',
                'hostCompany:id,name',
            ])
            ->where('status', 1)
            ->where('create_type', Event::TYPE_EVENT)

            ->when($req->filled('search_value'), function ($q) use ($req) {
                $q->where('title', 'like', '%' . $req->search_value . '%');
            })

            ->when($req->filter_status === 'publish', function ($q) {
                $activeIds = Event::query()
                    ->where('status', 1)
                    ->where('create_type', Event::TYPE_EVENT)
                    ->where('action_type', Event::ACTION_PUBLISH)
                    ->get(['id', 'start_date', 'end_date', 'time_zone'])
                    ->reject(function ($event) {
                        return event_session_has_ended($event);
                    })
                    ->pluck('id');

                $q->whereIn('id', $activeIds);
            })

            ->when($req->filter_status === 'draft', function ($q) {
                $q->where('action_type', Event::ACTION_DRAFT);
            })

            ->when($req->filter_status === 'paid', function ($q) {
                $q->where('admission_type', Event::ADMISSION_PAID);
            })

            ->when($req->filter_status === 'free', function ($q) {
                $q->where('admission_type', Event::ADMISSION_FREE);
            })

            ->when($req->filter_status === 'in_person', function ($q) {
                $q->where('session_format', Event::FORMAT_IN_PERSON);
            })

            ->when($req->filter_status === 'online', function ($q) {
                $q->where('session_format', Event::FORMAT_ONLINE);
            })

            ->orderByDesc('created_at')
            ->paginate(50);

            $events->getCollection()->transform(function ($event) {

                $tz = $event->time_zone ?? 'UTC';

                $start = Carbon::parse($event->start_date, $tz)
                            ->setTimezone('UTC');

                $end = Carbon::parse($event->end_date, $tz)
                            ->setTimezone('UTC');

                $now = Carbon::now('UTC');

                $event->is_live = $now->between($start, $end);

                return $event;
            });


            $page_sl = new PageSL($events);

            $data = [
                'events'  => $events,
                'page_sl' => $page_sl,
                'adminUser' => $adminUser,
            ];
        }elseif($name=="event_member_list"){

            $data['eventMemberList'] = SeatReservationMembership::with('member')
                ->where('event_id', $req->event_id)
                // Filter by dropdown value
                ->when($req->has('value') && $req->value, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where('current_level', $req->value);
                    });
                })
                // Filter by search input
                ->when($req->has('search') && $req->search, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where(function ($q2) use ($req) {
                            $q2->where('first_name', 'like', '%' . $req->search . '%')
                            ->orWhere('last_name', 'like', '%' . $req->search . '%')
                            ->orWhere('email', 'like', '%' . $req->search . '%')
                            ->orWhere('membership_number', 'like', '%' . $req->search . '%');
                        });
                    });
                })
                ->paginate(20);

        }elseif($name=="content_review_publish_section"){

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
            ])->findOrFail($req->event_id);


            $completion = [
                'title_summary'      => !empty($editEvent->title) && !empty($editEvent->summary),
                'description'        => !empty($editEvent->description),
                'date_time'          => !empty($editEvent->start_date) && !empty($editEvent->end_date),
                'session_format'     => !empty($editEvent->session_format),
                'host_info'          => !empty($editEvent->host_member_id) || !empty($editEvent->host_company_id),
                'audience_access'    => !empty($editEvent->audience) || !empty($editEvent->audience_country),
                'learning_outcomes'  => $editEvent->learnings()->count() > 0,
                'speakers'           => $editEvent->speakers()->count() > 0,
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
                'speakers',
            ])->findOrFail($req->event_id);


            $completion = [
                'title_summary'      => !empty($editEvent->title) && !empty($editEvent->summary),
                'description'        => !empty($editEvent->description),
                'date_time'          => !empty($editEvent->start_date) && !empty($editEvent->end_date),
                'session_format'     => !empty($editEvent->session_format),
                'host_info'          => !empty($editEvent->host_member_id) || !empty($editEvent->host_company_id),
                'audience_access'    => !empty($editEvent->audience) || !empty($editEvent->audience_country),
                'learning_outcomes'  => $editEvent->learnings()->count() > 0,
                'speakers'           => $editEvent->speakers()->count() > 0,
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
            ];
        }elseif($name=="manage_workshop_list"){

            $adminUser = Auth::guard('admin')->user();

            $timezone = local_tz($adminUser); // user timezone
            $now = Carbon::now($timezone);

            $events = Event::withCount('event_reg_members')
            ->with([
                'hostMember:id,first_name,last_name',
                'hostCompany:id,name',
            ])
            ->where('status', 1)
            ->where('create_type', Event::TYPE_WORKSHOP)

            ->when($req->filled('search_value'), function ($q) use ($req) {
                $q->where('title', 'like', '%' . $req->search_value . '%');
            })

            ->when($req->filter_status === 'publish', function ($q) {
                $activeIds = Event::query()
                    ->where('status', 1)
                    ->where('create_type', Event::TYPE_WORKSHOP)
                    ->where('action_type', Event::ACTION_PUBLISH)
                    ->get(['id', 'start_date', 'end_date', 'time_zone'])
                    ->reject(function ($event) {
                        return event_session_has_ended($event);
                    })
                    ->pluck('id');

                $q->whereIn('id', $activeIds);
            })

            ->when($req->filter_status === 'draft', function ($q) {
                $q->where('action_type', Event::ACTION_DRAFT);
            })

            ->when($req->filter_status === 'paid', function ($q) {
                $q->where('admission_type', Event::ADMISSION_PAID);
            })

            ->when($req->filter_status === 'free', function ($q) {
                $q->where('admission_type', Event::ADMISSION_FREE);
            })

            ->when($req->filter_status === 'in_person', function ($q) {
                $q->where('session_format', Event::FORMAT_IN_PERSON);
            })

            ->when($req->filter_status === 'online', function ($q) {
                $q->where('session_format', Event::FORMAT_ONLINE);
            })

            ->orderByDesc('created_at')
            ->paginate(50);

            $events->getCollection()->transform(function ($event) {

                $tz = $event->time_zone ?? 'UTC';

                $start = Carbon::parse($event->start_date, $tz)
                            ->setTimezone('UTC');

                $end = Carbon::parse($event->end_date, $tz)
                            ->setTimezone('UTC');

                $now = Carbon::now('UTC');

                $event->is_live = $now->between($start, $end);

                return $event;
            });


            $page_sl = new PageSL($events);

            $data = [
                'events'  => $events,
                'page_sl' => $page_sl,
                'adminUser' => $adminUser,
            ];

        }elseif($name=="workshop_member_list"){

            $data['workshopMemberList'] = SeatReservationMembership::with('member')
                ->where('event_id', $req->event_id)
                // Filter by dropdown value
                ->when($req->has('value') && $req->value, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where('current_level', $req->value);
                    });
                })
                // Filter by search input
                ->when($req->has('search') && $req->search, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where(function ($q2) use ($req) {
                            $q2->where('first_name', 'like', '%' . $req->search . '%')
                            ->orWhere('last_name', 'like', '%' . $req->search . '%')
                            ->orWhere('email', 'like', '%' . $req->search . '%')
                            ->orWhere('membership_number', 'like', '%' . $req->search . '%');
                        });
                    });
                })
                ->paginate(20);

        }elseif($name=="manage_course_list"){

            $adminUser = Auth::guard('admin')->user();

            $timezone = local_tz($adminUser); // user timezone
            $now = Carbon::now($timezone);

            $events = Event::withCount('event_reg_members')
            ->with([
                'hostMember:id,first_name,last_name',
                'hostCompany:id,name',
            ])
            ->where('status', 1)
            ->where('create_type', Event::TYPE_COURSE)

            ->when($req->filled('search_value'), function ($q) use ($req) {
                $q->where('title', 'like', '%' . $req->search_value . '%');
            })

            ->when($req->filter_status === 'publish', function ($q) {
                $activeIds = Event::query()
                    ->where('status', 1)
                    ->where('create_type', Event::TYPE_COURSE)
                    ->where('action_type', Event::ACTION_PUBLISH)
                    ->get(['id', 'start_date', 'end_date', 'time_zone'])
                    ->reject(function ($event) {
                        return event_session_has_ended($event);
                    })
                    ->pluck('id');

                $q->whereIn('id', $activeIds);
            })

            ->when($req->filter_status === 'draft', function ($q) {
                $q->where('action_type', Event::ACTION_DRAFT);
            })

            ->when($req->filter_status === 'paid', function ($q) {
                $q->where('admission_type', Event::ADMISSION_PAID);
            })

            ->when($req->filter_status === 'free', function ($q) {
                $q->where('admission_type', Event::ADMISSION_FREE);
            })

            ->when($req->filter_status === 'in_person', function ($q) {
                $q->where('session_format', Event::FORMAT_IN_PERSON);
            })

            ->when($req->filter_status === 'online', function ($q) {
                $q->where('session_format', Event::FORMAT_ONLINE);
            })

            ->orderByDesc('created_at')
            ->paginate(50);

            $events->getCollection()->transform(function ($event) {

                $tz = $event->time_zone ?? 'UTC';

                $start = Carbon::parse($event->start_date, $tz)
                            ->setTimezone('UTC');

                $end = Carbon::parse($event->end_date, $tz)
                            ->setTimezone('UTC');

                $now = Carbon::now('UTC');

                $event->is_live = $now->between($start, $end);

                return $event;
            });


            $page_sl = new PageSL($events);

            $data = [
                'events'  => $events,
                'page_sl' => $page_sl,
                'adminUser' => $adminUser,
            ];

        }elseif($name=="course_member_list"){

            $data['courseMemberList'] = SeatReservationMembership::with('member')
                ->where('event_id', $req->event_id)
                // Filter by dropdown value
                ->when($req->has('value') && $req->value, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where('current_level', $req->value);
                    });
                })
                // Filter by search input
                ->when($req->has('search') && $req->search, function ($query) use ($req) {
                    $query->whereHas('member', function ($q) use ($req) {
                        $q->where(function ($q2) use ($req) {
                            $q2->where('first_name', 'like', '%' . $req->search . '%')
                            ->orWhere('last_name', 'like', '%' . $req->search . '%')
                            ->orWhere('email', 'like', '%' . $req->search . '%')
                            ->orWhere('membership_number', 'like', '%' . $req->search . '%');
                        });
                    });
                })
                ->paginate(20);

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
                'speakers',
            ])->findOrFail($req->event_id);


            $completion = [
                'title_summary'      => !empty($editCourse->title) && !empty($editCourse->summary),
                'description'        => !empty($editCourse->description),
                'date_time'          => !empty($editCourse->start_date) && !empty($editCourse->end_date),
                'session_format'     => !empty($editCourse->session_format),
                'host_info'          => !empty($editCourse->host_member_id) || !empty($editCourse->host_company_id),
                'audience_access'    => !empty($editCourse->audience) || !empty($editCourse->audience_country),
                'learning_outcomes'  => $editCourse->learnings()->count() > 0,
                'speakers'           => $editCourse->speakers()->count() > 0,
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
            ];
        }elseif($name=="manage_community_list"){

            $adminUser = Auth::guard('admin')->user();

            $communities = Community::with([
                'advisor:id,first_name,last_name',
                'secretary:id,first_name,last_name',
                'ambassador:id,first_name,last_name',
                'country:id,name,iso_3166_2',
            ])
            ->withCount([
                'groupMembers as members_count' => function ($q) {
                    $q->where('status', 1);
                },
                'events as feed_events_count' => function ($q) {
                    $q->where('status', 1)
                        ->where('action_type', Event::ACTION_PUBLISH)
                        ->where('create_type', 'community_event');
                },
                'posts as community_posts_count' => function ($q) {
                    $q->where('status', CommunityPost::STATUS_ACTIVE)
                        ->where(function ($typeQ) {
                            $typeQ->where('type', CommunityPost::TYPE_POST)
                                ->orWhereNull('type')
                                ->orWhere('type', '');
                        });
                },
                'posts as resources_shared_count' => function ($q) {
                    $q->where('status', CommunityPost::STATUS_ACTIVE)
                        ->whereIn('type', [
                            CommunityPost::TYPE_RESOURCE,
                            'resourse',
                            'resources',
                        ]);
                },
            ])

            ->when($req->filled('search_value'), function ($q) use ($req) {
                $q->where('community_name', 'like', '%' . $req->search_value . '%');
            })

            ->when($req->filter_status === 'published', function ($q) {
                $q->where('status', 'published');
            })

            ->when($req->filter_status === 'draft', function ($q) {
                $q->where('status', 'draft');
            })

            ->when($req->filter_status === 'country', function ($q) {
                $q->where('community_type', 'country');
            })
            ->when($req->filter_status === 'campus', function ($q) {
                $q->where('community_type', 'campus');
            })

            ->orderByDesc('created_at')
            ->paginate(50);


            $page_sl = new PageSL($communities);

            $data = [
                'communities'  => $communities,
                'page_sl'      => $page_sl,
                'adminUser'    => $adminUser,
            ];

        }elseif($name=="manage_community_event_list"){

            $adminUser = Auth::guard('admin')->user();

            $community_events = Event::where('community_id', $req->community_id)
                ->where('status', 1)
                ->where('create_type','community_event')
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

                })->when($req->filter_status === 'in_person', function ($q) {
                    $q->where('session_format', 'in_person');

                })->when($req->filter_status === 'online', function ($q) {
                    $q->where('session_format', 'online');
                })
                ->orderByDesc('created_at')
                ->paginate(50);

            $page_sl = new PageSL($community_events);

            $data = [
                'community_events'=> $community_events,
                'page_sl' => $page_sl,
                'adminUser' => $adminUser,
            ];
        }elseif($name=="edit_community_event_form"){

            $data['editEvent'] = Event::find($req->edit_id);
            $data['selectedAudiences'] = $data['editEvent']->audiences->pluck('audience')->toArray();
        }elseif($name=="host_registered_member_list"){

            $adminUser = Auth::guard('admin')->user();

            $registeredHostMember = HostManagement::with(['user.presentLocation']) // relation to ResearchCafe

                ->when($req->filled('search'), function ($q) use ($req) {

                    $search = $req->search;

                    $q->where(function ($query) use ($search) {

                        $query->where('field_of_research', 'like', "%{$search}%")
                            ->orWhere('about_yourself', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQ) use ($search) {

                                $userQ->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ["%{$search}%"])
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('university', 'like', "%{$search}%");
                            });
                    });
                })

                ->when($req->filter_status === 'pending', function ($q) {
                    $q->where('status', 0);
                })

                ->when($req->filter_status === 'approved', function ($q) {
                    $q->where('status', 1);
                })

                ->when($req->filter_status === 'rejected', function ($q) {
                    $q->where('status', 2);
                })

                ->orderByDesc('host_submitted_at')
                ->paginate(50);

            $data =[
                'adminUser'=> $adminUser,
                'registeredHostMember'=> $registeredHostMember
            ];
        }elseif($name=="campus_suggestion_list"){

            $adminUser = Auth::guard('admin')->user();

            $campusSuggestions = CampusSuggestion::with(['member.presentLocation'])
                ->when($req->filled('search'), function ($q) use ($req) {
                    $search = $req->search;
                    $q->where(function ($query) use ($search) {
                        $query->where('university_name', 'like', "%{$search}%")
                            ->orWhere('member_name', 'like', "%{$search}%")
                            ->orWhere('member_email', 'like', "%{$search}%")
                            ->orWhere('country_name', 'like', "%{$search}%")
                            ->orWhere('faculty_name', 'like', "%{$search}%");
                    });
                })
                ->when($req->filter_status === 'pending', function ($q) {
                    $q->where('status', CampusSuggestion::STATUS_PENDING);
                })
                ->when($req->filter_status === 'approved', function ($q) {
                    $q->where('status', CampusSuggestion::STATUS_APPROVED);
                })
                ->when(in_array($req->filter_status, ['denied', 'declined'], true), function ($q) {
                    $q->where('status', CampusSuggestion::STATUS_DENIED);
                })
                ->orderByDesc('created_at')
                ->paginate(50);

            $data = [
                'adminUser' => $adminUser,
                'campusSuggestions' => $campusSuggestions,
            ];
        }elseif($name=="community_feed_tab_section"){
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

            $adminUser = Auth::guard('admin')->user();
            $likedPostIds = [];
            if ($adminUser && $posts->isNotEmpty()) {
                $likedPostIds = \App\Models\CommunityPostLike::whereIn('community_post_id', $posts->pluck('id'))
                    ->where('admin_id', $adminUser->id)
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
                    $kind = 'announcement'; // pinned announcement card
                } else {
                    $kind = 'post'; // regular post card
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
                ->sortByDesc(function ($item) {
                    return optional($item->sort_at)->timestamp ?? 0;
                })
                ->values();

            $announcementsCount = $feedItems->where('kind', 'announcement')->count();
            $postsCount = $feedItems->where('kind', 'post')->count();
            $resourceCount = $feedItems->where('kind', 'resource')->count();
            $eventCount = $feedItems->where('kind', 'event')->count();

            $registerContext = $this->communityEventRegisterContext();

            $data = [
                'community' => $community,
                'feedItems' => $feedItems,
                'likedPostIds' => $likedPostIds,
                'adminUser' => $adminUser,
                'allFeedCount' => $feedItems->count(),
                'announcementsCount' => $announcementsCount,
                'postsCount' => $postsCount,
                'eventsCount' => $eventCount,
                'resourcesCount' => $resourceCount,
                'registerMemberId' => $registerContext['registerMemberId'],
                'bookedEventIds' => $registerContext['bookedEventIds'],
            ];
        }elseif($name=="community_event_tab_section"){
            $community = Community::findOrFail($req->community_id);

            $communityEvents = Event::where('community_id', $community->id)
                ->where('status', 1)
                ->where('action_type', 'publish')
                ->where('create_type', 'community_event')
                ->where('end_date', '>=', now())
                ->with([
                    'audiences',
                    'added_by',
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
                'communityEvents' => $communityEvents,
                'allEventsCount' => $communityEvents->count(),
                'onlineEventsCount' => $communityEvents->where('session_format', 'online')->count(),
                'inPersonEventsCount' => $communityEvents->where('session_format', 'in_person')->count(),
                'registerMemberId' => $registerContext['registerMemberId'],
                'bookedEventIds' => $registerContext['bookedEventIds'],
            ];
        }elseif($name=="community_member_tab_section"){

            // status: 0 = Pending; 1 = Approved; 2 = Denied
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
        }elseif($name=="community_admin_tab_section"){
            $community = Community::findOrFail($req->community_id);
            $data = [
                'community' => $community,
            ];
        }elseif($name=="community_about_tab_section"){
            $community = Community::findOrFail($req->community_id);
            $data = [
                'community' => $community,
            ];
        }elseif($name=="community_approval_tab_section"){

            // status: 0 = Pending; 1 = Approved; 2 = Denied
            $community = Community::with(['groupMembers' => function ($q) {
                    $q->where('status', 0)->with('member');
                }])
                ->findOrFail($req->community_id);

            $data = [
                'community' => $community,
            ];
        }elseif($name=="manage_host_tab_list"){

            // Admin host tracker: all sessions (not scoped to a single host member)
            $filterStatus = $req->input('filter_status');
            $statusValue  = $req->input('status_value');

            $isArchiveTab   = $filterStatus === 'archive';
            $isDraftTab     = $filterStatus === 'draft';
            $isApprovalTab  = $filterStatus === 'approval_awaiting';
            $isTypeTab      = in_array($filterStatus, ['event', 'course', 'workshop'], true);

            // Ended / draft status dropdown must not fight the default "active published" scope
            $isEndedStatus  = in_array($statusValue, ['completed', 'cancelled'], true);
            $isDraftStatus  = $statusValue === 'draft';

            $hostEvents = Event::query()
                ->with(['hostMember', 'hostCompany', 'venueCountry'])
                ->withCount('event_reg_members')
                ->withSum('event_reg_members', 'host_fee')
                ->where('status', 1)
                ->whereIn('create_type', ['event', 'course', 'workshop'])

                ->when($req->filled('search_value'), function ($q) use ($req) {
                    $q->where('title', 'like', '%' . $req->search_value . '%');
                })

                // Tabs
                ->when($isTypeTab, function ($q) use ($filterStatus) {
                    $q->where('create_type', $filterStatus);
                })
                ->when($isArchiveTab, function ($q) {
                    $q->where('action_type', 'publish')
                        ->where('end_date', '<', now());
                })
                ->when($isDraftTab, function ($q) {
                    $q->where('action_type', 'draft');
                })
                ->when($isApprovalTab, function ($q) {
                    $q->whereIn('action_type', ['pending', 'updated']);
                })
                ->when($filterStatus === 'paid', function ($q) {
                    $q->where('admission_type', 'paid');
                })

                // Status dropdown
                ->when($statusValue === 'upcoming', function ($q) {
                    $q->where('action_type', 'publish')
                        ->where(function ($status) {
                            $status->whereNull('session_status')->orWhereNotIn('session_status', [2, 3]);
                        })
                        ->where('start_date', '>', now())
                        ->where('end_date', '>', now());
                })
                ->when($statusValue === 'ongoing', function ($q) {
                    $q->where('action_type', 'publish')
                        ->where(function ($status) {
                            $status->whereNull('session_status')->orWhereNotIn('session_status', [2, 3]);
                        })
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now());
                })
                ->when($statusValue === 'completed', function ($q) {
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
                ->when($statusValue === 'cancelled', function ($q) {
                    $q->where('action_type', 'publish')
                        ->where('session_status', 3);
                })
                ->when($isDraftStatus, function ($q) {
                    $q->where('action_type', 'draft');
                })

                // Default for All / Events / Courses / Workshops (+ empty tab):
                // published & not ended — matches researchHostTracker counts
                ->when(
                    ! $isArchiveTab
                    && ! $isDraftTab
                    && ! $isApprovalTab
                    && ! $isEndedStatus
                    && ! $isDraftStatus,
                    function ($q) {
                        $q->where('action_type', 'publish')
                            ->where('end_date', '>', now());
                    }
                )

                ->orderByRaw("
                    CASE
                        WHEN start_date <= NOW() AND end_date >= NOW() THEN 0
                        WHEN start_date > NOW() THEN 1
                        ELSE 2
                    END
                ")
                ->orderBy('start_date', 'asc')
                ->get();

            // Same earnings math as manage-session-details:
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

        }elseif($name=="session_member_list"){

            $user = Auth::guard('admin')->user();

            $event = Event::where('id', $req->event_id)
                // ->where('host_member_id', $user->id)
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

            $hostFeeTotal = (float) SeatReservationMembership::where('event_id', $event->id)->sum('host_fee');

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
                'hostFeeTotal' => $hostFeeTotal,
                'conversationStats' => $conversationStats,
            ];
        }elseif($name=="payouts_approval_table"){

            // 1st audit: paid sessions that have a host member
            $statusFilter = $req->input('status_value', 'all');
            $typeFilter = $req->input('type_value', 'all');
            $sortValue = $req->input('sort_value', 'end_date_desc');

            $payoutSessions = Event::query()
                ->with(['hostMember.host_member'])
                ->withCount('event_reg_members')
                ->withSum('event_reg_members', 'host_fee')
                ->withSum('event_reg_members', 'total_amount')
                ->where('status', 1)
                ->where('action_type', Event::ACTION_PUBLISH)
                ->whereIn('create_type', ['event', 'course', 'workshop'])
                ->where('admission_type', Event::ADMISSION_PAID)
                ->whereNotNull('host_member_id')

                ->when(in_array($typeFilter, ['event', 'course', 'workshop'], true), function ($q) use ($typeFilter) {
                    $q->where('create_type', $typeFilter);
                })

                ->when($statusFilter === 'upcoming', function ($q) {
                    $q->where('start_date', '>', now())
                        ->where('end_date', '>', now());
                })
                ->when($statusFilter === 'pending', function ($q) {
                    $q->where('start_date', '<=', now())
                        ->where('end_date', '>=', now());
                })
                ->when($statusFilter === 'completed', function ($q) {
                    $q->where('end_date', '<', now());
                })

                ->when($sortValue === 'start_date_asc', function ($q) {
                    $q->orderBy('start_date', 'asc')->orderBy('id', 'asc');
                }, function ($q) {
                    $q->orderByDesc('end_date')->orderByDesc('id');
                })
                ->get();

            $hostCodesByUser = HostManagement::whereIn(
                'user_id',
                $payoutSessions->pluck('host_member_id')->filter()->unique()->values()
            )->pluck('host_code', 'user_id');

            $payoutSessions->each(function ($event) use ($hostCodesByUser) {
                // Gross = sum(total_amount); host credit = sum(host_fee); fee = the platform share.
                $gross = (float) ($event->event_reg_members_sum_total_amount ?? 0);
                $hostCredit = (float) ($event->event_reg_members_sum_host_fee ?? 0);

                $event->payout_gross = $gross;
                $event->payout_host_credit = $hostCredit;
                $event->payout_fee = $gross - $hostCredit;
                $event->payout_host_code = $hostCodesByUser->get($event->host_member_id);
            });

            $data['payoutSessions'] = $payoutSessions;
            $data['payoutTotalCredit'] = $payoutSessions->sum('payout_host_credit');
            $data['payoutInvoices'] = PayoutInvoice::whereIn('event_id', $payoutSessions->pluck('id'))
                ->get()
                ->keyBy('event_id');
        }

		else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("research_cafe.cafe_admin.sub_contents.{$name}", $data);

	}

    private function communityEventRegisterContext(): array
    {
        $memberId = null;

        if (Auth::guard('researchcafe')->check()) {
            $memberId = (int) Auth::guard('researchcafe')->id();
        } elseif (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin && !empty($admin->email)) {
                $linked = ResearchCafe::where('email', $admin->email)->first();
                if ($linked) {
                    $memberId = (int) $linked->id;
                }
            }
        }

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
