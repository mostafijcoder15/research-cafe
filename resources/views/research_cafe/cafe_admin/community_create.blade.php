@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Create Community @endpush
@push('css')
<style>
.gen-badge.country {
    background: var(--primary-soft);
    color: var(--primary);
}
.gen-badge.campus {
    background: var(--accent-soft);
    color: var(--accent);
}
/* ── TYPE CARDS ── */
.type-card {
	border-radius: var(--radius);
	border: 2px solid var(--border);
	background: var(--surface);
	padding: 20px 22px;
	cursor: pointer;
	transition: all .18s;
	position: relative;
	overflow: hidden;
	height: 100%;
}
.type-card:hover {
	border-color: #d2cde5;
}
.type-card.active[data-target="countryForm"] {
    border-color: var(--primary);
    background: var(--primary-soft);
}
.type-card.active[data-target="campusForm"] {
    border-color: var(--accent);
    background: var(--accent-soft);
}
.type-card .type-stripe {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 3px;
}
.type-card .type-check {
	position: absolute;
	top: 14px;
	right: 14px;
	width: 22px;
	height: 22px;
	border-radius: 50%;
	display: none;
	align-items: center;
	justify-content: center;
	font-size: 10px;
	color: #fff;
    text-align: center;
    line-height: 22px;
}
.type-card.active .type-check {
	display: block;
}
.type-card .type-check-country {
	background: var(--primary);
}
.type-card .type-check-campus {
	background: var(--accent);
}
.type-card .type-icon {
	font-size: 26px;
	margin: 10px 0;
}
.type-card .type-icon .fi {
	font-size: 26px;
}
.type-card .type-name {
	font-size: 15px;
	font-weight: 800;
	color: var(--navy);
	margin-bottom: 4px;
}
.type-card .type-desc {
	font-size: 13px;
	color: var(--text-mid);
	line-height: 1.6;
}
/* ── EMPTY STATE ── */
.empty-state {
	text-align: center;
	padding: 40px 20px;
	color: var(--text-muted);
}
.empty-state .empty-state-ic {
	font-size: 32px;
	color: var(--text-faint);
	margin-bottom: 12px;
}
.empty-state .empty-state-t {
	font-size: 15px;
	font-weight: 700;
	color: var(--text-muted);
	margin-bottom: 4px;
}
/* ── FORM SECTIONS ── */
.fsec {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 16px;
}
.fsec .fsec-head {
	padding: 16px 22px;
	border-bottom: 1px solid var(--border);
	display: flex;
	align-items: center;
	gap: 12px;
}
.fsec .fsec-head .fsec-num {
	width: 26px;
	height: 26px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 12px;
	font-weight: 800;
	color: #fff;
	flex-shrink: 0;
    background: var(--primary);
}
.fsec .fsec-head .fsec-head-icon {
    color: var(--primary);
    font-size: 20px;
    flex-shrink: 0;
    margin-top: 5px;
}
.fsec .fsec-head .fsec-title {
	font-size: 15px;
	font-weight: 700;
	color: var(--navy);
}
.fsec .fsec-head .fsec-sub {
	font-size: 12.5px;
    color: var(--text-muted);
    margin-top: 3px;
    font-weight: 500;
}
.fsec .fsec-body {
	padding: 20px 22px;
}

/* ── FIELDS ── */
.field-hint {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 4px;
}

/* ── INPUTS ── */
.inp {
	font-family: var(--font);
	width: 100%;
	font-size: 14px;
	color: var(--text);
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 9px 13px;
	outline: none;
	transition: border .15s, box-shadow .15s;
	appearance: none;
	-webkit-appearance: none;
	font-weight: 500;
}

.inp:focus {
	border-color: var(--primary);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}

.inp.orange:focus {
	border-color: var(--accent);
	box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.08);
}

.inp::placeholder {
	color: var(--text-faint);
}

textarea.inp {
	resize: vertical;
	min-height: 80px;
	line-height: 1.65;
}

select.inp {
	cursor: pointer;
	padding-right: 32px;
	background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%237a779a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
	background-repeat: no-repeat;
	background-position: right 12px center;
}

/* ── AUDIENCE TOGGLES ── */
.aud-card {
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 11px 12px;
	cursor: pointer;
	transition: all .16s;
	display: flex;
	align-items: center;
	gap: 9px;
	user-select: none;
	height: 100%;
}

.aud-card:hover {
	border-color: var(--border);
	background: var(--surface-alt);
}

.aud-card.sel-i {
	background: var(--surface-alt);
}

.aud-card.sel-o {
	border-color: var(--accent);
	background: var(--accent-soft);
}

.aud-ic {
	width: 32px;
	height: 32px;
	border-radius: var(--radius-sm);
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	background: var(--primary-soft);
}

.aud-ic .fi {
	font-size: 15px;
	color: var(--text-muted);
}


.aud-nm {
	font-size: 12px;
	font-weight: 700;
	color: var(--navy);
	line-height: 1.3;
}

.aud-sub {
	font-size: 10px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 500;
}

.aud-check {
	margin-left: auto;
	width: 18px;
	height: 18px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 9px;
	font-weight: 800;
	color: #fff;
	flex-shrink: 0;
	opacity: 0;
	transition: opacity .15s;
	background: var(--primary)
}

.aud-card.sel-i .aud-check,
.aud-card.sel-o .aud-check {
	opacity: 1;
}

.aud-tags {
	display: flex;
	flex-wrap: wrap;
	gap: 6px;
	margin-top: 10px;
	min-height: 20px;
}

.atag {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	font-size: 11px;
	font-weight: 700;
	padding: 3px 10px;
	border-radius: 20px;
}

.atag-i {
	background: var(--primary-soft);
	color: var(--primary);
}

.atag-o {
	background: var(--accent-soft);
	color: var(--accent);
}

/* ── MEMBER SEARCH ── */
.msearch-wrap {
	position: relative;
}

.msearch-box {
	display: flex;
	align-items: center;
	gap: 8px;
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 8px 13px;
	transition: border .15s, box-shadow .15s;
}

.msearch-box:focus-within {
	border-color: var(--primary);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}

.msearch-box.orange:focus-within {
	border-color: var(--accent);
	box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.08);
}

.msearch-box .fi {
	color: var(--text-faint);
	font-size: 14px;
	flex-shrink: 0;
}

.msearch-inp {
	font-family: var(--font);
	font-size: 13px;
	font-weight: 500;
	color: var(--text);
	background: none;
	border: none;
	outline: none;
	flex: 1;
	min-width: 0;
}

.msearch-inp::placeholder {
	color: var(--text-faint);
}

.msearch-dropdown {
	position: absolute;
	top: calc(100% + 4px);
	left: 0;
	right: 0;
	background: var(--surface);
	border: 1.5px solid var(--border);
	border-radius: var(--radius);
	box-shadow: var(--shadow-float);
	z-index: 50;
	overflow: hidden;
	display: none;
	max-height: 240px;
	overflow-y: auto;
}

.msearch-dropdown.open {
	display: block;
}

.mopt {
	display: flex;
	align-items: center;
	gap: 11px;
	padding: 10px 14px;
	cursor: pointer;
	transition: background .12s;
	border-bottom: 1px solid var(--border);
}

.mopt:last-child {
	border-bottom: none;
}

.mopt:hover {
	background: var(--surface-alt);
}

.mopt.disabled {
	opacity: .35;
	cursor: not-allowed;
	pointer-events: none;
}

.mopt-av {
	width: 32px;
	height: 32px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: 800;
	color: #fff;
	flex-shrink: 0;
}

.mopt-nm {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}

.mopt-sub {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
}

.mopt-badge {
	margin-left: auto;
	font-size: 10px;
	font-weight: 700;
	padding: 2px 7px;
	border-radius: 10px;
	flex-shrink: 0;
}

.mno-results {
	padding: 14px;
	text-align: center;
	font-size: 13px;
	color: var(--text-faint);
}

.msel-card {
	display: flex;
	align-items: center;
	gap: 11px;
	padding: 10px 13px;
	border-radius: var(--radius-sm);
	margin-top: 8px;
}

.msel-card-i {
	background: var(--primary-soft);
	border: 1px solid rgba(91, 91, 214, 0.2);
}

.msel-card-o {
	background: var(--accent-soft);
	border: 1px solid rgba(192, 57, 43, 0.15);
}

.msel-nm {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}

.msel-sub {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
}

.msel-clear {
	margin-left: auto;
	background: none;
	border: none;
	font-size: 18px;
	color: var(--text-faint);
	cursor: pointer;
	padding: 2px 4px;
	border-radius: 4px;
	transition: color .12s;
	line-height: 1;
}

.msel-clear:hover {
	color: var(--accent);
}

/* ── SIDEBAR ── */
.sb-card {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 14px;
}

.sc-head {
	padding: 13px 16px;
	border-bottom: 1px solid var(--border);
	font-size: 11px;
	font-weight: 800;
	color: var(--navy);
	display: flex;
	align-items: center;
	gap: 8px;
	text-transform: uppercase;
	letter-spacing: 0.8px;
}

.sc-head .fi {
	color: var(--primary);
	font-size: 14px;
}

.sc-body {
	padding: 14px 16px;
}

/* Preview */
.preview-comm {
	border-radius: var(--radius-sm);
	overflow: hidden;
	border: 1px solid var(--border);
}

.preview-stripe {
	height: 4px;
}

.preview-inner {
	padding: 14px;
	background: var(--surface-alt);
}

.preview-flag {
	font-size: 22px;
	margin-bottom: 8px;
}

.preview-nm {
	font-size: 14px;
	font-weight: 800;
	color: var(--navy);
	margin-bottom: 3px;
}

.preview-loc {
	font-size: 11px;
	color: var(--text-muted);
	margin-bottom: 8px;
	display: flex;
	align-items: center;
	gap: 4px;
	font-weight: 500;
}

.preview-loc .fi {
	font-size: 10px;
	color: var(--accent);
}

.preview-desc {
	font-size: 12px;
	color: var(--text-mid);
	line-height: 1.6;
	margin-bottom: 8px;
}

.preview-tags {
	display: flex;
	flex-wrap: wrap;
	gap: 5px;
}

.ptag {
	font-size: 10px;
	font-weight: 700;
	padding: 3px 9px;
	border-radius: 20px;
}

.preview-aud {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

/* Checklist */
.checklist {
	list-style: none;
	padding: 0;
	margin: 0;
}
.checklist .cl-item {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 12px;
	font-weight: 500;
	color: var(--text-muted);
	padding: 5px 0;
	border-bottom: 1px solid var(--border);
}
.checklist .cl-item:last-child {
	border-bottom: none;
}
.checklist .cl-item .cl-dot {
	width: 18px;
	height: 18px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	background: var(--surface-alt);
}
.checklist .cl-item.cl-done .cl-dot {
	background: var(--success-soft);
	color: var(--success);
}
.checklist .cl-item.cl-done .cl-text {
	color: var(--navy);
	font-weight: 600;
}
.checklist .cl-item .cl-dot .fi {
	font-size: 8px;
}
.cl-summary {
	margin-top: 12px;
	padding: 10px 12px;
	border-radius: var(--radius-sm);
	font-size: 12px;
	font-weight: 700;
	text-align: center;
	background: var(--surface-alt); 
	color: var(--text-muted);
}

.aud-check .fi {
	font-size: 7px;
}

.selected-aud{
	display: flex;
    flex-wrap: wrap;
    gap: 7px;
}



.inp-welcome {
	min-height: 72px;
}





/* Tips */
.tip-row {
	display: flex;
	gap: 10px;
	padding-bottom: 10px;
	border-bottom: 1px solid var(--border);
	margin-bottom: 10px;
}

.tip-row:last-child {
	border-bottom: none;
	padding-bottom: 0;
	margin-bottom: 0;
}

.tip-row .fi {
	color: var(--primary);
	font-size: 13px;
	flex-shrink: 0;
	margin-top: 2px;
}

.tip-text {
	font-size: 12px;
	color: var(--text-mid);
	line-height: 1.65;
}

/* ── BUTTONS ── */
.btn {
	font-family: var(--font);
	font-size: 13px;
	font-weight: 700;
	border: none;
	border-radius: var(--radius-sm);
	padding: 10px 20px;
	cursor: pointer;
	transition: all .17s;
	display: inline-flex;
	align-items: center;
	gap: 7px;
	white-space: nowrap;
}

.btn .fi {
	font-size: 13px;
}

.btn-i {
	background: var(--accent);
	color: #fff;
}

.btn-i:hover {
	background: var(--accent-light);
	box-shadow: 0 6px 20px rgba(192, 57, 43, 0.35);
}

.btn-o {
	background: var(--primary);
	color: #fff;
}

.btn-o:hover {
	background: var(--primary-light);
	box-shadow: 0 4px 16px rgba(91, 91, 214, 0.3);
}

.btn-g {
	background: transparent;
	border: 1.5px solid var(--border);
	color: var(--text-mid);
}

.btn-g:hover {
	border-color: var(--primary);
	color: var(--primary);
	background: var(--primary-soft);
}

/* ── SUCCESS ── */
@keyframes pop {
	from {
		opacity: 0;
		transform: scale(.92) translateY(10px);
	}

	to {
		opacity: 1;
		transform: none;
	}
}

.success-wrap {
	animation: pop .3s cubic-bezier(.2, .8, .4, 1);
	text-align: center;
	padding: 60px 30px;
}

.success-ic {
	font-size: 52px;
	color: var(--success);
	margin-bottom: 14px;
}

.success-t {
	font-size: 22px;
	font-weight: 800;
	color: var(--navy);
	margin-bottom: 8px;
}

.success-s {
	font-size: 14px;
	color: var(--text-mid);
	line-height: 1.7;
	margin-bottom: 24px;
}

.success-btns {
	display: flex;
	gap: 10px;
	justify-content: center;
	flex-wrap: wrap;
}

/* ── Bootstrap overrides ── */
.container-xl {
	max-width: 1200px;
}

/* ── Inline style extractions ── */
.hdr-wordmark-admin {
	font-size: 14px;
	opacity: .5;
}

.pg-sub-required {
	color: var(--accent);
}

.type-stripe-country {
	background: linear-gradient(90deg, #1e1b3a, var(--primary));
}

.type-stripe-campus {
	background: linear-gradient(90deg, var(--accent), var(--accent-light));
}



.type-icon-country {
	color: var(--primary);
}

.type-icon-campus {
	color: var(--accent);
}

.empty-state-hint {
	font-size: 13px;
	color: var(--text-muted);
}

.form-area-hidden {
	display: none;
}

.fields-hidden {
	display: none;
}

.hr-divider {
	border-color: var(--border);
	margin: 16px 0;
}

.inp-welcome {
	min-height: 72px;
}

.publish-btn-locked {
	opacity: .45;
	cursor: not-allowed;
	background: var(--border-mid);
	color: var(--text-muted);
}

.preview-caption {
	font-size: 11px;
	color: var(--text-faint);
	text-align: center;
	margin-top: 9px;
}

.success-page-hidden {
	display: none;
}


/* ── Search area ── */
.search-area {
	margin-bottom: 6px;
}

.search-wrap {
	position: relative;
}

.search-wrap svg {
	position: absolute;
	left: 13px;
	top: 50%;
	transform: translateY(-50%);
	width: 16px;
	height: 16px;
	stroke: #aaa;
	pointer-events: none;
}

.search-wrap input {
	width: 100%;
	padding: 11px 14px 11px 40px;
	border: 1.5px solid #6c63ff;
	border-radius: 10px;
	font-size: 14px;
	font-family: 'DM Sans', sans-serif;
	color: #1a1a2e;
	outline: none;
	transition: box-shadow 0.2s;
}

.search-wrap input::placeholder {
	color: #b8b5d4;
}

.search-wrap input:focus {
	box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.15);
}

/* ── Dropdown ── */
.dropdown {
	border: 1px solid #e4e0ff;
	border-radius: 12px;
	background: #fff;
	overflow: hidden;
	box-shadow: 0 8px 28px rgba(108, 99, 255, 0.10);
	margin-top: 5px;
	display: none;
}

.dropdown.open {
	display: block;
}

.d-row {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 12px 16px;
	border-bottom: 1px solid #f2f0ff;
	cursor: pointer;
	transition: background 0.12s;
}

.d-row:last-child {
	border-bottom: none;
}

.d-row:hover {
	background: #f7f5ff;
}

.d-row.hidden {
	display: none;
}

.avatar {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 12px;
	font-weight: 700;
	flex-shrink: 0;
}

.d-name {
	font-size: 14px;
	font-weight: 600;
	color: #1a1a2e;
}

.d-meta {
	font-size: 12px;
	color: #9996bb;
	margin-top: 1px;
}

/* No results */
.no-results {
	padding: 16px;
	font-size: 13px;
	color: #bbb;
	text-align: center;
	display: none;
}

/* ── Selected section ── */
.section-label {
	font-size: 11px;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.8px;
	color: #c0bcd8;
	margin-bottom: 10px;
	margin-top: 1.5rem;
}

.empty-msg {
	font-size: 13px;
	color: #ccc;
}

/* ── Selected card ── */
.sel-card {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 12px 14px;
	background: #f7f5ff;
	border: 1px solid #e2deff;
	border-radius: 12px;
	margin-bottom: 8px;
	animation: popIn 0.18s ease;
}

@keyframes popIn {
	from {
		opacity: 0;
		transform: translateY(4px) scale(0.98);
	}

	to {
		opacity: 1;
		transform: translateY(0) scale(1);
	}
}

.sel-avatar {
	width: 44px;
	height: 44px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 13px;
	font-weight: 700;
	flex-shrink: 0;
}

.sel-body {
	flex: 1;
}

.sel-name {
	font-size: 14px;
	font-weight: 600;
	color: #1a1a2e;
}

.sel-role {
	font-size: 12px;
	color: #7774a0;
	margin-top: 2px;
}

.sel-institution {
	display: inline-block;
	margin-top: 5px;
	font-size: 11px;
	font-weight: 600;
	color: #6c63ff;
	background: #edeaff;
	border-radius: 6px;
	padding: 2px 8px;
}

.sel-remove {
	width: 28px;
	height: 28px;
	border-radius: 50%;
	border: none;
	background: none;
	cursor: pointer;
	font-size: 20px;
	color: #c5c2de;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	transition: color 0.15s, background 0.15s;
}

.sel-remove:hover {
	color: #e04b4b;
	background: #fdeaea;
}

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Community Create</div>
                                <h1>Create a <em>Community</em></h1>
                                <p class="hero-sub">Set up a new country or campus community for Research Café. Choose your community type, fill in the details, and assign your team — it only takes a few minutes.</p>
                                
                                <div class="hero-badges">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        Country Community
                                    </span>
                                    <span class="gen-badge ms-1 campus">
                                        <i class="fi fi-rr-bank fi-sm"></i>
                                        Campus Community
                                    </span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">1</div>
                                        <div class="stat-label">Pick Type</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">2</div>
                                        <div class="stat-label">Fill Details</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">3</div>
                                        <div class="stat-label">Assign People</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">4</div>
                                        <div class="stat-label">Publish</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Community Table -->
                <div class="sec-label">
                    Create a Community
                </div>
                <span class="sec-label-sub">Set up a new country or campus community. Fields marked * are required before publishing.</span>

                <!-- TYPE SELECTOR -->
                <div class="row g-3 mb-4 mt-1">
                    <div class="col-md-6">
                        <div class="type-card" data-target="countryForm">
                            <div class="type-stripe type-stripe-country"></div>
                            <div class="type-check type-check-country" id="chkCountry"><i class="fi fi-rr-check"></i></div>
                            <div class="type-icon"><i class="fi fi-rr-globe type-icon-country"></i></div>
                            <div class="type-name">Country Community</div>
                            <div class="type-desc">A national-level hub open to researchers and academics across an entire country. Includes advisor, secretary and national events.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="type-card" data-target="campusForm">
                            <div class="type-stripe type-stripe-campus"></div>
                            <div class="type-check type-check-campus" id="chkCampus"><i class="fi fi-rr-check"></i></div>
                            <div class="type-icon"><i class="fi fi-rr-bank type-icon-campus"></i></div>
                            <div class="type-name">Campus Community</div>
                            <div class="type-desc">A practice-focused hub for students at a specific university — BSc, MSc and PhD students learning and growing together on campus.</div>
                        </div>
                    </div>
                </div>
                <!-- EMPTY STATE -->
                <div id="emptyState" class="empty-state">
                    <div class="empty-state-ic"><i class="fi fi-rr-cursor"></i></div>
                    <div class="empty-state-t">Select a community type above to begin</div>
                    <div class="empty-state-hint">The form will adapt based on whether you're creating a country or campus community.</div>
                </div>
                <!-- FORM AREA -->
                <div class="formArea">
                    <!-- Forms -->
                    <div id="countryForm" class="community-form d-none">
                        <div class="row g-4 align-items-start">
                            <!-- MAIN COLUMN -->
                            <div class="col-lg-8">
                                <!-- 1. Basic Info -->
                                <div class="fsec">
                                    <div class="fsec-head">
                                        <div class="fsec-num">1</div>
                                        <i class="fi fi-rr-info fsec-head-icon"></i>
                                        <div>
                                            <div class="fsec-title">Basic Information</div>
                                            <div class="fsec-sub">Core details shown publicly on the community card</div>
                                        </div>
                                    </div>
                                    <div class="fsec-body">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label">Community Name <span class="req">*</span></label>
                                                <input type="text" class="form-control" placeholder="e.g. United Kingdom Community"/>
                                            </div>
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label">Short Description <span class="req">*</span></label>
                                                <input type="text" class="form-control" id="fShort" maxlength="120" placeholder="One sentence shown on the community card (max 120 chars)"/>
                                                <span class="field-hint"><span id="charCount">120</span> characters remaining</span>
                                            </div>
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label">Community Bio <span class="req">*</span></label>
                                                <textarea class="form-control" placeholder="A fuller description shown on the community profile page…"></textarea>
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label">Country <span class="req">*</span></label>
                                                <select class="form-control">
													<option value="">Select country…</option>
													<option>United Kingdom</option>
													<option>United States</option>
													<option>Germany</option>
													<option>France</option>
													<option>Austria</option>
													<option>Sweden</option>
													<option>Azerbaijan</option>
													<option>Netherlands</option>
													<option>Spain</option>
													<option>Poland</option>
													<option>Canada</option>
													<option>Australia</option>
												</select>
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label">Region / City <span class="req">*</span></label>
                                                <input type="text" class="form-control" placeholder="e.g. London, Birmingham…"/>
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label class="form-label">Timezone <span class="req">*</span></label>
                                                <select class="form-control">
													<option value="">Select timezone…</option>
													<option>Europe/London (GMT+0)</option>
													<option>Europe/Berlin (GMT+1)</option>
													<option>Europe/Istanbul (GMT+3)</option>
													<option>Asia/Baku (GMT+4)</option>
													<option>America/New_York (GMT-5)</option>
													<option>America/Los_Angeles (GMT-8)</option>
													<option>Asia/Tokyo (GMT+9)</option>
													<option>Australia/Sydney (GMT+11)</option>
												</select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- 2. Target Audience -->
                                <div class="fsec">
                                    <div class="fsec-head">
										<div class="fsec-num">2</div>
										<i class="fi fi-rr-users fsec-head-icon"></i>
										<div>
											<div class="fsec-title">Target Audience</div>
											<div class="fsec-sub">Who is this community open to?</div>
										</div>
                                    </div>
                                    <div class="fsec-body">
										<label class="form-label">Audience <span class="req">*</span></label>
										<div class="row g-2" id="audienceGrid">
											<div class="col-sm-6 col-lg-4">
												<div class="aud-card">
													<div class="aud-ic">
														<i class="fi fi-rr-graduation-cap"></i>
													</div>
													<div>
														<div class="aud-nm">Bachelor's Students</div>
														<div class="aud-sub">Undergraduate (BSc / BA)</div>
													</div>
													<div class="aud-check">
														<i class="fi fi-rr-check"></i>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-lg-4">
												<div class="aud-card">
													<div class="aud-ic">
														<i class="fi fi-rr-book-open-cover"></i>
													</div>
													<div>
														<div class="aud-nm">Master's Students</div>
														<div class="aud-sub">Postgraduate (MSc / MA / MBA)</div>
													</div>
													<div class="aud-check">
														<i class="fi fi-rr-check"></i>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-lg-4">
												<div class="aud-card">
													<div class="aud-ic">
														<i class="fi fi-rr-microscope"></i>
													</div>
													<div>
														<div class="aud-nm">MPhil Students</div>
														<div class="aud-sub">Master of Philosophy</div>
													</div>
													<div class="aud-check">
														<i class="fi fi-rr-check"></i>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-lg-4">
												<div class="aud-card sel-i">
													<div class="aud-ic">
														<i class="fi fi-rr-flask"></i>
													</div>
													<div>
														<div class="aud-nm">PhD Students</div>
														<div class="aud-sub">Doctoral researchers</div>
													</div>
													<div class="aud-check">
														<i class="fi fi-rr-check"></i>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-lg-4">
												<div class="aud-card">
													<div class="aud-ic">
														<i class="fi fi-rr-chalkboard-user"></i>
													</div>
													<div>
														<div class="aud-nm">Academics</div>
														<div class="aud-sub">Faculty &amp; researchers</div>
													</div>
													<div class="aud-check">
														<i class="fi fi-rr-check"></i>
													</div>
												</div>
											</div>
										</div>
										<div class="selected-aud mt-3">
											<span class="gen-badge">
												<i class="fi fi-rr-graduation-cap"></i>
												Bachelor's Students
											</span>
											<span class="gen-badge">
												<i class="fi fi-rr-flask"></i>
												PhD Students
											</span>
											<span class="gen-badge">
												<i class="fi fi-rr-chalkboard-user"></i>
												Academics
											</span>
										</div>
										<div class="field-hint mt-2">Select all that apply — at least one required</div>
                                    </div>
                                </div>
                                <!-- 3. People -->
                                <div class="fsec">
                                    <div class="fsec-head">
										<div class="fsec-num" id="sec3num">3</div>
										<i class="fi fi-rr-user-add fsec-head-icon"></i>
										<div>
											<div class="fsec-title">Community People</div>
											<div class="fsec-sub" id="peopleSub">Assign an advisor and secretary</div>
										</div>
                                    </div>
                                    <div class="fsec-body">
										<div class="field">
											<label class="form-label">Community Advisor <span class="req">*</span></label>
											<div class="field-hint mb-2" id="advisorHint">A senior academic who will guide the community's direction and strategy</div>
											<!-- Search area (hides after selection) -->
											<div class="search-area" id="searchArea">
												<div class="search-wrap">
													<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
														<circle cx="11" cy="11" r="8"/>
														<line x1="21" y1="21" x2="16.65" y2="16.65"/>
													</svg>
													<input type="text" id="searchInput" placeholder="Search by name or institution..." autocomplete="off" />
												</div>
												<!-- Dropdown -->
												<div class="dropdown" id="dropdown">
													<div class="no-results" id="noResults">No results found</div>
													<div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
														<div class="avatar" style="background:#dddeff;color:#3b3fa0">RM</div>
														<div>
															<div class="d-name">Dr. Rachel Moore</div>
															<div class="d-meta">Senior Research Fellow · University of Birmingham</div>
														</div>
													</div>
													<div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
														<div class="avatar" style="background:#ccf2e2;color:#1a6b4a">JM</div>
														<div>
															<div class="d-name">Prof. James Miller</div>
															<div class="d-meta">Academic Advisor · University of Oxford</div>
														</div>
													</div>
													<div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
														<div class="avatar" style="background:#fdddd0;color:#a33d1e">JS</div>
														<div>
															<div class="d-name">Dr. James Sullivan</div>
															<div class="d-meta">Associate Professor · University of Edinburgh</div>
														</div>
													</div>
													<div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
														<div class="avatar" style="background:#cfe4ff;color:#1455a0">EC</div>
														<div>
															<div class="d-name">Dr. Emily Chen</div>
															<div class="d-meta">Postdoctoral Researcher · Imperial College London</div>
														</div>
													</div>
												</div>
											</div>
											<!-- Selected section -->
											<div id="selectedArea">
												<span class="empty-msg" id="emptyMsg">No one selected yet</span>
											</div>
										</div>
										<hr class="hr-divider">
										<div class="field">
											<div class="field-label">Community Secretary <span class="req">*</span></div>
											<div class="field-hint mb-2">Manages communications, records meetings and coordinates community operations</div>
											<div class="msearch-wrap" id="secretaryWrap">
												<div class="msearch-box" id="secretaryBox">
													<i class="fi fi-rr-search"></i>
													<input class="msearch-inp" id="secretarySearch" placeholder="Search by name or institution…" autocomplete="off"
													oninput="filterDropdown('secretary')" onfocus="openDropdown('secretary')" onblur="scheduleClose('secretary')"/>
												</div>
												<div class="msearch-dropdown" id="secretaryDrop"></div>
												<div id="secretarySelected"></div>
											</div>
										</div>
										<div id="ambassadorSection" class="fields-hidden">
											<hr class="hr-divider">
											<div class="field">
												<div class="field-label">Student Ambassador <span class="req">*</span></div>
												<div class="field-hint mb-2">An active student who represents the community and recruits members on campus</div>
												<div class="msearch-wrap" id="ambassadorWrap">
													<div class="msearch-box orange" id="ambassadorBox">
													<i class="fi fi-rr-search"></i>
													<input class="msearch-inp" id="ambassadorSearch" placeholder="Search students by name or degree…" autocomplete="off"
														oninput="filterDropdown('ambassador')" onfocus="openDropdown('ambassador')" onblur="scheduleClose('ambassador')"/>
													</div>
													<div class="msearch-dropdown" id="ambassadorDrop"></div>
													<div id="ambassadorSelected"></div>
												</div>
											</div>
										</div>
                                    </div>
                                </div>
                                <!-- 4. Visibility -->
                                <div class="fsec">
                                    <div class="fsec-head">
										<div class="fsec-num">4</div>
										<i class="fi fi-rr-eye fsec-head-icon"></i>
										<div>
											<div class="fsec-title">Visibility &amp; Access</div>
											<div class="fsec-sub">Control how this community appears and who can join</div>
										</div>
                                    </div>
                                    <div class="fsec-body">
										<div class="row g-3 mb-3">
											<div class="col-md-6 form-group mb-3">
												<label class="form-label">Join Policy <span class="req">*</span></label>
												<select class="form-control">
													<option value="request">Request to Join (Approval required)</option>
													<option value="open">Open (Anyone can join)</option>
													<option value="invite">Invite Only</option>
												</select>
											</div>
											<div class="col-md-6 form-group mb-3">
												<label class="form-label">Visibility</label>
												<select class="form-control">
													<option value="public">Public (visible to all)</option>
													<option value="unlisted">Unlisted (link only)</option>
												</select>
											</div>
											<div class="col-md-12 form-group">
												<label class="form-label">Welcome Message</label>
												<textarea class="inp inp-welcome" id="fWelcome" placeholder="Optional — shown to new members when they join."></textarea>
											</div>
										</div>
                                    </div>
                                </div>
                                <!-- Submit -->
                                <div class="d-flex justify-content-end gap-2 mt-1">
									<button class="btn-rc btn-outline">
										<i class="fi fi-rr-disk"></i>
										Save as Draft
									</button>
                                    <button class="btn gen_btn disabled">
                                    	<i class="fi fi-rr-lock"></i> Complete all fields to publish
                                    </button>
                                </div>
                            </div>
                            <!-- SIDEBAR -->
                            <div class="col-lg-4">
                                <!-- Checklist -->
								<div class="rc-card mb-4">
									<div class="card-header-rc">
										<div class="card-icon">
											<i class="fi fi-rr-clipboard-list-check"></i>
										</div>
										<span class="card-title-rc">Completion Status</span>
									</div>
									<ul class="checklist mt-3" id="checklist">
										<li class="cl-item cl-done">
											<div class="cl-dot"><i class="fi fi-rr-check"></i></div>
											<span class="cl-text">Community type selected</span>
										</li>
										<li class="cl-item">
											<div class="cl-dot">·</div>
											<span class="cl-text">Community name</span>
										</li>
										<li class="cl-item">
											<div class="cl-dot">·</div>
											<span class="cl-text">Short description</span>
										</li>
										<li class="cl-item">
											<div class="cl-dot">·</div>
											<span class="cl-text">Community bio</span>
										</li>
										<li class="cl-item cl-done">
											<div class="cl-dot"><i class="fi fi-rr-check"></i></div>
											<span class="cl-text">Country selected</span>
										</li>
										<li class="cl-item cl-done">
											<div class="cl-dot"><i class="fi fi-rr-check"></i></div>
											<span class="cl-text">Timezone selected</span>
										</li>
										<li class="cl-item cl-done">
											<div class="cl-dot"><i class="fi fi-rr-check"></i></div>
											<span class="cl-text">Target audience selected</span>
										</li>
										<li class="cl-item">
											<div class="cl-dot">·</div>
											<span class="cl-text">Advisor assigned</span>
										</li>
										<li class="cl-item">
											<div class="cl-dot">·</div>
											<span class="cl-text">Secretary assigned</span>
										</li>
									</ul>
									<div class="cl-summary" id="clSummary">
										1/9 complete
									</div>
								</div>
								<!-- Preview -->
								<div class="rc-card mb-4">
									<div class="card-header-rc">
										<div class="card-icon">
											<i class="fi fi-rr-eye"></i>
										</div>
										<span class="card-title-rc">Live Preview</span>
									</div>
									<div class="preview-comm mt-3">
										<div class="preview-stripe" id="prevStripe" style="background: linear-gradient(90deg, rgb(30, 34, 85), rgb(59, 63, 158));"></div>
										<div class="preview-inner">
											<div class="preview-flag" id="prevFlag"><i class="fi fi-rr-globe" style="color:var(--primary);font-size:22px;"></i></div>
											<div class="preview-nm" id="prevName">Community Name</div>
											<div class="preview-loc" id="prevLoc"><i class="fi fi-rr-marker"></i> —</div>
											<div class="preview-desc" id="prevDesc"></div>
											<div class="preview-aud" id="preview-aud">
												<span class="gen-badge">
													<i class="fi fi-rr-graduation-cap"></i>
													Bachelor's Students
												</span>
												<span class="gen-badge">
													<i class="fi fi-rr-flask"></i>
													PhD Students
												</span>
												<span class="gen-badge">
													<i class="fi fi-rr-chalkboard-user"></i>
													Academics
												</span>
											</div>
										</div>
									</div>
									<div class="preview-caption">Preview updates as you fill in fields</div>
								</div>
                                <!-- Tips -->
								<div class="rc-card mb-4">
									<div class="card-header-rc">
										<div class="card-icon">
											<i class="fi fi-rr-bulb"></i>
										</div>
										<span class="card-title-rc">Tips</span>
									</div>
									<div class="mt-3" id="tipsBody">
										<div class="tip-row">
											<i class="fi fi-rr-circle-dashed"></i>
											<span class="tip-text">Country communities suit broad audiences — consider selecting multiple levels.</span>
										</div>
										<div class="tip-row">
											<i class="fi fi-rr-circle-dashed"></i>
											<span class="tip-text">A clear, concise bio improves join rates — keep it welcoming and specific.</span>
										</div>
										<div class="tip-row">
											<i class="fi fi-rr-circle-dashed"></i>
											<span class="tip-text">Assign people who are active and reachable — they'll be the first point of contact for members.</span>
										</div>
									</div>
								</div>
                            </div>
                        </div>
                    </div>

                    <div id="campusForm" class="community-form d-none">
                        Campus Form Content
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    /* ─── TYPE SELECTION ─── */
    document.querySelectorAll('.type-card').forEach(type => {
        type.addEventListener('click', function () {

            // remove active state
            document.querySelectorAll('.type-card').forEach(el => {
                el.classList.remove('active');
            });

            // hide all forms
            document.querySelectorAll('.community-form').forEach(form => {
                form.classList.add('d-none');
            });

            // hide empty state
            document.getElementById('emptyState').classList.add('d-none');

            // activate clicked block
            this.classList.add('active');

            // show selected form
            const target = this.getAttribute('data-target');
            document.getElementById(target).classList.remove('d-none');
        });
    });

    /* ─── CHAR COUNT ─── */
    const input = document.getElementById('fShort');
    const charCount = document.getElementById('charCount');
    const maxLength = input.getAttribute('maxlength');

    input.addEventListener('input', function () {
        const remaining = maxLength - this.value.length;
        charCount.textContent = remaining;
    });

</script>
<script>
  	const searchInput  = document.getElementById('searchInput');
	const dropdown     = document.getElementById('dropdown');
	const searchArea   = document.getElementById('searchArea');
	const selectedArea = document.getElementById('selectedArea');
	const emptyMsg     = document.getElementById('emptyMsg');
	const noResults    = document.getElementById('noResults');
	const allRows      = document.querySelectorAll('.d-row');
	const selected     = new Set();

	searchInput.addEventListener('focus', () => dropdown.classList.add('open'));
	searchInput.addEventListener('blur',  () => setTimeout(() => dropdown.classList.remove('open'), 150));

	searchInput.addEventListener('input', () => {
	const q = searchInput.value.toLowerCase().trim();
	let visible = 0;
	allRows.forEach(row => {
		if (selected.has(row.dataset.id)) { row.classList.add('hidden'); return; }
		const match = row.dataset.name.toLowerCase().includes(q) ||
					row.dataset.institution.toLowerCase().includes(q) ||
					row.dataset.role.toLowerCase().includes(q);
		row.classList.toggle('hidden', !match);
		if (match) visible++;
	});
	noResults.style.display = visible === 0 ? 'block' : 'none';
	dropdown.classList.add('open');
	});

	allRows.forEach(row => {
	row.addEventListener('mousedown', e => {
		e.preventDefault();
		const d = row.dataset;
		if (selected.has(d.id)) return;
		selected.add(d.id);
		row.classList.add('hidden');

		searchArea.style.display = 'none';
		dropdown.classList.remove('open');
		searchInput.value = '';
		emptyMsg.style.display = 'none';

		const card = document.createElement('div');
		card.className = 'sel-card';
		card.dataset.id = d.id;
		card.innerHTML = `
		<div class="sel-avatar" style="background:${d.bg};color:${d.color}">${d.initials}</div>
		<div class="sel-body">
			<div class="sel-name">${d.name}</div>
			<div class="sel-role">${d.role}</div>
			<span class="sel-institution">${d.institution}</span>
		</div>
		<button class="sel-remove" title="Remove">&times;</button>`;

		card.querySelector('.sel-remove').addEventListener('click', () => {
		selected.delete(d.id);
		card.remove();
		row.classList.remove('hidden');
		if (selected.size === 0) {
			emptyMsg.style.display = 'block';
			searchArea.style.display = 'block';
		}
		});

		selectedArea.appendChild(card);
	});
	});
</script>
@endpush
