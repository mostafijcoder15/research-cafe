<style>
    .my_profile_toggle_part{
        background: #fff;
        position: relative;
        display: none; /* hide until "My Profile" is opened — prevents page flash on load */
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

    .my_profile_toggle_part .edit_email_box,
    .my_profile_toggle_part .edit_institute_box,
    .my_profile_toggle_part .edit_personal_box {
        display: none;
    }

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

    /* ════════════════════════════════════════════
    WELCOME BANNER
    ════════════════════════════════════════════ */
    #hostBanner {
        /* position: fixed;
        top: 156px;
        left: 0; */
        width: 100%;
        z-index: 999;
        transition: transform 0.3s ease;
    }
    #hostBanner.hide {
        transform: translateY(-100%);
    }
    .host-banner {
        background: #ddd2db;
        padding: 16px 20px;
        gap: 14px;
        position: relative;
    }
    .host-banner .title {
        font-size: 16px;
        font-weight: 600;
        color: var(--navy);
        letter-spacing: -0.2px;
        line-height: 1.25;
            margin-bottom: 10px;
    }
    .host-banner p {
        font-size: 14px;
        color: #4e4b6ec9;
    }
    .host-banner p .bold {
        font-weight: 700;
        font-size: 13px;
    }
    .host-banner .d-flex .gen-badge {
        /* border-radius: 20px;
        color: #0e5030;
        background: rgba(20, 140, 80, 0.12);
        border: 1px solid rgba(20, 140, 80, 0.25); */
    }
    .host-banner .col-md-3{
        align-content: center;
    }
    .host-banner .col-md-3 .btn .fi{
        top: 1.5px;
        position: relative;
        margin-right: 6px;
    }
    .host-banner .host-close {
        background: none;
        border: none;
        font-size: 18px;
        color: var(--text-muted);
        cursor: pointer;
        padding: 2px;
        flex-shrink: 0;
        position: absolute;
        right: 12px;
        top: 0;
    }
    body:has(.host-banner) section {
        padding-top: 280px;
    }
    body:has(.host-banner.submitted) section {
        padding-top: 255px;
    }
    .role-badge{
        float: right;
        margin-top: 2.5rem;
        margin-right: .25rem;
        gap: 10px;
        display: flex;
    }
    .role-badge .gen-badge{
        position: relative;
        overflow: hidden;
        padding: 3px 12px;
        font-weight: 300;
        background: #6a658f;
        color: #fff;
    }
    .role-badge .gen-badge.consultant{
        background: #b76b34bf;
    }
    .nav-booking-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 8px;
        margin-left: 8px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        background: var(--accent, #c0392b);
        color: #fff;
        vertical-align: middle;
    }

</style>

<!-- Navbar STart -->
<header id="topnav" class="defaultscroll sticky tagline-height">
    <div class="head" style="background: url('{{ asset('website/banner/ra-bg-banner.png') }}');">
        <!-- TAGLINE START-->
        <div class="tagline">
            <div class="container">
                <div class="row">
                    <div class="col-5">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item mb-0">
                                Hello,
                                <span class="hi_user">{{ Auth::guard('researchcafe')->user()->first_name }} {{ Auth::guard('researchcafe')->user()->last_name }}</span>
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

                            {{-- @if(Auth::guard('researchcafe')->user()->host_dashboard_access == 2) <!--2 for approved-->
                                <li class="list-inline-item mb-0">
                                    <a href="{{ url('/consultant-dashboard') }}" class="{{ request()->is(['consultant-dashboard', 'event/details/*', 'manage-session-details/*', 'host-earnings']) ? 'current' : '' }}">
                                        <i class="fi fi-rr-house-user"></i>
                                        Host Dashboard
                                    </a>
                                </li>
                            @endif --}}

                            @php
                                $showHostDashboard = $cafeProfile
                                    && (int) $cafeProfile->host_dashboard_access === 2
                                    && (int) optional($cafeProfile->host_member)->status === 1;
                                $hostDashboardActive = request()->is([
                                    'consultant-dashboard',
                                    'manage-session-details/*',
                                    'host-earnings',
                                    'consultant-agreement',
                                    'consultant/workshop/*',
                                    'consultant/course/*',
                                    'create-workshop-guide',
                                    'create-course-guide'
                                ]);

                                if (Request::is('event/details/*') && $showHostDashboard) {
                                    $id = request()->route('id');
                                    $host_event = \App\Models\Event::find($id);

                                    if (
                                        $host_event
                                        && in_array($host_event->create_type, ['course', 'workshop'], true)
                                        && (int) $host_event->host_member_id === (int) Auth::guard('researchcafe')->id()
                                    ) {
                                        $hostDashboardActive = true;
                                    }
                                }
                            @endphp

                            @if($showHostDashboard)
                                <li class="list-inline-item mb-0">
                                    <a href="{{ url('/consultant-dashboard') }}"
                                    class="{{ $hostDashboardActive ? 'current' : '' }}">
                                        <i class="fi fi-rr-house-user"></i>
                                        Consultant Dashboard
                                    </a>
                                </li>
                            @endif
                            {{-- <li class="list-inline-item mb-0">
                                <a href="{{ url('/cafe-wallet') }}"
                                class="{{ Request::is('cafe-wallet') ? 'current' : '' }}">
                                    <i class="fi fi-rr-wallet"></i>
                                    My Wallet
                                </a>
                            </li> --}}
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
                                <a href="{{ route('cafe.logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fi fi-rr-sign-out-alt"></i>
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('cafe.logout') }}" method="POST" class="d-none">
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
                                <div class="col-md-2">
                                    <div class="action_btn edit_personal" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="personal_box">
                                <table>
                                    <tbody>
                                        <tr>
                                            <td>Name</td>
                                            <td>{{ $cafeProfile->first_name }} {{ $cafeProfile->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Date of Birth</td>
                                            <td>{{ dDate($cafeProfile->dob) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nationality</td>
                                            <td>{{ optional($cafeProfile->country)->name ?? ''}}</td>
                                        </tr>
                                        <tr>
                                            <td>Gender</td>
                                            <td>{{ $cafeProfile->gender =='male' ? 'Male' : 'Female' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                @if(optional($cafeProfile->presentLocation)->name)
                                    <div class="my-3">
                                        <div class="light_text">Present Location</div>
                                        <div>{{ $cafeProfile->presentLocation->name}}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="edit_personal_box">
                                <form class="personal_information_update_form" method="POST" action="{{ route('ajax-post',['name'=>'personal_information_update'])}}">
                                    {{ csrf_field() }}
                                    <div class="row">
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="name">First Name</label>
                                            <input type="text" class="form-control" name="first_name" value="{{ $cafeProfile->first_name }}" autocomplete="off">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="name">Last Name</label>
                                            <input type="text" class="form-control" name="last_name" value="{{ $cafeProfile->last_name }}" autocomplete="off">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="dob">Dafe of Birth</label>
                                            <input type="text" class="form-control dob" name="dob" value="{{ dDate($cafeProfile->dob) }}" autocomplete="off">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="nationality">Nationality</label>
                                            <select name="nationality" class="form-control" id="">
                                                <option value="" selected disabled>Select one</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}" {{ $country->id == $cafeProfile->nationality ? 'selected' : ''}}>{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="gender">Gender</label>
                                            <select name="gender" class="form-control" id="">
                                                <option value="" selected disabled>Select one</option>
                                                <option value="male" {{ $cafeProfile->gender == 'male' ? 'selected' : ''}}>Male</option>
                                                <option value="female" {{ $cafeProfile->gender == 'female' ? 'selected' : ''}}>Female</option>
                                                <option value="other" {{ $cafeProfile->gender == 'other' ? 'selected' : ''}}>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="present_location">Present Location</label>
                                            <select name="present_location" class="form-control" id="">
                                                <option value="" selected disabled>Select one</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}" {{ $country->id == $cafeProfile->present_location ? 'selected' : ''}}>{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 form-group text-end">
                                            <button type="button" class="btn gen_btn_cl edit_personal_box_close">
                                                <i class="fi fi-rr-cross"></i>
                                            </button>
                                            <button class="btn gen_btn">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-10">
                                    <div class="light_text">Email Address</div>
                                    <div>{{ $cafeProfile->email }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="action_btn edit_email" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="edit_email_box mt-3">
                                <form class="new_email_update_form" method="POST" action="{{ route('ajax-post',['name'=>'profile_new_email_otp_send'])}}">
                                    {{ csrf_field() }}
                                    <div class="row">
                                        <div class="col-md-12 form-group mb-3">
                                            <label class="form-label" for="new_email">Write your new email</label>
                                            <input type="email" class="form-control new_email" name="new_email" value="{{ $newEmail }}" placeholder="Write your new email" autocomplete="off" @if($pendingVerifiyOtp) disabled @endif>
                                        </div>
                                        <div class="col-md-12 form-group text-end">
                                            <button type="button" class="btn gen_btn_cl edit_email_box_close">
                                                <i class="fi fi-rr-cross"></i>
                                            </button>
                                            <button class="btn gen_btn update_btn_disabled" @if($pendingVerifiyOtp) disabled @endif>Update</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="@if(!$pendingVerifiyOtp) d-none @endif" id="otp_verify">
                                    <form class="form_submit_conf" action="{{ route('ajax-post', ['name'=>'cafe_email_otp_verification']) }}" method="POST">
                                        <div class="row mt-3">
                                            <div class="col-md-8">
                                                <label for="" class="form-label">We've sent a 5-digit OTP code to your email. Please check your inbox, enter the code below, and click the Confirm button to verify your email.</label>
                                                <div class="otp_box">
                                                    <div class="item">
                                                        <input type="text" name="otp1" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                                                    </div>
                                                    <div class="item">
                                                        <input type="text" name="otp2" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                                                    </div>
                                                    <div class="item">
                                                        <input type="text" name="otp3" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                                                    </div>
                                                    <div class="item">
                                                        <input type="text" name="otp4" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                                                    </div>
                                                    <div class="item">
                                                        <input type="text" name="otp5" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <button class="btn gen_btn confirm_btn disabled">Confirm</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white_box my-3">
                            <div class="row">
                                <div class="col-md-10">
                                    <h6 class="white_box_title">
                                        <i class="fi fi-rr-school"></i>
                                        Institute currently associated with
                                    </h6>
                                </div>
                                <div class="col-md-2">
                                    <div class="action_btn edit_institute" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="institute_box">
                                @php
                                    $academicLevels = [
                                        '00' => 'Below Undergraduate',
                                        '01' => 'Undergraduate',
                                        '02' => 'PostGraduate',
                                        '03' => 'PhD Student',
                                        '04' => 'PhD Candidate',
                                        '05' => 'Post PhD or Higher',
                                        '06' => 'Degree',
                                        '07' => 'Bachelor',
                                        '08' => 'Masters',
                                        '09' => 'MPhil',
                                        '10' => 'PhD Candidate',
                                    ];

                                    // Match signup_form_cafe_demo.blade.php academic level rules per current_level
                                    $heightLevelOptionsByCurrentLevel = [
                                        1 => ['06', '07', '08', '09'],              // Student
                                        2 => ['07', '08', '09'],                     // PhD Applicant
                                        3 => ['07', '08', '09'],                     // PhD Student
                                        4 => ['05'],                                 // Postdoctoral Researcher
                                        5 => ['07', '08', '09', '10', '05'],         // Academic Faculty
                                        6 => ['00', '01', '02', '03', '04', '05'],   // Research Professional
                                    ];

                                    $storedHeightLevel = $cafeProfile->height_academic_level;
                                    if ($storedHeightLevel !== null && $storedHeightLevel !== '') {
                                        $storedHeightLevel = str_pad((string) $storedHeightLevel, 2, '0', STR_PAD_LEFT);
                                    }

                                    $heightLevelOptions = $heightLevelOptionsByCurrentLevel[$cafeProfile->current_level] ?? [];
                                    if (!empty($storedHeightLevel) && !in_array($storedHeightLevel, $heightLevelOptions, true)) {
                                        $heightLevelOptions = array_values(array_unique(array_merge([$storedHeightLevel], $heightLevelOptions)));
                                    }

                                    $currentLevelLabels = [
                                        1 => 'Student',
                                        2 => 'PhD Applicant',
                                        3 => 'PhD Student',
                                        4 => 'Postdoctoral Researcher',
                                        5 => 'Academic Faculty',
                                        6 => 'Research Professional',
                                    ];
                                @endphp
                                <table>
                                    <tbody>
                                        @if(!empty($cafeProfile->university))
                                            <tr>
                                                <td>Institute Name</td>
                                                <td>{{ $cafeProfile->university }}</td>
                                            </tr>
                                        @endif
                                        {{-- Not Allow designation for student --}}
                                        @if(in_array($cafeProfile->current_level, [4,6]))
                                            @if(!empty($cafeProfile->designation))
                                                <tr>
                                                    <td>Designation</td>
                                                    <td>{{ $cafeProfile->designation }}</td>
                                                </tr>
                                            @endif
                                        @endif
                                        @if(!empty($cafeProfile->institute_country))
                                        <tr>
                                            <td>Location</td>
                                            <td>{{ optional($cafeProfile->instituteCountry)->name ?? ''}}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td>Current Status</td>
                                            <td>{{ $currentLevelLabels[$cafeProfile->current_level] ?? 'Not specified' }}</td>
                                            {{-- Old display code
                                            <td>
                                                @if($cafeProfile->current_level == 1)
                                                    Student
                                                @elseif($cafeProfile->current_level == 2)
                                                    PhD Applicant
                                                @elseif($cafeProfile->current_level == 3)
                                                    PhD Student
                                                @elseif($cafeProfile->current_level == 4)
                                                    Postdoctoral Researcher
                                                @elseif($cafeProfile->current_level == 5)
                                                    Academic Faculty
                                                @elseif($cafeProfile->current_level == 6)
                                                    Research Professional
                                                @endif
                                            </td>
                                            --}}
                                        </tr>
                                        <tr>
                                            <td>Highest Academic Level</td>
                                            <td>{{ $academicLevels[$storedHeightLevel] ?? 'Not specified' }}</td>
                                            {{-- Old display code
                                            <td>
                                                @if($cafeProfile->height_academic_level == '00')
                                                    Below Undergraduate
                                                @elseif($cafeProfile->height_academic_level == '01')
                                                    Undergraduate
                                                @elseif($cafeProfile->height_academic_level == '02')
                                                    PostGraduate
                                                @elseif($cafeProfile->height_academic_level == '03')
                                                    PhD Student
                                                @elseif($cafeProfile->height_academic_level == '04')
                                                    PhD Candidate
                                                @elseif($cafeProfile->height_academic_level == '05')
                                                    Post PhD or Higher
                                                @elseif($cafeProfile->height_academic_level == '06')
                                                    Degree
                                                @elseif($cafeProfile->height_academic_level == '07')
                                                    Bachelor
                                                @elseif($cafeProfile->height_academic_level == '08')
                                                    Masters
                                                @elseif($cafeProfile->height_academic_level == '09')
                                                    MPhil
                                                @elseif($cafeProfile->height_academic_level == '10')
                                                    PhD Candidate
                                                @endif
                                            </td>
                                            --}}
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div>
                                    @php
                                        $purposeTexts = [
                                            1 => 'To advance research skill for my dissertation',
                                            2 => 'To prepare for a PhD with insights and guidance',
                                            3 => 'To learn research skills for freelancing work',
                                            4 => 'To support my PhD Journey',
                                            5 => 'To support my academic career as a teacher',
                                            6 => 'To gain research skills for a non-academic career.',
                                            7 => 'To advance my research skills for freelancing work.',
                                            8 => 'To gain research skills for my career growth.',
                                            9 => 'Others',
                                        ];
                                        $purposes = json_decode($cafeProfile->joining_purpose, true);
                                        if (!is_array($purposes)) {
                                            $purposes = $purposes ? [$purposes] : [];
                                        }
                                    @endphp
                                    @if(!empty($purposes))
                                        <div class="light_text">Purpose of Joining</div>
                                        <div>
                                            <ul class="list-disc pl-5">
                                                @foreach($purposes as $purpose)
                                                    @if(isset($purposeTexts[$purpose]))
                                                        <li>
                                                            {{ $purposeTexts[$purpose] }}
                                                            @if($purpose == 9 && !empty($cafeProfile->others_joining_purpose_reaseons))
                                                                – {{ $cafeProfile->others_joining_purpose_reaseons }}
                                                            @endif
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="edit_institute_box">
                                <form class="institut_currently_update_form" method="POST" action="{{ route('ajax-post',['name'=>'institut_currently_updated'])}}">
                                    {{ csrf_field() }}
                                    <div class="row">
                                        @if(!empty($cafeProfile->university))
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="institute_name">Name</label>
                                                <input type="text" class="form-control" name="institute_name" value="{{ $cafeProfile->university }}" autocomplete="off">
                                            </div>
                                        @endif

                                        @if(in_array($cafeProfile->current_level, [4,6]))
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="designation">Designation</label>
                                                <input type="text" class="form-control" name="designation" value="{{ $cafeProfile->designation }}" autocomplete="off">
                                            </div>
                                        @endif
                                        @if(!empty($cafeProfile->institute_country))
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label" for="location">Location</label>
                                                <select name="institute_country" class="form-control">
                                                    <option value="" selected disabled>Select one</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}" {{ $country->id == $cafeProfile->institute_country ? 'selected' : ''}}>{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label" for="current_level">Current Status</label>
                                            <select class="form-control" id="current_level" disabled>
                                                <option disabled {{ empty($cafeProfile->current_level) ? 'selected' : '' }}>Select current status</option>
                                                @foreach($currentLevelLabels as $levelId => $levelLabel)
                                                    <option value="{{ $levelId }}" {{ (int) $cafeProfile->current_level === $levelId ? 'selected' : '' }}>
                                                        {{ $levelLabel }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            {{-- Old form code
                                            <select class="form-control" disabled>
                                                <option value="1" {{ $cafeProfile->current_level == 1 ? 'selected' : '' }}>Student</option>
                                                <option value="2" {{ $cafeProfile->current_level == 2 ? 'selected' : '' }}>PhD Applicant</option>
                                                <option value="3" {{ $cafeProfile->current_level == 3 ? 'selected' : '' }}>PhD Student</option>
                                                <option value="4" {{ $cafeProfile->current_level == 4 ? 'selected' : '' }}>Postdoctoral Researcher</option>
                                                <option value="5" {{ $cafeProfile->current_level == 5 ? 'selected' : '' }}>Academic Faculty</option>
                                                <option value="6" {{ $cafeProfile->current_level == 6 ? 'selected' : '' }}>Research Professional</option>
                                            </select>
                                            --}}

                                            <input type="hidden" name="current_level" value="{{ $cafeProfile->current_level }}">

                                        </div>
                                        <div class="col-md-12 form-group mb-3">
                                            <label class="form-label" for="height_academic_level">Highest Academic Level</label>
                                            <select name="height_academic_level" class="form-control">
                                                <option disabled {{ empty($storedHeightLevel) ? 'selected' : '' }}>Select your highest academic level</option>
                                                @foreach($heightLevelOptions as $levelValue)
                                                    <option value="{{ $levelValue }}" {{ $storedHeightLevel === $levelValue ? 'selected' : '' }}>
                                                        {{ $academicLevels[$levelValue] ?? $levelValue }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            {{-- Old form code
                                            @if(in_array($cafeProfile->current_level, [1,2,3,5]))
                                                <select name="height_academic_level" class="form-control">
                                                    <option disabled>Select your highest academic level</option>
                                                    @if($cafeProfile->current_level == 1)
                                                        <option value="06" {{ $cafeProfile->height_academic_level == '06' ? 'selected' : '' }}>Degree</option>
                                                    @endif
                                                    <option value="07" {{ $cafeProfile->height_academic_level == '07' ? 'selected' : '' }}>Bachelor</option>
                                                    <option value="08" {{ $cafeProfile->height_academic_level == '08' ? 'selected' : '' }}>Masters</option>
                                                    <option value="09" {{ $cafeProfile->height_academic_level == '09' ? 'selected' : '' }}>MPhil</option>
                                                    @if($cafeProfile->current_level == 5)
                                                        <option value="10" {{ $cafeProfile->height_academic_level == '10' ? 'selected' : '' }}>PhD Candidate</option>
                                                        <option value="05" {{ $cafeProfile->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                                                    @endif
                                                </select>
                                            @else
                                                <select name="height_academic_level" class="form-control">
                                                    <option disabled>Select your highest academic level</option>
                                                    @if($cafeProfile->current_level == 6)
                                                        <option value="00" {{ $cafeProfile->height_academic_level == '00' ? 'selected' : '' }}>Below Undergraduate</option>
                                                        <option value="01" {{ $cafeProfile->height_academic_level == '01' ? 'selected' : '' }}>Undergraduate</option>
                                                        <option value="02" {{ $cafeProfile->height_academic_level == '02' ? 'selected' : '' }}>PostGraduate</option>
                                                        <option value="03" {{ $cafeProfile->height_academic_level == '03' ? 'selected' : '' }}>PhD Student</option>
                                                        <option value="04" {{ $cafeProfile->height_academic_level == '04' ? 'selected' : '' }}>PhD Candidate</option>
                                                        <option value="05" {{ $cafeProfile->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                                                    @elseif($cafeProfile->current_level == 4)
                                                        <option value="05" {{ $cafeProfile->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                                                    @endif
                                                </select>
                                            @endif
                                            --}}
                                        </div>
                                        <div class="col-md-12 form-group mb-3">
                                            <label class="form-label" for="joining_purpose">Purpose of Joining</label>
                                            <div class="radio_box">
                                                @if(in_array($cafeProfile->current_level, [1]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="1" {{ in_array(1, $purposes) ? 'checked' : '' }} id="advance_research_skill"/>
                                                        <span>To advance research skill for my dissertation</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [1,5,6]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="2" {{ in_array(2, $purposes) ? 'checked' : '' }} id="insights_and_guidance"/>
                                                        <span>To prepare for a PhD with insights and guidance</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [1,2,3,5]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="3" {{ in_array(3, $purposes) ? 'checked' : '' }} id="freelancing_work"/>
                                                        <span>To learn research skills for freelancing work</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [2,3]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="4" {{ in_array(4, $purposes) ? 'checked' : '' }} id="PhD_Journey"/>
                                                        <span>To support my PhD Journey</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [3,5]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="5" {{ in_array(5, $purposes) ? 'checked' : '' }} id="academic_career"/>
                                                        <span>To support my academic career as a teacher</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [2,3,5]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="6" {{ in_array(6, $purposes) ? 'checked' : '' }} id="non_academic_career"/>
                                                        <span>To gain research skills for a non-academic career.</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [4,6]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="7" {{ in_array(7, $purposes) ? 'checked' : '' }} id="advance_freelancing_work"/>
                                                        <span>To advance my research skills for freelancing work.</span>
                                                    </label>

                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="8" {{ in_array(8, $purposes) ? 'checked' : '' }} id="career_growth"/>
                                                        <span>To gain research skills for my career growth.</span>
                                                    </label>
                                                @endif
                                                @if(in_array($cafeProfile->current_level, [1,2,3,4,5,6]))
                                                    <label>
                                                        <input type="checkbox" name="joining_purpose[]" value="9" {{ in_array(9, $purposes) ? 'checked' : '' }} id="others"/>
                                                        <span>Others
                                                            {{-- -{{ $cafeProfile->others_joining_purpose_reaseons ?? 'Pls write the reason'}}  --}}
                                                        </span>
                                                    </label>
                                                @endif
                                            </div>

                                            <input type="text"
                                                class="form-control mt-2 {{ in_array(9, $purposes) ? '' : 'd-none' }}"
                                                name="others_joining_purpose_reaseons"
                                                id="others_reaseons"
                                                placeholder="Write the reason"
                                                autocomplete="off"
                                                maxlength="30"
                                                value="{{ old('others_joining_purpose_reaseons', $cafeProfile->others_joining_purpose_reaseons ?? '') }}">
                                        </div>
                                        <div class="col-md-12 form-group text-end">
                                            <button type="button" class="btn gen_btn_cl edit_institute_box_close">
                                                <i class="fi fi-rr-cross"></i>
                                            </button>
                                            <button class="btn gen_btn">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white_box my-3">
                            <h6 class="white_box_title">
                                <i class="fi fi-rr-membership-vip"></i>
                                Membership Details
                            </h6>
                            <table>
                                <tbody>
                                    <tr>
                                        <td>Joining Date</td>
                                        <td>{{ dDate($cafeProfile->created_at) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Membership Type</td>
                                        <td>Basic</td>
                                    </tr>
                                </tbody>
                            </table>
                            @if($cafeProfile->host_dashboard_access == 2 && (int) optional($cafeProfile->host_member)->status === 1)
                                <hr>
                                <div class="row">
                                    <div class="col-md-10">
                                        Are you a consultant of Research Café ?
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="simpl_bdg green_bdg">Yes</span>
                                    </div>
                                </div>
                             @endif
                            {{-- <hr>
                            @if($cafeProfile->host_dashboard_access == 2)
                                <div class="row">
                                    <div class="col-md-10">
                                       Host dashboard access?
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="simpl_bdg green_bdg">Yes</span>
                                    </div>
                                </div>
                            @endif --}}
                            {{-- <hr> --}}
                            {{-- <div class="row mb-2">
                                <div class="col-md-10">
                                    Are you member of Research Admission?
                                </div>
                                <div class="col-md-2 text-end">
                                     <div class="radio_box">
                                        <label>
                                            <input type="radio" name="radio" checked/>
                                            <span>Yes</span>
                                        </label>
                                        <label>
                                            <input type="radio" name="radio"/>
                                            <span>No</span>
                                        </label>
                                    </div>
                                    <span class="simpl_bdg red_bdg">No</span>
                                   <span class="simpl_bdg green_bdg">No</span>
                                </div>
                            </div> --}}
                            {{-- <div>
                                <div class="light_text">Research Admission Role</div>
                                <span class="simpl_bdg consultant_bdg">Consultant</span>
                            </div> --}}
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
            <a class="logo" href="{{ url('dashboard') }}">
                <span class="logo-light-mode">
                    <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-dark" height="34" alt="">
                    <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-light" height="34" alt="">
                </span>
                <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" height="24" class="logo-dark-mode" alt="">
            </a>

            {{-- @if(!empty($cafeProfile->membership_number))
                <div class="membership_no">
                    Your Membership Number: &nbsp;<strong>{{ $cafeProfile->membership_number }}</strong>
                </div>
            @endif --}}
            <div class="role-badge">
                <span class="gen-badge"><i class="fi fi-rr-user"></i>Member</span>
                {{-- <span class="gen-badge"><i class="fi fi-rr-users-alt"></i>Community Ambassador</span> --}}
                {{-- <span class="gen-badge"><i class="fi fi-rr-user-shield"></i>Community Advisor</span> --}}
                {{-- <span class="gen-badge"><i class="fi fi-rr-briefcase"></i>Advisor</span> --}}
                {{-- <span class="gen-badge"><i class="fi fi-rr-auction"></i>Moderator</span> --}}
                @if($cafeProfile->host_dashboard_access == 2 && (int) optional($cafeProfile->host_member)->status === 1)
                    <span class="gen-badge consultant"><i class="fi fi-rr-tie"></i>Consultant</span>
                @endif
                {{-- <span class="gen-badge"><i class="fi fi-rr-memo-circle-check"></i>Community Secretary</span> --}}
            </div>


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
                        {{-- @if (Request::is(['manage-workshop', 'manage-course', 'manage-service', 'create-event', 'create-workshop', 'create-course', 'manage-event-details']))
                            <li><a href="{{ url('/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                            <li class="{{ request()->is(['create-workshop']) ? 'active' : '' }}"><a href="{{ url('manage-workshop') }}" class="sub-menu-item">Manage Workshop</a></li>
                            <li class="{{ request()->is(['create-course']) ? 'active' : '' }}"><a href="{{ url('manage-course') }}" class="sub-menu-item">Manage Course</a></li>
                            <li><a href="{{ url('manage-service') }}" class="sub-menu-item">Manage Services</a></li>
                        @else --}}
                        {{-- @if (Request::is(['consultant-dashboard', 'event/details/*', 'manage-session-details/*', 'host-earnings']))
                            <li><a href="{{ url('/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                            <li><a href="{{ url('/host-earnings') }}" class="sub-menu-item">Host Earnings</a></li> --}}
                        {{-- @php
                            $event = null;

                            if (Request::is('event/details/*')) {
                                $id = request()->route('id'); // যদি route parameter এর নাম id হয়
                                $event = \App\Models\Event::find($id);
                            }
                        @endphp --}}
                        @php
                            $navHostEvent = null;
                            $authCafeUser = Auth::guard('researchcafe')->user();
                            $isApprovedHostNav = $cafeProfile
                                && (int) $cafeProfile->host_dashboard_access === 2
                                && (int) optional($cafeProfile->host_member)->status === 1;
                            $isCourseWorkshopDetailsPage = false;
                            if (Request::is('event/details/*')) {
                                $navHostEvent = \App\Models\Event::find(request()->route('id'));
                                $isCourseWorkshopDetailsPage = $navHostEvent
                                    && in_array($navHostEvent->create_type, ['course', 'workshop'], true);
                            }
                            // Only on course/workshop details: creator vs general member
                            $isHostCreatorOfDetails = $isCourseWorkshopDetailsPage
                                && $isApprovedHostNav
                                && (int) $navHostEvent->host_member_id === (int) optional($authCafeUser)->id;
                            $isGeneralCourseWorkshopDetails = $isCourseWorkshopDetailsPage && !$isHostCreatorOfDetails;
                        @endphp

                        @if ($isHostCreatorOfDetails)
                            <li>
                                <a href="{{ url('/dashboard') }}" class="sub-menu-item">
                                    Back to Main Dashboard
                                </a>
                            </li>
                            <li class="active">
                                <a href="{{ url('/consultant-dashboard') }}" class="sub-menu-item">
                                    Consultant Dashboard
                                </a>
                            </li>
                            <li class="{{ request()->is('consultant-agreement') ? 'active' : '' }}">
                                <a href="{{ url('/consultant-agreement') }}" class="sub-menu-item">
                                    Consultant Agreement
                                </a>
                            </li>
                        @elseif ($isGeneralCourseWorkshopDetails)
                            <li>
                                <a href="{{ url('/dashboard') }}" class="sub-menu-item">
                                    Back to Main Dashboard
                                </a>
                            </li>
                            <li class="{{ request()->is('my-booking') ? 'active' : '' }}">
                                <a href="{{ url('/my-booking') }}" class="sub-menu-item">
                                    My Booking
                                    @if(!empty($upcomingBooking))
                                        <span class="nav-booking-count">{{ $upcomingBooking }}</span>
                                    @endif
                                </a>
                            </li>
                        @elseif (
                            Request::is('consultant-dashboard') ||
                            Request::is('manage-session-details/*') ||
                            Request::is('host-earnings') ||
                            Request::is('consultant-agreement') ||
                            Request::is('consultant/workshop/*') ||
                            Request::is('consultant/course/*') ||
                            Request::is('community-guideline') ||
                            Request::is('create-workshop-guide') ||
                            Request::is('create-course-guide')
                        )
                            <li>
                                <a href="{{ url('/dashboard') }}" class="sub-menu-item">
                                    Back to Main Dashboard
                                </a>
                            </li>
                            @if($isApprovedHostNav)
                                <li class="{{ request()->is([
                                    'consultant-dashboard',
                                    'consultant/workshop/*',
                                    'consultant/course/*',
                                    'manage-session-details/*'
                                ]) ? 'active' : '' }}">
                                    <a href="{{ url('/consultant-dashboard') }}" class="sub-menu-item">
                                        Consultant Dashboard
                                    </a>
                                </li>
                                <li class="{{ request()->is('consultant-agreement') ? 'active' : '' }}">
                                    <a href="{{ url('/consultant-agreement') }}" class="sub-menu-item">
                                        Consultant Agreement
                                    </a>
                                </li>
                            @endif

                            {{-- <li>
                                <a href="{{ url('/host-earnings') }}" class="sub-menu-item">
                                    Host Earnings
                                </a>
                            </li> --}}
                        @else
                            <li><a href="{{ url('/dashboard') }}" class="sub-menu-item">Main Dashboard</a></li>
                            {{-- <li><a href="{{ url('/question-category') }}" class="sub-menu-item">Q&A</a></li> --}}
                            <li>
                                <a href="{{ url('/my-booking') }}" class="sub-menu-item">
                                    My Booking
                                    @if(!empty($upcomingBooking))
                                        <span class="nav-booking-count">{{ $upcomingBooking }}</span>
                                    @endif
                                </a>
                            </li>
                            {{-- <li class="has-submenu parent-menu-item">
                                <a href="javascript:void(0)">My Account</a><span class="menu-arrow"></span>
                                <ul class="submenu">
                                    <li>
                                        <a href="{{ url('my-event') }}" class="sub-menu-item">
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
                                        <a href="{{ url('my-workshop') }}" class="sub-menu-item">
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
                                        <a href="{{ url('my-course') }}" class="sub-menu-item">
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
                                        <a href="{{ url('my-service') }}" class="sub-menu-item">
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
                            {{-- <li class="{{ request()->is(['my-community', 'my-community-details']) ? 'active' : '' }}"><a href="{{ url('my-community') }}" class="sub-menu-item">Café Community</a></li> --}}
                            {{-- <li><a href="{{ url('my-community-new') }}" class="sub-menu-item">My Community</a></li> --}}
                            {{-- <li><a href="javascript:void()" class="sub-menu-item modal_view" data-link="{{ url('header-resource-modal') }}">Resource</a></li> --}}
                            {{-- @php
                                $cafeUser = \Auth::guard('researchcafe')->user();
                            @endphp --}}

                           {{-- @if($cafeUser)

                                 @if(in_array($cafeUser->current_level, [3,4]))
                                    <li><a href="javascript:void(0)" class="sub-menu-item">Become P2P Consultant</a></li>
                                @endif

                                @if(in_array($cafeUser->current_level, [5,6]))
                                    <li><a href="javascript:void(0)" class="sub-menu-item">Become a Consultant</a></li>
                                @endif
                            @endif --}}
                        @endif
                        @if((int) optional($authCafeUser)->has_cafe_wallet_access === 1)
                            <li class="{{ request()->is('wallet') ? 'active' : '' }}">
                                <a href="{{ route('cafe.wallet') }}" class="sub-menu-item">Café Wallet</a>
                            </li>
                        @endif
                </ul><!--end navigation menu-->
            </div><!--end navigation-->
        </div><!--end container-->
        @if(Request::is('dashboard'))
        <!-- Welcome banner -->

            @if(in_array($cafeProfile->current_level, [3,4,5,6]))
                @php
                    $hasHostApplication = (bool) optional($cafeProfile)->host_member;
                    $hostAppStatus = (int) optional($cafeProfile->host_member)->status;
                    $showRegisterBanner = !$hasHostApplication;
                    $showPendingBanner = $hasHostApplication && $hostAppStatus === 0;
                @endphp
                @if($showRegisterBanner)
                    <div class="host-banner" id="hostBanner">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="title">Offer your expertise through paid sessions worldwide.</div>
                                    <p class="mb-0">Join Research Café as a consultant and offer workshops, short courses, and one-to-one consultation <br> to our global community of future researchers, doctoral candidates and early stage of academics. <br> <span class="bold">Earn from your sessions — registration is completely free.</span></p>
                                    {{-- <div class="d-flex mt-1">
                                        <span class="gen-badge me-2">✓ Free to register</span>
                                        <span class="gen-badge me-2">✓ Flexible scheduling</span>
                                        <span class="gen-badge">✓ Global academic audience</span>
                                    </div> --}}
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="{{ url('host-registration') }}" class="btn gen_btn">
                                        <i class="fi fi-rr-registration-paper"></i>
                                        Register as a Consultant
                                    </a>
                                    {{-- <button class="host-close" onclick="document.getElementById('hostBanner').remove()">×</button> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if($showPendingBanner)
                    <div class="host-banner submitted" id="hostBanner">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="title">Your Application is Under Review</div>
                                    <p class="mb-0">Thank you for applying as a Research Café Consultant. Our team is verifying the information you submitted and will email you as soon as a decision is made - usually within <span class="bold">2-3 business days</span>. No further action is needed from you right now.</p>
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="javascript:void()" class="btn btn-rc-light disabled">
                                        <i class="fi fi-rr-clock"></i>
                                        Awaiting Approval
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        @endif
    </div>
</header><!--end header-->
<!-- Navbar End -->

<script>
    $(window).on('scroll', function () {
        var $banner = $('#hostBanner');
        if (!$banner.length) return;

        var scrollTop = $(this).scrollTop();

        if (scrollTop <= 0) {
            $banner.removeClass('hide');
        } else if (scrollTop > 100) {
            $banner.addClass('hide');
        }
    });
</script>
