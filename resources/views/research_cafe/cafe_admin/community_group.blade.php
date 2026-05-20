@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Community Group @endpush
@push('css')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<style>
.hero{
    padding-bottom: 0;
}
.hero h1 img{
    width: 36px;
    border-radius: 4px;
    margin-right: 6px;
}
.gen-badge.country {
    background: var(--primary-soft);
    color: var(--primary);
}
/* ════════════════════════════════════════════
   COMMUNITY TABS
════════════════════════════════════════════ */
.comm-tabs {
	display: flex;
	align-items: center;
	gap: 2px;
	margin-top: 30px;
	position: relative;
	z-index: 2;
	border-top: 1px solid rgba(91, 91, 214, 0.12);
	max-width: 1200px;
	/* margin-left: auto;
	margin-right: auto; */
}
.comm-tabs .ctab {
	padding: 14px 18px;
	font-size: 13px;
	font-weight: 700;
	color: var(--text-muted);
	cursor: pointer;
	border-bottom: 3px solid transparent;
	border-top: none;
	border-left: none;
	border-right: none;
	background: none;
	transition: all .15s;
	display: flex;
	align-items: center;
	gap: 7px;
	white-space: nowrap;
}
.comm-tabs .ctab .fi{
    top: 1.5px;
    position: relative;
}
.comm-tabs .ctab:hover {
	color: #50519e;
	background: rgb(91 91 214 / 8%);
}
.comm-tabs .ctab.act {
	color: #50519e;
    border-bottom-color: #50519e;
    background: rgb(91 91 214 / 8%);
}
.comm-tabs .ctab .ctab-badge {
	background: var(--primary-soft);
	color: #50519e;
	font-size: 10px;
	font-weight: 800;
	padding: 2px 7px;
	border-radius: 4px;
	line-height: 1.4;
}
.comm-tabs .ctab.act .ctab-badge {
	background: #50519e;
	color: #fff;
}
.tab-menu {
    display: grid;
    align-items: center;
}
.tab-menu .manage-btn {
    margin-top: 30px;
    white-space: nowrap;
    position: absolute;
    right: 1rem;
    z-index: 2;
}
.tab-menu .manage-btn .fi {
    top: 1.5px;
    position: relative;
    margin-right: 6px;
}
/* ════════════════════════════════════════════
   UTILITY
════════════════════════════════════════════ */
.hidden {
	display: none !important;
}
.page-tab-content {
	display: none;
}
.page-tab-content.active {
	display: block;
}
/* ════════════════════════════════════════════
   WELCOME BANNER
════════════════════════════════════════════ */
.welcome-banner {
	background: linear-gradient(135deg, var(--primary-soft), #f0eeff);
	border: 1.5px solid rgba(91, 91, 214, 0.18);
	border-radius: var(--radius);
	padding: 16px 20px;
	margin-bottom: 20px;
	display: flex;
	align-items: center;
	gap: 14px;
}
.welcome-banner .welcome-icon {
	font-size: 20px;
    flex-shrink: 0;
    color: darkorange;
}
.welcome-banner .welcome-text-sub {
	font-size: 13px;
}
.welcome-banner .welcome-close {
	margin-left: auto;
	background: none;
	border: none;
	font-size: 18px;
	color: var(--text-muted);
	cursor: pointer;
	padding: 2px;
	flex-shrink: 0;
}
/* ════════════════════════════════════════════
   COMPOSE BOX
════════════════════════════════════════════ */
.compose-box {
	background: var(--surface);
	border-radius: var(--radius);
	border: 1.5px solid var(--border);
	margin-bottom: 20px;
	overflow: hidden;
	transition: border .15s, box-shadow .15s;
}
.compose-box.focused {
	border-color: var(--primary);
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}
.compose-box .compose-head {
	padding: 14px 18px;
	display: flex;
	align-items: center;
	gap: 12px;
}
.compose-box .compose-head .compose-av {
	width: 36px;
    height: 36px;
    background: var(--primary-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
    color: var(--primary);
    flex-shrink: 0;
    border-radius: var(--radius-sm);
}
.compose-box .compose-head .compose-input {
	flex: 1;
	font-size: 14px;
	font-weight: 500;
	color: var(--text);
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: 20px;
	padding: 9px 16px;
	outline: none;
	cursor: pointer;
	transition: all .15s;
}
.compose-box .compose-head .compose-input:focus {
	background: #fff;
	border-color: var(--primary);
	cursor: text;
}
.compose-box .compose-head .compose-input::placeholder {
	color: var(--text-muted);
}
.compose-box textarea {
	font-size: 14px;
	font-weight: 500;
	color: var(--text);
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 12px 14px;
	width: 100%;
	min-height: 90px;
	resize: vertical;
	outline: none;
	transition: border .15s;
	margin-bottom: 10px;
}
.compose-box textarea:focus {
	border-color: var(--primary);
	background: #fff;
}
.compose-box textarea::placeholder {
	color: var(--text-muted);
}
.compose-box .compose-expanded {
	padding: 0 18px 18px;
	display: none;
}
.compose-box .compose-expanded.open {
	display: block;
}
.compose-box .compose-expanded .compose-type-tabs {
	display: flex;
	gap: 4px;
	margin-bottom: 12px;
}
.compose-box .compose-expanded .compose-type-tabs .ctype-tab {
	font-family: var(--font);
	font-size: 12px;
	font-weight: 700;
	padding: 6px 14px;
	border-radius: 20px;
	border: 1.5px solid var(--border);
	background: none;
	color: var(--text-muted);
	cursor: pointer;
	transition: all .14s;
	display: inline-flex;
	align-items: center;
	gap: 5px;
}
.compose-box .compose-expanded .compose-type-tabs .ctype-tab .fi {
	top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.compose-box .compose-expanded .compose-type-tabs .ctype-tab:hover {
	color: #50519e;
    border-color: #b2acc9;
    background: #afaad659;
}
.compose-box .compose-expanded .compose-type-tabs .ctype-tab.act {
	border-color: #b2acc9;
    background: #afaad659;
    color: #50519e;
}
.compose-box .compose-expanded .compose-type-tabs .ctype-tab.act.event {
	border-color: var(--accent);
	background: var(--accent-soft);
	color: var(--accent);
}
.compose-box .compose-expanded .compose-toolbar {
	display: flex;
	align-items: center;
	gap: 8px;
}
.compose-box .compose-expanded .compose-toolbar .compose-tool {
	background: none;
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 7px 11px;
	font-family: var(--font);
	font-size: 12px;
	font-weight: 600;
	color: var(--text-muted);
	cursor: pointer;
	transition: all .14s;
	display: inline-flex;
	align-items: center;
	gap: 5px;
}
.compose-box .compose-expanded .compose-toolbar .compose-tool .fi {
	top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.compose-box .compose-expanded .compose-toolbar .compose-tool:hover {
	color: #50519e;
    border-color: #b2acc9;
    background: #afaad659;
}
.compose-box .compose-expanded .compose-toolbar .compose-tool.link-field {
	min-width: 15rem;
}
.compose-box .compose-expanded .compose-toolbar .compose-tool.link-field .form-control {
	line-height: 14px;
}
/* ── Feed Filter ── */
.feed-filter {
	margin-bottom: 20px;
	display: flex;
	align-items: center;
	gap: 10px;
	flex-wrap: wrap;
}
.feed-filter .filter-label {
	font-size: 11px;
	font-weight: 700;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.8px;
	white-space: nowrap;
}
.feed-filter .filter-chip {
	font-size: 12px;
	font-weight: 600;
	padding: 5px 14px;
	border-radius: 20px;
	border: 1.5px solid var(--border);
	color: var(--text-muted);
	cursor: pointer;
	transition: all .15s;
	white-space: nowrap;
    display: flex;
    background: var(--surface);
}
.feed-filter .filter-chip:hover {
	color: #50519e;
    border-color: #b2acc9;
    background: #afaad659;
}
.feed-filter .filter-chip.act {
	border-color: #b2acc9;
    background: #afaad659;
    color: #50519e;
}
.feed-filter .filter-chip .fi{
    top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}
.feed-filter .filter-count-badge {
    background:#fff;
    border-radius:10px;
    padding:0 6px;
    margin-left:4px;
    color: #50519e;
}
/* ════════════════════════════════════════════
   POST CARD
════════════════════════════════════════════ */
.post{
    margin-bottom: 1.5rem;
}
.post .flex-item .left{
    width: 36px;
    height: 36px;
    line-height: 36px;
}
.post .post-body {
    padding: 12px 18px 14px 45px;
}
.post .post-text {
	font-size: 14px;
	line-height: 1.7;
}
/* ── Coment Thread ── */
.post .comment-thread {
	margin: 8px -18px;
    border-top: 1px solid var(--border);
    padding: 18px;
    padding-bottom: 0;
}
.post .comment-thread .comment-thread-head {
	font-size: 12px;
	font-weight: 700;
	color: var(--text-muted);
	margin-bottom: 10px;
	display: flex;
	align-items: center;
	gap: 6px;
	cursor: pointer;
}
.post .comment-thread .comment-thread-head .fi {
	font-size: 13px;
	color: var(--text-faint);
}
.post .comment-thread .comment-row {
	display: flex;
	gap: 9px;
	margin-bottom: 9px;
}
.post .comment-thread .comment-row .comment-av {
	width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    background: var(--surface);
}
.post .comment-thread .comment-row .comment-bubble {
	background: var(--surface);
	border-radius: 0 var(--radius-sm) var(--radius-sm) var(--radius-sm);
	padding: 9px 13px;
	flex: 1;
}
.post .comment-thread .comment-row .comment-bubble .comment-author {
	font-size: 12px;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: 2px;
}
.post .comment-thread .comment-row .comment-bubble .comment-author .role-member {
	font-size: 9px;
	margin-left: 4px;
}
.post .comment-thread .comment-row .comment-bubble .comment-text {
	font-size: 12.5px;
	line-height: 1.55;
}
.post .comment-thread .comment-input-row {
	display: flex;
	gap: 8px;
	margin-top: 8px;
}
.post .comment-thread .comment-input-row .comment-input-av {
	width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    background: var(--surface);
}
.post .comment-thread .comment-input-row .form-control {
	border-radius: 20px;
    background: var(--surface);
}
.post .post-actions {
	padding: 10px 18px;
	border-top: 1px solid var(--border);
	background: var(--surface-alt);
    margin: 16px -16px -16px;
}
.post .post-actions .inner {
	display: flex;
	align-items: center;
	gap: 4px;
}
.post .post-actions .post-act-btn {
	font-size: 12px;
	font-weight: 700;
	color: var(--text-muted);
	background: none;
	border: none;
	border-radius: var(--radius-sm);
	padding: 6px 12px;
	cursor: pointer;
	transition: all .14s;
	display: inline-flex;
	align-items: center;
	gap: 6px;
}
.post .post-actions .post-act-btn .fi {
	top: 1.5px;
    position: relative;
}
.post .post-actions .post-act-btn:hover {
	background: var(--primary-soft);
	color: var(--primary);
}
.post .post-actions .post-act-btn.liked {
    color: var(--accent);
    background: var(--accent-soft);
}
.post .post-actions .post-act-sep {
    width: 1px;
    height: 18px;
    background: var(--border);
    margin: 0 2px;
}
.post .post-actions .post-act-ml {
    margin-left: auto;
}
.post .post-body .resource-link-block {
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 14px;
	display: flex;
	align-items: center;
	gap: 12px;
    margin-top: 1.25rem;
    font-size: 13px;
    color: var(--text-mid);
}
.post .post-body .resource-link-block .resource-link-icon {
	width: 42px;
	height: 42px;
	border-radius: 8px;
	background: var(--surface);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 20px;
	flex-shrink: 0;
}
.post .post-body .resource-link-block .resource-link-meta {
	font-size: 11px;
	color: var(--text-muted);
}
/* ── Event Post ── */
.post.event .event-body {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-top: 1rem;
}
.post.event .event-body .event-date-box {
    width: 52px;
    text-align: center;
    flex-shrink: 0;
    background: var(--accent-soft);
    border-radius: var(--radius-sm);
    padding: 8px 6px;
    border: 1px solid rgba(192,57,43,0.12);
}
.post.event .event-body .event-date-box .event-month {
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--accent);
    margin-bottom: 2px;
}
.post.event .event-body .event-date-box .event-day {
    font-size: 22px;
    font-weight: 800;
    color: var(--accent);
    line-height: 1;
}
.post.event .event-body .event-date-box .event-weekday {
    font-size: 9px;
    font-weight: 700;
    color: var(--text-muted);
    margin-top: 2px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.post.event .event-body .event-info {
    flex: 1;
    min-width: 0;
}
.post.event .event-body .event-info .icon-text {
    align-items: center;
}
.post.event .post-actions .event-attendees {
	display: flex;
	align-items: center;
}
.post.event .post-actions .attendee-av {
	width: 26px;
	height: 26px;
	border-radius: 50%;
	border: 2px solid var(--surface);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 9px;
	font-weight: 800;
	color: #fff;
    background: #50519e;
}
.post.event .post-actions .attendee-av+.attendee-av {
	margin-left: -6px;
}
.post.event .post-actions .event-rsvp-count {
	font-size: 12px;
	font-weight: 700;
	color: var(--text-muted);
	margin-left: 8px;
}
.post.event .post-actions .rsvp {
	background: #372580;
    color: #fff;
    border: 1px solid #372580;
    border-radius: 0.375rem;
    padding: .25rem .75rem;
    font-size: .8rem;
    gap: 6px;
    display: flex;
	margin-left: auto;
}
.post.event .post-actions .rsvp:hover {
	background: #fff;
    color: #372580;
}
.post.event .post-actions .rsvp.going {
	background: var(--success-soft);
	color: var(--success);
	border: 1.5px solid rgba(46, 158, 97, 0.3);
}
.post.event.in-person .event-body .event-date-box{
    background: var(--success-soft);
    border-color: rgba(46, 158, 97, 0.12);
}
.post.event.in-person .event-body .event-date-box .event-month{
    color: var(--success);
}
.post.event.in-person .event-body .event-date-box .event-day{
    color: var(--success);
}
/* Member Tab */
.members-search {
	font-size: 13px;
	font-weight: 500;
	background: var(--surface);
	border: 1.5px solid var(--border);
	border-radius: 20px;
	padding: 8px 16px;
	outline: none;
	width: 220px;
	color: var(--text);
}
/* About Tab */
.about-description {
    font-size: 14px;
    line-height: 1.75;
    margin-bottom: 16px;
}
.guideline-item {
	display: flex;
	gap: 10px;
	padding: 10px 12px;
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	border: 1px solid var(--border);
    margin-bottom: .5rem;
}
.guideline-item:last-child {
    margin-bottom: 0;
}
.guideline-item .guideline-icon {
	font-size: 16px;
    flex-shrink: 0;
    top: .15rem;
    position: relative;
}
.guideline-item .guideline-text {
	font-size: 13px;
	line-height: 1.55;
        align-content: center;
}
/* ════════════════════════════════════════════
   COMMON
════════════════════════════════════════════ */
.rc-card .card-header-rc.with-sub{
    position: relative;
    align-items: start;
}
.rc-card .card-header-rc.with-sub .card-icon{
    margin-top: 0.2rem;
}
.rc-card .card-header-rc.with-sub .light-text{
    display: block;
    position: absolute;
    left: 2.5rem;
    top: .85rem;
}
/* stat rows */
.stat-list .stat-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}
.stat-list .stat-row:last-child {
    border-bottom: none;
}
.stat-list .stat-row .fi {
    font-size: 13px;
    width: 18px;
    flex-shrink: 0;
    color: #75747eb8;
    top: 2px;
    position: relative;
}
.stat-list .stat-row .stat-label {
    color: var(--text-muted);
    font-weight: 500;
}
.stat-list .stat-row .stat-val {
    color: var(--navy);
    font-weight: 700;
    margin-left: auto;
}
/* flex item */
.flex-item {
    display: flex;
    align-items: center;
    gap: 11px;
    transition: background 0.15s;
}
.flex-item .left {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft);
    line-height: 30px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
}
.flex-item .left .fi {
    font-size: 14px;
    color: var(--primary);
}
.flex-item  .right {
    flex: 1;
    min-width: 0;
}
.flex-item-list .flex-item {
    border-bottom: 1px solid var(--border);
    padding-bottom: 10px;
    margin-bottom: 10px;
}
.flex-item-list .flex-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
}
.tab-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 20px;
}
/* ════════════════════════════════════════════
   RIGHT SIDE
════════════════════════════════════════════ */
.right-side .about-text {
    font-size: 13px;
    line-height: 1.65;
    margin: .75rem 0;
}
/* Events */
.event-list .event-item {
	display: flex;
	gap: 10px;
	padding: 9px 0;
	border-bottom: 1px solid var(--border);
}
.event-list .event-item:last-child {
	border-bottom: none;
}
.event-list .event-item .date {
	width: 38px;
	text-align: center;
	background: var(--primary-soft);
	border-radius: 6px;
	padding: 5px 4px;
	flex-shrink: 0;
	border: 1px solid rgb(91 91 214 / 13%);
}
.event-list .event-item .date .month {
	font-size: 8px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
	color: var(--primary);
}
.event-list .event-item .date .day {
	font-size: 16px;
	font-weight: 800;
	color: var(--primary);
	line-height: 1;
}
.event-list .event-item .info {
	flex: 1;
	min-width: 0;
}


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('my-community') }}">Communities</a></li>
                        <li class="breadcrumb-item active" aria-current="page">United Kingdom</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                
            </div>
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
                                <div class="sec-eyebrow">Country Community · United Kingdom</div>
                                <h1>
                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" alt="">
                                    United Kingdom Community
                                </h1>
                                <p class="hero-sub">A national hub for UK-based researchers, academics & students — connecting minds, sharing knowledge and growing together across disciplines.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-badges text-end mb-3">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        Country
                                    </span>
                                    <span class="gen-badge green ms-1">✓ Verified</span>
                                </div>
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">1,247</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">34</div>
                                        <div class="stat-label">Events Held</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">182</div>
                                        <div class="stat-label">Posts</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">5</div>
                                        <div class="stat-label">Upcoming</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                    <!-- Tabs -->
                    <div class="tab-menu">
                        <div class="comm-tabs">
                            <button class="ctab act" onclick="switchTab('feed',this)">
                                <i class="fi fi-rr-home"></i> 
                                Feed 
                                <span class="ctab-badge">12</span>
                            </button>
                            <button class="ctab" onclick="switchTab('events',this)">
                                <i class="fi fi-rr-calendar"></i> 
                                Events 
                                <span class="ctab-badge">5</span>
                            </button>
                            <button class="ctab" onclick="switchTab('members',this)">
                                <i class="fi fi-rr-users"></i> 
                                Members
                            </button>
                            <button class="ctab" onclick="switchTab('about',this)">
                                <i class="fi fi-rr-info"></i> 
                                About
                            </button>
                        </div>
                        <button class="btn gen_btn manage-btn">
                            <i class="fi fi-rr-process"></i>
                            Manage Event
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="row tab-content">
                    <!-- ── LEFT / FEED COLUMN ── -->
                    <div class="col-lg-8">
                        <!-- ════ FEED TAB ════ -->
                        <div id="tab-feed" class="page-tab-content active">
                            <!-- Welcome banner -->
                            <div class="welcome-banner" id="welcomeBanner">
                                <div class="welcome-icon">
                                    <i class="fi fi-rr-hand-wave"></i>
                                </div>
                                <div>
                                    <div class="bold-line-sm">Welcome to the UK Community, Sara!</div>
                                    <div class="welcome-text-sub">Stay updated with posts from your advisors and ambassadors, and RSVP to upcoming events.</div>
                                </div>
                                <button class="welcome-close" onclick="document.getElementById('welcomeBanner').remove()">×</button>
                            </div>
                            <!-- Compose box -->
                            <div class="compose-box" id="composeBox">
                                <div class="compose-head">
                                    <div class="compose-av">SR</div>
                                    <input class="compose-input" id="composeToggle" placeholder="Share an update, resource or announcement…" onfocus="openCompose()" readonly/>
                                </div>
                                <div class="compose-expanded" id="composeExpanded">
                                    <div class="compose-type-tabs">
                                        <button class="ctype-tab act" onclick="setComposeType('post',this)"><i class="fi fi-rr-document"></i> Post</button>
                                        {{-- <button class="ctype-tab event" onclick="openEventModal()"><i class="fi fi-rr-calendar"></i> Create Event</button> --}}
                                        <button class="ctype-tab" onclick="setComposeType('resource',this)"><i class="fi fi-rr-link"></i> Resource</button>
                                        {{-- <button class="ctype-tab" onclick="setComposeType('poll',this)"><i class="fi fi-rr-chart-pie"></i> Poll</button> --}}
                                    </div>
                                    {{-- <textarea placeholder="What would you like to share with the UK Community?" id="composeText"></textarea> --}}
                                    <textarea
                                        class="form-control description"
                                        name="description[]"
                                        hidden
                                    >What would you like to share with the UK Community?</textarea>
                                    <div class="editor mb-2" style="height:150px;">
                                        What would you like to share with the UK Community?
                                    </div>
                                    <div class="compose-toolbar">
                                        <label class="compose-tool">
                                            <i class="fi fi-rr-picture"></i> 
                                            Photo
                                            <span id="fileText"></span>
                                            <input 
                                                type="file" 
                                                name="file" 
                                                accept=".jpg,.png,.jpeg"
                                                hidden
                                                onchange="showFileName(this)"
                                            >
                                        </label>
                                        <button class="compose-tool add-link"><i class="fi fi-rr-link"></i> Link</button>
                                        <button class="compose-tool link-field p-0">
                                            <input type="text" class="form-control" placeholder="Enter link here">
                                        </button>
                                        {{-- <button class="compose-tool"><i class="fi fi-rr-tags"></i> Tag</button> --}}
                                        <button class="btn gen_btn compose-submit ms-auto" onclick="submitPost()"><i class="fi fi-rr-paper-plane me-1"></i> Post</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Feed filter -->
                            <div class="feed-filter mb-4">
                                <span class="filter-label">Filter:</span>
                                <button class="filter-chip" onclick="filterFeed('all',this)">All <span class="filter-count-badge">5</span> </button>
                                <button class="filter-chip" onclick="filterFeed('announcements',this)">Announcements <span class="filter-count-badge">2</span> </button>
                                <button class="filter-chip" onclick="filterFeed('events',this)">Events <span class="filter-count-badge">1</span></button>
                                <button class="filter-chip" onclick="filterFeed('resources',this)">Resources <span class="filter-count-badge">1</span> </button>
                                <button class="filter-chip" onclick="filterFeed('discussions',this)">Discussions <span class="filter-count-badge">1</span> </button>
                            </div>
                            <!-- POST: Pinned announcement -->
                            <div class="rc-card post" data-type="announcements">
                                <div class="flex-item">
                                    <div class="left">
                                        RM
                                    </div>
                                    <div class="right">
                                        <span class="bold-line-sm">Dr. Rachel Moore</span>
                                        <span class="gen-badge dark-blue ms-1">Advisor</span>
                                        <span class="gen-badge orange ms-1">
                                            <i class="fi fi-rr-thumbtack"></i>
                                            Pinned
                                        </span>
                                        <div class="icon-text mt-0">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                2 days ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                    <div class="bold-line">📣 Welcome to the Relaunched UK Community!</div>
                                    <div class="post-text">
                                        I'm delighted to welcome you all to the revamped United Kingdom Community on Research Café. We've been working hard to make this space more vibrant, interactive and useful for everyone — from undergraduates taking their first steps in research to senior fellows leading world-class projects.<br><br>
                                        Please update your profiles and introduce yourselves in the comments. We have exciting events and workshops coming up this term — keep an eye on the Events tab!
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 42</button>
                                        <div class="post-act-sep"></div>
                                        <button class="post-act-btn" onclick="toggleComments('c1')"><i class="fi fi-rr-comment"></i> 2</button>
                                        {{-- <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                                    </div>
                                    <div class="comment-thread" id="c1" style="display:none;">
                                        <div class="comment-row">
                                            <div class="comment-av">TN</div>
                                            <div class="comment-bubble">
                                            <div class="comment-author">Tom Nguyen <span class="role-member">Member</span></div>
                                            <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                        </div>
                                        <div class="comment-row">
                                            <div class="comment-av">KL</div>
                                            <div class="comment-bubble">
                                            <div class="comment-author">Kezia Lim <span class="role-member">Member</span></div>
                                            <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- EVENT PREVIEW POST -->
                            <div class="rc-card post event" data-type="events">
                                <div class="flex-item">
                                    <div class="left">
                                        SR
                                    </div>
                                    <div class="right">
                                        <span class="bold-line-sm">Sara Reynolds</span>
                                        <span class="gen-badge red ms-1">Ambassador</span>
                                        <div class="icon-text mt-0">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                Posted 5 hours ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="event-body">
                                    <div class="event-date-box">
                                        <div class="event-month">May</div>
                                        <div class="event-day">17</div>
                                        <div class="event-weekday">Sat</div>
                                    </div>
                                    <div class="event-info">
                                        <div class="bold-line">Research Methods Workshop: Qualitative vs Quantitative</div>
                                        <div class="icon-text mt-0 mb-3">
                                            <span class="gen-badge orange">Online</span>
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                14:00–16:00 BST
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-computer"></i>
                                                Zoom (link on RSVP)
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-user"></i>
                                                Dr. Rachel Moore
                                            </span>
                                        </div>
                                        <div class="post-text">Join us for an interactive workshop exploring when and how to choose between qualitative and quantitative research methods. Ideal for postgraduate students designing their dissertations. Q&amp;A session included.</div>
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <div class="event-attendees">
                                            <div class="attendee-av person-av--navy">JM</div>
                                            <div class="attendee-av person-av--green">AM</div>
                                            <div class="attendee-av person-av--amber">DW</div>
                                            <div class="attendee-av person-av--purple">KL</div>
                                        </div>
                                        <span class="event-rsvp-count">+23 going</span>
                                        <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> RSVP</button>
                                    </div>
                                </div>
                            </div>
                            <!-- RESOURCE POST -->
                            <div class="rc-card post" data-type="resources">
                                <div class="flex-item">
                                    <div class="left">
                                        JM
                                    </div>
                                    <div class="right">
                                        <span class="bold-line-sm">Prof. James Miller</span>
                                        <span class="gen-badge dark-blue ms-1">Advisor</span>
                                        <div class="icon-text mt-0">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                1 week ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                    <div class="bold-line">📚 Free Access: Nature Methods Collection — Research Design Special Issue</div>
                                    <div class="post-text">
                                        Sharing this wonderful resource that Nature Methods has made freely available. Comprehensive collection of articles covering experimental design, statistical reporting, and reproducibility. Highly recommended reading for anyone working on their methodology chapter.<br><br>
                                        Also includes an excellent piece on open science practices that aligns with our community values.
                                    </div>
                                    <div class="resource-link-block">
                                        <div class="resource-link-icon">📄</div>
                                        <div>
                                        <div class="bold-line-sm">Nature Methods: Research Design Collection</div>
                                        <div class="resource-link-meta">nature.com · Free access until 31 May</div>
                                        </div>
                                        <button class="btn-rc-light-sm">Open →</button>
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 67</button>
                                        <div class="post-act-sep"></div>
                                        <button class="post-act-btn" onclick="toggleComments('c2')"><i class="fi fi-rr-comment"></i> 1</button>
                                        {{-- <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                                    </div>
                                    <div class="comment-thread" id="c2" style="display:none;">
                                        <div class="comment-row">
                                            <div class="comment-av">TN</div>
                                            <div class="comment-bubble">
                                            <div class="comment-author">Tom Nguyen <span class="role-member">Member</span></div>
                                            <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DISCUSSION POST -->
                            <div class="rc-card post" data-type="discussions">
                                <div class="flex-item">
                                    <div class="left">
                                        SR
                                    </div>
                                    <div class="right">
                                        <span class="bold-line-sm">Sara Reynolds</span>
                                        <span class="gen-badge red ms-1">Ambassador</span>
                                        <div class="icon-text mt-0">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                3 days ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                    <div class="bold-line">💬 Discussion: How do you manage work-life balance in your PhD?</div>
                                    <div class="post-text">
                                        I wanted to open a space for us to talk honestly about mental wellbeing and sustainability in research. PhD life can be incredibly rewarding but also intensely demanding. How do you switch off? What routines help you stay productive without burning out?<br><br>
                                        No right answers here — just a community conversation. Drop your thoughts below 👇
                                    </div>
                                    <div class="resource-link-block">
                                        <span class="text-info">22 people</span>have responded to this discussion
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <button class="post-act-btn liked" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 31</button>
                                        <div class="post-act-sep"></div>
                                        <button class="post-act-btn" onclick="toggleComments('c3')"><i class="fi fi-rr-comment"></i> 2</button>
                                        {{-- <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                                    </div>
                                    <div class="comment-thread" id="c3" style="display:none;">
                                        <div class="comment-row">
                                            <div class="comment-av">TN</div>
                                            <div class="comment-bubble">
                                            <div class="comment-author">Tom Nguyen <span class="role-member">Member</span></div>
                                            <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                        </div>
                                        <div class="comment-row">
                                            <div class="comment-av">KL</div>
                                            <div class="comment-bubble">
                                            <div class="comment-author">Kezia Lim <span class="role-member">Member</span></div>
                                            <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ANNOUNCEMENT POST -->
                            <div class="rc-card post" data-type="announcements">
                                <div class="flex-item">
                                    <div class="left">
                                        AK
                                    </div>
                                    <div class="right">
                                        <span class="bold-line-sm">Dr. Aisha Khan</span>
                                        <span class="gen-badge dark-blue ms-1">Advisor</span>
                                        <div class="icon-text mt-0">
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                4 days ago
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-body">
                                    <div class="bold-line">🏆 Congratulations to our Community Members — ESRC Funding Round Results</div>
                                    <div class="post-text">
                                        Thrilled to share that three members of our UK Community have received ESRC funding in this round! A huge congratulations to each of you — your hard work and dedication is paying off. This community is brimming with talent.<br><br>
                                        For those who weren't successful this time, don't be discouraged — I'm happy to arrange 1-to-1 feedback sessions. Drop me a message.
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 89</button>
                                        <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-comment"></i> 0</button>
                                        {{-- <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab-feed -->
                        <!-- ════ EVENTS TAB ════ -->
                        <div id="tab-events" class="page-tab-content">
                            <div class="tab-header">
                                <div>
                                    <div class="bold-line">Upcoming Events</div>
                                    <div class="light-text mt-0">5 events scheduled for this community</div>
                                </div>
                                <button class="btn gen_btn" onclick="openEventModal()">
                                    Create Event
                                </button>
                            </div>
                            <!-- Feed filter -->
                            <div class="feed-filter mb-4">
                                <span class="filter-label">Type:</span>
                                <button class="filter-chip act">All <span class="filter-count-badge">3</span> </button>
                                <button class="filter-chip">Online <span class="filter-count-badge">2</span> </button>
                                <button class="filter-chip">In-Person <span class="filter-count-badge">1</span></button>
                            </div>
                            <!-- EVENT PREVIEW POST -->
                            <div class="rc-card post event">
                                <div class="event-body mt-0">
                                    <div class="event-date-box">
                                        <div class="event-month">May</div>
                                        <div class="event-day">17</div>
                                        <div class="event-weekday">Sat</div>
                                    </div>
                                    <div class="event-info">
                                        <div class="bold-line">Research Methods Workshop: Qualitative vs Quantitative</div>
                                        <div class="icon-text mt-0 mb-3">
                                            <span class="gen-badge orange">Online</span>
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                14:00–16:00 BST
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-computer"></i>
                                                Zoom (link on RSVP)
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-user"></i>
                                                Dr. Rachel Moore
                                            </span>
                                        </div>
                                        <div class="post-text">An interactive session exploring when and how to choose research methods. Ideal for postgraduate students designing their dissertations. Q&A session included — come with your questions!</div>
                                        <div class="d-flex mt-3">
                                            <span class="gen-badge me-1">
                                                <i class="fi fi-rr-flask"></i>
                                                PhD Students
                                            </span>
                                            <span class="gen-badge">
                                                <i class="fi fi-rr-book-open-cover"></i>
                                                Master's Students
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <div class="event-attendees">
                                            <div class="attendee-av person-av--navy">JM</div>
                                            <div class="attendee-av person-av--green">AM</div>
                                            <div class="attendee-av person-av--amber">DW</div>
                                            <div class="attendee-av person-av--purple">KL</div>
                                        </div>
                                        <span class="event-rsvp-count">+27 going</span>
                                        <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> RSVP</button>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card post event in-person">
                                <div class="event-body mt-0">
                                    <div class="event-date-box">
                                        <div class="event-month">Jun</div>
                                        <div class="event-day">03</div>
                                        <div class="event-weekday">Tue</div>
                                    </div>
                                    <div class="event-info">
                                        <div class="bold-line">UK Community Networking Night — London</div>
                                        <div class="icon-text mt-0 mb-3">
                                            <span class="gen-badge green">In-Person</span>
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                18:00–21:00 BST
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                King's College London, Strand
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-user"></i>
                                                Sara Reynolds
                                            </span>
                                        </div>
                                        <div class="post-text">An in-person evening for UK researchers to connect over drinks and light refreshments. Come meet fellow community members, share your work informally, and grow your network. Open to all levels — BSc to faculty.</div>
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <div class="event-attendees">
                                            <div class="attendee-av person-av--navy">JM</div>
                                            <div class="attendee-av person-av--green">AM</div>
                                            <div class="attendee-av person-av--amber">DW</div>
                                        </div>
                                        <span class="event-rsvp-count">+46 going</span>
                                        <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> RSVP</button>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card post event">
                                <div class="event-body mt-0">
                                    <div class="event-date-box">
                                        <div class="event-month">Jun</div>
                                        <div class="event-day">18</div>
                                        <div class="event-weekday">Wed</div>
                                    </div>
                                    <div class="event-info">
                                        <div class="bold-line">AI in Research: Ethics, Tools & Practical Use</div>
                                        <div class="icon-text mt-0 mb-3">
                                            <span class="gen-badge orange">Online</span>
                                            <span class="item">
                                                <i class="fi fi-rr-clock"></i>
                                                13:00–15:30 BST
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                University of Manchester + Online
                                            </span>
                                            <span class="item">
                                                <i class="fi fi-rr-user"></i>
                                                Prof. Peter Baxter
                                            </span>
                                        </div>
                                        <div class="post-text">A hybrid panel session exploring how AI tools are reshaping the research landscape — from literature review to data analysis. We'll discuss ethical implications and practical adoption strategies.</div>
                                    </div>
                                </div>
                                <div class="post-actions">
                                    <div class="inner">
                                        <div class="event-attendees">
                                            <div class="attendee-av person-av--navy">JM</div>
                                            <div class="attendee-av person-av--green">AM</div>
                                        </div>
                                        <span class="event-rsvp-count">+18 going</span>
                                        <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> RSVP</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab-events -->
                        <!-- ════ MEMBERS TAB ════ -->
                        <div id="tab-members" class="page-tab-content">
                            <div class="tab-header">
                                <div>
                                    <div class="bold-line">Community Members</div>
                                    <div class="light-text">1,247 members across the United Kingdom</div>
                                </div>
                                <input class="members-search" placeholder="Search members…"/>
                            </div>
                            <div class="rc-card mb-4">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-star"></i>
                                    </div>
                                    <span class="card-title-rc">Community Leadership</span>
                                </div>
                                <div class="flex-item-list mt-4">
                                    <div class="flex-item">
                                        <div class="left">
                                            RM
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">Dr. Rachel Moore</div>
                                            <div class="light-text mt-0">Senior Research Fellow · University of Birmingham</div>
                                        </div>
                                        <span class="gen-badge dark-blue">Advisor</span>
                                    </div>
                                    <div class="flex-item">
                                        <div class="left">
                                            JM
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">Prof. James Miller</div>
                                            <div class="light-text mt-0">Academic Advisor · University of Oxford</div>
                                        </div>
                                        <span class="gen-badge dark-blue">Advisor</span>
                                    </div>
                                    <div class="flex-item">
                                        <div class="left">
                                            SR
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">Sara Reynolds</div>
                                            <div class="light-text mt-0">PhD Computational Biology, Year 1</div>
                                        </div>
                                        <span class="gen-badge red">Ambassador</span>
                                    </div>
                                    <div class="flex-item">
                                        <div class="left">
                                            AK
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">Dr. Aisha Khan</div>
                                            <div class="light-text mt-0">Senior Lecturer · Aston University</div>
                                        </div>
                                        <span class="gen-badge">Secretary</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card mb-4">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <span class="card-title-rc">Members</span>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 mb-3">
                                        <div class="flex-item">
                                            <div class="left">
                                                TN
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">Tom Nguyen</div>
                                                <div class="light-text mt-0">MSc Data Science</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="flex-item">
                                            <div class="left">
                                                AM
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">Alex Murphy</div>
                                                <div class="light-text mt-0">BSc Psychology</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="flex-item">
                                            <div class="left">
                                                DW
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">Daniel Wright</div>
                                                <div class="light-text mt-0">PhD Economics</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="flex-item">
                                            <div class="left">
                                                KL
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">Kezia Lim</div>
                                                <div class="light-text mt-0">MSc Neuroscience</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab-members -->
                        <!-- ════ ABOUT TAB ════ -->
                        <div id="tab-about" class="page-tab-content">
                            <div class="rc-card mb-4">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-info"></i>
                                    </div>
                                    <span class="card-title-rc">About This Community</span>
                                </div>
                                <p class="about-description mt-3">
                                    The United Kingdom Community is a national hub for researchers, academics and students based across the UK. We bring together people from diverse disciplines and institutions to foster collaboration, share knowledge and support one another's research journeys.<br><br>
                                    Whether you're a first-year undergraduate writing your first essay or a tenured professor leading a major funded project, you are welcome here. Our community hosts regular events, workshops and discussions — all designed to help you grow as a researcher and as a person.
                                </p>
                                <div class="stat-list">
                                    <div class="stat-row">
                                        <i class="fi fi-rr-marker"></i>
                                        <span class="stat-label">Location</span>
                                        <span class="stat-val">United Kingdom</span>
                                    </div>
                                    <div class="stat-row">
                                        <i class="fi fi-rr-clock"></i>
                                        <span class="stat-label">Timezone</span>
                                        <span class="stat-val">Europe/London (GMT+0)</span>
                                    </div>
                                    <div class="stat-row">
                                        <i class="fi fi-rr-eye"></i>
                                        <span class="stat-label">Visibility</span>
                                        <span class="stat-val">Public</span>
                                    </div>
                                    <div class="stat-row">
                                        <i class="fi fi-rr-route"></i>
                                        <span class="stat-label">Founded</span>
                                        <span class="stat-val">January 2023</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card mb-4">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-rules"></i>
                                    </div>
                                    <span class="card-title-rc">Community Guidelines</span>
                                </div>
                                <div class="mt-3">
                                    <div class="guideline-item">
                                        <div class="guideline-icon"><i class="fi fi-rr-handshake"></i></div>
                                        <div class="guideline-text"><span class="bold-line-sm">Be respectful</span> — Engage with kindness and professionalism. Debate ideas, not people.</div>
                                    </div>
                                    <div class="guideline-item">
                                        <div class="guideline-icon"><i class="fi fi-rr-location-crosshairs"></i></div>
                                        <div class="guideline-text"><span class="bold-line-sm">Stay on topic</span> — Keep posts relevant to research, academia and the community's interests.</div>
                                    </div>
                                    <div class="guideline-item">
                                        <div class="guideline-icon"><i class="fi fi-rr-check-circle"></i></div>
                                        <div class="guideline-text"><span class="bold-line-sm">Credit your sources</span> — When sharing research or resources, attribute properly.</div>
                                    </div>
                                    <div class="guideline-item">
                                        <div class="guideline-icon"><i class="fi fi-rr-shield"></i></div>
                                        <div class="guideline-text"><span class="bold-line-sm">No spam or self-promotion</span> — Commercial promotion is not permitted without admin approval.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab-about -->
                    </div>
                    <!-- /left column -->
                    <!-- ── SIDEBAR ── -->
                    <div class="col-lg-4 right-side">
                        <!-- About -->
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">About This Community</span>
                                <span class="light-text">In-Country Community</span>
                            </div>
                            <p class="about-text">A national hub for UK-based researchers, academics &amp; students to connect, collaborate and grow.</p>
                            <div class="stat-list">
                                <div class="stat-row">
                                    <i class="fi fi-rr-users"></i>
                                    <span class="stat-label">Members</span>
                                    <span class="stat-val">1,247</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-globe"></i>
                                    <span class="stat-label">Type</span>
                                    <span class="stat-val">Country</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-lock"></i>
                                    <span class="stat-label">Join Policy</span>
                                    <span class="stat-val">Request to Join</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-calendar"></i>
                                    <span class="stat-label">Events</span>
                                    <span class="stat-val">34 hosted</span>
                                </div>
                            </div>
                        </div>
                        <!-- Upcoming Events -->
                        <div class="rc-card mb-4">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-calendar"></i>
                                </div>
                                <span class="card-title-rc">Upcoming Events</span>
                            </div>
                            <div class="event-list mt-2">
                                <div class="event-item">
                                    <div class="date">
                                        <div class="month">May</div>
                                        <div class="day">17</div>
                                    </div>
                                    <div class="info">
                                        <div class="bold-line-sm">Research Methods Workshop</div>
                                        <div class="light-text">14:00 BST · Online</div>
                                    </div>
                                </div>
                                <div class="event-item">
                                    <div class="date">
                                        <div class="month">Jun</div>
                                        <div class="day">3</div>
                                    </div>
                                    <div class="info">
                                        <div class="bold-line-sm">UK Community Networking Night</div>
                                        <div class="light-text">18:00 BST · London</div>
                                    </div>
                                </div>
                                <div class="event-item">
                                    <div class="date">
                                        <div class="month">Jun</div>
                                        <div class="day">18</div>
                                    </div>
                                    <div class="info">
                                        <div class="bold-line-sm">AI in Research: Ethics &amp; Tools</div>
                                        <div class="light-text">13:00 BST · Hybrid</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Leadership -->
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub">
                                <div class="card-icon">
                                    <i class="fi fi-rr-star"></i>
                                </div>
                                <span class="card-title-rc">Community Leaders</span>
                                <span class="light-text">United Kingdom Community</span>
                            </div>
                            <div class="flex-item-list mt-2">
                                <div class="flex-item">
                                    <div class="left">
                                        RM
                                    </div>
                                    <div class="right">
                                        <div class="bold-line-sm">Dr. Rachel Moore</div>
                                        <div class="light-text mt-0">Senior Research Fellow</div>
                                    </div>
                                    <span class="gen-badge dark-blue">Advisor</span>
                                </div>
                                <div class="flex-item">
                                    <div class="left">
                                        JM
                                    </div>
                                    <div class="right">
                                        <div class="bold-line-sm">Prof. James Miller</div>
                                        <div class="light-text mt-0">Academic Advisor</div>
                                    </div>
                                    <span class="gen-badge dark-blue">Advisor</span>
                                </div>
                                <div class="flex-item">
                                    <div class="left">
                                        SR
                                    </div>
                                    <div class="right">
                                        <div class="bold-line-sm">Sara Reynolds</div>
                                        <div class="light-text mt-0">PhD Computational Biology</div>
                                    </div>
                                    <span class="gen-badge red">Ambassador</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /sidebar -->
                </div>
                <div class="row manage-event d-none">
                    <div class="col-md-12">
                        sdfhdjkf
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
    /* ── TAB SWITCHING ── */
    // function switchTab(tab, btn) {

    //     // hide manage event when any tab clicked
    //     document.querySelector('.manage-event').classList.add('d-none');

    //     document.querySelectorAll('.page-tab-content').forEach(el => el.classList.remove('active'));
    //     document.querySelectorAll('.ctab').forEach(el => el.classList.remove('act'));
    //     document.getElementById('tab-' + tab).classList.add('active');
    //     if (btn) {
    //         btn.classList.add('act');
    //     } else {
    //         document.querySelectorAll('.ctab').forEach(b => {
    //             if (b.getAttribute('onclick') && b.getAttribute('onclick').includes("'" + tab + "'")) b.classList.add('act');
    //         });
    //     }
    // }
    function switchTab(tab, btn) {

        // hide manage event
        document.querySelector('.manage-event').classList.add('d-none');

        // show tab-content row
        document.querySelector('.tab-content').classList.remove('d-none');

        document.querySelectorAll('.page-tab-content').forEach(el => {
            el.classList.remove('active');
        });

        document.querySelectorAll('.ctab').forEach(el => {
            el.classList.remove('act');
        });

        document.getElementById('tab-' + tab).classList.add('active');

        if (btn) {

            btn.classList.add('act');

        } else {

            document.querySelectorAll('.ctab').forEach(b => {

                if (
                    b.getAttribute('onclick') &&
                    b.getAttribute('onclick').includes("'" + tab + "'")
                ) {
                    b.classList.add('act');
                }

            });

        }

    }

    /* ── COMPOSE ── */
    function openCompose() {
        document.getElementById('composeExpanded').classList.add('open');
        document.getElementById('composeBox').classList.add('focused');
    }

    function setComposeType(type, btn) {
        document.querySelectorAll('.ctype-tab').forEach(b => b.classList.remove('act'));
        btn.classList.add('act');
    }

    function submitPost() {
        const text = document.getElementById('composeText').value.trim();
        if (!text) return;
        showToast('Post published to UK Community!');
        document.getElementById('composeText').value = '';
        document.getElementById('composeExpanded').classList.remove('open');
        document.getElementById('composeBox').classList.remove('focused');
    }

    /* ── LIKE ── */
    function toggleLike(btn) {
        btn.classList.toggle('liked');
        const html = btn.innerHTML;
        const num = parseInt(html.replace(/<[^>]*>/g, '').trim());
        const liked = btn.classList.contains('liked');
        const icon = liked ? '<i class="fi fi-sr-heart"></i>' : '<i class="fi fi-rr-heart"></i>';
        btn.innerHTML = icon + ' ' + (liked ? num + 1 : num - 1);
    }

    /* ── JOIN ── */
    function toggleJoin() {
        const btn = document.getElementById('joinBtn');
        const isJoined = btn.classList.contains('btn-joined');
        if (isJoined) {
            btn.className = 'btn-join';
            btn.innerHTML = '<i class="fi fi-rr-plus"></i> Join Community';
            showToast('You have left the community.');
        } else {
            btn.className = 'btn-joined';
            btn.innerHTML = '<i class="fi fi-sr-check-circle"></i> Joined';
            showToast('You joined the UK Community!');
        }
    }

    /* ── RSVP ── */
    function toggleRsvp(btn) {
        const isGoing = btn.classList.contains('going');
        if (isGoing) {
            btn.className = 'rsvp';
            btn.innerHTML = '<i class="fi fi-rr-check"></i> RSVP';
            showToast('RSVP cancelled.');
        } else {
            btn.className = 'rsvp going';
            btn.innerHTML = '<i class="fi fi-rr-check-circle"></i> Going';
            showToast("You're going! Event added to your calendar.");
        }
    }

    /* ── COMMENTS ── */
    function toggleComments(id) {
        const el = document.getElementById(id);

        if (el) {
            el.style.display =
                el.style.display === 'none'
                    ? 'block'
                    : 'none';
        }
    }

    /* ── EVENT MODAL ── */
    function openEventModal() {
        document.getElementById('eventModal').classList.remove('hidden');
        document.getElementById('composeExpanded').classList.remove('open');
    }

    function closeEventModal() {
        document.getElementById('eventModal').classList.add('hidden');
    }

    function closeModalOutside(e) {
        if (e.target === document.getElementById('eventModal')) closeEventModal();
    }

    function submitEvent() {
        showToast('Event created and published!');
        closeEventModal();
    }

    /* ── FEED FILTER ── */
    function filterFeed(type, btn) {
        document.querySelectorAll('.feed-filter .filter-chip').forEach(b => b.classList.remove('act'));
        btn.classList.add('act');
        const cards = document.querySelectorAll('#tab-feed [data-type]');
        cards.forEach(c => {
            c.style.display = (type === 'all' || c.dataset.type === type) ? '' : 'none';
        });
    }

    /* ── TOAST ── */
    function showToast(msg) {
        const toast = document.getElementById('toast');
        document.getElementById('toastMsg').textContent = msg;
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => {
            toast.style.transform = 'translateY(80px)';
            toast.style.opacity = '0';
        }, 3000);
    } 

    /* ── EDITOR ── */
    function initQuillEditors() {

        var Font = Quill.import('formats/font');
        Font.whitelist = [
            'sans','serif','monospace','arial','roboto',
            'times','courier','georgia','verdana','tahoma'
        ];
        Quill.register(Font, true);

        var SizeStyle = Quill.import('attributors/style/size');
        SizeStyle.whitelist = [
            '10px','12px','14px','16px','18px','24px','32px','48px'
        ];
        Quill.register(SizeStyle, true);

        var toolbarOptions = [
            [{ header: [1, 2, false] }],
            [{ font: Font.whitelist }],
            [{ size: SizeStyle.whitelist }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link'],
            ['clean']
        ];

        $('.editor').each(function () {

            if ($(this).data('quill')) return;

            var editor = this;
            var textarea = $(this).prev('.description')[0];

            var quill = new Quill(editor, {
                theme: 'snow',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });

        });
    }

    initQuillEditors();

    /* ── FILE UPLOAD TEXT ── */
    function showFileName(input) {
        if (input.files.length > 0) {
            document.getElementById("fileText").innerText = input.files[0].name;
        }
    }

    /* ── LINK ADD ── */
    $(".link-field").hide();
    $(".add-link").click(function(){
        $(".link-field").toggle();
    });

    /* ── MANAGE EVENT ── */
    document.querySelector('.manage-btn').addEventListener('click', function () {

        const tabContent = document.querySelector('.tab-content');
        const manageEvent = document.querySelector('.manage-event');

        // IF MANAGE EVENT IS HIDDEN
        if (manageEvent.classList.contains('d-none')) {

            // hide tab section
            tabContent.classList.add('d-none');

            // show manage section
            manageEvent.classList.remove('d-none');

            // remove active tabs
            document.querySelectorAll('.ctab').forEach(el => {
                el.classList.remove('act');
            });

        } 
        
        // IF MANAGE EVENT IS ALREADY OPEN
        else {

            // hide manage section
            manageEvent.classList.add('d-none');

            // show tab section again
            tabContent.classList.remove('d-none');

            // back to default feed tab
            switchTab('feed');

        }

    });
</script>
@endpush