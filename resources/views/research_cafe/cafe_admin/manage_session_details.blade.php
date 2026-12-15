@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Session Details @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .hero .hero-content h1 {
        font-size: 1.2rem !important;
        font-weight: 700;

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
    /* ══════════════════════════════════════
    SESSION STATUS CARD
    ══════════════════════════════════════ */
    .status-card #statusOptions {
        display: flex;
        gap: 12px;
    }
    #statusOptions .status-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        cursor: pointer;
        margin-bottom: 8px;
        transition: all .15s;
        user-select: none;
        width: 14rem;
    }
    #statusOptions .status-option:hover:not([class*="selected"]) {
        background: var(--primary-soft);
    }
    #statusOptions .status-option.selected-upcoming {
        background: var(--primary-soft);
    }
    #statusOptions .status-option.selected-ongoing {
        background: var(--warning-soft);
    }
    #statusOptions .status-option.selected-completed {
        background: var(--success-soft);
    }
    #statusOptions .status-option.selected-cancelled {
        background: var(--accent-soft);
    }
    #statusOptions .status-option .status-radio {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid var(--border);
        flex-shrink: 0;
        transition: all .15s;
    }
    #statusOptions .status-option.selected-upcoming .status-radio {
        background: var(--primary);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(91, 91, 214, .2);
    }
    #statusOptions .status-option.selected-ongoing .status-radio {
        background: var(--warning);
        border-color: var(--warning);
        box-shadow: 0 0 0 3px rgba(201, 122, 16, .2);
    }
    #statusOptions .status-option.selected-completed .status-radio {
        background: var(--success);
        border-color: var(--success);
        box-shadow: 0 0 0 3px rgba(46, 158, 97, .2);
    }
    #statusOptions .status-option.selected-cancelled .status-radio {
        background: var(--accent);
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(192, 57, 43, .2);
    }
    #statusOptions .status-option.selected-upcoming .status-info .bold-line-sm{
        color: var(--primary);
    }
    #statusOptions .status-option.selected-ongoing .status-info .bold-line-sm{
        color: var(--warning);
    }
    #statusOptions .status-option.selected-completed .status-info .bold-line-sm{
        color: var(--success);
    }
    #statusOptions .status-option.selected-cancelled .status-info .bold-line-sm{
        color: var(--accent);
    }
    #statusOptions .status-option .status-info {
        flex: 1;
    }
    .status-save-btn {
        font-size: .95rem;
        padding: 1rem;
        width: 100%;
    }
    .status-save-btn .fi {
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .status-save-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
    #statusOptions .status-option.status-auto {
        cursor: default;
        opacity: 0.85;
    }
    /* ══════════════════════════════════════
    FEE BREAKDOWN CARD
    ══════════════════════════════════════ */
    .status-card .sec-label::after{
        display: none;
    }
    .fee-card{
        background: #f4f4f5;
        border-radius: var(--radius);
        padding: 1rem;
    }
    .fee-card .gen-badge.breakdown{
        background: #f0c0405e;
        text-transform: uppercase;
        font-weight: 600;
        color: #8f6800;
        margin-bottom: 0;
        padding: 4px 10px;
    }
    .fee-card .fee-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 6px;
        flex-wrap: wrap;
    }
    .fee-card .earn-vis-toggle {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .fee-card .earn-vis-toggle .earn-vis-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        white-space: nowrap;
    }
    .fee-card .earn-vis-switch {
        display: inline-flex;
        padding: 3px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 999px;
        gap: 2px;
    }
    .fee-card .earn-vis-switch button {
        border: 0;
        background: transparent;
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 999px;
        color: var(--text-muted);
        cursor: pointer;
        transition: all .15s;
        line-height: 1.2;
    }
    .fee-card .earn-vis-switch button:hover:not(.active-yes):not(.active-no):not(:disabled) {
        color: var(--text);
    }
    .fee-card .earn-vis-switch button.active-yes {
        background: #d9f5e7;
        color: #1f7a4d;
    }
    .fee-card .earn-vis-switch button.active-no {
        background: #fde8e6;
        color: #c0392b;
    }
    .fee-card .earn-vis-switch button:disabled {
        opacity: .6;
        cursor: not-allowed;
    }
    .fee-card .fee-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        font-size: 13px;
    }
    .fee-card .fee-row .fee-lbl {
        font-size: 12.5px;
        color: #8886aa;
        font-weight: 500;
    }
    .fee-card .fee-row .fee-val {
        font-weight: 700;
    }
    .fee-card .fee-row .fee-val.green {
        color: #6ee7a0;
    }
    .fee-card .fee-row .fee-val.red {
        color: #f87171;
    }
    .fee-card .fee-row .fee-val.gold {
        color: #f0c040;
        font-size: 16px;
        font-weight: 800;
    }
    .fee-card .fee-row .fee-val-muted {
        color: var(--text-muted);
    }
    .fee-card .fee-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .fee-card .fee-total-row .fee-total-lbl {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .fee-card .fee-total-row .fee-total-val {
        font-size: 22px;
        font-weight: 800;
        color: #50519e;
        letter-spacing: -0.5px;
    }
    .fee-card .fee-notice {
        margin-top: 10px;
        padding: 8px 10px;
        background: rgb(241 225 187 / 38%);
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #c4992b;
    }
    .fee-card .fee-notice .fi {
        font-size: 12px;
    }
    /* ── TABLE TOOLBAR ── */
    .table-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .table-toolbar .t-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }
    .table-toolbar .t-search input {
        width: 100%;
        font-family: var(--font);
        font-size: 13px;
        border: none;
        border-radius: var(--radius-sm);
        padding: 8px 12px 8px 36px;
        background: var(--surface-alt);
        color: var(--navy);
        outline: none;
    }
    .table-toolbar .t-search input:focus {
        background: #fff;
        outline: 2px solid var(--primary-soft);
    }
    .table-toolbar .t-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    .table-toolbar .t-filter-sel {
        font-family: var(--font);
        font-size: 12px;
        font-weight: 600;
        border: none;
        border-radius: var(--radius-sm);
        padding: 8px 16px 8px 12px;
        background: var(--surface-alt);
        color: var(--navy);
        outline: none;
        cursor: pointer;
    }
    .table-toolbar .gen_btn .fi{
        top: 2px;
        position: relative;
        margin-right: 6px;
    }


    /* ══════════════════════════════════════
    MEMBERS TABLE
    ══════════════════════════════════════ */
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
    .table-card td .gen-badge.att-attended {
        background-color: var(--primary-soft);
        color: var(--primary);
    }
    .table-card td .gen-badge.att-absent {
        background: rgba(212, 71, 42, 0.09);
        color: #d4472a;
    }
    .table-card td .gen-badge.att-pending {
        background: rgba(217, 119, 6, .1);
        color: #d97706;
    }
    .table-card td .gen-badge.att-withdrawn {
        background: rgba(91, 91, 214, 0.10);
        color: #5b5bd6;
    }
    .table-card td .gen-badge.att-refund {
        background: #f3f4f6;
        color: #6b7280;
    }
    .refund-reason-overlay[hidden] { display: none !important; }
    .refund-reason-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(22, 28, 45, 0.45);
        padding: 1rem;
    }
    .refund-reason-dialog {
        width: min(28rem, 100%);
        background: #fff;
        border-radius: 12px;
        padding: 1.25rem;
    }
    .refund-reason-dialog h2 {
        margin: 0 0 .75rem;
        font-size: 1.05rem;
    }
    .refund-reason-dialog textarea {
        width: 100%;
        min-height: 6rem;
        margin-top: .35rem;
    }
    .refund-reason-error {
        min-height: 1.1rem;
        margin-top: .35rem;
        color: #d4472a;
        font-size: .85rem;
    }
    .refund-reason-actions {
        display: flex;
        justify-content: flex-end;
        gap: .5rem;
        margin-top: .75rem;
    }
    .table-card td .save-row-btn.saved {
        background: var(--success-soft);
        color: var(--success);
    }
    .data-card.mt-4 {
        overflow: visible;
    }
    #membersTableContainer {
        overflow: visible;
    }

    /* Session members only — Vuexy .avatar overrides cai.css on this page */
    #membersTableContainer .table-card .avatar,
    #membersTable .avatar {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        position: relative;
        flex-shrink: 0;
        overflow: hidden;
        background: var(--primary-soft);
        background-color: var(--primary-soft);
        color: var(--navy);
    }
    #membersTableContainer .table-card .avatar span,
    #membersTable .avatar span {
        color: var(--navy);
        font-weight: 700;
        line-height: 1;
    }
    #membersTableContainer .table-card .avatar img,
    #membersTable .avatar img {
        border-radius: 4px;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #toastWrap {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 8px;
        pointer-events: none;
    }
    #toastWrap .toast-msg {
        pointer-events: auto;
        min-width: 260px;
        max-width: 420px;
        padding: 12px 16px;
        border-radius: 8px;
        background: #1f2937;
        color: #fff;
        font-size: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,.18);
    }
    #toastWrap .toast-msg.success { background: #0f766e; }
    #toastWrap .toast-msg.error { background: #b91c1c; }
    #toastWrap .toast-msg.gold { background: #b45309; }

    
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/host-tracker') }}">Host Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Manage Session</li>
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
                            @php 
                                $formats = [
                                            'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                            'in_person' => ['icon' => 'fi fi-rr-marker', 'label' => 'In Person'],
                                        ];

                                $format = $formats[$sessionDetails->session_format] ?? ['icon' => 'fi fi-rr-marker', 'label' => 'Session'];
                                $isOnline = $sessionDetails->session_format === 'online';
                                $venueParts = array_values(array_filter([
                                    $sessionDetails->venue_name ?? null,
                                    $sessionDetails->venue_address ?? null,
                                    $sessionDetails->venue_city ?? null,
                                    $sessionDetails->venue_post_code ?? null,
                                    optional($sessionDetails->venueCountry)->name,
                                ]));

                                $adminUser = $adminUser ?? Auth::guard('admin')->user();
                                $memberTz = local_tz($adminUser ?? null);
                                $tz = event_timezone($sessionDetails->time_zone ?? null);
                                $now = \Carbon\Carbon::now($tz);
                                $startDateTime = event_session_start($sessionDetails);
                                $endDateTime = event_session_end($sessionDetails);
                                $startMemberLocal = $startDateTime ? $startDateTime->copy()->setTimezone($memberTz) : null;
                                $endMemberLocal = $endDateTime ? $endDateTime->copy()->setTimezone($memberTz) : null;
                                $regDateTime = event_registration_deadline($sessionDetails);

                                $duration = ($startDateTime && $endDateTime) ? $startDateTime->diff($endDateTime) : null;

                                $isEnded = $startDateTime && $endDateTime
                                    ? \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc())
                                    : false;

                                $daysLeft = event_registration_days_left($sessionDetails);
                                $registrationClosed = is_event_registration_closed($sessionDetails);

                                $totalReg = $sessionDetails->event_reg_members_count ?? 0;
                                $maxCapacity = (int) ($sessionDetails->capacity ?? 0);
                                
                            @endphp
                            <div class="col">
                                <div class="sec-eyebrow">Manage Session</div>
                                {{-- Live public pages are on the root domain (no /cafe prefix). --}}
                                <a href="{{ rtrim(preg_replace('#/login/?$#i', '', (string) config('cafe.applicant_login_url')), '/') }}/event/details/{{ $sessionDetails->id }}" class="title hov_clr" target="_blank"><h1>{{ $sessionDetails->title }}</h1></a>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar"></i>
                                    Date 
                                    <span class="bold">{{ $startDateTime ? $startDateTime->format('d M Y') : '' }}</span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-clock"></i>
                                    Time
                                    <span class="bold">
                                        {{ $startMemberLocal ? $startMemberLocal->format('h:i A') : '' }}
                                        –
                                        {{ $endMemberLocal ? $endMemberLocal->format('h:i A') : '' }}
                                    </span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <span class="gen-badge">{{ $format['label'] }}</span>
                                </span>
                                <br>
                                @php
                                    $roleMeta = [
                                        'event'    => ['label' => 'Host',       'icon' => 'fi fi-rr-calendar'],
                                        'workshop' => ['label' => 'Tutor',      'icon' => 'fi fi-rr-book-open-cover'],
                                        'course'   => ['label' => 'Instructor', 'icon' => 'fi fi-rr-graduation-cap'],
                                    ];

                                    $role = $roleMeta[$sessionDetails->create_type] ?? null;

                                    if ($role) {
                                        if ($sessionDetails->host_member_id) {
                                            $hostName = trim(
                                                ($sessionDetails->hostMember->first_name ?? '') . ' ' .
                                                ($sessionDetails->hostMember->last_name ?? '')
                                            );
                                        } elseif ($sessionDetails->host_company_id) {
                                            $hostName = $sessionDetails->hostCompany->name ?? '';
                                        } else {
                                            $hostName = $sessionDetails->event_by ?? '';
                                        }
                                    }
                                    @endphp

                                    @if(!empty($role) && $hostName !== '')
                                        <span class="hero-sub">
                                            <i class="{{ $role['icon'] }}"></i>
                                            {{ $role['label'] }}
                                            <span class="bold">{{ $hostName }}</span>
                                        </span>
                                    @endif
                                    @if($sessionDetails->host_status == 1 && $sessionDetails->action_type == 'pending')
                                        <span class="gen-badge dark-blue me-1 ms-2">Awaiting Approval</span>
                                    @elseif($sessionDetails->action_type == 'publish')
                                        <span class="gen-badge green me-1 ms-2">Published</span>
                                    @else
                                        <span class="gen-badge orange me-1 ms-2">Draft</span>
                                    @endif
                                <br>
                                @if($isOnline && !empty($sessionDetails->venue_session_link))
                                    <span class="hero-sub">
                                        <i class="{{ $format['icon'] }}"></i>
                                        <a href="{{ $sessionDetails->venue_session_link }}" class="ms-2 hov_clr" target="_blank">
                                            {{ $sessionDetails->venue_session_link }}
                                        </a>
                                    </span>
                                @elseif(!$isOnline && !empty($venueParts))
                                    <span class="hero-sub">
                                        <i class="{{ $format['icon'] }}"></i>
                                        {{ implode(', ', $venueParts) }}
                                    </span>
                                @endif
                                
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalReg }}</div>
                                        <div class="stat-label">Registered</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $maxCapacity}}</div>
                                        <div class="stat-label">Capacity</div>
                                    </div>
                                    @if($daysLeft > 0)
                                        <div class="stat-card">
                                            <div class="stat-value">{{ $daysLeft }}</div>
                                            <div class="stat-label">Days Left</div>
                                        </div> 
                                    @elseif($daysLeft === 0)
                                        <div class="stat-card">
                                            <div class="stat-value">1</div>
                                            <div class="stat-label">Last Day</div>
                                        </div> 
                                    @elseif($registrationClosed)
                                        <div class="stat-card">
                                            <div class="stat-value">0</div>
                                            <div class="stat-label">Closed</div>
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
                        <!-- Session Status -->
                        <div class="rc-card status-card">
                            @php
                                // status: 1 = Active; 2 = Completed; 3 = Cancelled
                                $storedStatus = (int) $sessionDetails->session_status;
                                $isCancelled = $storedStatus === 3;
                                $isCompleted = $storedStatus === 2;
                                // Upcoming, Ongoing, Completed, and Cancelled apply only after publish.
                                $isPublished = $sessionDetails->action_type === 'publish';

                                $isUpcoming = $isPublished && !$isCancelled && !$isCompleted
                                    && $startDateTime
                                    && $now->lt($startDateTime);
                                $isOngoing  = $isPublished && !$isCancelled && !$isCompleted
                                    && $startDateTime
                                    && $endDateTime
                                    && $now->gte($startDateTime)
                                    && $now->lte($endDateTime);
                                // Ended, and not yet saved as completed or cancelled.
                                $isSessionEnded = $isPublished && !$isCancelled && !$isCompleted && $isEnded;

                                if (!$isPublished) {
                                    $selectedStatus = '';
                                } elseif ($isCancelled) {
                                    $selectedStatus = 'cancelled';
                                } elseif ($isCompleted) {
                                    $selectedStatus = 'completed';
                                } elseif ($isUpcoming) {
                                    $selectedStatus = 'upcoming';
                                } elseif ($isOngoing) {
                                    $selectedStatus = 'ongoing';
                                } elseif ($isSessionEnded) {
                                    // After the session ends, pre-select Completed. Admin still saves it,
                                    // or can switch to Cancelled before saving.
                                    $selectedStatus = 'completed';
                                } else {
                                    $selectedStatus = '';
                                }

                                // Already saved completed/cancelled: keep Save disabled until the user picks a different status.
                                // After the session ends with no saved status: Completed is pre-selected and Save is enabled.
                                $savedSessionStatus = $isCompleted ? 'completed' : ($isCancelled ? 'cancelled' : '');
                                $canSaveStatus = $isSessionEnded;
                            @endphp
                            <div class="sec-label">Update Session Status </div>
                            <div class="row">
                                <div class="col-md-10">
                                    <div id="statusOptions">
                                        <div class="status-option {{ $selectedStatus === 'upcoming' ? 'selected-upcoming' : '' }} status-auto"
                                             data-val="upcoming">
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Upcoming</div>
                                                <div class="light-text mt-0">Scheduled, not yet started</div>
                                            </div>
                                        </div>
                                        <div class="status-option {{ $selectedStatus === 'ongoing' ? 'selected-ongoing' : '' }} status-auto"
                                             data-val="ongoing">
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Ongoing</div>
                                                <div class="light-text mt-0">Session is currently in progress</div>
                                            </div>
                                        </div>
                                        <div class="status-option {{ $selectedStatus === 'completed' ? 'selected-completed' : '' }} {{ $isPublished ? '' : 'status-auto' }}"
                                             data-val="completed"
                                             @if($isPublished) onclick="selectStatus(this)" @endif>
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Completed</div>
                                                <div class="light-text mt-0">Session ended successfully</div>
                                            </div>
                                        </div>
                                        <div class="status-option {{ $selectedStatus === 'cancelled' ? 'selected-cancelled' : '' }} {{ $isPublished ? '' : 'status-auto' }}"
                                             data-val="cancelled"
                                             @if($isPublished) onclick="selectStatus(this)" @endif>
                                            <div class="status-radio"></div>
                                            <div class="status-info">
                                                <div class="bold-line-sm">Cancelled</div>
                                                <div class="light-text mt-0">Session was cancelled</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn gen_btn status-save-btn" id="statusSaveBtn" onclick="saveStatus()"
                                        {{ $canSaveStatus ? '' : 'disabled' }}>
                                        <i class="fi fi-rr-check-circle"></i> Save Status
                                    </button>
                                </div>
                            </div>
                            @if($isCompleted)
                            <div class="fee-card mt-3">
                                @php
                                    $currency = getCurrencyLabel($earnings['currency'] ?? '£');
                                    $feePerMember = (float) ($earnings['fee_per_member'] ?? 0);
                                    $isPaidSession = (bool) ($earnings['is_paid'] ?? false);
                                    $paidCount = (int) ($earnings['paid_count'] ?? 0);
                                    $waivedCount = (int) ($earnings['waived_count'] ?? 0);
                                    $gross = (float) ($earnings['gross'] ?? 0);
                                    $commission = (float) ($earnings['commission'] ?? 0);
                                    $hostShare = (float) ($earnings['host_share'] ?? 0);
                                    $commissionPercent = (float) ($earnings['commission_percent'] ?? 0);
                                    $hostSharePercent = (float) ($earnings['host_share_percent'] ?? 0);
                                    $earningsAccepted = (bool) ($sessionDetails->earnings_accepted ?? false);
                                    $formatMoney = function ($amount) use ($currency) {
                                        return $currency . ' ' . number_format((float) $amount, 2);
                                    };
                                @endphp
                                <div class="fee-card-head">
                                    <div class="gen-badge breakdown">Earnings Breakdown</div>
                                    <div class="earn-vis-toggle">
                                        <span class="earn-vis-label">Show to host</span>
                                        <div class="earn-vis-switch" id="earnVisSwitch" role="group" aria-label="Show earnings to host">
                                            <button type="button"
                                                class="{{ $earningsAccepted ? 'active-yes' : '' }}"
                                                data-val="1"
                                                onclick="toggleSessionEarnings(this)">Yes</button>
                                            <button type="button"
                                                class="{{ !$earningsAccepted ? 'active-no' : '' }}"
                                                data-val="0"
                                                onclick="toggleSessionEarnings(this)">No</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl">Session fee / per member</span>
                                            <span class="fee-val" id="fee-per-member">
                                                {{ $isPaidSession ? $formatMoney($feePerMember) : 'Free' }}
                                            </span>
                                        </div>
                                        <div class="fee-row">
                                            <span class="fee-lbl">Paid registrations</span>
                                            <span class="fee-val" id="fee-paid-count">
                                                @if($isPaidSession)
                                                    {{ $paidCount }} member{{ $paidCount !== 1 ? 's' : '' }}
                                                @else
                                                    —
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl">Gross collected</span>
                                            <span class="fee-val" id="fee-gross">{{ $isPaidSession ? $formatMoney($gross) : '—' }}</span>
                                        </div>
                                        <div class="fee-row">
                                            <span class="fee-lbl muted">Platform commission (<span id="fee-commission-pct">{{ rtrim(rtrim(number_format($commissionPercent, 2, '.', ''), '0'), '.') }}</span>%)</span>
                                            <span class="fee-val red" id="fee-commission">{{ $isPaidSession ? '− ' . $formatMoney($commission) : '—' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-row">
                                            <span class="fee-lbl muted" id="fee-waived-label">
                                                @if($isPaidSession && $waivedCount > 0)
                                                    Waived fees ({{ $waivedCount }} member{{ $waivedCount !== 1 ? 's' : '' }})
                                                @else
                                                    Waived fees
                                                @endif
                                            </span>
                                            <span class="fee-val fee-val-muted" id="fee-waived">—</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fee-total-row">
                                            <span class="fee-total-lbl">Your Share (<span id="fee-host-share-pct">{{ rtrim(rtrim(number_format($hostSharePercent, 2, '.', ''), '0'), '.') }}</span>%)</span>
                                            <span class="fee-total-val" id="fee-total">{{ ($isPaidSession && $hostShare > 0) ? $formatMoney($hostShare) : '—' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="fee-notice">
                                    <i class="fi fi-rr-information fee-notice-icon"></i>
                                    @if($earningsAccepted)
                                        Earnings are visible on the host session details page.
                                    @else
                                        Earnings are hidden from the host. Switch to Yes to show.
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="data-card mt-4">
                    <div class="card-header card-header-events">
                        <div class="sec-label">Registered Members &amp; Participation</div>
                        <div class="card-header-right">
                            <div class="table-toolbar">
                                <div class="t-search">
                                    <i class="fi fi-rr-search"></i>
                                    <input type="text" placeholder="Search member name or ID…" id="memberSearch"/>
                                </div>
                                <select class="t-filter-sel" id="memberTypeFilter">
                                    <option value="">All Types</option>
                                    <option value="Student">Student</option>
                                    <option value="PhD Applicant">PhD Applicant</option>
                                    <option value="PhD Student">PhD Student</option>
                                    <option value="Postdoctoral Researcher">Postdoctoral Researcher</option>
                                    <option value="Academic Faculty">Academic Faculty</option>
                                    <option value="Research Professional">Research Professional</option>
                                </select>
                                <select class="t-filter-sel" id="memberPaymentFilter">
                                    <option value="">All Payments</option>
                                    <option value="paid">Paid</option>
                                    <option value="waived">Waived</option>
                                    <option value="pending">Pending</option>
                                </select>
                                <button id="saveAllAttendanceBtn" class="btn gen_btn" onclick="saveAllAttendance(this)">
                                    <i class="fi fi-rr-check-circle"></i> Save All Changes
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="membersTableContainer"></div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<div class="refund-reason-overlay" id="refundReasonModal" hidden>
    <div class="refund-reason-dialog" role="dialog" aria-modal="true" aria-labelledby="refundReasonTitle">
        <h2 id="refundReasonTitle">Refund reason</h2>
        <label for="refundReasonInput">Reason</label>
        <textarea id="refundReasonInput" class="form-control" maxlength="1000"></textarea>
        <div class="refund-reason-error" id="refundReasonError" role="alert"></div>
        <div class="refund-reason-actions">
            <button type="button" class="btn-rc-light-sm" id="refundReasonCancel">Cancel</button>
            <button type="button" class="btn gen_btn" id="refundReasonSave">Save</button>
        </div>
    </div>
</div>

<div id="toastWrap" aria-live="polite"></div>

@endsection

@push('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
// ── ATTENDANCE DROPDOWN ──
const attMap = {
    attended  : { cls: 'att-attended',  label: 'Attended'  },
    absent    : { cls: 'att-absent',    label: 'Absent'    },
    pending   : { cls: 'att-pending',   label: 'Pending'   },
    withdrawn : { cls: 'att-withdrawn', label: 'Withdrawn' },
    refund    : { cls: 'att-refund',    label: 'Refund'    },
};

let refundReasonTarget = null;

function openRefundReasonModal(opt) {
    refundReasonTarget = opt;
    const tr = opt.closest('tr');
    if (tr && tr.dataset.payment === 'free') {
        closeAttMenus(null);
        const msg = 'This registration is free, so it cannot be refunded.';
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(msg, 'error');
        } else {
            showToast(msg, 'error');
        }
        return;
    }
    const input = document.getElementById('refundReasonInput');
    const error = document.getElementById('refundReasonError');
    if (input) input.value = tr ? (tr.dataset.refundReason || '') : '';
    if (error) error.textContent = '';
    const modal = document.getElementById('refundReasonModal');
    if (modal) modal.hidden = false;
    closeAttMenus(null);
    if (input) input.focus();
}

function closeRefundReasonModal() {
    const modal = document.getElementById('refundReasonModal');
    if (modal) modal.hidden = true;
    refundReasonTarget = null;
}

function confirmRefundReason() {
    const input = document.getElementById('refundReasonInput');
    const error = document.getElementById('refundReasonError');
    const reason = input ? input.value.trim() : '';
    if (!reason) {
        if (error) error.textContent = 'Please enter a reason.';
        return;
    }
    const opt = refundReasonTarget;
    const tr = opt ? opt.closest('tr') : null;
    if (tr) tr.dataset.refundReason = reason;
    if (opt) setAttStatus(opt, 'refund');
    const note = tr ? tr.querySelector('.refund-reason-note') : null;
    if (note) {
        note.textContent = reason;
        note.hidden = false;
    }
    closeRefundReasonModal();
}

function refundReasonForSave(tr, status) {
    if (status !== 'refund') return null;
    return tr ? (tr.dataset.refundReason || '').trim() : '';
}

function setOpenAttCell(drop, open) {
    if (!drop) return;
    const td = drop.closest('td');
    const tr = drop.closest('tr');
    if (td) {
        td.style.position = 'relative';
        td.style.zIndex = open ? '40' : '';
    }
    if (tr) tr.style.zIndex = open ? '40' : '';
}

function closeAttMenus(except) {
    document.querySelectorAll('#membersTableContainer .att-drop.open').forEach(function (el) {
        if (el === except) return;
        el.classList.remove('open');
        setOpenAttCell(el, false);
    });
}

function toggleAttMenu(btn) {
    const drop = btn.closest('.att-drop');
    if (!drop) return;

    const willOpen = !drop.classList.contains('open');
    closeAttMenus(drop);
    drop.classList.toggle('open', willOpen);
    setOpenAttCell(drop, willOpen);
}

function applyWithdrawnLook(tr, val) {
    if (!tr) return;
    const timeEl = tr.querySelector('.withdrawn-time');
    const wasWithdrawn = tr.dataset.wasWithdrawn === '1';
    const showWithdrawn = val === 'withdrawn' || val === 'refund' || (wasWithdrawn && val !== 'pending');

    tr.classList.toggle('row-withdrawn', showWithdrawn);
    if (timeEl) timeEl.hidden = !showWithdrawn;
    if (val === 'withdrawn') tr.dataset.wasWithdrawn = '1';
}

function setAttStatus(item, val) {
    const drop = item.closest('.att-drop');
    const toggle = drop ? drop.querySelector('.att-sel') : null;
    if (!toggle || !attMap[val]) return;

    toggle.classList.remove('att-attended', 'att-absent', 'att-pending', 'att-withdrawn', 'att-refund');
    toggle.classList.add(attMap[val].cls);

    const icon = toggle.querySelector('.fi');
    toggle.textContent = attMap[val].label + ' ';
    if (icon) {
        toggle.appendChild(icon);
    } else {
        const newIcon = document.createElement('i');
        newIcon.className = 'fi fi-rr-angle-small-down';
        toggle.appendChild(newIcon);
    }

    toggle.dataset.val = val;
    toggle.setAttribute('data-val', val);
    const statusRow = toggle.closest('tr');
    applyWithdrawnLook(statusRow, val);
    const reasonNote = statusRow ? statusRow.querySelector('.refund-reason-note') : null;
    if (reasonNote && val !== 'refund') reasonNote.hidden = true;

    if (drop) {
        drop.classList.remove('open');
        setOpenAttCell(drop, false);
    }
    updateAttendedCount();
}

// ── STATUS SELECTOR ──
// upcoming/ongoing = date-based (auto). After the session ends, Completed is
// pre-selected until the user saves Completed or Cancelled.
let currentStatus = @json($selectedStatus ?? 'upcoming');
const sessionId = {{ (int) $sessionDetails->id }};
const SESSION_FEE = {{ (float) ($earnings['fee_per_member'] ?? 0) }};
const SESSION_CURRENCY = @json(getCurrencyLabel($earnings['currency'] ?? '£'));
const SESSION_IS_PAID = {{ !empty($earnings['is_paid']) ? 'true' : 'false' }};
const SESSION_COMMISSION_PCT = {{ (float) ($earnings['commission_percent'] ?? 0) }};
const SESSION_HOST_SHARE_PCT = {{ (float) ($earnings['host_share_percent'] ?? 0) }};
let earningsPaidCount = {{ (int) ($earnings['paid_count'] ?? 0) }};
let earningsWaivedCount = {{ (int) ($earnings['waived_count'] ?? 0) }};
let earningsGross = {{ (float) ($earnings['gross'] ?? 0) }};
const saveableStatuses = ['completed', 'cancelled'];
// DB-saved terminal status (empty if still active / not yet marked)
const savedSessionStatus = @json($savedSessionStatus ?? '');

function selectStatus(el) {
    const val = el.dataset.val;
    if (!saveableStatuses.includes(val)) {
        return;
    }

    document.querySelectorAll('#statusOptions .status-option').forEach(o => {
        o.className = 'status-option' + (o.classList.contains('status-auto') ? ' status-auto' : '');
    });
    el.classList.add('selected-' + val);
    currentStatus = val;

    const btn = document.getElementById('statusSaveBtn');
    // Enable only when selecting a status different from what is already saved
    // e.g. Completed (saved) → Save disabled; click Cancelled → Save enabled
    if (btn) btn.disabled = (val === savedSessionStatus);
}

function saveStatus() {
    if (!saveableStatuses.includes(currentStatus)) {
        if (typeof showToast === 'function') {
            showToast('Please select Completed or Cancelled before saving.', 'error');
        } else {
            alert('Please select Completed or Cancelled before saving.');
        }
        return;
    }

    const btn = document.getElementById('statusSaveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fi fi-rr-rotate-right" style="animation:spin .7s linear infinite;display:inline-block;"></i> Saving…';

    $.post("{{ route('admin.ajax-post', ['name' => 'update_session_status']) }}", {
        _token: "{{ csrf_token() }}",
        id: sessionId,
        status: currentStatus,
    }).done(function (res) {
        const labels = { completed: 'Completed', cancelled: 'Cancelled' };
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(res.msg || ('Session marked as ' + labels[currentStatus]));
        } else if (typeof showToast === 'function') {
            showToast(res.msg || ('Session status updated to "' + labels[currentStatus] + '"'), 'success');
        }
        setTimeout(function () {
            location.reload();
        }, 1200);
    }).fail(function (err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fi fi-rr-check-circle"></i> Save Status';
        const msg = (typeof err_msg === 'function') ? err_msg(err) : 'Failed to update status.';
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(msg, 'error');
        } else if (typeof showToast === 'function') {
            showToast(msg, 'error');
        } else {
            alert(msg);
        }
    });
}

function toggleSessionEarnings(btn) {
    if (!btn || btn.disabled) return;

    const accepted = parseInt(btn.dataset.val, 10);
    const switchEl = document.getElementById('earnVisSwitch');
    const buttons = switchEl ? switchEl.querySelectorAll('button') : [];

    // Already selected — no-op
    if (btn.classList.contains('active-yes') || btn.classList.contains('active-no')) {
        return;
    }

    buttons.forEach(b => { b.disabled = true; });

    $.post("{{ route('admin.ajax-post', ['name' => 'accept_session_earnings']) }}", {
        _token: "{{ csrf_token() }}",
        id: sessionId,
        accepted: accepted,
    }).done(function (res) {
        buttons.forEach(b => {
            b.disabled = false;
            b.classList.remove('active-yes', 'active-no');
            if (parseInt(b.dataset.val, 10) === accepted) {
                b.classList.add(accepted ? 'active-yes' : 'active-no');
            }
        });

        const notice = document.querySelector('.fee-card .fee-notice');
        if (notice) {
            notice.innerHTML = accepted
                ? '<i class="fi fi-rr-information fee-notice-icon"></i> Earnings are visible on the host session details page.'
                : '<i class="fi fi-rr-information fee-notice-icon"></i> Earnings are hidden from the host. Switch to Yes to show.';
        }

        if (typeof pop_up_msg === 'function') {
            pop_up_msg(res.msg || (accepted ? 'Visible to host.' : 'Hidden from host.'));
        } else if (typeof showToast === 'function') {
            showToast(res.msg || (accepted ? 'Visible to host.' : 'Hidden from host.'), 'success');
        }
    }).fail(function (err) {
        buttons.forEach(b => { b.disabled = false; });
        const msg = (typeof err_msg === 'function') ? err_msg(err) : 'Failed to update visibility.';
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(msg, 'error');
        } else if (typeof showToast === 'function') {
            showToast(msg, 'error');
        } else {
            alert(msg);
        }
    });
}

// ── FILTER (server-side via sub-content) ──
function buildSessionMemberUrl() {
    let url = "{{ route('admin.sub-content', ['name' => 'session_member_list']) }}" + "?event_id=" + sessionId;
    const search = ($('#memberSearch').val() || '').trim();
    const type = $('#memberTypeFilter').val() || '';
    const payment = $('#memberPaymentFilter').val() || '';
    if (search) url += "&search=" + encodeURIComponent(search);
    if (type) url += "&type=" + encodeURIComponent(type);
    if (payment) url += "&payment=" + encodeURIComponent(payment);
    return url;
}

function loadSessionMembers() {
    fetch_sub_content('#membersTableContainer', buildSessionMemberUrl());
}

$(document).on('click', '.delete_session_member', function () {
    const btn = this;
    const reservationId = $(btn).attr('data-id');

    if (!reservationId) {
        return;
    }

    const form_data = {
        _token: "{{ csrf_token() }}",
        id: reservationId,
        event_id: sessionId,
    };

    swal({
        title: "Are you sure?",
        text: "You will not be able to recover this data!",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        cancelButtonClass: "btn-info",
        confirmButtonText: "Yes, delete!",
        cancelButtonText: "No, cancel!",
    }, function (isConfirm) {
        if (!isConfirm) {
            return;
        }

        btn.disabled = true;

        $.post("{{ route('admin.ajax-post', ['name' => 'delete_session_member']) }}", form_data)
            .done(function (res) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg || 'Member removed successfully.');
                } else {
                    showToast(res.msg || 'Member removed successfully.', 'success');
                }
                loadSessionMembers();
            })
            .fail(function (err) {
                btn.disabled = false;
                const msg = (typeof err_msg === 'function')
                    ? err_msg(err)
                    : 'Failed to remove the member.';
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(msg, 'error');
                } else {
                    showToast(msg, 'error');
                }
            });
    });
});

function filterMembers(q) {
    loadSessionMembers();
}
function filterByType(type) {
    loadSessionMembers();
}
function filterByPayment(val) {
    loadSessionMembers();
}

// ── BULK SAVE ──
const BULK_SAVE_BTN_HTML = '<i class="fi fi-rr-check-circle"></i> Save All Changes';

function resetBulkSaveButton(btn) {
    if (!btn) return;
    btn.disabled = false;
    btn.innerHTML = BULK_SAVE_BTN_HTML;
}

function saveAllAttendance(btnEl) {
    const items = [];
    let missingRefundReason = false;
    let freeRefundBlocked = false;
    document.querySelectorAll('#membersBody tr[data-id]').forEach(tr => {
        const toggle = tr.querySelector('.att-sel');
        if (!toggle) return;
        const hostFeeInput = tr.querySelector('.host-fee-input');
        const attendanceStatus = toggle.dataset.val || 'pending';
        const refundReason = refundReasonForSave(tr, attendanceStatus);
        if (attendanceStatus === 'refund' && tr.dataset.payment === 'free') {
            freeRefundBlocked = true;
            return;
        }
        if (attendanceStatus === 'refund' && !refundReason) {
            missingRefundReason = true;
        }
        const item = {
            id: tr.dataset.id,
            attendance_status: attendanceStatus,
            refund_reason: refundReason,
        };
        if (hostFeeInput) {
            item.host_fee = hostFeeInput.value.trim() === '' ? null : hostFeeInput.value.trim();
        }
        items.push(item);
    });

    if (freeRefundBlocked) {
        showToast('This registration is free, so it cannot be refunded.', 'error');
        return;
    }

    if (missingRefundReason) {
        showToast('Enter a refund reason before saving.', 'error');
        return;
    }

    if (!items.length) {
        showToast('No members to save.', 'error');
        return;
    }

    const bulkBtn = btnEl || document.getElementById('saveAllAttendanceBtn');
    if (bulkBtn) {
        bulkBtn.disabled = true;
        bulkBtn.innerHTML = '<i class="fi fi-rr-rotate-right"></i> Saving…';
    }

    $.post("{{ route('admin.ajax-post', ['name' => 'save_session_attendance_bulk']) }}", {
        _token: "{{ csrf_token() }}",
        event_id: sessionId,
        items: items,
    }).done(function (res) {
        resetBulkSaveButton(bulkBtn);
        document.querySelectorAll('.save-row-btn').forEach(b => {
            b.textContent = 'Saved ✓';
            b.classList.add('saved');
            setTimeout(() => { b.textContent = 'Save'; b.classList.remove('saved'); }, 2500);
        });
        showToast(res.msg || ('Attendance saved for ' + items.length + ' members.'), 'success');
        items.forEach(function (item) {
            const tr = document.querySelector('#membersBody tr[data-id="' + item.id + '"]');
            if (!tr) return;
            if (item.attendance_status === 'pending') tr.dataset.wasWithdrawn = '0';
            if (item.attendance_status === 'withdrawn') tr.dataset.wasWithdrawn = '1';
            applyWithdrawnLook(tr, item.attendance_status);
        });
        updateAttendedCount();
        updateBannerStats(
            typeof res.paid_count === 'number' ? res.paid_count : undefined,
            typeof res.waived_count === 'number' ? res.waived_count : undefined,
            typeof res.host_fee_total === 'number' ? res.host_fee_total : undefined
        );
    }).fail(function (err) {
        resetBulkSaveButton(bulkBtn);
        const msg = (typeof err_msg === 'function') ? err_msg(err) : 'Failed to save attendance.';
        showToast(msg, 'error');
    }).always(function () {
        resetBulkSaveButton(bulkBtn);
    });
}

// ── ROW SAVE ──
function saveRow(btn) {
    const tr = btn.closest('tr');
    const toggle = tr ? tr.querySelector('.att-sel') : null;
    const hostFeeInput = tr ? tr.querySelector('.host-fee-input') : null;
    const id = btn.dataset.id || (tr ? tr.dataset.id : null);
    const attendanceStatus = toggle ? (toggle.dataset.val || 'pending') : null;
    const hostFee = hostFeeInput
        ? (hostFeeInput.value.trim() === '' ? null : hostFeeInput.value.trim())
        : null;

    if (!id || !attendanceStatus) {
        showToast('Unable to save this row.', 'error');
        return;
    }

    const refundReason = refundReasonForSave(tr, attendanceStatus);
    if (attendanceStatus === 'refund' && tr && tr.dataset.payment === 'free') {
        showToast('This registration is free, so it cannot be refunded.', 'error');
        return;
    }
    if (attendanceStatus === 'refund' && !refundReason) {
        showToast('Enter a refund reason before saving.', 'error');
        return;
    }

    btn.textContent = '…';
    btn.disabled = true;

    $.post("{{ route('admin.ajax-post', ['name' => 'save_session_attendance']) }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        attendance_status: attendanceStatus,
        host_fee: hostFee,
        refund_reason: refundReason,
    }).done(function (res) {
        btn.textContent = 'Saved ✓';
        btn.classList.add('saved');
        const savedStatus = res.attendance_status || attendanceStatus;
        if (toggle) {
            toggle.dataset.val = savedStatus;
            toggle.setAttribute('data-val', savedStatus);
        }
        if (tr) {
            if (savedStatus === 'pending') tr.dataset.wasWithdrawn = '0';
            if (savedStatus === 'withdrawn') tr.dataset.wasWithdrawn = '1';
            applyWithdrawnLook(tr, savedStatus);
        }
        updateAttendedCount();
        updateBannerStats(
            typeof res.paid_count === 'number' ? res.paid_count : undefined,
            typeof res.waived_count === 'number' ? res.waived_count : undefined,
            typeof res.host_fee_total === 'number' ? res.host_fee_total : undefined
        );
        setTimeout(() => { btn.textContent = 'Save'; btn.classList.remove('saved'); }, 3000);
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(res.msg || 'Attendance saved successfully.');
        } else {
            showToast(res.msg || 'Attendance saved successfully.', 'success');
        }
    }).fail(function (err) {
        const msg = (typeof err_msg === 'function') ? err_msg(err) : 'Failed to save attendance.';
        if (typeof pop_up_msg === 'function') {
            pop_up_msg(msg, 'error');
        } else {
            showToast(msg, 'error');
        }
        btn.textContent = 'Save';
    }).always(function () {
        btn.disabled = false;
    });
}

// ── COUNTS (fixed to use data-val instead of select.value) ──
function updateAttendedCount() {
    let att = 0;
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const toggle = tr.querySelector('.att-sel');
        if (toggle && toggle.dataset.val === 'attended') att++;
    });
    const el = document.getElementById('attendedCount');
    if (el) el.textContent = att + ' attended';
}

function formatMoney(amount) {
    return SESSION_CURRENCY + ' ' + Number(amount || 0).toFixed(2);
}

function updateBannerStats(paidCount, waivedCount, grossTotal) {
    if (typeof paidCount === 'number') {
        earningsPaidCount = paidCount;
    }
    if (typeof waivedCount === 'number') {
        earningsWaivedCount = waivedCount;
    }
    if (typeof grossTotal === 'number') {
        earningsGross = grossTotal;
    }

    const paid = earningsPaidCount;
    const waived = earningsWaivedCount;
    const gross = earningsGross;
    const commission = gross * (SESSION_COMMISSION_PCT / 100);
    const hostShare = gross * (SESSION_HOST_SHARE_PCT / 100);
    const dash = '—';

    const paidEl = document.getElementById('fee-paid-count');
    const grossEl = document.getElementById('fee-gross');
    const commissionEl = document.getElementById('fee-commission');
    const waivedLabelEl = document.getElementById('fee-waived-label');
    const waivedEl = document.getElementById('fee-waived');
    const totalEl = document.getElementById('fee-total');
    const perMemberEl = document.getElementById('fee-per-member');

    if (perMemberEl) perMemberEl.textContent = SESSION_IS_PAID ? formatMoney(SESSION_FEE) : 'Free';

    if (!SESSION_IS_PAID) {
        if (paidEl) paidEl.textContent = dash;
        if (grossEl) grossEl.textContent = dash;
        if (commissionEl) commissionEl.textContent = dash;
        if (waivedLabelEl) waivedLabelEl.textContent = 'Waived fees';
        if (waivedEl) waivedEl.textContent = dash;
        if (totalEl) totalEl.textContent = dash;
        return;
    }

    if (paidEl) paidEl.textContent = paid + ' member' + (paid !== 1 ? 's' : '');
    if (grossEl) grossEl.textContent = formatMoney(gross);
    if (commissionEl) commissionEl.textContent = '− ' + formatMoney(commission);
    if (waivedLabelEl) {
        waivedLabelEl.textContent = waived > 0
            ? ('Waived fees (' + waived + ' member' + (waived !== 1 ? 's' : '') + ')')
            : 'Waived fees';
    }
    if (waivedEl) waivedEl.textContent = dash;
    if (totalEl) totalEl.textContent = hostShare > 0 ? formatMoney(hostShare) : dash;
}

// ── TOAST ──
function showToast(msg, type) {
    let wrap = document.getElementById('toastWrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.id = 'toastWrap';
        wrap.setAttribute('aria-live', 'polite');
        document.body.appendChild(wrap);
    }

    const t = document.createElement('div');
    t.className = 'toast-msg' + (type ? ' ' + type : '');
    const prefix = type === 'success' ? '✓ ' : type === 'gold' ? '💰 ' : type === 'error' ? '✕ ' : 'ℹ ';
    t.textContent = prefix + msg;
    wrap.appendChild(t);

    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transition = 'opacity .3s';
        setTimeout(() => t.remove(), 320);
    }, 3200);
}

// ── PRINT ──
function printSummary() {
    showToast('Print summary generated.', 'success');
    setTimeout(() => window.print(), 400);
}

$(function(){
    loadSessionMembers();

    let searchTimer = null;
    $('#memberSearch').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadSessionMembers, 350);
    });
    $('#memberTypeFilter, #memberPaymentFilter').on('change', loadSessionMembers);

    $(document).on('click', '#membersTableContainer .pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href) fetch_sub_content('#membersTableContainer', href);
    });

    document.addEventListener('mousedown', function (e) {
        const opt = e.target.closest('#membersTableContainer .att-status-opt');
        if (!opt) return;
        e.preventDefault();
        e.stopPropagation();
        const status = opt.getAttribute('data-status');
        if (status === 'refund') {
            openRefundReasonModal(opt);
            return;
        }
        setAttStatus(opt, status);
    }, true);

    $('#refundReasonCancel').on('click', closeRefundReasonModal);
    $('#refundReasonSave').on('click', confirmRefundReason);
    $('#refundReasonModal').on('click', function (e) {
        if (e.target === this) closeRefundReasonModal();
    });

    $(document).off('click.sessionAttClose').on('click.sessionAttClose', function (e) {
        if (!$(e.target).closest('#membersTableContainer .att-drop').length) {
            closeAttMenus(null);
        }
    });
});
</script>
@endpush