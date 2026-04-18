<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event Title</th>
                    <th>Date / Time</th>
                    <th>Host</th>
                    <th>Admission</th>
                    <th>Registered</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
           
                <tbody>
                    @if(count($events) > 0) 
                        @foreach($events as $key => $event)
                            <tr>
                                <td><span class="sl-num">{{ $page_sl->sl($key)}}</span></td>
                                <td>
                                    <span class="theme-bold">
                                    <a href="{{ url('admin/manage-event/details-new/'.$event->id) }}" class="bold_text hov_clr d-block me-2">{{ $event->title }}</a>
                                    </span>
                                    <div class="icon-text">
                                        @if($event->venue_city != '' && $event->venue_country != '')
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i> 
                                                {{ $event->venue_city }}, {{ optional($event->venueCountry)->name ?? '' }}
                                            </span>
                                        @endif
                                        @if($event->session_format == 'online')
                                            <span class="item">
                                                <i class="fi fi-rr-computer"></i>
                                                Online
                                            </span>
                                        @endif
                                        @if($event->session_format == 'in_person')
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                In Person
                                            </span>
                                        @endif
                                        @php
                                            $start = \Carbon\Carbon::parse($event->start_date.' '.$event->start_time);
                                            $end = \Carbon\Carbon::parse($event->end_date.' '.$event->end_time);
                                            $now = \Carbon\Carbon::now(); 
                                            $isEnded = $now->greaterThan($end); 
                                        @endphp

                                        @if($isEnded)
                                            <span class="item">
                                                <i class="fi fi-rr-pending"></i>
                                                Event ended
                                            </span> 
                                        @else
                                            @php
                                                $totalMinutes = $start->diffInMinutes($end);
                                                $hours = intdiv($totalMinutes, 60);
                                                $minutes = $totalMinutes % 60; 
                                            @endphp
                                            <span class="item">
                                                <i class="fi fi-rr-pending"></i>
                                                {{ $hours }} hrs @if($minutes > 0) {{ $minutes }} mins @endif
                                            </span> 
                                        @endif 
                                        
                                    </div>
                                </td>
                                <td>   
                                    {{ $event->start_date ?  date('d M Y', strtotime($event->start_date)) : ''}}
                                    <span class="light-text d-block">
                                        {{ utc_to_ltz($event->start_time, 'g:i A', local_tz($adminUser)) }}
                                        -
                                        {{ utc_to_ltz($event->end_time, 'g:i A', local_tz($adminUser)) }}
                                    </span>
                                    @if($event->is_live)
                                        <span class="gen-badge green mt-1">
                                            <span class="pulse-dot"></span> Live
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($event->host_member_id))
                                        {{ $event->hostMember->first_name ?? '' }} {{ $event->hostMember->last_name ?? '' }}
                                    @elseif(!empty($event->host_company_id))
                                        {{ $event->hostCompany->name ?? '' }}
                                    @endif
                                    <br>
                                    <span class="gen-badge mt-1">{{ $event->host_type == 'member' ? 'Member' : 'Organisation'}}</span>
                                </td>
                                <td> 
                                    <span class="gen-badge {{ $event->admission_type == 'free' ? 'orange' : 'green' }} mb-1">
                                        {{ $event->admission_type == "free" ? "Free" : "Paid"}}
                                    </span>
                                    <br>
                                    <span class="admission-price">{{ $event->admission_currency ?? ''}} {{ $event->admission_amount ?? ''}}</span>
                                </td>
                                <td> 
                                    @php
                                        $capacity = $event->capacity ?? 0;
                                        $totalRegMembers = $event->event_reg_members()->count();

                                        // Prevent division by zero
                                        $percentage = $capacity > 0 
                                            ? min(100, ($totalRegMembers / $capacity) * 100) 
                                            : 0;

                                        // Round for UI
                                        $percentage = round($percentage);

                                        // Bar color logic
                                        if ($percentage < 60) {
                                            $barClass = 'bar-fill-low';      // red / low
                                        } elseif ($percentage > 60) {
                                            $barClass = 'bar-fill-high';   // green
                                        }  
                                    @endphp

                                    <div class="reg-bar">
                                        <div class="reg-label">
                                            {{ $totalRegMembers }} / {{ $capacity }}
                                        </div>

                                        <div class="bar-track">
                                            <div class="bar-fill {{ $barClass }}" 
                                                style="width: {{ $percentage }}%">
                                            </div>
                                        </div>

                                        <span class="reg-pct-muted">
                                            {{ $percentage }}% full
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($event->action_type =='publish')
                                        <span class="gen-badge green">Active</span>
                                    @else 
                                        <span class="gen-badge orange">Draft</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ url('admin/manage-event/details-new/'.$event->id) }}" class="act-btn" title="View">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                        <a href="{{ url('/admin/event/edit-new/'.$event->id)}}" class="act-btn" title="Edit">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                        <button class="act-btn danger delete_event" data-id="{{$event->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach 
                    @else
                        <tr>
                             <td colspan="8" class="text-center text-danger">No Member available</td>
                        </tr>
                    @endif
                </tbody>
               
           
        </table>
        <!-- Pagination -->
        <div class="pagination-bar">
            <span class="pagination-info">
                @if($events->count())
                    Showing 
                    <strong>{{ $events->firstItem() }}–{{ $events->lastItem() }}</strong> 
                    of 
                    <strong>{{ $events->total() }}</strong> events
                @else
                    Showing <strong>0</strong> events
                @endif
            </span>

            <div class="pagination-controls">
                {{ $events->appends(request()->all())->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    $(function(){
        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#manage_event_list').load($(this).attr('href'));
        });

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