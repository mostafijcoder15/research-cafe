<style>
    .my_profile_toggle_part{
        background: #fff;
        position: relative;
        display: none;
    }
    .my_profile_toggle_part .white_box{
        border: 1px solid #afaad62e;
        padding: 1rem;
        font-size: .85rem;
        min-height: 17.5rem;
    }
    .my_profile_toggle_part .white_box .name{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .my_profile_toggle_part .white_box table{
        width: 100%;
    }
    .my_profile_toggle_part .white_box table tr td{
        /* border-bottom: 1px solid #afaad62e; */
        padding: 0.1rem 0;
    }
    .my_profile_toggle_part .white_box table tr:last-child td{
        border-bottom: none;
        padding-bottom: 0;
    }
    .my_profile_toggle_part .white_box table tr td:first-child{
        color: #737578;
        font-size: .825rem;
        width: 9rem;
    }
    .my_profile_toggle_part .white_box .light_text{
        font-size: .825rem;
    }
    .my_profile_toggle_part .white_box .radio_box {
        display: flex;
        flex-wrap: wrap;
    }
    .my_profile_toggle_part .white_box .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    .my_profile_toggle_part .white_box .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .my_profile_toggle_part .white_box .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #ddd2db;
    }
    .my_profile_toggle_part .white_box .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .my_profile_toggle_part .white_box .radio_box label span:before {
        display: flex;
        flex-shrink: 0;
        content: "";
        background-color: #fff;
        width: 1em;
        height: 1em;
        border-radius: .25rem;
        margin-right: 0.375em;
        transition: 0.25s ease;
        box-shadow: inset 0 0 0 0.125em #ddd2db;
    }
    .my_profile_toggle_part .white_box hr {
        background-color: #afaad6;
        margin: 1rem 0 .75rem;
    }
    .my_profile_toggle_part .white_box .consultant_bdg {
        background: #ddd2db;
        color: #973d86;
    }
    .blur_profile.blur_active {
        filter: blur(5px);
        transition: 0.3s;
        background: rgb(0 0 0 / 20%);
    }
    /* .my_profile_toggle_part .my_profile_toggle_close{
        position: absolute;
        right: .75rem;
        bottom: 1.25rem;
    }
    .my_profile_toggle_part .my_profile_toggle_close a{
        color: #f57629;
        line-height: 32px;
    } */

    .my_profile_toggle_part .edit_email_box .otp_box {
        display: flex;
        gap: .5rem;
        align-items: center;
    }
    .my_profile_toggle_part .edit_email_box .otp_box .item input {
        width: 2rem;
        height: 2rem;
        text-align: center;
        font-size: .85rem;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        outline: none;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .my_profile_toggle_part .edit_email_box .otp_box .item input:focus {
        border-color: #afaad6;
    }
    .my_profile_toggle_part .edit_email_box .otp_box .item input::-webkit-outer-spin-button,
    .my_profile_toggle_part .edit_email_box .otp_box .item input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .my_profile_toggle_part .edit_email_box .otp_box .item input[type=number] {
        -moz-appearance: textfield; /* Firefox */
    }

</style>

<!-- Navbar STart -->
<header id="topnav" class="defaultscroll sticky tagline-height" style="background: url('{{ asset('website/banner/ra-bg-banner.png') }}');">
    <!-- TAGLINE START-->
    <div class="tagline">
        <div class="container">
            <div class="row">
                <div class="col-5">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item mb-0">
                            Hello,
                            <span class="hi_user">{{ Auth::guard('admin')->user()->name }}</span>
                        </li>
                    </ul>
                </div><!--end col-->
                <div class="col-7 text-end">
                    <ul class="list-inline mb-0">
                        {{-- <li class="list-inline-item mb-0">
                            <a href="{{ url('cafe/profile') }}">
                                <i class="fi fi-rr-user"></i>
                                My Profile
                            </a>
                        </li> --}}

                        {{-- <li class="list-inline-item mb-0">
                            <a href="{{ url('admin/host-verification') }}" class="{{ request()->is(['admin/host-verification']) ? 'current' : '' }}">
                                <i class="fi fi-rr-member-list"></i>
                                Host
                            </a>
                        </li> --}}

                        <li class="list-inline-item mb-0 position-relative">
                            <a href="{{ url('admin/host-verification') }}"
                            class="{{ request()->is(['admin/host-verification', 'admin/host-tracker', 'admin/payouts', 'admin/manage-session-details/*']) ? 'current' : '' }}">
                                <i class="fi fi-rr-member-list"></i>
                                Host 
                                @if($hostCount > 0)
                                    <span class="counter">
                                        {{ $hostCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <li class="list-inline-item mb-0">
                            <a href="{{ url('admin/manage-community') }}" class="{{ request()->is(['admin/manage-community', 'admin/my-community', 'admin/my-community-details', 'admin/community-group/*', 'admin/community-create', 'admin/community/edit/*', 'admin/community-request', 'admin/community-request/*']) ? 'current' : '' }}">
                                <i class="fi fi-rr-member-list"></i>
                                Community
                            </a>
                        </li>
                        <li class="list-inline-item mb-0">
                            <a href="{{ url('admin/registered-member-list') }}" class="{{ request()->is(['admin/registered-member-list']) ? 'current' : '' }}">
                                <i class="fi fi-rr-member-list"></i>
                                Members
                                @if($memberCount > 0)
                                    <span class="counter"> {{ $memberCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="list-inline-item mb-0">
                            <a href="{{ url('admin/moderator') }}" class="{{ request()->is(['admin/moderator', 'admin/moderator/*', 'admin/manage-event', 'admin/manage-workshop', 'admin/manage-course', 'admin/manage-service', 'admin/create-event', 'admin/create-workshop', 'admin/create-course', 'admin/manage-event-details']) ? 'current' : '' }}">
                                <i class="fi fi-rr-member-list"></i>
                                Sessions
                            </a>
                        </li>

                        <li class="list-inline-item mb-0">
                            <a href="javascript:void()" class="my_profile_toggle">
                                <i class="fi fi-rr-user"></i>
                                My Profile
                            </a>
                        </li>
                        {{-- <li class="list-inline-item mb-0">
                            <div class="dropdown">
                                <a href="javascript:void(0)" class="dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fi fi-rr-time-twenty-four"></i>
                                    My Services
                                    <i class="fi fi-rr-angle-small-down"></i>
                                </a>
                                <div class="dropdown-menu">
                                    <a href="javascript:void()" class="dropdown-item">
                                        <div class="menu_item">
                                            <div class="left">
                                                <i class="fi fi-rr-time-twenty-four"></i>
                                            </div>
                                            <div class="right">
                                                <span class="sub_line">Search by</span>
                                                Manage Services
                                            </div>
                                        </div>
                                    </a>
                                    <a href="javascript:void()" class="dropdown-item">
                                        <div class="menu_item">
                                            <div class="left">
                                                <i class="fi fi-rr-time-twenty-four"></i>
                                            </div>
                                            <div class="right">
                                                <span class="sub_line">Search by</span>
                                                Set-up My Services
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </li> --}}
                        <li class="list-inline-item mb-0">
                            <a href="{{ route('admin.logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fi fi-rr-sign-out-alt"></i>
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
    </div><!--end tagline-->
    <!-- TAGLINE END-->

    <div class="my_profile_toggle_part">
        <div class="container">
            <!-- Cafe Portal-->

            <!-- Cafe Admin Portal-->

            <div class="row">
            <div class="col-md-4">
                <div class="white_box my-3">
                    <div class="row">
                        <div class="col-md-10">
                            <h6 class="white_box_title">
                                <i class="fi fi-rr-user"></i>
                                Personal Information
                            </h6>
                        </div>
                    </div>
                    <div class="personal_box">
                        <table>
                            <tbody>
                                <tr>
                                    <td>Name</td>
                                    <td>{{ $adminUser->name }}</td>
                                </tr>
                                <tr>
                                    <td>Designation</td>
                                    <td>{{ $adminUser->designation }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="light_text">Email Address</div>
                            <div>{{ $adminUser->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-end mb-3">
                    <button type="button" class="btn gen_btn_cl my_profile_toggle_close me-0">Close</button>
                    {{-- <div class="action_btn my_profile_toggle_close" data-tooltip="Close">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-cross"></i>
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Logo container-->
        <a class="logo" href=" {{ url('admin/dashboard')}}">
            <span class="logo-light-mode">
                <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-dark" height="34" alt="">
                <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-light" height="34" alt="">
            </span>
            <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" height="24" class="logo-dark-mode" alt="">
        </a>

        @if (Request::is('admin/moderator'))
            <div class="mod_dash">
                Moderator Dashboard
            </div>

        @elseif (Request::is('admin/registered-member-list'))
            <div class="mod_dash">
                Manage Members
            </div>
        @elseif (Request::is('member-profile'))
            <div class="mod_dash">
                Member Profile
            </div>
        @endif
        <!-- End Logo container-->
        <div class="menu-extras">
            <div class="menu-item">
                <!-- Mobile menu toggle-->
                <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </div>
        </div>

        <div id="navigation">
            <!-- Navigation Menu-->
            <ul class="navigation-menu nav-light">
                @if (Request::is(['admin/moderator', 'admin/moderator/*', 'admin/manage-event', 'admin/manage-workshop', 'admin/manage-course', 'admin/manage-service', 'admin/create-event-new', 'admin/create-workshop', 'admin/create-course', 'admin/manage-event/details/*', 'admin/manage-workshop/details/*', 'admin/manage-course/details/*']))
                    <li><a href="{{ url('admin/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                    <li class="{{ request()->is(['admin/create-event', 'admin/manage-event/details/*']) ? 'active' : '' }}"><a href="{{ url('admin/manage-event') }}" class="sub-menu-item">Manage Event</a></li>
                    <li class="{{ request()->is(['admin/create-workshop', 'admin/manage-workshop/details/*']) ? 'active' : '' }}"><a href="{{ url('/admin/manage-workshop') }}" class="sub-menu-item">Manage Workshop</a></li>
                    <li class="{{ request()->is(['admin/create-course', 'admin/manage-course/details/*']) ? 'active' : '' }}"><a href="{{ url('/admin/manage-course') }}" class="sub-menu-item">Manage Course</a></li>
                    {{-- <li><a href="{{ url('/admin/manage-service') }}" class="sub-menu-item">Manage Services</a></li> --}}
                @elseif (Request::is(['admin/host-verification', 'admin/host-tracker', 'admin/payouts', 'admin/manage-session-details/*']))
                    <li><a href="{{ url('/admin/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                    <li><a href="{{ url('/admin/host-tracker') }}" class="sub-menu-item">Host Tracker</a></li>
                    <li class="{{ request()->is('admin/payouts') ? 'active' : '' }}"><a href="{{ url('/admin/payouts') }}" class="sub-menu-item">Host Payouts</a></li>
                @elseif (Request::is([
                    'admin/manage-community',
                    'admin/my-community',
                    'admin/my-community-details',
                    'admin/community-create',
                    'admin/community/edit/*',
                    'admin/community-group/*',
                    'admin/community-request',
                    'admin/community-request/*',
                ]))
                    <li><a href="{{ url('/admin/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                    <li class="{{ request()->is(['admin/community-request', 'admin/community-request/*']) ? 'active' : '' }}"><a href="{{ url('/admin/community-request') }}" class="sub-menu-item">Community Request</a></li>
                @else
                    <li class="{{ request()->is(['admin/dashboard', 'admin/dashboard-new']) ? 'active' : '' }}"><a href="{{ url('/admin/dashboard') }}" class="sub-menu-item">Dashboard</a></li>
                    {{-- <li><a href="{{ url('/admin/question-category') }}" class="sub-menu-item">Q&A</a></li> --}}
                    {{-- <li class="has-submenu parent-menu-item">
                        <a href="javascript:void(0)">My Account</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li>
                                <a href="{{ url('/admin/my-event') }}" class="sub-menu-item">
                                    <div class="menu_item">
                                        <div class="left">
                                            <i class="fi fi-rr-calendar-image"></i>
                                        </div>
                                        <div class="right">
                                            My Event
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/admin/my-workshop') }}" class="sub-menu-item">
                                    <div class="menu_item">
                                        <div class="left">
                                            <i class="fi fi-rr-calendar-image"></i>
                                        </div>
                                        <div class="right">
                                            My Workshop
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/admin/my-course') }}" class="sub-menu-item">
                                    <div class="menu_item">
                                        <div class="left">
                                            <i class="fi fi-rr-department"></i>
                                        </div>
                                        <div class="right">
                                            My Course
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/admin/my-service') }}" class="sub-menu-item">
                                    <div class="menu_item">
                                        <div class="left">
                                            <i class="fi fi-rr-time-twenty-four"></i>
                                        </div>
                                        <div class="right">
                                            My Services
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                    {{-- <li class="{{ request()->is(['admin/my-community', 'admin/my-community-details']) ? 'active' : '' }}"><a href="{{ url('/admin/my-community') }}" class="sub-menu-item">Community</a></li> --}}
                    {{-- <li><a href="javascript:void()" class="sub-menu-item">Resource</a></li> --}}
                @endif
            </ul><!--end navigation menu-->
        </div><!--end navigation-->
    </div><!--end container-->
</header><!--end header-->
<!-- Navbar End -->



