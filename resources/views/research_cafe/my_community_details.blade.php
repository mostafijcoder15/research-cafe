@extends('research_cafe.layouts.master')
@push('title') My Community Details @endpush
@push('css')
<style>
    .community .left .event_box, .community .left .note_box{
        background: #fff;
        padding: 1.25rem 2rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        border: 1px solid #afaad64a;
        margin-top: 1.5rem;
    }
    .community .left .event_box:first-child{
        margin-top: 0;
    }
    .community .left .event_box .uni_box{
        display: flex;
        width: 100%;
    }
    .community .left .event_box .uni_box .left{
        width: calc(100% - 20rem);
    }
    .community .left .event_box .uni_box .right{
        width: 20rem;
        align-self: center;
        text-align: right;
        position: relative;
    }
    .community .left .event_box .uni_box .left .inner{
        display: flex;
        width: 100%;
    }
    .community .left .event_box .uni_box .left .inner .left_inner{
        width: 4rem;
    }
    .community .left .event_box .uni_box .left .inner .right_inner{
        width: calc(100% - 4rem);
    }
    .community .left .event_box .uni_box .left .inner .left_inner img{
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .375rem;
        margin-top: .25rem;
    }
    .community .left .event_box .uni_box .left .inner .right_inner .bold_text{
        color: rgb(57, 59, 62);
        font-size: 0.9rem;
    }
    .community .left .event_box .uni_box .right .uni_logo {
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
    .community .left .event_box .uni_box .right .uni_logo img {
        border-radius: .375rem;
    }
    .community .left .event_box .flex_box{
        display: flex;
        width: 100%;
        margin-top: .75rem;
        position: relative;
    }
    .community .left .event_box .flex_box .left{
        /* width: 4rem; */
    }
    .community .left .event_box .flex_box .right{
        width: 100%;
        border-top: 1px solid #afaad62e;
        padding-top: .5rem;
    }
    .community .left .event_box .flex_box .right .bold_text .fi {
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    .community .left .event_box .flex_box .right .super_part .fi{
        font-size: .75rem;
        margin-right: .25rem;
        top: .05rem;
        position: relative;
    }
    .community .left .event_box .btn.gray {
        background: #e5e4f2 !important;
        color: #50519e !important;
        border-color: #50519e14 !important;
    }
    .community .left .event_box .btn.gray:hover {
        background: #fff !important;
    }
    .community .left .event_box .flex_box .deadline .fi{
        top: .125rem;
        position: relative;
        margin-right: .25rem;
    }
    .community .left .event_box .bold_text {
        font-weight: 600;
        color: #585757;
        font-size: .85rem;
    }
    .community .left .event_box .gen_btn_sm {
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.25rem;
        padding: .05rem .5rem;
        font-size: .7rem;
    }
    .community .left .event_box .gen_btn_sm:hover {
        background: #fff;
        color: #372580;
    }

    .community .right .community_flex {
        display: flex;
        gap: .5rem;
        margin-bottom: 1rem;
    }
    .community .right .community_flex .left {
        width: 4rem;
    }
    .community .right .community_flex .right {
        width: calc(100% - 4rem);
    }
    .community .right .community_flex .left img {
        width: 3rem;
        border-radius: .375rem;
        margin-top: 0.25rem;
    }
    .community .right .community_flex .right .name {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .community .right .community_box .line_item {
        padding-bottom: .15rem;
        color: #737578;
        font-size: .825rem;
    }
    .community .right .community_box .line_item:last-child {
        padding-bottom: 0;
    }
    .community .right .community_box .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .right .community_box .line_item .bold {
        font-weight: 500;
        font-size: .825rem;
    }
    .community .right .community_box .leave_btn {
        background: #e43f52;
        border-color: #e43f52;
    }
    .community .right .community_box .leave_btn:hover {
        background: #fff;
        color: #e43f52;
    }

    .community .right .event_list .flex_item {
        border: none;
        border-bottom: 1px solid #afaad62e;
        padding: .75rem 0;
    }
    .community .right .event_list .flex_item:first-child{
        padding-top: 0;
    }
    .community .right .event_list .flex_item:last-child{
        padding-bottom: 0;
        border-bottom: none;
    }
    .community .right .event_list .flex_item:hover {
        background: none;
    }
    .community .right .event_list .flex_item .light_text {
        font-size: .9rem;
        font-weight: 300;
    }
    .community .right .event_list .flex_item .online_icon, .community .right .event_list .flex_item .in_person_icon{
        position: relative;
        top: .1rem;
        font-size: .85rem;
        margin-right: .25rem;
    }
    .community .right .event_list .flex_item .right{
        width: 100%;
    }
    .community .right .event_list .flex_item .right .fi-rr-calendar-clock{
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }

    .community .right .research_freelance, .community .right .research_intern {
        padding: 1rem;
        border-radius: 0.375rem;
        background: #17a2b81a;
        min-height: 9rem;
        background: linear-gradient(180deg, #e5e4f2 0%, #fafafe 100%);
    }
    .community .right .research_freelance .freelance_logo, .community .right .research_intern .intern_logo {
        width: 9.35rem;
    }
    .community .right .research_freelance .freelance_logo img, .community .right .research_intern .intern_logo img {
        width: 100%;
    }
    .community .right .research_freelance p, .community .right .research_intern p {
        font-size: .8rem;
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

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-network-user"></i>
                    My Community Details
                </h6>
                <div class="col-md-12 community">
                    <div class="row mt-4">
                        <div class="col-md-8 left">
                            <div class="white_box">
                                <div class="row mb-3">
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn gen_btn">Create Event</button>
                                        <button type="button" class="btn gen_btn ms-2">Add Note</button>
                                    </div>
                                </div>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Recusandae placeat nisi atque odio. Debitis in voluptate, suscipit tenetur nam commodi. Voluptatibus corrupti dignissimos ut officiis vitae omnis repudiandae animi eum maxime ullam tenetur aliquam aperiam illum ipsum, dicta natus, beatae reiciendis ipsam eos consequatur neque necessitatibus aliquid? Molestias, quas enim!</p>

                                {{-- <div class="event_box">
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
                                            
                                        </div>
                                    </div>
                                    <div class="flex_box project_part">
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
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <span class="text-muted d-block">Date</span>
                                                    13 Dec 2025
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="text-muted d-block">Time</span>
                                                    4:45 PM
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="text-muted d-block">Session Format</span>
                                                    Online
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="text-muted d-block">Admission Fees</span>
                                                    £50
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex_box project_part">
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
                                <div class="note_box">
                                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Atque asperiores ad minima laboriosam eum mollitia excepturi, molestias nobis aperiam vel, error neque labore?</p>
                                </div>
                                <div class="note_box">
                                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Qui nisi aspernatur vel non veniam suscipit cumque ab minima recusandae ducimus quos assumenda labore voluptatem nobis laboriosam dolorem, officia impedit? Odio?</p>
                                </div> --}}
                            </div>
                            <style>
                                .event_pack{
                                    background: #fff;
                                    padding: 1.5rem;
                                    border-radius: 0.375rem;
                                    margin-top: 1.5rem;
                                }
                                .event_pack .event_flex {
                                    display: flex;
                                    width: 100%;
                                }
                                .event_pack .event_flex .left {
                                    width: 60%;
                                }
                                .event_pack .event_flex .right {
                                    width: 40%;
                                }
                                .event_pack .event_flex .right img {
                                    border-radius: .375rem;
                                    width: 100%;
                                    aspect-ratio: 12/5;
                                    object-fit: cover;
                                }
                                .event_pack .event_flex .left .type_bdg {
                                    padding: 0.25rem 1rem;
                                    font-size: .85rem;
                                    font-weight: 500;
                                    background: #ddd2db;
                                    right: 1.5rem;
                                }
                                .event_pack .event_flex .left .name {
                                    line-height: 1.25;
                                    font-size: 1rem;
                                    letter-spacing: .25px;
                                    font-weight: 600;
                                    color: #17a2b8;
                                    margin-bottom: .5rem;
                                    margin-top: .5rem;
                                }
                                .event_pack .event_flex .left .icon_item {
                                    font-weight: 500;
                                    font-size: .85rem;
                                    color: #737578;
                                }
                                .event_pack .event_flex .left .icon_item .fi {
                                    position: relative;
                                    top: 0.15rem;
                                    margin-right: .5rem;
                                    color: #161c2d;
                                }
                                .event_pack .join_box .participants {
                                    display: flex;
                                    align-items: center;
                                    font-family: Arial, sans-serif;
                                }
                                .event_pack .join_box .participants .avatars {
                                    display: flex;
                                    align-items: center;
                                }
                                .event_pack .join_box .participants .avatars img {
                                    width: 36px;
                                    height: 36px;
                                    border-radius: 50%;
                                    border: 2px solid #fff;
                                    object-fit: cover;
                                    margin-left: -12px;
                                    background: #eee;
                                }
                                .event_pack .join_box .participants .avatars img:first-child {
                                    margin-left: 0;
                                }
                                .event_pack .join_box .participants .count-text {
                                    margin-left: 10px;
                                    font-size: 14px;
                                    color: #666;
                                    white-space: nowrap;
                                }
                                .event_pack .join_box .like {
                                    font-size: 1rem;
                                    font-weight: 400;
                                    margin-top: .5rem;
                                    cursor: pointer;
                                }
                                .event_pack .join_box .like .fi {
                                    position: relative;
                                    top: .15rem;
                                    margin-right: .5rem;
                                }

                            </style>
                            <div class="event_pack">
                                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                                <div class="event_flex">
                                    <div class="left">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                        <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-calendar"></i>
                                            13 Dec 2025 | 4:45 PM
                                        </div>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <div class="right">
                                        <img src="{{ asset('web/images/event-1.jpg') }}" class="img-fluid" alt="">
                                    </div>
                                </div>
                                <div class="row join_box mt-3">
                                    <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="participants">
                                            <div class="avatars">
                                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="">
                                            </div>
                                            <span class="count-text">+123 already joined</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button type="button" class="btn gen_btn">Join Now</button>
                                    </div>
                                </div>
                            </div>
                            <div class="event_pack">
                                <p class="mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                            </div>
                            <div class="event_pack">
                                <div class="event_flex">
                                    <div class="left">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                        <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas, neque?</a>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-calendar"></i>
                                            13 Dec 2025 | 4:45 PM
                                        </div>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <div class="right">
                                        <img src="{{ asset('web/images/resized_image_768x512.png') }}" class="img-fluid" alt="">
                                    </div>
                                </div>
                                <div class="row join_box mt-3">
                                    <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="participants">
                                            <div class="avatars">
                                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="">
                                            </div>
                                            <span class="count-text">+123 already joined</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button type="button" class="btn gen_btn">Join Now</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 right">
                            <div class="white_box community_box">
                                <div class="community_flex">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="name">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    </div>
                                </div>
                                <div class="line_item">
                                    <i class="fi fi-rr-land-layer-location"></i>
                                    Country: <span class="bold">United Kingdom</span>
                                </div>
                                <div class="line_item">
                                    <i class="fi fi-rr-user"></i>
                                    Members: <span class="bold">06</span>
                                </div>
                                <div class="line_item">
                                    <i class="fi fi-rr-pending"></i>
                                    Member Since: <span class="bold">13 Dec 2025</span>
                                </div>
                                <div class="line_item">
                                    <i class="fi fi-rr-user"></i>
                                    Member Type: <span class="bold">Beginner</span>
                                </div>
                                <button type="button" class="btn gen_btn leave_btn mt-3">Leave Community</button>
                            </div>

                            <div class="white_box mt-4">
                                <h6 class="white_box_title">
                                    <i class="fi fi-rr-calendar-image"></i>
                                    Upcoming Event
                                </h6>
                                <div class="event_list">
                                    <div class="flex_item">
                                        {{-- <div class="left">
                                            <i class="fi fi-rr-calendar-image"></i>
                                        </div> --}}
                                        <div class="right">
                                            <div class="bold_text mb-1">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto, pariatur?</div>
                                            <span class="light_text">
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </span> <br>
                                            <span class="light_text">
                                                <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                                Online
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex_item">
                                        <div class="right">
                                            <div class="bold_text mb-1">Lorem ipsum dolor sit amet.</div>
                                            <span class="light_text">
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </span> <br>
                                            <span class="light_text">
                                                <i class="fi fi-rr-marker in_person_icon"></i>
                                                In Person
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex_item">
                                        <div class="right">
                                            <div class="bold_text mb-1">Lorem ipsum dolor, sit amet consectetur adipisicing.</div>
                                            <span class="light_text">
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </span> <br>
                                            <span class="light_text">
                                                <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                                Online
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="white_box mt-4">
                                <div class="research_freelance">
                                    <div class="freelance_logo">
                                        <img src="http://research_applicant.test/web/images/ra-freelance-logo-text.png" class="logo-light-mode" alt="">
                                    </div>
                                    <p class="my-2">We are launching freelance opportunities for qualified professionals seeking part-time or full-time research assignments, available exclusively to Research Café Members.</p>
                                    <span class="soon_bdg">Launching Soon</span>
                                </div>
                                <div class="research_intern mt-4">
                                    <div class="intern_logo">
                                        <img src="http://research_applicant.test/web/images/ra-intern-logo-text.png" class="logo-light-mode" alt="">
                                    </div>
                                    <p class="my-2">3-Month Internships with PhD Mentors — For Research Café Members Only.</p>
                                    <span class="soon_bdg">Coming Soon</span>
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