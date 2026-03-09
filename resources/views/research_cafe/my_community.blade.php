@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .tob_banner{
        display: flex;
        width: 100%;
        gap: 2rem;
        padding: 1.5rem;
        border-radius: .375rem;
        background: #afaad626;
    }
    .tob_banner .left{
        width: calc(100% - 25rem);
    }
    .tob_banner .right{
        width: 25rem;
        align-self: end;
    }
    .tob_banner .left .title{
        font-size: 1.15rem;
        line-height: 1.5;
        font-weight: 600;
        margin-bottom: .75rem;
        color: #50519e;
    }
    .tob_banner .left .title span{
        color: #e55d0d;
    }
    .tob_banner .left p{
        font-size: .85rem;
    }
    .tob_banner .right .counter{
        display: flex;
        gap: 1rem;
        width: fit-content;
        margin-left: auto;
    }
    .tob_banner .right .counter .item{
        background: #fff;
        border-radius: .375rem;
        padding: .75rem;
        color: #50519e;
        text-transform: uppercase;
        font-size: .75rem;
        text-align: center;
        font-weight: 400;
        letter-spacing: .1px;
    }
    .tob_banner .right .counter .item .bold{
        font-weight: 600;
        font-size: 1rem;
    }
    
    .info_box {
        font-size: .8rem;
        display: flex;
        margin-top: 1rem;
        position: relative;
    }
    .info_box.line {
        padding-bottom: 0.75rem;
    }
    .info_box.line:before {
        content: "";
        position: absolute;
        left: 1.5rem;
        bottom: 0;
        height: 0.313rem;
        width: 4rem;
        background-color: #afaad6a8;
    }
    .info_box.line:after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0.125rem;
        height: 0.063rem;
        width: 80%;
        max-width: 15rem;
        background-color: #afaad6a8;
    }
    .info_box.top{
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        background: #ddd2db;
    }
    .info_box .left {
        width: 1.5rem;
        padding-top: .175rem;
    }
    .info_box .left .fi{
        position: relative;
        top: .2rem;
    }
    .info_box .right {
        width: calc(100% - 1.5rem);
        align-self: center;
        line-height: 1.3;
        font-weight: 400;
    }
    .info_box .right .bold_text.text-info {
        margin-top: .15rem;
    }
    .info_box .right .bold_text{
        font-weight: 700;
        color: #737578;
    }
    .community .info_box .left .fi{
        color: #50519e;
    }
    .community .white_box.left.top{
        min-height: 24.35rem;
    }
    .community .left .main_title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
    }
    .community .left .community_item {
        flex-flow: wrap;
        display: flex;
        gap: 1rem;
    }
    .community .left .community_item .community_flex {
        display: flex;
        gap: .75rem;
        border: 1px solid #afaad66b;
        padding: .75rem 1rem .5rem;
        border-radius: .375rem;
        /* background: #afaad626; */
        /* width: calc(51% - 1rem); */
        width: 100%;
        position: relative;
    }
    .community .left .community_item .community_flex:last-child {
        /* border-bottom: none;
        padding-bottom: 0; */
    }
    .community .left .community_item .community_flex:first-child {
        /* margin-top: 1rem; */
    }
    .community .left .community_item .community_flex .left {
        width: 3rem;
    }
    .community .left .community_item .community_flex .right {
        width: calc(100% - 3rem);
    }
    .community .left .community_item .community_flex .left img {
        width: 2.5rem;
        border-radius: .375rem;
        margin-top: 0.25rem;
    }
    .community .left .community_item .community_flex .right .name {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .25rem;
    }
    .community .left .bold_line {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .75rem;
    }
    .community .left .community_item .community_flex .right .line_item {
        /* padding-bottom: .15rem; */
        color: #737578;
        font-size: .825rem;
    }
    .community .left .community_item .community_flex .right .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .left .community_item .community_flex .right .line_item .bold {
        font-weight: 500;
        font-size: .825rem;
    }
    .community .left .community_item .community_flex .gen_btn_sm {
        position: absolute;
        right: 1rem;
    }
    .community .left .community_item.already .community_flex {
        /* background: #afaad626;
        border: none; */
    }
    .community .left .launch_community p {
        font-weight: 500;
        font-size: .825rem;
        color: #737578;
    }

    /* .community .right .community_boxes {
        height: 18.5rem;
    }
    .community .right .community_boxes .community_box {
        display: flex;
        gap: .5rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #afaad66b;
        padding-bottom: 1rem;
    }
    .community .right .community_boxes .community_box:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    .community .right .community_boxes .community_box:first-child {
        /* margin-top: 2rem; */
    }
    .community .right .community_boxes .community_box .left {
        width: 2rem;
    }
    .community .right .community_boxes .community_box .left img {
        width: 1.75rem;
        margin-top: .2rem;
        border-radius: .375rem;
    }
    .community .right .community_boxes .community_box .right {
        width: calc(100% - 3rem);
    }
    .community .right .community_boxes .community_box .right .line_item {
        padding-bottom: .15rem;
        color: #737578;
        font-size: .825rem;
    }
    .community .right .community_boxes .community_box .right .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .right .community_boxes .community_box .right .line_item .bold {
        font-size: .825rem;
    } */
    .community .right .research_freelance{
        position: relative;
    }
    .community .right .research_freelance, .community .right .research_intern{
        padding: 1rem;
        border-radius: 0.375rem;
        background: #17a2b81a;
        min-height: 9rem;
        background: linear-gradient(180deg, #e5e4f2 0%, #fafafe 100%);
    }
    .community .right .research_freelance p, .community .right .research_intern p{
        font-size: .8rem;
    }
    .community .right .research_freelance .exclusive_line{
        font-size: .8rem;
    }
    .community .right .research_freelance .exclusive_line .fi{
        position: relative;
        top: .15rem;
        color: #737578;
        margin-right: .5rem;
    }
    .community .right .soon_bdg {
        background: #fff;
        color: #372580;
        border: 1px solid #58499385;
        border-radius: 0.25rem;
        padding: 0.1rem .5rem 0.2rem;
        font-size: .7rem;
        font-weight: 600;
    }
    .community .right .research_freelance .freelance_logo, .community .right .research_intern .intern_logo{
        width: 9.35rem;
    }
    .community .right .research_freelance .freelance_logo img, .community .right .research_intern .intern_logo img{
        width: 100%;
    }

    .community .left.browse_more{
        /* background: #f3f2f9;
        border: 1px solid #d6d3eb; */
    }
    .community .left.browse_more .community_item .community_item_flex{
        width: calc(33.8% - 1rem);
        border: 1px solid #afaad66b;
        padding: .75rem 1rem .5rem;
        border-radius: .375rem;
    }
    .community .left.browse_more .community_item .community_flex{
        gap: .5rem;
        border: none;
        padding: 0;
    }
    .community .left.browse_more .community_item .community_flex .left{
        width: 2rem;
    }
    .community .left.browse_more .community_item .community_flex .left img{
        width: 1.75rem;
        margin-top: .2rem;
    }
    .community .left.browse_more .community_item .community_flex .gen_btn_sm{
        right: 0;
    }
    .community .left.browse_more .community_item p{
        font-size: .85rem;
        color: #737578;
    }
    .community .left.browse_more .community_item .community_item_flex .gen_btn_sm{
        float: right;
    }
    .community .left.browse_more .text_btn{
        font-weight: 600;
        color: #50519e;
        font-size: .9rem;
    }
    .community .left.browse_more .text_btn:hover{
        color: #f57629;
    }
    .community .left.browse_more .text_btn .fi{
        position: relative;
        top: .2rem;
    }
    .community .left.browse_more .info_box.line:before{
        display: none;
    }
    .community .left.browse_more .info_box.line:after{
        display: none;
    }

    .community .left .community_item.our_community {
        border: 1px solid #afaad66b;
        padding: .75rem 1rem;
        border-radius: .375rem;
        display: revert;
    }
    .community .left .community_item.our_community .community_flex {
        border: none;
        padding: 0;
        border-radius: none;
    }
    .community .left .community_item.our_community .extra_info{
        border-top: 1px solid #afaad647;
        padding: .75rem 0;
        margin-top: .75rem;
        width: 100%;
        display: flex;
        gap: 2rem;
        flex-flow: wrap;
    }
    .community .left .community_item.our_community .extra_info .line_item {
        /* padding-bottom: .15rem; */
        color: #737578;
        font-size: .825rem;
    }
    .community .left .community_item.our_community .extra_info .line_item .fi {
        position: relative;
        top: 0.09rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .left .community_item.our_community .extra_info .line_item .bold {
        font-weight: 700;
        font-size: .825rem;
        color: #4e4d4d;
    }
    .community .left .community_item.our_community .next_event{
        border-top: 1px solid #afaad647;
        padding-top: .75rem;
        width: 100%;
    }
    .community .left .community_item.our_community .next_event .event-card{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:.5rem .75rem;
        border-radius:10px;
        border:1px solid #e5e7eb;
        background:#f5f4fb;
    }
    .community .left .community_item.our_community .next_event .event-card .event-left{
        display:flex;
        align-items:flex-start;
        gap:12px;
    }
    .community .left .community_item.our_community .next_event .event-card .event-dot{
        width:10px;
        height:10px;
        background:#50519e;
        border-radius:50%;
        margin-top:.5rem;
    }
    .community .left .community_item.our_community .next_event .event-card .event-date{
        color: #737578;
        font-size: .785rem;
    }
    .community .left .community_item.our_community .next_event .event-card .event-type{
        color: #737578;
        font-weight: 300;
        font-size: .8rem;
    }
    .community .left .community_item.our_community .next_event .event-card .event-type .fi{
        position: relative;
        top: .15rem;
        font-size: .85rem;
        margin-right: .25rem;
    }
    .community .left .community_item.our_community .next_event .event-card .event-btn{
        background: #fff;
        color: #372580;
        border: 1px solid #58499385;
        border-radius: 0.25rem;
        padding: 0.1rem .5rem 0.2rem;
        font-size: .7rem;
        font-weight: 600;
    }
    .community .left .community_item.our_community .next_event .event-card .event-btn:hover{
        background:#f3f4f6;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">

                <div class="tob_banner mb-4">
                    <div class="left">
                        <div class="title">Research Café <span>Communities</span></div>
                        <p class="mb-0 light_text">Research Café Communities bring people together to learn and strengthen research skills. Members share knowledge, practice together, and support one another’s growth. It’s a space for curiosity, collaboration, and collective learning.</p>
                    </div>
                    <div class="right">
                        <div class="counter">
                            <div class="item">
                                <div class="bold">24+</div>
                                Communities
                            </div>
                            <div class="item">
                                <div class="bold">1.2k</div>
                                Members
                            </div>
                            <div class="item">
                                <div class="bold">18</div>
                                Events this Month
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="info_box mb-4 top">
                    <div class="left">
                        <i class="fi fi-rr-network-user"></i>
                    </div>
                    <div class="right">
                        <h6 class="page_title mb-2">
                            Research Café Communities
                        </h6>
                        <p class="mb-0">Research Café Communities bring people together to learn and strengthen research skills. Members share knowledge, practice together, and support one another’s growth. It’s a space for curiosity, collaboration, and collective learning.</p>
                    </div>
                </div> --}}
                <div class="row community">
                    <div class="col-md-8">
                        <div class="white_box left top">
                            {{-- <div class="main_title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</div> --}}
                            <div class="info_box line mb-4 mt-0">
                                <div class="left">
                                    <i class="fi fi-rr-population-globe"></i>
                                </div>
                                <div class="right">
                                    <h6 class="white_box_title mb-1">
                                        Our community in your country
                                    </h6>
                                    <p class="mb-0">Join members in your country who are learning, sharing, and growing their research skills together.</p>
                                </div>
                            </div>
                            {{-- <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-population-globe"></i>
                                Join our Community in your country
                            </h6> --}}
                            <div class="community_item our_community">
                                <div class="community_flex">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">UK Community</a>
                                        <div class="line_item">
                                            <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                            <span class="bold">Birmingham, United Kingdom</span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn gen_btn_sm">Request to Join</button>
                                </div>
                                <div class="extra_info">
                                    <div class="line_item">
                                        <i class="fi fi-rr-user"></i>
                                        <span class="bold">06</span> Members
                                    </div>
                                    <div class="line_item">
                                        <i class="fi fi-rr-calendar-image"></i>
                                        <span class="bold">1</span> upcoming event
                                    </div>
                                    <div class="line_item">
                                        <i class="fi fi-rr-clock-five"></i>
                                        Last Active <span class="bold">2 days ago</span>
                                    </div>
                                    <div class="line_item">
                                        <i class="fi fi-rr-map-marker-check"></i>
                                        Est <span class="bold">2023</span>
                                    </div>
                                </div>
                                <div class="next_event">
                                    <div class="event-card">
                                        <div class="event-left">
                                            <span class="event-dot"></span>
                                            <div class="event-info">
                                                <div class="event-title">
                                                    <span class="bold_text">Next Event: Research Methods Workshop</span>
                                                    <span class="event-date">— Friday 28 Feb, 6:00 PM GMT</span>
                                                </div>
                                                <div class="event-type">
                                                    <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                                    Online
                                                </div>
                                            </div>
                                        </div>
                                        <button class="event-btn">View Details</button>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="info_box line mb-4 mt-4">
                                <div class="left">
                                    <i class="fi fi-rr-users-medical"></i>
                                </div>
                                <div class="right">
                                    <h6 class="white_box_title mb-1">
                                        We're already on your campus - Join us!
                                    </h6>
                                    <p class="mb-0">Learn research skills, meet like-minded students, and grow together — right here on your campus.</p>
                                </div>
                            </div>
                            <div class="community_item already">
                                <div class="community_flex">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">University of Applied Sciences</a>
                                        <div class="line_item">
                                            <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                            <span class="bold">Lankaran, Azerbaijan</span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn gen_btn_sm">Request to Join</button>
                                </div>
                            </div> --}}
                            <div class="info_box line mb-4 mt-4">
                                <div class="left">
                                    <i class="fi fi-rr-users-medical"></i>
                                </div>
                                <div class="right">
                                    <h6 class="white_box_title mb-1">
                                        Launch your campus community with us
                                    </h6>
                                    <p class="mb-0">Learn research skills, meet like-minded students, and grow together — right here on your campus.</p>
                                </div>
                            </div>
                            <div class="launch_community">
                                <p class="mb-2">We invite you to bring our platform to your campus and build a vibrant community of learners. Our team will provide full support, including resources and expertise, to help you succeed.</p>
                                <p class="mb-0">To get started, simply gather a group of 10 students who are eager to develop research skills, and we will guide you every step of the way. Contact us to explore how we can collaborate and bring this initiative to your campus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white_box right">
                            <div class="research_freelance">
                                <div class="freelance_logo">
                                    <img src="{{ asset('/web/images/ra-freelance-logo-text.png') }}" class="logo-light-mode" alt="">
                                </div>
                                <p class="my-2">We are launching freelance opportunities for qualified professionals seeking part-time or full-time research assignments, available exclusively to Research Café Members.</p>
                                <span class="soon_bdg">Launching Soon</span>
                            </div>
                            <div class="research_intern mt-4">
                                <div class="intern_logo">
                                    <img src="{{ asset('/web/images/ra-intern-logo-text.png') }}" class="logo-light-mode" alt="">
                                </div>
                                <p class="my-2">3-Month Internships with PhD Mentors — For Research Café Members Only.</p>
                                <span class="soon_bdg">Coming Soon</span>
                            </div>
                            {{-- <div class="community_boxes scroll_bar">
                                <div class="community_box">
                                    <div class="left">
                                        <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <a href="javascript:void()" class="bold_text mb-1 d-block hov_clr">UK Community</a>
                                        <div class="line_item">
                                            <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                            <span class="bold">06</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="community_box">
                                    <div class="left">
                                        <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <a href="javascript:void()" class="bold_text mb-1 d-block hov_clr">Azerbaijan Community</a>
                                        <div class="line_item">
                                            <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                            <span class="bold">06</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="community_box">
                                    <div class="left">
                                        <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <a href="javascript:void()" class="bold_text mb-1 d-block hov_clr">Austria Community</a>
                                        <div class="line_item">
                                            <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                            <span class="bold">06</span>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="white_box left browse_more">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="info_box line mb-2 mt-0">
                                        <div class="left">
                                            <i class="fi fi-rr-globe-user"></i>
                                        </div>
                                        <div class="right">
                                            <h6 class="white_box_title mb-1">
                                                Browse other community
                                            </h6>
                                            <p class="mb-0">Browse other Research Café communities to learn, practice, and advance your research skills.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="javascript:void()" type="button" class="text_btn mb-3">
                                        View More
                                        <i class="fi fi-rr-arrow-small-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="community_item">
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Research Café - UK Community</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                <span class="bold">06 Members</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Azerbaijan Community</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                <span class="bold">06 Members</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Austria Community</a>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="line_item">
                                                        <i class="fi fi-rr-user"></i>
                                                        <span class="bold">06 Members</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 ps-0">
                                                    <div class="line_item">
                                                        <i class="fi fi-rr-calendar-image" data-tooltip="Event"></i>
                                                        <span class="bold">1 upcoming event</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Research Café - UK Community</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                <span class="bold">06 Members</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Research Café - UK Community</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                <span class="bold">06 Members</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                                <div class="community_item_flex">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Research Café - UK Community</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                <span class="bold">06 Members</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Officiis cupiditate vel explicabo non natus odit nostrum architecto tempora aliquam ad!</p>
                                    <button type="button" class="btn gen_btn_sm">Join</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection