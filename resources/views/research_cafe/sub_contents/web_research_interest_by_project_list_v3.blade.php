@extends('applicant.sub_contents.base')
@section('main')
    @if($findProjects->isNotEmpty())
        <div class="col-lg-12 col-md-12 mb-3">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <span class="counter_line"><strong>{{ $findProjects->count() }}</strong> Projects found.</span>
                </div>
                <div class="col-lg-6 col-md-6 text-end">
                    
                </div>
            </div>
        </div>
        <div class="col-md-12">
            @foreach($findProjects as $row)
                <div class="project_box">
                    <div class="uni_box">
                        <div class="left">
                            <div class="inner">
                                <div class="left_inner">
                                    <img class="img-responsive listFlag" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row['uni_country_flag']).'.svg' }}" alt="Flag">
                                </div>
                                <div class="right_inner">
                                    <span class="bold_text">{{$row['uni_name']}}</span>
                                    <br>
                                    {{$row['department']}} , {{$row['uni_country_name']}}
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="uni_logo">
                                <img class="img-fluid" data-tooltip="{{$row['uni_country_name']}} ( {{$row['uni_name']}}" src="{{ $row['uni_logo'] }}" >
                            </div>
                        </div>
                    </div>
                    <div class="flex_box project_part">
                        <div class="left">
                            
                        </div>
                        <div class="right">
                            <span class="bold_text d-block mb-1">{{$row['title']}}</span>
                            <span class="super_part" data-bs-toggle="tooltip" title="{{$row['designation']}} ,  {{$row['department']}} , {{$row['uni_name']}} , {{$row['nationality']}}">
                                <i class="fi fi-rr-user-trust"></i>
                                {{$row['supervisor_name']}}
                            </span>
                        </div>
                    </div>
                    <div class="flex_box project_part">
                        <div class="left">
                            
                        </div>
                        <div class="right">
                            <div class="row">
                                <div class="col-md-3">
                                    <span class="text-muted">Study Type - </span>
                                    {{$row['study_type']}}
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted">Funding Status - </span>
                                    {{$row['funding_status']}}
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted">Start Date - </span>
                                    {{$row['start_date']}}
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted">Open To - </span>
                                    {{$row['open_to']}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex_box project_part">
                        <div class="left">
                            
                        </div>
                        <div class="right">
                            <div class="row">
                                <div class="col-md-6">
                                    <span class="bold_text">Application Deadline - </span>
                                    {{$row['deadline_date']}}
                                    @if($row['deadline_type'] == 1)
                                        <span class="text-muted mx-1">&bull;</span>
                                        @if($row['daysRemaining'] > 0)
                                            <span class="deadline text-warning">
                                                <i class="fi fi-rr-triangle-warning"></i>
                                                <span>Expiring in {{ $row['daysRemaining'] }} days</span>
                                            </span>
                                        @elseif($row['daysRemaining'] == 0)
                                            <span class="deadline text-warning">
                                                <i class="fi fi-rr-triangle-warning"></i>
                                                <span>Expiring today</span> 
                                            </span>
                                        @endif
                                    @endif
                                </div>
                                <div class="col-md-6 text-end">
                                    {{-- <span class="save_adverts hand" data-bs-toggle="tooltip" title="Save / Unsave">
                                        <i class="fi fi-rr-heart full_up"></i> 
                                    </span> --}}
                                    <a href="{{route('project-view',['id'=>$row['created']->format('y') . $row['created']->format('m') . $row['projectIds']])}}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                        Details
                                    </a>
                                    {{-- <button class="btn gen_btn_sm apply_btn ms-2">{{ __('Apply') }}</button> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="flex_box apply_form_box">
                        <div class="left">

                        </div>
                        <div class="right"> 
                            <div class="instruction_box">
                                <span class="bold_text mb-2 d-block text-info">
                                    <i class="fi fi-rr-square-info me-2"></i>
                                    Application Instruction
                                </span>
                                <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please navigate to the <span class="bold_text">Application</span> section to locate the invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
                                <span class="text-warning">Today is the deadline!</span> 
                            </div>
                            <button type="button" class="btn gen_btn_cl">
                                <i class="fi fi-rr-cross"></i>
                            </button> 
                            <button class="btn gen_btn_sm btn-submit apply_project_supervisor_invite_v2">Get Invite</button>
                        </div>
                    </div> --}}
                </div> 
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-lg-12 col-md-12 text-center">
                <div class="no_info_box text-danger">
                    No project found
                </div>
            </div>
        </div>
    @endif
    <div class="page_box">
        {{ $pagination->appends(request()->query())->links() }}
    </div>
@endsection