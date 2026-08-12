@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Workshop Details @endpush
@push('css')
<style>
    .details_page .white_box .title{
        font-size: 1.25rem;
        font-weight: 600;
        color: #50519e;
        margin-bottom: .5rem;
        line-height: 1.25;
    }
    .details_page .white_box .icon_line .fi{
        top: .125rem;
        position: relative;
    }
    .details_page .white_box .icon_line span{
        font-weight: 400;
    }
    .details_page .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
        /* border-bottom: 1px solid #afaad62e; */
        padding: .75rem 0;
    }
    .details_page .flex_item:last-child{
        border-bottom: none;
        padding-bottom: 0;
    }
    .details_page .flex_item:first-child{
        padding-top: 0;
    }
    .details_page .flex_item .left{
        width: 2rem;
    }
    .details_page .flex_item .right{
        width: calc(100% - 2rem);
    }
    .details_page .flex_item .left .fi{
        background: #afaad626;
        font-size: .85rem;
        width: 1.75rem;
        height: 1.75rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 30px;
        color: #50519e;
        display: block;
        margin-top: 0.25rem;
    }
    .details_page .flex_item .right .bold_text{
        font-size: .825rem;
    }
    .details_page .flex_item.host{
        padding: 0;
        border-bottom: none;
        margin-bottom: 1rem;
    }
    .details_page .flex_item.host .left{
        width: 3rem;
    }
    .details_page .flex_item.host .right{
        width: calc(100% - 3rem);
        align-self: center;
    }
    .details_page .flex_item.host .right .bold_text {
        /* color: #d3d0d0; */
    }
    .details_page .flex_item .left .host_logo{
        width: 2.75rem;
        height: 2.75rem;
        background: transparent;
        padding: 0;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
        margin-top: 0.25rem;
    }
    .details_page .flex_item .left .host_logo img{
        border-radius: .375rem;
    }
    .details_page .reserve_btn_box{
        border: 1px solid #afaad652;
        border-radius: .375rem;
    }
    .details_page .reserve_btn_box .btn_bottom{
        padding: .75rem;
        text-align: center;
    }
    .details_page .reserve_btn_box .btn_bottom span{
        font-weight: 500;
        font-size: .9rem;
    }
    .details_page .reserve_btn_box .reserve_btn{
        font-size: .95rem;
        padding: 1rem;
        width: 100%;
        /* border-bottom-left-radius: 0;
        border-bottom-right-radius: 0; */
    }
    .details_page .details_top{
        background: #ddd2db36;
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }
    .details_page .details_top .main_title{
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        line-height: 1.25;
        color: #161c2d;
    }
    .details_page .details_top .light_text{
        color: #8f9193;
    }
    .details_page .details_top .type_bdg{
        position: absolute;
        top: -.75rem;
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
        right: 2rem;
        color: #161c2d;
    }
     .details_page .details_top .right_info{
        border: 1px solid #afaad652;
        border-radius: .375rem;
        padding: 1.5rem;
     }
     .details_page .details_top .right_info .item{
        padding-bottom: .5rem;
     }
     .details_page .details_top .right_info .item:last-child{
        padding-bottom: 0;
     }
     .details_page .details_top .right_info .item .fi{
        position: relative;
        top: 0.15rem;
        margin-right: .75rem;
     }
     .details_page .details_top .right_info .item .bold{
        font-weight: 500;
        font-size: .85rem;
     }
     .details_page .details_top .bottom_row .col-md-4{
        align-self: center;
     }

     .details_page .create_member_box {
        background: #f3f2f9;
        padding: 1rem;
        border-radius: .375rem;
        margin-bottom: 1.5rem;
    }

    /* ------------------------------------------------------------------------------
  *
  *  # Twiter Typeahead
  *
  *  Styles for typeahead.bundle.min.js - input suggestion engine
  *
  * ---------------------------------------------------------------------------- */
    .twitter-typeahead {
        width: 100%;
    }
    .tt-hint {
        color: #999;
    }
    .tt-menu {
        width: 100%;
        margin-top: 0.125rem;
        min-width: 11.25rem;
        padding: 0.5rem 0;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, 0.15);
        max-height: 350px;
        overflow-y: auto;
        border-radius: 0.1875rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
    }
    .typeahead-scrollable .tt-menu {
        max-height: 250px;
    }
    .tt-suggestion {
        color: #333;
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: all ease-in-out 0.15s;
    }
    @media screen and (prefers-reduced-motion: reduce) {
        .tt-suggestion {
        transition: none;
        }
    }
    .tt-suggestion:hover, .tt-suggestion:focus, .tt-suggestion.tt-cursor {
        color: #333;
        background-color: #f5f5f5;
    }
    .tt-heading {
        padding: 0.5rem 1rem;
        display: block;
        font-weight: 700;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .tt-dataset-group:first-child .tt-heading:first-child {
        margin-top: 0;
    }
    .typeahead-template .empty-message {
        padding: 0.5rem 1rem;
        text-align: center;
    }

</style>
@endpush
@section('content')
<div class="row details_page">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="javascript:void()">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void()">Page Name</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Workshop Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12 mb-4">
                <div class="details_top white_box">
                    <span class="simpl_bdg type_bdg">Workshop</span>
                    <div class="row">
                        <div class="col-md-8">
                            <a href="{{ url('/admin/event/details/'. $workshopDetails->id) }}" class="main_title d-block hov_clr">{{ $workshopDetails->title }}</a>
                            <p class="mb-0">{{ $workshopDetails->summary }}</p>
                            <div class="light_text mt-3">Event Details</div>
                            <p class="mb-0">{!! $workshopDetails->description !!}</p>
                        </div>
                        <div class="col-md-4 speaker">
                            <div class="right_info">
                                @if(!empty($workshopDetails->host_member_id) || !empty($workshopDetails->host_company_id) )
                                    <div class="flex_item host mb-4">
                                        <div class="left">
                                            <div class="host_logo">
                                                <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="Logo">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <span class="light_text">Event By </span>
                                            <span class="bold_text d-block">
                                                @if(!empty($workshopDetails->host_member_id))
                                                    {{ $workshopDetails->hostMember->first_name ?? '' }} {{ $workshopDetails->hostMember->last_name ?? '' }}
                                                @elseif(!empty($workshopDetails->host_company_id))
                                                    {{ $workshopDetails->hostCompany->name ?? '' }} 
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endif
                                <div class="item">
                                    <i class="fi fi-rr-calendar"></i>
                                    Date: <span class="bold">
                                        {{-- 13 Dec 2025 --}}
                                        {{ $workshopDetails->start_date ?  date('d M Y', strtotime($workshopDetails->start_date)) : ''}}
                                    </span>
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-clock"></i>
                                    Time: <span class="bold">
                                        {{ utc_to_ltz($workshopDetails->start_time, 'g:i A', local_tz($adminUser)) }}
                                        -
                                        {{ utc_to_ltz($workshopDetails->end_time, 'g:i A', local_tz($adminUser)) }}
                                    </span>
                                </div>
                                @php 
                                    $isOnline = $workshopDetails->session_format == 'online';
                                    $isInPerson = $workshopDetails->session_format == 'in_person'; 
                                @endphp 
                                @if($isOnline || $isInPerson)
                                    <div class="item">
                                        @if($isOnline)
                                            <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                        @else
                                            <i class="fi fi-rr-marker online_icon"></i>
                                        @endif

                                        Session Format:
                                        <span class="bold">
                                            {{ $isOnline ? 'Online' : 'In Person' }}
                                        </span>
                                    </div>
                                @endif
                                @if($isInPerson)
                                    @if($workshopDetails->venue_city)
                                        <div class="item">
                                            <i class="fi fi-rr-land-layer-location online_icon"></i>  
                                            City:
                                            <span class="bold">
                                                {{ $workshopDetails->venue_city }}
                                            </span>
                                        </div>
                                    @endif
                                    @if(optional($workshopDetails->venueCountry)->name)
                                        <div class="item">
                                            <i class="fi fi-rr-flag online_icon"></i>  
                                            Country:
                                            <span class="bold">
                                                {{ $workshopDetails->venueCountry->name }}
                                            </span>
                                        </div>
                                    @endif
                                @endif
                                @if($workshopDetails->admission_currency && $workshopDetails->admission_amount)
                                    <div class="item">
                                        <i class="fi fi-rr-fee-receipt"></i>
                                        Admission Fees:
                                        <span class="bold">
                                            {{ getCurrencyLabel($workshopDetails->admission_currency ?? '') }} {{ number_format($workshopDetails->admission_amount ?? 0) }}

                                        </span>
                                    </div>
                                @endif

                                @php 
                                    $daysRemaining = null;
                                @endphp

                                @if(!empty($workshopDetails->registration_deadline))
                                    <div class="item">

                                        @php
                                            $deadlineDateTime = $workshopDetails->registration_deadline . ' ' . ($workshopDetails->registration_deadline_time ?? '23:59:59');

                                            $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                            $now = \Carbon\Carbon::now();

                                            $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                        @endphp

                                        <i class="fi fi-rr-calendar-exclamation"></i>
                                        Deadline:

                                        @if($deadline->isPast())
                                            <span class="text-danger">Registration closed</span>

                                        @elseif($daysRemaining == 0)
                                            <span class="text-info">Deadline is today</span>

                                        @else
                                            <span class="text-warning">
                                                {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                            </span>
                                        @endif 
                                    </div>
                                @endif 

                                <div class="item">
                                    <i class="fi fi-rr-duration-alt"></i>
                                    Session Duration:
                                    @php
                                        $start = \Carbon\Carbon::parse($workshopDetails->start_date.' '.$workshopDetails->start_time);
                                        $end = \Carbon\Carbon::parse($workshopDetails->end_date.' '.$workshopDetails->end_time);
                                        $now = \Carbon\Carbon::now();
                                    @endphp

                                    @if($now->greaterThan($end))
                                        Event ended
                                    @else
                                        @php
                                            $totalMinutes = $start->diffInMinutes($end);
                                            $hours = intdiv($totalMinutes, 60);
                                            $minutes = $totalMinutes % 60;
                                        @endphp
                                        <span class="bold">
                                            {{ $hours }} hrs @if($minutes > 0) {{ $minutes }} mins @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 bottom_row">
                        <div class="col-md-4">
                            @if($workshopDetails->languages && $workshopDetails->languages->isNotEmpty())
                                <span class="icon_line d-block mb-1">
                                    <i class="fi fi-rr-shield-trust me-1"></i>
                                    <span>Language:</span>
                                    {{ $workshopDetails->languages->pluck('language')->implode(', ') }}
                                </span>
                            @endif
                            @if($workshopDetails->audiences && $workshopDetails->audiences->isNotEmpty())
                                <span class="icon_line d-block">
                                    <i class="fi fi-rr-shield-trust me-1"></i>
                                    <span>Suitable for:</span>
                                @php
                                        $audienceList = [
                                            1 => 'Student',
                                            2 => 'PhD Applicant',
                                            3 => 'PhD Candidate',
                                            4 => 'Post Doctoral Researcher',
                                            5 => 'Academic Faculty',
                                            6 => 'Research Professional',
                                        ];
                                    @endphp

                                    {{
                                        $workshopDetails->audiences
                                            ->pluck('audience')
                                            ->map(fn ($id) => $audienceList[$id] ?? '')
                                            ->implode(', ')
                                    }}

                                </span>
                            @endif
                        </div>
                        <div class="col-md-4">  
                            @php
                              $isCompletion = $workshopDetails->certificate_completion == 1;
                              $isParticipation = $workshopDetails->certificate_participation == 1;
                            @endphp
                            @if($isCompletion || $isParticipation)
                                <span class="icon_line d-block mb-1">
                                    <i class="fi fi-rr-shield-trust me-1"></i>
                                    @if($isCompletion) 
                                        {{ 'Certificate of Completion' }}
                                    @elseif($isParticipation) 
                                        {{ 'Certificate of Participation' }}
                                    @endif
                                </span>
                            @endif

                            @if(!empty($workshopDetails->level))
                                <span class="icon_line d-block">
                                    <i class="fi fi-rr-shield-trust me-1"></i>
                                    <span>Level:</span>
                                    @if($workshopDetails->level == 'beginner')
                                        Beginner
                                    @elseif($workshopDetails->level == 'intermediate')
                                        Intermediate
                                    @elseif($workshopDetails->level == 'advanced')
                                        Advanced
                                    @endif
                                </span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            {{-- <div class="reserve_btn_box">
                                <a href="{{ url('reserve-a-seat') }}" type="button" class="btn gen_btn reserve_btn">
                                    Reserve a Seat
                                </a>
                                <div class="btn_bottom">
                                    <span>Deadline</span> <br>
                                    10 Days left
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="white_box">
                    <div class="row">
                        <div class="col-md-10">
                            <h6 class="page_title">
                                <i class="fi fi-rr-membership"></i>
                                Registered Members List
                                @if($eventMemberList->count() > 0) ({{ $eventMemberList->count()}}) @endif
                            </h6>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="javascript:void()" type="button" class="btn gen_btn create_member">Add New</a>
                        </div>
                    </div>
                    <div class="create_member_box">
                        <form method="POST" action="{{route('admin.ajax-post', ['name'=>'create_membership_event'])}}" class="member_form">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                            <input type="hidden" name="event_id" value="{{ $workshopDetails->id }}" />
                            <div class="row">
                                <div class="col-md-10 pe-0">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" id="typeahead" class="form-control" placeholder="Membership Number">
                                            <input type="hidden" name="member_id" id="member_id" value="{{ old('member_id') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" class="form-control member_name" placeholder="Member Name" disabled>
                                        </div>
                                        <div class="col-md-6 pe-0">
                                            <input type="text" name="comments" class="form-control" placeholder="Comment">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end ps-0">
                                    <button type="button" class="btn gen_btn_cl create_member_box_close">
                                        <i class="fi fi-rr-cross"></i>
                                    </button>
                                    <button class="btn gen_btn">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Member Name</th>
                                    <th>Membership Number</th>
                                    <th>Register Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($eventMemberList->count() > 0)
                                    @foreach($eventMemberList as $key => $eventMember)
                                        @php
                                            $member = $eventMember->member;
                                        @endphp

                                        @if($member)
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td>
                                                    <div class="img_content">
                                                        <div class="left">
                                                            @if(cn($member,'natinality'))
                                                                <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($member,'country.iso_3166_2','')).'.svg' }}"
                                                                    class="tooltips"
                                                                    data-tooltip="{{ cn($member,'country.name','') }}"
                                                                    alt="Flag">
                                                            @endif
                                                        </div>

                                                        <div class="right">
                                                            <span class="bold_text">
                                                                {{ $member->first_name }} {{ $member->last_name }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <span class="bold_text">{{ $member->membership_number }}</span>
                                                </td>

                                                <td>
                                                    {{ $eventMember->created_at->format('d M Y') }}
                                                </td>

                                                <td class="text-center">
                                                    <div class="action_btn mx-auto"  data-tooltip="Delete">
                                                        <a class="delete_member" data-id="{{$eventMember->id}}">
                                                            <i class="fi fi-rr-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center text-danger">No Member available</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                </div>
                {{-- <div class="no_info_box">No Member available</div> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<!-- typeahead -->
<script src="{{ asset('/web/typeahead/typeahead.bundle.min.js')}}"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
    $(document).ready(function () {
        $(".create_member_box").hide();
        $(".create_member").click(function () {
            $(".create_member_box").slideToggle(300);
        });
        $(".create_member_box_close").click(function () {
            $(".create_member_box").slideUp(300);
        });


        // Bloodhound Configuration
        var states = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace('first_name', 'last_name','membership_number'),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-member-number/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        // Typeahead Initialization
        $('#typeahead').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        },
        {
            name: 'states',
            source: states,
            display: function(item) {
                return item.membership_number;
            },
            limit: 10,
            templates: {
                suggestion: function(row){
                    return "<div class='text-left'>" + row.membership_number  + "</div>";
                }
            }
        }).on('typeahead:selected', function(event, suggestion) {
            $('#typeahead').val(suggestion.membership_number);
            $('#member_id').val(suggestion.id);
            $('.member_name').val(suggestion.first_name + (suggestion.last_name ? ' ' + suggestion.last_name : ''));
        });


        $('.member_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
               window.location.reload();
            });
        });

        $('.delete_member').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_event_membership']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });
    });
</script>
@endpush
