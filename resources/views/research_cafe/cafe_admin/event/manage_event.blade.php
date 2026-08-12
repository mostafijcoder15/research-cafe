@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Event @endpush
@push('css')
<style>
    .line_tbl .light_text .fi{
        position: relative;
        top: .125rem;
        margin-right: .25rem;
    }
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Manage Event
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ route('admin.create-event') }}" type="button" class="btn gen_btn">Create New Event</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width:5%;">SL</th>
                                    <th style="width:25%;">Event Title</th>
                                    <th style="width:15%;">Date Time</th>
                                    <th style="width:15%;">Host</th>
                                    <th style="width:12%;">Admission Type</th>
                                    <th style="width:10%;">Registered</th>
                                    <th class="text-center" style="width:8%;">Status</th>
                                    <th class="text-center" style="width:10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($events) > 0)
                                   @foreach($events as $key => $event)
                                        <tr>
                                            <td class="text-center">{{ $page_sl->sl($key)}}</td>
                                            <td>   
                                                <a href="{{ url('admin/manage-event/details/'.$event->id) }}" 
                                                class="bold_text hov_clr d-block me-2">
                                                    {{ $event->title }}
                                                    @if($event->featured_status == 1)
                                                      <i class="fi fi-rr-star text-warning ms-1"></i> 
                                                    @endif
                                                </a>   
                                             
                                                @if($event->venue_city != '' && $event->venue_country != '')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i> 
                                                        {{ $event->venue_city }}, {{ optional($event->venueCountry)->name ?? '' }}
                                                    </span>
                                                    <br>
                                                @endif
                                                
                                                @if($event->session_format == 'online')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-video-camera-alt"></i>
                                                        Online
                                                    </span>
                                                @endif
                                                @if($event->session_format == 'in_person')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In Person
                                                    </span>
                                                @endif
                                                @if($event->level == 'beginner')
                                                    <span class="simpl_bdg ms-2">Beginner</span>
                                                @elseif($event->level == 'intermediate')
                                                    <span class="simpl_bdg ms-2">Intermediate</span>
                                                @elseif($event->level == 'advanced')
                                                    <span class="simpl_bdg ms-2">Advanced</span>
                                                 @endif
                                            </td>
                                            <td>
                                                @php 
                                                    $date_time = $event->start_date . ' ' . $event->start_time;  
                                                @endphp

                                                {{ utc_to_ltz($date_time, 'd M Y, g:i A', local_tz($adminUser)) }}

                                                <br> 
                                                @php 
                                                    $daysRemaining = null;
                                                @endphp

                                                @if(!empty($event->registration_deadline))

                                                    @php
                                                        $deadlineDateTime = $event->registration_deadline . ' ' . ($event->registration_deadline_time ?? '23:59:59');

                                                        $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                        $now = \Carbon\Carbon::now();

                                                        $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                                    @endphp

                                                    @if($deadline->isPast())
                                                        <span class="text-danger">Registration closed</span>

                                                    @elseif($daysRemaining == 0)
                                                        <span class="text-info">Deadline is today</span>

                                                    @else
                                                        <span class="text-warning">
                                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                        </span>
                                                    @endif 
                                                @endif 
                                            </td>
                                            <td>
                                                {{ $event->host_type == 'member' ? 'Member' : 'Company'}}
                                            </td>
                                            <td>
                                                <span class="simpl_bdg green_bdg">{{ $event->admission_type == "free" ? "Free" : "Paid"}}</span> 
                                                <br>
                                                 {{ getCurrencyLabel($event->admission_currency ?? '') }} {{ $event->admission_amount ?? ''}}
                                            </td>
                                            <td>
                                                {{ $event->registration_deadline 
                                                    ? \Carbon\Carbon::parse($event->registration_deadline)->format('d-m') 
                                                    : '' }} 
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg green_bdg">Active</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ url('/admin/event/edit/'.$event->id)}}" class="dropdown-item">Edit</a></li>
                                                        <li><a class="dropdown-item delete_event" data-id="{{$event->id}}">Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr> 
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No data found!</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="no_info_box">{{ $events->appends(request()->all())->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
 
@push('js')
 <script>
    $(function(){ 
        
        $('.delete_event').on('click', function(){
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
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_content']) }}",form_data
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