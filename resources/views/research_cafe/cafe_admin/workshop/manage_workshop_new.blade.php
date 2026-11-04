@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Workshop @endpush
@push('css')
<style>
/* ── Hero Banner ── */
.hero .hero-content .sec-eyebrow {
    color: var(--success);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--success);
}
.hero .hero-content h1 em {
    color: var(--success);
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

/* ============================================================
   DATA CARD (table wrapper)
   ============================================================ */
.data-card .card-header.card-header-workshops .card-header-title {
    color: var(--success);
}
.data-card .card-header.card-header-workshops .card-header-title .fi {
    color: var(--success);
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
/* Workshop list — horizontal scroll */
.table-card .manage-workshop-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.table-card .manage-workshop-table {
    min-width: 1280px;
    width: 100%;
    table-layout: auto;
}
.table-card .manage-workshop-table th.col-workshop-title,
.table-card .manage-workshop-table td.col-workshop-title {
    min-width: 340px;
    max-width: 420px;
    padding-right: 16px;
}
.table-card .manage-workshop-table td.col-workshop-title .icon-text {
    flex-wrap: wrap;
}
.table-card .manage-workshop-table td.col-workshop-title a.bold_text {
    white-space: normal;
    word-break: break-word;
    line-height: 1.4;
}
.table-card .manage-workshop-table th,
.table-card .manage-workshop-table td {
    padding-top: 14px;
    padding-bottom: 14px;
    vertical-align: top;
}
.table-card .manage-workshop-table th.col-datetime,
.table-card .manage-workshop-table td.ws-datetime-cell {
    min-width: 220px;
    padding-right: 20px;
}
/* Workshop list — dual timezone (member vs admin) */
.ws-datetime-cell .ws-datetime-stack {
    display: flex;
    flex-direction: column;
    gap: 3px;
    line-height: 1.3;
}
.ws-datetime-cell .ws-session-date {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 4px 6px;
}
.ws-datetime-cell .ws-date-text {
    font-weight: 600;
    font-size: 13px;
    color: var(--navy, #1e1b3a);
    white-space: nowrap;
}
.ws-datetime-cell .ws-tz-label {
    font-weight: 600;
    font-size: 11px;
    color: var(--primary, #5b5bd6);
    white-space: nowrap;
}
.ws-datetime-cell .ws-time-host {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--navy, #1e1b3a);
    white-space: nowrap;
}
.ws-datetime-cell .ws-time-admin {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #d97706;
    white-space: nowrap;
}
.ws-datetime-cell .ws-datetime-badges {
    margin-top: 8px;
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
	transform-origin: left center;
	animation: barFill .8s ease-out both;
    transition: width 0.6s ease;
}
  
.bar-fill-low {
    background: linear-gradient(90deg, #e74c3c, #ff6b6b);
}

.bar-fill-mid {
    background: linear-gradient(90deg, #f39c12, #f1c40f);
}

.bar-fill-high {
    background: linear-gradient(90deg, #2ecc71, #27ae60);
}
@keyframes barFill {
	from {
		transform: scaleX(0);
	}
	to {
		transform: scaleX(1);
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
                                <div class="sec-eyebrow">All Platform Workshops</div>
                                <h1>Manage Workshops</h1>
                                <p class="hero-sub">Oversee workshop sessions, track participant registrations, and manage capacity across all running series.</p>
                                <div class="hero-badges"> 
                                    @if($liveEventCount > 0)
                                        <span class="gen-badge green">
                                            <span class="pulse-dot"></span>
                                            {{ $liveEventCount }} Running Now
                                        </span>
                                    @endif
                                    {{-- <span class="gen-badge dark-blue ms-1">6 Total Running</span>
                                    <span class="gen-badge orange ms-1">2 Near Capacity</span> --}}
                                    {{-- @if($todayRegisteredMemberCount > 0)
                                        <span class="gen-badge dark-blue ms-1">{{ $todayRegisteredMemberCount }} Registrations Today</span>
                                    @endif
                                    @if($draftEventCount > 0)
                                        <span class="gen-badge orange ms-1">{{ $draftEventCount }} Awaiting Approval</span>
                                    @endif --}}
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{$allEventCount}}</div>
                                        <div class="stat-label">Workshops</div>
                                        <div class="stat-delta">Running</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $registeredMemberCount }}</div>
                                        <div class="stat-label">Registered</div>
                                        <div class="stat-delta">Total</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{$activeEventCount ?? 0}}</div>
                                        <div class="stat-label">Active</div>
                                        <div class="stat-delta">Running</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">{{$draftEventCount ?? 0}}</div>
                                        <div class="stat-label">Near Full</div>
                                        <div class="stat-delta">All good</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Workshops Table --> 
                <div class="sec-label">
                    <div class="row">
                        <div class="col-md-9"> 
                            All Workshops 
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('admin.create-workshop') }}" type="button" class="btn gen_btn">Create New Workshops</a>
                        </div>
                    </div>
                </div>
                <!-- Filter Bar -->
                <div class="filter-bar mb-4">
                    <span class="filter-label">Filter:</span>
                    <button class="filter-chip active filter_section" data-status="all">All @if($allEventCount > 0)<span class="filter-count-badge">{{$allEventCount}}</span> @endif</button> 
                    <button class="filter-chip active-green filter_section" data-status="publish">Active @if($activeEventCount > 0)<span class="filter-count-badge">{{$activeEventCount}}</span> @endif</button>
                    <button class="filter-chip filter_section" data-status="draft">Draft @if($draftEventCount > 0)<span class="filter-count-badge">{{$draftEventCount}}</span> @endif</button>
                    <button class="filter-chip filter_section" data-status="paid">Paid @if($paidEventCount > 0)<span class="filter-count-badge filter_section">{{$paidEventCount}}</span> @endif</button>
                    <button class="filter-chip filter_section" data-status="free">Free @if($freeEventCount > 0)<span class="filter-count-badge">{{$freeEventCount}}</span> @endif</button>
                    <div class="filter-divider"></div>
                    <button class="filter-chip filter_section" data-status="in_person"><i class="fi fi-rr-users d-flex fi-2"></i>In Person @if($inPersonEventCount > 0)<span class="filter-count-badge">{{$inPersonEventCount}}</span> @endif</button>
                    <button class="filter-chip filter_section" data-status="online"><i class="fi fi-rr-computer d-flex fi-2"></i>Online @if($onlineEventCount > 0)<span class="filter-count-badge">{{$onlineEventCount}}</span> @endif</button>
                    <div class="filter-divider"></div>
                    <div class="search-box ms-auto">
                        <i class="fi fi-rr-search d-flex"></i>
                        <input type="text" class="search_section" placeholder="Search events…"/>
                    </div>
                </div>
                <div class="data-card">
                    <div class="card-header card-header-workshops">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            Workshops List
                            <span class="gen-badge">{{ $allEventCount }} workshops</span>
                        </div>
                        <div class="card-header-right">
                            <div class="type-tabs"> 
                                <button class="type-tab active filter_section" data-status="all">All</button>
                                <button class="type-tab filter_section" data-status="publish">Active</button>
                                <button class="type-tab filter_section" data-status="draft">Draft</button>
                            </div>
                            <a class="act-link ms-3" href="#">Export CSV →</a>
                        </div>
                    </div> 

                    <div id="manage_workshop_list"></div>   
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
 
@push('js')
 <script>
    $(function(){
        fetch_sub_content(
            '#manage_workshop_list',
            "{!! route('admin.sub-content', ['name'=>'manage_workshop_list']) !!}"
        );

        $(".filter_section").on("click", function(){

            var filter_status = $(this).attr("data-status");

            var obj ={
                'filter_status':filter_status, 
            }

            var form_data =$.param(obj);

            var url = "{{ route('admin.sub-content', ['name'=>'manage_workshop_list']) }}?"+form_data;  

            fetch_sub_content(
                '#manage_workshop_list',url 
            );
        })

        $(".search_section").on("keyup", function(){
            var search_value = $(this).val();
            var obj ={
                'search_value':search_value, 
            }

            var form_data =$.param(obj);

            var url = "{{ route('admin.sub-content', ['name'=>'manage_workshop_list']) }}?"+form_data;  

            fetch_sub_content(
                '#manage_workshop_list',url
            );
        });

        
    });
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