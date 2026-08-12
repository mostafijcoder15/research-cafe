@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Workshop @endpush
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
                    Manage Workshop
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ route('admin.create-workshop') }}" type="button" class="btn gen_btn">Create New Workshop</a>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Workshop Title</th>
                                    <th>Date Time</th>
                                    <th>Host</th>
                                    <th>Admission Type</th>
                                    <th>Registered</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($workshops) > 0)
                                   @foreach($workshops as $key => $workshop)
                                        <tr>
                                            <td class="text-center">{{ $page_sl->sl($key)}}</td>
                                            <td>
                                                <a href="{{ url('admin/manage-workshop/details/'.$workshop->id) }}" class="bold_text hov_clr d-block">{{ $workshop->title }}</a>
                                                @if($workshop->venue_city != '' && $workshop->venue_country != '')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-land-layer-location"></i> 
                                                        {{ $workshop->venue_city }}, {{ optional($workshop->venueCountry)->name ?? '' }}
                                                    </span>
                                                    <br>
                                                @endif
                                                
                                                @if($workshop->session_format == 'online')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-video-camera-alt"></i>
                                                        Online
                                                    </span>
                                                @endif
                                                @if($workshop->session_format == 'in_person')
                                                    <span class="light_text">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In Person
                                                    </span>
                                                @endif
                                                @if($workshop->level == 'beginner')
                                                    <span class="simpl_bdg ms-2">Beginner</span>
                                                @elseif($workshop->level == 'intermediate')
                                                    <span class="simpl_bdg ms-2">Intermediate</span>
                                                @elseif($workshop->level == 'advanced')
                                                    <span class="simpl_bdg ms-2">Advanced</span>
                                                 @endif
                                            </td>
                                            <td>
                                               @php 
                                                    $date_time = $workshop->start_date . ' ' . $workshop->start_time; 
                                                @endphp

                                                {{ utc_to_ltz($date_time, 'd M Y, g:i A', local_tz($adminUser)) }}

                                                <br>

                                                @php 
                                                    $daysRemaining = null;
                                                @endphp

                                                @if(!empty($workshop->registration_deadline))

                                                    @php
                                                        $deadlineDateTime = $workshop->registration_deadline . ' ' . ($workshop->registration_deadline_time ?? '23:59:59');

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
                                                {{ $workshop->host_type == 'member' ? 'Member' : 'Company'}}
                                            </td>
                                            <td>
                                                <span class="simpl_bdg green_bdg">{{ $workshop->admission_type == "free" ? "Free" : "Paid"}}</span> 
                                                <br>
                                                 {{ getCurrencyLabel($workshop->admission_currency ?? '') }} {{ $workshop->admission_amount ?? ''}}
                                            </td>
                                            <td>
                                                {{ $workshop->registration_deadline 
                                                    ? \Carbon\Carbon::parse($workshop->registration_deadline)->format('d-m') 
                                                    : '' }}
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg green_bdg">Active</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="workshop.prworkshopDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ url('/admin/workshop/edit/'.$workshop->id)}}" class="dropdown-item">Edit</a></li>
                                                        <li><a class="dropdown-item delete_workshop" data-id="{{$workshop->id}}">Delete</a></li>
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
               <div class="no_info_box">{{ $workshops->appends(request()->all())->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
 <script>
    $(function(){ 
        
        $('.delete_workshop').on('click', function(){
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