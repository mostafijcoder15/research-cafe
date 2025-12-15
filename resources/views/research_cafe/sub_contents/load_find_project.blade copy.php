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
</style>
@section('main')
@if($findProjects->isNotEmpty())

@foreach($findProjects as $row)
<div class="card p-3 rounded border-0 mt-3 mb-3" style="background-color: #ffffff; color: #141639c4;">
    <div class="col-md-12">
        <div class="row" style="display:flex;">
            <div class="col-md-9">
                <div class="d-flex">
                    <div class="mt-1"> 
                        <img class="img-responsive" style="border-radius: 18px; padding: 0px;height: 35px; width: 35px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row['nationality_flag']).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{$row['nationality']}}" data-placement="top">
                    </div>
                    <div class="mt-1 ms-2 ps-1" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                        <strong style="color: black; margin: 0px; font-size: 13px;">Sheffield Hallam University</strong></br>
                        <span style="font-weight: 500; font-size: 12px;color: #8492a6;">{{$row['department']}}</span>
                        <span> • </span>
                        <span style="font-weight: 500; font-size: 12px; color: #8492a6;">United Kingdom</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-2" style="text-align: end; margin-bottom: 10px;">  
                <img class="img-responsive" data-toggle="tooltip" title="{{$row['uni_country_name']}} ( {{$row['uni_name']}} )" style="border-radius: 2px; padding: 0px;height: 50%; width: 50%;" src="{{ asset('/web/images/research_admission.png') }}" >
            </div>            
           
            <div class="col-md-12" style="margin-bottom: 12px; border-top: 1px solid #eee;">
                <div class="ms-5 ps-2 mt-2 open_modal_page" data-title="Project Description" data-url="{{route('modal-get',['name'=>'view_my_project_description','id'=>$row['projectIds']])}}" style="line-height: 1.3; padding: 0px; margin-bottom: 0px; cursor: pointer;">
                    <strong class="tooltips" title="Project Description" style="font-weight: 700; font-size: 13px;">{{$row['title']}}</strong> <br>
                    {{-- <span style="font-weight: 500; font-size: 13px;">Description : {{$row['projectTitles']}}</span> --}}     
                </div>
                <div class="mt-2 ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                    <span style="font-size: 12px; font-weight: 700;">
                        Supervisors
                        <i class="fa fa-user ms-2" style="color: #46399347 !important"></i>
                    </span>
                    <strong class="ms-1" style="color: black; margin: 0px; font-weight: 200; font-size: 12px;">{{$row['supervisor_name']}}</strong>
                    
                    <!-- <span style="font-weight: 500; font-size: 11px;color: #8492a6;">{{$row['designation']}}</span> 
                    <span> • </span>
                    <span style="font-weight: 500; font-size: 12px; color: #8492a6;">{{$row['department']}}</span> -->
                </div>
            </div>

            <div class="col-md-12" style="border-top: 1px solid #eee; margin-bottom: 10px;">
                <div class="row mt-2">
                    <div class="d-flex">
                        <div class="col-md-3 ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span style="color: black; margin: 0px; font-size: 12px;">Study Type </span></br>
                            <strong style="font-weight: 600; font-size: 12px; color: black;">                                                     
                                    Full Time
                            </strong>
                        </div>
                        <div class="col-md-3 ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span style="color: black; margin: 0px; font-size: 12px;">Funding status </span></br>
                            <strong style="font-weight: 600; font-size: 12px; color: black;">                            
                                {{$row['funding_status']}}
                            </strong>
                        </div>
                        <div class="col-md-3 ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span style="color: black; margin: 0px; font-size: 12px;">Start date </span></br>
                            <strong style="font-weight: 600; font-size: 12px; color: black;">{{$row['start_date']}}</strong>
                        </div> 
                        <div class="col-md-3ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span style="color: black; margin: 0px; font-size: 12px;">Open To  </span></br>
                            <strong style="font-weight: 600; font-size: 12px; color: black;">       
                                International
                            </strong>
                        </div>                                           
                    </div>
                </div>
            </div>         
            <div class="col-md-12" style="border-top: 1px solid #eee; margin-bottom: 10px;">
                <div class="row mt-2">
                    <div class="d-flex">    
                        <div class="col-md-5 ms-5 ps-2" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span style="color: black; margin: 0px; font-size: 12px;">Application Deadline </span></br>
                            <strong style="font-weight: 600; font-size: 12px; color: black;"> {{$row['deadline_date']}} </strong> 
                            
                            @if($row['deadline_type'] == 1)
                                •
                                @if($row['daysRemaining'] > 0)
                                    <strong style="font-weight: 600; font-size: 13px; color: rgb(237, 64, 64);"> {{ $row['daysRemaining'] }} Days Left</strong>
                                @elseif($row['daysRemaining'] == 0)
                                    <strong style="font-weight: 600; font-size: 13px; color: rgb(237, 64, 64);">Deadline is today</strong> 
                                @endif
                            @endif
                        </div>
                        
                        <div class="col-md-6 mt-2 ms-5" style="text-align: end; line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                            <span class="tooltips" title="Project Description" data-title="Project Description" style=" margin-left:-10px; cursor: pointer;">
                                {{-- <a href="{{route('project-details',['id'=>1000 +$row['projectIds']])}}" target="_blank()"> --}}
                                <a href="{{route('project-view',['id'=>1000 +$row['projectIds']])}}" target="_blank()">
                                <span class="btn btn3" style="background-color: #46399347 !important; color: #463993 !important;">Details</span>
                                </a>
                            </span>
                            <span  class="btn btn3 open_modal_page" data-url="{{route('modal-get',['name'=>'apply_find_a_project','id'=>$row['projectIds']])}}" data-title="Apply" style="padding: 3px 17px">
                                {{ __('Apply') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
@endforeach

@else

<div class="alert mt-3 mb-3" style="background-color: #ffffff; color: #141639c4; border: 2px solid #e9f0f3 !important; width: 100%; display: -webkit-inline-box;  font-size: 12px !important; font-weight:bold !important; color: black; border-radius: 6px;">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-12 text-center">
                <i class="fa fa-exclamation-triangle" style="color: #fdad2a !important; border-color: #fdad2a;
                "></i>
                <span class="text-danger"> No Projects Found</span>
            </div>
        </div>
    </div>
</div>
@endif


<div class="text-center float-left mt-5">
    {{ $pagination->appends(request()->query())->links() }}
 </div>

@endsection
<script type="text/javascript">
    $('[data-toggle="tooltip"]').tooltip();
    $('.page-link').on('click',function(ev) {
        ev.preventDefault();
        $('#load_find_project').load($(this).attr('href'));
    });

    $(".find_supervisor_apply").on('click', function(){
        var self =$(this);
        var id= self.data('id');

        var form_data={
            _token :"{{csrf_token()}}",
            'id':id
        }

        swal({
            title: "Are you sure?",
            text: "You want to apply",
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
                $.post("{{ route('ajax-post', ['name'=>'apply_find_supervisor']) }}", form_data, function(res){
                    pop_up_msg(res.msg);
                    window.location.reload();
                }).fail(function(err){
                    pop_up_msg(err_msg(err), 'error');

                });
            }
        });
    });
</script>
