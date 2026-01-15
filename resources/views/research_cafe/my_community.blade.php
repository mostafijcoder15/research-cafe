@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .community .left .main_title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
    }
    .community .left .community_item .community_flex {
        display: flex;
        gap: .5rem;
        margin-top: 1rem;
        border: 1px solid #afaad66b;
        padding: 1rem;
        border-radius: .375rem;
    }
    .community .left .community_item .community_flex:last-child {
        /* border-bottom: none;
        padding-bottom: 0; */
    }
    .community .left .community_item .community_flex:first-child {
        margin-top: 2rem;
    }
    .community .left .community_item .community_flex .left {
        width: 4rem;
    }
    .community .left .community_item .community_flex .right {
        width: calc(100% - 4rem);
    }
    .community .left .community_item .community_flex .left img {
        width: 3rem;
        border-radius: .375rem;
        margin-top: 0.25rem;
    }
    .community .left .community_item .community_flex .right .name {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .community .left .community_item .community_flex .right .line_item {
        padding-bottom: .15rem;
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

    .community .right .search_box{
        position: relative;
    }
    .community .right .search_box .fi{
        position: absolute;
        right: .75rem;
        bottom: .5rem;
        color: #737578;
    }
    .community .right .search_box .form-control{
        padding: .75rem .75rem;
        font-size: .85rem;
    }
    .community .right .community_boxes .community_box {
        display: flex;
        gap: .5rem;
        margin-top: 1rem;
        border-bottom: 1px solid #afaad66b;
        padding-bottom: 1rem;
    }
    .community .right .community_boxes .community_box:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .community .right .community_boxes .community_box:first-child {
        margin-top: 2rem;
    }
    .community .right .community_boxes .community_box .left {
        width: calc(100% - 6rem);
    }
    .community .right .community_boxes .community_box .right {
        width: 6rem;
    }
    .community .right .community_boxes .community_box .left .line_item {
        padding-bottom: .15rem;
        color: #737578;
        font-size: .825rem;
    }
    .community .right .community_boxes .community_box .left .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .right .community_boxes .community_box .left .line_item .bold {
        /* font-weight: 500; */
        font-size: .825rem;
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
                    My Community
                </h6>
                <div class="col-md-12 community">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="white_box left">
                                <div class="main_title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</div>
                                <div class="light_text">Description</div>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic velit libero, eius veritatis quidem explicabo sunt harum incidunt aut eaque corrupti asperiores et voluptatum a!</p>
                                <div class="community_item">
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Country: <span class="bold">United Kingdom</span>
                                            </div>
                                            {{-- <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                Members: <span class="bold">06</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-pending"></i>
                                                Last Post: <span class="bold">1 hour ago</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-calendar-image"></i>
                                                Event: <span class="bold">1 upcoming event</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur, impedit.</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Country: <span class="bold">Azerbaijan</span>
                                            </div>
                                            {{-- <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                Members: <span class="bold">06</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-pending"></i>
                                                Last Post: <span class="bold">1 hour ago</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-calendar-image"></i>
                                                Event: <span class="bold">1 upcoming event</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="{{ url('my-community-details') }}" class="name d-block hov_clr">Lorem ipsum dolor sit amet.</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Country: <span class="bold">Austria</span>
                                            </div>
                                            {{-- <div class="line_item">
                                                <i class="fi fi-rr-user"></i>
                                                Members: <span class="bold">06</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-pending"></i>
                                                Last Post: <span class="bold">1 hour ago</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-calendar-image"></i>
                                                Event: <span class="bold">1 upcoming event</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="white_box right">
                                <div class="search_box">
                                    <input type="text" class="form-control" placeholder="Search Community">
                                    <i class="fi fi-rr-search"></i>
                                </div>
                                <div class="community_boxes">
                                    <div class="community_box">
                                        <div class="left">
                                            <div class="bold_text mb-2">Lorem ipsum dolor sit amet.</div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                                <span class="bold">United Kingdom</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                                <span class="bold">06</span>
                                            </div>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="btn gen_btn_sm">View</button>
                                            <button type="button" class="btn gen_btn_sm ms-1">Join</button>
                                        </div>
                                    </div>
                                    <div class="community_box">
                                        <div class="left">
                                            <div class="bold_text mb-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. A, illum?</div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                                <span class="bold">Azerbaijan</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                                <span class="bold">06</span>
                                            </div>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="btn gen_btn_sm">View</button>
                                            <button type="button" class="btn gen_btn_sm ms-1">Join</button>
                                        </div>
                                    </div>
                                    <div class="community_box">
                                        <div class="left">
                                            <div class="bold_text mb-2">Lorem ipsum dolor, sit amet consectetur adipisicing.</div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location" data-tooltip="Country"></i>
                                                <span class="bold">Austria</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-user" data-tooltip="Members"></i>
                                                <span class="bold">06</span>
                                            </div>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="btn gen_btn_sm">View</button>
                                            <button type="button" class="btn gen_btn_sm ms-1">Join</button>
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