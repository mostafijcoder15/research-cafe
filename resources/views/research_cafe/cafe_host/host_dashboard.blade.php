@extends('research_cafe.layouts.master')
@push('title') Host Dashboard @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .hero h1 span {
        font-weight: 400;
    }
    .hero .hero-sub .fi {
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .hero-sub .bold {
        font-weight: 700;
    }

    .hero .welcome-flex{
        display: flex;
        gap: 16px;
        width: 100%;
    }
    .hero .welcome-flex .left{
        width: 5.5rem;
        height: 5.5rem;
        position: relative;
        /* overflow: hidden; */
    }
    .hero .welcome-flex .right{
        width: calc(100% - 4.5rem);
        align-items: center;
    }
    .hero .welcome-flex .left .user-box{
        width: 5.5rem;
        height: 5.5rem;
        position: relative;
        display: flex;
        border-radius: 9px;
        background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
        /* border: 2px solid rgb(217 217 233); */
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        letter-spacing: -0.5px;
        top: 4px;
    }
    .hero .welcome-flex .left .user-box img{
        height: 100%;
        border-radius: 8px;
    }
    .hero .welcome-flex .left .user-box .upload-btn{
        position: absolute;
        right: -5px;
        bottom: -5px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        border: 2px solid #fff;
    }
    .hero .welcome-flex .right h1 span{
        font-weight: 400;
    }
    .hero .welcome-flex .right .hero-sub .fi{
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .welcome-flex .right .hero-sub img{
        width: 1.25rem;
        border-radius: .25rem;
        margin-left: .25rem;
    }
    .hero .welcome-flex .right .hero-sub .bold{
        font-weight: 700;
    }
    /* ── About Section ── */
    .about-section{
        /* background: linear-gradient(135deg, var(--primary-soft), #f0eeff);
        border: 1.5px solid rgba(91, 91, 214, 0.18); */
    }
    .about-section .sec-label .btn-rc-light{
        position: absolute;
        right: 28px;
    }
    .about-section .card-header-rc.with-sub {
        position: relative;
        align-items: start;
    }
    .about-section .card-header-rc.with-sub .light-text {
        display: block;
        position: absolute;
        left: 2.5rem;
        top: .85rem;
    }
    .about-section .card-header-rc.with-sub .card-icon {
        margin-top: 0.2rem;
    }
    /* ── Section Controls Row ── */
    .section-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .section-controls .tab-bar {
        display: flex;
        align-items: center;
        gap: 2px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 4px;
        width: fit-content;
    }
    .section-controls .tab-bar .tab-btn {
        padding: .48rem .75rem;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border: none;
        background: transparent;
        font-family: var(--font);
        transition: all .18s;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .section-controls .tab-bar .tab-btn#tab-approval{
        color: #d97706;
    }
    .section-controls .tab-bar .tab-btn.active {
        background: #50519e;
        color: #fff;
    }
    .section-controls .tab-bar .tab-btn.active.event {
        background: var(--primary);
    }
    .section-controls .tab-bar .tab-btn.active.workshop {
        background: var(--success);
    }
    .section-controls .tab-bar .tab-btn.active.course {
        background: var(--accent-c);
    }
    .section-controls .tab-bar .tab-btn.active.archive {
        background: #4a5568;
    }
    .section-controls .tab-bar .tab-btn.active.draft {
        background: #7a779a;
    }
    .section-controls .tab-bar .tab-btn.active.approval {
        background: #e38806;
        color: #fff !important;
    }
    .section-controls .tab-bar .tab-btn .fi {
        top: 1px;
        position: relative;
        margin-right: 2px;
    }
    .section-controls .section-filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-controls .section-filter-group .sec-filter {
        font-family: var(--font);
        font-size: 12px;
        font-weight: 600;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 5px 28px 5px 10px;
        background: var(--surface) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%237a779a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center;
        color: var(--navy);
        outline: none;
        cursor: pointer;
        appearance: none;
    }
    .section-controls .section-filter-group .sec-filter:focus {
        border-color: var(--primary);
    }
    .section-controls .section-filter-group .bc-search {
        position: relative;
    }
    .section-controls .section-filter-group .bc-search input {
        width: 220px;
        font-family: var(--font);
        font-size: 13px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 6px 14px 6px 36px;
        background: var(--surface);
        color: var(--navy);
        outline: none;
        transition: border-color .15s;
    }
    .section-controls .section-filter-group .bc-search input:focus {
        border-color: var(--primary);
    }
    .section-controls .section-filter-group .bc-search input::placeholder {
        color: var(--text-muted);
    }
    .section-controls .section-filter-group .bc-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    /* ── Cards Grid (list-only) Old backup in NP ── */
    .list-view .item-col{
        margin-bottom: 1rem;
    }
    /* ── ITEM CARD ── */
    .list-view .item-card {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        transition: transform .18s;
        animation: fadeUp .35s ease-out both;
        display: flex;
        flex-direction: row;
        align-items: stretch;
        min-height: 96px;
        height: 100%;
        position: relative;
    }
    .list-view .item-card .item-card-body {
        padding: 18px 20px 14px 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
        justify-content: center;
    }
    .list-view .item-card .item-card-body .flex-box{
        display: flex;
        width: 100%;
    }
    .list-view .item-card .item-card-body .flex-box .left{
        width: 5.75rem;
    }
    .list-view .item-card .item-card-body .flex-box .right{
        width: calc(100% - 5.75rem);
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box{
        background: var(--primary-soft);
        border: 1px solid #c8c8f0;
        border-radius: var(--radius-sm);
        width: 4.5rem;
        height: 4.5rem;
        text-align: center;
        align-content: space-evenly;
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box .date{
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
        color: var(--navy);
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box .month{
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--navy);
    }
    .list-view .item-card .item-card-body .item-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        align-items: center;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge {
        text-transform: uppercase;
        font-weight: 500;
        letter-spacing: 1px;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.event {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.workshop {
        background: var(--success-soft);
        color: var(--success);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.course {
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.green {
        text-transform: none;
        letter-spacing: normal;
        background: #ffffff;
        color: var(--text-muted);
    }
    .list-view .item-card .item-card-body .item-card-head .bold-line {
        color: var(--navy);
        line-height: 1.3;
        flex: 1;
        margin-top: 6px;
        margin-bottom: -5px;
    }
    .list-view .item-card .item-card-body .item-card-head .bold-line a {
        color: inherit;
    }
    .list-view .item-card.event-card .item-card-body .flex-box .left .date-box{
        border-color: #c8c8f0;
    }
    .list-view .item-card.event-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.event-card .item-card-body .flex-box .left .date-box .month{
        color: var(--primary);
    }
    .list-view .item-card.event-card .item-card-body .icon-text .item i {
        color: var(--primary);
    }
    .list-view .item-card.event-card .item-card-body .icon-text .item a {
        color: var(--primary);
    }
    .list-view .item-card.course-card .item-card-body .flex-box .left .date-box{
        background: var(--accent-soft);
        border-color: #f5b89a;
    }
    .list-view .item-card.course-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.course-card .item-card-body .flex-box .left .date-box .month{
        color: var(--accent-c);
    }
    .list-view .item-card.course-card .item-card-body .icon-text .item i {
        color: var(--accent-c);
    }
    .list-view .item-card.course-card .item-card-body .icon-text .item a {
        color: var(--accent-c);
    }
    .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box{
        background: var(--success-soft);
        border-color: #a8ddd5;
    }
    .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box .month{
        color: var(--success);
    }
    .list-view .item-card.workshop-card .item-card-body .icon-text .item i {
        color: var(--success);
    }
    .list-view .item-card.workshop-card .item-card-body .icon-text .item a {
        color: var(--success);
    }
    .list-view .item-card .item-card-body .submitted-on {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        display: block;
        margin-top: 4px;
    }
    .list-view .item-card .item-card-body .submitted-on .fi {
        top: 2px;
        position: relative;
        margin-right: 4px;
    }
    /* Right panel */
    .list-view .item-card .item-card-footer {
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        align-items: stretch;
        justify-content: center;
        gap: 8px;
        padding: 12px 16px;
        min-width: 270px;
        max-width: 296px;
        background: #cfc4f4a6;
        border-radius: 0 var(--radius) var(--radius) 0;
    }
    .list-view .list-right {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .list-view .item-card .item-card-footer .item-stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 4px;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat {
        padding: 6px 4px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 6px;
        text-align: center;
        width: 4rem;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat .item-stat-val {
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
        display: block;
        line-height: 1;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat .item-stat-lbl {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--text-muted);
        display: block;
        margin-top: 3px;
    }
    .list-view .item-card .item-card-footer .status-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .list-view .item-card .item-card-footer .status-badge::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }
    .list-view .item-card .item-card-footer .status-badge.upcoming {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .list-view .item-card .item-card-footer .status-badge.ongoing {
        background: var(--warning-soft);
        color: var(--warning);
    }
    .list-view .item-card .item-card-footer .status-badge.completed {
        background: var(--success-soft);
        color: var(--success);
    }
    .list-view .item-card .item-card-footer .status-badge.draft {
        background: var(--bg);
        color: var(--text-muted);
    }
    .list-view .item-card .item-card-footer .status-badge.approval {
        background: #fbf4d7;
        color: #d97706;
    }
    .list-view .item-card .item-card-footer .status-badge.cancelled {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .list-view .item-card .item-card-footer .card-actions {
        display: flex;
        gap: 6px;
        align-self: self-end;
    }
    /* Empty State */
    .no-results {
        text-align: center;
        padding: 48px 20px;
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }
    .no-results .no-results-icon {
        font-size: 32px;
        margin-bottom: 10px;
        opacity: .4;
    }
    .no-results .no-results p {
        font-size: 14px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 4px;
    }
    .no-results .no-results span {
        font-size: 13px;
        color: var(--text-muted);
    }
    .no-results.hidden {
        display: none !important;
    }
    /* Modal */
    .create-new-btn{
        position: absolute;
        bottom: -46px;
        right: 13px;
    }
    .create-new-btn .fi{
        font-size: .6rem;
        margin-right: 4px;
    }
    .create-modal{
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        align-items: center;
        justify-content: center;
        background: rgba(30, 27, 58, .55);
        backdrop-filter: blur(4px);
    }
    .create-modal .create-modal-content{
        width: 90%;
        max-width: 328px;
        padding: 28px 30px;
        border-radius: 16px;
        background: var(--surface);
        animation: fadeUp .25s ease-out;
    }
    .create-modal .create-modal-content .create-modal-header{
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .create-modal .create-modal-content .create-modal-header .create-modal-title{
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
    }
    .create-modal .create-modal-content .create-modal-header .create-modal-close{
        border: none;
        background: none;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
        color: var(--text-muted);
    }
    .create-options{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .create-options .create-card{
        text-align: center;
        padding: 20px 10px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        cursor: pointer;
        transition: all .15s ease;
        width: 8rem;
    }
    .create-options .create-card:hover{
        transform: translateY(-2px);
    }
    .create-options .create-card .create-icon{
        font-size: 22px;
        margin-bottom: 8px;
    }
    .create-options .create-card .create-label{
        font-size: 12px;
        font-weight: 800;
    }
    .create-options .create-card .create-desc{
        margin-top: 2px;
        font-size: 10px;
        color: var(--text-muted);
    }
    .create-options .create-card.course-card .create-icon, .create-options .create-card.course-card .create-label{
        color: var(--accent-c);
    }
    .create-options .create-card.workshop-card .create-icon, .create-options .create-card.workshop-card .create-label{
        color: var(--success);
    }
    .create-options .create-card.course-card:hover{
        background: var(--accent-soft);
        border-color: #f5b89a;
    }
    .create-options .create-card.workshop-card:hover{
        background: var(--success-soft);
        border-color: #a8ddd5;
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

                                <div class="sec-eyebrow">Host Dashboard</div>
                                <div class="welcome-flex">
                                    <div class="left">
                                        @php
                                            $hostUserDetails = $hostUser->user; 
                                            $hasPhoto = !empty($hostUserDetails->profile_photo);
                                        @endphp
                                        <form class="photo_form" method="POST" action="{{ route('ajax-post',['name'=>'profile_photo_upload']) }}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="user-box {{ $hasPhoto ? 'saved' : '' }}">

                                                    <span id="initials" class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                        {{ strtoupper(substr($hostUserDetails->first_name ?? '', 0, 1) . substr($hostUserDetails->last_name ?? '', 0, 1)) }}
                                                    </span>

                                                    <img
                                                    src="{{ $hasPhoto
                                                            ? tmp_aws_media($hostUserDetails->profile_photo)
                                                            : asset('web/images/01.jpg') }}"
                                                    id="profilePreview"
                                                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                    alt="Profile">

                                                <div class="image-actions">
                                                    <label for="profilePhoto" class="upload-btn">
                                                        <i class="fi fi-rr-camera"></i>
                                                    </label>

                                                     <button class="upload-btn d-none"
                                                            id="savePhotoBtn">
                                                        <i class="fi fi-rr-disk"></i>
                                                    </button>

                                                </div>

                                                <input type="file"
                                                    id="profilePhoto"
                                                    name="profile_photo"
                                                    accept="image/*"
                                                    hidden>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="right">
                                        <h1>Welcome back,<br><span>{{ $hostUserDetails->first_name }} {{ $hostUserDetails->last_name }}</span></h1>
                                        <span class="hero-sub">
                                            <i class="fi fi-rr-calendar-day"></i>
                                            Upcoming sessions this month <span class="bold">{{ $totalUpcomingCurrentMonth }}</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- <h1>
                                    Hello,
                                    <br>
                                    @php
                                       $hostUserDetails = $hostUser->user; 
                                    @endphp
                                    <span>{{ $hostUserDetails->first_name }} {{ $hostUserDetails->last_name }}</span>
                                </h1>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar-day"></i>
                                    Upcoming sessions this month <span class="bold">{{ $totalUpcomingCurrentMonth }}</span>
                                </span> --}}
                                {{-- <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-hourglass-start"></i>
                                    Pending payment approvals <span class="bold">2</span>
                                </span> --}}
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalSession }}</div>
                                        <div class="stat-label">Total Sessions</div>
                                        <div class="stat-delta"> {{ $totalUpcomingCurrentMonth }} this month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value"> {{ $totalUpcoming }}</div>
                                        <div class="stat-label">Upcoming</div>
                                        <div class="stat-delta">Next: {{ $nextUpcomingDate ? \Carbon\Carbon::parse($nextUpcomingDate)->format('d M') : '' }}</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value text-warning">0</div>
                                        <div class="stat-label">Total Earnings (70%)</div>
                                        <div class="stat-delta">£0 vs last month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value text-danger">-</div>
                                        <div class="stat-label">Pending Actions</div>
                                        <div class="stat-delta text-danger">Needs attention</div>
                                    </div>
                                </div>
                                <button class="btn gen_btn create-new-btn" onclick="openCreateModal()">
                                    <i class="fi fi-rr-plus"></i> Create New Session
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="rc-card about-section mb-4">
                    <div class="card-header-rc with-sub">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Short Bio / Areas of Expertise</span>
                        <span class="light-text">This help members to learn about your background and expertise before they reserve their spot.</span>
                        <div class="card-header-right">
                            <button class="btn-edit edit-about">
                                <i class="fi fi-rr-pencil"></i> Update
                            </button>
                        </div>
                    </div>

                    <p class="mt-3 mb-0 about-text">{{ $hostUser->about_yourself }}</p>
                    <form method="POST" action="{{route('ajax-post', ['name'=>'update_about_yourself'])}}"  class="update_about_form">
                        <div class="row edit-about-form mt-3"> 
                            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                            <div class="col-md-10 pe-0">
                                <textarea class="form-control" name="about_yourself"  rows="2" placeholder="Enter text here ...">{{ $hostUser->about_yourself }}</textarea>
                            </div>
                            <div class="col-md-2 text-center">
                                <button type="button" class="btn gen_btn_cl mt-2 close-about-form">
                                    <i class="fi fi-rr-cross"></i>
                                </button>
                                <button class="btn gen_btn mt-2">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="section-controls">
                    <div class="tab-bar">
                        <button class="tab-btn active tab_section_filter" data-status="all" id="tab-all">All <span class="tab-count" id="cnt-all">{{ $allCount }}</span></button>
                        @if($eventCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="event" id="tab-event">Events <span class="tab-count" id="cnt-event">{{ $eventCount }}</span></button>
                        @endif
                        @if($courseCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="course" id="tab-course">Courses <span class="tab-count" id="cnt-course">{{ $courseCount }}</span></button>
                        @endif
                        @if($workshopCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="workshop" id="tab-workshop">Workshops <span class="tab-count" id="cnt-workshop">{{ $workshopCount }}</span></button>
                        @endif
                        @if($archiveCount > 0)  
                            <button class="tab-btn tab_section_filter" data-status="archive" id="tab-archive">Archive <span class="tab-count" id="cnt-archive">{{ $archiveCount }}</span></button>
                        @endif
                        @if($draftCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="draft" id="tab-draft">Drafts <span class="tab-count" id="cnt-draft">{{ $draftCount }}</span></button>
                        @endif
                        @if($approvalAwaitingCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="approval_awaiting" id="tab-approval"><i class="fi fi-rr-triangle-warning"></i>Approval Awaiting <span class="tab-count" id="cnt-approval">{{ $approvalAwaitingCount }}</span></button>
                        @endif 
                    </div>
                    <div class="section-filter-group">
                        <div class="bc-search">
                            <i class="fi fi-rr-search"></i>
                            <input type="text" class="search_section" id="globalSearch" placeholder="Search sessions…"/>
                        </div>
                        <select class="sec-filter status_filter" id="statusFilter">
                            <option value="">All Statuses</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="draft">Draft</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="sec-filter" onchange="filterSort(this.value)">
                            <option value="date-asc">Date ↑</option>
                            <option value="date-desc">Date ↓</option>
                            <option value="members">Most Members</option>
                            <option value="earnings">Earnings</option>
                        </select>
                    </div>
                </div>
                <!-- Cards Grid -->
                <div class="list-view" id="cardsGrid">
                    <div id="manage_host_tab_list"></div>
                    <!-- EVENT: 4th Research Café Session -->
                    
                    <!-- EVENT: 3rd Research Café Session -->
                    {{-- <div class="item-col" data-type="event" data-status="completed" data-date="2026-03-10" data-members="12" data-earn="252">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">10</div>
                                            <div class="month">Mar</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <div class="bold-line hov_clr"><a href="#">3rd Research Café Session</a></div>
                                            </div>
                                            <div class="item-status-dot completed"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        3:00 – 5:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">12</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">10</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">2</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£252</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                   {{--  <!-- EVENT: 5th Research Café Session (Draft) -->
                    <div class="item-col" data-type="event" data-status="draft" data-date="2026-05-15" data-members="0" data-earn="0">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">15</div>
                                            <div class="month">May</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <div class="bold-line hov_clr"><a href="#">5th Research Café Session</a></div>
                                            </div>
                                        </div>
                                        <div class="icon-text mt-2">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                TBC
                                            </span>
                                        </div>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                In-Person
                                                <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">0</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">15</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Fee</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge draft">Draft</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Publish →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- EVENT: 2nd Research Café Session -->
                    <div class="item-col" data-type="event" data-status="completed" data-date="2026-02-08" data-members="10" data-earn="210">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">08</div>
                                            <div class="month">Feb</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <div class="bold-line hov_clr"><a href="#">2nd Research Café Session</a></div>
                                            </div>
                                        </div>
                                        <div class="icon-text mt-2">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                2:00 – 4:00 PM <span class="mx-1">&bull;</span> 2 hours
                                            </span>
                                        </div>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-computer"></i>
                                                Online
                                                <a href="meet.google.com/abc-defg-hij" class="ms-2" target="_blank">
                                                    <i class="fi fi-rr-link-alt me-1"></i>
                                                    meet.google.com/abc-defg-hij
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">10</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">9</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">1</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£210</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- EVENT: Open Research Night -->
                    <div class="item-col" data-type="event" data-status="upcoming" data-date="2026-04-28" data-members="3" data-earn="63">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">28</div>
                                            <div class="month">Apr</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <span class="gen-badge green ms-1">
                                                    <i class="fi fi-rr-calendar-xmark"></i>
                                                    Registration closes on 20 Apr 2026
                                                </span>
                                                <div class="bold-line hov_clr"><a href="#">Open Research Night</a></div>
                                            </div>
                                        </div>
                                        <div class="icon-text mt-2">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                6:00 – 9:00 PM <span class="mx-1">&bull;</span> 3 hours
                                            </span>
                                        </div>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-computer"></i>
                                                Online
                                                <a href="meet.google.com/abc-defg-hij" class="ms-2" target="_blank">
                                                    <i class="fi fi-rr-link-alt me-1"></i>
                                                    meet.google.com/abc-defg-hij
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">3</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">20</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">3</span><span class="item-stat-lbl">Days Left</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£63</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge upcoming">Upcoming</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Manage →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- EVENT: Research Bootcamp Intro (Cancelled) -->
                    <div class="item-col" data-type="event" data-status="cancelled" data-date="2026-01-20" data-members="2" data-earn="0">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">20</div>
                                            <div class="month">Jan</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <div class="bold-line hov_clr"><a href="#">Research Bootcamp Intro</a></div>
                                            </div>
                                        </div>
                                        <div class="icon-text mt-2">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                4:00 – 6:00 PM <span class="mx-1">&bull;</span> 2 hours
                                            </span>
                                        </div>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                In-Person
                                                <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">8</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">5</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">6</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£175</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COURSE: Research Methodology 101 -->
                    <div class="item-col" data-type="course" data-status="ongoing" data-date="2026-03-01" data-members="18" data-earn="756">
                        <div class="item-card course-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">01</div>
                                            <div class="month">Mar</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge course">Course</span>
                                                <span class="gen-badge green ms-1">
                                                    <i class="fi fi-rr-calendar-xmark"></i>
                                                    Registration closes on 15 Feb 2026
                                                </span>
                                                <div class="bold-line hov_clr"><a href="#">Research Methodology 101</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        3:00 – 5:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-computer"></i>
                                                        Online
                                                        <a href="meet.google.com/abc-defg-hij" class="ms-2" target="_blank">
                                                            <i class="fi fi-rr-link-alt me-1"></i>
                                                            meet.google.com/abc-defg-hij
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge green">Paid Session</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">7</span><span class="item-stat-lbl">Enrolled</span></div>
                                        <div class="item-stat"><span class="item-stat-val">20</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">6</span><span class="item-stat-lbl">Days Left</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£294</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge upcoming">Upcoming</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Manage →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COURSE: Academic Writing Fundamentals -->
                    <div class="item-col" data-type="course" data-status="upcoming" data-date="2026-05-01" data-members="7" data-earn="294">
                        <div class="item-card course-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">01</div>
                                            <div class="month">May</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge course">Course</span>
                                                <span class="gen-badge green ms-1">
                                                    <i class="fi fi-rr-calendar-xmark"></i>
                                                    Registration closes on 15 Apr 2026
                                                </span>
                                                <div class="bold-line hov_clr"><a href="#">Academic Writing Fundamentals</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        3:00 – 5:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://www.google.com/maps?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">7</span><span class="item-stat-lbl">Enrolled</span></div>
                                        <div class="item-stat"><span class="item-stat-val">20</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">6</span><span class="item-stat-lbl">Days Left</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£294</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge upcoming">Upcoming</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Manage →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COURSE: Literature Review Masterclass -->
                    <div class="item-col" data-type="course" data-status="completed" data-date="2025-12-01" data-members="22" data-earn="462">
                        <div class="item-card course-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">10</div>
                                            <div class="month">Dec</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge course">Course</span>
                                                <div class="bold-line hov_clr"><a href="#">Literature Review Masterclass</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        3:00 – 5:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-computer"></i>
                                                        Online
                                                        <a href="meet.google.com/abc-defg-hij" class="ms-2" target="_blank">
                                                            <i class="fi fi-rr-link-alt me-1"></i>
                                                            meet.google.com/abc-defg-hij
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">22</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">19</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">3</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£462</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COURSE: Qualitative Research Methods (Draft) -->
                    <div class="item-col" data-type="course" data-status="draft" data-date="2026-06-01" data-members="0" data-earn="0">
                        <div class="item-card course-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">13</div>
                                            <div class="month">Jun</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge course">Course</span>
                                                <div class="bold-line hov_clr"><a href="#">Qualitative Research Methods</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-computer"></i>
                                                        Online
                                                        <a href="https://meet.google.com/tbd-link-here" class="ms-2" target="_blank">
                                                            <i class="fi fi-rr-link-alt me-1"></i>
                                                            Link TBC
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">0</span><span class="item-stat-lbl">Enrolled</span></div>
                                        <div class="item-stat"><span class="item-stat-val">25</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Fee</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge draft">Draft</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Publish →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COURSE: Data Analysis with SPSS -->
                    <div class="item-col" data-type="course" data-status="completed" data-date="2025-10-01" data-members="15" data-earn="315">
                        <div class="item-card course-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">07</div>
                                            <div class="month">Oct</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge course">Course</span>
                                                <div class="bold-line hov_clr"><a href="#">Data Analysis with SPSS</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        3:00 – 5:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://www.google.com/maps?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge green">Paid Session</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">15</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">14</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">1</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£315</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- WORKSHOP: Academic CV & Cover Letter -->
                    <div class="item-col" data-type="workshop" data-status="upcoming" data-date="2026-04-18" data-members="11" data-earn="231">
                        <div class="item-card workshop-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">18</div>
                                            <div class="month">Apr</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge workshop">Workshop</span>
                                                <span class="gen-badge green ms-1">
                                                    <i class="fi fi-rr-calendar-xmark"></i>
                                                    Registration closes on 15 Apr 2026
                                                </span>
                                                <div class="bold-line hov_clr"><a href="#">Academic CV & Cover Letter</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        10:00 AM – 1:00 PM <span class="mx-1">&bull;</span> 3 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">8</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">5</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">6</span><span class="item-stat-lbl">Days Left</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£175</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge upcoming">Upcoming</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Manage →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- WORKSHOP: Statistical Analysis Basics -->
                    <div class="item-col" data-type="workshop" data-status="completed" data-date="2026-02-22" data-members="9" data-earn="189">
                        <div class="item-card workshop-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">22</div>
                                            <div class="month">Feb</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge workshop">Workshop</span>
                                                <div class="bold-line hov_clr"><a href="#">Statistical Analysis Basics</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        9:00 AM – 12:00 PM <span class="mx-1">&bull;</span> 15 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://www.google.com/maps?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge green">Paid Session</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">9</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">9</span><span class="item-stat-lbl">Attended</span></div>
                                        <div class="item-stat"><span class="item-stat-val">0</span><span class="item-stat-lbl">Absent</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£189</span><span class="item-stat-lbl">Earned</span></div>
                                    </div>
                                    <span class="status-badge completed">Completed</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Report →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- WORKSHOP: Grant Writing Essentials (Draft) -->
                    <div class="item-col" data-type="workshop" data-status="draft" data-date="2026-05-08" data-members="0" data-earn="0">
                        <div class="item-card workshop-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">08</div>
                                            <div class="month">May</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge workshop">Workshop</span>
                                                <div class="bold-line hov_clr"><a href="#">Grant Writing Essentials</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        TBC
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-computer"></i>
                                                        Online
                                                        <a href="https://meet.google.com/gwt-esnt-xyz" class="ms-2" target="_blank">
                                                            <i class="fi fi-rr-link-alt me-1"></i>
                                                            Link TBC
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <span class="gen-badge green">Paid Session</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">0</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">12</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Fee</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge draft">Draft</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Publish →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- EVENT: Approval Awaiting -->
                    <div class="item-col" data-type="event" data-status="approval" data-date="2026-04-22" data-members="5" data-earn="105">
                        <div class="item-card event-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">22</div>
                                            <div class="month">Apr</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge event">Event</span>
                                                <div class="bold-line hov_clr"><a href="#">Research Networking Night</a></div>
                                            </div>
                                            <div class="item-status-dot upcoming"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        5:00 – 7:00 PM <span class="mx-1">&bull;</span> 2 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-marker"></i>
                                                        In-Person
                                                        <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end ps-0">
                                                <span class="gen-badge orange">Free for Members</span>
                                                <span class="submitted-on">
                                                    <i class="fi fi-rr-time-fast"></i>
                                                    Submited for approval on 13 Mar 2025
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">5</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">15</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">12</span><span class="item-stat-lbl">Days Left</span></div>
                                        <div class="item-stat"><span class="item-stat-val">£105</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge approval">Awaiting Approval</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Review →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WORKSHOP: Approval Awaiting -->
                    <div class="item-col" data-type="workshop" data-status="approval" data-date="2026-05-03" data-members="0" data-earn="0">
                        <div class="item-card workshop-card">
                            <div class="item-card-body">
                                <div class="flex-box">
                                    <div class="left">
                                        <div class="date-box">
                                            <div class="date">03</div>
                                            <div class="month">May</div>
                                        </div>
                                    </div>
                                    <div class="right">
                                        <div class="item-card-head">
                                            <div>
                                                <span class="gen-badge workshop">Workshop</span>
                                                <div class="bold-line hov_clr"><a href="#">Thesis Writing Workshop</a></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="icon-text mt-2">
                                                    <span class="item">
                                                        <i class="fi fi-rr-clock"></i>
                                                        10:00 AM – 1:00 PM <span class="mx-1">&bull;</span> 3 hours
                                                    </span>
                                                </div>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-computer"></i>
                                                        Online
                                                        <a href="https://meet.google.com/tbd-link" class="ms-2" target="_blank">
                                                            <i class="fi fi-rr-link-alt me-1"></i>
                                                            Link TBC
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end ps-0">
                                                <span class="gen-badge green">Paid Session</span>
                                                <span class="submitted-on">
                                                    <i class="fi fi-rr-time-fast"></i>
                                                    Submited for approval on 05 Apr 2025
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item-card-footer">
                                <div class="list-right">
                                    <div class="item-stats-row">
                                        <div class="item-stat"><span class="item-stat-val">0</span><span class="item-stat-lbl">Registered</span></div>
                                        <div class="item-stat"><span class="item-stat-val">20</span><span class="item-stat-lbl">Capacity</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Fee</span></div>
                                        <div class="item-stat"><span class="item-stat-val">-</span><span class="item-stat-lbl">Earnings</span></div>
                                    </div>
                                    <span class="status-badge approval">Awaiting Approval</span>
                                    <div class="card-actions">
                                        <button class="btn-rc-light-sm">Edit</button>
                                        <button class="btn-rc-light-sm">Delete</button>
                                        <button class="btn-rc-light-sm">Review →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                </div>
                <!-- /cardsGrid -->
                <!-- No Results -->
                {{-- <div id="noResults" class="no-results hidden">
                    <div class="no-results-icon" id="noResultsIcon">🔍</div>
                    <p id="noResultsTitle">No sessions found</p>
                    <span id="noResultsMsg">Try adjusting your filters or search term.</span>
                </div> --}}
            </div>
        </div>
    </div>
</div>

<!-- CREATE MODAL -->
<div id="createModal" class="create-modal">
    <div class="create-modal-content" onclick="event.stopPropagation()">
        <div class="create-modal-header">
            <div class="create-modal-title">Create New Session</div>
            <button class="create-modal-close" onclick="closeCreateModal()">×</button>
        </div>
        <div class="create-options">
            @if($hostUser->like_to_host_course == 1)
                <div class="create-card course-card">
                    <a href="{{ route('cafe-host-course-create')}}">
                        <div class="create-icon">
                            <i class="fi fi-rr-book-alt"></i>
                        </div>
                        <div class="create-label">Course</div>
                        <div class="create-desc">Multi-module</div>
                    </a> 
                </div>
            @endif
            @if($hostUser->like_to_host_workshop == 1)
                <div class="create-card workshop-card">
                    <a href="{{ route('cafe-host-workshop-create')}}">
                        <div class="create-icon">
                            <i class="fi fi-rr-tools"></i>
                        </div>
                        <div class="create-label">Workshop</div>
                        <div class="create-desc">Hands-on session</div> 
                    </a> 
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const profilePhoto = document.getElementById('profilePhoto');
        const profilePreview = document.getElementById('profilePreview');
        const initials = document.getElementById('initials');
        const saveBtn = document.getElementById('savePhotoBtn');

        profilePhoto.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                saveBtn.classList.add('d-none');
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                profilePreview.src = e.target.result;

                profilePreview.classList.remove('d-none');
                initials.classList.add('d-none');

                saveBtn.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });

    });

    $(function(){
        $('.photo_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
            // window.location.reload();
            });
        });
    });

    document.querySelectorAll('.tab-btn').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        });
    });

    $(function(){
         fetch_sub_content(
            '#manage_host_tab_list',
            "{!! route('cafe.sub-content', ['name'=>'manage_host_tab_list']) !!}",
        );

        let current_filter_status = '';
        let current_search_value = '';
        let current_status_value = '';

        // TAB CLICK
        $(".tab_section_filter").on("click", function () {

            current_filter_status = $(this).attr("data-status");

            loadData();
        });


        // SEARCH INPUT
        $(".search_section").on("keyup", function () {

            current_search_value = $(this).val();

            loadData();
        });

        $(".status_filter").on("change", function () {

            current_status_value = $(this).val();

            loadData();
        });


        // COMMON FUNCTION
        function loadData() {

            var obj = {
                filter_status: current_filter_status,
                search_value: current_search_value,
                status_value: current_status_value,
            };

            var form_data = $.param(obj);

            var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?" + form_data;

            fetch_sub_content('#manage_host_tab_list', url);
        }

        let typingTimer;

        $(".search_section").on("keyup", function () {

            clearTimeout(typingTimer);

            current_search_value = $(this).val();

            typingTimer = setTimeout(() => {
                loadData();
            }, 300);
        });

        // $(".tab_section_filter").on("click", function(){

        //     var filter_status = $(this).attr("data-status");

        //     var obj ={
        //         'filter_status':filter_status,
        //     }

        //     var form_data =$.param(obj);

        //     var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?"+form_data;

        //     fetch_sub_content(
        //         '#manage_host_tab_list',url
        //     );
        // });

        // $(".search_section").on("keyup", function(){
        //     var search_value = $(this).val();
        //     var obj ={
        //         'search_value':search_value, 
        //     }

        //     var form_data =$.param(obj);

        //     var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?"+form_data;  

        //     fetch_sub_content(
        //         '#manage_host_tab_list',url
        //     );
        // });

        $('.update_about_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(form, res){ 
                $('.about-text').text(res.about_yourself);
                form.find('textarea[name="about_yourself"]').val(res.about_yourself);
                $(".edit-about-form").slideUp(300);
                $(".about-text").slideToggle(300);
            });
        });
    });

    

    $(".edit-about-form").hide();
    $(".edit-about").click(function () {
        $(".about-text").slideToggle(300);
        $(".edit-about-form").slideToggle(300);
    });
    $(".close-about-form").click(function () {
        $(".edit-about-form").slideUp(300);
        $(".about-text").slideToggle(300);
    });

//     let activeTab = 'all',
//         activeStatus = '',
//         activeSort = 'date-asc',
//         searchQ = '';

//     const ARCHIVE_STATUSES = ['completed', 'cancelled'];
//     const DRAFT_STATUSES = ['draft'];
//     const MAIN_STATUSES = ['upcoming', 'ongoing'];

// function filterTab(type) {
//     activeTab = type;
//     const sf = document.getElementById('statusFilter');
//     if (sf) sf.value = '';
//     activeStatus = '';

//     document.querySelectorAll('.tab-btn').forEach(b => {
//         b.className = 'tab-btn';
//     });
//     const activeBtn = document.getElementById('tab-' + type);
//     if (activeBtn) {
//         activeBtn.classList.add('active'); // just 'active', no color class for 'all'
//         if (type !== 'all') {
//             activeBtn.classList.add(type); // only add type class for event/course/workshop/etc
//         }
//     }

//     if (sf) sf.style.display = (type === 'archive' || type === 'draft' || type === 'approval') ? 'none' : '';
//     applyFilters();
// }

// function filterStatus(val) {
//     activeStatus = val;
//     applyFilters();
// }

// function filterSort(val) {
//     activeSort = val;
//     applyFilters();
// }

// function globalSearchFn(val) {
//     searchQ = val.toLowerCase();
//     applyFilters();
// }

// function applyFilters() {
//     const cols = document.querySelectorAll('.item-col');
//     let visible = 0;
//     const arr = Array.from(cols);
//     const parent = document.getElementById('cardsGrid');

//     arr.sort((a, b) => {
//         if (activeSort === 'date-asc') return a.dataset.date.localeCompare(b.dataset.date);
//         if (activeSort === 'date-desc') return b.dataset.date.localeCompare(a.dataset.date);
//         if (activeSort === 'members') return parseInt(b.dataset.members) - parseInt(a.dataset.members);
//         if (activeSort === 'earnings') return parseInt(b.dataset.earn) - parseInt(a.dataset.earn);
//         return 0;
//     });
//     arr.forEach(el => parent.appendChild(el));

//     cols.forEach(col => {
//         const status = col.dataset.status;
//         const type = col.dataset.type;
//         const title = col.querySelector('.card-title')?.textContent.toLowerCase() || '';
//         const searchMatch = !searchQ || title.includes(searchQ);
//         let show = false;

//         if (activeTab === 'archive') {
//             show = ARCHIVE_STATUSES.includes(status) && searchMatch;
//         } else if (activeTab === 'draft') {
//             show = DRAFT_STATUSES.includes(status) && searchMatch;
//         } else if (activeTab === 'approval') {
//             show = status === 'approval' && searchMatch;
//         } else {
//             const typeMatch = activeTab === 'all' || type === activeTab;
//             const statusAllowed = MAIN_STATUSES.includes(status);
//             const statusMatch = !activeStatus ? statusAllowed : status === activeStatus && statusAllowed;
//             show = typeMatch && statusMatch && searchMatch;
//         }

//         col.style.display = show ? '' : 'none';
//         if (show) visible++;
//     });

//     document.getElementById('noResults').classList.toggle('hidden', visible > 0);

//     const icon = document.getElementById('noResultsIcon');
//     const title = document.getElementById('noResultsTitle');
//     const msg = document.getElementById('noResultsMsg');
//     if (activeTab === 'archive') {
//         icon.textContent = '🗄️';
//         title.textContent = 'No archived sessions';
//         msg.textContent = 'Completed and cancelled sessions will appear here.';
//     } else if (activeTab === 'draft') {
//         icon.textContent = '📝';
//         title.textContent = 'No draft sessions';
//         msg.textContent = 'Sessions saved as drafts will appear here.';
//     } else {
//         icon.textContent = '🔍';
//         title.textContent = 'No sessions found';
//         msg.textContent = 'Try adjusting your filters or search term.';
//     }

//     const banner = document.getElementById('sectionBanner');
//     banner.className = 'section-banner';
//     if (activeTab === 'archive') {
//         banner.classList.add('archive');
//         banner.innerHTML = '<i class="fi fi-rr-archive"></i> Showing completed & cancelled sessions — these are read-only records.';
//     } else if (activeTab === 'draft') {
//         banner.classList.add('draft');
//         banner.innerHTML = '<i class="fi fi-rr-edit"></i> Showing draft sessions — publish when ready to accept registrations.';
//     } else {
//         banner.classList.add('hidden');
//     }
// }

// function updateTabCounts() {
//     const cols = document.querySelectorAll('.item-col');
//     let all = 0,
//         events = 0,
//         courses = 0,
//         workshops = 0,
//         archive = 0,
//         drafts = 0,
//         approval = 0;
//     cols.forEach(col => {
//         const s = col.dataset.status,
//             t = col.dataset.type;
//         if (DRAFT_STATUSES.includes(s)) {
//             drafts++;
//             return;
//         }
//         if (ARCHIVE_STATUSES.includes(s)) {
//             archive++;
//             return;
//         }
//         all++;
//         if (t === 'event') events++;
//         if (t === 'course') courses++;
//         if (t === 'workshop') workshops++;
//         if (s === 'approval') { approval++; return; }
//     });
//     document.getElementById('cnt-all').textContent = all;
//     document.getElementById('cnt-event').textContent = events;
//     document.getElementById('cnt-course').textContent = courses;
//     document.getElementById('cnt-workshop').textContent = workshops;
//     document.getElementById('cnt-archive').textContent = archive;
//     document.getElementById('cnt-draft').textContent = drafts;
//     document.getElementById('cnt-approval').textContent = approval;
// }

// updateTabCounts();
// applyFilters();

function setView(v) {
    const grid = document.getElementById('cardsGrid');
    grid.style.gridTemplateColumns = v === 'list' ? '1fr' : '';
    document.getElementById('btn-grid').className = 'bc-view-btn' + (v === 'grid' ? ' active' : '');
    document.getElementById('btn-list').className = 'bc-view-btn' + (v === 'list' ? ' active' : '');
}

function openCreateModal() {
    const m = document.getElementById('createModal');
    m.style.display = 'flex';
    m.onclick = closeCreateModal;
}

function closeCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}

function createNew(type) {
    closeCreateModal();
    showToast('Opening ' + type + ' creator…', 'success');
}

function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type === 'success' ? ' success' : '');
    t.innerHTML = (type === 'success' ? '✓ ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transition = 'opacity .3s';
        setTimeout(() => t.remove(), 320);
    }, 3000);
} 


</script>
@endpush