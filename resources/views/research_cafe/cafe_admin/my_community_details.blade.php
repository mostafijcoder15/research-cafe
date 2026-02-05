@extends('research_cafe.cafe_admin.layouts.master')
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

    .community .left .top_box .page_title img{
        width: 2.5rem;
        border-radius: .375rem;
        margin-right: .75rem;
        top: .5rem;
        position: relative;
    }
    .community .left .top_box p {
        border-top: 1px solid #afaad647;
        padding-top: 1rem;
        margin-top: 1rem;
        margin-bottom: 0;
    }
    .community .left .top_box .line_item_box {
        margin-left: 3.45rem;
        margin-top: -0.25rem;
    }
    .community .left .top_box .create_note_box {
        margin-top: 1rem;
        background: #f3f2f9;
        padding: 1rem;
        border-radius: .375rem;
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
    .community .left .line_item.days_left {
        background: bisque;
        font-weight: 500;
        font-size: .8rem;
        color: inherit;
    }
    .community .left .post_box{
        background: #fff;
        padding: 1.5rem;
        border-radius: 0.375rem;
        margin-top: 1.5rem;
    }
    .community .left .post_box.event{
        background: linear-gradient(180deg, #ffffff 30%, #ddd2db 70%);
    }
    .community .left .post_box .event_info {
        position: relative;
    }
    .community .left .post_box .event_info .flex_info {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .community .left .post_box .event_info .type_bdg {
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
        right: 0;
        position: absolute;
        top: 0.15rem;
    }
    .community .left .post_box .event_info .name {
        line-height: 1.25;
        font-size: 1rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #50519e;
        margin-bottom: .5rem;
        margin-top: .5rem;
    }
    .community .left .post_box .event_info .bottom_items{
        display: flex;
        gap: 4rem;
    }
    .community .left .post_box .event_info .bottom_items .item{
        display: flex;
        gap: .5rem;
    }
    .community .left .post_box .event_info .bottom_items .item .left{
        width: 2rem;
    }
    .community .left .post_box .event_info .bottom_items .item .right{
        width: calc(100% - 2rem);
    }
    .community .left .post_box .event_info .bottom_items .item .left .fi{
        background: #e7e0e7;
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
    .community .left .post_box .event_info .bottom_items .bold_text{
        font-size: .825rem;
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
    .community .left .post_box .event_info .icon_item.date_time {
        position: absolute;
        top: .925rem;
        right: 5rem;
    }
    .community .left .post_box .event_info .date_time_box {
        border: 1px solid #afaad66b;
        border-radius: 0.375rem;
        display: flex;
        font-weight: 500;
    }
    .community .left .post_box .event_info .date_time_box div {
        padding: .25rem .75rem;
    }
    .community .left .post_box .event_info .date_time_box .date {
        border-right: 1px solid #afaad66b;
    }
    .community .left .post_box .join_box .col-md-8 {
        align-self: center;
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
    .community .left .post_box .author .bold_text {
        font-size: .825rem;
    }
    .community .left .post_box .author .icon_item {
        font-size: .85rem;
        color: #737578;
    }
    .community .left .post_box .author .icon_item .fi {
        position: relative;
        top: 0.15rem;
        margin-right: .5rem;
        color: #737578;
    }

    .community .right .community_contact .item{
        display: flex;
        width: 100%;
        gap: .75rem;
    }
    .community .right .community_contact .item .left{
        width: 2.15rem;
        height: 2rem;
        padding: .25rem;
        border: 1px solid #afaad65e;
        border-radius: .375rem;
        text-align: center;
        margin-top: .15rem;
        font-weight: 400;
    }
    .community .right .community_contact .item .right{
        width: calc(100% - 2.15rem);
        align-self: center;
    }
    .community .right .community_contact .item .right .name{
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
    }
    .community .right .manage_community ul li{
        color: #17a2b8;
        cursor: pointer;
        background: #afaad659;
        padding: .25rem .75rem;
        border-radius: .25rem;
        font-size: .85rem;
        font-weight: 400;
    }
    .community .right .manage_community ul li .fi{
        position: relative;
        top: .175rem;
        float: right;
    }

    .community .right .event_list {
        background: #afaad626;
        padding: .75rem 1rem;
        border-radius: .375rem;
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
                                    <div class="col-md-8">
                                        <h6 class="page_title mb-0">
                                            <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                            Azerbaijan Community
                                        </h6>
                                        <div class="line_item_box">
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                                <span class="bold">Birmingham, United Kingdom</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                                <span class="bold">06</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-pending" data-tooltip="Member Since"></i>
                                                <span class="bold">13 Dec 2025</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button type="button" class="btn gen_btn open_sidebar_modal" data-url="{{route('modal-get',['name'=>'event_create'])}}" data-title="Create Event">Create Event</button>
                                        <button type="button" class="btn gen_btn ms-2 create_note">Create Note</button>
                                    </div>
                                </div>
                                <div class="create_note_box">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" placeholder="Write note here ...">
                                        </div>
                                        <div class="col-md-2 text-end ps-0">
                                            <button type="button" class="btn gen_btn_cl create_note_box_close">
                                                <i class="fi fi-rr-cross"></i>
                                            </button>
                                            <button type="button" class="btn gen_btn">Save</button>
                                        </div>
                                    </div>
                                </div>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Recusandae placeat nisi atque odio. Debitis in voluptate, suscipit tenetur nam commodi. Voluptatibus corrupti dignissimos ut officiis vitae omnis repudiandae animi eum maxime ullam tenetur aliquam aperiam illum ipsum, dicta natus, beatae reiciendis ipsam eos consequatur neque necessitatibus aliquid? Molestias, quas enim!</p>
                            </div>

                            <div class="post_box event">
                                <div class="event_info">
                                    <div class="flex_info">
                                        <div class="date_time_box">
                                            <div class="date">13 Dec 2026</div>
                                            <div class="time">4.45pm - 5.00pm</div>
                                        </div>
                                        {{-- <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div> --}}
                                    </div>
                                    {{-- <div class="icon_item date_time">
                                        <i class="fi fi-rr-calendar"></i>
                                        Sunday, 13 Dec 2025 at 4:45 PM
                                    </div> --}}
                                    <span class="simpl_bdg type_bdg">Event</span>
                                    <div class="name">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur sit temporibus libero, consequatur sed non!</div>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dolor non alias nam iure ullam vel atque, dignissimos delectus eveniet laboriosam.</p>
                                    <div class="bottom_items">
                                        <div class="item">
                                            <div class="left">
                                                <i class="fi fi-rr-video-camera-alt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Session Format </span>
                                                <span class="bold_text d-block">
                                                    <span class="light_text">Online</span>
                                                    <span class="light_text d-block">https://www.lipsum.com/</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="item ms-1">
                                            <div class="left">
                                                <i class="fi fi-rr-fee-receipt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Admission Fees </span>
                                                <span class="bold_text d-block">£50</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row join_box mt-3">
                                    {{-- <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div> --}}
                                    <div class="col-md-8">
                                        <div class="line_item_box">
                                            <div class="line_item pb-0 simpl_bdg days_left">
                                                <i class="fi fi-rr-calendar-exclamation" data-tooltip="Deadline"></i>
                                                <span class="bold">10 Days left</span>
                                            </div>
                                        </div>
                                        {{-- <div class="participants">
                                            <div class="avatars">
                                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="">
                                            </div>
                                            <span class="count-text">+123 already joined</span>
                                        </div> --}}
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button type="button" class="btn gen_btn">Reserve a Seat</button>
                                    </div>
                                </div>
                            </div>
                            <div class="post_box">
                                <div class="author mb-2">
                                    <div class="bold_text">Jemi Anderson</div>
                                    <div class="icon_item">
                                        <i class="fi fi-rr-calendar"></i>
                                        13 Dec 2025 | 4:45 PM
                                    </div>
                                </div>
                                <p class="mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, dolor. Perspiciatis ut odit ducimus minima debitis nesciunt iste est dolorum quibusdam natus sit accusamus, quam reiciendis eveniet amet! Ratione eaque quia, fugiat expedita totam eos!</p>
                            </div>
                            <div class="post_box event">
                                <div class="event_info">
                                    <div class="flex_info">
                                        <div class="date_time_box">
                                            <div class="date">13 Dec 2026</div>
                                            <div class="time">4.45pm - 5.00pm</div>
                                        </div>
                                        {{-- <div class="icon_item">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div> --}}
                                    </div>
                                    {{-- <div class="icon_item date_time">
                                        <i class="fi fi-rr-calendar"></i>
                                        Sunday, 13 Dec 2025 at 4:45 PM
                                    </div> --}}
                                    <span class="simpl_bdg type_bdg">Event</span>
                                    <div class="name">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur sit temporibus libero, consequatur sed non!</div>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dolor non alias nam iure ullam vel atque, dignissimos delectus eveniet laboriosam.</p>
                                    <div class="bottom_items">
                                        <div class="item">
                                            <div class="left">
                                                <i class="fi fi-rr-video-camera-alt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Session Format </span>
                                                <span class="bold_text d-block">
                                                    <span class="light_text">Online</span>
                                                    <span class="light_text d-block">https://www.lipsum.com/</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="item ms-1">
                                            <div class="left">
                                                <i class="fi fi-rr-fee-receipt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Admission Fees </span>
                                                <span class="bold_text d-block">£50</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row join_box mt-3">
                                    {{-- <div class="col-md-4">
                                        <div class="like">
                                            <i class="fi fi-rr-social-network"></i>
                                            Like
                                        </div>
                                    </div> --}}
                                    <div class="col-md-8">
                                        <div class="line_item_box">
                                            <div class="line_item pb-0 simpl_bdg days_left">
                                                <i class="fi fi-rr-calendar-exclamation" data-tooltip="Deadline"></i>
                                                <span class="bold">10 Days left</span>
                                            </div>
                                        </div>
                                        {{-- <div class="participants">
                                            <div class="avatars">
                                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="">
                                            </div>
                                            <span class="count-text">+123 already joined</span>
                                        </div> --}}
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button type="button" class="btn gen_btn">Reserve a Seat</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 right">
                            <div class="white_box community_contact">
                                <h6 class="white_box_title">
                                    <i class="fi fi-rr-admin-alt"></i>
                                    Community Advisor
                                </h6>
                                <div class="item">
                                    <div class="left">
                                        JD
                                    </div>
                                    <div class="right">
                                        <div class="name">John Doe</div>
                                        <span class="light_text">Consultant</span>
                                    </div>
                                </div>
                                <h6 class="white_box_title mt-3">
                                    <i class="fi fi-rr-admin-alt"></i>
                                    Community Ambassador
                                </h6>
                                <div class="item">
                                    <div class="left">
                                        JA
                                    </div>
                                    <div class="right">
                                        <div class="name">Jemi Anderson</div>
                                        <span class="light_text">Professor</span>
                                    </div>
                                </div>
                            </div>

                            <div class="white_box mt-4 manage_community">
                                <h6 class="white_box_title">
                                    <i class="fi fi-rr-admin-alt"></i>
                                    Manage Community
                                </h6>
                                <ul>
                                    <li class="mb-2 open_sidebar_modal" data-url="{{route('modal-get',['name'=>'community_approval'])}}" data-title="Approval Awaiting">
                                        Approval Awaiting
                                        <i class="fi fi-rr-angle-double-small-right"></i>
                                    </li>
                                    <li class=" open_sidebar_modal" data-url="{{route('modal-get',['name'=>'manage_user'])}}" data-title="Manage User">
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
                                </div>

                                <h6 class="white_box_title mt-4">
                                    <i class="fi fi-rr-calendar-image"></i>
                                    Upcoming Workshop
                                </h6>
                                <div class="event_list">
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
                                </div>

                                <h6 class="white_box_title mt-4">
                                    <i class="fi fi-rr-department"></i>
                                    Upcoming Course
                                </h6>
                                <div class="event_list">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function () {
        $(".create_note_box").hide();
        $(".create_note").click(function () {
            $(".create_note_box").slideToggle(300);
        });
        $(".create_note_box_close").click(function () {
            $(".create_note_box").slideUp(300);
        });
    });
</script>
@endpush