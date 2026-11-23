 <div class="table-card">
    <div class="manage-workshop-table-wrap">
        <table class="table mb-0 manage-workshop-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="col-workshop-title">Workshop Title</th>
                    <th class="col-datetime">Date / Time</th>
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
                        @php
                            $startDateTime = event_session_start($event);
                            $endDateTime = event_session_end($event);
                            $adminTz = local_tz($adminUser ?? auth('admin')->user());
                            $startAdminLocal = $startDateTime ? $startDateTime->copy()->setTimezone($adminTz) : null;
                            $endAdminLocal = $endDateTime ? $endDateTime->copy()->setTimezone($adminTz) : null;
                            $isEnded = event_session_has_ended($event);
                        @endphp
                        <tr>
                            <td><span class="sl-num">{{ $page_sl->sl($key)}}</span></td>
                            <td class="col-workshop-title">
                                <span class="theme-bold">
                                <a href="{{ url('admin/manage-workshop/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">{{ $event->title }}</a>
                                </span>
                                <div class="icon-text">
                                    @php
                                        //$city = $event->venue_city;
                                        //$country = optional($event->venueCountry)->name;
                                        $aud_country = optional($event->audienceCountry)->name;
                                    @endphp
                                    @if($event->audience_country == 1000)
                                        <span class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            Open To All
                                        </span>
                                    @elseif($aud_country)
                                        <span class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            {{ $aud_country }}
                                        </span>
                                    @endif

                                    {{-- @if($city || $country)
                                        <span class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            {{ $city }}{{ $city && $country ? ', ' : '' }}{{ $country }}
                                        </span>
                                    @endif --}}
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
                                    @if($isEnded)
                                        <span class="item">
                                            <i class="fi fi-rr-pending"></i>
                                            Expired
                                        </span>
                                    @else
                                        @php
                                            $duration = $startDateTime->diff($endDateTime);
                                            $hours = $duration->h;
                                            $minutes = $duration->i;
                                        @endphp

                                        @if($hours > 0 || $minutes > 0)
                                            <span class="item">
                                                <i class="fi fi-rr-pending"></i>
                                                @if($hours > 0)
                                                    {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                                                @endif
                                                @if($minutes > 0)
                                                    {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                                                @endif
                                            </span>
                                        @endif
                                    @endif
                                    @if($event->featured_status === 1)
                                        <span class="item">
                                            <i class="fi fi-rr-star text-warning"></i>
                                        </span>
                                    @endif
                                </div>
                                @if($event->host_status == 1)
                                    <span class="gen-badge orange mt-1"> 
                                        Host
                                    </span>
                                    @if($event->created_at)
                                        <span class="light-text mt-1 ms-1">
                                            Submitted {{ \Carbon\Carbon::parse($event->created_at)->format('d M Y, g:i A') }}
                                        </span>
                                    @endif
                                @endif
                            </td>
                            <td class="ws-datetime-cell">
                                <div class="ws-datetime-stack">
                                    <div class="ws-session-date">
                                        <span class="ws-date-text">{{ $startDateTime ? $startDateTime->format('d M Y') : ($startAdminLocal ? $startAdminLocal->format('d M Y') : '') }}</span>
                                        @if($event->time_zone)
                                            <span class="ws-tz-label">{{ format_event_timezone_label($event->time_zone) }}</span>
                                        @endif
                                    </div>

                                    @if($startDateTime || $endDateTime)
                                        <span class="ws-time-host">
                                            {{ $startDateTime ? $startDateTime->format('h:i A') : '' }}
                                            –
                                            {{ $endDateTime ? $endDateTime->format('h:i A') : '' }}
                                        </span>
                                    @endif
                                    <span class="ws-time-admin">
                                        {{ $startAdminLocal ? $startAdminLocal->format('h:i A') : '' }}
                                        –
                                        {{ $endAdminLocal ? $endAdminLocal->format('h:i A') : '' }}
                                    </span>
                                </div>
                                <div class="d-flex flex-column align-items-start gap-1 ws-datetime-badges">
                                    @if($event->is_live)
                                        <span class="gen-badge green">
                                            <span class="pulse-dot"></span> Live
                                        </span>
                                    @endif
                                    @if(in_array($event->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                        <span class="gen-badge dark-blue">
                                            {{ event_session_type_label($event->session_type) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $hostName = null;
                                    $hostType = null;

                                    if ($event->host_type === 'member' && !empty($event->host_member_id)) {
                                        $hostName = trim(($event->hostMember->first_name ?? '') . ' ' . ($event->hostMember->last_name ?? ''));
                                        $hostType = 'Member';
                                    } elseif ($event->host_type === 'company' && !empty($event->host_company_id)) {
                                        $hostName = $event->hostCompany->name ?? '';
                                        $hostType = 'Organisation';
                                    }
                                @endphp

                                @if($hostName)
                                    {{ $hostName }}<br>
                                    <span class="gen-badge mt-1">{{ $hostType }}</span>
                                @endif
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

                                    $totalRegMembers = $event->event_reg_members_count ?? 0;

                                    $percentage = $capacity > 0
                                        ? min(100, ($totalRegMembers / $capacity) * 100)
                                        : 0;

                                    $percentage = round($percentage);

                                    // default class only if meaningful
                                    $barClass = null;

                                    if ($capacity > 0 && $percentage > 0) {
                                        if ($percentage < 40) {
                                            $barClass = 'bar-fill-low';
                                        } elseif ($percentage < 80) {
                                            $barClass = 'bar-fill-mid';
                                        } else {
                                            $barClass = 'bar-fill-high';
                                        }
                                    }
                                @endphp

                                <div class="reg-bar">
                                    @if($totalRegMembers > 0 && $capacity > 0)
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
                                    @elseif($totalRegMembers > 0)
                                        <div class="reg-label">{{ $totalRegMembers }}</div>
                                    @else
                                        <div class="reg-label">-</div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($isEnded)
                                    <span class="gen-badge red">Expired</span>
                                @endif
                                @if(!$isEnded)
                                    @if($event->host_status == 1 && $event->action_type == 'pending')
                                        <span class="gen-badge dark-blue">In Review</span>
                                    @elseif($event->action_type == 'updated')
                                        <span class="gen-badge orange">In Review - Updated</span>
                                    @elseif($event->action_type =='publish')
                                        <span class="gen-badge green">Published</span>
                                    @elseif($event->action_type == 'draft')
                                        <span class="gen-badge orange">Draft</span>
                                    @else
                                        <span class="gen-badge orange">Pending</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('admin/manage-workshop/details/'.$event->id) }}" class="act-btn" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>
                                    <a href="{{ url('/admin/workshop/edit/'.$event->id)}}" class="act-btn" title="Edit">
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
            $('#manage_workshop_list').load($(this).attr('href'));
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
