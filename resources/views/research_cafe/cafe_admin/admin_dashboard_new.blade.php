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
                                    <span class="bold">Saturday, June 2026</span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-check-circle"></i>
                                    <span class="bold">All systems operational</span>
                                </span>                                
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">2,847</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">38</div>
                                        <div class="stat-label">Communities</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">13</div>
                                        <div class="stat-label">Consultants</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">6</div>
                                        <div class="stat-label">Peers</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">15</div>
                                        <div class="stat-label">Events</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">4</div>
                                        <div class="stat-label">Workshops</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">9</div>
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
                                <div class="summary-count">1250</div>
                                <div class="summary-title">Member Joined</div>
                                <div class="summary-meta">This month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-apps-add d-flex"></i></div>
                            <div>
                                <div class="summary-count">43</div>
                                <div class="summary-title">Event, Course, Workshop</div>
                                <div class="summary-meta">This month</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-network-user d-flex"></i></div>
                            <div>
                                <div class="summary-count">9</div>
                                <div class="summary-title">Community Reached</div>
                                <div class="summary-meta summary-meta-up">Country</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fi fi-rr-tie d-flex"></i></div>
                            <div>
                                <div class="summary-count">5</div>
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
                        <div class="rc-card mb-4">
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
                        <div class="rc-card mb-4">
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
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Registration Fill Rate</span>
                                <span class="light-text">Active events</span>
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
                    <div class="col-lg-8 col-md-6">
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Upcoming Events / Wokshops / Courses</span>
                                <span class="light-text">Next 7 days</span>
                            </div>
                            <div class="rc-card-body p-0 scroll_bar">
                                <div class="list-rows">
                                    <div class="list-row d-block event">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="event-item">
                                                    <div class="date">
                                                        <div class="month">May</div>
                                                        <div class="day">17</div>
                                                    </div>
                                                    <div class="info">
                                                        <div class="bold-line-sm">Research Methods Workshop</div>
                                                        <div class="icon-text">
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i>
                                                                London, UK
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-users"></i>
                                                                184 registered
                                                            </span>
                                                            <span class="item">
                                                                <i class="fi fi-rr-pound"></i>
                                                                £45 · £90
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <span class="gen-badge red">Live</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="list-row d-block workshop">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Course / Workshop - Approval Awaiting</span>
                                <span class="light-text">Lorem, ipsum dolor</span>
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
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

</script>
@endpush
