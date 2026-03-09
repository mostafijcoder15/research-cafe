@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
:root {
	--bg: #edeaf4;
	--surface: #ffffff;
	--surface-alt: #f4f2fb;
	--navy: #1e1b3a;
	--navy-mid: #2d2a52;
	--primary: #5b5bd6;
	--primary-light: #7c7ce8;
	--primary-soft: #eaeaf9;
	--accent: #c0392b;
	--accent-light: #e04e3f;
	--accent-soft: #fdecea;
	--text: #1e1b3a;
	--text-muted: #7a779a;
	--border: #e0dcf2;
	--success: #2e9e61;
	--success-soft: #e4f7ee;
	--warning: #c97a10;
	--warning-soft: #fef4e4;
	--tag-bg: #eaeaf9;
	--tag-color: #4444aa;
	--radius: 12px;
	--radius-sm: 8px;
	--font: 'Assistant', sans-serif;
}

/* ── HERO ── */
.hero {
	position: relative;
	overflow: hidden;
	padding: 44px 0 36px;
	border-bottom: 1px solid var(--border);
    border-radius: var(--radius);
}

.hero-bg {
	position: absolute;
	inset: 0;
	background:
		radial-gradient(ellipse 55% 80% at -5% 40%, rgba(91, 91, 214, 0.13) 0%, transparent 55%),
		radial-gradient(ellipse 50% 70% at 105% 50%, rgba(192, 57, 43, 0.08) 0%, transparent 55%),
		radial-gradient(ellipse 60% 50% at 50% 115%, rgba(91, 91, 214, 0.10) 0%, transparent 55%),
		linear-gradient(145deg, #f8f6ff 0%, #f0edfb 40%, #e8e4f7 70%, #ede9f8 100%);
}

.hero-dots {
	position: absolute;
	inset: 0;
	background-image: radial-gradient(circle, rgba(91, 91, 214, 0.18) 1px, transparent 1px);
	background-size: 28px 28px;
	-webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
	mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
}

.hero-stripes {
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 280px;
    background: repeating-linear-gradient(
        -55deg, transparent, transparent 18px,
        rgba(91,91,214,0.04) 18px, rgba(91,91,214,0.04) 20px
    );
}

.hero-blob-purple {
	position: absolute;
	top: -40px;
	right: 120px;
	width: 480px;
	height: 480px;
	filter: blur(48px);
	background: radial-gradient(circle, rgba(91, 91, 214, 0.18) 0%, transparent 65%);
	pointer-events: none;
}

.hero-blob-crimson {
	position: absolute;
	bottom: -60px;
	right: -20px;
	width: 280px;
	height: 280px;
	filter: blur(36px);
	background: radial-gradient(circle, rgba(192, 57, 43, 0.12) 0%, transparent 65%);
	pointer-events: none;
}

.hero-content {
	position: relative;
	z-index: 1;
}

.hero-rule {
	height: 3px;
	background: linear-gradient(to right, transparent 0%, rgba(91, 91, 214, 0.25) 25%, rgba(139, 92, 246, 0.2) 50%, rgba(192, 57, 43, 0.18) 75%, transparent 100%);
	position: absolute;
	bottom: 0;
	left: 0;
	right: 0;
}

.sec-eyebrow {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	font-size: 11px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 2px;
	color: var(--accent);
	margin-bottom: 14px;
}

.sec-eyebrow::before {
	content: '';
	display: block;
	width: 20px;
	height: 2px;
	background: var(--accent);
	border-radius: 2px;
}

.hero h1 {
	font-size: 34px;
	font-weight: 800;
	line-height: 1.15;
	color: var(--navy);
	margin-bottom: 10px;
}

.hero h1 em {
	font-style: italic;
	color: var(--accent);
}

.hero-sub {
	font-size: 15px;
	font-weight: 300;
	color: #4e4b6e;
	max-width: 520px;
	line-height: 1.65;
	margin-bottom: 28px;
}

.stats-glass {
	display: inline-flex;
	align-items: center;
	background: rgba(255, 255, 255, 0.78);
	backdrop-filter: blur(10px);
	border: 1px solid rgba(91, 91, 214, 0.15);
	border-radius: 12px;
	box-shadow: 0 2px 18px rgba(91, 91, 214, 0.08);
	overflow: hidden;
}

.stat-item {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 2px;
	padding: 14px 28px;
	border-right: 1px solid var(--border);
}

.stat-item:last-child {
	border-right: none;
}

.stat-value {
	font-size: 20px;
	font-weight: 800;
	color: var(--navy);
	line-height: 1;
}

.stat-label {
	font-size: 10px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.8px;
	color: #6b689a;
}

/* ── TABLE CARD ── */
.table-card {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
}

.table-card .table-responsive{
    overflow-x: unset;
}

.table-card table {
	width: 100%;
}

.table-card thead {
	background: #c5c5c559;
	border-bottom: 2px solid var(--border);
}

.table-card th {
	padding: 14px 18px;
	text-align: left;
	font-size: 10px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 1.2px;
	color: var(--navy);
	white-space: nowrap;
	border: none;
}

.table-card th:first-child {
	padding-left: 24px;
	width: 50px;
}

.table-card th:last-child {
	text-align: center;
}

.table-card tbody tr {
	border-bottom: 1px solid var(--border);
	transition: background 0.18s;
	animation: rowIn 0.35s ease both;
}

.table-card tbody tr:last-child {
	border-bottom: none;
}

.table-card tbody tr:nth-child(1) {
	animation-delay: 0.05s;
}

.table-card tbody tr:nth-child(2) {
	animation-delay: 0.10s;
}

.table-card tbody tr:nth-child(3) {
	animation-delay: 0.15s;
}

.table-card tbody tr:nth-child(4) {
	animation-delay: 0.20s;
}

.table-card tbody tr:nth-child(5) {
	animation-delay: 0.25s;
}

.table-card tbody tr:nth-child(6) {
	animation-delay: 0.30s;
}

.table-card td {
	padding: 16px 18px;
	vertical-align: middle;
	border: none;
    font-size: 13px;
    font-weight: 400;
}

.table-card td:first-child {
	padding-left: 24px;
}

@keyframes rowIn {
	from {
		opacity: 0;
		transform: translateY(6px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

@keyframes pulse {

	0%,
	100% {
		opacity: 1;
	}

	50% {
		opacity: 0.35;
	}
}

.sl-num {
	font-size: 11px;
	font-weight: 700;
	color: var(--text-muted);
	font-variant-numeric: tabular-nums;
}

/* Member cell */
.member-cell {
	display: flex;
	align-items: center;
	gap: 13px;
}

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
.avatar img{
    border-radius: 6px;
}
.theme-bold {
	font-size: 14px;
	font-weight: 600;
	color: var(--navy);
	letter-spacing: -0.01em;
}
.uni-country .avatar{
    width: 22px;
    height: 22px;
    border-radius: 4px;
    display: flex;
}
.uni-country .avatar img{
    border-radius: 4px;
    top: 2px;
    position: relative;
}
.gen-bdg-bold {
	font-size: 11px;
	font-weight: 700;
	color: var(--primary);
	background: rgba(45, 43, 85, 0.07);
	border-radius: 5px;
	padding: 4px 10px;
	letter-spacing: 0.06em;
	display: inline-block;
	width: fit-content;
	white-space: nowrap;
}
.light-text{
    font-size: 12.5px;
    color: #8886aa;
    margin-top: 4px;
}
.gen-badge {
	display: inline-flex;
	align-items: center;
	padding: 3px 10px;
	border-radius: 4px;
	font-size: 12px;
	font-weight: 400;
	white-space: nowrap;
    background: #e5e4f2;
}
.gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.gen-badge.role-faculty {
	background: var(--warning-soft);
    color: var(--warning);
}
.gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
}
.online-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}
.gen-badge.yes {
	background: rgba(42, 158, 138, 0.10);
	border-color: rgba(42, 158, 138, 0.25);
	color: #1e7a6a;
}
.gen-badge.no {
    background: rgba(212, 71, 42, 0.09);
    border-color: rgba(212, 71, 42, 0.25);
    color: #d4472a;
}

/* Actions */
.act-btn {
	width: 32px;
	height: 32px;
	border-radius: var(--radius-sm);
	border: 1px solid transparent;
	background: none;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: all 0.18s;
	color: var(--text-muted);
	font-size: 15px;
}

.act-btn:hover {
	background: var(--primary-soft);
	border-color: rgba(91, 91, 214, 0.2);
	color: var(--primary);
}

.act-btn.danger:hover {
	background: var(--accent-soft);
	border-color: rgba(192, 57, 43, 0.2);
	color: var(--accent);
}

/* Pagination */
.table-pagination {
	border-top: 1px solid var(--border);
	background: #c5c5c559;
	padding: 14px 24px;
}

.page-info {
	font-size: 12px;
	color: var(--text-muted);
	font-weight: 500;
}

.page-btn {
	width: 30px;
	height: 30px;
	border-radius: var(--radius-sm);
	border: 1px solid var(--border);
	background: var(--surface);
	font-size: 12px;
	font-weight: 600;
	font-family: var(--font);
	color: var(--text-muted);
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: all 0.18s;
	padding: 0;
}

.page-btn:hover {
	background: var(--primary-soft);
	color: var(--primary);
	border-color: rgba(91, 91, 214, 0.2);
}

.page-btn.active {
	background: var(--primary-soft);
	border-color: rgba(91, 91, 214, 0.3);
	color: var(--primary);
}

.page-btn i {
	font-size: 11px;
}

/* Section label */
.sec-label {
	display: flex;
	align-items: center;
	gap: 10px;
	font-size: 12px;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--navy);
	margin-bottom: 14px;
}

.sec-label::before {
	content: '';
	width: 3px;
	height: 16px;
	background: var(--accent);
	border-radius: 2px;
	flex-shrink: 0;
}

.sec-label::after {
	content: '';
	flex: 1;
	height: 1px;
	background: var(--border);
}

/* Search & sort */
.search-wrap {
	position: relative;
}

.search-wrap i {
	position: absolute;
	left: 11px;
	top: 50%;
	transform: translateY(-50%);
	font-size: 13px;
	color: var(--text-muted);
	pointer-events: none;
}

.search-input {
	background: var(--surface);
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 8px 14px 8px 34px;
	font-size: 13px;
	font-weight: 500;
	font-family: var(--font);
	color: var(--text);
	width: 220px;
	outline: none;
	transition: all 0.2s;
}

.search-input::placeholder {
	color: var(--text-muted);
}

.search-input:focus {
	border-color: var(--primary);
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.1);
}

.sort-select {
	background: var(--surface);
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 8px 12px;
	font-size: 12px;
	font-weight: 600;
	font-family: var(--font);
	color: #5a5780;
	outline: none;
	cursor: pointer;
}

.result-count {
	font-size: 13px;
	color: var(--text-muted);
}

.result-count strong {
	color: var(--navy);
	font-weight: 700;
}

/* Responsive */
@media (max-width: 768px) {
	.header-nav .header-tab span {
		display: none;
	}

	.stats-glass {
		flex-wrap: wrap;
	}

	.stat-item {
		padding: 10px 18px;
	}
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="sec-eyebrow">Member Directory</div>
                        <h1>Registered <em>Members</em></h1>
                        <p class="hero-sub">Browse and manage all researchers, academics, and students registered with Research Café across institutions worldwide.</p>
                        <div class="stats-glass">
                            <div class="stat-item">
                                <span class="stat-value">6</span>
                                <span class="stat-label">Total Members</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">5</span>
                                <span class="stat-label">Countries</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">6</span>
                                <span class="stat-label">User Types</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">0</span>
                                <span class="stat-label">Moderators</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- ── TOOLBAR ── -->
                <div class="pt-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <p class="result-count mb-0">Showing <strong>6</strong> of <strong>6</strong> members</p>
                        <div class="d-flex align-items-center gap-2">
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
                <!-- ── MAIN ── -->
                <div class="py-3 pb-5">
                    <div class="sec-label">All Members</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Member</th>
                                    <th>University / Institution</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Moderator</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- 1 -->
                                <tr>
                                    <td><span class="sl-num">01</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Mostafijur Rahman</span>
                                                <span class="gen-bdg-bold">2502-1008-02</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">—</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar"> 
                                                    <img src="{{ asset('assets/img/flags/4x3/tr.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Turkey</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-applicant">PhD Applicant</div>
                                        <div class="light-text">Joined 01 Mar 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <div class="light-text"><span class="online-dot"></span>Active 30 Dec 2024 1:11 AM</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge no">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 2 -->
                                <tr>
                                    <td><span class="sl-num">02</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Researcher Account</span>
                                                <span class="gen-bdg-bold">26 06 00 06</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo Institute</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/om.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Oman</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-research"><span class="role-dot"></span>Research Professional</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 25 Feb 2026, 6:16 PM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge no">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 3 -->
                                <tr>
                                    <td><span class="sl-num">03</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Teacher Account</span>
                                                <span class="gen-bdg-bold">26 05 00 05</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/kw.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Kuwait</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-faculty"><span class="role-dot"></span>Academic Faculty</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 11:40 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge no">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 4 -->
                                <tr>
                                    <td><span class="sl-num">04</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/pk.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Post Doc Account</span>
                                                <span class="gen-bdg-bold">26 04 00 04</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/ng.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Nigeria</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-postdoc"><span class="role-dot"></span>Postdoctoral Researcher</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 23 Feb 2026, 12:54 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge yes">Yes</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 5 -->
                                <tr>
                                    <td><span class="sl-num">05</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo PhD Student</span>
                                                <span class="gen-bdg-bold">26 03 00 03</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">United Kingdom</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-student"><span class="role-dot"></span>PhD Student</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 1:38 PM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge no">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 6 -->
                                <tr>
                                    <td><span class="sl-num">06</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Student Account</span>
                                                <span class="gen-bdg-bold">26 01 00 01</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Bangladesh</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-student"><span class="role-dot"></span>Student</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 23 Feb 2026, 9:22 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge yes">Yes</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- PAGINATION -->
                        <div class="table-pagination d-flex align-items-center justify-content-between">
                            <span class="page-info">Showing 1–6 of 6 members</span>
                            <div class="d-flex gap-1">
                                <button class="page-btn"><i class="fi fi-rr-angle-left"></i></button>
                                <button class="page-btn active">1</button>
                                <button class="page-btn"><i class="fi fi-rr-angle-right"></i></button>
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