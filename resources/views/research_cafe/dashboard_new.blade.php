@extends('research_cafe.layouts.master')
@push('title') Dashboard @endpush
@push('css')
<style>
/* ─── WELCOME HERO ─── */
.welcome-hero {
	border-radius: var(--radius);
	margin-bottom: 24px;
	position: relative;
	overflow: hidden;
	min-height: 224px;
	border: none;
	box-shadow: none;
	background: linear-gradient(135deg, #ffffff 0%, #f4f2fb 30%, #eaeaf9 60%, #e0dcf2 100%);
}
.welcome-hero::before {
	content: '';
	position: absolute;
	inset: 0;
	background:
		radial-gradient(ellipse 55% 85% at 5% 55%, rgba(91, 91, 214, 0.08) 0%, transparent 60%),
		radial-gradient(ellipse 35% 55% at 100% 5%, rgba(192, 57, 43, 0.04) 0%, transparent 50%);
	pointer-events: none;
	z-index: 0;
}
.welcome-hero::after {
	content: '';
	position: absolute;
	inset: 0;
	background-image: radial-gradient(circle, rgba(91, 91, 214, 0.15) 1px, transparent 1px);
	background-size: 28px 28px;
	-webkit-mask-image: linear-gradient(to right, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.15) 55%, transparent 100%);
	mask-image: linear-gradient(to right, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.15) 55%, transparent 100%);
	pointer-events: none;
	z-index: 0;
}
.welcome-hero .hero-bottomline {
	position: absolute;
	bottom: 0;
	left: 0;
	right: 0;
	height: 3px;
	background: linear-gradient(to right,
			rgba(91, 91, 214, 0.0) 0%,
			rgba(91, 91, 214, 0.5) 20%,
			rgba(91, 91, 214, 0.7) 55%,
			rgba(91, 91, 214, 0.35) 82%,
			rgba(91, 91, 214, 0.0) 100%);
	z-index: 5;
}
.welcome-hero .hero-left {
	padding: 36px 32px 36px 40px;
	position: relative;
	z-index: 3;
	display: flex;
	flex-direction: column;
	justify-content: center;
	height: 100%;
}
.welcome-hero .hero-left .greeting-block {
	flex: 1;
	display: flex;
	flex-direction: column;
	justify-content: center;
}
.welcome-hero .hero-left .greeting-block .greeting-eyebrow {
	font-size: 10px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 2px;
	color: var(--text-muted);
	margin-bottom: 10px;
	display: flex;
	align-items: center;
	gap: 8px;
}
.welcome-hero .hero-left .greeting-block .greeting-eyebrow span {
	display: inline-block;
	width: 18px;
	height: 1.5px;
	background: rgba(91, 91, 214, 0.4);
	border-radius: 2px;
}
.welcome-hero .hero-left .greeting-block h1 {
	font-size: 30px !important;
	font-weight: 800;
	color: var(--navy);
	line-height: 1.16;
	letter-spacing: -0.5px;
	margin-bottom: 10px;
	text-shadow: none;
}
.welcome-hero .hero-left .greeting-block h1 em {
	font-style: normal;
	color: var(--primary);
}
.welcome-hero .hero-left .greeting-block p {
	font-size: 13px;
	font-weight: 400;
	color: var(--text-muted);
	line-height: 1.72;
	max-width: 400px;
}
/* Hero membership card */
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
	min-height: 224px;
}
.welcome-hero .membership-card .profile-rows {
	display: flex;
	flex-direction: column;
	flex: 1;
	justify-content: center;
}

.flex-box {
	display: flex;
	align-items: center;
	gap: 11px;
	transition: background 0.15s;
}
.flex-box:last-child {
	border-bottom: none;
}
.flex-box.big .text-box {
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
    font-weight: 500;
    color: var(--text-muted);
}

.welcome-hero .membership-card .flex-box{
    padding: 11px 20px;
    border-bottom: 1px solid rgba(91, 91, 214, 0.08);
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
	overflow: hidden;
	border-radius: var(--radius);
	background: linear-gradient(145deg, #ffffff 0%, #f4f4fd 25%, #ebebfa 55%, #e4e4f7 100%);
}
.featured-section::before {
	content: '';
	position: absolute;
	left: -120px;
	bottom: -100px;
	width: 600px;
	height: 500px;
	border-radius: 50%;
	pointer-events: none;
	z-index: 0;
	background: radial-gradient(ellipse, rgba(68, 68, 170, 0.10) 0%, rgba(68, 68, 170, 0.04) 40%, transparent 70%);
	filter: blur(48px);
}
.featured-section .featured-blob-purple {
	display: block;
	position: absolute;
	top: -80px;
	right: 20px;
	width: 380px;
	height: 380px;
	border-radius: 50%;
	pointer-events: none;
	background: radial-gradient(circle, rgba(68, 68, 170, 0.08) 0%, rgba(68, 68, 170, 0.03) 50%, transparent 70%);
	filter: blur(55px);
	z-index: 0;
}
.featured-section .featured-blob-violet {
	display: block;
	position: absolute;
	bottom: -60px;
	right: -40px;
	width: 280px;
	height: 280px;
	border-radius: 50%;
	pointer-events: none;
	background: radial-gradient(circle, rgba(68, 68, 170, 0.06) 0%, transparent 65%);
	filter: blur(40px);
	z-index: 0;
}
.featured-section .featured-bottomline {
	position: relative;
	z-index: 2;
	height: 2px;
	background: linear-gradient(to right,
			transparent 0%, rgba(68, 68, 170, 0.3) 20%,
			rgba(68, 68, 170, 0.55) 50%, rgba(68, 68, 170, 0.25) 78%, transparent 100%);
}
/* Feature header */
.featured-section .feat-header {
	position: relative;
	z-index: 2;
	padding: 16px 28px 12px;
	border-bottom: 1px solid rgba(68, 68, 170, 0.14);
}
.featured-section .feat-header .feat-badge {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 1.4px;
	text-transform: uppercase;
	background: linear-gradient(135deg, #2a2880 0%, #4444aa 100%);
	color: #fff;
	border: none;
	padding: 5px 14px 5px 10px;
	border-radius: 20px;
	box-shadow: 0 2px 10px rgba(68, 68, 170, 0.25);
}
.featured-section .feat-header .feat-badge::before {
	content: '';
	display: block;
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: #e8521a;
	box-shadow: 0 0 0 2px rgba(232, 82, 26, 0.4);
	flex-shrink: 0;
}

/* Feat body */
.feat-body {
	position: relative;
	z-index: 2;
}
.feat-col {
	padding: 22px 24px;
}
.feat-col-first {
	padding-left: 28px;
}
.feat-col-last {
	padding-right: 28px;
}
.feat-divider {
	background: rgba(68, 68, 170, 0.12);
	width: 1px;
	padding: 0;
}

.feat-title {
	font-size: 16px;
	font-weight: 800;
	color: var(--navy);
	letter-spacing: -0.2px;
	line-height: 1.25;
	margin-bottom: 10px;
}

.feat-desc {
	font-size: 13px;
	font-weight: 500;
	color: #3c3960;
	line-height: 1.62;
	margin-bottom: 18px;
}

.feat-info-table {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 6px;
}
.feat-info-table .flex-box .flex-info .flex-label {
	font-weight: 600;
}

.feat-info-table tr {
	border-bottom: 1px solid rgba(68, 68, 170, 0.10);
}

.feat-info-table tr:last-child {
	border-bottom: none;
}

.feat-info-table td {
	padding: 9px 0;
	vertical-align: middle;
}

.feat-body .flex-box .flex-icon{
    border: 1px solid rgba(68, 68, 170, 0.15);
}
.part-label {
	font-size: 10px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 1.2px;
	color: var(--text-muted);
	margin-bottom: 14px;
}
.event-details .flex-box{
    margin-bottom: 6px;
}
.event-details .flex-box .flex-info{
    align-self: flex-start;
}
.event-details .flex-box .flex-info .bold-line-sm{
    font-size: 12px !important;
    font-weight: 600;
}
.inline-divider {
    height: 1px;
    background: rgba(123,110,200,0.12);
    margin: 14px 0 12px;
}

.uni-name {
	font-size: 12px;
	font-weight: 600;
	color: #4444aa;
	margin-top: 1px;
}

/* Feat footer */
.feat-footer {
	position: relative;
	z-index: 2;
	border-top: 1px solid rgba(68, 68, 170, 0.12);
	padding: 14px 28px;
	background: rgba(255, 255, 255, 0.70);
	backdrop-filter: blur(12px);
}
.feat-footer .gen-badge .fi{
    font-size: 11px;
    top: 1px;
    position: relative;
    margin-right: 6px;
}

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- Welcome Hero -->
                <div class="welcome-hero">
                    <div class="hero-bottomline"></div>
                    <div class="row g-0 align-items-stretch row-height-full">
                        <div class="col-lg-8 col-md-7">
                            <div class="hero-left">
                                <div class="greeting-block">
                                    <div class="greeting-eyebrow"><span></span>Member Dashboard</div>
                                    <h1>Welcome back,<br><em>Demo Student Account.</em></h1>
                                    <p>Pick up where you left off. Your courses, upcoming events, and the Research Café community are all here.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-5">
                            <div class="membership-card">
                                <div class="flex-box big">
                                    <div class="text-box">DS</div>
                                    <div class="flex-info">
                                        <div class="bold-line mb-0">Demo Student Account</div>
                                        <div class="flex-label">You're our 110th member</div>
                                    </div>
                                </div>
                                <div class="profile-rows">
                                    <div class="flex-box">
                                        <div class="flex-icon"><i class="fi fi-rr-calendar"></i></div>
                                        <div class="flex-info">
                                            <div class="flex-label">Member Since</div>
                                            <div class="bold-line-sm">January 2024</div>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon"><i class="fi fi-rr-graduation-cap"></i></div>
                                        <div class="flex-info">
                                            <div class="flex-label">Member Type</div>
                                            <div class="bold-line-sm">Student</div>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon"><i class="fi fi-rr-credit-card"></i></div>
                                        <div class="flex-info">
                                            <div class="flex-label">Membership Number</div>
                                            <div class="bold-line-sm">26 01 00 01</div>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon"><i class="fi fi-rr-marker"></i></div>
                                        <div class="flex-info">
                                            <div class="flex-label">Your Current Location</div>
                                            <div class="bold-line-sm">London, United Kingdom</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                <!-- Featured Event -->
                <div class="featured-section mb-4">
                    <div class="featured-blob-purple"></div>
                    <div class="featured-blob-violet"></div>
                    <div class="featured-bottomline"></div>
                    <!-- Featured header -->
                    <div class="feat-header">
                        <div class="row align-items-center g-2">
                            <div class="col">
                                <div class="bold-line">2nd Event Sample</div>
                            </div>
                            <div class="col-auto d-flex">
                                <span class="icon-text me-3">
                                    <span class="item">
                                        <i class="fi fi-rr-marker"></i>
                                        United Kingdom
                                    </span>
                                </span>
                                <span class="feat-badge">Featured Event</span>
                            </div>
                        </div>
                    </div>
                    <!-- 3-column body -->
                    <div class="feat-body">
                        <div class="row g-0">
                            <!-- Col 1: Event info -->
                            <div class="col-lg-5 feat-col feat-col-first">
                                <p class="feat-desc">We invite you to bring our platform to your campus and build a vibrant community of learners. Our team will provide full support, including resources and expertise, to help you succeed.</p>
                                <table class="feat-info-table">
                                <tr>
                                    <td>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-calendar"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Date</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold-line-sm">18 Mar 2026</span>
                                        <span class="gen-badge ms-2">Wednesday</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Time &amp; Duration</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold-line-sm">10:00 – 11:00 AM</span>
                                        <span class="gen-badge red ms-2">193 hrs</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-marker"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Event Format</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="bold-line-sm">In Person</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-marker"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Venue</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold-line-sm">King's College London</span><br>
                                        <span class="light-text">Strand, London WC2R 2LS</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="flex-box">
                                            <div class="flex-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="flex-label">Reg. Closes</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="bold-line-sm">18 Mar 2026, 10:00 AM</span>
                                    </td>
                                </tr>
                                </table>
                            </div>
                            <div class="col-auto feat-divider"></div>
                            <!-- Col 2: Event details -->
                            <div class="col-lg-3 feat-col">
                                <div class="part-label">Event Details</div>
                                <div class="event-details">
                                    <div class="flex-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-globe"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="flex-label">Language: </span>
                                            <span class="bold-line-sm">English, Bangla</span>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="flex-label">Suitable for: </span>
                                            <span class="bold-line-sm">Student</span>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-stats"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="flex-label">Level: </span>
                                            <span class="bold-line-sm">Intermediate</span>
                                        </div>
                                    </div>
                                    <div class="flex-box">
                                        <div class="flex-icon">
                                            <i class="fi fi-rr-diploma"></i>
                                        </div>
                                        <div class="flex-info">
                                            <span class="flex-label">Certificate: </span>
                                            <span class="bold-line-sm">Of Completion</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="inline-divider"></div>
                                <div class="flex-box mb-2">
                                    <div class="flex-icon"><i class="fi fi-rr-ticket"></i></div>
                                    <div class="flex-info">
                                        <div class="flex-label">Admission Fees</div>
                                        <div class="bold-line-sm">£ 50</div>
                                    </div>
                                </div>
                                <div class="flex-box">
                                    <div class="flex-icon"><i class="fi fi-rr-user"></i></div>
                                    <div class="flex-info">
                                        <div class="flex-label">Hosted By</div>
                                        <div class="bold-line-sm">Demo Student Account</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto feat-divider"></div>
                            <!-- Col 3: Speakers -->
                            <div class="col-lg-3 feat-col feat-col-last">
                                <div class="part-label">Speakers</div>
                                <div class="flex-box big">
                                    <div class="text-box">DN</div>
                                    <div class="flex-info">
                                        <div class="bold-line-sm">Demo Name</div>
                                        <div class="flex-label">Lecturer</div>
                                        <div class="uni-name">Demo University</div>
                                    </div>
                                </div>
                                <div class="inline-divider"></div>
                                <div class="flex-box big">
                                    <div class="text-box">DT</div>
                                    <div class="flex-info">
                                        <div class="bold-line-sm">Demo Teacher</div>
                                        <div class="flex-label">Sr. Lecturer</div>
                                        <div class="uni-name">Demo University</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Footer bar -->
                    <div class="feat-footer">
                        <div class="row align-items-center g-2">
                            <div class="col-auto">
                                <div class="flex-box big">
                                    <div class="flex-icon">
                                        <i class="fi fi-rr-home"></i>
                                    </div>
                                    <div class="flex-info">
                                        <div class="flex-label">Event By</div>
                                        <div class="bold-line-sm">Research Café</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end align-items-center gap-3">
                                <span class="gen-badge red">
                                    <i class="fi fi-rr-user"></i>
                                    Only 12 seats left · Max 40
                                </span>
                                <span class="gen-badge">Live Q&amp;A</span>
                                <button class="btn-rc btn-rc-primary">Reserve a Seat</button>
                            </div>
                        </div>
                    </div>
                    <div class="featured-bottomline"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

</script>
@endpush
