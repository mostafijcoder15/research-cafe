@extends('research_cafe.layouts.master')
@push('title') {{ $eventDetails->title }} @endpush
@push('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
<style>
/* ── Hero ── */
.hero{
    padding-top: 0;
    padding-bottom: 24px;
    background: #fff;
}
.hero .audience-badge{
    background: var(--primary);
    font-size: 14px;
    font-weight: 400;
    color: #fff;
    border-radius: 20px;
    padding: 0 22px;
    right: 0;
    top: 2rem;
    position: absolute;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    z-index: 2;
}
.hero .audience-badge span:last-child {
    margin-left: 1rem;
    padding-left: 1rem;
    padding-top: 10px;
    padding-bottom: 10px;
    border-left: 1px solid #9a95bf;
}
.workshop-page .hero .audience-badge {
    background: var(--success);
}
.workshop-page .hero .audience-badge span:last-child {
    border-left: 1px solid #91c2a6;
}
.course-page .hero .audience-badge {
    background: var(--accent-c);
}
.course-page .hero .audience-badge span:last-child {
    border-left: 1px solid #c18f7c;
}
.hero .audience-badge.espresso {
    background: dodgerblue;
}
.hero .audience-badge.double-shot {
    background: #8d6400;
}
.hero .audience-badge.cafe-talk {
    background: darkcyan;
}
.hero .hero-banner{
    width: 100%;
    aspect-ratio: 1200 / 630;
    overflow: hidden;
    z-index: 2;
    position: inherit;
    max-height: 250px;
}
.hero .hero-banner img{
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
}
.hero .hero-banner.no-banner{
    background: #433e6b;
    max-height: 105px;
}
.hero .hero-banner.no-banner::before{
    content: "";
    position: absolute;
    width: 700px;
    height: 700px;
    top: -540px;
    left: 700px;
    border-radius: 50%;
    background: rgb(56 51 93);
}
.hero .hero-banner.no-banner::after{
    content: "";
    position: absolute;
    width: 500px;
    height: 600px;
    top: -510px;
    right: -250px;
    border-radius: 50%;
    background: #433e6b;
}
.hero .hero-content .info-box {
    margin-top: 24px;
    margin-bottom: 12px;
}
.hero .hero-content .info-box .gen-badge.awaiting-approval {
    background: #fbf4d7;
    color: #d97706;
}
.hero .hero-content .info-box .gen-badge .pulse-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
    animation: pulse 2s infinite;
    margin-right: 5px;
}
.workshop-page .hero .hero-content .info-box .gen-badge.format {
    background: var(--success-soft);
    color: var(--success);
}
.course-page .hero .hero-content .info-box .gen-badge.format {
    background: var(--accent-soft);
    color: var(--accent-c);
}
.hero .hero-content .info-box .info-line {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
}
.hero .hero-content .info-box .info-line i {
    font-size: 14px;
    top: 2px;
    position: relative;
    color: var(--primary);
}
.hero .hero-content .info-box .info-line img {
    width: 20px;
    border-radius: 4px;
}
.workshop-page .hero .hero-content .info-box .info-line .fi{
    color: var(--success);
}
.course-page .hero .hero-content .info-box .info-line .fi{
    color: var(--accent-c);
}
.hero .hero-content h1 {
    font-size: 1.25rem !important;
    font-weight: 700;
    color: #161c2d;
    line-height: 1.5;
    margin-top: 10px;
    margin-bottom: 4px;
}
.hero .hero-content .hero-sub {
    max-width: 100%;
}
.hero .hero-content .hero-stat {
    display: flex;
	align-items: center;
	gap: 10px;
	background: var(--surface);
	backdrop-filter: blur(10px);
	border: 1px solid rgba(91, 91, 214, 0.13);
	border-radius: 10px;
	padding: 10px 16px 10px 12px;
}
.hero .hero-content .hero-stat .hero-stat-icon {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	flex-shrink: 0;
	display: flex;
	justify-content: center;
	font-size: 14px;
    line-height: 36px;
    background: rgba(91, 91, 214, 0.1);
}
.hero .hero-content .hero-stat .hero-stat-icon .fi {
	color: var(--primary);
}
.workshop-page .hero .hero-content .hero-stat .hero-stat-icon {
    background: #e4f7ee;
}
.workshop-page .hero .hero-content .hero-stat .hero-stat-icon .fi {
    color: #2e9e61;
}
.course-page .hero .hero-content .hero-stat .hero-stat-icon {
    background: #fdecea;
}
.course-page .hero .hero-content .hero-stat .hero-stat-icon .fi {
    color: #c0392b;
}
.hero .hero-content .hero-stat .hero-stat-val {
	font-size: .85rem;
    font-weight: 500;
	color: var(--navy);
	line-height: 1;
	letter-spacing: -0.2px;
}
.hero .hero-content .hero-stat .hero-stat-icon img {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    object-fit: cover;
    display: block;
}
.hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    font-size: 11px;
    font-weight: 700;
    line-height: 32px;
    letter-spacing: 0.2px;
    color: var(--primary);
}
.workshop-page .hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    color: #2e9e61;
}
.course-page .hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    color: #c0392b;
}
.hero .hero-content .hero-stat .hero-stat-val.host-name {
    line-height: 1.25;
}
.hero .hero-content .event-by {
    display: flex;
    align-items: center;
    gap: 11px;
    transition: background 0.15s;
}
.hero .hero-content .event-by img {
    border-radius: 8px;
    width: 32px;
    height: 32px;
    object-fit: cover;
}
.hero .hero-content .event-by .flex-info {
    flex: 1;
    min-width: 0;
}
.hero .hero-content .event-by .flex-info .flex-label {
    font-size: 12px;
    font-weight: 400;
    color: var(--text-muted);
    line-height: 1.25;
}
.hero .hero-content .event-by .bold-line-sm {
    font-weight: 500;
}

/* ── Status Bar ── */
@keyframes pulse {

	0%,
	100% {
		opacity: 1
	}

	50% {
		opacity: 0.3
	}
}

/* ── Cards ── */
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
.description {
	font-size: 14px;
	line-height: 1.85;
	color: var(--text-prose);
    font-weight: 400;
}
.description p {
	margin-bottom: 12px;
}
.description p:last-child {
	margin-bottom: 0;
}
.description p span {
    font-size: .875rem !important;
    /* color: #161c2d !important; */
    color: var(--navy) !important;
}

.about-bottom {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--border);
}

.audience-flex-box {
    display: flex;
    /* align-items: center; */
    gap: 11px;
    transition: background 0.15s;
}
.audience-flex-box .flex-icon {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft);
    line-height: 32px;
    text-align: center;
    margin-top: 3px;
}
.audience-flex-box .flex-icon .fi {
    font-size: 14px;
    color: var(--primary);
}
.audience-flex-box .flex-info {
    flex: 1;
    min-width: 0;
}
.audience-flex-box .flex-info .flex-label {
    font-size: 12px;
    font-weight: 700;
    /* color: var(--text-muted); */
}
.audience-flex-box .flex-info .icon-text .item .fi {
    margin-right: 3px;
}
.audience-flex-box .meta-row {
	display: flex;
	flex-wrap: wrap;
	gap: 10px 24px;
	/* margin-top: 22px;
	padding-top: 18px;
	border-top: 1px solid var(--border); */
	align-items: center;
    width: 100%;
}
.audience-flex-box .meta-item {
	display: flex;
	align-items: center;
	gap: 6px;
	font-size: 13px;
	font-weight: 500;
	color: #4e4b6e;
    display: block;
    padding-left: 6.5rem;
    text-indent: -6.5rem;
}
.audience-flex-box .meta-item strong {
	font-weight: 500;
	color: var(--navy);
}
.audience-flex-box .meta-item i {
	color: var(--primary);
	font-size: 14px;
	margin-right: 4px;
    top: 1px;
    position: relative;
}

.sec-label::before{
    display: none;
}

/* Learn grid */
.learn-item {
	display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 9px;
    font-weight: 500;
    color: #585757;
}
.learn-item i {
	color: var(--primary);
	flex-shrink: 0;
	font-size: 16px;
	margin-top: 1px;
}

.pill-row {
	display: flex;
	flex-wrap: wrap;
	gap: 7px;
}
.req-item {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	font-size: 13px;
	font-weight: 500;
    color: #585757;
	line-height: 1.5;
	margin-bottom: 9px;
}
.req-item:last-child {
	margin-bottom: 0;
}
.req-dot {
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: var(--primary);
	flex-shrink: 0;
	margin-top: 6px;
}
.divider {
	height: 1px;
	background: var(--border);
	margin: 20px 0;
}
.sub-label {
	font-size: 11px;
	font-weight: 800;
	color: var(--text-sublabel);
	text-transform: uppercase;
	letter-spacing: 1px;
	margin-bottom: 10px;
}

/* Agenda */
.agenda-row {
	display: flex;
	gap: 16px;
	align-items: flex-start;
	padding: 15px 0;
	border-bottom: 1px solid var(--border);
}
.agenda-row:first-of-type {
	padding-top: 0;
}
.agenda-row:last-child {
	border-bottom: none;
	padding-bottom: 0;
}
.agenda-row .ag-title {
	font-size: .85rem;
    font-weight: 500;
    color: #585757;
}
.agenda-row .ag-desc {
	font-size: .825rem;
    font-weight: 300;
    color: var(--text-muted);
    margin-top: 3px;
    line-height: 1.5;
}
.agenda-row .ag-dur {
	font-size: 11px;
	font-weight: 700;
	color: var(--text-sublabel);
	background: var(--surface-alt);
	padding: 3px 9px;
	border-radius: 4px;
	flex-shrink: 0;
	white-space: nowrap;
}
.workshop-page .agenda-row .gen-bdg-bold{
    background: var(--success-soft);
    color: var(--success);
}
.course-page .agenda-row .gen-bdg-bold{
    background: var(--accent-soft);
    color: var(--accent-c);
}

/* Speakers */
.spk-row {
	display: flex;
	gap: 12px;
	align-items: flex-start;
	padding: 18px 0;
	border-bottom: 1px solid var(--border);
}
.spk-row:first-of-type {
	padding-top: 0;
}
.spk-row:last-child {
	border-bottom: none;
	padding-bottom: 0;
}

.spk-row .spk-ava {
	width: 42px;
	height: 42px;
	border-radius: 10px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 15px;
	font-weight: 800;
	flex-shrink: 0;
    border: 1px solid;
    margin-top: 4px;
    color: var(--primary);
}
.spk-row .spk-ava img {
	border-radius: 6px;
    width: 100%;
    height: 100%;
}
.spk-row .spk-name {
	font-size: .85rem;
    font-weight: 500;
    color: #585757;
}
.spk-row .spk-role {
	font-size: .825rem;
    color: #737578;
    line-height: 1.25;
    font-weight: 300;
}
.spk-row .spk-bio {
	font-size: 13px;
	color: var(--text-body);
	line-height: 1.7;
	font-weight: 400;
}


/* ── Sidebar ── */
.sidebar-col {
	position: sticky;
	top: 76px;
}

/* Reg card */
.reg-card {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	border: 1px solid var(--border);
	box-shadow: 0 4px 24px rgba(91, 91, 214, 0.08);
}
.reg-card .reg-card-hero {
	padding: 22px 22px 20px;
	background: linear-gradient(135deg, #232045 0%, #413b86 40%, #413b85 100%);
	position: relative;
	overflow: hidden;
}
.reg-card .reg-card-hero::before {
	content: '';
	position: absolute;
	width: 160px;
	height: 160px;
	border-radius: 50%;
	border: 28px solid rgba(255, 255, 255, 0.08);
	right: -40px;
	top: -50px;
}
.reg-card .reg-card-hero::after {
	content: '';
	position: absolute;
	width: 80px;
	height: 80px;
	border-radius: 50%;
	border: 16px solid rgba(255, 255, 255, 0.06);
	right: 20px;
	top: 10px;
}
.event-page .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #5b5bd6 40%, #5b5bd6 100%);
}
.workshop-page .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #2e9e61 40%, #38a26a 100%);
}
.course-page .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #c43e0e 40%, #c6481c 100%);
}
.reg-card .reg-fee-pill {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	background: rgba(255, 255, 255, 0.15);
	color: #fff;
	font-size: 11px;
	font-weight: 500;
	letter-spacing: 0.4px;
	padding: 5px 14px;
	border-radius: 4px;
	border: 1px solid rgba(255, 255, 255, 0.22);
	margin-bottom: 12px;
}
.reg-card .reg-heading {
	font-size: 17px;
	font-weight: 600;
	color: #fff;
	letter-spacing: -0.3px;
	line-height: 1.2;
    background: rgba(255, 255, 255, 0.15);
    padding: 5px 14px 7px;
    border-radius: 4px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    /* width: fit-content; */
    margin-bottom: 12px;
}
.reg-card .reg-heading .fi{
    top: 2px;
    position: relative;
    margin-right: 8px;
}
.reg-card .booking-ref {
	margin-top: 10px;
}
.reg-card .booking-ref .item {
	color: #fff;
    font-weight: 300;
}
.reg-card .booking-ref .item strong {
	color: #fff;
    margin-left: 2px;
}
.reg-card .booking-ref-note {
	margin-top: 10px;
	font-size: 11px;
	color: rgba(255, 255, 255, 0.85);
	line-height: 1.5;
	display: flex;
	align-items: flex-start;
	gap: 8px;
}
.reg-card .booking-ref-note i {
	font-size: 13px;
	margin-top: 1px;
	flex-shrink: 0;
}
.reg-card .reg-sub {
	font-size: 12px;
	color: rgba(255, 255, 255, 0.6);
}

.reg-card .info-item {
    display: flex;
    gap: 8px;
    font-size: 13px;
    color: #fff;
    font-weight: 300;
    margin-top: 6px;
}
.reg-card .info-item .fi {
    flex-shrink: 0;
    margin-top: 2px;
    font-size: 11px;
}
.reg-card .info-item .fi.fi-rr-ticket {
    display: inline-block;
    transform: rotate(270deg);
    top: -1px;
    position: relative;
    left: 1px;
}
.reg-card .info-item strong {
    font-weight: 500;
}
.reg-card .info-item.status {
    align-items: flex-start;
    gap: 8px;
    margin: 0;
    padding: 12px 22px;
    border-radius: 0;
    color: #374151;
    font-weight: 400;
    line-height: 1.4;
}
.reg-card .info-item.status .fi {
    margin-top: 2px;
    font-size: 11px;
}
.reg-card .info-item.status .status-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.reg-card .info-item.status .status-title {
    font-size: 13px;
    font-weight: 500;
    line-height: 1.3;
}
.reg-card .info-item.status .status-desc {
    font-size: 12px;
    font-weight: 300;
    color: var(--text-muted);
    line-height: 1.45;
}
.reg-card .info-item.status.green {
    background: #e8f7ef;
    border-color: #b7e4c7;
    color: #1e7a4a;
}
.reg-card .info-item.status.green .fi,
.reg-card .info-item.status.green .status-title {
    color: #1e7a4a;
}
.reg-card .info-item.status.red {
    background: #fdecee;
    border-color: #f5c2c7;
    color: #c0392b;
}
.reg-card .info-item.status.red .fi,
.reg-card .info-item.status.red .status-title {
    color: #c0392b;
}
.reg-card .info-item.status.gray {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #4b5563;
}
.reg-card .info-item.status.gray .fi,
.reg-card .info-item.status.gray .status-title {
    color: #4b5563;
}
.reg-card .reg-body {
	padding: 18px 22px 20px;
}
.reg-card .reg-body .icon-box {
	display: grid;
    width: min-content;
    margin: 0 auto;
    text-align: center;
}
.reg-card .reg-body .icon-box .fi {
	font-size: 1.5rem;
}
.reg-card .reg-body .icon-box.green .fi {
    color: #1e7a6a;
}
.reg-card .reg-body .icon-box.orange .fi {
    color: #dc2626;
}
.reg-card .reg-body .icon-box.red .fi {
    color: #d4472a;
}
.reg-card .reg-body .gen_btn {
    padding: .5rem .75rem;
    font-size: .85rem;
    width: 100%;
}
.reg-card .reg-body .gen_btn .fi {
    top: 2px;
    position: relative;
    margin-right: 8px;
}
.reg-card .cap-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 6px;
}
.reg-card .cap-label {
	font-size: 11px;
	color: var(--text-muted);
	font-weight: 500;
}
.reg-card .cap-count {
	font-size: 12px;
	font-weight: 700;
	color: var(--navy);
}
.reg-card .cap-track {
	height: 5px;
	background: var(--primary-soft);
	border-radius: 10px;
	overflow: hidden;
	margin-bottom: 16px;
}
.reg-card .cap-fill {
	height: 100%;
	width: 64%;
	background: linear-gradient(90deg, var(--primary), var(--primary-light));
	border-radius: 10px;
	animation: barFill 1.2s ease;
}
@keyframes barFill {
	from {
		width: 0;
	}

	to {
		width: 64%;
	}
}
.reg-card .reg-note {
	font-size: 13px;
	color: var(--text-muted);
	line-height: 1.5;
	margin-bottom: 14px;
}
.reg-card .reg-note .reg-note-em {
	font-size: 15px;
	font-weight: 700;
}
.reg-card .free-session-block {
    text-align: center;
    margin-bottom: 12px;
}
.reg-card .free-session-block .gen-badge {
    background: #eceaf3;
    color: #6b6888;
    padding: 8px 16px;
    font-size: 13px;
}
.reg-card .free-session-block .gen-badge .fi {
    margin-right: 6px;
    top: 1px;
    position: relative;
}
.reg-card .reg-note .reg-note-missed {
    color: #d4472a;
    font-weight: 700;
}
.reg-card .reg-note .reg-note-date {
    color: var(--navy);
    font-size: 15px;
    font-weight: 700;
}
.reg-card .reg-body .cancel-reservation-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 2px;
    background: #fff;
    color: #e24b4a;
    border: 1.5px solid #f3b4b0;
    border-radius: 10px;
    padding: 0.7rem 1rem;
    font-size: 0.95rem;
    font-weight: 500;
    line-height: 1.2;
    box-shadow: none;
}
.reg-card .reg-body .cancel-reservation-btn .fi {
    font-size: 1rem;
    position: relative;
    top: 1px;
}
.reg-card .reg-body .cancel-reservation-btn:hover,
.reg-card .reg-body .cancel-reservation-btn:focus {
    background: #fff6f6;
    color: #d4472a;
    border-color: #e24b4a;
    box-shadow: none;
}
.reg-card .reg-body .cancel-reservation-btn.is-cancelled,
.reg-card .reg-body .cancel-reservation-btn.is-cancelled:hover,
.reg-card .reg-body .cancel-reservation-btn.is-cancelled:focus {
    background: #fff;
    color: #9aa0a6;
    border-color: #d9dde3;
    cursor: default;
    font-weight: 500;
    opacity: 1;
}
.reg-card .reg-cancelled-note {
    font-size: 13px;
    color: var(--text-muted);
    line-height: 1.5;
    margin-bottom: 14px;
}
.reg-card .reg-cancelled-note strong {
    font-weight: 500;
    color: #2c2c2c;
}
.res-cancel-overlay[hidden] {
    display: none !important;
}
.res-cancel-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    /* background: rgba(17, 24, 39, 0.45); */
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}
.res-cancel-dialog {
    width: min(440px, 100%);
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    padding: 22px 22px 18px;
}
.res-cancel-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
}
.res-cancel-head h2 {
    font-size: 16px !important;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1.35;
    text-transform: uppercase;
}
.res-cancel-close {
    border: 0;
    background: transparent;
    color: #6b7280;
    font-size: 20px;
    line-height: 1;
    padding: 0;
    cursor: pointer;
}
.res-cancel-copy {
    font-size: 14px;
}
.res-cancel-copy strong {
    color: #1a1a1a;
    font-weight: 700;
}
.res-cancel-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--text-muted);
    margin-bottom: 8px;
}
.res-cancel-input {
    /* width: 100%;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    color: #1a1a1a;
    outline: none; */
    background: #fff;
}
.res-cancel-input:focus {
    /* border-color: #c7c9d1; */
}
.res-cancel-error {
    min-height: 18px;
    margin: 6px 0 0;
    color: #d4472a;
    font-size: 12px;
}
.res-cancel-actions {
    display: flex;
    gap: 12px;
}
.res-cancel-actions button {
    flex: 1;
    border-radius: 10px;
    padding: 8px 20px;
    font-size: 0.825rem;
    font-weight: 500;
    line-height: 1.2;
    font-family: "Inter", sans-serif;
    letter-spacing: .2px;
}
.res-cancel-keep {
    background: #fff;
    color: #374151;
    border: 1px solid #d9dde3;
}
.res-cancel-keep:hover {
    background: #f9fafb;
}
.res-cancel-confirm {
    background: #d9433a;
    color: #fff;
    border: 1px solid #d9433a;
}
.res-cancel-confirm:hover {
    background: #c7362e;
    color: #fff;
}
.res-cancel-confirm:disabled {
    opacity: 0.7;
}
.res-cancel-success-panel {
    background: #fff6f6;
    border-radius: 12px;
    padding: 16px;
}
.res-cancel-success-panel h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 2px;
    font-size: 18px !important;
    color: #d4472a;
    font-weight: 500;
    line-height: 1.3;
}
.res-cancel-success-panel h3 .fi {
    color: #d4472a;
    font-size: 16px;
    line-height: 1;
    position: relative;
    top: 1px;
    flex-shrink: 0;
}
.res-cancel-success-panel p {
    margin: 0;
    padding-left: calc(1.15rem + 6px);
    color: #585757;
    font-size: 14px;
    line-height: 1.45;
}
.res-cancel-done {
    width: 100%;
    margin-top: 16px;
    background: #2f6bff;
    color: #fff;
    border: 0;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 15px;
    font-weight: 600;
}
.res-cancel-done:hover {
    background: #2457db;
    color: #fff;
}
.js-cancel-done{
    width: 100%;
    margin-top: 16px;
    padding: 12px 20px;
}

/* Event Details card */
.info-row {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	padding: 9px 0;
	border-bottom: 1px solid var(--border);
}
.info-row:first-of-type {
	padding-top: 0;
}
.info-row:last-child {
	border-bottom: none;
	padding-bottom: 0;
}
.info-row .info-icon {
	color: var(--primary);
	flex-shrink: 0;
	margin-top: 1px;
	font-size: 18px;
}
.info-row .info-key {
	font-size: 10px;
	font-weight: 600;
	color: #5a5780;
	text-transform: uppercase;
	letter-spacing: 0.8px;
	margin-bottom: 2px;
}
.info-row .info-val {
	font-size: 13px;
	font-weight: 400;
	color: var(--navy);
	line-height: 1.4;
}
.info-row .info-val.link {
	color: var(--primary);
	cursor: pointer;
	word-break: break-all;
}

/* Host card */
.session-user .spk-row{
    border-bottom: none;
    margin-bottom: 0;
    align-items: end;
}
.workshop-page .session-user{
    background: var(--success-soft);
    border: 1px solid var(--border);
}
.course-page .session-user{
    background: var(--accent-soft);
    border: 1px solid var(--border);
}
.host-sec-title{
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--navy);
    margin-bottom: 14px;
    padding: 8px 16px;
    border-radius: 8px;
}
.session-user .host-sec-title{
    margin: -26px -28px 14px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}
.session-user .spk-row .d-flex .spk-role{
    margin-top: 1px;
}
.event-page .host-sec-title{
    background: var(--primary-soft);
    color: var(--primary);
}
.workshop-page .host-sec-title{
    color: #fff;
    background: linear-gradient(135deg, #40a670 0%, #d6e6de 40%, #cce9da 100%);
    position: relative;
    overflow: hidden;
}
.workshop-page .host-sec-title::before {
    content: '';
    position: absolute;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    border: 28px solid rgb(116 201 155 / 21%);
    right: -10px;
    top: -20px;
}
.workshop-page .host-sec-title::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 16px solid rgb(129 212 168 / 20%);
    right: 68px;
    top: 10px;
}
.course-page .host-sec-title{
    background: var(--accent-c);
    color: #fff;
    background: linear-gradient(135deg, #c54315cc 0%, #edaa9269 40%, #bc857299 100%);
    position: relative;
    overflow: hidden;
}
.course-page .host-sec-title::before {
    content: '';
    position: absolute;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    border: 28px solid rgb(255 210 210 / 24%);
    right: -10px;
    top: -20px;
}
.course-page .host-sec-title::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 16px solid rgb(255 236 236 / 14%);
    right: 68px;
    top: 10px;
}
.workshop-page .session-user .spk-row .spk-ava{
    background: #2e9e61;
    color: #fff;
    border-color: var(--success-soft);
}
.course-page .session-user .spk-row .spk-ava{
    background: #c0392b;
    color: #fff;
    border-color: var(--accent-soft);
}
.host-row {
	display: flex;
	align-items: center;
	gap: 12px;
	margin-bottom: 14px;
    align-items: start;
}
.host-row .host-ava {
    align-items: center;
    font-size: 18px;
    margin-top: 2px;
    color: var(--primary);
}
.host-row .host-ava img {
	border-radius: 10px;
}
.host-row .host-name {
    font-weight: 500;
    font-size: 0.825rem;
    color: #585757;
}
.host-row .host-name .cert-box-val {
	color: #038b54;
}
.host-row .host-role {
	font-size: 11px;
	color: var(--text-muted);
}

.cert-box {
	background: var(--surface-alt);
	border-radius: 8px;
	padding: 12px 10px;
	text-align: center;
}
.cert-box i {
	color: var(--primary);
	display: block;
	font-size: 20px;
	margin-bottom: 4px;
}
.cert-box .cert-box-lbl {
	font-size: 10px;
	font-weight: 700;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.6px;
	display: block;
}
.cert-box .cert-box-val {
	font-size: 12px;
	font-weight: 700;
	color: var(--success);
	margin-top: 3px;
	display: block;
}

/* Tags card */
@media (max-width: 960px) {
	.sidebar-col {
		position: static;
	}
}

@media (max-width: 600px) {
	.main-wrap {
		padding: 16px 16px 60px;
	}

	.hero-content,
	.status-bar .container-fluid {
		padding-left: 16px;
		padding-right: 16px;
	}
}

.gen-badge.orange {
    color: #dc2626;
}
.gen-badge.orange .s-dot {
    background-color: #dc2626;
}

.social{
    gap: 0.5rem;
    right: 0;
    position: absolute;
    top: 0;
}
.social a:hover{
    opacity: .5;
}
.social .act-link {
    font-size: .775rem;
    font-weight: 400;
}

.workshop-page .info-row .info-icon, .workshop-page .learn-item i, .workshop-page .host-row .host-ava, .workshop-page .audience-flex-box .meta-item i{
    color: #2e9e61;
}
.course-page .info-row .info-icon, .course-page .learn-item i, .course-page .host-row .host-ava, .course-page .audience-flex-box .meta-item i{
    color: #c0392b;
}
.workshop-page .req-dot{
    background: #2e9e61;
}
.course-page .req-dot{
    background: #c0392b;
}
.workshop-page .spk-row .spk-ava{
    color: #2e9e61;
    border-color: #2e9e61;
}
.course-page .spk-row .spk-ava{
    color: #c0392b;
    border-color: #c0392b;
}

.sweet-alert {
    width: 450px !important;
    padding: 3.5rem !important;
    margin-left: -230px !important;
}
.sweet-alert .sa-icon {
    margin-top: 10px;
}
.sweet-alert .lead.text-muted {
    font-size: .9rem;
    font-weight: 200;
    color: #1e1b3a !important;
}
.sweet-alert .lead.text-muted strong {
    color: var(--navy) !important;
    font-weight: 400;
    font-size: .85rem;
}

/* Session type espresso*/
.workshop-page.espresso .hero .hero-content .info-box .gen-badge.format {
    background: #d1e8ff;
    color: #0377e9;
}
.workshop-page.espresso .hero .hero-content .info-box .info-line .fi {
    color: #0377e9;
}
.workshop-page.espresso .hero .hero-content .hero-stat .hero-stat-icon {
    background: #d1e8ff;
}
.workshop-page.espresso .hero .hero-content .hero-stat .hero-stat-icon .fi {
    color: #0377e9;
}
.workshop-page.espresso .hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    color: #0377e9;
}
.workshop-page.espresso .info-row .info-icon, .workshop-page.espresso .learn-item i, .workshop-page.espresso .host-row .host-ava, .workshop-page.espresso .audience-flex-box .meta-item i {
    color: #0377e9;
}
.workshop-page.espresso .agenda-row .gen-bdg-bold {
    background: #d1e8ff;
    color: #0377e9;
}
.workshop-page.espresso .spk-row .spk-ava {
    color: #0377e9;
    border-color: #0377e9;
}
.workshop-page.espresso .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #1e90ff 40%, #1e90ff 100%);
}
.workshop-page.espresso .session-user {
    background: #d1e8ff;
}
.workshop-page.espresso .host-sec-title {
    background: linear-gradient(135deg, #0377e9d6 0%, #0377e921 40%, #0377e957 100%);
}
.workshop-page.espresso .host-sec-title::before {
    border: 28px solid rgb(3 119 233 / 7%);
}
.workshop-page.espresso .host-sec-title::after {
    border: 16px solid rgb(3 119 233 / 8%);
}
.workshop-page.espresso .session-user .spk-row .spk-ava {
    background: #0377e9;
    color: #fff;
    border-color: #d1e8ff;
}
.workshop-page.espresso .req-dot{
    background: #0377e9;
}
/* Session type double-shot*/
.workshop-page.double-shot .hero .hero-content .info-box .gen-badge.format {
    background: #fff1cf;
    color: #8d6400;
}
.workshop-page.double-shot .hero .hero-content .info-box .info-line .fi {
    color: #8d6400;
}
.workshop-page.double-shot .hero .hero-content .hero-stat .hero-stat-icon {
    background: #fff1cf;
}
.workshop-page.double-shot .hero .hero-content .hero-stat .hero-stat-icon .fi {
    color: #8d6400;
}
.workshop-page.double-shot .hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    color: #8d6400;
}
.workshop-page.double-shot .info-row .info-icon, .workshop-page.double-shot .learn-item i, .workshop-page.double-shot .host-row .host-ava, .workshop-page.double-shot .audience-flex-box .meta-item i {
    color: #8d6400;
}
.workshop-page.double-shot .agenda-row .gen-bdg-bold {
    background: #fff1cf;
    color: #8d6400;
}
.workshop-page.double-shot .spk-row .spk-ava {
    color: #8d6400;
    border-color: #8d6400;
}
.workshop-page.double-shot .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #8d6400 40%, #8d6400c2 100%);
}
.workshop-page.double-shot .session-user {
    background: #fff1cf;
}
.workshop-page.double-shot .host-sec-title {
    background: linear-gradient(135deg, #8d6400e8 0%, #8d640024 40%, #8d640042 100%);
}
.workshop-page.double-shot .host-sec-title::before {
    border: 28px solid rgb(141 100 0 / 8%);
}
.workshop-page.double-shot .host-sec-title::after {
    border: 16px solid rgb(141 100 0 / 7%);
}
.workshop-page.double-shot .session-user .spk-row .spk-ava {
    background: #8d6400;
    color: #fff;
    border-color: #fff1cf;
}
.workshop-page.double-shot .req-dot{
    background: #8d6400;
}
/* Session type cafe-talk*/
.workshop-page.cafe-talk .hero .hero-content .info-box .gen-badge.format {
    background: #e0e4e4;
    color: #006a6a;
}
.workshop-page.cafe-talk .hero .hero-content .info-box .info-line .fi {
    color: #006a6a;
}
.workshop-page.cafe-talk .hero .hero-content .hero-stat .hero-stat-icon {
    background: #e0e4e4;
}
.workshop-page.cafe-talk .hero .hero-content .hero-stat .hero-stat-icon .fi {
    color: #006a6a;
}
.workshop-page.cafe-talk .hero .hero-content .hero-stat .hero-stat-icon .host-initials {
    color: #006a6a;
}
.workshop-page.cafe-talk .info-row .info-icon, .workshop-page.cafe-talk .learn-item i, .workshop-page.cafe-talk .host-row .host-ava, .workshop-page.cafe-talk .audience-flex-box .meta-item i {
    color: #006a6a;
}
.workshop-page.cafe-talk .agenda-row .gen-bdg-bold {
    background: #e0e4e4;
    color: #006a6a;
}
.workshop-page.cafe-talk .spk-row .spk-ava {
    color: #006a6a;
    border-color: #006a6a;
}
.workshop-page.cafe-talk .reg-card .reg-card-hero {
    background: linear-gradient(135deg, #232045 0%, #008b8b 40%, #008b8bc9 100%);
}
.workshop-page.cafe-talk .session-user {
    background: #e0e4e4;
}
.workshop-page.cafe-talk .host-sec-title {
    background: linear-gradient(135deg, #086363 0%, #006a6a3d 40%, #006a6a6e 100%);
}
.workshop-page.cafe-talk .host-sec-title::before {
    border: 28px solid rgb(0 106 106 / 8%);
}
.workshop-page.cafe-talk .host-sec-title::after {
    border: 16px solid rgb(0 106 106 / 11%);
}
.workshop-page.cafe-talk .session-user .spk-row .spk-ava {
    background: #006a6a;
    color: #fff;
    border-color: #e0e4e4;
}
.workshop-page.cafe-talk .req-dot{
    background: #006a6a;
}
.back-btn .fi {
    top: 2px;
    position: relative;
    margin-right: 6px;
}
</style>
@endpush
@section('content')
<div class="row details_page
@if($eventDetails->create_type=="event")
event-page
@elseif($eventDetails->create_type=="workshop")
workshop-page 
    @if($eventDetails->session_type == "espresso")
        espresso
    @elseif($eventDetails->session_type == "double_shot")
        double-shot
    @elseif($eventDetails->session_type == "cafe_talk")
        cafe-talk
    @endif
@elseif($eventDetails->create_type=="course")
course-page
@endif
">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            @php
                $create_type = [
                    'event' => 'Event',
                    'workshop' => 'Workshop',
                    'course' => 'Course',
                ];

                $contentType = $create_type[$eventDetails->create_type] ?? 'Event';
            @endphp
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        @php
                            $isHostCreatedContent = (int) $eventDetails->host_status === 1;
                            $isApprovedHost = Auth::guard('researchcafe')->check()
                                && Auth::guard('researchcafe')->user()->host_dashboard_access == 2;
                            $breadcrumbHomeIsConsultant = $isHostCreatedContent && $isApprovedHost;
                        @endphp
                        <li class="breadcrumb-item">
                            <a href="{{ $breadcrumbHomeIsConsultant ? url('consultant-dashboard') : url('dashboard') }}">
                                {{ $breadcrumbHomeIsConsultant ? 'Consultant Dashboard' : 'Home' }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$contentType}} Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                @if($eventDetails->create_type=="event")
                    <a href="{{ url('all-event') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                @elseif($eventDetails->create_type=="workshop")
                    @if($eventDetails->session_type == "espresso")
                        <a href="{{ url('all-workshop-by-session-type') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                    @elseif($eventDetails->session_type == "double_shot")
                        <a href="{{ url('all-workshop-by-session-type') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                    @elseif($eventDetails->session_type == "cafe_talk")
                        <a href="{{ url('all-workshop-by-session-type') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                    @else
                        <a href="{{ url('all-workshop') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                    @endif
                @elseif($eventDetails->create_type=="course")
                    <a href="{{ url('all-course') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to List</a>
                @endif
            </div>
            <div class="col-md-12">

                @php
                    $featuredBannerUrl = '';
                    if (!empty($eventDetails->banner)) {
                        $featuredBannerUrl = tmp_aws_media($eventDetails->banner, '') ?: '';
                    }
                @endphp
                <div class="hero mb-4">
                    <div class="hero-rule"></div>

                    <div class="hero-banner {{ empty($featuredBannerUrl) ? ' no-banner' : '' }}">
                        {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                        @if(!empty($featuredBannerUrl))
                            <img src="{{ $featuredBannerUrl }}" alt="">
                        @endif
                    </div>
                    
                    @php
                        $isFree = $eventDetails->admission_type === 'free';
                        $amount = $eventDetails->admission_amount;
                        $formattedAmount = fmod((float) $amount, 1) == 0
                            ? number_format((float) $amount, 0)
                            : number_format((float) $amount, 2);
                    @endphp

                    <span class="gen-badge audience-badge ms-2
                    @if($contentType == "Workshop")
                        @if($eventDetails->session_type == "espresso")
                            espresso
                        @elseif($eventDetails->session_type == "double_shot")
                            double-shot
                        @elseif($eventDetails->session_type == "cafe_talk")
                            cafe-talk
                        @endif
                    @endif
                    ">
                        @if(!$isFree && !empty($amount))
                            {{ getCurrencyLabel($eventDetails->admission_currency) }} {{ $formattedAmount }}
                        @else
                            Free
                        @endif
                        <span>
                            @if($contentType == "Workshop")
                                @if($eventDetails->session_type == "espresso")
                                    <div class="session-type">
                                        <i class="fi fi-rr-mug-hot-alt me-2"></i>
                                        Espresso Session
                                    </div>
                                @elseif($eventDetails->session_type == "double_shot")
                                    <div class="session-type">
                                        <i class="fi fi-rr-coffee-beans me-2"></i>
                                        Double Shot
                                    </div>
                                @elseif($eventDetails->session_type == "cafe_talk")
                                    <div class="session-type">
                                        <i class="fi fi-rr-pending me-2"></i>
                                        Café Talk
                                    </div>
                                @else
                                    {{ $contentType }}
                                @endif
                            @else
                                {{ $contentType }}
                            @endif
                        </span>
                    </span>

                    <div class="px-4 hero-content">
                        <div class="info-box">
                            <div class="row">
                                @php
                                    $isOnline = $eventDetails->session_format == 'online';
                                    $isInPerson = $eventDetails->session_format == 'in_person';
                                @endphp
                                <div class="col-md-8">
                                    <div class="d-flex">
                                        <div class="info-line me-3">
                                            <span class="gen-badge format">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                                            @if($isInPerson)
                                                <i class="fi fi-rr-marker"></i>
                                                @if($isInPerson && !empty($eventDetails->venue_city))
                                                    {{ $eventDetails->venue_city }}
                                                    @if($eventDetails->venue_city && $eventDetails->venueCountry)
                                                    , 
                                                    @endif
                                                    {{ $eventDetails->venueCountry->name }}
                                                @endif
                                            @endif
                                        </div>
    
                                        @if($eventDetails->audience_country == 1000 || optional($eventDetails->audienceCountry)->name)
                                            @if($eventDetails->audience_country == 1000 || empty(optional($eventDetails->audienceCountry)->name))
                                                <div class="info-line">
                                                    <i class="fi fi-rr-square-info"></i>
                                                    Open to all members
                                                </div>
                                            @else
                                            <div class="info-line">
                                                @if(cn($eventDetails,'audienceCountry'))
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($eventDetails,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    {{cn($eventDetails,'audienceCountry.name')}} members only
                                                @endif
                                            </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $isUnderReview = in_array($eventDetails->action_type, ['pending', 'updated'], true);
                                    $deadlineInEventTz = event_registration_deadline($eventDetails);
                                    $daysLeft = event_registration_days_left($eventDetails);
                                    $registrationClosed = is_event_registration_closed($eventDetails);
                                    $sessionStartDateTime = event_session_start($eventDetails);
                                    $sessionEndDateTime = event_session_end($eventDetails);
                                    // No registration deadline: close when session is live (member timezone)
                                    if (!$registrationClosed && !event_registration_deadline($eventDetails) && $sessionStartDateTime) {
                                        $memberTz = local_tz($cafeUser ?? null);
                                        $memberNow = \Carbon\Carbon::now($memberTz);
                                        $sessionStartMember = $sessionStartDateTime->copy()->setTimezone($memberTz);
                                        if ($memberNow->greaterThanOrEqualTo($sessionStartMember)) {
                                            $registrationClosed = true;
                                        }
                                    }
                                    $sessionEnded = $sessionStartDateTime && $sessionEndDateTime
                                        ? \Carbon\Carbon::now('UTC')->greaterThanOrEqualTo($sessionEndDateTime->copy()->utc())
                                        : false;
                                @endphp
                                <div class="col-md-4 text-end">
                                    @if($isUnderReview)
                                        <span class="gen-badge awaiting-approval">
                                            {{ $eventDetails->action_type === 'updated' ? 'Updated — Awaiting Approval' : 'Awaiting Approval' }}
                                        </span>
                                    @elseif(!$registrationClosed)
                                    <span class="gen-badge green">
                                        <span class="pulse-dot"></span>
                                        Registration Open
                                        @if($daysLeft !== null && $daysLeft >= 0)
                                            <span class="mx-1">&bull;</span>
                                            @if($daysLeft > 0)
                                                <span class="days">{{ $daysLeft }} days left</span>
                                            @else
                                                <span class="days">Last day</span>
                                            @endif
                                        @endif
                                    </span>
                                    @else
                                    <span class="gen-badge red">
                                        {{ $sessionEnded ? 'Session End' : 'Registration Closed' }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            
                        </div>                             
                        <h1>{{ $eventDetails->title }}</h1>
                        <p class="hero-sub">
                            {{ $eventDetails->summary }}
                        </p>

                        <!-- Stats row -->
                        <div class="row">
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Date</div>
                                        @php
                                            $memberTz = local_tz($cafeUser ?? null);
                                            $startDateTime = event_session_start($eventDetails);
                                            $endDateTime = event_session_end($eventDetails);
                                            $startMemberLocal = $startDateTime ? $startDateTime->copy()->setTimezone($memberTz) : null;
                                            $endMemberLocal = $endDateTime ? $endDateTime->copy()->setTimezone($memberTz) : null;
                                        @endphp
                                        <div class="hero-stat-val">{{ $startDateTime ? $startDateTime->format('d M Y') : ($startMemberLocal ? $startMemberLocal->format('d M Y') : '') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-clock"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Time</div>
                                        @php
                                            $tz = event_timezone($eventDetails->time_zone ?? null);
                                            $now = \Carbon\Carbon::now($tz);
                                            $isEnded = $startDateTime && $endDateTime
                                                ? \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc())
                                                : false;
                                        @endphp
                                        <div class="hero-stat-val">
                                            {{ $startMemberLocal ? $startMemberLocal->format('h:i A') : '' }}
                                            –
                                            {{ $endMemberLocal ? $endMemberLocal->format('h:i A') : '' }} 
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-hourglass"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Duration</div>
                                        @php
                                            $tz = event_timezone($eventDetails->time_zone);

                                            $start = $startDateTime ? $startDateTime->copy() : null;
                                            $end = $endDateTime ? $endDateTime->copy() : null;

                                            if ($start && $end && $end->lessThan($start)) {
                                                $end->addDay();
                                            }
                                        @endphp
                                        <div class="hero-stat-val">
                                            @if($start && $end)
                                                @php
                                                    $diff = $start->diff($end);
                                                    $hours = $diff->h;
                                                    $minutes = $diff->i;
                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                @endphp

                                                {{ $hourLabel . $minuteLabel }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    @php
                                        $isSessionSpeaker = $eventDetails->create_type === 'workshop'
                                            && in_array($eventDetails->session_type, [
                                                \App\Models\Event::SESSION_TYPE_ESPRESSO,
                                                \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT,
                                                \App\Models\Event::SESSION_TYPE_CAFE_TALK,
                                            ], true);
                                        $hostMember = $eventDetails->hostMember;
                                        $hostCompany = $eventDetails->hostCompany;
                                        $hostName = '';
                                        $hostPhoto = null;

                                        if ($eventDetails->host_type === 'member' && $hostMember) {
                                            $hostName = trim(($hostMember->first_name ?? '') . ' ' . ($hostMember->last_name ?? ''));
                                            $hostPhoto = $hostMember->profile_photo ?? null;
                                        } elseif ($eventDetails->host_type === 'company' && $hostCompany) {
                                            $hostName = $hostCompany->name ?? '';
                                            $hostPhoto = $hostCompany->logo ?? null;
                                        }

                                        if ($hostName === '') {
                                            $hostName = $eventDetails->event_by ?: '';
                                        }

                                        if (($isCreator ?? false) && !empty($cafeUser?->profile_photo)) {
                                            $hostPhoto = $cafeUser->profile_photo;
                                        }

                                        $rcLogo = 'https://researchadmission.com/cafe/web/images/ra-square-logo-blue.png';

                                        if ($eventDetails->create_type === 'event') {
                                            if ($isCreator ?? false) {
                                                $hostStatLabel = '';
                                                $hostStatValue = "You're the Host";
                                                $hostStatPhoto = !empty($cafeUser?->profile_photo)
                                                    ? tmp_aws_media($cafeUser->profile_photo)
                                                    : null;
                                                $hostStatPhotoIsRemote = true;
                                            } else {
                                                $hostStatLabel = 'Event By';
                                                $hostStatValue = $eventDetails->event_by;
                                                $hostStatPhoto = $rcLogo;
                                                $hostStatPhotoIsRemote = true;
                                            }
                                        } elseif ($isSessionSpeaker) {
                                            if ($isCreator ?? false) {
                                                $hostStatLabel = '';
                                                $hostStatValue = "You're the Speaker";
                                                $hostStatPhoto = $rcLogo;
                                                $hostStatPhotoIsRemote = true;
                                            } else {
                                                $hostStatLabel = 'Session Speaker';
                                                $hostStatValue = $hostName;
                                                $hostStatPhoto = $hostPhoto;
                                                $hostStatPhotoIsRemote = false;
                                            }
                                        } elseif ($eventDetails->create_type === 'course') {
                                            if ($isCreator ?? false) {
                                                $hostStatLabel = '';
                                                $hostStatValue = "You're the Instructor";
                                                $hostStatPhoto = $rcLogo;
                                                $hostStatPhotoIsRemote = true;
                                            } else {
                                                $hostStatLabel = 'Session Instructor';
                                                $hostStatValue = $hostName;
                                                $hostStatPhoto = $hostPhoto;
                                                $hostStatPhotoIsRemote = false;
                                            }
                                        } else {
                                            if ($isCreator ?? false) {
                                                $hostStatLabel = '';
                                                $hostStatValue = "You're the Tutor";
                                                $hostStatPhoto = $rcLogo;
                                                $hostStatPhotoIsRemote = true;
                                            } else {
                                                $hostStatLabel = 'Session Tutor';
                                                $hostStatValue = $hostName;
                                                $hostStatPhoto = $hostPhoto;
                                                $hostStatPhotoIsRemote = false;
                                            }
                                        }

                                        $initialPerson = null;
                                        if ($eventDetails->create_type === 'event' && ($isCreator ?? false)) {
                                            $initialPerson = $cafeUser ?? null;
                                        } elseif ($eventDetails->host_type === 'member' && $hostMember) {
                                            $initialPerson = $hostMember;
                                        }
                                        $firstInitial = $initialPerson && !empty($initialPerson->first_name) ? strtoupper($initialPerson->first_name[0]) : '';
                                        $lastInitial = $initialPerson && !empty($initialPerson->last_name) ? strtoupper($initialPerson->last_name[0]) : '';
                                        $hostStatInitials = $firstInitial . $lastInitial;
                                    @endphp
                                    <div class="hero-stat-icon">
                                        @if(!empty($hostStatPhoto))
                                            <img src="{{ $hostStatPhotoIsRemote ? $hostStatPhoto : tmp_aws_media($hostStatPhoto) }}" alt="{{ $eventDetails->create_type === 'event' && !($isCreator ?? false) ? 'Research Cafe' : '' }}">
                                        @elseif($hostStatInitials !== '')
                                            <span class="host-initials">{{ $hostStatInitials }}</span> 
                                        @endif
                                    </div>
                                    <div>
                                        @if($hostStatLabel !== '')
                                            <div class="stat-label mt-0">{{ $hostStatLabel }}</div>
                                        @endif
                                        <div class="hero-stat-val host-name">{{ $hostStatValue }}</div>
                                    </div>

                                    {{--
                                    <div class="event-by big">
                                        @php
                                            $statusBarPhoto = 'https://researchadmission.com/cafe/web/images/ra-square-logo-blue.png';
                                            if (($isCreator ?? false) && !empty($cafeUser?->profile_photo)) {
                                                $statusBarPhoto = tmp_aws_media($cafeUser->profile_photo);
                                            }
                                        @endphp
                                        <img src="{{ $statusBarPhoto }}" height="32" width="32" alt="">
                                        <div class="flex-info">
                                            @if($isCreator ?? false)
                                                @php
                                                    $roleMeta = [
                                                        'event'    => 'Host',
                                                        'workshop' => 'Tutor',
                                                        'course'   => 'Instructor',
                                                    ];
                                                    $creatorRole = $roleMeta[$eventDetails->create_type] ?? 'Host';
                                                    if ($eventDetails->create_type === 'workshop' && in_array($eventDetails->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true)) {
                                                        $creatorRole = 'Speaker';
                                                    }
                                                    $sessionWord = $eventDetails->create_type === 'event' ? 'event' : 'session';
                                                @endphp
                                                <div class="flex-label">
                                                    <div class="bold-line-sm">
                                                        {{ trim(($cafeUser->first_name ?? '') . ' ' . ($cafeUser->last_name ?? '')) ?: $eventDetails->event_by }}
                                                    </div>
                                                    You're the {{ $creatorRole }}.
                                                </div>
                                            @else
                                                <div class="flex-label">
                                                    <div class="bold-line-sm">
                                                        {{  $eventDetails->event_by }}
                                                    </div>
                                                    @if($eventDetails->create_type === 'workshop' && in_array($eventDetails->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                                        Session By
                                                    @else
                                                        {{ $contentType }} By
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 align-items-start">
                    <!-- ── LEFT COLUMN ── -->
                    <div class="col-12 col-lg-8 col-xl-8">
                        <!-- About -->
                        <div class="rc-card pb mb-4">
                            <div class="sec-label">About This {{$contentType}}</div>
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <div class="description">
                                        {!! $eventDetails->description !!}
                                    </div>
                                </div>
                                <!-- @if(!empty($eventDetails->banner))
                                    <div class="col-md-6">
                                        <div class="review-banner-placeholder">
                                            <img src="{{ $eventDetails->banner ? tmp_aws_media($eventDetails->banner) : asset('/web/images/1200360.png') }}"
                                            class="img-fluid rounded"
                                            alt="">
                                            {{-- <i class="fi fi-rr-picture d-flex"></i>
                                            <span class="text-muted-sm">Event Banner</span> --}}
                                        </div>
                                    </div>
                                @endif -->
                            </div>
                            <div class="about-bottom">
                                <div class="row">
                                    <div class="col-md-12">
                                        @if($eventDetails->audiences && $eventDetails->audiences->isNotEmpty())
                                        <div class="audience-flex-box">
                                            <div class="meta-row">
                                                <div class="meta-item">
                                                    <i class="fi fi-rr-users"></i>
                                                    Suitable for:
                                                    @php
                                                        $audienceList = [
                                                            1 => 'Student',
                                                            2 => 'PhD Applicant',
                                                            3 => 'PhD Candidate',
                                                            4 => 'Post Doctoral Researcher',
                                                            5 => 'Academic Faculty',
                                                            6 => 'Research Professional',
                                                        ];
                                                    @endphp
                                                    @foreach ($eventDetails->audiences as $audience)
                                                        <strong>{{ $audienceList[$audience->audience] ?? '' }}@if(!$loop->last), @endif</strong>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- What You'll Learn -->
                        @if(
                            ($eventDetails->learnings && $eventDetails->learnings->isNotEmpty()) ||
                            ($eventDetails->skills && $eventDetails->skills->isNotEmpty()) ||
                            ($eventDetails->requirements && $eventDetails->requirements->isNotEmpty())
                        )
                            <div class="rc-card pb mb-4">
                                @if($eventDetails->learnings && $eventDetails->learnings->isNotEmpty())
                                    <div class="sec-label">What You'll Learn</div>
                                    @foreach($eventDetails->learnings as $row)
                                        <div class="learn-item">
                                            <i class="fi fi-rr-badge-check"></i>
                                            {{ $row->learning }}
                                        </div>
                                    @endforeach
                                @endif
                                @if($eventDetails->skills && $eventDetails->skills->isNotEmpty())
                                    <div class="divider"></div>
                                    <div class="sub-label">Skills You'll Gain</div>
                                    <div class="pill-row mb-3">
                                        @foreach($eventDetails->skills as $row)
                                            <span class="gen-badge">{{ $row->skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($eventDetails->requirements && $eventDetails->requirements->isNotEmpty())
                                    <div class="divider"></div>
                                    <div class="sub-label">Requirements</div>
                                    @foreach($eventDetails->requirements as $row)
                                        <div class="req-item">
                                            <div class="req-dot"></div>
                                            {{ $row->requirement }}
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                        <!-- Agenda -->
                        @if($eventDetails->sessions && count($eventDetails->sessions) > 0)
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">Session Agenda</div>
                                @foreach($eventDetails->sessions as $sns)
                                    <div class="agenda-row">
                                        <div class="gen-bdg-bold">
                                            {{ \Carbon\Carbon::parse($sns->start_time )->format('h:i A') }}
                                            -
                                            {{ \Carbon\Carbon::parse($sns->end_time )->format('h:i A') }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="ag-title">{{ $sns->session}}</div>
                                            <div class="ag-desc">{{ $sns->description }}</div>
                                        </div>
                                        @php
                                            $start = \Carbon\Carbon::parse($sns->start_time);
                                            $end = \Carbon\Carbon::parse($sns->end_time);

                                            $totalMinutes = $start->diffInMinutes($end);

                                            $hours = floor($totalMinutes / 60);
                                            $minutes = $totalMinutes % 60;
                                        @endphp
                                        <div class="ag-dur">
                                            @if($hours > 0)
                                                {{ $hours }} hr{{ $hours > 1 ? 's' : '' }}
                                            @endif

                                            @if($minutes > 0)
                                                {{ $minutes }} min
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <!-- Speakers -->
                        @if($eventDetails->speakers && count($eventDetails->speakers) > 0)
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">Session Speakers</div>
                                @foreach($eventDetails->speakers as $spk)
                                    <div class="spk-row">
                                        <div class="spk-ava">
                                            @if($spk->photo)
                                                <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker">
                                            @else
                                                <i class="fi fi-rr-user" data-tooltip="Speaker"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="spk-name">{{ $spk->name}}</div>
                                            <div class="spk-role mb-2">{{ $spk->designation }}, {{ $spk->university}}</div>
                                            <div class="spk-bio">{{ $spk->bio }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if($eventDetails->host_member_id || $eventDetails->host_company_id)
                            @if($eventDetails->create_type == "workshop" || $eventDetails->create_type == "course")
                                <div class="rc-card pb mb-4 session-user">
                                    <div class="host-sec-title">
                                        @if($isCreator ?? false)
                                            @if($eventDetails->create_type == "workshop" && in_array($eventDetails->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                                You're the Speaker
                                            @elseif($eventDetails->create_type == "workshop")
                                                You're the Tutor
                                            @elseif($eventDetails->create_type == "course")
                                                You're the Instructor
                                            @endif
                                        @else
                                            @if($eventDetails->create_type == "workshop" && in_array($eventDetails->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                                Speaker's Profile
                                            @elseif($eventDetails->create_type == "workshop")
                                                Tutor's Profile
                                            @elseif($eventDetails->create_type == "course")
                                                Instructor's Profile
                                            @endif
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            @php
                                                $member = $eventDetails->hostMember;
                                                $company = $eventDetails->hostCompany;
                                                $host = $eventDetails->hostMember?->host_member;

                                                $firstInitial = $member && $member->first_name ? strtoupper($member->first_name[0]) : '';
                                                $lastInitial  = $member && $member->last_name ? strtoupper($member->last_name[0]) : '';
                                            @endphp
                                            <div class="spk-row">
                                                <div class="spk-ava">
                                                    @if($eventDetails->host_member_id && $member)
                                                        @php
                                                            $host_photo = optional($eventDetails->hostMember)->profile_photo;
                                                        @endphp
                                                        @if($eventDetails->host_type === 'member')
                                                            @if($host_photo)
                                                                <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                            @else
                                                                {{ $firstInitial }}{{ $lastInitial }}
                                                            @endif
                                                        @endif
                                                    @elseif($eventDetails->host_company_id && $company && $company->logo)
                                                        <img src="{{ tmp_aws_media($company->logo) }}" alt="Host Avatar" class="img-fluid">
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="d-flex">
                                                        <span class="spk-name">
                                                            @if($eventDetails->host_member_id && $member)
                                                                {{ $member->first_name }}
                                                                {{ $member->last_name }}
                                                            @elseif($eventDetails->host_company_id && $company)
                                                                {{ $company->name }}
                                                            @endif
                                                        </span>
                                                        @if($eventDetails->host_member_id && $member)
                                                            <span class="spk-role ms-2">{{ $member->designation ?? '' }}</span>
                                                        @endif
                                                    </div>

                                                    @if($eventDetails->host_member_id && $member)
                                                        <span class="spk-role">{{ $member->university ?? '' }} &bull; </span>
                                                        <span class="spk-role">{{ optional($member->instituteCountry)->name ?? '' }}</span>
                                                    @endif
                                                    @if($eventDetails->host_member_id && $member && $host)
                                                        <div class="d-flex social">
                                                            @if($host->university_profile_link)
                                                                <a href="{{ $host->university_profile_link }}" class="act-link">University ↗</a>
                                                            @endif
                                                            @if($host->academic_profile_linkedin)
                                                                <a href="{{ $host->academic_profile_linkedin }}" class="act-link">LinkedIn ↗</a>
                                                            @endif
                                                            @if($host->academic_profile_google_scholar)
                                                                <a href="{{ $host->academic_profile_google_scholar }}" class="act-link">Google Scholar ↗</a>
                                                            @endif
                                                            @if($host->academic_profile_orcid)
                                                                <a href="{{ $host->academic_profile_orcid }}" class="act-link">ORCID ↗</a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($eventDetails->host_member_id && $member && $host)
                                                <div class="info-row d-block pt-0">
                                                    <div class="info-key">Bio / Areas of Expertise</div>
                                                    <div class="info-val">
                                                        {{ $host->about_yourself }}
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                    <!-- /left col -->
                    <!-- ── SIDEBAR ── -->
                    <div class="col-12 col-lg-4 col-xl-4">
                        <div class="sidebar-col">
                            <!-- Registration Card -->
                            <div class="reg-card mb-4">
                                @php
                                    $capacity = (int) ($eventDetails->capacity ?? 0);
                                    $totalRegMembers = (int) ($eventDetails->event_reg_members_count ?? 0);
                                    $filledPercent = $capacity > 0 ? ($totalRegMembers / $capacity) * 100 : 0;
                                    $remaining = max($capacity - $totalRegMembers, 0);
                                    $isFull = $capacity > 0 && $remaining === 0;
                                    $is_booked = false;
                                    $reserved = null;

                                    if (!empty($cafeUser?->id)) {
                                        $is_booked = \DB::table('seat_reservation_memberships')
                                            ->where('event_id', $eventDetails->id)
                                            ->where('member_id', $cafeUser->id)
                                            ->exists();

                                        if ($is_booked) {
                                            $reserved = \DB::table('seat_reservation_memberships')
                                                ->where('event_id', $eventDetails->id)
                                                ->where('member_id', $cafeUser->id)
                                                ->first();
                                        }
                                    }

                                    $registrationNote = ($is_booked && $reserved)
                                        ? booked_registration_note($eventDetails, $reserved)
                                        : null;
                                    $detailsFreeAbsenceYear = (int) now()->year;
                                    $detailsAbsentCount = !empty($cafeUser?->id)
                                        ? member_absent_count_for_year($cafeUser->id, $detailsFreeAbsenceYear)
                                        : 0;
                                    $detailsBlockedFromFree = $isFree && $detailsAbsentCount >= 2;
                                @endphp
                                <div class="reg-card-hero">
                                    @if(!$is_booked)
                                        {{-- <div class="reg-fee-pill">
                                            Admission Fee:
                                            @if(!$isFree && !empty($amount))
                                                {{ getCurrencyLabel($eventDetails->admission_currency) }}
                                                {{ $formattedAmount }}
                                            @else
                                                Free
                                            @endif
                                        </div> --}}
                                        <div class="reg-heading">
                                            Reserve Your Spot
                                        </div>

                                        @if($capacity > 0)
                                        <div class="info-item">
                                            <i class="fi fi-rr-ticket"></i>
                                            <div>{{ $isFull ? 'Fully booked' : 'Seats available ' . $remaining }}</div>
                                        </div>
                                        @endif
                                    @else
                                        {{-- <div class="reg-fee-pill">
                                            Status
                                        </div> --}}
                                        <div class="reg-heading">
                                            <i class="fi fi-rr-badge-check"></i>
                                            Registration Confirmed
                                        </div>
                                        @if(!empty($reserved->ref_no))
                                            <div class="info-item">
                                                <i class="fi fi-rr-book-alt"></i>
                                                <div><strong>Booking Ref.</strong> {{ $reserved->ref_no }}</div>
                                            </div>
                                        @endif
                                        {{-- @if(in_array($registrationNote, ['attended', 'withdrawn', 'absent'], true))
                                            @if($registrationNote === 'attended')
                                                <div class="info-item">
                                                    <i class="fi fi-rr-check-circle"></i>
                                                    <div>Thank you for attending the session.</div>
                                                </div>
                                            @elseif($registrationNote === 'withdrawn')
                                                <div class="info-item">
                                                    <i class="fi fi-rr-cross-circle"></i>
                                                    <div>You have cancelled your booking.</div>
                                                </div>
                                            @elseif($registrationNote === 'absent')
                                                <div class="info-item">
                                                    <i class="fi fi-rr-user-time"></i>
                                                    <div>You didn't show up.</div>
                                                </div>
                                            @endif
                                        @endif --}}
                                    @endif
                                    {{-- <div class="reg-sub">Members only · Open registration</div> --}}


                                    @if($isUnderReview)
                                        <div class="info-item">
                                            <i class="fi fi-rr-clock"></i>
                                            <div>Waiting for approval before registration opens</div>
                                        </div>
                                    @elseif(!empty($eventDetails->registration_deadline) && !$is_booked)
                                        @php
                                            $regDeadlineAt = ($deadlineInEventTz ?? \Carbon\Carbon::parse($eventDetails->registration_deadline, event_timezone($eventDetails->time_zone ?? null)))
                                                ->copy()
                                                ->setTimezone($memberTz ?? local_tz($cafeUser ?? null));
                                        @endphp
                                        @if($registrationClosed)
                                        <div class="info-item">
                                            <i class="fi fi-rr-clock"></i>
                                            <div><strong>Registration closed on</strong> <br> {{ $regDeadlineAt->format('d M Y') }},&nbsp;{{ $regDeadlineAt->format('h:i A') }}</div>
                                        </div>
                                        @else
                                        <div class="info-item">
                                            <i class="fi fi-rr-clock"></i>
                                            <div><strong>Registration closes</strong> <br> {{ $regDeadlineAt->format('d M Y') }},&nbsp;{{ $regDeadlineAt->format('h:i A') }}</div>
                                        </div>
                                        @endif
                                    @elseif($registrationClosed && !$is_booked)
                                        <div class="info-item">
                                            <i class="fi fi-rr-clock"></i>
                                            <div>Registration closed</div>
                                        </div>
                                    @elseif($reserved)
                                        <div class="info-item">
                                            <i class="fi fi-rr-clock"></i>
                                            <div><strong>Booked on:</strong> {{ \Carbon\Carbon::parse($reserved->reserved_at,'UTC')->format('d M Y, h:i A') }}</div>
                                        </div>
                                    @endif

                                </div>

                                @if($is_booked && in_array($registrationNote, ['attended', 'withdrawn', 'absent'], true))
                                    @if($registrationNote === 'attended')
                                        <div class="info-item status green">
                                            <i class="fi fi-rr-check-circle"></i>
                                            <div class="status-text">
                                                <span class="status-title">Attended</span>
                                                <span class="status-desc">You attended this session. Thank you for joining.</span>
                                            </div>
                                        </div>
                                    @elseif($registrationNote === 'absent')
                                        <div class="info-item status red">
                                            <i class="fi fi-rr-cross-circle"></i>
                                            <div class="status-text">
                                                <span class="status-title">Absent</span>
                                                <span class="status-desc">You were marked absent for this session.</span>
                                            </div>
                                        </div>
                                    @elseif($registrationNote === 'withdrawn')
                                        <div class="info-item status gray">
                                            <i class="fi fi-rr-sign-out-alt"></i>
                                            <div class="status-text">
                                                <span class="status-title">Withdrawn</span>
                                                <span class="status-desc">You withdrew from this session before it started.</span>
                                            </div>
                                        </div>
                                    @endif
                                @endif

                                <div class="reg-body">

                                    {{-- <div class="cap-row">
                                        <span class="cap-label">Seats filled</span>
                                        <span class="cap-count">{{ $totalRegMembers }} / {{ $capacity }}</span>
                                    </div> --}}
                                    {{-- <div class="cap-track">
                                        <div class="cap-fill" style="width: {{ min(100, $filledPercent) }}%;" ></div>
                                    </div> --}}
                                    {{-- <a href="{{ $isFull ? 'javascript:void(0)' : url('reserve-a-seat-new') . '/' . $eventDetails->id }}">
                                        <button class="reg-btn {{ $isFull ? 'pointer-events-none opacity-50' : '' }}">
                                            <i class="fi fi-rr-check-circle"></i>
                                            Reserve a Seat—  @if(!$isFree && !empty($amount)){{ getCurrencyLabel($eventDetails->admission_currency) }}
                                            {{ $formattedAmount }} @else Free @endif
                                        </button>
                                    </a> --}}
                                    @if($isCreator ?? false)
                                        <div class="icon-box green">
                                            <i class="fi fi-rr-talent-alt"></i>
                                            <span class="gen-badge green">
                                                @if($eventDetails->create_type == 'workshop' && in_array($eventDetails->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                                    You're the Speaker
                                                @elseif($eventDetails->create_type == 'workshop')
                                                    You're the Tutor
                                                @elseif($eventDetails->create_type == 'course')
                                                    You're the Instructor
                                                @else
                                                    You're the session host
                                                @endif
                                            </span>
                                        </div>
                                    @else
                                        @if($isUnderReview)
                                            <div class="icon-box orange">
                                                <i class="fi fi-rr-hourglass"></i>
                                                <span class="gen-badge orange">This session is under review</span>
                                            </div>
                                        @elseif(!$is_booked)
                                            @if($registrationClosed)
                                                <div class="icon-box red">
                                                    <i class="fi fi-rr-ban"></i>
                                                    <span class="gen-badge red">Registration Closed</span>
                                                </div>
                                            @else
                                                @php
                                                    $detailsReserveUrl = $isFull ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$eventDetails->id);
                                                    $detailsIsInPerson = ($eventDetails->session_format === 'in_person');
                                                    $reserveAudienceList = [
                                                        1 => 'Student',
                                                        2 => 'PhD Applicant',
                                                        3 => 'PhD Candidate',
                                                        4 => 'Post Doctoral Researcher',
                                                        5 => 'Academic Faculty',
                                                        6 => 'Research Professional',
                                                    ];
                                                    $reserveLevelMap = [
                                                        1 => 'Student',
                                                        2 => 'PhD Applicant',
                                                        3 => 'PhD Student',
                                                        4 => 'Postdoctoral Researcher',
                                                        5 => 'Academic Faculty',
                                                        6 => 'Research Professional',
                                                    ];
                                                    $detailsUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                                    $detailsAudienceIds = ($eventDetails->audiences && $eventDetails->audiences->isNotEmpty())
                                                        ? $eventDetails->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                        : [];
                                                    $detailsAudienceMatches = empty($detailsAudienceIds) || in_array($detailsUserLevel, $detailsAudienceIds, true);
                                                    $detailsAudienceLabel = empty($detailsAudienceIds)
                                                        ? 'all'
                                                        : collect($detailsAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                                    $detailsCurrentLevelLabel = $reserveLevelMap[$detailsUserLevel] ?? 'Not specified';
                                                    $detailsCountryId = (int) ($eventDetails->audience_country ?? 0);
                                                    $detailsIsOpenToAllLocations = $detailsCountryId == 1000;
                                                    $detailsCountryLabel = $detailsIsOpenToAllLocations
                                                        ? 'all locations'
                                                        : (optional($eventDetails->audienceCountry)->name ?? 'Not specified');
                                                    $detailsCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                                    // audience_country = 1000 → open to all locations (no location warning)
                                                    $detailsLocationMatches = $detailsIsOpenToAllLocations
                                                        || (
                                                            !empty($cafeUser?->present_location)
                                                            && $detailsCountryId > 0
                                                            && (int) $cafeUser->present_location === $detailsCountryId
                                                        );
                                                    // Audience applies to online + in-person; location only for in-person
                                                    $detailsNeedsValidationGate = !$detailsAudienceMatches || ($detailsIsInPerson && !$detailsLocationMatches);
                                                    $detailsItemLabel = 'event';
                                                    if (($eventDetails->create_type ?? '') === 'workshop') {
                                                        $detailsItemLabel = 'workshop';
                                                    } elseif (($eventDetails->create_type ?? '') === 'course') {
                                                        $detailsItemLabel = 'course';
                                                    }
                                                @endphp
                                                @if($detailsBlockedFromFree)
                                                    @php
                                                        $detailsFreeResumeDate = free_session_absence_resume_date($detailsFreeAbsenceYear);
                                                    @endphp
                                                    <div class="free-session-block">
                                                        <span class="gen-badge">
                                                            <i class="fi fi-rr-ban"></i>
                                                            Not Eligible for Free Sessions
                                                        </span>
                                                    </div>
                                                    <div class="reg-note">
                                                        You missed <span class="reg-note-missed">{{ $detailsAbsentCount }} free {{ $detailsAbsentCount === 1 ? 'session' : 'sessions' }}</span> this year, so you can't register for more free sessions until <span class="reg-note-date">{{ $detailsFreeResumeDate }}</span>.You can still register for paid sessions.
                                                    </div>
                                                @else
                                                <a href="{{ $detailsNeedsValidationGate ? 'javascript:void(0)' : $detailsReserveUrl }}"
                                                   @if(!$isFull && $detailsNeedsValidationGate)
                                                       class="js-reserve-seat-location-check"
                                                       data-reserve-url="{{ url('reserve-a-seat-new/'.$eventDetails->id) }}"
                                                       data-audience-match="{{ $detailsAudienceMatches ? '1' : '0' }}"
                                                       data-location-match="{{ $detailsLocationMatches ? '1' : '0' }}"
                                                       data-item-label="{{ $detailsItemLabel }}"
                                                       data-event-country="{{ $detailsCountryLabel }}"
                                                       data-event-audience="{{ $detailsAudienceLabel }}"
                                                       data-current-level="{{ $detailsCurrentLevelLabel }}"
                                                       data-current-location="{{ $detailsCurrentLocationLabel }}"
                                                       data-event-location="{{ $detailsCountryLabel }}"
                                                   @endif
                                                >
                                                    <button class="btn gen_btn mb-3 {{ $isFull ? 'pointer-events-none opacity-50' : '' }}">
                                                        <i class="fi fi-rr-check-circle"></i>
                                                        Reserve a Seat —  @if(!$isFree && !empty($amount)){{ getCurrencyLabel($eventDetails->admission_currency) }}
                                                        {{ $formattedAmount }} @else Free @endif
                                                    </button>
                                                </a>
                                                @endif
                                            @endif
                                            @php
                                            $memberTz = $memberTz ?? local_tz($cafeUser ?? null);
                                            $regCancelBeforeBokking = $startDateTime?->copy()->subHours($isFree ? 10 : 48);
                                            if ($isFree && $regCancelBeforeBokking) {
                                                $regCancelBeforeBokking = $regCancelBeforeBokking->setTimezone($memberTz);
                                            }
                                            // Hide the cancel note once the session is within 10 hours of start.
                                            $tenHoursBeforeStart = $startDateTime?->copy()->subHours(10)->utc();
                                            $showRegCancelNote = $regCancelBeforeBokking
                                                && $tenHoursBeforeStart
                                                && \Carbon\Carbon::now('UTC')->lt($tenHoursBeforeStart);
                                            @endphp

                                            @if(!$registrationClosed && !$detailsBlockedFromFree && $showRegCancelNote)
                                                @if($isFree)
                                                    <div class="reg-note">You can cancel your reservation anytime <span class="reg-note-em">before</span> {{ $regCancelBeforeBokking->format('d M Y, h:i A') }}.</div>
                                                @else
                                                    <div class="reg-note">You can cancel your registration anytime <span class="reg-note-em">before</span> {{ $regCancelBeforeBokking->format('d M Y, h:i A') }}.</div>
                                                @endif
                                            @endif
                                        @endif
                                        @if($is_booked)
                                            @if($isFree)
                                                @php
                                                    $memberTz = $memberTz ?? local_tz($cafeUser ?? null);
                                                    $freeCancelBefore = $startDateTime
                                                        ? $startDateTime->copy()->subHours(10)->setTimezone($memberTz)
                                                        : null;
                                                    $nowMember = \Carbon\Carbon::now($memberTz);
                                                    $freeCancelOpen = $freeCancelBefore
                                                        && $nowMember->lt($freeCancelBefore);
                                                    $beforeSessionStartTo10Hours = $freeCancelBefore
                                                        && $startMemberLocal
                                                        && $nowMember->greaterThanOrEqualTo($freeCancelBefore)
                                                        && $nowMember->lessThan($startMemberLocal);
                                                    $freeReservationWithdrawn = ($reserved->attendance_status ?? '') === 'withdrawn'
                                                        || ($reserved->status ?? '') === 'cancelled';
                                                    $freeCancelledLabel = '';
                                                    if ($freeReservationWithdrawn) {
                                                        $freeCancelledSource = $reserved->cancelled_at ?? $reserved->updated_at ?? null;
                                                        $freeCancelledLabel = $freeCancelledSource
                                                            ? \Carbon\Carbon::parse($freeCancelledSource, 'UTC')->setTimezone($memberTz)->format('j M Y, h:i A')
                                                            : '';
                                                    }
                                                @endphp
                                                <div id="free-reservation-panel"
                                                     data-reservation-id="{{ $reserved->id }}"
                                                     data-ref="{{ $reserved->ref_no }}"
                                                     data-cancel-url="{{ route('ajax-post', ['name' => 'cancel_free_reservation']) }}">
                                                    @if($freeReservationWithdrawn)
                                                        <div class="reg-cancelled-note">Your reservation was cancelled on <span>{{ $freeCancelledLabel }}</span>. This seat has been released.</div>
                                                        <button type="button" class="btn cancel-reservation-btn is-cancelled" disabled>
                                                            <i class="fi fi-rr-check-circle"></i>
                                                            Reservation cancelled
                                                        </button>
                                                    @elseif($freeCancelOpen)
                                                        <div class="reg-note">You can cancel your reservation anytime before {{ $freeCancelBefore->format('d M Y, h:i A') }}.</div>
                                                        <button type="button" class="btn cancel-reservation-btn js-open-cancel-reservation">
                                                            <i class="fi fi-rr-cross-circle"></i>
                                                            Cancel Your Reservation
                                                        </button>
                                                    @elseif($beforeSessionStartTo10Hours)
                                                        <div class="reg-note">This session can no longer be cancelled as it is less than 10 hours away</div> 
                                                    @elseif($registrationNote === 'session_in_progress')
                                                        <div class="reg-note">This session is currently in progress.</div>
                                                    @endif
                                                </div>
                                            @elseif($registrationNote === 'before_48_hours')
                                                <div class="reg-note">To cancel your booking, please email support@researchadmission.com and include your booking reference number in the email.</div>
                                            @elseif($registrationNote === 'from_48h_to_6h')
                                                <div class="reg-note">You can cancel your booking. Please note that a 10% administration fee will be deducted from your refund.</div>
                                            @elseif($registrationNote === 'from_6h_to_2h')
                                                <div class="reg-note">If you cancel your booking, a 20% administration fee will be deducted from your refund.</div>
                                            @elseif($registrationNote === 'from_2h_to_session_start')
                                                <div class="reg-note">If you cancel your booking, or don't show up, you won't be eligible for a refund.</div>
                                            @elseif($registrationNote === 'session_in_progress')
                                                <div class="reg-note">This session is currently in progress.</div>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <!-- Event Details -->
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">{{$contentType}} Details</div>
                                <div class="info-row">
                                <div class="info-icon"><i class="fi fi-rr-calendar"></i></div>
                                <div>
                                    <div class="info-key">Date</div>
                                    @php
                                      $eventDate = $startDateTime ?: $startMemberLocal;
                                    @endphp
                                    <div class="info-val">{{ $eventDate ? $eventDate->format('l') . ', ' . $eventDate->format('d M Y') : '' }}</div>
                                </div>
                                </div>
                                <div class="info-row">
                                <div class="info-icon"><i class="fi fi-rr-clock"></i></div>
                                <div>
                                    <div class="info-key">Time</div>
                                    @php
                                        $duration = ($startDateTime && $endDateTime) ? $startDateTime->diff($endDateTime) : null;
                                        $durationParts = [];
                                        if ($duration && $duration->h > 0) {
                                            $durationParts[] = $duration->h . ' ' . \Str::plural('Hour', $duration->h);
                                        }
                                        if ($duration && $duration->i > 0) {
                                            $durationParts[] = $duration->i . ' ' . \Str::plural('min', $duration->i);
                                        }
                                    @endphp
                                    <div class="info-val">
                                        {{ $startMemberLocal ? $startMemberLocal->format('h:i A') : '' }}
                                        –
                                        {{ $endMemberLocal ? $endMemberLocal->format('h:i A') : '' }}
                                        · {{ format_event_timezone_label($eventDetails->time_zone) }}
                                        @if(!empty($durationParts))
                                            <div>{{ implode(' ', $durationParts) }}</div>
                                        @endif
                                    </div>
                                </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="fi fi-rr-globe"></i></div>
                                    <div>
                                        <div class="info-key">Format</div>
                                        <div class="info-val">{{ $isOnline ? 'Online' : 'In Person' }}</div>
                                    </div>
                                </div>
                                <!-- @if($isOnline && $eventDetails->venue_session_link)
                                    <div class="info-row">
                                        <div class="info-icon"><i class="fi fi-rr-link"></i></div>
                                        <div>
                                            <div class="info-key">Session Link</div>
                                            <div class="info-val link" onclick="alert('Opening…')">{{ $eventDetails->venue_session_link }}</div>
                                        </div>
                                    </div>
                                @endif -->
                                @if($isInPerson)
                                    @php
                                        $venueAddressParts = array_filter([
                                            $eventDetails->venue_name,
                                            $eventDetails->venue_address,
                                            $eventDetails->venue_city,
                                            $eventDetails->venue_post_code,
                                            optional($eventDetails->venueCountry)->name,
                                        ]);
                                        $venueFullAddress = implode(', ', $venueAddressParts);
                                    @endphp
                                    @if($venueFullAddress)
                                        <div class="info-row">
                                            <div class="info-icon"><i class="fi fi-rr-marker"></i></div>
                                            <div>
                                                <div class="info-key">Venue</div>
                                                <div class="info-val">{{ $venueFullAddress }}</div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                                @if($eventDetails->languages && $eventDetails->languages->isNotEmpty())
                                    <div class="info-row">
                                        <div class="info-icon"><i class="fi fi-rr-language"></i></div>
                                        <div>
                                            <div class="info-key">Language</div>
                                            <div class="info-val">{{ $eventDetails->languages->pluck('language')->implode(', ') }}</div>
                                        </div>
                                    </div>
                                @endif
                                {{-- @if($eventDetails->audiences && $eventDetails->audiences->isNotEmpty())
                                    <div class="info-row">
                                        <div class="info-icon"><i class="fi fi-rr-user"></i></div>
                                        <div>
                                            <div class="info-key">Audience</div>
                                            <div class="info-val">
                                                @php
                                                $audienceList = [
                                                    1 => 'Student',
                                                    2 => 'PhD Applicant',
                                                    3 => 'PhD Candidate',
                                                    4 => 'Post Doctoral Researcher',
                                                    5 => 'Academic Faculty',
                                                    6 => 'Research Professional',
                                                ];
                                            @endphp
                                            {{
                                                $eventDetails->audiences
                                                    ->pluck('audience')
                                                    ->map(fn ($id) => $audienceList[$id] ?? '')
                                                    ->implode(', ')
                                            }}
                                            </div>
                                        </div>
                                    </div>
                                @endif --}}
                                @if($eventDetails->event_category || $eventDetails->level)
                                    @php
                                        $eventCategory = $eventDetails->event_category;

                                        $levelMaping =[
                                            'beginner'=> 'Beginner',
                                            'intermediate'=> 'Intermediate',
                                            'advanced'=> 'Advanced',
                                            'all_levels'=> 'All Levels'
                                        ];

                                        $levelString = $levelMaping[$eventDetails->level] ?? null;

                                        // $levelString = $levelMaping[$eventDetails->level] ? $levelMaping[$eventDetails->level] : null;
                                    @endphp
                                    <div class="info-row">
                                        <div class="info-icon"><i class="fi fi-rr-box-open"></i></div>
                                        <div>
                                            <div class="info-key">Category</div>
                                            <div class="info-val">{{ $eventCategory ? $eventCategory : '' }}{{ ($eventCategory && $levelString) ? ' · ' : '' }} {{  $levelString }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <!-- Host -->
                            @php
                                $isCompletion = $eventDetails->certificate_completion;
                                $isParticipation = $eventDetails->certificate_participation;
                            @endphp
                            @if($isCompletion || $isParticipation)
                                <div class="rc-card pb mb-4">
                                    @if(!is_null($isCompletion) && $isCompletion == 1)
                                        <div class="host-row">
                                            <div class="host-ava">
                                                <i class="fi fi-rr-diploma"></i>
                                            </div>
                                            <div>
                                                <div class="host-name">
                                                    <div>Completion Certificate</div>
                                                    <span class="cert-box-val">Available</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if(!is_null($isParticipation) && $isParticipation == 1)
                                        <div class="host-row">
                                            <div class="host-ava">
                                                <i class="fi fi-rr-document"></i>
                                            </div>
                                            <div>
                                                <div class="host-name">
                                                    <div>Participation Certificate</div>
                                                    <span class="cert-box-val">Available</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Tags -->
                            @if($eventDetails->tags && $eventDetails->tags != '')
                                <div class="rc-card pb">
                                    <div class="sec-label">Keywords</div>
                                    <div class="pill-row">
                                        @foreach($eventDetails->tags as $tg)
                                            <span class="gen-badge">{{ $tg->tag }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- /sidebar col -->
                </div>
                <!-- /row -->
            </div>
        </div>
    </div>
</div>
@if(!empty($freeCancelOpen) && empty($freeReservationWithdrawn))
    <div class="res-cancel-overlay" id="cancelReservationModal" hidden>
        <div class="res-cancel-dialog" role="dialog" aria-modal="true" aria-labelledby="cancelReservationTitle">
            <div class="res-cancel-head">
                <h2 id="cancelReservationTitle">Cancel your reservation</h2>
                <button type="button" class="res-cancel-close" data-close-cancel aria-label="Close">&times;</button>
            </div>
            <p class="res-cancel-copy">Booking Ref. <strong>{{ $reserved->ref_no }}</strong>. Enter your membership number to confirm.</p>
            <label class="res-cancel-label" for="cancelMembershipNumber">Membership number</label>
            <input id="cancelMembershipNumber" class="res-cancel-input form-control" name="membership_number" type="text" autocomplete="off">
            <div class="res-cancel-error" role="alert"></div>
            <div class="res-cancel-actions">
                <button type="button" class="res-cancel-keep" data-close-cancel>Keep Reservation</button>
                <button type="button" class="res-cancel-confirm js-confirm-cancellation">Confirm Cancellation</button>
            </div>
        </div>
    </div>
    <div class="res-cancel-overlay" id="cancelReservationSuccessModal" hidden>
        <div class="res-cancel-dialog" role="dialog" aria-modal="true" aria-labelledby="cancelReservationSuccessTitle">
            <div class="res-cancel-success-panel">
                <h3 id="cancelReservationSuccessTitle"><i class="fi fi-rr-check-circle"></i> Reservation Cancelled</h3>
                <p class="js-cancel-success-text">Your booking {{ $reserved->ref_no }} has been cancelled successfully.</p>
            </div>
            <button type="button" class="js-cancel-done gen_btn">Done</button>
        </div>
    </div>
@endif
@endsection

@push('js')
<script>
    function copyLink() {
        navigator.clipboard.writeText(window.location.href).catch(() => {});
        const lbl = document.getElementById('copy-label');
        if (lbl) { lbl.textContent = 'Copied!'; setTimeout(() => lbl.textContent = 'Copy Link', 2000); }
    }
</script>
<script>
(function () {
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a.js-reserve-seat-location-check');
        if (!link) return;

        e.preventDefault();

        var reserveUrl = link.getAttribute('data-reserve-url');
        var audienceMatches = link.getAttribute('data-audience-match') === '1';
        var locationMatches = link.getAttribute('data-location-match') === '1';
        var itemLabel = link.getAttribute('data-item-label') || 'event/course/workshop';
        var eventCountry = link.getAttribute('data-event-country') || 'the event location';
        var eventAudience = link.getAttribute('data-event-audience') || 'the selected';
        var currentLevel = link.getAttribute('data-current-level') || 'Not specified';
        var currentLocation = link.getAttribute('data-current-location') || 'Not specified';
        var eventLocation = link.getAttribute('data-event-location') || eventCountry;

        if (!reserveUrl) return;

        if (!audienceMatches) {
            var audienceText = (itemLabel === 'event')
                ? '<span>This <strong>event</strong> is suitable for</span><br><span><strong>' + eventAudience + '</strong> only.</span>'
                : '<span>This <strong>' + itemLabel + '</strong> is designed for</span><br><span><strong>' + eventAudience + '</strong> Only.</span>';

            swal({
                title: "You're not eligible",
                text: audienceText,
                html: true,
                type: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (locationMatches || eventLocation === 'all locations') {
            window.location.href = reserveUrl;
            return;
        }

        swal({
            title: 'Location Check',
            text: '<span>This is an in-person <strong>' + itemLabel + '</strong> in <strong>' + eventLocation + '</strong>.</span><br><span>Your current location is showing as <strong>' + currentLocation + '</strong>.</span>',
            html: true,
            type: 'warning',
            confirmButtonText: 'OK'
        });
    });
})();
</script>
<script>
(function () {
    var panel = document.getElementById('free-reservation-panel');
    var confirmModal = document.getElementById('cancelReservationModal');
    var successModal = document.getElementById('cancelReservationSuccessModal');
    if (!panel || !confirmModal || !successModal) return;

    var openBtn = panel.querySelector('.js-open-cancel-reservation');
    var membershipInput = confirmModal.querySelector('[name="membership_number"]');
    var errorEl = confirmModal.querySelector('.res-cancel-error');
    var confirmBtn = confirmModal.querySelector('.js-confirm-cancellation');
    var token = @json(csrf_token());

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
        });
    }

    function openModal(el) {
        el.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeModal(el) {
        el.hidden = true;
        if (confirmModal.hidden && successModal.hidden) {
            document.body.style.overflow = '';
        }
    }

    function showCancelled(label) {
        panel.innerHTML = ''
            + '<div class="reg-cancelled-note">Your reservation was cancelled on <span>' + escapeHtml(label) + '</span>. This seat has been released.</div>'
            + '<button type="button" class="btn cancel-reservation-btn is-cancelled" disabled>'
            + '<i class="fi fi-rr-check-circle"></i> Reservation cancelled</button>';
    }

    if (openBtn) {
        openBtn.addEventListener('click', function () {
            errorEl.textContent = '';
            membershipInput.value = '';
            openModal(confirmModal);
            membershipInput.focus();
        });
    }

    confirmModal.querySelectorAll('[data-close-cancel]').forEach(function (btn) {
        btn.addEventListener('click', function () { closeModal(confirmModal); });
    });
    confirmModal.addEventListener('click', function (e) {
        if (e.target === confirmModal) closeModal(confirmModal);
    });

    confirmBtn.addEventListener('click', function () {
        var number = (membershipInput.value || '').trim();
        errorEl.textContent = '';
        if (!number) {
            errorEl.textContent = 'Enter your membership number.';
            membershipInput.focus();
            return;
        }

        confirmBtn.disabled = true;
        $.post(panel.getAttribute('data-cancel-url'), {
            _token: token,
            reservation_id: panel.getAttribute('data-reservation-id'),
            membership_number: number
        }).done(function (res) {
            closeModal(confirmModal);
            showCancelled(res.cancelled_at_label || '');
            var successText = successModal.querySelector('.js-cancel-success-text');
            if (successText) {
                successText.textContent = 'Your booking ' + (res.ref_no || panel.getAttribute('data-ref') || '') + ' has been cancelled successfully.';
            }
            openModal(successModal);
        }).fail(function (err) {
            var msg = (err.responseJSON && err.responseJSON.msg) ? err.responseJSON.msg : 'Unable to cancel this reservation.';
            errorEl.textContent = msg;
        }).always(function () {
            confirmBtn.disabled = false;
        });
    });

    membershipInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            confirmBtn.click();
        }
    });

    successModal.querySelector('.js-cancel-done').addEventListener('click', function () {
        closeModal(successModal);
    });
    successModal.addEventListener('click', function (e) {
        if (e.target === successModal) closeModal(successModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (!confirmModal.hidden) closeModal(confirmModal);
        else if (!successModal.hidden) closeModal(successModal);
    });
})();
</script>
@endpush
