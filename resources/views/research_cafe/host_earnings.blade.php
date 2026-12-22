@extends('research_cafe.layouts.master')
@push('title') Host Earnings @endpush
@push('css')
<style>
.hero .hero-sub .fi {
    font-size: .8rem;
    margin-right: 4px;
    top: 2px;
    position: relative;
}
.hero .hero-sub .bold {
    font-weight: 500;
}
.hero .hero-stats {
    flex-flow: wrap;
    justify-content: right;
}
.hero .stat-card {
    min-width: 12.5rem;
}
.hero .stat-card.workshop {
    background: var(--success-soft);
}
.hero .stat-card.workshop * {
    color: var(--success);
}
.hero .stat-card.course {
    background: var(--accent-soft);
}
.hero .stat-card.course * {
    color: var(--accent-c);
}
.hero .stat-card.consultation {
    background: #e8b48f61;
}
.hero .stat-card.consultation * {
    color: #a14f13;
}
/* ── EARNINGS BREAKDOWN CARD ── */
.earn-breakdown {
	position: relative;
	overflow: hidden;
}
.earn-breakdown .eb-inner {
	position: relative;
	z-index: 1;
}
.earn-breakdown .eb-inner .eb-top {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	margin-bottom: 16px;
	flex-wrap: wrap;
	gap: 16px;
}
.earn-breakdown .eb-inner .eb-top .eb-label {
	font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .9px;
    color: var(--text-muted);
    margin-bottom: 10px;
}
.earn-breakdown .eb-inner .eb-top .eb-gross {
	font-size: 42px;
	font-weight: 800;
	line-height: 1;
	letter-spacing: -1px;
}
.earn-breakdown .eb-inner .eb-top .eb-gross sup {
	font-size: 22px;
	font-weight: 700;
	vertical-align: super;
	letter-spacing: 0;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: flex-end;
    width: 19rem;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner {
    display: flex;
    width: 100%;
    height: 100%;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner .part {
    width: 50%;
    padding: 10px 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner .part:first-child {
    border-right: 1px solid var(--border);
    background: #e3ffc8;
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner .part:last-child {
    background: #f9eddd;
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner .part .stat-value {
	font-size: 19px;
    font-weight: 800;
    color: var(--navy);
    line-height: 1;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .inner .part .stat-label {
	font-size: 11px;
    font-weight: 600;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--text-muted);
}
.earn-breakdown .eb-inner .eb-bottom{
    padding: 14px 16px;
    border-radius: 10px;
    background: rgb(244 242 251);
}
.earn-breakdown .eb-inner .year {
	font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .9px;
    color: var(--text-muted);
    margin-bottom: 10px;
}
.earn-breakdown .eb-inner .eb-split-row {
	display: flex;
	gap: 16px;
	flex-wrap: wrap;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell {
	flex: 1;
	min-width: 120px;
	padding: 14px 16px;
	border-radius: 10px;
	/* background: rgba(255, 255, 255, .07); */
	border: 1px solid #afaad64a;
    background: #fff;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--text-muted);
	margin-bottom: 4px;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val {
	font-size: 20px;
	font-weight: 600;
	line-height: 1;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.theme {
	color: #50519e;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.green {
	color: #2e9e61;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.orange {
	color: #d97706;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.red {
	color: #e43f52;
}

/* ── SEC LABEL ACTIONS ── */
.sec-label {
	position: relative;
}
.sec-label .sec-label-actions {
	margin-left: auto;
	display: flex;
	gap: 8px;
	align-items: center;
    position: absolute;
    right: 0;
    background: #fff;
}
/* ── CHART PANEL ── */
.chart-wrap {
	position: relative;
	height: 240px;
}
.sec-label .sec-label-actions .chart-legend {
	display: flex;
	gap: 14px;
	align-items: center;
	flex-wrap: wrap;
}
.sec-label .sec-label-actions .chart-legend .legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
}
.sec-label .sec-label-actions .chart-legend .legend-dot {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	flex-shrink: 0;
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot-course {
	background: var(--accent-c);
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot-consultation {
	background: #b76b34bf;
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot-workshop {
	background: var(--success);
}
.data-card .card-header {
    padding-bottom: 32px;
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
    font-weight: 500;
    border: none;
    border-radius: var(--radius-sm);
    padding: 8px 16px 8px 12px;
    background: var(--surface-alt);
    color: #5a5780;
    outline: none;
    cursor: pointer;
}
.data-card .card-header .counter{
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    position: absolute;
    top: 3.25rem;
}
.data-card .card-header .counter .item {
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
}
.data-card .card-header .counter .item .fi {
    top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.data-card .card-header .counter .item .count {
    background: #fff;
    border-radius: 10px;
    padding: 0 6px;
    margin-left: 4px;
    color: #50519e;
}
/* ── EMPTY / NOTICE BANNERS ── */
.notice-banner {
    border-radius: var(--radius-sm);
    padding: 12px 14px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 16px 20px;
}
.notice-banner.warn {
    background: var(--warning-soft);
    border-left: 3px solid var(--warning);
}
.notice-banner.info {
    background: var(--primary-soft);
    border-left: 3px solid var(--primary);
}
.notice-banner.success {
    background: var(--success-soft);
    border-left: 3px solid var(--success);
}
.notice-banner--no-bottom {
    margin-bottom: 0;
}
.notice-banner .notice-icon {
    font-size: 14px;
    flex-shrink: 0;
    margin-top: 2px;
}
.notice-banner.warn .notice-icon {
    color: var(--warning);
}
.notice-banner.info .notice-icon {
    color: var(--primary);
}
.notice-banner.success .notice-icon {
    color: var(--success);
}
.notice-banner .notice-text {
    font-size: 13px;
    font-weight: 300;
    color: var(--navy);
    line-height: 1.5;
}
.notice-banner .notice-text strong {
    font-weight: 500;
}
.data-card .table-card .gen-badge.consultation {
    background: #e8b48f61;
    color: #a14f13;
}
.data-card .table-card .gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
}
.data-card .table-card .gen-badge.course {
    background: var(--accent-soft);
    color: var(--accent-c);
}
.data-card .table-card .box-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--primary-soft);
    display: flex;
    justify-content: center;
    color: var(--primary);
    flex-shrink: 0;
    font-size: 14px;
    line-height: 32px;
}
.data-card .table-card .box-icon.completed {
    background: rgba(42, 158, 138, 0.10);
    color: #1e7a6a;
}
.data-card .table-card .box-icon.cancelled {
    background: #fbeeec;
    color: #d4472a;
}
.data-card .table-card .box-icon.upcoming {
    background: rgba(217, 119, 6, .1);
    color: #d97706;
}
.data-card .table-card .box-icon.ongoing {
    background: var(--primary-soft);
    color: var(--primary);
}
/* ── PAYOUT TIMELINE ── */
.payout-list {
    padding: 4px 0;
}
.payout-list .payout-item {
    display: flex;
    gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    align-items: flex-start;
}
.payout-list .payout-item:last-child {
    border-bottom: none;
}
.payout-list .payout-item .payout-status-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
    padding-top: 2px;
}
.payout-list .payout-item .payout-status-col .payout-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 3px;
}
.payout-list .payout-item .payout-status-col .payout-dot.paid {
    background: var(--success);
    box-shadow: 0 0 0 3px rgba(46, 158, 97, .2);
}
.payout-list .payout-item .payout-status-col .payout-dot.processing {
    background: var(--primary);
    box-shadow: 0 0 0 3px rgba(91, 91, 214, .2);
    animation: pulse 2s infinite;
}
.payout-list .payout-item .payout-status-col .payout-dot.scheduled {
    background: var(--warning);
    box-shadow: 0 0 0 3px rgba(201, 122, 16, .2);
}
.payout-list .payout-item .payout-status-col .payout-dot.pending {
    background: var(--border);
}
.payout-list .payout-item .payout-status-col .payout-line {
    width: 2px;
    flex: 1;
    border-radius: 2px;
    min-height: 24px;
}
.payout-list .payout-item .payout-status-col .payout-line.paid {
    background: var(--success-soft);
}
.payout-list .payout-item .payout-status-col .payout-line.active {
    background: linear-gradient(180deg, var(--primary-soft), transparent);
}
.payout-list .payout-item .payout-status-col .payout-line.dashed {
    background: repeating-linear-gradient(180deg, var(--border) 0, var(--border) 4px, transparent 4px, transparent 8px);
}
.payout-list .payout-item .payout-body {
    flex: 1;
}
.payout-list .payout-item .payout-amount-col {
    text-align: right;
    flex-shrink: 0;
}
/* ── DONUT CHART CONTAINER ── */
.donut-wrap {
	position: relative;
	width: 120px;
	height: 120px;
	margin: 0 auto 4px;
}
.donut-wrap .donut-center {
	position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);
	text-align: center;
}
.donut-wrap .donut-center .donut-center-val {
	font-size: 20px;
	font-weight: 800;
	color: var(--navy);
	line-height: 1;
}
.donut-wrap .donut-center .donut-center-lbl {
	font-size: 9px;
	font-weight: 700;
	letter-spacing: .8px;
	text-transform: uppercase;
	color: var(--text-muted);
}
.donut-legend {
	display: flex;
	flex-direction: column;
	gap: 6px;
}
.donut-legend .donut-legend-item {
	display: flex;
	align-items: center;
	justify-content: space-between;
	font-size: 11.5px;
}
.donut-legend .donut-legend-item .donut-legend-label {
	display: flex;
	align-items: center;
	gap: 7px;
	font-weight: 500;
	color: var(--text);
}
.donut-legend .donut-legend-item .donut-legend-label .donut-legend-dot {
	width: 8px;
	height: 8px;
	border-radius: 2px;
	flex-shrink: 0;
}
.donut-legend .donut-legend-item .donut-legend-label .donut-legend-dot-course {
	background: var(--accent-c);
}
.donut-legend .donut-legend-item .donut-legend-label .donut-legend-dot-consultaion {
	background: #b76b34bf;
}
.donut-legend .donut-legend-item .donut-legend-label .donut-legend-dot-workshop {
	background: var(--success);
}
.donut-legend .donut-legend-item .donut-legend-val {
	font-weight: 600;
	color: var(--navy);
}
.donut-legend .donut-legend-item .donut-legend-val .donut-legend-pct {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
}
/* ── MINI STAT GRID ── */
.mini-stat-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 4px;
	margin-bottom: 16px;
}
.mini-stat-grid .mini-stat {
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	padding: 8px;
}
.mini-stat-grid .mini-stat .mini-stat-val {
	font-size: 16px;
	font-weight: 600;
	color: var(--navy);
	line-height: 1;
	display: block;
}
.mini-stat-grid .mini-stat .mini-stat-lbl {
	font-size: 9px;
	font-weight: 600;
	letter-spacing: .8px;
	text-transform: uppercase;
	color: var(--text-muted);
	display: block;
	margin-top: 5px;
}
.mini-stat-grid .mini-stat .mini-stat-delta {
	font-size: 10px;
	font-weight: 400;
	color: var(--success);
	display: flex;
	align-items: center;
	gap: 3px;
	margin-top: 3px;
}
.mini-stat-grid .mini-stat .mini-stat-delta.down {
	color: var(--accent);
}

.print-overlay{
    position:fixed;
    inset:0;
    background:rgba(30,27,58,.55);
    z-index:1000;
    display:none;
    align-items:flex-start;
    justify-content:center;
    padding:40px 20px;
    overflow-y:auto;
}
.print-overlay.open{
    display:flex;
}
.print-sheet{
    background:#fff;
    width:100%;
    max-width:760px;
    border-radius:var(--radius);
    overflow:hidden;
}
.print-toolbar{
    padding:14px 20px;
    border-bottom:1px solid var(--border);
    background:var(--surface-alt);
}
.print-toolbar-title{
    font-size:13px;
    font-weight:700;
    color:var(--navy);
}
.print-btn{
    font-size:12px;
    font-weight:600;
    border:none;
    border-radius:var(--radius-sm);
    padding:7px 14px;
    margin-left:8px;
    cursor:pointer;
}
.print-btn.close{
    background:var(--surface);
    color:var(--text-muted);
    border:1px solid var(--border);
}
.print-btn.print{
    background:var(--primary);
    color:#fff;
}
.print-body{
    padding:28px;
}
@media print{
    /* body-এর সরাসরি চাইল্ডদের মধ্যে শুধু কনটেন্ট সেকশনটা রাখো, বাকি সব (header/footer/modal) হাইড */
    body{
        background: #fff !important;
    }
    body > *:not(.section.blur_profile){
        display:none !important;
    }
    .section.blur_profile{
        padding:0 !important;
        margin:0 !important;
        min-height:auto !important;
    }
    .section.blur_profile > .container{
        padding:0 !important;
        margin:0 !important;
        max-width:none !important;
    }
    /* container-এর ভেতরে যা কিছু আছে, print-overlay ছাড়া সব হাইড */
    .section.blur_profile > .container > *:not(.print-overlay){
        display:none !important;
    }
    .print-overlay{
        display:flex !important;
        position:static !important;
        height:auto !important;
        max-height:none !important;
        overflow:visible !important;
        background:#fff !important;
        padding:0 !important;
    }
    .print-toolbar{
        display:none !important;
    }
    .print-sheet{
        width:100% !important;
        max-width:none !important;
        border-radius:0 !important;
        box-shadow:none !important;
    }
    .print-body{
        padding:0 !important;
    }
}
/* invoice-doc styles (needed since buildPreviewHTML renders these classes) */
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
    font-size:16px;
    font-weight:700;
    background:var(--primary-soft);
    color:var(--navy);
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
    display:inline-flex;
    align-items:center;
    padding:3px 10px;
    border-radius:4px;
    font-size:12px;
    font-weight:400;
    white-space:nowrap;
    background:#e5e4f2;
}
.inv-doc-status-wrap .status-pill.overdue,.inv-doc-status-wrap .status-pill.void{
    background:rgba(212,71,42,.09);
    border-color:rgba(212,71,42,.25);
    color:#d4472a;
}
.inv-doc-status-wrap .status-pill.paid{
    background:rgba(42,158,138,.10);
    border-color:rgba(42,158,138,.25);
    color:#1e7a6a;
}
.inv-doc-status-wrap .status-pill.pending{
    background:rgba(217,119,6,.1);
    color:#d97706;
}
.paid-note{
    font-size:10px;
    color:var(--success);
    margin-top:4px;
    font-weight:600;
}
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

.bank-details .sec-label .btn-rc-light-sm{
    position: absolute;
    right: 0;
}
.bank-details .info-row {
    padding: 9px 0;
    border-right: 1px solid var(--border);
}
.bank-details .col-md-4:last-child .info-row {
    border-right: none;
}
.bank-details .info-row:last-of-type {
    border-bottom: none;
    padding-bottom: 0;
}
.bank-details .info-row .info-key {
    font-size: 10px;
    font-weight: 600;
    color: #5a5780;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 2px;
}
.bank-details .info-row .info-val {
    font-size: 13px;
    font-weight: 400;
    color: var(--navy);
    line-height: 1.4;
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
                                <div class="sec-eyebrow">Overview</div>
                                <h1>Your Earning Summary</h1>
                                <p class="hero-sub mb-0">You've earned <span class="bold">£1,820</span> this year across <span class="bold">14 sessions</span>.</p>
                                <p class="hero-sub mb-0"><i class="fi fi-rr-duration me-2"></i><span class="bold">2 workshop sessions</span> delivered, payment awaiting</p>
                                <p class="hero-sub"><i class="fi fi-rr-duration me-2"></i><span class="bold">10 consultations</span> delivered, payment awaiting</p>
                            </div>
                            <div class="col-md-8">
                                <div class="hero-stats">
                                    <div class="stat-card workshop">
                                        <div class="stat-value">10</div>
                                        <div class="stat-label">Workshops delivered</div>
                                    </div>
                                    <div class="stat-card course">
                                        <div class="stat-value">10</div>
                                        <div class="stat-label">Courses delivered</div>
                                    </div>
                                    <div class="stat-card consultation">
                                        <div class="stat-value">100</div>
                                        <div class="stat-label">Consultations delivered</div>
                                    </div>
                                    <div class="stat-card workshop">
                                        <div class="stat-value">£500</div>
                                        <div class="stat-label">Workshop earnings</div>
                                    </div>
                                    <div class="stat-card course">
                                        <div class="stat-value">£750</div>
                                        <div class="stat-label">Course earnings</div>
                                    </div>
                                    <div class="stat-card consultation">
                                        <div class="stat-value">£1300</div>
                                        <div class="stat-label">Consultaion earnings</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="row g-4 align-items-start">
                    <div class="col-lg-8 col-xl-9">
                        <!-- ── DARK BREAKDOWN CARD ── -->
                        <div class="rc-card earn-breakdown mb-4">
                            <div class="eb-inner">
                                <div class="eb-top">
                                    <div>
                                        <div class="eb-label">Total — Across 14 sessions</div>
                                        <div class="eb-gross"><sup>£</sup>2,600</div>
                                    </div>
                                    <div class="eb-split-right">
                                        <div class="eb-label mb-1">Remuneration Model</div>
                                        <div class="inner">
                                            <div class="part">
                                                <div class="stat-value"> 0%</div>
                                                <div class="stat-label">Your Share</div>
                                            </div>
                                            <div class="part">
                                                <div class="stat-value"> 0%</div>
                                                <div class="stat-label">Platform Share</div>
                                            </div>
                                        </div>
                                        {{-- <div class="eb-split-label">Platform split</div>
                                        <div class="eb-split-ratio">70 / 30</div>
                                        <div class="eb-split-sub">Host / Platform</div> --}}
                                    </div>
                                </div>
                                <div class="eb-bottom">
                                    <div class="year">2026</div>
                                    <div class="eb-split-row">
                                        <div class="eb-split-cell">
                                            <div class="eb-split-cell-label">Your Earning</div>
                                            <div class="eb-split-cell-val theme">£1,820</div>
                                        </div>
                                        <div class="eb-split-cell">
                                            <div class="eb-split-cell-label">Paid</div>
                                            <div class="eb-split-cell-val green">£780</div>
                                        </div>
                                        <div class="eb-split-cell">
                                            <div class="eb-split-cell-label">Payment In Process</div>
                                            <div class="eb-split-cell-val orange">£1,248</div>
                                        </div>
                                        <div class="eb-split-cell">
                                            <div class="eb-split-cell-label">Due</div>
                                            <div class="eb-split-cell-val red">£238</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ── EARNINGS CHART ── -->
                        <div class="rc-card">
                            <div class="sec-label">
                                Monthly Earnings Trend
                                <div class="sec-label-actions">
                                    <div class="chart-legend">
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot-course"></div>
                                            Course
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot-consultation"></div>
                                            Consultaion
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot-workshop"></div>
                                            Workshop
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-wrap">
                                <canvas id="earningsChart"></canvas>
                            </div>
                        </div>
                        
                        {{-- <div class="rc-card mt-4">
                            <div class="sec-label">
                                Payout History & Schedule
                            </div>
                            <div class="payout-list">
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot scheduled"></div>
                                        <div class="payout-line dashed"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Next payout — scheduled</div>
                                        <div class="light-text">Bank transfer to account ···4521. Includes earnings from 2 completed sessions after platform fee deduction.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-calendar"></i>
                                                1 Apr 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge orange">Scheduled</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£238.00</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot processing"></div>
                                        <div class="payout-line active"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout in processing</div>
                                        <div class="light-text">Intro to Academic Writing earnings being verified. Expected to reach your account within 2–3 working days.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                Est. 28 Mar 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge dark-blue">Processing</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£210.00</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot paid"></div>
                                        <div class="payout-line paid"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout sent — 3rd Research Café</div>
                                        <div class="light-text">Payment cleared. Reference: RC-2026-0310.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-check"></i>
                                                14 Mar 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge green">Paid</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£176.40</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot paid"></div>
                                        <div class="payout-line paid"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout sent — Academic Writing Fundamentals</div>
                                        <div class="light-text">Course earnings transferred. Reference: RC-2026-0215.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-check"></i>
                                                19 Feb 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge green">Paid</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£378.00</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot paid"></div>
                                        <div class="payout-line paid"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout sent — Academic CV &amp; Cover Letter</div>
                                        <div class="light-text">Workshop earnings transferred. Reference: RC-2026-0128.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-check"></i>
                                                1 Feb 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge green">Paid</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£192.50</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot paid"></div>
                                        <div class="payout-line paid"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout sent — 2nd Research Café Session</div>
                                        <div class="light-text">Event earnings cleared. Reference: RC-2026-0110.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-check"></i>
                                                14 Jan 2026
                                            </span>
                                        </div>
                                        <span class="gen-badge green">Paid</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£132.30</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                                <div class="payout-item">
                                    <div class="payout-status-col">
                                        <div class="payout-dot paid"></div>
                                    </div>
                                    <div class="payout-body">
                                        <div class="bold-line-sm">Payout sent — Qualitative Research Methods</div>
                                        <div class="light-text">Course earnings transferred. Reference: RC-2025-1220.</div>
                                        <div class="icon-text d-inline-block me-2">
                                            <span class="item">
                                                <i class="fi fi-rr-check"></i>
                                                26 Dec 2025
                                            </span>
                                        </div>
                                        <span class="gen-badge green">Paid</span>
                                    </div>
                                    <div class="payout-amount-col">
                                        <div class="bold-line">£294.00</div>
                                        <div class="light-text">Your share</div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    <div class="col-lg-4 col-xl-3">
                        <div class="rc-card mb-4">
                            <div class="sec-label">Revenue by Session Type</div>
                            <div class="donut-wrap">
                                <canvas id="donutChart"></canvas>
                                <div class="donut-center">
                                    <div class="donut-center-val">£2,600</div>
                                    <div class="donut-center-lbl">Total Gross</div>
                                </div>
                            </div>
                            <div class="donut-legend">
                                <div class="donut-legend-item">
                                    <div class="donut-legend-label"><div class="donut-legend-dot donut-legend-dot-course"></div> Course</div>
                                    <div class="donut-legend-val">£756 <span class="donut-legend-pct">(29%)</span></div>
                                </div>
                                <div class="donut-legend-item">
                                    <div class="donut-legend-label"><div class="donut-legend-dot donut-legend-dot-consultaion"></div> Consultation</div>
                                    <div class="donut-legend-val">£1,260 <span class="donut-legend-pct">(48%)</span></div>
                                </div>
                                <div class="donut-legend-item">
                                    <div class="donut-legend-label"><div class="donut-legend-dot donut-legend-dot-workshop"></div> Workshops</div>
                                    <div class="donut-legend-val">£584 <span class="donut-legend-pct">(22%)</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card">
                            <div class="sec-label">This Month's Snapshot</div>
                            <div class="mini-stat-grid">
                                <div class="mini-stat">
                                    <span class="mini-stat-val">£700</span>
                                    <span class="mini-stat-lbl">Course</span>
                                    <div class="mini-stat-delta">20 Sessions</div>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-stat-val">£490</span>
                                    <span class="mini-stat-lbl">Workshop</span>
                                    <div class="mini-stat-delta">25 Sessions</div>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-stat-val">3</span>
                                    <span class="mini-stat-lbl">Sessions</span>
                                    <div class="mini-stat-delta">Consultation</div>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-stat-val">£233</span>
                                    <span class="mini-stat-lbl">Total Earning</span>
                                    <div class="mini-stat-delta">↑ From last month</div>
                                </div>
                            </div>
                            <div class="notice-banner success notice-banner--no-bottom mx-0">
                                <i class="fi fi-rr-trophy notice-icon"></i>
                                <div class="notice-text"><strong>Best month yet!</strong> March 2026 is your highest-grossing month.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-xl-12">
                        <div class="rc-card bank-details">
                            <div class="sec-label">
                                Bank Details
                                <button type="button" class="btn btn-rc-light-sm add-bank">Add</button>
                            </div>
                            <div class="add-bank-form">
                                <div class="row">
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="bank_name">Bank Name</label>
                                        <input type="text" class="form-control" name="bank_name" value="" placeholder="Bank Name" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="bank_address">Bank Address</label>
                                        <input type="text" class="form-control" name="bank_address" value="" placeholder="Bank Address" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="beneficiary_name">Beneficiary Name</label>
                                        <input type="text" class="form-control" name="beneficiary_name" value="" placeholder="Beneficiary Name" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="account_number">Account Number</label>
                                        <input type="text" class="form-control" name="account_number" value="" placeholder="Account Number" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="sort_code">Sort Code</label>
                                        <input type="text" class="form-control" name="sort_code" value="" placeholder="Sort Code" autocomplete="off">
                                    </div>
                                    <div class="col-md-4 form-group mb-3">
                                        <label class="form-label" for="iban_number">IBAN Number</label>
                                        <input type="text" class="form-control" name="iban_number" value="" placeholder="IBAN Number" autocomplete="off">
                                    </div>
                                    <div class="col-md-12 form-group text-end">
                                        <button type="button" class="btn gen_btn_cl add-bank-form-close">
                                            <i class="fi fi-rr-cross"></i>
                                        </button>
                                        <button class="btn gen_btn">Save</button>
                                    </div>
                                </div>
                            </div>
                            <div class="bank-info">
                                {{-- <div class="row">
                                    <div class="col-md-4">
                                        <div class="info-row">
                                            <div class="info-key">Beneficiary Name</div>
                                            <div class="info-val">John Doe</div>
                                        </div>
                                        <div class="info-row">
                                            <div class="info-key">IBAN Number</div>
                                            <div class="info-val">5264</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-row">
                                            <div class="info-key">Account Number</div>
                                            <div class="info-val">805-5565-25201</div>
                                        </div>
                                        <div class="info-row">
                                            <div class="info-key">Sort Code</div>
                                            <div class="info-val">40-12-34</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-row">
                                            <div class="info-key">Bank Name</div>
                                            <div class="info-val">HSBC Business</div>
                                        </div>
                                        <div class="info-row">
                                            <div class="info-key">Bank Address</div>
                                            <div class="info-val">91 Gell Street, Sheffield S3 7QT United Kingdom.</div>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="text-danger mt-2">No bank details available</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-xl-12">
                        <div class="data-card">
                            <div class="card-header card-header-events">
                                <div class="sec-label">Session Earnings Breakdown</div>
                                <div class="card-header-right">
                                    <div class="table-toolbar">
                                        <input type="text" class="t-filter-sel date_range" name="date_range" placeholder="Select date range" autocomplete="off">
                                        <select class="t-filter-sel" onchange="filterTable(this.value)">
                                            <option value="all">All Types</option>
                                            <option value="consultation">Consultation</option>
                                            <option value="course">Courses</option>
                                            <option value="workshop">Workshops</option>
                                        </select>
                                        <select class="t-filter-sel">
                                            <option>All Statuses</option>
                                            <option>Paid</option>
                                            <option>Pending</option>
                                            <option>Processing</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="counter">
                                    <div class="item">
                                        <i class="fi fi-rr-check d-flex fi-2"></i>
                                        Completed
                                        <span class="count">3</span>
                                    </div>
                                    <div class="item">
                                        <i class="fi fi-rr-ban d-flex fi-2"></i>
                                        Cancelled
                                        <span class="count">1</span>
                                    </div>
                                    <div class="item">
                                        Total Amount
                                        <span class="count">£5525</span>
                                    </div>
                                </div>
                            </div>
                            <div class="notice-banner warn">
                                <i class="fi fi-rr-triangle-warning notice-icon"></i>
                                <div class="notice-text">
                                    <strong>2 sessions have pending payouts.</strong> 
                                    Attendance must be marked before payouts can be processed.
                                </div>
                            </div>
                            <div class="table-card">
                                <div class="table-responsive">
                                    <table class="table mb-0" id="earningsTable">
                                        <thead>
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th style="width: 30%;">Session</th>
                                                <th style="width: 15%;">Date</th>
                                                <th class="text-center">Attendee</th>
                                                <th class="text-end">Gross</th>
                                                <th class="text-end">Your Share (70%)</th>
                                                <th class="text-center">Invoice</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr data-type="consultation">
                                                <td>
                                                    <div class="box-icon completed" data-tooltip="Completed">
                                                        <i class="fi fi-rr-check"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">3rd Research Café Session</a>
                                                    <span class="gen-badge consultation mt-1">Consultation</span>
                                                </td>
                                                <td>
                                                    10 Mar 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">12</td>
                                                <td class="text-end">£252</td>
                                                <td class="text-end">
                                                    £176.40
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="javascript:void()" onclick="openPrintOverlay(this)" data-invoice='{"ref":"INV-2026-031","status":"paid","from":{"name":"Dr. Layla Mostafa","id":"#HOST-0038","email":"l.mostafa@researchu.ac.uk","address":"Research University, London, UK","bank":{"name":"HSBC Business","sort":"40-12-34","account":"98076521","ref":"INV-2026-031"}},"to":{"name":"Research Café Ltd","id":"Company No. 12345678","address":"42 Knowledge Row, London EC1A 1BB","email":"finance@researchcafe.io","vat":"GB 123 456 789"},"issueDate":"5 Mar 2026","dueDate":"19 Mar 2026","paidDate":"25 Feb 2026","session":"3rd Research Café Session","feeRate":0.30,"items":[{"desc":"Session hosting services","detail":"3rd Research Café Session · 12 attendees","qty":1,"unit":252.00,"type":"gross"},{"desc":"Platform fee deduction (30%)","detail":"Agreed commission retained by Research Café Ltd","qty":1,"unit":-75.60,"type":"deduction"}],"subtotal":252.00,"deduction":75.60,"total":176.40,"notes":"Payout confirmed and processed."}' class="act-btn" title="Invoice">
                                                            <i class="fi fi-rr-file-invoice-dollar"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge green">Paid</span>
                                                    <div class="light-text">25 Feb 2026</div>
                                                </td>
                                            </tr>
                                            <tr data-type="course">
                                                <td>
                                                    <div class="box-icon completed" data-tooltip="Completed">
                                                        <i class="fi fi-rr-check"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">Academic Writing Fundamentals</a>
                                                    <span class="gen-badge course mt-1">Course</span>
                                                </td>
                                                <td>
                                                    15 Feb 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">18</td>
                                                <td class="text-end">£540</td>
                                                <td class="text-end">
                                                    £378.00
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="{{ url('host-invoice-details') }}" class="act-btn" title="Invoice Details">
                                                            <i class="fi fi-rr-file-invoice-dollar"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge green">Paid</span>
                                                    <div class="light-text">25 Feb 2026</div>
                                                </td>
                                            </tr>
                                            <tr data-type="workshop">
                                                <td>
                                                    <div class="box-icon cancelled" data-tooltip="Cancelled">
                                                        <i class="fi fi-rr-ban"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">Academic CV &amp; Cover Letter</a>
                                                    <span class="gen-badge workshop mt-1">Workshop</span>
                                                </td>
                                                <td>
                                                    28 Jan 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">11</td>
                                                <td class="text-end">£275</td>
                                                <td class="text-end">
                                                    £192.50
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    —
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge green">Paid</span>
                                                    <div class="light-text">25 Feb 2026</div>
                                                </td>
                                            </tr>
                                            <tr data-type="consultation">
                                                <td>
                                                    <div class="box-icon completed" data-tooltip="Completed">
                                                        <i class="fi fi-rr-check"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">2nd Research Café Session</a>
                                                    <span class="gen-badge consultation mt-1">Consultation</span>
                                                </td>
                                                <td>
                                                    10 Jan 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">9</td>
                                                <td class="text-end">£189</td>
                                                <td class="text-end">
                                                    £132.30
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="javascript:void()" class="act-btn" title="Invoice">
                                                            <i class="fi fi-rr-file-invoice-dollar"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge green">Paid</span>
                                                    <div class="light-text">25 Feb 2026</div>
                                                </td>
                                            </tr>
                                            <tr data-type="course">
                                                <td>
                                                    <div class="box-icon upcoming" data-tooltip="Upcoming">
                                                        <i class="fi fi-rr-calendar-clock"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">Qualitative Research Methods</a>
                                                    <span class="gen-badge course mt-1">Course</span>
                                                </td>
                                                <td>
                                                    20 Dec 2025 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">14</td>
                                                <td class="text-end">£420</td>
                                                <td class="text-end">
                                                    £294.00
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    —
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge green">Paid</span>
                                                    <div class="light-text">25 Feb 2026</div>
                                                </td>
                                            </tr>
                                            <tr data-type="consultation">
                                                <td>
                                                    <div class="box-icon ongoing" data-tooltip="Ongoing">
                                                        <i class="fi fi-rr-rotate-left"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">Intro to Academic Writing</a>
                                                    <span class="gen-badge consultation mt-1">Consultation</span>
                                                </td>
                                                <td>
                                                    22 Mar 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">10</td>
                                                <td class="text-end">£300</td>
                                                <td class="text-end">
                                                    £210.00
                                                    <div class="light-text mt-1">15%</div>
                                                    <div class="gen-badge mt-1">15% Bonus</div>
                                                </td>
                                                <td class="text-center">
                                                    —
                                                </td>
                                                <td class="text-center">
                                                    <span class="gen-badge dark-blue">Processing</span>
                                                </td>
                                            </tr>
                                            <tr data-type="consultation">
                                                <td>
                                                    <div class="box-icon ongoing" data-tooltip="Ongoing">
                                                        <i class="fi fi-rr-rotate-left"></i>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="bold-line-sm hov_clr d-block">Open Research Night</a>
                                                    <span class="gen-badge consultation mt-1">Consultation</span>
                                                </td>
                                                <td>
                                                    28 Apr 2026 <br>
                                                    <span class="light-text">11 AM - 12 PM <span class="mx-1">&bull;</span> 1 hr</span>
                                                </td>
                                                <td class="text-center">3</td>
                                                <td class="text-end">—</td>
                                                <td class="text-end">—</td>
                                                <td class="text-center">—</td>
                                                <td class="text-center">
                                                    <span class="gen-badge orange">Pending</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="pagination-bar">
                                        <span class="pagination-info">
                                            <span>Showing 7 sessions</span>
                                        </span>

                                        <div class="pagination-controls">
                                            <button type="button" class="btn-rc-light">
                                                <i class="fi fi-rr-download me-2"></i>
                                                Export Table
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ PRINT OVERLAY ═══ -->
<div class="print-overlay" id="printOverlay" onclick="closePrintOverlay()">
    <div class="print-sheet" onclick="event.stopPropagation()">
        <div class="print-toolbar d-flex align-items-center justify-content-between">
            <div class="print-toolbar-title" id="printToolbarTitle">Invoice</div>
            <div class="print-toolbar-actions d-flex">
                <button class="print-btn close" onclick="closePrintOverlay()"><i class="fi fi-rr-cross fs-10"></i> Close</button>
                <button class="print-btn print" onclick="window.print()"><i class="fi fi-rr-print fs-10"></i> Print / PDF</button>
            </div>
        </div>
        <div class="print-body" id="printBody">
            <!-- populated by JS -->
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>

$(".add-bank-form").hide();
$(".add-bank").click(function () {
    $(".bank-info").slideToggle(300);
    $(".add-bank-form").slideToggle(300);
});
$(".add-bank-form-close").click(function () {
    $(".add-bank-form").slideUp(300);
    $(".bank-info").slideToggle(300);
});

function openPrintOverlay(btn) {
    const data = JSON.parse(btn.dataset.invoice);
    document.getElementById('printToolbarTitle').textContent = 'Invoice — ' + data.ref;
    document.getElementById('printBody').innerHTML = buildPreviewHTML(data);
    document.getElementById('printOverlay').classList.add('open');
}

function closePrintOverlay() {
    document.getElementById('printOverlay').classList.remove('open');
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
            <td class="txt-right">${isDeduction ? `<span class="txt-danger">−${Math.round((d.feeRate||0.30)*100)}%</span>` : `£${it.unit.toFixed(2)}`}</td>
            <td class="txt-right">${amtStr}</td>
        </tr>`;
    }).join('');

    const feeRate = Math.round((d.feeRate||0.30)*100);

    return `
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

        <div class="inv-doc-dates">
            <div class="inv-date-chip"><div class="inv-date-chip-label">Issue Date</div><div class="inv-date-chip-val">${d.issueDate}</div></div>
            <div class="inv-date-chip"><div class="inv-date-chip-label">Due Date</div><div class="inv-date-chip-val ${d.status==='overdue'?'txt-danger':'txt-navy'}">${d.dueDate}</div></div>
            <div class="inv-date-chip"><div class="inv-date-chip-label">Session</div><div class="inv-date-chip-val fs-11">${d.session}</div></div>
        </div>

        <table class="inv-items-table">
            <thead><tr><th>Description</th><th class="txt-center">Qty</th><th class="txt-right">Rate</th><th class="txt-right">Amount</th></tr></thead>
            <tbody>${itemRows}</tbody>
        </table>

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

$(document).ready(function () { 
    $(".date_range").flatpickr({
        mode: "range",
        dateFormat: 'd-m-Y',
        allowInput: false
    });
});
// ── PERIOD TOGGLE ──
function setPeriod(period, btn) {
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    showToast('Loading ' + btn.textContent + ' data…');
}

// ── TABLE FILTER ──
function filterTable(type) {
    const rows = document.querySelectorAll('#earningsTable tbody tr');
    rows.forEach(row => {
        row.style.display = (type === 'all' || row.dataset.type === type) ? '' : 'none';
    });
}

// ── TOAST ──
function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type === 'success' ? ' success' : '');
    t.innerHTML = (type === 'success' ? '✓ ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),320); }, 3000);
}

// ── EARNINGS BAR CHART ──
const ctx = document.getElementById('earningsChart').getContext('2d');
const earningsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
        datasets: [
        {
            label: 'Course',
            data: [320, 410, 580, 460, 580, 700],
            backgroundColor: '#fdecea',
            borderColor: '#c43e0e',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        },
        {
            label: 'Consultation',
            data: [224, 287, 406, 322, 406, 490],
            backgroundColor: '#e8b48f61',
            borderColor: '#b76b34bf',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        },
        {
            label: 'Workshop',
            data: [96, 123, 174, 138, 174, 210],
            backgroundColor: '#e4f7ee',
            borderColor: '#2e9e61',
            borderWidth: 1.5,
            borderRadius: 6,
            borderSkipped: false,
        }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1e1b3a',
            titleFont: { family: "'Assistant', sans-serif", size: 12, weight: '700' },
            bodyFont:  { family: "'Assistant', sans-serif", size: 12 },
            padding: 10,
            cornerRadius: 8,
            callbacks: {
            label: ctx => ' ' + ctx.dataset.label + ': £' + ctx.parsed.y
            }
        }
        },
        scales: {
        x: {
            grid: { display: false },
            ticks: { font: { family: "'Assistant', sans-serif", size: 11, weight: '600' }, color: '#7a779a' }
        },
        y: {
            grid: { color: 'rgba(224,220,242,0.6)', drawBorder: false },
            ticks: {
            font: { family: "'Assistant', sans-serif", size: 11 }, color: '#7a779a',
            callback: v => '£' + v
            }
        }
        }
    }
});

// ── DONUT CHART ──
const dctx = document.getElementById('donutChart').getContext('2d');
new Chart(dctx, {
    type: 'doughnut',
    data: {
        labels: ['Course', 'Consultation', 'Workshops'],
        datasets: [{
        data: [756, 1260, 584],
        backgroundColor: ['#c43e0e', '#b76b34bf', '#2e9e61'],
        borderColor: '#ffffff',
        borderWidth: 3,
        hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1e1b3a',
            titleFont: { family: "'Assistant', sans-serif", size: 12, weight: '700' },
            bodyFont:  { family: "'Assistant', sans-serif", size: 12 },
            padding: 10,
            cornerRadius: 8,
            callbacks: { label: ctx => ' £' + ctx.parsed + ' (' + Math.round(ctx.parsed / 2600 * 100) + '%)' }
        }
        }
    }
});

// ── ANIMATE PROGRESS BAR ON LOAD ──
window.addEventListener('load', () => {
    const fill = document.querySelector('.eb-progress-fill');
    if (fill) { fill.style.width = '0'; setTimeout(() => { fill.style.width = '86.9%'; }, 300); }
});
</script>
@endpush