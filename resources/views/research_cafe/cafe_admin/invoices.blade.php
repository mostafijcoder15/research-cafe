@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Invoices @endpush
@push('css')
<style>
    /* ============================================================
    SUMMARY CARDS
    ============================================================ */
    .summary-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .summary-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: var(--primary-soft);
        color: var(--primary);
    }
    .summary-count {
        font-size: 22px;
        font-weight: 800;
        color: #1e1b3a;
        line-height: 1;
    }
    .summary-title {
        font-size: 12px;
        font-weight: 600;
        color: #7a779a;
        margin-top: 4px;
    }
    .summary-meta {
        font-size: 11px;
        font-weight: 500;
        color: #8886aa;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── Controls ── */
    .controls-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .controls-bar .tab-group {
        display: flex;
        align-items: center;
        gap: 2px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 4px;
        width: fit-content;
    }
    .controls-bar .tab-group .tab-btn {
        padding: .48rem .75rem;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border: none;
        background: transparent;
        transition: all .18s;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .controls-bar .tab-group .tab-btn.active {
        background: #50519e;
        color: #fff;
    }
    .controls-bar .search-wrap {
        position: relative;
    }
    .controls-bar .search-wrap input {
        width: 250px;
        font-size: 13px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 6px 14px 6px 36px;
        background: var(--surface);
        color: var(--navy);
        outline: none;
        transition: border-color .15s;
    }
    .controls-bar .search-wrap input:focus {
        border-color: var(--primary);
    }
    .controls-bar .search-wrap input::placeholder {
        color: var(--text-muted);
    }
    .controls-bar .search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }

    .data-card .card-header .card-header-right .table-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .data-card .card-header .card-header-right .table-toolbar .t-filter-sel {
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

    /* BULK ACTION BAR ══════════════════════════════════════ */
    .data-card .hidden {
        display: none !important;
    }
    .data-card .bulk-bar {
        background: #ddd2db;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown .2s ease-out;
        flex-wrap: wrap;
    }
    @keyframes slideDown {
        from{
            opacity:0;
            transform:translateY(-8px);
        }
        to{
            opacity:1;
            transform:none;
        }
    }
    .data-card .bulk-bar .bulk-count {
        font-size: 12.5px;
        font-weight: 700;
        margin-right: 6px;
    }
    .data-card .bulk-bar .btn-rc-light-sm{
        margin-left: inherit;
    }
    .data-card .bulk-bar .btn-rc-light-sm .fi{
        font-size: 9px;
        margin-right: 4px;
    }
    .data-card .bulk-bar .bulk-clear {
        margin-left: auto;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        background: none;
        border: none;
    }
    .data-card .bulk-bar .bulk-clear .fi {
        font-size: 8px;
        margin-left: 4px;
    }
    .data-card .bulk-bar .bulk-clear:hover {
        color: #f57629;
    }

    .data-card .table-card .gen-badge.event {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .data-card .table-card .gen-badge.workshop {
        background: var(--success-soft);
        color: var(--success);
    }
    .data-card .table-card .gen-badge.course {
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    /* checkbox */
    .data-card .table-card .pq-check {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        border: 2px solid var(--border);
        background: var(--surface);
        flex-shrink: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .12s;
        font-size: 9px;
    }
    .data-card .table-card .pq-check.checked {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .data-card .table-card .d-inline-flex .btn-rc-light-sm {
        height: fit-content;
    }

    .data-card .table-card th {
        padding: 14px 8px;
    }
    .data-card .table-card td {
        padding: 12px 8px;
    }
    .data-card .table-card th:first-child {
        padding-left: 14px;
        width: auto;
    }
    .data-card .table-card td:first-child {
        padding-left: 14px;
    }
    .data-card .table-card .inv-row {
        cursor: pointer;
        transition: background .12s;
        position: relative;
    }
    .data-card .table-card .inv-row.active-preview {
        background: var(--primary-soft);
        box-shadow: inset 2px 0 0 #50519e;
    }
    .data-card .table-card .inv-row.void {
        opacity: .6;
        text-decoration: line-through;
    }

    /* ═══ EMPTY PREVIEW STATE ═══ */
    .preview-empty{
        padding:48px 24px;
        text-align:center;
    }
    .preview-empty-icon{
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--surface-alt);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--text-muted);
        margin: 0 auto 14px;
    }
    .preview-empty p{
        font-size:13px;
        font-weight:600;
        color:var(--text-muted);
        line-height:1.55;
    }
    /* ═══ MISC ═══ */
    @keyframes slideUp{
        from{
            opacity:0;
            transform:translateY(14px);
        }
        to{
            opacity:1;
            transform:none;
        }
    }
    .hidden{
        display:none!important;
    }
    .preview-fallback{
        padding:20px;
        text-align:center;
        color:var(--text-muted);
        font-size:13px;
    }
    .preview-fallback-icon{
        font-size:28px;
        margin-bottom:10px;
    }
    .print-fallback{
        text-align:center;
        padding:40px;
        color:var(--text-muted);
    }
    /* ═══ RIGHT: INVOICE PREVIEW PANEL ═══ */
    .preview-panel{
        position:sticky;
        top:82px;
        background:var(--surface);
        border-radius:var(--radius);
        border:1.5px solid var(--border);
        overflow:hidden;
        animation:slideUp .4s ease-out .2s both;
    }
    /* The actual invoice document */
    .invoice-doc{
        padding:28px 0 20px;
        overflow-y:auto;
        max-height:calc(100vh - 260px);
    }
    /* Invoice header section */
    .inv-doc-header{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        margin-bottom:28px;
        gap:16px;
    }
    .inv-doc-logo{
        display:flex;
        align-items:center;
        gap:10px;
    }
    .inv-doc-logo-mark{
        width:36px;
        height:36px;
        border-radius:8px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size: 16px;
        font-weight: 700;
        background: var(--primary-soft);
        color: var(--navy);
    }
    .inv-doc-brand{
        font-size:16px;
        font-weight:800;
        color:var(--navy);
        line-height:1.2;
    }
    .inv-doc-brand-sub{
        font-size:9px;
        font-weight:600;
        letter-spacing:1.5px;
        text-transform:uppercase;
        color:var(--text-muted);
    }
    .inv-doc-meta{
        text-align:right;
    }
    .inv-doc-title{
        font-family:var(--display);
        font-size:22px;
        font-weight:700;
        color:var(--navy);
        letter-spacing:-.3px;
        line-height:1;
    }
    .inv-doc-ref{
        font-family:var(--mono);
        font-size:12px;
        color:var(--text-muted);
        margin-top:4px;
    }
    .inv-doc-status-wrap{
        margin-top:8px;
    }
    .inv-doc-status-wrap .status-pill{
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 400;
        white-space: nowrap;
        background: #e5e4f2;
    }
    .inv-doc-status-wrap .status-pill.overdue{
        background: rgba(212, 71, 42, 0.09);
        border-color: rgba(212, 71, 42, 0.25);
        color: #d4472a;
    }
    .inv-doc-status-wrap .status-pill.paid{
        background: rgba(42, 158, 138, 0.10);
        border-color: rgba(42, 158, 138, 0.25);
        color: #1e7a6a;
    }
    .inv-doc-status-wrap .status-pill.pending{
        background: rgba(217, 119, 6, .1);
        color: #d97706;
    }
    .inv-doc-status-wrap .status-pill.void{
        background: rgba(212, 71, 42, 0.09);
        border-color: rgba(212, 71, 42, 0.25);
        color: #d4472a;
    }
    .paid-note {
        font-size: 10px;
        color: var(--success);
        margin-top: 4px;
        font-weight: 600;
    }
    /* Bill to / from */
    .inv-doc-parties{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
        margin-bottom:20px;
    }
    .inv-party-block{
        background:var(--surface-alt);
        border-radius:var(--radius-sm);
        padding:12px 14px;
    }
    .inv-party-label{
        font-size:9px;
        font-weight:800;
        letter-spacing:1.2px;
        text-transform:uppercase;
        color:var(--text-muted);
        margin-bottom:6px;
    }
    .inv-party-name{
        font-size:13px;
        font-weight:800;
        color:var(--navy);
        line-height:1.3;
    }
    .inv-party-detail{
        font-size:11px;
        font-weight:500;
        color:var(--text-muted);
        line-height:1.6;
        margin-top:2px;
    }
    /* Dates row */
    .inv-doc-dates{
        display:flex;
        gap:8px;
        margin-bottom:20px;
    }
    .inv-date-chip{
        flex:1;
        background:var(--surface-alt);
        border-radius:var(--radius-sm);
        padding:10px 12px;
    }
    .inv-date-chip-label{
        font-size:9px;
        font-weight:800;
        letter-spacing:1px;
        text-transform:uppercase;
        color:var(--text-muted);
        margin-bottom:3px;
    }
    .inv-date-chip-val{
        font-size:12.5px;
        font-weight:700;
        color:var(--navy);
    }
    /* Line items */
    .inv-items-table{
        width:100%;
        border-collapse:collapse;
        margin-bottom:16px;
    }
    .inv-items-table th{
        font-size:9px;
        font-weight:800;
        letter-spacing:1px;
        text-transform:uppercase;
        color:var(--text-muted);
        padding:7px 10px;
        text-align:left;
        background:var(--surface-alt);
        border-bottom:2px solid var(--border);
    }
    .inv-items-table th:last-child,.inv-items-table td:last-child{
        text-align:right;
    }
    .inv-items-table td{
        padding:10px 10px;
        font-size:12px;
        font-weight:500;
        color:var(--text);
        border-bottom:1px solid var(--border);
    }
    .inv-items-table tbody tr:last-child td{
        border-bottom:none;
    }
    .inv-items-table .item-name{
        font-weight:700;
        color:var(--navy);
    }
    .inv-items-table .item-desc{
        font-size:10.5px;
        color:var(--text-muted);
        margin-top:1px;
    }
    .inv-items-table .item-amount{
        font-weight:800;
        font-family:var(--mono);
    }
    /* Totals block */
    .inv-totals{
        margin-left:auto;
        width:220px;
        margin-bottom:20px;
    }
    .inv-total-row{
        display:flex;
        justify-content:space-between;
        font-size:12px;
        padding:5px 0;
        border-bottom:1px solid var(--border);
    }
    .inv-total-row:last-child{
        border-bottom:none;
        padding-top:8px;
        margin-top:4px;
    }
    .inv-total-row .lbl{
        color:var(--text-muted);
        font-weight:500;
    }
    .inv-total-row .val{
        font-weight:700;
        color:var(--navy);
        font-family:var(--mono);
    }
    .inv-total-row .val.green{
        color:var(--success);
    }
    .inv-total-row .val.red{
        color:var(--danger);
    }
    .inv-total-final{
        display:flex;
        justify-content:space-between;
        align-items:baseline;
        padding:10px 0 0;
        margin-top:4px;
        border-top:2px solid var(--navy);
    }
    .inv-total-final .lbl{
        font-size:13px;
        font-weight:800;
        color:var(--navy);
    }
    .inv-total-final .val{
        font-size:20px;
        font-weight:800;
        color:var(--navy);
        font-family:var(--mono);
    }
    /* Notes / bank */
    .inv-doc-footer{
        border-top:1px solid var(--border);
        padding-top:14px;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:14px;
    }
    .inv-footer-block-label{
        font-size:9px;
        font-weight:800;
        letter-spacing:1px;
        text-transform:uppercase;
        color:var(--text-muted);
        margin-bottom:5px;
    }
    .inv-footer-block-text{
        font-size:11px;
        font-weight:500;
        color:var(--text-muted);
        line-height:1.6;
    }
    .inv-footer-block-text strong{
        color:var(--navy);
        font-weight:700;
    }
    

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <!-- Summary Cards -->
        <div class="sec-label">
            Summary
        </div>
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-file-invoice-dollar d-flex"></i></div>
                    <div>
                        <div class="summary-count">42</div>
                        <div class="summary-title">Total Invoices</div>
                        <div class="summary-meta">This financial year</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-check d-flex"></i></div>
                    <div>
                        <div class="summary-count">£34,820</div>
                        <div class="summary-title">Total Collected</div>
                        <div class="summary-meta">39 invoices paid</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-clock d-flex"></i></div>
                    <div>
                        <div class="summary-count">£3,240</div>
                        <div class="summary-title">Awaiting Payment</div>
                        <div class="summary-meta summary-meta-up">Avg. 8 days old</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-triangle-warning d-flex"></i></div>
                    <div>
                        <div class="summary-count">£1,890</div>
                        <div class="summary-title">Overdue</div>
                        <div class="summary-meta summary-meta-up">3 invoices past due</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="controls-bar">
                    <div class="tab-group" id="tabGroup">
                        <button class="tab-btn inv-tab active" onclick="filterTab('all',this)">All <span class="count">47</span></button>
                        <button class="tab-btn inv-tab" onclick="filterTab('paid',this)">Paid <span class="count">39</span></button>
                        <button class="tab-btn inv-tab" onclick="filterTab('pending',this)">Pending <span class="count">5</span></button>
                        <button class="tab-btn inv-tab" onclick="filterTab('overdue',this)">Overdue <span class="count">3</span></button>
                        <button class="tab-btn inv-tab" onclick="filterTab('draft',this)">Draft <span class="count">2</span></button>
                        <button class="tab-btn inv-tab" onclick="filterTab('void',this)">Void <span class="count">1</span></button>
                    </div>
                    <div class="search-wrap">
                        <i class="fi fi-rr-search"></i>
                        <input class="search-input" id="listSearch" type="text" placeholder="Search by name, ref, session…" oninput="searchInvoices(this.value)">
                    </div>
                </div>
                <div class="data-card">
                    <div class="card-header card-header-events">
                        <div class="sec-label">All Invoices</div>
                        <div class="card-header-right">
                            <div class="table-toolbar">
                                <select class="t-filter-sel" onchange="filterType(this.value)">
                                    <option value="">All Types</option>
                                    <option value="host">Host Invoices</option>
                                    <option value="member">Member Invoices</option>
                                    <option value="platform">Platform Fees</option>
                                </select>
                                <select class="t-filter-sel" onchange="">
                                    <option>Mar 2026</option>
                                    <option>Feb 2026</option>
                                    <option>Jan 2026</option>
                                    <option>All Time</option>
                                </select>
                                <button class="btn-rc-trans-sm" onclick="showToast('Sorting by amount…')"><i class="fi fi-rr-sort"></i> Sort</button>
                            </div>
                        </div>
                    </div>
                    <!-- Bulk action bar (shown when items selected) -->
                    <div class="bulk-bar hidden" id="bulkBar">
                        <span class="bulk-count"><span id="bulkCount">0</span> selected</span>
                        <button class="btn-rc-light-sm">
                            <i class="fi fi-rr-paper-plane"></i> Send
                        </button>
                        <button class="btn-rc-light-sm">
                            <i class="fi fi-rr-check"></i> Mark Paid
                        </button>
                        <button class="btn-rc-light-sm">
                            <i class="fi fi-rr-ban"></i> Void
                        </button>
                        <button class="btn-rc-light-sm">
                            <i class="fi fi-rr-download"></i> Export
                        </button>
                        <button class="bulk-clear" onclick="clearBulk()">Clear selection <i class="fi fi-rr-cross"></i></button>
                    </div>
        
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0" id="invoiceListTable">
                                <thead>
                                    <tr style="width: 100%;">
                                        <th class="text-center" style="width: 4%;"></th>
                                        <th class="text-center" style="width: 14%;">Ref</th>
                                        <th style="width: 40%;">Host / Session</th>
                                        <th class="text-center" style="width: 12%;">Date</th>
                                        <th class="text-end" style="width: 10%;">Credit</th>
                                        <th class="text-center" style="width: 10%;">Status</th>
                                        <th class="text-center" style="width: 10%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="invoiceList">
                                    <tr class="inv-row" data-status="overdue" data-id="INV-2026-031" onclick="previewInvoice('INV-2026-031',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-031',this)" id="chk-INV-2026-031">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-031
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Layla Mostafa → Research Café</a>
                                            <div class="light-text mt-0">QRM Cohort 3 · Gross £1,540 − 30% fee · Net payout</div>
                                        </td>
                                        <td class="text-center">
                                            5 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£1,078.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge red">Overdue</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="overdue" data-id="INV-2026-024" onclick="previewInvoice('INV-2026-024',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-024',this)" id="chk-INV-2026-024">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-024
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Prof. James Osei → Research Café</a>
                                            <div class="light-text mt-0">Publishing in High-Impact Journals · Gross £1,260 − 30% fee</div>
                                        </td>
                                        <td class="text-center">
                                            18 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£882.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge red">Overdue</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="overdue" data-id="INV-2026-019" onclick="previewInvoice('INV-2026-019',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-019',this)" id="chk-INV-2026-019">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-024
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Nadia Rahman → Research Café</a>
                                            <div class="light-text mt-0">Academic Writing Fundamentals — Member session fee</div>
                                        </td>
                                        <td class="text-center">
                                            15 Feb 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£45.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge red">Overdue</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="pending" data-id="INV-2026-038" onclick="previewInvoice('INV-2026-038',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-038',this)" id="chk-INV-2026-038">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-019
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Tanvir Ahmed → Research Café</a>
                                            <div class="light-text mt-0">3rd Research Café Session · Gross £252 − 30% fee · Net payout</div>
                                        </td>
                                        <td class="text-center">
                                            10 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£176.40</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge orange">Pending</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="pending" data-id="INV-2026-041" onclick="previewInvoice('INV-2026-041',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-041',this)" id="chk-INV-2026-041">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-038
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Nour Al-Hassan → Research Café</a>
                                            <div class="light-text mt-0">Academic CV Workshop · Gross £330 − 30% fee · Net payout</div>
                                        </td>
                                        <td class="text-center">
                                            20 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£231.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge orange">Pending</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="pending" data-id="INV-2026-043" onclick="previewInvoice('INV-2026-043',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-043',this)" id="chk-INV-2026-043">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-041
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Sofia Reyes → Research Café</a>
                                            <div class="light-text mt-0">Grant Writing Bootcamp · Gross £560 − 30% fee · Net payout</div>
                                        </td>
                                        <td class="text-center">
                                            22 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£392.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge orange">Pending</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="paid" data-id="INV-2026-036" onclick="previewInvoice('INV-2026-036',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-036',this)" id="chk-INV-2026-036">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-043
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Tanvir Ahmed → Research Café</a>
                                            <div class="light-text mt-0">Academic Writing Fundamentals · Gross £540 − 30% fee</div>
                                        </td>
                                        <td class="text-center">
                                            15 Feb 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£378.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge green">Paid</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="paid" data-id="INV-2026-027" onclick="previewInvoice('INV-2026-027',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-027',this)" id="chk-INV-2026-027">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-036
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Amina Sow → Research Café</a>
                                            <div class="light-text mt-0">Data Visualisation Workshop · Gross £440 − 30% fee</div>
                                        </td>
                                        <td class="text-center">
                                            22 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£308.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge green">Paid</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="paid" data-id="INV-2026-021" onclick="previewInvoice('INV-2026-021',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-021',this)" id="chk-INV-2026-021">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-027
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Layla Mostafa → Research Café</a>
                                            <div class="light-text mt-0">QRM Cohort 2 · Gross £1,400 − 30% fee</div>
                                        </td>
                                        <td class="text-center">
                                            5 Mar 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£980.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge green">Paid</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row" data-status="draft" data-id="INV-2026-046" onclick="previewInvoice('INV-2026-046',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck('INV-2026-046',this)" id="chk-INV-2026-046">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-021
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Sofia Reyes → Research Café</a>
                                            <div class="light-text mt-0">Draft — Upcoming membership invoice</div>
                                        </td>
                                        <td class="text-center">
                                            Draft
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£120.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge">Draft</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="inv-row void" data-status="void" data-id="INV-2026-012" onclick="previewInvoice('INV-2026-012',this)">
                                        <td class="text-center">
                                            <div class="pq-check" onclick="event.stopPropagation();" id="chk-INV-2026-012">✓</div>
                                        </td>
                                        <td class="text-center">
                                            INV-2026-046
                                        </td>
                                        <td>
                                            <a href="javascript:void()" class="theme-bold hov_clr">Omar Faruk → Research Café</a>
                                            <div class="light-text mt-0">1st Research Café Session — Voided (duplicate)</div>
                                        </td>
                                        <td class="text-center">
                                            10 Jan 2026
                                        </td>
                                        <td class="text-end">
                                            <div class="amount-gen-bold">£21.00</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="gen-badge red">Void</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="javascript:void()" class="act-btn" title="Print">
                                                    <i class="fi fi-rr-print"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Process">
                                                    <i class="fi fi-rr-money-bill-wave"></i>
                                                </a>
                                                <a href="javascript:void()" class="act-btn" title="Void">
                                                    <i class="fi fi-rr-ban"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="pagination-bar">
                                <span class="pagination-info">
                                    <span>Showing <strong>11</strong> of <strong>47</strong> invoices</span>
                                </span>
        
                                <div class="pagination-controls">
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- RIGHT: Preview Panel -->
            <div class="col-lg-4 preview-panel" id="previewPanel">
                <div class="rc-card">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-preview"></i>
                        </div>
                        <span class="card-title-rc" id="previewTitle">Invoice Preview</span>
                        <div class="card-header-right" id="previewActions">
                            <button class="btn-edit" onclick="openCurrentPrint()"><i class="fi fi-rr-print fs-10"></i> Print</button>
                            <button class="btn-edit primary" id="prevMainBtn" onclick="showToast('Sending invoice…','success')"><i class="fi fi-rr-paper-plane fs-10"></i> Send</button>
                        </div>
                    </div>
                    <!-- Empty state -->
                    <div class="preview-empty" id="previewEmpty">
                    <div class="preview-empty-icon"><i class="fi fi-rr-file-invoice"></i></div>
                    <p>Select an invoice from the list to preview it here, or create a new one.</p>
                    </div>

                    <!-- Invoice document (hidden until selection) -->
                    <div class="invoice-doc hidden" id="invoiceDoc">
                    <!-- populated by JS -->
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ═══ PRINT OVERLAY ═══ -->
{{-- <div class="print-overlay" id="printOverlay" onclick="closePrintOverlay()">
    <div class="print-sheet" onclick="event.stopPropagation()">
        <div class="print-toolbar d-flex align-items-center justify-content-between">
        <div class="print-toolbar-title" id="printToolbarTitle">Invoice — INV-2026-031</div>
        <div class="print-toolbar-actions d-flex">
            <button class="print-btn close" onclick="closePrintOverlay()"><i class="fi fi-rr-cross fs-10"></i> Close</button>
            <button class="print-btn print" onclick="window.print()"><i class="fi fi-rr-print fs-10"></i> Print / PDF</button>
        </div>
        </div>
        <div class="print-body" id="printBody">
        <!-- populated by JS -->
        </div>
    </div>
</div> --}}
@endsection

@push('js')
<script>
// ═══ INVOICE DATA ═══
// Flow: Host invoices Research Café for services rendered.
// Gross session revenue is collected by the platform; the invoice
// shows gross earned, less the 30% platform fee, arriving at the
// net amount Research Café owes the host.
const RC = {
  name:'Research Café Ltd',
  id:'Company No. 12345678',
  address:'42 Knowledge Row, London EC1A 1BB',
  email:'finance@researchcafe.io',
  vat:'GB 123 456 789'
};

const invoices = {
  'INV-2026-031': {
    ref:'INV-2026-031', status:'overdue',
    // Host is the ISSUER
    from:{ name:'Dr. Layla Mostafa', id:'#HOST-0038', email:'l.mostafa@researchu.ac.uk', address:'Research University, London, UK', bank:{ name:'HSBC Business', sort:'40-12-34', account:'98076521', ref:'INV-2026-031' } },
    // Research Café is BILLED
    to: RC,
    issueDate:'5 Mar 2026', dueDate:'19 Mar 2026',
    session:'Qualitative Research Methods — Cohort 3',
    gross:1540.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Qualitative Research Methods — Cohort 3 · 20 attendees', qty:1, unit:1540.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-462.00, type:'deduction' }
    ],
    subtotal:1540.00, deduction:462.00, total:1078.00,
    notes:'This invoice is overdue. Please process the net payout of £1,078.00 to the host\'s registered bank account immediately. Reference this invoice number on all transfers.',
  },
  'INV-2026-024': {
    ref:'INV-2026-024', status:'overdue',
    from:{ name:'Prof. James Osei', id:'#HOST-0029', email:'j.osei@imperialresearch.ac.uk', address:'Imperial Research Centre, London, UK', bank:{ name:'Lloyds Business', sort:'30-94-12', account:'11223344', ref:'INV-2026-024' } },
    to: RC,
    issueDate:'18 Mar 2026', dueDate:'25 Mar 2026',
    session:'Publishing in High-Impact Journals',
    gross:1260.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Publishing in High-Impact Journals · 17 attendees', qty:1, unit:1260.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-378.00, type:'deduction' }
    ],
    subtotal:1260.00, deduction:378.00, total:882.00,
    notes:'Payment is overdue. Please transfer the net amount to the host\'s bank account. Any queries: j.osei@imperialresearch.ac.uk.',
  },
  'INV-2026-038': {
    ref:'INV-2026-038', status:'pending',
    from:{ name:'Dr. Tanvir Ahmed', id:'#HOST-0041', email:'t.ahmed@researchcafe.io', address:'Research Hub, Gulshan-1, Dhaka, Bangladesh', bank:{ name:'Barclays Business', sort:'20-44-53', account:'14882901', ref:'INV-2026-038' } },
    to: RC,
    issueDate:'10 Mar 2026', dueDate:'24 Mar 2026',
    session:'3rd Research Café Session',
    gross:252.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'3rd Research Café Session · 12 attendees', qty:1, unit:252.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-75.60, type:'deduction' }
    ],
    subtotal:252.00, deduction:75.60, total:176.40,
    notes:'Thank you for using Research Café. Please remit the net payout of £176.40 within the payment terms. Bank details provided below.',
  },
  'INV-2026-041': {
    ref:'INV-2026-041', status:'pending',
    from:{ name:'Nour Al-Hassan', id:'#HOST-0055', email:'n.alhassan@uni.ac.uk', address:'University of London, Bloomsbury, London, UK', bank:{ name:'NatWest Business', sort:'60-14-28', account:'33124488', ref:'INV-2026-041' } },
    to: RC,
    issueDate:'20 Mar 2026', dueDate:'3 Apr 2026',
    session:'Academic CV & Cover Letter Workshop',
    gross:330.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Academic CV & Cover Letter Workshop · 11 attendees', qty:1, unit:330.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-99.00, type:'deduction' }
    ],
    subtotal:330.00, deduction:99.00, total:231.00,
    notes:'Please process the net payout as per the hosting agreement. Payment within 14 days of issue date.',
  },
  'INV-2026-043': {
    ref:'INV-2026-043', status:'pending',
    from:{ name:'Sofia Reyes', id:'#HOST-0071', email:'s.reyes@grantwriters.co.uk', address:'14 Innovation Lane, Manchester M1 4BT', bank:{ name:'Monzo Business', sort:'04-00-26', account:'77654321', ref:'INV-2026-043' } },
    to: RC,
    issueDate:'22 Mar 2026', dueDate:'5 Apr 2026',
    session:'Grant Writing Essentials Bootcamp',
    gross:560.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Grant Writing Essentials Bootcamp · 14 attendees', qty:1, unit:560.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-168.00, type:'deduction' }
    ],
    subtotal:560.00, deduction:168.00, total:392.00,
    notes:'Net payout due within 14 days. Please reference this invoice number in the bank transfer.',
  },
  'INV-2026-036': {
    ref:'INV-2026-036', status:'paid',
    from:{ name:'Dr. Tanvir Ahmed', id:'#HOST-0041', email:'t.ahmed@researchcafe.io', address:'Research Hub, Gulshan-1, Dhaka, Bangladesh', bank:{ name:'Barclays Business', sort:'20-44-53', account:'14882901', ref:'INV-2026-036' } },
    to: RC,
    issueDate:'15 Feb 2026', dueDate:'1 Mar 2026',
    paidDate:'26 Feb 2026',
    session:'Academic Writing Fundamentals',
    gross:540.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Academic Writing Fundamentals · 18 attendees', qty:1, unit:540.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-162.00, type:'deduction' }
    ],
    subtotal:540.00, deduction:162.00, total:378.00,
    notes:'Payout confirmed and processed. Thank you for hosting with Research Café.',
  },
  'INV-2026-027': {
    ref:'INV-2026-027', status:'paid',
    from:{ name:'Dr. Amina Sow', id:'#HOST-0062', email:'a.sow@dataresearch.org', address:'Data Research Institute, Edinburgh EH1 2NG', bank:{ name:'Monzo Business', sort:'04-00-26', account:'22913344', ref:'INV-2026-027' } },
    to: RC,
    issueDate:'22 Mar 2026', dueDate:'5 Apr 2026',
    paidDate:'28 Mar 2026',
    session:'Data Visualisation for Researchers',
    gross:440.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Data Visualisation for Researchers · 14 attendees', qty:1, unit:440.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-132.00, type:'deduction' }
    ],
    subtotal:440.00, deduction:132.00, total:308.00,
    notes:'Payout processed. Thank you for hosting.',
  },
  'INV-2026-021': {
    ref:'INV-2026-021', status:'paid',
    from:{ name:'Dr. Layla Mostafa', id:'#HOST-0038', email:'l.mostafa@researchu.ac.uk', address:'Research University, London, UK', bank:{ name:'HSBC Business', sort:'40-12-34', account:'98076521', ref:'INV-2026-021' } },
    to: RC,
    issueDate:'5 Mar 2026', dueDate:'19 Mar 2026',
    paidDate:'12 Mar 2026',
    session:'Qualitative Research Methods — Cohort 2',
    gross:1400.00, feeRate:0.30,
    items:[
      { desc:'Session hosting services', detail:'Qualitative Research Methods — Cohort 2 · 20 attendees', qty:1, unit:1400.00, type:'gross' },
      { desc:'Platform fee deduction (30%)', detail:'Agreed commission retained by Research Café Ltd', qty:1, unit:-420.00, type:'deduction' }
    ],
    subtotal:1400.00, deduction:420.00, total:980.00,
    notes:'Payout processed. Thank you.',
  },
};

let currentInvId = null;

// ═══ PREVIEW ═══
function previewInvoice(id, rowEl) {
  currentInvId = id;
  document.querySelectorAll('.inv-row').forEach(r => r.classList.remove('active-preview'));
  rowEl.classList.add('active-preview');

  const data = invoices[id];
  document.getElementById('previewEmpty').classList.add('hidden');
  const doc = document.getElementById('invoiceDoc');
  doc.classList.remove('hidden');
  document.getElementById('previewTitle').textContent = 'Preview — ' + id;

  // Update main action button based on status
  const mainBtn = document.getElementById('prevMainBtn');
  if (!data) {
    doc.innerHTML = buildGenericPreview(id);
    return;
  }
  if (data.status === 'paid') {
    mainBtn.className = 'btn-edit'; mainBtn.innerHTML = '<i class="fi fi-rr-download fs-10"></i> Receipt';
    mainBtn.onclick = () => showToast('Downloading receipt…','success');
  } else if (data.status === 'overdue' || data.status === 'pending') {
    mainBtn.className = 'btn-edit'; mainBtn.innerHTML = '<i class="fi fi-rr-money-bill-wave fs-10"></i> Process Payout';
    mainBtn.onclick = () => showToast('Processing payout to ' + data.from.name + '…','success');
  } else {
    mainBtn.className = 'prev-btn primary'; mainBtn.innerHTML = '<i class="fi fi-rr-check fs-10"></i> Approve';
    mainBtn.onclick = () => showToast('Invoice approved.','success');
  }

  doc.innerHTML = buildPreviewHTML(data);
}

function buildPreviewHTML(d) {
  const itemRows = d.items.map(it => {
    const isDeduction = it.type === 'deduction';
    const amtStr = isDeduction
      ? `<span class="txt-danger font-mono-bold">− £${Math.abs(it.unit).toFixed(2)}</span>`
      : `<span class="font-mono-bold">£${it.unit.toFixed(2)}</span>`;
    return `
    <tr>
      <td><div class="item-name ${isDeduction?'txt-danger':''}">${it.desc}</div><div class="item-desc">${it.detail||''}</div></td>
      <td class="txt-center">${it.qty}</td>
      <td class="txt-right">${isDeduction ? `<span class="txt-danger">−30%</span>` : `£${it.unit.toFixed(2)}`}</td>
      <td class="txt-right">${amtStr}</td>
    </tr>`;
  }).join('');

  const feeRate = Math.round((d.feeRate||0.30)*100);

  return `
    <!-- Header: host logo/name top-left, INVOICE word top-right -->
    <div class="inv-doc-header">
      <div class="inv-doc-logo">
        <div class="inv-doc-logo-mark logo-mark-gold fs-12">${d.from.name.split(' ').map(w=>w[0]).slice(0,2).join('')}</div>
        <div>
          <div class="inv-doc-brand">${d.from.name}</div>
          <div class="inv-doc-brand-sub">${d.from.id} · Session Host</div>
        </div>
      </div>
      <div class="inv-doc-meta">
        <div class="inv-doc-title">Invoice</div>
        <div class="inv-doc-ref">${d.ref}</div>
        <div class="inv-doc-status-wrap"><span class="status-pill ${d.status}">${d.status}</span></div>
        ${d.paidDate?`<div class="paid-note">Paid on ${d.paidDate}</div>`:''}
      </div>
    </div>

    <!-- Parties: host (from) on left, RC (to) on right -->
    <div class="inv-doc-parties">
      <div class="inv-party-block">
        <div class="inv-party-label">Issued By (Host)</div>
        <div class="inv-party-name">${d.from.name}</div>
        <div class="inv-party-detail">${d.from.id}<br>${d.from.email}<br>${d.from.address}</div>
      </div>
      <div class="inv-party-block party-block-highlight">
        <div class="inv-party-label party-label-primary">Billed To (Platform)</div>
        <div class="inv-party-name">${d.to.name}</div>
        <div class="inv-party-detail">${d.to.id}<br>${d.to.email}<br>${d.to.address}<br>VAT: ${d.to.vat}</div>
      </div>
    </div>

    <!-- Dates + session -->
    <div class="inv-doc-dates">
      <div class="inv-date-chip"><div class="inv-date-chip-label">Issue Date</div><div class="inv-date-chip-val">${d.issueDate}</div></div>
      <div class="inv-date-chip"><div class="inv-date-chip-label">Due Date</div><div class="inv-date-chip-val ${d.status==='overdue'?'txt-danger':'txt-navy'}">${d.dueDate}</div></div>
      <div class="inv-date-chip"><div class="inv-date-chip-label">Session</div><div class="inv-date-chip-val fs-11">${d.session}</div></div>
    </div>

    <!-- Line items -->
    <table class="inv-items-table">
      <thead><tr><th>Description</th><th class="txt-center">Qty</th><th class="txt-right">Rate</th><th class="txt-right">Amount</th></tr></thead>
      <tbody>${itemRows}</tbody>
    </table>

    <!-- Totals: gross, deduction, net -->
    <div class="flex-end">
      <div class="inv-totals">
        <div class="inv-total-row">
          <span class="lbl">Gross session revenue</span>
          <span class="val">£${d.subtotal.toFixed(2)}</span>
        </div>
        <div class="inv-total-row">
          <span class="lbl txt-danger">Platform fee (${feeRate}%)</span>
          <span class="val red">− £${d.deduction.toFixed(2)}</span>
        </div>
        <div class="inv-total-final">
          <span class="lbl">Net Payout Due</span>
          <span class="val txt-success">£${d.total.toFixed(2)}</span>
        </div>
      </div>
    </div>

    <!-- Footer: notes + host bank details -->
    <div class="inv-doc-footer">
      <div>
        <div class="inv-footer-block-label">Notes</div>
        <div class="inv-footer-block-text">${d.notes}</div>
      </div>
      <div>
        <div class="inv-footer-block-label">Pay To (Host Bank Details)</div>
        <div class="inv-footer-block-text">
          <strong>${d.from.bank.name}</strong><br>
          Sort Code: <strong>${d.from.bank.sort}</strong><br>
          Account: <strong>${d.from.bank.account}</strong><br>
          Reference: <strong>${d.from.bank.ref}</strong>
        </div>
      </div>
    </div>`;
}

function buildGenericPreview(id) {
  return `<div class="preview-fallback">
    <div class="preview-fallback-icon"><i class="fi fi-rr-file-invoice"></i></div>
    <strong class="txt-navy">${id}</strong><br>Full preview not available for this invoice.
  </div>`;
}

// ═══ PRINT OVERLAY ═══
function openCurrentPrint() { if (currentInvId) openPrintOverlay(currentInvId); }

function openPrintOverlay(id) {
  const data = invoices[id];
  document.getElementById('printToolbarTitle').textContent = 'Invoice — ' + id;
  const body = document.getElementById('printBody');
  if (!data) { body.innerHTML = `<p class="print-fallback">Print preview not available.</p>`; }
  else { body.innerHTML = buildPrintHTML(data); }
  document.getElementById('printOverlay').classList.add('open');
}

function closePrintOverlay() { document.getElementById('printOverlay').classList.remove('open'); }

function buildPrintHTML(d) {
  const feeRate = Math.round((d.feeRate||0.30)*100);
  const initials = d.from.name.split(' ').map(w=>w[0]).slice(0,2).join('');

  const itemRows = d.items.map(it => {
    const isDeduction = it.type === 'deduction';
    return `
    <tr>
      <td>
        <div class="td-name ${isDeduction?'txt-danger':''}">${it.desc}</div>
        <div class="td-desc">${it.detail||''}</div>
      </td>
      <td class="txt-center">${it.qty}</td>
      <td class="txt-right">${isDeduction ? `<span class="txt-danger">−${feeRate}%</span>` : `£${it.unit.toFixed(2)}`}</td>
      <td class="${isDeduction?'txt-danger':''}">
        ${isDeduction ? `− £${Math.abs(it.unit).toFixed(2)}` : `£${it.unit.toFixed(2)}`}
      </td>
    </tr>`;
  }).join('');

  return `
    <!-- Print header: host brand on left, INVOICE on right -->
    <div class="pd-header">
      <div class="pd-brand">
        <div class="pd-logo-mark logo-mark-gold fs-15">${initials}</div>
        <div>
          <div class="pd-brand-name">${d.from.name}</div>
          <div class="pd-brand-addr">${d.from.id} · Session Host<br>${d.from.address}<br>${d.from.email}</div>
        </div>
      </div>
      <div class="pd-inv-meta">
        <div class="pd-inv-word">Invoice</div>
        <div class="pd-inv-ref">${d.ref}</div>
        <div class="pd-inv-status"><span class="status-pill ${d.status}">${d.status}</span></div>
        ${d.paidDate?`<div class="stamp-wrap"><div class="pd-stamp"><div class="pd-stamp-inner">PAID</div></div></div>`:''}
      </div>
    </div>

    <div class="pd-rule"></div>

    <!-- Parties: host issued-by left, RC billed-to right -->
    <div class="pd-parties">
      <div>
        <div class="pd-party-label">Issued By (Host)</div>
        <div class="pd-party-name">${d.from.name}</div>
        <div class="pd-party-detail">${d.from.id}<br>${d.from.email}<br>${d.from.address}</div>
      </div>
      <div class="pd-party-block-highlight">
        <div class="pd-party-label party-label-primary">Billed To (Platform)</div>
        <div class="pd-party-name">${d.to.name}</div>
        <div class="pd-party-detail">${d.to.id}<br>${d.to.email}<br>${d.to.address}<br>VAT: ${d.to.vat}</div>
      </div>
    </div>

    <!-- Dates -->
    <div class="pd-dates-row">
      <div class="pd-date-box"><div class="pd-date-label">Issue Date</div><div class="pd-date-val">${d.issueDate}</div></div>
      <div class="pd-date-box"><div class="pd-date-label">Due Date</div><div class="pd-date-val ${d.status==='overdue'?'txt-danger':'txt-navy'}">${d.dueDate}</div></div>
      ${d.paidDate?`<div class="pd-date-box"><div class="pd-date-label">Date Paid</div><div class="pd-date-val txt-success">${d.paidDate}</div></div>`:''}
    </div>

    <!-- Line items -->
    <table class="pd-table">
      <thead><tr><th>Description</th><th class="txt-center">Qty</th><th class="txt-right">Rate</th><th class="txt-right">Amount</th></tr></thead>
      <tbody>${itemRows}</tbody>
    </table>

    <!-- Totals -->
    <div class="flex-end">
      <div class="pd-totals">
        <div class="pd-total-row"><span class="lbl">Gross session revenue</span><span class="val">£${d.subtotal.toFixed(2)}</span></div>
        <div class="pd-total-row"><span class="lbl txt-danger">Platform fee (${feeRate}%)</span><span class="val txt-danger">− £${d.deduction.toFixed(2)}</span></div>
        <div class="pd-total-final"><span class="lbl">Net Payout Due</span><span class="val txt-success">£${d.total.toFixed(2)}</span></div>
      </div>
    </div>

    <!-- Footer: notes + host's bank details for RC to pay into -->
    <div class="pd-footer">
      <div>
        <div class="pd-footer-label">Notes</div>
        <div class="pd-footer-text">${d.notes}</div>
      </div>
      <div>
        <div class="pd-footer-label">Pay To — Host Bank Details</div>
        <div class="pd-footer-text">
          <strong>${d.from.bank.name}</strong><br>
          Sort Code: <strong>${d.from.bank.sort}</strong><br>
          Account No: <strong>${d.from.bank.account}</strong><br>
          Reference: <strong>${d.from.bank.ref}</strong>
        </div>
      </div>
    </div>`;
}

// ═══ FILTER / SEARCH ═══
function filterTab(status, btn) {
  document.querySelectorAll('.inv-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.inv-row').forEach(r => {
    r.style.display = (status === 'all' || r.dataset.status === status) ? '' : 'none';
  });
}

function searchInvoices(q) {
  q = q.toLowerCase();
  document.querySelectorAll('.inv-row').forEach(r => {
    r.style.display = (!q || r.textContent.toLowerCase().includes(q)) ? '' : 'none';
  });
}

function filterType(type) { showToast('Filtering by ' + (type||'all') + '…'); }

// ═══ BULK SELECTION ═══
const bulkSelected = new Set();

function toggleCheck(id, el) {
  if (bulkSelected.has(id)) { bulkSelected.delete(id); el.classList.remove('checked'); }
  else { bulkSelected.add(id); el.classList.add('checked'); }
  const bar = document.getElementById('bulkBar');
  document.getElementById('bulkCount').textContent = bulkSelected.size;
  bar.classList.toggle('hidden', bulkSelected.size === 0);
}

function clearBulk() {
  bulkSelected.forEach(id => { const c = document.getElementById('chk-'+id); if(c) c.classList.remove('checked'); });
  bulkSelected.clear();
  document.getElementById('bulkBar').classList.add('hidden');
}

function markBulkPaid() {
  bulkSelected.forEach(id => markRowPaid(id));
  clearBulk();
}

function markRowPaid(id) {
  const row = document.querySelector(`[data-id="${id}"]`);
  if (!row) return;
  row.dataset.status = 'paid';
  const pill = row.querySelector('.status-pill');
  if (pill) { pill.className = 'status-pill paid'; pill.innerHTML = '⬤ Paid'; }
  const amt = row.querySelector('.inv-amount');
  if (amt) { amt.classList.remove('red'); }
  showToast(`Invoice ${id} marked as paid.`, 'success');
}

// ═══ NEW INVOICE MODAL ═══
function openNewInvoiceModal() { document.getElementById('newInvModal').classList.add('open'); }
function closeNewInvModal()    { document.getElementById('newInvModal').classList.remove('open'); }

function addLineItem() {
  const tbody = document.getElementById('lineItemsBody');
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><input class="li-input" placeholder="Description" oninput="recalcTotal()"/></td>
    <td><input class="li-input li-qty" type="number" value="1" min="1" oninput="recalcTotal()"/></td>
    <td><input class="li-input li-price" type="number" placeholder="0.00" oninput="recalcTotal()"/></td>
    <td class="li-total li-total-cell">£0.00</td>
    <td><button class="li-del-btn" onclick="removeLineItem(this)" type="button">×</button></td>`;
  tbody.appendChild(tr);
}

function removeLineItem(btn) {
  btn.closest('tr').remove();
  recalcTotal();
}

function recalcTotal() {
  let total = 0;
  document.querySelectorAll('#lineItemsBody tr').forEach(tr => {
    const qty = parseFloat(tr.querySelector('input[type="number"]')?.value) || 0;
    const price = parseFloat(tr.querySelector('.li-price')?.value) || 0;
    const lineTotal = qty * price;
    const totalCell = tr.querySelector('.li-total');
    if (totalCell) totalCell.textContent = '£' + lineTotal.toFixed(2);
    total += lineTotal;
  });
  document.getElementById('modalTotal').textContent = '£' + total.toFixed(2);
}

function saveDraft()      { closeNewInvModal(); showToast('Invoice saved as draft.'); }
function createAndSend()  { closeNewInvModal(); showToast('Invoice created and sent successfully!','success'); }

// ═══ TOAST ═══
function showToast(msg, type) {
  const wrap = document.getElementById('toastWrap');
  const t = document.createElement('div');
  t.className = 'toast-msg' + (type ? ' ' + type : '');
  t.textContent = msg;
  wrap.appendChild(t);
  setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),320); }, 3500);
}
</script>
@endpush