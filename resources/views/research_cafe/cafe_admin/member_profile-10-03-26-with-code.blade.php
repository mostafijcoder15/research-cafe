@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Member Profile @endpush
@push('css')
<style>
    :root {
	--bg: #f4f3f8;
	--accent: #d4472a;
	--accent-hover: #e05a3a;
	--accent-muted: rgba(212, 71, 42, 0.09);
	--purple: #2d2b55;
	--purple-mid: #3a3870;
	--purple-light: #4a4888;
	--purple-soft: rgba(45, 43, 85, 0.07);
	--text-primary: #1e1c3a;
	--text-secondary: #3d3b68;
	--text-muted: #8886aa;
	--card-bg: #ffffff;
	--card-border: rgba(45, 43, 85, 0.10);
	--divider: rgba(45, 43, 85, 0.08);
}

/* ── BUTTONS ── */
.btn-rc-primary {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 7px 15px;
	border-radius: 8px;
	font-size: 13px;
	font-weight: 600;
	font-family: 'Assistant', sans-serif;
	cursor: pointer;
	transition: all 0.18s;
	border: none;
	background: var(--accent);
	color: #fff;
}

.btn-rc-primary:hover {
	background: var(--accent-hover);
	color: #fff;
}

.btn-rc-ghost {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 7px 15px;
	border-radius: 8px;
	font-size: 13px;
	font-weight: 600;
	font-family: 'Assistant', sans-serif;
	cursor: pointer;
	transition: all 0.18s;
	background: #fff;
	color: var(--text-secondary);
	border: 1px solid var(--card-border);
}

.btn-rc-ghost:hover {
	background: var(--bg);
}

.btn-edit {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	padding: 4px 11px;
	border-radius: 6px;
	font-size: 12px;
	font-weight: 600;
	font-family: 'Assistant', sans-serif;
	cursor: pointer;
	transition: all 0.18s;
	background: none;
	border: 1px solid var(--card-border);
	color: var(--text-muted);
}

.btn-edit:hover {
	background: var(--purple-soft);
	color: var(--purple);
	border-color: rgba(45, 43, 85, 0.2);
}

.btn-edit i {
	font-size: 11px;
    top: 2px;
    position: relative;
}

/* ── PROFILE HERO ── */
.profile-hero {
	background: var(--card-bg);
	border: 1px solid var(--card-border);
	border-radius: 20px;
	overflow: hidden;
	margin-bottom: 1.25rem;
	animation: fadeUp 0.35s ease both;
}

@keyframes fadeUp {
	from {
		opacity: 0;
		transform: translateY(10px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

.hero-banner {
	height: 60px;
	background: linear-gradient(135deg, #2d2b55 0%, #4a4888 55%, #3a3870 100%);
	position: relative;
	overflow: hidden;
}

.hero-banner::before {
	content: '';
	position: absolute;
	inset: 0;
	background: radial-gradient(circle at 18% 50%, rgba(212, 71, 42, 0.28) 0%, transparent 45%), radial-gradient(circle at 78% 30%, rgba(255, 255, 255, 0.06) 0%, transparent 40%);
}

.hero-body {
	padding: 0 2rem 1.5rem;
	display: flex;
	align-items: flex-end;
	gap: 1.5rem;
	flex-wrap: wrap;
}

.avatar-wrap {
	position: relative;
	margin-top: -34px;
	flex-shrink: 0;
}

.avatar-main {
	width: 84px;
	height: 84px;
	border-radius: 16px;
	background: linear-gradient(135deg, #2d2b55, #d4472a);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 30px;
	font-weight: 800;
	color: white;
	border: 4px solid #ffffff;
	position: relative;
}

.avatar-flag {
	position: absolute;
	bottom: -4px;
	right: -4px;
	width: 22px;
	border-radius: 5px;
	border: 2px solid #ffffff;
	font-size: 13px;
	display: flex;
	align-items: center;
	justify-content: center;
	background: transparent;
}

.online-indicator {
	position: absolute;
	top: 4px;
	left: 4px;
	width: 11px;
	height: 11px;
	border-radius: 50%;
	background: #22c55e;
	border: 2px solid #ffffff;
}

.hero-info {
	flex: 1;
	padding-top: 0.6rem;
	min-width: 200px;
}

.hero-name {
	font-size: 1.6rem;
	font-weight: 800;
	color: var(--text-primary);
	letter-spacing: -0.02em;
	margin-bottom: 6px;
}

.hero-actions {
	display: flex;
	align-items: center;
	gap: 0.6rem;
	padding-top: 0.6rem;
	margin-left: auto;
}

.hero-actions button .fi{
    top: 2px;
    position: relative;
}

.member-id-badge {
	font-size: 12px;
	color: var(--purple-mid);
	background: var(--purple-soft);
	border: 1px solid rgba(45, 43, 85, 0.12);
	padding: 3px 10px;
	border-radius: 20px;
	font-weight: 600;
}

.gen-bdg-bold {
    font-size: 12px;
    font-weight: 700;
    color: #2d2b55;
    background: rgba(45, 43, 85, 0.07);
    border-radius: 5px;
    padding: 3px 10px;
    letter-spacing: 0.06em;
    display: inline-block;
    width: fit-content;
    white-space: nowrap;
}

.role-pill {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 600;
	background: rgba(45, 43, 85, 0.09);
	color: var(--purple-mid);
}

.gen-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 400;
    white-space: nowrap;
    background: #e5e4f2;
}

.gen-badge.green {
    background: rgba(42, 158, 138, 0.10);
    border-color: rgba(42, 158, 138, 0.25);
    color: #1e7a6a;
}

.gen-badge.red {
    background: rgba(212, 71, 42, 0.09);
    border-color: rgba(212, 71, 42, 0.25);
    color: #d4472a;
}

.role-pill .dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: var(--purple-light);
}

.status-chip {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 11px;
	font-weight: 700;
}

.gen-badge .dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
}

.status-active {
	background: rgba(34, 197, 94, 0.10);
	color: #166534;
}

.gen-badge .dot {
	background: #22c55e;
}

.quick-stats {
	display: flex;
	border-top: 1px solid var(--divider);
}

.qs-item {
	flex: 1;
	padding: 13px 0;
	text-align: center;
	border-right: 1px solid var(--divider);
}

.qs-item:last-child {
	border-right: none;
}

.qs-num {
	font-size: 1.2rem;
	font-weight: 800;
	color: var(--purple);
	line-height: 1;
	margin-bottom: 3px;
}

.qs-num .fi {
	font-size: 1rem;
}

.qs-label {
	font-size: 10.5px;
	font-weight: 600;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.07em;
}

/* ── CARD ── */
.rc-card {
	background: var(--card-bg);
	border: 1px solid var(--card-border) !important;
	border-radius: 16px !important;
	overflow: hidden;
	animation: fadeUp 0.35s ease 0.08s both;
}

.rc-card .card-header {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 1rem 1.25rem;
	border-bottom: 1px solid var(--divider);
	background: transparent;
}

.card-icon {
	width: 30px;
	height: 30px;
	border-radius: 8px;
	background: var(--purple-soft);
	display: flex;
	justify-content: center;
	color: var(--purple-mid);
	flex-shrink: 0;
    line-height: 34px;
}

.card-icon i {
	font-size: 14px;
}

.card-title-text {
	font-size: 13.5px;
	font-weight: 700;
	color: var(--text-primary);
	margin: 0;
}

.card-header-right {
	margin-left: auto;
	display: flex;
	align-items: center;
	gap: 8px;
}

.rc-card .card-body {
	padding: 0;
}

/* ── INFO ROWS ── */
.info-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 10px 1.25rem;
	border-bottom: 1px solid var(--divider);
}

.info-row:last-child {
	border-bottom: none;
}

.info-label {
	font-size: 12.5px;
	font-weight: 500;
	color: var(--text-muted);
}

.info-value {
	font-size: 13px;
	font-weight: 700;
	color: var(--text-primary);
	text-align: right;
}

.info-value.light {
	font-weight: 400;
	color: var(--text-secondary);
}

/* ── BADGES ── */
.badge-purple {
	background: rgba(45, 43, 85, 0.09);
	color: var(--purple-mid);
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 11.5px;
	font-weight: 700;
}

.badge-yes {
	background: rgba(34, 197, 94, 0.10);
	color: #166534;
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 11.5px;
	font-weight: 700;
}

.badge-basic {
	background: rgba(45, 43, 85, 0.07);
	color: var(--purple-mid);
	border: 1px solid rgba(45, 43, 85, 0.12);
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 11.5px;
	font-weight: 700;
}

/* ── INNER HEADING ── */
.inner-heading {
	font-size: 10.5px;
	font-weight: 700;
	letter-spacing: 0.09em;
	text-transform: uppercase;
	color: var(--text-muted);
	padding: 10px 1.25rem 4px;
}

/* ── PURPOSE LIST ── */
.purpose-list {
	list-style: none;
	padding: 4px 1.25rem 1rem;
	display: flex;
	flex-direction: column;
	gap: 6px;
}

.purpose-list li {
	display: flex;
	align-items: flex-start;
	gap: 9px;
	font-size: 13px;
	color: var(--text-secondary);
	line-height: 1.5;
	font-weight: 500;
}

.purpose-list li::before {
	content: '';
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: var(--accent);
	margin-top: 5px;
	flex-shrink: 0;
}

/* ── PLATFORM TOGGLES ── */
.toggle-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 10px 1.25rem;
	border-bottom: 1px solid var(--divider);
}

.toggle-label {
	font-size: 13px;
	font-weight: 500;
	color: var(--text-secondary);
}

.toggle-group {
	display: flex;
	gap: 5px;
}

.tog {
	display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 400;
    white-space: nowrap;
    background: #e5e4f2;
    border: none;
}

.tog:hover {
	border-color: rgba(45, 43, 85, 0.2);
	color: var(--text-secondary);
}

.tog.active-yes {
	background: rgba(34, 197, 94, 0.10);
	border-color: rgba(34, 197, 94, 0.3);
	color: #166534;
}

.tog.active-no {
	background: rgba(212, 71, 42, 0.09);
	border-color: rgba(212, 71, 42, 0.25);
	color: var(--accent);
}

/* ── ADMIN NOTE ── */
.note-wrap {
	padding: 0.5rem 1.25rem 1.25rem;
}

.note-display {
	background: rgba(45, 43, 85, 0.03);
	border: 1px solid var(--divider);
	border-radius: 8px;
	padding: 10px 13px;
	font-size: 13px;
	color: var(--text-muted);
	font-style: italic;
	line-height: 1.6;
	min-height: 52px;
	cursor: pointer;
	transition: border-color 0.2s;
}

.note-display:hover {
	border-color: rgba(45, 43, 85, 0.18);
}

.note-edit-wrap {
	display: none;
	flex-direction: column;
	gap: 8px;
}

.note-edit-wrap.active {
	display: flex;
}

.note-display.hidden {
	display: none;
}

.note-textarea {
	width: 100%;
	border: 1.5px solid rgba(45, 43, 85, 0.2);
	border-radius: 8px;
	padding: 10px 13px;
	font-size: 13px;
	font-family: 'Assistant', sans-serif;
	color: var(--text-primary);
	background: #fff;
	resize: vertical;
	min-height: 80px;
	outline: none;
	line-height: 1.6;
	transition: border-color 0.2s;
}

.note-textarea:focus {
	border-color: var(--purple);
}

.note-actions {
	display: flex;
	gap: 8px;
	justify-content: flex-end;
}

.note-btn {
	padding: 5px 14px;
	border-radius: 7px;
	font-size: 12px;
	font-weight: 600;
	font-family: 'Assistant', sans-serif;
	cursor: pointer;
	transition: all 0.18s;
	border: none;
}

.note-btn-save {
	background: var(--purple);
	color: #fff;
}

.note-btn-save:hover {
	background: var(--purple-mid);
}

.note-btn-cancel {
	background: var(--bg);
	color: var(--text-muted);
	border: 1px solid var(--card-border);
}

.note-btn-cancel:hover {
	background: rgba(45, 43, 85, 0.06);
}

/* ── TIMELINE ── */
.timeline {
	padding: 0.25rem 1.25rem;
}

.tl-item {
	display: flex;
	gap: 13px;
	padding: 11px 0;
	border-bottom: 1px solid var(--divider);
}

.tl-item:last-child {
	border-bottom: none;
}

.tl-dot-wrap {
	display: flex;
	flex-direction: column;
	align-items: center;
	flex-shrink: 0;
	width: 16px;
	padding-top: 3px;
}

.tl-dot {
	width: 9px;
	height: 9px;
	border-radius: 50%;
	flex-shrink: 0;
}

.tl-line {
	width: 1px;
	flex: 1;
	background: var(--divider);
	margin-top: 4px;
	min-height: 14px;
}

.tl-item:last-child .tl-line {
	display: none;
}

.tl-title {
	font-size: 13px;
	font-weight: 600;
	color: var(--text-primary);
}

.tl-desc {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 2px;
}

.tl-time {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 3px;
	font-weight: 500;
}

/* ── ENGAGEMENT SECTION ── */
.engage-section {
	background: var(--card-bg);
	border: 1px solid var(--card-border);
	border-radius: 16px;
	overflow: hidden;
	animation: fadeUp 0.35s ease 0.15s both;
}

.engage-header {
	padding: 1.1rem 1.5rem 0;
	border-bottom: 1px solid var(--divider);
}

.engage-title {
	font-size: 14px;
	font-weight: 700;
	color: var(--text-primary);
}

.sum-chip {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 4px 12px;
	border-radius: 4px;
	font-size: 12px;
	font-weight: 600;
	border: 1px solid;
}

.sum-chip span {
	font-size: 15px;
	font-weight: 800;
}

.sum-chip-event {
	background: rgba(45, 43, 85, 0.07);
	color: var(--purple-mid);
	border-color: rgba(45, 43, 85, 0.12);
}

.sum-chip-workshop {
	background: rgba(212, 71, 42, 0.08);
	color: var(--accent);
	border-color: rgba(212, 71, 42, 0.18);
}

.sum-chip-course {
	background: rgba(42, 142, 160, 0.09);
	color: #1a6678;
	border-color: rgba(42, 142, 160, 0.18);
}

.engage-tabs {
	display: flex;
}

.etab {
	padding: 10px 22px;
	font-size: 13px;
	font-weight: 600;
	color: var(--text-muted);
	cursor: pointer;
	border-bottom: 2px solid transparent;
	transition: all 0.18s;
	display: flex;
	align-items: center;
	gap: 7px;
	user-select: none;
}

.etab:hover {
	color: var(--text-secondary);
}

.etab.active.tab-event {
	color: var(--purple);
	border-bottom-color: var(--purple);
}

.etab.active.tab-workshop {
	color: var(--accent);
	border-bottom-color: var(--accent);
}

.etab.active.tab-course {
	color: #1a6678;
	border-bottom-color: #1a6678;
}

.etab i {
	font-size: 13px;
}

.etab-count {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 18px;
	height: 18px;
	border-radius: 50%;
	font-size: 10px;
	font-weight: 800;
	background: var(--purple-soft);
	color: var(--purple-mid);
}

.etab.active.tab-workshop .etab-count {
	background: rgba(212, 71, 42, 0.09);
	color: var(--accent);
}

.etab.active.tab-course .etab-count {
	background: rgba(42, 142, 160, 0.09);
	color: #1a6678;
}

.tab-panel {
	display: none;
}

.tab-panel.active {
	display: block;
}

/* ── DATA TABLE ── */
.data-table {
	width: 100%;
	border-collapse: collapse;
}

.data-table thead tr {
	background: rgba(45, 43, 85, 0.03);
}

.data-table th {
	padding: 10px 1.25rem;
	text-align: left;
	font-size: 10.5px;
	font-weight: 700;
	letter-spacing: 0.08em;
	text-transform: uppercase;
	color: var(--text-muted);
	border-bottom: 1px solid var(--divider);
	white-space: nowrap;
}

.data-table td {
	padding: 13px 1.25rem;
	font-size: 13px;
	border-bottom: 1px solid var(--divider);
	vertical-align: middle;
}

.data-table tbody tr:last-child td {
	border-bottom: none;
}

.data-table tbody tr:hover {
	background: rgba(45, 43, 85, 0.02);
}

.cell-name {
	font-weight: 700;
	color: var(--text-primary);
}

.theme-bold {
    font-size: 14px;
    font-weight: 600;
    color: #50519e;
    letter-spacing: -0.01em;
}

.theme-bold small {
	display: block;
	font-size: 11.5px;
	font-weight: 400;
	color: var(--text-muted);
	margin-top: 2px;
}

.cell-date {
	font-size: 13px;
	font-weight: 400;
	white-space: nowrap;
}

.cell-date small {
	display: block;
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
}

.cell-amount {
	font-size: 13px;
	font-weight: 700;
	color: var(--text-primary);
	white-space: nowrap;
}

.cell-amount.free {
	color: #166634;
}

.pill {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	padding: 3px 10px;
	border-radius: 20px;
	font-size: 11px;
	font-weight: 700;
	white-space: nowrap;
}

.pill-dot {
	width: 5px;
	height: 5px;
	border-radius: 50%;
    margin-top: 2px;
}

.pill-completed {
	background: rgba(34, 197, 94, 0.10);
	color: #166634;
}

.gen-badge.green .pill-dot {
	background: #22c55e;
}

.pill-upcoming {
	background: rgba(212, 71, 42, 0.09);
	color: var(--accent);
}

.gen-badge.red .pill-dot {
	background: var(--accent);
}

.gen-badge.blue {
	background: #def4ff;
    color: #39afff;
}

.gen-badge.blue .pill-dot {
	background: #39afff;
}

.fmt-badge {
	display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 400;
    font-size: 11px;
    color: var(--text-muted);
}
.fmt-badge .fi {
	margin-top: 2px;
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/registered-member-list') }}">Manage members</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12">
                <!-- ── PROFILE HERO ── -->
                <div class="profile-hero mb-4">
                <div class="hero-banner"></div>
                <div class="hero-body">
                    <div class="avatar-wrap">
                        <div class="avatar-main">
                            {{ strtoupper(substr($registeredMember->first_name,0,1) . substr($registeredMember->last_name,0,1)) }}
                            <div class="online-indicator"></div>
                            <div class="avatar-flag">
                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="hero-info">
                        <div class="hero-name">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mt-1">
                            @if($registeredMember->membership_number)  
                                <span class="gen-bdg-bold">ID: {{$registeredMember->membership_number}}</span>
                            @endif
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
                            <span class="gen-badge">{{ in_array($registeredMember->current_level, array_keys($levelMap)) ? $levelMap[$registeredMember->current_level] : '' }}</span>
                            <span class="gen-badge green"><span class="dot"></span>Active</span>
                        </div>
                    </div>
                    <div class="hero-actions">
                        <button class="btn-rc-ghost">
                        <i class="fi fi-rr-comment-alt"></i> Message
                        </button>
                        <button class="btn-rc-primary" id="heroModBtn" onclick="toggleModerator()">
                        <i class="fi fi-rr-user-add"></i> Make Moderator
                        </button>
                    </div>
                </div>
                <div class="quick-stats">
                    <div class="qs-item">
                        <div class="qs-num"><i class="fi fi-rr-marker"></i></div>
                        <div class="qs-label">United Kingdom</div>
                    </div>
                    <div class="qs-item">
                        <div class="qs-num">0</div>
                        <div class="qs-label">Q&amp;A Posts</div>
                    </div>
                    <div class="qs-item">
                        <div class="qs-num">0</div>
                        <div class="qs-label">Community Posts</div>
                    </div>
                    <div class="qs-item">
                        <div class="qs-num">Basic</div>
                        <div class="qs-label">Membership</div>
                    </div>
                    <div class="qs-item">
                        <div class="qs-num">01 Mar</div>
                        <div class="qs-label">Joined</div>
                    </div>
                </div>
                </div>
                <!-- ── ROW 1 ── -->
                <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-user"></i></div>
                            <span class="card-title-text">Personal Information</span>
                            <div class="card-header-right">
                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#modal-personal">
                            <i class="fi fi-rr-edit"></i> Edit
                            </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="info-row"><span class="info-label">Full Name</span><span class="info-value" id="d-name">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</span></div>
                            <div class="info-row"><span class="info-label">Email Address</span><span class="info-value light" id="d-email">{{$registeredMember->email }}</span></div>
                            <div class="info-row"><span class="info-label">Date of Birth</span><span class="info-value" id="d-dob">{{date('d M Y', strtotime($registeredMember->dob))}}</span></div>
                            <div class="info-row"><span class="info-label">Gender</span><span class="info-value" id="d-gender">
                                {{ 
                                $registeredMember->gender === 'male' 
                                    ? 'Male' 
                                    : ($registeredMember->gender === 'female' ? 'Female' : 'Not Specified') 
                                }}
                            </span></div>
                            @if(cn($registeredMember,'country'))
                                <div class="info-row"><span class="info-label">Nationality</span><span class="info-value" id="d-nationality">{{cn($registeredMember,'country.name')}}</span></div>
                            @endif
                            @if($registeredMember->last_logged_at)
                                 <div class="info-row"><span class="info-label">Last Login</span><span class="info-value light">{{utc_to_ltz($registeredMember->last_logged_at, 'd M Y g:i A', local_tz($adminUser))}}</span></div> 
                            @endif
                            <div class="info-row"><span class="info-label">Account Created</span><span class="info-value light">{{ date('d M Y', strtotime($registeredMember->created_at))}}</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-credit-card"></i></div>
                            <span class="card-title-text">Membership Details</span>
                            <div class="card-header-right">
                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#modal-membership">
                            <i class="fi fi-rr-edit"></i> Edit
                            </button>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($registeredMember->membership_number)  
                                <div class="info-row"><span class="info-label">Member ID</span><span class="info-value light">{{$registeredMember->membership_number}}</span></div> 
                            @endif
                            
                            <div class="info-row"><span class="info-label">Joining Date</span><span class="info-value">{{ date('d M Y', strtotime($registeredMember->created_at))}}</span></div>
                            <div class="info-row"><span class="info-label">Membership Type</span><span class="info-value"><span class="gen-badge">Basic</span></span></div>
                            <div class="info-row"><span class="info-label">Account Status</span><span class="info-value"><span class="gen-badge green">✓ Active</span></span></div>
                        </div>
                    </div>
                </div>
                </div>
                <!-- ── ROW 2 ── -->
                <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-graduation-cap"></i></div>
                            <span class="card-title-text">Academic &amp; Institute</span>
                            <div class="card-header-right">
                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#modal-academic">
                            <i class="fi fi-rr-edit"></i> Edit
                            </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="info-row"><span class="info-label">Location</span><span class="info-value light">N/A</span></div>
                            <div class="info-row"><span class="info-label">Institute</span><span class="info-value light">Not specified</span></div>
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
                            <div class="info-row"><span class="info-label">Current Status</span><span class="info-value"><span class="gen-badge">{{ in_array($registeredMember->current_level, array_keys($levelMap)) ? $levelMap[$registeredMember->current_level] : '' }}</span></span></div>

                            @php
                                $academicLevels = [
                                    '00' => 'Below Undergraduate',
                                    '01' => 'Undergraduate',
                                    '02' => 'PostGraduate',
                                    '03' => 'PhD Student',
                                    '04' => 'PhD Candidate',
                                    '05' => 'Post PhD or Higher',
                                    '06' => 'Degree',
                                    '07' => 'Bachelor',
                                    '08' => 'Masters',
                                    '09' => 'MPhil',
                                    '10' => 'Post Doctoral',
                                ];
                            @endphp
                            <div class="info-row"><span class="info-label">Highest Qualification</span><span class="info-value">{{ in_array($registeredMember->height_academic_level, array_keys($academicLevels)) ? $academicLevels[$registeredMember->height_academic_level] : '' }}</span></div>
                            <div class="info-row"><span class="info-label">Field of Study</span><span class="info-value light">Not specified</span></div>
                            <div class="info-row"><span class="info-label">Target PhD Country</span><span class="info-value light">Not specified</span></div>
                            <div class="inner-heading">Purpose of Joining</div>
                            <ul class="purpose-list">
                            <li>To learn research skills for freelancing work</li>
                            <li>To support my PhD Journey</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-settings"></i></div>
                            <span class="card-title-text">Platform Roles</span>
                            <div class="card-header-right">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="inner-heading">Platform Membership</div>
                            <div class="toggle-row">
                            <span class="toggle-label">Member of Research Admission?</span>
                            <div class="toggle-group">
                                <button class="tog" onclick="toggle(this,'yes')" data-group="g1">Yes</button>
                                <button class="tog active-no" onclick="toggle(this,'no')" data-group="g1">No</button>
                            </div>
                            </div>
                            <div class="toggle-row">
                            <span class="toggle-label">Consultant of Research Admission?</span>
                            <div class="toggle-group">
                                <button class="tog" onclick="toggle(this,'yes')" data-group="g2">Yes</button>
                                <button class="tog active-no" onclick="toggle(this,'no')" data-group="g2">No</button>
                            </div>
                            </div>
                            <div class="toggle-row">
                            <span class="toggle-label">Moderator Status</span>
                            <div class="toggle-group">
                                <button class="tog" id="modTogYes" onclick="toggle(this,'yes')" data-group="g3">Yes</button>
                                <button class="tog active-no" id="modTogNo" onclick="toggle(this,'no')" data-group="g3">No</button>
                            </div>
                            </div>
                            <div class="inner-heading" style="margin-top:4px;">Admin Note</div>
                            <div class="note-wrap">
                            <div class="note-display" id="noteDisplay" onclick="openNoteEditor()" title="Click to add a note">No admin notes added for this member yet.</div>
                            <div class="note-edit-wrap" id="noteEditWrap">
                                <textarea class="note-textarea" id="noteTextarea" placeholder="Add an admin note…"></textarea>
                                <div class="note-actions">
                                    <button class="note-btn note-btn-cancel" onclick="cancelNote()">Cancel</button>
                                    <button class="note-btn note-btn-save" onclick="saveNote()">Save Note</button>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <!-- ── ROW 3 ── -->
                <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-clock"></i></div>
                            <span class="card-title-text">Recent Activity</span>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                            <div class="tl-item">
                                <div class="tl-dot-wrap">
                                    <div class="tl-dot" style="background:#22c55e;"></div>
                                    <div class="tl-line"></div>
                                </div>
                                <div>
                                    <div class="tl-title">Account Registered</div>
                                    <div class="tl-desc">New member profile created successfully</div>
                                    <div class="tl-time">01 Mar 2026 · 12:00 AM</div>
                                </div>
                            </div>
                            <div class="tl-item">
                                <div class="tl-dot-wrap">
                                    <div class="tl-dot" style="background:var(--purple-light);"></div>
                                    <div class="tl-line"></div>
                                </div>
                                <div>
                                    <div class="tl-title">Profile Information Submitted</div>
                                    <div class="tl-desc">Personal info, membership type, and joining purpose added</div>
                                    <div class="tl-time">01 Mar 2026 · 12:05 AM</div>
                                </div>
                            </div>
                            <div class="tl-item">
                                <div class="tl-dot-wrap">
                                    <div class="tl-dot" style="background:var(--accent);"></div>
                                    <div class="tl-line"></div>
                                </div>
                                <div>
                                    <div class="tl-title">Last Login Session</div>
                                    <div class="tl-desc">Active session from browser — Turkey</div>
                                    <div class="tl-time">02 Mar 2026 · 6:39 AM</div>
                                </div>
                            </div>
                            <div class="tl-item">
                                <div class="tl-dot-wrap">
                                    <div class="tl-dot" style="background:var(--text-muted);"></div>
                                </div>
                                <div>
                                    <div class="tl-title" style="color:var(--text-muted);">No further activity recorded</div>
                                    <div class="tl-desc">Member has not posted or interacted yet</div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card rc-card h-100">
                        <div class="card-header">
                            <div class="card-icon"><i class="fi fi-rr-comment-alt"></i></div>
                            <span class="card-title-text">Contact &amp; Communication</span>
                            <div class="card-header-right">
                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#modal-contact">
                            <i class="fi fi-rr-edit"></i> Edit
                            </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="info-row"><span class="info-label">Primary Email</span><span class="info-value light">mostafijur20@gmail.com</span></div>
                            <div class="info-row"><span class="info-label">Phone Number</span><span class="info-value light" style="color:var(--text-muted);font-style:italic;">Not provided</span></div>
                            <div class="info-row"><span class="info-label">LinkedIn</span><span class="info-value light" style="color:var(--text-muted);font-style:italic;">Not linked</span></div>
                            <div class="info-row"><span class="info-label">ResearchGate</span><span class="info-value light" style="color:var(--text-muted);font-style:italic;">Not linked</span></div>
                            <div class="info-row"><span class="info-label">ORCID</span><span class="info-value light" style="color:var(--text-muted);font-style:italic;">Not linked</span></div>
                            <div class="info-row"><span class="info-label">Personal Website</span><span class="info-value light" style="color:var(--text-muted);font-style:italic;">Not provided</span></div>
                        </div>
                    </div>
                </div>
                </div>
                <!-- ── ENGAGEMENT TABS ── -->
                <div class="engage-section">
                <div class="engage-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="card-icon"><i class="fi fi-rr-calendar"></i></div>
                            <span class="engage-title">Engagement History</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="sum-chip sum-chip-event"><span>2</span> Events</span>
                            <span class="sum-chip sum-chip-workshop"><span>1</span> Workshop</span>
                            <span class="sum-chip sum-chip-course"><span>1</span> Course</span>
                        </div>
                    </div>
                    <div class="engage-tabs">
                        <div class="etab tab-event active" onclick="switchTab('events',this)">
                            <i class="fi fi-rr-calendar"></i> Events <span class="etab-count">2</span>
                        </div>
                        <div class="etab tab-workshop" onclick="switchTab('workshops',this)">
                            <i class="fi fi-rr-building"></i> Workshops <span class="etab-count">1</span>
                        </div>
                        <div class="etab tab-course" onclick="switchTab('courses',this)">
                            <i class="fi fi-rr-graduation-cap"></i> Courses <span class="etab-count">1</span>
                        </div>
                    </div>
                </div>
                <!-- EVENTS -->
                <div id="panel-events" class="tab-panel active">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Format</th>
                                <th>Location</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Amount Paid</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="theme-bold">PhD Info Webinar 2026<small>Hosted by Research Café</small></div>
                                </td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-live-alt"></i> Online</span></td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-globe"></i> Global</span></td>
                                <td>
                                    <div class="cell-date">01 Mar 2026<small>10:00 AM GMT</small></div>
                                </td>
                                <td>
                                    <div class="cell-date">01 Mar 2026<small>12:00 PM GMT</small></div>
                                </td>
                                <td><span class="cell-amount free">Free</span></td>
                                <td><span class="gen-badge green"><span class="pill-dot"></span>Attended</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="theme-bold">Research Skills Bootcamp<small>Hosted by Research Café</small></div>
                                </td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-live-alt"></i> Online</span></td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-globe"></i> Global</span></td>
                                <td>
                                    <div class="cell-date">20 Mar 2026<small>2:00 PM GMT</small></div>
                                </td>
                                <td>
                                    <div class="cell-date">20 Mar 2026<small>5:00 PM GMT</small></div>
                                </td>
                                <td><span class="cell-amount">£15.00</span></td>
                                <td><span class="gen-badge red"><span class="pill-dot"></span>Upcoming</span></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- WORKSHOPS -->
                <div id="panel-workshops" class="tab-panel">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Workshop Name</th>
                                <th>Format</th>
                                <th>Location</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Amount Paid</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="theme-bold">Academic Writing 101<small>Research Café Workshop Series</small></div>
                                </td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-live-alt"></i> Online</span></td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-globe"></i> Global</span></td>
                                <td>
                                    <div class="cell-date">15 Mar 2026<small>11:00 AM GMT</small></div>
                                </td>
                                <td>
                                    <div class="cell-date">15 Mar 2026<small>1:00 PM GMT</small></div>
                                </td>
                                <td><span class="cell-amount">£25.00</span></td>
                                <td><span class="gen-badge red"><span class="pill-dot"></span>Upcoming</span></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- COURSES -->
                <div id="panel-courses" class="tab-panel">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                            <tr>
                                <th>Course Name</th>
                                <th>Format</th>
                                <th>Location</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Amount Paid</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="theme-bold">PhD Application Masterclass<small>Research Café · Self-paced</small></div>
                                </td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-live-alt"></i> Online</span></td>
                                <td><span class="fmt-badge fmt-online"><i class="fi fi-rr-globe"></i> Global</span></td>
                                <td>
                                    <div class="cell-date">01 Mar 2026<small>Enrolled</small></div>
                                </td>
                                <td>
                                    <div class="cell-date">30 Jun 2026<small>Deadline</small></div>
                                </td>
                                <td><span class="cell-amount">£89.00</span></td>
                                <td><span class="gen-badge blue"><span class="pill-dot"></span>In Progress</span></td>
                            </tr>
                            </tbody>
                        </table>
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
   /* ── Toast ── */
   function showToast(msg = 'Changes saved') {
     const t = document.getElementById('toast');
     t.textContent = msg;
     t.classList.add('show');
     setTimeout(() => t.classList.remove('show'), 2500);
   }
   
   /* ── Personal save ── */
   function savePersonal() {
     const fmt = { 'f-name': 'd-name', 'f-email': 'd-email', 'f-gender': 'd-gender' };
     Object.entries(fmt).forEach(([inp, disp]) => {
       const el = document.getElementById(disp);
       if (el) el.textContent = document.getElementById(inp).value;
     });
     const dobVal = document.getElementById('f-dob').value;
     if (dobVal) {
       const d = new Date(dobVal);
       document.getElementById('d-dob').textContent =
         d.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
     }
     const nat = document.getElementById('f-nationality').value;
     document.getElementById('d-nationality').textContent = nat ? '🇹🇷 ' + nat : '';
     bootstrap.Modal.getInstance(document.getElementById('modal-personal')).hide();
     showToast('Changes saved');
   }
   
   /* ── Platform roles save ── */
   function savePlatform() {
     const memberVal  = document.getElementById('p-member').value;
     const consultVal = document.getElementById('p-consultant').value;
     const modVal     = document.getElementById('p-mod').value;
     setToggle('g1', memberVal === 'Yes');
     setToggle('g2', consultVal === 'Yes');
     setToggle('g3', modVal === 'Yes');
     syncModeratorBtn(modVal === 'Yes');
     bootstrap.Modal.getInstance(document.getElementById('modal-platform')).hide();
     showToast('Platform roles updated');
   }
   
   function setToggle(group, isYes) {
     document.querySelectorAll(`[data-group="${group}"]`).forEach(btn => {
       btn.classList.remove('active-yes', 'active-no');
       if (btn.textContent.trim() === 'Yes') btn.classList.toggle('active-yes', isYes);
       else btn.classList.toggle('active-no', !isYes);
     });
   }
   
   /* ── Inline toggles ── */
   function toggle(clicked, val) {
     const group = clicked.closest('.toggle-group');
     group.querySelectorAll('.tog').forEach(b => b.classList.remove('active-yes','active-no'));
     clicked.classList.add(val === 'yes' ? 'active-yes' : 'active-no');
     if (clicked.dataset.group === 'g3') syncModeratorBtn(val === 'yes');
     if (clicked.dataset.group === 'g1') document.getElementById('p-member').value    = val === 'yes' ? 'Yes' : 'No';
     if (clicked.dataset.group === 'g2') document.getElementById('p-consultant').value = val === 'yes' ? 'Yes' : 'No';
     if (clicked.dataset.group === 'g3') document.getElementById('p-mod').value        = val === 'yes' ? 'Yes' : 'No';
   }
   
   /* ── Moderator hero button ── */
   function syncModeratorBtn(isMod) {
     const btn = document.getElementById('heroModBtn');
     if (isMod) {
       btn.innerHTML = `<i class="fi fi-rr-user-check"></i> Remove Moderator`;
       btn.style.background = '#166634';
     } else {
       btn.innerHTML = `<i class="fi fi-rr-user-add"></i> Make Moderator`;
       btn.style.background = '';
     }
   }
   function toggleModerator() {
     const togYes = document.getElementById('modTogYes');
     const togNo  = document.getElementById('modTogNo');
     const isMod  = togYes.classList.contains('active-yes');
     togYes.classList.remove('active-yes','active-no');
     togNo.classList.remove('active-yes','active-no');
     if (isMod) { togNo.classList.add('active-no'); syncModeratorBtn(false); document.getElementById('p-mod').value = 'No'; }
     else        { togYes.classList.add('active-yes'); syncModeratorBtn(true); document.getElementById('p-mod').value = 'Yes'; }
   }
   
   /* ── Admin Note ── */
   function openNoteEditor() {
     const display  = document.getElementById('noteDisplay');
     const editWrap = document.getElementById('noteEditWrap');
     const textarea = document.getElementById('noteTextarea');
     textarea.value = display.dataset.note || '';
     display.classList.add('hidden');
     editWrap.classList.add('active');
     textarea.focus();
   }
   function cancelNote() {
     document.getElementById('noteDisplay').classList.remove('hidden');
     document.getElementById('noteEditWrap').classList.remove('active');
   }
   function saveNote() {
     const textarea = document.getElementById('noteTextarea');
     const display  = document.getElementById('noteDisplay');
     const val = textarea.value.trim();
     display.dataset.note = val;
     display.textContent = val || 'No admin notes added for this member yet.';
     display.style.fontStyle = val ? 'normal' : 'italic';
     display.style.color = val ? 'var(--text-secondary)' : '';
     cancelNote();
     showToast('Admin note saved');
   }
   
   /* ── Tab switching ── */
   function switchTab(type, clicked) {
     document.querySelectorAll('.etab').forEach(t => t.classList.remove('active'));
     document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
     clicked.classList.add('active');
     document.getElementById('panel-' + type).classList.add('active');
   }
</script>
@endpush