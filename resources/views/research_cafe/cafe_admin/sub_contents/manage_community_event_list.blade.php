<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event Title</th>
                    <th>Date / Time</th>
                    <th>Admission</th>
                    <th>Registered</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if(count($community_events) > 0)
                    @foreach($community_events as $key => $event)
                        <tr>
                            <td><span class="sl-num">{{ $page_sl->sl($key)}}</span></td>
                            <td>
                                <a href="{{ url('admin/manage-event/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">{{ $event->title }}</a>
                                <div class="icon-text">
                                    {{-- <span class="item">
                                        <i class="fi fi-rr-marker"></i>
                                        Armenia
                                    </span> --}}
                                    @php
                                        $formats = [
                                            'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                            'in_person' => ['icon' => 'fi fi-rr-users', 'label' => 'In Person'],
                                        ];

                                        $format = $formats[$event->session_format] ?? null;
                                    @endphp 
                                    @if($format)
                                        <span class="item">
                                            <i class="{{ $format['icon'] }}"></i>
                                            {{ $format['label'] }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $tz = 'UTC';
                                    $now = \Carbon\Carbon::now($tz);
                                    $startDateTime = \Carbon\Carbon::parse($event->start_date, $tz);
                                    $endDateTime = \Carbon\Carbon::parse($event->end_date, $tz);
                                    $isEnded = $now->greaterThan($endDateTime);
                                @endphp

                                 {{ $startDateTime->format('d M Y') }}
                                <span class="light-text d-block">
                                    {{ $startDateTime->format('g:i A') }}
                                        -
                                    {{ $endDateTime->format('g:i A') }}
                                </span>
                                {{-- <span class="gen-badge green mt-1">
                                    <span class="pulse-dot"></span> Live
                                </span> --}}
                            </td>
                            <td>
                                @php
                                    $isFree = $event->admission_type === 'free';
                                    $amount = $event->admission_amount;
                                    $formattedAmount = fmod($amount, 1) == 0
                                        ? number_format($amount, 0)
                                        : number_format($amount, 2);
                                @endphp
                                <span class="gen-badge {{ $isFree ? 'orange' : 'green' }} mb-1">
                                   {{ $isFree ? 'Free' : 'Paid' }}
                                </span>
                                @if(!$isFree && !empty($amount))
                                    <br>
                                    <span class="admission-price">
                                        {{ getCurrencyLabel($event->admission_currency) }} {{ $formattedAmount }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                  $capacity = (int) ($event->capacity ?? 0);

                                @endphp
                                <div class="reg-bar">
                                    <div class="reg-label">
                                        0 / {{ $capacity }}
                                    </div>
                                    <span class="reg-pct-muted">
                                        No registrations yet
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($isEnded)
                                    <span class="gen-badge red">Expired</span> 
                                @elseif(!$isEnded && $event->action_type =='publish') 
                                    <span class="gen-badge green">Active</span>  
                                @endif 
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('admin/event-registered-member/' . $event->id) }}" class="act-btn" title="Registered Members">
                                        <i class="fi fi-rr-users"></i>
                                    </a>
                                    <span class="act-btn open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'community_evant_details','id'=>$event->id])}}" data-title="Event Details">
                                        <i class="fi fi-rr-eye"></i>
                                    </span>
                                    <a href="javascript:void()" class="act-btn edit_info" data-id="{{$event->id}}" title="Edit">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>
                                    <button class="act-btn danger delete_event" title="Remove Member" data-id="{{$event->id}}"><i class="fi fi-rr-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            $edit_cls_name = "edit_cls_".$event->id;
                        ?>
                        <tr class="edit_data {{$edit_cls_name}} d-none">
                            <td colspan="7">
                                <div class="edit_form_load"></div>
                            </td>
                        </tr> 
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center text-danger">No Event available</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination-bar">
            <span class="pagination-info">
                @if($community_events->count())
                    Showing
                    <strong>{{ $community_events->firstItem() }}–{{ $community_events->lastItem() }}</strong>
                    of
                    <strong>{{ $community_events->total() }}</strong> events
                @else
                    Showing <strong>0</strong> events
                @endif
            </span>
            <div class="pagination-controls">
                {{ $community_events->appends(request()->all())->links() }}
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

        $('.edit_info').on('click', function(){  

            $('.edit_form_load').empty();
            $('#community-feed-edit-event-wrap').empty();
            var self = $(this);
            var id = self.attr("data-id"); 
            var edit_cls = "edit_cls_"+id; 
            $('.edit_data').addClass('d-none'); 
            $("."+edit_cls).removeClass('d-none'); 
            var edit_form_load = self.closest('tr').next('.edit_data').find('.edit_form_load');
            if (!edit_form_load.length) {
                edit_form_load = self.closest('tbody').find('.' + edit_cls + ' .edit_form_load');
            }

            fetch_sub_content(
                edit_form_load,
                "{!! route('admin.sub-content', ['name'=>'edit_community_event_form','action'=>'edit']) !!}&edit_id="+id,
                function () {
                    if (typeof initCommunityEventAudienceSelect === 'function') {
                        initCommunityEventAudienceSelect(edit_form_load);
                    }
                }
            );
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
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_community_event']) }}",form_data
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
