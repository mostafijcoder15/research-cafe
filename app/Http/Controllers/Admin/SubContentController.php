<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\ResearchCafe;
use App\Models\Event;
use App\Models\SeatReservationMembership;
use App\Models\Community;
use App\Models\HostManagement;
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
                $q->where('action_type', Event::ACTION_PUBLISH);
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
                $q->where('action_type', Event::ACTION_PUBLISH);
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
                $q->where('action_type', Event::ACTION_PUBLISH);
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

            $registeredHostMember = HostManagement::with('user') // relation to ResearchCafe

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
        }elseif($name=="community_feed_tab_section"){
            $community = Community::findOrFail($req->community_id);
            $data = [
                'community' => $community,
            ];
        }elseif($name=="community_event_tab_section"){
            $community = Community::findOrFail($req->community_id);
            $data = [
                'community' => $community,
            ];
        }elseif($name=="community_member_tab_section"){
            $community = Community::findOrFail($req->community_id);
            $members = ResearchCafe::where('community_status', 'approve')->get();

            $data = [
                'community'=> $community,
                'members'  => $members,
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

            $community = Community::findOrFail($req->community_id);

            $leaderIds = collect([
                $community->advisor_id,
                $community->ambassador_id,
                $community->secretary_id,
            ])
            ->filter()
            ->unique()
            ->values()
            ->toArray();

            $waitingMembers = ResearchCafe::whereNotIn('id', $leaderIds)
                ->where('community_status', 'pending')
                ->get();

            $data = [
                'community'      => $community,
                'waitingMembers' => $waitingMembers,
            ];
        }

		else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("research_cafe.cafe_admin.sub_contents.{$name}", $data);

	}
}
