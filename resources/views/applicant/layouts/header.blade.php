<header class="site-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6" >
                <div class="left_part">
                    <div class="logo">
                        <a href="javascript:void()">
                            <img src="{{ asset('/web/images/ra-logo-new.png') }}" class="logo-light-mode" alt="">
                        </a>
                    </div>
                    <div class="hamburger">
                        <div class="show-hide-sidebar">
                            <i class="fi fi-rr-menu-burger"></i>
                        </div>
                    </div>
                    <div class="hi_user">Hi, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="round_ibox_flex">
                    {{-- <div class="expiry_box open_modal_page" data-url="{{route('modal-get',['name'=>'select_suitable_package'])}}" data-title="Upgrade your Subscription">
                        <div class="inner">
                            <div class="left">
                                <i class="fi fi-rr-diamond"></i>
                            </div>
                            <div class="right">
                                <span class="light_text d-block">Premium Subscription Expiry</span>
                                <span class="bold_text me-2">13 May 2024</span>
                                <span class="light_text">(14 days left)</span>
                            </div>
                        </div>
                    </div> --}}
                    {{-- <a href="{{ url('/applicant/profile') }}" type="button" class="btn gen_btn orange me-3"><i class="fi fi-rr-user me-1"></i>Profile & Proposal</a> --}}
                    {{-- <a href="{{ url('/applicant/payment-history') }}" class="round_ibtn transparent_bg" type="button" data-tooltip="Payment History" data-tooltip-position="bottom">
                        <i class="fi fi-rr-multitasking"></i>
                    </a> --}}
                    <button class="round_ibtn click_for_notification_list_popup transparent_bg" type="button" data-tooltip="New Notifications" data-tooltip-position="bottom">
                        <i class="fi fi-rr-bell-ring"></i>
                        @if(count($unreadnotifications) > 0)
                        <div class="counter">{{ count($unreadnotifications) }}</div>
                        @endif
                    </button>
                    <button class="round_ibtn user_info_drop ms-2" type="button">
                        <div class="user_info dropdown">
                            {{-- <div class="image dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('web/images/01.jpg') }}" alt="">
                            </div> --}}
                            <div class="text dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name, 0, 1)) }}
                            </div>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <li>
                                    <div class="flex_item">
                                        {{-- <div class="left">
                                            RM
                                            <img src="{{ asset('web/images/01.jpg') }}" alt="">
                                        </div> --}}
                                        <div class="right">
                                            <div class="main_line">
                                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                                            </div>
                                            <div class="sub_line">{{Auth::user()->email}}</div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item open_modal_page" href="javascript:void()" data-url="{{ route('modal-get',['name'=>'student_personal_info_update','id'=>Auth::user()->id])}}" data-title="Edit Personal Information">
                                        <i class="fi fi-rr-user me-2"></i>
                                        Edit Personal Information
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item open_modal_page" href="javascript:void()" data-url="{{ route('modal-get',['name'=>'student_email_change','id'=>Auth::user()->id])}}" data-title="Change Email">
                                        <i class="fi fi-rr-envelope me-2"></i>
                                        Change Email
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item open_modal_page" href="javascript:void()" data-url="{{ route('modal-get',['name'=>'student_password_change','id'=>Auth::user()->id])}}" data-title="Change Password">
                                        <i class="fi fi-rr-key me-2"></i>
                                        Change Password
                                    </a>
                                </li>
                                {{-- <li>
                                    <a class="dropdown-item" href="{{ url('applicant/profile-setting') }}">
                                        <i class="fi fi-rr-settings me-2"></i>
                                        Settings
                                    </a>
                                </li> --}}
                                <li>
                                    <a class="dropdown-item" href="{{ url('/applicant/std-logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fi fi-rr-sign-out-alt me-2"></i>
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ url('/applicant/std-logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="container-fluid bottom_container">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="main_nav">
                        <ul>
                            <li>Dashboard</li>
                            <li>My Applications</li>
                            <li>Research Supervisor Directory</li>
                            <li>Research Adverts</li>
                            <li>Research Café</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    @include('applicant.layouts.notification_list_popup')
</header>