@extends('applicant.sub_contents.base')
<style>
    .btn4 {
        background-color: #fab340 !important;
        color: white !important;
        border-radius: 20px;
        box-shadow: none !important;
        padding: 3px 17px !important;
        font-size: 13px;
    }

    #load_find_project .project_box{
        background: #fff;
        padding: 1.25rem 2rem;
        border-radius: 0.375rem;
    }
    #load_find_project .project_box .uni_box{
        display: flex;
        width: 100%;
    }
    #load_find_project .project_box .uni_box .left{
        width: calc(100% - 20rem);
    }
    #load_find_project .project_box .uni_box .right{
        width: 20rem;
        align-self: center;
        text-align: right;
        position: relative;
    }
    #load_find_project .project_box .uni_box .left .inner{
        display: flex;
        width: 100%;
    }
    #load_find_project .project_box .uni_box .left .inner .left_inner{
        width: 4rem;
    }
    #load_find_project .project_box .uni_box .left .inner .right_inner{
        width: calc(100% - 4rem);
    }
    #load_find_project .project_box .uni_box .left .inner .left_inner img{
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .375rem;
        margin-top: .25rem;
    }
    #load_find_project .project_box .uni_box .left .inner .right_inner .bold_text{
        color: rgb(57, 59, 62);
        font-size: 0.85rem;
    }
    /* #load_find_project .project_box .uni_box .right .uni_logo{
        max-width: 6rem;
        min-width: 6rem;
        height: 3rem;
        margin-left: auto;
        position: absolute;
        top: -1.5rem;
        right: -.5rem;
    }
    #load_find_project .project_box .uni_box .right .uni_logo img{
        height: 100%;
    } */
     #load_find_project .project_box .uni_box .right .uni_logo {
        margin-left: auto;
        position: absolute;
        top: -1rem;
        right: 0rem;
        width: 4rem;
        height: 4rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
    }
    #load_find_project .project_box .uni_box .right .uni_logo img {
        border-radius: .375rem;
    }
    #load_find_project .project_box .flex_box{
        display: flex;
        width: 100%;
        /* border-top: 1px solid #afaad62e;
        padding-top: .5rem; */
        margin-top: .75rem;
        position: relative;
    }
    #load_find_project .project_box .flex_box .left{
        width: 4rem;
    }
    #load_find_project .project_box .flex_box .right{
        width: calc(100% - 4rem);
        border-top: 1px solid #afaad62e;
        padding-top: .5rem;
    }
    #load_find_project .project_box .flex_box .text_icon {
        font-size: .65rem;
        margin-right: .25rem;
    }
    #load_find_project .project_box .flex_box .right .bold_text .fi {
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    #load_find_project .project_box .flex_box .right .super_part .fi{
        font-size: .65rem;
        margin-right: .25rem;
    }
    #load_find_project .project_box .btn.gray {
        background: #e5e4f2 !important;
        color: #50519e !important;
        border-color: #50519e14 !important;
    }
    #load_find_project .project_box .btn.gray:hover {
        background: #fff !important;
    }
    #load_find_project .project_box .save_btn{
        background: #fff !important;
        border-color: #fff !important;
        color: #e67431;
        padding: .05rem .35rem;
        font-size: .9rem;
    }
    #load_find_project .project_box .save_btn:hover {
        background: #afaad626 !important;
        color: #50519e !important;
    }

     #load_find_project .project_box .save_btn2{
        background: #fff !important;
        border-color: #fff !important;
        color: #50519e;
        padding: .05rem .35rem;
        font-size: .9rem;
    }
    #load_find_project .project_box .save_btn2:hover {
        background: #afaad626 !important;
        color: #e67431 !important;
    }
    #load_find_project .project_box .save_btn .fi{
        top: .1rem;
        position: relative;
    }
    #load_find_project .project_box .flex_box.apply_form_box .right{
        position: relative;
        padding: .5rem 1rem;
        border-radius: .375rem;
        background: #afaad659;
        order-top: none !important;
    }
    #load_find_project .project_box .flex_box.apply_form_box .right .instruction_box .fi{
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    #load_find_project .project_box .flex_box.apply_form_box .right .gen_btn_sm{
        position: absolute;
        bottom: .65rem;
        right: 1rem;
    }
    #load_find_project .project_box .flex_box .deadline .fi{
        top: .125rem;
        position: relative;
        margin-right: .25rem;
    }
    #load_find_project .project_box .flex_box.apply_form_box .right .gen_btn_cl{
        position: absolute;
        bottom: .65rem;
        right: 5.5rem;
        padding: 0 .25rem;
    }

    .heart-active {
        color: red;
    }
</style>
@section('main')
@if($findProjects->isNotEmpty())
    <div class="row">
        <div class="col-md-12">
            @foreach($findProjects as $row)
            <div class="project_box mt-4">
                <div class="uni_box">
                    <div class="left">
                        <div class="inner">
                            <div class="left_inner">
                                <img class="img-responsive listFlag" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row['uni_country_flag']).'.svg' }}" alt="Flag">
                            </div>
                            <div class="right_inner">
                                <span class="bold_text">{{$row['uni_name']}}</span>
                                <br>
                                {{$row['department']}}
                                ,
                                {{$row['uni_country_name']}}
                            </div>
                        </div>
                    </div>
                    <div class="right">
                        <div class="uni_logo">
                            {{-- <img class="img-fluid" data-tooltip="{{$row['uni_country_name']}} ( {{$row['uni_name']}} )" src="{{ asset('uni_logo_test/Auckland-University-Logo.png') }}" > --}}
                            <img class="img-fluid" data-tooltip="{{$row['uni_country_name']}} ( {{$row['uni_name']}} )" src="{{ $row['uni_logo'] }}" >
                        </div>
                    </div>
                </div>
                <div class="flex_box project_part">
                    <div class="left">

                    </div>
                    <div class="right">
                        <span class="bold_text d-block mb-1">{{$row['title']}}</span>
                        <span class="super_part" data-tooltip="{{$row['designation']}} ,  {{$row['department']}} , {{$row['uni_name']}} , {{$row['nationality']}}">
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
                                <span class="light_text">Study Type - </span>
                                {{$row['study_type']}}
                            </div>
                            <div class="col-md-3">
                                <span class="light_text">Funding Status - </span>
                                {{$row['funding_status']}}
                            </div>
                            <div class="col-md-3">
                                <span class="light_text">Start Date - </span>
                                {{$row['start_date']}}
                            </div>
                            <div class="col-md-3">
                                <span class="light_text">Open To - </span>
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
                                <span class="light_text mx-1">&bull;</span>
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
                                <span @if($row['canGetInvite']) class="save_adverts" @endif data-id="{{$row['projectIds']}}" data-status="{{$row['saveAdvertStatus']}}" data-tooltip="{{ $row['saveAdvertStatus'] == 1 ? 'Click to Remove' : 'Click to Save' }}">
                                    @if($row['saveAdvertStatus'] == 1)
                                        <i class="fi fi-sr-heart full_up"></i>
                                    @else
                                        <i class="fi fi-rr-heart"></i>
                                    @endif
                                </span>
                                <a href="{{route('project-view',['id'=>$row['created']->format('y') . $row['created']->format('m') . $row['projectIds']])}}" target="_blank()" class="btn gen_btn_sm gray ms-2">
                                    Details
                                </a>
                                @if($row['smart_app_status'] == 1) <!-- smart_app_status == 1 == show  -->
                                    <button class="btn gen_btn_sm apply_btn ms-2">{{ __('Apply') }}</button>
                                @endif
                                {{-- <span  class="btn gen_btn_sm open_modal_page ms-2" data-url="{{route('modal-get',['name'=>'apply_find_a_project','id'=>$row['projectIds']])}}" data-title="Apply">
                                    {{ __('Apply') }}
                                </span> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex_box apply_form_box">
                    <div class="left">

                    </div>
                    <div class="right">
                        <div class="instruction_box">
                            <span class="bold_text mb-2 d-block text-info">
                                <i class="fi fi-rr-square-info me-2"></i>
                                Application Instruction
                            </span>
                            @if($row['inviteStatus'] == 'not_accepted')
                                <p class="mb-2">
                                    You’ve already received an invitation. Please visit <span class="bold_text"><a href="{{url('/applicant/project-invitations')}}">My Invitation </a></span> to accept and submit your proposal.
                                </p>
                            @elseif($row['inviteStatus'] == 'not_applied_yet')
                                <p class="mb-2">
                                    You already have an invitation. Please go to <span class="bold_text"><a href="{{url('/applicant/my-application')}}">My Application </a> </span> to submit your proposal.
                                </p>
                            @elseif($row['inviteStatus'] == 'applied')
                                <p class="mb-2">
                                    You’ve already applied to this supervisor. Please got to <span class="bold_text"><a href="{{url('/applicant/my-application')}}">My Application</a> </span>to track the progress.
                                </p>
                            @elseif($row['inviteStatus'] == 'interested')
                                <p class="mb-2">
                                You’ve already applied to this supervisor. Please got to <span class="bold_text"><a href="{{url('/applicant/my-application')}}">My Application </a></span>to track the progress.
                                </p>
                            @else
                                <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please navigate to the <span class="bold_text">Application</span> section to locate the invitation. Once you have received the invitation, click on  <span class="bold_text"><a href="{{url('/applicant/project-invitations')}}">"Accept Invite"</a></span> to initiate the application process.</p>
                            @endif

                            <span class="bold_text">Application Deadline - </span> 
                            @if(!empty($row['deadline_date']) && $row['deadline_type'] == 1)
                                @if($row['daysRemaining'] == 0)
                                    <span class="text-warning">Today is the deadline!</span>
                                @else
                                    <span class="text-warning">This invitation is valid for the next {{ $row['daysRemaining'] }} days.</span>
                                @endif
                            @else
                                <span class="text-warning">This invitation has no expiry</span>
                            @endif
                        </div>
                        <button type="button" class="btn gen_btn_cl" @if(!$row['canGetInvite']) style="right:0.5rem;" @endif>
                            <i class="fi fi-rr-cross"></i>
                        </button>
                        @if($row['canGetInvite'])
                            <button class="btn gen_btn_sm btn-submit apply_project_supervisor_invite_v2" data-id="{{$row['projectIds']}}" data-teacher="{{$row['supervisorId']}}">Get Invite</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@else
<div class="row mt-4">
    <div class="col-md-12">
        <div class="no_info_box bg-white bold_text">
            No Project found
        </div>
    </div>
</div>
@endif

<div class="page_box">
    {{ $pagination->appends(request()->query())->links() }}
</div>

@endsection
<script type="text/javascript">



    $(document).ready(function () {
        $(".apply_form_box").hide();
        $(".apply_btn").on("click", function () {
            var proBox = $(this).closest('.project_box');
            var proFormBox = proBox.find('.apply_form_box');
            proFormBox.slideToggle(200);
        });
        $(".apply_form_box .gen_btn_cl").on("click", function () {
            var proBox = $(this).closest('.project_box');
            var proFormBox = proBox.find('.apply_form_box');
            proFormBox.hide();
        });
    });

    $('[data-toggle="tooltip"]').tooltip();
    $('.page-link').on('click',function(ev) {
        ev.preventDefault();
        $('#load_find_project').load($(this).attr('href'));
    });

    $(".apply_project_supervisor_invite_v2").on('click', function(){
            var self =$(this);
            var project_id= self.data('id');
            var teacher_id= self.data('teacher');

            var form_data={
                _token :"{{csrf_token()}}",
                'project_id':project_id,
                'teacher_id':teacher_id
            }

            swal({
                title: "Are you sure?",
                text: "You want to apply for this project under this supervisor.",
                type: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonClass: 'btn btn-primary',
                cancelButtonClass: 'btn btn-light',
                confirmButtonText: "Apply!",
                cancelButtonText: "Cancel!"
            },
            function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('ajax-post', ['name'=>'apply_project_supervisor_invite_v1']) }}", form_data, function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');

                    });
                }
            });
        });

    $(".save_adverts").on('click', function(){
        var self =$(this);
        var id= self.data('id');
        var currentStatus = self.data('status'); // 0 or 1
        var newStatus = currentStatus == 1 ? 0 : 1;

        var form_data={
            _token :"{{csrf_token()}}",
            'id':id,
            'status': newStatus // send new status
        }

        swal({
            title: "Are you sure?",
            text: newStatus == 1 ? "You want to save this advert" : "You want to remove this advert",
            type: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonClass: 'btn btn-primary',
            cancelButtonClass: 'btn btn-light',
            // confirmButtonText: newStatus == 1 ? "Save!" : "Unsave!",
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel!"
        },
        function(isConfirm){
            if(isConfirm){
                $.post("{{ route('ajax-post', ['name'=>'save_adverts_find_project']) }}", form_data, function(res){
                    pop_up_msg(res.msg);

                    // Update data-status
                    self.data('status', newStatus);

                    // Update icon class (optional logic)
                    self.find('i')
                        .removeClass('fi fi-rr-heart fi fi-sr-heart full_up')
                        .addClass(newStatus == 1 ? 'fi fi-sr-heart full_up' : 'fi fi-rr-heart');


                    // Update tooltip
                    var tooltipText = newStatus == 1 ? 'Click to Remove' : 'Click to Save';
                    self.attr('data-tooltip', tooltipText);
                    self.attr('title', tooltipText); // for browser tooltip
                    // window.location.reload();
                }).fail(function(err){
                    pop_up_msg(err_msg(err), 'error');

                });
            }
        });
    });
</script>
