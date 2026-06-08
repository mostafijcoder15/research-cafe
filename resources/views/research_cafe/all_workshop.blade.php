@extends('research_cafe.layouts.master')
@push('title') All Workshop @endpush
@push('css')
<style>
.hero .hero-content .sec-eyebrow {
    color: var(--success);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--success);
}
.hero .hero-content h1 em {
    color: var(--success);
}
/* ─── CARDS ─── */
.upcoming-section .card {
	position: relative;
	/* overflow: hidden; */
	border-radius: var(--radius);
	border: none;
	transition: transform 0.2s, box-shadow 0.2s;
	display: flex;
	flex-direction: column;
	background:
		radial-gradient(ellipse 55% 80% at -5% 40%, rgba(91, 91, 214, 0.13) 0%, transparent 55%),
		radial-gradient(ellipse 50% 70% at 105% 50%, rgba(192, 57, 43, 0.08) 0%, transparent 55%),
		radial-gradient(ellipse 60% 50% at 50% 115%, rgba(91, 91, 214, 0.10) 0%, transparent 55%),
		linear-gradient(145deg, #f8f6ff 0%, #f0edfb 40%, #e8e4f7 70%, #ede9f8 100%);
}
.upcoming-section .card:hover {
	/* transform: translateY(-3px); */
	box-shadow: 0 8px 32px rgba(91, 91, 214, 0.16);
}
.upcoming-section .card .card-thumb {
	position: relative;
	height: 120px;
	overflow: hidden;
	flex-shrink: 0;
    border-top-left-radius: var(--radius);
    border-top-right-radius: var(--radius);
}
.upcoming-section .card .card-thumb .thumb-bg {
    width: 100%;
    height: 100%;
    display: block;
    overflow: hidden; /* important for cropping like background */
    position: relative;
}
.upcoming-section .card .card-thumb .thumb-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* this replaces background-size: cover */
    object-position: center; /* same as background-position */
    transition: transform 0.32s;
}
.upcoming-section .card:hover .thumb-bg {
	transform: scale(1.04);
}
.upcoming-section .card .card-thumb .thumb-overlay {
	position: absolute;
	inset: 0;
	background: linear-gradient(to bottom, rgba(30, 27, 58, 0.28) 0%, transparent 40%, rgba(30, 27, 58, 0.38) 85%);
}
.upcoming-section .card .card-thumb .thumb-badges {
	position: absolute;
	top: 9px;
	left: 9px;
	right: 9px;
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
}
.upcoming-section .card .card-thumb .thumb-badges .date-badge {
	font-size: 14px;
	font-weight: 800;
	color: #fff;
	background: rgba(30, 27, 58, 0.72);
	padding: 5px 11px;
	border-radius: 7px;
	backdrop-filter: blur(10px);
	line-height: 1.25;
	border: 1px solid rgba(255, 255, 255, 0.18);
}
.upcoming-section .card .card-thumb .thumb-badges .date-badge .date-badge-sub {
	font-size: 10px;
	font-weight: 600;
	opacity: 0.82;
	display: block;
	margin-top: 1px;
}
.upcoming-section .card .card-thumb .thumb-badges .price {
	font-size: 12px;
	font-weight: 700;
    color: #fff;
}
.upcoming-section .card .card-thumb .thumb-format {
	position: absolute;
    bottom: 9px;
    left: 9px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    padding: 3px 10px;
    border-radius: 20px;
    white-space: nowrap;
    backdrop-filter: blur(6px);
    color: #fff;
}
.upcoming-section .card .card-thumb .thumb-format .fi {
	top: 1px;
    font-size: 10px;
    position: relative;
}
.upcoming-section .card .card-body {
	padding: 12px 14px 0;
	flex: 1;
	display: flex;
	flex-direction: column;
	background: #ffffff;
    border-bottom-left-radius: var(--radius);
    border-bottom-right-radius: var(--radius);
}
.upcoming-section .card .card-body .title {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
	line-height: 1.35;
	margin-bottom: 10px;
}
.upcoming-section .card .card-body .icon-text {
	flex-direction: column;
    gap: 2px;
}
.upcoming-section .card .card-body .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0 13px;
    border-top: 1px solid rgba(91, 91, 214, 0.15);
    margin-top: auto;
    background: transparent;
}
.upcoming-section .card .card-body .card-footer .icon-text .item strong {
    color: var(--navy);
    font-weight: 700;
    font-size: 12px;
}
.upcoming-section .card .card-body .card-footer .speakers {
	display: flex;
	align-items: center;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker {
	width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
    line-height: 26px;
    border: 1px solid var(--border) !important;
    background: #fff;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker:not(:first-child) {
	margin-left: -8px;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker img {
	border-radius: 50%;
}
/* ─── Workshop ─── */
.upcoming-section.workshop .card .card-thumb .thumb-badges .date-badge {
	background: rgba(2, 44, 34, 0.70);
    border: 1px solid rgba(255, 255, 255, 0.16);
}
.upcoming-section.workshop .card .card-thumb .thumb-badges .price {
	background: var(--success);
}
.upcoming-section.workshop .card .card-thumb .thumb-format {
	background: var(--success);
}
.upcoming-section.workshop .card .card-body .gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
    width: fit-content;
}
.upcoming-section.workshop .card .card-body .icon-text .fi {
	color: var(--success);
}
.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-icon img {
    border-radius: 8px;
}

.flex-box {
    display: flex;

    gap: 11px;
    transition: background 0.15s;
}

.flex-box:last-child {
    border-bottom: none;
}

.flex-box .flex-icon {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft);
    line-height: 32px;
    text-align: center;
    margin-top: 1px;
}

.flex-box .flex-info .flex-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-muted);
}

.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-info .bold-line-sm {
    font-size: 12px !important;
}

.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-info {
    line-height: 1.25;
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
                        <li class="breadcrumb-item active" aria-current="page">All Workshop</li>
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
                            <div class="col">
                                <div class="sec-eyebrow">Workshop</div>
                                <h1>All Workshops at Research Café</h1>
                                <p class="hero-sub">Discover practical, expert-led workshops that equip researchers with the tools and techniques they need to succeed.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalUpcoming ?? 0}}</div>
                                        <div class="stat-label">Total</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $todayUpcoming ?? 0}}</div>
                                        <div class="stat-label">Today</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $thisWeekUpcoming ?? 0}}</div>
                                        <div class="stat-label">This Week</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Upcoming Workshop -->
                <div class="upcoming-section workshop mb-4">
                    <div class="row">
                        <div class="col-md-10 pe-0">
                            <div class="sec-label">Research Skill Development — Workshops</div>
                        </div>
                        <div class="col-md-2">

                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <!-- Card 1 -->
                        @if($events->count() > 0)
                            @forelse($events as $event)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-thumb">
                                            <div class="thumb-bg">
                                                <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="thumb-overlay"></div>
                                            @php
                                                $tz = 'UTC';
                                                $now = \Carbon\Carbon::now($tz);
                                                $startDateTime = \Carbon\Carbon::parse($event->start_date, $tz);
                                                $endDateTime = \Carbon\Carbon::parse($event->end_date, $tz);
                                                $isEnded = $now->greaterThan($endDateTime);

                                                $isFree = $event->admission_type === 'free';
                                                $amount = $event->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                $regDeadline  = \Carbon\Carbon::parse($event->registration_deadline, $tz);
                                            @endphp
                                            <div class="thumb-badges">
                                                <div class="date-badge">
                                                    {{ $startDateTime->format('d M Y') }}
                                                    <span class="date-badge-sub">{{ $startDateTime->format('D') }} · {{ $startDateTime->format('g:i A') }}  – {{ $endDateTime->format('g:i A') }}</span>
                                                </div>
                                                @if(!$isFree && !empty($amount))
                                                    <span class="gen-badge price">
                                                        {{ $event->admission_currency }}
                                                        {{ $formattedAmount }}
                                                    </span>
                                                @else
                                                    <span class="gen-badge price">Free</span>
                                                @endif
                                            </div>
                                            @php
                                                $isOnline = $event->session_format == 'online';
                                                $isInPerson = $event->session_format == 'in_person';
                                            @endphp
                                            <div class="thumb-format">
                                                @if($isOnline)
                                                    <i class="fi fi-rr-computer"></i>
                                                @elseif($isInPerson)
                                                    <i class="fi fi-rr-marker"></i>
                                                @endif
                                                {{ $isOnline ? 'Online' : 'In Person' }}
                                                @if($isInPerson)
                                                    · {{ $event->venue_city }}, {{ optional($event->venueCountry)->name }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="gen-badge workshop mb-2">Workshop</div>
                                            <a href="{{ url('/event/details/'. $event->id) }}" >
                                                <div class="title">{{ $event->title }}</div>
                                            </a>
                                            <div class="icon-text mb-2">
                                                <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong>
                                                    @if($isEnded)
                                                        Expired
                                                    @else
                                                        @php
                                                            $duration = $startDateTime->diff($endDateTime);
                                                            $hours = $duration->h;
                                                            $minutes = $duration->i;
                                                        @endphp

                                                        @if($hours > 0 || $minutes > 0)
                                                            @if($hours > 0)
                                                                {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                                                            @endif
                                                            @if($minutes > 0)
                                                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                                                            @endif
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong>
                                                    @if(!empty($regDeadline))
                                                        Closes {{ $regDeadline->format('d M Y') }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                @php
                                                    $hostName = null;
                                                    $hostType = null;

                                                    if ($event->host_type === 'member' && !empty($event->host_member_id)) {
                                                        $hostName = trim(($event->hostMember->first_name ?? '') . ' ' . ($event->hostMember->last_name ?? ''));
                                                        $hostType = 'Member';
                                                    } elseif ($event->host_type === 'company' && !empty($event->host_company_id)) {
                                                        $hostName = $event->hostCompany->name ?? '';
                                                        $hostType = 'Organisation';
                                                    }
                                                @endphp
                                                <div class="flex-box host-box drop-pop">
                                                    <div class="flex-icon">
                                                        @php
                                                            $host_photo = optional($event->hostMember)->profile_photo;
                                                        @endphp
                                                        @if($event->host_type === 'member')
                                                            @if($host_photo)
                                                                <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                            @else
                                                                <i class="fi fi-rr-user"></i>
                                                            @endif
                                                        @endif
                                                        @if($event->host_type === 'company')
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Instructor</div>
                                                        <span class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </span>
                                                    </div>
                                                    <div class="drop-popup">
                                                        <div class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </div>
                                                        @if($event->host_member_id)
                                                            <div class="light-text">{{ optional($event->hostMember)->designation }}</div>
                                                            <div class="light-text">{{ optional($event->hostMember)->university }}, {{ optional(optional($event->hostMember)->instituteCountry)->name }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                {{-- <div class="icon-text">
                                                    @if($hostName)
                                                        @php
                                                            $host_photo = optional($event->hostMember)->profile_photo;
                                                        @endphp
                                                        <div class="item">
                                                            @if($event->host_type === 'member')
                                                                @if($host_photo)
                                                                    <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                                @else
                                                                    <i class="fi fi-rr-user" data-tooltip="{{ $hostType }}"></i>
                                                                @endif
                                                            @endif
                                                            @if($event->host_type === 'company')
                                                                <i class="fi fi-rr-user" data-tooltip="{{ $hostType }}"></i>
                                                            @endif
                                                            </i>By &nbsp;<strong>{{ $hostName }}</strong>
                                                        </div>
                                                    @endif
                                                </div> --}}
                                                @php
                                                    $hasSpeakers = $event->speakers && $event->speakers->isNotEmpty();
                                                @endphp
                                                @if($hasSpeakers)
                                                    <div class="speakers">
                                                        @foreach($event->speakers as $spk)
                                                            @if($spk->photo)
                                                                <div class="speaker">
                                                                    <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="{{ $spk->name}}">
                                                                </div>
                                                            @else
                                                                <div class="speaker">
                                                                    <i class="fi fi-rr-user" data-tooltip="{{ $spk->name}}"></i>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12">
                                <div class="d-flex justify-content-center align-items-center" style="min-height: 250px;">
                                    <div class="text-center">
                                        <div style="font-size: 60px;">📅</div>
                                        <h4 class="text-danger fw-bold mt-3">No Upcoming Workshops</h4>
                                        <p class="text-muted">Stay tuned! New workshops will be added soon.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Card 2 -->
                        {{-- <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">£ 50</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-marker"></i> In Person · London, UK
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Academic Writing & Publication Strategies</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 16 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Prof. R. Nash</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">Free</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-computer"></i> Online
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Open Data & Reproducible Science Symposium</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 24 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Research Café</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 1 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">£ 50</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-computer"></i> Online
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Collaborative Research Methods Workshop</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 90 minutes</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 15 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Dr. James Kirk</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">£ 50</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-marker"></i> In Person · London, UK
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Academic Writing & Publication Strategies</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 16 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Prof. R. Nash</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">Free</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-computer"></i> Online
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Open Data & Reproducible Science Symposium</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 24 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Research Café</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 1 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">£ 50</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-computer"></i> Online
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Collaborative Research Methods Workshop</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 90 minutes</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 15 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Dr. James Kirk</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">£ 50</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-marker"></i> In Person · London, UK
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Academic Writing & Publication Strategies</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 16 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Prof. R. Nash</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-thumb">
                                    <div class="thumb-bg">
                                        <img src="{{ asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="thumb-overlay"></div>
                                    <div class="thumb-badges">
                                        <div class="date-badge">
                                            18 Mar 2026
                                            <span class="date-badge-sub">Wed · 9:00 – 9:30 PM</span>
                                        </div>
                                        <span class="gen-badge price">Free</span>
                                    </div>
                                    <div class="thumb-format">
                                        <i class="fi fi-rr-computer"></i> Online
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="gen-badge workshop mb-2">Workshop</div>
                                    <div class="title">Open Data & Reproducible Science Symposium</div>
                                    <div class="icon-text mb-2">
                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong> 2 hours</div>
                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes 24 Mar 2026</div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="icon-text">
                                            <div class="item"><i class="fi fi-rr-user"></i>By &nbsp;<strong>Research Café</strong></div>
                                        </div>
                                        <div class="speakers">
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                            <div class="speaker">
                                                <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                            </div>
                                            <div class="speaker">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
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
