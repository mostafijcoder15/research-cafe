<style>
    .post.event.new{
        overflow: inherit;
    }
    .post.event.new .flex-item {
        align-items: flex-start;
    }
    .post.event.new .flex-item .right {
        line-height: 1.25;
    }
    .post.event.new .flex-item .event-post-meta{
        gap: 4px 6px;
        align-items: start;
    }
    .post.event.new .body-box {
        display: flex;
    }
    .post.event.new .body-box .left {
        width: 47px;
    }
    .post.event.new .body-box .right {
        width: calc(100% - 47px);
    }
    .post.event.new .body-box .banner-box {
        width: 100%;
        height: 150px;
        overflow: hidden;
        border-radius: 0.75rem;
        margin: 1rem 0;
    }
    .post.event.new .body-box .banner-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }
    .post.event.new .body-box .event-body {
        margin: 1.25rem 0 .85rem;
    }
    .post.event.new .body-box .event-body .event-date-box {
        padding: .25rem .5rem;
        line-height: 1;
        border: none;
    }
    .post.event.new .body-box .event-body .event-date-box .event-day {
        font-size: 20px;
    }
    .post.event.new .body-box .event-body .event-date-box .event-month {
        font-size: 9px;
        font-weight: 700;
    }
    .post.event.new .body-box .event-body .event-info {
        align-self: center;
    }
    .post.event.new .body-box .suitable {
        font-size: inherit;
        font-weight: 400;
    }
    .post.event.new .body-box .suitable span {
        font-weight: 300;
    }
    .post.event.new .body-box .suitable i {
        color: var(--primary);
        font-size: 14px;
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .post.event.new .post-actions {
        border-bottom-left-radius: var(--radius);
        border-bottom-right-radius: var(--radius);
    }
    
</style>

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
        <div class="sec-label mb-0">Upcoming Events</div>
        {{-- <div class="light-text mt-0">{{ $allEventsCount }} {{ $allEventsCount === 1 ? 'event' : 'events' }} scheduled for this community</div> --}}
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

<div class="rc-card post event new">
    <div class="flex-item">
        <div class="left">CU</div>
        <div class="right">
            <div class="event-post-meta">
                <span class="bold-line-sm">Cafe User</span>
                created an event.
            </div>
            <span class="item event-post-meta-time">
                22 Sep 2026, 4:06 PM
            </span>
        </div>
        <div class="dropdown action_btn custom_drop">
            <a class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fi fi-rr-menu-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Edit</a></li>
                <li><a class="dropdown-item" href="#">Delete</a></li>
            </ul>
        </div>
    </div>
    <div class="body-box">
        <div class="left">

        </div>
        <div class="right">
            <div class="banner-box">
                <img src="{{ asset('web/images/1200360.png') }}" classs="img-fluid" alt="Banner Image">
            </div>
            <div class="event-body mt-0">
                <div class="event-date-box">
                    <div class="event-weekday">Sat</div>
                    <div class="event-day">03</div>
                    <div class="event-month">Oct</div>
                </div>
                <div class="event-info">
                    <a href="javascript:void" class="theme-bold hov_clr">The standard Lorem Ipsum passage, used since 1966</a>
                    <div class="icon-text mt-0">
                        <span class="gen-badge green">In-Person</span>
                        <span class="item">
                            <i class="fi fi-rr-clock"></i>
                            19:00–20:00 UTC
                        </span>
                        <span class="item">
                            <i class="fi fi-rr-marker"></i>
                            Sydney, Australia
                        </span>
                        <!--  -->
                    </div>
                </div>
            </div>
            <div class="post-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex
                ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat
                nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit
                anim id est laborum.
            </div>
            <div class="suitable mt-3">
                <i class="fi fi-rr-users"></i>
                <span>Suitable for:</span> PhD Applicant, PhD Candidate, Academic Faculty
            </div>
        </div>
    </div>    
    <div class="post-actions event-actions-view">
        <div class="inner">
            <div class="event-attendees">
                <div class="attendee-av">J</div>
                <div class="attendee-av">A</div>
                <div class="attendee-av">K</div>
            </div>
            <span class="event-rsvp-count">
                +7 going
            </span>
            <button type="button" class="btn gen_btn rsvp">
                <i class="fi fi-rr-check"></i> Register
            </button>
        </div>
    </div>
</div>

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
