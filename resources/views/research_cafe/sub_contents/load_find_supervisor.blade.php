@extends('applicant.sub_contents.base')
<style>
    .list_counters {
        display: flex;
        width: -webkit-fit-content;
        width: -moz-fit-content;
        width: fit-content;
        flex-flow: wrap;
        margin-left: auto;
    }
    .list_counters .item {
        background: #fff;
        color: #585757;
        font-size: .8rem;
        border-radius: 0.25rem;
        padding: 0 .65rem;
        font-weight: 500;
        margin: 0 0 0 1rem;
        display: flex;
        align-items: center;
        width: -webkit-max-content;
        width: -moz-max-content;
        width: max-content;
        padding-right: 0;
        border: 1px solid #8b83cf4d;
    }
    .list_counters .item .count {
        background: #e5e4f2;
        padding: 0.25rem 0.75rem;
        font-size: .75rem;
        font-weight: 700;
        line-height: 1.2rem;
        display: inline-block;
        margin-left: .5rem;
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }
    .list_counters .item.pro .count{
        background: salmon;
        color: #fff;
    }
    .list_counters .item.pro i{
        margin-top: 0.25rem;
        color: salmon;
    }
    .list_counters .item.premium .count{
        background: #0093ab;
        color: #fff;
    }
    .list_counters .item.premium i{
        margin-top: 0.25rem;
        color: #0093ab;
    }
    .list_counters .item.basic .count{
        background: darkgray;
        color: #fff;
    }
    .list_counters .item i{
        margin-top: 0.25rem;
        color: darkgray;
        margin-right: .5rem;
    }
    .list_counters .item i.limit{
        margin-top: 0.25rem;
        color: darkgray;
        margin-right: .5rem;
    }
    #load_find_supervisor .application_box{
        background: #fff;
        padding: 1.25rem 2rem;
        border-radius: 0.375rem;
    }
    #load_find_supervisor .application_box.expired_app{
        border-bottom: 1px solid #f9636447;
        background: #ffe5e5b5;
    }
    #load_find_supervisor .application_box .super_box{
        display: flex;
        width: 100%;
    }
    #load_find_supervisor .application_box .super_box .left{
        width: calc(100% - 20rem);
    }
    #load_find_supervisor .application_box .super_box .right{
        width: 20rem;
        align-self: center;
        text-align: right;
    }
    #load_find_supervisor .application_box .super_box .left .inner{
        display: flex;
        width: 100%;
    }
    #load_find_supervisor .application_box .super_box .left .inner .left_inner{
        width: 4rem;
    }
    #load_find_supervisor .application_box .super_box .left .inner .right_inner{
        width: calc(100% - 4rem);
    }
    #load_find_supervisor .application_box .super_box .left .inner .left_inner .text_box {
        background: #f3f2f9;
        width: 2.5rem;
        height: 2.5rem;
        line-height: 2.5rem;
        text-align: center;
        border-radius: .375rem;
        letter-spacing: 1px;
        font-weight: 500;
        color: #585757;
        margin-top: .25rem;
        border: 1px solid #afaad62e;
    }
    #load_find_supervisor .application_box .super_box .left .inner .left_inner img{
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .375rem;
        margin-top: .25rem;
    }
    #load_find_supervisor .application_box .super_box .left .inner .left_inner .uni_icon_box{
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .375rem;
        margin-top: .25rem;
        color: #585757;
        border: 1px solid #afaad62e;
        background: #f3f2f9;
        text-align: center;
        line-height: 2.5;
    }
    #load_find_supervisor .application_box .super_box .left .inner .right_inner .bold_text{
        color: rgb(57, 59, 62);
        font-size: 0.85rem;
    }
    #load_find_supervisor .application_box .super_box .left .inner .right_inner .line_text .fi{
        color: #737578a6;
        font-size: .75rem;
        top: .08rem;
        position: relative;
        margin-right: .5rem;
    }
    #load_find_supervisor .application_box.expired_app .super_box .right .simpl_bdg.red_bdg{
        border: 1px solid #fdb1b29e;
    }
    #load_find_supervisor .application_box .super_box .right .premium_apply{
        background: #0093ab !important;
        border-color: #0093ab !important;
    }
    #load_find_supervisor .application_box .super_box .right .premium_apply:hover {
        background: #fff !important;
        color: #0093ab !important;
    }
    #load_find_supervisor .application_box .super_box .right .premium_apply .fi {
        top: .075rem;
        position: relative;
        margin-right: .25rem;
        font-size: .65rem;
    }
    #load_find_supervisor .application_box .flex_box{
        display: flex;
        width: 100%;
        /* border-top: 1px solid #afaad62e;
        padding-top: .5rem; */
        margin-top: .75rem;
        position: relative;
    }
    #load_find_supervisor .application_box .flex_box .left{
        width: 4rem;
    }
    #load_find_supervisor .application_box .flex_box .right{
        width: calc(100% - 4rem);
        border-top: 1px solid #afaad62e;
        padding-top: .5rem;
    }
    #load_find_supervisor .application_box .flex_box .text_icon {
        font-size: .65rem;
        margin-right: .25rem;
    }
    #load_find_supervisor .application_box .flex_box .right .bold_text .fi {
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    #load_find_supervisor .application_box .flex_box.research_part ul {
        list-style-type: none;
        padding-left: 0.25em;
        margin-bottom: 0;
        display: ruby;
    }
    #load_find_supervisor .application_box .flex_box.research_part ul li{
        position: relative;
        padding-left: 1rem;
        margin-right: 1rem;
    }
    #load_find_supervisor .application_box .flex_box.research_part ul li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0.45em;
        border-radius: 0.15rem;
        width: .5rem;
        height: .5rem;
        background: #8b83cf;
    }
    #load_find_supervisor .application_box .more_research{
        border-bottom: 1px dashed #f57629;
        position: absolute;
        right: 0;
        top: .5rem;
    }
    .application_page .application_box .flex_box.research_part .more_research_box {
        margin-top: .5rem;
    }
    .application_page .application_box .flex_box.apply_form_box .right, .application_page .application_box .flex_box.apply_premium_box .right{
        position: relative;
        padding: .5rem 1rem;
        border-radius: .375rem;
        background: #afaad659;
        border-top: none !important;
    }
    .application_page .application_box .flex_box.apply_form_box .right .instruction_box .fi, .application_page .application_box .flex_box.apply_premium_box .right .instruction_box .fi{
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    .application_page .application_box .flex_box.apply_form_box .right .gen_btn_sm{
        position: absolute;
        bottom: .65rem;
        right: 1rem;
    }
    .application_page .application_box .flex_box.apply_form_box .right .gen_btn_cl{
        position: absolute;
        bottom: .65rem;
        right: 5.5rem;
        padding: 0 .25rem;
    }
    .application_page .application_box .flex_box.apply_premium_box .right{
        padding: 0;
        padding-top: 0 !important;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .options{
        background: #e0f1ff;
        padding: .5rem 1rem;
        border-top-right-radius: .375rem;
        border-bottom-right-radius: .375rem;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .options .pretty.p-default:not(.p-fill) input:checked~.state.p-success-o label:after{
        background: #50519e  !important;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .instruction_box{
        padding: .5rem 1rem;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .gen_btn_cl{
        padding: 0 .25rem;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .pretty .state label .amount{
        font-weight: 600;
        font-size: .8rem;
    }
    .application_page .application_box .flex_box.apply_premium_box .right .instruction_box .text-primary{
        color: #108aa5 !important;
    }
    
</style>
@section('main')

{{-- @if(Auth::user()->suitable_package_status == 1)
    <?php //$package = 10; ?>
@else --}}
@if(Auth::user()->suitable_package_status == 0)
    <?php $package = 3; ?> <!--3 -->
@elseif(Auth::user()->suitable_package_status == 2)
    <?php $package = 0; ?>
@endif

<div class="row mt-4">
    <div class="col-md-2">
        @if($total > 0)
        <div class="list_counters ms-0">
            <div class="item ms-0"> 
                Total Supervisors
                <span class="count">
                    {{ $total }}
                </span>
            </div>
        </div>
        @endif
    </div>
    <div class="col-md-10">
        <div class="list_counters">
            @if(Auth::user()->suitable_package_status == 2)
            <div class="item premium"> 
                <i class="fi fi-rr-diamond"></i>
                Subscription Type
                <span class="count">
                Premium
                </span>
            </div>
            <div class="item"> 
                <i class="fi fi-rr-limit-speedometer limit"></i>
                Application Limit 
                <span class="count">
                @if($total_apply > 0) {{$total_apply}} /Unlimited @else Unlimited @endif
                </span>
            </div>
            @else
            <div class="item basic"> 
                <i class="fi fi-rr-box-open"></i>
                Subscription Type
                <span class="count">
                Basic
                </span>
            </div>
            <div class="item"> 
                <i class="fi fi-rr-limit-speedometer limit"></i>
                Application Limit
                <span class="count">
                @if($total_apply > 0) {{$total_apply}}/3 @else 3 @endif
                </span>
            </div>
            @endif
            <button class="btn gen_btn orange open_modal_page ms-3" data-url="{{route('modal-get',['name'=>'select_suitable_package'])}}" data-title="Upgrade your Subscription">Upgrade Subscription</button>
        </div>
    </div>
</div>

@if(isset($find_supervisor) && $find_supervisor->count() > 0)
<div class="row">
    <div class="col-md-12">
        @foreach($find_supervisor as $row) 
        <div class="application_box mt-4">
            <div class="super_box">
                <div class="left">
                    <div class="inner">
                        <div class="left_inner">
                            @if(cn($row,'university'))
                                <img class="img-responsive listFlag" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'university.country.iso_3166_2','')).'.svg' }}" alt="Flag">
                            @endif
                        </div>
                        <div class="right_inner">
                            <span class="bold_text">{{$row->first_name}} {{$row->last_name}}</span>
                            @if(isset($row->designation))
                            <span class="light_text mx-1">&bull;</span>
                            <span class="light_text">{{$row->designation}}</span>
                            @endif
                            <br> 
                            <span class="line_text">
                                @if(isset($row->others_department))
                                    <i class="fi fi-rr-department"></i>{{ $row->others_department }}
                                @elseif(cn($row,'department_name.name',''))
                                    <i class="fi fi-rr-department"></i>{{ cn($row,'department_name.name','') }}
                                @endif

                                @if(isset($row->others_department) || cn($row,'department_name.name',''))
                                 &nbsp;
                                @endif

                                @if(isset($row->university_name))
                                    <i class="fi fi-rr-school"></i>{{ $row->university_name }} &nbsp;
                                @elseif(cn($row,'university.name',''))
                                    <i class="fi fi-rr-school"></i>{{ cn($row,'university.name','') }} &nbsp;
                                @endif

                                @if(cn($row,'university.country.name',''))
                                    <i class="fi fi-rr-marker"></i>{{ cn($row,'university.country.name','') }}
                                @endif
                            </span>

                        </div>
                    </div>
                </div>
                <div class="right">
                    @if($row->sign_up ==1 && $row->payoff_status == 1 && $row->premium_type == 0) <!--Premium User == 0;-->
                        {{-- <button class="btn gen_btn_sm open_modal_page premium_apply" data-url="{{route('modal-get',['name'=>'quick_apply_invite_form','id'=>$row->id])}}" data-title="Premium Apply - Submit your application and get a fastest decision">
                            <i class="fi fi-rr-diamond"></i>
                            {{ __('Premium Apply') }}
                        </button> --}}
                        <button class="btn gen_btn_sm premium_apply" data-tooltip="Get a fastest decision">
                            <i class="fi fi-rr-diamond"></i>
                            {{ __('Premium Connect') }}
                        </button>
                    @endif
                    <button class="btn gen_btn_sm apply_btn ms-2">{{ __('Connect') }}</button>
                    {{-- <button class="btn gen_btn_sm open_modal_page ms-2" data-url="{{route('modal-get',['name'=>'apply_find_supervisor','id'=>$row->id])}}" data-title="Submit your application">{{ __('Apply') }}</button> --}}
                </div>
            </div>

            <div class="flex_box apply_premium_box">
                <div class="left">

                </div>
                <div class="right">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="instruction_box">
                                <span class="bold_text mb-2 d-block text-info">
                                    <i class="fi fi-rr-square-info me-2"></i>
                                    Application Instruction
                                </span>
                                <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
                                <span class="text-warning">The invitation will remain valid for 90 days. This application requires a fees.</span>
                                <span class="text-primary d-block">Premium Apply speeds up the response time with the supervisor, it doesn't ensure an offer.</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="options">
                                <form method="POST" action="{{ route('ajax-post', ['name'=>'get_invite_premium_apply'])}}" class="premium_apply_form">
                                    <input type="hidden" name="id" value="{{$row->id}}">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                    <span class="mb-1 d-block">
                                        <span class="bold_text text-info"><i class="fi fi-rr-diamond me-2"></i>Premium Apply </span>
                                        <span class="light_text">- Get a fastest decision</span>
                                    </span>
                                    <span class="d-block mb-2">Please select your preferred option: </span> 
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <div class="pretty p-default p-curve mt-2">
                                                <input type="radio" name="payment_amount" value="100"  >
                                                <div class="state p-success-o">
                                                    <label>
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                Decision by 10 days.
                                                            </div>
                                                            <div class="col-md-4 text-end">
                                                                <span class="amount">£100</span>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="pretty p-default p-curve mt-2">
                                                <input type="radio" name="payment_amount" value="50"  >
                                                <div class="state p-success-o">
                                                    <label>
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                Decision by 20 days.
                                                            </div>
                                                            <div class="col-md-4 text-end">
                                                                <span class="amount">£50</span>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="pretty p-default p-curve mt-2">
                                                <input type="radio" name="payment_amount" value="30">
                                                <div class="state p-success-o">
                                                    <label>
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                Decision by 30 days.
                                                            </div>
                                                            <div class="col-md-4 text-end">
                                                                <span class="amount">£30</span>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <button type="button" class="btn gen_btn_cl">
                                                <i class="fi fi-rr-cross"></i>
                                            </button> 
                                            <button class="btn gen_btn_sm btn-submit">Get Invite</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex_box apply_form_box">
                <div class="left">

                </div>
                <div class="right">
                    {{-- <form class="" action="" method=""> --}}
                        <div class="instruction_box">
                            <span class="bold_text mb-2 d-block text-info">
                                <i class="fi fi-rr-square-info me-2"></i>
                                Application Instruction
                            </span>
                            <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
                            <span class="text-warning">The invitation will remain valid for 90 days.</span>
                        </div>
                        <button type="button" class="btn gen_btn_cl">
                            <i class="fi fi-rr-cross"></i>
                        </button> 
                        <button class="btn gen_btn_sm btn-submit application_find_supervisor" data-id={{$row->id}}>Get Invite</button> 
                    {{-- </form> --}}
                </div>
            </div>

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

                // $research_count =\DB::table('research_interests')->whereIn(
                //     'id',$research_ids
                // )->count();

                $search_texts = strtolower(trim($search_text));

                // break search into parts (e.g. "microfinance" => ["micro", "finance"])
                $tokens = preg_split('/\s+/', $search_texts);

                $research = \DB::table('research_interests')
                    ->whereIn('id', $research_ids)
                    ->where(function($query) use ($tokens) {
                        foreach ($tokens as $token) {
                            $query->orWhereRaw('LOWER(research) LIKE ?', ["%{$token}%"]);
                        }
                    })
                    ->get();


            } catch (\Exception $e){
                $research = collect([]);
                \Log::error('Error fetching research interests: '.$e->getMessage());
            }  
            
            $research_count = $research->count();
            $first_four = $research->take(4);
            $remaining_all = $research->slice(4);

            @endphp

            <div class="flex_box research_part">
                <div class="left">
                    
                </div>
                <div class="right">
                    <span class="bold_text">
                        <i class="fi fi-rr-list-check"></i>
                        Research Interest - {{ $research_count }}
                    </span>
                    @if($first_four->isNotEmpty())
                    <div class="research_list mt-1">
                        <ul>
                            @foreach($first_four as $k=>$rs)
                                <li>
                                    {{$rs->research}}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @if($remaining_all->isNotEmpty())
                    <div class="more_research_box">
                        <ul>
                            @foreach($remaining_all as $k=>$rs)
                                <li>
                                    {{$rs->research}}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @if($remaining_all->isNotEmpty())
                    <span class="more_research hov_clr hand">Click here to see all ({{ $research_count }})</span>
                @endif
            </div>

        </div>
        @endforeach
    </div>
</div>
@endif


    {{-- @if($total < $package || $total == $package || Auth::user()->suitable_package_status == 2) --}}
@if(($total == $package && Auth::user()->suitable_package_status == 0) || ($total > $package &&  Auth::user()->suitable_package_status == 0))
    {{-- @else --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="white_box">
            <div class="row">
                <div class="col-md-9">
                    <h6 class="white_box_title mb-0 mt-1">
                        <i class="fi fi-rr-lock-open-alt me-2"></i>
                        Unlock the full list of {{ $total }} Supervisors by upgrading your package.
                    </h6>
                </div>
                <div class="col-md-3 text-end">
                    <button type="button" class="btn gen_btn orange open_modal_page" data-url="{{route('modal-get',['name'=>'select_suitable_package'])}}" data-title="Upgrade your subscription">{{ __('Upgrade Subscription') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif(($total == 0 && $find_supervisor->count() == 0) || $find_supervisor->count() == 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="no_info_box bg-white bold_text">
            No supervisor found
        </div>
    </div>
</div>
@endif


<div class="page_box">
    {{ $find_supervisor->appends(request()->query())->links() }}
 </div>

@endsection

<script>
    $(document).ready(function () {
        $(".more_research_box").hide();
        $(".more_research").on("click", function () {
            var flexBox = $(this).closest('.flex_box.research_part');
            var moreResearchBox = flexBox.find('.more_research_box');
            moreResearchBox.slideToggle(200);
        });

        $(".apply_form_box").hide();
        $(".apply_btn").on("click", function () {
            var appBox = $(this).closest('.application_box');
            var appFormBox = appBox.find('.apply_form_box');
            // Close all other boxes first
            $(".apply_form_box").not(appFormBox).slideUp(200);
            $(".apply_premium_box").slideUp(200); // Also close premium
            appFormBox.slideToggle(200);
        });

        $(".apply_form_box .gen_btn_cl").on("click", function () {
            var appBox = $(this).closest('.application_box');
            var appFormBox = appBox.find('.apply_form_box');
            appFormBox.hide();
        });

        $(".apply_premium_box").hide();
        $(".premium_apply").on("click", function () {
            var appBox = $(this).closest('.application_box');
            var appFormBox = appBox.find('.apply_premium_box');
            // Close all other boxes first
            $(".apply_premium_box").not(appFormBox).slideUp(200);
            $(".apply_form_box").slideUp(200); // Also close standard
            appFormBox.slideToggle(200);
        });

        $(".apply_premium_box .gen_btn_cl").on("click", function () {
            var appBox = $(this).closest('.application_box');
            var appFormBox = appBox.find('.apply_premium_box');
            appFormBox.hide();
        });
    });
</script>

<script type="text/javascript">
    $('[data-toggle="tooltip"]').tooltip();
    $('.page-link').on('click',function(ev) {
        ev.preventDefault();
        $('#load_find_supervisor').load($(this).attr('href'));
    });

    $(".application_find_supervisor").on('click', function(){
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
            confirmButtonText: "Connect!",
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

    $(".premium_apply_form").on('submit', function(event){ 
        event.preventDefault();
        var self = $(this);
        ajax_form(self, function(self){ 
        });
    });
</script>
