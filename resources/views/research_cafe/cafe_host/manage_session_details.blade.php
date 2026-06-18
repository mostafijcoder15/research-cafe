@extends('research_cafe.layouts.master')
@push('title') Manage Session Details @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .hero .hero-content h1 {
        font-size: 1.25rem !important;
        font-weight: 700;

    }
    .hero h1 span {
        font-weight: 400;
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
    /* ══════════════════════════════════════
    SESSION STATUS CARD
    ══════════════════════════════════════ */
    .status-card #statusOptions {
        display: flex;
        gap: 12px;
    }
    #statusOptions .status-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        cursor: pointer;
        margin-bottom: 8px;
        transition: all .15s;
        user-select: none;
        width: 14rem;
    }
    #statusOptions .status-option:hover:not([class*="selected"]) {
        background: var(--primary-soft);
    }
    #statusOptions .status-option.selected-upcoming {
        background: var(--primary-soft);
    }
    #statusOptions .status-option.selected-ongoing {
        background: var(--warning-soft);
    }
    #statusOptions .status-option.selected-completed {
        background: var(--success-soft);
    }
    #statusOptions .status-option.selected-cancelled {
        background: var(--accent-soft);
    }
    #statusOptions .status-option .status-radio {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid var(--border);
        flex-shrink: 0;
        transition: all .15s;
    }
    #statusOptions .status-option.selected-upcoming .status-radio {
        background: var(--primary);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(91, 91, 214, .2);
    }
    #statusOptions .status-option.selected-ongoing .status-radio {
        background: var(--warning);
        border-color: var(--warning);
        box-shadow: 0 0 0 3px rgba(201, 122, 16, .2);
    }
    #statusOptions .status-option.selected-completed .status-radio {
        background: var(--success);
        border-color: var(--success);
        box-shadow: 0 0 0 3px rgba(46, 158, 97, .2);
    }
    #statusOptions .status-option.selected-cancelled .status-radio {
        background: var(--accent);
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(192, 57, 43, .2);
    }
    #statusOptions .status-option.selected-upcoming .status-info .bold-line-sm{
        color: var(--primary);
    }
    #statusOptions .status-option.selected-ongoing .status-info .bold-line-sm{
        color: var(--warning);
    }
    #statusOptions .status-option.selected-completed .status-info .bold-line-sm{
        color: var(--success);
    }
    #statusOptions .status-option.selected-cancelled .status-info .bold-line-sm{
        color: var(--accent);
    }
    #statusOptions .status-option .status-info {
        flex: 1;
    }
    .status-save-btn {
        font-size: .95rem;
        padding: 1rem;
        width: 100%;
    }
    .status-save-btn .fi {
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .status-save-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
    /* ══════════════════════════════════════
    FEE BREAKDOWN CARD
    ══════════════════════════════════════ */
    .status-card .sec-label::after{
        display: none;
    }
    .fee-card{
        background: #f4f4f5;
        border-radius: var(--radius);
        padding: 1rem;
    }
    .fee-card .gen-badge.breakdown{
        background: #f0c0405e;
        text-transform: uppercase;
        font-weight: 600;
        color: #8f6800;
        margin-bottom: 6px;
        padding: 4px 10px;
    }
    .fee-card .fee-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        font-size: 13px;
    }
    .fee-card .fee-row .fee-lbl {
        font-size: 12.5px;
        color: #8886aa;
        font-weight: 500;
    }
    .fee-card .fee-row .fee-val {
        font-weight: 700;
    }
    .fee-card .fee-row .fee-val.green {
        color: #6ee7a0;
    }
    .fee-card .fee-row .fee-val.red {
        color: #f87171;
    }
    .fee-card .fee-row .fee-val.gold {
        color: #f0c040;
        font-size: 16px;
        font-weight: 800;
    }
    .fee-card .fee-row .fee-val-muted {
        color: var(--text-muted);
    }
    .fee-card .fee-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .fee-card .fee-total-row .fee-total-lbl {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .fee-card .fee-total-row .fee-total-val {
        font-size: 22px;
        font-weight: 800;
        color: #50519e;
        letter-spacing: -0.5px;
    }
    .fee-card .fee-notice {
        margin-top: 10px;
        padding: 8px 10px;
        background: rgb(241 225 187 / 38%);
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #c4992b;
    }
    .fee-card .fee-notice .fi {
        font-size: 12px;
    }
    /* ── TABLE TOOLBAR ── */
    .table-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .table-toolbar .t-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }
    .table-toolbar .t-search input {
        width: 100%;
        font-family: var(--font);
        font-size: 13px;
        border: none;
        border-radius: var(--radius-sm);
        padding: 8px 12px 8px 36px;
        background: var(--surface-alt);
        color: var(--navy);
        outline: none;
    }
    .table-toolbar .t-search input:focus {
        background: #fff;
        outline: 2px solid var(--primary-soft);
    }
    .table-toolbar .t-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    .table-toolbar .t-filter-sel {
        font-family: var(--font);
        font-size: 12px;
        font-weight: 600;
        border: none;
        border-radius: var(--radius-sm);
        padding: 8px 16px 8px 12px;
        background: var(--surface-alt);
        color: var(--navy);
        outline: none;
        cursor: pointer;
    }
    .table-toolbar .gen_btn .fi{
        top: 2px;
        position: relative;
        margin-right: 6px;
    }


    /* ══════════════════════════════════════
    MEMBERS TABLE
    ══════════════════════════════════════ */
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
    .table-card td .gen-badge.att-confirmed {
        background: rgba(42, 158, 138, 0.10);
        color: #1e7a6a;
    }
    .table-card td .gen-badge.att-attended {
        background-color: var(--primary-soft);
        color: var(--primary);
    }
    .table-card td .gen-badge.att-absent {
        background: rgba(212, 71, 42, 0.09);
        color: #d4472a;
    }
    .table-card td .gen-badge.att-pending {
        background: rgba(217, 119, 6, .1);
        color: #d97706;
    }
    .table-card td .save-row-btn.saved {
        background: var(--success-soft);
        color: var(--success);
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('host-dashboard') }}">Host Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Manage Session</li>
                    </ul>
                </nav>
            </div>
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
                            @php 
                                $formats = [
                                            'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                            'in_person' => ['icon' => 'fi fi-rr-marker', 'label' => 'In Person'],
                                        ];

                                $format = $formats[$sessionDetails->session_format] ?? null;
                                
                                $tz = 'UTC';

                                $now = \Carbon\Carbon::now($tz);

                                $startDateTime = \Carbon\Carbon::parse($sessionDetails->start_date, $tz);
                                $endDateTime = \Carbon\Carbon::parse($sessionDetails->end_date, $tz);
                                $regDateTime = \Carbon\Carbon::parse($sessionDetails->registration_deadline, $tz);

                                $duration = $startDateTime->diff($endDateTime);

                                $isEnded = $now->greaterThan($endDateTime);  
                                
                                $regDate = \Carbon\Carbon::parse($sessionDetails->registration_deadline, $tz)->endOfDay();

                                $daysLeft = now($tz)->startOfDay()->diffInDays($regDate, false);

                                $daysLeft = $daysLeft < 0 ? 0 : $daysLeft;  

                                $totalReg = $sessionDetails->event_reg_members_count ?? 0;
                                $maxCapacity = (int) ($sessionDetails->capacity ?? 0);
                                
                            @endphp
                            <div class="col">
                                <div class="sec-eyebrow">Manage Session</div>
                                <a href="{{ url('/event/details/'. $sessionDetails->id) }}" class="title hov_clr"><h1>{{ $sessionDetails->title }}</h1></a>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar"></i>
                                    <span class="bold">{{ $startDateTime->format('d M Y') }}</span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-clock"></i>
                                    <span class="bold">
                                        {{ $startDateTime->format('g:i A') }}
                                        -
                                        {{ $endDateTime->format('g:i A') }}
                                    </span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <span class="gen-badge">{{ $format['label'] }}</span>
                                </span>
                                <br>
                                @if($sessionDetails->session_format === 'online' && $sessionDetails->venue_session_link)
                                    <span class="hero-sub">
                                        <i class="{{ $format['icon'] }}"></i>
                                        <a href="{{ $sessionDetails->venue_session_link }}" class="ms-2 hov_clr" target="_blank">
                                            {{ $sessionDetails->venue_session_link }}
                                        </a> 
                                    </span>
                                @else
                                    <span class="hero-sub">
                                        <i class="{{ $format['icon'] }}"></i>
                                         {{ $sessionDetails->venue_name ? '  ' . $sessionDetails->venue_name : '' }}
                                        {{ $sessionDetails->venue_address ? ', ' . $sessionDetails->venue_address  : '' }}
                                        {{ $sessionDetails->venue_city ? ', ' . $sessionDetails->venue_city  : '' }}
                                    </span> 
                                @endif
                                
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalReg }}</div>
                                        <div class="stat-label">Registered</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $maxCapacity}}</div>
                                        <div class="stat-label">Capacity</div>
                                    </div>
                                    @if($daysLeft > 1)
                                        <div class="stat-card">
                                            <div class="stat-value">{{ $daysLeft }}</div>
                                            <div class="stat-label">Days Left</div>
                                        </div> 
                                    @elseif($daysLeft === 1)
                                        <div class="stat-card">
                                            <div class="stat-value">1</div>
                                            <div class="stat-label">Last Day</div>
                                        </div> 
                                    @else
                                        <div class="stat-card">
                                            <div class="stat-value">0</div>
                                            <div class="stat-label">Closed</div>
                                        </div>
                                    @endif 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <!-- Session Status -->
                        <div class="rc-card status-card">
                            @php
                                $isUpcoming = !$isEnded && $startDateTime->greaterThan($now);
                                $isCompleted = $sessionDetails->action_type === 'publish';
                                $isApprovalAwaiting = $sessionDetails->action_type === 'pending';
                                $isDraft = $sessionDetails->action_type === 'draft';
                            @endphp
                            <div class="sec-label">Update Session Status</div>
                            <div class="row">
                                <div class="col-md-10">
                                    <div id="statusOptions">
                                        <div class="status-option selected-upcoming" @if($isUpcoming && !$isApprovalAwaiting && !$isDraft) data-val="upcoming" onclick="selectStatus(this)" @endif >
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Upcoming</div>
                                                <div class="light-text mt-0">Scheduled, not yet started</div>
                                            </div>
                                        </div>
                                        <div class="status-option"  data-val="ongoing" onclick="selectStatus(this)">
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Ongoing</div>
                                                <div class="light-text mt-0">Session is currently in progress</div>
                                            </div>
                                        </div>
                                        <div class="status-option" data-val="completed" onclick="selectStatus(this)">
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Completed</div>
                                                <div class="light-text mt-0">Session ended successfully</div>
                                            </div>
                                        </div>
                                        <div class="status-option" data-val="cancelled" onclick="selectStatus(this)">
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Cancelled</div>
                                                <div class="light-text mt-0">Session was cancelled</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn gen_btn status-save-btn" id="statusSaveBtn" onclick="saveStatus()">
                                        <i class="fi fi-rr-check-circle"></i> Save Status
                                    </button>
                                </div>
                            </div>
                            <div class="fee-card mt-3">
                                <div class="gen-badge breakdown">Your Earnings Breakdown</div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl">Session fee / per member</span>
                                            <span class="fee-val">£50</span>
                                        </div>
                                        <div class="fee-row">
                                            <span class="fee-lbl">Paid registrations</span>
                                            <span class="fee-val" id="fee-paid-count">5 members</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl">Gross collected</span>
                                            <span class="fee-val" id="fee-gross">£250</span>
                                        </div>
                                        <div class="fee-row">
                                            <span class="fee-lbl muted">Platform commission (30%)</span>
                                            <span class="fee-val red" id="fee-commission">− £75</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl muted">Waived fees (1 member)</span>
                                            <span class="fee-val fee-val-muted">£0</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-total-row">
                                            <span class="fee-total-lbl">Your Share (70%)</span>
                                            <span class="fee-total-val" id="fee-total">£175</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="fee-notice">
                                    <i class="fi fi-rr-information fee-notice-icon"></i>
                                    Payment will be processed after session is marked <strong>Completed</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-card mt-4">
                    <div class="card-header card-header-events">
                        <div class="sec-label">Registered Members &amp; Participation</div>
                        <div class="card-header-right">
                            <div class="table-toolbar">
                                <div class="t-search">
                                    <i class="fi fi-rr-search"></i>
                                    <input type="text" placeholder="Search member name or ID…" oninput="filterMembers(this.value)" id="memberSearch"/>
                                </div>
                                <select class="t-filter-sel" onchange="filterByType(this.value)">
                                    <option value="">All Types</option>
                                    <option value="Student">Student</option>
                                    <option value="PhD Applicant">PhD Applicant</option>
                                    <option value="PhD Student">PhD Student</option>
                                    <option value="Postdoctoral Researcher">Postdoctoral Researcher</option>
                                    <option value="Academic Faculty">Academic Faculty</option>
                                    <option value="Research Professional">Research Professional</option>
                                </select>
                                <select class="t-filter-sel" onchange="filterByPayment(this.value)">
                                    <option value="">All Payments</option>
                                    <option value="paid">Paid</option>
                                    <option value="waived">Waived</option>
                                    <option value="pending">Pending</option>
                                </select>
                                <button class="btn gen_btn" onclick="saveAllAttendance()">
                                    <i class="fi fi-rr-check-circle"></i> Save All Changes
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0" id="membersTable">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Member</th>
                                        <th class="text-center">Type</th>
                                        <th class="text-center">Payment</th>
                                        <th class="text-center">Attendance</th>
                                        <th class="text-center">Registered</th>
                                        <th class="text-center">Save</th>
                                    </tr>
                                </thead>
                                <tbody id="membersBody">
                                    <tr data-payment="paid" data-type="Student">
                                        <td><span class="sl-num"></span>01</td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Rahim Hossain</span>
                                                    <span class="light-text mt-0">MEM-00421</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-student">Student</span></td>
                                        <td class="text-center"><span class="gen-badge green">Paid</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-confirmed dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Confirmed <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                            {{-- <select class="att-sel att-confirmed" onchange="styleAttSel(this)" aria-label="Attendance status">
                                                <option value="confirmed" selected>Confirmed</option>
                                                <option value="attended">Attended</option>
                                                <option value="absent">Absent</option>
                                                <option value="pending">Pending</option>
                                            </select> --}}
                                        </td>
                                        <td class="text-center"><span class="light-text">22 Feb 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="paid" data-type="PhD Applicant">
                                        <td><span class="sl-num">02</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Fatema Akter</span>
                                                    <span class="light-text mt-0">MEM-00435</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-phd-applicant">PhD Applicant</span></td>
                                        <td class="text-center"><span class="gen-badge green">Paid</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-confirmed dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Confirmed <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">23 Feb 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="pending" data-type="Student">
                                        <td><span class="sl-num">03</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/al.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Mahbub Khan</span>
                                                    <span class="light-text mt-0">MEM-00448</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-student">Student</span></td>
                                        <td class="text-center"><span class="gen-badge orange">Pending</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-pending dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Pending <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">25 Feb 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="paid" data-type="PhD Student">
                                        <td><span class="sl-num">04</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bb.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Nusrat Islam</span>
                                                    <span class="light-text mt-0">MEM-00461</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-phd-student">PhD Student</span></td>
                                        <td class="text-center"><span class="gen-badge green">Paid</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-confirmed dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Confirmed <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">26 Feb 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="waived" data-type="Academic Faculty">
                                        <td><span class="sl-num">05</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Sabbir Rahman</span>
                                                    <span class="light-text mt-0">MEM-00477</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-faculty">Academic Faculty</span></td>
                                        <td class="text-center"><span class="gen-badge dark-blue">Waived</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-confirmed dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Confirmed <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">28 Feb 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="paid" data-type="Academic Faculty">
                                        <td><span class="sl-num">06</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bt.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Tanvir Ahmed</span>
                                                    <span class="light-text mt-0">MEM-00489</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-faculty">Academic Faculty</span></td>
                                        <td class="text-center"><span class="gen-badge green">Paid</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-confirmed dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Confirmed <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">01 Mar 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="pending" data-type="PhD Applicant">
                                        <td><span class="sl-num">07</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/cc.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Priya Sharma</span>
                                                    <span class="light-text mt-0">MEM-00492</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-phd-applicant">PhD Applicant</span></td>
                                        <td class="text-center"><span class="gen-badge orange">Pending</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-pending dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Pending <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">02 Mar 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="pending" data-type="PhD Student">
                                        <td><span class="sl-num">08</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/pk.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Lamia Khanam</span>
                                                    <span class="light-text mt-0">MEM-00505</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-phd-student">PhD Student</span></td>
                                        <td class="text-center"><span class="gen-badge orange">Pending</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-absent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Absent <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">03 Mar 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="pending" data-type="Postdoctoral Researcher">
                                        <td><span class="sl-num">09</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/es.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Lamia Khanam</span>
                                                    <span class="light-text mt-0">MEM-00505</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-postdoc">Postdoctoral Researcher</span></td>
                                        <td class="text-center"><span class="gen-badge orange">Pending</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-absent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Absent <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">03 Mar 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                    <tr data-payment="pending" data-type="Research Professional">
                                        <td><span class="sl-num">10</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gl.svg') }}" class="img-fluid" alt="Profile">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Lamia Khanam</span>
                                                    <span class="light-text mt-0">MEM-00505</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="gen-badge user-type role-research">Research Professional</span></td>
                                        <td class="text-center"><span class="gen-badge orange">Pending</span></td>
                                        <td class="text-center">
                                            <div class="dropdown badge-drop att-drop">
                                                <div class="gen-badge att-sel att-absent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Absent <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                                    <li><a class="dropdown-item" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="light-text">03 Mar 2026</span></td>
                                        <td class="text-center"><button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)">Save</button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="pagination-bar">
                                <span class="pagination-info">
                                    <span id="visibleCount">8</span> members shown &nbsp;·&nbsp;
                                    <span id="attendedCount" class="table-footer-attended bold_text text-success">0 attended</span>
                                </span>

                                <div class="pagination-controls">
                                    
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
// ── ATTENDANCE DROPDOWN ──
const attMap = {
    confirmed : { cls: 'att-confirmed', label: 'Confirmed' },
    attended  : { cls: 'att-attended',  label: 'Attended'  },
    absent    : { cls: 'att-absent',    label: 'Absent'    },
    pending   : { cls: 'att-pending',   label: 'Pending'   },
};

function setAttStatus(item, val) {
    const toggle = item.closest('.att-drop').querySelector('.att-sel');

    // Remove all old status classes
    toggle.classList.remove('att-confirmed', 'att-attended', 'att-absent', 'att-pending');

    // Apply new class
    toggle.classList.add(attMap[val].cls);

    // Update label text (keep the icon element)
    const icon = toggle.querySelector('.fi');
    toggle.textContent = attMap[val].label + ' ';
    toggle.appendChild(icon);

    // Store value on the element so updateAttendedCount() can read it
    toggle.dataset.val = val;

    updateAttendedCount();
    updateBannerStats();
}

// ── STATUS SELECTOR ──
let currentStatus = 'upcoming';
function selectStatus(el) {
    document.querySelectorAll('.status-option').forEach(o => {
        o.className = 'status-option';
    });
    const val = el.dataset.val;
    el.classList.add('selected-' + val);
    currentStatus = val;
}

function saveStatus() {
    const btn = document.getElementById('statusSaveBtn');
    const note = document.getElementById('statusSavedNote');
    btn.disabled = true;
    btn.innerHTML = '<i class="fi fi-rr-rotate-right" style="animation:spin .7s linear infinite;display:inline-block;"></i> Saving…';
    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fi fi-rr-check-circle"></i> Save Status';
        const labels = { upcoming:'Upcoming', ongoing:'Ongoing', completed:'Completed', cancelled:'Cancelled' };
        const colors  = { upcoming:'var(--primary)', ongoing:'var(--warning)', completed:'var(--success)', cancelled:'var(--accent)' };
        note.innerHTML = `Status set to <strong style="color:${colors[currentStatus]}">${labels[currentStatus]}</strong>`;
        showToast(`Session status updated to "${labels[currentStatus]}"`, 'success');
        if(currentStatus === 'completed') {
        showToast('🎉 Earnings will be processed within 3–5 business days.', 'gold');
        }
    }, 900);
}

// ── FILTER ──
function filterMembers(q) {
    q = q.toLowerCase();
    let vis = 0;
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const name = tr.cells[1] ? tr.cells[1].textContent.toLowerCase() : '';
        const show = name.includes(q);
        tr.style.display = show ? '' : 'none';
        if(show) vis++;
    });
    document.getElementById('visibleCount').textContent = vis;
}
function filterByType(type) {
    let vis = 0;
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const pill = tr.querySelector('.user-type');
        const show = !type || (pill && pill.textContent.trim() === type);
        tr.style.display = show ? '' : 'none';
        if(show) vis++;
    });
    document.getElementById('visibleCount').textContent = vis;
}
function filterByPayment(val) {
    let vis = 0;
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const pay = tr.dataset.payment || '';
        const show = !val || pay === val;
        tr.style.display = show ? '' : 'none';
        if(show) vis++;
    });
    document.getElementById('visibleCount').textContent = vis;
}

// ── BULK SAVE ──
function saveAllAttendance() {
    const rows = document.querySelectorAll('#membersBody tr');
    let count = 0;
    rows.forEach(tr => {
        if (tr.style.display !== 'none') count++;
    });

    document.querySelectorAll('.save-row-btn').forEach(b => {
        b.textContent = 'Saved ✓';
        b.classList.add('saved');
        setTimeout(() => { b.textContent = 'Save'; b.classList.remove('saved'); }, 2500);
    });

    showToast(`Attendance saved for ${count} member${count !== 1 ? 's' : ''}.`, 'success');
    updateAttendedCount();
    updateBannerStats();
}

// ── ROW SAVE ──
function saveRow(btn) {
    btn.textContent = '…';
    btn.disabled = true;
    setTimeout(() => {
        btn.textContent = 'Saved ✓';
        btn.disabled = false;
        btn.classList.add('saved');
        updateAttendedCount();
        updateBannerStats();
        setTimeout(() => { btn.textContent = 'Save'; btn.classList.remove('saved'); }, 3000);
    }, 500);
}

// ── COUNTS (fixed to use data-val instead of select.value) ──
function updateAttendedCount() {
    let att = 0;
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const toggle = tr.querySelector('.att-sel');
        if (toggle && toggle.dataset.val === 'attended') att++;
    });
    document.getElementById('attendedCount').textContent = att + ' attended';
}

function updateBannerStats() {
    const rows = document.querySelectorAll('#membersBody tr');
    let paid = 0;
    rows.forEach(tr => {
        if (tr.dataset.payment === 'paid') paid++;
    });
    const earnings = paid * 50 * 0.7;
    document.getElementById('fee-paid-count').textContent = paid + ' member' + (paid !== 1 ? 's' : '');
    document.getElementById('fee-gross').textContent = '£' + (paid * 50);
    document.getElementById('fee-commission').textContent = '− £' + Math.round(paid * 50 * 0.3);
    document.getElementById('fee-total').textContent = '£' + earnings;
}

// ── TOAST ──
function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type ? ' ' + type : '');
    t.innerHTML = (type === 'success' ? '✓ ' : type === 'gold' ? '💰 ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .3s'; setTimeout(() => t.remove(), 320); }, 3200);
}

// ── PRINT ──
function printSummary() {
    showToast('Print summary generated.', 'success');
    setTimeout(() => window.print(), 400);
}
</script>
@endpush