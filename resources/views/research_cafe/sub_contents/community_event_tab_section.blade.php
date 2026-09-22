@php
    $audienceLabels = [
        1 => 'Student',
        2 => 'PhD Applicant',
        3 => 'PhD Candidate',
        4 => 'Post Doctoral Researcher',
        5 => 'Academic Faculty',
        6 => 'Research Professional',
    ];
    $avatarColors = ['person-av--navy', 'person-av--green', 'person-av--amber', 'person-av--purple'];
@endphp

<div class="tab-header">
    <div>
        <div class="sec-label">Upcoming Events</div>
        <div class="light-text mt-0">{{ $allEventsCount }} {{ $allEventsCount === 1 ? 'event' : 'events' }} scheduled for this community</div>
    </div>
    <!-- <button type="button" class="btn gen_btn" onclick="openEventModal()">
        Create Event
    </button> -->
</div>
@php
    $allEventsCountInt = (int) ($allEventsCount ?? 0);
    $onlineEventsCountInt = (int) ($onlineEventsCount ?? 0);
    $inPersonEventsCountInt = (int) ($inPersonEventsCount ?? 0);
    $showEventsTypeFilter = $allEventsCountInt > 0 || $onlineEventsCountInt > 0 || $inPersonEventsCountInt > 0;
@endphp
<!-- Feed filter -->
@if($showEventsTypeFilter)
<div class="feed-filter mb-4">
    <span class="filter-label">Type:</span>
    @if($allEventsCountInt > 0)
        <button type="button" class="filter-chip act events-tab-filter" data-format="all">All <span class="filter-count-badge">{{ $allEventsCountInt }}</span></button>
    @endif
    @if($onlineEventsCountInt > 0)
        <button type="button" class="filter-chip events-tab-filter" data-format="online">Online <span class="filter-count-badge">{{ $onlineEventsCountInt }}</span></button>
    @endif
    @if($inPersonEventsCountInt > 0)
        <button type="button" class="filter-chip events-tab-filter" data-format="in_person">In-Person <span class="filter-count-badge">{{ $inPersonEventsCountInt }}</span></button>
    @endif
</div>
@endif

@if($communityEvents->isNotEmpty())
    @foreach($communityEvents as $event)
        @php
            $tz = 'UTC';
            $startDateTime = \Carbon\Carbon::parse($event->start_date, $tz);
            $endDateTime = \Carbon\Carbon::parse($event->end_date, $tz);
            $isOnline = $event->session_format === 'online';
            $goingCount = (int) ($event->event_reg_members_count ?? 0);
            $attendees = $event->event_reg_members ?? collect();
            $suitable = $event->audiences
                ->pluck('audience')
                ->map(function ($id) use ($audienceLabels) {
                    return $audienceLabels[(int) $id] ?? null;
                })
                ->filter()
                ->values();
            $summaryText = $event->summary ?: trim(strip_tags($event->description ?? ''));
            $hostName = optional($event->added_by)->name;
            $eventAdmissionType = strtolower(trim((string) ($event->admission_type ?? 'free')));
            $isFreeEvent = $eventAdmissionType !== 'paid';
            $isEventRegistered = in_array((int) $event->id, ($bookedEventIds ?? []), true);
        @endphp
        <div class="rc-card post event {{ $isOnline ? '' : 'in-person' }} community-event-card" data-format="{{ $event->session_format }}" data-event-id="{{ $event->id }}">
            <div class="event-body mt-0">
                <div class="event-date-box">
                    <div class="event-day">{{ $startDateTime->format('d') }}</div>
                    <div class="event-month">{{ $startDateTime->format('M') }}</div>
                    <div class="event-weekday">{{ $startDateTime->format('D') }}</div>
                </div>
                <div class="event-info">
                    <div class="theme-bold">{{ $event->title }}</div>
                    <div class="icon-text mt-0 mb-3">
                        <span class="gen-badge {{ $isOnline ? 'orange' : 'green' }}">{{ $isOnline ? 'Online' : 'In-Person' }}</span>
                        <span class="item">
                            <i class="fi fi-rr-clock"></i>
                            {{ $startDateTime->format('H:i') }}–{{ $endDateTime->format('H:i') }} {{ $tz }}
                        </span>
                        <span class="item">
                            @if($isOnline)
                                <i class="fi fi-rr-computer"></i>
                                Zoom (link on RSVP)
                            @else
                                <i class="fi fi-rr-marker"></i>
                                {{ $event->venue_name ?: 'In Person' }}
                            @endif
                        </span>
                        <!-- @if($hostName)
                            <span class="item">
                                <i class="fi fi-rr-user"></i>
                                {{ $hostName }}
                            </span>
                        @endif -->
                    </div>
                    @if($summaryText)
                        <div class="post-text">{{ $summaryText }}</div>
                    @endif
                    @if($suitable->isNotEmpty())
                        <div class="suitable mt-3">
                            <i class="fi fi-rr-users"></i>
                            <span>Suitable for:</span> {{ $suitable->implode(', ') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="post-actions">
                <div class="inner">
                    @if($goingCount > 0)
                    <div class="event-attendees">
                        @foreach($attendees->take(4) as $i => $reg)
                            @php
                                $m = $reg->member;
                                $ini = $m ? $m->initials : 'NA';
                                $color = $avatarColors[$i % count($avatarColors)];
                            @endphp
                            <div class="attendee-av {{ $color }}">{{ $ini }}</div>
                        @endforeach
                    </div>
                    @endif
                    <span class="event-rsvp-count" data-event-id="{{ $event->id }}" @if($goingCount <= 0) style="display:none" @endif>
                        @if($goingCount > 0)
                            +{{ $goingCount }} going
                        @endif
                    </span>
                    @if($isFreeEvent)
                        <button type="button"
                            class="btn gen_btn rsvp {{ $isEventRegistered ? 'going' : '' }}"
                            data-event-id="{{ $event->id }}"
                            data-admission-type="{{ $eventAdmissionType }}"
                            data-member-id="{{ $registerMemberId ?? '' }}"
                            onclick="registerCommunityEvent(this)"
                            @if($isEventRegistered) disabled @endif
                        >
                            @if($isEventRegistered)
                                <i class="fi fi-rr-check-circle"></i> Registered
                            @else
                                <i class="fi fi-rr-check"></i> Register
                            @endif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="rc-card post event">
        <div class="text-center text-danger py-4">No upcoming events</div>
    </div>
@endif
