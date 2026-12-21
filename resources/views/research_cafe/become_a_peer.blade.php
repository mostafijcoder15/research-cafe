@extends('research_cafe.layouts.master')
@push('title') Become a Peer Consultant @endpush
@push('css')
<style>
.hero .hero-sub .fi {
    font-size: .75rem;
    margin-right: 4px;
    top: 1px;
    position: relative;
}
.hero .stat-card.commission .inner{
    display: flex;
    width: 100%;
    height: 100%;
}
.hero .stat-card.commission .inner .part{
    width: 50%;
    padding: 16px 20px;
}
.hero .stat-card.commission .inner .part:first-child{
    border-right: 1px solid var(--border);
    background: #4285f46b;
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
}
.hero .stat-card.commission .inner .part:last-child{
    background: #d5cbd3;
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
}

/* CSS counters: live "days selected" and "expertise selected" numbers with no JS */
.rc-form {
    counter-reset: days exp;
}
.rc-day-check:checked {
    counter-increment: days;
}
#expertiseGrid .btn-check:checked {
    counter-increment: exp;
}
.rc-count-days::before {
    content: counter(days);
}
.rc-count-exp::before {
    content: counter(exp);
}


/* ===== Progress steps ===== */
.rc-glass {
    background: rgba(255, 255, 255, 0.78);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(91, 91, 214, 0.15);
    border-radius: 12px;
    box-shadow: 0 2px 18px rgba(91, 91, 214, 0.08);
}
.rc-step:not(:last-child) {
    flex: 1;
}
.rc-step:not(:last-child)::after {
    content: "";
    flex: 1;
    border-top: 1px dashed rgba(91, 91, 214, 0.3);
    margin: 0 14px;
}
.rc-step.done:not(:last-child)::after {
    border-top: 2px solid #2e9e61;
}
.rc-step-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #fff;
    color: #7a779a;
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
}
.rc-step.done .rc-step-circle {
    background: var(--success);
    border-color: var(--success);
    color: #fff;
}
.rc-step.active .rc-step-circle {
    background: #50519e;
    color: #fff;
}
.rc-step-label {
    margin-left: 9px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #7a779a;
    white-space: nowrap;
}
.rc-step.done .rc-step-label {
    color: var(--success);
}
.rc-step.active .rc-step-label {
    color: #1e1b3a;
}

/* ===== Form controls (errors shown by the browser's own validation) ===== */
.rc-input {
    border: 1.5px solid #e0dcf2;
    border-radius: 8px;
    font-weight: 400;
    color: #1e1b3a;
}
.rc-input:focus {
    border-color: #5b5bd6;
    box-shadow: 0 0 0 3px #eaeaf9;
}
.rc-input:user-invalid {
    border-color: #c0392b;
    background-color: #fdecea;
}
.rc-textarea {
    font-size: 14px;
    line-height: 1.6;
    min-height: 140px;
}
.rc-input-addon {
    background: #eaeaf9;
    border: 1.5px solid #e0dcf2;
    color: #4e4b6e;
    font-weight: 600;
}

/* ===== Etc ===== */
.rc-hint {
    font-size: 11px;
    font-weight: 400;
    color: #75747e;
}
.rc-sub-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #5a5780;
}
.rc-sec-hint {
    font-size: 13px;
    line-height: 1.55;
}


/* ===== Availability: day pills ===== */
.rc-day-btn {
    font-size: 12px;
    font-weight: 600;
    padding: 5px 14px;
    border-radius: 20px;
    border: 1.5px solid var(--border);
    background: transparent;
    color: var(--text-muted);
    transition: all .15s;
    white-space: nowrap;
    display: flex;
    cursor: pointer;
}
.rc-day-btn:hover {
    border-color: #50519e;
    color: #50519e;
}
.rc-day-check:checked + .rc-day-btn {
    background: #50519e;
    border-color: #50519e;
    color: #fff;
}
.rc-day-check:focus-visible + .rc-day-btn {
    box-shadow: 0 0 0 3px #eaeaf9;
}

/* ===== Availability: per-day schedule (shown/hidden by the day pills, pure CSS) ===== */
.rc-sched-day,
.rc-sum-day,
.rc-sched-empty,
.rc-sum-none {
    display: none;
}
.rc-form:has(#dayMon:checked) [data-day="Mon"] {
    display: flex;
}
.rc-form:has(#dayTue:checked) [data-day="Tue"] {
    display: flex;
}
.rc-form:has(#dayWed:checked) [data-day="Wed"] {
    display: flex;
}
.rc-form:has(#dayThu:checked) [data-day="Thu"] {
    display: flex;
}
.rc-form:has(#dayFri:checked) [data-day="Fri"] {
    display: flex;
}
.rc-form:has(#daySat:checked) [data-day="Sat"] {
    display: flex;
}
.rc-form:has(#daySun:checked) [data-day="Sun"] {
    display: flex;
}
.rc-form:not(:has(.rc-day-check:checked)) .rc-sched-empty,
.rc-form:not(:has(.rc-day-check:checked)) .rc-sum-none {
    display: block;
}

.rc-sched-day {
    gap: 14px;
    background: #f4f2fb;
    border-radius: 8px;
    padding: 12px 14px;
}
.rc-sched-empty {
    font-size: 13px;
    font-weight: 500;
    color: #7a779a;
    background: #f4f2fb;
    border-radius: 8px;
    padding: 14px 16px;
}
.rc-sched-name {
    flex: 0 0 92px;
    padding-top: 9px;
    font-size: 13px;
    font-weight: 800;
    color: #1e1b3a;
}
.rc-sched-name small {
    display: block;
    margin-top: 2px;
    font-size: 10px;
    font-weight: 400;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #75747e;
}
.rc-sched-body {
    flex: 1;
}
.rc-slot .form-control {
    max-width: 140px;
    font-size: 13px;
    font-weight: 400;
}
.rc-slot.has-error .form-control {
    border-color: #c0392b;
    background-color: #fdecea;
}
.rc-slot-to {
    font-size: 12px;
    font-weight: 500;
    color: #75747e;
}
.rc-slot-len {
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #4a4770;
    background: #e5e4f2;
    border-radius: 4px;
    padding: 3px 10px;
    white-space: nowrap;
}
.rc-slot-len:empty {
    display: none;
}
.rc-slot-remove {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 0;
    background: transparent;
    color: #7a779a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}
.rc-slot-remove:hover {
    background: #fdecea;
    color: #c0392b;
}
.rc-btn-add {
    background: #fff;
}
.rc-btn-add .fi {
    font-size: 11px;
    top: 1px;
    position: relative;
}
.rc-btn-add:disabled {
    opacity: 0.45;
}
.rc-btn-link {
    background: none;
    border: 0;
    font-size: 12px;
    font-weight: 400;
    color: #75747e;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.rc-copy-note {
    font-size: 12px;
    font-weight: 400;
    color: #2e9e61;
}

/* ===== Duration buttons (radio) ===== */
.rc-duration {
    min-width: 86px;
    font-size: 13px;
    font-weight: 500;
    color: var(--navy);
    background: var(--primary-soft);
    border: 1.5px solid transparent;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
}
.rc-duration:hover {
    border-color: #50519e;
}
.rc-duration small {
    font-size: 10px;
    font-weight: 400;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #4a4770;
    background: #fff;
    border-radius: 4px;
    padding: 2px 6px;
    margin-top: 4px;
}
.btn-check:checked + .rc-duration {
    background: #50519e;
    color: #fff;
}
.btn-check:checked + .rc-duration small {
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
}
.btn-check:focus-visible + .rc-duration {
    box-shadow: 0 0 0 3px #eaeaf9;
}

/* ===== Scheduling window ===== */
.rc-sw-option {
    padding: 10px 12px 10px 36px;
    border-radius: 8px;
}
.rc-sw-option:hover {
    background: #f4f2fb;
}
.rc-sw-option .form-check-input {
    margin-top: 3px;
    border: 2px solid #e0dcf2;
}
.rc-sw-option .form-check-input:checked {
    background-color: #5b5bd6;
    border-color: #5b5bd6;
}
.rc-sw-option .form-check-input:focus {
    box-shadow: 0 0 0 3px #eaeaf9;
}
.rc-sw-title {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--navy);
}
.rc-sw-desc {
    display: block;
    font-size: 12px;
    font-weight: 400;
    color: #75747e;
}
.rc-sw-dates {
    display: none;
    background: #f4f2fb;
    border-radius: 8px;
    padding: 14px;
}
.rc-sw-wrap:has(#swRange:checked) .rc-sw-dates {
    display: flex;
}
.rc-sw-limit {
    background: #f4f2fb;
    border-radius: 8px;
    padding: 14px 16px;
    height: 100%;
}
.rc-sw-limit-label {
    font-size: 13px;
    font-weight: 500;
    color: var(--navy);
    line-height: 1.4;
}
.rc-sw-check {
    width: 22px;
    height: 22px;
    margin: 0;
    flex-shrink: 0;
    cursor: pointer;
    border: 1.5px solid #e0dcf2;
    border-radius: 4px;
}
.rc-sw-check:checked {
    background-color: #5b5bd6;
    border-color: #5b5bd6;
}
.rc-sw-check:focus {
    box-shadow: 0 0 0 3px #eaeaf9;
    border-color: #5b5bd6;
}
.rc-sw-num {
    width: 84px !important;
    flex: none;
    font-size: 13px;
    font-weight: 400;
    background: #eaeaf9;
    border-color: transparent;
}
.rc-sw-num:disabled {
    background: #fff;
    border-color: #e0dcf2;
    color: #7a779a;
}
.rc-sw-unit {
    font-size: 13px;
    font-weight: 400;
}
.rc-field-label {
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #5a5780;
}
.rc-help {
    font-size: 14px;
    color: #7a779a;
    cursor: help;
    margin-left: 4px;
}
.rc-help:hover {
    color: #5b5bd6;
}

/* ===== Fee ===== */
.rc-fee-note {
    background: linear-gradient(135deg, var(--primary-soft), #f0eeff);
    border-radius: var(--radius-sm);
    padding: 8px 12px;
    font-size: 13px;
}
.rc-chip {
    background: #fff;
    color: #7a779a;
    border: 1px solid #e0dcf2;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
}

/* ===== Expertise cards (checkbox) ===== */
.rc-exp-card {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 100%;
    padding: 12px 14px;
    border: 1.5px solid #e0dcf2;
    border-radius: 8px;
    background: #fff;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s;
}
.rc-exp-card:hover {
    border-color: #7c7ce8;
    background: #f4f2fb;
}
.rc-exp-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #eaeaf9;
    color: #5b5bd6;
    flex-shrink: 0;
}
.rc-exp-name {
    flex: 1;
    font-size: 13px;
    font-weight: 500;
    color: var(--navy);
    line-height: 1.25;
}
.rc-exp-check {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    border: 1.5px solid #e0dcf2;
    background: #fff;
    color: #fff;
    font-size: 11px;
    flex-shrink: 0;
}
.rc-exp-check i {
    opacity: 0;
}
.rc-exp-card.rc-custom .rc-exp-icon {
    background: #fdecea;
    color: #c0392b;
}
.rc-exp-remove {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 0;
    background: transparent;
    color: #7a779a;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}
.rc-exp-remove:hover {
    background: #fdecea;
    color: #c0392b;
}
.btn-check:checked + .rc-exp-card {
    border-color: #50519e;
    background: #eaeaf9;
}
.btn-check:checked + .rc-exp-card .rc-exp-icon {
    background: #fff;
    box-shadow: 0 2px 12px rgba(91, 91, 214, 0.1);
}
.btn-check:checked + .rc-exp-card .rc-exp-check {
    background: #50519e;
    border-color: #50519e;
}
.btn-check:checked + .rc-exp-card .rc-exp-check i {
    opacity: 1;
}
.btn-check:focus-visible + .rc-exp-card {
    box-shadow: 0 0 0 3px #eaeaf9;
}
.rc-custom-wrap {
    margin-top: 18px;
    padding-top: 18px;
    border-top: 1px dashed rgba(91, 91, 214, 0.2);
}
.rc-custom-input {
    border-style: dashed;
}
.rc-custom-input:focus {
    border-style: solid;
}



/* ===== Sidebar ===== */
.rc-side {
    position: sticky;
    top: 20px;
}
.rc-reg-card {
    background: #1e1b3a;
    border-radius: 12px;
    overflow: hidden;
    color: #fff;
}
.rc-reg-head {
    background: #433e6b;
    padding: 20px 22px;
}
.rc-reg-head .rc-sub-label {
    color: rgba(255, 255, 255, 0.55);
}
.rc-reg-title {
    font-size: 16px;
    font-weight: 700;
}
.rc-fee-pill {
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    background: rgb(192 57 43 / 56%);
    color: #ffd9d4;
    border: 1px solid rgba(192, 57, 43, 0.28);
}
.rc-reg-body {
    padding: 18px 22px 22px;
    background: #50519e;
}
.rc-info-row {
    padding: 10px 0;
}
.rc-info-row + .rc-info-row {
    border-top: 1px dashed rgba(255, 255, 255, 0.12);
}
.rc-info-key {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 4px;
}
.rc-info-value {
    font-size: 13px;
    font-weight: 500;
}
.rc-sum-day {
    align-items: center;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    padding: 2px 12px;
    font-size: 12px;
    font-weight: 400;
}
.rc-completion-top {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
}
.rc-completion-top span:last-child {
    color: #fff;
}
.rc-progress {
    height: 5px;
    background: rgba(255, 255, 255, 0.09);
    border-radius: 10px;
}
.rc-progress .progress-bar {
    background: linear-gradient(90deg, #c0392b, #b93d35);
    border-radius: 10px;
}
.rc-btn-cta {
    background: #372580;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    border: 0;
    border-radius: 8px;
    padding: 13px;
    transition:
        background 0.2s,
        box-shadow 0.2s,
        transform 0.2s;
}
.rc-btn-cta:hover {
    background: #503d9d;
    color: #fff;
    transform: translateY(-1px);
}
.rc-disclaimer {
    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.55);
}


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- Welcome Hero -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Peer-to-Peer Scheme</div>
                                <h1>Become a Peer Consultant</h1>
                                <p class="hero-sub">Share your PhD expertise with fellow students. Set your own schedule, define your rates, and help others navigate their academic journey.</p>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-clock"></i>
                                    Flexible hours
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-pound"></i>
                                    You set the fee
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-bullseye"></i>
                                    Your expertise
                                </span>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">£20–£40/hr</div>
                                        <div class="stat-label">Typical Rate</div>
                                    </div>
                                    <div class="stat-card commission p-0">
                                        <div class="inner">
                                            <div class="part">
                                                <div class="stat-value"> 90%</div>
                                                <div class="stat-label">User Commission</div>
                                            </div>
                                            <div class="part">
                                                <div class="stat-value"> 10%</div>
                                                <div class="stat-label">Café Commission</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
            </div>
            <div class="col-12 mb-4">
                <div class="rc-glass d-flex align-items-center px-3 py-3">
                    <div class="rc-step done d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">
                            <i class="fi fi-rr-check"></i>
                        </div>
                        <span class="rc-step-label d-none d-sm-inline">Account</span>
                    </div>
                    <div class="rc-step active d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">2</div>
                        <span class="rc-step-label d-none d-sm-inline">Peer Profile</span>
                    </div>
                    <div class="rc-step d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">3</div>
                        <span class="rc-step-label d-none d-sm-inline">Verification</span>
                    </div>
                    <div class="rc-step d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">4</div>
                        <span class="rc-step-label d-none d-sm-inline">Go Live</span>
                    </div>
                </div>
            </div>
        </div>
        <form class="rc-form" action="#" method="post">
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <!-- About -->
                    <div class="rc-card pb mb-4">
                        <div class="sec-label">About You</div>
                        <p class="rc-sec-hint mb-3">
                            Write a short bio that students will see on your profile. What's your research focus and how can you help?
                        </p>
                        <textarea
                            class="form-control rc-input rc-textarea"
                            id="aboutText"
                            name="about"
                            rows="5"
                            maxlength="500"
                            required
                            placeholder="e.g. I'm a third-year PhD candidate in Computational Social Science, specialising in quantitative methods and data analysis. I've supported 30+ fellow researchers with everything from structuring methodology chapters to running statistical models in R and Python…"
                        ></textarea>
                        <div class="rc-hint text-end mt-2"><span id="charCount">0</span> / 500 characters</div>
                    </div>
                    <!-- Availability -->
                    <div class="rc-card pb mb-4" id="availabilityCard">
                        <div class="sec-label">Availability Days</div>
                        <p class="rc-sec-hint mb-3">Which days are you available for consultations?</p>

                        <div class="d-flex flex-wrap gap-2">
                            <input type="checkbox" class="btn-check rc-day-check" id="dayMon" name="days[]" value="Mon" /><label
                                class="rc-day-btn"
                                for="dayMon"
                                >Mon</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="dayTue" name="days[]" value="Tue" checked /><label
                                class="rc-day-btn"
                                for="dayTue"
                                >Tue</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="dayWed" name="days[]" value="Wed" checked /><label
                                class="rc-day-btn"
                                for="dayWed"
                                >Wed</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="dayThu" name="days[]" value="Thu" /><label
                                class="rc-day-btn"
                                for="dayThu"
                                >Thu</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="dayFri" name="days[]" value="Fri" checked /><label
                                class="rc-day-btn"
                                for="dayFri"
                                >Fri</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="daySat" name="days[]" value="Sat" /><label
                                class="rc-day-btn"
                                for="daySat"
                                >Sat</label
                            >
                            <input type="checkbox" class="btn-check rc-day-check" id="daySun" name="days[]" value="Sun" /><label
                                class="rc-day-btn"
                                for="daySun"
                                >Sun</label
                            >
                        </div>

                        <hr class="rc-divider" />

                        <div class="rc-sub-label mb-2">Time Slots</div>
                        <p class="rc-sec-hint mb-3">Add one or more time slots for each day, e.g. a morning and an evening block.</p>

                        <div class="d-flex flex-column gap-2">
                            <div class="rc-sched-empty">Select at least one day above to add time slots.</div>

                            <div class="rc-sched-day" data-day="Mon"></div>
                            <div class="rc-sched-day" data-day="Tue"></div>
                            <div class="rc-sched-day" data-day="Wed"></div>
                            <div class="rc-sched-day" data-day="Thu"></div>
                            <div class="rc-sched-day" data-day="Fri"></div>
                            <div class="rc-sched-day" data-day="Sat"></div>
                            <div class="rc-sched-day" data-day="Sun"></div>
                        </div>

                        <span class="gen-badge mt-3">
                            <i class="fi fi-rr-calendar"></i>
                            Days selected: <span class="rc-count-days"></span> · <span id="slotInfo"></span>
                        </span>

                        <hr class="rc-divider" />

                        <div class="rc-sub-label mb-2">Minimum Session Duration</div>
                        <p class="rc-sec-hint mb-3">What is the shortest session you're willing to take?</p>
                        <div class="d-flex flex-wrap gap-2">
                            <input type="radio" class="btn-check" name="min_duration" id="dur30" value="30" data-label="30 min" />
                            <label class="rc-duration d-flex flex-column align-items-center" for="dur30"
                                >30 min<small>half hour</small></label
                            >

                            <input type="radio" class="btn-check" name="min_duration" id="dur60" value="60" data-label="1 hr" checked />
                            <label class="rc-duration d-flex flex-column align-items-center" for="dur60"
                                >1 hr<small>recommended</small></label
                            >

                            <input type="radio" class="btn-check" name="min_duration" id="dur90" value="90" data-label="1.5 hr" />
                            <label class="rc-duration d-flex flex-column align-items-center" for="dur90"
                                >1.5 hr<small>90 minutes</small></label
                            >

                            <input type="radio" class="btn-check" name="min_duration" id="dur120" value="120" data-label="2 hr" />
                            <label class="rc-duration d-flex flex-column align-items-center" for="dur120"
                                >2 hr<small>deep dive</small></label
                            >
                        </div>

                        <hr class="rc-divider" />

                        <div class="rc-sub-label mb-2">Scheduling Window</div>
                        <p class="rc-sec-hint mb-3">Limit the time range during which students can book you.</p>

                        <div class="rc-sw-wrap">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="form-check rc-sw-option">
                                        <input class="form-check-input" type="radio" name="sw_mode" id="swNow" value="now" checked />
                                        <label class="form-check-label w-100" for="swNow"
                                            ><span class="rc-sw-title">Available now</span
                                            ><span class="rc-sw-desc">Students can book from today onwards</span></label
                                        >
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check rc-sw-option">
                                        <input class="form-check-input" type="radio" name="sw_mode" id="swRange" value="range" />
                                        <label class="form-check-label w-100" for="swRange"
                                            ><span class="rc-sw-title">Start and end dates</span
                                            ><span class="rc-sw-desc">Limit the date range for all consultations</span></label
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="rc-sw-dates row g-3 mx-0 mt-2">
                                <div class="col-sm-6">
                                    <label class="rc-field-label mb-1" for="swStart">Start date</label>
                                    <input class="form-control rc-input" type="date" id="swStart" name="sw_start" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="rc-field-label mb-1" for="swEnd">End date</label>
                                    <input class="form-control rc-input" type="date" id="swEnd" name="sw_end" />
                                </div>
                                <div class="col-12 rc-msg error" id="swDateMsg"></div>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="rc-sw-limit">
                                    <div class="rc-sw-limit-label mb-2">
                                        Maximum time in advance that a consultation can be booked
                                        <i
                                            class="fi fi-rr-interrogation rc-help"
                                            title="Students can't book further ahead than this. Untick to allow bookings any time in the future."
                                        ></i>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <input
                                            class="form-check-input rc-sw-check"
                                            type="checkbox"
                                            id="swMaxOn"
                                            checked
                                            aria-label="Limit how far ahead students can book"
                                        />
                                        <input
                                            class="form-control rc-input rc-sw-num text-center"
                                            type="number"
                                            id="swMax"
                                            name="max_advance_days"
                                            value="60"
                                            min="1"
                                            max="365"
                                            required
                                            aria-label="Maximum days in advance"
                                        />
                                        <span class="rc-sw-unit">days</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rc-sw-limit">
                                    <div class="rc-sw-limit-label mb-2">
                                        Minimum time before the consultation starts that it can be booked
                                        <i
                                            class="fi fi-rr-interrogation rc-help"
                                            title="Gives you notice to prepare. Students can't book a slot that starts sooner than this."
                                        ></i>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <input
                                            class="form-check-input rc-sw-check"
                                            type="checkbox"
                                            id="swMinOn"
                                            checked
                                            aria-label="Require minimum notice"
                                        />
                                        <input
                                            class="form-control rc-input rc-sw-num text-center"
                                            type="number"
                                            id="swMin"
                                            name="min_notice_hours"
                                            value="4"
                                            min="1"
                                            max="168"
                                            required
                                            aria-label="Minimum hours notice"
                                        />
                                        <span class="rc-sw-unit">hours</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 rc-msg error" id="swLimitMsg"></div>
                        </div>
                    </div>
                    <!-- Fee -->
                    <div class="rc-card pb mb-4" id="feeCard">
                        <div class="sec-label">Consultation Fee</div>
                        <p class="rc-sec-hint mb-3">Set your hourly rate. You can update this anytime.</p>
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <div class="input-group flex-grow-1">
                                    <span class="input-group-text rc-fee-prefix">£</span>
                                    <input
                                        class="form-control rc-input rc-fee-input"
                                        id="feeInput"
                                        type="number"
                                        name="fee"
                                        value="25"
                                        min="5"
                                        max="200"
                                        placeholder="0"
                                        required
                                    />
                                </div>
                            </div>
                            <div class="col-md-5">
                                <select name="" class="form-control" id="">
                                    <option value="">GBP</option>
                                    <option value="">US Dollar</option>
                                    <option value="">AUS Dollar</option>
                                    <option value="">Euro</option>
                                    <option value="">BD Taka</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <span class="rc-chip rc-chip-neutral">per hour</span>
                            </div>
                        </div>
                        <p class="rc-fee-note d-flex align-items-start gap-2 mt-3 mb-0">
                            <i class="fi fi-rr-bulb"></i>
                            <span>PhD students in your field typically charge £20–£40/hr. Platform takes no commission.</span>
                        </p>
                    </div>
                    <!-- Expertise -->
                    <div class="rc-card pb mb-4" id="expertiseCard">
                        <div class="sec-label">Areas of Expertise</div>
                        <p class="rc-sec-hint mb-3">Select all topics you can confidently advise on (pick at least 1).</p>

                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2" id="expertiseGrid">
                            <div class="col">
                                <input
                                    type="checkbox"
                                    class="btn-check"
                                    name="expertise[]"
                                    value="Data Analysis"
                                    id="ex1"
                                    checked
                                /><label class="rc-exp-card" for="ex1"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-chart-histogram"></i></span
                                    ><span class="rc-exp-name">Data Analysis</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Academic Writing" id="ex2" /><label
                                    class="rc-exp-card"
                                    for="ex2"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-document"></i></span
                                    ><span class="rc-exp-name">Academic Writing</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input
                                    type="checkbox"
                                    class="btn-check"
                                    name="expertise[]"
                                    value="Research Design"
                                    id="ex3"
                                    checked
                                /><label class="rc-exp-card" for="ex3"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-cardinal-compass"></i></span
                                    ><span class="rc-exp-name">Research Design</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Statistics" id="ex4" /><label
                                    class="rc-exp-card"
                                    for="ex4"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-chart-line-up"></i></span
                                    ><span class="rc-exp-name">Statistics</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Lab Methods" id="ex5" /><label
                                    class="rc-exp-card"
                                    for="ex5"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-flask"></i></span
                                    ><span class="rc-exp-name">Lab Methods</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Presentations" id="ex6" /><label
                                    class="rc-exp-card"
                                    for="ex6"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-presentation"></i></span
                                    ><span class="rc-exp-name">Presentations</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Literature Review" id="ex7" /><label
                                    class="rc-exp-card"
                                    for="ex7"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-book"></i></span
                                    ><span class="rc-exp-name">Literature Review</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Coding &amp; ML" id="ex8" /><label
                                    class="rc-exp-card"
                                    for="ex8"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-code-simple"></i></span
                                    ><span class="rc-exp-name">Coding &amp; ML</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Thesis Structure" id="ex9" /><label
                                    class="rc-exp-card"
                                    for="ex9"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-bank"></i></span
                                    ><span class="rc-exp-name">Thesis Structure</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="AI &amp; Ethics" id="ex10" /><label
                                    class="rc-exp-card"
                                    for="ex10"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-robot"></i></span
                                    ><span class="rc-exp-name">AI &amp; Ethics</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Viva Prep" id="ex11" /><label
                                    class="rc-exp-card"
                                    for="ex11"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-comment"></i></span
                                    ><span class="rc-exp-name">Viva Prep</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                            <div class="col">
                                <input type="checkbox" class="btn-check" name="expertise[]" value="Grant Writing" id="ex12" /><label
                                    class="rc-exp-card"
                                    for="ex12"
                                    ><span class="rc-exp-icon d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-medal"></i></span
                                    ><span class="rc-exp-name">Grant Writing</span
                                    ><span class="rc-exp-check d-flex align-items-center justify-content-center"
                                        ><i class="fi fi-rr-check"></i></span
                                ></label>
                            </div>
                        </div>

                        <div class="rc-custom-wrap">
                            <div class="rc-sub-label mb-2">Don't see your area? Add your own</div>
                            <div class="input-group">
                                <span class="input-group-text rc-input-addon"><i class="fi fi-rr-tags"></i></span>
                                <input
                                    class="form-control rc-input rc-custom-input"
                                    id="customInput"
                                    type="text"
                                    maxlength="40"
                                    placeholder="e.g. Qualitative Interviewing, GIS Mapping, NVivo"
                                />
                                <button type="button" class="btn btn-rc-light" id="customAdd">
                                    <i class="fi fi-rr-plus me-1"></i>Add
                                </button>
                            </div>
                            <div class="rc-hint d-flex justify-content-between mt-2" id="customHint">
                                <span id="customMsg">Press Enter to add. You can add up to 5.</span><span id="customCount">0 / 40</span>
                            </div>
                        </div>
                    </div>
                </div>
                <aside class="col-lg-4">
                    <div class="rc-side">
                        <div class="rc-reg-card">
                            <div class="rc-reg-head">
                                <div class="rc-sub-label mb-1">Your Peer Profile</div>
                                <div class="rc-reg-title mb-3">Registration summary</div>
                                <span class="rc-fee-pill d-inline-block" id="sumFee">£25 / hr</span>
                            </div>
                            <div class="rc-reg-body">
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Days</div>
                                    <div class="rc-info-value d-flex flex-wrap gap-1">
                                        <span class="rc-sum-none">None selected</span>
                                        <span class="rc-sum-day" data-day="Mon">Mon</span>
                                        <span class="rc-sum-day" data-day="Tue">Tue</span>
                                        <span class="rc-sum-day" data-day="Wed">Wed</span>
                                        <span class="rc-sum-day" data-day="Thu">Thu</span>
                                        <span class="rc-sum-day" data-day="Fri">Fri</span>
                                        <span class="rc-sum-day" data-day="Sat">Sat</span>
                                        <span class="rc-sum-day" data-day="Sun">Sun</span>
                                    </div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Weekly availability</div>
                                    <div class="rc-info-value" id="sumWindow">—</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Booking window</div>
                                    <div class="rc-info-value" id="sumBooking">—</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Minimum session</div>
                                    <div class="rc-info-value" id="sumDuration">1 hr</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Expertise areas</div>
                                    <div class="rc-info-value"><span class="rc-count-exp"></span> selected</div>
                                </div>

                                <div class="my-3">
                                    <div class="rc-completion-top d-flex justify-content-between mb-2">
                                        <span>Profile complete</span><span id="pctLabel">0%</span>
                                    </div>
                                    <div class="progress rc-progress">
                                        <div class="progress-bar" id="pctBar" role="progressbar" style="width: 0"></div>
                                    </div>
                                </div>

                                <button type="submit" class="rc-btn-cta btn w-100 d-flex align-items-center justify-content-center gap-2">
                                    Complete Registration <i class="fi fi-rr-arrow-right"></i>
                                </button>
                                <p class="rc-disclaimer text-center mt-3 mb-0">
                                    Your profile will be reviewed within 24 hours before going live. You'll receive an email confirmation
                                    once approved.
                                </p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Templates: HTML stays in the markup, JS only clones it -->
            <template id="daySlotsTpl">
                <div class="rc-sched-name"><span class="bold-line-sm"></span><small class="rc-slot-count"></small></div>
                <div class="rc-sched-body">
                    <div class="rc-slots d-flex flex-column gap-2"></div>
                    <div class="d-flex align-items-center flex-wrap gap-3 mt-2">
                        <button type="button" class="rc-btn-add btn-rc-light-sm d-inline-flex align-items-center gap-1 ms-0" data-act="add">
                            <i class="fi fi-rr-plus"></i>Add slot
                        </button>
                        <button type="button" class="rc-btn-link hov_clr" data-act="copy">Copy to all selected days</button>
                        <span class="rc-copy-note"></span>
                    </div>
                </div>
            </template>

            <template id="slotTpl">
                <div class="rc-slot">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <input
                            type="time"
                            class="form-control form-control-sm rc-input rc-start"
                            min="06:00"
                            max="22:30"
                            step="1800"
                            required
                            aria-label="Start time"
                        />
                        <span class="rc-slot-to">to</span>
                        <input
                            type="time"
                            class="form-control form-control-sm rc-input rc-end"
                            min="06:30"
                            max="23:00"
                            step="1800"
                            required
                            aria-label="End time"
                        />
                        <span class="rc-slot-len"></span>
                        <button
                            type="button"
                            class="rc-slot-remove ms-auto"
                            data-act="remove"
                            title="Remove slot"
                            aria-label="Remove slot"
                        >
                            <i class="fi fi-rr-cross-small"></i>
                        </button>
                    </div>
                    <div class="rc-msg"></div>
                </div>
            </template>

            <template id="customTpl">
                <div class="col">
                    <input type="checkbox" class="btn-check" name="expertise[]" checked />
                    <label class="rc-exp-card rc-custom">
                        <span class="rc-exp-icon d-flex align-items-center justify-content-center"
                            ><i class="fi fi-rr-sparkles"></i
                        ></span>
                        <span class="rc-exp-name"></span>
                        <button type="button" class="rc-exp-remove" data-act="remove-exp" title="Remove" aria-label="Remove">
                            <i class="fi fi-rr-cross-small"></i>
                        </button>
                        <span class="rc-exp-check d-flex align-items-center justify-content-center"
                            ><i class="fi fi-rr-check"></i
                        ></span>
                    </label>
                </div>
            </template>

        </form>
    </div>
</div>
@endsection

@push('js')
<script>
/* ===== SHARED: helpers + sidebar completion bar (every part below sets its own flag in `checks`) ===== */
const $ = (s) => document.querySelector(s),
    $$ = (s) => [...document.querySelectorAll(s)];
const checks = { duration: true };
const progress = () => {
    const pct = Math.round((Object.values(checks).filter(Boolean).length / 7) * 100);
    $("#pctLabel").textContent = pct + "%";
    $("#pctBar").style.width = pct + "%";
};

/* ===== 1. ABOUT: bio character counter ===== */
(() => {
    const about = $("#aboutText");
    const run = () => {
        $("#charCount").textContent = about.value.length;
        checks.about = !!about.value.trim();
        progress();
    };
    about.oninput = run;
    run();
})();

/* ===== 2. AVAILABILITY: time slots, minimum session, scheduling window ===== */
(() => {
    const card = $("#availabilityCard");
    const [swStart, swEnd, maxN, minN, maxOn, minOn] = ["swStart", "swEnd", "swMax", "swMin", "swMaxOn", "swMinOn"].map(
        (id) => document.getElementById(id)
    );
    const toMin = (v) => (v ? v.slice(0, 2) * 60 + +v.slice(3) : NaN);
    const hhmm = (m) => String((m / 60) | 0).padStart(2, "0") + ":" + String(m % 60).padStart(2, "0");
    const len = (m) => ((m >= 60 ? ((m / 60) | 0) + "h " : "") + (m % 60 ? (m % 60) + "m" : "")).trim() || "0m";
    const pl = (n, w) => n + " " + w + (n == 1 ? "" : "s");
    const nd = (x) =>
        new Date(x + "T00:00").toLocaleDateString("en-GB", { day: "numeric", month: "short", year: "numeric" });

    // add one slot row (cloned from #slotTpl)
    const addRow = (day, s, e) => {
        const row = $("#slotTpl").content.firstElementChild.cloneNode(true),
            [a, b] = row.querySelectorAll("input"),
            d = day.dataset.day;
        Object.assign(a, { name: `slots[${d}][start][]`, value: s });
        Object.assign(b, { name: `slots[${d}][end][]`, value: e });
        day.querySelector(".rc-slots").append(row);
    };

    // validate slots: end after start, no overlap, minimum session
    const checkSlots = () => {
        const min = +$("[name=min_duration]:checked").value;
        let n = 0,
            mins = 0,
            bad = 0;
        $$(".rc-sched-day").forEach((day) => {
            const on = $("#day" + day.dataset.day).checked,
                rows = [...day.querySelectorAll(".rc-slot")];
            const t = rows.map((r) => [
                toMin(r.querySelector(".rc-start").value),
                toMin(r.querySelector(".rc-end").value),
            ]);
            rows.forEach((r, i) => {
                const [s, e] = t[i],
                    msg = r.querySelector(".rc-msg");
                const err = !(e > s)
                    ? "End time must be after the start time."
                    : t.some(([s2, e2], j) => j != i && e2 > s2 && s < e2 && s2 < e)
                      ? "This slot overlaps another slot on " + day.dataset.day + "."
                      : "";
                const warn =
                    !err && e - s < min
                        ? "Shorter than your " + len(min) + " minimum session, so it can't be booked."
                        : "";
                r.querySelectorAll("input").forEach((x) => (x.disabled = !on));
                r.querySelector(".rc-end").setCustomValidity(err);
                r.classList.toggle("has-error", !!err);
                msg.className = "rc-msg " + (err ? "error" : "warn");
                msg.textContent = err || warn;
                r.querySelector(".rc-slot-len").textContent = e > s ? len(e - s) : "";
                if (on) err ? bad++ : (n++, (mins += e - s));
            });
            day.querySelector(".rc-slot-count").textContent = pl(rows.length, "slot");
            day.querySelector("[data-act=add]").disabled =
                rows.length >= 6 || Math.max(0, ...t.map((x) => x[1] || 0)) >= 1350;
        });
        return { n, mins, bad };
    };

    // scheduling window: dates, max days ahead, min hours notice (browser validation messages)
    const checkWindow = () => {
        const range = $("#swRange").checked,
            today = new Date().toLocaleDateString("en-CA");
        [swStart, swEnd].forEach((i) => {
            i.disabled = !range;
            i.required = range;
        });
        if (range && !swStart.value) {
            swStart.value = today;
            swEnd.value = new Date(Date.now() + 90 * 864e5).toLocaleDateString("en-CA");
        }
        swStart.min = today;
        swEnd.min = swStart.value || today;
        maxN.disabled = !maxOn.checked;
        minN.disabled = !minOn.checked;
        minN.setCustomValidity(
            !maxN.disabled && !minN.disabled && maxN.value && +minN.value >= maxN.value * 24
                ? "Minimum notice must be shorter than the maximum booking window."
                : ""
        );
        const bad = (l) => l.find((i) => !i.disabled && !i.validity.valid),
            d = range && bad([swStart, swEnd]),
            l = bad([maxN, minN]);
        $("#swDateMsg").textContent = d ? d.validationMessage : "";
        $("#swLimitMsg").textContent = l ? l.validationMessage : "";
        // const parts = [
        //     range && !d ? nd(swStart.value) + " – " + nd(swEnd.value) : "From now",
        //     !maxN.disabled && "up to " + pl(+maxN.value, "day") + " ahead",
        //     !minN.disabled && pl(+minN.value, "hr") + " notice",
        // ];
        const parts = [
            range && !d ? nd(swStart.value) + " – " + nd(swEnd.value) : "From now",
            !maxN.disabled && "up to " + pl(+maxN.value, "day") + " ahead",
            !minN.disabled && pl(+minN.value, "hr") + " notice",
        ];
        const filteredParts = parts.filter(Boolean);
        // return { ok: !d && !l, text: d || l ? "Needs fixing" : parts.filter(Boolean).join(" · ") };
        return {
            ok: !d && !l,
            text: d || l
                ? "Needs fixing"
                : filteredParts[0] +
                "<br>" +
                filteredParts.slice(1).join(" · ")
        };
    };

    // refresh this card + sidebar summary
    const run = () => {
        const { n, mins, bad } = checkSlots(),
            w = checkWindow();
        $("#slotInfo").textContent = "Slots: " + n + " · " + len(mins) + " per week";
        $("#sumWindow").textContent = n
            ? len(mins) + " across " + pl(n, "slot") + (bad ? " · " + bad + " to fix" : "")
            : bad
              ? bad + " to fix"
              : "No slots yet";
        //$("#sumBooking").textContent = w.text;
        document.querySelector("#sumBooking").innerHTML = checkWindow().text;
        $("#sumDuration").textContent = $("[name=min_duration]:checked").dataset.label;
        Object.assign(checks, { days: !!$(".rc-day-check:checked"), slots: n > 0 && !bad, window: w.ok });
        progress();
    };

    // buttons: add slot, remove slot, copy to all selected days
    card.onclick = (e) => {
        const btn = e.target.closest("[data-act]");
        if (!btn) return;
        const day = btn.closest(".rc-sched-day"),
            act = btn.dataset.act;
        const rows = () =>
            [...day.querySelectorAll(".rc-slot")].map((r) => [
                r.querySelector(".rc-start").value,
                r.querySelector(".rc-end").value,
            ]);
        if (act == "add") {
            const s = Math.min(Math.max(...rows().map((r) => toMin(r[1]) || 0)) + 60, 1350);
            addRow(day, hhmm(s), hhmm(Math.min(s + 120, 1380)));
        }
        if (act == "remove") {
            btn.closest(".rc-slot").remove();
            if (!day.querySelector(".rc-slot")) {
                $("#day" + day.dataset.day).checked = false;
                addRow(day, "10:00", "16:00");
            }
        }
        if (act == "copy") {
            const src = rows(),
                note = day.querySelector(".rc-copy-note");
            $$(".rc-day-check:checked").forEach((c) => {
                const d = $(".rc-sched-day[data-day=" + c.value + "]");
                if (d != day) {
                    d.querySelector(".rc-slots").replaceChildren();
                    src.forEach((p) => addRow(d, ...p));
                }
            });
            note.textContent = "Copied to all selected days";
            setTimeout(() => (note.textContent = ""), 2000);
        }
        run();
    };
    card.oninput = run;

    // init: build each day block from #daySlotsTpl with one default slot
    $$(".rc-sched-day").forEach((d) => {
        d.append($("#daySlotsTpl").content.cloneNode(true));
        d.querySelector(".bold-line-sm").textContent = d.dataset.day;
        addRow(d, "10:00", "16:00");
    });
    run();
})();

/* ===== 3. FEE: sidebar fee pill + minimum £5 ===== */
(() => {
    const fee = $("#feeInput");
    const run = () => {
        $("#sumFee").textContent = (fee.value ? "£" + fee.value : "£—") + " / hr";
        checks.fee = fee.value >= 5;
        progress();
    };
    fee.oninput = run;
    run();
})();

/* ===== 4. EXPERTISE: custom areas (add, remove, max 5, duplicates) ===== */
(() => {
    const card = $("#expertiseCard"),
        input = $("#customInput"),
        add = $("#customAdd");
    const hint = (t, err) => {
        $("#customMsg").textContent = t;
        $("#customHint").classList.toggle("error", !!err);
    };
    const run = () => {
        $("#customCount").textContent = input.value.length + " / 40";
        checks.expertise = !!$("#expertiseGrid .btn-check:checked");
        progress();
    };

    const addCustom = () => {
        const name = input.value.trim().replace(/\s+/g, " ");
        if (!name) return;
        if ($$(".rc-custom").length >= 5) return hint("You can add up to 5 custom areas.", true);
        const dup = $$("#expertiseGrid .rc-exp-name").find((n) => n.textContent.toLowerCase() == name.toLowerCase());
        let msg;
        if (dup) {
            dup.closest(".col").querySelector("input").checked = true;
            msg = '"' + dup.textContent + '" is already in the list, so it has been selected.';
        } else {
            const col = $("#customTpl").content.firstElementChild.cloneNode(true),
                box = col.querySelector("input"),
                id = "ex" + Date.now();
            Object.assign(box, { id, value: name });
            col.querySelector("label").htmlFor = id;
            col.querySelector(".rc-exp-name").textContent = name;
            $("#expertiseGrid").append(col);
            const left = 5 - $$(".rc-custom").length;
            add.disabled = !left;
            msg = left ? "Added. You can add " + left + " more." : "You've added the maximum of 5 custom areas.";
        }
        hint(msg);
        input.value = "";
        run();
    };

    card.oninput = run;
    card.onclick = (e) => {
        // remove a custom card
        const b = e.target.closest("[data-act=remove-exp]");
        if (!b) return;
        e.preventDefault();
        b.closest(".col").remove();
        add.disabled = false;
        hint("Press Enter to add. You can add up to 5.");
        run();
    };
    add.onclick = addCustom;
    input.onkeydown = (e) => {
        if (e.key == "Enter") {
            e.preventDefault();
            addCustom();
        }
    };
    run();
})();

</script>
@endpush