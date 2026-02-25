@extends('research_cafe.layouts.master')
@push('title') All Events @endpush
@push('css')
<style>
    .event_list .event_box{
        background: #fff;
        padding: 1.5rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        border: 1px solid #afaad64a;
        display: flex;
        width: 100%;
        margin-bottom: 1.5rem;
    }
    .event_list .event_box .left{
        width: calc(100% - 20rem);
        border-right: 1px solid #afaad652;
        padding-right: 1.5rem;
    }
    .event_list .event_box .right{
        width: 20rem;
        align-self: center;
    }
    .event_list .event_box .left .flex_box{
        display: flex;
        gap: 1.5rem;
        width: 100%;
    }
    .event_list .event_box .left .flex_box .flex_left{
        width: 15rem;
    }
    .event_list .event_box .left .flex_box .flex_right{
        width: calc(100% - 15rem);
    }
    .event_list .event_box .left .flex_box .flex_left img{
        width: 100%;
        aspect-ratio: 5.5 / 5;
        object-fit: cover;
        border-radius: 0.375rem;
    }
    .event_list .event_box .left .flex_box .flex_right .date{
        font-weight: 400;
    }
    .event_list .event_box .left .flex_box .flex_right .date .fi{
        color: #50519e;
        top: .15rem;
        position: relative;
        margin-right: .25rem;
    }
    .event_list .event_box .left .flex_box .flex_right .event_title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        line-height: 1.25;
        margin-top: 1rem;
    }
    .event_list .event_box .right .infos {
        width: fit-content;
        margin: 0 auto;
    }
    .event_list .event_box .right .infos .item {
        padding-bottom: .5rem;
    }
    .event_list .event_box .right .infos .item .fi {
        position: relative;
        top: 0.15rem;
        margin-right: .75rem;
        color: #50519e;
    }
    .event_list .event_box .right .infos .item .bold {
        font-weight: 500;
        font-size: .85rem;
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
                        <div class="left">
                            <div class="flex_box">
                                <div class="flex_left">
                                    <img src="{{ asset('web/images/background.jpg') }}" class="img-fluid" alt="">
                                </div>
                                <div class="flex_right">
                                    <div class="date">
                                        <i class="fi fi-rr-calendar"></i>
                                        13 Dec 2025
                                    </div>
                                    <div class="event_title">
                                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloremque aut ducimus esse!
                                    </div>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquid quos aliquam voluptates, doloremque hic consequuntur officia odio sunt ratione consequatur eveniet minus quo reprehenderit illo!</p>
                                    <a href="javascript:void()" type="button" class="btn gen_btn">Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="infos">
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
                            </div>
                        </div>
                    </div>
                    <div class="event_box">
                        <div class="left">
                            <div class="flex_box">
                                <div class="flex_left">
                                    <img src="{{ asset('web/images/background.jpg') }}" class="img-fluid" alt="">
                                </div>
                                <div class="flex_right">
                                    <div class="date">
                                        <i class="fi fi-rr-calendar"></i>
                                        13 Dec 2025
                                    </div>
                                    <div class="event_title">
                                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloremque aut ducimus esse!
                                    </div>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquid quos aliquam voluptates, doloremque hic consequuntur officia odio sunt ratione consequatur eveniet minus quo reprehenderit illo!</p>
                                    <a href="javascript:void()" type="button" class="btn gen_btn">Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="infos">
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
                            </div>
                        </div>
                    </div>
                    <div class="event_box">
                        <div class="left">
                            <div class="flex_box">
                                <div class="flex_left">
                                    <img src="{{ asset('web/images/background.jpg') }}" class="img-fluid" alt="">
                                </div>
                                <div class="flex_right">
                                    <div class="date">
                                        <i class="fi fi-rr-calendar"></i>
                                        13 Dec 2025
                                    </div>
                                    <div class="event_title">
                                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloremque aut ducimus esse!
                                    </div>
                                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquid quos aliquam voluptates, doloremque hic consequuntur officia odio sunt ratione consequatur eveniet minus quo reprehenderit illo!</p>
                                    <a href="javascript:void()" type="button" class="btn gen_btn">Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="infos">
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
                            </div>
                        </div>
                    </div>

                    {{-- <div class="no_info_box">No Event available</div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection