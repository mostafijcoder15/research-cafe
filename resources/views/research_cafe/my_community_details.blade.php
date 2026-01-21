@extends('research_cafe.layouts.master')
@push('title') My Community Details @endpush
@push('css')
<style>
    .leave_btn {
        background: #e43f52;
        border-color: #e43f52;
    }
    .leave_btn:hover {
        background: #fff;
        color: #e43f52;
    }

    .community .left .top_box p {
        border-top: 1px solid #afaad647;
        padding-top: 1rem;
    }
    .community .left .line_item_box {
        display: flex;
        flex-flow: wrap;
    }
    .community .left .line_item {
        padding-bottom: .15rem;
        color: #737578;
        font-size: .825rem;
        margin-right: 1rem;
    }
    .community .left .line_item:last-child {
        padding-bottom: 0;
    }
    .community .left .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .left .line_item .bold {
        font-weight: 500;
        font-size: .825rem;
    }
    .community .left .post_box{
        background: #fff;
        padding: 1.5rem;
        border-radius: 0.375rem;
        margin-top: 1.5rem;
    }
    .community .left .post_box .event_info .flex_info {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .community .left .post_box .event_info .type_bdg {
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
        right: 1.5rem;
    }
    .community .left .post_box .event_info .name {
        line-height: 1.25;
        font-size: 1rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #17a2b8;
        margin-bottom: .5rem;
        margin-top: .5rem;
    }
    .community .left .post_box .event_info .icon_item {
        font-weight: 600;
        font-size: .85rem;
        color: #737578;
        align-self: center;
    }
    .community .left .post_box .event_info .icon_item .fi {
        position: relative;
        top: 0.15rem;
        margin-right: .5rem;
        color: #161c2d;
    }
    .community .left .post_box .join_box .participants {
        display: flex;
        align-items: center;
        font-family: Arial, sans-serif;
    }
    .community .left .post_box .join_box .participants .avatars {
        display: flex;
        align-items: center;
    }
    .community .left .post_box .join_box .participants .avatars img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 2px solid #fff;
        object-fit: cover;
        margin-left: -12px;
        background: #eee;
    }
    .community .left .post_box .join_box .participants .avatars img:first-child {
        margin-left: 0;
    }
    .community .left .post_box .join_box .participants .count-text {
        margin-left: 10px;
        font-size: 14px;
        color: #666;
        white-space: nowrap;
    }
    .community .left .post_box .join_box .like {
        font-size: 1rem;
        font-weight: 400;
        margin-top: .5rem;
        cursor: pointer;
    }
    .community .left .post_box .join_box .like .fi {
        position: relative;
        top: .15rem;
        margin-right: .5rem;
    }

    .community .right .community_contact .item{
        border-bottom: 1px solid #afaad647;
        padding: .5rem 0;
    }
    .community .right .community_contact .item:last-child{
        padding-bottom: 0;
        border-bottom: none;
    }
    .community .right .community_contact .item .name{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }

    .community .right .manage_community ul{
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 0;
        display: flex;
        gap: 1rem;
    }
    .community .right .manage_community ul li{
        color: #17a2b8;
        width: 50%;
        cursor: pointer;
        background: #afaad659;
        padding: .25rem .75rem;
        border-radius: .375rem;
        font-size: .85rem;
        font-weight: 400;
    }
    .community .right .manage_community ul li .fi{
        position: relative;
        top: .175rem;
        float: right;
    }

    .community .right .event_list .flex_item {
        border: none;
        border-bottom: 1px solid #afaad647;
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
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('my-community') }}">Community</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Community Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                <button type="button" class="btn gen_btn leave_btn">Leave Community</button>
            </div>
            <div class="col-md-12">
                <div class="col-md-12 community">
                    <div class="row">
                        <div class="col-md-8 left">
                            <div class="white_box top_box">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="page_title">
                                            <i class="fi fi-rr-network-user"></i>
                                            Azerbaijan Community
                                        </h6>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button type="button" class="btn gen_btn">Create Event</button>
                                        <button type="button" class="btn gen_btn ms-2">Add Note</button>
                                    </div>
                                </div>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Recusandae placeat nisi atque odio. Debitis in voluptate, suscipit tenetur nam commodi. Voluptatibus corrupti dignissimos ut officiis vitae omnis repudiandae animi eum maxime ullam tenetur aliquam aperiam illum ipsum, dicta natus, beatae reiciendis ipsam eos consequatur neque necessitatibus aliquid? Molestias, quas enim!</p>
                                <div class="line_item_box">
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
                                </div>
                            </div>

                            <div class="post_box">
                                <div class="event_info">
                                    <div class="flex_info">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-calendar"></i>
                                            13 Dec 2025 | 4:45 PM
                                        </div>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <div class="name">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                                </div>
                                <div class="row join_box mt-3">
                                    {{-- <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div> --}}
                                    <div class="col-md-8">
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
                            <div class="post_box">
                                <p class="mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                            </div>
                            <div class="post_box">
                                <div class="event_info">
                                    <div class="flex_info">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-calendar"></i>
                                            13 Dec 2025 | 4:45 PM
                                        </div>
                                        <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <div class="name">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                                </div>
                                <div class="row join_box mt-3">
                                    {{-- <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div> --}}
                                    <div class="col-md-8">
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
                            <div class="white_box community_contact">
                                <h6 class="white_box_title">
                                    <i class="fi fi-rr-admin-alt"></i>
                                    Community Contact
                                </h6>
                                <div class="item pt-0">
                                    <div class="name">Jemi Anderson</div>
                                    <span class="light_text">Professor</span>
                                </div>
                                <div class="item">
                                    <div class="name">John Doe</div>
                                    <span class="light_text">Consultant</span>
                                </div>
                            </div>

                            <div class="white_box mt-4 manage_community">
                                <h6 class="white_box_title">
                                    <i class="fi fi-rr-admin-alt"></i>
                                    Manage Community
                                </h6>
                                <ul>
                                    <li>
                                        Approval Awaiting
                                        <i class="fi fi-rr-angle-double-small-right"></i>
                                    </li>
                                    <li>
                                        Manage User
                                        <i class="fi fi-rr-angle-double-small-right"></i>
                                    </li>
                                </ul>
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