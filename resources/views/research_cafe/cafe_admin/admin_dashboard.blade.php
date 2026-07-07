@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Dashboard @endpush
@push('css')
<style>
    .hero .hero-stats {
        width: 33rem;
        flex-flow: wrap;
    }
    .hero .stat-card {
        min-width: 120px;
    }
    .hero .hero-sub .fi {
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .hero-sub .bold {
        font-weight: 700;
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
        background: var(--primary-soft);
        color: var(--primary);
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
    /* ============================================================
    OTHER CARDS
    ============================================================ */
    .rc-card .rc-card-body {
        height: 13.5rem;
    }
    .rc-card .rc-card-body .list-rows .list-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
    }
    .rc-card .rc-card-body .list-rows .list-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .rc-card .rc-card-body .list-rows .list-row:first-child {
        padding-top: 0;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label {
        color: var(--text-muted);
        font-weight: 500;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-val {
        color: var(--navy);
        font-weight: 700;
        margin-left: auto;
    }
    .rc-card .rc-card-body .amount-box .amount-line {
        font-family: var(--mono);
        font-size: 30px;
        font-weight: 500;
        color: var(--navy);
        line-height: 1;
        letter-spacing: -1px;
        margin-bottom: 4px;
    }
    .rc-card .rc-card-body .amount-box .sub-line {
        font-size: 12px;
        font-weight: 600;
    }
    .rc-card .rc-card-body .amount-box .sub-line .fi {
        top: 2px;
        position: relative;
    }
    .rc-card .rc-card-body .view-btn-block{
        width: 100%;
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item {
        display: flex;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid var(--border);
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item:last-child {
        border-bottom: none;
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item .date {
        width: 38px;
        text-align: center;
        border-radius: 6px;
        padding: 5px 4px;
        flex-shrink: 0;
        border: 1px solid rgb(91 91 214 / 13%);
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item .date .month {
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item .date .day {
        font-size: 16px;
        font-weight: 800;
        line-height: 1;
    }
    .rc-card .rc-card-body .list-rows .list-row .event-item .info {
        flex: 1;
        min-width: 0;
    }
    .rc-card .rc-card-body .list-rows .list-row.event .event-item .date {
        background: var(--primary-soft);
        border-color: #c8c8f0;
    }
    .rc-card .rc-card-body .list-rows .list-row.event .event-item .date * {
        color: var(--primary);
    }
    .rc-card .rc-card-body .list-rows .list-row.event .event-item .info .icon-text .item i {
        color: var(--primary);
    }
    .rc-card .rc-card-body .list-rows .list-row.event .event-item .info a {
        color: var(--primary);
    }
    .rc-card .rc-card-body .list-rows .list-row.workshop .event-item .date {
        background: var(--success-soft);
        border-color: #a8ddd5;
    }
    .rc-card .rc-card-body .list-rows .list-row.workshop .event-item .date * {
        color: var(--success);
    }
    .rc-card .rc-card-body .list-rows .list-row.workshop .event-item .info .icon-text .item i {
        color: var(--success);
    }
    .rc-card .rc-card-body .list-rows .list-row.workshop .event-item .info a {
        color: var(--success);
    }
    .rc-card .rc-card-body .list-rows .list-row.course .event-item .date {
        background: var(--accent-soft);
        border-color: #f5b89a;
    }
    .rc-card .rc-card-body .list-rows .list-row.course .event-item .date * {
        color: var(--accent-c);
    }
    .rc-card .rc-card-body .list-rows .list-row.course .event-item .info .icon-text .item i {
        color: var(--accent-c);
    }
    .rc-card .rc-card-body .list-rows .list-row.course .event-item .info a {
        color: var(--accent-c);
    }
    .community-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .community-card .community-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: var(--primary-soft);
        color: var(--primary);
    }
    .community-card .community-icon img {
        border-radius: 4px;
    }
    .community-card .gen-badge.country {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .community-card .gen-badge.campus {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .table-card td .gen-badge.role-phd-applicant {
        background: rgba(45, 43, 85, 0.09) !important;
        color: #3a3870;
    }
    .table-card td .gen-badge.role-phd-student {
        background: rgba(42, 158, 138, 0.10) !important;
        color: #1e7a6a;
    }
    .table-card td .gen-badge.role-research {
        background: rgba(212, 71, 42, 0.10) !important;
        color: var(--accent);
    }
    .table-card td .gen-badge.role-faculty {
        background: var(--warning-soft);
        color: var(--warning);
    }
    .table-card td .gen-badge.role-postdoc {
        background: rgba(48, 96, 160, 0.10) !important;
        color: #305898;
    }
    .table-card td .gen-badge.role-student {
        background: rgba(64, 112, 64, 0.10) !important;
        color: #3a6e3a;
    }
    .table-card td .uni-country .avatar {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        display: flex;
    }
    .table-card td .uni-country .avatar img {
        border-radius: 4px;
        top: 2px;
        position: relative;
    }
    .rc-card .rc-card-body .country-flex img{
        width: 22px;
        height: 22px;
        border-radius: 4px;
    }

    .admission-price {
        font-size: 12px;
        font-weight: 700;
        color: #c0392b;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-phd-applicant {
        color: #3a3870;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-phd-student {
        color: #1e7a6a;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-research {
        color: var(--accent);
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-faculty {
        color: var(--warning);
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-postdoc {
        color: #305898;
    }
    .rc-card .rc-card-body .list-rows .list-row .list-label.role-student {
        color: #3a6e3a;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12 mb-4">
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
                                <h1>Admin Dashboard</h1>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar"></i>
                                    <span class="bold">{{ now()->format('l, F Y') }}</span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-check-circle"></i>
                                    <span class="bold">All systems operational</span>
                                </span>                                
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalMembers }}</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalCommunities }}</div>
                                        <div class="stat-label">Communities</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalConsultants }}</div>
                                        <div class="stat-label">Consultants</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">6</div>
                                        <div class="stat-label">Peers</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalEvents }}</div>
                                        <div class="stat-label">Events</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalWorkshops }}</div>
                                        <div class="stat-label">Workshops</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalCourses }}</div>
                                        <div class="stat-label">Courses</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Summary Cards -->
                <div class="sec-label">
                    Key Metrics
                </div>
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-users-alt d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $totalMembersThisMonth}}</div>
                                <div class="summary-title">Member Joined</div>
                                <div class="summary-meta">This month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-apps-add d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $totalEventsThisMonth }}</div>
                                <div class="summary-title">Event, Course, Workshop</div>
                                <div class="summary-meta">This month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-network-user d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{ $totalCommunityCountries }}</div>
                                <div class="summary-title">Community Reached</div>
                                <div class="summary-meta summary-meta-up">Country</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-tie d-flex"></i></div>
                            <div>
                                <div class="summary-count">{{$totalConsultantsThisMonth}}</div>
                                <div class="summary-title">Consultant Joined</div>
                                <div class="summary-meta summary-meta-up">This month</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sec-label">
                    Revenue & Payments
                </div>
                <div class="row mb-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Monthly Revenue</span>
                                <span class="light-text">June 2026</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="amount-box mb-3">
                                    <div class="amount-line">£48,240</div>
                                    <div class="sub-line text-success">
                                        <i class="fi fi-rr-arrow-small-up"></i>
                                        +£8,120 vs last month
                                    </div>
                                </div>
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Events</span>
                                        <span class="list-val">£32,800</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Workshops</span>
                                        <span class="list-val">£9,440</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Courses</span>
                                        <span class="list-val">£6,000</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Pending Payouts</span>
                                <span class="light-text">Awaiting transfer</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="amount-box mb-3">
                                    <div class="amount-line text-warning">£6,340</div>
                                    <div class="sub-line text-warning">
                                        <i class="fi fi-rr-clock"></i>
                                        Oldest: 4 days ago
                                    </div>
                                </div>
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Dr. Leila Hassan</span>
                                        <span class="list-val">£3,480</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Prof. Osei-Bonsu</span>
                                        <span class="list-val">£2,200</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Dr. Priya Nair</span>
                                        <span class="list-val">£660</span>
                                    </div>
                                </div>
                                <button type="button" class="btn-rc-light mt-3 view-btn-block">View All</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Registration Fill Rate</span>
                                <span class="light-text">Upcomming 30 days events</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">
                                            Research Methods Symposium
                                            <span class="d-block">184/200</span>
                                        </span>
                                        <span class="list-val">92%</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            PhD Supervisor Forum
                                            <span class="d-block">78/100</span>
                                        </span>
                                        <span class="list-val">78%</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            Qualitative Methods Workshop
                                            <span class="d-block">52/80</span>
                                        </span>
                                        <span class="list-val">65%</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            Research Methods Symposium
                                            <span class="d-block">184/200</span>
                                        </span>
                                        <span class="list-val">92%</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            PhD Supervisor Forum
                                            <span class="d-block">78/100</span>
                                        </span>
                                        <span class="list-val">78%</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            Qualitative Methods Workshop
                                            <span class="d-block">52/80</span>
                                        </span>
                                        <span class="list-val">65%</span>
                                    </div>
                                </div>
                                <button type="button" class="btn-rc-light mt-3 view-btn-block">View All</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-lg-8 col-md-6">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Upcoming Events / Wokshops / Courses</span>
                                <span class="light-text">Next 7 days</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    @if($upcomingSessions->count() > 0)
                                        @foreach($upcomingSessions as $upcomingSession)
                                            @php
                                                $tz = 'UTC';
                                                $startDateTime = \Carbon\Carbon::parse($upcomingSession->start_date, $tz);
                                                $endDateTime = \Carbon\Carbon::parse($upcomingSession->end_date, $tz);
                                                $month = $startDateTime->format('M');      // May
                                                $day = $startDateTime->format('d');        // 17
                                                $level = [
                                                    'event'=>'event',
                                                    'workshop'=>'workshop',
                                                    'course'=>'course',
                                                    'community_event'=>'event',
                                                ];

                                                $levelType = $level[$upcomingSession->create_type] ?? '';

                                                $formats = [
                                                    'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                                    'in_person' => ['icon' => 'fi fi-rr-users', 'label' => 'In Person'],
                                                ];

                                                $format = $formats[$upcomingSession->session_format] ?? null; 
                                                $now   = now($tz); 
                                                

                                            @endphp
                                            <div class="list-row d-block {{ $levelType }}">
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <div class="event-item">
                                                            
                                                            <div class="date">
                                                                <div class="month">{{ $month }}</div>
                                                                <div class="day">{{ $day }}</div>
                                                            </div>
                                                            <div class="info">
                                                                <div class="bold-line-sm">{{ $upcomingSession->title }}</div>
                                                                <div class="icon-text">
                                                                    <span class="item">
                                                                        <i class="{{ $format['icon'] }}"></i>
                                                                        {{ $format['label'] }} 
                                                                        @if($upcomingSession->session_format === 'online' && $event->venue_session_link)
                                                                            <a href="{{ $upcomingSession->venue_session_link }}" class="ms-2" target="_blank">
                                                                                {{ $upcomingSession->venue_session_link }}
                                                                            </a> 
                                                                        @else   
                                                                            <i class="fi fi-rr-globe fi-sm"></i>
                                                                            {{ $upcomingSession->venue_city ? ' ' . $upcomingSession->venue_city  : '' }} 

                                                                            @if($upcomingSession->venueCountry && $upcomingSession->venue_city)
                                                                                {{ ', ' . $upcomingSession->venueCountry->name }}
                                                                            @endif 
                                                                        @endif 
                                                                    </span>
                                                                    <span class="item">
                                                                        <i class="fi fi-rr-users"></i>
                                                                        {{ $upcomingSession->event_reg_members_count }} registered
                                                                    </span>
                                                                    @php
                                                                        $isFree = $upcomingSession->admission_type === 'free';
                                                                        $amount = $upcomingSession->admission_amount;
                                                                        $formattedAmount = fmod($amount, 1) == 0
                                                                            ? number_format($amount, 0)
                                                                            : number_format($amount, 2);
                                                                    @endphp
                                                                    <span class="item">
                                                                        @if(!$isFree && !empty($amount)) 
                                                                          <span class="admission-price">  
                                                                            {{ $upcomingSession->admission_currency }}
                                                                            {{ $formattedAmount }}
                                                                          </span> 
                                                                        @else
                                                                            <span class="gen-badge orange">Free</span>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 text-end">
                                                        @if($now->between($startDateTime, $endDateTime))
                                                            <span class="gen-badge red">Live</span>
                                                        @elseif($now->isAfter($endDateTime))
                                                            <span class="gen-badge orange">Expired</span>
                                                        @else
                                                            <span class="gen-badge dark-blue">Upcoming</span>
                                                        @endif
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-danger">No upcoming sessions</span>
                                    @endif
                                    {{-- <div class="list-row d-block workshop">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="event-item">
                                                    <div class="date">
                                                        <div class="month">Jun</div>
                                                        <div class="day">3</div>
                                                    </div>
                                                    <div class="info">
                                                        <div class="bold-line-sm">UK Community Networking Night</div>
                                                        <div class="icon-text">
                                                            <span class="item">
                                                                <i class="fi fi-rr-computer"></i>
                                                                Online
                                                                <a href="https://www.lipsum.com/" class="ms-2" target="_blank">
                                                                    https://www.lipsum.com/
                                                                </a> 
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-users"></i>
                                                                78 registered
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-pound"></i>
                                                                £25
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <span class="gen-badge dark-blue">Upcoming</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="list-row d-block course">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="event-item">
                                                    <div class="date">
                                                        <div class="month">Jun</div>
                                                        <div class="day">18</div>
                                                    </div>
                                                    <div class="info">
                                                        <div class="bold-line-sm">AI in Research: Ethics &amp; Tools</div>
                                                        <div class="icon-text">
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                Mancherter
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-users"></i>
                                                                52 registered
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-pound"></i>
                                                                £60
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <span class="gen-badge orange">Draft</span>
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Course / Workshop - Approval Awaiting</span>
                                <span class="light-text">Lorem, ipsum dolor</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                @if($approvalWaitingSessions->count() > 0  ) 
                                    <div class="list-rows">
                                        @foreach($approvalWaitingSessions as $session)
                                            <div class="list-row d-block">
                                                <a href="{{ url('/admin/event/details/'. $session->id) }}">
                                                    <div class="bold-line-sm">{{ $session->title }}</div>
                                                </a>
                                                @php
                                                   $level = [
                                                        'event'=>'Event',
                                                        'workshop'=>'Workshop',
                                                        'course'=>'Course',
                                                    ];

                                                    $levelType = $level[$session->create_type] ?? '';

                                                    $classLevel = [
                                                        'event'=>'blue',
                                                        'workshop'=>'green',
                                                        'course'=>'orange', 
                                                    ];

                                                    $classType = $classLevel[$session->create_type] ?? '';
                                                @endphp
                                                
                                                <span class="light-text mt-0">
                                                    @if($session->hostMember)
                                                        {{ $session->hostMember->first_name }} {{ $session->hostMember->last_name }}    
                                                    @endif
                                                </span>
                                                <span class="gen-badge {{ $classType }}">{{$levelType}}</span>
                                            </div>
                                        @endforeach
                                        {{-- <div class="list-row d-block">
                                            <div class="bold-line-sm">Event flagged for review</div>
                                            <span class="light-text mt-0">Lorem, ipsum dolor</span>
                                        </div>
                                        <div class="list-row d-block">
                                            <div class="bold-line-sm">Moderator promotion</div>
                                            <span class="light-text mt-0">Lorem, ipsum dolor</span>
                                        </div> --}}
                                    </div> 
                                @endif
                                @if($approvalWaitingSessions->count() > 3  )
                                    <a href="{{ url('admin/moderator')}}" class="btn-rc-light mt-3" style="padding: 4px 12px; font-size: 13px;">View All</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- COmmunity Cards -->
                <div class="sec-label">
                    Communities
                </div>
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-lg-6 col-md-6">
                                <div class="community-card">
                                    <div class="community-icon"><i class="fi fi-rr-network-user d-flex"></i></div>
                                    <div>
                                        <div class="bold-line-sm">Biomedical Research</div>
                                        <span class="gen-badge campus">
                                            <i class="fi fi-rr-bank fi-sm"></i>
                                            Campus
                                        </span>
                                        <span class="icon-text d-inline-flex ms-2">
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                72 members
                                            </span>
                                        </span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                17 events
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-blog-text"></i>
                                                13 posts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="community-card">
                                    <div class="community-icon">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">Computational Science</div>
                                        <span class="gen-badge country">
                                            <i class="fi fi-rr-globe fi-sm"></i>
                                            Country
                                        </span>
                                        <span class="icon-text d-inline-flex ms-2">
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                72 members
                                            </span>
                                        </span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                17 events
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-blog-text"></i>
                                                13 posts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="community-card">
                                    <div class="community-icon"><i class="fi fi-rr-network-user d-flex"></i></div>
                                    <div>
                                        <div class="bold-line-sm">African Academia</div>
                                        <span class="gen-badge campus">
                                            <i class="fi fi-rr-bank fi-sm"></i>
                                            Campus
                                        </span>
                                        <span class="icon-text d-inline-flex ms-2">
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                72 members
                                            </span>
                                        </span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                17 events
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-blog-text"></i>
                                                13 posts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="community-card">
                                    <div class="community-icon"><i class="fi fi-rr-network-user d-flex"></i></div>
                                    <div>
                                        <div class="bold-line-sm">STEM Education</div>
                                        <span class="gen-badge campus">
                                            <i class="fi fi-rr-bank fi-sm"></i>
                                            Campus
                                        </span>
                                        <span class="icon-text d-inline-flex ms-2">
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                72 members
                                            </span>
                                        </span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                17 events
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-blog-text"></i>
                                                13 posts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="community-card">
                                    <div class="community-icon">
                                        <img src="{{ asset('assets/img/flags/4x3/gr.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">Genomics & Bioinformatics</div>
                                        <span class="gen-badge country">
                                            <i class="fi fi-rr-globe fi-sm"></i>
                                            Country
                                        </span>
                                        <span class="icon-text d-inline-flex ms-2">
                                            <span class="item">
                                                <i class="fi fi-rr-users"></i>
                                                72 members
                                            </span>
                                        </span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                17 events
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-blog-text"></i>
                                                13 posts
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Platform Status</span>
                                <span class="light-text">Lorem, ipsum dolor</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Total Member</span>
                                        <span class="list-val">112</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member this month</span>
                                        <span class="list-val">33</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member this week</span>
                                        <span class="list-val">13</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member Today</span>
                                        <span class="list-val">2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Recent Members</span>
                                <span class="light-text">Newest registrations</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="data-card">
                                    <div class="table-card">
                                        <div class="table-responsive">
                                            <table class="table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Member</th>
                                                        <th class="text-center">Type</th>
                                                        <th>University / Institution</th>
                                                        <th class="text-center">Joined</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <div class="avatar">
                                                                    <span style="color: #272727;">
                                                                    AD
                                                                    </span>
                                                                </div>
                                                                <div class="d-flex flex-column gap-1">
                                                                    <span class="theme-bold">Dr. Amara Diallo</span>
                                                                    <span class="light-text mt-0">
                                                                    2502-1008-02
                                                                    <span class="mx-1">•</span>
                                                                    Senegal
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="gen-badge role-student">Student</div>
                                                        </td>
                                                        <td>
                                                            <div class="uni-cell">
                                                                <span class="uni-name">GGa</span>
                                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                                    <div class="avatar">
                                                                        <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                                    </div>
                                                                    <div class="d-flex flex-column gap-1">
                                                                        <span class="light-text">Austria </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            02 Jul 2026
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <div class="avatar">
                                                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Member">
                                                                </div>
                                                                <div class="d-flex flex-column gap-1">
                                                                    <span class="theme-bold">Prof. Tanaka Kenji</span>
                                                                    <span class="light-text mt-0">
                                                                    2502-1008-02
                                                                    <span class="mx-1">•</span>
                                                                    India
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="gen-badge role-faculty">Academic Faculty</span>
                                                        </td>
                                                        <td>
                                                            <div class="uni-cell">
                                                                <span class="uni-name">Aston University</span>
                                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                                    <div class="avatar">
                                                                        <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                                    </div>
                                                                    <div class="d-flex flex-column gap-1">
                                                                        <span class="light-text">Austria </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            02 Jul 2026
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>
                                                            <div class="d-flex gap-3">
                                                                <div class="avatar">
                                                                    <span style="color: #272727;">
                                                                    AD
                                                                    </span>
                                                                </div>
                                                                <div class="d-flex flex-column gap-1">
                                                                    <span class="theme-bold">Marcus Bergström</span>
                                                                    <span class="light-text mt-0">
                                                                    2502-1008-02
                                                                    <span class="mx-1">•</span>
                                                                    United Kingdom
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="gen-badge role-postdoc">Postdoctoral Researcher</span>
                                                        </td>
                                                        <td>
                                                            <div class="uni-cell">
                                                                <span class="uni-name">Aston University</span>
                                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                                    <div class="avatar">
                                                                        <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                                    </div>
                                                                    <div class="d-flex flex-column gap-1">
                                                                        <span class="light-text">Austria </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            02 Jul 2026
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">User Type</span>
                                <span class="light-text">Lorem, ipsum dolor</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label role-student">Student</span>
                                        <span class="list-val">37</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-phd-applicant">PhD Applicant</span>
                                        <span class="list-val">37</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-phd-student">PhD Student</span>
                                        <span class="list-val">37</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-faculty">Academic Faculty</span>
                                        <span class="list-val">492</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-postdoc">Postdoctoral Researcher</span>
                                        <span class="list-val">288</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-research">Research Professional</span>
                                        <span class="list-val">237</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Global Reach</span>
                                <span class="light-text">Top member countries</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2 country-flex">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                <div class="d-flex flex-column gap-1">
                                                    United Kingdom
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">847</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2 country-flex">
                                                <img src="{{ asset('assets/img/flags/4x3/in.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                <div class="d-flex flex-column gap-1">
                                                    India
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">492</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2 country-flex">
                                                <img src="{{ asset('assets/img/flags/4x3/ng.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                <div class="d-flex flex-column gap-1">
                                                    Nigeria
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">288</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2 country-flex">
                                                <img src="{{ asset('assets/img/flags/4x3/us.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                <div class="d-flex flex-column gap-1">
                                                    United States
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">237</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

</script>
@endpush
