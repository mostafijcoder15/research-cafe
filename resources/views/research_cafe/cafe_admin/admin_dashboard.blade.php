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
        font-weight: 500;
        color: #8886aa;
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
    .rc-card .rc-card-body .list-rows.fill-rate .list-row .list-label{
        font-size: 13px !important;
        font-weight: 700 !important;
        color: var(--navy) !important;
    }
    .rc-card .rc-card-body .list-rows.fill-rate .list-row .list-label .light-text{
        font-weight: 400;
    }
    .rc-card .rc-card-body .list-rows.fill-rate .list-row .list-label .gen-badge.workshop{
        background: var(--success-soft);
        color: var(--success);
    }
    .rc-card .rc-card-body .list-rows.fill-rate .list-row .list-label .gen-badge.course{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .rc-card .rc-card-body .list-rows.fill-rate .list-row .list-val{
        font-size: 12.5px;
        color: #8886aa;
        font-weight: 400;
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
    /* .rc-card .rc-card-body .list-rows.member-list .list-row .avatar {
        width: 30px;
        height: 30px;
    } */
    .rc-card .rc-card-body .list-rows.member-list .list-row .avatar img {
        margin-top: 4px;
        width: 30px;
        height: 30px;
        border-radius: 8px;
    }
    .rc-card .rc-card-body .list-rows.member-list .list-row .list-val .light-text {
        font-weight: 400;
    }
    .role-phd-applicant {
        color: #3a3870 !important;
    }
    .role-phd-student {
        color: #1e7a6a !important;
    }
    .role-research {
        color: var(--accent) !important;
    }
    .role-faculty {
        color: var(--warning) !important;
    }
    .role-postdoc {
        color: #305898 !important;
    }
    .role-student {
        color: #3a6e3a !important;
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
                                <h1>Hello, {{ $adminUser->name }}</h1>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar"></i>
                                    <span class="bold"> {{ now()->format('l, d F Y') }}</span>
                                </span>
                                {{-- <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-check-circle"></i>
                                    <span class="bold">All systems operational</span>
                                </span> --}}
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
                                        <div class="stat-value">-</div>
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
                                    <div class="amount-line">0</div>
                                    {{-- <div class="sub-line text-success">
                                        <i class="fi fi-rr-arrow-small-up"></i>
                                        +£8,120 vs last month
                                    </div> --}}
                                </div>
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Events</span>
                                        <span class="list-val">0</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Workshops</span>
                                        <span class="list-val">0</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Courses</span>
                                        <span class="list-val">0</span>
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
                                    <div class="amount-line text-warning">0</div>
                                    <div class="sub-line text-warning">
                                        <i class="fi fi-rr-clock"></i>
                                        Oldest: 4 days ago
                                    </div>
                                </div>
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Dr. Leila Hassan</span>
                                        <span class="list-val">0</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Prof. Osei-Bonsu</span>
                                        <span class="list-val">0</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Dr. Priya Nair</span>
                                        <span class="list-val">0</span>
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
                                <div class="list-rows fill-rate">
                                    @php
                                        $adminRouteMap = [
                                            'event'    => 'admin/manage-event/details/',
                                            'workshop' => 'admin/manage-workshop/details/',
                                            'course'   => 'admin/manage-course/details/',
                                        ]; 
                                    @endphp
                                    @forelse($upcomingEvents as $event)
                                        @php
                                            $totalReg    = $event->event_reg_members_count ?? 0;
                                            $maxCapacity = (int) ($event->capacity ?? 0);
                                            // $percentage  = $maxCapacity > 0
                                            //     ? min(100, ($totalReg / $maxCapacity) * 100)
                                            //     : 0;
                                            // $filledPercent = round($percentage);
                                        @endphp
                                        <div class="list-row">
                                            <a href="{{ url($adminRouteMap[$event->create_type] . $event->id) }}">
                                                <span class="list-label">
                                                    {{ $event->title }}
                                                    <div class="mt-1">
                                                        @if($event->create_type=="workshop")
                                                        <span class="gen-badge workshop me-1">Workshop</span>
                                                        @elseif($event->create_type=="course")
                                                        <span class="gen-badge course me-1">Course</span>
                                                        @endif
                                                        <span class="light-text mt-0">
                                                            @if($event->hostMember)
                                                                {{ $event->hostMember->first_name }} {{ $event->hostMember->last_name }}
                                                            @endif
                                                        </span>
                                                    </div>
                                                </span>
                                            </a>
                                            <span class="list-val">{{ $totalReg }}/{{ $maxCapacity }}</span>
                                        </div>
                                    @empty
                                        <div class="list-row">
                                            <span class="list-label">No upcoming events</span>
                                        </div>
                                    @endforelse
                                    {{-- <div class="list-row">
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
                                    </div> --}}
                                </div>
                                
                                @if($upcomingEvents->count() > 5)
                                    <a href="{{ url('admin/moderator')}}" class="btn-rc-light mt-3 d-block text-center">View All</a>
                                @endif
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
                                <span class="light-text">Next 14 days</span>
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
                                                                @php
                                                                    $routeMap = [
                                                                        'event'    => 'admin/manage-event/details/',
                                                                        'workshop' => 'admin/manage-workshop/details/',
                                                                        'course'   => 'admin/manage-course/details/',
                                                                    ];
                                                                @endphp

                                                                @if(isset($routeMap[$upcomingSession->create_type]))
                                                                    <a href="{{ url($routeMap[$upcomingSession->create_type] . $upcomingSession->id) }}">
                                                                        <div class="bold-line-sm">{{ $upcomingSession->title }}</div>
                                                                    </a>
                                                                @endif 
                                                               
                                                                <div class="icon-text">
                                                                    <span class="item">
                                                                        <i class="{{ $format['icon'] }}"></i>
                                                                        {{ $format['label'] }}
                                                                        &nbsp;
                                                                        @if($upcomingSession->session_format === 'in_person') 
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
                                                                            <span class="bold_text text-success">Free</span>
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
                                <span class="card-title-rc">Course / Workshop - </span>
                                <span class="light-text">Approval Awaiting</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                @php
                                    $routeMap = [
                                        'event'    => 'admin/manage-event/details/',
                                        'workshop' => 'admin/manage-workshop/details/',
                                        'course'   => 'admin/manage-course/details/',
                                    ];
                                    $levelLabels = [
                                        'event'    => 'Event',
                                        'workshop' => 'Workshop',
                                        'course'   => 'Course',
                                    ];
                                    $levelClasses = [
                                        'event'    => 'blue',
                                        'workshop' => 'green',
                                        'course'   => 'orange',
                                    ];
                                @endphp
                                @if($approvalWaitingSessions->count() > 0  )
                                    <div class="list-rows">
                                        @foreach($approvalWaitingSessions->take(3) as $session)
                                            <div class="list-row d-block"> 
                                                @if(isset($routeMap[$session->create_type]))
                                                    <a href="{{ url($routeMap[$session->create_type] . $session->id) }}">
                                                    <div class="bold-line-sm">{{ $session->title }}</div>
                                                    </a>
                                                @endif 

                                                <span class="light-text mt-0">
                                                    @if($session->hostMember)
                                                        {{ $session->hostMember->first_name }} {{ $session->hostMember->last_name }}
                                                    @endif
                                                </span>
                                                <span class="gen-badge {{ $levelClasses[$session->create_type] ?? '' }}">{{ $levelLabels[$session->create_type] ?? '' }}</span>
                                            </div>
                                        @endforeach 
                                    </div>
                                @else
                                    <span class="text-danger">No sessions awaiting approval</span>
                                @endif
                                @if($approvalWaitingSessions->count() > 3  )
                                    <a href="{{ url('admin/moderator')}}" class="btn-rc-light mt-3 d-block text-center">View All</a>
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
                            @php
                                $communityTypes = [
                                    'country' => [
                                        'icon'       => 'fi fi-rr-globe',
                                        'badgeClass' => 'country',
                                        'label'      => 'Country',
                                    ],
                                    'campus' => [
                                        'icon'       => 'fi fi-rr-bank',
                                        'badgeClass' => 'campus',
                                        'label'      => 'Campus',
                                    ],
                                ];
                            @endphp
                            @if($communities->count() > 0)
                                @foreach($communities as $community)
                                    <div class="col-lg-6 col-md-6">
                                        <div class="community-card">
                                            <div class="community-icon"> 
                                                @if($community->community_type === 'country')
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($community,'country.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" data-tooltip="{{ optional($community->country)->name ?? ''}}" onerror="this.style.display='none';">
                                                @else
                                                    <i class="fi fi-rr-network-user d-flex"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ url('/admin/community-group/' .$community->id)}}">
                                                    <div class="bold-line-sm">{{ $community->community_name }}</div>
                                                </a>          
                                                @php 
                                                    $format = $communityTypes[$community->community_type] ?? null;
                                                @endphp
                                                @if($format)
                                                    <span class="gen-badge {{ $format['badgeClass'] }}">
                                                        <i class="{{ $format['icon'] }} fi-sm"></i>
                                                        {{ $format['label'] }}
                                                    </span>
                                                @endif
                                                <span class="icon-text d-inline-flex ms-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-users"></i>
                                                        0 members
                                                    </span>
                                                </span>
                                                <div class="icon-text">
                                                    @if($community->events_count > 0)
                                                        <span class="item">
                                                            <i class="fi fi-rr-calendar"></i>
                                                            {{ $community->events_count  }} events
                                                        </span>
                                                    @endif
                                                    <!-- <span class="item">
                                                        <i class="fi fi-rr-blog-text"></i>
                                                        0 posts
                                                    </span> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-danger"> No communities data found.</span>
                            @endif
                            {{-- <div class="col-lg-6 col-md-6">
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
                            </div> --}}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Platform Status</span>
                                <span class="light-text">Based on all members</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row">
                                        <span class="list-label">Total Member</span>
                                        <span class="list-val">{{ $memberStats['total'] }}</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member this month</span>
                                        <span class="list-val">{{ $memberStats['thisMonth'] }}</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member this week</span>
                                        <span class="list-val">{{ $memberStats['thisWeek'] }}</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Member Today</span>
                                        <span class="list-val">{{ $memberStats['today'] }}</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Total Consultant</span>
                                        <span class="list-val">{{ $consultantStats['total'] }}</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">Consultant Last 30 Days</span>
                                        <span class="list-val">{{ $consultantStats['last30Days'] }}</span>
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
                                <span class="light-text">Recent 10 members</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows member-list">
                                    @php
                                        $levelMap = [
                                            1 => 'Student',
                                            2 => 'PhD Applicant',
                                            3 => 'PhD Student',
                                            4 => 'Postdoctoral Researcher',
                                            5 => 'Academic Faculty',
                                            6 => 'Research Professional',
                                        ];

                                        $classMap = [
                                            1 => 'role-student',
                                            2 => 'role-phd-applicant',
                                            3 => 'role-phd-student',
                                            4 => 'role-postdoc',
                                            5 => 'role-faculty',
                                            6 => 'role-research',
                                        ];
                                    @endphp
                                    @if($recentMembers->count() > 0 )
                                        @foreach($recentMembers as $row)
                                            <div class="list-row">
                                                <span class="list-label">
                                                    <div class="d-flex gap-2">
                                                        {{-- @php
                                                            $hasPhoto = !empty($row->profile_photo);
                                                        @endphp
                                                         
                                                        @if($hasPhoto)
                                                            <div class="avatar">
                                                                <img
                                                                    src="{{ tmp_aws_media($row->profile_photo) }}"
                                                                    class="img-fluid"
                                                                    alt="Member">
                                                            </div>
                                                        @else
                                                            <div class="avatar">
                                                                <span style="color: #272727;">
                                                                    {{
                                                                        strtoupper(
                                                                            substr($row->first_name ?? '', 0, 1) .
                                                                            substr($row->last_name ?? '', 0, 1)
                                                                        )
                                                                    }}
                                                                </span>
                                                            </div> 
                                                        @endif --}}
                                                        <div class="avatar">
                                                            <img src="{{ asset('assets/img/flags/4x3/' . strtolower(optional($row->presentLocation)->iso_3166_2 ?? '') . '.svg') }}"
                                                            class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                        </div>
                                                        
                                                        <div class="d-flex flex-column">
                                                            <a href="{{ url('/admin/member-profile/' .$row->id)}}">
                                                            <span class="theme-bold">{{$row->first_name }} {{$row->last_name }}</span>
                                                            </a>
                                                            <div class="{{ $classMap[$row->current_level] ?? '' }}">
                                                                {{ $levelMap[$row->current_level] ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </span>
                                                <span class="list-val">
                                                    {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y')}}
                                                    <span class="light-text d-block mt-0"> {{ \Carbon\Carbon::parse($row->created_at)->format('h:i A')}}</span>
                                                </span>
                                            </div>
                                        @endforeach
                                    @endif
                                    {{-- <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Member">
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="theme-bold">Prof. Tanaka Kenji</span>
                                                    <span class="role-faculty">Academic Faculty</span>
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">
                                            02 Jul 2026
                                            <span class="light-text d-block mt-0">12:00 AM</span>
                                        </span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label">
                                            <div class="d-flex gap-2">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Member">
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="theme-bold">Marcus Bergström</span>
                                                    <span class="role-postdoc">Postdoctoral Researcher</span>
                                                </div>
                                            </div>
                                        </span>
                                        <span class="list-val">
                                            02 Jul 2026
                                            <span class="light-text d-block mt-0">12:00 AM</span>
                                        </span>
                                    </div> --}}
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
                                <span class="light-text">Based on all members</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    @php
                                        $levelMaps = [
                                            1 => 'Student',
                                            2 => 'PhD Applicant',
                                            3 => 'PhD Student',
                                            4 => 'Postdoctoral Researcher',
                                            5 => 'Academic Faculty',
                                            6 => 'Research Professional',
                                        ];

                                        $levelMapClasses = [
                                            1 => 'role-student',
                                            2 => 'role-phd-applicant',
                                            3 => 'role-phd-student',
                                            4 => 'role-postdoc',
                                            5 => 'role-faculty',
                                            6 => 'role-research',
                                        ];
                                    @endphp
                                    @foreach($levelMaps as $level => $label)
                                        <div class="list-row">
                                            <span class="list-label {{ $levelMapClasses[$level] ?? '' }}">{{ $label }}</span>
                                            <span class="list-val">{{ $levelCounts[$level] ?? 0 }}</span>
                                        </div>
                                    @endforeach
                                    {{-- <div class="list-row">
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
                                        <span class="list-val">12</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-postdoc">Postdoctoral Researcher</span>
                                        <span class="list-val">26</span>
                                    </div>
                                    <div class="list-row">
                                        <span class="list-label role-research">Research Professional</span>
                                        <span class="list-val">54</span>
                                    </div> --}}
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
                                    <div class="list-rows">
                                        @forelse($topCountries as $row)
                                            <div class="list-row">
                                                <span class="list-label">
                                                    <div class="d-flex gap-2 country-flex">
                                                        <img src="{{ asset('assets/img/flags/4x3/' . strtolower(optional($row->presentLocation)->iso_3166_2 ?? '') . '.svg') }}"
                                                            class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                        <div class="d-flex flex-column gap-1">
                                                         {{ optional($row->presentLocation)->name ?? 'Unknown' }}
                                                        </div>
                                                    </div>
                                                </span>
                                                <span class="list-val">{{ $row->total }}</span>
                                            </div>
                                        @empty
                                            <div class="list-row"><span class="list-label">No data</span></div>
                                        @endforelse
                                    </div>
                                    {{-- <div class="list-row">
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
                                    </div> --}}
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
