@extends('research_cafe.layouts.master')
@push('title') Event Details @endpush
@push('css')
<style>
    .details_page .white_box .title{
        font-size: 1.25rem;
        font-weight: 600;
        color: #50519e;
        margin-bottom: .5rem;
        line-height: 1.25;
    }
    .details_page .white_box .icon_line .fi{
        top: .125rem;
        position: relative;
    }
    .details_page .white_box .icon_line span{
        font-weight: 400;
    }
    .details_page .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
        /* border-bottom: 1px solid #afaad62e; */
        padding: .75rem 0;
    }
    .details_page .flex_item:last-child{
        border-bottom: none;
        padding-bottom: 0;
    }
    .details_page .flex_item:first-child{
        padding-top: 0;
    }
    .details_page .flex_item .left{
        width: 2rem;
    }
    .details_page .flex_item .right{
        width: calc(100% - 2rem);
    }
    .details_page .flex_item .left .fi{
        background: #afaad626;
        font-size: .85rem;
        width: 1.75rem;
        height: 1.75rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 30px;
        color: #50519e;
        display: block;
        margin-top: 0.25rem;
    }
    .details_page .flex_item .right .bold_text{
        font-size: .825rem;
    }
    .details_page .flex_item.host{
        padding: 0;
        border-bottom: none;
        margin-bottom: 1rem;
    }
    .details_page .flex_item.host .left{
        width: 3rem;
    }
    .details_page .flex_item.host .right{
        width: calc(100% - 3rem);
        align-self: center;
    }
    .details_page .flex_item.host .right .bold_text {
        /* color: #d3d0d0; */
    }
    .details_page .flex_item .left .host_logo{
        width: 2.75rem;
        height: 2.75rem;
        background: transparent;
        padding: 0;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
        margin-top: 0.25rem;
    }
    .details_page .flex_item .left .host_logo img{
        border-radius: .375rem;
    }
    .details_page .speaker .main_line{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .25rem;
    }
    .details_page .speaker .rating_line .star{
        font-weight: 500;
        font-size: .95rem;
        margin-left: 1rem;
        margin-right: .5rem;
    }
    .details_page .speaker .rating_line .fi{
        top: .1rem;
        position: relative;
        font-size: .75rem;
        color: blue;
        margin-left: .2rem;
    }
    .details_page .speaker .rating_line .star .fi{
        top: .025rem;
        font-size: .7rem;
    }
    .details_page .flex_item.speaker_flex .left{
        width: 3rem;
    }
    .details_page .flex_item.speaker_flex .right{
        width: calc(100% - 3rem);
        align-self: center;
    }
    .details_page .flex_item.speaker_flex .left .speaker_img{
        width: 2.75rem;
        height: 2.75rem;
        background: #fff;
        padding: .1rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
        margin-top: 0.25rem;
    }
    .details_page .flex_item.speaker_flex .left .speaker_img img{
        border-radius: .375rem;
    }
    .details_page .flex_item.speaker_flex{
        border-bottom: 1px solid #afaad62e;
        padding-bottom: .75rem;
        margin-bottom: .5rem;
    }
    .details_page .speaker .item_outer{
        border: 1px solid #afaad652;
        padding: .75rem;
        border-radius: .375rem;
        margin: 1.5rem 0;
    }
    .details_page .speaker .item_outer p{
        margin-bottom: 0;
    }
    .details_page .speaker .item_outer:last-child{
        margin-bottom: 0;
    }
    .details_page .tick_box{
        display: flex;
        width: 100%;
        gap: .25rem;
    }
    .details_page .tick_box .left{
        width: 2rem;
    }
    .details_page .tick_box .left .fi{
        font-size: .85rem;
        width: 1.75rem;
        height: 1.75rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 30px;
        color: #50519e;
        display: block;
        margin-top: 0.15rem;
    }
    .details_page .tick_box .right{
        width: calc(100% - 2rem);
    }
    .details_page .skill_box .simpl_bdg{
        margin: 0 .5rem .5rem 0;
    }
    .details_page .bullet_item{
        list-style-type: none;
        padding-left: 1.25rem;
    }
    .details_page .bullet_item li{
        position: relative;
        line-height: 1.75;
    }
    .details_page .bullet_item li:before{
        content: "";
        position: absolute;
        left: -1.25rem;
        top: 0.65em;
        border-radius: 0.15rem;
        width: .5rem;
        height: .5rem;
        background: #ddd2db;
    }
    .details_page .ul_item{
        list-style-type: none;
        padding-left: 0;
    }
    .details_page .ul_item li {
        border-bottom: 1px solid #afaad62e;
        padding: .75rem 0;
    }
    .details_page .ul_item li:first-child {
        padding-top: 0;
    }
    .details_page .ul_item li:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }
    .details_page .ul_item .main {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .details_page hr{
        background-color: #afaad6d1;
        margin: 1.5rem 0;
    }
    .details_page .reserve_btn_box{
        border: 1px solid #afaad652;
        border-radius: .375rem;
    }
    .details_page .reserve_btn_box .btn_bottom{
        padding: .75rem;
        text-align: center;
    }
    .details_page .reserve_btn_box .btn_bottom span{
        font-weight: 500;
        font-size: .9rem;
    }
    .details_page .reserve_btn_box .reserve_btn{
        font-size: .95rem;
        padding: 1rem;
        width: 100%;
        /* border-bottom-left-radius: 0;
        border-bottom-right-radius: 0; */
    }
    .details_page .enroll_line span{
        font-weight: 500;
        font-size: .9rem;
    }
    .details_page .details_top{
        /* background-image: url('web/images/event-bg.png');
        background-size: cover;
        background-position: center 100%;
        background-repeat: no-repeat;
        color: #d3d0d0; */

        /* background: #ddd2db36;
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; */
        background: linear-gradient(180deg, #fafafe 30%, #ddd2db 70%);
    }
    .details_page .details_top .main_title{
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
    }
    .details_page .details_top .light_text{
        color: #8f9193;
    }
    .details_page .details_top .bottom .flex_item{
        padding: .75rem;
        background: #afaad626;
        border-radius: 0.375rem;
    }
    .details_page .details_top .bottom .flex_item .left .fi{
        background: #fff;
    }
    .details_page .details_top .type_bdg{
        position: absolute;
        top: -.75rem;
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
        right: 2rem;
        color: #161c2d;
    }
    /* .details_page .details_top .speaker{
        align-self: end;
    } */
     .details_page .details_top .right_info{
        border: 1px solid #afaad652;
        border-radius: .375rem;
        padding: 1.5rem;
     }
     .details_page .details_top .right_info .item{
        padding-bottom: .5rem;
     }
     .details_page .details_top .right_info .item:last-child{
        padding-bottom: 0;
     }
     .details_page .details_top .right_info .item .fi{
        position: relative;
        top: 0.15rem;
        margin-right: .75rem;
     }
     .details_page .details_top .right_info .item .bold{
        font-weight: 500;
        font-size: .85rem;
     }
     .details_page .details_top .bottom_row .col-md-4{
        align-self: center;
     }
    
</style>
@endpush
@section('content')
<div class="row details_page">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="javascript:void()">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void()">Page Name</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Event Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12 mb-4">
                <div class="details_top white_box">
                    <span class="simpl_bdg type_bdg">Event</span>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="main_title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</div>
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic velit libero, eius veritatis quidem explicabo sunt harum incidunt aut eaque corrupti asperiores et voluptatum a!</p>
                            <div class="light_text mt-3">Event Details</div>
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt nihil aliquam deserunt ut dolore quidem id est neque, voluptatum maiores amet facilis repellendus totam porro eius architecto ea eveniet libero veniam quaerat nostrum cumque error doloremque repellat. Quod veniam optio corrupti, voluptate molestias facere, recusandae veritatis obcaecati laboriosam, dolore ipsum!</p>
                        </div>
                        <div class="col-md-4 speaker">
                            <div class="right_info">
                                <div class="flex_item host mb-4">
                                    <div class="left">
                                        <div class="host_logo">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                    </div>
                                    <div class="right">
                                        <span class="light_text">Event By </span>
                                        <span class="bold_text d-block">Research Admission</span>
                                    </div>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-calendar"></i>
                                    Date: <span class="bold">13 Dec 2025</span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-clock"></i>
                                    Time: <span class="bold">4:45 PM</span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-video-camera-alt"></i>
                                    Session Format: <span class="bold">Online</span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-fee-receipt"></i>
                                    Admission Fees: <span class="bold">£50</span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-calendar-exclamation"></i>
                                    Deadline: <span class="bold">10 Days left</span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-duration-alt"></i>
                                    Session Duration: <span class="bold">60 minutes</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 bottom_row">
                        <div class="col-md-4">
                            <span class="icon_line d-block mb-1">
                                <i class="fi fi-rr-shield-trust me-1"></i>
                                <span>Language:</span> English, Bangla
                            </span>
                            <span class="icon_line d-block">
                                <i class="fi fi-rr-shield-trust me-1"></i>
                                <span>Suitable for:</span> PhD Applicant
                            </span>
                        </div>
                        <div class="col-md-4">
                            <span class="icon_line d-block mb-1">
                                <i class="fi fi-rr-shield-trust me-1"></i>
                                Certificate after completion
                            </span>
                            <span class="icon_line d-block">
                                <i class="fi fi-rr-shield-trust me-1"></i>
                                <span>Level:</span> Beginner
                            </span>
                        </div>
                        <div class="col-md-4">
                            <div class="reserve_btn_box">
                                <a href="{{ url('reserve-a-seat') }}" type="button" class="btn gen_btn reserve_btn">
                                    Reserve a Seat
                                </a>
                                {{-- <div class="btn_bottom">
                                    <span>Deadline</span> <br>
                                    10 Days left
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="row mt-4 bottom">
                        <div class="col-md-3">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-calendar"></i>
                                </div>
                                <div class="right">
                                    <span class="light_text">Date </span>
                                    <span class="bold_text d-block">
                                        <span class="light_text">13 Dec 2025</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-clock"></i>
                                </div>
                                <div class="right">
                                    <span class="light_text">Time </span>
                                    <span class="bold_text d-block">
                                        <span class="light_text">4:45 PM</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-video-camera-alt"></i>
                                </div>
                                <div class="right">
                                    <span class="light_text">Session Format </span>
                                    <span class="bold_text d-block">
                                        <span class="light_text">Online</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-fee-receipt"></i>
                                </div>
                                <div class="right">
                                    <span class="light_text">Admission Fees </span>
                                    <span class="bold_text d-block">£50</span>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="col-md-8">
                <div class="white_box">
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-e-learning"></i>
                        What you'll learn
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="tick_box">
                                <div class="left">
                                    <i class="fi fi-rr-check"></i>
                                </div>
                                <div class="right">
                                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis sunt quidem quaerat accusantium saepe pariatur.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="tick_box">
                                <div class="left">
                                    <i class="fi fi-rr-check"></i>
                                </div>
                                <div class="right">
                                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis sunt quidem quaerat accusantium saepe pariatur.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tick_box">
                                <div class="left">
                                    <i class="fi fi-rr-check"></i>
                                </div>
                                <div class="right">
                                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis sunt quidem quaerat accusantium saepe pariatur.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tick_box">
                                <div class="left">
                                    <i class="fi fi-rr-check"></i>
                                </div>
                                <div class="right">
                                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis sunt quidem quaerat accusantium saepe pariatur.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-skill-alt"></i>
                        Skills you'll gain
                    </h6>
                    <div class="skill_box">
                        <span class="simpl_bdg">Statistical Analysis</span>
                        <span class="simpl_bdg">Data Wrangling</span>
                        <span class="simpl_bdg">Data Pipelines</span>
                        <span class="simpl_bdg">Data Analysis</span>
                        <span class="simpl_bdg">Predective Modeling</span>
                        <span class="simpl_bdg">Data Cleansing</span>
                        <span class="simpl_bdg">Data-Driven Decision Making</span>
                        <a href="javascript:void()">View all skills</a>
                    </div>
                    <hr>
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-clip-file"></i>
                        Requirements
                    </h6>
                    <ul class="bullet_item">
                        <li>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque sunt ipsam ullam ab suscipit nobis.</li>
                        <li>Lorem ipsum dolor sit amet.</li>
                        <li>Lorem ipsum dolor sit, amet consectetur adipisicing elit. In!</li>
                    </ul>
                    <hr>
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-time-fast"></i>
                        Session Breakdown
                    </h6>
                    <ul class="ul_item">
                        <li>
                            <div class="main">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium, rem?</div>
                            <span class="light_text">1 hour to complete</span>
                        </li>
                        <li>
                            <div class="main">Lorem ipsum dolor sit amet.</div>
                            <span class="light_text">2 hour to complete</span>
                        </li>
                        <li>
                            <div class="main">Lorem, ipsum dolor sit amet consectetur adipisicing.</div>
                            <span class="light_text">1 hour to complete</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="white_box">
                    {{-- <div class="reserve_btn_box">
                        <button type="button" class="btn gen_btn reserve_btn">
                            Reserve a Seat
                        </button>
                        <div class="btn_bottom">
                            <span>Deadline</span> <br>
                            10 Days left
                        </div>
                    </div> --}}
                    <div class="speaker">
                        <h6 class="white_box_title">
                            <i class="fi fi-rr-user-speaking"></i>
                            Session Speakers
                        </h6>
                        {{-- <div class="main_line">Session Speakers</div> --}}
                        <div class="item_outer">
                            <div class="flex_item speaker_flex">
                                <div class="left">
                                    <div class="speaker_img">
                                        <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker">
                                    </div>
                                </div>
                                <div class="right">
                                    <span class="bold_text d-block">Jemi Anderson</span>
                                    <span class="light_text">Professor, University of Nottingham, United Kingdom</span>
                                    {{-- <span class="d-block">University of Nottingham</span>
                                    <span class="d-block">United Kingdom</span> --}}
                                </div>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
                        </div>
                        <div class="item_outer">
                            <div class="flex_item speaker_flex">
                                <div class="left">
                                    <div class="speaker_img">
                                        <img src="{{ asset('web/images/male.png') }}" class="img-fluid" alt="Speaker">
                                    </div>
                                </div>
                                <div class="right">
                                    <span class="bold_text d-block">John Doe</span>
                                    <span class="light_text">Consultant, Aston University, United Kingdom</span>
                                    {{-- <span class="d-block">Aston University</span>
                                    <span class="d-block">United Kingdom</span> --}}
                                </div>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
                        </div>
                    </div>
                    {{-- <div class="other_items mt-4">
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-site-alt"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Vennue / Session Link </span>
                                <span class="bold_text d-block">
                                    <a href="javascript:void()" class="join_link" target="__blank">
                                        https://meet.google.com/abc-defg-hij
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection