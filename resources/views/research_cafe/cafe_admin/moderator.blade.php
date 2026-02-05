@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Moderator @endpush
@push('css')
<style>
    .line_tbl .light_text .fi{
        position: relative;
        top: .125rem;
        margin-right: .25rem;
    }
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Manage Event
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ ('create-event') }}" type="button" class="btn gen_btn">Create New Event</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Event Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>
                                        <a href="{{ url('manage-event-details') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta, modi?</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-video-camera-alt"></i>
                                            Online
                                        </span>
                                        {{-- <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span> --}}
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg green_bdg">Paid</span> <br>
                                        £50
                                    </td>
                                    <td>
                                        10-6
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>
                                        <a href="{{ url('manage-event-details') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Sheffield, United Kingdom
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span>
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg">Free</span>
                                    </td>
                                    <td>
                                        10-3
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Event available</div> --}}
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Manage Workshop
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ ('create-workshop') }}" type="button" class="btn gen_btn">Create New Workshop</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Workshop Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>
                                        <a href="{{ url('manage-event-details') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta, modi?</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-video-camera-alt"></i>
                                            Online
                                        </span>
                                        {{-- <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span> --}}
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg green_bdg">Paid</span> <br>
                                        £50
                                    </td>
                                    <td>
                                        10-6
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>
                                        <a href="{{ url('event-details-new') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Sheffield, United Kingdom
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span>
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg">Free</span>
                                    </td>
                                    <td>
                                        10-3
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Workshop available</div> --}}
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-department"></i>
                    Manage Course
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ ('create-course') }}" type="button" class="btn gen_btn">Create New Course</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Course Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>
                                        <a href="{{ url('manage-event-details') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta, modi?</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-video-camera-alt"></i>
                                            Online
                                        </span>
                                        {{-- <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span> --}}
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg green_bdg">Paid</span> <br>
                                        £50
                                    </td>
                                    <td>
                                        10-6
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>
                                        <a href="{{ url('event-details-new') }}" class="bold_text hov_clr d-block">Lorem ipsum dolor sit amet consectetur adipisicing.</a>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Sheffield, United Kingdom
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </span>
                                        <span class="simpl_bdg ms-2">Beginner</span>
                                    </td>
                                    <td>
                                        13 Dec 2025, 4:45 PM
                                        <br>
                                        <span class="text-warning">7 days left</span>
                                    </td>
                                    <td>
                                        Research Admission
                                    </td>
                                    <td>
                                        <span class="simpl_bdg">Free</span>
                                    </td>
                                    <td>
                                        10-3
                                    </td>
                                    <td class="text-center">
                                        <span class="simpl_bdg green_bdg">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown action_btn custom_drop mx-auto">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                <i class="fi fi-rr-menu-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item">Edit</a></li>
                                                <li><a class="dropdown-item">Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="no_info_box">No Course available</div> --}}
            </div>
        </div>
    </div>
</div>
@endsection