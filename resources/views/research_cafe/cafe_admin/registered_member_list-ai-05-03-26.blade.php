@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
    :root {
	--bg: #f4f3f8;
	--bg-mid: #ebe9f4;
	--accent: #d4472a;
	--accent-hover: #e05a3a;
	--accent-muted: rgba(212, 71, 42, 0.10);
	--purple: #2d2b55;
	--purple-mid: #3a3870;
	--purple-light: #4a4888;
	--purple-soft: rgba(45, 43, 85, 0.07);
	--text-primary: #1e1c3a;
	--text-secondary: #3d3b68;
	--text-muted: #8886aa;
	--card-bg: #ffffff;
	--card-border: rgba(45, 43, 85, 0.12);
	--hover-bg: rgba(212, 71, 42, 0.04);
	--divider: rgba(45, 43, 85, 0.09);
	--shadow: 0 4px 32px rgba(45, 43, 85, 0.12);
}

/* ── HERO ── */
.hero {
	position: relative;
	z-index: 1;
	overflow: hidden;
	padding: 3.5rem 2rem 2.5rem;
	border-bottom: 1px solid var(--divider);
}

.hero-bg {
	position: absolute;
	inset: 0;
	background: linear-gradient(135deg, rgba(210, 207, 235, 0.85) 0%, rgba(244, 243, 248, 0.75) 100%);
}

.hero-pattern {
	position: absolute;
	top: -40px;
	right: -40px;
	width: 340px;
	height: 340px;
	border-radius: 50%;
	border: 1px solid rgba(45, 43, 85, 0.10);
	box-shadow: 0 0 0 60px rgba(45, 43, 85, 0.03), 0 0 0 120px rgba(45, 43, 85, 0.015);
}

.hero-content {
	position: relative;
	z-index: 1;
	max-width: 1300px;
	margin: 0 auto;
}

.section-label {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	font-family: 'DM Mono', monospace;
	font-size: 11px;
	letter-spacing: 0.12em;
	text-transform: uppercase;
	color: var(--accent);
	margin-bottom: 1rem;
}

.section-label::before {
	content: '';
	display: block;
	width: 20px;
	height: 1px;
	background: var(--accent);
}

.hero h1 {
	font-family: 'Playfair Display', serif;
	font-size: 2.6rem;
	font-weight: 700;
	line-height: 1.15;
	color: var(--text-primary);
	margin-bottom: 0.75rem;
	letter-spacing: -0.02em;
}

.hero h1 em {
	font-style: italic;
	color: var(--accent);
}

.hero-sub {
	font-size: 15px;
	color: var(--text-secondary);
	max-width: 500px;
	line-height: 1.6;
	font-weight: 300;
	margin-bottom: 2rem;
}

.stats-bar {
	display: flex;
	gap: 2.5rem;
	align-items: center;
	flex-wrap: wrap;
}

.stat {
	display: flex;
	flex-direction: column;
	gap: 2px;
}

.stat-num {
	font-family: 'Playfair Display', serif;
	font-size: 1.8rem;
	font-weight: 700;
	color: var(--accent);
	line-height: 1;
}

.stat-label {
	font-size: 11px;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.08em;
	font-weight: 500;
}

.stat-divider {
	width: 1px;
	height: 36px;
	background: var(--divider);
}

/* ── TOOLBAR ── */
.rc-toolbar {
	position: relative;
	z-index: 1;
	padding: 1.5rem 0;
}

.search-wrap {
	position: relative;
}

.search-wrap i {
	position: absolute;
	left: 12px;
	top: 50%;
	transform: translateY(-50%);
	font-size: 13px;
	color: var(--text-muted);
	pointer-events: none;
}

.search-input {
	background: #fff;
	border: 1px solid rgba(45, 43, 85, 0.12);
	border-radius: 8px;
	padding: 8px 14px 8px 36px;
	font-size: 13px;
	font-family: 'Assistant', sans-serif;
	color: var(--text-primary);
	width: 220px;
	outline: none;
	transition: all 0.2s;
}

.search-input::placeholder {
	color: var(--text-muted);
}

.search-input:focus {
	border-color: rgba(212, 71, 42, 0.35);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(212, 71, 42, 0.08);
}

.sort-select {
	background: #fff;
	border: 1px solid rgba(45, 43, 85, 0.10);
	border-radius: 7px;
	padding: 8px 12px;
	font-size: 12px;
	font-family: 'Assistant', sans-serif;
	color: var(--text-secondary);
	outline: none;
	cursor: pointer;
}

.invite-btn {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 8px 16px;
	background: var(--accent);
	border: none;
	border-radius: 8px;
	font-size: 13px;
	font-family: 'Assistant', sans-serif;
	font-weight: 600;
	color: #fff;
	cursor: pointer;
	transition: all 0.2s;
	box-shadow: 0 2px 12px rgba(212, 71, 42, 0.30);
}

.invite-btn:hover {
	background: var(--accent-hover);
	transform: translateY(-1px);
	box-shadow: 0 4px 20px rgba(212, 71, 42, 0.40);
}

.invite-btn i {
	font-size: 13px;
}

.result-info {
	font-size: 13px;
	color: var(--text-muted);
	margin: 0;
}

.result-info strong {
	color: var(--text-secondary);
	font-weight: 500;
}

/* ── TABLE ── */
.table-container {
	background: #fff;
	border: 1px solid var(--card-border);
	border-radius: 16px;
	overflow: hidden;
	box-shadow: var(--shadow);
}

.rc-table {
	width: 100%;
	border-collapse: collapse;
}

.rc-table thead {
	background: linear-gradient(135deg, rgba(45, 43, 85, 0.13) 0%, rgba(45, 43, 85, 0.08) 100%);
	border-bottom: 2px solid rgba(45, 43, 85, 0.18);
}

.rc-table th {
	padding: 16px 20px;
	text-align: left;
	font-family: 'Assistant', sans-serif;
	font-size: 12px;
	font-weight: 800;
	letter-spacing: 0.08em;
	text-transform: uppercase;
	color: var(--purple);
	white-space: nowrap;
	text-shadow: 0 1px 0 rgba(255, 255, 255, 0.6);
}

.rc-table th:first-child {
	padding-left: 24px;
	width: 52px;
}

.rc-table th:last-child {
	text-align: center;
}

.rc-table tbody tr {
	border-bottom: 1px solid var(--divider);
	transition: background 0.2s;
	animation: fadeIn 0.4s ease both;
}

.rc-table tbody tr:last-child {
	border-bottom: none;
}

.rc-table tbody tr:hover {
	background: var(--hover-bg);
}

@keyframes fadeIn {
	from {
		opacity: 0;
		transform: translateY(8px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

.rc-table tbody tr:nth-child(1) {
	animation-delay: 0.05s;
}

.rc-table tbody tr:nth-child(2) {
	animation-delay: 0.10s;
}

.rc-table tbody tr:nth-child(3) {
	animation-delay: 0.15s;
}

.rc-table tbody tr:nth-child(4) {
	animation-delay: 0.20s;
}

.rc-table tbody tr:nth-child(5) {
	animation-delay: 0.25s;
}

.rc-table tbody tr:nth-child(6) {
	animation-delay: 0.30s;
}

.rc-table td {
	padding: 18px 20px;
	vertical-align: middle;
}

.rc-table td:first-child {
	padding-left: 24px;
}

.sl-num {
	font-family: 'DM Mono', monospace;
	font-size: 12px;
	color: var(--text-muted);
	font-weight: 400;
}

/* Avatar */
.avatar {
	width: 42px;
	height: 42px;
	border-radius: 12px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-family: 'Assistant', sans-serif;
	font-size: 16px;
	font-weight: 700;
	color: white;
	position: relative;
	flex-shrink: 0;
	overflow: hidden;
}

.flag-badge {
	position: absolute;
	bottom: -2px;
	right: -2px;
	width: 16px;
	height: 16px;
	border-radius: 4px;
	border: 2px solid #fff;
	font-size: 10px;
	display: flex;
	align-items: center;
	justify-content: center;
	line-height: 1;
	background: #fff;
}

.av-purple {
	background: linear-gradient(135deg, #2d2b55, #4a4888);
}

.av-teal {
	background: linear-gradient(135deg, #1a7a6a, #2a9e8a);
}

.av-rose {
	background: linear-gradient(135deg, #b03020, #d4472a);
}

.av-gold {
	background: linear-gradient(135deg, #3a3870, #5a5898);
}

.av-blue {
	background: linear-gradient(135deg, #1e4480, #3060a8);
}

.av-green {
	background: linear-gradient(135deg, #2a6040, #3a8858);
}

/* Member cell */
.member-name {
	font-family: 'Assistant', sans-serif;
	font-size: 14px;
	font-weight: 600;
	color: var(--text-primary);
	letter-spacing: -0.01em;
}

.member-id {
	font-family: 'Assistant', sans-serif;
	font-size: 11.5px;
	font-weight: 700;
	color: var(--purple);
	background: rgba(45, 43, 85, 0.07);
	border-radius: 5px;
	padding: 2px 7px;
	letter-spacing: 0.06em;
	display: inline-block;
	width: fit-content;
	white-space: nowrap;
}

.uni-name {
	font-size: 13.5px;
	font-weight: 500;
	color: var(--text-secondary);
}

.uni-country {
	font-size: 11.5px;
	color: var(--text-muted);
}

/* Role badge */
.role-badge {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 5px 11px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 500;
	white-space: nowrap;
}

.role-badge .dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	flex-shrink: 0;
}

.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09);
	color: #3a3870;
}

.role-phd-applicant .dot {
	background: #4a4888;
}

.role-phd-student {
	background: rgba(42, 158, 138, 0.10);
	color: #1e7a6a;
}

.role-phd-student .dot {
	background: #2a9e8a;
}

.role-research {
	background: rgba(212, 71, 42, 0.10);
	color: var(--accent);
}

.role-research .dot {
	background: var(--accent);
}

.role-faculty {
	background: rgba(212, 71, 42, 0.09);
	color: #c03020;
}

.role-faculty .dot {
	background: var(--accent);
}

.role-postdoc {
	background: rgba(48, 96, 160, 0.10);
	color: #305898;
}

.role-postdoc .dot {
	background: #3060a0;
}

.role-student {
	background: rgba(64, 112, 64, 0.10);
	color: #3a6e3a;
}

.role-student .dot {
	background: #407040;
}

.join-date {
	font-size: 11.5px;
	color: var(--text-muted);
	margin-top: 4px;
}

/* Email */
.email-addr {
	font-size: 13px;
	color: var(--text-secondary);
	font-family: 'DM Mono', monospace;
	font-weight: 400;
}

.email-addr a {
	color: var(--text-secondary);
	text-decoration: none;
}

.email-addr a:hover {
	color: var(--accent);
}

.last-active {
	font-size: 11.5px;
	color: var(--text-muted);
	display: flex;
	align-items: center;
	gap: 5px;
	margin-top: 3px;
}

.online-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
}

/* Mod toggle */
.mod-toggle {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	padding: 5px 12px 5px 6px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 500;
	cursor: pointer;
	transition: all 0.2s;
	border: 1px solid transparent;
	background: none;
	font-family: 'Assistant', sans-serif;
}

.mod-toggle.yes {
	background: rgba(42, 158, 138, 0.10);
	border-color: rgba(42, 158, 138, 0.25);
	color: #1e7a6a;
}

.mod-toggle.no {
	background: rgba(45, 43, 85, 0.05);
	border-color: rgba(45, 43, 85, 0.09);
	color: var(--text-muted);
}

.mod-toggle:hover {
	border-color: rgba(42, 158, 138, 0.35);
	background: rgba(42, 158, 138, 0.08);
	color: #1e7a6a;
}

.toggle-pip {
	width: 18px;
	height: 18px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 9px;
}

.mod-toggle.yes .toggle-pip {
	background: #2a9e8a;
	color: white;
}

.mod-toggle.no .toggle-pip {
	background: rgba(45, 43, 85, 0.09);
	color: var(--text-muted);
}

/* Action buttons */
.act-btn {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	border: 1px solid transparent;
	background: none;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: all 0.2s;
	color: var(--text-muted);
	font-size: 14px;
}

.act-btn:hover {
	background: rgba(45, 43, 85, 0.06);
	border-color: rgba(45, 43, 85, 0.09);
	color: var(--text-secondary);
}

.act-btn.danger:hover {
	background: rgba(192, 64, 64, 0.08);
	border-color: rgba(192, 64, 64, 0.2);
	color: var(--accent);
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-membership"></i>
                    Registered Members List
                </h6>
            </div>
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero">
                    <div class="hero-bg"></div>
                    <div class="hero-pattern"></div>
                    <div class="hero-content">
                        <div class="section-label">Member Directory</div>
                        <h1>Registered <em>Members</em></h1>
                        <p class="hero-sub">Browse and manage all researchers, academics, and students registered with Research Café across institutions worldwide.</p>
                        <div class="stats-bar">
                            <div class="stat"><span class="stat-num">6</span><span class="stat-label">Total Members</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">5</span><span class="stat-label">Countries</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">6</span><span class="stat-label">User Types</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">0</span><span class="stat-label">Moderators</span></div>
                        </div>
                    </div>
                </div>
                <!-- ── TOOLBAR ── -->
                <div class="rc-toolbar">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <p class="result-info">Showing <strong>6</strong> of <strong>6</strong> members</p>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <div class="search-wrap">
                                <i class="fi fi-rr-search"></i>
                                <input class="search-input" type="text" placeholder="Search members…">
                            </div>
                            <select class="sort-select">
                                <option>Sort by: Join Date</option>
                                <option>Sort by: Name</option>
                                <option>Sort by: Role</option>
                                <option>Sort by: University</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="rc-table">
                            <thead>
                                <tr>
                                <th>#</th>
                                <th>Member</th>
                                <th>University</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Moderator</th>
                                <th style="text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- 1 -->
                                <tr>
                                <td><span class="sl-num">01</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-purple">
                                            M
                                            <div class="flag-badge">🇹🇷</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Mostafijur Rahman</span>
                                            <span class="member-id">26 02 00 07</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">—</span>
                                        <span class="uni-country">🇹🇷 Turkey</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-phd-applicant"><span class="dot"></span>PhD Applicant</div>
                                    <div class="join-date">Joined 01 Mar 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:mostafijur20@gmail.com">mostafijur20@gmail.com</a></div>
                                    <div class="last-active"><span class="online-dot"></span>Active 02 Mar 2026, 6:39 AM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr>
                                <!-- 2 -->
                                <tr>
                                <td><span class="sl-num">02</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-teal">
                                            D
                                            <div class="flag-badge">🇴🇲</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Demo Researcher Account</span>
                                            <span class="member-id">26 06 00 06</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">Demo Institute</span>
                                        <span class="uni-country">🇴🇲 Oman</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-research"><span class="dot"></span>Research Professional</div>
                                    <div class="join-date">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:racitol306@alibto.com">racitol306@alibto.com</a></div>
                                    <div class="last-active">Last seen 25 Feb 2026, 6:16 PM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr>
                                <!-- 3 -->
                                <tr>
                                <td><span class="sl-num">03</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-rose">
                                            D
                                            <div class="flag-badge">🇰🇼</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Demo Teacher Account</span>
                                            <span class="member-id">26 05 00 05</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">Demo University</span>
                                        <span class="uni-country">🇰🇼 Kuwait</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-faculty"><span class="dot"></span>Academic Faculty</div>
                                    <div class="join-date">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:bohiyoj522@alibto.com">bohiyoj522@alibto.com</a></div>
                                    <div class="last-active"><span class="online-dot"></span>Active 03 Mar 2026, 11:40 AM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr>
                                <!-- 4 -->
                                <tr>
                                <td><span class="sl-num">04</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-gold">
                                            D
                                            <div class="flag-badge">🇳🇬</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Demo Post Doc Account</span>
                                            <span class="member-id">26 04 00 04</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">Demo University</span>
                                        <span class="uni-country">🇳🇬 Nigeria</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-postdoc"><span class="dot"></span>Postdoctoral Researcher</div>
                                    <div class="join-date">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:fesotop336@alibto.com">fesotop336@alibto.com</a></div>
                                    <div class="last-active">Last seen 23 Feb 2026, 12:54 AM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr>
                                <!-- 5 -->
                                <tr>
                                <td><span class="sl-num">05</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-blue">
                                            D
                                            <div class="flag-badge">🇬🇧</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Demo PhD Student</span>
                                            <span class="member-id">26 03 00 03</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">Demo University</span>
                                        <span class="uni-country">🇬🇧 United Kingdom</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-phd-student"><span class="dot"></span>PhD Student</div>
                                    <div class="join-date">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:remohah888@alibto.com">remohah888@alibto.com</a></div>
                                    <div class="last-active"><span class="online-dot"></span>Active 03 Mar 2026, 1:38 PM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr>
                                <!-- 6 -->
                                <tr>
                                <td><span class="sl-num">06</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar av-green">
                                            D
                                            <div class="flag-badge">🇧🇩</div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="member-name">Demo Student Account</span>
                                            <span class="member-id">26 01 00 01</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="uni-name">Demo University</span>
                                        <span class="uni-country">🇧🇩 Bangladesh</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="role-badge role-student"><span class="dot"></span>Student</div>
                                    <div class="join-date">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div class="email-addr"><a href="mailto:bejedo7666@alibto.com">bejedo7666@alibto.com</a></div>
                                    <div class="last-active">Last seen 28 Feb 2026, 11:38 PM</div>
                                </td>
                                <td>
                                    <button class="mod-toggle no"><span class="toggle-pip">✗</span>No</button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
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

@endsection 

@push('js')
 <script>
    $(function(){ 

        $(document).on('click', '.delete_member', function () {
            let id = $(this).data('id');
            $('#delete_id').val(id);

            swal({
                title: "Are you sure?",
                text: "This data will be permanently deleted!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }, function (isConfirm) {
                if (isConfirm) {
                    $('#deleteForm').submit(); 
                }
            });
        });

        
        // $('.delete_member').on('click', function(e){
        //     e.preventDefault();
        //     var id = $(this).attr("data-id");
        //     var form_data={
        //         _token: "{{ csrf_token() }}",
        //         delete_id: id,
        //     }

        //     var url = "{{ route('ajax-post', ['name'=>'delete_reg_member']) }}"; 
        //     // var url = "{{ url('delete_reg_member_open') }}"; 
        //     swal({
        //         title: "Are you sure?",
        //         text: "You will not be able to recover this data!",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonClass: "btn-danger",
        //         cancelButtonClass: "btn-info",
        //         confirmButtonText: "Yes, delete!",
        //         cancelButtonText: "No, cancel!", 
        //     }, function(isConfirm){ 
        //         if(isConfirm){
        //             $.post(url ,form_data
        //             ).done(function(res){ 
        //                 pop_up_msg(res.msg);
        //                 window.location.reload(); 
        //             }).fail(function(err){
        //                 pop_up_msg(err_msg(err), 'error');
        //             });
        //         }
        //     }); 
        // });
    });
 </script>
@endpush