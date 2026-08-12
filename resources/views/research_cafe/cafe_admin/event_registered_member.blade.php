@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Event Regeistered Members @endpush
@push('css')
<style>
    /* ── HERO ── */
    .hero {
        padding: 26px 0 36px;
    }
    .hero .hero-content .hero-eyebrow {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .hero .hero-content .hero-ey-lbl {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--primary);
    }
    .hero .hero-content .hero-ey-div {
        height: 1px;
        width: 40px;
        background: var(--accent);
        opacity: .3;
    }
    .hero .hero-content .hero-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success);
        animation: pulse 2s infinite;
        margin-right: 5px;
    }
    .hero .hero-content .hero-sub {
        max-width: unset !important;
        margin-bottom: 20px !important;
    }
    .hero .hero-content .hero-id {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        /* margin-bottom: 18px; */
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .hero .hero-content .hero-id__evtnum {
        color: var(--primary);
        font-weight: 700;
    }
    .hero .hero-content .hero-id__sep {
        color: #8886aa;
    }
    .hero .hero-content .hero-id__status {
        color: var(--primary);
        font-weight: 700;
    }
    .hero .hero-content h1{
        font-size: 1.25rem !important;
        font-weight: 700;
        color: #161c2d;
        line-height: 1.5;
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
    .hero .hero-content .right-box .hero-sub{
        display: table-footer-group;
    }
    .hero .hero-sub.community{
        color: var(--primary);
        font-weight: 400;
    }

    /* ── COUNTDOWN ── */
    .countdown-badge {
        position: relative;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(91, 91, 214, .14);
        border-radius: 20px;
        padding: 22px 26px 18px;
        box-shadow: 0 4px 32px rgba(91, 91, 214, .10), 0 1px 0 rgba(255, 255, 255, .9) inset;
        text-align: center;
        min-width: 238px;
        overflow: hidden;
    }
    .countdown-badge::before {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        border-radius: 20px;
        background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(91, 91, 214, .07) 0%, transparent 70%);
    }
    .cd-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-bottom: 18px;
    }
    .cd-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--accent);
        box-shadow: 0 0 0 3px rgba(192, 57, 43, .15);
        animation: pulse 2s infinite;
        flex-shrink: 0;
    }
    .cd-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--text-muted);
    }
    .cd-units {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: stretch;
    }
    .cd-unit {
        text-align: center;
        flex: 1;
    }
    .cd-num {
        display: block;
        font-size: 32px;
        font-weight: 800;
        color: var(--navy);
        line-height: 1;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px 6px 10px;
        letter-spacing: -1px;
        transition: color .15s;
        position: relative;
    }
    .cd-num::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: var(--border);
        opacity: .6;
    }
    .cd-unit-lbl {
        display: block;
        font-size: 8px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-top: 8px;
    }
    .cd-sep {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
        align-self: center;
        padding-bottom: 22px;
        flex-shrink: 0;
        opacity: .35;
    }
    .cd-footer {
        position: relative;
        margin-top: 16px;
        padding-top: 13px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
    }
    .cd-footer-dot {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: var(--border);
    }
    .cd-footer strong {
        color: var(--navy);
        font-weight: 700;
    }
    .cd-started {
        font-size: 13px;
        font-weight: 700;
        color: var(--accent);
        padding: 8px 0;
    }
    .table-card td .uni-country .avatar{
        width: 22px;
        height: 22px;
        border-radius: 4px;
        display: flex;
    }
    .table-card td .uni-country .avatar img{
        border-radius: 4px;
        top: 2px;
        position: relative;
    }
    .table-card td .member_ref {
        font-size: 12px;
        font-weight: 600;
        color: var(--primary);
    }
    .table-card td .gen-badge.role-phd-applicant {
        background: rgba(45, 43, 85, 0.09) !important;
        color: #3a3870;
    }
    .table-card td .gen-badge.role-phd-student {
        background: rgba(42, 158, 138, 0.10) !important;
        color: #1e7a6a;
    }
    .table-card td .gen-badge.role-research {
        background: rgba(212, 71, 42, 0.10) !important;
        color: var(--accent);
    }
    .table-card td .gen-badge.role-faculty {
        background: var(--warning-soft);
        color: var(--warning);
    }
    .table-card td .gen-badge.role-postdoc {
        background: rgba(48, 96, 160, 0.10) !important;
        color: #305898;
    }
    .table-card td .gen-badge.role-student {
        background: rgba(64, 112, 64, 0.10) !important;
        color: #3a6e3a;
    }
    .table-card td .online-dot.online {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2a9e8a;
        box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
        display: inline-block;
        flex-shrink: 0;
        margin-right: 6px;
    }
    .table-card td .online-dot.offline {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ccc;
        box-shadow: 0 0 6px rgba(0, 0, 0, 0.2);
        display: inline-block;
        flex-shrink: 0;
        margin-right: 6px;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void()">UK Community</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/manage-event') }}">Manage Events</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Registered Members</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">

            </div>
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-9">
                                <h1>{{ $eventDetails->title }}</h1>
                                <p class="hero-sub">{{ Str::words($eventDetails->summary, 25, '...') }}</p>
                                <span class="hero-sub community">
                                    UK Community
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-calendar"></i>
                                    Registered : 
                                    <span class="bold">
                                        25
                                    </span>
                                </span>
                            </div>
                            <div class="col-lg-3 col-xl-3 d-flex justify-content-lg-center">
                                <div class="right-box">
                                    <span class="hero-sub">
                                        <i class="fi fi-rr-calendar"></i>
                                        Date : 
                                        <span class="bold">
                                            {{ $eventDetails->start_date  ? \Carbon\Carbon::parse($eventDetails->start_date)->format('d M') : '' }}
                                        </span>
                                    </span>
                                    @php
                                        $tz = 'UTC';
    
                                        $start = $eventDetails->start_date
                                            ? \Carbon\Carbon::parse($eventDetails->start_date, 'UTC')->setTimezone($tz)
                                            : null;
    
                                        $end = $eventDetails->end_date
                                            ? \Carbon\Carbon::parse($eventDetails->end_date, 'UTC')->setTimezone($tz)
                                            : null;
                                        if ($start && $end && $end->lessThan($start)) {
                                            $end->addDay(); // handle overnight event
                                        }
                                    @endphp
                                    <span class="hero-sub ms-2">
                                        <i class="fi fi-rr-clock"></i>
                                        Time : 
                                        <span class="bold">
                                            {{ $start && $end
                                                ? $start->format('g') . '–' . $end->format('g A')
                                                : ($start ? $start->format('g A') : '') }}
                                        </span>
                                    </span>
                                    <span class="hero-sub ms-2">
                                        <i class="fi fi-rr-clock"></i>
                                        Duration : 
                                        <span class="bold">
                                            @if($start && $end)
                                                @php
                                                    $diff = $start->diff($end);
                                                    $hours = $diff->h;
                                                    $minutes = $diff->i;
                                                @endphp
    
                                                {{
                                                    ($hours ? $hours . ' hrs ' : '') .
                                                    ($minutes ? $minutes . ' min' : '')
                                                }}
                                            @endif
                                        </span>
                                    </span>
                                    @php
                                        $isPaid = $eventDetails->admission_type == 'paid';
                                        $amount = $eventDetails->admission_amount;
                                        $formattedAmount = fmod($amount, 1) == 0
                                            ? number_format($amount, 0)
                                            : number_format($amount, 2);
                                    @endphp
                                    @if($isPaid && !empty($amount))
                                    <span class="hero-sub ms-2">
                                        <i class="fi fi-rr-pound"></i>
                                        Fee : 
                                        <span class="bold">
                                            {{ getCurrencyLabel($eventDetails->admission_currency ?? '') }} {{ $formattedAmount}}
                                        </span>
                                    </span>
                                    @endif
                                    @if($eventDetails->venue_city)
                                    <span class="hero-sub ms-2">
                                        <i class="fi fi-rr-marker"></i>
                                        Location : 
                                        <span class="bold">
                                            {{ $eventDetails->venue_city }}
                                        </span>
                                    </span>
                                    @endif
                                    @php
                                        $isOnline = $eventDetails->session_format == 'online';
                                        $isInPerson = $eventDetails->session_format == 'in_person';
                                    @endphp
                                    @if($isOnline || $isInPerson)
                                    <span class="hero-sub ms-2">
                                        @if($isOnline)
                                            <i class="fi fi-rr-computer"></i>
                                        @else
                                            <i class="fi fi-rr-marker"></i>
                                        @endif
                                        Format : 
                                        <span class="bold">
                                            {{ $isOnline ? 'Online' : 'In Person'}}
                                        </span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="sec-label">Registered Members</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Institution</th>
                                        <th>Role</th>
                                        <th>Payment</th>
                                        <th>Attendance</th>
                                        <th>Register Date</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="sl-num">1</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <span style="color: #272727;">
                                                        HC
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Hello Cafe</span>
                                                    <span class="light-text mt-0">2502-1008-02</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            University of Cambridge
                                            <div class="light-text">Consultant</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-student">Student</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">Paid</div>
                                        </td>
                                        <td>
                                            <div class="dropdown badge-drop">
                                                <div class="gen-badge dropdown-toggle red" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Declined <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item">Pending</a></li>
                                                    <li><a class="dropdown-item">Attended</a></li>
                                                    <li><a class="dropdown-item">Withdrawn</a></li>
                                                    <li><a class="dropdown-item">No Show</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                            07 Jul 2026, 06:04 AM
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">2</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Test Cafe Account</span>
                                                    <span class="light-text mt-0">2502-1008-03</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            The University of Sydney
                                            <div class="light-text">Professor</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-postdoc">Postdoctoral Researcher</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge orange">Free</div>
                                        </td>
                                        <td>
                                            <div class="dropdown badge-drop">
                                                <div class="gen-badge dropdown-toggle green" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Attended <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item">Pending</a></li>
                                                    <li><a class="dropdown-item">Withdrawn</a></li>
                                                    <li><a class="dropdown-item">No Show</a></li>
                                                    <li><a class="dropdown-item">Declined</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                            07 Jul 2026, 06:04 AM
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">3</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <span style="color: #272727;">
                                                        AR
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Md Abdur Rahman</span>
                                                    <span class="light-text mt-0">2502-1008-04</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            University of Toronto
                                            <div class="light-text">Consultant</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-faculty">Academic Faculty</div>
                                        </td>
                                        <td>
                                            <div class="gen-badge dark-blue">Waived</div>
                                        </td>
                                        <td>
                                            <div class="dropdown badge-drop">
                                                <div class="gen-badge dropdown-toggle orange" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Pending <i class="fi fi-rr-angle-small-down"></i>
                                                </div>
                                                <ul class="dropdown-menu att-drop-menu">
                                                    <li><a class="dropdown-item">Attended</a></li>
                                                    <li><a class="dropdown-item">Withdrawn</a></li>
                                                    <li><a class="dropdown-item">No Show</a></li>
                                                    <li><a class="dropdown-item">Declined</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                            07 Jul 2026, 06:04 AM
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="pagination-bar">
                                <span class="pagination-info">Showing <strong>1–3</strong> of <strong>3</strong> members</span>
                                <div class="pagination-controls">
                                    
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

@endpush
