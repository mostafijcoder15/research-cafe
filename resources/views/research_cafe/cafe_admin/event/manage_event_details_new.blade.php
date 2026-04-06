@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Event Details @endpush
@push('css')
<style>
/* ── HERO ── */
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
	color: var(--accent);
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
	color: var(--border);
}
.hero .hero-content .hero-id__status {
	color: var(--success);
	font-weight: 700;
}
.hero .hero-content h1{
    font-size: 1.25rem !important;
    font-weight: 700;
    color: #161c2d;
    line-height: 1.5;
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

/* ── SECTION LABEL ── */
.sec-label {
	display: flex;
	align-items: center;
	gap: 10px;
	font-size: 12px;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--navy);
	margin-bottom: 18px;
}

.sec-label::before {
	content: '';
	display: block;
	width: 3px;
	height: 16px;
	background: var(--accent);
	border-radius: 2px;
	flex-shrink: 0;
}

.sec-label::after {
	content: '';
	flex: 1;
	height: 1px;
	background: var(--border);
}

.sec-label--tight {
	margin-bottom: 14px;
}

/* ── ABOUT ── */
.review-banner-placeholder {
    width: 100%;
    aspect-ratio: 16 / 7;
    border-radius: var(--radius-sm);
    background: linear-gradient(135deg, #e8e8f8, #d4d4f5, #c8c8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}
.review-banner-placeholder .text-muted-sm {
	font-size: 12px;
	color: var(--text-muted);
}
.about-det-body {
	font-size: 13px;
	font-weight: 500;
	color: #4e4b6e;
	line-height: 1.65;
}
.meta-row {
	display: flex;
	flex-wrap: wrap;
	gap: 10px 24px;
	margin-top: 22px;
	padding-top: 18px;
	border-top: 1px solid var(--border);
	align-items: center;
}
.meta-item {
	display: flex;
	align-items: center;
	gap: 6px;
	font-size: 13px;
	font-weight: 500;
	color: #4e4b6e;
}
.meta-item strong {
	font-weight: 700;
	color: var(--navy);
}
.meta-item i {
	color: var(--primary);
	font-size: 14px;
	line-height: 1;
    margin-top: 2px;
}

/* ── AGENDA ── */
.agenda-item {
	display: flex;
	gap: 16px;
	margin-bottom: 16px;
}
.agenda-item:last-child {
	margin-bottom: 0;
}
.agenda-item .gen-bdg-bold {
	height: fit-content;
    min-width: 90px;
    text-align: center;
    margin-top: 3px;
}
.agenda-title {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
	margin-bottom: 3px;
}
.agenda-desc {
	font-size: 13px;
	font-weight: 500;
	color: #4e4b6e;
}

/* ── SPEAKERS ── */
.speaker-card {
	background: var(--surface-alt);
	border: 1px solid var(--border);
	border-radius: 14px;
	padding: 16px 14px;
	display: flex;
	gap: 12px;
	align-items: flex-start;
	transition: border-color .15s, box-shadow .15s;
	height: 100%;
}
.speaker-card:hover {
	border-color: rgba(91, 91, 214, .25);
	box-shadow: 0 2px 12px rgba(91, 91, 214, .08);
}
.speaker-card .sp-av {
	width: 42px;
	height: 42px;
	border-radius: 12px;
	flex-shrink: 0;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 13px;
	font-weight: 800;
	color: #fff;
}
.speaker-card .sp-av img {
	border-radius: 6px;
}
.speaker-card .sp-name {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
	line-height: 1.3;
}
.speaker-card .sp-role {
	font-size: 11px;
	font-weight: 600;
	color: var(--text-muted);
	margin-top: 3px;
	line-height: 1.4;
}
.speaker-card .sp-org {
	font-size: 11px;
	font-weight: 700;
	color: var(--primary);
	margin-top: 5px;
	display: flex;
	align-items: center;
	gap: 4px;
}
.speaker-card .sp-org i {
	font-size: 11px;
	line-height: 1;
}

/* ── INFO LIST ── */
.info-list {
	display: flex;
	flex-direction: column;
}
.info-list .info-row {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 10px 0;
	border-bottom: 1px solid var(--border);
}
.info-list .info-row:last-child {
	border-bottom: none;
}
.info-list .info-row--block {
	flex-direction: column;
	align-items: flex-start;
	gap: 4px;
}
.info-list .info-row--block-sm {
	flex-direction: column;
	align-items: flex-start;
	gap: 2px;
}
.info-list .info-icon {
	color: var(--primary);
	flex-shrink: 0;
	font-size: 15px;
	line-height: 1;
}
.info-list .info-key {
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 1px;
	text-transform: uppercase;
	color: #5a5780;
	min-width: 72px;
}
.info-list .info-val {
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
	margin-left: auto;
	text-align: right;
}
.info-list .info-val--accent {
	color: var(--accent);
}
.info-list .info-val--primary {
	color: var(--primary);
}
.info-list .info-val--warning {
	color: var(--warning);
}
.info-list .info-row-inner {
	display: flex;
	align-items: center;
	gap: 8px;
	width: 100%;
}
.info-list .info-hint {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
	padding-left: 23px;
}
.info-list .info-hint--warning {
	font-size: 11px;
	font-weight: 600;
	color: var(--warning);
	padding-left: 23px;
}
.info-list .capacity-bar-wrap {
	width: 100%;
}
.info-list .capacity-bar-track {
	height: 5px;
	background: var(--border);
	border-radius: 10px;
	overflow: hidden;
}
.info-list .capacity-bar-fill {
	height: 100%;
	width: 27%;
	background: linear-gradient(90deg, var(--primary), var(--primary-light));
	border-radius: 10px;
}
.info-list .capacity-remaining {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
	margin-top: 4px;
}

/* ── CERT ── */
.cert-box {
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	padding: 14px 16px;
	display: flex;
	align-items: center;
	gap: 12px;
}
.cert-box .cert-icon {
	width: 36px;
	height: 36px;
	border-radius: 8px;
	flex-shrink: 0;
	background: var(--success-soft);
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--success);
	font-size: 17px;
	line-height: 1;
}
.cert-box .cert-title {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}
.cert-box .cert-desc {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
	margin-top: 2px;
}

/* ── SHARE ── */
.share-lbl {
	font-size: 12px;
	font-weight: 600;
	color: var(--text-muted);
}
.share-btn {
	width: 30px;
	height: 30px;
	border-radius: 6px;
	background: var(--surface-alt);
	border: 1px solid var(--border);
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--text-muted);
	cursor: pointer;
	transition: all .15s;
	font-size: 13px;
	line-height: 1;
}
.share-btn:hover {
	background: var(--primary-soft);
	color: var(--primary);
	border-color: var(--primary);
}

/* ── ORGANIZER ── */
.org-avatar {
	width: 42px;
	height: 42px;
	border-radius: 10px;
	flex-shrink: 0;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 13px;
	font-weight: 800;
	background: linear-gradient(135deg, var(--primary) 0%, #8b5cf6 100%);
	color: #fff;
}
.org-name {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
}
.org-role {
	font-size: 12px;
	font-weight: 500;
	color: var(--text-muted);
	margin-top: 2px;
}
.org-email {
	font-size: 11.5px;
	font-weight: 600;
	color: var(--primary);
	margin-top: 1px;
}

/* ── STATS ── */
.stat-card {
	background: var(--surface);
	border: 1px solid var(--border);
	border-radius: var(--radius);
	padding: 20px 22px 18px;
	position: relative;
	overflow: hidden;
	height: 100%;
}
.stat-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 3px;
	background: linear-gradient(90deg, var(--primary), var(--primary-light));
}
.stat-card .stat-num {
	font-size: 30px;
	font-weight: 800;
	color: var(--navy);
	letter-spacing: -1px;
	line-height: 1;
}
.stat-card .stat-num--success {
	color: var(--success);
}
.stat-card .stat-num--primary {
	color: var(--primary);
}
.stat-card .stat-num--warning {
	color: var(--warning);
}
.stat-card .stat-lbl {
	font-size: 11.5px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .5px;
	color: var(--text-muted);
	margin-top: 6px;
}
.stat-card .stat-sub {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 3px;
	font-weight: 500;
}

/* ── TABLE ── */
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
.table-card td .online-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}
.table-card td .gen-badge.dark_blue {
    background: var(--primary-soft);
    color: var(--primary);
}
.table-card td .gen-badge.orange {
    background: rgba(217,119,6,.1);
    color: #d97706;
}

.tbl-title {
	font-size: 15px;
	font-weight: 700;
	color: var(--navy);
	display: flex;
	align-items: center;
	gap: 8px;
}
.tbl-title i {
	color: var(--primary);
	font-size: 16px;
	line-height: 1;
}
.cnt-badge {
	background: var(--primary-soft);
	color: var(--primary);
	font-size: 11px;
	font-weight: 700;
	padding: 2px 9px;
	border-radius: 20px;
}
.table-card td .member_ref{
    font-size: 12px;
    font-weight: 600;
    color: var(--primary);
}

/* ── SEARCH / FILTER ── */
.search-wrap {
	position: relative;
}
.search-wrap i {
	position: absolute;
	left: 10px;
	top: 50%;
	transform: translateY(-50%);
	color: var(--text-muted);
	font-size: 12px;
	line-height: 1;
	pointer-events: none;
}
.search-wrap .search-input {
	font-family: var(--font);
	font-size: 13px;
	font-weight: 500;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 7px 12px 7px 30px;
	background: var(--surface-alt);
	color: var(--navy);
	outline: none;
	width: 200px;
}
.filter-select {
	font-family: var(--font);
	font-size: 13px;
	font-weight: 500;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 7px 10px;
	background: var(--surface-alt);
	color: var(--navy);
	outline: none;
	cursor: pointer;
}

/* ── INLINE FORM ── */
.inline-form {
	border: 1.5px solid var(--border);
	border-radius: 12px;
	background: var(--surface-alt);
	padding: 18px 20px;
	margin-bottom: 18px;
	animation: fadeUp 0.2s ease-out both;
}
.inline-form .inline-form__header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 12px;
}
.inline-form .inline-form__title {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}
.inline-form .inline-form__close {
	background: none;
	border: none;
	cursor: pointer;
	color: var(--text-muted);
	font-size: 18px;
	line-height: 1;
	padding: 0;
}
.inline-form .form-field-lbl {
	font-size: 10.5px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .6px;
	color: var(--text-muted);
	margin-bottom: 5px;
}
.inline-form .form-field-lbl--required {
	color: var(--accent);
}
.inline-form .inline-input {
	width: 100%;
	font-family: var(--font);
	font-size: 13px;
	font-weight: 500;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 9px 12px;
	background: var(--surface);
	color: var(--navy);
	outline: none;
	transition: border-color .15s;
	box-sizing: border-box;
}
.inline-form .inline-input:focus {
	border-color: var(--primary);
}
.inline-form .inline-input--ro {
	background: var(--surface-alt);
	font-weight: 600;
}
.inline-form .inline-input-wrap {
	position: relative;
}
.inline-form .inline-spinner {
	display: none;
	position: absolute;
	right: 10px;
	top: 50%;
	transform: translateY(-50%);
}
.inline-form .inline-spinner i {
	color: var(--primary);
	font-size: 13px;
	animation: spin .8s linear infinite;
	display: block;
}
.inline-form .inline-hint {
	font-size: 10.5px;
	font-weight: 500;
	color: var(--text-muted);
	margin-top: 4px;
    position: absolute;
}
.inline-form .inline-hint--warning {
	color: var(--warning);
}
.inline-form .inline-hint--success {
	color: var(--success);
}
.inline-form .inline-hint--error {
	color: var(--accent);
}
.inline-form .inline-sel {
	width: 100%;
	font-family: var(--font);
	font-size: 13px;
	font-weight: 500;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 9px 12px;
	background: var(--surface);
	color: var(--navy);
	outline: none;
	cursor: pointer;
	appearance: none;
	box-sizing: border-box;
}
.inline-form .inline-error {
	font-size: 12px;
	font-weight: 600;
	color: var(--accent);
	padding: 8px 12px;
	background: rgba(192, 57, 43, .07);
	border-radius: var(--radius-sm);
	border: 1px solid rgba(192, 57, 43, .15);
	margin-top: 10px;
}

/* ── ANIMATIONS ── */
@keyframes pulse {

	0%,
	100% {
		opacity: 1;
	}

	50% {
		opacity: .35;
	}
}

@keyframes fadeUp {
	from {
		opacity: 0;
		transform: translateY(12px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

@keyframes spin {
	to {
		transform: rotate(360deg);
	}
}

.rc-card:nth-child(1) {
	animation-delay: .05s;
}

.rc-card:nth-child(2) {
	animation-delay: .10s;
}

.rc-card:nth-child(3) {
	animation-delay: .15s;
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
                        <div class="row align-items-center g-4">
                            <div class="col-lg-7">
                                <div class="hero-eyebrow">
                                    <span class="hero-ey-lbl">Upcoming Event</span>
                                    <div class="hero-ey-div"></div>
                                    <span class="gen-badge green">
                                        <div class="hero-pill-dot"></div>
                                        Registration Open
                                    </span>
                                </div>
                                <h1>4th Event Sample</h1>
                                <p class="hero-sub">We invite you to bring our platform to your campus and build a vibrant community of learners. Our team will provide full support, including resources and expertise, to help you succeed.</p>
                                <div class="hero-id">
                                    <span class="hero-id__evtnum">#EVT-2026-0047</span>
                                    <span class="hero-id__sep">·</span>
                                    <span>Created 20 Feb 2026</span>
                                    <span class="hero-id__sep">·</span>
                                    <span class="hero-id__status">Active</span>
                                </div>
                                <div class="stats-glass">
                                    <div class="stat-item">
                                        <span class="stat-value">27 Mar</span>
                                        <span class="stat-label">Date</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">3–5 PM</span>
                                        <span class="stat-label">Time</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">2 hrs</span>
                                        <span class="stat-label">Duration</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">£50</span>
                                        <span class="stat-label">Fee</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">Dhaka</span>
                                        <span class="stat-label">Location</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-xl-5 d-flex justify-content-lg-end">
                                <div class="countdown-badge">
                                    <div class="cd-header">
                                        <div class="cd-dot"></div>
                                        <div class="cd-label">Event Starts In</div>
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
                                    <div class="cd-footer">
                                        <strong>27 Mar 2026</strong>
                                        <div class="cd-footer-dot"></div>
                                        <span>3:00 PM</span>
                                        <div class="cd-footer-dot"></div>
                                        <span>Dhaka</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <!-- Two-column: col-lg-8 content | col-lg-4 sidebar -->
                <div class="row g-4 align-items-start mb-2">
                    <!-- ── LEFT COLUMN ── -->
                    <div class="col-lg-8">
                        <!-- About -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label">Event Details</div>
                            <div class="review-banner-placeholder">
                                <i class="fi fi-rr-picture d-flex"></i>
                                <span class="text-muted-sm">Event Banner</span>
                            </div>
                            <p class="about-det-body">To get started, simply gather a group of 10 students who are eager to develop their research skills, and we will guide you through every step of the way. Contact us to explore how we can collaborate and bring this initiative to your campus. This event is an excellent opportunity to network with peers, gain hands-on research experience, and earn a certificate of participation.</p>
                            <div class="meta-row">
                                @if($eventDetails->languages && $eventDetails->languages->isNotEmpty())
                                    <div class="meta-item">
                                        <i class="fi fi-rr-comment-alt"></i> 
                                        Language: 
                                        <strong>{{ $eventDetails->languages->pluck('language')->implode(', ') }}</strong>
                                    </div>
                                @endif
                                @if($eventDetails->audience)
                                    <div class="meta-item">
                                        <i class="fi fi-rr-users"></i> 
                                        Suitable for: <strong>{{ $eventDetails->audience }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- Agenda -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label">Session Agenda</div>
                            <div class="agenda-item">
                                <div class="gen-bdg-bold">3:00 PM</div>
                                <div>
                                <div class="agenda-title">Welcome &amp; Orientation</div>
                                <div class="agenda-desc">Introduction to Research Café, platform overview, and goals of the session.</div>
                                </div>
                            </div>
                            <div class="agenda-item">
                                <div class="gen-bdg-bold">3:20 PM</div>
                                <div>
                                <div class="agenda-title">Keynote: Research in the Modern Age</div>
                                <div class="agenda-desc">A deep-dive into contemporary research methodologies and tools available for students.</div>
                                </div>
                            </div>
                            <div class="agenda-item">
                                <div class="gen-bdg-bold">4:00 PM</div>
                                <div>
                                <div class="agenda-title">Hands-on Workshop</div>
                                <div class="agenda-desc">Interactive group exercise — students explore a real research brief with facilitator guidance.</div>
                                </div>
                            </div>
                            <div class="agenda-item">
                                <div class="gen-bdg-bold">4:40 PM</div>
                                <div>
                                <div class="agenda-title">Q&amp;A + Open Discussion</div>
                                <div class="agenda-desc">Open floor for questions, campus collaboration opportunities, and next steps.</div>
                                </div>
                            </div>
                            <div class="agenda-item">
                                <div class="gen-bdg-bold">5:00 PM</div>
                                <div>
                                <div class="agenda-title">Wrap-up &amp; Certificate Distribution</div>
                                <div class="agenda-desc">Closing remarks, certificate of participation, and group photo.</div>
                                </div>
                            </div>
                        </div>
                        <!-- Speakers -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label">Speakers</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                <div class="speaker-card">
                                    <div class="sp-av">
                                        <img src="{{ asset('assets/img/flags/4x3/ar.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Argentina">
                                    </div>
                                    <div>
                                        <div class="sp-name">Dr. Rafiqul Islam</div>
                                        <div class="sp-role">Professor of Research Methodology</div>
                                        <div class="sp-org"><i class="fi fi-rr-building"></i> University of Dhaka</div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-md-6">
                                <div class="speaker-card">
                                    <div class="sp-av">
                                        <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Azerbaijan">
                                    </div>
                                    <div>
                                        <div class="sp-name">Sara Chowdhury</div>
                                        <div class="sp-role">Associate Professor, Data Science</div>
                                        <div class="sp-org"><i class="fi fi-rr-building"></i> BRAC University</div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-md-6">
                                <div class="speaker-card">
                                    <div class="sp-av">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag" data-tooltip="United kingdom">
                                    </div>
                                    <div>
                                        <div class="sp-name">Dr. Mehedi Ahmed</div>
                                        <div class="sp-role">Head of Academic Affairs</div>
                                        <div class="sp-org"><i class="fi fi-rr-building"></i> North South University</div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-md-6">
                                <div class="speaker-card">
                                    <div class="sp-av">
                                        <img src="{{ asset('assets/img/flags/4x3/dz.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Algeria">
                                    </div>
                                    <div>
                                        <div class="sp-name">Tahmina Haque</div>
                                        <div class="sp-role">Senior Research Fellow</div>
                                        <div class="sp-org"><i class="fi fi-rr-building"></i> Independent University Bangladesh</div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /col-lg-8 -->
                    <!-- ── SIDEBAR ── -->
                    <div class="col-lg-4">
                        <!-- Event Info -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label sec-label--tight">Event Info</div>
                            <div class="info-list">
                                <div class="info-row">
                                <i class="fi fi-rr-calendar info-icon"></i>
                                <span class="info-key">Date</span>
                                <span class="info-val">{{ $eventDetails->start_date ?  date('d M Y', strtotime($eventDetails->start_date)) : ''}}</span>
                                </div>
                                <div class="info-row">
                                    <i class="fi fi-rr-clock info-icon"></i>
                                    <span class="info-key">Time</span>
                                    <span class="info-val">
                                        {{ utc_to_ltz($eventDetails->start_time, 'g:i A', local_tz($adminUser)) }}
                                            - 
                                        {{ utc_to_ltz($eventDetails->end_time, 'g:i A', local_tz($adminUser)) }}
                                    </span>
                                </div>
                                @php 
                                    $isOnline = $eventDetails->session_format == 'online';
                                    $isInPerson = $eventDetails->session_format == 'in_person'; 
                                @endphp 
                                <div class="info-row"> 
                                    @if($isOnline)
                                        <i class="fi fi-rr-video-camera-alt info-icon"></i> 
                                    @else
                                        <i class="fi fi-rr-marker info-icon"></i>
                                    @endif
                                    <span class="info-key">Format</span>
                                    <span class="info-val info-val--primary">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                                </div>
                                @if($isInPerson)
                                    <div class="info-row info-row--block">
                                        <div class="info-row-inner">
                                            <i class="fi fi-rr-home info-icon"></i>
                                            <span class="info-key">Venue</span>
                                            <span class="info-val ms-auto">
                                                {{ $eventDetails->venue_city }}, 
                                                {{ $eventDetails->venueCountry->name ?? ''}}
                                            </span>
                                        </div>
                                        <div class="info-hint">TBA — confirmed on registration</div>
                                    </div>
                                @endif
                                @if($eventDetails->admission_currency && $eventDetails->admission_amount)
                                    <div class="info-row">
                                        <i class="fi fi-rr-money-bill-wave info-icon"></i>
                                        <span class="info-key">Fee</span>
                                        <span class="info-val info-val--accent">
                                            {{ $eventDetails->admission_currency ?? ''}} 
                                            {{ number_format($eventDetails->admission_amount ?? 0) }}
                                         </span>
                                    </div>
                                @endif
                                @php
                                    $start = \Carbon\Carbon::parse($eventDetails->start_date.' '.$eventDetails->start_time);
                                    $end = \Carbon\Carbon::parse($eventDetails->end_date.' '.$eventDetails->end_time);
                                    $now = \Carbon\Carbon::now(); 
                                    $isEnded = $now->greaterThan($end);
                                @endphp
                                <div class="info-row">
                                    <i class="fi fi-rr-hourglass info-icon"></i>
                                    <span class="info-key">Duration</span>
                                    @if($isEnded)
                                       <span class="info-val"> Event ended </span>
                                    @else
                                        @php
                                            $totalMinutes = $start->diffInMinutes($end);
                                            $hours = intdiv($totalMinutes, 60);
                                            $minutes = $totalMinutes % 60; 
                                        @endphp
                                        <span class="info-val">
                                            {{ $hours }} hrs @if($minutes > 0) {{ $minutes }} mins @endif
                                        </span>
                                    @endif
                                     
                                </div>
                                @php
                                    $capacity = $eventDetails->capacity ?? 0;
                                    $max = $eventDetails->max_reservation ?? 1; // avoid divide by 0

                                    $filledPercent = ($capacity / $max) * 100;
                                    $remaining = $max - $capacity;
                                @endphp

                                <div class="info-row info-row--block">
                                    <div class="info-row-inner">
                                        <i class="fi fi-rr-users info-icon"></i>
                                        <span class="info-key">Capacity</span>
                                        <span class="info-val ms-auto">
                                            {{ $capacity }} / {{ $max }}
                                        </span>
                                    </div>

                                    <div class="capacity-bar-wrap">
                                        <div class="capacity-bar-track">
                                            <div class="capacity-bar-fill" 
                                                style="width: {{ min(100, $filledPercent) }}%;">
                                            </div>
                                        </div>

                                        <div class="capacity-remaining">
                                            {{ $remaining > 0 ? $remaining . ' seats remaining' : 'Fully booked' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row info-row--block-sm">
                                    <div class="info-row-inner">
                                        <i class="fi fi-rr-calendar-clock info-icon"></i>
                                        <span class="info-key">Reg. Deadline</span>
                                        <span class="info-val info-val--warning ms-auto">
                                            {{ !empty($eventDetails->registration_deadline) ? date('d M Y', strtotime($eventDetails->registration_deadline)) : '' }}
                                        </span>
                                    </div>
                                    @php 
                                        $daysRemaining = null;
                                        $deadlineDateTime = $eventDetails->registration_deadline . ' ' . ($eventDetails->registration_deadline_time ?? '23:59:59');

                                        $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                        $now = \Carbon\Carbon::now();

                                        $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                    @endphp
                                    @if($deadline->isPast())
                                        <div class="info-hint--warning">Registration closed</div>

                                    @elseif($daysRemaining == 0)
                                        <div class="info-hint--warning">Deadline is today</div> 
                                    @else
                                        <div class="info-hint--warning">
                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                        </div>
                                    @endif 
                                </div>
                            </div>
                        </div>
                        <!-- Credentials -->
                        @php
                            $isCompletion = $eventDetails->certificate_completion;
                            $isParticipation = $eventDetails->certificate_participation;
                        @endphp 
                        @if(!empty($isCompletion) || !empty($isParticipation))
                            <div class="rc-card pb mb-3">
                                <div class="sec-label sec-label--tight">Credentials</div>
                                <div class="cert-box">
                                    <div class="cert-icon"><i class="fi fi-rr-diploma"></i></div>
                                    <div>
                                        @if($isCompletion)
                                            <div class="cert-title">Certificate of Completion</div>
                                            <div class="cert-desc">{{ $isCompletion == 1 ? 'Yes' : 'No'}}</div>
                                        @endif
                                        @if($isParticipation) 
                                            <div class="cert-title">Certificate of Participation</div>
                                            <div class="cert-desc">{{ $isParticipation == 1 ? 'Yes' : 'No'}}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Share -->
                        <div class="rc-card pb mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="share-lbl">Share this event</span>
                                <div class="d-flex gap-2">
                                <button class="share-btn" title="Copy link"><i class="fi fi-rr-link"></i></button>
                                <button class="share-btn" title="Email"><i class="fi fi-rr-envelope"></i></button>
                                <button class="share-btn" title="Download"><i class="fi fi-rr-download"></i></button>
                                </div>
                            </div>
                        </div>
                        <!-- Organizer -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label sec-label--tight">Organizer</div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="org-avatar">RC</div>
                                <div>
                                <div class="org-name">Research Cafe Team</div>
                                <div class="org-role">Primary Organizer</div>
                                <div class="org-email"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="e08596858e9493a0928593858192838883818685ce8f9287">[email&#160;protected]</a></div>
                                </div>
                            </div>
                        </div>
                        <!-- Host -->
                        <div class="rc-card pb mb-3">
                            <div class="sec-label sec-label--tight">Host</div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="org-avatar">RA</div>
                                <div>
                                <div class="org-name">Research Admission</div>
                                <div class="org-role">Host</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /col-lg-4 -->
                </div>
                <!-- /row -->
                <!-- ── STATS STRIP ── -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-num">8</div>
                            <div class="stat-lbl">Registered Members</div>
                            <div class="stat-sub">of 30 capacity</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-num stat-num--success">5</div>
                            <div class="stat-lbl">Payment Confirmed</div>
                            <div class="stat-sub">3 pending payment</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-num stat-num--primary">£ 250</div>
                            <div class="stat-lbl">Revenue Collected</div>
                            <div class="stat-sub">5 × £50 paid</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-num stat-num--warning">3</div>
                            <div class="stat-lbl">Days to Event</div>
                            <div class="stat-sub">10 Mar 2026, 3:00 PM</div>
                        </div>
                    </div>
                </div>

                <!-- ── MAIN ── -->
                <div class="rc-card pb">
                    <!-- Table header -->
                    <div class="row align-items-center g-2 mb-3">
                        <div class="col-auto">
                            <div class="tbl-title">
                                <i class="fi fi-rr-users"></i>
                                Registered Members List
                                <span class="cnt-badge">8</span>
                            </div>
                        </div>
                        <div class="col d-flex justify-content-end align-items-center gap-2 flex-wrap">
                            <div class="search-wrap">
                                <i class="fi fi-rr-search"></i>
                                <input type="text" class="search-input" placeholder="Search members…" oninput="filterMembers(this.value)"/>
                            </div>
                            <select class="filter-select" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="Student">Student</option>
                                <option value="PhD Applicant">PhD Applicant</option>
                                <option value="Faculty">Faculty</option>
                                <option value="PhD Candidate">PhD Candidate</option>
                            </select>
                            <button class="btn-rc btn-rc-primary add-btn" onclick="toggleAddForm()">
                            <i class="fi fi-rr-plus"></i> Add New
                            </button>
                        </div>
                    </div>
                    <!-- Inline Add Form -->
                    <div id="inlineAddForm" class="inline-form" style="display:none;">
                        <div class="inline-form__header">
                            <span class="inline-form__title">Add New Member</span>
                            <button onclick="toggleAddForm()" class="inline-form__close">×</button>
                        </div>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3 form-group">
                                <label class="form-label">Membership No. <span class="req">*</span></label>
                                <div class="inline-input-wrap">
                                <input id="inlineMembershipInput" type="text" class="form-control inline-input" placeholder="e.g. MEM-00512" autocomplete="off" oninput="inlineLookup(this.value)"/>
                                <div id="inlineSpinner" class="inline-spinner">
                                    <i class="fi fi-rr-rotate-right"></i>
                                </div>
                                </div>
                                <div id="inlineHint" class="inline-hint">Enter membership number to lookup</div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">Member Name</label>
                                <input id="inlineNameInput" type="text" class="form-control inline-input inline-input--ro" placeholder="Auto-filled" readonly/>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">Payment <span class="req">*</span></label>
                                <select id="inlinePayment" class="form-control inline-input">
                                <option value="">— Select —</option>
                                <option value="paid">Paid</option>
                                <option value="waived">Waived</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Note</label>
                                <input id="inlineNote" type="text" class="form-control inline-input" placeholder="Optional note…"/>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button onclick="submitInlineForm()" class="btn-rc btn-rc-primary submit-btn">Add Member</button>
                        </div>
                        <div id="inlineError" class="inline-error" style="display:none;"></div>
                    </div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Member</th>
                                    <th>Country</th>
                                    <th>Role</th>
                                    <th>Payment</th>
                                    <th>Attendance</th>
                                    <th>Register Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- 1 -->
                                <tr>
                                    <td><span class="sl-num">01</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Mostafijur Rahman</span>
                                                <span class="member_ref">2502-1008-02</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar"> 
                                                    <img src="{{ asset('assets/img/flags/4x3/tr.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Turkey</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-applicant">PhD Applicant</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Paid</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Confirmed</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 2 -->
                                <tr>
                                    <td><span class="sl-num">02</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Researcher Account</span>
                                                <span class="member_ref">26 06 00 06</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/om.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Oman</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-research"><span class="role-dot"></span>Research Professional</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Paid</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Confirmed</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 3 -->
                                <tr>
                                    <td><span class="sl-num">03</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Teacher Account</span>
                                                <span class="member_ref">26 05 00 05</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/kw.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Kuwait</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-faculty"><span class="role-dot"></span>Academic Faculty</div>
                                    </td>
                                    <td>
                                        -
                                    </td>
                                    <td>
                                        <div class="gen-badge orange">Pending</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 4 -->
                                <tr>
                                    <td><span class="sl-num">04</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/pk.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Post Doc Account</span>
                                                <span class="member_ref">26 04 00 04</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/ng.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Nigeria</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-postdoc"><span class="role-dot"></span>Postdoctoral Researcher</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Paid</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge red">Cancelled</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 5 -->
                                <tr>
                                    <td><span class="sl-num">05</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo PhD Student</span>
                                                <span class="member_ref">26 03 00 03</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">United Kingdom</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-student"><span class="role-dot"></span>PhD Student</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge dark_blue">Waived</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Confirmed</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 6 -->
                                <tr>
                                    <td><span class="sl-num">06</span></td>
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Student Account</span>
                                                <span class="member_ref">26 01 00 01</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Bangladesh</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-student"><span class="role-dot"></span>Student</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Paid</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Confirmed</div>
                                    </td>
                                    <td>
                                        22 Feb 2026
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- PAGINATION -->
                        <div class="table-pagination d-flex align-items-center justify-content-between">
                            <span class="page-info">Showing 1–6 of 6 members</span>
                            <div class="d-flex gap-1">
                                <button class="page-btn"><i class="fi fi-rr-angle-left"></i></button>
                                <button class="page-btn active">1</button>
                                <button class="page-btn"><i class="fi fi-rr-angle-right"></i></button>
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
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ── COUNTDOWN ──
    (function(){
    const target = new Date('2026-03-27T15:00:00');
    const pad = n => String(n).padStart(2,'0');
    function tick(){
        const diff = target - new Date();
        if(diff <= 0){ document.getElementById('countdown-units').innerHTML = '<div style="font-size:13px;font-weight:700;color:var(--accent);padding:8px 0;">Event has started!</div>'; return; }
        const d=Math.floor(diff/86400000), h=Math.floor((diff%86400000)/3600000),
            m=Math.floor((diff%3600000)/60000), s=Math.floor((diff%60000)/1000);
        document.getElementById('cd-days').textContent  = pad(d);
        document.getElementById('cd-hours').textContent = pad(h);
        document.getElementById('cd-mins').textContent  = pad(m);
        document.getElementById('cd-secs').textContent  = pad(s);
    }
    tick(); setInterval(tick,1000);
    })();

    // ── MEMBERS DB ──
    const memberDB = {
    'MEM-00512': 'Farhan Kabir',
    'MEM-00518': 'Taslima Akter',
    'MEM-00524': 'Sabbir Ahmed',
    'MEM-00531': 'Roksana Parvin',
    'MEM-00537': 'Nasim Uddin',
    'MEM-00543': 'Mithila Chowdhury',
    'MEM-00549': 'Zahirul Islam',
    'MEM-00555': 'Ayasha Siddiqua',
    };

    const registeredNums = new Set([
    'MEM-00421','MEM-00435','MEM-00448','MEM-00461','MEM-00477',
    'MEM-00489','MEM-00492','MEM-00505'
    ]);

    // ── INLINE FORM ──
    function toggleAddForm() {
    const form = document.getElementById('inlineAddForm');
    const isHidden = form.style.display === 'none';
    form.style.display = isHidden ? 'block' : 'none';
    if (isHidden) {
        document.getElementById('inlineMembershipInput').value = '';
        document.getElementById('inlineNameInput').value = '';
        document.getElementById('inlinePayment').value = '';
        document.getElementById('inlineNote').value = '';
        document.getElementById('inlineError').style.display = 'none';
        document.getElementById('inlineHint').textContent = 'Enter membership number to lookup';
        document.getElementById('inlineHint').style.color = 'var(--text-muted)';
        setTimeout(() => document.getElementById('inlineMembershipInput').focus(), 50);
    }
    }

    let inlineLookupTimer;
    function inlineLookup(val) {
    clearTimeout(inlineLookupTimer);
    val = val.trim().toUpperCase();
    const nameField = document.getElementById('inlineNameInput');
    const hint      = document.getElementById('inlineHint');
    const spinner   = document.getElementById('inlineSpinner');
    nameField.value = '';
    if (!val) {
        hint.textContent = 'Enter membership number to lookup';
        hint.style.color = 'var(--text-muted)';
        return;
    }
    spinner.style.display = 'block';
    hint.textContent = 'Searching…';
    hint.style.color = 'var(--text-muted)';
    inlineLookupTimer = setTimeout(() => {
        spinner.style.display = 'none';
        if (registeredNums.has(val)) {
        hint.textContent = 'Already registered for this event.';
        hint.style.color = 'var(--warning)';
        } else if (memberDB[val]) {
        nameField.value = memberDB[val];
        hint.textContent = '✓ Member found';
        hint.style.color = 'var(--success)';
        } else {
        hint.textContent = 'No member found with this number.';
        hint.style.color = 'var(--accent)';
        }
    }, 400);
    }

    function submitInlineForm() {
    const num     = document.getElementById('inlineMembershipInput').value.trim().toUpperCase();
    const name    = document.getElementById('inlineNameInput').value.trim();
    const payment = document.getElementById('inlinePayment').value;
    const note    = document.getElementById('inlineNote').value.trim() || '—';
    const errBox  = document.getElementById('inlineError');
    errBox.style.display = 'none';
    if (!num)     { errBox.textContent = 'Please enter a membership number.'; errBox.style.display = 'block'; return; }
    if (!name)    { errBox.textContent = 'Member not found — enter a valid membership number.'; errBox.style.display = 'block'; return; }
    if (!payment) { errBox.textContent = 'Please select a payment status.'; errBox.style.display = 'block'; return; }
    if (registeredNums.has(num)) { errBox.textContent = 'This member is already registered.'; errBox.style.display = 'block'; return; }
    addRow(num, name, payment, note);
    registeredNums.add(num);
    toggleAddForm();
    }

    function addRow(num, name, payment, note) {
    const tbody   = document.getElementById('membersBody');
    const rows    = tbody.querySelectorAll('tr');
    const sl      = String(rows.length + 1).padStart(2, '0');
    const dateStr = new Date().toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
    const payLabel = payment.charAt(0).toUpperCase() + payment.slice(1);
    const tr = document.createElement('tr');
    tr.style.animation = 'fadeUp 0.25s ease-out both';
    tr.innerHTML = `
        <td>${sl}</td>
        <td><span class="member-name-cell"><span class="flag-emoji">🇧🇩</span><div><strong style="color:var(--navy);display:block;">${name}</strong><span style="font-size:11px;color:var(--text-muted);font-family:monospace;">${num}</span></div></span></td>
        <td><span style="font-size:13px;font-weight:600;color:var(--navy);">🇧🇩 Bangladesh</span></td>
        <td><span class="user-type-pill student">Student</span></td>
        <td><span class="pay-status ${payment}">${payLabel}</span></td>
        <td><span class="att-status pending">Pending</span></td>
        <td>${dateStr}</td>
        <td><span style="font-size:12px;color:var(--text-muted);">${note || '—'}</span></td>
        <td><button class="remove-btn" onclick="removeRow(this)">Remove</button></td>
    `;
    tbody.appendChild(tr);
    renumber();
    }

    function removeRow(btn) {
    const tr = btn.closest('tr');
    const memSpan = tr.querySelector('td:nth-child(2) span[style*="monospace"]');
    const num = memSpan ? memSpan.textContent.trim() : '';
    registeredNums.delete(num);
    tr.style.transition = 'opacity 0.2s';
    tr.style.opacity = '0';
    setTimeout(() => { tr.remove(); renumber(); }, 200);
    }

    function renumber() {
    document.querySelectorAll('#membersBody tr').forEach((tr, i) => {
        tr.cells[0].textContent = String(i + 1).padStart(2, '0');
    });
    }

    function filterMembers(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const name = tr.cells[1] ? tr.cells[1].textContent.toLowerCase() : '';
        tr.style.display = name.includes(q) ? '' : 'none';
    });
    }

    function filterByType(type) {
    document.querySelectorAll('#membersBody tr').forEach(tr => {
        const pill = tr.querySelector('.user-type-pill');
        tr.style.display = (!type || (pill && pill.textContent.trim() === type)) ? '' : 'none';
    });
    }
</script>
@endpush
