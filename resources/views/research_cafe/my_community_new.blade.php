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
        padding: 1.125rem;
        border-radius: var(--radius);
        position: relative;
        overflow: hidden;
    }
    .box .type-stripe {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .box.country .type-stripe {
        background: linear-gradient(90deg, #1e1b3a, var(--primary));
    }
    .box.campus .type-stripe {
        background: linear-gradient(90deg, var(--accent), var(--accent-light));
    }
    .box .flex-box {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin-bottom: 1rem;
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
        /* background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
        color: #fff; */
        background: var(--primary-soft);
    }
    .box .flex-box .main-line {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }
    .box .flex-box .gen-badge {
        margin-left: auto;
    }
    .box .gen-badge.country {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .box .gen-badge.campus {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .box .flex-box p{
        font-size: 14px;
        line-height: 1.7;
    }
    .box .person-box {
        display: flex;
        gap: 11px;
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
    .box .uppercase-title{
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }
    .box .w-next .fi{
        font-size: .85rem;
        top: 3px;
        position: relative;
    }
    .box .second{
        border-top: 1px solid #afaad647;
        border-bottom: 1px solid #afaad647;
        margin: .75rem 0;
        padding: .75rem 0;
    }
    .box .second .flex-box .flex-ava {
        background: var(--primary-soft);
        color: inherit;
        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
    }
    .box .second .flex-box .flex-ava .day {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .second .flex-box .flex-ava .date {
        font-size: 18px;
        font-weight: 800;
    }
    .box .third .col-md-7{
        align-content: center;
    }
    .box .third .gen-badge .bold{
        font-weight: 700;
    }
    .box .person-list{
        border-bottom: 1px solid #afaad647;
        margin-bottom: .75rem;
        padding-bottom: .75rem;
    }
    .box .person-list table tbody tr td:first-child{
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        width: 6rem;
    }
    .box .person-list table tbody tr td:last-child {
        font-size: 12px !important;
        font-weight: 700;
        color: var(--navy);
    }
    .box .person-list table tbody tr td {
        padding: 3px 0;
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
                    <div class="col-md-8">
                        <div class="box country">
                            <div class="type-stripe"></div>
                            <div class="flex-box">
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
                                <span class="gen-badge country">
                                    <i class="fi fi-rr-globe fi-sm"></i>
                                    Country
                                </span>
                            </div>
                            <p>Research Café national hub - regular sessions on research methods, academic writing and open science, plus national events that bring every campus together.</p>
                            <div class="gen-badge country">
                                <i class="fi fi-rr-unlock"></i>
                                Research & Academic Only
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="uppercase-title">Advisor</div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="person-box">
                                                <div class="flex-icon">
                                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                                    {{-- <i class="fi fi-rr-user"></i> --}}
                                                </div>
                                                <div class="flex-info">
                                                    <span class="bold-line-sm">Dr. Rachel Moore</span>
                                                    <div class="flex-label">Senior Lecturer</div>
                                                    <div class="flex-label">University of Leads</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="person-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-user"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <span class="bold-line-sm">John Smith</span>
                                                    <div class="flex-label">Lecturer</div>
                                                    <div class="flex-label">University of Leicester</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="person-box">
                                                <div class="flex-icon">
                                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                                </div>
                                                <div class="flex-info">
                                                    <span class="bold-line-sm">Andy Robert</span>
                                                    <div class="flex-label">Professor</div>
                                                    <div class="flex-label">Aston University</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <div class="uppercase-title">Secretary</div>
                                    <div class="person-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="bold-line-sm">Dr. James Sulivan</span>
                                            <div class="flex-label">Research Fellow</div>
                                            <div class="flex-label">University of Manchester</div>
                                        </div>
                                    </div>
                                    <div class="uppercase-title w-next mt-3"><i class="fi fi-rr-calendar me-2"></i>What's Next</div>
                                </div>
                            </div>
                            <div class="second">
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="flex-box mb-0">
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
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <i class="fi fi-rr-computer"></i> <br>
                                        <div class="gen-badge country">6 Days Left</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row third">
                                <div class="col-md-7">
                                    <span class="gen-badge green me-1"><i class="fi fi-rr-check-circle"></i>You're a Member</span>
                                    <span class="gen-badge me-1"><i class="fi fi-rr-users"></i><span class="bold">312</span> &nbsp;Members</span>
                                    <span class="gen-badge me-1"><i class="fi fi-rr-calendar"></i><span class="bold">12</span> &nbsp;Events</span>
                                </div>
                                <div class="col-md-5 text-end">
                                    <button type="button" class="btn-rc-light">Request to Join</button>
                                    <button type="button" class="btn-rc-light ms-2">View Community</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box campus">
                            <div class="type-stripe"></div>
                            <div class="flex-box">
                                <div class="flex-ava">
                                    <i class="fi fi-rr-school"></i>
                                </div>
                                <div>
                                    <div class="main-line">University A</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            Your Campus
                                        </div>
                                    </div>
                                </div>
                                <span class="gen-badge campus">
                                    <i class="fi fi-rr-bank fi-sm"></i>
                                    Campus
                                </span>
                            </div>
                            <p>Brings BSc, MSc and PhD students together for lab skills, peer review and thesis support - run day to day by a student Ambassador.</p>
                            <div class="gen-badge campus">
                                <i class="fi fi-rr-unlock"></i>
                                Bachelor, Masters students only
                            </div>
                            <div class="person-list mt-3">
                                <table>
                                    <tbody>
                                        <tr>
                                            <td>Advisor</td>
                                            <td>Dr. Emma Clarke</td>
                                        </tr>
                                        <tr>
                                            <td>Ambassador</td>
                                            <td>Ryan Patel</td>
                                        </tr>
                                        <tr>
                                            <td>Secretary</td>
                                            <td>Dr. Sofia Wren</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row third">
                                <div class="col-md-12">
                                    <div class="info-box"><i class="fi fi-rr-info"></i>You're not a member yet.</div>
                                    <span class="gen-badge me-1"><i class="fi fi-rr-users"></i><span class="bold">34</span> &nbsp;Members</span>
                                    <span class="gen-badge me-1"><i class="fi fi-rr-calendar"></i><span class="bold">6</span> &nbsp;Upcoming Events</span>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="button" class="btn gen_btn">Request to Join</button>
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