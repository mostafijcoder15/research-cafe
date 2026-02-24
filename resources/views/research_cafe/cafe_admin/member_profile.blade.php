@extends('research_cafe.cafe_admin.layouts.master')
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

    .profile_information .radio_box {
        display: flex;
        flex-wrap: wrap;
    }
    .profile_information .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        margin-top: 0.25rem;
    }
    .profile_information .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .profile_information .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #50519e99;
    }
    .profile_information .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em 0 0;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .profile_information .radio_box label span:before {
        display: flex;
        flex-shrink: 0;
        content: "";
        background-color: #fff;
        width: 1em;
        height: 1em;
        border-radius: .25rem;
        margin-right: 0.375em;
        transition: 0.25s ease;
        box-shadow: inset 0 0 0 0.125em #50519e61;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/registered-member-list') }}">Manage members</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</li>
                    </ul>
                </nav>
            </div>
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
                                    @if(cn($registeredMember,'country'))
                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($registeredMember,'country.iso_3166_2','')).'.svg' }}" class="tooltips"  data-tooltip="{{cn($registeredMember,'country.name','')}}" alt="" onerror="this.style.display='none';">
                                    @endif 
                                </div>
                                <div class="right">
                                    <div class="name">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</div>
                                    @if($registeredMember->membership_number)  
                                        <span class="simpl_bdg" data-tooltip="Membership Number">{{$registeredMember->membership_number}}</span>
                                    @endif

                                    {{-- <span class="simpl_bdg consultant_bdg">Consultant</span> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="email">{{$registeredMember->email }}</div>
                            @if($registeredMember->last_logged_at)
                                <br>
                                <span class="light_text">Last Login : {{utc_to_ltz($registeredMember->last_logged_at, 'd M Y g:i A', local_tz($cafeUser))}}</span>
                                
                            @endif 
                            {{-- @if($registeredMember->presentLocation) 
                                <span class="light_text">From : {{cn($registeredMember,'presentLocation.name','')}}</span>
                            @endif  --}}
                        </div>
                        <div class="col-md-3">
                            <span class="light_text">Date of Birth : {{date('d M Y', strtotime($registeredMember->dob))}}</span>
                            <br>
                            {{-- <span class="light_text">Nationality : @if(cn($registeredMember,'country')) {{cn($registeredMember,'country.name')}} @endif</span>
                            <br> --}}
                            <span class="light_text">Gender : {{ 
                                $registeredMember->gender === 'male' 
                                    ? 'Male' 
                                    : ($registeredMember->gender === 'female' ? 'Female' : 'Not Specified') 
                            }}
                            </span>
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
                                    @if($registeredMember->university)
                                    <tr>
                                        <td>Institute Name</td>
                                        <td> 
                                            {{$registeredMember->university}} 
                                       </td>
                                    </tr>
                                    @endif
                                    @if(cn($registeredMember,'instituteCountry'))
                                    <tr>
                                        <td>Location</td>
                                        <td> 
                                            <div class="img_content">
                                                {{-- <div class="right"> --}}
                                                     {{cn($registeredMember,'instituteCountry.name')}}
                                                {{-- </div>
                                                <div class="right"> --}}
                                                    @if(cn($registeredMember,'instituteCountry'))
                                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($registeredMember,'instituteCountry.iso_3166_2','')).'.svg' }}" class="tooltips"  data-tooltip="{{cn($registeredMember,'instituteCountry.name','')}}" alt="" onerror="this.style.display='none';" style="width: 16px;">
                                                    @endif 
                                                {{-- </div>
                                            </div> --}}
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td>Current Status</td>
                                        <td>
                                            @php
                                                $levelMap = [
                                                    1 => 'Student',
                                                    2 => 'PhD Applicant',
                                                    3 => 'PhD Student',
                                                    4 => 'Postdoctoral Researcher',
                                                    5 => 'Academic Faculty',
                                                    6 => 'Research Professional',
                                                ];  
                                            @endphp

                                            {{ in_array($registeredMember->current_level, array_keys($levelMap)) ? $levelMap[$registeredMember->current_level] : '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Highest Academic Level</td>
                                        <td>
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
                                            {{ in_array($registeredMember->height_academic_level, array_keys($academicLevels)) ? $academicLevels[$registeredMember->height_academic_level] : '' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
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
                                        9 => 'Others - Pls write the reason',
                                    ];
                                    $purposes = json_decode($registeredMember->joining_purpose, true); 
                                    if (!is_array($purposes)) {
                                        $purposes = $purposes ? [$purposes] : [];
                                    }
                                @endphp
                                @if(!empty($purposes))
                                    <ul class="list-disc pl-5">
                                        @foreach($purposes as $purpose)
                                            @if(isset($purposeTexts[$purpose]))
                                                <li>{{ $purposeTexts[$purpose] }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="light_text">No purpose selected</span>
                                @endif 
                            </div>
                            <div>
                                <span class="mt-2 {{ in_array(9, $purposes) ? '' : 'd-none' }}" >
                                   <span class="text-danger">Others Reaseon : </span>  {{  $registeredMember->others_joining_purpose_reaseons  }}
                                </span>
                            </div>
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
                                        <td>{{ date('d M Y', strtotime($registeredMember->created_at))}}</td>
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
                                    <span class="simpl_bdg red_bdg">No</span>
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
                                <div class="radio_box">
                                    <label>
                                        <input type="radio" name="moderator_type" value="yes"/>
                                        <span>Yes</span>
                                    </label>
                                    <label class="ms-3">
                                        <input type="radio" name="moderator_type" value="no" checked/>
                                        <span>No</span>
                                    </label>
                                </div>
                                {{-- <span class="simpl_bdg green_bdg">No</span> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection