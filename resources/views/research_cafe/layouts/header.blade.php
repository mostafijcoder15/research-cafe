<style>
    .my_profile_toggle_part{
        background: #fff;
        position: relative;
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
                <div class="col-6">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item mb-0">
                            Hello,
                            @if(Auth::guard('researchcafe')->check())
                                <span class="hi_user">{{ Auth::guard('researchcafe')->user()->first_name }} {{ Auth::guard('researchcafe')->user()->last_name }}</span>
                            @endif
                            @if(Auth::guard('admin')->check())
                                <span class="hi_user">{{ Auth::guard('admin')->user()->name }}</span>
                            @endif
                        </li>
                    </ul>
                </div><!--end col-->
                <div class="col-6 text-end">
                    <ul class="list-inline mb-0">
                        {{-- <li class="list-inline-item mb-0">
                            <a href="{{ url('cafe/profile') }}">
                                <i class="fi fi-rr-user"></i>
                                My Profile
                            </a>
                        </li> --}}
                        @if(Auth::guard('admin')->check())
                            <li class="list-inline-item mb-0">
                                <a href="{{ url('admin/registered-member-list') }}" class="{{ request()->is(['admin/registered-member-list']) ? 'current' : '' }}">
                                    <i class="fi fi-rr-member-list"></i>
                                    Manage Members
                                </a>
                            </li>
                            <li class="list-inline-item mb-0">
                                <a href="{{ url('admin/moderator') }}" class="{{ request()->is(['admin/moderator', 'admin/moderator/*', 'admin/manage-event', 'admin/manage-workshop', 'admin/manage-course', 'admin/manage-service', 'admin/create-event', 'admin/create-workshop', 'admin/create-course', 'admin/manage-event-details']) ? 'current' : '' }}">
                                    <i class="fi fi-rr-member-list"></i>
                                    Moderator
                                </a>
                            </li>
                        @endif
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
                        @if(Auth::guard('researchcafe')->check())
                            <li class="list-inline-item mb-0">
                                <a href="{{ route('cafe.logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fi fi-rr-sign-out-alt"></i>
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('cafe.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endif

                        @if(Auth::guard('admin')->check())
                            <li class="list-inline-item mb-0">
                                <a href="{{ route('admin.logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fi fi-rr-sign-out-alt"></i>
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endif
                    </ul>
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
    </div><!--end tagline-->
    <!-- TAGLINE END-->

    <div class="my_profile_toggle_part">
        <div class="container">
            <!-- Cafe Portal-->
            @if(Auth::guard('researchcafe')->check())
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
                                <div class="my-3">
                                    <div class="light_text">Present Location</div>
                                    <div>{{ optional($cafeProfile->presentLocation)->name ?? ''}}</div>
                                </div>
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
                                <table>
                                    <tbody>
                                        @if(!empty($cafeProfile->university))
                                            <tr>
                                                <td>Name</td>
                                                <td>{{ $cafeProfile->university }}</td>
                                            </tr>
                                        @endif
                                        @if(!empty($cafeProfile->institute_country))
                                        <tr>
                                            <td>Location</td>
                                            <td>{{ optional($cafeProfile->instituteCountry)->name ?? ''}}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td>Current Status</td>
                                            <td>
                                                @if($cafeProfile->current_level == 1)
                                                    Student (Undergraduate/Graduate)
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
                                        </tr>
                                        <tr>
                                            <td>Highest Academic Level</td>
                                            <td>
                                                @if($cafeProfile->height_academic_level == '00')
                                                    Below Undergraduate
                                                @elseif($cafeProfile->height_academic_level ==' 01')
                                                    Undergraduate
                                                @elseif($cafeProfile->height_academic_level == '02')
                                                PostGraduate
                                                @elseif($cafeProfile->height_academic_level == '03')
                                                    PhD Student
                                                @elseif($cafeProfile->height_academic_level =='04')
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
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div>
                                    <div class="light_text">Purpose of Joining</div>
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
                                        @endif
                                    </div>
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
                                            <select class="form-control" disabled>
                                                <option value="1" {{ $cafeProfile->current_level == 1 ? 'selected' : '' }}>
                                                    Student
                                                </option>

                                                <option value="2" {{ $cafeProfile->current_level == 2 ? 'selected' : '' }}>
                                                    PhD Applicant
                                                </option>

                                                <option value="3" {{ $cafeProfile->current_level == 3 ? 'selected' : '' }}>
                                                    PhD Student
                                                </option>

                                                <option value="4" {{ $cafeProfile->current_level == 4 ? 'selected' : '' }}>
                                                    Postdoctoral Researcher
                                                </option>

                                                <option value="5" {{ $cafeProfile->current_level == 5 ? 'selected' : '' }}>
                                                    Academic Faculty
                                                </option>

                                                <option value="6" {{ $cafeProfile->current_level == 6 ? 'selected' : '' }}>
                                                    Research Professional
                                                </option>
                                            </select>

                                            <input type="hidden" name="current_level" value="{{ $cafeProfile->current_level }}">

                                        </div>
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
                                            ];
                                        @endphp

                                        <div class="col-md-12 form-group mb-3">
                                            <label class="form-label" for="height_academic_level">Highest Academic Level</label>
                                            @if(in_array($cafeProfile->current_level, [1, 3]))
                                                {{-- Degree / Bachelor Group --}}
                                                <select name="height_academic_level" class="form-control">
                                                    <option disabled>Select your highest academic level</option>
                                                    <option value="06" {{ $cafeProfile->height_academic_level == '06' ? 'selected' : '' }}>Degree</option>
                                                    <option value="07" {{ $cafeProfile->height_academic_level == '07' ? 'selected' : '' }}>Bachelor</option>
                                                    <option value="08" {{ $cafeProfile->height_academic_level == '08' ? 'selected' : '' }}>Masters</option>
                                                    <option value="09" {{ $cafeProfile->height_academic_level == '09' ? 'selected' : '' }}>MPhil</option>
                                                </select>
                                            @else
                                                {{-- Higher Academic Group --}}
                                                <select name="height_academic_level" class="form-control">
                                                    <option disabled>Select your highest academic level</option>
                                                    <option value="00" {{ $cafeProfile->height_academic_level == '00' ? 'selected' : '' }}>Below Undergraduate</option>
                                                    <option value="01" {{ $cafeProfile->height_academic_level == '01' ? 'selected' : '' }}>Undergraduate</option>
                                                    <option value="02" {{ $cafeProfile->height_academic_level == '02' ? 'selected' : '' }}>PostGraduate</option>
                                                    <option value="03" {{ $cafeProfile->height_academic_level == '03' ? 'selected' : '' }}>PhD Student</option>
                                                    <option value="04" {{ $cafeProfile->height_academic_level == '04' ? 'selected' : '' }}>PhD Candidate</option>
                                                    <option value="05" {{ $cafeProfile->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                                                </select>
                                            @endif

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
                                                        <span>Others -{{ $cafeProfile->others_joining_purpose_reaseons ?? 'Pls write the reason'}} </span>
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
                            <hr>
                            <div class="row">
                                <div class="col-md-10">
                                    Are you consultant of Research Admission?
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="simpl_bdg red_bdg">No</span>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-2">
                                <div class="col-md-10">
                                    Are you member of Research Admission?
                                </div>
                                <div class="col-md-2 text-end">
                                    {{-- <div class="radio_box">
                                        <label>
                                            <input type="radio" name="radio" checked/>
                                            <span>Yes</span>
                                        </label>
                                        <label>
                                            <input type="radio" name="radio"/>
                                            <span>No</span>
                                        </label>
                                    </div> --}}
                                    <span class="simpl_bdg green_bdg">Yes</span>
                                </div>
                            </div>
                            <div>
                                <div class="light_text">Research Admission Role</div>
                                <span class="simpl_bdg consultant_bdg">Consultant</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Cafe Admin Portal-->
            @if(Auth::guard('admin')->check())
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
                                            <td>{{ $cafeProfile->name }}</td>
                                        </tr> 
                                        <tr>
                                            <td>Designation</td>
                                            <td>{{ $cafeProfile->designation }}</td>
                                        </tr> 
                                    </tbody>
                                </table> 
                            </div>
                             
                            <hr>
                            <div class="row">
                                <div class="col-md-10">
                                    <div class="light_text">Email Address</div>
                                    <div>{{ $cafeProfile->email }}</div>
                                </div> 
                            </div> 
                        </div>
                    </div>
                 </div>
            @endif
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
        <a class="logo" href="@if(Auth::guard('admin')->check()) {{ url('admin/dashboard')}} @else {{ url('dashboard') }} @endif">
            <span class="logo-light-mode">
                <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-dark" height="34" alt="">
                <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" class="l-light" height="34" alt="">
            </span>
            <img src="{{ asset('/web/images/ra-cafe-logo-white.png') }}" height="24" class="logo-dark-mode" alt="">
        </a>
        @if(Auth::guard('admin')->check())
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
        @else
            @if(!empty($cafeProfile->membership_number))
                <div class="membership_no">
                    Membership Number: &nbsp;<strong>{{ $cafeProfile->membership_number }}</strong>
                </div>
            @endif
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
                @if(Auth::guard('researchcafe')->check())
                    {{-- @if (Request::is(['manage-workshop', 'manage-course', 'manage-service', 'create-event', 'create-workshop', 'create-course', 'manage-event-details']))
                        <li><a href="{{ url('/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li> 
                        <li class="{{ request()->is(['create-workshop']) ? 'active' : '' }}"><a href="{{ url('manage-workshop') }}" class="sub-menu-item">Manage Workshop</a></li>
                        <li class="{{ request()->is(['create-course']) ? 'active' : '' }}"><a href="{{ url('manage-course') }}" class="sub-menu-item">Manage Course</a></li>
                        <li><a href="{{ url('manage-service') }}" class="sub-menu-item">Manage Services</a></li>
                    @else --}}
                        <li><a href="{{ url('/dashboard') }}" class="sub-menu-item">Dashboard</a></li>
                        <li><a href="{{ url('/question-category') }}" class="sub-menu-item">Q&A</a></li>
                        <li class="has-submenu parent-menu-item">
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
                        </li>
                        <li class="{{ request()->is(['my-community', 'my-community-details']) ? 'active' : '' }}"><a href="{{ url('my-community') }}" class="sub-menu-item">My Community</a></li>
                        <li><a href="javascript:void()" class="sub-menu-item">Resource</a></li>
                        @php
                            $cafeUser = \Auth::guard('researchcafe')->user();
                        @endphp

                        @if($cafeUser)

                            @if(in_array($cafeUser->current_level, [3,4]))
                                <li><a href="javascript:void(0)" class="sub-menu-item">Become P2P Consultant</a></li>
                            @endif

                            @if(in_array($cafeUser->current_level, [5,6]))
                                <li><a href="javascript:void(0)" class="sub-menu-item">Become a Consultant</a></li>
                            @endif 
                        @endif

                    {{-- @endif --}}
                @endif

                @if(Auth::guard('admin')->check())
                    @if (Request::is(['admin/moderator', 'admin/moderator/*', 'admin/manage-event', 'admin/manage-workshop', 'admin/manage-course', 'admin/manage-service', 'admin/create-event', 'admin/create-workshop', 'admin/create-course', 'admin/manage-event-details']))
                        <li><a href="{{ url('admin/dashboard') }}" class="sub-menu-item">Back to Dashboard</a></li>
                        <li class="{{ request()->is(['admin/create-event', 'admin/manage-event-details']) ? 'active' : '' }}"><a href="{{ url('admin/manage-event') }}" class="sub-menu-item">Manage Event</a></li>
                        <li class="{{ request()->is(['admin/create-workshop']) ? 'active' : '' }}"><a href="{{ url('/admin/manage-workshop') }}" class="sub-menu-item">Manage Workshop</a></li>
                        <li class="{{ request()->is(['admin/create-course']) ? 'active' : '' }}"><a href="{{ url('/admin/manage-course') }}" class="sub-menu-item">Manage Course</a></li>
                        <li><a href="{{ url('/admin/manage-service') }}" class="sub-menu-item">Manage Services</a></li>
                    @else
                        <li><a href="{{ url('/admin/dashboard') }}" class="sub-menu-item">Dashboard</a></li>
                        <li><a href="{{ url('/admin/question-category') }}" class="sub-menu-item">Q&A</a></li>
                        <li class="has-submenu parent-menu-item">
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
                        </li>
                        <li class="{{ request()->is(['admin/my-community', 'admin/my-community-details']) ? 'active' : '' }}"><a href="{{ url('/admin/my-community') }}" class="sub-menu-item">Community</a></li>
                        {{-- <li><a href="javascript:void()" class="sub-menu-item">Resource</a></li> --}}
                    @endif
                @endif
            </ul><!--end navigation menu-->
        </div><!--end navigation-->
    </div><!--end container-->
</header><!--end header-->
<!-- Navbar End -->



