@extends('research_cafe.layouts.master')
@push('title') My Booking @endpush
@push('css')
<style>
/* ─────────────────────────────────────────
   TYPE LEGEND
───────────────────────────────────────── */
.booking-type {
	display: flex;
	align-items: center;
	gap: .6rem;
	margin-bottom: 1.2rem;
	flex-wrap: wrap;
}
.booking-type .type-label {
	font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.booking-type .type-chip {
	display: flex;
	align-items: center;
	gap: .5rem;
	font-size: 12px;
	font-weight: 600;
	padding: 4px 12px;
	border-radius: .375rem;
}
.booking-type .type-chip.event {
	background: var(--primary-soft);
	color: var(--primary);
	border: 1px solid #c8c8f0;
}
.booking-type .type-chip.workshop {
	background: var(--success-soft);
	color: var(--success);
	border: 1px solid #a8ddd5;
}
.booking-type .type-chip.course {
	background: var(--accent-soft);
	color: var(--accent-c);
	border: 1px solid #f5b89a;
}
.booking-type .type-chip i {
	font-size: 11px;
    top: 1px;
    position: relative;
}

/* ─────────────────────────────────────────
   NEXT-UP ALERT
───────────────────────────────────────── */
.next-alert {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 1.8rem;
	box-shadow: 0 4px 32px rgba(91, 91, 214, 0.12);
}
.next-alert .next-top {
	background: linear-gradient(90deg, #1e1b3a 0%, #2d2a60 50%, #3a3580 100%);
	padding: .55rem 1.5rem;
	display: flex;
	align-items: center;
	justify-content: space-between;
}
.next-alert .next-top span {
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 1.2px;
	color: rgba(255, 255, 255, .85);
	display: flex;
	align-items: center;
	gap: .5rem;
}
.next-alert .next-top span .live-dot {
	width: 7px;
	height: 7px;
	background: var(--success);
	border-radius: 50%;
	display: inline-block;
	animation: pulse 1.4s infinite;
}
.next-alert .next-top .countdown {
	font-size: 11px;
	color: rgba(255, 255, 255, .65);
	display: flex;
	align-items: center;
	gap: .6rem;
	font-weight: 600;
}
.next-alert .next-top .countdown .cd-unit {
	background: rgba(255, 255, 255, .14);
	border-radius: var(--radius-sm);
	padding: 2px 8px;
	font-weight: 700;
	color: #fff;
	font-size: .78rem;
}
@keyframes pulse {

	0%,
	100% {
		opacity: 1
	}

	50% {
		opacity: .35
	}
}
.next-alert .next-body {
	padding: 1.4rem 1.5rem;
	display: flex;
	align-items: center;
	gap: 1.5rem;
}
/* Format icon in NSA */
.next-alert .next-body .fmt-icon {
	width: 56px;
	height: 56px;
	border-radius: var(--radius);
	display: flex;
	align-items: center;
	justify-content: center;
	flex-direction: column;
	gap: 2px;
	flex-shrink: 0;
}
.next-alert .next-body .fmt-icon i {
	font-size: 22px;
}
.next-alert .next-body .fmt-icon small {
	font-size: .55rem;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
}
.next-alert .next-body .fmt-icon.fmt-icon--online {
	background: var(--primary-soft);
}
.next-alert .next-body .fmt-icon.fmt-icon--online i,
.next-alert .next-body .fmt-icon.fmt-icon--online small {
	color: var(--primary);
}
.next-alert .next-body .next-info {
	flex: 1;
}
/* NSA inline course tag */
.gen-badge.event {
    background: var(--primary-soft);
    color: var(--primary);
}
.gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
}
.gen-badge.course {
    background: var(--accent-soft);
    color: var(--accent-c);
}
/* Link reveal box */
.link-reveal {
	display: flex;
	align-items: center;
	gap: .85rem;
	background: var(--success-soft);
	border: 1px solid var(--green-bdr);
	border-radius: var(--radius-sm);
	padding: .65rem 1rem;
}
.link-reveal i {
	font-size: 17px;
	color: var(--success);
	flex-shrink: 0;
}
.link-reveal .lr-label {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
	color: var(--success);
	margin-bottom: 2px;
}
.link-reveal .lr-url {
	font-size: 13px;
	color: var(--primary);
	font-weight: 600;
	text-decoration: none;
}
.link-reveal .lr-url:hover {
	text-decoration: underline;
}
.next-alert .next-body .next-actions {
	display: flex;
	flex-direction: column;
	gap: .6rem;
	flex-shrink: 0;
}
.link-reveal.locked{
    background: var(--surface-alt);
    border: 1px dashed var(--border);
}
.link-reveal.locked .fi-rr-lock {
    color: var(--text-muted);
    top: 2px;
    position: relative;
}
.link-reveal.locked .label {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
}
.link-reveal.locked .label .fi {
    color: var(--text-muted);
    font-size: 13px;
    top: 2px;
    position: relative;
    margin-right: 6px;
}

/* ─────────────────────────────────────────
   CONTROLS ROW
───────────────────────────────────────── */
.controls-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 1rem;
	margin-bottom: 1.4rem;
	flex-wrap: wrap;
}
.controls-row .tabs {
	display: flex;
	gap: .2rem;
	background: var(--surface);
	border: 1px solid var(--border);
	border-radius: var(--radius);
	padding: 4px;
}
.controls-row .tabs .tab {
	padding: .48rem 1.05rem;
	border-radius: var(--radius-sm);
	font-size: 13px;
	font-weight: 600;
	color: var(--text-muted);
	cursor: pointer;
	border: none;
	background: transparent;
	font-family: var(--font);
	transition: all .18s;
	white-space: nowrap;
	display: flex;
	align-items: center;
	gap: .4rem;
}
.controls-row .tabs .tab.active {
	background: #50519e;
	color: #fff;
	box-shadow: 0 2px 8px rgba(91, 91, 214, 0.3);
}
.controls-row .tabs .tab .count {
	font-size: 11px;
	font-weight: 700;
	background: rgba(255, 255, 255, .25);
	border-radius: 20px;
	padding: 1px 6px;
}
.controls-row .tabs .tab:not(.active) .count {
	background: var(--primary-soft);
	color: var(--primary);
}
.controls-row .filter-row {
	display: flex;
	gap: .6rem;
	align-items: center;
}

/* ─────────────────────────────────────────
   BOOKING CARDS
───────────────────────────────────────── */
.booking-list {
	display: flex;
	flex-direction: column;
	gap: 18px;
}

/* Date box */
.big-date {
	text-align: center;
	flex-shrink: 0;
}
.big-date .date-box {
	border-radius: var(--radius-sm);
	padding: .6rem .5rem;
	border: 1px solid;
	min-width: 58px;
}
.big-date .date-box .date {
	font-size: 22px;
	font-weight: 800;
	line-height: 1;
}
.big-date .date-box .month {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
}
.big-date .date-box .year {
	font-size: 10px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 600;
}
/* Date box colour variants */
.big-date .date-box.date-box-event {
    background: var(--primary-soft);
    border-color: #c8c8f0;
}
.big-date .date-box.date-box-event .date,
.big-date .date-box.date-box-event .month {
    color: var(--primary);
}
.big-date .date-box.date-box-workshop {
    background: var(--success-soft);
    border-color: #a8ddd5;
}
.big-date .date-box.date-box-workshop .date,
.big-date .date-box.date-box-workshop .month {
    color: var(--success);
}
.big-date .date-box.date-box-course {
	background: var(--accent-soft);
	border-color: #f5b89a;
}
.big-date .date-box.date-box-course .date,
.big-date .date-box.date-box-course .month {
	color: var(--accent-c);
}
.big-date .date-box.date-box-past {
	background: var(--surface-alt);
	border-color: var(--border);
}
.big-date .date-box.date-box-past .date,
.big-date .date-box.date-box-past .month {
	color: var(--text-muted);
}
.big-date .time {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: .4rem;
	font-weight: 600;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: .2rem;
}
.big-date .time i {
	font-size: 10px;
}

/* Tags */
.bk-top-row {
	display: flex;
	align-items: center;
	gap: .5rem;
	margin-bottom: .5rem;
	flex-wrap: wrap;
}

/* Type summary */
.type-summary .ts-item {
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	padding: .6rem .1rem;
	text-align: center;
	border: 1px solid var(--border);
}
.type-summary .ts-item .ts-n {
	font-size: 16px;
	font-weight: 800;
	line-height: 1;
}
.type-summary .ts-item .ts-l {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
	margin-top: 3px;
}
.type-summary .ts-item.ts-item-event .ts-n,
.type-summary .ts-item.ts-item-event .ts-l {
    color: var(--primary);
}
.type-summary .ts-item.ts-item-workshop .ts-n,
.type-summary .ts-item.ts-item-workshop .ts-l {
    color: var(--success);
}
.type-summary .ts-item.ts-item-course .ts-n,
.type-summary .ts-item.ts-item-course .ts-l {
	color: var(--accent-c);
}

/* Mini calendar */
.sec-label .act-link{
	right: 24px;
    position: absolute;
}
.mini-cal .cal-nav {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: .8rem;
}
.mini-cal .cal-nav h4 {
	font-size: 13px !important;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: 0;
}
.mini-cal .cal-nav button {
	background: none;
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	width: 26px;
	height: 26px;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--text-muted);
	transition: all .15s;
}
.mini-cal .cal-nav button:hover {
	border-color: var(--primary);
	color: var(--primary);
}
.mini-cal .cal-nav button i {
	font-size: 11px;
}
.mini-cal .cal-grid {
	display: grid;
	grid-template-columns: repeat(7, 1fr);
	gap: 2px;
}
.mini-cal .cal-grid .cal-dn {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	color: var(--text-muted);
	text-align: center;
	padding: 2px 0;
	letter-spacing: .8px;
}
.mini-cal .cal-grid .cal-d {
	font-size: 13px;
	color: var(--text-muted);
	text-align: center;
	padding: 5px 2px;
	border-radius: 6px;
	cursor: pointer;
	transition: background .15s;
	position: relative;
	font-weight: 500;
}
.mini-cal .cal-grid .cal-d:hover {
	background: var(--primary-soft);
	color: var(--primary);
}
.mini-cal .cal-grid .cal-d.today {
	background: var(--primary);
	color: #fff;
	font-weight: 800;
}
.mini-cal .cal-grid .cal-d.has-bk {
	color: var(--navy);
	font-weight: 700;
}
.mini-cal .cal-grid .cal-d.has-bk::after {
	content: '';
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translateX(-50%);
	width: 4px;
	height: 4px;
	border-radius: 50%;
	background: var(--accent);
}
.mini-cal .cal-grid .cal-d.other {
	color: var(--text-muted);
	opacity: .5;
}

/* Booking references list */
.ref-items .ref-item {
	display: flex;
	align-items: center;
	gap: .8rem;
	padding: .55rem 0;
	border-radius: var(--radius-sm);
	transition: background .15s;
}
/* .ref-items .ref-item:hover {
	background: var(--surface-alt);
} */
.ref-items .ref-item-past {
	opacity: .6;
}
.ref-items .ref-item .ref-info .bold-line-sm {
    line-height: 1.35;
}
.ref-items .ref-item .ref-info p {
    line-height: 1.25;
    margin-bottom: 0;
}
.ref-items .ref-item .ref-info .light-text .fi {
    top: 2px;
    position: relative;
}

/* Payment summary */
.pay-summary .pay-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: .42rem 0;
	border-bottom: 1px solid var(--border);
}
.pay-summary .pay-row:last-of-type {
	border-bottom: none;
}
.pay-summary .pay-row .pr-left {
	display: flex;
	align-items: center;
	gap: .5rem;
}
.pay-summary .pay-total {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: .55rem .8rem;
	background: var(--accent-soft);
	border: 1px solid rgba(192, 57, 43, 0.15);
	border-radius: var(--radius-sm);
	margin-top: .6rem;
}
.pay-total span {
	font-size: 13px;
	font-weight: 700;
	color: var(--accent);
}


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
				<!-- ── Hero Banner ── -->
                @if(session('success'))
                    <div class="alert alert-success" id="success-alert" >
                        {{ session('success') }}
                    </div>
                @endif
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Courses · Workshops · Events</div>
                                <h1>My <em>Bookings</em></h1>
                                <p class="hero-sub">All your confirmed and paid bookings in one place. Your session link or venue address will appear directly in your booking confirmation 2 hours before each booking begins.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $upcomingBooking ?? 0}}</div>
                                        <div class="stat-label">Upcoming</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0</div>
                                        <div class="stat-label">Attended</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalBookings ?? 0}}</div>
                                        <div class="stat-label">Total<br>Bookings</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">{{ $formattedPaid ?? 0}}</div>
                                        <div class="stat-label">Total Paid</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Type legend -->
                <div class="booking-type">
                    <span class="type-label">Booking types:</span>
                    <span class="type-chip event"><i class="fi fi-rr-calendar"></i>Event</span>
                    <span class="type-chip workshop"><i class="fi fi-rr-tools"></i>Workshop</span>
                    <span class="type-chip course"><i class="fi fi-rr-book-alt"></i>Course</span>
                </div>
                <!-- NEXT-UP ALERT -->
                @php
                    $eventStartDate = null;
                @endphp
                @if($nextBooking)
                    @php
                        $tz = 'UTC';
                        $now = \Carbon\Carbon::now($tz);  
                        $startDateTime = \Carbon\Carbon::parse($nextBooking->start_date, $tz);
                        $eventStartDate =  $startDateTime;
                        $endDateTime = \Carbon\Carbon::parse($nextBooking->end_date, $tz);  
                        $isEnded = $now->greaterThan($endDateTime);

                        $isOnline = $nextBooking->session_format == 'online';
                        $isInPerson = $nextBooking->session_format == 'in_person'; 

                        $showMeetingLink = false; 
                        // show link before 2 hours
                        //$showMeetingLink = $now;

                        $showMeetingLink = $now->between(
                            $startDateTime->copy()->subHours(2),
                            $endDateTime
                        );
                       
                    @endphp
                    
                    <div class="next-alert">
                        <div class="next-top">
                            <span><span class="live-dot"></span> Your next booking starts soon — access details are now live</span>
                            <div class="countdown">Starts in: <span class="cd-unit" id="cdD">00</span>d <span class="cd-unit" id="cdH">00</span>h <span class="cd-unit" id="cdM">00</span>m <span class="cd-unit" id="cdS">00</span>s</div>
                        </div>
                        <div class="next-body">
                            <div class="fmt-icon fmt-icon--online"> 
                                @if($isOnline)
                                    <i class="fi fi-rr-computer"></i>
                                @elseif($isInPerson)
                                    <i class="fi fi-rr-marker"></i>
                                @endif
                                <small>{{ $isOnline ? 'Online' : 'In Person' }}</small>
                            </div>
                            <div class="next-info">
                                <div class="bold-line">{{ $nextBooking->title }} 
                                    <span class="gen-badge course ms-2">
                                        @php
                                            $create_type = [
                                              'event' => 'EVENT',
                                              'workshop' => 'WORKSHOP',
                                              'course' => 'COURSE',
                                            ];
                                        @endphp
                                         {{ $create_type[$nextBooking->create_type] ?? '' }}
                                    </span>
                                </div>
                                <div class="icon-text mb-2">
                                    
                                    <div class="item"><i class="fi fi-rr-calendar"></i>
                                        <strong>{{ $startDateTime->format('l') }}, {{ $startDateTime->format('d M Y') }}</strong>
                                    </div>
                                    <div class="item"><i class="fi fi-rr-clock"></i><strong>{{ $startDateTime->format('g:i A') }} – {{ $endDateTime->format('g:i A') }}</strong></div>
                                    @php
                                        $hostName = null;
                                        $hostType = null;

                                        if ($nextBooking->host_type === 'member' && !empty($nextBooking->host_member_id)) {
                                            $hostName = trim(($nextBooking->hostMember->first_name ?? '') . ' ' . ($nextBooking->hostMember->last_name ?? ''));
                                            $hostType = 'Member';
                                        } elseif ($nextBooking->host_type === 'company' && !empty($nextBooking->host_company_id)) {
                                            $hostName = $nextBooking->hostCompany->name ?? '';
                                            $hostType = 'Organisation';
                                        }
                                    @endphp
                                    @if($hostName)
                                    <div class="item"><i class="fi fi-rr-user"></i>{{ $hostName }}</div>
                                    @endif
                                    <div class="item"><i class="fi fi-rr-book-alt"></i>Ref: <strong>RC-2026-0301-A</strong></div>
                                </div>
                                @if($isOnline)
                                    @if($showMeetingLink && $nextBooking->venue_session_link)
                                        <div class="link-reveal">
                                            <i class="fi fi-rr-video-camera"></i>
                                            <div>
                                            <div class="lr-label">Meeting Link — Now Active</div>
                                            <a class="lr-url" href="{{ $nextBooking->venue_session_link }}"  target="_blank">{{ $nextBooking->venue_session_link }}</a>
                                            </div>
                                            <button type="button" class="btn-rc-light-sm" onclick="copyMeetingLink(this)" data-link="{{ $nextBooking->venue_session_link }}">Copy Link</button>
                                        </div>
                                    @else
                                        <div class="link-reveal locked"> 
                                            <div class="label"><i class="fi fi-rr-link-alt"></i> Meeting link will appear here 2 hours before the event</div>
                                        </div>
                                    @endif
                                @else
                                   <div class="link-reveal">
                                        <i class="fi fi-rr-marker"></i> 
                                        <div class="lr-label">
                                            {{ $nextBooking->venue_name ?? '' }}
                                            @if($nextBooking->venue_address) 
                                                ,{{ $nextBooking->venue_address ?? '' }}
                                            @endif
                                            @if($nextBooking->venue_city) 
                                                ,{{ $nextBooking->venue_city ?? '' }}
                                             @endif 
                                        </div> 
                                    </div>
                                @endif
                            </div>
                            <div class="next-actions">
                                {{-- <button class="btn-rc btn-rc-primary"><i class="fi fi-rr-video-camera"></i>Join Now</button> --}}
                                <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation','id'=>$nextBooking->event_id])}}" data-eye_brow="Booking Confirmation" data-title="{{ $create_type[$nextBooking->create_type] ?? '' }} - RESERVE A SEAT">Confirmation</button> 
                            </div>
                        </div>
                    </div>
                @endif
                <!-- MAIN LAYOUT -->
                <div class="row g-4 align-items-start">
                    <!-- Main column -->
                    <div class="col-12 col-lg-8 col-xl-9">
                        <!-- Controls -->
                        <div class="controls-row">
                            <div class="tabs">
                                <button class="tab active">All Bookings <span class="cnt">{{ $totalBookings ?? 0}}</span></button>
                                <button class="tab">Upcoming <span class="cnt">{{ $upcomingBooking ?? 0}}</span></button>
                                <button class="tab">Past <span class="cnt">{{ $pastBooking ?? 0}}</span></button>
                            </div>
                            <div class="filter-row toolbar">
                                <select class="filter-select">
									<option>All Types</option>
									<option>Course</option>
									<option>Workshop</option>
									<option>Event</option>
                                </select>
                                <select class="filter-select">
									<option>All Formats</option>
									<option>Online</option>
									<option>In-Person</option>
                                </select>
                                <div class="search-wrap">
									<i class="fi fi-rr-search"></i>
									<input class="search-input" type="text" placeholder="Search bookings…">
                                </div>
                            </div>
                        </div>
                        <!-- BOOKING CARDS -->
                        <div class="booking-list">
                            <!-- 1 | COURSE · Online · Link LIVE -->
                            <div class="rc-card">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-course">
                                            <div class="date">01</div>
                                            <div class="month">Mar</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>14:00–17:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge course">Course</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0301-A</span>
                                        </div>
                                        <div class="bold-line-sm">Advanced Qualitative Research: Grounded Theory &amp; Narrative Analysis</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Prof. Amara Nwosu</strong> &nbsp;·&nbsp; Dept. of Social Science Research</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-clock"></i>3 hours</div>
                                            <div class="item"><i class="fi fi-rr-computer"></i>Online</div>
                                            <div class="item"><i class="fi fi-rr-book-alt"></i>Expert level</div>
                                        </div>
                                        <div class="link-reveal">
                                            <i class="fi fi-rr-video-camera"></i>
                                            <div>
                                            <div class="lr-label">Meeting Link — Now Active</div>
                                            <a class="lr-url" href="#">https://meet.google.com/rc-qual-2026</a>
                                            </div>
                                            <button class="btn-rc-light-sm">Copy Link</button>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£85.00 Paid</div>
                                            <div class="light-text mt-0">Admission fee</div>
                                        </div>
                                        {{-- <button class="btn-rc btn-rc-primary d-block mb-2"><i class="fi fi-rr-video-camera me-2"></i>Join Now</button> --}}
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                            <!-- 2 | WORKSHOP · In-Person · Venue Locked -->
                            <div class="rc-card">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-workshop">
                                            <div class="date">08</div>
                                            <div class="month">Mar</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>10:00–13:30</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge workshop">Workshop</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0308-B</span>
                                        </div>
                                        <div class="bold-line-sm">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Dr. Leon Marchetti</strong> &nbsp;·&nbsp; Centre for Academic Communication</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                                            <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
                                            <div class="item"><i class="fi fi-rr-tools"></i>Hands-on</div>
                                        </div>
                                        <div class="link-reveal locked">
                                            <i class="fi fi-rr-lock"></i>
                                            <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£65.00 Paid</div>
                                            <div class="light-text mt-0">Admission fee</div>
                                        </div>
                                        <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                            <!-- 3 | EVENT · Online · Link Locked -->
                            <div class="rc-card">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-event">
                                            <div class="date">14</div>
                                            <div class="month">Mar</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>18:00–20:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge event">Event</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0314-C</span>
                                        </div>
                                        <div class="bold-line-sm">Keynote Lecture Series: The Future of AI in Research — Ethics, Applications &amp; Governance</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Presented by: <strong>Prof. Sarah O'Brien</strong> &nbsp;·&nbsp; Research Café Annual Keynote Series</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-clock"></i>2 hours</div>
                                            <div class="item"><i class="fi fi-rr-computer"></i>Online</div>
                                            <div class="item"><i class="fi fi-rr-star"></i>Keynote &amp; Q&amp;A</div>
                                        </div>
                                        <div class="link-reveal locked">
                                            <i class="fi fi-rr-lock"></i>
                                            <div class="label"><i class="fi fi-rr-link-alt"></i> Meeting link will appear here 2 hours before the event</div>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£25.00 Paid</div>
                                            <div class="light-text mt-0">Event ticket</div>
                                        </div>
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-course">
                                            <div class="date">01</div>
                                            <div class="month">Mar</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>14:00–17:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge course">Course</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0301-A</span>
                                        </div>
                                        <div class="bold-line-sm">Advanced Qualitative Research: Grounded Theory &amp; Narrative Analysis</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Prof. Amara Nwosu</strong> &nbsp;·&nbsp; Dept. of Social Science Research</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-clock"></i>3 hours</div>
                                            <div class="item"><i class="fi fi-rr-computer"></i>Online</div>
                                            <div class="item"><i class="fi fi-rr-book-alt"></i>Expert level</div>
                                        </div>
                                        <div class="link-reveal locked">
                                            <i class="fi fi-rr-lock"></i>
                                            <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£85.00 Paid</div>
                                            <div class="light-text mt-0">Admission fee</div>
                                        </div>
                                        <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                            <!-- 2 | WORKSHOP · In-Person · Venue Locked -->
                            <div class="rc-card">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-workshop">
                                            <div class="date">08</div>
                                            <div class="month">Mar</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>10:00–13:30</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge workshop">Workshop</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0308-B</span>
                                        </div>
                                        <div class="bold-line-sm">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Dr. Leon Marchetti</strong> &nbsp;·&nbsp; Centre for Academic Communication</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                                            <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
                                            <div class="item"><i class="fi fi-rr-tools"></i>Hands-on</div>
                                        </div>
                                        <div class="link-reveal locked">
                                            <i class="fi fi-rr-lock"></i>
                                            <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£65.00 Paid</div>
                                            <div class="light-text mt-0">Admission fee</div>
                                        </div>
                                        <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                            <!-- 4 | EVENT · In-Person · Past / Attended -->
                            <div class="rc-card past">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto big-date">
                                        <div class="date-box date-box-past">
                                            <div class="date">20</div>
                                            <div class="month">Feb</div>
                                            <div class="year">2026</div>
                                        </div>
                                        <div class="time"><i class="fi fi-rr-clock"></i>10:00–16:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge event">Event</span>
                                            <span class="gen-badge">✓ Attended</span>
                                            <span class="gen-bdg-bold">RC-2026-0220-G</span>
                                        </div>
                                        <div class="bold-line-sm">Research Ethics in the Digital Age: Annual Colloquium</div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-user"></i>Hosted by: <strong>Research Café</strong> &nbsp;·&nbsp; Imperial College London, Great Hall</div>
                                        </div>
                                        <div class="icon-text mb-2">
                                            <div class="item"><i class="fi fi-rr-marker"></i>Imperial College London, Great Hall</div>
                                            <div class="item"><i class="fi fi-rr-clock"></i>6 hours</div>
                                            <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-end mb-3">
                                            <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£35.00 Paid</div>
                                        </div>
                                        <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                                        <button class="btn-rc-light d-block mb-2" onclick="openPass(1)"><i class="fi fi-rr-diploma me-2"></i>Certificate</button>
                                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /booking-list -->
                    </div>
                    <!-- /main col -->
                    <!-- Sidebar -->
                    <div class="col-12 col-lg-4 col-xl-3">
                        <!-- Type summary -->
                        <div class="rc-card mb-4">
                            <div class="sec-label">
                                Bookings by Type
                            </div>
                            <div class="type-summary">
                                <div class="row g-1">
                                    <div class="col-4">
                                        <div class="ts-item ts-item-course">
                                            <div class="ts-n">{{ $totalCourseBooking }}</div>
                                            <div class="ts-l">Courses</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="ts-item ts-item-workshop">
                                            <div class="ts-n">{{ $totalWorkshopBooking }}</div>
                                            <div class="ts-l">Workshops</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="ts-item ts-item-event">
                                            <div class="ts-n"> {{ $totalEventBooking }}</div>
                                            <div class="ts-l">Events</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Mini Calendar -->
                        <div class="rc-card mb-4">
                            <div class="sec-label">
                                Booking Calendar
                                {{-- <a href="#" class="act-link">Full view →</a> --}}
                            </div>
                            <div class="mini-cal">
                                <div class="cal-nav">
                                    <button><i class="fi fi-rr-angle-small-left"></i></button>
                                    <h4>March 2026</h4>
                                    <button><i class="fi fi-rr-angle-small-right"></i></button>
                                </div>
                                 
                                <div class="cal-grid">
                                    <div class="cal-dn">M</div>
                                    <div class="cal-dn">T</div>
                                    <div class="cal-dn">W</div>
                                    <div class="cal-dn">T</div>
                                    <div class="cal-dn">F</div>
                                    <div class="cal-dn">S</div>
                                    <div class="cal-dn">S</div>
                                    <div class="cal-d other">23</div>
                                    <div class="cal-d other">24</div>
                                    <div class="cal-d other">25</div>
                                    <div class="cal-d other">26</div>
                                    <div class="cal-d other">27</div>
                                    <div class="cal-d other">28</div>
                                    <div class="cal-d has-bk today">1</div>
                                    <div class="cal-d">2</div>
                                    <div class="cal-d">3</div>
                                    <div class="cal-d">4</div>
                                    <div class="cal-d">5</div>
                                    <div class="cal-d">6</div>
                                    <div class="cal-d">7</div>
                                    <div class="cal-d has-bk">8</div>
                                    <div class="cal-d">9</div>
                                    <div class="cal-d">10</div>
                                    <div class="cal-d">11</div>
                                    <div class="cal-d">12</div>
                                    <div class="cal-d">13</div>
                                    <div class="cal-d has-bk">14</div>
                                    <div class="cal-d">15</div>
                                    <div class="cal-d">16</div>
                                    <div class="cal-d">17</div>
                                    <div class="cal-d">18</div>
                                    <div class="cal-d">19</div>
                                    <div class="cal-d">20</div>
                                    <div class="cal-d">21</div>
                                    <div class="cal-d has-bk">22</div>
                                    <div class="cal-d">23</div>
                                    <div class="cal-d">24</div>
                                    <div class="cal-d">25</div>
                                    <div class="cal-d">26</div>
                                    <div class="cal-d">27</div>
                                    <div class="cal-d">28</div>
                                    <div class="cal-d has-bk">29</div>
                                    <div class="cal-d">30</div>
                                    <div class="cal-d">31</div>
                                </div>
                            </div>
                        </div>
                        <!-- Booking References -->
                        {{-- <div class="rc-card mb-4">
                            <div class="sec-label">
                                Booking References
                                <a href="#" class="act-link">All →</a>
                            </div>
                            <div class="ref-items">
                                <div class="ref-item">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">Qualitative Research — Mar 1</div>
                                        <p class="light-text">
                                            <span class="gen-badge course">Course</span> · 
                                            <i class="fi fi-rr-computer"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                                <div class="ref-item">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">Writing Clinic — Mar 8</div>
                                        <p class="light-text">
                                            <span class="gen-badge workshop">Workshop</span> · 
                                            <i class="fi fi-rr-marker"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                                <div class="ref-item">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">AI Keynote — Mar 14</div>
                                        <p class="light-text">
                                            <span class="gen-badge event">Event</span> · 
                                            <i class="fi fi-rr-computer"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                                <div class="ref-item">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">Systematic Review — Mar 22</div>
                                        <p class="light-text">
                                            <span class="gen-badge course">Course</span> · 
                                            <i class="fi fi-rr-marker"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                                <div class="ref-item">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">Data Viz Bootcamp — Mar 29</div>
                                        <p class="light-text">
                                            <span class="gen-badge workshop">Workshop</span> · 
                                            <i class="fi fi-rr-computer"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                                <div class="ref-item ref-item-past">
                                    <div class="ref-info">
                                        <div class="bold-line-sm">Ethics Colloquium — Feb 20</div>
                                        <p class="light-text">
                                            <span class="gen-badge event">Event</span> · 
                                            <i class="fi fi-rr-marker"></i> · 
                                            RC-2026-0314-C
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <!-- Payment Summary -->
                        {{-- <div class="rc-card">
                            <div class="sec-label">
                                Payment Summary
                                <a href="#" class="act-link">Receipts →</a>
                            </div>
                            <div class="pay-summary">
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge course">Course</span><span class="light-text">Qualitative Research</span></div>
                                    <span class="amount-gen-bold">£85.00</span>
                                </div>
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge workshop">Workshop</span><span class="light-text">Writing Clinic</span></div>
                                    <span class="amount-gen-bold">£65.00</span>
                                </div>
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge event">Event</span><span class="light-text">AI Keynote</span></div>
                                    <span class="amount-gen-bold">£25.00</span>
                                </div>
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge course">Course</span><span class="light-text">Systematic Review</span></div>
                                    <span class="amount-gen-bold">£120.00</span>
                                </div>
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge workshop">Workshop</span><span class="light-text">Data Viz Bootcamp</span></div>
                                    <span class="amount-gen-bold">£55.00</span>
                                </div>
                                <div class="pay-row">
                                    <div class="pr-left"><span class="gen-badge event">Event</span><span class="light-text">Ethics Colloquium</span></div>
                                    <span class="amount-gen-bold">£35.00</span>
                                </div>
                                <div class="pay-total"><span>Total Paid</span><span>£385.00</span></div>
                            </div>
                        </div> --}}
                    </div>
                    <!-- /sidebar -->
                </div>
                <!-- /main row -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    setTimeout(function() {
        let alertBox = document.getElementById('success-alert');
        if (alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = 0;

            setTimeout(() => {
                alertBox.remove();
            }, 500);
        }
    }, 5000);
// Countdown

 //Copy Link
function copyMeetingLink(button) {

    let link = button.getAttribute('data-link');

    // Fallback copy method
    let tempInput = document.createElement('input');
    tempInput.value = link;

    document.body.appendChild(tempInput);

    tempInput.select();
    tempInput.setSelectionRange(0, 99999);

    document.execCommand('copy');

    document.body.removeChild(tempInput);

    // Button text change
    let oldText = button.innerText;

    button.innerText = 'Copied!';

    pop_up_msg('Copied!');

    setTimeout(() => {
        button.innerText = oldText;
    }, 2000);
}

const eventStartStr = "{{ \Carbon\Carbon::parse($eventStartDate, 'UTC')->toIso8601String() }}";

const startTime = eventStartStr ? new Date(eventStartStr).getTime() : null; 

function updateCountdown() {

    if (!startTime) return;

    const now = new Date().getTime();
    
    let distance = startTime - now;
    

    // When countdown finished
    if (distance <= 0) {

        document.getElementById("cdD").innerText = '00';
        document.getElementById("cdH").innerText = '00';
        document.getElementById("cdM").innerText = '00';
        document.getElementById("cdS").innerText = '00';

        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const mins = Math.floor((distance / (1000 * 60)) % 60);
    const secs = Math.floor((distance / 1000) % 60);

    document.getElementById("cdD").innerText = String(days).padStart(2, '0');
    document.getElementById("cdH").innerText = String(hours).padStart(2, '0');
    document.getElementById("cdM").innerText = String(mins).padStart(2, '0');
    document.getElementById("cdS").innerText = String(secs).padStart(2, '0');
}

updateCountdown();
setInterval(updateCountdown, 1000);

 
// function tick() {
//   let h = parseInt(document.getElementById('cdH').textContent);
//   let m = parseInt(document.getElementById('cdM').textContent);
//   let s = parseInt(document.getElementById('cdS').textContent);
//   s--; if (s < 0) { s = 59; m--; }
//   if (m < 0) { m = 59; h--; }
//   if (h < 0) { h = 0; m = 0; s = 0; }
//   document.getElementById('cdH').textContent = String(h).padStart(2,'0');
//   document.getElementById('cdM').textContent = String(m).padStart(2,'0');
//   document.getElementById('cdS').textContent = String(s).padStart(2,'0');
// }
// setInterval(tick, 1000);

// Tabs
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
  });
});

// Confirmation modal data
const bookings = [
  { ref: 'RC-2026-0301-A', title: 'Advanced Qualitative Research: Grounded Theory & Narrative Analysis', date: 'Sunday, 1 March 2026', time: '14:00 – 17:00 GMT', format: 'Online', amount: '£85.00', host: 'Prof. Amara Nwosu · Dept. of Social Science Research', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0308-B', title: 'Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals', date: 'Sunday, 8 March 2026', time: '10:00 – 13:30 GMT', format: 'In-Person', amount: '£65.00', host: 'Dr. Leon Marchetti · Centre for Academic Communication', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0314-C', title: 'Keynote Lecture Series: The Future of AI in Research — Ethics, Applications & Governance', date: 'Saturday, 14 March 2026', time: '18:00 – 20:00 GMT', format: 'Online', amount: '£25.00', host: "Prof. Sarah O'Brien · Research Café Annual Keynote Series", status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0322-D', title: "Systematic Review & Meta-Analysis: A Practitioner's Workshop", date: 'Sunday, 22 March 2026', time: '09:30 – 13:00 GMT', format: 'In-Person', amount: '£120.00', host: 'Dr. Rania Hassan · Evidence Synthesis Research Unit', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0329-E', title: 'Data Visualisation Bootcamp: From Raw Data to Compelling Research Narratives', date: 'Sunday, 29 March 2026', time: '15:00 – 18:00 GMT', format: 'Online', amount: '£55.00', host: 'Prof. James Thornton · Biomedical Data Science Institute', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0220-G', title: 'Research Ethics in the Digital Age: Annual Colloquium', date: 'Friday, 20 February 2026', time: '10:00 – 16:00 GMT', format: 'In-Person', amount: '£35.00', host: 'Research Café · Imperial College London, Great Hall', status: '✓ Attended', statusSub: 'This booking has been completed. Thank you for attending.' }
];

let currentRef = '';

function openModal(index) {
  const b = bookings[index];
  currentRef = b.ref;
  document.getElementById('confModalTitle').textContent = b.title;
  document.getElementById('confRef').textContent = b.ref;
  document.getElementById('confSession').textContent = b.title;
  document.getElementById('confDate').textContent = b.date;
  document.getElementById('confTime').textContent = b.time;
  document.getElementById('confFormat').textContent = b.format;
  document.getElementById('confAmount').textContent = b.amount;
  document.getElementById('confHost').textContent = b.host;
  document.getElementById('confStatus').innerHTML = b.status;
  document.getElementById('confStatusSub').textContent = b.statusSub;

  const bar = document.querySelector('.conf-status-bar');
  if (b.status.includes('Attended')) {
    bar.style.background = 'var(--surface-alt)';
    bar.style.borderColor = 'var(--border)';
    bar.querySelectorAll('.conf-status-text, .conf-status-sub, .conf-status-dot').forEach(el => { el.style.color = 'var(--text-muted)'; });
    bar.querySelector('.conf-status-dot').style.background = 'var(--text-muted)';
    bar.querySelector('.conf-status-dot').style.animation = 'none';
  } else {
    bar.style.background = 'var(--success-soft)';
    bar.style.borderColor = 'var(--green-bdr)';
    bar.querySelectorAll('.conf-status-text, .conf-status-sub').forEach(el => { el.style.color = 'var(--success)'; });
    bar.querySelector('.conf-status-dot').style.background = 'var(--success)';
    bar.querySelector('.conf-status-dot').style.animation = 'pulse 2s infinite';
  }

  const copyBtn = document.getElementById('confRefCopy');
  copyBtn.textContent = 'Copy';
  copyBtn.classList.remove('copied');

  document.getElementById('confModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('confModal').classList.remove('open');
  document.body.style.overflow = '';
}

function copyRef() {
  navigator.clipboard.writeText(currentRef).catch(() => {});
  const btn = document.getElementById('confRefCopy');
  btn.textContent = 'Copied!';
  btn.classList.add('copied');
  setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2000);
}

function resendEmail() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Sent ✓';
  btn.style.color = 'var(--success)';
  btn.style.borderColor = 'var(--green-bdr)';
  btn.style.background = 'var(--success-soft)';
  setTimeout(() => { btn.innerHTML = orig; btn.style = ''; }, 2500);
}

function downloadPDF() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Preparing…';
  setTimeout(() => { btn.innerHTML = orig; }, 1800);
}

document.getElementById('confModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closePass(); } });

// Entry Pass
const passes = [
  null,
  { ref: 'RC-2026-0308-B', type: 'Workshop', title: 'Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals', date: 'Sunday, 8 March 2026', time: '10:00 – 13:30 GMT', venue: 'Centre for Academic Communication, London', host: 'Dr. Leon Marchetti', status: 'active' },
  null,
  { ref: 'RC-2026-0322-D', type: 'Course', title: "Systematic Review & Meta-Analysis: A Practitioner's Workshop", date: 'Sunday, 22 March 2026', time: '09:30 – 13:00 GMT', venue: 'Evidence Synthesis Research Unit, London', host: 'Dr. Rania Hassan', status: 'active' },
  null,
  { ref: 'RC-2026-0220-G', type: 'Event', title: 'Research Ethics in the Digital Age: Annual Colloquium', date: 'Friday, 20 February 2026', time: '10:00 – 16:00 GMT', venue: 'Imperial College London, Great Hall', host: 'Research Café', status: 'attended' }
];

let currentQR = null;

function openPass(index) {
  const p = passes[index];
  if (!p) return;

  document.getElementById('passEventName').textContent = p.title;
  document.getElementById('passDate').textContent = p.date;
  document.getElementById('passTime').textContent = p.time;
  document.getElementById('passVenue').textContent = p.venue;
  document.getElementById('passHost').textContent = p.host;
  document.getElementById('passRef').textContent = p.ref;
  document.getElementById('passTypeBadge').textContent = 'In-Person ' + p.type;

  const dot = document.getElementById('passDot');
  const pill = document.getElementById('passValidPill');
  const pillLabel = document.getElementById('passValidLabel');

  if (p.status === 'attended') {
    dot.style.background = '#94a3b8';
    dot.style.animation = 'none';
    pill.style.background = 'var(--surface-alt)';
    pill.style.color = 'var(--text-muted)';
    pill.style.borderColor = 'var(--border)';
    pillLabel.textContent = 'Event Attended';
  } else {
    dot.style.background = '#4ade80';
    dot.style.animation = 'pulse 1.8s infinite';
    pill.style.background = 'var(--success-soft)';
    pill.style.color = 'var(--success)';
    pill.style.borderColor = 'var(--green-bdr)';
    pillLabel.textContent = 'Valid for Entry';
  }

  const qrBox = document.getElementById('passQrBox');
  qrBox.innerHTML = '';
  const qrData = `RC-PASS|REF:${p.ref}|ATTENDEE:DEMO-STUDENT|MEM:26010001|${p.date}`;
  try {
    currentQR = new QRCode(qrBox, { text: qrData, width: 104, height: 104, colorDark: '#1e1b3a', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
  } catch(e) {
    qrBox.innerHTML = '<div style="font-size:9px;color:var(--text-muted);text-align:center;padding:8px;">QR unavailable</div>';
  }

  document.getElementById('passModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closePass() {
  document.getElementById('passModal').classList.remove('open');
  document.body.style.overflow = '';
  setTimeout(() => { document.getElementById('passQrBox').innerHTML = ''; currentQR = null; }, 300);
}

function downloadPass() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Preparing…';
  setTimeout(() => { btn.innerHTML = orig; }, 1800);
}

document.getElementById('passModal').addEventListener('click', function(e) {
  if (e.target === this) closePass();
});
</script>
@endpush