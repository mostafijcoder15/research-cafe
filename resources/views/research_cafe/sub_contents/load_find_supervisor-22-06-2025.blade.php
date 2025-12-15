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

<div class="row">
    <div class="col-md-6"> 
        {{-- @if(Auth::user()->suitable_package_status == 1)
            <?php //$package = 10; ?>
        @else --}}
        @if(Auth::user()->suitable_package_status == 0)
            <?php $package = 3; ?> <!--3 -->
        @elseif(Auth::user()->suitable_package_status == 2)
            <?php $package = 0; ?>
        @endif

        @if($total > 0)
            <span class="label_badge_radius" style="background-color: #463993; color: rgb(244, 252, 244); font-size: 12px;">Total Supervisors Found :
                {{ $total }}
            </span>
        @endif

    </div>
    <div class="col-md-6">
        <div class="text-end" style="margin-top: 1px;">
        {{-- @if(isset($find_supervisor) && count($find_supervisor) > 0) --}}
        {{-- @if(Auth::user()->suitable_package_status == 1)
        <span class="label_badge_radius" style="background-color: #cfb290; color: rgb(244, 252, 244); font-size: 12px;">Package: Pro</span>
        <span class="label_badge_radius" style="background-color: #463993; color: rgb(244, 252, 244); font-size: 12px;">Applications Limit : @if($total_apply > 0) {{$total_apply}}/10 @else 10 @endif </span>
        @else --}}
        @if(Auth::user()->suitable_package_status == 2)
        <span class="label_badge_radius" style="background-color: #d2aa7b; color: rgb(244, 252, 244); font-size: 12px;">Package: Premium</span>
            <span class="label_badge_radius" style="background-color: #463993; color: rgb(244, 252, 244); font-size: 12px;">Applications Limit : @if($total_apply > 0) {{$total_apply}} /Unlimited @else Unlimited @endif </span>
        @else
        <span class="label_badge_radius" style="background-color: #cfb290; color: rgb(244, 252, 244); font-size: 12px;">Package: Basic</span>
            <span class="label_badge_radius" style="background-color: #463993; color: rgb(244, 252, 244); font-size: 12px;">Applications Limit : @if($total_apply > 0) {{$total_apply}}/3 @else 3 @endif </span>
        @endif
        {{-- @endif --}}
            <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'select_suitable_package'])}}" data-title="Upgrade your subscription" style="font-size: 11px; padding: 0px 13px !important">Upgrade Package</span>
        </div>
    </div>
</div>

@if(isset($find_supervisor) && $find_supervisor->count() > 0)
    @foreach($find_supervisor as $row) 
        <div class="card p-3 rounded border-0 mt-3 mb-3" style="background-color: #ffffff; color: #141639c4;">
            <div class="col-md-12">
                <div class="row" style="display:flex;">
                    <div class="col-md-7">
                        <div class="d-flex">
                            @if(cn($row,'university'))
                            <div class="mt-1" style="border: 2px solid #eee; border-radius:0px !important; height: 30px; color: white;">
                                <img class="img-responsive" style="border-radius: 2px; padding: 0px;height: 30px; width: 35px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'university.country.iso_3166_2','')).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{cn($row,'university.country.name','')}}" data-placement="top">
                            </div>
                            @endif

                            <div class="ms-2 ps-1" style="line-height: 1.3; padding: 0px; margin-bottom: 0px;">
                                <strong style="color: black; margin: 0px; font-size: 16px;">{{$row->first_name}} {{$row->last_name}}</strong></br>
                                <span style="font-weight: 500; font-size: 13px;color: #8492a6;">{{$row->designation}}</span>
                                <span> • </span>
                                @if(isset($row->others_department))
                                    <span style="font-weight: 500; font-size: 13px; color: #8492a6;">{{$row->others_department}}</span>
                                @else
                                    <span style="font-weight: 500; font-size: 13px; color: #8492a6;">{{cn($row,'department_name.name','')}}</span>
                                @endif
                                <br>
                                @if(isset($row->university_name))
                                <span style="font-weight: 600; font-size: 13px; color: #8492a6;">{{$row->university_name}}</span>
                                @else
                                <span style="font-weight: 600; font-size: 13px; color: #8492a6;">{{cn($row,'university.name','')}}</span>
                                @endif
                                <span> • </span>
                                <span style="font-weight: 500; font-size: 13px; color: #8492a6;">{{cn($row,'university.country.name','')}}</span>
                                <span style="font-weight: 500; font-size: 13px; color: #8492a6;">
                                    <div class="mt-2" style="display: grid;">
                                        <strong style="color: #868e96 !important;">Research Interest :</strong>
                                        @php
                                        try{
                                            $research_ids =\DB::table('research_interest_details')->where(
                                                'teacher_id',$row->id
                                                )->pluck('research_int_id');

                                            // $research =\DB::table('research_interests')->whereIn(
                                            //         'id',$research_ids
                                            //     )->where(
                                            //         'research','like','%'.$search_text.'%'
                                            //     )->get();

                                            $research =\DB::table('research_interests')->whereIn(
                                                'id',$research_ids
                                            )->get();

                                        } catch (\Exception $e){
                                            $research = collect([]);
                                            \Log::error('Error fetching research interests: '.$e->getMessage());
                                        }  
                                        @endphp

                                        @if($research->isNotEmpty())
                                            <ul class="list-group ms-3">
                                                @foreach($research as $k=>$rs)
                                                    <li>
                                                        {{$rs->research}}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif 
                                    </div> 
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        {{-- <div class="mt-4" style="padding: 0px; margin-bottom: 0px; text-align: center;">
                            @if($row->is_available ==1)
                                <span style="font-weight: 500; color: green; font-size: 13px !important;">Available</span>
                            @else
                                <span style="font-weight: 500; color: #868e96; font-size: 13px !important;">Not available</span>
                            @endif
                        </div> --}}
                    </div>
                    <div class="col-md-3 mt-2" style="text-align: end;">
                        @if($row->sign_up ==1 && $row->payoff_status ==0)
                            <span  class="btn quick-apply open_modal_page" data-url="{{route('modal-get',['name'=>'quick_apply_invite_form','id'=>$row->id])}}" data-title="Premium Apply - Submit your application and get a fastest decision" style="padding: 3px 17px" data-toggle="tooltip" title="Premium Apply"><i class="fa-solid fa-crown"></i></i>
                            {{ __('Premium Apply') }}
                            </span>
                        @endif
                        <span  class="btn btn3 open_modal_page" data-url="{{route('modal-get',['name'=>'apply_find_supervisor','id'=>$row->id])}}" data-title="Submit your application" style="padding: 3px 17px" data-toggle="tooltip">
                            {{ __('Apply') }}
                        </span>
                    </div>
                </div>
            </div>
        </div> 
    @endforeach 

@endif

    {{-- @if($total < $package || $total == $package || Auth::user()->suitable_package_status == 2) --}}
@if(($total == $package && Auth::user()->suitable_package_status == 0) || ($total > $package &&  Auth::user()->suitable_package_status == 0))
    {{-- @else --}}
    <div class="col-md-12 mt-3" style="text-align: -webkit-center;">
        <div class="p-3" style="background-color: #d9d4e099; border-radius: 5px; width: 100%;">
            <div class="col-md-12">
                <div class="row">
                    <p style="text-align: center; color: #463993; font-weight: 600; margin-bottom: 8px;">
                        Unlock the full list of
                        {{ $total }}
                        Supervisors by upgrading your package. 
                </div>
            </div>
            <div class="col-md-12" style="text-align: center;">
                <span  class="btn btn3 open_modal_page" data-url="{{route('modal-get',['name'=>'select_suitable_package'])}}" data-title="Upgrade your subscription" data-toggle="tooltip">
                    {{ __('Upgrade Package') }}
                </span>
            </div>
        </div> 
    </div> 
@elseif(($total == 0 && $find_supervisor->count() == 0) || $find_supervisor->count() == 0) 
    <div class="col-md-12 mt-5" style="text-align: -webkit-center;">
        <div class="p-3" style="background-color: #d9d4e099; border-radius: 5px; width: 100%;">
            <div class="col-md-12">
                <div class="row">
                    <span class="text-center text-danger">No supervisor found</span> 
                </div>
            </div> 
        </div> 
    </div> 
@endif


<div class="text-center float-left mt-2">
    {{ $find_supervisor->appends(request()->query())->links() }}
 </div>

@endsection
<script type="text/javascript">
    $('[data-toggle="tooltip"]').tooltip();
    $('.page-link').on('click',function(ev) {
        ev.preventDefault();
        $('#load_find_supervisor').load($(this).attr('href'));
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
