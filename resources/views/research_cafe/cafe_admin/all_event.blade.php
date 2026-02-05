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

                    <div class="event_box">
                        <div class="uni_box">
                            <div class="left">
                                <div class="inner">
                                    <div class="left_inner">
                                        <img class="img-responsive listFlag" src="{{ asset('web/images/ra-square-logo-blue.png') }}" alt="Logo">
                                    </div>
                                    <div class="right_inner">
                                        <span class="bold_text">Research Admission</span>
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
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <span class="bold_text d-block mb-1">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</span>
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
                                        13 Dec 2025
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Time - </span>
                                        4:45 PM
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Session Format - </span>
                                        Online
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Admission Fees - </span>
                                        £50
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="bold_text">Deadline - </span>
                                        25 Dec 2025
                                        <span class="text-muted mx-1">&bull;</span>
                                        <span class="deadline text-warning">
                                            <i class="fi fi-rr-triangle-warning"></i>
                                            <span>10 Days left</span>
                                        </span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="{{ url('/event-details-new') }}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="event_box">
                        <div class="uni_box">
                            <div class="left">
                                <div class="inner">
                                    <div class="left_inner">
                                        <img class="img-responsive listFlag" src="{{ asset('web/images/ra-square-logo-blue.png') }}" alt="Logo">
                                    </div>
                                    <div class="right_inner">
                                        <span class="bold_text">Research Admission</span>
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
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <span class="bold_text d-block mb-1">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</span>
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
                                        13 Dec 2025
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Time - </span>
                                        4:45 PM
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Session Format - </span>
                                        Online
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Admission Fees - </span>
                                        £50
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="bold_text">Deadline - </span>
                                        25 Dec 2025
                                        <span class="text-muted mx-1">&bull;</span>
                                        <span class="deadline text-warning">
                                            <i class="fi fi-rr-triangle-warning"></i>
                                            <span>10 Days left</span>
                                        </span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="{{ url('/event-details-new') }}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="event_box">
                        <div class="uni_box">
                            <div class="left">
                                <div class="inner">
                                    <div class="left_inner">
                                        <img class="img-responsive listFlag" src="{{ asset('web/images/ra-square-logo-blue.png') }}" alt="Logo">
                                    </div>
                                    <div class="right_inner">
                                        <span class="bold_text">Research Admission</span>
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
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <span class="bold_text d-block mb-1">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</span>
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
                                        13 Dec 2025
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Time - </span>
                                        4:45 PM
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Session Format - </span>
                                        In-Person
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted">Admission Fees - </span>
                                        £50
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex_box project_part">
                            <div class="left">
                                
                            </div>
                            <div class="right">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="bold_text">Deadline - </span>
                                        25 Dec 2025
                                        <span class="text-muted mx-1">&bull;</span>
                                        <span class="deadline text-warning">
                                            <i class="fi fi-rr-triangle-warning"></i>
                                            <span>10 Days left</span>
                                        </span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="{{ url('/event-details-new') }}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 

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