@extends('research_cafe.layouts.master')
@push('title') Dashboard @endpush
@push('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
<style>
/* ─── WELCOME HERO ─── */
.hero .hero-rule {
    z-index: 2;
}
.welcome-hero {
	position: relative;
}
.welcome-hero .membership-card {
	position: relative;
	z-index: 3;
	margin: 0;
	background: rgba(255, 255, 255, 0.75);
	border-left: 1px solid rgba(91, 91, 214, 0.15);
	border-radius: 0 var(--radius) var(--radius) 0;
	backdrop-filter: blur(16px);
	display: flex;
	flex-direction: column;
	overflow: hidden;
	min-height: 188px;
}

.flex-box {
	display: flex;
	/* align-items: center; */
	gap: 11px;
	transition: background 0.15s;
}
.flex-box:last-child {
	border-bottom: none;
}
.flex-box.big .avatar-box {
	width: 44px;
	height: 44px;
	border-radius: 6px;
	background: var(--primary-soft);
	border: 1.5px solid rgba(91, 91, 214, 0.2);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 15px;
	font-weight: 800;
	color: var(--primary);
	flex-shrink: 0;
	letter-spacing: -0.5px;
}
.flex-box.big .avatar-box img {
	border-radius: 6px;
}
.flex-box.big .flex-icon {
	width: 44px;
	height: 44px;
	border-radius: 6px;
	border: 1.5px solid rgba(91, 91, 214, 0.2);
    line-height: 44px;
}
.flex-box.big .flex-icon .fi {
	font-size: 16px;
}
.flex-box .flex-icon {
	width: 30px;
	height: 30px;
	flex-shrink: 0;
	border-radius: 8px;
	background: var(--primary-soft);
	line-height: 32px;
    text-align: center;
    margin-top: 1px;
}
.flex-box .flex-icon .fi {
	font-size: 14px;
	color: var(--primary);
}
.flex-box .flex-info {
	flex: 1;
	min-width: 0;
}
.flex-box .flex-info .flex-label {
	font-size: 12px;
    font-weight: 300;
    color: var(--text-muted);
}

.welcome-hero .membership-card .flex-box{
    padding: 11px 20px;
    border-bottom: 1px solid rgba(91, 91, 214, 0.08);
}
.welcome-hero .membership-card .flex-box:last-child{
    border-bottom: none;
}
.sec-label {
    font-size: 18px;
    font-weight: 500;
    text-transform: none;
    font-family: "Host Grotesk", sans-serif;
    letter-spacing: .35px;
}
.sec-label::before, .sec-label::after{
    display: none;
}
/* ─── QUICK ACCESS GRID ─── */
.quick-grid .flex-box {
	transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
}
.quick-grid .flex-box::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 2px;
	border-radius: var(--radius) var(--radius) 0 0;
}
.quick-grid .flex-box:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 24px rgba(30, 27, 58, 0.09);
}
.quick-grid .flex-box .flex-icon {
    align-self: start;
    margin-top: 3px;
}
.quick-grid .flex-box .flex-info .bold-line {
	font-size: 13.5px !important;
}
.quick-grid .flex-box.qc-indigo {
	border: 1px solid rgba(91, 91, 214, 0.15);
}
.quick-grid .flex-box.qc-indigo::before {
	background: linear-gradient(to right, transparent 0%, rgba(91, 91, 214, 0.3) 25%, rgba(91, 91, 214, 0.6) 50%, rgba(91, 91, 214, 0.3) 75%, transparent 100%);
}
.quick-grid .flex-box.qc-indigo .flex-info .bold-line {
	color: var(--primary);
}
.quick-grid .flex-box.qc-indigo .flex-info .gen-badge {
	background: var(--primary-soft);
    color: var(--primary);
    border: 1px solid rgba(91, 91, 214, 0.25);
}
.quick-grid .flex-box.qc-teal {
	border: 1px solid rgba(13, 148, 136, 0.15);
}
.quick-grid .flex-box.qc-teal::before {
	background: linear-gradient(to right, transparent 0%, rgba(13, 148, 136, 0.3) 25%, rgba(13, 148, 136, 0.6) 50%, rgba(13, 148, 136, 0.3) 75%, transparent 100%);
}
.quick-grid .flex-box.qc-teal .flex-icon {
    background: #e6f7f5;
}
.quick-grid .flex-box.qc-teal .flex-icon .fi {
    color: #059669;
}
.quick-grid .flex-box.qc-teal .flex-info .bold-line {
	color: #0d9488;
}
.quick-grid .flex-box.qc-teal .flex-info .gen-badge {
	background: #e6f7f5;
    color: #0d9488;
    border: 1px solid rgba(13, 148, 136, 0.25);
}
.quick-grid .flex-box.qc-orange {
	border: 1px solid rgba(232, 82, 26, 0.15);
}
.quick-grid .flex-box.qc-orange::before {
	background: linear-gradient(to right, transparent 0%, rgba(232, 82, 26, 0.3) 25%, rgba(232, 82, 26, 0.6) 50%, rgba(232, 82, 26, 0.3) 75%, transparent 100%);
}
.quick-grid .flex-box.qc-orange .flex-icon {
    background: #fff0eb;
}
.quick-grid .flex-box.qc-orange .flex-icon .fi {
    color: #e8521a;
}
.quick-grid .flex-box.qc-orange .flex-info .bold-line {
	color: #e8521a;
}
.quick-grid .flex-box.qc-orange .flex-info .gen-badge {
	background: #fff0eb;
    color: #e8521a;
    border: 1px solid rgba(232, 82, 26, 0.25);
}
.quick-grid .flex-box.qc-amber {
	border: 1px solid rgba(217, 119, 6, 0.15);
}
.quick-grid .flex-box.qc-amber::before {
	background: linear-gradient(to right, transparent 0%, rgba(217, 119, 6, 0.3) 25%, rgba(217, 119, 6, 0.6) 50%, rgba(217, 119, 6, 0.3) 75%, transparent 100%);
}
.quick-grid .flex-box.qc-amber .flex-icon {
    background: #fef9e7;
}
.quick-grid .flex-box.qc-amber .flex-icon .fi {
    color: #d97706;
}
.quick-grid .flex-box.qc-amber .flex-info .bold-line {
	color: #d97706;
}
.quick-grid .flex-box.qc-amber .flex-info .gen-badge {
	background: #fef9e7;
    color: #d97706;
    border: 1px solid rgba(217, 119, 6, 0.25);
}
/* ─── FEATURED SECTION ─── */
.featured-section {
	position: relative;
	/* overflow: hidden; */
	border-radius: var(--radius);
	background: #433e6b;
}
.featured-section .event-banner{
    width: 100%;
    aspect-ratio: 1200 / 630;
    overflow: hidden;
    z-index: 2;
    position: inherit;
    max-height: 250px;
    border-top-left-radius: var(--radius);
    border-top-right-radius: var(--radius);
}
.featured-section .event-banner img{
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
}
.featured-section .event-banner::after{
    content: "";
    position: absolute;
    inset: 0;
    /* background: linear-gradient(to top, rgb(67 62 107) 0%, rgb(67 62 107) 15%, rgba(245, 245, 255, 0.1) 50%, rgba(245, 245, 255, 0) 100%); */
    background: rgba(0, 0, 0, 0.5);
}
/* Feature header */
.featured-section .feat-header {
	position: absolute;
    top: 16px;
    width: 100%;
    z-index: 2;
    padding: 16px 28px 12px;
}
.featured-section .feat-header a {
	color: #fff;
}
.featured-section .feat-header .icon-text .item {
	color: #fff;
    font-size: 14px;
}
.featured-section .feat-header .feat-badge {
	background: var(--primary-soft);
    color: var(--primary);
    border-radius: 20px;
    padding: 3px 12px;
    font-weight: 600;
}
.featured-section .feat-header .price-badge {
	background: var(--primary);
    font-size: 14px;
    font-weight: 300;
    color: #fff;
    border-radius: 20px;
    padding: 0 22px;
    margin-right: -28px;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.featured-section .feat-header .price-badge span:last-child {
    margin-left: 1rem;
    padding-left: 1rem;
    padding-top: 10px;
    padding-bottom: 10px;
    border-left: 1px solid #9a95bf;
}
/* Feat body */
.featured-section .feat-body {
	/* position: relative;
    margin: 9.65rem 0 0; */
}
.featured-section .feat-body .top {
	padding: 14px 28px;
    background: #ddd2db;
}
.featured-section .feat-body .top .bold-line {
	margin-bottom: 0;
    font-size: 0.95rem !important;
    font-weight: 600;
}
.featured-section .feat-body .top .bold-line a {
	color: var(--navy);
}
.featured-section .feat-body .top .info-box {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
}
.featured-section .feat-body .top .info-box i {
    font-size: 15px;
    top: 2px;
    position: relative;
}
.featured-section .feat-body .top .info-box img {
    width: 20px;
    border-radius: 4px;
}
.featured-section .feat-body .top .speakers{
    /* z-index: 2;
    position: inherit; */
}
.featured-section .feat-body .top .speakers .speaker-box{
    display: flex;
    gap: 16px;
}
.featured-section .feat-body .top .speakers .speaker-box .item{
    width: 2rem;
    height: 2rem;
    text-align: center;
}
.featured-section .feat-body .top .speakers .speaker-box .item img{
    border-radius: 8px;
}
.featured-section .feat-body .top .speakers .speaker-box .item .name-text{
    background: var(--primary-soft);
    height: 100%;
    border-radius: 8px;
    align-content: center;
    font-size: .8rem;
    font-weight: 600;
}
.featured-section .feat-body .feat-col {
	padding: 14px 24px 0;
    border-right: 1px solid #5c5785;
}
.featured-section .feat-body .feat-col:last-child {
    border-right: none;
}
.featured-section .feat-body .feat-col-first {
	padding-left: 28px;
}
.featured-section .feat-body .feat-col-last {
	padding-right: 28px;
}
.featured-section .feat-body .feat-desc {
	font-size: 14px;
	font-weight: 500;
	color: #eae4f8;
	line-height: 1.62;
	margin-bottom: 18px;
}
.featured-section .feat-body .flex-box .flex-icon{
    border: 1px solid rgba(68, 68, 170, 0.15);
    background: rgba(0, 0, 0, 0.3);
}
.featured-section .feat-body .flex-box .flex-icon img{
    width: 30px;
    height: 30px;
    border-radius: 8px;
    margin-top: -5px;
}
.featured-section .feat-body .event-details .flex-box{
    margin-bottom: 12px;
}
.featured-section .feat-body .event-details .flex-box .flex-info{
    align-self: flex-start;
    line-height: 1.25;
}
.featured-section .feat-body .event-details .flex-box .flex-info .bold-line-sm{
    font-size: 12px !important;
    font-weight: 600;
    color: #eae4f8;
}
.featured-section .feat-body .event-details .flex-box .flex-info .bold-line-sm .gen-badge.closed{
    color: #d4472a;
}
.featured-section .feat-body .event-details .flex-box .flex-info .flex-label{
    color: #a6a4bb;
}
.featured-section .feat-body .feat-col-last .flex-box .flex-info{
    line-height: 1.25;
}
.featured-section .feat-body .inline-divider {
    height: 1px;
    background: rgba(123,110,200,0.12);
    margin: 14px 0 12px;
}
.featured-section .feat-body .flex-box .flex-info .uni-name {
	font-size: 12px;
	font-weight: 600;
	color: #4444aa;
	margin-top: 1px;
}
/* Feat footer */
.featured-section .feat-footer {
	position: relative;
	z-index: 2;
	border-top: 1px solid rgba(68, 68, 170, 0.12);
	padding: 14px 28px;
	background: rgb(255 255 255);
    border-bottom-left-radius: var(--radius);
    border-bottom-right-radius: var(--radius);
}
.featured-section .feat-footer a {
	color: #fff;
}
.featured-section .feat-footer .gen-badge .fi{
    font-size: 11px;
    top: 1px;
    position: relative;
    margin-right: 6px;
}
.featured-section .feat-footer .flex-box img{
    border-radius: 8px;
}
.featured-section .feat-footer .for-seats .fi{
    display: inline-block; 
    transform: rotate(270deg);
    top: 0;
}
/* ─── UPCOMING SECTION ─── */
.upcoming-section .view-all {
    font-size: 11px;
    font-weight: 500;
    color: #3d1f6e;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 5px;
    background: #ffffff;
    border: 1px solid #d0ede8;
    padding: 6px 14px;
    border-radius: var(--radius-sm);
    transition: all 0.2s;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    width: fit-content;
    margin-left: auto;
    margin-top: -10px;
}
.upcoming-section .view-all:hover {
	background: #ede9f9;
    border-color: rgba(123, 110, 200, 0.45);
}
.upcoming-section .view-all .fi {
	font-size: 12px;
    top: 2px;
    position: relative;
}
.upcoming-section.event .view-all {
	color: var(--primary);
}
.upcoming-section.event .view-all:hover {
	background: var(--primary-soft);
	border: 1px solid #c8c8f0;
}
.upcoming-section.workshop .view-all {
	color: var(--success);
}
.upcoming-section.workshop .view-all:hover {
	background: var(--success-soft);
	border: 1px solid #a8ddd5;
}
.upcoming-section.course .view-all {
	color: var(--accent-c);
}
.upcoming-section.course .view-all:hover {
	background: var(--accent-soft);
	border: 1px solid #f5b89a;
}
.upcoming-section .view-all .count {
    color: #fff;
    padding: 0 .5rem;
    border-radius: .25rem;
    margin-left: .25rem;
}
.upcoming-section.event .view-all .count {
	background: var(--primary);
}
.upcoming-section.workshop .view-all .count {
	background: var(--success);
}
.upcoming-section.course .view-all .count {
	background: var(--accent-c);
}
/* ─── CARDS ─── */
.upcoming-section .card {
	position: relative;
	/* overflow: hidden; */
	border-radius: var(--radius);
	border: none;
	transition: transform 0.2s, box-shadow 0.2s;
	display: flex;
	flex-direction: column;
	background:
		radial-gradient(ellipse 55% 80% at -5% 40%, rgba(91, 91, 214, 0.13) 0%, transparent 55%),
		radial-gradient(ellipse 50% 70% at 105% 50%, rgba(192, 57, 43, 0.08) 0%, transparent 55%),
		radial-gradient(ellipse 60% 50% at 50% 115%, rgba(91, 91, 214, 0.10) 0%, transparent 55%),
		linear-gradient(145deg, #f8f6ff 0%, #f0edfb 40%, #e8e4f7 70%, #ede9f8 100%);
}
.upcoming-section .card:hover {
	/* transform: translateY(-3px); */
	box-shadow: 0 8px 32px rgba(91, 91, 214, 0.16);
}
.upcoming-section .card .card-thumb {
	position: relative;
	height: 120px;
	overflow: hidden;
	flex-shrink: 0;
    border-top-left-radius: var(--radius);
    border-top-right-radius: var(--radius);
}
.upcoming-section .card .card-thumb .thumb-bg {
    width: 100%;
    height: 100%;
    display: block;
    overflow: hidden; /* important for cropping like background */
    position: relative;
}
.upcoming-section .card .card-thumb .thumb-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* this replaces background-size: cover */
    object-position: center; /* same as background-position */
    transition: transform 0.32s;
}
.upcoming-section .card:hover .thumb-bg {
	transform: scale(1.04);
}
.upcoming-section .card .thumb-bg.no-banner{
    background: #433e6b;
    max-height: 120px;
    z-index: 0;
}
.upcoming-section .card .thumb-bg.no-banner::before{
    content: "";
    position: absolute;
    width: 350px;
    height: 295px;
    top: -165px;
    left: 215px;
    border-radius: 50%;
    z-index: 9999;
    background: rgb(56 51 93);
}
.upcoming-section .card .thumb-bg.no-banner::after{
    content: "";
    position: absolute;
    width: 220px;
    height: 200px;
    top: -120px;
    right: -130px;
    border-radius: 50%;
    z-index: 9999;
    background: #433e6b;
}
.upcoming-section .card .card-thumb .thumb-overlay {
	position: absolute;
	inset: 0;
	background: linear-gradient(to bottom, rgba(30, 27, 58, 0.28) 0%, transparent 40%, rgba(30, 27, 58, 0.38) 85%);
}
.upcoming-section .card .card-thumb .date-badge {
	font-size: 13px;
    font-weight: 300;
    color: #fff;
    background: rgba(30, 27, 58, 0.72);
    padding: 5px 16px;
    backdrop-filter: blur(10px);
    line-height: 1.25;
    border: 1px solid rgba(255, 255, 255, 0.18);
    position: absolute;
    top: 12px;
    border-top-right-radius: 22px;
    border-bottom-right-radius: 22px;
}
.upcoming-section .card .card-thumb .date-badge .date-badge-sub {
	font-size: 10px;
	font-weight: 300;
	opacity: 0.82;
	display: block;
	margin-top: 1px;
}
.upcoming-section .card .card-body .price {
	font-size: 12px;
	font-weight: 300;
    color: #fff;
}
.upcoming-section .card .card-body .thumb-format {
	display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff;
    color: var(--navy);
    font-weight: 400;
}
.upcoming-section .card .card-body .thumb-format .fi {
	top: 1px;
    font-size: 11px;
    position: relative;
}
.upcoming-section .card .card-body {
	padding: 12px 14px 0;
	flex: 1;
	display: flex;
	flex-direction: column;
	background: #ffffff;
    border-bottom-left-radius: var(--radius);
    border-bottom-right-radius: var(--radius);
}
.upcoming-section .card .card-body .title {
	font-size: 14px;
	font-weight: 600;
	color: var(--navy);
	line-height: 1.35;
	margin-bottom: 10px;
}
.upcoming-section .card .card-body .icon-text {
	flex-direction: column;
    gap: 2px;
}
.upcoming-section .card .card-body .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0 13px;
    border-top: 1px solid rgba(91, 91, 214, 0.15);
    margin-top: auto;
    background: transparent;
    min-height: 50px;
}
.upcoming-section .card .card-body .card-footer .icon-text .item strong {
    color: var(--navy);
    font-weight: 700;
    font-size: 12px;
    margin-top: 2px;
}
.upcoming-section .card .card-body .card-footer .speakers {
	display: flex;
	align-items: center;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker {
	width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
    line-height: 26px;
    border: 1px solid var(--border) !important;
    background: #fff;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker:not(:first-child) {
	margin-left: -8px;
}
.upcoming-section .card .card-body .card-footer .speakers .speaker img {
	border-radius: 50%;
}
.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-icon {
	margin-top: 0;
}
.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-icon img {
	border-radius: 8px;
}
.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-info {
	line-height: 1.25;
}
.upcoming-section .card .card-body .card-footer .flex-box.host-box .flex-info .bold-line-sm {
	font-size: 12px !important;
}
.upcoming-section .card .card-body .card-footer .host-country img {
	width: 26px;
    height: 20px;
    border-radius: 4px;
}
/* ─── Event ─── */
.upcoming-section.event .card .card-thumb .date-badge {
	background: rgba(91, 91, 214, 0.32);
	border: 1px solid rgba(255, 255, 255, 0.18);
    background: var(--primary);
}
.upcoming-section.event .card .card-body .price {
	background: var(--primary);
}
.upcoming-section.event .card .card-body .thumb-format .fi {
	color: var(--primary);
}
.upcoming-section.event .card .card-body .gen-badge.event {
    background: var(--primary-soft);
    color: var(--primary);
    width: fit-content;
}
.upcoming-section.event .card .card-body .icon-text .fi {
	color: var(--primary);
}
/* ─── Workshop ─── */
.upcoming-section.workshop .card .card-thumb .date-badge {
	background: rgba(2, 44, 34, 0.70);
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: var(--success);
}
.upcoming-section.workshop .card .card-body .price {
	background: var(--success);
}
.upcoming-section.workshop .card .card-body .thumb-format .fi {
	color: #2e9e61;
}
.upcoming-section.workshop .card .card-body .gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
    width: fit-content;
}
.upcoming-section.workshop .card .card-body .icon-text .fi {
	color: var(--success);
}
/* ─── Course ─── */
.upcoming-section.course .card .card-thumb .date-badge {
	background: rgba(80, 20, 5, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: var(--accent-c);
}
.upcoming-section.course .card .card-body .price {
	background: var(--accent-c);
}
.upcoming-section.course .card .card-body .thumb-format .fi {
	color: var(--accent-c);
}
.upcoming-section.course .card .card-body .gen-badge.course {
    background: var(--accent-soft);
    color: var(--accent-c);
    width: fit-content;
}
.upcoming-section.course .card .card-body .icon-text .fi {
	color: var(--accent-c);
}
/* ─── STRIP ─── */
.strip-area {
    position: relative;
    overflow: hidden;
    border-radius: var(--radius);
    min-height: 148px;
    display: flex;
    align-items: stretch;
    background: #ffffff;
    border: 1px solid var(--border);
}
.strip-area::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    width: 55%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
}
.strip-area .content {
    position: relative;
    z-index: 1;
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 0;
    gap: 0;
    min-width: 0;
}
.strip-area .content .top-row {
    padding: 18px 24px 14px 28px;
}
.strip-area .content .top-row .left {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.strip-area .content .top-row .right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: flex-start;
    gap: 8px;
    padding-top: 4px;
    align-self: center;
    margin-top: 0;
}
.strip-area .content .top-row .left .eyebrow {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 6px;
}
.strip-area .content .top-row .left .eyebrow::before {
    content: '';
    display: block;
    width: 12px;
    height: 2px;
    border-radius: 2px;
}
.strip-area .content .top-row .left .title {
    font-size: 18px;
    font-weight: 600;
    color: var(--navy);
    letter-spacing: -0.2px;
    line-height: 1.25;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.strip-area .content .top-row .left p {
    font-size: .9rem;
    font-weight: 300;
    color: #4a4770;
    line-height: 1.55;
    max-width: 430px;
}
.strip-area .content .top-row .gen-badge {
    border-radius: 20px;
    font-size: 12px;
    font-weight: 400;
}
.strip-area .content .top-row .right .gen-badge {
    background: rgba(255, 255, 255, 0.75) !important;
    color: var(--text-muted) !important;
    border: 1px solid var(--border) !important;
}
.strip-area .content .divider-row {
    padding: 7px 24px 12px;
    position: relative;
    z-index: 1;
}
.strip-area .content .divider-row::before {
    content: '';
    position: absolute;
    top: 0;
    left: 28px;
    right: 24px;
    height: 1px;
}

/* ─── WORKSHOP STRIP ─── */
.strip-area.workshop::after {
    background:
        repeating-linear-gradient(-48deg, transparent, transparent 20px, rgba(15, 118, 93, 0.055) 20px, rgba(15, 118, 93, 0.055) 22px),
        repeating-linear-gradient(42deg, transparent, transparent 32px, rgba(5, 150, 105, 0.04) 32px, rgba(5, 150, 105, 0.04) 34px);
    mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
}
.strip-area.workshop .blob-purple {
    display: block;
    position: absolute;
    top: -70px;
    right: 40px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(5, 150, 105, 0.16) 0%, transparent 65%);
    filter: blur(44px);
    z-index: 0;
}
.strip-area.workshop .blob-crimson {
    display: block;
    position: absolute;
    bottom: -50px;
    right: -20px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 65%);
    filter: blur(36px);
    z-index: 0;
}
.strip-area.workshop .dot-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background-image: radial-gradient(circle, rgba(5, 150, 105, 0.18) 1px, transparent 1px);
    background-size: 26px 26px;
    mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
}
.strip-area.workshop .content .top-row .left .eyebrow {
    color: #059669;
}
.strip-area.workshop .content .top-row .left .eyebrow::before {
    background: #059669;
}
.strip-area.workshop .content .top-row .right .gen-badge.left {
    background: var(--success-soft) !important;
    color: var(--success) !important;
    border: 1px solid #a8ddd5 !important;
}
.strip-area.workshop .content .top-row .right .btn-rc-primary {
    background: var(--success);
}
.strip-area.workshop .content .top-row .right .btn-rc-primary:hover {
    background: var(--success-light);
}
.strip-area.workshop .content .divider-row::before {
    background: rgba(5, 150, 105, 0.22);
}
.strip-area.workshop .content .divider-row .reg-close .item {
    color: var(--success);
}
.strip-area.workshop .content .divider-row .reg-close .item strong {
    color: var(--success);
}
.strip-area.workshop .content .divider-row .speaker .item .fi {
    color: var(--success);
}
.strip-area.workshop .content .divider-row .speaker .item strong {
    color: var(--success);
}
/* ─── COURSE STRIP ─── */
.strip-area.course::after {
    background:
        repeating-linear-gradient(-48deg, transparent, transparent 20px, rgba(232, 82, 26, 0.055) 20px, rgba(232, 82, 26, 0.055) 22px),
        repeating-linear-gradient(42deg, transparent, transparent 34px, rgba(196, 62, 14, 0.035) 34px, rgba(196, 62, 14, 0.035) 36px);
    mask-image: linear-gradient(to left, black 0%, black 25%, transparent 100%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 25%, transparent 100%);
}
.strip-area.course .blob-amber {
    display: block;
    position: absolute;
    top: -70px;
    right: 40px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(232, 82, 26, 0.16) 0%, transparent 65%);
    filter: blur(44px);
    z-index: 0;
}
.strip-area.course .blob-gold {
    display: block;
    position: absolute;
    bottom: -50px;
    right: -20px;
    width: 160px;
    height: 160px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(255, 140, 90, 0.12) 0%, transparent 65%);
    filter: blur(36px);
    z-index: 0;
}
.strip-area.course .dot-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background-image: radial-gradient(circle, rgba(232, 82, 26, 0.14) 1px, transparent 1px);
    background-size: 26px 26px;
    mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
}
.strip-area.course .content .top-row .left .eyebrow {
    color: #e8521a;
}
.strip-area.course .content .top-row .left .eyebrow::before {
    background: #e8521a;
}
.strip-area.course .content .top-row .right .gen-badge.left {
    background: var(--accent-soft) !important;
    color: var(--accent-c) !important;
    border: 1px solid #f5b89a !important;
}
.strip-area.course .content .top-row .right .btn-rc-primary {
    background: var(--accent-c);
}
.strip-area.course .content .top-row .right .btn-rc-primary:hover {
    background: var(--accent-light);
}
.strip-area.course .content .divider-row::before {
    background: rgba(232,82,26,0.22);
}
.strip-area.course .content .divider-row .reg-close .item {
    color: var(--accent-c);
}
.strip-area.course .content .divider-row .reg-close .item strong {
    color: var(--accent-c);
}
.strip-area.course .content .divider-row .speaker .item .fi {
    color: var(--accent-c);
}
.strip-area.course .content .divider-row .speaker .item strong {
    color: var(--accent-c);
}
/* ─── Internship STRIP ─── */
.strip-area.internship {
    background: linear-gradient(135deg, #f8f8ff 0%, #f2f2fe 40%, #f5f5ff 70%, #f8f8ff 100%);
}
.strip-area.internship::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(to right, transparent 0%, rgba(91,91,214,0.35) 30%, rgba(192,57,43,0.25) 70%, transparent 100%);
    z-index: 2;
}
.strip-area.internship::after {
    background: repeating-linear-gradient(-48deg, transparent, transparent 20px, rgba(91, 91, 214, 0.05) 20px, rgba(91, 91, 214, 0.05) 22px), repeating-linear-gradient(42deg, transparent, transparent 32px, rgba(70, 70, 190, 0.04) 32px, rgba(70, 70, 190, 0.04) 34px);
    mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
}
.strip-area.internship .blob-indigo {
    display: block;
    position: absolute;
    top: -60px;
    right: 60px;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(91, 91, 214, 0.1) 0%, transparent 65%);
    filter: blur(48px);
    z-index: 0;
}
.strip-area.internship .blob-crimson {
    display: block;
    position: absolute;
    bottom: -50px;
    right: -10px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(192, 57, 43, 0.18) 0%, transparent 65%);
    filter: blur(36px);
    z-index: 0;
}
.strip-area.internship .dot-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background-image: radial-gradient(circle, rgba(91, 91, 214, 0.15) 1px, transparent 1px);
    background-size: 26px 26px;
    mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
}
.strip-area.internship .content .top-row .left .eyebrow {
    color: #5b5bd6;
}
.strip-area.internship .content .top-row .left .eyebrow::before {
    background: #5b5bd6;
}
.strip-area.internship .content .top-row .gen-badge {
    color: #4040a0;
    background: rgba(91, 91, 214, 0.1);
    border: 1px solid rgba(91, 91, 214, 0.22);
}
.strip-area.internship .content .top-row .right .btn-rc-primary {
    background: var(--primary);
}
.strip-area.internship .content .top-row .right .btn-rc-primary:hover {
    background: var(--primary-light);
}
/* ─── Freelance STRIP ─── */
.strip-area.freelance {
    background: linear-gradient(135deg, #f0faf5 0%, #e4f5ec 40%, #edf9f2 70%, #f0faf5 100%);
}
.strip-area.freelance::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(to right, transparent 0%, rgba(20, 140, 80, 0.4) 30%, rgba(192, 57, 43, 0.25) 70%, transparent 100%);
    z-index: 2;
}
.strip-area.freelance::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    width: 60%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
    background: repeating-linear-gradient(-48deg, transparent, transparent 20px, rgba(20, 140, 80, 0.06) 20px, rgba(20, 140, 80, 0.06) 22px), repeating-linear-gradient(42deg, transparent, transparent 32px, rgba(10, 110, 60, 0.04) 32px, rgba(10, 110, 60, 0.04) 34px);
    mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 30%, transparent 100%);
}
.strip-area.freelance .blob-main {
    display: block;
    position: absolute;
    top: -60px;
    right: 60px;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(20, 140, 80, 0.12) 0%, transparent 65%);
    filter: blur(48px);
    z-index: 0;
}
.strip-area.freelance .blob-accent {
    display: block;
    position: absolute;
    bottom: -50px;
    right: -10px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    pointer-events: none;
    background: radial-gradient(circle, rgba(192, 57, 43, 0.06) 0%, transparent 65%);
    filter: blur(36px);
    z-index: 0;
}
.strip-area.freelance .dot-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background-image: radial-gradient(circle, rgba(20, 140, 80, 0.18) 1px, transparent 1px);
    background-size: 26px 26px;
    mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
    -webkit-mask-image: linear-gradient(to left, black 0%, black 25%, transparent 65%);
}
.strip-area.freelance .content .top-row .left .eyebrow {
    color: #0e6035;
}
.strip-area.freelance .content .top-row .left .eyebrow::before {
    background: #0e6035;
}
.strip-area.freelance .content .top-row .gen-badge {
    color: #0e5030;
    background: rgba(20, 140, 80, 0.12);
    border: 1px solid rgba(20, 140, 80, 0.25);
}
.strip-area.freelance .content .top-row .right .btn-rc-primary {
    background: var(--success);
}
.strip-area.freelance .content .top-row .right .btn-rc-primary:hover {
    background: var(--success-light);
}

.featured-work-course {
    position: relative;
    overflow: hidden;
    border-radius: var(--radius);
}
.featured-work-course .featured-banner{
    width: 100%;
    aspect-ratio: 1200 / 630;
    overflow: hidden;
    z-index: 2;
    position: inherit;
    max-height: 250px;
}
.featured-work-course .featured-banner img{
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
}
.featured-work-course .featured-banner.no-banner{
    max-height: 105px;
}
.featured-work-course .featured-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0, 0, 0, .9) 0%, rgba(0, 0, 0, .75) 30%, rgba(0, 0, 0, .45) 65%, rgba(0, 0, 0, .15) 100%);
}
.featured-work-course .featured-header {
    position: absolute;
    top: 16px;
    width: 100%;
    z-index: 2;
    padding: 16px 28px 12px;
}
.featured-work-course .featured-header a {
    color: #fff;
}
.featured-work-course .featured-header .icon-text .item {
    color: #fff;
    font-size: 14px;
}
.featured-work-course .featured-header .feat-badge {
    border-radius: 20px;
    padding: 3px 12px;
    font-weight: 600;
}
.featured-work-course .featured-header .price-badge {
    font-size: 14px;
    font-weight: 300;
    color: #fff;
    border-radius: 20px;
    padding: 0 22px;
    margin-right: -28px;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.featured-work-course .featured-header .price-badge span:last-child {
    margin-left: 1rem;
    padding-left: 1rem;
    padding-top: 10px;
    padding-bottom: 10px;
}
.featured-work-course .featured-body {
    /* position: relative;
    z-index: 2;
    margin: 7.65rem 0 0; */
}
.featured-work-course .featured-body .top {
    padding: 14px 28px;
    background: #ddd2db;
}
.featured-work-course .featured-body .top .bold-line {
    margin-bottom: 0;
    font-size: 0.95rem !important;
    font-weight: 600;
}
.featured-work-course .featured-body .top .bold-line a {
    color: var(--navy);
}
.featured-work-course .featured-body .top .info-box {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
}
.featured-work-course .featured-body .top .info-box i {
    font-size: 15px;
    top: 2px;
    position: relative;
}
.featured-work-course .featured-body .top .info-box img {
    width: 20px;
    border-radius: 4px;
}
.featured-work-course .featured-body .feat-col {
    padding: 14px 24px 0;
}
.featured-work-course .featured-body .feat-col:last-child {
    border-right: none;
}
.featured-work-course .featured-body .feat-col-first {
    padding-left: 28px;
}
.featured-work-course .featured-body .feat-col-last {
    padding-right: 28px;
}
.featured-work-course .featured-body .feat-col .max-participant {
    font-size: 12px;
    font-weight: 400;
    color: #eae4f8;
}
.featured-work-course .featured-body .feat-col .max-participant .fi {
    display: inline-block;
    transform: rotate(270deg);
    top: 0;
    position: relative;
}
.featured-work-course .featured-body .feat-col .seats-left {
    font-size: 12px;
    font-weight: 600;
    color: #eae4f8;
}
.featured-work-course .featured-body .feat-col .seats-left .fi {
    display: inline-block;
    transform: rotate(270deg);
}
.featured-work-course .featured-body .feat-desc {
    font-size: 14px;
    font-weight: 500;
    color: #eae4f8;
    line-height: 1.62;
    margin-bottom: 18px;
}
.featured-work-course .featured-body .flex-box .flex-icon{
    border: 1px solid rgba(68, 68, 170, 0.15);
    background: rgba(0, 0, 0, 0.3);
}
.featured-work-course .featured-body .flex-box .flex-icon img{
    width: 30px;
    height: 30px;
    border-radius: 8px;
    margin-top: -5px;
}
.featured-work-course .featured-body .event-details .flex-box{
    margin-bottom: 12px;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info{
    align-self: flex-start;
    line-height: 1.25;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info .bold-line-sm{
    font-size: 12px !important;
    font-weight: 600;
    color: #eae4f8;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info .bold-line-sm .gen-badge.closed{
    color: #d4472a;
}
.featured-work-course .featured-body .event-details .flex-box .flex-info .flex-label{
    color: #bcb9d9;
}
.featured-work-course .featured-body .feat-col-last .flex-box .flex-info{
    line-height: 1.25;
}
.featured-work-course .featured-body .col-last .d-flex{
    width: fit-content;
    margin-left: auto;
}

.featured-work-course.workshop {
    background: #3e7456;
}
.featured-work-course.course {
    background: #944a30;
}
.featured-work-course.workshop .featured-body .feat-col {
    border-right: 1px solid #57876c;
}
.featured-work-course.course .featured-body .feat-col {
    border-right: 1px solid #956c5d;
}
.featured-work-course.workshop .featured-header .feat-badge {
    background: var(--success-soft);
    color: var(--success);
}
.featured-work-course.course .featured-header .feat-badge {
    background: var(--accent-soft);
    color: var(--accent);
}
.featured-work-course.workshop .featured-header .price-badge {
    background: var(--success);
}
.featured-work-course.course .featured-header .price-badge {
    background: var(--accent-c);
}
.featured-work-course.workshop .featured-header .price-badge span:last-child {
    border-left: 1px solid #91c2a6;
}
.featured-work-course.course .featured-header .price-badge span:last-child {
    border-left: 1px solid #c18f7c;
}
.featured-work-course.workshop .featured-body .col-last .btn-rc-primary{
    background: var(--success);
}
.featured-work-course.workshop .featured-body .col-last .btn-rc-primary:hover{
    background: var(--success-light);
}
.featured-work-course.course .featured-body .col-last .btn-rc-primary{
    background: var(--accent-c);
}
.featured-work-course.course .featured-body .col-last .btn-rc-primary:hover{
    background: var(--accent-light);
}
.featured-section .feat-body .flex-box .flex-icon .fi, .featured-work-course .featured-body .flex-box .flex-icon .fi{
    color: #fff !important;
}

.hero .welcome-flex{
    display: flex;
    gap: 16px;
    width: 100%;
}
.hero .welcome-flex .left{
    width: 5.5rem;
    height: 5.5rem;
    position: relative;
    /* overflow: hidden; */
}
.hero .welcome-flex .right{
    width: calc(100% - 4.5rem);
    align-items: center;
}
.hero .welcome-flex .left .user-box{
    width: 5.5rem;
    height: 5.5rem;
    position: relative;
    display: flex;
    border-radius: 9px;
    background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
    /* border: 2px solid rgb(217 217 233); */
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
    letter-spacing: -0.5px;
    top: 4px;
}
.hero .welcome-flex .left .user-box img{
    height: 100%;
    border-radius: 8px;
}
.hero .welcome-flex .left .user-box .upload-btn{
    position: absolute;
    right: -5px;
    bottom: -5px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--primary);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    border: 2px solid #fff;
}
.hero .welcome-flex .right h1 span{
    font-weight: 400;
}
.hero .welcome-flex .right .hero-sub .fi{
    font-size: .75rem;
    margin-right: 4px;
    top: 1px;
    position: relative;
}
.hero .welcome-flex .right .hero-sub img{
    width: 1.25rem;
    border-radius: .25rem;
    margin-left: .25rem;
}
.hero .welcome-flex .right .hero-sub .bold{
    font-weight: 500;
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

/* Workshop by sesion type */
.featured-work-course.workshop.espresso {
    background: #5d9ad7;
}
.featured-work-course.workshop.espresso .featured-header .price-badge {
    background: dodgerblue;
}
.featured-work-course.workshop.espresso .featured-body .event-details .flex-box .flex-info .flex-label {
    color: #dbd9ed;
}
.featured-work-course.workshop.espresso .featured-body .feat-col {
    border-right: 1px solid #7eaddc;
}

.featured-work-course.workshop.double-shot {
    background: #725f30f5;
}
.featured-work-course.workshop.double-shot .featured-header .price-badge {
    background: #8d6400;
}
.featured-work-course.workshop.double-shot .featured-header .price-badge span:last-child {
    border-left: 1px solid #b89a50;
}
.featured-work-course.workshop.double-shot .featured-body .event-details .flex-box .flex-info .flex-label {
    color: #c6c5d4;
}
.featured-work-course.workshop.double-shot .featured-body .feat-col {
    border-right: 1px solid #957423;
}

.featured-work-course.workshop.cafe-talk {
    background: #417d7d;
}
.featured-work-course.workshop.cafe-talk .featured-header .price-badge {
    background: darkcyan;
}
.featured-work-course.workshop.cafe-talk .featured-header .price-badge span:last-child {
    border-left: 1px solid #2ab0b0;
}
.featured-work-course.workshop.cafe-talk .featured-body .event-details .flex-box .flex-info .flex-label {
    color: #c6c4d7;
}
.featured-work-course.workshop.cafe-talk .featured-body .feat-col {
    border-right: 1px solid #379595;
}

.upcoming-section.workshop .card.espresso .card-thumb .date-badge{
    background: rgb(44 77 109 / 80%);
    background: dodgerblue;
}
.upcoming-section.workshop .card.espresso .card-body .price {
    background: dodgerblue;
}
.upcoming-section.workshop .card.espresso .card-body .thumb-format .fi{
    color: #0377e9;
}
.upcoming-section.workshop .card.espresso .card-body .gen-badge.workshop{
    background: #d1e8ff;
    color: #0377e9;
}
.upcoming-section.workshop .card.espresso .card-body .icon-text .fi{
    color: #0377e9;
}

.upcoming-section.workshop .card.double-shot .card-thumb .date-badge{
    background: rgb(80 69 42 / 74%);
    background: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .price {
    background: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .thumb-format .fi{
    color: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .gen-badge.workshop{
    background: #fff1cf;
    color: #8d6400;
}
.upcoming-section.workshop .card.double-shot .card-body .icon-text .fi{
    color: #8d6400;
}

.upcoming-section.workshop .card.cafe-talk .card-thumb .date-badge{
    background: rgb(46 88 88 / 72%);
    background: darkcyan;
}
.upcoming-section.workshop .card.cafe-talk .card-body .price {
    background: darkcyan;
}
.upcoming-section.workshop .card.cafe-talk .card-body .thumb-format .fi{
    color: #006a6a;
}
.upcoming-section.workshop .card.cafe-talk .card-body .gen-badge.workshop{
    background: #e0e4e4;
    color: #006a6a;
}
.upcoming-section.workshop .card.cafe-talk .card-body .icon-text .fi{
    color: #006a6a;
}



</style>
@endpush
@section('content')
@php
    $memberTz = local_tz($cafeUser ?? null);
@endphp
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- Welcome Hero -->
                <div class="hero mb-4 p-0">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="ps-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col-lg-8 col-md-7 py-4">
                                <div class="sec-eyebrow">Member Dashboard</div>
                                <div class="welcome-flex">
                                    <div class="left">
                                        @php
                                            $hasPhoto = !empty($cafeUser->profile_photo);
                                        @endphp
                                        <form class="photo_form" method="POST" action="{{ route('ajax-post',['name'=>'profile_photo_upload']) }}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="user-box {{ $hasPhoto ? 'saved' : '' }}">

                                                    <span id="initials" class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                        {{ strtoupper(substr($cafeUser->first_name ?? '', 0, 1) . substr($cafeUser->last_name ?? '', 0, 1)) }}
                                                    </span>

                                                    <img
                                                    src="{{ $hasPhoto
                                                            ? tmp_aws_media($cafeUser->profile_photo)
                                                            : asset('web/images/01.jpg') }}"
                                                    id="profilePreview"
                                                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                    alt="Profile">

                                                <div class="image-actions">
                                                    <label for="profilePhoto" class="upload-btn">
                                                        <i class="fi fi-rr-camera"></i>
                                                    </label>

                                                     <button class="upload-btn d-none"
                                                            id="savePhotoBtn">
                                                        <i class="fi fi-rr-disk"></i>
                                                    </button>

                                                </div>

                                                <input type="file"
                                                    id="profilePhoto"
                                                    name="profile_photo"
                                                    accept="image/*"
                                                    hidden>
                                            </div>
                                        </form>



                                        {{-- <div class="user-box">
                                            <!-- Your Photo -->
                                            <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="">
                                            <label for="profilePhoto" class="upload-btn">
                                                <i class="fi fi-rr-camera"></i>
                                            </label>
                                            <input type="file" id="profilePhoto" name="profile_photo" accept="image/*" hidden>
                                        </div> --}}
                                    </div>
                                    <div class="right">
                                        <h1>Welcome back,<br><span>{{ $cafeUser->first_name }} {{ $cafeUser->last_name }}</span></h1>
                                        <span class="hero-sub">
                                            <i class="fi fi-rr-first-award"></i>
                                            Global Membership Position <span class="bold">#{{ $myMembershipPosition }}</span>
                                        </span>
                                        @php
                                            $location = optional($cafeUser->presentLocation)->name;
                                            $country = optional($cafeUser->country)->name;
                                        @endphp
                                        @if($location || $country)
                                        <span class="hero-sub ms-2">
                                            <i class="fi fi-rr-marker"></i>
                                            Your Current Location : <span class="bold">{{ $location }}</span>
                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($cafeUser,'presentLocation.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="welcome-hero">
                                    <div class="membership-card">
                                        {{-- <div class="flex-box big">
                                            <div class="avatar-box">
                                                {{ strtoupper(substr($cafeUser->first_name, 0, 1)) }}
                                                {{ strtoupper(substr($cafeUser->last_name, 0, 1)) }}
                                            </div>
                                            <div class="flex-info">
                                                <div class="bold-line mb-0">{{ $cafeUser->first_name }} {{ $cafeUser->last_name }}</div>
                                                <div class="flex-label">You're our {{ ordinal($myMembershipPosition) }} member</div>
                                            </div>
                                        </div> --}}
                                        <div class="profile-rows">
                                            <div class="flex-box">
                                                <div class="flex-icon"><i class="fi fi-rr-calendar"></i></div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Member Since</div>
                                                    <div class="bold-line-sm">{{ $member_science }}</div>
                                                </div>
                                            </div>
                                            <div class="flex-box">
                                                <div class="flex-icon"><i class="fi fi-rr-graduation-cap"></i></div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Your Member Type</div>
                                                    @php
                                                        $levelMap = [
                                                            1 => 'Student',
                                                            2 => 'PhD Applicant',
                                                            3 => 'PhD Student',
                                                            4 => 'Postdoctoral Researcher',
                                                            5 => 'Academic Faculty',
                                                            6 => 'Research Professional',
                                                        ];
                                                    @endphp
                                                    <div class="bold-line-sm">{{ $levelMap[$cafeUser?->current_level]}}</div>
                                                </div>
                                            </div>
                                            <div class="flex-box">
                                                <div class="flex-icon"><i class="fi fi-rr-credit-card"></i></div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Your Membership Number</div>
                                                    <div class="bold-line-sm">{{$cafeUser->membership_number}}</div>
                                                </div>
                                            </div>
                                            {{-- @php
                                                $location = optional($cafeUser->presentLocation)->name;
                                                $country = optional($cafeUser->country)->name;
                                            @endphp
                                            @if($location || $country)
                                                <div class="flex-box">
                                                    <div class="flex-icon"><i class="fi fi-rr-marker"></i></div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Your Current Location</div>
                                                        <div class="bold-line-sm">
                                                            {{ $location }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <!-- Quick Access -->
                <div class="sec-label">Quick Access</div>
                <div class="quick-grid mb-4">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <div class="flex-box rc-card qc-indigo">
                                <div class="flex-icon">
                                    <i class="fi fi-rr-interrogation"></i>
                                </div>
                                <div class="flex-info">
                                    <div class="flex-label">Got a Research Question?</div>
                                    <div class="bold-line">Ask the Community</div>
                                    <span class="gen-badge mt-2">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="flex-box rc-card qc-teal">
                                <div class="flex-icon">
                                    <i class="fi fi-rr-headset"></i>
                                </div>
                                <div class="flex-info">
                                    <div class="flex-label">Need professional support?</div>
                                    <div class="bold-line">Book a Service</div>
                                    <span class="gen-badge mt-2">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="flex-box rc-card qc-orange">
                                <div class="flex-icon">
                                    <i class="fi fi-rr-users"></i>
                                </div>
                                <div class="flex-info">
                                    <div class="flex-label">Need guidance from faculty?</div>
                                    <div class="bold-line">Consult a Mentor</div>
                                    <span class="gen-badge mt-2">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="flex-box rc-card qc-amber">
                                <div class="flex-icon">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="flex-info">
                                    <div class="flex-label">Get support from a PhD student</div>
                                    <div class="bold-line">Consult a Peer</div>
                                    <span class="gen-badge mt-2">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="upcoming-section workshop mb-4">
                    @if($latestWorkshopSession || $upcomingWorkshopSession->count() > 0)
                        <div class="row">
                            <div class="col-md-10 pe-0">
                                <div class="sec-label">A Month of Firsts: Inauguration Highlights</div>
                            </div>
                            @if($upcomingWorkshopSession->count() > 3)
                                <div class="col-md-2">
                                    <a href="{{ url('/all-workshop-by-session-type') }}" class="view-all">
                                        View All
                                        <span class="count">{{ $upcomingWorkshopSession->count() + ($latestWorkshopSession ? 1 : 0) }}</span>
                                        <i class="fi fi-rr-angle-small-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                    <!-- Workshop Strip -->
                    @if($latestWorkshopSession)
                        <div class="featured-work-course mb-4 workshop
                        @if($latestWorkshopSession->session_type == "espresso")
                            espresso
                        @elseif($latestWorkshopSession->session_type == "double_shot")
                            double-shot
                        @elseif($latestWorkshopSession->session_type == "cafe_talk")
                            cafe-talk
                        @endif
                        ">
                            @php
                                $workshopBannerUrl = !empty($latestWorkshopSession->banner)
                                    ? tmp_aws_media($latestWorkshopSession->banner)
                                    : '';
                                $workshopBannerUrl = $workshopBannerUrl ?: asset('web/images/workshop_bg.jfif');
                            @endphp
                            <div class="featured-banner {{ empty($workshopBannerUrl) ? ' no-banner' : '' }}">
                                {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                                @if(!empty($workshopBannerUrl))
                                    <img src="{{ $workshopBannerUrl }}" alt="">
                                @endif
                            </div>
                            @php
                                $tz = event_timezone($latestWorkshopSession->time_zone);
                                $now = \Carbon\Carbon::now($tz);
                                $startDateTime = event_session_start($latestWorkshopSession);
                                $endDateTime = event_session_end($latestWorkshopSession);
                                if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                    $endDateTime->addDay(); // handle overnight event
                                } 
                                 
                                //$duration = $startDateTime->diff($endDateTime); 

                                $formats = [
                                    'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                    'in_person' => ['icon' => 'fi fi-rr-user', 'label' => 'In Person'],
                                ];

                                $format = $formats[$latestWorkshopSession->session_format] ?? null;

                                $city = $latestWorkshopSession->venue_city;
                                $country = optional($latestWorkshopSession->venueCountry)->name;

                                $aud_country = optional($latestWorkshopSession->audienceCountry)->name;

                                $isFree = $latestWorkshopSession->admission_type === 'free';

                                $amount = $latestWorkshopSession->admission_amount;
                                $formattedAmount = fmod($amount, 1) == 0
                                    ? number_format($amount, 0)
                                    : number_format($amount, 2);


                            @endphp
                            <div class="featured-header">
                                <div class="row align-items-center g-2">
                                    <div class="col">
                                        
                                    </div>
                                    <div class="col-auto">
                                        {{-- <span class="gen-badge feat-badge">Featured Workshop</span> --}}
                                        <span class="gen-badge price-badge ms-2">
                                            <span>@if(!$isFree && !empty($amount)) {{ getCurrencyLabel($latestWorkshopSession->admission_currency) }} {{ $formattedAmount  }}@else Free @endif</span>
                                            <span>
                                                @if($latestWorkshopSession->session_type == "espresso")
                                                    <div class="session-type">
                                                        <i class="fi fi-rr-mug-hot-alt me-2"></i>
                                                        Espresso Session
                                                    </div>
                                                @elseif($latestWorkshopSession->session_type == "double_shot")
                                                    <div class="session-type">
                                                        <i class="fi fi-rr-coffee-beans me-2"></i>
                                                        Double Shot
                                                    </div>
                                                @elseif($latestWorkshopSession->session_type == "cafe_talk")
                                                    <div class="session-type">
                                                        <i class="fi fi-rr-pending me-2"></i>
                                                        Café Talk
                                                    </div>
                                                @endif
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-body">
                                <div class="top">
                                    <div class="row">
                                        <div class="col align-content-center">
                                            <div class="bold-line">
                                                <a href="{{ url('/event/details/'.$latestWorkshopSession->id) }}" class="title hov_clr">{{ $latestWorkshopSession->title }}</a>
                                            </div>
                                            {{-- <p class="mb-0">{{ $latestWorkshopSession->summary }}</p> --}}
                                        </div>
                                        <div class="col-auto align-content-center">
                                            @if($latestWorkshopSession->audience_country == 1000)
                                                <div class="info-box">
                                                    <i class="fi fi-rr-square-info"></i>
                                                    Open to all members
                                                </div>
                                            @elseif($aud_country)
                                                <div class="info-box">
                                                    @if(cn($latestWorkshopSession,'audienceCountry'))
                                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($latestWorkshopSession,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                        {{cn($latestWorkshopSession,'audienceCountry.name')}} members only
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-0">
                                    <div class="col-lg-3 feat-col feat-col-first">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-calendar"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Date </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('d M Y') : '' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-clock"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Time &amp; Duration </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('h:i A') : '' }} – {{ $endDateTime ? $endDateTime->setTimezone($memberTz)->format('h:i A') : '' }} 
                   
                                                        @php
                                                            $duration = ($startDateTime && $endDateTime) ? $startDateTime->diff($endDateTime) : null;
                                                            $hours = $duration->h ?? 0;
                                                            $minutes = $duration->i ?? 0;
                                                            $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                            $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                        @endphp

                                                        <br> {{ $hourLabel . $minuteLabel }}
                                                         
                                                        
                                                        {{-- @if($duration->days || $duration->h || $duration->i)
                                                            &middot;
                                                            @if($duration->days)
                                                                {{ $duration->days }}d
                                                            @endif

                                                            @if($duration->h)
                                                                {{ $duration->h }}h
                                                            @endif

                                                            @if($duration->i)
                                                                {{ $duration->i }}m
                                                            @endif

                                                        @endif --}}
                                                        
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="{{ $format['icon'] }}"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Session Format </div>
                                                    <span class="bold-line-sm">
                                                        {{ $format['label'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            @php
                                                $deadline = event_registration_deadline($latestWorkshopSession);
                                                $workDaysLeft = event_registration_days_left($latestWorkshopSession);
                                            @endphp
                                            @if($deadline)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-clock"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Registration Closes </div>
                                                    <span class="bold-line-sm">
                                                        {{ $deadline->copy()->setTimezone($memberTz)->format('d M Y, h:i A') }}
                                                        @if($workDaysLeft > 0)
                                                            <div class="text-success">{{ $workDaysLeft }} days left</div>
                                                        @elseif($workDaysLeft == 0)
                                                            <div class="text-warning">Last day</div>
                                                        @else
                                                            <div class="gen-badge closed">Closed</div>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            @php
                                                $hostName = null;
                                                $hostType = null;
                                                $hostUni = null;

                                                if ($latestWorkshopSession->host_type === 'member' && !empty($latestWorkshopSession->host_member_id)) {
                                                    $hostName = trim(($latestWorkshopSession->hostMember->first_name ?? '') . ' ' . ($latestWorkshopSession->hostMember->last_name ?? ''));
                                                    $hostType = 'Member';
                                                    $hostUni = $latestWorkshopSession->hostMember->university;
                                                } elseif ($latestWorkshopSession->host_type === 'company' && !empty($latestWorkshopSession->host_company_id)) {
                                                    $hostName = $latestWorkshopSession->hostCompany->name ?? '';
                                                    $hostType = 'Organisation';
                                                    $hostUni = '';
                                                }
                                            @endphp

                                            @if($hostName != null)
                                            <div class="flex-box">
                                                @php
                                                    $host_photo = optional($latestWorkshopSession->hostMember)->profile_photo ?? '';
                                                @endphp
                                                <div class="flex-icon">
                                                    @if($latestWorkshopSession->host_type === 'member')
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @endif
                                                    @if($latestWorkshopSession->host_type === 'company')
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Speaker </div>
                                                    <div class="bold-line-sm">{{ $hostName }}</div>
                                                    @if(!empty($latestWorkshopSession->host_member_id))
                                                        @php
                                                            $hostCountry = optional(optional($latestWorkshopSession->hostMember)->instituteCountry)->name;
                                                        @endphp
                                                        @if(!empty(optional($latestWorkshopSession->hostMember)->designation))
                                                            <div class="flex-label">{{ optional($latestWorkshopSession->hostMember)->designation }}</div>
                                                        @endif
                                                        @if(!empty($hostUni) || !empty($hostCountry))
                                                            <div class="flex-label">
                                                                @if(!empty($hostUni) && !empty($hostCountry))
                                                                    {{ $hostUni }},<br><span class="d-block">{{ $hostCountry }}</span>
                                                                @elseif(!empty($hostUni))
                                                                    {{ $hostUni }}
                                                                @else
                                                                    {{ $hostCountry }}
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="col-last text-end">
                                            @php
                                                $capacity = (int) ($latestWorkshopSession->capacity ?? 0);
                                                $totalRegMembers = (int) ($latestWorkshopSession->event_reg_members_count ?? 0);
                                                $seatsLeft = max($capacity - $totalRegMembers, 0);
                                                $remainingPercentage = $capacity > 0
                                                        ? ($seatsLeft / $capacity) * 100
                                                        : 0;
                                                // Registration deadline check
                                                $registrationClosed = is_event_registration_closed($latestWorkshopSession);
                                                $isClosed = $registrationClosed;
                                                // No registration deadline: close booking once the session is live (member timezone)
                                                if (!$isClosed && !event_registration_deadline($latestWorkshopSession) && $startDateTime) {
                                                    $memberNow = \Carbon\Carbon::now($memberTz);
                                                    $sessionStartMember = $startDateTime->copy()->setTimezone($memberTz);
                                                    if ($memberNow->greaterThanOrEqualTo($sessionStartMember)) {
                                                        $isClosed = true;
                                                    }
                                                }
                                                $isFull = $capacity > 0 && $seatsLeft === 0;

                                                $hastWorkshopBooked = false;
                                                if (!empty($cafeUser?->id) && !empty($latestWorkshopSession->id)) {
                                                    $hastWorkshopBooked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $latestWorkshopSession->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();
                                                }
                                                $isWorkshopCreator = !empty($cafeUser?->id)
                                                    && !empty($latestWorkshopSession->host_member_id)
                                                    && (int) $latestWorkshopSession->host_member_id === (int) $cafeUser->id;
                                            @endphp
                                            <div class="d-flex mb-1">
                                                @if($capacity > 0 && $seatsLeft == 0)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        Fully booked
                                                    </span>
                                                @elseif($capacity > 0 && $remainingPercentage < 20)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        {{ $seatsLeft }} Seats remaining
                                                    </span>
                                                @endif
                                            </div>
                                            @if($capacity > 0)
                                            <div class="d-flex mb-1">
                                                <span class="max-participant ms-2">
                                                    <i class="fi fi-rr-ticket me-1"></i>
                                                    Seats Available {{ $capacity }}
                                                </span>
                                            </div>
                                            @endif
                                            @if($isWorkshopCreator)
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <span class="gen-badge gray">
                                                        You're the {{ in_array($latestWorkshopSession->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true) ? 'Speaker' : 'Tutor' }}
                                                    </span>
                                                </div>
                                            @elseif(!$hastWorkshopBooked)
                                            @php
                                                $workshopReserveUrl = ($isClosed || $isFull) ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestWorkshopSession->id);
                                                $workshopIsInPerson = ($latestWorkshopSession->session_format === 'in_person');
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
                                                $workshopUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                                $workshopAudienceIds = ($latestWorkshopSession->audiences && $latestWorkshopSession->audiences->isNotEmpty())
                                                    ? $latestWorkshopSession->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                    : [];
                                                $workshopAudienceMatches = empty($workshopAudienceIds) || in_array($workshopUserLevel, $workshopAudienceIds, true);
                                                $workshopAudienceLabel = empty($workshopAudienceIds)
                                                    ? 'all'
                                                    : collect($workshopAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                                $workshopCurrentLevelLabel = $reserveLevelMap[$workshopUserLevel] ?? 'Not specified';
                                                $workshopCountryId = (int) ($latestWorkshopSession->audience_country ?? 0);
                                                $workshopIsOpenToAllLocations = $workshopCountryId == 1000;
                                                $workshopCountryLabel = $workshopIsOpenToAllLocations
                                                    ? 'all locations'
                                                    : (optional($latestWorkshopSession->audienceCountry)->name ?? 'the event location');
                                                $workshopCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                                // audience_country = 1000 → open to all locations (no location warning)
                                                $workshopLocationMatches = $workshopIsOpenToAllLocations
                                                    || (
                                                        !empty($cafeUser?->present_location)
                                                        && $workshopCountryId > 0
                                                        && (int) $cafeUser->present_location === $workshopCountryId
                                                    );
                                                // Audience applies to online + in-person; location only for in-person
                                                $workshopNeedsValidationGate = !$workshopAudienceMatches || ($workshopIsInPerson && !$workshopLocationMatches);
                                            @endphp
                                            <a href="{{ $workshopNeedsValidationGate ? 'javascript:void(0)' : $workshopReserveUrl }}"
                                               @if(!$isClosed && !$isFull && $workshopNeedsValidationGate)
                                                   class="js-reserve-seat-location-check"
                                                   data-reserve-url="{{ url('reserve-a-seat-new/'.$latestWorkshopSession->id) }}"
                                                   data-audience-match="{{ $workshopAudienceMatches ? '1' : '0' }}"
                                                   data-location-match="{{ $workshopLocationMatches ? '1' : '0' }}"
                                                   data-item-label="workshop"
                                                   data-event-country="{{ $workshopCountryLabel }}"
                                                   data-event-audience="{{ $workshopAudienceLabel }}"
                                                   data-current-level="{{ $workshopCurrentLevelLabel }}"
                                                   data-current-location="{{ $workshopCurrentLocationLabel }}"
                                                   data-event-location="{{ $workshopCountryLabel }}"
                                               @endif
                                            >
                                                <button class="btn-rc btn-rc-primary {{ ($isClosed || $isFull) ? 'pointer-events-none opacity-50' : '' }}">{{ ($isClosed || $isFull) ? 'Registration Closed' : 'Reserve a Seat' }}
                                                    @if(!$isClosed && !$isFull && !$isFree && !empty($amount))
                                                        —
                                                        {{ getCurrencyLabel($latestWorkshopSession->admission_currency) }}
                                                        {{ $formattedAmount }}
                                                    @endif
                                                </button>
                                            </a>
                                            @else
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="Go to My Booking">
                                                        <span class="gen-badge gray"> You are already registered </span>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                     @if($upcomingWorkshopSession->count() > 0)
                        <div class="row g-3 mb-4">
                            <!-- Card 1 -->
                            @forelse($upcomingWorkshopSession->take(3) as $workshop)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100
                                    @if($workshop->session_type == "espresso")
                                        espresso
                                    @elseif($workshop->session_type == "double_shot")
                                        double-shot
                                    @elseif($workshop->session_type == "cafe_talk")
                                        cafe-talk
                                    @endif
                                    ">
                                        <div class="card-thumb">
                                            @php $bannerUrl = !empty($workshop->banner) ? tmp_aws_media($workshop->banner) : ''; @endphp
                                            <div class="thumb-bg {{ empty($bannerUrl) ? 'no-banner' : '' }}">
                                                @if(!empty($bannerUrl))
                                                    <img src="{{ $bannerUrl }}" class="img-fluid" alt="">
                                                @endif
                                            </div>
                                            {{-- <div class="thumb-bg">
                                                <img src="{{ $bannerUrl ?: asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                            </div> --}}
                                            <div class="thumb-overlay"></div>
                                            @php
                                                $tz = event_timezone($workshop->time_zone);
                                                $now = \Carbon\Carbon::now($tz);
                                                $startDateTime = event_session_start($workshop);
                                                $endDateTime = event_session_end($workshop);
                                                if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                                    $endDateTime->addDay(); // handle overnight event
                                                }
                                                $isEnded = $startDateTime && $endDateTime
                                                    ? \Carbon\Carbon::now('UTC')->greaterThan($endDateTime->copy()->utc())
                                                    : false;

                                                $isOnline = $workshop->session_format == 'online';
                                                $isInPerson = $workshop->session_format == 'in_person';

                                                $isFree = $workshop->admission_type === 'free';
                                                $amount = $workshop->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                $regDeadline = event_registration_deadline($workshop);

                                                $is_booked = false;
                                                $reserved = null;

                                                if (!empty($cafeUser?->id)) {
                                                    $is_booked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $workshop->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();

                                                    if ($is_booked) {
                                                        $reserved = \DB::table('seat_reservation_memberships')
                                                            ->where('event_id', $workshop->id)
                                                            ->where('member_id', $cafeUser->id)
                                                            ->first();
                                                    }
                                                }
                                            @endphp
                                            <div class="date-badge">
                                                {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('d M Y') : '' }}
                                                <span class="date-badge-sub">{{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('D') : '' }} · {{ $startDateTime ? $startDateTime->setTimezone($memberTz)->format('h:i A') : '' }} – {{ $endDateTime ? $endDateTime->setTimezone($memberTz)->format('h:i A') : '' }} </span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <div class="gen-badge workshop mb-2">
                                                        @if($workshop->session_type == "espresso")
                                                            <i class="fi fi-rr-mug-hot-alt me-2"></i>
                                                            Espresso Session
                                                        @elseif($workshop->session_type == "double_shot")
                                                            <i class="fi fi-rr-coffee-beans me-2"></i>
                                                            Double Shot
                                                        @elseif($workshop->session_type == "cafe_talk")
                                                            <i class="fi fi-rr-pending me-2"></i>
                                                            Café Talk
                                                        @endif
                                                    </div>
                                                    {{-- <div class="thumb-format">
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-computer"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker"></i>
                                                        @endif
                                                        {{ $isOnline ? 'Online' : 'In Person' }}
                                                    </div> --}}
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    @if(!$isFree && !empty($amount))
                                                        <span class="gen-badge price">
                                                            {{ getCurrencyLabel($workshop->admission_currency) }} {{ $formattedAmount }}
                                                        </span>
                                                    @else
                                                        <span class="gen-badge price">Free</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <a href="{{ url('/event/details/'. $workshop->id) }}" class="title hov_clr d-block">{{ $workshop->title }}</a>
                                            <div class="icon-text mb-2">
                                                <div class="d-flex">
                                                    <div>
                                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Duration</strong>
                                                            @if($isEnded)
                                                                Expired
                                                            @else
                                                                @php
                                                                    $duration = $startDateTime->diff($endDateTime);
                                                                    $hours = $duration->h;
                                                                    $minutes = $duration->i;
                                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
        
                                                                @endphp
        
                                                                {{ $hourLabel . $minuteLabel }}
        
                                                                {{-- @if($duration->days || $duration->h || $duration->i)
                                                                    @if($duration->days)
                                                                        {{ $duration->days }}d
                                                                    @endif
        
                                                                    @if($duration->h)
                                                                        {{ $duration->h }}h
                                                                    @endif
        
                                                                    @if($duration->i)
                                                                        {{ $duration->i }}m
                                                                    @endif
        
                                                                @endif  --}}
                                                                
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="item">
                                                            @if($isOnline)
                                                                <i class="fi fi-rr-computer"></i>
                                                            @elseif($isInPerson)
                                                                <i class="fi fi-rr-marker"></i>
                                                            @endif
                                                            <strong>{{ $isOnline ? 'Online' : 'In Person' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- @if($isInPerson)
                                                    <div class="item"><i class="fi fi-rr-marker"></i><strong>Venue</strong>
                                                        {{ $workshop->venue_city }}, {{ optional($workshop->venueCountry)->name }}
                                                    </div>
                                                @endif --}}
                                                @if(!empty($regDeadline) && !$is_booked)
                                                    <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes {{ $regDeadline->copy()->setTimezone($memberTz)->format('d M Y') }}</div>
                                                @elseif($reserved)
                                                   <div class="item"><i class="fi fi-rr-check"></i><strong style="color: var(--success); font-weight: 500">Registration Confirmed</strong></div>
                                                @endif
                                            </div>
                                            <div class="card-footer">
                                                @php
                                                    $hostName = null;
                                                    $hostType = null;

                                                    if ($workshop->host_type === 'member' && !empty($workshop->host_member_id)) {
                                                        $hostName = trim(($workshop->hostMember->first_name ?? '') . ' ' . ($workshop->hostMember->last_name ?? ''));
                                                        $hostType = 'Member';
                                                    } elseif ($workshop->host_type === 'company' && !empty($workshop->host_company_id)) {
                                                        $hostName = $workshop->hostCompany->name ?? '';
                                                        $hostType = 'Organisation';
                                                    }
                                                @endphp
                                                @if(!empty($workshop->host_member_id) || !empty($workshop->host_company_id))
                                                <div class="flex-box host-box drop-pop">
                                                    <div class="flex-icon">
                                                        @php
                                                            $host_photo = optional($workshop->hostMember)->profile_photo ?? '';
                                                        @endphp
                                                        @if($workshop->host_type === 'member')
                                                            @if($host_photo)
                                                                <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                            @else
                                                                <i class="fi fi-rr-user"></i>
                                                            @endif
                                                        @endif
                                                        @if($workshop->host_type === 'company')
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Speaker</div>
                                                        <span class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </span>
                                                    </div>
                                                    <div class="drop-popup">
                                                        <div class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </div>
                                                        @if($workshop->host_member_id)
                                                            <div class="light-text">{{ optional($workshop->hostMember)->designation }}</div>
                                                            <div class="light-text">{{ optional($workshop->hostMember)->university }}</div>
                                                            <div class="light-text">{{ optional(optional($workshop->hostMember)->instituteCountry)->name }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif

                                                {{-- <div class="host-country">
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($workshop,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" data-tooltip="{{ cn($workshop, 'audienceCountry.name', '') }}" onerror="this.style.display='none';">
                                                </div> --}}
                                                {{-- @php
                                                    $hasSpeakers = $workshop->speakers && $workshop->speakers->isNotEmpty();
                                                @endphp
                                                @if($hasSpeakers)
                                                    <div class="speakers">
                                                        @foreach($workshop->speakers as $spk)
                                                            @if($spk->photo)
                                                                <div class="speaker">
                                                                    <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="{{ $spk->name}}">
                                                                </div>
                                                            @else
                                                                <div class="speaker">
                                                                    <i class="fi fi-rr-user" data-tooltip="{{ $spk->name}}"></i>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach 
                        </div>
                     @endif
                </div>
                
                <!-- Featured Event -->
                @if($upcomingEvents->count() > 0)
                <div class="row upcoming-section event">
                    <div class="col-md-10 pe-0">
                        <div class="sec-label">Research Skill Development — Events</div>
                    </div>
                    @if($upcomingEvents->count() > 3)
                        <div class="col-md-2">
                            <a href="{{ url('/all-event') }}" class="view-all">
                                View All
                                <span class="count">{{ $upcomingEvents->count() + ($latestEvent ? 1 : 0) }}</span>
                                <i class="fi fi-rr-angle-small-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
                @endif
                @if($latestEvent && !empty($latestEvent))
                    <div class="featured-section mb-4">
                        @php
                            $featuredBannerUrl = !empty($latestEvent->banner)
                                ? tmp_aws_media($latestEvent->banner)
                                : '';
                            $featuredBannerUrl = $featuredBannerUrl ?: asset('web/images/event_bg.jfif');
                        @endphp
                        <div class="event-banner {{ empty($featuredBannerUrl) ? ' no-banner' : '' }}">
                            {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                            @if(!empty($featuredBannerUrl))
                                <img src="{{ $featuredBannerUrl }}" alt="">
                            @endif
                        </div>
                        <!-- Featured header -->
                        <div class="feat-header">
                            <div class="row align-items-center g-2">
                                <div class="col">
                                    
                                </div>
                                <div class="col-auto">
                                    <span class="gen-badge price-badge ms-2">
                                        @php
                                            $isFree = $latestEvent->admission_type === 'free';
                                            $amount = $latestEvent->admission_amount;
                                            $formattedAmount = fmod($amount, 1) == 0
                                                ? number_format($amount, 0)
                                                : number_format($amount, 2);
                                        @endphp

                                        @if(!$isFree && !empty($amount))
                                            <span>
                                                {{ getCurrencyLabel($latestEvent->admission_currency) }}
                                                {{ $formattedAmount }}
                                            </span>
                                        @else
                                            <span>Free</span>
                                        @endif

                                        <span>Event</span>
                                    </span> 
                                </div>
                            </div>
                        </div>
                        <!-- 3-column body -->
                        <div class="feat-body">
                            <div class="top">
                                <div class="row">
                                    <div class="col align-content-center">
                                        <div class="bold-line">
                                            <a href="{{ url('/event/details/'. $latestEvent->id) }}" class="title hov_clr">{{ $latestEvent->title }}</a>
                                        </div>
                                        {{-- <p class="mb-0">{{ $latestEvent->summary }}</p> --}}
                                    </div>
                                    <div class="col-auto align-content-center d-flex">
                                        @php
                                            $aud_country = optional($latestEvent->audienceCountry)->name;
                                        @endphp
                                        @if($latestEvent->audience_country == 1000)
                                            <div class="info-box">
                                                <i class="fi fi-rr-square-info"></i>
                                                Open to all members
                                            </div>
                                        @elseif($aud_country)
                                            <div class="info-box">
                                                @if(cn($latestEvent,'audienceCountry'))
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($latestEvent,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    {{cn($latestEvent,'audienceCountry.name')}} members only
                                                @endif
                                            </div>
                                        @endif
                                        {{-- <div class="speakers">
                                            @php
                                                $hasSpeakersContent = $latestEvent->speakers && $latestEvent->speakers->isNotEmpty();
                                            @endphp
                                            @if($hasSpeakersContent)
                                                <div class="speaker-box">
                                                    @foreach($latestEvent->speakers as $speaker)
                                                    <div class="item drop-pop">
                                                        @if($speaker->photo)
                                                            <img src="{{ tmp_aws_media($speaker->photo) }}" class="img-fluid" alt="Speaker">
                                                        @else
                                                            <div class="name-text">
                                                                {{
                                                                    collect(explode(' ', $speaker->name))
                                                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                                        ->take(2)
                                                                        ->implode('')
                                                                }}
                                                            </div>
                                                        @endif
                                                        <div class="drop-popup">
                                                            <div class="bold-line-sm">{{ $speaker->name }}</div>
                                                            <div class="light-text">{{ $speaker->designation }}</div>
                                                            <div class="light-text">{{ $speaker->university }}</div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="row g-0">
                                <!-- Col 1: Event info -->
                                <div class="col-lg-3 feat-col feat-col-first">
                                    <div class="event-details">
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-calendar"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Date </div>
                                                @php
                                                    $eventStartDate = \Carbon\Carbon::parse($latestEvent->start_date);
                                                    $eventEndDate = \Carbon\Carbon::parse($latestEvent->end_date);
                                                @endphp
                                                <span class="bold-line-sm">
                                                    {{ $eventStartDate->format('d M Y') }}
                                                </span>
                                                <span class="gen-badge ms-2">{{ $eventStartDate->format('l') }}</span>
                                            </div>
                                        </div>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Time &amp; Duration </div>
                                                <span class="bold-line-sm">
                                                    @php
                                                        $tz = event_timezone($latestEvent->time_zone);
                                                        $now = \Carbon\Carbon::now($tz);
                                                        $startDateTime =event_session_start($latestEvent);
                                                        $endDateTime = event_session_end($latestEvent);
                                                        $isEnded = $now->greaterThan($endDateTime);
                                                        $duration = $startDateTime->diff($endDateTime);
                                                    @endphp

                                                    {{ $startDateTime->copy()->setTimezone($memberTz)->format('h:i A') }}
                                                    –
                                                    {{ $endDateTime->copy()->setTimezone($memberTz)->format('h:i A') }}
                                                    @if($duration->days || $duration->h || $duration->i)
                                                    <br>
                                                        @if($duration->days)
                                                            {{ $duration->days }}d
                                                        @endif

                                                        @if($duration->h)
                                                            {{ $duration->h }}h
                                                        @endif

                                                        @if($duration->i)
                                                            {{ $duration->i }}m
                                                        @endif
                                                    @endif

                                                </span>
                                                @if($isEnded)
                                                    <span class="gen-badge red ms-2">
                                                        Expired
                                                    </span>
                                                @else
                                                    {{-- @php
                                                        $duration = $startDateTime->diff($endDateTime);
                                                        $hours = $duration->h;
                                                        $minutes = $duration->i;
                                                    @endphp

                                                    @if($hours > 0 || $minutes > 0)
                                                        <span class="gen-badge red ms-2">
                                                            @if($hours > 0)
                                                                {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                                                            @endif
                                                            @if($minutes > 0)
                                                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                                                            @endif
                                                        </span>
                                                    @endif --}}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @php
                                            $isOnline = $latestEvent->session_format == 'online';
                                            $isInPerson = $latestEvent->session_format == 'in_person';
                                        @endphp
                                        @if($isOnline || $isInPerson)
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                @if($isOnline)
                                                    <i class="fi fi-rr-video-camera-alt"></i>
                                                @else
                                                    <i class="fi fi-rr-marker"></i>
                                                @endif
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Event Format </div>
                                                <span class="bold-line-sm">
                                                    {{ $isOnline ? 'Online' : 'In Person' }}
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                        {{-- @if($latestEvent->venue_name || $latestEvent->venue_city || $latestEvent->venue_address)
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-marker"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Venue </div>
                                                @if($latestEvent->venue_name)
                                                    <span class="bold-line-sm">{{ $latestEvent->venue_name }}</span>
                                                    @if($latestEvent->venue_city || $latestEvent->venue_address)
                                                        <br>
                                                    @endif
                                                @endif
                                                @php
                                                    $addressParts = array_filter([$latestEvent->venue_city, $latestEvent->venue_address]);
                                                    $addressString = implode(', ', $addressParts);
                                                @endphp

                                                @if($addressString)
                                                    <span class="light-text">{{ $addressString }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @endif --}}
                                        @if(!empty($latestEvent->registration_deadline))
                                            @php
                                                $deadlineDate = event_registration_deadline($latestEvent);
                                                $daysLeft = event_registration_days_left($latestEvent);
                                            @endphp
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Registration Closes </div>
                                                <span class="bold-line-sm">
                                                    {{ $deadlineDate->copy()->setTimezone($memberTz)->format('d M Y, h:i A') }}
                                                    @if($daysLeft > 0)
                                                        <div class="text-success">{{ $daysLeft }} days left</div>
                                                    @elseif($daysLeft == 0)
                                                        <div class="text-warning">Last day</div>
                                                    @else
                                                        <div class="gen-badge closed">Closed</div>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <!-- Col 2: Event details -->
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @if($latestEvent->audiences && $latestEvent->audiences->isNotEmpty())
                                        @php
                                            $audienceList = [
                                                1 => 'Student',
                                                2 => 'PhD Applicant',
                                                3 => 'PhD Candidate',
                                                4 => 'Post Doctoral Researcher',
                                                5 => 'Academic Faculty',
                                                6 => 'Research Professional',
                                            ];
                                            $selectedAudienceIds = $latestEvent->audiences
                                                ->pluck('audience')
                                                ->map(fn ($id) => (int) $id)
                                                ->unique()
                                                ->all();
                                            $isAllAudience = empty(array_diff(array_keys($audienceList), $selectedAudienceIds));
                                        @endphp
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Suitable for </div>
                                                <div class="bold-line-sm">
                                                    @if($isAllAudience)
                                                        All Members
                                                    @else
                                                        {{
                                                            collect($selectedAudienceIds)
                                                                ->map(fn ($id) => $audienceList[$id] ?? '')
                                                                ->filter()
                                                                ->implode(', ')
                                                        }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @if($latestEvent->level)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-stats"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Level </div>
                                                    <div class="bold-line-sm">
                                                        @if($latestEvent->level == 'beginner')
                                                            Beginner
                                                        @elseif($latestEvent->level == 'intermediate')
                                                            Intermediate
                                                        @elseif($latestEvent->level == 'advanced')
                                                            Advanced
                                                        @elseif($latestEvent->level == 'all_levels')
                                                            All Levels
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-3 feat-col">
                                    <div class="event-details">
                                        @php
                                            $isCompletion = $latestEvent->certificate_completion;
                                            $isParticipation = $latestEvent->certificate_participation;
                                        @endphp
                                        @if($isCompletion == 1 || $isParticipation == 1)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-diploma"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Certificate </div>
                                                    @if($isCompletion == 1)
                                                        <div class="bold-line-sm"> Completion</div>
                                                    @elseif($isParticipation == 1)
                                                        <div class="bold-line-sm"> Participation</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        {{-- @if($latestEvent->admission_currency && $latestEvent->admission_amount)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-ticket"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Admission Fees </div>
                                                    <div class="bold-line-sm">{{ getCurrencyLabel($latestEvent->admission_currency ?? '') }} {{ number_format($latestEvent->admission_amount ?? 0) }}</div>
                                                </div>
                                            </div>
                                        @endif --}}
                                        @if($latestEvent->host_member_id || $latestEvent->host_company_id)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    @if(!empty($latestEvent->host_member_id))
                                                        @php
                                                            $host_photo = optional($latestEvent->hostMember)->profile_photo ?? '';
                                                        @endphp
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @elseif(!empty($latestEvent->host_company_id))
                                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Host </div>
                                                    <div class="bold-line-sm">
                                                        @if($latestEvent->host_member_id)
                                                            {{ optional($latestEvent->hostMember)->first_name }}
                                                            {{ optional($latestEvent->hostMember)->last_name }}

                                                        @elseif($latestEvent->host_company_id)
                                                            {{ optional($latestEvent->hostCompany)->name }}
                                                        @endif
                                                    </div>
                                                    @if($latestEvent->host_member_id)
                                                        <div class="flex-label">{{ optional($latestEvent->hostMember)->designation }}</div>
                                                        <div class="flex-label">{{ optional($latestEvent->hostMember)->university }}, {{ optional(optional($latestEvent->hostMember)->instituteCountry)->name ?? ''  }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Footer bar -->
                        <div class="feat-footer">
                            <div class="row align-items-center g-2">
                                <div class="col-auto">
                                    <div class="flex-box big">
                                        {{-- <div class="flex-icon"> --}}
                                            {{-- <i class="fi fi-rr-home"></i> --}}
                                            <img src="{{ asset('/web/images/ra-square-logo-blue.png') }}" height="32" alt="">
                                        {{-- </div> --}}
                                        <div class="flex-info">
                                            <div class="flex-label">Event By</div>
                                            <div class="bold-line-sm">
                                                {{ $latestEvent->event_by ?: 'Research Café' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $hasEventBooked = false;
                                    if (!empty($cafeUser?->id) && !empty($latestEvent->id)) {
                                        $hasEventBooked = \DB::table('seat_reservation_memberships')
                                            ->where('event_id', $latestEvent->id)
                                            ->where('member_id', $cafeUser->id)
                                            ->exists();
                                    }
                                    $isEventCreator = !empty($cafeUser?->id)
                                        && !empty($latestEvent->host_member_id)
                                        && (int) $latestEvent->host_member_id === (int) $cafeUser->id;
                                @endphp
                                @if($isEventCreator)
                                    <div class="col d-flex justify-content-end align-items-center gap-3">
                                        <span class="gen-badge gray">You're the Host</span>
                                    </div>
                                @elseif(!$hasEventBooked)
                                    @php
                                        $totalReg = $latestEvent->event_reg_members_count ?? 0;
                                        $maxCapacity = (int) ($latestEvent->capacity ?? 0);
                                        $remaining = max($maxCapacity - $totalReg, 0); // never negative
                                        $isFull = $maxCapacity > 0 && $remaining === 0;

                                        // percentage booked
                                        $percentBooked = $maxCapacity > 0 ? ($totalReg / $maxCapacity) * 100 : 0;

                                        // show warning when 80%+ booked (20% left)
                                        $showLimited = $percentBooked >= 80;

                                        // Registration deadline check
                                        $registrationClosed = is_event_registration_closed($latestEvent);
                                        $isClosed = $registrationClosed;
                                        // No registration deadline: close booking once the session is live (member timezone)
                                        if (!$isClosed && !event_registration_deadline($latestEvent)) {
                                            $memberNow = \Carbon\Carbon::now($memberTz);
                                            $eventStartAt = event_session_start($latestEvent);
                                            if ($eventStartAt) {
                                                $eventStartMember = $eventStartAt->copy()->setTimezone($memberTz);
                                                if ($memberNow->greaterThanOrEqualTo($eventStartMember)) {
                                                    $isClosed = true;
                                                }
                                            }
                                        }

                                    @endphp

                                    <div class="col d-flex justify-content-end align-items-center gap-3">
                                        @if($maxCapacity > 0)
                                        <span class="gen-badge {{ $isFull ? 'gray' : 'red' }} for-seats">
                                            <i class="fi fi-rr-ticket"></i>
                                            @if($isFull)
                                                Full · Seats Available {{ $maxCapacity }}
                                            @else
                                                {{-- @if($showLimited) --}}
                                                    {{-- {{ $remaining }} Seats remaining --}}
                                                {{-- @endif --}}
                                                Seats Available {{ $maxCapacity }}
                                            @endif
                                        </span>
                                        @endif
                                        {{-- <span class="gen-badge">Live Q&amp;A</span> --}}

                                        {{-- <a href="{{ $isFull ? 'javascript:void(0)' : url('reserve-a-seat-new') . '/' . $latestEvent->id }}">
                                            <button class="btn-rc btn-rc-primary {{ $isFull ? 'pointer-events-none opacity-50' : '' }}">
                                                {{ $isFull ? 'Reserve Closed' : 'Reserve a Seat' }}
                                            </button>
                                        </a> --}}

                                        @php
                                            $eventReserveUrl = ($isClosed || $isFull) ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestEvent->id);
                                            $eventIsInPerson = ($latestEvent->session_format === 'in_person');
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
                                            $eventUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                            $eventAudienceIds = ($latestEvent->audiences && $latestEvent->audiences->isNotEmpty())
                                                ? $latestEvent->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                : [];
                                            $eventAudienceMatches = empty($eventAudienceIds) || in_array($eventUserLevel, $eventAudienceIds, true);
                                            $eventAudienceLabel = empty($eventAudienceIds)
                                                ? 'all'
                                                : collect($eventAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                            $eventCurrentLevelLabel = $reserveLevelMap[$eventUserLevel] ?? 'Not specified';
                                            $eventCountryId = (int) ($latestEvent->audience_country ?? 0);
                                            $eventIsOpenToAllLocations = $eventCountryId == 1000;
                                            $eventCountryLabel = $eventIsOpenToAllLocations
                                                ? 'all locations'
                                                : (optional($latestEvent->audienceCountry)->name ?? 'the event location');
                                            $eventCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                            // audience_country = 1000 → open to all locations (no location warning)
                                            $eventLocationMatches = $eventIsOpenToAllLocations
                                                || (
                                                    !empty($cafeUser?->present_location)
                                                    && $eventCountryId > 0
                                                    && (int) $cafeUser->present_location === $eventCountryId
                                                );
                                            // Audience applies to online + in-person; location only for in-person
                                                $eventNeedsValidationGate = !$eventAudienceMatches || ($eventIsInPerson && !$eventLocationMatches);
                                        @endphp
                                        <a href="{{ $eventNeedsValidationGate ? 'javascript:void(0)' : $eventReserveUrl }}"
                                           @if(!$isClosed && !$isFull && $eventNeedsValidationGate)
                                               class="js-reserve-seat-location-check"
                                               data-reserve-url="{{ url('reserve-a-seat-new/'.$latestEvent->id) }}"
                                               data-audience-match="{{ $eventAudienceMatches ? '1' : '0' }}"
                                               data-location-match="{{ $eventLocationMatches ? '1' : '0' }}"
                                               data-item-label="event"
                                               data-event-country="{{ $eventCountryLabel }}"
                                               data-event-audience="{{ $eventAudienceLabel }}"
                                               data-current-level="{{ $eventCurrentLevelLabel }}"
                                               data-current-location="{{ $eventCurrentLocationLabel }}"
                                               data-event-location="{{ $eventCountryLabel }}"
                                           @endif
                                        >
                                            <button class="btn-rc btn-rc-primary {{ ($isClosed || $isFull) ? 'pointer-events-none opacity-50' : '' }}">
                                                {{ ($isClosed || $isFull) ? 'Registration Closed' : 'Reserve a Seat' }}
                                            </button>
                                        </a>
                                    </div>
                                @else
                                    <div class="col d-flex justify-content-end align-items-center gap-3">
                                        <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="Go to My Booking">
                                            <span class="gen-badge gray"> You are already registered </span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="featured-bottomline"></div>
                    </div>
                @endif
                <!-- Upcoming Events -->
                @if($upcomingEvents->count() > 0)
                <div class="upcoming-section event mb-4">
                    <div class="row g-3">
                        <!-- Card 1 -->
                        @forelse($upcomingEvents->take(3) as $event)
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100">
                                    <div class="card-thumb">
                                        @php $bannerUrl = !empty($event->banner) ? tmp_aws_media($event->banner) : ''; @endphp
                                        <div class="thumb-bg {{ empty($bannerUrl) ? 'no-banner' : '' }}">
                                            @if(!empty($bannerUrl))
                                                <img src="{{ $bannerUrl }}" class="img-fluid" alt="">
                                            @endif
                                        </div>
                                        {{-- <div class="thumb-bg">
                                            <img src="{{ $bannerUrl ?: asset('web/images/event_bg.jfif') }}" class="img-fluid" alt="">
                                        </div> --}}
                                        <div class="thumb-overlay"></div>
                                        @php
                                            $tz = event_timezone($event->time_zone);
                                            $now = \Carbon\Carbon::now($tz);
                                            $startDateTime = event_session_start($event);
                                            $endDateTime = event_session_end($event);
                                            if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                                $endDateTime->addDay(); // handle overnight event
                                            }
                                            $isEnded = $now->greaterThan($endDateTime);

                                            $isFree = $event->admission_type === 'free';
                                            $amount = $event->admission_amount;
                                            $formattedAmount = fmod($amount, 1) == 0
                                                ? number_format($amount, 0)
                                                : number_format($amount, 2);

                                            $is_booked = false;
                                            $reserved = null;

                                            if (!empty($cafeUser?->id)) {
                                                $is_booked = \DB::table('seat_reservation_memberships')
                                                    ->where('event_id', $event->id)
                                                    ->where('member_id', $cafeUser->id)
                                                    ->exists();

                                                if ($is_booked) {
                                                    $reserved = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $event->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->first();
                                                }
                                            }
                                        @endphp
                                        <div class="date-badge">
                                            {{ $startDateTime->setTimezone($memberTz)->format('d M Y') }}
                                            <span class="date-badge-sub">{{ $startDateTime->setTimezone($memberTz)->format('D') }} · {{ $startDateTime->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->setTimezone($memberTz)->format('h:i A') }}</span>
                                        </div>
                                        
                                        {{-- <div class="thumb-format">
                                            @if($isOnline)
                                                <i class="fi fi-rr-computer"></i>
                                            @elseif($isInPerson)
                                                <i class="fi fi-rr-marker"></i>
                                            @endif
                                            {{ $isOnline ? 'Online' : 'In Person' }}
                                            @if($isInPerson)
                                                · {{ $event->venue_city }}, {{ optional($event->venueCountry)->name }}
                                            @endif
                                        </div> --}}
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <div class="gen-badge event mb-2">
                                                    Event
                                                </div>
                                                @php
                                                    $isOnline = $event->session_format == 'online';
                                                    $isInPerson = $event->session_format == 'in_person';
                                                @endphp
                                                {{-- <div class="thumb-format">
                                                    @if($isOnline)
                                                        <i class="fi fi-rr-computer"></i>
                                                    @elseif($isInPerson)
                                                        <i class="fi fi-rr-marker"></i>
                                                    @endif
                                                    {{ $isOnline ? 'Online' : 'In Person' }}
                                                </div> --}}
                                            </div>
                                            <div class="col-md-3 text-end">
                                                @if(!$isFree && !empty($amount))
                                                    <span class="gen-badge price">
                                                        {{ getCurrencyLabel($event->admission_currency) }}
                                                        {{ $formattedAmount }}
                                                    </span>
                                                @else
                                                    <span class="gen-badge price">Free</span>
                                                @endif
                                            </div>
                                        </div>
                                        <a href="{{ url('/event/details/'. $event->id) }}" class="title hov_clr">{{ $event->title }}</a>
                                        <div class="icon-text mb-2">
                                            <div class="d-flex">
                                                <div>
                                                    <div class="item"><i class="fi fi-rr-clock"></i><strong>Duration</strong>
        
                                                        @if($isEnded)
                                                            Expired
                                                        @else
                                                            @php
                                                                $duration = $startDateTime->diff($endDateTime);
                                                                $hours = $duration->h;
                                                                $minutes = $duration->i;
                                                                $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                                $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                                
                                                            @endphp
                                                             {{ $hourLabel . $minuteLabel }}
                                                            {{-- @if($duration->days || $duration->h || $duration->i)
                                                                (
                                                                @if($duration->days)
                                                                    {{ $duration->days }}d
                                                                @endif
        
                                                                @if($duration->h)
                                                                    {{ $duration->h }}h
                                                                @endif
        
                                                                @if($duration->i)
                                                                    {{ $duration->i }}m
                                                                @endif
                                                                )
                                                            @endif  --}}
                                                             
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="ms-auto">
                                                    <div class="item">
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-computer"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker"></i>
                                                        @endif
                                                        <strong>{{ $isOnline ? 'Online' : 'In Person' }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- @if($isInPerson)
                                                <div class="item"><i class="fi fi-rr-marker"></i><strong>Venue</strong>
                                                    {{ $event->venue_city }}, {{ optional($event->venueCountry)->name }}
                                                </div>
                                            @endif --}}
                                            @if(!empty($event->registration_deadline) && !$is_booked)
                                                @php
                                                    $deadlineDate = event_registration_deadline($event);
                                                @endphp
                                                <div class="item">
                                                    <i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes
                                                    {{ $deadlineDate->copy()->setTimezone($memberTz)->format('d M Y') }}
                                                </div>
                                            @elseif($reserved)
                                                <div class="item"><i class="fi fi-rr-check"></i><strong style="    color: var(--primary); font-weight: 500;">Registration Confirmed</strong></div> 
                                            @endif
                                        </div>
                                        <div class="card-footer">
                                            @if(!empty($event->host_company_id) || !empty($event->host_member_id))
                                            <div class="flex-box host-box drop-pop">
                                                <div class="flex-icon">
                                                    @php
                                                        $host_photo = optional($event->hostMember)->profile_photo ?? '';
                                                    @endphp
                                                    @if($event->host_type === 'member')
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @endif
                                                    @if($event->host_type === 'company')
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Host</div>
                                                    <span class="bold-line-sm">
                                                        @if($event->host_member_id)
                                                            {{ optional($event->hostMember)->first_name }}
                                                            {{ optional($event->hostMember)->last_name }}

                                                        @elseif($event->host_company_id)
                                                            {{ optional($event->hostCompany)->name }}
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="drop-popup">
                                                    <div class="bold-line-sm">
                                                        @if($event->host_member_id)
                                                            {{ optional($event->hostMember)->first_name }}
                                                            {{ optional($event->hostMember)->last_name }}
                                                        @else
                                                            {{ optional($event->hostCompany)->name }}
                                                        @endif
                                                    </div>
                                                    @if($event->host_member_id)
                                                        <div class="light-text">{{ optional($event->hostMember)->designation }}</div>
                                                        <div class="light-text">{{ optional($event->hostMember)->university }}</div>
                                                        <div class="light-text">{{ optional(optional($event->hostMember)->instituteCountry)->name }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                            @if($event->speakers && count($event->speakers) > 0)
                                                <div class="speakers">
                                                    {{-- <div class="speaker">
                                                        <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                                    </div>
                                                    <div class="speaker">
                                                        <i class="fi fi-rr-user" data-tooltip="Speaker name"></i>
                                                    </div> --}}
                                                    @foreach($event->speakers as $spk)
                                                        @if(!empty($spk->photo))
                                                            <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="{{ $spk->name }}">
                                                        @else
                                                           <i class="fi fi-rr-user" data-tooltip="{{ $spk->name }}"></i>
                                                        @endif
                                                        {{-- @php
                                                            $nameParts = explode(' ', trim($spk->name));
                                                            $first = strtoupper(substr($nameParts[0], 0, 1));
                                                            $last = count($nameParts) > 1
                                                                ? strtoupper(substr(end($nameParts), 0, 1))
                                                                : '';
                                                            $initials = $first . $last;
                                                        @endphp --}}
                                                        {{-- <div class="speaker">
                                                            <span class="speaker-initial" data-tooltip="{{ $spk->name }}">
                                                                {{ $initials }}
                                                            </span>
                                                        </div> --}}
                                                    @endforeach
                                                    {{-- <div class="speaker">
                                                        <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker name">
                                                    </div> --}}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                    </div>
                </div>
                @endif
                <!-- Upcoming Workshop -->

                <div class="upcoming-section workshop mb-4">
                    @if($latestWorkshop || $upcomingWorkshop->count() > 0)
                        <div class="row">
                            <div class="col-md-10 pe-0">
                                <div class="sec-label">Research Skill Development — Workshops</div>
                            </div>
                            @if($upcomingWorkshop->count() > 3)
                                <div class="col-md-2">
                                    <a href="{{ url('/all-workshop') }}" class="view-all">
                                        View All
                                        <span class="count">{{ $upcomingWorkshop->count() + ($latestWorkshop ? 1 : 0) }}</span>
                                        <i class="fi fi-rr-angle-small-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                    <!-- Workshop Strip -->
                    @if($latestWorkshop)
                        <div class="featured-work-course mb-4 workshop">
                            @php
                                $workshopBannerUrl = !empty($latestWorkshop->banner)
                                    ? tmp_aws_media($latestWorkshop->banner)
                                    : '';
                                $workshopBannerUrl = $workshopBannerUrl ?: asset('web/images/workshop_bg.jfif');
                            @endphp
                            <div class="featured-banner {{ empty($workshopBannerUrl) ? ' no-banner' : '' }}">
                                {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                                @if(!empty($workshopBannerUrl))
                                    <img src="{{ $workshopBannerUrl }}" alt="">
                                @endif
                            </div>
                            @php
                                $tz = event_timezone($latestWorkshop->time_zone);
                                $now = \Carbon\Carbon::now($tz);
                                $startDateTime = event_session_start($latestWorkshop);
                                $endDateTime = event_session_end($latestWorkshop);
                                if ($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                    $endDateTime->addDay(); // handle overnight event
                                } 
                                 
                                //$duration = $startDateTime->diff($endDateTime); 

                                $formats = [
                                    'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                    'in_person' => ['icon' => 'fi fi-rr-user', 'label' => 'In Person'],
                                ];

                                $format = $formats[$latestWorkshop->session_format] ?? null;

                                $city = $latestWorkshop->venue_city;
                                $country = optional($latestWorkshop->venueCountry)->name;

                                $aud_country = optional($latestWorkshop->audienceCountry)->name;

                                $isFree = $latestWorkshop->admission_type === 'free';

                                $amount = $latestWorkshop->admission_amount;
                                $formattedAmount = fmod($amount, 1) == 0
                                    ? number_format($amount, 0)
                                    : number_format($amount, 2);


                            @endphp
                            <div class="featured-header">
                                <div class="row align-items-center g-2">
                                    <div class="col">
                                        
                                    </div>
                                    <div class="col-auto">
                                        {{-- <span class="gen-badge feat-badge">Featured Workshop</span> --}}
                                        <span class="gen-badge price-badge ms-2">
                                            <span>@if(!$isFree && !empty($amount)) {{ getCurrencyLabel($latestWorkshop->admission_currency) }} {{ $formattedAmount  }}@else Free @endif</span>
                                            <span>Workshop</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-body">
                                <div class="top">
                                    <div class="row">
                                        <div class="col align-content-center">
                                            <div class="bold-line">
                                                <a href="{{ url('/event/details/'.$latestWorkshop->id) }}" class="title hov_clr">{{ $latestWorkshop->title }}</a>
                                            </div>
                                            {{-- <p class="mb-0">{{ $latestWorkshop->summary }}</p> --}}
                                        </div>
                                        <div class="col-auto align-content-center">
                                            @if($latestWorkshop->audience_country == 1000)
                                                <div class="info-box">
                                                    <i class="fi fi-rr-square-info"></i>
                                                    Open to all members
                                                </div>
                                            @elseif($aud_country)
                                                <div class="info-box">
                                                    @if(cn($latestWorkshop,'audienceCountry'))
                                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($latestWorkshop,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                        {{cn($latestWorkshop,'audienceCountry.name')}} members only
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-0">
                                    <div class="col-lg-3 feat-col feat-col-first">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-calendar"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Date </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime->setTimezone($memberTz)->format('d M Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-clock"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Time &amp; Duration </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime->copy()->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->copy()->setTimezone($memberTz)->format('h:i A') }}
                   
                                                        @php
                                                            $duration = $startDateTime->diff($endDateTime);
                                                            $hours = $duration->h;
                                                            $minutes = $duration->i;
                                                            $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                            $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                        @endphp

                                                        <br> {{ $hourLabel . $minuteLabel }}
                                                         
                                                        
                                                        {{-- @if($duration->days || $duration->h || $duration->i)
                                                            &middot;
                                                            @if($duration->days)
                                                                {{ $duration->days }}d
                                                            @endif

                                                            @if($duration->h)
                                                                {{ $duration->h }}h
                                                            @endif

                                                            @if($duration->i)
                                                                {{ $duration->i }}m
                                                            @endif

                                                        @endif --}}
                                                        
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="{{ $format['icon'] }}"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Session Format </div>
                                                    <span class="bold-line-sm">
                                                        {{ $format['label'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            @php
                                                $deadline = event_registration_deadline($latestWorkshop);
                                                $workDaysLeft = event_registration_days_left($latestWorkshop);
                                            @endphp
                                            @if($deadline)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-clock"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Registration Closes </div>
                                                    <span class="bold-line-sm">
                                                        {{ $deadline->copy()->setTimezone($memberTz)->format('d M Y, g:i A') }}
                                                        @if($workDaysLeft > 0)
                                                            <div class="text-success">{{ $workDaysLeft }} days left</div>
                                                        @elseif($workDaysLeft == 0)
                                                            <div class="text-warning">Last day</div>
                                                        @else
                                                            <div class="gen-badge closed">Closed</div>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            @php
                                                $hostName = null;
                                                $hostType = null;
                                                $hostUni = null;

                                                if ($latestWorkshop->host_type === 'member' && !empty($latestWorkshop->host_member_id)) {
                                                    $hostName = trim(($latestWorkshop->hostMember->first_name ?? '') . ' ' . ($latestWorkshop->hostMember->last_name ?? ''));
                                                    $hostType = 'Member';
                                                    $hostUni = $latestWorkshop->hostMember->university;
                                                } elseif ($latestWorkshop->host_type === 'company' && !empty($latestWorkshop->host_company_id)) {
                                                    $hostName = $latestWorkshop->hostCompany->name ?? '';
                                                    $hostType = 'Organisation';
                                                    $hostUni = '';
                                                }
                                            @endphp

                                            @if($hostName != null)
                                            <div class="flex-box">
                                                @php
                                                    $host_photo = optional($latestWorkshop->hostMember)->profile_photo ?? '';
                                                @endphp
                                                <div class="flex-icon">
                                                    @if($latestWorkshop->host_type === 'member')
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @endif
                                                    @if($latestWorkshop->host_type === 'company')
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Trainer </div>
                                                    <div class="bold-line-sm">{{ $hostName }}</div>
                                                    @if(!empty($latestWorkshop->host_member_id))
                                                        @php
                                                            $hostCountry = optional(optional($latestWorkshop->hostMember)->instituteCountry)->name;
                                                        @endphp
                                                        @if(!empty(optional($latestWorkshop->hostMember)->designation))
                                                            <div class="flex-label">{{ optional($latestWorkshop->hostMember)->designation }}</div>
                                                        @endif
                                                        @if(!empty($hostUni) || !empty($hostCountry))
                                                            <div class="flex-label">
                                                                @if(!empty($hostUni) && !empty($hostCountry))
                                                                    {{ $hostUni }},<br><span class="d-block">{{ $hostCountry }}</span>
                                                                @elseif(!empty($hostUni))
                                                                    {{ $hostUni }}
                                                                @else
                                                                    {{ $hostCountry }}
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="col-last text-end">
                                            @php
                                                $capacity = (int) ($latestWorkshop->capacity ?? 0);
                                                $totalRegMembers = (int) ($latestWorkshop->event_reg_members_count ?? 0);
                                                $seatsLeft = max($capacity - $totalRegMembers, 0);
                                                $remainingPercentage = $capacity > 0
                                                        ? ($seatsLeft / $capacity) * 100
                                                        : 0;
                                                // Registration deadline check
                                                $registrationClosed = is_event_registration_closed($latestWorkshop);
                                                $isClosed = $registrationClosed;
                                                // No registration deadline: close booking once the session is live (member timezone)
                                                if (!$isClosed && !event_registration_deadline($latestWorkshop) && $startDateTime) {
                                                    $memberNow = \Carbon\Carbon::now($memberTz);
                                                    $sessionStartMember = $startDateTime->copy()->setTimezone($memberTz);
                                                    if ($memberNow->greaterThanOrEqualTo($sessionStartMember)) {
                                                        $isClosed = true;
                                                    }
                                                }
                                                $isFull = $capacity > 0 && $seatsLeft === 0;

                                                $hastWorkshopBooked = false;
                                                if (!empty($cafeUser?->id) && !empty($latestWorkshop->id)) {
                                                    $hastWorkshopBooked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $latestWorkshop->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();
                                                }
                                                $isWorkshopCreator = !empty($cafeUser?->id)
                                                    && !empty($latestWorkshop->host_member_id)
                                                    && (int) $latestWorkshop->host_member_id === (int) $cafeUser->id;
                                            @endphp
                                            <div class="d-flex mb-1">
                                                @if($capacity > 0 && $seatsLeft == 0)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        Fully booked
                                                    </span>
                                                @elseif($capacity > 0 && $remainingPercentage < 20)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        {{ $seatsLeft }} Seats remaining
                                                    </span>
                                                @endif
                                            </div>
                                            @if($capacity > 0)
                                            <div class="d-flex mb-1">
                                                <span class="max-participant ms-2">
                                                    <i class="fi fi-rr-ticket me-1"></i>
                                                    Seats Available {{ $capacity }}
                                                </span>
                                            </div>
                                            @endif
                                            @if($isWorkshopCreator)
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <span class="gen-badge gray">You're the Tutor</span>
                                                </div>
                                            @elseif(!$hastWorkshopBooked)
                                            @php
                                                $workshopReserveUrl = ($isClosed || $isFull) ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestWorkshop->id);
                                                $workshopIsInPerson = ($latestWorkshop->session_format === 'in_person');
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
                                                $workshopUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                                $workshopAudienceIds = ($latestWorkshop->audiences && $latestWorkshop->audiences->isNotEmpty())
                                                    ? $latestWorkshop->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                    : [];
                                                $workshopAudienceMatches = empty($workshopAudienceIds) || in_array($workshopUserLevel, $workshopAudienceIds, true);
                                                $workshopAudienceLabel = empty($workshopAudienceIds)
                                                    ? 'all'
                                                    : collect($workshopAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                                $workshopCurrentLevelLabel = $reserveLevelMap[$workshopUserLevel] ?? 'Not specified';
                                                $workshopCountryId = (int) ($latestWorkshop->audience_country ?? 0);
                                                $workshopIsOpenToAllLocations = $workshopCountryId == 1000;
                                                $workshopCountryLabel = $workshopIsOpenToAllLocations
                                                    ? 'all locations'
                                                    : (optional($latestWorkshop->audienceCountry)->name ?? 'the event location');
                                                $workshopCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                                // audience_country = 1000 → open to all locations (no location warning)
                                                $workshopLocationMatches = $workshopIsOpenToAllLocations
                                                    || (
                                                        !empty($cafeUser?->present_location)
                                                        && $workshopCountryId > 0
                                                        && (int) $cafeUser->present_location === $workshopCountryId
                                                    );
                                                // Audience applies to online + in-person; location only for in-person
                                                $workshopNeedsValidationGate = !$workshopAudienceMatches || ($workshopIsInPerson && !$workshopLocationMatches);
                                            @endphp
                                            <a href="{{ $workshopNeedsValidationGate ? 'javascript:void(0)' : $workshopReserveUrl }}"
                                               @if(!$isClosed && !$isFull && $workshopNeedsValidationGate)
                                                   class="js-reserve-seat-location-check"
                                                   data-reserve-url="{{ url('reserve-a-seat-new/'.$latestWorkshop->id) }}"
                                                   data-audience-match="{{ $workshopAudienceMatches ? '1' : '0' }}"
                                                   data-location-match="{{ $workshopLocationMatches ? '1' : '0' }}"
                                                   data-item-label="workshop"
                                                   data-event-country="{{ $workshopCountryLabel }}"
                                                   data-event-audience="{{ $workshopAudienceLabel }}"
                                                   data-current-level="{{ $workshopCurrentLevelLabel }}"
                                                   data-current-location="{{ $workshopCurrentLocationLabel }}"
                                                   data-event-location="{{ $workshopCountryLabel }}"
                                               @endif
                                            >
                                                <button class="btn-rc btn-rc-primary {{ ($isClosed || $isFull) ? 'pointer-events-none opacity-50' : '' }}">{{ ($isClosed || $isFull) ? 'Registration Closed' : 'Reserve a Seat' }}
                                                    @if(!$isClosed && !$isFull && !$isFree && !empty($amount))
                                                        —
                                                        {{ getCurrencyLabel($latestWorkshop->admission_currency) }}
                                                        {{ $formattedAmount }}
                                                    @endif
                                                </button>
                                            </a>
                                            @else
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="Go to My Booking">
                                                        <span class="gen-badge gray"> You are already registered </span>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                     @if($upcomingWorkshop->count() > 0)
                        <div class="row g-3 mb-4">
                            <!-- Card 1 -->
                            @forelse($upcomingWorkshop->take(3) as $workshop)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-thumb">
                                            @php $bannerUrl = !empty($workshop->banner) ? tmp_aws_media($workshop->banner) : ''; @endphp
                                            <div class="thumb-bg {{ empty($bannerUrl) ? 'no-banner' : '' }}">
                                                @if(!empty($bannerUrl))
                                                    <img src="{{ $bannerUrl }}" class="img-fluid" alt="">
                                                @endif
                                            </div>
                                            {{-- <div class="thumb-bg">
                                                <img src="{{ $bannerUrl ?: asset('web/images/workshop_bg.jfif') }}" class="img-fluid" alt="">
                                            </div> --}}
                                            <div class="thumb-overlay"></div>
                                            @php
                                                $tz = event_timezone($workshop->time_zone);
                                                $now = \Carbon\Carbon::now($tz);
                                                $startDateTime = event_session_start($workshop);
                                                $endDateTime = event_session_end($workshop);
                                                if($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                                    $endDateTime->addDay(); // handle overnight event
                                                }
                                                $isEnded = $now->greaterThan($endDateTime);

                                                $isOnline = $workshop->session_format == 'online';
                                                $isInPerson = $workshop->session_format == 'in_person';

                                                $isFree = $workshop->admission_type === 'free';
                                                $amount = $workshop->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                $regDeadline = event_registration_deadline($workshop);

                                                $is_booked = false;
                                                $reserved = null;

                                                if (!empty($cafeUser?->id)) {
                                                    $is_booked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $workshop->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();

                                                    if ($is_booked) {
                                                        $reserved = \DB::table('seat_reservation_memberships')
                                                            ->where('event_id', $workshop->id)
                                                            ->where('member_id', $cafeUser->id)
                                                            ->first();
                                                    }
                                                }
                                            @endphp
                                            <div class="date-badge">
                                                {{ $startDateTime->setTimezone($memberTz)->format('d M Y') }}
                                                <span class="date-badge-sub">{{ $startDateTime->setTimezone($memberTz)->format('D') }} · {{ $startDateTime->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->setTimezone($memberTz)->format('h:i A') }}</span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <div class="gen-badge workshop mb-2">
                                                        Workshop
                                                    </div>
                                                    {{-- <div class="thumb-format">
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-computer"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker"></i>
                                                        @endif
                                                        {{ $isOnline ? 'Online' : 'In Person' }}
                                                    </div> --}}
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    @if(!$isFree && !empty($amount))
                                                        <span class="gen-badge price">
                                                            {{ getCurrencyLabel($workshop->admission_currency) }} {{ $formattedAmount }}
                                                        </span>
                                                    @else
                                                        <span class="gen-badge price">Free</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <a href="{{ url('/event/details/'. $workshop->id) }}" class="title hov_clr d-block">{{ $workshop->title }}</a>
                                            <div class="icon-text mb-2">
                                                <div class="d-flex">
                                                    <div>
                                                        <div class="item"><i class="fi fi-rr-clock"></i><strong>Duration</strong>
                                                            @if($isEnded)
                                                                Expired
                                                            @else
                                                                @php
                                                                    $duration = $startDateTime->diff($endDateTime);
                                                                    $hours = $duration->h;
                                                                    $minutes = $duration->i;
                                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
        
                                                                @endphp
        
                                                                {{ $hourLabel . $minuteLabel }}
        
                                                                {{-- @if($duration->days || $duration->h || $duration->i)
                                                                    @if($duration->days)
                                                                        {{ $duration->days }}d
                                                                    @endif
        
                                                                    @if($duration->h)
                                                                        {{ $duration->h }}h
                                                                    @endif
        
                                                                    @if($duration->i)
                                                                        {{ $duration->i }}m
                                                                    @endif
        
                                                                @endif  --}}
                                                                
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="item">
                                                            @if($isOnline)
                                                                <i class="fi fi-rr-computer"></i>
                                                            @elseif($isInPerson)
                                                                <i class="fi fi-rr-marker"></i>
                                                            @endif
                                                            <strong>{{ $isOnline ? 'Online' : 'In Person' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- @if($isInPerson)
                                                    <div class="item"><i class="fi fi-rr-marker"></i><strong>Venue</strong>
                                                        {{ $workshop->venue_city }}, {{ optional($workshop->venueCountry)->name }}
                                                    </div>
                                                @endif --}}
                                                @if(!empty($regDeadline) && !$is_booked)
                                                    <div class="item"><i class="fi fi-rr-clock"></i><strong>Registration</strong> Closes {{ $regDeadline->copy()->setTimezone($memberTz)->format('d M Y') }}</div>
                                                @elseif($reserved)
                                                   <div class="item"><i class="fi fi-rr-check"></i><strong style="color: var(--success); font-weight: 500">Registration Confirmed</strong></div>
                                                @endif
                                            </div>
                                            <div class="card-footer">
                                                @php
                                                    $hostName = null;
                                                    $hostType = null;

                                                    if ($workshop->host_type === 'member' && !empty($workshop->host_member_id)) {
                                                        $hostName = trim(($workshop->hostMember->first_name ?? '') . ' ' . ($workshop->hostMember->last_name ?? ''));
                                                        $hostType = 'Member';
                                                    } elseif ($workshop->host_type === 'company' && !empty($workshop->host_company_id)) {
                                                        $hostName = $workshop->hostCompany->name ?? '';
                                                        $hostType = 'Organisation';
                                                    }
                                                @endphp
                                                @if(!empty($workshop->host_member_id) || !empty($workshop->host_company_id))
                                                <div class="flex-box host-box drop-pop">
                                                    <div class="flex-icon">
                                                        @php
                                                            $host_photo = optional($workshop->hostMember)->profile_photo ?? '';
                                                        @endphp
                                                        @if($workshop->host_type === 'member')
                                                            @if($host_photo)
                                                                <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                            @else
                                                                <i class="fi fi-rr-user"></i>
                                                            @endif
                                                        @endif
                                                        @if($workshop->host_type === 'company')
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Trainer</div>
                                                        <span class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </span>
                                                    </div>
                                                    <div class="drop-popup">
                                                        <div class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </div>
                                                        @if($workshop->host_member_id)
                                                            <div class="light-text">{{ optional($workshop->hostMember)->designation }}</div>
                                                            <div class="light-text">{{ optional($workshop->hostMember)->university }}</div>
                                                            <div class="light-text">{{ optional(optional($workshop->hostMember)->instituteCountry)->name }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif

                                                {{-- <div class="host-country">
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($workshop,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" data-tooltip="{{ cn($workshop, 'audienceCountry.name', '') }}" onerror="this.style.display='none';">
                                                </div> --}}
                                                {{-- @php
                                                    $hasSpeakers = $workshop->speakers && $workshop->speakers->isNotEmpty();
                                                @endphp
                                                @if($hasSpeakers)
                                                    <div class="speakers">
                                                        @foreach($workshop->speakers as $spk)
                                                            @if($spk->photo)
                                                                <div class="speaker">
                                                                    <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="{{ $spk->name}}">
                                                                </div>
                                                            @else
                                                                <div class="speaker">
                                                                    <i class="fi fi-rr-user" data-tooltip="{{ $spk->name}}"></i>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach 
                        </div>
                     @endif
                    <!-- Internship Strip -->
                    <div class="strip-area internship mb-4">
                        <div class="blob-indigo"></div>
                        <div class="blob-crimson"></div>
                        <div class="dot-grid"></div>
                        <div class="content">
                            <div class="top-row">
                                <div class="row align-items-start g-3">
                                    <div class="col left">
                                        <div class="eyebrow">Research Internship</div>
                                        <div class="title">3-Month Research Internship Programme</div>
                                        <p class="mb-0">Hands-on research experience led by PhD mentors — exclusively for Research Café Members. Build your academic portfolio and professional network in a structured, certificate-bearing programme.</p>
                                        <div class="d-flex mt-1">
                                            <span class="gen-badge me-2">✓ 3-month programme</span>
                                            <span class="gen-badge me-2">✓ PhD mentor-led</span>
                                            <span class="gen-badge">✓ Certificate of completion</span>
                                        </div>
                                    </div>
                                    <div class="col-auto right">
                                        <div class="d-flex">
                                            <span class="gen-badge red">Registered Members Only</span>
                                        </div>
                                        <button class="btn-rc btn-rc-primary">Coming Soon</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Upcoming Course -->
                <div class="upcoming-section course mb-4">
                    @if($latestCourse || $upcomingCourse->count() > 0)
                        <div class="row">
                            <div class="col-md-10 pe-0">
                                <div class="sec-label">Research Skill Development — Courses</div>
                            </div>
                            @if($upcomingCourse->count() > 3)
                                <div class="col-md-2">
                                    <a href="{{ url('/all-course') }}" class="view-all">
                                        View All
                                        <span class="count">{{ $upcomingCourse->count() + ($latestCourse ? 1 : 0) }}</span>
                                        <i class="fi fi-rr-angle-small-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                    <!-- Course Strip -->
                    @if($latestCourse)

                        <div class="featured-work-course mb-4 course">
                            @php
                                $courseBannerUrl = !empty($latestCourse->banner)
                                    ? tmp_aws_media($latestCourse->banner)
                                    : '';
                                $courseBannerUrl = $courseBannerUrl ?: asset('web/images/course_bg.jfif');
                            @endphp
                            <div class="featured-banner {{ empty($courseBannerUrl) ? ' no-banner' : '' }}">
                                {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                                @if(!empty($courseBannerUrl))
                                    <img src="{{ $courseBannerUrl }}" alt="">
                                @endif
                            </div>
                            @php
                                $tz = event_timezone($latestCourse->time_zone);
                                $now = \Carbon\Carbon::now($tz);
                                $startDateTime = event_session_start($latestCourse);
                                $endDateTime = event_session_end($latestCourse);
                                if($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                    $endDateTime->addDay(); // handle overnight event
                                } 

                                $formats = [
                                    'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                    'in_person' => ['icon' => 'fi fi-rr-user', 'label' => 'In Person'],
                                ];

                                $format = $formats[$latestCourse->session_format] ?? null;
                                $aud_country_course = optional($latestCourse->audienceCountry)->name;

                                $isFree = $latestCourse->admission_type === 'free';

                                $amount = $latestCourse->admission_amount;
                                $formattedAmount = fmod($amount, 1) == 0
                                    ? number_format($amount, 0)
                                    : number_format($amount, 2);

                            @endphp
                            <div class="featured-header">
                                <div class="row align-items-center g-2">
                                    <div class="col">
                                        
                                    </div>
                                    <div class="col-auto">
                                        {{-- <span class="gen-badge feat-badge">Featured Course</span> --}}
                                        <span class="gen-badge price-badge ms-2">
                                            <span>@if(!$isFree && !empty($amount)) {{ getCurrencyLabel($latestCourse->admission_currency) }} {{ $formattedAmount }} @else Free @endif</span>
                                            <span>Course</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-body">
                                <div class="top">
                                    <div class="row">
                                        <div class="col align-content-center">
                                            <div class="bold-line">
                                                <a href="{{ url('/event/details/'. $latestCourse->id) }}" class="title hov_clr">{{ $latestCourse->title }}</a>
                                            </div>
                                            {{-- <p class="mb-0">{{ $latestCourse->summary }}</p> --}}
                                        </div>
                                        <div class="col-auto align-content-center">
                                            @if($latestCourse->audience_country == 1000)
                                                <div class="info-box">
                                                    <i class="fi fi-rr-square-info"></i>
                                                    Open to all members
                                                </div>
                                            @elseif($aud_country_course)
                                                <div class="info-box">
                                                    @if(cn($latestCourse,'audienceCountry'))
                                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($latestCourse,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                        {{cn($latestCourse,'audienceCountry.name')}} members only
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-0">
                                    <div class="col-lg-3 feat-col feat-col-first">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-calendar"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Date </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime->setTimezone($memberTz)->format('d M Y')}}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="fi fi-rr-clock"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Time &amp; Duration </div>
                                                    <span class="bold-line-sm">
                                                        {{ $startDateTime->copy()->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->copy()->setTimezone($memberTz)->format('h:i A') }}

                                                        @php
                                                            $duration = $startDateTime->diff($endDateTime);
                                                            $hours = $duration->h;
                                                            $minutes = $duration->i;
                                                            $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                            $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';

                                                        @endphp
                                                       <br>{{ $hourLabel . $minuteLabel }} 
                                                         
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    <i class="{{ $format['icon'] }}"></i>
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Session Format </div>
                                                    <span class="bold-line-sm">
                                                        {{ $format['label'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            @php
                                                $deadline = event_registration_deadline($latestCourse);
                                                $courseDaysLeft = event_registration_days_left($latestCourse);
                                            @endphp

                                            @if(!empty($deadline))
                                                <div class="flex-box">
                                                    <div class="flex-icon">
                                                        <i class="fi fi-rr-clock"></i>
                                                    </div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Enrolment Closes </div>
                                                        <span class="bold-line-sm">
                                                            {{ $deadline->copy()->setTimezone($memberTz)->format('d M Y, h:i A') }}
                                                            @if($courseDaysLeft > 0)
                                                                <div class="text-success">{{ $courseDaysLeft }} days left</div>
                                                            @elseif($courseDaysLeft == 0)
                                                                <div class="text-warning">Last day</div>
                                                            @else
                                                                <div class="gen-badge closed">Closed</div>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="event-details">
                                            @php
                                                $hostName = null;
                                                $hostType = null;
                                                $hostUni = null;
                                                $hostCountry = null;

                                                if ($latestCourse->host_type === 'member' && !empty($latestCourse->host_member_id)) {
                                                    $hostName = trim(($latestCourse->hostMember->first_name ?? '') . ' ' . ($latestCourse->hostMember->last_name ?? ''));
                                                    $hostType = 'Member';
                                                    $hostUni = $latestCourse->hostMember->university;
                                                    $hostCountry = $latestCourse->hostMember->instituteCountry->name ?? '';
                                                } elseif ($latestCourse->host_type === 'company' && !empty($latestCourse->host_company_id)) {
                                                    $hostName = $latestCourse->hostCompany->name ?? '';
                                                    $hostType = 'Organisation';
                                                    $hostUni = '';
                                                    $hostCountry = '';
                                                }
                                            @endphp
                                            @if($hostName != null)
                                            <div class="flex-box">
                                                <div class="flex-icon">
                                                    @php
                                                        $host_photo = optional($latestCourse->hostMember)->profile_photo;
                                                    @endphp
                                                    @if($latestCourse->host_type === 'member')
                                                        @if($host_photo)
                                                            <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                        @else
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    @endif
                                                    @if($latestCourse->host_type === 'company')
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <div class="flex-label">Instructor </div>
                                                    <div class="bold-line-sm">{{ $hostName }}</div>
                                                    @if(!empty($latestCourse->host_member_id))
                                                        <div class="flex-label">{{ optional($latestCourse->hostMember)->designation }}</div>
                                                        <div class="flex-label">{{ $hostUni }}</div>
                                                        <div class="flex-label"> {{ optional(optional($latestCourse->hostMember)->instituteCountry)->name ?? '' }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-3 feat-col">
                                        <div class="col-last text-end">
                                            @php
                                                $capacity = (int) ($latestCourse->capacity ?? 0);
                                                $totalRegMembers = (int) ($latestCourse->event_reg_members_count ?? 0);
                                                $seatsLeft = max($capacity - $totalRegMembers, 0);
                                                $remainingPercentage = $capacity > 0
                                                            ? ($seatsLeft / $capacity) * 100
                                                            : 0;
                                                $isFree = $latestCourse->admission_type === 'free';

                                                $amount = $latestCourse->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                // Registration deadline check
                                                $registrationClosed = is_event_registration_closed($latestCourse);
                                                $isClosed = $registrationClosed;
                                                $isFull = $capacity > 0 && $seatsLeft === 0;

                                                $hasCourseBooked = false;
                                                if (!empty($cafeUser?->id) && !empty($latestCourse->id)) {
                                                    $hasCourseBooked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $latestCourse->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();
                                                }
                                                $isCourseCreator = !empty($cafeUser?->id)
                                                    && !empty($latestCourse->host_member_id)
                                                    && (int) $latestCourse->host_member_id === (int) $cafeUser->id;
                                            @endphp

                                            <div class="d-flex mb-1">
                                                @if($capacity > 0 && $seatsLeft == 0)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        Fully booked
                                                    </span>
                                                @elseif($capacity > 0 && $remainingPercentage < 20)
                                                    <span class="seats-left">
                                                        <i class="fi fi-rr-ticket me-1"></i>
                                                        {{ $seatsLeft }} Seats remaining
                                                    </span>
                                                @endif
                                            </div>

                                            @if($capacity > 0)
                                            <div class="d-flex mb-1">
                                                <span class="max-participant ms-2">
                                                    <i class="fi fi-rr-ticket me-1"></i>
                                                    Seats Available {{ $capacity }}
                                                </span>
                                            </div>
                                            @endif
                                            {{-- @if($isClosed) --}}
                                                {{-- <button class="btn-rc btn-rc-primary">Enroll Now</button> --}}
                                            @if($isCourseCreator)
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <span class="gen-badge gray">You're the Instructor</span>
                                                </div>
                                            @elseif(!$hasCourseBooked)
                                                @php
                                                    $courseReserveUrl = ($isClosed || $isFull) ? 'javascript:void(0)' : url('reserve-a-seat-new/'.$latestCourse->id);
                                                    $courseIsInPerson = ($latestCourse->session_format === 'in_person');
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
                                                    $courseUserLevel = (int) ($cafeUser?->current_level ?? 0);
                                                    $courseAudienceIds = ($latestCourse->audiences && $latestCourse->audiences->isNotEmpty())
                                                        ? $latestCourse->audiences->pluck('audience')->map(fn ($id) => (int) $id)->all()
                                                        : [];
                                                    $courseAudienceMatches = empty($courseAudienceIds) || in_array($courseUserLevel, $courseAudienceIds, true);
                                                    $courseAudienceLabel = empty($courseAudienceIds)
                                                        ? 'all'
                                                        : collect($courseAudienceIds)->map(fn ($id) => $reserveAudienceList[$id] ?? '')->filter()->implode(', ');
                                                    $courseCurrentLevelLabel = $reserveLevelMap[$courseUserLevel] ?? 'Not specified';
                                                    $courseCountryId = (int) ($latestCourse->audience_country ?? 0);
                                                    $courseIsOpenToAllLocations = $courseCountryId == 1000;
                                                    $courseCountryLabel = $courseIsOpenToAllLocations
                                                        ? 'all locations'
                                                        : (optional($latestCourse->audienceCountry)->name ?? 'Not specified');
                                                    $courseCurrentLocationLabel = optional($cafeUser?->presentLocation)->name ?? 'Not specified';
                                                    // audience_country = 1000 → open to all locations (no location warning)
                                                    $courseLocationMatches = $courseIsOpenToAllLocations
                                                        || (
                                                            !empty($cafeUser?->present_location)
                                                            && $courseCountryId > 0
                                                            && (int) $cafeUser->present_location === $courseCountryId
                                                        );
                                                    // Audience applies to online + in-person; location only for in-person
                                                    $courseNeedsValidationGate = !$courseAudienceMatches || ($courseIsInPerson && !$courseLocationMatches);
                                                @endphp
                                                <a href="{{ $courseNeedsValidationGate ? 'javascript:void(0)' : $courseReserveUrl }}"
                                                   @if(!$isClosed && !$isFull && $courseNeedsValidationGate)
                                                       class="js-reserve-seat-location-check"
                                                       data-reserve-url="{{ url('reserve-a-seat-new/'.$latestCourse->id) }}"
                                                       data-audience-match="{{ $courseAudienceMatches ? '1' : '0' }}"
                                                       data-location-match="{{ $courseLocationMatches ? '1' : '0' }}"
                                                       data-item-label="course"
                                                       data-event-country="{{ $courseCountryLabel }}"
                                                       data-event-audience="{{ $courseAudienceLabel }}"
                                                       data-current-level="{{ $courseCurrentLevelLabel }}"
                                                       data-current-location="{{ $courseCurrentLocationLabel }}"
                                                       data-event-location="{{ $courseCountryLabel }}"
                                                   @endif
                                                >
                                                <button class="btn-rc btn-rc-primary {{ ($isClosed || $isFull) ? 'pointer-events-none opacity-50' : '' }}">
                                                    {{ ($isClosed || $isFull) ? 'Enrolment Closed' : 'Enroll Now' }}
                                                </button>
                                            </a>
                                            @else
                                                <div class="col d-flex justify-content-end align-items-center gap-3">
                                                    <a href="{{ route('cafe-my-booking')}}" class="text-danger" data-tooltip="Go to My Booking">
                                                        <span class="gen-badge gray"> You are already registered </span>
                                                    </a>
                                                </div>
                                            @endif
                                                {{-- <button class="btn-rc btn-rc-primary">Enroll Now — {{ getCurrencyLabel($latestCourse->admission_currency) }} {{ $formattedAmount }}</button> --}}
                                            {{-- @endif --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($upcomingCourse->count() > 0)
                        <div class="row g-3 mb-4">
                            <!-- Card 1 -->
                            @forelse($upcomingCourse->take(3) as $course)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-thumb">
                                            @php $bannerUrl = !empty($course->banner) ? tmp_aws_media($course->banner) : ''; @endphp
                                            <div class="thumb-bg {{ empty($bannerUrl) ? 'no-banner' : '' }}">
                                                @if(!empty($bannerUrl))
                                                    <img src="{{ $bannerUrl }}" class="img-fluid" alt="">
                                                @endif
                                            </div>
                                            {{-- <div class="thumb-bg">
                                                <img src="{{ $bannerUrl ?: asset('web/images/course_bg.jfif') }}" class="img-fluid" alt="">
                                            </div> --}}
                                            <div class="thumb-overlay"></div>
                                            @php
                                                $tz = event_timezone($course->time_zone);
                                                $now = \Carbon\Carbon::now($tz);
                                                $startDateTime = event_session_start($course);
                                                $endDateTime = event_session_end($course);

                                                if($startDateTime && $endDateTime && $endDateTime->lessThan($startDateTime)) {
                                                    $endDateTime->addDay(); // handle overnight event
                                                } 
                                                
                                                //$duration = $startDateTime->diff($endDateTime); 
                                                
                                                //$isEnded = $now->greaterThan($endDateTime); 

                                                $isOnline = $course->session_format == 'online';
                                                $isInPerson = $course->session_format == 'in_person';

                                                $isFree = $course->admission_type === 'free';
                                                $amount = $course->admission_amount;
                                                $formattedAmount = fmod($amount, 1) == 0
                                                    ? number_format($amount, 0)
                                                    : number_format($amount, 2);

                                                $regDeadline = event_registration_deadline($course);

                                                $is_booked = false;
                                                $reserved = null;

                                                if (!empty($cafeUser?->id)) {
                                                    $is_booked = \DB::table('seat_reservation_memberships')
                                                        ->where('event_id', $course->id)
                                                        ->where('member_id', $cafeUser->id)
                                                        ->exists();

                                                    if ($is_booked) {
                                                        $reserved = \DB::table('seat_reservation_memberships')
                                                            ->where('event_id', $course->id)
                                                            ->where('member_id', $cafeUser->id)
                                                            ->first();
                                                    }
                                                }
                                            @endphp
                                            <div class="date-badge">
                                                {{ $startDateTime->setTimezone($memberTz)->format('d M Y') }}
                                                <span class="date-badge-sub">
                                                    {{ $startDateTime->setTimezone($memberTz)->format('D') }} · {{ $startDateTime->setTimezone($memberTz)->format('h:i A') }} – {{ $endDateTime->setTimezone($memberTz)->format('h:i A') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <div class="gen-badge course mb-2">
                                                        Course
                                                    </div>
                                                    {{-- <div class="thumb-format">
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-computer"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker"></i>
                                                        @endif
                                                        {{ $isOnline ? 'Online' : 'In Person' }}
                                                    </div> --}}
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    @if(!$isFree && !empty($amount))
                                                        <span class="gen-badge price">
                                                            {{ getCurrencyLabel($course->admission_currency) }} {{ $formattedAmount }}
                                                        </span>
                                                    @else
                                                        <span class="gen-badge price">Free</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <a href="{{ url('/event/details/'. $course->id) }}" class="title hov_clr d-block">{{ $course->title }}</a>
                                            <div class="icon-text mb-2">
                                                <div class="d-flex">
                                                    <div>
                                                        <div class="item"><i class="fi fi-rr-clock"></i>Duration
                                                            <strong>
                                                                @php
                                                                    $duration = $startDateTime->diff($endDateTime);
                                                                    $hours = $duration->h;
                                                                    $minutes = $duration->i;
                                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
        
                                                                @endphp
                                                               {{ $hourLabel . $minuteLabel }}
                                                                
                                                                {{-- @if($duration->days || $duration->h || $duration->i)
                                                                    @if($duration->days)
                                                                        {{ $duration->days }}d
                                                                    @endif
        
                                                                    @if($duration->h)
                                                                        {{ $duration->h }}h
                                                                    @endif
        
                                                                    @if($duration->i)
                                                                        {{ $duration->i }}m
                                                                    @endif
        
                                                                @endif --}}
                                                                 
                                                            </strong>
                                                        </div>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <div class="item">
                                                            @if($isOnline)
                                                                <i class="fi fi-rr-computer"></i>
                                                            @elseif($isInPerson)
                                                                <i class="fi fi-rr-marker"></i>
                                                            @endif
                                                            <strong>{{ $isOnline ? 'Online' : 'In Person' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- @if($isInPerson)
                                                    <div class="item"><i class="fi fi-rr-marker"></i><strong>Venue</strong>
                                                        {{ $course->venue_city }}, {{ optional($course->venueCountry)->name }}
                                                    </div>
                                                @endif --}}
                                                @if(!empty($regDeadline) && !$is_booked)
                                                    <div class="item"><i class="fi fi-rr-clock"></i><strong>Enrolment </strong>Closes {{ $regDeadline->copy()->setTimezone($memberTz)->format('d M Y') }}</div>
                                                @elseif($reserved)
                                                    <div class="item"><i class="fi fi-rr-check"></i><strong style="color: var(--accent-c); font-weight: 500">Enrolment Confirmed</strong></div>
                                                @endif
                                            </div>
                                            <div class="card-footer">
                                                @php
                                                    $hostName = null;
                                                    $hostType = null;

                                                    if ($course->host_type === 'member' && !empty($course->host_member_id)) {
                                                        $hostName = trim(($course->hostMember->first_name ?? '') . ' ' . ($course->hostMember->last_name ?? ''));
                                                        $hostType = 'Member';
                                                    } elseif ($course->host_type === 'company' && !empty($course->host_company_id)) {
                                                        $hostName = $course->hostCompany->name ?? '';
                                                        $hostType = 'Organisation';
                                                    }
                                                @endphp

                                                @if(!empty($course->host_member_id) || !empty($course->host_company_id))
                                                <div class="flex-box host-box drop-pop">
                                                    <div class="flex-icon">
                                                        @php
                                                            $host_photo = optional($course->hostMember)->profile_photo;
                                                        @endphp
                                                        @if($course->host_type === 'member')
                                                            @if($host_photo)
                                                                <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                            @else
                                                                <i class="fi fi-rr-user"></i>
                                                            @endif
                                                        @endif
                                                        @if($course->host_type === 'company')
                                                            <i class="fi fi-rr-user"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-info">
                                                        <div class="flex-label">Instructor</div>
                                                        <span class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </span>
                                                    </div>
                                                    <div class="drop-popup">
                                                        <div class="bold-line-sm">
                                                            {{ $hostName }}
                                                        </div>
                                                        @if($course->host_member_id)
                                                            <div class="light-text">{{ optional($course->hostMember)->designation }}</div>
                                                            <div class="light-text">{{ optional($course->hostMember)->university }}</div>
                                                            <div class="light-text">{{ optional(optional($course->hostMember)->instituteCountry)->name }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif

                                                {{-- <div class="host-country">
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($course,'audienceCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="Flag" data-tooltip="{{ cn($course, 'audienceCountry.name', '') }}" onerror="this.style.display='none';">
                                                </div> --}}
                                                {{-- @php
                                                    $hasSpeakers = $course->speakers && $course->speakers->isNotEmpty();
                                                @endphp
                                                @if($hasSpeakers)
                                                    <div class="speakers">
                                                        @foreach($course->speakers as $spk)
                                                            @if($spk->photo)
                                                                <div class="speaker">
                                                                    <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="{{ $spk->name}}">
                                                                </div>
                                                            @else
                                                                <div class="speaker">
                                                                    <i class="fi fi-rr-user" data-tooltip="{{ $spk->name}}"></i>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach 
                        </div>
                    @endif
                    <!-- Freelance Strip -->
                    <div class="strip-area freelance">
                        <div class="blob-indigo"></div>
                        <div class="blob-crimson"></div>
                        <div class="dot-grid"></div>
                        <div class="content">
                            <div class="top-row">
                                <div class="row align-items-start g-3">
                                    <div class="col left">
                                        <div class="eyebrow">Research Freelance</div>
                                        <div class="title">Earn from Your Expertise</div>
                                        <p class="mb-0">We're launching freelance research assignments exclusively for Research Café Members — part-time and full-time opportunities available.</p>
                                        <div class="d-flex mt-1">
                                            <span class="gen-badge me-2">✓ Flexible remote work</span>
                                            <span class="gen-badge me-2">✓ Competitive pay rates</span>
                                            <span class="gen-badge">✓ PhD mentor collaboration</span>
                                        </div>
                                    </div>
                                    <div class="col-auto right">
                                        <div class="d-flex">
                                            <span class="gen-badge red">Registered Members Only</span>
                                        </div>
                                        <button class="btn-rc btn-rc-primary">Coming Soon</button>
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

@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const profilePhoto = document.getElementById('profilePhoto');
        const profilePreview = document.getElementById('profilePreview');
        const initials = document.getElementById('initials');
        const saveBtn = document.getElementById('savePhotoBtn');

        profilePhoto.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                saveBtn.classList.add('d-none');
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                profilePreview.src = e.target.result;

                profilePreview.classList.remove('d-none');
                initials.classList.add('d-none');

                saveBtn.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });

    });
// document.addEventListener('DOMContentLoaded', function () {

//     const profilePhoto = document.getElementById('profilePhoto');
//     const profilePreview = document.getElementById('profilePreview');
//     const saveBtn = document.getElementById('savePhotoBtn');
//     console.log(saveBtn);

//     if (!profilePhoto || !profilePreview || !saveBtn) {
//         console.log('Element not found');
//         return;
//     }

//     profilePhoto.addEventListener('change', function () {

//         const file = this.files[0];

//         if (!file) {
//             saveBtn.classList.add('d-none');
//             return;
//         }

//         const reader = new FileReader();

//         reader.onload = function (e) {

//             profilePreview.src = e.target.result;

//             saveBtn.classList.remove('d-none');

//             console.log('Save button shown');
//             console.log(saveBtn);
//         };

//         reader.readAsDataURL(file);
//     });
// });
$(function(){
    $('.photo_form').on('submit', function(event){
        event.preventDefault();
        var self = $(this);
        ajax_form(self, function(res){
           // window.location.reload();
        });
    });

});
</script>
<script>

document.querySelectorAll('.speaker-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.stopPropagation();

        document.querySelectorAll('.speaker-item')
            .forEach(el => el.classList.remove('active'));

        this.classList.add('active');
    });
});

document.addEventListener('click', () => {
    document.querySelectorAll('.speaker-item')
        .forEach(el => el.classList.remove('active'));
});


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
            text: '<span style="color:#000;">This is an in-person <strong>' + itemLabel + '</strong> in <strong>' + eventLocation + '</strong>.</span><br><span style="color:#000;">Your current location is showing as <strong>' + currentLocation + '</strong>.</span>',
            html: true,
            type: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    });
})();
</script>

@endpush
