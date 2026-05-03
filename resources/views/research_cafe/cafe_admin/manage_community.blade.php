@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Community @endpush
@push('css')
<style>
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
	color: #50519e;
    border-color: #b2acc9;
    background: #afaad659;
}
.filter-chip.active {
	border-color: #b2acc9;
    background: #afaad659;
    color: #50519e;
}
.filter-chip .fi{
    top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.filter-count-badge {
    background:#fff;
    border-radius:10px;
    padding:0 6px;
    margin-left:4px;
    color: #50519e;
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
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Manage Community</div>
                                <h1>Manage All <em>Communities</em></h1>
                                <p class="hero-sub">Oversee country and campus communities across Research Café — approve new communities, track members and events, and keep your network thriving.</p>
                                
                                <div class="hero-badges">
                                    <span class="gen-badge">Country</span>
                                    <span class="gen-badge ms-1">Campus</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">7</div>
                                        <div class="stat-label">Communities</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">5</div>
                                        <div class="stat-label">Active</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">679</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">1</div>
                                        <div class="stat-label">Pending</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Summary Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-indigo"><i class="fi fi-rr-calendar d-flex"></i></div>
                            <div>
                                <div class="summary-count">7</div>
                                <div class="summary-title">Total Communities</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-crimson"><i class="fi fi-rr-book-open-cover d-flex"></i></div>
                            <div>
                                <div class="summary-count">5</div>
                                <div class="summary-title">Active</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-green"><i class="fi fi-rr-graduation-cap d-flex"></i></div>
                            <div>
                                <div class="summary-count">1</div>
                                <div class="summary-title">Pending Review</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon summary-icon-amber"><i class="fi fi-rr-calendar-clock d-flex"></i></div>
                            <div>
                                <div class="summary-count">679</div>
                                <div class="summary-title">Total Members</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Community Table -->
                <div class="sec-label">
                    <div class="row">
                        <div class="col-md-8"> 
                            All Communities 
                        </div>
                        <div class="col-md-4 text-end pe-0">
                            <a href="" type="button" class="btn gen_btn">Create New Communitiy</a>
                        </div> 
                    </div>
                </div>
                <!-- Filter Bar -->
                <div class="filter-bar mb-4">
                    <span class="filter-label">Filter:</span>
                    <button class="filter-chip active filter_section" data-status="all">All</button>
                    <button class="filter-chip active-green filter_section" data-status="publish">Active</button>
                    <button class="filter-chip filter_section" data-status="draft">Draft</button>
                    <button class="filter-chip filter_section" data-status="paid">Paid</button>
                    <button class="filter-chip filter_section" data-status="free">Free</button>
                    <div class="filter-divider"></div>
                    <button class="filter-chip filter_section" data-status="in_person"><i class="fi fi-rr-users d-flex fi-2"></i>In Person</button>
                    <button class="filter-chip filter_section" data-status="online"><i class="fi fi-rr-computer d-flex fi-2"></i>Online</button>
                    <div class="filter-divider"></div>
                    <div class="search-box ms-auto">
                        <i class="fi fi-rr-search d-flex"></i>
                        <input type="text" class="search_section" placeholder="Search communities…"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')

@endpush
