@extends('research_cafe.layouts.master')
@push('title') Manage Event @endpush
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
            <div class="col-md-2 text-end">
                <a href="{{ ('create-event') }}" type="button" class="btn gen_btn">Create New Event</a>
            </div>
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
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($events) > 0)
                                   @foreach($events as $key => $event)
                                        <tr>
                                            <td class="text-center">{{ $page_sl->sl($key)}}</td>
                                            <td>
                                                <a href="{{ url('manage-event-details') }}" class="bold_text hov_clr d-block">{{ $event->title }}</a>
                                                <span class="light_text">
                                                    <i class="fi fi-rr-land-layer-location"></i> 
                                                    Dhaka, Bangladesh
                                                </span> <br>
                                                @if($event->session_format == 'online')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-video-camera-alt"></i>
                                                        Online
                                                    </span>
                                                @endif
                                                @if($event->session_format == 'in_person')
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
                                                13 Dec 2025, 4:45 PM
                                                <br>
                                                <span class="text-warning">7 days left</span>
                                            </td>
                                            <td>
                                                {{ $event->host_type == 'member' ? 'Member' : 'Company'}}
                                            </td>
                                            <td>
                                                <span class="simpl_bdg green_bdg">{{ $event->admission_type == "free" ? "Free" : "Paid"}}</span> 
                                                <br>
                                                 {{ $event->admission_currency ?? ''}} {{ $event->admission_amount ?? ''}}
                                            </td>
                                            <td>
                                                {{ date('d-m', strtotime($event->registration_deadline)) }}
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg green_bdg">Active</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ url('/admin/event/edit/'.$event->id)}}" class="dropdown-item">Edit</a></li>
                                                        <li><a class="dropdown-item">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr> 
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No data found!</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="no_info_box">{{ $events->appends(request()->all())->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection