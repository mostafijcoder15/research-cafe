@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Event @endpush
@push('css')
<style>
/* ── Hero Banner ── */
.hero .hero-content .sec-eyebrow {
    color: var(--primary);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--primary);
}
.hero .hero-content h1 em {
    color: var(--primary);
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
.data-card .card-header.card-header-events .card-header-title {
    color: var(--primary);
}
.data-card .card-header.card-header-events .card-header-title .fi {
    color: var(--primary);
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
                                <div class="sec-eyebrow">All Platform Events</div>
                                <h1>Manage <em>Events</em></h1>
                                <p class="hero-sub">Review registrations, update statuses, and oversee all active and draft events.</p>
                                <div class="hero-badges">
                                <span class="gen-badge green"><span class="pulse-dot"></span>3 Live Now</span>
                                <span class="gen-badge dark-blue ms-1">89 Registrations Today</span>
                                <span class="gen-badge orange ms-1">2 Awaiting Approval</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">3</div>
                                        <div class="stat-label">Total Events</div>
                                        <div class="stat-delta">↑ 1 this week</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">141</div>
                                        <div class="stat-label">Registered</div>
                                        <div class="stat-delta">↑ 12.3%</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">2</div>
                                        <div class="stat-label">Active</div>
                                        <div class="stat-delta">Running</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">1</div>
                                        <div class="stat-label">Draft</div>
                                        <div class="stat-delta">Needs publish</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Events Table -->
                <div class="sec-label">
                    All Events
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
                        <input type="text" placeholder="Search events…"/>
                    </div>
                </div>
                <div class="data-card">
                    <div class="card-header card-header-events">
                        <div class="card-header-title">
                            <i class="fi fi-rr-clock d-flex"></i>
                            Events List
                            <span class="gen-badge">{{ $events->total() }} records</span>
                        </div>
                        <div class="card-header-right">
                            <div class="type-tabs">
                                <button class="type-tab active">All</button>
                                <button class="type-tab">Active</button>
                                <button class="type-tab">Draft</button>
                            </div>
                            <a class="act-link ms-3" href="#">Export CSV →</a>
                        </div>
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
                                @if(count($events) > 0)
                                   @foreach($events as $key => $event)
                                        <tbody>
                                            <tr>
                                                <td><span class="sl-num">{{ $page_sl->sl($key)}}</span></td>
                                                <td>
                                                    <span class="theme-bold">{{ $event->title }}</span>
                                                    <div class="icon-text">
                                                        @if($event->venue_city != '' && $event->venue_country != '')
                                                            <span class="item">
                                                                <i class="fi fi-rr-marker"></i> 
                                                                {{ $event->venue_city }}, {{ optional($event->venueCountry)->name ?? '' }}
                                                            </span>
                                                        @endif
                                                        @if($event->session_format == 'online')
                                                            <span class="item">
                                                                <i class="fi fi-rr-computer"></i>
                                                                Online
                                                            </span>
                                                        @endif
                                                        @if($event->session_format == 'in_person')
                                                            <span class="item">
                                                                <i class="fi fi-rr-users"></i>
                                                                In Person
                                                            </span>
                                                        @endif
                                                        @php
                                                            $start = \Carbon\Carbon::parse($event->start_date.' '.$event->start_time);
                                                            $end = \Carbon\Carbon::parse($event->end_date.' '.$event->end_time);
                                                            $now = \Carbon\Carbon::now(); 
                                                            $isEnded = $now->greaterThan($end);
                                                        @endphp

                                                        @if($isEnded)
                                                            <span class="item">
                                                                <i class="fi fi-rr-pending"></i>
                                                                Event ended
                                                            </span> 
                                                        @else
                                                            @php
                                                                $totalMinutes = $start->diffInMinutes($end);
                                                                $hours = intdiv($totalMinutes, 60);
                                                                $minutes = $totalMinutes % 60; 
                                                            @endphp
                                                            <span class="item">
                                                                <i class="fi fi-rr-pending"></i>
                                                                {{ $hours }} hrs @if($minutes > 0) {{ $minutes }} mins @endif
                                                            </span> 
                                                        @endif 
                                                        
                                                    </div>
                                                </td>
                                                <td> 
                                                    {{ $event->start_date ?  date('d M Y', strtotime($event->start_date)) : ''}}
                                                    <span class="light-text d-block">
                                                        {{ utc_to_ltz($event->start_time, 'g:i A', local_tz($adminUser)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                   @if(!empty($event->host_member_id))
                                                        {{ $event->hostMember->first_name ?? '' }} {{ $event->hostMember->last_name ?? '' }}
                                                    @elseif(!empty($event->host_company_id))
                                                        {{ $event->hostCompany->name ?? '' }}
                                                    @endif
                                                    <br>
                                                    <span class="gen-badge mt-1">{{ $event->host_type == 'member' ? 'Member' : 'Organisation'}}</span>
                                                </td>
                                                <td> 
                                                    <span class="gen-badge {{ $event->admission_type == 'free' ? 'orange' : 'green' }} mb-1">
                                                        {{ $event->admission_type == "free" ? "Free" : "Paid"}}
                                                    </span>
                                                    <br>
                                                    <span class="admission-price">{{ $event->admission_currency ?? ''}} {{ $event->admission_amount ?? ''}}</span>
                                                </td>
                                                <td> 
                                                    @php
                                                        $progress = $event->completion_stats;
                                                        $percentage = $progress['percentage'];

                                                        if ($percentage <= 79) {
                                                            $barClass = 'bar-fill-low';
                                                        } elseif ($percentage >= 80) {
                                                            $barClass = 'bar-fill-high';
                                                        }
                                                    @endphp

                                                    <div class="reg-bar">
                                                        <div class="reg-label">
                                                            {{ $progress['filled'] }} / {{ $progress['total'] }}
                                                        </div>

                                                        <div class="bar-track">
                                                            <div class="bar-fill {{ $barClass }}" 
                                                                style="width: {{ $percentage }}%">
                                                            </div>
                                                        </div>

                                                        <span class="reg-pct-muted">
                                                            {{ $percentage }}% full
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($event->action_type =='publish')
                                                        <span class="gen-badge green">Active</span>
                                                    @else 
                                                        <span class="gen-badge orange">Draft</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="{{ url('admin/manage-event/details/'.$event->id) }}" class="act-btn" title="View">
                                                            <i class="fi fi-rr-eye"></i>
                                                        </a>
                                                        <a href="{{ url('/admin/event/edit-new/'.$event->id)}}" class="act-btn" title="Edit">
                                                            <i class="fi fi-rr-pencil"></i>
                                                        </a>
                                                        <button class="act-btn danger delete_event" data-id="{{$event->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                        </tbody>
                                    @endforeach
                                @endif
                            </table>
                            <!-- Pagination -->
                            <div class="pagination-bar">
                                <span class="pagination-info">
                                    @if($events->count())
                                        Showing 
                                        <strong>{{ $events->firstItem() }}–{{ $events->lastItem() }}</strong> 
                                        of 
                                        <strong>{{ $events->total() }}</strong> events
                                    @else
                                        Showing <strong>0</strong> events
                                    @endif
                                </span>

                                <div class="pagination-controls">
                                    {{ $events->appends(request()->all())->links() }}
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
    $(function(){
        $('.delete_event').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!", 
            }, function(isConfirm){ 
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_content']) }}",form_data
                    ).done(function(res){ 
                        pop_up_msg(res.msg);
                        window.location.reload(); 
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            }); 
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