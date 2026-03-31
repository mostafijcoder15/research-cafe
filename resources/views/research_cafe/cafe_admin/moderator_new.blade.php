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
.hero .hero-stats {
	display: flex;
	gap: 12px;
	flex-shrink: 0;
}
.hero .stat-card {
	background: rgba(255, 255, 255, 0.78);
	backdrop-filter: blur(10px);
	border: 1px solid rgba(91, 91, 214, 0.15);
	border-radius: 12px;
	box-shadow: 0 2px 18px rgba(91, 91, 214, 0.08);
	padding: 16px 20px;
	min-width: 110px;
	text-align: center;
}
.hero .stat-value {
	font-size: 26px;
	font-weight: 800;
	color: #1e1b3a;
	line-height: 1;
}
.hero .stat-value-warn {
	color: #c97a10;
}
.hero .stat-label {
	font-size: 10px;
	font-weight: 700;
	color: #6b689a;
	text-transform: uppercase;
	letter-spacing: 0.8px;
	margin-top: 5px;
}
.hero .stat-delta {
	font-size: 11px;
	font-weight: 600;
	color: #2e9e61;
	margin-top: 3px;
}
.hero .stat-delta-warn {
	color: #c97a10;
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
    color: var(--accent);
}
.data-card .card-header.card-header-events .card-header-title .fi {
    color: var(--primary);
}
.data-card .card-header.card-header-workshops .card-header-title .fi {
    color: var(--success);
}
.data-card .card-header.card-header-courses .card-header-title .fi {
    color: var(--accent);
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
}
.bar-fill-high {
	background: linear-gradient(90deg, #c0392b, #e04e3f);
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
                                <h1>Manage Your <em>Platform</em></h1>
                                <p class="hero-sub">Oversee all events, workshops, and courses. Review registrations, approve submissions, and monitor engagement across the platform.</p>
                                <div class="hero-badges">
                                <span class="gen-badge green"><span class="pulse-dot"></span>3 Live Events</span>
                                <span class="gen-badge dark-blue ms-1">142 Registrations Today</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">24</div>
                                        <div class="stat-label">Total Events</div>
                                        <div class="stat-delta">↑ 4 this week</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">1.2k</div>
                                        <div class="stat-label">Registered</div>
                                        <div class="stat-delta">↑ 8.4%</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">87%</div>
                                        <div class="stat-label">Attendance</div>
                                        <div class="stat-delta stat-delta-warn">↓ 2.1%</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">2</div>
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
                <div class="row mb-4 g-3">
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
                </div>
                <!-- Summary Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-indigo"><i class="fi fi-rr-calendar d-flex"></i></div>
                            <div>
                                <div class="summary-count">12</div>
                                <div class="summary-title">Active Events</div>
                                <div class="summary-meta summary-meta-up">
                                <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i>4 this month
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-crimson"><i class="fi fi-rr-book-open-cover d-flex"></i></div>
                            <div>
                                <div class="summary-count">6</div>
                                <div class="summary-title">Workshops Running</div>
                                <div class="summary-meta summary-meta-warn">
                                <i class="fi fi-rr-exclamation d-flex summary-meta-icon"></i>2 near capacity
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-green"><i class="fi fi-rr-graduation-cap d-flex"></i></div>
                            <div>
                                <div class="summary-count">8</div>
                                <div class="summary-title">Active Courses</div>
                                <div class="summary-meta summary-meta-up">
                                <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i>94% completion rate
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-amber"><i class="fi fi-rr-calendar-clock d-flex"></i></div>
                            <div>
                                <div class="summary-count">7</div>
                                <div class="summary-title">Events This Week</div>
                                <div class="summary-meta summary-meta-up">
                                <i class="fi fi-rr-angle-up d-flex summary-meta-icon"></i>3 upcoming today
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Capacity Overview -->
                <div class="sec-label">
                    Capacity Overview
                </div>
                <div class="row mb-4 g-3">
                    <div class="col-lg-3 col-md-6">
                        <div class="cap-card">
                            <div class="cap-title">4th Event Sample</div>
                            <div class="cap-sub">In Person · 10 Mar 2026</div>
                            <div class="cap-numbers">
                                <span class="cap-count">38 <span class="cap-count-unit">/ 50</span></span>
                                <span class="cap-pct-indigo">76%</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:76%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="cap-card">
                            <div class="cap-title">Research Methods Symposium</div>
                            <div class="cap-sub">Online · 22 Mar 2026</div>
                            <div class="cap-numbers">
                                <span class="cap-count">89 <span class="cap-count-unit">/ 100</span></span>
                                <span class="cap-pct-crimson">89%</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill bar-fill-high" style="width:89%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="cap-card">
                            <div class="cap-title">Qualitative Methods Workshop</div>
                            <div class="cap-sub">Online · 15 Mar 2026</div>
                            <div class="cap-numbers">
                                <span class="cap-count">22 <span class="cap-count-unit">/ 30</span></span>
                                <span class="cap-pct-indigo">73%</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:73%"></div>
                            </div>
                        </div>
                    </div>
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
                    </div>
                </div>
                <div class="sec-label">
                    Manage Events
                </div>
                <div class="data-card mb-4">
                    <div class="card-header card-header-events">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            All Events
                            <span class="gen-badge">12 Active</span>
                        </div>
                        <a class="card-header-link" href="javascript:void()">View all →</a>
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
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="sl-num">01</span></td>
                                        <td>
                                            <span class="theme-bold">4th Event Sample</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-marker"></i>
                                                    Dhaka, Bangladesh
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-users"></i>
                                                    In Person
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            10 Mar 2026
                                            <span class="light-text d-block">3:00 PM</span>
                                        </td>
                                        <td>
                                            Dr. Tariq Hassan
                                            <br>
                                            <span class="gen-badge mt-1">Member</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 35.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">38 / 50</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:76%"></div></div>
                                                <span class="reg-pct-muted">76% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">02</span></td>
                                        <td>
                                            <span class="theme-bold">Research Methods Symposium</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-marker"></i>
                                                    London, UK
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-pending"></i>
                                                    3 hours
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            22 Mar 2026
                                            <span class="light-text d-block">10:00 AM</span>
                                        </td>
                                        <td>
                                            Student Research Community
                                            <br>
                                            <span class="gen-badge mt-1">Organisation</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge orange mb-1">Free</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">89 / 100</div>
                                                <div class="bar-track"><div class="bar-fill bar-fill-high" style="width:89%"></div></div>
                                                <span class="reg-pct-muted">89% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">03</span></td>
                                        <td>
                                            <span class="theme-bold">Annual Academic Conference</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-marker"></i>
                                                    Edinburgh, UK
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-users"></i>
                                                    In Person
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            05 Apr 2026
                                            <span class="light-text d-block">9:00 AM</span>
                                        </td>
                                        <td>
                                            Dr. Fiona Reid
                                            <br>
                                            <span class="gen-badge mt-1">Member</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 120.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">14 / 200</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:7%"></div></div>
                                                <span class="reg-pct-muted">7% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge orange">Draft</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="sec-label">
                    Manage Workshops
                </div>
                <div class="data-card mb-4">
                    <div class="card-header card-header-workshops">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            All Workshops
                            <span class="gen-badge">6 Running</span>
                        </div>
                        <a class="card-header-link" href="javascript:void()">View all →</a>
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
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="sl-num">01</span></td>
                                        <td>
                                            <span class="theme-bold">Qualitative Research Methods</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-pending"></i>
                                                    3 hours
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            15 Mar 2026
                                            <span class="light-text d-block">2:00 PM</span>
                                        </td>
                                        <td>
                                            Dr. Priya Mehta
                                            <br>
                                            <span class="gen-badge mt-1">Member</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 35.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">22 / 30</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:73%"></div></div>
                                                <span class="reg-pct-muted">73% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">No more Workshops available — <a href="#">Create one</a></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="sec-label">
                    Manage Courses
                </div>
                <div class="data-card mb-4">
                    <div class="card-header card-header-courses">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            All Courses
                            <span class="gen-badge">5 Active</span>
                        </div>
                        <a class="card-header-link" href="javascript:void()">View all →</a>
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
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="sl-num">01</span></td>
                                        <td>
                                            <span class="theme-bold">Introduction to Academic Research</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-pending"></i>
                                                    3 hours
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            01 Apr 2026
                                            <span class="light-text d-block">9:00 AM</span>
                                        </td>
                                        <td>
                                            Student Research Community
                                            <br>
                                            <span class="gen-badge mt-1">Organisation</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 85.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">41 / 60</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:68%"></div></div>
                                                <span class="reg-pct-muted">68% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">02</span></td>
                                        <td>
                                            <span class="theme-bold">Data Analysis with SPSS & R</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-pending"></i>
                                                    3 hours
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            08 Apr 2026
                                            <span class="light-text d-block">11:00 AM</span>
                                        </td>
                                        <td>
                                            Dr. James Okonkwo
                                            <br>
                                            <span class="gen-badge mt-1">Member</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 110.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">57 / 60</div>
                                                <div class="bar-track"><div class="bar-fill bar-fill-high" style="width:95%"></div></div>
                                                <span class="reg-pct-muted">95% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">03</span></td>
                                        <td>
                                            <span class="theme-bold">Academic Writing & Publishing Skills</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-marker"></i>
                                                    London, UK
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            05 Apr 2026
                                            <span class="light-text d-block">9:00 AM</span>
                                        </td>
                                        <td>
                                            Dr. Marcus Webb
                                            <br>
                                            <span class="gen-badge mt-1">Member</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge dark-blue mb-1">Free</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">28 / 40</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:70%"></div></div>
                                                <span class="reg-pct-muted">70% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge green">Active</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">04</span></td>
                                        <td>
                                            <span class="theme-bold">Ethics in Social Science Research</span>
                                            <div class="icon-text">
                                                <span class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </span>
                                                <span class="item">
                                                    <i class="fi fi-rr-pending"></i>
                                                    3 hours
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            20 Apr 2026
                                            <span class="light-text d-block">10:00 AM</span>
                                        </td>
                                        <td>
                                            Student Research Community
                                            <br>
                                            <span class="gen-badge mt-1">Organisation</span>
                                        </td>
                                        <td>
                                            <span class="gen-badge green mb-1">Paid</span>
                                            <br>
                                            <span class="admission-price">£ 65.00</span>
                                        </td>
                                        <td>
                                            <div class="reg-bar">
                                                <div class="reg-label">12 / 50</div>
                                                <div class="bar-track"><div class="bar-fill" style="width:40%"></div></div>
                                                <span class="reg-pct-muted">40% full</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="gen-badge orange">Draft</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="View">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Edit">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </a>
                                                <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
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
</div>
@endsection