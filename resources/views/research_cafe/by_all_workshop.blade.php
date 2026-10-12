@extends('research_cafe.layouts.master')
@push('title') All Workshop @endpush
@push('css')
<style>
.featured-work-course {
    position: relative;
    overflow: hidden;
    border-radius: var(--radius);
}
.featured-work-course .featured-banner{
    position: absolute;
    left: 0;
    width: 100%;
    /* height: 60%; */
    height: 12rem;
    background-image: url('web/images/resized_image_768x512.png');
    background-size: cover;
    background-position: center;
    z-index: 1;
}
.featured-work-course .featured-banner .inner{
    z-index: 2;
    position: inherit;
    align-content: center;
    padding: 4rem 3rem;
    height: 12rem;
    width: 100%;
}
.featured-work-course .featured-banner .inner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
}
.featured-work-course .featured-banner .inner * {
    z-index: 2;
    position: relative;
}
.featured-work-course .featured-banner .inner .title{
    font-size: 20px !important;
    font-weight: 700;
    color: #fff;
    margin-bottom: .3rem;
    display: block;
}
.featured-work-course .featured-banner .inner p{
    color: #c4c2d2;
    font-size: 1rem;
    font-weight: 500;
}
.featured-work-course .featured-header {
    position: relative;
    z-index: 2;
    padding: 16px 28px 12px;
    border-bottom: 1px solid rgba(68, 68, 170, 0.14);
}
.featured-work-course .featured-header a {
    color: #fff;
}
.featured-work-course .featured-header .icon-text .item {
    color: #fff;
    font-size: 14px;
}
.featured-work-course .featured-header .feat-badge {
    border-radius: 20px;
    padding: 3px 12px;
    font-weight: 600;
}
.featured-work-course .featured-header .price-badge {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    border-radius: 20px;
    padding: 0 22px;
    margin-right: -28px;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.featured-work-course .featured-header .price-badge span:last-child {
    margin-left: 1rem;
    padding-left: 1rem;
    padding-top: 10px;
    padding-bottom: 10px;
}
.featured-work-course .featured-body {
    position: relative;
    z-index: 2;
    /* border: 1px solid #433e6b !important;
    border-radius: 20px;
    margin: 180px 16px 16px; */
    margin: 7.65rem 0 0;
}
.featured-work-course .featured-body .feat-col {
    padding: 14px 24px 0;
}
.featured-work-course .featured-body .feat-col:last-child {
    border-right: none;
}
.featured-work-course .featured-body .feat-col-first {
    padding-left: 28px;
}
.featured-work-course .featured-body .feat-col-last {
    padding-right: 28px;
}
.featured-work-course .featured-body .feat-col .max-participant {
    font-size: 12px;
    font-weight: 600;
    color: #eae4f8;
}
.featured-work-course .featured-body .feat-col .max-participant .fi {
    top: 2px;
    position: relative;
}
.featured-work-course .featured-body .feat-desc {
    font-size: 14px;
    font-weight: 500;
    color: #eae4f8;
    line-height: 1.62;
    margin-bottom: 18px;
}
.featured-work-course .featured-body .flex-box .flex-icon{
    border: 1px solid rgba(68, 68, 170, 0.15);
}
.featured-work-course .featured-body .flex-box .flex-icon img{
    width: 30px;
    height: 30px;
    border-radius: 8px;
    margin-top: -5px;
}
.featured-work-course .featured-body .event-details .flex-box{
    margin-bottom: 12px;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info{
    align-self: flex-start;
    line-height: 1.25;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info .bold-line-sm{
    font-size: 12px !important;
    font-weight: 600;
    color: #eae4f8;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info .flex-label{
    color: #bcb9d9;
}
.featured-work-course .featured-body .feat-col-last .flex-box .flex-info{
    line-height: 1.25;
}
.featured-work-course .featured-body .col-last .d-flex{
    width: fit-content;
    margin-left: auto;
}

.featured-work-course.workshop {
    background: #3e7456;
}
.featured-work-course.course {
    background: #944a30;
}
.featured-work-course.workshop .featured-body .feat-col {
    border-right: 1px solid #57876c;
}
.featured-work-course.course .featured-body .feat-col {
    border-right: 1px solid #956c5d;
}
.featured-work-course.workshop .featured-header .feat-badge {
    background: var(--success-soft);
    color: var(--success);
}
.featured-work-course.course .featured-header .feat-badge {
    background: var(--accent-soft);
    color: var(--accent);
}
.featured-work-course.workshop .featured-header .price-badge {
    background: var(--success);
}
.featured-work-course.course .featured-header .price-badge {
    background: var(--accent-c);
}
.featured-work-course.workshop .featured-header .price-badge span:last-child {
    border-left: 1px solid #91c2a6;
}
.featured-work-course.course .featured-header .price-badge span:last-child {
    border-left: 1px solid #c18f7c;
}
.featured-work-course.workshop .featured-body .col-last .btn-rc-primary{
    background: var(--success);
}
.featured-work-course.workshop .featured-body .col-last .btn-rc-primary:hover{
    background: var(--success-light);
}
.featured-work-course.course .featured-body .col-last .btn-rc-primary{
    background: var(--accent-c);
}
.featured-work-course.course .featured-body .col-last .btn-rc-primary:hover{
    background: var(--accent-light);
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
@php
    $memberTz = local_tz($cafeUser ?? null);
@endphp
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
                <!-- Workshop Strip -->
                @if($latestWorkshop)
                    <div class="featured-work-course mb-4 workshop">
                        <div class="featured-banner">
                            <div class="inner">
                                <div class="bold-line">
                                    <a href="{{ url('/event/details/'.$latestWorkshop->id) }}" class="title hov_clr">{{ $latestWorkshop->title }}</a>
                                </div>
                                <p class="mb-4">{{ $latestWorkshop->summary }}</p>
                            </div>
                        </div>
                        @php
                            $tz = event_timezone($latestWorkshop->time_zone);
                            $now = \Carbon\Carbon::now($tz);
                            $startDateTime = event_session_start($latestWorkshop);
                            $endDateTime = event_session_end($latestWorkshop);
                            if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                $endDateTime->addDay(); // handle overnight event
                            }

                            $duration = $startDateTime->diff($endDateTime);

                            $formats = [
                                'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                'in_person' => ['icon' => 'fi fi-rr-user', 'label' => 'In Person'],
                            ];

                            $format = $formats[$latestWorkshop->session_format] ?? null;

                            $city = $latestWorkshop->venue_city;
                            $country = optional($latestWorkshop->venueCountry)->name;

                            $aud_country = optional($latestWorkshop->audienceCountry)->name;

                            $isFree = $latestWorkshop->admission_type === 'free';

                            $amount = $latestWorkshop->admission_amount;
                            $formattedAmount = fmod($amount, 1) == 0
                                ? number_format($amount, 0)
                                : number_format($amount, 2);


                        @endphp
                        <div class="featured-header">
                            <div class="row align-items-center g-2">
                                <div class="col">
                                    <span class="icon-text me-3">
                                        @if($latestWorkshop->audience_country == 1000)
                                            <div class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                Open To All
                                            </div>
                                        @elseif($aud_country)
                                            <div class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                {{ $aud_country }}
                                            </div>
                                        @endif
                                    </span>
                                </div>
                                <div class="col-auto">
                                    {{-- <span class="gen-badge feat-badge">Featured Workshop</span> --}}
                                    <span class="gen-badge price-badge ms-2">
                                        <span>@if(!$isFree && !empty($amount)) {{ getCurrencyLabel($latestWorkshop->admission_currency) }} {{ $formattedAmount  }}@else Free @endif</span>
                                        <span>Workshop</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="featured-body">
                            <div class="row g-0">
                                <div class="col-lg-3 feat-col feat-col-first">
                                    <div class="event-details">
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-calendar"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Date </div>
                                                <span class="bold-line-sm">
                                                    {{ $startDateTime->setTimezone($memberTz)->format('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Time &amp; Duration </div>
                                                <span class="bold-line-sm">
                                                    {{ $startDateTime->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->setTimezone($memberTz)->format('h:i A') }}
                                                    @php
                                                        $hours = $duration->h;
                                                        $minutes = $duration->i;
                                                        $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                        $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                    @endphp
                                                    {{ $hourLabel . $minuteLabel }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="{{ $format['icon'] }}"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Session Format </div>
                                                <span class="bold-line-sm">
                                                    {{ $format['label'] }}
                                                </span>
                                            </div>
                                        </div>
                                        @php
                                            $deadline = event_registration_deadline($latestWorkshop);
                                            $workDaysLeft = event_registration_days_left($latestWorkshop);
                                        @endphp
                                        @if($deadline)
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Registration Closes </div>
                                                <span class="bold-line-sm">
                                                    {{$deadline->setTimezone($memberTz)->format('d M Y')}}, {{ $deadline->setTimezone($memberTz)->format('h:i A') }}
                                                    @if($workDaysLeft > 0)
                                                        <span class="text-success">({{ $workDaysLeft }} days left)</span>
                                                    @elseif($workDaysLeft == 0)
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
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @php
                                            $hostName = null;
                                            $hostType = null;
                                            $hostUni = null;

                                            if ($latestWorkshop->host_type === 'member' && !empty($latestWorkshop->host_member_id)) {
                                                $hostName = trim(($latestWorkshop->hostMember->first_name ?? '') . ' ' . ($latestWorkshop->hostMember->last_name ?? ''));
                                                $hostType = 'Member';
                                                $hostUni = $latestWorkshop->hostMember->university;
                                            } elseif ($latestWorkshop->host_type === 'company' && !empty($latestWorkshop->host_company_id)) {
                                                $hostName = $latestWorkshop->hostCompany->name ?? '';
                                                $hostType = 'Organisation';
                                                $hostUni = '';
                                            }
                                        @endphp

                                        @if($hostName != null)
                                        <div class="flex-box">
                                            @php
                                                $host_photo = optional($latestWorkshop->hostMember)->profile_photo ?? '';
                                            @endphp
                                            <div class="flex-icon">
                                                @if($latestWorkshop->host_type === 'member')
                                                    @if($host_photo)
                                                        <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                    @else
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                @endif
                                                @if($latestWorkshop->host_type === 'company')
                                                    <i class="fi fi-rr-user"></i>
                                                @endif
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Trainer </div>
                                                <div class="bold-line-sm">{{ $hostName }}</div>
                                                @if(!empty($latestWorkshop->host_member_id))
                                                    <div class="flex-label">{{ optional($latestWorkshop->hostMember)->designation }}</div>
                                                    <div class="flex-label">{{ $hostUni }}, {{ optional(optional($latestWorkshop->hostMember)->instituteCountry)->name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="col-last text-end">
                                        @php
                                            $capacity = (int) ($latestWorkshop->capacity ?? 0);
                                            $totalRegMembers = (int) ($latestWorkshop->event_reg_members_count ?? 0);
                                            $seatsLeft = max($capacity - $totalRegMembers, 0);
                                            $remainingPercentage = $capacity > 0
                                                    ? ($seatsLeft / $capacity) * 100
                                                    : 0;
                                            // Registration deadline check
                                            $registrationClosed = is_event_registration_closed($latestWorkshop);
                                            $isClosed = $registrationClosed;
                                        @endphp
                                        <div class="d-flex mb-2">
                                            @if($seatsLeft == 0)
                                                <span class="gen-badge text-success">Full</span>
                                            @elseif($remainingPercentage < 20)
                                                <span class="gen-badge left">
                                                    Only {{ $seatsLeft }} seats left
                                                </span>
                                            @endif
                                            <span class="max-participant ms-2">
                                                <i class="fi fi-rr-square-info me-1"></i>
                                                Maximum Participant {{ $capacity }}
                                            </span>
                                        </div>
                                        @if(!$hastWorkshopBooked)
                                        @php
                                            $cafeUser = Auth::guard('researchcafe')->user();
                                            $workshopReserveUrl = $isClosed ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestWorkshop->id);
                                            $workshopIsInPerson = ($latestWorkshop->session_format === 'in_person');
                                            $reserveAudienceList = [
                                                1 => 'Student',
                                                2 => 'PhD Applicant',
                                                3 => 'PhD Candidate',
                                                4 => 'Post Doctoral Researcher',
                                                5 => 'Academic Faculty',
                                                6 => 'Research Professional',
                                            ];
                                            $reserveLevelMap = [
                                                1 => 'Student',
                                                2 => 'PhD Applicant',
                                                3 => 'PhD Student',
                                                4 => 'Postdoctoral Researcher',
                                                5 => 'Academic Faculty',
                                                6 => 'Research Professional',
                                            ];
                                            $workshopUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                            $workshopAudienceIds = ($latestWorkshop->audiences && $latestWorkshop->audiences->isNotEmpty())
                                                ? $latestWorkshop->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                : [];
                                            $workshopAudienceMatches = empty($workshopAudienceIds) || in_array($workshopUserLevel, $workshopAudienceIds, true);
                                            $workshopAudienceLabel = empty($workshopAudienceIds)
                                                ? 'all'
                                                : collect($workshopAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                            $workshopCurrentLevelLabel = $reserveLevelMap[$workshopUserLevel] ?? 'Not specified';
                                            $workshopCountryId = (int) ($latestWorkshop->audience_country ?? 0);
                                            $workshopIsOpenToAllLocations = $workshopCountryId == 1000;
                                            $workshopCountryLabel = $workshopIsOpenToAllLocations
                                                ? 'all locations'
                                                : (optional($latestWorkshop->audienceCountry)->name ?? 'the event location');
                                            $workshopCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                            // audience_country = 1000 → open to all locations (no location warning)
                                            $workshopLocationMatches = $workshopIsOpenToAllLocations
                                                || (
                                                    !empty($cafeUser?->present_location)
                                                    && $workshopCountryId > 0
                                                    && (int) $cafeUser->present_location === $workshopCountryId
                                                );
                                            // Audience applies to online + in-person; location only for in-person
                                            $workshopNeedsValidationGate = !$workshopAudienceMatches || ($workshopIsInPerson && !$workshopLocationMatches);
                                        @endphp
                                        <a href="{{ $workshopNeedsValidationGate ? 'javascript:void(0)' : $workshopReserveUrl }}"
                                           @if(!$isClosed && $workshopNeedsValidationGate)
                                               class="js-reserve-seat-location-check"
                                               data-reserve-url="{{ url('reserve-a-seat-new/'.$latestWorkshop->id) }}"
                                               data-audience-match="{{ $workshopAudienceMatches ? '1' : '0' }}"
                                               data-location-match="{{ $workshopLocationMatches ? '1' : '0' }}"
                                               data-item-label="workshop"
                                               data-event-country="{{ $workshopCountryLabel }}"
                                               data-event-audience="{{ $workshopAudienceLabel }}"
                                               data-current-level="{{ $workshopCurrentLevelLabel }}"
                                               data-current-location="{{ $workshopCurrentLocationLabel }}"
                                               data-event-location="{{ $workshopCountryLabel }}"
                                           @endif
                                        >
                                            <button class="btn-rc btn-rc-primary {{ $isClosed ? 'pointer-events-none opacity-50' : '' }}">{{ $isClosed ? 'Reserve Closed' : 'Reserve a Seat' }}
                                                @if(!$isFree && !empty($amount))
                                                    —
                                                    {{ getCurrencyLabel($latestWorkshop->admission_currency) }}
                                                    {{ $formattedAmount }}
                                                @endif
                                            </button>
                                        </a>
                                        @else
                                            <div class="col d-flex justify-content-end align-items-center gap-3">
                                                <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="My Booking">
                                                    <span class="gen-badge gray"> You have already reserved </span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="form_box mb-4">
                    <div class="items">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="search_text" name="search_text" value="{{ request('search_text') }}" placeholder="" autocomplete="off">
                                    <label for="search_text">Search by workshop name or keywords</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <select name="format" id="session_format" class="{{ request('format') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('format') ? 'selected' : '' }} disabled>Choose one....</option>
                                        <option value="online" {{ request('format') === 'online' ? 'selected' : '' }}>Online</option>
                                        <option value="in_person" {{ request('format') === 'in_person' ? 'selected' : '' }}>In Person</option>
                                    </select>
                                    <label for="session_format">Choose Format</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <input type="text" id="date_range" class="date-range" name="date_range" value="{{ request('date_range') }}" placeholder="" autocomplete="off">
                                    <label for="date_range">Search by Date</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="float_item mt-2 no_logo">
                                    <select name="admission_type" id="admission_type" class="{{ request('admission_type') ? 'has-value' : '' }}">
                                        <option value="" {{ !request('admission_type') ? 'selected' : '' }} disabled>Choose one....</option>
                                        <option value="free" {{ request('admission_type') === 'free' ? 'selected' : '' }}>Free</option>
                                        <option value="paid" {{ request('admission_type') === 'paid' ? 'selected' : '' }}>Paid</option>
                                    </select>
                                    <label for="admission_type">Admission Type</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btns text-center">
                        <a href="{{ route('cafe-by-all-workshop') }}" class="btn gen_btn_cl ref_button"><i class="fi fi-rr-refresh"></i></a>
                        <button type="button" class="btn gen_btn search_button">Search</button>
                    </div>
                </div>
                <!-- Upcoming Workshop -->
                <div class="upcoming-section workshop mb-4">
                    <div class="row g-3 mb-4">
                        <!-- Card 1 -->
                        @if($events->count() > 0)
                            @forelse($events as $event)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-thumb">
                                            <div class="thumb-bg">
                                                @php $bannerUrl = !empty($event->banner) ? tmp_aws_media($event->banner) : ''; @endphp
                                                <img src="{{ $bannerUrl ?: asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                            </div>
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
                                            <div class="thumb-badges">
                                                <div class="date-badge">
                                                    {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('d M Y') : '' }}
                                                    <span class="date-badge-sub">{{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('D') : '' }} · {{ $startDateTime ? $startDateTime->copy()->setTimezone($memberTz)->format('h:i A') : '' }} – {{ $endDateTime ? $endDateTime->copy()->setTimezone($memberTz)->format('h:i A') : '' }}</span>
                                                </div>
                                                @if(!$isFree && !empty($amount))
                                                    <span class="gen-badge price">
                                                        {{ getCurrencyLabel($event->admission_currency) }}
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
                                                    @elseif($startDateTime && $endDateTime)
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
                                                @if(!empty($regDeadline))
                                                <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong>
                                                    Closes {{ $regDeadline->copy()->setTimezone($memberTz)->format('d M Y') }}
                                                </div>
                                                @endif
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
        minDate: 'today',
        allowInput: false,
        defaultDate: @json(request('date_range') ? explode(' to ', request('date_range')) : [])
    });

    $('#session_format, #admission_type').on('change', function () {
        $(this).toggleClass('has-value', !!$(this).val());
    });

    $('.search_button').on('click', function () {
        var params = new URLSearchParams();
        var searchText = ($('#search_text').val() || '').trim();
        var format = $('#session_format').val();
        var dateRange = ($('#date_range').val() || '').trim();
        var admissionType = $('#admission_type').val();

        if (searchText) params.set('search_text', searchText);
        if (format) params.set('format', format);
        if (dateRange) params.set('date_range', dateRange);
        if (admissionType) params.set('admission_type', admissionType);

        var baseUrl = @json(route('cafe-by-all-workshop'));
        var query = params.toString();
        window.location.href = query ? baseUrl + '?' + query : baseUrl;
    });
});
</script>
<script>
(function () {
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a.js-reserve-seat-location-check');
        if (!link) return;

        e.preventDefault();

        var reserveUrl = link.getAttribute('data-reserve-url');
        var audienceMatches = link.getAttribute('data-audience-match') === '1';
        var locationMatches = link.getAttribute('data-location-match') === '1';
        var itemLabel = link.getAttribute('data-item-label') || 'event/course/workshop';
        var eventCountry = link.getAttribute('data-event-country') || 'the event location';
        var eventAudience = link.getAttribute('data-event-audience') || 'the selected';
        var currentLevel = link.getAttribute('data-current-level') || 'Not specified';
        var currentLocation = link.getAttribute('data-current-location') || 'Not specified';
        var eventLocation = link.getAttribute('data-event-location') || eventCountry;

        if (!reserveUrl) return;

        if (!audienceMatches) {
            var audienceText = (itemLabel === 'event')
                ? '<span style="color:#000;">This <strong>event</strong> is suitable for</span><br><span style="color:#000;"><strong>' + eventAudience + '</strong> only.</span>'
                : '<span style="color:#000;">This <strong>' + itemLabel + '</strong> is designed for</span><br><span style="color:#000;"><strong>' + eventAudience + '</strong> Only.</span>';

            swal({
                title: "You're not eligible",
                text: audienceText,
                html: true,
                type: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (locationMatches || eventLocation === 'all locations') {
            window.location.href = reserveUrl;
            return;
        }

        swal({
            title: 'Location Check',
            text: '<span style="color:#000;">This is an in-person <strong>' + itemLabel + '</strong> in <strong>' + eventLocation + '</strong>.</span><br><span style="color:#000;">Your current location is showing as <strong>' + currentLocation + '</strong>.</span>',
            html: true,
            type: 'warning',
            confirmButtonText: 'OK'
        });
    });
})();
</script>
@endpush
