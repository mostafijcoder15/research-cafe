@extends('research_cafe.layouts.master')
@push('title') Manage Event Details @endpush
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
    .details_page .details_top{
        background: #ddd2db36;
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }
    .details_page .details_top .main_title{
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
        color: #161c2d;
    }
    .details_page .details_top .light_text{
        color: #8f9193;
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
                            <a href="{{ url('event-details-new') }}" class="main_title d-block hov_clr">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsam odit enim ipsum, quae quibusdam fugiat.</a>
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
                </div>
            </div>

            <div class="col-md-10 mt-4">
                <h6 class="page_title">
                    <i class="fi fi-rr-membership"></i>
                    Registered Members List (2)
                </h6>
            </div>
            <div class="col-md-2 mt-4 text-end">
                <a href="javascript:void()" type="button" class="btn gen_btn">Add New</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Member Name</th>
                                    <th>Membership Number</th>
                                    <th>Register Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>
                                        <div class="img_content">
                                            <div class="left">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" data-tooltip="Bangladesh" alt="Flag">
                                            </div>
                                            <div class="right">
                                                <span class="bold_text">Md Abdur Rahman</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold_text">2503-1006-01</span>
                                    </td>
                                    <td>
                                        30 Dec 2024
                                    </td>
                                    <td class="text-center">
                                        <div class="action_btn mx-auto" data-tooltip="View Profile">
                                            <a href="{{ url('member-profile') }}">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>
                                        <div class="img_content">
                                            <div class="left">
                                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" data-tooltip="Austria" alt="Flag">
                                            </div>
                                            <div class="right">
                                                <span class="bold_text">John Doe</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold_text">2503-1006-01</span>
                                    </td>
                                    <td>
                                        30 Dec 2024
                                    </td>
                                    <td class="text-center">
                                        <div class="action_btn mx-auto" data-tooltip="View Profile">
                                            <a href="{{ url('member-profile') }}">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Member available</div> --}}
            </div>
        </div>
    </div>
</div>
@endsection