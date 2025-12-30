@extends('research_cafe.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

    .line_tbl .consultant_bdg{
        background: #edd1ae8c;
        color: #835924;
    }
    .line_tbl .ambassador_bdg{
        background: #a5c1f56b;
        color: #305599;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-membership"></i>
                    Registered Members List
                </h6>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Member Name</th>
                                    <th>Member Email</th>
                                    <th>Membership Number</th>
                                    <th>University Name</th>
                                    <th>User Type</th>
                                    <th class="text-center">Moderator</th>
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
                                                <br>
                                                <span class="simpl_bdg consultant_bdg">Consultant</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span>arahman@gmail.com</span>
                                        <span class="light_text d-block">Last Login : 30 Dec 2024 1:11 AM</span>
                                        <span class="light_text d-block">From : Bangladesh</span>
                                    </td>
                                    <td>
                                        <span class="bold_text">2503-1006-01</span>
                                    </td>
                                    <td>
                                        <div class="img_content">
                                            <div class="left">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" data-tooltip="Bangladesh" alt="Flag">
                                            </div>
                                            <div class="right">
                                                <span class="bold_text">Dhaka University</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        Postdoctoral Researcher
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Yes</span>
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
                                                <br>
                                                <span class="simpl_bdg ambassador_bdg">Ambassador</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span>johndoee@gmail.com</span>
                                        <span class="light_text d-block">Last Login : 30 Dec 2024 1:11 AM</span>
                                        <span class="light_text d-block">From : Austria</span>
                                    </td>
                                    <td>
                                        <span class="bold_text">2503-1006-01</span>
                                    </td>
                                    <td>
                                        <div class="img_content">
                                            <div class="left">
                                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" data-tooltip="Austria" alt="Flag">
                                            </div>
                                            <div class="right">
                                                <span class="bold_text">University of applied sciences</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        Academic Faculty
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg red_bdg">No</span>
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
                {{-- <div class="no_info_box">No information available</div> --}}
            </div>
        </div>
    </div>
</div>
@endsection