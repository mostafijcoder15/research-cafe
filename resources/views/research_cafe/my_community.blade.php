@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .community .main_title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
    }
    .community .community_item .community_flex {
        display: flex;
        gap: .5rem;
        margin-top: 1rem;
        border-bottom: 1px solid #afaad62e;
        padding-bottom: 1rem;
    }
    .community .community_item .community_flex:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .community .community_item .community_flex:first-child {
        margin-top: 2rem;
    }
    .community .community_item .community_flex .left {
        width: 5rem;
    }
    .community .community_item .community_flex .right {
        width: calc(100% - 5rem);
    }
    .community .community_item .community_flex .left img {
        width: 4rem;
        border-radius: .375rem;
        margin-top: 0.45rem;
    }
    .community .community_item .community_flex .right .name {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .community .community_item .community_flex .right .line_item {
        padding-bottom: .15rem;
        color: #737578;
        font-size: .825rem;
    }
    .community .community_item .community_flex .right .line_item .fi {
        position: relative;
        top: 0.05rem;
        margin-right: .5rem;
        font-size: 0.75rem;
    }
    .community .community_item .community_flex .right .line_item .bold {
        font-weight: 500;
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
                                            <a href="javascript:void()" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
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
                                                Last Post: <span class="bold">1 hour ago</span>
                                            </div>
                                            <div class="line_item">
                                                <i class="fi fi-rr-calendar-image"></i>
                                                Event: <span class="bold">1 upcoming event</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="javascript:void()" class="name d-block hov_clr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur, impedit.</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Country: <span class="bold">Azerbaijan</span>
                                            </div>
                                            <div class="line_item">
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
                                            </div>
                                        </div>
                                    </div>
                                    <div class="community_flex">
                                        <div class="left">
                                            <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="right">
                                            <a href="javascript:void()" class="name d-block hov_clr">Lorem ipsum dolor sit amet.</a>
                                            <div class="line_item">
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Country: <span class="bold">Austria</span>
                                            </div>
                                            <div class="line_item">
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="white_box right">
                                dfds
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection