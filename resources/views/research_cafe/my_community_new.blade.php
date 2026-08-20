@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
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
        background: var(--surface-alt);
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
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }
    .box .flex-box.top .gen-badge {
        margin-left: auto;
    }
    .box.country .gen-badge {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .box.campus .gen-badge {
        background: var(--accent-soft);
        color: var(--accent);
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
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
    }
    .box .uppercase-title{
        font-size: 10px;
        font-weight: 800;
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
        font-weight: 500;
        color: var(--text-muted);
    }
    .box .person-box .flex-info .bold-line-sm {
        font-size: 12px !important;
    }
    .box .flex-box .flex-ava .day {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .flex-box .flex-ava .date {
        font-size: 18px;
        font-weight: 800;
    }
    .box .box-body .part .part-footer {
        position: absolute;
        bottom: 1.125rem;
        left: 1.125rem;
        right: 1.125rem;
        width: auto;
    }
    .box .box-body .part .part-footer .btn {
        width: 100%;
        padding: .5rem .75rem;
        font-size: .85rem;
    }
    
    .box .third .info-box {
        font-size: 13px;
        margin-bottom: .75rem;
        color: #e43f52;
    }
    .box .third .info-box .fi {
        top: 2px;
        position: relative;
        margin-right: 6px;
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
                                <div class="sec-eyebrow">Two Communities, One Membership</div>
                                <h1>The rooms your card unlocks</h1>
                                <span class="hero-sub">
                                    One for where you study, one for where you're from - same card, two active groups.
                                </span>
                            </div>
                            <div class="col-auto">
                                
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
                                    <div class="main-line">United Kingdom Community</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            You're local country community
                                        </div>
                                    </div>
                                </div>
                                <span class="gen-badge">
                                    <i class="fi fi-rr-globe fi-sm"></i>
                                    Country
                                </span>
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
                                        <div class="gen-badge mt-4">
                                            Research & Academic Only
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
                                    <span class="gen-badge upcoming">2 upcoming</span>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Wed</div>
                                            <div class="date">20</div>
                                        </div>
                                        <div>
                                            <div class="main-line">Academic Writing Circle</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    5:30 PM &bull; 60 min
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Sat</div>
                                            <div class="date">23</div>
                                        </div>
                                        <div>
                                            <div class="main-line">National Research Day</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    10:00 AM &bull; 3 hrs
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="javascript:void()" class="act-link hov_clr mb-5 d-block">See all 12 events →</a>
                                    <div class="part-footer">
                                        <button type="button" class="btn gen_btn">Request to Join</button>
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
                                            You're local campus community
                                        </div>
                                    </div>
                                </div>
                                <span class="gen-badge">
                                    <i class="fi fi-rr-bank fi-sm"></i>
                                    Campus
                                </span>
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
                                        <div class="gen-badge">
                                            Bachelor, Masters students only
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
                                    <span class="gen-badge upcoming">2 upcoming</span>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Thu</div>
                                            <div class="date">14</div>
                                        </div>
                                        <div>
                                            <div class="main-line">Lab Skills Workshop</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    2:00 PM &bull; 90 min
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-box mb-3">
                                        <div class="flex-ava">
                                            <div class="day">Tue</div>
                                            <div class="date">19</div>
                                        </div>
                                        <div>
                                            <div class="main-line">Peer Review Circle</div>
                                            <div class="icon-text mt-0">
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i>
                                                    4:00 PM &bull; 45 min
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="javascript:void()" class="act-link hov_clr mb-5 d-block">See all 6 events →</a>
                                    <div class="part-footer">
                                        <button type="button" class="btn gen_btn">View</button>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="info-box"><i class="fi fi-rr-info"></i>You're not a member yet.</div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection