@extends('research_cafe.cafe_admin.layouts.master')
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
    .details_page .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
        border-bottom: 1px solid #afaad62e;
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
    .details_page .flex_item .left .host_logo{
        width: 2.75rem;
        height: 2.75rem;
        background: #fff;
        padding: .1rem;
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
    .details_page .enroll_btn{
        font-size: .95rem;
        padding: .5rem 2.75rem;
    }
    .details_page .enroll_btn .d-block{
        font-weight: 300;
        font-size: .8rem;
    }
    .details_page .enroll_line span{
        font-weight: 500;
        font-size: .9rem;
    }
    .details_page .details_top{
        background-image: linear-gradient(to bottom, rgb(220 243 249 / 24%) 0%, rgb(251 254 255 / 95%) 0%), url('/web/images/event-1.jpg');
        background-size: cover;
        background-position: center 39%;
    }
    .details_page .details_top .main_title{
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 2rem;
        line-height: 1.25;
    }
    .details_page .details_top .host_logo{
        width: 5.75rem;
        height: 5.75rem;
        align-content: center;
    }
    .details_page .details_top .host_logo img{
        border-radius: .375rem;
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
                    <div class="host_logo">
                        <img src="{{ asset('web/images/P&G_logo.png') }}" class="img-fluid" alt="Logo">
                    </div>
                    <div class="main_title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</div>
                    <div class="row speaker">
                        <div class="col-md-6">
                            <div>
                                <div class="main_line">Instructor</div>
                                <div class="rating_line">
                                    Instructor ratings
                                    <i class="fi fi-rr-info"></i>
                                    <span class="star">
                                        4.8
                                        <i class="fi fi-rr-star"></i>
                                    </span>
                                    <span class="light_text">(3,257 ratings)</span>
                                </div>
                                <div class="flex_item speaker_flex">
                                    <div class="left">
                                        <div class="speaker_img">
                                            <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker">
                                        </div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Jemi Anderson</span>
                                        <span class="d-block">ABC Consultation</span>
                                        <span class="light_text">36 Courses <span class="mx-1">&bull;</span> 2,25,625 learners</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="main_line">Offered By</div>
                            <div class="flex_item host">
                                <div class="left">
                                    <div class="host_logo">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                </div>
                                <div class="right">
                                    <span class="light_text">Hosted By </span>
                                    <span class="bold_text d-block">ABC Consultation</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="button" class="btn gen_btn enroll_btn">
                            Enroll for free
                            <span class="d-block">Starts Dec 10</span>
                        </button>
                        <div class="enroll_line mt-3">
                            <span>603,375</span> already enrolled
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="white_box">
                    {{-- <div class="title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</div> --}}
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-description-alt"></i>
                        Event Description
                    </h6>
                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Unde harum, ipsam quidem quae nisi veniam ipsa necessitatibus voluptate magnam ipsum nesciunt expedita eum voluptas. Autem ut deserunt temporibus natus, repellat quisquam! Provident eveniet sapiente quod assumenda quia sed sit ipsa? Et libero hic ipsum nam tenetur sint, dicta totam ratione!</p>
                    <hr>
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
                        <i class="fi fi-rr-e-learning"></i>
                        Skills you'll gain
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
                    <div class="other_items">
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-calendar-clock"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Date and Time </span>
                                <span class="bold_text d-block">
                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-user"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Suitable For </span>
                                <span class="bold_text d-block">PhD Applicant</span>
                            </div>
                        </div>
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-site-alt"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Online </span>
                                <span class="bold_text d-block">
                                    <a href="javascript:void()" class="join_link" target="__blank">
                                        https://meet.google.com/abc-defg-hij
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-fee-receipt"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Admission Fees </span>
                                <span class="bold_text d-block">£50</span>
                            </div>
                        </div>
                        <div class="flex_item">
                            <div class="left">
                                <i class="fi fi-rr-calendar-exclamation"></i>
                            </div>
                            <div class="right">
                                <span class="light_text">Registration Deadline </span>
                                <span class="bold_text d-block">10 Dec 2025</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="white_box mt-3 speaker">
                    <div class="main_line">Instructor</div>
                    <div class="rating_line">
                        Instructor ratings
                        <i class="fi fi-rr-info"></i>
                        <span class="star">
                            4.8
                            <i class="fi fi-rr-star"></i>
                        </span>
                        <span class="light_text">(3,257 ratings)</span>
                    </div>
                    <div class="flex_item speaker_flex">
                        <div class="left">
                            <div class="speaker_img">
                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker">
                            </div>
                        </div>
                        <div class="right">
                            <span class="bold_text d-block">Jemi Anderson</span>
                            <span class="d-block">ABC Consultation</span>
                            <span class="light_text">36 Courses <span class="mx-1">&bull;</span> 2,25,625 learners</span>
                        </div>
                    </div>
                    <div class="main_line mt-2">Offered By</div>
                    <div class="flex_item host">
                        <div class="left">
                            <div class="host_logo">
                                <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                            </div>
                        </div>
                        <div class="right">
                            <span class="light_text">Hosted By </span>
                            <span class="bold_text d-block">ABC Consultation</span>
                        </div>
                    </div>
                </div>
                <div class="white_box mt-3">
                    <button type="button" class="btn gen_btn enroll_btn">
                        Enroll for free
                        <span class="d-block">Starts Dec 10</span>
                    </button>
                    <div class="enroll_line mt-3">
                        <span>603,375</span> already enrolled
                    </div>
                </div> --}}
                <div class="white_box mt-3">
                    <span class="icon_line d-block">
                        <i class="fi fi-rr-square-info me-1"></i>
                        Available for Bangladeshi members only
                    </span>
                    <span class="icon_line d-block mt-2">
                        <i class="fi fi-rr-introduction me-1"></i>
                        Taught in: Bangla
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection