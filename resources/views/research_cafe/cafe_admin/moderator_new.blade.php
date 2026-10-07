@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Moderator @endpush
@push('css')
<style>
/* ── Hero Banner ── */
.hero .gen-badge .pulse-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
  flex-shrink: 0;
  animation: pulse 2s infinite;
  margin-right: 5px;
}
.hero .gen-badge.dark-blue {
    background: var(--primary-soft);
    color: var(--primary);
}
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.35; }
}

/* ============================================================
   QUICK ACTION BUTTONS
   ============================================================ */
.qa-btn {
	background: #ffffff;
	border-radius: 12px;
	padding: 14px 16px;
	display: flex;
	align-items: center;
	gap: 12px;
	cursor: pointer;
	border: 1.5px solid transparent;
	transition: all .15s;
	text-decoration: none;
	height: 100%;
}
.qa-btn:hover {
	border-color: #5b5bd6;
	box-shadow: 0 2px 12px rgba(91, 91, 214, 0.10);
}
.qa-btn:hover .qa-icon {
	background: #5b5bd6;
	color: #fff;
}
.qa-icon {
	width: 36px;
	height: 36px;
	border-radius: 9px;
	flex-shrink: 0;
	background: #eaeaf9;
	color: #5b5bd6;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: all .15s;
	font-size: 16px;
}
.qa-icon-green {
	background: #e4f7ee;
	color: #2e9e61;
}
.qa-label {
	font-size: 13px;
	font-weight: 700;
	color: #1e1b3a;
}
.qa-sub {
	font-size: 11px;
	font-weight: 500;
	color: #7a779a;
	margin-top: 1px;
}


/* ============================================================
   SUMMARY CARDS
   ============================================================ */
.summary-card {
	background: #ffffff;
	border-radius: 12px;
	padding: 18px 20px;
	display: flex;
	align-items: flex-start;
	gap: 14px;
}
.summary-icon {
	width: 40px;
	height: 40px;
	border-radius: 10px;
	flex-shrink: 0;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 18px;
}
.summary-icon-indigo {
	background: #eaeaf9;
	color: #5b5bd6;
}
.summary-icon-crimson {
	background: #fdecea;
	color: #c0392b;
}
.summary-icon-green {
	background: #e4f7ee;
	color: #2e9e61;
}
.summary-icon-amber {
	background: #fef4e4;
	color: #c97a10;
}
.summary-count {
	font-size: 22px;
	font-weight: 800;
	color: #1e1b3a;
	line-height: 1;
}
.summary-title {
	font-size: 12px;
	font-weight: 600;
	color: #7a779a;
	margin-top: 4px;
}
.summary-meta {
	font-size: 11px;
	font-weight: 600;
	margin-top: 5px;
	display: flex;
	align-items: center;
	gap: 4px;
}
.summary-meta-up {
	color: #2e9e61;
}
.summary-meta-warn {
	color: #c97a10;
}
.summary-meta-icon {
	font-size: 10px;
}


/* ============================================================
   CAPACITY CARDS
   ============================================================ */
.cap-card {
	background: #ffffff;
	border-radius: 12px;
	padding: 18px 20px;
}
.cap-title {
	font-size: 13px;
	font-weight: 700;
	color: #1e1b3a;
	margin-bottom: 3px;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.cap-sub {
	font-size: 11px;
	font-weight: 500;
	color: #7a779a;
	margin-bottom: 10px;
}
.cap-numbers {
	display: flex;
	justify-content: space-between;
	align-items: baseline;
	margin-bottom: 6px;
}
.cap-count {
	font-size: 16px;
	font-weight: 800;
	color: #1e1b3a;
}
.cap-count-unit {
	font-size: 12px;
	font-weight: 500;
	color: #7a779a;
}
.cap-pct-indigo {
	font-size: 11px;
	font-weight: 700;
	color: #5b5bd6;
}
.cap-pct-crimson {
	font-size: 11px;
	font-weight: 700;
	color: #c0392b;
}
.cap-pct-green {
	font-size: 11px;
	font-weight: 700;
	color: #2e9e61;
}

/* ============================================================
   DATA CARD (table wrapper)
   ============================================================ */
.data-card .card-header.card-header-events .card-header-title {
    color: var(--primary);
}
.data-card .card-header.card-header-workshops .card-header-title {
    color: var(--success);
}
.data-card .card-header.card-header-courses .card-header-title {
    color: var(--accent-c);
}
.data-card .card-header.card-header-events .card-header-title .fi {
    color: var(--primary);
}
.data-card .card-header.card-header-workshops .card-header-title .fi {
    color: var(--success);
}
.data-card .card-header.card-header-courses .card-header-title .fi {
    color: var(--accent-c);
}
.admission-price {
    font-size: 12px;
    font-weight: 700;
    color: #c0392b;
}
/* ============================================================
   PROGRESS BAR
   ============================================================ */
.bar-track {
	height: 5px;
	background: #ece9f5;
	border-radius: 10px;
	overflow: hidden;
}
.bar-fill {
	height: 100%;
	border-radius: 10px;
	background: linear-gradient(90deg, #5b5bd6, #7c7ce8);
	animation: barFill .8s ease-out both;
    transition: width 0.6s ease;
}

.bar-fill-low {
    background: linear-gradient(90deg, #e74c3c, #ff6b6b);
}

.bar-fill-mid {
    background: linear-gradient(90deg, #f39c12, #f1c40f);
}

.bar-fill-high {
    background: linear-gradient(90deg, #2ecc71, #27ae60);
}
@keyframes barFill {
	from {
		width: 0;
	}
}
.reg-bar {
	display: flex;
	flex-direction: column;
	gap: 5px;
	min-width: 100px;
}
.reg-label {
	font-size: 12px;
	font-weight: 700;
	color: #1e1b3a;
}
.reg-pct-muted {
	font-size: 10px;
	font-weight: 600;
	color: #7a779a;
}
.reg-pct-crimson {
	font-size: 10px;
	font-weight: 600;
	color: #c0392b;
}
.reg-pct-green {
	font-size: 10px;
	font-weight: 600;
	color: #2e9e61;
}
.empty-state {
    padding: 10px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    color: #c0392b;
}
.empty-state a {
    color: #5b5bd6;
    font-weight: 700;
    text-decoration: underline !important;
}

.table-card th:first-child{
    width: 5%;
}
.table-card th:nth-child(2){
    width: 25%;
}
.table-card th:nth-child(4){
    width: 20%;
}
.table-card th:nth-child(3),
.table-card th:nth-child(5),
.table-card th:nth-child(6),
.table-card th:nth-child(7),
.table-card th:nth-child(8) {
  width: 10%;
}

/* Workshop list — dual timezone (member vs admin) */
.table-card td.ws-datetime-cell {
    min-width: 220px;
    padding-right: 20px;
}
.ws-datetime-cell .ws-datetime-stack {
    display: flex;
    flex-direction: column;
    gap: 3px;
    line-height: 1.3;
}
.ws-datetime-cell .ws-session-date {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 4px 6px;
}
.ws-datetime-cell .ws-date-text {
    font-weight: 600;
    font-size: 13px;
    color: var(--navy, #1e1b3a);
    white-space: nowrap;
}
.ws-datetime-cell .ws-tz-label {
    font-weight: 600;
    font-size: 11px;
    color: var(--primary, #5b5bd6);
    white-space: nowrap;
}
.ws-datetime-cell .ws-time-host {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--navy, #1e1b3a);
    white-space: nowrap;
}
.ws-datetime-cell .ws-time-admin {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #d97706;
    white-space: nowrap;
}
.ws-datetime-cell .ws-datetime-badges {
    margin-top: 8px;
}
.ws-datetime-cell .gen-badge .pulse-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
    animation: pulse 2s infinite;
    margin-right: 5px;
}

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- ── Hero Banner ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Moderator Control Centre</div>
                                <h1>Manage Your Platform</h1>
                                <p class="hero-sub">Oversee all events, workshops, and courses. Review registrations, approve submissions, and monitor engagement across the platform.</p>
                                <div class="hero-badges">
                                    {{-- <span class="gen-badge green"><span class="pulse-dot"></span>3 Live Events</span> --}}
                                    @if($todayRegistrations > 0)
                                        <span class="gen-badge dark-blue ms-1">{{ $todayRegistrations}} Registrations Today</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalEvents }}</div>
                                        <div class="stat-label">Total Events</div>
                                        <div class="stat-delta"> {{ $thisWeekEventCount ?? 0 }} this week</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{$totalRegistrations}}</div>
                                        <div class="stat-label">Registered</div>
                                        <div class="stat-delta">Total</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalPublish ?? 0 }}</div>
                                        <div class="stat-label">Active</div>
                                        <div class="stat-delta stat-delta-warn">Total</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">{{ $totalDraft ?? 0 }}</div>
                                        <div class="stat-label">In Draft</div>
                                        <div class="stat-delta stat-delta-warn">Awaiting publish</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Quick Actions -->
                {{-- <div class="row mb-4 g-3">
                    <div class="col">
                        <a class="qa-btn" href="#">
                            <div class="qa-icon"><i class="fi fi-rr-calendar d-flex"></i></div>
                            <div>
                                <div class="qa-label">New Event</div>
                                <div class="qa-sub">Create &amp; publish</div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a class="qa-btn" href="#">
                            <div class="qa-icon"><i class="fi fi-rr-book-open-cover d-flex"></i></div>
                            <div>
                                <div class="qa-label">New Workshop</div>
                                <div class="qa-sub">Set up sessions</div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a class="qa-btn" href="#">
                            <div class="qa-icon"><i class="fi fi-rr-graduation-cap d-flex"></i></div>
                            <div>
                                <div class="qa-label">New Course</div>
                                <div class="qa-sub">Add curriculum</div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a class="qa-btn" href="#">
                            <div class="qa-icon qa-icon-green"><i class="fi fi-rr-chart-histogram d-flex"></i></div>
                            <div>
                                <div class="qa-label">View Reports</div>
                                <div class="qa-sub">Analytics &amp; insights</div>
                            </div>
                        </a>
                    </div>
                </div> --}}
                <!-- Summary Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-indigo"><i class="fi fi-rr-calendar d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $activeEventCount}}</div>
                                <div class="summary-title">Active Events</div>
                                <div class="summary-meta summary-meta-up">
                                {{-- <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i> --}}
                                {{ $thisMonthEventCount ?? 0}} this month
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-crimson"><i class="fi fi-rr-book-open-cover d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $activeWorkshopCount}}</div>
                                <div class="summary-title">Workshops Running</div>
                                <div class="summary-meta summary-meta-warn">
                                {{-- <i class="fi fi-rr-exclamation d-flex summary-meta-icon"></i> --}}
                                    {{ $thisMonthWorkshopCount ?? 0 }} this month
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-green"><i class="fi fi-rr-graduation-cap d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $activeCourseCount }}</div>
                                <div class="summary-title">Active Courses</div>
                                <div class="summary-meta summary-meta-up">
                                {{-- <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i> --}}
                                {{ $thisMonthCourseCount ?? 0 }} this month
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-amber"><i class="fi fi-rr-calendar-clock d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $thisWeekUpcomingEventCount ?? 0}}</div>
                                <div class="summary-title">Events This Week</div>
                                <div class="summary-meta summary-meta-up">
                                {{-- <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i> --}}
                                {{ $todayUpcomingEventCount ?? 0  }} upcoming today
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Capacity Overview -->
                @if($latestEvents && $latestEvents->isNotEmpty())
                    <div class="sec-label">
                        Capacity Overview
                    </div>
                    <div class="row mb-4 g-3">
                        @foreach($latestEvents as $event)
                            <div class="col-lg-3 col-md-6">
                                <div class="cap-card">
                                    <div class="cap-title">
                                        <a href="{{ url('admin/manage-event/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">
                                            {{ $event->title }}
                                        </a>
                                    </div>
                                    @php
                                        $formats = [
                                            'online' => ['label' => 'Online'],
                                            'in_person' => ['label' => 'In Person'],
                                        ];

                                        $format = $formats[$event->session_format] ?? null;

                                        $startDate = \Carbon\Carbon::parse($event->start_date, 'UTC');
                                    @endphp

                                    <div class="cap-sub">
                                        {{ $format['label'] }}
                                        · {{ $startDate->format('d M Y') }}
                                    </div>

                                    @php
                                        $capacityOverview = (int) ($event->capacity ?? 0);

                                        $totalRegMembers = $event->event_reg_members_count ?? 0;

                                        $percentage = $capacityOverview > 0
                                            ? min(100, ($totalRegMembers / $capacityOverview) * 100)
                                            : 0;

                                        $percentage = round($percentage);

                                        $barClass = null;

                                        if ($capacityOverview > 0 && $percentage > 0) {
                                            if ($percentage < 40) {
                                                $barClass = 'bar-fill-low';
                                            } elseif ($percentage < 80) {
                                                $barClass = 'bar-fill-mid';
                                            } else {
                                                $barClass = 'bar-fill-high';
                                            }
                                        }
                                    @endphp
                                    @if(!is_null($capacityOverview) && $capacityOverview > 0)
                                        <div class="cap-numbers">
                                            <span class="cap-count"> {{ $totalRegMembers }} <span class="cap-count-unit">/ {{ $capacityOverview }}</span></span>
                                            <span class="cap-pct-indigo">{{ $percentage }}%</span>
                                        </div>
                                        <div class="bar-track">
                                            <div class="bar-fill {{ $barClass }}" style="width:{{ $percentage }}%"></div>
                                        </div>
                                    @else
                                        <div class="cap-numbers">
                                            <span class="cap-count">
                                                0
                                                <span class="cap-count-unit fs-5">/ &infin;</span>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        {{--
                        <div class="col-lg-3 col-md-6">
                            <div class="cap-card">
                                <div class="cap-title">Annual Academic Conference</div>
                                <div class="cap-sub">In Person · 05 Apr 2026</div>
                                <div class="cap-numbers">
                                    <span class="cap-count">14 <span class="cap-count-unit">/ 200</span></span>
                                    <span class="cap-pct-green">7%</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:7%"></div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                @endif

                @php
                    $eventCount = $upcomingEvents->count();
                @endphp
                @if($eventCount > 0)
                    <div class="sec-label">
                        Manage Events
                    </div>
                    <div class="data-card mb-4">
                        <div class="card-header card-header-events">

                            <div class="card-header-title">
                                <i class="fi fi-rr-clock d-flex"></i>
                                All Events
                                @if($eventCount > 0)
                                    <span class="gen-badge">{{ $eventCount }} Total</span>
                                @endif
                            </div>
                            @if($eventCount > 5)
                                <a class="act-link" href="{{ url('admin/manage-event') }}">View all →</a>
                            @endif
                        </div>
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
                                            {{-- <th class="text-center">Actions</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($upcomingEvents as $key=>$event)
                                            <tr>
                                                <td><span class="sl-num">{{ $key+1 }}</span></td>
                                                <td>
                                                    <a href="{{ url('admin/manage-event/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">
                                                        <span class="theme-bold">
                                                            {{ $event->title }}
                                                        </span>
                                                    </a>

                                                    <div class="icon-text">
                                                        @php
                                                            $aud_country = optional($event->audienceCountry)->name;
                                                        @endphp
                                                        @if($event->audience_country == 1000)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                Open to All
                                                            </span>
                                                        @elseif($aud_country)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                {{ $aud_country }}
                                                            </span>
                                                        @endif
                                                        {{-- @php
                                                            $city = $event->venue_city;
                                                            $country = optional($event->venueCountry)->name;
                                                        @endphp

                                                        @if($city || $country)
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

                                                        @php
                                                            $tz = event_timezone($event->time_zone);
                                                            $now = \Carbon\Carbon::now('UTC');
                                                            $startDateTime = \Carbon\Carbon::parse($event->start_date, 'UTC');
                                                            $endDateTime = \Carbon\Carbon::parse($event->end_date, 'UTC');
                                                            $isEnded = $now->greaterThan($endDateTime);
                                                        @endphp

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
                                                <td>
                                                    {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y') : '' }}
                                                    <span class="light-text d-block">
                                                        {{ $event->start_date
                                                            ? \Carbon\Carbon::parse($event->start_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                            : '' }}
                                                        -
                                                        {{ $event->end_date
                                                            ? \Carbon\Carbon::parse($event->end_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                            : '' }}
                                                    </span>
                                                    {{-- @if($event->is_live)
                                                        <span class="gen-badge green mt-1">
                                                            <span class="pulse-dot"></span> Live
                                                        </span>
                                                    @endif  --}}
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
                                                        <div class="reg-label">
                                                            {{ $capacity > 0 ? $totalRegMembers . ' / ' . $capacity : '' }}
                                                        </div>

                                                        @if($capacity > 0 && $percentage > 0)
                                                            <div class="bar-track">
                                                                <div class="bar-fill {{ $barClass }}"
                                                                    style="width: {{ $percentage }}%">
                                                                </div>
                                                            </div>

                                                            <span class="reg-pct-muted">
                                                                {{ $percentage }}% full
                                                            </span>
                                                        @else
                                                            <span class="reg-pct-muted">
                                                                {{ $capacity > 0 ? 'No registrations yet' : '' }}
                                                            </span>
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
                                                        @else
                                                            <span class="gen-badge orange">Pending</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                {{-- <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="javascript:void()" class="act-btn" title="View">
                                                            <i class="fi fi-rr-eye"></i>
                                                        </a>
                                                        <a href="javascript:void()" class="act-btn" title="Edit">
                                                            <i class="fi fi-rr-pencil"></i>
                                                        </a>
                                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
                @php
                    $workshopCount = $upcomingWorkshop->count();
                @endphp
                @if($workshopCount > 0)
                    <div class="sec-label">
                        Manage Workshops
                    </div>
                    <div class="data-card mb-4">
                        <div class="card-header card-header-workshops">
                            <div class="card-header-title">
                                <i class="fi fi-rr-clock d-flex"></i>
                                All Workshops
                                @if($workshopCount > 0)
                                    <span class="gen-badge">{{ $workshopCount }} Total</span>
                                @endif
                            </div>
                            @if($workshopCount > 5)
                                <a class="act-link" href="{{ url('admin/manage-workshop') }}">View all →</a>
                            @endif
                        </div>
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Workshop Title</th>
                                            <th>Date / Time</th>
                                            <th>Host</th>
                                            <th>Admission</th>
                                            <th>Registered</th>
                                            <th class="text-center">Status</th>
                                            {{-- <th class="text-center">Actions</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($upcomingWorkshop as $key=>$event)
                                            <tr>
                                                <td><span class="sl-num">{{ $key+1 }}</span></td>
                                                <td>
                                                    <a href="{{ url('admin/manage-workshop/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">
                                                        <span class="theme-bold">
                                                            {{ $event->title }}
                                                        </span>
                                                    </a>

                                                    <div class="icon-text">
                                                        @php
                                                            $aud_country = optional($event->audienceCountry)->name;
                                                        @endphp
                                                        @if($event->audience_country == 1000)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                Open to All
                                                            </span>
                                                        @elseif($aud_country)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                {{ $aud_country }}
                                                            </span>
                                                        @endif
                                                        {{-- @php
                                                            $city = $event->venue_city;
                                                            $country = optional($event->venueCountry)->name;
                                                        @endphp

                                                        @if($city || $country)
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

                                                        @php 

                                                            $startDateTime = event_session_start($event);
                                                            $endDateTime = event_session_end($event);
                                                            $adminTz = local_tz($adminUser ?? auth('admin')->user());
                                                            $startAdminLocal = $startDateTime ? $startDateTime->copy()->setTimezone($adminTz) : null;
                                                            $endAdminLocal = $endDateTime ? $endDateTime->copy()->setTimezone($adminTz) : null;
                                                            $isEnded = $endDateTime
                                                                && \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc());
                                                        @endphp

                                                        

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
                                                        <div class="reg-label">
                                                            {{ $capacity > 0 ? $totalRegMembers . ' / ' . $capacity : '' }}
                                                        </div>

                                                        @if($capacity > 0 && $percentage > 0)
                                                            <div class="bar-track">
                                                                <div class="bar-fill {{ $barClass }}"
                                                                    style="width: {{ $percentage }}%">
                                                                </div>
                                                            </div>

                                                            <span class="reg-pct-muted">
                                                                {{ $percentage }}% full
                                                            </span>
                                                        @else
                                                            <span class="reg-pct-muted">
                                                                {{ $capacity > 0 ? 'No registrations yet' : '' }}
                                                            </span>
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
                                                        @else
                                                            <span class="gen-badge orange">Pending</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                {{-- <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="javascript:void()" class="act-btn" title="View">
                                                            <i class="fi fi-rr-eye"></i>
                                                        </a>
                                                        <a href="javascript:void()" class="act-btn" title="Edit">
                                                            <i class="fi fi-rr-pencil"></i>
                                                        </a>
                                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                @php
                    $courseCount = $upcomingCourse->count();
                @endphp
                @if($courseCount > 0)
                    <div class="sec-label">
                        Manage Courses
                    </div>
                    <div class="data-card mb-4">
                        <div class="card-header card-header-courses">
                            <div class="card-header-title">
                                <i class="fi fi-rr-clock d-flex"></i>
                                All Courses
                                @if($courseCount > 0)
                                    <span class="gen-badge">{{ $courseCount }} Total</span>
                                @endif
                            </div>
                            @if($courseCount > 5)
                                <a class="act-link" href="{{ url('admin/manage-course') }}">View all →</a>
                            @endif
                        </div>
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Course Title</th>
                                            <th>Date / Time</th>
                                            <th>Host</th>
                                            <th>Admission</th>
                                            <th>Registered</th>
                                            <th class="text-center">Status</th>
                                            {{-- <th class="text-center">Actions</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($upcomingCourse as $key=>$event)
                                            <tr>
                                                <td><span class="sl-num">{{ $key+1 }}</span></td>
                                                <td>
                                                    <a href="{{ url('admin/manage-course/details/'.$event->id) }}" class="bold_text hov_clr d-block me-2">
                                                        <span class="theme-bold">
                                                            {{ $event->title }}
                                                        </span>
                                                    </a>

                                                    <div class="icon-text">
                                                        @php
                                                            $aud_country = optional($event->audienceCountry)->name;
                                                        @endphp
                                                        @if($event->audience_country == 1000)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                Open to All
                                                            </span>
                                                        @elseif($aud_country)
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                {{ $aud_country }}
                                                            </span>
                                                        @endif
                                                        {{-- @php
                                                            $city = $event->venue_city;
                                                            $country = optional($event->venueCountry)->name;
                                                        @endphp

                                                        @if($city || $country)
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

                                                        @php
                                                            $tz = event_timezone($event->time_zone);
                                                            $now = \Carbon\Carbon::now('UTC');
                                                            $startDateTime = \Carbon\Carbon::parse($event->start_date, 'UTC');
                                                            $endDateTime = \Carbon\Carbon::parse($event->end_date, 'UTC');
                                                            $isEnded = $now->greaterThan($endDateTime);
                                                        @endphp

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
                                                <td>
                                                    {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y') : '' }}
                                                    <span class="light-text d-block">
                                                        {{ $event->start_date
                                                            ? \Carbon\Carbon::parse($event->start_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                            : '' }}
                                                        -
                                                        {{ $event->end_date
                                                            ? \Carbon\Carbon::parse($event->end_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                            : '' }}
                                                    </span>
                                                    {{-- @if($event->is_live)
                                                        <span class="gen-badge green mt-1">
                                                            <span class="pulse-dot"></span> Live
                                                        </span>
                                                    @endif  --}}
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
                                                        <div class="reg-label">
                                                            {{ $capacity > 0 ? $totalRegMembers . ' / ' . $capacity : '' }}
                                                        </div>

                                                        @if($capacity > 0 && $percentage > 0)
                                                            <div class="bar-track">
                                                                <div class="bar-fill {{ $barClass }}"
                                                                    style="width: {{ $percentage }}%">
                                                                </div>
                                                            </div>

                                                            <span class="reg-pct-muted">
                                                                {{ $percentage }}% full
                                                            </span>
                                                        @else
                                                            <span class="reg-pct-muted">
                                                                {{ $capacity > 0 ? 'No registrations yet' : '' }}
                                                            </span>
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
                                                        @else
                                                            <span class="gen-badge orange">Pending</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                {{-- <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="javascript:void()" class="act-btn" title="View">
                                                            <i class="fi fi-rr-eye"></i>
                                                        </a>
                                                        <a href="javascript:void()" class="act-btn" title="Edit">
                                                            <i class="fi fi-rr-pencil"></i>
                                                        </a>
                                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
