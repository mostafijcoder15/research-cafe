@if($hostEvents->isNotEmpty())
    @foreach($hostEvents as $event)
        @php
            $level = [
                'event'=>'Event',
                'workshop'=>'Workshop',
                'course'=>'Course',
            ];

            $sessionType = normalize_event_session_type($event->session_type ?? null);
            $sessionTypeMeta = [
                \App\Models\Event::SESSION_TYPE_ESPRESSO => [
                    'label' => 'Espresso Session',
                    'class' => 'espresso',
                ],
                \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT => [
                    'label' => 'Double Shot',
                    'class' => 'double-shot',
                ],
                \App\Models\Event::SESSION_TYPE_CAFE_TALK => [
                    'label' => 'Café Talk',
                    'class' => 'cafe-talk',
                ],
            ];

            if ($sessionType && isset($sessionTypeMeta[$sessionType])) {
                $levelType = $sessionTypeMeta[$sessionType]['label'];
                $levelBadgeClass = $sessionTypeMeta[$sessionType]['class'];
            } else {
                $levelType = $level[$event->create_type] ?? '';
                $levelBadgeClass = $event->create_type;
            }

            
            $formats = [
                        'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                        'in_person' => ['icon' => 'fi fi-rr-users', 'label' => 'In Person'],
                    ];

            $format = $formats[$event->session_format] ?? null;

            $cafeUser = $cafeUser ?? Auth::guard('researchcafe')->user();
            $memberTz = local_tz($cafeUser ?? null);
            $tz = event_timezone($event->time_zone ?? null);
            $now = \Carbon\Carbon::now($tz);
            $startDateTime = event_session_start($event);
            $endDateTime = event_session_end($event);
            $startMemberLocal = $startDateTime ? $startDateTime->copy()->setTimezone($memberTz) : null;
            $endMemberLocal = $endDateTime ? $endDateTime->copy()->setTimezone($memberTz) : null;
            $regDateTime = event_registration_deadline($event);

            $duration = ($startDateTime && $endDateTime) ? $startDateTime->diff($endDateTime) : null;

            $isEnded = $startDateTime && $endDateTime
                ? \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc())
                : false;
            
            $daysLeft = event_registration_days_left($event);
            $registrationClosed = is_event_registration_closed($event);

            $month = $startDateTime ? $startDateTime->format('M') : '';
            $day = $startDateTime ? $startDateTime->format('d') : '';

            $totalReg = $event->event_reg_members_count ?? 0;
            $maxCapacity = (int) ($event->capacity ?? 0);
            
        @endphp
        <div class="item-col">
            <div class="item-card {{ $event->create_type }}-card{{ $sessionType ? ' '.$levelBadgeClass : '' }}">
                <div class="item-card-body">
                    <div class="flex-box">
                        <div class="left">
                            <div class="date-box">
                                <div class="date">{{ $day }}</div>
                                <div class="month">{{ $month }}</div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="item-card-head">
                                <div>
                                    <span class="gen-badge {{ $levelBadgeClass }}">{{ $levelType }}</span>
                                    <span class="gen-badge green">
                                        <i class="fi fi-rr-calendar-xmark"></i>
                                        
                                        @if($registrationClosed)
                                          <span class="text-danger"> Registration Closed </span>
                                        @elseif($daysLeft > 0 && $regDateTime)
                                            Registration closes on {{ $regDateTime->format('d M Y') }}  <span class="mx-1">&bull;</span>   {{ $daysLeft }} Days left
                                        @elseif($daysLeft === 0 && $regDateTime)
                                           Registration closes on {{ $regDateTime->format('d M Y') }}  <span class="mx-1">&bull;</span> Last day
                                        @else
                                          Registration Open
                                        @endif
                                    </span>
                                    <div class="theme-bold hov_clr">
                                        <a href="{{ url('/event/details/'. $event->id) }}" class="title hov_clr">{{ $event->title }}</a>
                                    </div>
                                </div>
                                <div class="item-status-dot upcoming"></div>
                            </div>
                            <div class="icon-text mt-2">
                                <span class="item">
                                    <i class="fi fi-rr-clock"></i>
                                    {{ $startMemberLocal ? $startMemberLocal->format('h:i A') : '' }}
                                        –
                                    {{ $endMemberLocal ? $endMemberLocal->format('h:i A') : '' }}

                                    @php
                                        $hours = $duration->h ?? 0;
                                        $minutes = $duration->i ?? 0;
                                        $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                        $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                    @endphp

                                    @if($hours > 0 || $minutes > 0)
                                        <span class="mx-1">&bull;</span>
                                        {{ $hourLabel . $minuteLabel }}
                                    @endif
                                </span>
                            </div>
                            <div class="icon-text">
                                <span class="item">
                                    <i class="{{ $format['icon'] }}"></i>
                                    {{ $format['label'] }}
                                    @if($event->session_format === 'online' && $event->venue_session_link)
                                        <a href="{{ $event->venue_session_link }}" class="ms-2" target="_blank">
                                            <i class="fi fi-rr-link-alt"></i>
                                            {{ $event->venue_session_link }}
                                        </a> 
                                    @else
                                        @php
                                            $venueAddressParts = array_filter([
                                                $event->venue_name,
                                                $event->venue_address,
                                                $event->venue_city,
                                                $event->venue_post_code,
                                                optional($event->venueCountry)->name,
                                            ]);
                                            $venueFullAddress = implode(', ', $venueAddressParts);
                                        @endphp
                                        @if($venueFullAddress)
                                            <a href="javascript:void(0);" class="ms-2">
                                                <i class="fi fi-rr-marker"></i>
                                                {{ $venueFullAddress }}
                                            </a>
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item-card-footer">
                    <div class="list-right">
                        <div class="item-stats-row">
                            <div class="item-stat"><span class="item-stat-val">{{ $totalReg }}</span><span class="item-stat-lbl">Registered</span></div>
                            <div class="item-stat"><span class="item-stat-val">{{ $maxCapacity }}</span><span class="item-stat-lbl">Capacity</span></div> 
                            <div class="item-stat">
                                @if($daysLeft > 0)
                                    <span class="item-stat-val">{{ $daysLeft }}</span>
                                    <span class="item-stat-lbl">Days Left</span>

                                @elseif($daysLeft === 0)
                                    <span class="item-stat-val">1</span>
                                    <span class="item-stat-lbl">Last Day</span>  
                                @else
                                    <span class="item-stat-val">0</span>
                                    <span class="item-stat-lbl">Closed</span>
                                @endif
                            </div>
                            <div class="item-stat">
                                @php
                                    $isPaidSession = ($event->admission_type ?? '') === 'paid';
                                    $currency = $event->admission_currency ?: '£';
                                    $hostEarnings = (float) ($event->host_earnings ?? 0);
                                @endphp
                                @if($isPaidSession && $hostEarnings > 0)
                                    <span class="item-stat-val">{{ $currency . number_format($hostEarnings, 2) }}</span>
                                @else
                                    <span class="item-stat-val">—</span>
                                @endif
                                <span class="item-stat-lbl">Earnings</span>
                            </div>
                        </div>
                        @php
                            // session_status: 1 = Active; 2 = Completed; 3 = Cancelled
                            $storedStatus = (int) ($event->session_status ?? 1);
                            $isStatusCompleted = $storedStatus === 2;
                            $isStatusCancelled = $storedStatus === 3;
                            $isApprovalAwaiting = in_array($event->action_type, ['pending', 'updated'], true);
                            $isDraft = $event->action_type === 'draft';
                            // Ongoing, Completed, and Cancelled only apply after the session is published.
                            $isPublished = $event->action_type === 'publish';
                            $isUpcoming = $isPublished
                                && !$isStatusCompleted && !$isStatusCancelled
                                && $startDateTime
                                && $now->lt($startDateTime);
                            $isOngoing = $isPublished
                                && !$isStatusCompleted && !$isStatusCancelled
                                && $startDateTime
                                && $endDateTime
                                && $now->gte($startDateTime)
                                && $now->lte($endDateTime);
                            // Same as manage session details: saved Completed, or the session has ended
                            // and was not saved as Cancelled. Only for a published session.
                            $showCompleted = $isPublished && ($isStatusCompleted || ($isEnded && !$isStatusCancelled));
                        @endphp
                        @if($isDraft)
                            <span class="status-badge draft">Draft</span>
                        @elseif($isApprovalAwaiting)
                            <span class="status-badge approval">
                                {{ $event->action_type === 'updated' ? 'Updated — Awaiting Approval' : 'Awaiting Approval' }}
                            </span>
                        @elseif($isPublished && $isStatusCancelled)
                            <span class="status-badge cancelled">Cancelled</span>
                        @elseif($showCompleted)
                            <span class="status-badge completed">Completed</span>
                        @elseif($isUpcoming)
                            <span class="status-badge upcoming">Upcoming</span>
                        @elseif($isOngoing)
                            <span class="status-badge ongoing">Ongoing</span>
                        @endif
                        <div class="card-actions"> 
                            @if($event->create_type === 'workshop')
                                <a href="{{ route('cafe-consultant-workshop-edit', ['id' => $event->id]) }}" class="btn-link">
                                    <button class="btn-rc-light-sm">
                                        Edit
                                    </button>
                                </a>
                            @endif
                            @if($event->create_type === 'course')
                                <a href="{{ route('cafe-consultant-course-edit', ['id' => $event->id]) }}" class="btn-link">
                                    <button class="btn-rc-light-sm">
                                        Edit
                                    </button>
                                </a>
                            @endif  
                            @if($isDraft)
                                <button class="btn-rc-light-sm delete_event" data-id="{{$event->id}}">Delete</button>
                            @endif
                            @if(!$isApprovalAwaiting && !$isDraft)
                                <a href="{{ route('cafe-manage-session-details', ['id' => $event->id]) }}">
                                    <button class="btn-rc-light-sm">
                                        Manage →
                                    </button>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else 
    <div id="noResults" class="no-results">
        <div class="no-results-icon" id="noResultsIcon">🔍</div>
        <p id="noResultsTitle">No sessions found</p>
        <span id="noResultsMsg">Try adjusting your filters or search term.</span>
    </div>
@endif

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
                    $.post("{{ route('ajax-post', ['name'=>'delete_host_course_workshop']) }}",form_data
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