@extends('research_cafe.layouts.master')
@push('title') All Event @endpush
@push('css')
<style>
    /* ─── FEATURED SECTION ─── */
.featured-section {
	position: relative;
	overflow: hidden;
	border-radius: var(--radius);
	background: #433e6b;
    /* overflow: inherit; */
}
.featured-section .event-banner{
    position: absolute;
    left: 0;
    width: 100%;
    /* height: 60%; */
    height: 14rem;
    background-image: url('web/images/resized_image_768x512.png');
    background-size: cover;
    background-position: center;
    z-index: 1;
}
.featured-section .event-banner .inner{
    z-index: 2;
    position: inherit;
    align-content: center;
    padding: 4rem 3rem;
    height: 12rem;
    width: 100%;
}
.featured-section .event-banner .inner .title{
    font-size: 20px !important;
    font-weight: 700;
    color: #fff;
    margin-bottom: .3rem;
    display: block;
}
.featured-section .event-banner .inner p{
    color: #c4c2d2;
    font-size: 1rem;
    font-weight: 500;
}
.featured-section .event-banner .inner .speaker-text{
    color: #a6a4bb;
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 10px;
    text-transform: uppercase;
    position: relative;
}
.featured-section .event-banner .inner .speaker-text::before{
    content: '';
    position: absolute;
    top: -9px;
    left: 11.5%;
    transform: translateX(-50%);
    width: 15rem;
    height: 2px;
    background: #666666;
    border-radius: 20px;
}
.featured-section .event-banner .inner .speaker-box{
    display: flex;
    gap: 16px;
    width: fit-content;
}
.featured-section .event-banner .inner .speaker-box .item{
    width: 2rem;
    height: 2rem;
    text-align: center;
}
.featured-section .event-banner .inner .speaker-box .item img{
    border-radius: 8px;
}
.featured-section .event-banner .inner .speaker-box .item .name-text{
    background: var(--primary-soft);
    height: 100%;
    border-radius: 8px;
    align-content: center;
    font-size: .8rem;
    font-weight: 600;
}
.featured-section .event-banner::after{
    content: "";
    position: absolute;
    inset: 0;
    /* background: linear-gradient(to top, rgb(67 62 107) 0%, rgb(67 62 107) 15%, rgba(245, 245, 255, 0.1) 50%, rgba(245, 245, 255, 0) 100%); */
    background: rgba(0, 0, 0, 0.5);
}
/* Feature header */
.featured-section .feat-header {
	position: relative;
	z-index: 2;
	padding: 16px 28px 12px;
	border-bottom: 1px solid rgba(68, 68, 170, 0.14);
}
.featured-section .feat-header a {
	color: #fff;
}
.featured-section .feat-header .icon-text .item {
	color: #fff;
    font-size: 14px;
}
.featured-section .feat-header .feat-badge {
	background: var(--primary-soft);
    color: var(--primary);
    border-radius: 20px;
    padding: 3px 12px;
    font-weight: 600;
}
.featured-section .feat-header .price-badge {
	background: var(--primary);
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    border-radius: 20px;
    padding: 0 22px;
    margin-right: -28px;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.featured-section .feat-header .price-badge span:last-child {
    margin-left: 1rem;
    padding-left: 1rem;
    padding-top: 10px;
    padding-bottom: 10px;
    border-left: 1px solid #9a95bf;
}
/* Feat body */
.featured-section .feat-body {
	position: relative;
    /* z-index: 2; */
    margin: 9.65rem 0 0;
}
.featured-section .feat-body .feat-col {
	padding: 14px 24px 0;
    border-right: 1px solid #5c5785;
}
.featured-section .feat-body .feat-col:last-child {
    border-right: none;
}
.featured-section .feat-body .feat-col-first {
	padding-left: 28px;
}
.featured-section .feat-body .feat-col-last {
	padding-right: 28px;
}
.featured-section .feat-body .feat-desc {
	font-size: 14px;
	font-weight: 500;
	color: #eae4f8;
	line-height: 1.62;
	margin-bottom: 18px;
}
.featured-section .feat-body .flex-box .flex-icon{
    border: 1px solid rgba(68, 68, 170, 0.15);
}
.featured-section .feat-body .flex-box .flex-icon img{
    width: 30px;
    height: 30px;
    border-radius: 8px;
    margin-top: -5px;
}
.featured-section .feat-body .event-details .flex-box{
    margin-bottom: 12px;
}
.featured-section .feat-body .event-details .flex-box .flex-info{
    align-self: flex-start;
    line-height: 1.25;
}
.featured-section .feat-body .event-details .flex-box .flex-info .bold-line-sm{
    font-size: 12px !important;
    font-weight: 600;
    color: #eae4f8;
}
.featured-section .feat-body .event-details .flex-box .flex-info .flex-label{
    color: #a6a4bb;
}
.featured-section .feat-body .feat-col-last .flex-box .flex-info{
    line-height: 1.25;
}
.featured-section .feat-body .inline-divider {
    height: 1px;
    background: rgba(123,110,200,0.12);
    margin: 14px 0 12px;
}
.featured-section .feat-body .flex-box .flex-info .uni-name {
	font-size: 12px;
	font-weight: 600;
	color: #4444aa;
	margin-top: 1px;
}
/* Feat footer */
.featured-section .feat-footer {
	position: relative;
	z-index: 2;
	border-top: 1px solid rgba(68, 68, 170, 0.12);
	padding: 14px 28px;
	background: rgb(255 255 255);
}
.featured-section .feat-footer a {
	color: #fff;
}
.featured-section .feat-footer .gen-badge .fi{
    font-size: 11px;
    top: 1px;
    position: relative;
    margin-right: 6px;
}
.featured-section .feat-footer .flex-box img{
    border-radius: 8px;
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
    width: calc(100% - 11rem);
    background: #ddd2db;
    padding: 0.5rem 1rem .95rem;
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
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
/* ─── Event ─── */
.upcoming-section.event .card .card-thumb .thumb-badges .date-badge {
	background: rgba(91, 91, 214, 0.32);
	border: 1px solid rgba(255, 255, 255, 0.18);
}
.upcoming-section.event .card .card-thumb .thumb-badges .price {
	background: var(--primary);
}
.upcoming-section.event .card .card-thumb .thumb-format {
	background: var(--primary);
}
.upcoming-section.event .card .card-body .gen-badge.event {
    background: var(--primary-soft);
    color: var(--primary);
    width: fit-content;
}
.upcoming-section.event .card .card-body .icon-text .fi {
	color: var(--primary);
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

.speaker-box .item.drop-pop:first-child .drop-popup{
    left: 145%;
}
.speaker-box .item.drop-pop:first-child .drop-popup::after {
    left: 33%;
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
                        <li class="breadcrumb-item active" aria-current="page">All Event</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12">
                <!-- Featured Event -->
                @if($latestEvent && !empty($latestEvent))
                    <div class="featured-section mb-4">
                        <div class="event-banner">
                            <div class="inner">
                                <div class="bold-line">
                                    <a href="{{ url('/event/details/'. $latestEvent->id) }}" class="title hov_clr">{{ $latestEvent->title }}</a>
                                </div>
                                <p class="mb-4">{{ $latestEvent->summary }}</p>
                                @php
                                    $hasSpeakersContent = $latestEvent->speakers && $latestEvent->speakers->isNotEmpty();
                                @endphp
                                @if($hasSpeakersContent)
                                    <div class="speaker-text">Speakers</div>
                                    <div class="speaker-box">
                                        @foreach($latestEvent->speakers as $speaker)
                                        <div class="item drop-pop">
                                            @if($speaker->photo)
                                                <img src="{{ tmp_aws_media($speaker->photo) }}" class="img-fluid" alt="Speaker">
                                            @else
                                                <div class="name-text">
                                                    {{
                                                        collect(explode(' ', $speaker->name))
                                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                            ->take(2)
                                                            ->implode('')
                                                    }}
                                                </div>
                                            @endif
                                            <div class="drop-popup">
                                                <div class="bold-line-sm">{{ $speaker->name }}</div>
                                                <div class="light-text">{{ $speaker->designation }}</div>
                                                <div class="light-text">{{ $speaker->university }}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                        @foreach($latestEvent->speakers as $speaker)
                                        <div class="item drop-pop">
                                            @if($speaker->photo)
                                                <img src="{{ tmp_aws_media($speaker->photo) }}" class="img-fluid" alt="Speaker">
                                            @else
                                                <div class="name-text">
                                                    {{
                                                        collect(explode(' ', $speaker->name))
                                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                            ->take(2)
                                                            ->implode('')
                                                    }}
                                                </div>
                                            @endif
                                            <div class="drop-popup">
                                                <div class="bold-line-sm">{{ $speaker->name }}</div>
                                                <div class="light-text">{{ $speaker->designation }}</div>
                                                <div class="light-text">{{ $speaker->university }}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                        @foreach($latestEvent->speakers as $speaker)
                                        <div class="item drop-pop">
                                            @if($speaker->photo)
                                                <img src="{{ tmp_aws_media($speaker->photo) }}" class="img-fluid" alt="Speaker">
                                            @else
                                                <div class="name-text">
                                                    {{
                                                        collect(explode(' ', $speaker->name))
                                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                            ->take(2)
                                                            ->implode('')
                                                    }}
                                                </div>
                                            @endif
                                            <div class="drop-popup">
                                                <div class="bold-line-sm">{{ $speaker->name }}</div>
                                                <div class="light-text">{{ $speaker->designation }}</div>
                                                <div class="light-text">{{ $speaker->university }}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- Featured header -->
                        <div class="feat-header">
                            <div class="row align-items-center g-2">
                                <div class="col">
                                    @php
                                        $aud_country = optional($latestEvent->audienceCountry)->name;
                                    @endphp
                                    @if($latestEvent->audience_country == 1000)
                                        <span class="icon-text me-3">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                Open To All 
                                            </span>
                                        </span>
                                    @elseif($aud_country)
                                        <span class="icon-text me-3">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                {{ $aud_country }}
                                            </span>
                                        </span>
                                    @endif
                                </div>
                                <div class="col-auto">
                                    <span class="gen-badge price-badge ms-2">
                                        @php
                                            $isFree = $latestEvent->admission_type === 'free';
                                            $amount = $latestEvent->admission_amount;
                                            $formattedAmount = fmod($amount, 1) == 0
                                                ? number_format($amount, 0)
                                                : number_format($amount, 2);
                                        @endphp

                                        @if(!$isFree && !empty($amount))
                                            <span>
                                                {{ $latestEvent->admission_currency }}
                                                {{ $formattedAmount }}
                                            </span>
                                        @else
                                            <span>Free</span>
                                        @endif

                                        <span>Event</span>
                                    </span> 
                                </div>
                            </div>
                        </div>
                        <!-- 3-column body -->
                        <div class="feat-body">
                            <div class="row g-0">
                                <!-- Col 1: Event info -->
                                <div class="col-lg-3 feat-col feat-col-first">
                                    <div class="event-details">
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-calendar"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Date </div>
                                                @php
                                                    $eventStartDate = \Carbon\Carbon::parse($latestEvent->start_date);
                                                    $eventEndDate = \Carbon\Carbon::parse($latestEvent->end_date);
                                                @endphp
                                                <span class="bold-line-sm">
                                                    {{ $eventStartDate->format('d M Y') }}
                                                </span>
                                                <span class="gen-badge ms-2">{{ $eventStartDate->format('l') }}</span>
                                            </div>
                                        </div>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Time &amp; Duration </div>
                                                <span class="bold-line-sm">
                                                    @php
                                                        $tz = 'UTC';
                                                        $now = \Carbon\Carbon::now($tz);
                                                        $startDateTime = \Carbon\Carbon::parse($latestEvent->start_date , $tz);
                                                        $endDateTime = \Carbon\Carbon::parse($latestEvent->end_date, $tz);
                                                        $isEnded = $now->greaterThan($endDateTime);
                                                        $duration = $startDateTime->diff($endDateTime);
                                                    @endphp

                                                    {{ $startDateTime->format('g:i A') }}
                                                    -
                                                    {{ $endDateTime->format('g:i A') }}
                                                    @if($duration->days || $duration->h || $duration->i)
                                                        (
                                                        @if($duration->days)
                                                            {{ $duration->days }}d
                                                        @endif

                                                        @if($duration->h)
                                                            {{ $duration->h }}h
                                                        @endif

                                                        @if($duration->i)
                                                            {{ $duration->i }}m
                                                        @endif
                                                        )
                                                    @endif

                                                </span>
                                                @if($isEnded)
                                                    <span class="gen-badge red ms-2">
                                                        Expired
                                                    </span>
                                                @else
                                                    {{-- @php
                                                        $duration = $startDateTime->diff($endDateTime);
                                                        $hours = $duration->h;
                                                        $minutes = $duration->i;
                                                    @endphp

                                                    @if($hours > 0 || $minutes > 0)
                                                        <span class="gen-badge red ms-2">
                                                            @if($hours > 0)
                                                                {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                                                            @endif
                                                            @if($minutes > 0)
                                                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                                                            @endif
                                                        </span>
                                                    @endif --}}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @php
                                            $isOnline = $latestEvent->session_format == 'online';
                                            $isInPerson = $latestEvent->session_format == 'in_person';
                                        @endphp
                                        @if($isOnline || $isInPerson)
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                @if($isOnline)
                                                    <i class="fi fi-rr-video-camera-alt"></i>
                                                @else
                                                    <i class="fi fi-rr-marker"></i>
                                                @endif
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Event Format </div>
                                                <span class="bold-line-sm">
                                                    {{ $isOnline ? 'Online' : 'In Person' }}
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                        {{-- @if($latestEvent->venue_name || $latestEvent->venue_city || $latestEvent->venue_address)
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-marker"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Venue </div>
                                                @if($latestEvent->venue_name)
                                                    <span class="bold-line-sm">{{ $latestEvent->venue_name }}</span>
                                                    @if($latestEvent->venue_city || $latestEvent->venue_address)
                                                        <br>
                                                    @endif
                                                @endif
                                                @php
                                                    $addressParts = array_filter([$latestEvent->venue_city, $latestEvent->venue_address]);
                                                    $addressString = implode(', ', $addressParts);
                                                @endphp

                                                @if($addressString)
                                                    <span class="light-text">{{ $addressString }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @endif --}}
                                        @if(!empty($latestEvent->registration_deadline))
                                            @php
                                                $deadlineStr = $latestEvent->registration_deadline;
                                                $deadlineDate = \Carbon\Carbon::parse($deadlineStr, 'UTC');
                                                $daysLeft = now()->diffInDays($deadlineDate, false);
                                            @endphp
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Registration Closes </div>
                                                <span class="bold-line-sm">
                                                    {{ $deadlineDate->format('d M Y, g:i A') }}
                                                    @if($daysLeft > 0)
                                                        <span class="text-success">({{ $daysLeft }} days left)</span>
                                                    @elseif($daysLeft == 0)
                                                        <span class="text-warning">(Last day)</span>
                                                    @else
                                                        <span class="text-danger">(Closed)</span>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <!-- Col 2: Event details -->
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @if($latestEvent->audiences && $latestEvent->audiences->isNotEmpty())
                                        @php
                                            $audienceList = [
                                                1 => 'Student',
                                                2 => 'PhD Applicant',
                                                3 => 'PhD Candidate',
                                                4 => 'Post Doctoral Researcher',
                                                5 => 'Academic Faculty',
                                                6 => 'Research Professional',
                                            ];
                                        @endphp
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Suitable for </div>
                                                <div class="bold-line-sm">
                                                    {{
                                                        $latestEvent->audiences
                                                            ->pluck('audience')
                                                            ->map(fn ($id) => $audienceList[$id] ?? '')
                                                            ->implode(', ')
                                                    }}
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @if($latestEvent->level)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-stats"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Level </div>
                                                    <div class="bold-line-sm">
                                                        @if($latestEvent->level == 'beginner')
                                                            Beginner
                                                        @elseif($latestEvent->level == 'intermediate')
                                                            Intermediate
                                                        @elseif($latestEvent->level == 'advanced')
                                                            Advanced
                                                        @elseif($latestEvent->level == 'all_levels')
                                                            All Levels
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @php
                                            $isCompletion = $latestEvent->certificate_completion;
                                            $isParticipation = $latestEvent->certificate_participation;
                                        @endphp
                                        @if($isCompletion == 1 || $isParticipation == 1)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-diploma"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Certificate </div>
                                                    @if($isCompletion == 1)
                                                        <div class="bold-line-sm"> Completion</div>
                                                    @elseif($isParticipation == 1)
                                                        <div class="bold-line-sm"> Participation</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        {{-- @if($latestEvent->admission_currency && $latestEvent->admission_amount)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-ticket"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Admission Fees </div>
                                                    <div class="bold-line-sm">{{ $latestEvent->admission_currency ?? ''}} {{ number_format($latestEvent->admission_amount ?? 0) }}</div>
                                                </div>
                                            </div>
                                        @endif --}}
                                        @if($latestEvent->host_member_id || $latestEvent->host_company_id)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    @if(!empty($latestEvent->host_member_id))
                                                        @php
                                                            $host_photo = optional($latestEvent->hostMember)->profile_photo ?? '';
                                                        @endphp
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @elseif(!empty($latestEvent->host_company_id))
                                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Host </div>
                                                    <div class="bold-line-sm">
                                                        @if($latestEvent->host_member_id)
                                                            {{ optional($latestEvent->hostMember)->first_name }}
                                                            {{ optional($latestEvent->hostMember)->last_name }}

                                                        @elseif($latestEvent->host_company_id)
                                                            {{ optional($latestEvent->hostCompany)->name }}
                                                        @endif
                                                    </div>
                                                    @if($latestEvent->host_member_id)
                                                        <div class="flex-label">{{ optional($latestEvent->hostMember)->designation }}</div>
                                                        <div class="flex-label">{{ optional($latestEvent->hostMember)->university }}, {{ optional(optional($latestEvent->hostMember)->instituteCountry)->name ?? ''  }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Footer bar -->
                        <div class="feat-footer">
                            <div class="row align-items-center g-2">
                                <div class="col-auto">
                                    <div class="flex-box big">
                                        {{-- <div class="flex-icon"> --}}
                                            {{-- <i class="fi fi-rr-home"></i> --}}
                                            <img src="{{ asset('/web/images/ra-square-logo-blue.png') }}" height="32" alt="">
                                        {{-- </div> --}}
                                        <div class="flex-info">
                                            <div class="flex-label">Event By</div>
                                            <div class="bold-line-sm">
                                                {{ $latestEvent->event_by ?: 'Research Café' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if(!$hasEventBooked)
                                    @php
                                        $totalReg = $latestEvent->event_reg_members_count ?? 0;
                                        $maxCapacity = (int) ($latestEvent->capacity ?? 0);
                                        $remaining = max($maxCapacity - $totalReg, 0); // never negative
                                        $isFull = $remaining === 0;

                                        // percentage booked
                                        $percentBooked = $maxCapacity > 0 ? ($totalReg / $maxCapacity) * 100 : 0;

                                        // show warning when 80%+ booked (20% left)
                                        $showLimited = $percentBooked >= 80;

                                        // Registration deadline check
                                        $registrationClosed = false;

                                        if (!empty($latestEvent->registration_deadline)) {
                                            $deadline = \Carbon\Carbon::parse($latestEvent->registration_deadline);

                                            // Deadline date passed
                                            $registrationClosed = now()->gt($deadline);
                                        }

                                        // Disable registration if full OR deadline passed
                                        // $isClosed = $isFull || $registrationClosed;
                                        $isClosed = $registrationClosed;


                                    @endphp

                                    <div class="col d-flex justify-content-end align-items-center gap-3">
                                        <span class="gen-badge {{ $isFull ? 'gray' : 'red' }}">
                                            <i class="fi fi-rr-user"></i>
                                            @if($isFull)
                                                Full · Participant limit to {{ $maxCapacity }}
                                            @else
                                            @if($showLimited)
                                                Only {{ $remaining }} seats left ·
                                            @endif
                                                Participant limit to {{ $maxCapacity }}
                                            @endif
                                        </span>
                                        <span class="gen-badge">Live Q&amp;A</span>

                                        {{-- <a href="{{ $isFull ? 'javascript:void(0)' : url('reserve-a-seat-new') . '/' . $latestEvent->id }}">
                                            <button class="btn-rc btn-rc-primary {{ $isFull ? 'pointer-events-none opacity-50' : '' }}">
                                                {{ $isFull ? 'Reserve Closed' : 'Reserve a Seat' }}
                                            </button>
                                        </a> --}}

                                        <a href="{{ $isClosed ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestEvent->id) }}">
                                            <button class="btn-rc btn-rc-primary {{ $isClosed ? 'pointer-events-none opacity-50' : '' }}">
                                                {{ $isClosed ? 'Reserve Closed' : 'Reserve a Seat' }}
                                            </button>
                                        </a>
                                    </div>
                                @else
                                    <div class="col d-flex justify-content-end align-items-center gap-3">
                                        <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="My Booking">
                                            <span class="gen-badge gray"> You have already reserved </span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="featured-bottomline"></div>
                    </div>
                @endif
                <div class="form_box mb-4">
                    <div class="items">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="search_text" placeholder="" name="search_text" required="" autocomplete="off">
                                    <label for="search_text">Search by event name or keywords</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <select name="format" id="format" required="">
                                        <option disabled="" selected="" value="">Choose one....</option>
                                        <option value="online">Online</option>
                                        <option value="in_person">In Person</option>
                                    </select>
                                    <label for="destination">Choose Format</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="" class="date-range" placeholder="" name="" required="" autocomplete="off">
                                    <label for="search_text">Search by Date</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <select name="format" id="format" required="">
                                        <option disabled="" selected="" value="">Choose one....</option>
                                        <option value="free">Free</option>
                                        <option value="paid">Paid</option>
                                    </select>
                                    <label for="destination">Suitable For</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btns text-center">
                        <a href="{{ url()->current()}}" class="btn gen_btn_cl ref_button"><i class="fi fi-rr-refresh"></i></a>
                        <button class="btn gen_btn search_button">Search</button>
                    </div>
                </div>
                <!-- Upcoming Events -->
                <div class="upcoming-section event mb-4">
                    <div class="row">
                        <div class="col-md-10 pe-0">
                            <div class="sec-label">Upcoming Events</div>
                        </div>
                        <div class="col-md-2">

                        </div>
                    </div>
                    <div class="row g-3">
                        <!-- Card 1 -->
                        @if($events->count() > 0)
                            @forelse($events as $event)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-thumb">
                                            <div class="thumb-bg">
                                                <img src="{{ asset('web/images/event_bg.jfif') }}" class="img-fluid" alt="">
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
                                            <div class="gen-badge event mb-2">Event</div>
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

                                                            By &nbsp;<strong>{{ $hostName }}</strong>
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
                                        <h4 class="text-danger fw-bold mt-3">No Upcoming Events</h4>
                                        <p class="text-muted">Stay tuned! New events will be added soon.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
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
        maxDate: "today",
        allowInput: false
    });
});
</script>
@endpush
