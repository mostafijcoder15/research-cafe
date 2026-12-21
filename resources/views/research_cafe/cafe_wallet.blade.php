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
    /* keep a vertical gutter between the stat cards row and the history / top-up row */
    .rc-main-row {
        margin-top: 0;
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
    /* Stripe Elements mount points (match the existing input look) */
    .card-details .stripe-field {
        height: 43px;
        padding: 0 12px;
        display: flex;
        align-items: center;
        border: 1px solid #dedee6;
        border-radius: 10px;
        background: #fff;
    }
    .card-details .stripe-field.stripe-focus {
        border-color: #50519e;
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
        @php
            $walletStatus = $wallet->status ?? null;
            $walletStatusLabel = $walletStatus ? ucfirst(str_replace('_', ' ', $walletStatus)) : 'Not activated';
            $walletStatusClass = $walletStatus === 'active' ? 'green' : ($walletStatus ? 'red' : '');
            $heldText = $walletStats['held_balance'] > 0
                ? '£' . number_format($walletStats['held_balance'], 2) . ' on hold for ' . $walletStats['open_holds_count'] . ' upcoming ' . \Illuminate\Support\Str::plural('seat', $walletStats['open_holds_count'])
                : 'No funds on hold';
        @endphp
        <div class="sec-label">
            <div class="row">
                <div class="col-md-7">
                    My Wallet
                </div>
                <div class="col-md-5 text-end pe-0">
                    <span class="gen-bdg-bold">{{ $wallet->wallet_number ?? '—' }}</span>
                    <span class="gen-bdg-bold {{ $walletStatusClass }} ms-2">{{ $walletStatusLabel }}</span>
                    @if($wallet && $wallet->status === 'active' && $wallet->allow_card_topups)
                    <a href="javascript:void(0)" type="button" class="btn gen_btn ms-2 toggle-top">Top up</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-3">
                <div class="rcw-bal">
                    <span class="inner-heading">Available balance</span>
                    <span class="rcw-bal-amt">£{{ number_format($walletStats['available_balance'], 2) }}</span>
                    <span class="rcw-bal-sub">{{ $heldText }}</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Spent in {{ $walletStats['month_name'] }}</span>
                    <b>£{{ number_format($walletStats['spent_this_month'], 2) }}</b>
                    <span class="line">Including seats on hold</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Refunds received</span>
                    <b>£{{ number_format($walletStats['total_refunded'], 2) }}</b>
                    <span class="line">Returned to wallet</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="rcw-stat">
                    <span class="inner-heading">Bookings paid</span>
                    <b>{{ $walletStats['bookings_paid'] }}</b>
                    <span class="line">{{ $walletStats['since'] ? 'Since ' . $walletStats['since'] : 'No bookings yet' }}</span>
                </div>
            </div>
        </div>

        @if($walletStats['held_balance'] > 0)
        <div class="rc-notice d-flex align-items-center gap-2 my-4" role="status">
            <i class="fi fi-rr-clock"></i>
            <span><b>£{{ number_format($walletStats['held_balance'], 2) }} on hold</b> for {{ $walletStats['open_holds_count'] }} upcoming {{ \Illuminate\Support\Str::plural('seat', $walletStats['open_holds_count']) }}. It's charged when the session runs and released to your balance if it's cancelled.</span>
        </div>
        @endif

        <div class="row g-3 align-items-start rc-main-row">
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
                                @foreach($history['counts'] as $kindKey => $kindCount)
                                    <button class="tab rc-tab{{ $loop->first ? ' is-on' : '' }}" data-kind="{{ $kindKey }}">{{ \App\Services\CafeWalletHistory::TAB_LABELS[$kindKey] }} <span class="count">{{ $kindCount }}</span></button>
                                @endforeach
                            </div>
                            <div class="filter-row toolbar">
                                <select class="filter-select filter-type" id="f-range">
                                    <option value="all">All time</option>
                                    @foreach($history['months'] as $month)
                                        <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
                                    @endforeach
                                </select>
                                <div class="search-wrap">
                                    <i class="fi fi-rr-search"></i>
                                    <input class="search-input search_section" id="f-q" type="search" placeholder="Search session or reference…">
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $firstRow = $history['rows'][0] ?? null;
                        $isFirstRow = true;
                    @endphp
                    <div id="list">
                        @foreach($history['groups'] as $group)
                            <div class="rc-group">
                                <div class="rc-month d-flex align-items-center gap-3">
                                    <b>{{ $group['label'] }}</b><span class="ms-auto">In <span class="rc-in">{{ $group['in_text'] }}</span></span
                                    ><span>Out <span class="rc-out">{{ $group['out_text'] }}</span></span>
                                </div>

                                @foreach($group['rows'] as $row)
                                    <button
                                        type="button"
                                        class="rc-tx{{ $isFirstRow ? ' is-sel' : '' }} w-100 d-flex align-items-center gap-3 text-start"
                                        data-kind="{{ $row['kind'] }}"
                                        data-month="{{ $row['month_key'] }}"
                                        data-icon="{{ $row['icon'] }}"
                                        data-label="{{ $row['label'] }}"
                                        data-id="{{ $row['ref'] }}"
                                        data-display-ref="{{ $row['display_ref'] }}"
                                        data-booking-ref="{{ $row['booking_ref'] }}"
                                        data-title="{{ $row['title'] }}"
                                        data-amount="{{ $row['amount_text'] }}"
                                        data-pos="{{ $row['pos'] ? '1' : '' }}"
                                        data-date="{{ $row['date'] }}"
                                        data-session="{{ $row['session'] }}"
                                        data-sub="{{ $row['sub'] }}"
                                        data-related="{{ $row['related'] }}"
                                        data-status="{{ $row['status_text'] }}"
                                        data-after="{{ $row['after_text'] }}"
                                    >
                                        <span class="rc-ico rc-k-{{ $row['kind'] }} d-flex align-items-center justify-content-center"
                                            ><i class="fi {{ $row['icon'] }}"></i
                                        ></span>
                                        <span class="rc-main flex-grow-1"
                                            ><b class="d-block text-truncate bold_text">{{ $row['title'] }}</b
                                            ><small class="d-block text-truncate"
                                                >{{ $row['sub'] }} · {{ $row['display_ref'] }}</small
                                            ></span
                                        >
                                        <span class="rc-date d-none d-md-block">{{ $row['date_day'] }}<small>{{ $row['time'] }}</small></span>
                                        <span class="rc-st-col d-none d-md-block">
                                            <span class="gen-badge {{ $row['badge_class'] }}">
                                                {{ $row['status_text'] }}
                                            </span>
                                        </span>
                                        <span class="rc-amt-col text-end"><b class="amount-gen-bold{{ $row['pos'] ? ' rc-pos' : '' }}">{{ $row['amount_text'] }}</b><small>Bal. {{ $row['after_text'] }}</small></span>
                                    </button>
                                    @php $isFirstRow = false; @endphp
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <div class="rc-empty text-center d-none" id="empty">No transactions match these filters.</div>
                    <div class="rc-foot" id="foot">Showing {{ $history['total'] }} of {{ $history['total'] }} transactions</div>
                </div>
            </section>

            <!-- side -->
            <aside class="col-lg-4 rc-side" aria-label="Transaction details">
                @if($wallet && $wallet->status === 'active' && $wallet->allow_card_topups)
                @php $topupDefault = 100; $topupBalance = (float) ($walletStats['available_balance'] ?? 0); @endphp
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
                                <button type="button" data-amount="10">£10</button>
                                <button type="button" data-amount="25">£25</button>
                                <button type="button" data-amount="50">£50</button>
                                <button type="button" data-amount="100" class="active">£100</button>
                            </div>
                            <div class="other-amount">
                                <span>£</span>
                                <input type="number" id="topup-other" placeholder="Other amount" min="5" max="500" step="0.01" inputmode="decimal">
                            </div>
                            <small class="amount-info">Between £5.00 and £500.00.</small>
                        </div>
                        <!-- Card Details -->
                        <div class="card-details">
                            <div class="mb-3">
                                <label class="form-label">CARD NUMBER</label>
                                <div id="card-number-element" class="stripe-field"></div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label">EXPIRY</label>
                                    <div id="card-expiry-element" class="stripe-field"></div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVC</label>
                                    <div id="card-cvc-element" class="stripe-field"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Balance Summary -->
                        <div class="balance-summary">
                            <div class="summary-item">
                                <span>Top-up</span>
                                <strong class="amount-gen-bold" id="topup-summary-amount">£{{ number_format($topupDefault, 2) }}</strong>
                            </div>
                            <div class="summary-item new-balance">
                                <span>New balance</span>
                                <strong class="amount-gen-bold" id="topup-summary-balance">£{{ number_format($topupBalance + $topupDefault, 2) }}</strong>
                            </div>
                        </div>
                        <div class="line my-3">
                            <i class="fi fi-rr-lock"></i>
                            Secure card payment
                        </div>
                        <button type="button" class="btn gen_btn_cl close-top">Cancel</button>
                        <button type="button" class="btn gen_btn" id="topup-btn">Top up</button>
                    </div>
                </div>
                @endif

                @if($firstRow)
                <div class="rc-card mb-3">
                    <div class="rc-detail d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rc-ico-lg rc-k-{{ $firstRow['kind'] }} d-flex align-items-center justify-content-center" id="d-box"
                                ><i class="fi {{ $firstRow['icon'] }}" id="d-icon"></i
                            ></span>
                            <div class="d-flex flex-column">
                                <span class="rc-lbl mb-0" id="d-label">{{ $firstRow['label'] }}</span>
                                <span class="rc-d-amt{{ $firstRow['pos'] ? ' rc-pos' : '' }}" id="d-amt">{{ $firstRow['amount_text'] }}</span>
                            </div>
                        </div>
                        <h3 class="rc-d-title" id="d-title">{{ $firstRow['title'] }}</h3>
                        <dl class="rc-dl">
                            <div class="d-flex justify-content-between gap-3">
                                <dt id="d-ref-label">{{ $firstRow['booking_ref'] !== '' ? 'Tran. Reference' : 'Reference' }}</dt>
                                <dd id="d-id">{{ $firstRow['ref'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3{{ $firstRow['booking_ref'] !== '' ? '' : ' d-none' }}" id="d-booking-row">
                                <dt>Booking Ref. No</dt>
                                <dd id="d-booking-ref">{{ $firstRow['booking_ref'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Type</dt>
                                <dd id="d-type">{{ $firstRow['label'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Date</dt>
                                <dd id="d-date">{{ $firstRow['date'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3{{ $firstRow['session'] !== '' ? '' : ' d-none' }}" id="d-session-row">
                                <dt>Session date</dt>
                                <dd id="d-session">{{ $firstRow['session'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Details</dt>
                                <dd id="d-sub">{{ $firstRow['sub'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3{{ $firstRow['related'] !== '' ? '' : ' d-none' }}" id="d-related-row">
                                <dt>Refund for</dt>
                                <dd id="d-related">{{ $firstRow['related'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Status</dt>
                                <dd id="d-status">{{ $firstRow['status_text'] }}</dd>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <dt>Balance after</dt>
                                <dd id="d-after">{{ $firstRow['after_text'] }}</dd>
                            </div>
                        </dl>
                        {{-- Download receipt & View booking buttons commented out for now
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-rc-light-sm rc-btn-sm d-inline-flex align-items-center gap-2 ms-0">
                                <i class="fi fi-rr-receipt"></i> Download receipt
                            </button>
                            <button type="button" class="btn btn-rc-light-sm rc-btn-sm{{ ($firstRow['kind'] === 'Payment' && $firstRow['session'] !== '') ? '' : ' d-none' }} ms-0" id="d-view">View booking</button>
                        </div>
                        --}}
                        <p class="rc-note">
                            Something not right with this transaction? Report to <a href="mailto:support@researchadmission.com">support@researchadmission.com</a> and quote <span id="d-report">{{ $firstRow['ref'] }}</span>.
                        </p>
                    </div>
                </div>
                @endif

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
<script src="https://js.stripe.com/v3/"></script>
<script>

    /* ---------- Wallet Top up (Stripe Elements — same flow as reserve-a-seat) ---------- */
    var topupBalance = {{ (float) ($walletStats['available_balance'] ?? 0) }};
    var topupStripe = null;
    var topupElements = null;
    var topupCardNumber = null;
    var topupCardExpiry = null;
    var topupCardCvc = null;
    var topupInitialized = false;
    var topupSelected = 100;

    function topupInit() {
        if (topupInitialized) return;
        var numberEl = document.getElementById("card-number-element");
        if (!numberEl || typeof Stripe === "undefined") return;

        topupInitialized = true;
        topupStripe = Stripe(@json(config("services.stripe.key")));
        topupElements = topupStripe.elements({ locale: "en-GB" });

        topupCardNumber = topupElements.create("cardNumber", { showIcon: true });
        topupCardExpiry = topupElements.create("cardExpiry");
        topupCardCvc = topupElements.create("cardCvc");

        topupCardNumber.mount("#card-number-element");
        topupCardExpiry.mount("#card-expiry-element");
        topupCardCvc.mount("#card-cvc-element");

        [
            [topupCardNumber, "card-number-element"],
            [topupCardExpiry, "card-expiry-element"],
            [topupCardCvc, "card-cvc-element"],
        ].forEach(function (pair) {
            pair[0].on("focus", function () {
                var el = document.getElementById(pair[1]);
                if (el) el.classList.add("stripe-focus");
            });
            pair[0].on("blur", function () {
                var el = document.getElementById(pair[1]);
                if (el) el.classList.remove("stripe-focus");
            });
        });
    }

    function topupMoney(value) {
        return "£" + (isFinite(value) ? value : 0).toFixed(2);
    }

    function topupCurrentAmount() {
        var other = document.getElementById("topup-other");
        var raw = other ? other.value.trim() : "";
        if (raw !== "") {
            var v = parseFloat(raw);
            return isFinite(v) ? v : NaN;
        }
        return topupSelected;
    }

    function topupRefreshSummary() {
        var amount = topupCurrentAmount();
        var safe = isFinite(amount) && amount > 0 ? amount : 0;
        var amtEl = document.getElementById("topup-summary-amount");
        var balEl = document.getElementById("topup-summary-balance");
        if (amtEl) amtEl.textContent = topupMoney(safe);
        if (balEl) balEl.textContent = topupMoney(topupBalance + safe);
    }

    document.querySelectorAll(".amount-options button").forEach(function (btn) {
        btn.addEventListener("click", function () {
            document.querySelectorAll(".amount-options button").forEach(function (b) {
                b.classList.remove("active");
            });
            btn.classList.add("active");
            topupSelected = parseFloat(btn.dataset.amount) || 0;
            var other = document.getElementById("topup-other");
            if (other) other.value = "";
            topupRefreshSummary();
        });
    });

    var topupOtherInput = document.getElementById("topup-other");
    if (topupOtherInput) {
        topupOtherInput.addEventListener("input", function () {
            var hasOther = this.value.trim() !== "";
            document.querySelectorAll(".amount-options button").forEach(function (b) {
                b.classList.toggle("active", !hasOther && parseFloat(b.dataset.amount) === topupSelected);
            });
            topupRefreshSummary();
        });
    }

    var topupBtn = document.getElementById("topup-btn");
    if (topupBtn) {
        topupBtn.addEventListener("click", function () {
            topupInit();

            if (!topupStripe || !topupCardNumber) {
                pop_up_error_msg("Payment form is not available.");
                return;
            }

            var amount = topupCurrentAmount();
            if (!isFinite(amount) || amount < 5 || amount > 500) {
                pop_up_error_msg("Please enter an amount between £5.00 and £500.00.");
                return;
            }
            amount = Math.round(amount * 100) / 100;

            topupBtn.disabled = true;

            topupStripe.createToken(topupCardNumber).then(function (result) {
                if (result.error) {
                    topupBtn.disabled = false;
                    pop_up_error_msg(result.error.message);
                    return;
                }

                fetch(@json(route("cafe.wallet.topup")), {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": @json(csrf_token()),
                        "X-Requested-With": "XMLHttpRequest",
                        "X-Idempotency-Key": "t" + Date.now() + "-" + Math.random().toString(36).slice(2, 10),
                    },
                    body: JSON.stringify({ amount: amount, stripeToken: result.token.id }),
                })
                    .then(function (res) {
                        var contentType = res.headers.get("content-type") || "";
                        /* a redirect (e.g. expired session → login page 200 HTML) is not a successful top-up */
                        if (res.redirected || contentType.indexOf("application/json") === -1) {
                            return {
                                ok: false,
                                data: { msg: "Your session may have expired. Please refresh the page and try again." },
                            };
                        }
                        return res.json().catch(function () { return {}; }).then(function (data) {
                            return { ok: res.ok, data: data };
                        });
                    })
                    .then(function (out) {
                        /* success only when the server confirms the wallet was actually credited */
                        if (!out.ok || out.data.success !== true || !out.data.transaction_ref) {
                            topupBtn.disabled = false;
                            pop_up_error_msg(out.data.msg || out.data.message || "Card payment could not be processed. Please try again.");
                            return;
                        }
                        pop_up_error_msg(out.data.msg || "Wallet topped up successfully.", "success");
                        setTimeout(function () { window.location.reload(); }, 900);
                    })
                    .catch(function () {
                        topupBtn.disabled = false;
                        pop_up_error_msg("Card payment could not be processed. Please try again.");
                    });
            });
        });
    }

    $('.toggle-top').on('click', function () {
        var card = $('.top-card');
        var opening = !card.is(':visible');
        card.slideToggle(300, function () {
            if (opening && card.is(':visible')) topupInit();
        });

        $(this).find('i').toggleClass('fi-rr-angle-down fi-rr-angle-up');
    });

    $('.close-top').on('click', function () {
        $('.top-card').slideUp(300);
    });

    var rows = Array.prototype.slice.call(document.querySelectorAll(".rc-tx"));
    var kind = "all",
        month = "all",
        query = "";

    /* searchable text per row: visible text + session date + refund-for ref + kind label */
    rows.forEach(function (row) {
        var d = row.dataset;
        row.dataset.search = [
            row.textContent,
            d.id || "",
            d.session || "",
            d.related || "",
            d.label || "",
        ].join(" ").toLowerCase().replace(/\s+/g, " ");
    });

    function setText(id, text) {
        var el = document.getElementById(id);
        if (el) el.textContent = text;
    }

    /* show the selected transaction in the detail panel */
    function selectRow(row) {
        if (!row) return;

        document.querySelectorAll(".rc-tx.is-sel").forEach(function (el) {
            el.classList.remove("is-sel");
        });
        row.classList.add("is-sel");

        var d = row.dataset;
        document.getElementById("d-box").className =
            "rc-ico-lg rc-k-" + d.kind + " d-flex align-items-center justify-content-center";
        document.getElementById("d-icon").className = "fi " + d.icon;
        document.getElementById("d-amt").className = "rc-d-amt" + (d.pos ? " rc-pos" : "");
        setText("d-label", d.label);
        setText("d-amt", d.amount);
        setText("d-title", d.title);
        setText("d-id", d.id);
        setText("d-ref-label", d.bookingRef ? "Tran. Reference" : "Reference");
        setText("d-booking-ref", d.bookingRef || "");
        setText("d-type", d.label);
        setText("d-date", d.date);
        setText("d-session", d.session);
        setText("d-sub", d.sub);
        setText("d-related", d.related);
        setText("d-status", d.status);
        setText("d-after", d.after);
        setText("d-report", d.id);

        document.getElementById("d-session-row").classList.toggle("d-none", !d.session);
        document.getElementById("d-booking-row").classList.toggle("d-none", !d.bookingRef);
        document.getElementById("d-related-row").classList.toggle("d-none", !d.related);
        /* "View booking" button is commented out for now
        document.getElementById("d-view").classList.toggle("d-none", !(d.kind === "Payment" && d.session)); */
    }

    /* filter by type, month and search text */
    function applyFilter() {
        var count = 0;
        var firstVisible = null;

        rows.forEach(function (row) {
            var show =
                (kind === "all" || row.dataset.kind === kind) &&
                (month === "all" || row.dataset.month === month) &&
                (query === "" || row.dataset.search.indexOf(query) > -1);
            row.classList.toggle("d-none", !show);
            if (show) {
                count++;
                if (!firstVisible) firstVisible = row;
            }
        });

        document.querySelectorAll(".rc-group").forEach(function (group) {
            group.classList.toggle("d-none", !group.querySelector(".rc-tx:not(.d-none)"));
        });
        document.getElementById("empty").classList.toggle("d-none", count > 0);
        document.getElementById("foot").textContent = "Showing " + count + " of " + rows.length + " transactions";

        /* if the selected row was filtered out, show the first visible transaction in the detail panel */
        var selected = document.querySelector(".rc-tx.is-sel");
        if (count > 0 && (!selected || selected.classList.contains("d-none"))) {
            selectRow(firstVisible);
        }
    }

    document.querySelectorAll(".rc-tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
            document.querySelectorAll(".rc-tab.is-on").forEach(function (el) {
                el.classList.remove("is-on");
            });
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
        query = e.target.value.trim().toLowerCase().replace(/\s+/g, " ");
        applyFilter();
    });

    rows.forEach(function (row) {
        row.addEventListener("click", function () {
            selectRow(row);
        });
    });
</script>
@endpush