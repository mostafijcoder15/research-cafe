@extends('research_cafe.layouts.master')
@push('title') Research Café Wallet @endpush
@push('css')
<style>
    .sec-label {
        font-size: 18px;
        font-weight: 500;
        text-transform: none;
        font-family: "Host Grotesk", sans-serif;
        letter-spacing: .35px;
    }
    .sec-label:before {
        display: none;
    }
    .gen-bdg-bold.green{
        background: rgba(42, 158, 138, 0.10);
        border-color: rgba(42, 158, 138, 0.25);
        color: #1e7a6a;
    }
    .inner-heading{
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-muted);
    }

    .rcw-bal {
        border-radius: var(--radius);
        padding: 16px 18px;
        color: #fff;
        display: flex;
        flex-direction: column;
        gap: 4px;
        height: 100%;
        background-color: #50519e;
        background-image: radial-gradient(rgba(255, 255, 255, 0.09) 1px, transparent 1.2px);
        background-size: 14px 14px;
    }
    .rcw-bal .inner-heading {
        color: #c2c1cd !important;
    }
    .rcw-bal-amt {
        font-size: 30px;
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.01em;
    }
    .rcw-bal-sub {
        font-size: 13px;
        color: #cfcce9;
    }
    .rcw-stat {
        background: #fff;
        border-radius: var(--radius);
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        height: 100%;
        justify-content: center;
    }
    .rcw-stat b {
        font-size: 18px;
        font-weight: 700;
    }
    .rcw-stat .line {
        font-size: 12px;
        font-weight: 400;
        color: #7a779a;
        margin-top: 2px;
    }

    /* ===== notice ===== */
    .rc-notice {
        background: #fdf1dc;
        border: 1px solid #f0dcb5;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 400;
    }
    .rc-notice .fi {
        top: 2px;
        position: relative;
    }
    .rc-notice span b {
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
    }

    /* ===== history toolbar ===== */
    .controls-row {
        display: flex;
        align-items: center;
        /* justify-content: space-between; */
        gap: 1rem;
        margin-bottom: 1.4rem;
        flex-wrap: wrap;
        margin: 16px 20px;
    }
    .controls-row .tabs {
        display: flex;
        gap: .2rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 4px;
    }
    .controls-row .tabs .tab {
        padding: .48rem 1.05rem;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 500;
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
    .controls-row .tabs .tab.is-on {
        background: #50519e;
        color: #fff;
        box-shadow: 0 2px 8px rgba(91, 91, 214, 0.3);
    }
    .controls-row .tabs .tab .count {
        font-size: 11px;
        font-weight: 700;
        background: rgba(255, 255, 255, .25);
        border-radius: 20px;
        padding: 1px 6px;
    }
    .controls-row .tabs .tab:not(.is-on) .count {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .controls-row .filter-row {
        display: flex;
        gap: .6rem;
        align-items: center;
        margin-top: -8px;
    }
    .data-card .card-header-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e1b3a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ===== month group ===== */
    .rc-month {
        padding: 14px 18px;
        background: #f5f5f6;
        border-bottom: 2px solid var(--border);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--navy);
    }
    .rc-month b {
        font-weight: 700;
    }
    .rc-month span {
        color: #625f78;
    }
    .rc-month .rc-in {
        color: #03b459;
    }
    .rc-month .rc-out {
        color: #212529;
    }

    /* ===== transaction row ===== */
    .rc-tx {
        padding: 10px 16px;
        border: 0;
        border-bottom: 1px solid #efedf5;
        background: #fff;
        color: #212529;
        font-size: 14px;
    }
    .rc-tx:hover {
        background: #faf9fd;
    }
    .rc-tx.is-sel {
        background: var(--surface-alt);
        box-shadow: inset 3px 0 0 #50519e;
    }
    .rc-ico {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        flex: none;
    }
    .rc-ico-lg {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        flex: none;
    }
    .rc-k-Payment {
        background: rgba(212, 71, 42, 0.09);
        color: #d4472a;
    }
    .rc-k-Credit {
        background: rgba(42, 158, 138, 0.10);
        color: #1e7a6a;
    }
    .rc-k-Refund {
        background: rgba(91, 91, 214, 0.10);
        color: #5b5bd6;
    }
    .rc-k-Hold {
        background: rgba(217, 119, 6, .1);
        color: #d97706;
    }
    .rc-main {
        min-width: 0;
    }
    .rc-main small {
        font-size: 12px;
        color: #8886aa;
    }
    .rc-date {
        width: 110px;
        font-size: 12px;
    }
    .rc-date small {
        display: block;
        font-size: 12px;
        color: #8886aa;
    }
    .rc-st-col {
        width: 96px;
    }
    .rc-amt-col {
        width: 104px;
    }
    .rc-amt-col small {
        display: block;
        font-size: 12px;
        color: #8886aa;
    }
    .rc-pos {
        color: #03b459;
    }
    .rc-empty {
        padding: 28px 16px;
        color: #625f78;
        font-size: 14px;
    }
    .rc-foot {
        padding: 14px 18px;
        font-size: 12px;
        color: var(--text-muted);
        background: #f8f7fc;
        font-weight: 400;
    }

    /* ===== detail ===== */
    .rc-lbl {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 8px;
    }
    .rc-d-amt {
        font-size: 22px;
        font-weight: 700;
        line-height: 1.1;
    }
    .rc-d-title {
        font-size: 16px !important;
        font-weight: 700;
        color: #161c2d;
        line-height: 1.3;
        margin: 0;
    }
    .rc-dl {
        margin: 0;
        border-top: 1px solid var(--border);
    }
    .rc-dl div {
        padding: 8px 0;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
    }
    .rc-dl dt {
        color: var(--text-muted);
        font-weight: 400;
    }
    .rc-dl dd {
        margin: 0;
        font-weight: 600;
        text-align: right;
    }
    .rc-note {
        font-size: 12px;
        line-height: 1.45;
        margin: 0;
    }
    .rc-help {
        padding: 14px 16px;
        font-size: 13px;
        color: #4e4b6e;
    }
    .rc-help ul {
        padding-left: 18px;
        margin: 0;
    }
    .rc-help ul li {
        margin-bottom: 12px;
    }

    /* ===== responsive ===== */
    @media (max-width: 991px) {
        .rc-side {
            position: static;
        }
    }
    @media (max-width: 767px) {
        .rc-search {
            flex: 1 1 100%;
        }
        .rc-search input {
            width: 100%;
        }
        .rc-stat {
            padding: 10px 12px;
        }
        .rc-stat b {
            font-size: 18px;
        }
        .rc-stat small {
            display: none;
        }
    }

    .top-card{
        display: none;
    }
    .topup-content .card-header-title{
        font-size: 13px;
        font-weight: 700;
        color: #1e1b3a;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }
    /* Amount options */
    .amount-options {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 8px;
    }
    .amount-options button {
        height: 44px;
        border: 1px solid #dedee6;
        border-radius: 10px;
        background: #fff;
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .amount-options button.active {
        background: #e5e4f2;
        border-color: #50519e;
        color: #50519e;
    }
    /* Other amount */
    .other-amount {
        height: 43px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 12px;
        border: 1px solid #dedee6;
        border-radius: 10px;
        color: #85858e;
    }
    .other-amount input {
        width: 100%;
        border: 0;
        outline: none;
        font-size: 13px;
        background: transparent;
    }
    .amount-info {
        display: block;
        margin-top: 8px;
        font-size: 11px;
        color: #888b98;
    }
    /* Card details */
    .card-details {
        margin-top: 18px;
    }
    /* Balance summary */
    .balance-summary {
        margin-top: 22px;
        border-radius: 10px;
        border: 1px solid var(--border);
    }
    .summary-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 400;
        padding: 9px 14px;
    }
    .new-balance {
        border-top: 1px solid #dedbed;
        background: var(--surface-alt);
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
    }
    .new-balance strong {
        color: #03b459;
    }


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="sec-label">
            <div class="row">
                <div class="col-md-7">
                    My Wallet
                </div>
                <div class="col-md-5 text-end pe-0">
                    <span class="gen-bdg-bold">RCW-7A2F-9841</span>
                    <span class="gen-bdg-bold green ms-2">Active</span>
                    <a href="javascript:void()" type="button" class="btn gen_btn ms-2 toggle-top">Top up</a>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-3">
                <div class="rcw-bal">
                    <span class="inner-heading">Available balance</span>
                    <span class="rcw-bal-amt">£38.50</span>
                    <span class="rcw-bal-sub">£10.00 on hold for 1 upcoming seat</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Spent in December</span>
                    <b>£30.00</b>
                    <span class="line">Including seats on hold</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Refunds received</span>
                    <b>£7.50</b>
                    <span class="line">Returned to wallet</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Bookings paid</span>
                    <b>7</b>
                    <span class="line">Since 12 Oct 2026</span>
                </div>
            </div>
        </div>

        <div class="rc-notice d-flex align-items-center gap-2 my-4" role="status">
            <i class="fi fi-rr-clock"></i>
            <span><b>£10.00 on hold</b> for Viva Preparation Clinic on 10 Dec 2026, 16:00. It's charged when the session runs and released to your balance if it's cancelled.</span>
        </div>

        <div class="row g-3 align-items-start">
            <!-- history -->
            <section class="col-lg-8">
                <div class="rc-card rc-hist p-0">
                    <div class="data-card">
                        <div class="controls-row">
                            <div class="card-header-title">
                                <i class="fi fi-rr-receipt d-flex"></i>
                                Transaction History
                            </div>
                            <div class="tabs" id="tabs">
                                <button class="tab rc-tab is-on" data-kind="all">All <span class="cnt">13</span></button>
                                <button class="tab rc-tab" data-kind="Payment">Payments <span class="cnt">7</span></button>
                                <button class="tab rc-tab" data-kind="Credit">Credits <span class="cnt">4</span></button>
                                <button class="tab rc-tab" data-kind="Refund">Refunds <span class="cnt">1</span></button>
                                <button class="tab rc-tab" data-kind="Hold">Holds <span class="cnt">1</span></button>
                            </div>
                            <div class="filter-row toolbar">
                                <select class="filter-select filter-type" id="f-range">
                                    <option value="all">All time</option>
                                    <option value="2026-12">December 2026</option>
                                    <option value="2026-11">November 2026</option>
                                    <option value="2026-10">October 2026</option>
                                </select>
                                <div class="search-wrap">
                                    <i class="fi fi-rr-search"></i>
                                    <input class="search-input search_section" id="f-q" type="search" placeholder="Search session or reference…">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="list">
                        <!-- December 2026 -->
                        <div class="rc-group">
                            <div class="rc-month d-flex align-items-center gap-3">
                                <b>December 2026</b><span class="ms-auto">In <span class="rc-in">£0.00</span></span
                                ><span>Out <span class="rc-out">£30.00</span></span>
                            </div>

                            <button
                                type="button"
                                class="rc-tx is-sel w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-12"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2356"
                                data-title="Writing a Literature Review"
                                data-amount="−£20.00"
                                data-pos=""
                                data-date="5 Dec 2026, 20:44"
                                data-session=""
                                data-sub="Course · 6 modules · Host RCH-002"
                                data-related=""
                                data-status="Completed"
                                data-after="£38.50"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Writing a Literature Review</b
                                    ><small class="d-block text-truncate"
                                        >Course · 6 modules · Host RCH-002 · TXN-2356</small
                                    ></span
                                >
                                <span class="rc-date d-none d-md-block">5 Dec 2026<small>20:44</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£20.00</b><small>Bal. £38.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Hold"
                                data-month="2026-12"
                                data-icon="fi-rr-clock"
                                data-label="On hold"
                                data-id="HLD-2349"
                                data-title="Seat hold — Viva Preparation Clinic"
                                data-amount="−£10.00"
                                data-pos=""
                                data-date="2 Dec 2026, 09:30"
                                data-session="10 Dec 2026, 16:00"
                                data-sub="Event · 1 seat · Host RCH-005"
                                data-related=""
                                data-status="On hold"
                                data-after="£58.50"
                            >
                                <span class="rc-ico rc-k-Hold d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-clock"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Seat hold — Viva Preparation Clinic</b
                                    ><small class="d-block text-truncate">Event · 1 seat · Host RCH-005 · HLD-2349</small></span
                                >
                                <span class="rc-date d-none d-md-block">2 Dec 2026<small>09:30</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge orange">
                                        On Hold
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£10.00</b><small>Bal. £58.50</small></span>
                            </button>
                        </div>

                        <!-- November 2026 -->
                        <div class="rc-group">
                            <div class="rc-month d-flex align-items-center gap-3">
                                <b>November 2026</b><span class="ms-auto">In <span class="rc-in">£25.00</span></span
                                ><span>Out <span class="rc-out">£15.00</span></span>
                            </div>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Credit"
                                data-month="2026-11"
                                data-icon="fi-rr-arrow-down-left"
                                data-label="Credit"
                                data-id="TXN-2334"
                                data-title="Credit added"
                                data-amount="+£25.00"
                                data-pos="1"
                                data-date="25 Nov 2026, 19:08"
                                data-session=""
                                data-sub="Card •••• 4242"
                                data-related=""
                                data-status="Completed"
                                data-after="£68.50"
                            >
                                <span class="rc-ico rc-k-Credit d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-down-left"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Credit added</b
                                    ><small class="d-block text-truncate">Card •••• 4242 · TXN-2334</small></span
                                >
                                <span class="rc-date d-none d-md-block">25 Nov 2026<small>19:08</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold rc-pos">+£25.00</b><small>Bal. £68.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-11"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2318"
                                data-title="Double Shot: Applying for UK PhDs"
                                data-amount="−£5.00"
                                data-pos=""
                                data-date="18 Nov 2026, 12:15"
                                data-session="20 Nov 2026, 13:00"
                                data-sub="Department session · 1 seat"
                                data-related=""
                                data-status="Completed"
                                data-after="£43.50"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Double Shot: Applying for UK PhDs</b
                                    ><small class="d-block text-truncate">Department session · 1 seat · TXN-2318</small></span
                                >
                                <span class="rc-date d-none d-md-block">18 Nov 2026<small>12:15</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£5.00</b><small>Bal. £43.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-11"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2291"
                                data-title="Thesis Structure Clinic"
                                data-amount="−£10.00"
                                data-pos=""
                                data-date="4 Nov 2026, 10:41"
                                data-session="6 Nov 2026, 14:00"
                                data-sub="Event · 1 seat · Host RCH-002"
                                data-related=""
                                data-status="Completed"
                                data-after="£48.50"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Thesis Structure Clinic</b
                                    ><small class="d-block text-truncate">Event · 1 seat · Host RCH-002 · TXN-2291</small></span
                                >
                                <span class="rc-date d-none d-md-block">4 Nov 2026<small>10:41</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£10.00</b><small>Bal. £48.50</small></span>
                            </button>
                        </div>

                        <!-- October 2026 -->
                        <div class="rc-group">
                            <div class="rc-month d-flex align-items-center gap-3">
                                <b>October 2026</b><span class="ms-auto">In <span class="rc-in">£127.50</span></span
                                ><span>Out <span class="rc-out">£69.00</span></span>
                            </div>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2284"
                                data-title="Academic Writing Workshop"
                                data-amount="−£12.00"
                                data-pos=""
                                data-date="28 Oct 2026, 14:22"
                                data-session="3 Nov 2026, 10:00"
                                data-sub="Workshop · 1 seat · Host RCH-002"
                                data-related=""
                                data-status="Completed"
                                data-after="£58.50"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Academic Writing Workshop</b
                                    ><small class="d-block text-truncate"
                                        >Workshop · 1 seat · Host RCH-002 · TXN-2284</small
                                    ></span
                                >
                                <span class="rc-date d-none d-md-block">28 Oct 2026<small>14:22</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£12.00</b><small>Bal. £58.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Credit"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-down-left"
                                data-label="Credit"
                                data-id="TXN-2271"
                                data-title="Credit added"
                                data-amount="+£50.00"
                                data-pos="1"
                                data-date="24 Oct 2026, 09:05"
                                data-session=""
                                data-sub="Card •••• 4242"
                                data-related=""
                                data-status="Completed"
                                data-after="£70.50"
                            >
                                <span class="rc-ico rc-k-Credit d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-down-left"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Credit added</b
                                    ><small class="d-block text-truncate">Card •••• 4242 · TXN-2271</small></span
                                >
                                <span class="rc-date d-none d-md-block">24 Oct 2026<small>09:05</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold rc-pos">+£50.00</b><small>Bal. £70.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Refund"
                                data-month="2026-10"
                                data-icon="fi-rr-undo"
                                data-label="Refund"
                                data-id="TXN-2263"
                                data-title="Refund — Research Methods Q&amp;A"
                                data-amount="+£7.50"
                                data-pos="1"
                                data-date="21 Oct 2026, 16:30"
                                data-session=""
                                data-sub="Session cancelled by host"
                                data-related="TXN-2238 · Research Methods Q&amp;A"
                                data-status="Completed"
                                data-after="£20.50"
                            >
                                <span class="rc-ico rc-k-Refund d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-undo"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Refund — Research Methods Q&amp;A</b
                                    ><small class="d-block text-truncate">Session cancelled by host · TXN-2263</small></span
                                >
                                <span class="rc-date d-none d-md-block">21 Oct 2026<small>16:30</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold rc-pos">+£7.50</b><small>Bal. £20.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2250"
                                data-title="Intro to Systematic Reviews"
                                data-amount="−£35.00"
                                data-pos=""
                                data-date="19 Oct 2026, 11:12"
                                data-session=""
                                data-sub="Course · 4 modules"
                                data-related=""
                                data-status="Completed"
                                data-after="£13.00"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Intro to Systematic Reviews</b
                                    ><small class="d-block text-truncate">Course · 4 modules · TXN-2250</small></span
                                >
                                <span class="rc-date d-none d-md-block">19 Oct 2026<small>11:12</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£35.00</b><small>Bal. £13.00</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2244"
                                data-title="PhD Applications Panel"
                                data-amount="−£14.50"
                                data-pos=""
                                data-date="17 Oct 2026, 18:47"
                                data-session="24 Oct 2026, 17:30"
                                data-sub="Event · 1 seat · Host RCH-007"
                                data-related=""
                                data-status="Completed"
                                data-after="£48.00"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">PhD Applications Panel</b
                                    ><small class="d-block text-truncate">Event · 1 seat · Host RCH-007 · TXN-2244</small></span
                                >
                                <span class="rc-date d-none d-md-block">17 Oct 2026<small>18:47</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£14.50</b><small>Bal. £48.00</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Payment"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-up-right"
                                data-label="Payment"
                                data-id="TXN-2238"
                                data-title="Research Methods Q&amp;A"
                                data-amount="−£7.50"
                                data-pos=""
                                data-date="15 Oct 2026, 13:20"
                                data-session="20 Oct 2026, 18:00"
                                data-sub="Event · 1 seat · Host RCH-005"
                                data-related=""
                                data-status="Completed"
                                data-after="£62.50"
                            >
                                <span class="rc-ico rc-k-Payment d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-up-right"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Research Methods Q&amp;A</b
                                    ><small class="d-block text-truncate">Event · 1 seat · Host RCH-005 · TXN-2238</small></span
                                >
                                <span class="rc-date d-none d-md-block">15 Oct 2026<small>13:20</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold">−£7.50</b><small>Bal. £62.50</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Credit"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-down-left"
                                data-label="Credit"
                                data-id="TXN-2233"
                                data-title="Credit added"
                                data-amount="+£50.00"
                                data-pos="1"
                                data-date="13 Oct 2026, 10:02"
                                data-session=""
                                data-sub="Card •••• 4242"
                                data-related=""
                                data-status="Completed"
                                data-after="£70.00"
                            >
                                <span class="rc-ico rc-k-Credit d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-down-left"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Credit added</b
                                    ><small class="d-block text-truncate">Card •••• 4242 · TXN-2233</small></span
                                >
                                <span class="rc-date d-none d-md-block">13 Oct 2026<small>10:02</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold rc-pos">+£50.00</b><small>Bal. £70.00</small></span>
                            </button>

                            <button
                                type="button"
                                class="rc-tx w-100 d-flex align-items-center gap-3 text-start"
                                data-kind="Credit"
                                data-month="2026-10"
                                data-icon="fi-rr-arrow-down-left"
                                data-label="Credit"
                                data-id="TXN-2230"
                                data-title="Welcome credit"
                                data-amount="+£20.00"
                                data-pos="1"
                                data-date="12 Oct 2026, 15:40"
                                data-session=""
                                data-sub="From Research Café · Launch offer"
                                data-related=""
                                data-status="Completed"
                                data-after="£20.00"
                            >
                                <span class="rc-ico rc-k-Credit d-flex align-items-center justify-content-center"
                                    ><i class="fi fi-rr-arrow-down-left"></i
                                ></span>
                                <span class="rc-main flex-grow-1"
                                    ><b class="d-block text-truncate bold_text">Welcome credit</b
                                    ><small class="d-block text-truncate"
                                        >From Research Café · Launch offer · TXN-2230</small
                                    ></span
                                >
                                <span class="rc-date d-none d-md-block">12 Oct 2026<small>15:40</small></span>
                                <span class="rc-st-col d-none d-md-block">
                                    <span class="gen-badge green">
                                        Completed
                                    </span>
                                </span>
                                <span class="rc-amt-col text-end"><b class="amount-gen-bold rc-pos">+£20.00</b><small>Bal. £20.00</small></span>
                            </button>
                        </div>
                    </div>

                    <div class="rc-empty text-center d-none" id="empty">No transactions match these filters.</div>
                    <div class="rc-foot" id="foot">Showing 13 of 13 transactions</div>
                </div>
            </section>

            <!-- side -->
            <aside class="col-lg-4 rc-side" aria-label="Transaction details">
                <div class="rc-card mb-3 top-card">
                    <div class="topup-content">
                        <div class="card-header-title">
                            <i class="fi fi-rr-arrow-alt-to-top d-flex"></i>
                            Wallet Top up
                        </div>
                        <!-- Amount Selection -->
                        <div class="mb-3">
                            <label class="form-label">AMOUNT</label>
                            <div class="amount-options">
                                <button type="button">£10</button>
                                <button type="button">£25</button>
                                <button type="button">£50</button>
                                <button type="button" class="active">£100</button>
                            </div>
                            <div class="other-amount">
                                <span>£</span>
                                <input type="number" placeholder="Other amount">
                            </div>
                            <small class="amount-info">Between £5.00 and £500.00.</small>
                        </div>
                        <!-- Card Details -->
                        <div class="card-details">
                            <div class="mb-3">
                                <label class="form-label">CARD NUMBER</label>
                                <input type="text" class="form-control"
                                    placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label">EXPIRY</label>
                                    <input type="text" class="form-control"
                                        placeholder="MM / YY">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVC</label>
                                    <input type="text" class="form-control"
                                        placeholder="123">
                                </div>
                            </div>
                        </div>
                        <!-- Balance Summary -->
                        <div class="balance-summary">
                            <div class="summary-item">
                                <span>Top-up</span>
                                <strong class="amount-gen-bold">£100.00</strong>
                            </div>
                            <div class="summary-item new-balance">
                                <span>New balance</span>
                                <strong class="amount-gen-bold">£138.50</strong>
                            </div>
                        </div>
                        <div class="line my-3">
                            <i class="fi fi-rr-lock"></i>
                            Secure card payment
                        </div>
                        <button type="button" class="btn gen_btn_cl close-top">Cancel</button>
                        <button type="submit" class="btn gen_btn">Top up</button>
                    </div>
                </div>

                <div class="rc-card mb-3">
                    <div class="rc-detail d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rc-ico-lg rc-k-Payment d-flex align-items-center justify-content-center" id="d-box"
                                ><i class="fi fi-rr-arrow-up-right" id="d-icon"></i
                            ></span>
                            <div class="d-flex flex-column">
                                <span class="rc-lbl mb-0" id="d-label">Payment</span>
                                <span class="rc-d-amt" id="d-amt">−£20.00</span>
                            </div>
                        </div>
                        <h3 class="rc-d-title" id="d-title">Writing a Literature Review</h3>
                        <dl class="rc-dl">
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Reference</dt>
                                <dd id="d-id">TXN-2356</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Type</dt>
                                <dd id="d-type">Payment</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Date</dt>
                                <dd id="d-date">5 Dec 2026, 20:44</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3 d-none" id="d-session-row">
                                <dt>Session date</dt>
                                <dd id="d-session"></dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Details</dt>
                                <dd id="d-sub">Course · 6 modules · Host RCH-002</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3 d-none" id="d-related-row">
                                <dt>Refund for</dt>
                                <dd id="d-related"></dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Status</dt>
                                <dd id="d-status">Completed</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Balance after</dt>
                                <dd id="d-after">£38.50</dd>
                            </div>
                        </dl>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-rc-light-sm rc-btn-sm d-inline-flex align-items-center gap-2 ms-0">
                                <i class="fi fi-rr-receipt"></i> Download receipt
                            </button>
                            <button type="button" class="btn btn-rc-light-sm rc-btn-sm d-none ms-0" id="d-view">View booking</button>
                        </div>
                        <p class="rc-note">
                            Something not right with this transaction? Report to <a href="mailto:support@researchadmission.com">support@researchadmission.com</a> and quote <span id="d-report">TXT 2356</span>.
                        </p>
                    </div>
                </div>

                <div class="rc-card rc-help d-flex flex-column gap-2">
                    <span class="rc-lbl">Good to know</span>
                    <ul>
                        <li>Seat holds are released to your balance if a session is cancelled.</li>
                        <li>Refunds for cancelled sessions return to your wallet instantly.</li>
                        <li>Wallet credit doesn't expire while your membership is active.</li>
                    </ul>
                    <a href="https://researchadmission.com/contact-us" target="__blank">Contact Research Café support</a>
                </div>
            </aside>
        </div>

    </div>
</div>
@endsection

@push('js')
<script>

    $('.toggle-top').on('click', function () {
        $('.top-card').slideToggle(300);

        $(this).find('i').toggleClass('fi-rr-angle-down fi-rr-angle-up');
    });

    $('.close-top').on('click', function () {
        $('.top-card').slideUp(300);
    });

    var rows = document.querySelectorAll(".rc-tx");
    var kind = "all",
        month = "all",
        query = "";

    /* filter by type, month and search text */
    function applyFilter() {
        var count = 0;
        rows.forEach(function (row) {
            var show =
                (kind === "all" || row.dataset.kind === kind) &&
                (month === "all" || row.dataset.month === month) &&
                row.textContent.toLowerCase().indexOf(query) > -1;
            row.classList.toggle("d-none", !show);
            if (show) count++;
        });
        document.querySelectorAll(".rc-group").forEach(function (group) {
            group.classList.toggle("d-none", !group.querySelector(".rc-tx:not(.d-none)"));
        });
        document.getElementById("empty").classList.toggle("d-none", count > 0);
        document.getElementById("foot").textContent = "Showing " + count + " of " + rows.length + " transactions";
    }

    document.querySelectorAll(".rc-tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
            document.querySelector(".rc-tab.is-on").classList.remove("is-on");
            tab.classList.add("is-on");
            kind = tab.dataset.kind;
            applyFilter();
        });
    });

    document.getElementById("f-range").addEventListener("change", function (e) {
        month = e.target.value;
        applyFilter();
    });

    document.getElementById("f-q").addEventListener("input", function (e) {
        query = e.target.value.trim().toLowerCase();
        applyFilter();
    });

    /* show the clicked transaction in the detail panel */
    function setText(id, text) {
        document.getElementById(id).textContent = text;
    }

    rows.forEach(function (row) {
        row.addEventListener("click", function () {
            var d = row.dataset;
            document.querySelector(".rc-tx.is-sel").classList.remove("is-sel");
            row.classList.add("is-sel");

            document.getElementById("d-box").className =
                "rc-ico-lg rc-k-" + d.kind + " d-flex align-items-center justify-content-center";
            document.getElementById("d-icon").className = "fi " + d.icon;
            document.getElementById("d-amt").className = "rc-d-amt" + (d.pos ? " rc-pos" : "");
            setText("d-label", d.label);
            setText("d-amt", d.amount);
            setText("d-title", d.title);
            setText("d-id", d.id);
            setText("d-type", d.label);
            setText("d-date", d.date);
            setText("d-session", d.session);
            setText("d-sub", d.sub);
            setText("d-related", d.related);
            setText("d-status", d.status);
            setText("d-after", d.after);
            setText("d-report", d.id);

            document.getElementById("d-session-row").classList.toggle("d-none", !d.session);
            document.getElementById("d-related-row").classList.toggle("d-none", !d.related);
            document.getElementById("d-view").classList.toggle("d-none", !d.session);
        });
    });
</script>
@endpush