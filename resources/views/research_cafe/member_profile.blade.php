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
        background: #ddd2db;
        color: #973d86;
    }
    .profile_top .email{
        font-size: 1rem;
        font-weight: 600;
        color: #585757;
    }
    .profile_information .white_box table{
        width: 100%;
    }
    .profile_information .white_box table tr td{
        /* border-bottom: 1px solid #afaad62e; */
        padding: 0.25rem 0;
    }
    .profile_information .white_box table tr:last-child td{
        border-bottom: none;
        padding-bottom: 0;
    }
    .profile_information .white_box table tr td:first-child{
        color: #737578;
        font-size: .85rem;
        width: 11rem;
    }
    .profile_information .white_box hr {
        background-color: #afaad6;
        margin: 1.75rem 0 1.25rem;
    }
    .profile_information .white_box{
        min-height: 21.5rem;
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
                        <div class="col-md-3">
                            <div class="email">arahman@gmail.com</div>
                            <span class="light_text">Last Login : 30 Dec 2024 1:11 AM</span>
                            <br>
                            <span class="light_text">From : Bangladesh</span>
                        </div>
                        <div class="col-md-3">
                            <span class="light_text">Date of Birth : 13 Dec 2015</span>
                            <br>
                            <span class="light_text">Nationality : Bangladeshi</span>
                            <br>
                            <span class="light_text">Gender : Male</span>
                        </div>
                    </div>
                </div>
                <div class="row profile_information mt-4">
                    <div class="col-md-6">
                        <div class="white_box">
                            <h6 class="white_box_title">
                                <i class="fi fi-rr-school"></i>
                                Institute currently associated with
                            </h6>
                            <table>
                                <tbody>
                                    <tr>
                                        <td>Name</td>
                                        <td>Nutinghum University</td>
                                    </tr>
                                    <tr>
                                        <td>Location</td>
                                        <td>United Kingdom</td>
                                    </tr>
                                    <tr>
                                        <td>Current Status</td>
                                        <td>PhD Applicant</td>
                                    </tr>
                                    <tr>
                                        <td>Highest Academic Level</td>
                                        <td>Masters</td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
                            <div class="light_text">Purpose of Joining</div>
                            <div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem, ad?</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="white_box">
                            <h6 class="white_box_title">
                                <i class="fi fi-rr-membership-vip"></i>
                                Membership Details
                            </h6>
                            <table>
                                <tbody>
                                    <tr>
                                        <td>Joining Date</td>
                                        <td>13 Dec 2020</td>
                                    </tr>
                                    <tr>
                                        <td>Membership Type</td>
                                        <td>Basic</td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-md-10">
                                    Are you member of Research Admission?
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="simpl_bdg green_bdg">Yes</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10">
                                    Are you consultant of Research Admission?
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="simpl_bdg red_bdg">No</span>
                                </div>
                            </div>
                            <hr>
                            <div>
                                <div class="light_text">Moderator</div>
                                <span class="simpl_bdg green_bdg">Yes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection