@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Course @endpush
@push('css')
<style>
/* ── Hero Banner ── */
.hero .hero-content .sec-eyebrow {
    color: var(--accent);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--accent);
}
.hero .hero-content h1 em {
    color: var(--accent);
}
.hero .gen-badge .pulse-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
  flex-shrink: 0;
  animation: pulse 2s infinite;
  margin-right: 5px;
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

/* ── Filter Bar ── */
.filter-bar {
	background: var(--surface);
	border-radius: var(--radius);
	padding: 14px 18px;
	margin-bottom: 20px;
	display: flex;
	align-items: center;
	gap: 10px;
	flex-wrap: wrap;
}
.filter-label {
	font-size: 11px;
	font-weight: 700;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.8px;
	white-space: nowrap;
}
.filter-chip {
	font-size: 12px;
	font-weight: 600;
	padding: 5px 14px;
	border-radius: 20px;
	border: 1.5px solid var(--border);
	background: transparent;
	color: var(--text-muted);
	cursor: pointer;
	transition: all .15s;
	white-space: nowrap;
    display: flex;
}
.filter-chip:hover {
	border-color: var(--primary);
	color: var(--primary);
	background: var(--primary-soft);
}
.filter-chip.active {
	background: var(--primary);
	color: #fff;
	border-color: var(--primary);
}
.filter-chip .fi{
    top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.filter-count-badge {
    background:rgba(255,255,255,0.3);
    border-radius:10px;
    padding:0 6px;
    margin-left:4px;
}
.filter-divider {
	width: 1px;
	height: 20px;
	background: var(--border);
	flex-shrink: 0;
}
.search-box {
	display: flex;
	align-items: center;
	gap: 8px;
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: 8px;
	padding: 5px 12px;
	flex: 1;
	min-width: 180px;
	max-width: 260px;
	transition: border-color .15s;
}
.search-box:focus-within {
	border-color: var(--primary);
}
.search-box i {
	font-size: 13px;
	color: var(--text-muted);
}
.search-box input {
	border: none;
	background: transparent;
	outline: none;
	font-family: var(--font);
	font-size: 12px;
	font-weight: 500;
	color: var(--navy);
	width: 100%;
}
.search-box input::placeholder {
	color: var(--text-muted);
}

/* ============================================================
   DATA CARD (table wrapper)
   ============================================================ */
.data-card .card-header.card-header-courses .card-header-title {
    color: var(--accent);
}
.data-card .card-header.card-header-courses .card-header-title .fi {
    color: var(--accent);
}
.card-header-right { 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}
/* ── Type tabs ── */
.type-tabs {
	display: flex;
	gap: 4px;
}
.type-tab {
	font-size: 12px;
	font-weight: 600;
	padding: 6px 16px;
	border-radius: 8px;
	border: 1.5px solid transparent;
	cursor: pointer;
	transition: all .15s;
	color: var(--text-muted);
	background: transparent;
	font-family: var(--font);
}
.type-tab:hover {
	background: var(--surface-alt);
	color: var(--navy);
}
.type-tab.active {
	background: var(--primary-soft);
	color: var(--primary);
	border-color: rgba(91, 91, 214, 0.2);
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
                                <div class="sec-eyebrow">All Platform Courses</div>
                                <h1>Manage <em>Courses</em></h1>
                                <p class="hero-sub">Track enrolments, monitor completion rates, and oversee all active and draft course curricula across the platform.</p>
                                <div class="hero-badges">
                                <span class="gen-badge green"><span class="pulse-dot"></span>4 Active</span>
                                <span class="gen-badge dark-blue ms-1">138 Total Enrolled</span>
                                <span class="gen-badge orange ms-1">1 Draft</span>
                                <span class="gen-badge green ms-1">94% Completion Rate</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">5</div>
                                        <div class="stat-label">Total Courses</div>
                                        <div class="stat-delta">↑ 2 this month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">4</div>
                                        <div class="stat-label">Active</div>
                                        <div class="stat-delta">↑ Running now</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">1</div>
                                        <div class="stat-label">Draft</div>
                                        <div class="stat-delta">Needs publish</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">138</div>
                                        <div class="stat-label">Enrolled</div>
                                        <div class="stat-delta">94% rate</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Courses Table -->
                <div class="sec-label">
                    All Courses
                </div>
                <!-- Filter Bar -->
                <div class="filter-bar mb-4">
                    <span class="filter-label">Filter:</span>
                    <button class="filter-chip active">All <span class="filter-count-badge">3</span></button>
                    <button class="filter-chip active-green">Active <span class="filter-count-badge">2</span></button>
                    <button class="filter-chip">Draft</button>
                    <button class="filter-chip">Paid</button>
                    <button class="filter-chip">Free</button>
                    <div class="filter-divider"></div>
                    <button class="filter-chip"><i class="fi fi-rr-users d-flex fi-2"></i>In Person</button>
                    <button class="filter-chip"><i class="fi fi-rr-computer d-flex fi-2"></i>Online</button>
                    <div class="filter-divider"></div>
                    <div class="search-box ms-auto">
                        <i class="fi fi-rr-search d-flex"></i>
                        <input type="text" placeholder="Search courses…"/>
                    </div>
                </div>
                <div class="data-card">
                    <div class="card-header card-header-courses">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            Courses List
                            <span class="gen-badge">5 Active</span>
                        </div>
                        <div class="card-header-right">
                            <div class="type-tabs">
                                <button class="type-tab active">All</button>
                                <button class="type-tab">Active</button>
                                <button class="type-tab">Draft</button>
                            </div>
                            <a class="card-header-link ms-3" href="#">Export CSV →</a>
                        </div>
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
                            <!-- Pagination -->
                            <div class="pagination-bar">
                                <span class="pagination-info">Showing <strong>1–3</strong> of <strong>3</strong> courses</span>
                                <div class="pagination-controls">
                                    <button class="page-btn" disabled><i class="fi fi-rr-angle-left d-flex fi-2"></i></button>
                                    <button class="page-btn active">1</button>
                                    <button class="page-btn" disabled><i class="fi fi-rr-angle-right d-flex fi-2"></i></button>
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
    // Filter chip toggle
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.addEventListener('click', () => {
        document.querySelectorAll('.filter-chip').forEach(c => {
            c.classList.remove('active','active-green','active-amber');
            c.style.background = '';
            c.style.color = '';
            c.style.borderColor = '';
        });
        chip.classList.add('active');
        });
    });

    // Type tab toggle
    document.querySelectorAll('.type-tab').forEach(tab => {
        tab.addEventListener('click', () => {
        document.querySelectorAll('.type-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        });
    });
 </script>
@endpush