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
        margin-bottom: 18px;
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
                        <li class="breadcrumb-item"><a href="{{ url('admin/manage-event') }}">Manage Events</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Event Registered Members</li>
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
                            <div class="col-lg-8">
                                <h1>{{ $eventDetails->title }}</h1>
                                <p class="hero-sub">{{ Str::words($eventDetails->summary, 25, '...') }}</p>
                                <div class="hero-id">
                                    @php
                                        $tz = 'UTC';
                                        $now = \Carbon\Carbon::now($tz);

                                        $startDateTime =  \Carbon\Carbon::parse($eventDetails->start_date, 'UTC')
                                                ->setTimezone($tz)
                                                ->format('Y-m-d H:i:s');


                                        $endDateTime = \Carbon\Carbon::parse($eventDetails->end_date, 'UTC')
                                                ->setTimezone($tz)
                                                ->format('Y-m-d H:i:s');

                                        $startDate = \Carbon\Carbon::parse($eventDetails->start_date, $tz);

                                        $endDate = \Carbon\Carbon::parse($eventDetails->end_date, $tz);

                                        $isEnded = $now->greaterThan($startDate);

                                        $isPublished = $eventDetails->action_type == 'publish';

                                        $reg_deadline = null;

                                        if (!empty($eventDetails->registration_deadline)) {
                                            $reg_deadline = \Carbon\Carbon::parse(
                                                $eventDetails->registration_deadline
                                            );
                                        }

                                        $isRegEnded = $reg_deadline ? $now->greaterThan($reg_deadline) : false;

                                        $eventEndDateTime = null;

                                        if (!empty($eventDetails->end_date)) {
                                            $eventEndDateTime = \Carbon\Carbon::parse(
                                                $eventDetails->end_date
                                            );
                                        }

                                        $isEventEnded = $eventEndDateTime ? $now->greaterThan($eventEndDateTime) : false;


                                        $isOnline = $eventDetails->session_format == 'online';
                                        $isInPerson = $eventDetails->session_format == 'in_person';

                                    @endphp

                                    @if($isPublished && !$isRegEnded)
                                        <span class="gen-badge green">
                                            <div class="hero-pill-dot"></div>
                                            Registration Open
                                        </span>
                                    @endif
                                    @if($eventDetails->generate_code)
                                      <span class="hero-id__evtnum"># {{ $eventDetails->generate_code }}</span>
                                      <span class="hero-id__sep">·</span>
                                    @endif
                                    <span>Created {{ date('d M Y', strtotime($eventDetails->created_at)) }}</span>
                                    <span class="hero-id__sep">·</span>
                                    <span class="hero-id__status">
                                        @if($isPublished && !$isEventEnded)
                                            Published
                                        @elseif(!$isPublished && !$isEventEnded)
                                            Draft
                                        @endif
                                    </span>
                                </div>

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
                                        {{ $eventDetails->admission_currency ?? ''}} {{ $formattedAmount}}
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
                            <div class="col-lg-4 col-xl-4 d-flex justify-content-lg-end">
                                <div class="countdown-badge">
                                    <div class="cd-header">
                                        <div class="cd-dot"></div>
                                        <div class="cd-label"> <span id="event_duration_time">Event Starts In </span></div>
                                    </div>

                                    <div class="cd-units" id="countdown-units">
                                        <div class="cd-unit"><span class="cd-num" id="cd-days">--</span><span class="cd-unit-lbl">Days</span></div>
                                        <div class="cd-sep">:</div>
                                        <div class="cd-unit"><span class="cd-num" id="cd-hours">--</span><span class="cd-unit-lbl">Hours</span></div>
                                        <div class="cd-sep">:</div>
                                        <div class="cd-unit"><span class="cd-num" id="cd-mins">--</span><span class="cd-unit-lbl">Mins</span></div>
                                        <div class="cd-sep">:</div>
                                        <div class="cd-unit"><span class="cd-num" id="cd-secs">--</span><span class="cd-unit-lbl">Secs</span></div>
                                    </div>
                                    @if($eventDetails->start_date)
                                        <div class="cd-footer">
                                            <strong>{{ $eventDetails->start_date  ? \Carbon\Carbon::parse($eventDetails->start_date)->format('d M Y') : '' }}</strong>
                                            <div class="cd-footer-dot"></div>
                                            <span>{{ $eventDetails->start_date
                                                ? \Carbon\Carbon::parse($eventDetails->start_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                : null }}</span>
                                            <div class="cd-footer-dot"></div>
                                            <span> {{ $eventDetails->venue_city }}</span>
                                        </div>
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
                                        <th>University / Institution</th>
                                        <th>User Type</th>
                                        <th>Email</th>
                                        <th>Role</th>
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
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Aston University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">United Kingdom </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-student">Student</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>helc@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot offline"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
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
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Sydney University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/au.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">Australia </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-postdoc">Postdoctoral Researcher</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>tca@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot online"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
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
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Montreal University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/ca.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">Canada </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-faculty">Academic Faculty</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>arahman@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot offline"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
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
<script>
    const eventStartStr = "{{ $startDateTime }}";
    const eventEndStr   = "{{ $endDateTime }}";

    const eventStart = eventStartStr ? new Date(eventStartStr).getTime() : null;
    const eventEnd   = eventEndStr ? new Date(eventEndStr).getTime() : null;

    function updateCountdown() {
        const now = new Date().getTime();

        // ❗ Event Ended (CHECK FIRST)
        if (eventEnd && now >= eventEnd) {
            document.getElementById("countdown-units").innerHTML = "📅";
            document.getElementById("event_duration_time").innerHTML = "Expired";
            return;
        }

        // 🔴 Live Event
        if (eventStart && now >= eventStart && (!eventEnd || now < eventEnd)) {
            document.getElementById("countdown-units").innerHTML = "<strong>🔴 Live Now</strong>";
            return;
        }

        // ⏳ Countdown
        if (eventStart) {
            const diff = eventStart - now;

            if (diff <= 0) return;

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);

            document.getElementById("cd-days").innerText = days;
            document.getElementById("cd-hours").innerText = hours;
            document.getElementById("cd-mins").innerText = mins;
            document.getElementById("cd-secs").innerText = secs;
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

    const eventStartAuto = eventStartStr ? new Date(eventStartStr.replace(' ', 'T')) : null;
    const eventEndAuto   = eventEndStr ? new Date(eventEndStr.replace(' ', 'T')) : null;

    function autoDayCountdown() {
        var now = new Date().getTime();
        var countdownEl = document.getElementById('countdown');

        // Normalize today (remove time)
        var today = new Date();
        today.setHours(0,0,0,0);

        var startDay = new Date(eventStartAuto);
        startDay.setHours(0,0,0,0);

        var diffDays = Math.ceil((startDay - today) / (1000 * 60 * 60 * 24));

        if (now > eventEndAuto) {
            countdownEl.innerText = "Expired";
        }
        else if (now >= eventStart && now <= eventEndAuto) {
            countdownEl.innerText = "Live";
        }
        else if (diffDays > 1) {
            countdownEl.innerText = diffDays; // 5,4,3...
        }
        else if (diffDays === 1) {
            countdownEl.innerText = "1";
        }
        else if (diffDays === 0) {
            countdownEl.innerText = "Today";
        }
        else {
            countdownEl.innerText = "Expired";
        }
    }

    autoDayCountdown();
    setInterval(autoDayCountdown, 60 * 60 * 1000);
</script>
@endpush
