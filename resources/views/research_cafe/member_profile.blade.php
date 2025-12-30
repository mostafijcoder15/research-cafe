@extends('research_cafe.layouts.master')
@push('title') Member Profile @endpush
@push('css')
<style>
    .profile_top .flex_box{
        display: flex;
        gap: .5rem;
    }
    .profile_top .flex_box .left{
        width: 5rem;
    }
    .profile_top .flex_box .left img{
        width: 4rem;
        border-radius: .375rem;
        margin-top: 0.45rem;
    }
    .profile_top .flex_box .right{
        width: calc(100% - 5rem);
    }
    .profile_top .flex_box .right .name{
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        line-height: 1.25;
    }
    .profile_top .flex_box .right .consultant_bdg{
        background: #edd1ae8c;
        color: #835924;
    }
    .profile_top .email{
        font-size: 1rem;
        font-weight: 600;
        color: #585757;
    }
    .profile_information .info_box{
        padding: .75rem;
        background: #afaad626;
        border-radius: 0.375rem;
    }
    .profile_information .info_box .bold_line{
        font-weight: 500;
        font-size: 1rem;
        color: #585757;
    }
    .profile_information .info_box img{
        width: 1.5rem;
        margin-right: .5rem;
        border-radius: .25rem;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-file-user"></i>
                    Member Profile
                </h6>
                <div class="white_box profile_top">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="flex_box">
                                <div class="left">
                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" data-tooltip="Bangladesh" alt="Flag">
                                </div>
                                <div class="right">
                                    <div class="name">Md Abdur Rahman</div>
                                    <span class="simpl_bdg consultant_bdg">Consultant</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="email">arahman@gmail.com</div>
                            <span class="light_text">Last Login : 30 Dec 2024 1:11 AM</span>
                            <br>
                            <span class="light_text">From : Bangladesh</span>
                        </div>
                    </div>
                </div>
                <div class="white_box profile_information mt-4">
                    <h6 class="white_box_title">
                        <i class="fi fi-rr-square-info"></i>
                        Membership Information
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info_box">
                                <div class="light_text">Membership Number</div>
                                <div class="bold_line">2503-1006-01</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info_box">
                                <div class="light_text">University</div>
                                <div class="bold_line">
                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" data-tooltip="Bangladesh" alt="Flag">
                                    Dhaka University
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <div class="info_box">
                                <div class="light_text">User Type</div>
                                <div class="bold_line">Postdoctoral Researcher</div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <div class="info_box">
                                <div class="light_text">Moderator</div>
                                <div class="bold_line">
                                    <span class="simpl_bdg green_bdg">Yes</span>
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