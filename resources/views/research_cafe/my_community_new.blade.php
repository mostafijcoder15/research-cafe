@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .hero .hero-content .right-box {
        background: #fff;
        padding: 1rem;
        border-radius: 12px;
        line-height: 1.35;
    }
    .hero .hero-content .right-box .item-part {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .hero .hero-content .right-box .item-part .ava {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--primary-soft);
        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
    }
    .hero .hero-content .right-box .item-part .light-text {
        font-size: 13px;
    }
    .hero .hero-content .right-box .item-part .main-text {
        font-size: 0.9rem;
        font-weight: 400;
        color: var(--text);
    }
    .hero .hero-content .right-box .item-part:first-child {
        border-bottom: 1px solid #afaad64a;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .hero .hero-content .right-box .item-part:first-child {
        color: var(--primary);
    }
    .hero .hero-content .right-box .item-part:last-child {
        color: var(--accent);
    }
    .hero .hero-content .right-box .item-part:first-child .main-text {
        color: var(--primary);
    }
    .hero .hero-content .right-box .item-part:last-child .main-text {
        color: var(--accent);
    }
    .hero .hero-content .right-box .item-part .main-text img {
        width: 1.25rem;
        border-radius: .25rem;
        margin-left: .25rem;
    }
    .box{
        background: #fff;
        border-radius: var(--radius);
        position: relative;
        overflow: hidden;
    }
    .box .flex-box {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .box .flex-box.top {
        padding: 1.125rem;
        /* background: var(--surface-alt);
        background: linear-gradient(180deg, #5b5bd663 0%, #eaeaf9 40%, #ffffff 100%); */
    }
    .box .flex-box.top .right {
        margin-left: auto;

        background: var(--primary);
        border-radius: 32px;
        padding: 8px 22px;
        right: 0;
        position: absolute;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .box.country .flex-box.top .right {
        background: var(--primary);
    }
    .box.campus .flex-box.top .right {
        background: #e46822;
    }
    .box .flex-box.top .right * {
        color: #fff;
    }
    .box .flex-box.top .right .icon-text .item {
        color: #fff;
    }
    .box .flex-box .flex-ava {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--primary-soft);

        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
    }
    .box .flex-box .main-line {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }
    .box .gen-badge.upcoming{
        position: absolute;
        right: 1.125rem;
        top: 1.125rem;
    }
    .box .box-body {
        display: flex;
        justify-content: space-between;
    }
    .box .box-body .part {
        flex: 1;
        padding: 1.125rem;
        position: relative;
    }
    .box .box-body .part:not(:last-child) {
        border-right: 1px solid #afaad64a;
    }
    .box .box-body .counter-box {
        display: flex;
        justify-content: space-between;
        border: 1px solid #afaad64a;
        border-radius: var(--radius);
        margin-bottom: 95px;
    }
    .box .box-body .counter-box .item {
        flex: 1;
        padding: 0.5rem 1rem;
    }
    .box .box-body .counter-box .item:not(:last-child) {
        border-right: 1px solid #afaad64a;
    }
    .box .box-body .counter-box .item .counter {
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
    }
    .box .box-body .counter-box .item .label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
    }
    .box .uppercase-title{
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .box .person-box {
        display: flex;
        gap: 11px;
        margin-bottom: 16px;
    }
    .box .person-box .flex-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        background: var(--primary-soft);
        line-height: 32px;
        text-align: center;
        margin-top: 3px;
    }
    .box .person-box .flex-icon .fi {
        font-size: 14px;
        color: var(--primary);
    }
    .box .person-box .flex-icon img {
        border-radius: 8px;
        margin-top: -5.5px;
    }
    .box .person-box .flex-info {
        line-height: 1.25;
    }
    .box .person-box .flex-info .flex-label {
        font-size: 12px;
        font-weight: 300;
        color: var(--text-muted);
    }
    .box .person-box .flex-info .bold-line-sm {
        font-size: 12px !important;
    }
    .box .box-body .part:last-child .flex-box .bold-line-sm{
        font-size: 12px !important;
    }
    .box .flex-box .flex-ava .day {
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .flex-box .flex-ava .date {
        font-size: 13px;
        font-weight: 700;
    }
    .box .flex-box .flex-ava .month {
        font-size: 9px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .box-body .part .part-footer {
        position: absolute;
        bottom: 1.125rem;
        left: 1.125rem;
        right: 1.125rem;
        width: auto;
    }
    .box .box-body .part .part-footer .target .inner{
        font-size: 12px;
        font-weight: 500;
        display: flex;
    }
    .box .box-body .part .part-footer .target .inner .fi{
        color: #8886aa;
        top: 2px;
        position: relative;
        margin-right: 8px;
    }
    .box .box-body .part .part-footer .btn {
        width: 50%;
        padding: .5rem .75rem;
        font-size: .85rem;
        float: right;
    }
    .box .box-body .part .part-footer .info-box {
        font-size: .825rem;
        color: #d97706;
        font-weight: 500;
        float: right;
        background: rgba(217, 119, 6, .1);
        padding: 8px 14px;
        border-radius: 0.375rem;
    }
    .box .box-body .part .part-footer .info-box .fi {
        top: 2px;
        position: relative;
        margin-right: 4px;
    }

    .box.country .gen-badge {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .box.campus .gen-badge {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .box.campus .flex-box.top{
        /* background: linear-gradient(180deg, #c0392b38 0%, #fdecea 40%, #ffffff 100%); */
    }
    .box.campus .box-body .counter-box .item .counter{
        color: #e46822;
    }
    .box.campus .person-box .flex-icon .fi{
        color: #e46822;
    }
    .box.campus .act-link{
        color: #e46822 !important;
    }
    .box.campus .box-body .part .part-footer .btn{
        background: #e46822;
        border-color: inherit;
    }
    .box.campus .box-body .part .part-footer .btn:hover{
        background: #fff;
        color: #e46822;
        border-color: #e46822;
    }
    .box.campus .box-body .part .part-footer .target .fi{
        color: #e46822;
    }
    .box .no-info{
        border: 1px solid #afaad64a;
        border-radius: 8px;
        padding: .35rem .75rem;
        font-size: .8rem;
        font-weight: 400;
        width: 100%;
        display: block;
    }

    .box.blank{
        padding: 1.125rem;
        height: 20rem;
        display: flex;
        align-items: center;
        border: 2px dashed #afaad64a;
        background: #ffffff73;
    }

    .filter-box .bold-line{
        font-family: "Host Grotesk", sans-serif;
        letter-spacing: .35px;
        position: inherit;
        font-size: 24px !important;
    }
    .filter-box p{
        position: inherit;
    }
    .filter-box .form_box{
        position: inherit;
        border: none;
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
    .form_box .float_item input:focus {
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
    .form_box .float_item input:focus + label, .form_box .float_item input:not(:placeholder-shown) + label {
        top: 0.15rem;
        left: 2.875rem;
        font-weight: 500;
        font-size: .8rem;
        color: #585757;
    }
    .form_box .float_item .logo {
        width: 2rem;
        height: 2.2rem;
        position: absolute;
        top: .525rem;
        left: .5rem;
    }
    .form_box .float_item.no_logo input {
        padding: 1rem 0.8rem 0.5rem 0.8rem;
    }
    .form_box .float_item.no_logo label {
        left: 0.55rem;
        width: stretch;
    }
    .form_box .float_item.no_logo input:focus + label, .form_box .float_item.no_logo input:not(:placeholder-shown) + label {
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
    .form_box .float_item select:focus + label, .form_box .float_item select.has-value + label {
        top: 0.15rem;
        left: 0.425rem;
        font-weight: 500;
        font-size: .8rem;
        color: #585757;
    }

    .search-result{
        font-weight: 500;
    }
    .community-bar{
        display: flex;
        justify-content: flex-start;
        border: 1px solid #afaad64a;
        border-radius: var(--radius);
        background: #fff;
        width: 100%;
        margin-bottom: .5rem;
    }
    .community-bar .part{
        padding: 1.25rem;
        width: 17%;
    }
    .community-bar .part:not(:last-child) {
        border-right: 1px solid #afaad64a;
    }
    .community-bar .part:nth-child(1) {
        width: 40%;
    }
    .community-bar .part:nth-child(2) {
        width: 21%;
    }
    .community-bar .part .flex-box {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .community-bar .part .flex-box .flex-ava {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--primary-soft);
        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
    }
    .community-bar .part .flex-box .main-line {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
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
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Community Details</li>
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
                            <div class="col-md-7">
                                <div class="sec-eyebrow">Learn, Practice and Grow Together</div>
                                <h1>Grow with a community <br> that's already around you</h1>
                                <span class="hero-sub">
                                    From your country to your campus, local communities give you the resources, support, and connections to learn and practice alongside fellow researchers.
                                </span>
                            </div>
                            <div class="col-md-5">
                                <div class="right-box">
                                    <div class="item-part">
                                        <div class="ava">
                                            <i class="fi fi-rr-marker"></i>
                                        </div>
                                        <div>
                                            <div class="light-text mt-0">You're based in</div>
                                            <div class="main-text">
                                                {{ $cafeUser->presentLocation->name ?? 'United Kingdom' }}
                                                @php
                                                    $flagCode = strtolower($cafeUser->presentLocation->iso_3166_2 ?? 'gb');
                                                @endphp
                                                <img src="{{ asset('assets/img/flags/4x3/'.$flagCode.'.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                            </div>
                                        </div>
                                    </div>
                                    @if(in_array((int) ($cafeUser->current_level ?? 0), [1, 3], true))
                                    <div class="item-part">
                                        <div class="ava">
                                            <i class="fi fi-rr-school"></i>
                                        </div>
                                        <div>
                                            <div class="light-text mt-0">You're a student of</div>
                                            <div class="main-text">
                                                {{ $cafeUser->university ?? 'University A' }} @if(!empty($cafeUser->instituteCountry->name)), {{ $cafeUser->instituteCountry->name }}@endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="box country">
                            <div class="flex-box top">
                                <div class="flex-ava">
                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag">
                                </div>
                                <div>
                                    <div class="main-line">{{ $cafeUser->presentLocation->name ?? 'United Kingdom' }} Community</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            {{ $cafeUser->presentLocation->name ?? 'United Kingdom' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            Your local country community
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="part">
                                    <p>Research Café national hub - regular sessions on research methods, academic writing and open science, plus national events that bring every campus together.</p>
                                    <div class="counter-box">
                                        <div class="item">
                                            <div class="counter">312</div>
                                            <div class="label">Members</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">12</div>
                                            <div class="label">Events</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">2021</div>
                                            <div class="label">Established</div>
                                        </div>
                                    </div>
                                    <div class="part-footer">
                                        <div class="person-box">
                                            <div class="flex-icon mt-0">
                                                <i class="fi fi-rr-lock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="target">
                                                    <div class="uppercase-title mb-1">Restricted To</div>
                                                    <div class="inner">
                                                        {{-- <i class="fi fi-rr-users"></i> --}}
                                                        Bachelor's Students, Master's Students, Academics, PhD Students
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">Advisor</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            {{-- <i class="fi fi-rr-user"></i> --}}
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. Rachel Moore</span>
                                            <div class="flex-label">Senior Lecturer <span class="mx-1">&bull;</span> University of Leads</div>
                                        </div>
                                    </div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">John Smith</span>
                                            <div class="flex-label">Lecturer <span class="mx-1">&bull;</span> University of Leicester</div>
                                        </div>
                                    </div>
                                    <div class="uppercase-title">Secretary</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. James Sulivan</span>
                                            <div class="flex-label">Research Fellow <span class="mx-1">&bull;</span> University of Manchester</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">What's Next</div>
                                    <span class="gen-badge upcoming">2 Upcoming</span>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Wed</div>
                                            <div class="date">20</div>
                                            <div class="month">Jul</div>
                                        </div>
                                        <div>
                                            <div class="bold-line-sm">Academic Writing Circle</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    5:30 PM &bull; 60 min
                                                </div>
                                                <div class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Sat</div>
                                            <div class="date">23</div>
                                            <div class="month">Feb</div>
                                        </div>
                                        <div>
                                            <div class="bold-line-sm">National Research Day</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    10:00 AM &bull; 3 hrs
                                                </div>
                                                <div class="item">
                                                    <i class="fi fi-rr-users"></i>
                                                    In Person
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="javascript:void()" class="act-link hov_clr mb-4 d-block">See all 12 events →</a>
                                    <div class="part-footer">
                                        {{-- <button type="button" class="btn gen_btn">Request to Join</button> --}}
                                        <div class="info-box">
                                            <i class="fi fi-rr-duration"></i>
                                            Awaiting for Approval
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 mt-4">
                        <div class="box campus">
                            <div class="flex-box top">
                                <div class="flex-ava">
                                    <i class="fi fi-rr-school"></i>
                                </div>
                                <div>
                                    <div class="main-line">Aston University Community</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            Aston University
                                            <i class="fi fi-rr-marker ms-2"></i>
                                            Birmingham, United Kingdom
                                        </div>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            Your on-campus community
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="part">
                                    <p>Campus hub for BSc, MSc and PhD students - lab skills, peer review and thesis support, run day to day by student leads.</p>
                                    <div class="counter-box">
                                        <div class="item">
                                            <div class="counter">34</div>
                                            <div class="label">Members</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">6</div>
                                            <div class="label">Events</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">2023</div>
                                            <div class="label">Established</div>
                                        </div>
                                    </div>
                                    <div class="part-footer">
                                        <div class="person-box">
                                            <div class="flex-icon mt-0">
                                                <i class="fi fi-rr-lock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="target">
                                                    <div class="uppercase-title mb-1">Restricted To</div>
                                                    <div class="inner">
                                                        {{-- <i class="fi fi-rr-users"></i> --}}
                                                        Academics, PhD Students
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">Advisor</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            {{-- <i class="fi fi-rr-user"></i> --}}
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. Aisha Khan</span>
                                            <div class="flex-label">Advisor <span class="mx-1">&bull;</span> Aston University</div>
                                        </div>
                                    </div>
                                    <div class="uppercase-title">Ambassador</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Tom Nguyen</span>
                                            <div class="flex-label">MSc Data Science <span class="mx-1">&bull;</span> Yr2</div>
                                        </div>
                                    </div>
                                    <div class="uppercase-title">Secretary</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Meera Patel</span>
                                            <div class="flex-label">BSc Biomedical Science <span class="mx-1">&bull;</span> Yr2</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">What's Next</div>
                                    <span class="gen-badge upcoming">2 Upcoming</span>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Thu</div>
                                            <div class="date">14</div>
                                            <div class="month">Jul</div>
                                        </div>
                                        <div>
                                            <div class="bold-line-sm">Lab Skills Workshop</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    2:00 PM &bull; 90 min
                                                </div>
                                                <div class="item">
                                                    <i class="fi fi-rr-computer"></i>
                                                    Online
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Tue</div>
                                            <div class="date">19</div>
                                            <div class="month">Feb</div>
                                        </div>
                                        <div>
                                            <div class="bold-line-sm">Peer Review Circle</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    4:00 PM &bull; 45 min
                                                </div>
                                                <div class="item">
                                                    <i class="fi fi-rr-users"></i>
                                                    In Person
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="javascript:void()" class="act-link hov_clr mb-4 d-block">See all 6 events →</a>
                                    <div class="part-footer">
                                        <button type="button" class="btn gen_btn">View</button>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="info-box"><i class="fi fi-rr-info"></i>You're not a member yet.</div> --}}
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="box country">
                            <div class="flex-box top">
                                <div class="flex-ava">
                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag">
                                </div>
                                <div>
                                    <div class="main-line">United Kingdom Community</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            United Kingdom
                                        </div>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            Your local country community
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="part">
                                    <p>Research Café national hub - regular sessions on research methods, academic writing and open science, plus national events that bring every campus together.</p>
                                    <div class="counter-box">
                                        <div class="item">
                                            <div class="counter">312</div>
                                            <div class="label">Members</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">12</div>
                                            <div class="label">Events</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">2021</div>
                                            <div class="label">Established</div>
                                        </div>
                                    </div>
                                    <div class="part-footer">
                                        <div class="person-box">
                                            <div class="flex-icon mt-0">
                                                <i class="fi fi-rr-lock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="target">
                                                    <div class="uppercase-title mb-1">Restricted To</div>
                                                    <div class="inner">
                                                        {{-- <i class="fi fi-rr-users"></i> --}}
                                                        Bachelor's Students, Master's Students, Academics, PhD Students
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">Advisor</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            {{-- <i class="fi fi-rr-user"></i> --}}
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. Rachel Moore</span>
                                            <div class="flex-label">Senior Lecturer <span class="mx-1">&bull;</span> University of Leads</div>
                                        </div>
                                    </div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">John Smith</span>
                                            <div class="flex-label">Lecturer <span class="mx-1">&bull;</span> University of Leicester</div>
                                        </div>
                                    </div>
                                    <div class="uppercase-title">Secretary</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. James Sulivan</span>
                                            <div class="flex-label">Research Fellow <span class="mx-1">&bull;</span> University of Manchester</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">What's Next</div>
                                    <span class="no-info text-danger">No event available</span>
                                    <div class="part-footer">
                                        <button type="button" class="btn gen_btn">Request to Join</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 mt-4">
                        <div class="rc-card mb-4 hero filter-box">
                            <div class="hero-bg"></div>
                            <div class="hero-dots"></div>
                            <div class="hero-stripes"></div>
                            <div class="hero-blob-purple"></div>
                            <div class="hero-blob-crimson"></div>
                            <div class="bold-line">
                                A research community two minutes from your seminar room
                            </div>
                            <p>We have 10 on-campus communities around the world - search and find yours</p>
                            <div class="form_box mb-2">
                                <div class="items">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="float_item mt-2 no_logo">
                                                <input type="text" id="search_text" name="search_text" value="" placeholder="" autocomplete="off">
                                                <label for="search_text">Search your campus...</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="float_item mt-2 no_logo">
                                                <select name="country" id="">
                                                    <option value="" selected="" disabled="">Choose one....</option>
                                                    <option value="">Bangladesh</option>
                                                    <option value="">Belgium</option>
                                                    <option value="">United Kingdom</option>
                                                </select>
                                                <label for="session_format">Choose Country...</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-center pt-3">
                                            <a href="javascript:void()" class="btn gen_btn_cl ref_button"><i class="fi fi-rr-refresh"></i></a>
                                            <button type="button" class="btn gen_btn search_button">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="search-result mb-3">3 communities found.</div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">Aston University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Aston University
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">United Kingdom</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        <i class="fi fi-rr-marker"></i>
                                        Birmingham
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">38</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Total Members
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">5</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Upcoming Events
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">SOAS University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                SOAS University of London
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">United Kingdom</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        <i class="fi fi-rr-marker"></i>
                                        London
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">15</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Total Members
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">2</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Upcoming Events
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">Liverpool University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                University of Liverpool
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">United Kingdom</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        <i class="fi fi-rr-marker"></i>
                                        Liverpool
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">54</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Total Members
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="bold-line-sm">13</div>
                                <div class="icon-text mt-0">
                                    <div class="item">
                                        Upcoming Events
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        {{-- <div class="box blank">
                            <div class="inner">
                                <p class="text-danger">No campus community available</p>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Magnam explicabo dignissimos repudiandae quod nam vitae eum! Minus, eaque? Veniam fugit facilis nihil totam accusantium earum.</p>
                                <button type="button" class="btn-rc-light">Lorem Button</button>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection