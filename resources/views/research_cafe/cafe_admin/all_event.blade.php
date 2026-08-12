@extends('research_cafe.cafe_admin.layouts.master')
@push('title') All Events @endpush
@push('css')
<style>
    .event_list .flex_item {
        display: flex;
        width: 100%;
        gap: .5rem;
        border: 1px solid #afaad62e;
        padding: .75rem;
        margin-bottom: 1rem;
        border-radius: .375rem;
        background: #fff;
    }
    .event_list .flex_item .left {
        width: 2.05rem;
    }
    .event_list .flex_item .right {
        width: calc(100% - 2.05rem);
        align-self: center;
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .event_list .flex_item .left .fi {
        background: #afaad626;
        width: 2.05rem;
        height: 2.05rem;
        justify-content: center;
        align-items: center;
        display: flex;
        color: #585757;
        border-radius: .375rem;
    }
    /* .event_list .flex_item:hover{
        background: #afaad626;
    } */
    .event_list .flex_item .light_text {
        font-size: .9rem;
        font-weight: 300;
    }
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
    }


    .event_box{
        background: #fff;
        padding: 1.25rem 2rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        border: 1px solid #afaad64a;
        margin-top: 1.5rem;
    }
    .event_box:first-child{
        margin-top: 0;
    }
    .event_box .uni_box{
        display: flex;
        width: 100%;
    }
    .event_box .uni_box .left{
        width: calc(100% - 20rem);
    }
    .event_box .uni_box .right{
        width: 20rem;
        align-self: center;
        text-align: right;
        position: relative;
    }
    .event_box .uni_box .left .inner{
        display: flex;
        width: 100%;
    }
    .event_box .uni_box .left .inner .left_inner{
        width: 4rem;
    }
    .event_box .uni_box .left .inner .right_inner{
        width: calc(100% - 4rem);
    }
    .event_box .uni_box .left .inner .left_inner img{
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .375rem;
        margin-top: .25rem;
    }
    .event_box .uni_box .left .inner .right_inner .bold_text{
        color: rgb(57, 59, 62);
        font-size: 0.9rem;
    }
    .event_box .uni_box .right .uni_logo {
        margin-left: auto;
        position: absolute;
        top: -1rem;
        right: 0rem;
        width: 4rem;
        height: 4rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
    }
    .event_box .uni_box .right .uni_logo img {
        border-radius: .375rem;
    }
    .event_box .flex_box{
        display: flex;
        width: 100%;
        margin-top: .75rem;
        position: relative;
    }
    .event_box .flex_box .left{
        width: 4rem;
    }
    .event_box .flex_box .right{
        width: calc(100% - 4rem);
        border-top: 1px solid #afaad62e;
        padding-top: .5rem;
    }
    .event_box .flex_box .right .bold_text .fi {
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    .event_box .flex_box .right .super_part .fi{
        font-size: .75rem;
        margin-right: .25rem;
        top: .05rem;
        position: relative;
    }
    .event_box .btn.gray {
        background: #e5e4f2 !important;
        color: #50519e !important;
        border-color: #50519e14 !important;
    }
    .event_box .btn.gray:hover {
        background: #fff !important;
    }
    .event_box .flex_box .deadline .fi{
        top: .125rem;
        position: relative;
        margin-right: .25rem;
    }
    .event_box .bold_text {
        font-weight: 600;
        color: #585757;
        font-size: .85rem;
    }
    .event_box .gen_btn_sm {
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.25rem;
        padding: .05rem .5rem;
        font-size: .7rem;
    }
    .event_box .gen_btn_sm:hover {
        background: #fff;
        color: #372580;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    All Events
                </h6>
                <div class="event_list">
                    @if($allEvents->count() > 0)
                        @foreach($allEvents as $event)
                            <div class="event_box">
                                @if($event->host_member_id || $event->host_company_id)
                                    <div class="uni_box">
                                        <div class="left">
                                            <div class="inner">
                                                <div class="left_inner">
                                                    {{-- <img class="img-responsive listFlag" src="{{ asset('web/images/ra-square-logo-blue.png') }}" alt="Logo"> --}}
                                                    @if(!empty($event->host_member_id))
                                                        <div class="icon">
                                                            <i class="fi fi-rr-user"></i>
                                                        </div> 
                                                    @elseif(!empty($event->host_company_id))
                                                        <img 
                                                            src="{{ asset('web/images/ra-square-logo-blue.png') }}"
                                                            class="img-responsive listFlag"
                                                            alt="Company Logo" 
                                                        >
                                                    @endif
                                                </div>
                                                <div class="right_inner"> 
                                                    <span class="bold_text">
                                                        @if(!empty($event->host_member_id))
                                                            {{ optional($event->hostMember)->first_name }}
                                                            {{ optional($event->hostMember)->last_name }}

                                                        {{-- Company Name --}}
                                                        @elseif(!empty($event->host_company_id))
                                                            {{ optional($event->hostCompany)->name }}
                                                        @endif
                                                    </span>
                                                    <br>
                                                    Offered By
                                                </div>
                                            </div>
                                        </div>
                                        <div class="right">
                                            {{-- <div class="uni_logo">
                                                <img class="img-fluid" data-tooltip="er" src="{{ asset('/assets/img/flags/4x3/bd.svg') }}" >
                                            </div> --}}
                                        </div>
                                    </div>
                                @endif
                                <div class="flex_box project_part">
                                    <div class="left">
                                        
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block mb-1">
                                            {{ $event->title }} 
                                        </span>
                                        <span class="super_part me-2" data-tooltip="Professor, University of Nottingham, United Kingdom">
                                            <i class="fi fi-rr-employee-man-alt"></i>
                                            Jemi Anderson
                                        </span>
                                        <span class="super_part" data-tooltip="Consultant, Aston University, United Kingdom">
                                            <i class="fi fi-rr-employee-man-alt"></i>
                                            John Doe
                                        </span>
                                    </div>
                                </div>
                                <div class="flex_box project_part">
                                    <div class="left">
                                        
                                    </div>
                                    <div class="right">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <span class="text-muted">Date - </span>
                                                {{ $event->start_date ?  date('d M Y', strtotime($event->start_date)) : ''}}
                                            </div>
                                            <div class="col-md-3">
                                                @if($event->start_time && $event->end_time)
                                                    <span class="text-muted">Time - </span>
                                                    {{ utc_to_ltz($event->start_time, 'g:i A', local_tz($adminUser)) }} - {{ utc_to_ltz($event->end_time, 'g:i A', local_tz($adminUser)) }}
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                @php 
                                                    $isOnline = $event->session_format == 'online';
                                                    $isInPerson = $event->session_format == 'in_person'; 
                                                @endphp
                                                @if($isOnline || $isInPerson)
                                                    <span class="text-muted">Session Format - </span>
                                                    @if($isOnline)
                                                        Online
                                                    @elseif($isInPerson)
                                                        In Person
                                                    @endif
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <span class="text-muted">Admission Fees - </span>
                                                @if($event->admission_currency && $event->admission_amount)
                                                    {{ getCurrencyLabel($event->admission_currency) }} {{ $event->admission_amount }}
                                                @else
                                                    Free
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex_box project_part">
                                    <div class="left">
                                        
                                    </div>
                                    <div class="right">
                                        <div class="row">
                                            @php 
                                                $now = \Carbon\Carbon::now(); 
                                                $deadlineDateTime = $event->registration_deadline . ' ' . $event->registration_deadline_time; 
                                                $deadline  = \Carbon\Carbon::parse($deadlineDateTime); 
                                                $daysRemaining  = $now->diffInDays($deadline, false);  
                                            @endphp
                                            <div class="col-md-6">
                                                @if($event->registration_deadline_time)
                                                    <span class="bold_text">Deadline - </span>
                                                    {{ $event->registration_deadline ?  date('d M Y', strtotime($event->registration_deadline)) : ''}}
                                                @endif
                                                @if($deadline->isFuture()) 
                                                    <span class="text-muted mx-1">&bull;</span>
                                                    <span class="deadline text-warning">
                                                        <i class="fi fi-rr-triangle-warning"></i>
                                                        {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                    </span>
                                                    
                                                @elseif($deadline->isToday())
                                                    <span class="text-muted mx-1">&bull;</span>
                                                    <span class="deadline text-warning">
                                                        <i class="fi fi-rr-triangle-warning"></i>
                                                        Deadline is today 
                                                    </span>
                                                @else
                                                    <span class="text-muted mx-1">&bull;</span>
                                                    <span class="deadline text-warning">
                                                        <i class="fi fi-rr-triangle-warning"></i>
                                                        Closed 
                                                    </span>
                                                @endif  
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <a href="{{ url('/admin/event/details/'. $event->id) }}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                                    Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        @endforeach
                    @endif 
                    {{-- <div class="flex_item">
                        <div class="left">
                            <i class="fi fi-rr-calendar-image"></i>
                        </div>
                        <div class="right">
                            <div class="bold_text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto, pariatur?</div>
                            <span class="light_text">13 Dec 2025, 4:45 PM</span> <br>
                            <span class="light_text">Online</span>
                        </div>
                    </div>
                    <div class="flex_item">
                        <div class="left">
                            <i class="fi fi-rr-calendar-image"></i>
                        </div>
                        <div class="right">
                            <div class="bold_text">Lorem ipsum dolor sit amet.</div>
                            <span class="light_text">13 Dec 2025, 4:45 PM</span> <br>
                            <span class="light_text">Online</span>
                        </div>
                    </div>
                    <div class="flex_item">
                        <div class="left">
                            <i class="fi fi-rr-calendar-image"></i>
                        </div>
                        <div class="right">
                            <div class="bold_text">Lorem ipsum dolor, sit amet consectetur adipisicing.</div>
                            <span class="light_text">13 Dec 2025, 4:45 PM</span> <br>
                            <span class="light_text">Online</span>
                        </div>
                    </div> --}}
                    {{-- <div class="no_info_box">No Event available</div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection