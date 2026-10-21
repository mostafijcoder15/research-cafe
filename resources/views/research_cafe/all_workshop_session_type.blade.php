@extends('research_cafe.layouts.master')
@push('title') All Workshop by Session Type @endpush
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
/* ─── Filter ─── */
.form_box {
    background: #fff;
    border-radius: 0.375rem;
    display: flex;
    width: 100%;
    border: 1px solid #afaad62e;
}
.form_box .items {
    background: #ddd2db;
    padding: 0.5rem 1rem .95rem;
    width: 100%;
    border-radius: .375rem;
}
.form_box .btns {
    width: 11rem;
    padding: 0.5rem 1rem;
    align-content: center;
}
.form_box .btns .btn {
    padding: 8px 20px;
}
.form_box .btns .btn.gen_btn_cl {
    padding: 8px 11px;
}
.form_box .btns .btn.gen_btn_cl .fi {
    font-size: inherit;
}
.form_box .float_item {
    display: flex;
    flex-direction: column;
    position: relative;
}
.form_box .float_item input {
    padding: 1rem 0.8rem 0.5rem 3.25rem;
    border: 1px solid #d0d7df;
    border-radius: 0.375rem;
    outline: none;
    color: rgb(57, 59, 62);
    font-weight: 500;
font-size: .9rem;
}
.form_box .float_item input:focus{
    border-color: #afaad6;
}
.form_box .float_item label {
    position: absolute;
    left: 3rem;
    top: .8rem;
    font-size: .85rem;
    font-weight: 400;
    color: #585757;
    pointer-events: none;
    transition: 0.2s ease all;
    background: white;
    padding: 0 4px;
}
.form_box .float_item input:focus + label,
.form_box .float_item input:not(:placeholder-shown) + label {
    top: 0.15rem;
    left: 2.875rem;
    font-weight: 500;
    font-size: .8rem;
    color: #585757;
}
.form_box .float_item .logo{
    width: 2rem;
    height: 2.2rem;
    position: absolute;
    top: .525rem;
    left: .5rem;
}
.form_box .float_item.no_logo input {
    padding: 1rem 0.8rem 0.5rem 0.8rem;
}
.form_box .float_item.no_logo label{
    left: 0.55rem;
    width: stretch;
}
.form_box .float_item.no_logo input:focus + label, .form_box .float_item.no_logo input:not(:placeholder-shown) + label{
    left: 0.425rem;
}
.form_box .float_item select {
    padding: 1rem 0.8rem 0.5rem 0.8rem;
    border: 1px solid #d0d7df;
    border-radius: 0.375rem;
    outline: none;
    color: rgb(57, 59, 62);
    font-weight: 500;
font-size: .9rem;
    appearance: none;
    background: white;
}
.form_box .float_item select:focus {
    border-color: #afaad6;
}
.form_box .float_item select:not(.has-value):not(:focus) {
    color: transparent;
}
.form_box .float_item select option {
    color: rgb(57, 59, 62);
}
.form_box .float_item select + label {
    position: absolute;
    left: 0.55rem;
    top: .8rem;
    font-size: .85rem;
    font-weight: 400;
    color: #585757;
    pointer-events: none;
    transition: 0.2s ease all;
    background: white;
    padding: 0 4px;
}
.form_box .float_item select:focus + label,
.form_box .float_item select.has-value + label {
    top: 0.15rem;
    left: 0.425rem;
    font-weight: 500;
    font-size: .8rem;
    color: #585757;
}
.sec-label {
    font-size: 18px;
    font-weight: 500;
    text-transform: none;
    font-family: "Host Grotesk", sans-serif;
    letter-spacing: .35px;
}
.sec-label::before, .sec-label::after {
    display: none;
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
.upcoming-section .card .thumb-bg.no-banner{
    background: #433e6b;
    max-height: 120px;
    z-index: 0;
}
.upcoming-section .card .thumb-bg.no-banner::before{
    content: "";
    position: absolute;
    width: 350px;
    height: 295px;
    top: -165px;
    left: 215px;
    border-radius: 50%;
    z-index: 9999;
    background: rgb(56 51 93);
}
.upcoming-section .card .thumb-bg.no-banner::after{
    content: "";
    position: absolute;
    width: 220px;
    height: 200px;
    top: -120px;
    right: -130px;
    border-radius: 50%;
    z-index: 9999;
    background: #433e6b;
}
.upcoming-section .card .card-thumb .thumb-overlay {
	position: absolute;
	inset: 0;
	background: linear-gradient(to bottom, rgba(30, 27, 58, 0.28) 0%, transparent 40%, rgba(30, 27, 58, 0.38) 85%);
}
.upcoming-section .card .card-thumb .date-badge {
	font-size: 13px;
    font-weight: 300;
    color: #fff;
    padding: 5px 16px;
    backdrop-filter: blur(10px);
    line-height: 1.25;
    position: absolute;
    top: 12px;
    border-top-right-radius: 22px;
    border-bottom-right-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.18);
}
.upcoming-section .card .card-thumb .date-badge .date-badge-sub {
	font-size: 10px;
	font-weight: 600;
	opacity: 0.82;
	display: block;
	margin-top: 1px;
}
.upcoming-section .card .card-body .price {
	font-size: 12px;
	font-weight: 300;
    color: #fff;
}
.upcoming-section .card .card-body .thumb-format {
	display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff;
    color: var(--navy);
    font-weight: 400;
}
.upcoming-section .card .card-body .thumb-format .fi {
	top: 1px;
    font-size: 11px;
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
.upcoming-section .card .card-body .card-footer .host-country img {
	width: 26px;
    height: 20px;
    border-radius: 4px;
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

/* By session type */
.upcoming-section.workshop .card.espresso .card-thumb .date-badge{
    background: dodgerblue;
}
.upcoming-section.workshop .card.espresso .card-body .price {
    background: dodgerblue;
}
.upcoming-section.workshop .card.espresso .card-body .thumb-format .fi{
    color: #0377e9;
}
.upcoming-section.workshop .card.espresso .card-body .gen-badge.workshop{
    background: #d1e8ff;
    color: #0377e9;
}
.upcoming-section.workshop .card.espresso .card-body .icon-text .fi{
    color: #0377e9;
}

.upcoming-section.workshop .card.double-shot .card-thumb .date-badge{
    background: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .price {
    background: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .thumb-format .fi{
    color: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .gen-badge.workshop{
    background: #fff1cf;
    color: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .icon-text .fi{
    color: #8d6400;
}

.upcoming-section.workshop .card.cafe-talk .card-thumb .date-badge{
    background: darkcyan;
}
.upcoming-section.workshop .card.cafe-talk .card-body .price {
    background: darkcyan;
}
.upcoming-section.workshop .card.cafe-talk .card-body .thumb-format .fi{
    color: #006a6a;
}
.upcoming-section.workshop .card.cafe-talk .card-body .gen-badge.workshop{
    background: #e0e4e4;
    color: #006a6a;
}
.upcoming-section.workshop .card.cafe-talk .card-body .icon-text .fi{
    color: #006a6a;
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
                        <li class="breadcrumb-item active" aria-current="page">All Workshop by Session Type</li>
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
                                <div class="sec-eyebrow">Espresso, Double Shot and Café Talk</div>
                                <h1>All Espresso, Double Shot and Café Talk sessions</h1>
                                <p class="hero-sub">Discover practical, expert-led Espresso, Double Shot and Café Talk that equip researchers with the tools and techniques they need to succeed.</p>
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
                <div class="form_box mb-4">
                    <div class="items">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="search_text" name="search_text" value="{{ request('search_text') }}" placeholder="" autocomplete="off">
                                    <label for="search_text">Search by session title or keywords</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="float_item mt-2 no_logo">
                                    <select name="format" id="session_format" class="{{ request('format') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('format') ? 'selected' : '' }} disabled>Choose one....</option>
                                        <option value="online" {{ request('format') === 'online' ? 'selected' : '' }}>Online</option>
                                        <option value="in_person" {{ request('format') === 'in_person' ? 'selected' : '' }}>In Person</option>
                                    </select>
                                    <label for="session_format">Choose Format</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="date_range" class="date-range" name="date_range" value="{{ request('date_range') }}" placeholder="" autocomplete="off">
                                    <label for="date_range">Search by Date</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="float_item mt-2 no_logo">
                                    <select name="suitable_for" id="suitable_for" class="{{ request('suitable_for') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('suitable_for') ? 'selected' : '' }} disabled>Choose one....</option>
                                        <option value="1" {{ request('suitable_for') == '1' ? 'selected' : '' }}>Student</option>
                                        <option value="2" {{ request('suitable_for') == '2' ? 'selected' : '' }}>PhD Applicant</option>
                                        <option value="3" {{ request('suitable_for') == '3' ? 'selected' : '' }}>PhD Candidate</option>
                                        <option value="4" {{ request('suitable_for') == '4' ? 'selected' : '' }}>Post Doctoral Researcher</option>
                                        <option value="5" {{ request('suitable_for') == '5' ? 'selected' : '' }}>Academic Faculty</option>
                                        <option value="6" {{ request('suitable_for') == '6' ? 'selected' : '' }}>Research Professional</option>
                                    </select>
                                    <label for="suitable_for">Suitable For</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="float_item mt-2 no_logo">
                                    <select name="session_type" id="session_type" class="{{ request('session_type') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('session_type') ? 'selected' : '' }} disabled>Choose one....</option>
                                        <option value="espresso" {{ request('session_type') === 'espresso' ? 'selected' : '' }}>Espresso</option>
                                        <option value="double_shot" {{ request('session_type') === 'double_shot' ? 'selected' : '' }}>Double Shot</option>
                                        <option value="cafe_talk" {{ request('session_type') === 'cafe_talk' ? 'selected' : '' }}>Café Talk</option>
                                    </select>
                                    <label for="session_type">Session Type</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="float_item mt-2 no_logo">
                                    <select name="audience_country" id="audience_country" class="{{ request('audience_country') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('audience_country') ? 'selected' : '' }} disabled>Choose one....</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}" {{ (string) request('audience_country') === (string) $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="audience_country">Audience Country</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-end">
                                <a href="{{ route('cafe-all-workshop-by-session-type') }}" class="btn gen_btn_cl ref_button"><i class="fi fi-rr-refresh"></i></a>
                                <button type="button" class="btn gen_btn search_button">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Upcoming Workshop -->
                <div class="upcoming-section workshop mb-4">
                    <div class="row">
                        <div class="col-md-10 pe-0">
                            <div class="sec-label">All Espresso, Double Shot and Café Talk sessions</div>
                        </div>
                        <div class="col-md-2">

                        </div>
                    </div>
                    <div class="row g-3 mb-4">

                        @php
                            $memberTz = local_tz($cafeUser ?? null);
                        @endphp
                        <!-- Card 1 -->
                        @if($events->count() > 0)
                            @forelse($events as $event)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100
                                    @if($event->session_type == "espresso")
                                        espresso
                                    @elseif($event->session_type == "double_shot")
                                        double-shot
                                    @elseif($event->session_type == "cafe_talk")
                                        cafe-talk
                                    @endif
                                    ">
                                        <div class="card-thumb">
                                            @php $bannerUrl = !empty($event->banner) ? tmp_aws_media($event->banner) : ''; @endphp
                                            <div class="thumb-bg {{ empty($bannerUrl) ? 'no-banner' : '' }}">
                                                @if(!empty($bannerUrl))
                                                    <img src="{{ $bannerUrl }}" class="img-fluid" alt="">
                                                @endif
                                            </div>
                                            {{-- <div class="thumb-bg">
                                                <img src="{{ $bannerUrl ?: asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                            </div> --}}
                                            <div class="thumb-overlay"></div>
                                            @php
                                                $tz = event_timezone($event->time_zone);
                                                $now = \Carbon\Carbon::now($tz);
                                                $startDateTime = event_session_start($event);
                                                $endDateTime = event_session_end($event);
                                                if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                                    $endDateTime->addDay(); // handle overnight event
                                                }
                                                $isEnded = $startDateTime && $endDateTime
                                                    ? \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc())
                                                    : false;

                                                $isFree = $event->admission_type === 'free';
                                                $amount = $event->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                $regDeadline = event_registration_deadline($event);
                                            @endphp
                                            <div class="date-badge">
                                                {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('d M Y') : '' }}
                                                <span class="date-badge-sub">{{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('D') : '' }} · {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('h:i A') : '' }} – {{ $endDateTime ? $endDateTime->setTimezone($memberTz)->format('h:i A') : '' }}</span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <div class="gen-badge workshop mb-2">
                                                        @if($event->session_type == "espresso")
                                                            <i class="fi fi-rr-mug-hot-alt me-2"></i>
                                                            Espresso Session
                                                        @elseif($event->session_type == "double_shot")
                                                            <i class="fi fi-rr-coffee-beans me-2"></i>
                                                            Double Shot
                                                        @elseif($event->session_type == "cafe_talk")
                                                            <i class="fi fi-rr-pending me-2"></i>
                                                            Café Talk
                                                        @endif
                                                    </div>
                                                    @php
                                                        $isOnline = $event->session_format == 'online';
                                                        $isInPerson = $event->session_format == 'in_person';
                                                    @endphp
                                                    {{-- <div class="thumb-format">
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-computer"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker"></i>
                                                        @endif
                                                        {{ $isOnline ? 'Online' : 'In Person' }}
                                                    </div> --}}
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    @if(!$isFree && !empty($amount))
                                                        <span class="gen-badge price">
                                                            {{ getCurrencyLabel($event->admission_currency) }}
                                                            {{ $formattedAmount }}
                                                        </span>
                                                    @else
                                                        <span class="gen-badge price">Free</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <a href="{{ url('/event/details/'. $event->id) }}" >
                                                <div class="title">{{ $event->title }}</div>
                                            </a>
                                            <div class="icon-text mb-2">
                                                <div class="d-flex">
                                                    <div>
                                                        <div class="item"><i class="fi fi-rr-stats"></i><strong>Duration</strong>
                                                            @if($isEnded)
                                                                Expired
                                                            @else
                                                                @php
                                                                    $duration = $startDateTime->diff($endDateTime);
                                                                    $hours = $duration->h;
                                                                    $minutes = $duration->i;
                                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                                @endphp
                                                                {{ $hourLabel . $minuteLabel }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="item">
                                                            @if($isOnline)
                                                                <i class="fi fi-rr-computer"></i>
                                                            @elseif($isInPerson)
                                                                <i class="fi fi-rr-marker"></i>
                                                            @endif
                                                            <strong>{{ $isOnline ? 'Online' : 'In Person' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                {{-- @if($isInPerson)
                                                    <div class="item"><i class="fi fi-rr-marker"></i><strong>Venue</strong>
                                                        {{ $event->venue_city }}, {{ optional($event->venueCountry)->name }}
                                                    </div>
                                                @endif --}}
                                                
                                                @if(!empty($regDeadline))
                                                <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong>
                                                    Closes {{ $regDeadline->setTimezone($memberTz)->format('d M Y') }}
                                                </div>
                                                @endif
                                            </div>
                                            <div class="card-footer">
                                                @php
                                                    $hostName = null;
                                                    $hostType = null;
                                                    $isSpeaker = !empty($cafeUser?->id)
                                                        && !empty($event->host_member_id)
                                                        && (int) $event->host_member_id === (int) $cafeUser->id;

                                                    if ($event->host_type === 'member' && !empty($event->host_member_id)) {
                                                        $hostName = trim(($event->hostMember->first_name ?? '') . ' ' . ($event->hostMember->last_name ?? ''));
                                                        $hostType = 'Member';
                                                    } elseif ($event->host_type === 'company' && !empty($event->host_company_id)) {
                                                        $hostName = $event->hostCompany->name ?? '';
                                                        $hostType = 'Organisation';
                                                    }
                                                @endphp
                                                @if(!empty($event->host_member_id) || !empty($event->host_company_id))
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
                                                        <div class="flex-label">Speaker</div>
                                                        <span class="bold-line-sm">
                                                            @if($isSpeaker)
                                                                You're the Speaker
                                                            @else
                                                                {{ $hostName }}
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="drop-popup">
                                                        <div class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </div>
                                                        @if($event->host_member_id)
                                                            <div class="light-text">{{ optional($event->hostMember)->designation }}</div>
                                                            <div class="light-text">{{ optional($event->hostMember)->university }}</div>
                                                            <div class="light-text">{{ optional(optional($event->hostMember)->instituteCountry)->name }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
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
                                                {{-- <div class="host-country">
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($event,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" data-tooltip="{{ cn($event, 'audienceCountry.name', '') }}" onerror="this.style.display='none';">
                                                </div> --}}
                                                {{-- @php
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
                                                @endif --}}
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
                                        @if(request()->hasAny(['search_text', 'format', 'date_range', 'suitable_for', 'session_type', 'audience_country']))
                                            <h4 class="text-danger fw-bold mt-3">No Sessions Found</h4>
                                            <p class="text-muted">No sessions match your search. Try changing or resetting the filters.</p>
                                        @else
                                            <h4 class="text-danger fw-bold mt-3">No Upcoming Sessions</h4>
                                            <p class="text-muted">Stay tuned! New sessions will be added soon.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif 
                    </div>
                    @if($events->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $events->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
$(document).ready(function () {
    $(".date-range").flatpickr({
        mode: 'range',
        dateFormat: 'd-m-Y',
        minDate: 'today',
        allowInput: false,
        defaultDate: @json(request('date_range') ? explode(' to ', request('date_range')) : [])
    });

    $('#session_format, #suitable_for, #session_type, #audience_country').on('change', function () {
        $(this).toggleClass('has-value', !!$(this).val());
    });

    $('.search_button').on('click', function () {
        var params = new URLSearchParams();
        var searchText = $('#search_text').val().trim();
        var format = $('#session_format').val();
        var dateRange = $('#date_range').val().trim();
        var suitableFor = $('#suitable_for').val();
        var sessionType = $('#session_type').val();
        var audienceCountry = $('#audience_country').val();

        if (searchText) params.set('search_text', searchText);
        if (format) params.set('format', format);
        if (dateRange) params.set('date_range', dateRange);
        if (suitableFor) params.set('suitable_for', suitableFor);
        if (sessionType) params.set('session_type', sessionType);
        if (audienceCountry) params.set('audience_country', audienceCountry);

        var baseUrl = @json(route('cafe-all-workshop-by-session-type'));
        var query = params.toString();
        window.location.href = query ? baseUrl + '?' + query : baseUrl;
    });

    $('#search_text').on('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('.search_button').trigger('click');
        }
    });
});
</script>
@endpush
