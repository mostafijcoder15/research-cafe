@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Moderator @endpush
@push('css')
<style>
    .line_tbl .light_text .fi{
        position: relative;
        top: .125rem;
        margin-right: .25rem;
    }
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
            <div class="row">
                <div class="col-md-10">
                    <h6 class="page_title">
                        <i class="fi fi-rr-calendar-image"></i>
                        Manage Event
                    </h6>
                </div>
                {{-- <div class="col-md-2 text-end">
                    <a href="{{ ('create-event') }}" type="button" class="btn gen_btn">Create New Event</a>
                </div> --}}
                <div class="col-md-12">
                    <div class="white_box">
                        <div class="radius_tbl_box">
                            <table class="table line_tbl">
                                <thead>
                                    <tr>
                                        <th class="text-center">SL</th>
                                        <th>Event Title</th>
                                        <th>Date Time</th>
                                        <th>Host</th>
                                        <th>Admission Type</th>
                                        <th>Registered</th>
                                        <th class="text-center">Status</th>
                                        {{-- <th class="text-center">Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($upcomingEvents->count() > 0)
                                        @forelse($upcomingEvents as $key=>$event)
                                            <tr>
                                                <td class="text-center">{{ $key+1 }}</td>
                                                <td>
                                                    <a href="{{ url('admin/manage-event/details/'.$event->id) }}" class="bold_text hov_clr d-block">{{ $event->title }}</a>
                                                    @php
                                                        $aud_country = optional($event->audienceCountry)->name;
                                                    @endphp
                                                    @if($event->audience_country == 1000)
                                                        <span class="light_text">
                                                            <i class="fi fi-rr-land-layer-location"></i>
                                                            Any Country
                                                        </span>
                                                        <br>
                                                    @elseif($aud_country)
                                                        <span class="light_text">
                                                            <i class="fi fi-rr-land-layer-location"></i>
                                                            {{ $aud_country }}
                                                        </span>
                                                        <br>
                                                    @endif
                                                    {{-- @if($event->venue_city != '' && $event->venue_country != '')
                                                        <span class="light_text">
                                                            <i class="fi fi-rr-land-layer-location"></i>
                                                            {{ $event->venue_city }}, {{ optional($event->venueCountry)->name ?? '' }}
                                                        </span>
                                                        <br>
                                                    @endif --}}
                                                    @if($event->session_format == 'online')
                                                        <span class="light_text">
                                                            <i class="fi fi-rr-video-camera-alt"></i>
                                                            Online
                                                        </span>
                                                    @elseif($event->session_format == 'in_person')
                                                        <span class="light_text">
                                                            <i class="fi fi-rr-marker"></i>
                                                            In Person
                                                        </span>
                                                    @endif

                                                    @if($event->level == 'beginner')
                                                        <span class="simpl_bdg ms-2">Beginner</span>
                                                    @elseif($event->level == 'intermediate')
                                                        <span class="simpl_bdg ms-2">Intermediate</span>
                                                    @elseif($event->level == 'advanced')
                                                        <span class="simpl_bdg ms-2">Advanced</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $date_time = $event->start_date . ' ' . $event->start_time;
                                                    @endphp

                                                    {{ utc_to_ltz($date_time, 'd M Y, g:i A', local_tz($adminUser)) }}

                                                    <br>
                                                    @php
                                                        $daysRemaining = null;
                                                    @endphp

                                                    @if(!empty($event->registration_deadline))

                                                        @php
                                                            $deadlineDateTime = $event->registration_deadline . ' ' . ($event->registration_deadline_time ?? '23:59:59');

                                                            $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                            $now = \Carbon\Carbon::now();

                                                            $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                                        @endphp

                                                        @if($deadline->isPast())
                                                            <span class="text-danger">Registration closed</span>

                                                        @elseif($daysRemaining == 0)
                                                            <span class="text-info">Deadline is today</span>

                                                        @else
                                                            <span class="text-warning">
                                                                {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                            </span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                {{ $event->host_type == 'member' ? 'Member' : 'Company'}}
                                                </td>
                                                <td>
                                                    <span class="simpl_bdg green_bdg">{{ $event->admission_type == "free" ? "Free" : "Paid"}}</span>
                                                    <br>
                                                    {{ getCurrencyLabel($event->admission_currency ?? '') }} {{ $event->admission_amount ?? ''}}
                                                </td>
                                                <td>
                                                    {{ $event->registration_deadline
                                                        ? \Carbon\Carbon::parse($event->registration_deadline)->format('d-m')
                                                        : '' }}
                                                </td>
                                                <td class="text-center">
                                                    <span class="simpl_bdg green_bdg">Active</span>
                                                </td>
                                                {{-- <td class="text-center">
                                                    <div class="dropdown action_btn custom_drop mx-auto">
                                                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                            <i class="fi fi-rr-menu-dots-vertical"></i>
                                                        </a>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item">Edit</a></li>
                                                            <li><a class="dropdown-item">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="text-center text-danger">No Workshop available</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- <div class="no_info_box">No Event available</div> --}}
                </div>
            </div>


        <div class="row mt-4">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Manage Workshop
                </h6>
            </div>
            {{-- <div class="col-md-2 text-end">
                <a href="{{ ('create-workshop') }}" type="button" class="btn gen_btn">Create New Workshop</a>
            </div> --}}
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Workshop Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    {{-- <th class="text-center">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($upcomingWorkshop) > 0)
                                   @foreach($upcomingWorkshop as $key => $workshop)
                                        <tr>
                                            <td class="text-center">{{ $key+1}}</td>
                                            <td>
                                                <a href="{{ url('admin/manage-workshop/details/'.$workshop->id) }}" class="bold_text hov_clr d-block">{{ $workshop->title }}</a>
                                                @php
                                                    $aud_country = optional($workshop->audienceCountry)->name;
                                                @endphp
                                                @if($workshop->audience_country == 1000)
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        Any Country
                                                    </span>
                                                    <br>
                                                @elseif($aud_country)
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $aud_country }}
                                                    </span>
                                                    <br>
                                                @endif
                                                {{-- @if($workshop->venue_city != '' && $workshop->venue_country != '')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $workshop->venue_city }}, {{ optional($workshop->venueCountry)->name ?? '' }}
                                                    </span>
                                                    <br>
                                                @endif --}}

                                                @if($workshop->session_format == 'online')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-video-camera-alt"></i>
                                                        Online
                                                    </span>
                                                @elseif($workshop->session_format == 'in_person')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In Person
                                                    </span>
                                                @endif
                                                @if($workshop->level == 'beginner')
                                                    <span class="simpl_bdg ms-2">Beginner</span>
                                                @elseif($workshop->level == 'intermediate')
                                                    <span class="simpl_bdg ms-2">Intermediate</span>
                                                @elseif($workshop->level == 'advanced')
                                                    <span class="simpl_bdg ms-2">Advanced</span>
                                                 @endif
                                            </td>
                                            <td>
                                               @php
                                                    $date_time = $workshop->start_date . ' ' . $workshop->start_time;
                                                @endphp

                                                {{ utc_to_ltz($date_time, 'd M Y, g:i A', local_tz($adminUser)) }}

                                                <br>

                                                @php
                                                    $daysRemaining = null;
                                                @endphp

                                                @if(!empty($workshop->registration_deadline))

                                                    @php
                                                        $deadlineDateTime = $workshop->registration_deadline . ' ' . ($workshop->registration_deadline_time ?? '23:59:59');

                                                        $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                        $now = \Carbon\Carbon::now();

                                                        $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                                    @endphp

                                                    @if($deadline->isPast())
                                                        <span class="text-danger">Registration closed</span>

                                                    @elseif($daysRemaining == 0)
                                                        <span class="text-info">Deadline is today</span>

                                                    @else
                                                        <span class="text-warning">
                                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                {{ $workshop->host_type == 'member' ? 'Member' : 'Company'}}
                                            </td>
                                            <td>
                                                <span class="simpl_bdg green_bdg">{{ $workshop->admission_type == "free" ? "Free" : "Paid"}}</span>
                                                <br>
                                                 {{ getCurrencyLabel($workshop->admission_currency ?? '') }} {{ $workshop->admission_amount ?? ''}}
                                            </td>
                                            <td>
                                                {{ $workshop->registration_deadline
                                                    ? \Carbon\Carbon::parse($workshop->registration_deadline)->format('d-m')
                                                    : '' }}
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg green_bdg">Active</span>
                                            </td>
                                            {{-- <td class="text-center">
                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item">Edit</a></li>
                                                        <li><a class="dropdown-item">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td> --}}
                                        </tr>
                                   @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No Workshop available</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Workshop available</div> --}}
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-department"></i>
                    Manage Course
                </h6>
            </div>
            {{-- <div class="col-md-2 text-end">
                <a href="{{ ('create-course') }}" type="button" class="btn gen_btn">Create New Course</a>
            </div> --}}
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Course Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    {{-- <th class="text-center">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($upcomingCourse) > 0)
                                   @foreach($upcomingCourse as $key => $course)
                                        <tr>
                                            <td class="text-center">{{$key+1}}</td>
                                            <td>
                                                <a href="{{ url('admin/manage-workshop/details/'.$course->id) }}" class="bold_text hov_clr d-block">{{ $course->title }}</a>
                                                @php
                                                    $aud_country = optional($course->audienceCountry)->name;
                                                @endphp
                                                @if($course->audience_country == 1000)
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        Any Country
                                                    </span>
                                                    <br>
                                                @elseif($aud_country)
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $aud_country }}
                                                    </span>
                                                    <br>
                                                @endif
                                                {{-- @if($course->venue_city != '' && $course->venue_country != '')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $course->venue_city }}, {{ optional($course->venueCountry)->name ?? '' }}
                                                    </span>
                                                    <br>
                                                @endif --}}

                                                @if($course->session_format == 'online')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-video-camera-alt"></i>
                                                        Online
                                                    </span>
                                                @endif
                                                @if($course->session_format == 'in_person')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In Person
                                                    </span>
                                                @endif
                                                @if($course->level == 'beginner')
                                                    <span class="simpl_bdg ms-2">Beginner</span>
                                                @elseif($course->level == 'intermediate')
                                                    <span class="simpl_bdg ms-2">Intermediate</span>
                                                @elseif($course->level == 'advanced')
                                                    <span class="simpl_bdg ms-2">Advanced</span>
                                                 @endif
                                            </td>
                                            <td>
                                                @php
                                                    $date_time = $course->start_date . ' ' . $course->start_time;
                                                @endphp

                                                {{ utc_to_ltz($date_time, 'd M Y, g:i A', local_tz($adminUser)) }}

                                                <br>

                                                @php
                                                    $daysRemaining = null;
                                                @endphp

                                                @if(!empty($course->registration_deadline))

                                                    @php
                                                        $deadlineDateTime = $course->registration_deadline . ' ' . ($course->registration_deadline_time ?? '23:59:59');

                                                        $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                        $now = \Carbon\Carbon::now();

                                                        $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                                    @endphp

                                                    @if($deadline->isPast())
                                                        <span class="text-danger">Registration closed</span>

                                                    @elseif($daysRemaining == 0)
                                                        <span class="text-info">Deadline is today</span>

                                                    @else
                                                        <span class="text-warning">
                                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                {{ $course->host_type == 'member' ? 'Member' : 'Company'}}
                                            </td>
                                            <td>
                                                <span class="simpl_bdg green_bdg">{{ $course->admission_type == "free" ? "Free" : "Paid"}}</span>
                                                <br>
                                                 {{ getCurrencyLabel($course->admission_currency ?? '') }} {{ $course->admission_amount ?? ''}}
                                            </td>
                                            <td>
                                                {{ $course->registration_deadline
                                                    ? \Carbon\Carbon::parse($course->registration_deadline)->format('d-m')
                                                    : '' }}
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg green_bdg">Active</span>
                                            </td>
                                            {{-- <td class="text-center">
                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item">Edit</a></li>
                                                        <li><a class="dropdown-item">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No Course available</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Course available</div> --}}
            </div>
        </div>
    </div>
</div>
@endsection
