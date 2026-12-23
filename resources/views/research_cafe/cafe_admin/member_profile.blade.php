@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Member Profile @endpush
@push('css')
<style>
/* ── PROFILE HERO ── */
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
@keyframes pulse {

	0%,
	100% {
		opacity: 1;
	}

	50% {
		opacity: 0.35;
	}
}
.profile-hero {
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 18px;
	animation: fadeUp 0.4s ease both;
	position: relative;
}
.profile-hero .hero-banner {
	background:
		radial-gradient(ellipse 55% 80% at -5% 40%, rgba(91, 91, 214, 0.13) 0%, transparent 55%),
		radial-gradient(ellipse 50% 70% at 105% 50%, rgba(192, 57, 43, 0.08) 0%, transparent 55%),
		radial-gradient(ellipse 60% 50% at 50% 115%, rgba(91, 91, 214, 0.10) 0%, transparent 55%),
		linear-gradient(145deg, #f8f6ff 0%, #f0edfb 40%, #e8e4f7 70%, #ede9f8 100%);
	padding: 28px 28px 0;
	position: relative;
	overflow: hidden;
}
.profile-hero .hero-banner::before {
	content: '';
	position: absolute;
	inset: 0;
	pointer-events: none;
	background-image: radial-gradient(circle, rgba(91, 91, 214, 0.18) 1px, transparent 1px);
	background-size: 28px 28px;
	mask-image: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.6) 20%, rgba(0, 0, 0, 0.6) 80%, transparent 100%), linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
	mask-composite: intersect;
	-webkit-mask-composite: destination-in;
}
.profile-hero .hero-banner-stripes {
	position: absolute;
	inset: 0;
	pointer-events: none;
	background: repeating-linear-gradient(-55deg, transparent, transparent 18px, rgba(91, 91, 214, 0.04) 18px, rgba(91, 91, 214, 0.04) 20px);
	mask-image: linear-gradient(to right, black 0%, transparent 40%);
}
.profile-hero .hero-blob-purple {
	position: absolute;
	top: -60px;
	right: -80px;
	width: 480px;
	height: 480px;
	border-radius: 50%;
	pointer-events: none;
	background: radial-gradient(circle, rgba(91, 91, 214, 0.18) 0%, transparent 65%);
	filter: blur(48px);
}
.profile-hero .hero-blob-crimson {
	position: absolute;
	bottom: -40px;
	right: 120px;
	width: 280px;
	height: 280px;
	border-radius: 50%;
	pointer-events: none;
	background: radial-gradient(circle, rgba(192, 57, 43, 0.12) 0%, transparent 65%);
	filter: blur(36px);
}
.profile-hero .hero-banner-rule {
	position: absolute;
	bottom: 0;
	left: 0;
	right: 0;
	height: 3px;
	z-index: 2;
	background: linear-gradient(to right, transparent 0%, rgba(91, 91, 214, 0.25) 25%, rgba(139, 92, 246, 0.2) 50%, rgba(192, 57, 43, 0.18) 75%, transparent 100%);
}
/* identity row */
.profile-hero .hero-identity {
	position: relative;
	z-index: 2;
	padding-bottom: 24px;
	align-items: center;
}
/* avatar */
.profile-hero .avatar-col {
	flex-shrink: 0;
	padding-left: 12px;
}
.profile-hero .avatar-wrap {
	position: relative;
	display: inline-block;
}
.profile-hero .avatar-ring {
	width: 88px;
	height: 88px;
	border-radius: var(--radius);
	padding: 3px;
}
.profile-hero .avatar-inner {
	width: 100%;
	height: 100%;
	border-radius: 9px;
	background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 30px;
	font-weight: 800;
	color: #fff;
	position: relative;
	overflow: hidden;
}
.profile-hero .avatar-inner::after {
	content: '';
	position: absolute;
	inset: 0;
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 55%);
}
/* identity text */
.profile-hero .hero-info-col {
	min-width: 0;
}
.profile-hero .hero-eyebrow {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 2px;
	text-transform: uppercase;
	color: var(--text-muted);
	margin-bottom: 5px;
}
.profile-hero .hero-eyebrow::before {
	content: '';
	width: 14px;
	height: 2px;
	background: var(--accent);
	border-radius: 1px;
	flex-shrink: 0;
}
.profile-hero .hero-name {
	font-size: 26px;
	font-weight: 800;
	color: var(--navy);
	letter-spacing: -0.04em;
	line-height: 1.05;
	margin-bottom: 12px;
}
.profile-hero .hero-meta {
	display: flex;
	align-items: center;
	gap: 7px;
	flex-wrap: wrap;
}
.profile-hero .chip-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	flex-shrink: 0;
	background: var(--success);
	animation: pulse 2s infinite;
    margin-right: 6px;
}
/* actions */
.profile-hero .hero-actions-col {
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 10px;
	padding-right: 12px;
}
.profile-hero .btn-rc {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 9px 18px;
	border-radius: var(--radius-sm);
	font-size: 13px;
	font-weight: 700;
	font-family: var(--font);
	cursor: pointer;
	transition: all 0.18s;
	border: none;
	white-space: nowrap;
}
.profile-hero .btn-rc i {
	font-size: 14px;
    top: 1px;
    position: relative;
}
.profile-hero .btn-rc-primary {
	background: var(--accent);
	color: #fff;
}
/* .profile-hero .btn-rc-primary:hover {
	background: var(--accent-light);
	box-shadow: 0 6px 20px rgba(192, 57, 43, 0.35);
} */
/* stat strip */
.profile-hero .hero-stats-strip {
	position: relative;
	z-index: 2;
	margin: 0 28px 28px;
	background: rgba(255, 255, 255, 0.78);
	backdrop-filter: blur(10px);
	-webkit-backdrop-filter: blur(10px);
	border: 1px solid rgba(91, 91, 214, 0.15);
	border-radius: var(--radius);
	box-shadow: 0 2px 18px rgba(91, 91, 214, 0.08);
	overflow: hidden;
}
.profile-hero .hstat {
	padding: 14px 8px;
	text-align: center;
	border-right: 1px solid rgba(91, 91, 214, 0.1);
	position: relative;
	transition: background 0.15s;
}
.profile-hero .hstat:last-child {
	border-right: none;
}
.profile-hero .hstat:hover {
	background: rgba(91, 91, 214, 0.05);
}
.profile-hero .hstat::after {
	content: '';
	position: absolute;
	top: 0;
	left: 10%;
	right: 10%;
	height: 2px;
	background: linear-gradient(to right, var(--primary), #8b5cf6);
	border-radius: 0 0 3px 3px;
	transform: scaleX(0);
	transform-origin: center;
	transition: transform 0.2s ease;
}
.profile-hero .hstat:hover::after {
	transform: scaleX(1);
}
.profile-hero .hstat-num {
	font-size: 16px;
	font-weight: 800;
	color: var(--navy);
	line-height: 1;
	margin-bottom: 4px;
	letter-spacing: -0.02em;
}
.profile-hero .hstat-label {
	font-size: 10px;
	font-weight: 700;
	color: #6b689a;
	text-transform: uppercase;
	letter-spacing: 0.8px;
}
.profile-hero .hstat:hover .hstat-num {
	color: var(--primary);
}
.profile-hero .hstat:hover .hstat-label {
	color: #5a5780;
}
.profile-hero .hstat.hstat-link {
	cursor: pointer;
}
.profile-hero .hstat-accent {
	color: var(--accent);
}
.profile-hero .hstat-primary {
	color: var(--primary);
}

.gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.gen-badge.role-faculty {
	background: var(--warning-soft);
    color: var(--warning);
}
.gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
}
.gen-badge.consultant {
	background: #b76b34bf !important;
	color: #fff !important;
}

.rc-card .rc-card-body {
	padding: 0;
}
.rc-card .card-header-rc .card-header-right .btn-group{
    height: fit-content;
}
.rc-card .card-header-rc .card-header-right .btn-group .btn{
    padding: .05rem .5rem;
    font-size: .75rem;
    border-color: #afaad66b;
    font-weight: 500;
}
.btn-delete-status{
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    font-family: var(--font);
    cursor: pointer;
    transition: all 0.18s;
    background: none;
    border: 1.5px solid var(--border);
    color: var(--text-muted);
    margin-left: .5rem;
}
.btn-delete-status .fi{
    font-size: 11px;
    top: 1px;
    position: relative;
}
.btn-delete-status:hover {
    background: var(--accent-soft);
    color: var(--accent);
    border-color: rgb(233 178 173);
}
/* ── INFO ROWS ── */
.rc-card .rc-card-body .info-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 10px 0;
	border-bottom: 1px solid var(--border);
}
.rc-card .rc-card-body .info-row:last-child {
	border-bottom: none;
}
.rc-card .rc-card-body .info-key {
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 0.8px;
	text-transform: uppercase;
	color: #5a5780;
}
.rc-card .rc-card-body .info-val {
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
	text-align: right;
}
.rc-card .rc-card-body .info-val.muted {
	font-weight: 500;
	color: var(--text-muted);
	font-style: italic;
}
/* ── INNER HEADING ── */
.rc-card .rc-card-body .inner-heading {
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 1px;
	text-transform: uppercase;
	color: var(--text-muted);
}
/* ── PURPOSE LIST ── */
.rc-card .rc-card-body .purpose-list {
	list-style: none;
	padding: 4px 20px 14px;
	display: flex;
	flex-direction: column;
	gap: 6px;
	margin: 0;
}
.rc-card .rc-card-body .purpose-list li {
	display: flex;
	align-items: flex-start;
	gap: 9px;
	font-size: 13px;
	color: #4e4b6e;
	line-height: 1.5;
	font-weight: 500;
}
.rc-card .rc-card-body .purpose-list li::before {
	content: '';
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: var(--accent);
	margin-top: 5px;
	flex-shrink: 0;
}
/* ── PLATFORM TOGGLES ── */
.rc-card .rc-card-body .toggle-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 10px 0;
	border-bottom: 1px solid var(--border);
}
.rc-card .rc-card-body .toggle-label {
	font-size: 13px;
	font-weight: 500;
	color: #4e4b6e;
}
.rc-card .rc-card-body .toggle-group {
	display: flex;
	gap: 4px;
}
.rc-card .rc-card-body .tog {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 400;
    white-space: nowrap;
    background: var(--surface-alt);
    border: none;
}
.rc-card .rc-card-body .tog:hover {
	border-color: rgba(91, 91, 214, 0.25);
	color: var(--primary);
}
.rc-card .rc-card-body .tog.active-yes {
	background: var(--success-soft);
	border-color: rgba(46, 158, 97, 0.3);
	color: var(--success);
}
.rc-card .rc-card-body .tog.active-no {
	background: var(--accent-soft);
	border-color: rgba(192, 57, 43, 0.2);
	color: var(--accent);
}
/* ── ADMIN NOTE ── */
.rc-card .rc-card-body .note-wrap {
	padding: 4px 20px 20px;
}
.rc-card .rc-card-body .note-display {
	background: var(--surface-alt);
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 10px 13px;
	font-size: 13px;
	color: var(--text-muted);
	font-style: italic;
	line-height: 1.6;
	min-height: 52px;
	cursor: pointer;
	transition: border-color 0.2s;
}
.rc-card .rc-card-body .note-display:hover {
	border-color: rgba(91, 91, 214, 0.3);
}
.rc-card .rc-card-body .note-edit-wrap {
	display: none;
	flex-direction: column;
	gap: 8px;
}
.rc-card .rc-card-body .note-edit-wrap.active {
	display: flex;
}
.rc-card .rc-card-body .note-display.hidden {
	display: none;
}
.rc-card .rc-card-body .note-textarea {
	width: 100%;
	border: 1.5px solid rgba(91, 91, 214, 0.25);
	border-radius: var(--radius-sm);
	padding: 10px 13px;
	font-size: 13px;
	font-family: var(--font);
	color: var(--text);
	background: #fff;
	resize: vertical;
	min-height: 80px;
	outline: none;
	line-height: 1.6;
	transition: border-color 0.2s;
}
.rc-card .rc-card-body .note-textarea:focus {
	border-color: var(--primary);
}
.rc-card .rc-card-body .note-actions {
	display: flex;
	gap: 8px;
	justify-content: flex-end;
}
.rc-card .rc-card-body .note-btn {
	padding: 5px 14px;
	border-radius: 7px;
	font-size: 12px;
	font-weight: 600;
	font-family: var(--font);
	cursor: pointer;
	transition: all 0.18s;
	border: none;
}
.rc-card .rc-card-body .note-btn-save {
	background: var(--navy);
	color: #fff;
}
.rc-card .rc-card-body .note-btn-save:hover {
	background: var(--navy-mid);
}
.rc-card .rc-card-body .note-btn-cancel {
	background: var(--surface-alt);
	color: var(--text-muted);
	border: 1px solid var(--border);
}
.rc-card .rc-card-body .note-btn-cancel:hover {
	background: var(--bg);
}
/* ── TIMELINE ── */
.rc-card .rc-card-body .timeline {
	padding: 6px 20px;
}
.rc-card .rc-card-body .tl-item {
	display: flex;
	gap: 13px;
	padding: 11px 0;
	border-bottom: 1px solid var(--border);
}
.rc-card .rc-card-body .tl-item:last-child {
	border-bottom: none;
}
.rc-card .rc-card-body .tl-dot-wrap {
	display: flex;
	flex-direction: column;
	align-items: center;
	flex-shrink: 0;
	width: 16px;
	padding-top: 3px;
}
.rc-card .rc-card-body .tl-dot {
	width: 9px;
	height: 9px;
	border-radius: 50%;
	flex-shrink: 0;
}
.rc-card .rc-card-body .tl-line {
	width: 1px;
	flex: 1;
	background: var(--border);
	margin-top: 4px;
	min-height: 14px;
}
.rc-card .rc-card-body .tl-item:last-child .tl-line {
	display: none;
}
.rc-card .rc-card-body .tl-title {
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
}
.rc-card .rc-card-body .tl-desc {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 2px;
}
.rc-card .rc-card-body .tl-time {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 3px;
	font-weight: 500;
}

/* ── Edit part ── */
.rc-card .rc-card-body.edit-personal-box, .rc-card .rc-card-body.edit-academic-box{
    padding: 16px;
}

/* ── ENGAGEMENT ── */
.engage-section {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	animation: fadeUp 0.35s ease 0.15s both;
}
.engage-section .engage-header {
	padding: 18px 20px 0;
	border-bottom: 1px solid var(--border);
}
.engage-section .engage-header-top {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 14px;
}
.engage-section .engage-title-wrap {
	display: flex;
	align-items: center;
	gap: 10px;
}
.engage-section .engage-title {
	font-size: 14px;
	font-weight: 700;
	color: var(--navy);
}
.engage-section .engage-summary {
	display: flex;
	gap: 8px;
	flex-wrap: wrap;
}
.engage-section .engage-summary .sum-chip {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 4px 12px;
	border-radius: 4px;
	font-size: 12px;
	font-weight: 600;
	border: 1px solid;
}
.engage-section .engage-summary .sum-chip span {
	font-size: 14px;
	font-weight: 800;
}
.engage-section .engage-summary .sum-chip-event {
	background: var(--primary-soft);
	color: var(--primary);
	border-color: rgba(91, 91, 214, 0.2);
}
.engage-section .engage-summary .sum-chip-workshop {
	background: var(--accent-soft);
	color: var(--accent);
	border-color: rgba(192, 57, 43, 0.18);
}
.engage-section .engage-summary .sum-chip-course {
	background: #e4f4f7;
	color: #1a6678;
	border-color: rgba(42, 142, 160, 0.18);
}
.engage-section .engage-tabs {
	display: flex;
}
.engage-section .engage-tabs .etab {
	padding: 10px 22px;
	font-size: 13px;
	font-weight: 600;
	color: var(--text-muted);
	cursor: pointer;
	border-bottom: 2px solid transparent;
	transition: all 0.18s;
	display: flex;
	align-items: center;
	gap: 9px;
	user-select: none;
}
.engage-section .engage-tabs .etab:hover {
	color: #4e4b6e;
}
.engage-section .engage-tabs .etab i {
	font-size: 13px;
    top: 2px;
    position: relative;
}
.engage-section .engage-tabs .etab.active.tab-event {
	color: var(--primary);
	border-bottom-color: var(--primary);
}
.engage-section .engage-tabs .etab.active.tab-workshop {
	color: var(--accent);
	border-bottom-color: var(--accent);
}
.engage-section .engage-tabs .etab.active.tab-course {
	color: #1a6678;
	border-bottom-color: #1a6678;
}
.engage-section .engage-tabs .etab-count {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 18px;
	height: 18px;
	border-radius: 50%;
	font-size: 10px;
	font-weight: 800;
	background: var(--primary-soft);
	color: var(--primary);
}
.engage-section .engage-tabs .etab.active.tab-workshop .etab-count {
	background: var(--accent-soft);
	color: var(--accent);
}
.engage-section .engage-tabs .etab.active.tab-course .etab-count {
	background: #e4f4f7;
	color: #1a6678;
}
.engage-section .tab-panel {
	display: none;
}
.engage-section .tab-panel.active {
	display: block;
}
/* ── DATA TABLE ── */
.engage-section .tab-panel .data-table {
	width: 100%;
	border-collapse: collapse;
}
.engage-section .tab-panel .data-table thead tr {
	background: var(--surface-alt);
}
.engage-section .tab-panel .data-table th {
	padding: 10px 18px;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--navy);
    white-space: nowrap;
    border: none;
}
.engage-section .tab-panel .data-table td {
	padding: 13px 20px;
	font-size: 13px;
	border-bottom: 1px solid var(--border);
	vertical-align: middle;
    font-weight: 400;
}
.engage-section .tab-panel .data-table tbody tr:last-child td {
	border-bottom: none;
}
.engage-section .tab-panel .data-table .cell-amount {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
	white-space: nowrap;
}
.engage-section .tab-panel .data-table .cell-amount.free {
	color: var(--success);
}
.engage-section .tab-panel .data-table .pill-dot {
	width: 5px;
	height: 5px;
	border-radius: 50%;
    margin-top: 1px;
    margin-right: 6px;
}
.engage-section .tab-panel .data-table .gen-badge.green .pill-dot {
	background: #22c55e;
}
.engage-section .tab-panel .data-table .gen-badge.red .pill-dot {
	background: var(--accent);
}
.engage-section .tab-panel .data-table .gen-badge.blue {
	background: #def4ff;
    color: #39afff;
}
.engage-section .tab-panel .data-table .gen-badge.blue .pill-dot {
	background: #39afff;
}
.engage-section .tab-panel .data-table .fmt-badge {
	display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 400;
    font-size: 11px;
    color: var(--text-muted);
}
.engage-section .tab-panel .data-table .fmt-badge .fi {
	margin-top: 2px;
}

   .member-academic .radio_box {
        /* display: flex; */
        flex-wrap: wrap;
    }
    .member-academic .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        margin-top: 0.25rem;
    }
    .member-academic .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .member-academic .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #50519e99;
    }
    .member-academic .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em 0 0;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .member-academic .radio_box label span:before {
        display: flex;
        flex-shrink: 0;
        content: "";
        background-color: #fff;
        width: 1em;
        height: 1em;
        border-radius: .25rem;
        margin-right: 0.375em;
        transition: 0.25s ease;
        box-shadow: inset 0 0 0 0.125em #50519e61;
    }


    .avatar-col .left{
        width: 5.5rem;
        height: 5.5rem;
        position: relative;
        /* overflow: hidden; */
    }
    .avatar-col .left .user-box{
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
    .avatar-col .left .user-box img{
        height: 100%;
        border-radius: 8px;
    }
    .avatar-col .left .user-box .upload-btn{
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

    .host-box{
        background: #fbf1e6;
    }
    .social{
        gap: 0.5rem;
    }
    .social a:hover{
        opacity: .5;
    }

    .rcw-act {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .rcw-act-col {
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
        height: 100%;
    }
    .rcw-act-cell:first-child {
        border-top: 0;
    }
    .rcw-act-final {
        background: #f4f4f5;
    }
    .rcw-act-hd {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rcw-chk-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
    }
    .rcw-chk-list li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #4e4b6e;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
    }
    .rcw-chk-list li:last-child {
        border-bottom: 0;
    }
    .rcw-chk-list li.rcw-status-row {
        display: grid;
        grid-template-columns: 16px minmax(0, 1fr) minmax(0, 1fr);
        align-items: start;
        column-gap: 8px;
    }
    .rcw-chk-list li.rcw-status-row > .fi {
        flex: none;
    }
    .rcw-chk-list li.rcw-status-row > span:last-child {
        min-width: 0;
        margin-left: 0;
        text-align: right;
        overflow-wrap: anywhere;
    }
    .rcw-chk-list li span:last-child {
        margin-left: auto;
        font-size: 13px;
        color: #625f78;
    }
    .rcw-chk-list li .fi {
        color: #1e7a6a;
        top: 2px;
        position: relative;
    }
    .rcw-money {
        position: relative;
    }
    .rcw-money span {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
        color: #625f78;
    }
    .rcw-money input {
        padding-left: 22px;
        width: 100%;
    }
    .rcw-toggles {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .rcw-checkline {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13px;
        color: #4e4b6e;
        font-weight: 500;
        line-height: 1.3;
        margin: 0;
    }
    .rcw-checkline input {
        width: 14px;
        height: 14px;
        margin: 1px 0 0;
        accent-color: #50519e;
        flex: none;
    }
    .rcw-recap {
        border-top: 1px solid #e4e1ee;
        padding-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 13px;
    }
    .rcw-recap div {
        display: flex;
        justify-content: space-between;
        gap: 8px;
    }
    .rcw-recap span {
        color: #4e4b6e;
    }
    .rcw-recap b {
        font-weight: 600;
        color: var(--navy);
    }
    .activate-btn {
        padding: .5rem .75rem;
    }
    .activate-btn .fi {
        margin-right: 6px;
        top: 2px;
        position: relative;
    }
    .activate-btn:disabled {
        background: #e4e2ec;
        color: #6b6880;
        cursor: not-allowed;
    }
    .rcw-audit {
        font-size: 12.5px;
        color: #7d7b92;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rcw-audit .fi {
        top: 2px;
        position: relative;
    }
    .rcw-confirm {
        background: #efedfe;
        border-radius: var(--radius);
        padding: 12px 16px;
        display: none;
    }
    .rcw-confirm .inner {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .rcw-confirm p {
        margin: 0;
        font-size: 14px;
        flex: 1;
        min-width: 240px;
    }
    .rcw-confirm b {
        font-weight: 600;
    }
    .rcw-confirm .gen_btn {
        padding: .5rem .75rem;
    }
    .rcw-confirm .gen_btn .fi {
        margin-right: 6px;
        top: 2px;
        position: relative;
    }

    .row-after-activation .card-header-right .gen_btn{
        padding: .5rem .75rem;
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
    .rcw-bal-foot {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #e4e2f5;
    }
    .rcw-bal-foot .fi {
        top: 2px;
        position: relative;
    }
    .rcw-stat {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        height: 100%;
    }
    .rcw-stat b {
        font-size: 18px;
        font-weight: 700;
    }
    .rcw-last {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        height: 100%;
    }
    .rcw-last-row {
        display: flex;
        align-items: center;
    }
    .rcw-last-row--mt {
        margin-top: 4px;
    }
    .rcw-last-title {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.3;
    }
    .rcw-last-sub {
        font-size: 13px;
        color: #625f78;
    }
    .rcw-last-amt {
        font-size: 20px;
        font-weight: 700;
    }
    .rcw-empty {
        font-size: 14px;
        color: #625f78;
        font-style: italic;
    }
    .rcw-empty--full {
        grid-column: 1/-1;
    }

    .data-card{
        border: 1px solid var(--border);
        border-radius: var(--radius);
    }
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
    .controls-row .tabs .tab.active {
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
    .controls-row .tabs .tab:not(.active) .count {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .controls-row .filter-row {
        display: flex;
        gap: .6rem;
        align-items: center;
        margin-left: auto;
    }
    .data-card .card-header-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e1b3a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rcw-add {
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px;
        display: none;
    }
    .rcw-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .rcw-field--tight {
        gap: 6px;
    }
    .rcw-quick {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .rcw-q {
        height: 36px;
        min-width: 48px;
        padding: 0 10px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid #d9d6e6;
        background: #fff;
        color: #1e1b3a;
    }
    .rcw-q.active {
        background: var(--primary-soft);
        color: var(--primary);
        border-color: rgba(91, 91, 214, 0.2);
    }
    .rcw-add-foot {
        align-items: center;
        border-top: 1px solid var(--border);
        padding-top: 12px;
        margin-top: 16px;
    }
    .rcw-add-foot .new-balance {
        font-size: 13px;
        color: #4e4b6e;
    }
    .rcw-add-foot strong {
        font-weight: 600;
        color: var(--navy);
    }
    .rcw-add-foot .gen_btn {
        padding: .5rem .75rem;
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
                <div class="profile-hero">
                    <div class="hero-banner">
                        <div class="hero-banner-stripes"></div>
                        <div class="hero-blob-purple"></div>
                        <div class="hero-blob-crimson"></div>
                        <div class="hero-banner-rule"></div>
                        <!-- Identity row -->
                        <div class="hero-identity">
                            <div class="row align-items-center g-0">
                                <!-- Avatar -->
                                <div class="col-auto avatar-col">
                                    <div class="left">
                                        @php
                                            $hasPhoto = !empty($registeredMember->profile_photo);
                                        @endphp
                                        <form class="photo_form" method="POST" action="{{ route('admin.ajax-post',['name'=>'profile_photo_upload']) }}" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $registeredMember->id }}">
                                            <div class="user-box">
                                                    <span id="initials" class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                        {{ strtoupper(substr($registeredMember->first_name,0,1) . substr($registeredMember->last_name,0,1)) }}
                                                    </span>

                                                    <img
                                                    src="{{ $hasPhoto
                                                            ? tmp_aws_media($registeredMember->profile_photo)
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
                                    </div>

                                </div>
                                <!-- Name + chips -->
                                <div class="col hero-info-col px-3">

                                    <div class="hero-eyebrow">Member Profile</div>
                                    <div class="hero-name">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</div>
                                    <div class="hero-meta">
                                        @if($registeredMember->membership_number)
                                            <span class="gen-bdg-bold">{{$registeredMember->membership_number}}</span>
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
                                        @if(!empty($registeredMember->current_level))
                                            <span style="width:1px;height:14px;background:rgba(91,91,214,0.2);display:inline-block;flex-shrink:0;"></span>
                                            <span class="gen-badge role-phd-applicant">{{ in_array($registeredMember->current_level, array_keys($levelMap)) ? $levelMap[$registeredMember->current_level] : '' }}</span>
                                        @endif

                                        <span class="gen-badge {{ $registeredMember->account_status == 1 ? 'green' : 'red' }}">
                                            <span class="chip-dot {{ $registeredMember->account_status == 1 ? 'active' : 'suspended' }}"></span>
                                            {{ $registeredMember->account_status == 1 ? 'Active' : 'Suspended' }}
                                        </span>
                                        <span class="gen-badge">Basic</span>
                                        @if((int) $registeredMember->host_dashboard_access === 2)
                                            <span class="gen-badge consultant">Host</span>
                                        @endif
                                        <!-- @if($registeredMember->hasCommunityAmbassadorAccess())
                                            <span class="gen-badge red">Ambassador</span>
                                        @endif
                                        @if($registeredMember->hasCommunityAdvisorAccess())
                                            <span class="gen-badge dark-blue">Advisor</span>
                                        @endif
                                        @if((int) ($registeredMember->has_community_secretary_access ?? 0) === 1)
                                            <span class="gen-badge country">Secretary</span>
                                        @endif -->
                                    </div>
                                </div>
                                <!-- Actions -->
                                <div class="col-auto hero-actions-col">
                                    {{-- <button class="btn-rc btn-rc-primary" id="heroModBtn" onclick="toggleModerator()">
                                        <i class="fi fi-rr-shield-check"></i>
                                        Make Moderator
                                    </button> --}}
                                    {{-- @if($registeredMember->moderator_status == 1) --}}
                                        {{-- <button class="btn-rc btn-rc-primary moderator_btn_2222" data-id="{{ $registeredMember->id }}" data-val="2" id="heroModBtn">
                                            <i class="fi fi-rr-shield-check"></i>
                                             Moderator
                                        </button> --}}
                                    {{-- @else
                                        <button class="btn-rc btn-rc-primary moderator_btn" data-id="{{ $registeredMember->id }}" data-val="1" style="background: #166634;">
                                        <i class="fi fi-rr-shield-exclamation"></i> Remove Moderator
                                        </button>
                                    @endif --}}
                                </div>
                            </div>
                        </div>
                        <!-- /hero-identity -->
                        <!-- Frosted stat strip -->
                        <div class="hero-stats-strip">
                            <div class="row g-0">
                                <div class="col hstat">
                                <div class="hstat-num" style="font-size:13px;font-weight:800;">
                                    @if(cn($registeredMember,'presentLocation'))
                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($registeredMember,'presentLocation.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($registeredMember,'country.name','')}}" onerror="this.style.display='none';" style="width: 12px; height:12px;">
                                        {{cn($registeredMember,'presentLocation.name')}}
                                   @endif
                               </div>
                                <div class="hstat-label">Location</div>
                                </div>
                                <div class="col hstat">
                                <div class="hstat-num">0</div>
                                <div class="hstat-label">Q&amp;A Posts</div>
                                </div>
                                <div class="col hstat">
                                <div class="hstat-num">0</div>
                                <div class="hstat-label">Community Posts</div>
                                </div>
                                <div class="col hstat">
                                <div class="hstat-num hstat-accent">{{ $totalEventBooking }}</div>
                                <div class="hstat-label">Events Booked</div>
                                </div>
                                <div class="col hstat hstat-link open_modal_page"
                                    role="button"
                                    data-url="{{ route('admin.modal-get', ['name' => 'member_workshop_bookings', 'id' => $registeredMember->id]) }}"
                                    data-eye_brow="Workshops Booked"
                                    data-title="{{ trim($registeredMember->first_name.' '.$registeredMember->last_name) }}">
                                <div class="hstat-num hstat-accent">{{ $totalWorkshopBooking }}</div>
                                <div class="hstat-label">Workshops Booked</div>
                                </div>
                                <div class="col hstat">
                                <div class="hstat-num hstat-accent">{{ $totalCourseBooking }}</div>
                                <div class="hstat-label">Courses Enrolled</div>
                                </div>
                                <div class="col hstat">
                                <div class="hstat-num" style="font-size:13px;font-weight:800;">{{ $registeredMember->created_at ? utc_to_ltz($registeredMember->created_at, 'd M Y', local_tz($adminUser)) : '' }}</div>
                                <div class="hstat-label">Joined</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /hero-banner -->
                </div>
                <!-- /profile-hero -->
                <!-- ── ROW 1: Member Information ── -->
                <div class="sec-label">Member Information</div>
                <div class="row g-3 mb-3 animate-up">
                    <!-- Personal Information -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <span class="card-title-rc">Personal Information</span>
                                <div class="card-header-right">
                                    <button class="btn-edit edit-personal" id="edit_personal_form" data-id="{{ $registeredMember->id }}">
                                        <i class="fi fi-rr-pencil"></i> Edit
                                    </button>
                                </div>
                            </div>
                            <div class="rc-card-body personal-box">
                                <div class="info-row"><span class="info-key">Full Name</span><span class="info-val" id="d-name">{{$registeredMember->first_name }} {{$registeredMember->last_name }}</span></div>
                                <div class="info-row"><span class="info-key">Email Address</span><span class="info-val" id="d-email">{{$registeredMember->email }}</span></div>
                                <div class="info-row"><span class="info-key">Date of Birth</span><span class="info-val" id="d-dob">{{date('d M Y', strtotime($registeredMember->dob))}}</span></div>
                                <div class="info-row"><span class="info-key">Gender</span><span class="info-val" id="d-gender">{{
                                $registeredMember->gender === 'male'
                                    ? 'Male'
                                    : ($registeredMember->gender === 'female' ? 'Female' : 'Not Specified')
                                }}</span></div>
                                @if(cn($registeredMember,'country'))
                                    <div class="info-row"><span class="info-label">Nationality</span><span class="info-val" id="d-nationality">
                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($registeredMember,'country.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($registeredMember,'country.name','')}}" onerror="this.style.display='none';" style="width: 12px; height:12px;">

                                        {{cn($registeredMember,'country.name')}}
                                    </span></div>
                                @endif

                                <div class="info-row">
                                    <span class="info-label">Present Location</span>
                                    @if(cn($registeredMember,'presentLocation'))
                                        <span class="info-val" id="d-present-location">
                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($registeredMember,'presentLocation.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($registeredMember,'presentLocation.name','')}}" onerror="this.style.display='none';" style="width: 12px; height:12px;">
                                            {{ cn($registeredMember,'presentLocation.name') }}
                                        </span>
                                    @else
                                        <span class="info-val muted" id="d-present-location">Not specified</span>
                                    @endif
                                </div>

                                @if($registeredMember->last_logged_at)
                                    <div class="info-row"><span class="info-label">Last Login</span><span class="info-val muted">{{utc_to_ltz($registeredMember->last_logged_at, 'd M Y g:i A', local_tz($adminUser))}}</span></div>
                                @endif

                                <div class="info-row"><span class="info-key">Account Created</span><span class="info-val muted">{{ $registeredMember->created_at ? utc_to_ltz($registeredMember->created_at, 'd M Y', local_tz($adminUser)) : '' }}</span></div>
                            </div>
                            <div class="rc-card-body edit-personal-box">
                                <div id="personal_form"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Membership Details -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-credit-card"></i>
                                </div>
                                <span class="card-title-rc">Membership Details</span>
                                <div class="card-header-right">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                    <button  class="btn @if($registeredMember->account_status == 1) btn-success  @else btn-outline-success @endif member_type"  data-id="{{ $registeredMember->id }}" data-val="1">Active</button>
                                    <button class="btn member_type @if($registeredMember->account_status == 2) btn-secondary  @else btn-outline-secondary @endif" data-id="{{ $registeredMember->id }}" data-val="2">Suspended</button>
                                    </div>
                                </div>
                            </div>
                            <div class="rc-card-body">
                                @if($registeredMember->membership_number)
                                    <div class="info-row"><span class="info-key">Member ID</span><span class="info-val muted">{{$registeredMember->membership_number}}</span></div>
                                @endif

                                <div class="info-row"><span class="info-key">Joining Date</span><span class="info-val">{{ $registeredMember->created_at ? utc_to_ltz($registeredMember->created_at, 'd M Y', local_tz($adminUser)) : '' }}</span></div>
                                <div class="info-row"><span class="info-key">Membership Type</span><span class="info-val"><span class="gen-badge">Basic</span></span></div>
                                <div class="info-row">
                                    <span class="info-key">Account Status</span>
                                    <span class="info-val">
                                        @if($registeredMember->account_status == 1)
                                            <span class="gen-badge green">✓ Active</span>
                                        @elseif($registeredMember->account_status == 2)
                                            <span class="gen-badge red">✗ Suspended</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-key">Delete this account</span>
                                    <span class="info-val">
                                        <button class="btn-delete-status delete_member" data-id="{{ $registeredMember->id }}">
                                            <i class="fi fi-rr-trash"></i> Delete
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ── ROW 2 ── -->
                <div class="row g-3 mb-3">
                    <!-- Academic & Institute -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-graduation-cap"></i>
                                </div>
                                <span class="card-title-rc">Academic &amp; Institute</span>
                                <div class="card-header-right">
                                    <button class="btn-edit edit-academic" id="edit_academic_form" data-id="{{ $registeredMember->id }}">
                                        <i class="fi fi-rr-pencil"></i> Edit
                                    </button>
                                </div>
                            </div>
                            <div class="rc-card-body academic-box">

                                <div class="info-row"><span class="info-key">Institute</span>
                                    @if(!empty($registeredMember->university))
                                       <span class="info-val">{{ $registeredMember->university }}</span>
                                    @else
                                       <span class="info-val muted">Not specified</span>
                                    @endif
                                </div>

                                <div class="info-row"><span class="info-key">Designation</span>
                                    @if(!empty($registeredMember->designation))
                                       <span class="info-val">{{ $registeredMember->designation }}</span>
                                    @else
                                       <span class="info-val muted">Not specified</span>
                                    @endif
                                </div>

                                <div class="info-row">
                                    <span class="info-key">Institute's Location</span>
                                    @if(!empty($registeredMember->institute_country))
                                      <span class="info-val">{{ optional($registeredMember->instituteCountry)->name ?? ''}}</span>
                                    @else
                                        <span class="info-val muted">N/A</span>
                                    @endif
                                </div>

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
                                @if($registeredMember->current_level && $registeredMember->current_level != 0)
                                    <div class="info-row"><span class="info-key">User Type</span><span class="info-val"><span class="gen-badge role-phd-applicant">{{ in_array($registeredMember->current_level, array_keys($levelMap)) ? $levelMap[$registeredMember->current_level] : '' }}</span></span></div>
                                @endif

                                @php
                                    $heightLevels = [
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
                                        '10' => 'PhD Candidate'
                                    ];
                                @endphp
                                <div class="info-row"><span class="info-key">Highest Qualification</span><span class="info-val">
                                    {{ $heightLevels[$registeredMember->height_academic_level] ?? 'Not specified' }}</span>
                                </div>
                                <div class="info-row"><span class="info-key">Field of Study</span>
                                    @if($registeredMember->study_field)
                                      <span class="info-val">{{ $registeredMember->study_field }}</span>
                                    @else
                                        <span class="info-val muted">Not specified</span>
                                    @endif
                                </div>
                                <div class="info-row"><span class="info-key">Target PhD Country</span>
                                    @if($registeredMember->target_phd_country)
                                      <span class="info-val">{{ optional($registeredMember->targetCountry)->name ?? '' }}</span>
                                    @else
                                      <span class="info-val muted">Not specified</span>
                                    @endif
                                </div>
                                @php
                                    $purposeTexts = [
                                        1 => 'To advance research skill for my dissertation',
                                        2 => 'To prepare for a PhD with insights and guidance',
                                        3 => 'To learn research skills for freelancing work',
                                        4 => 'To support my PhD Journey',
                                        5 => 'To support my academic career as a teacher',
                                        6 => 'To gain research skills for a non-academic career.',
                                        7 => 'To advance my research skills for freelancing work.',
                                        8 => 'To gain research skills for my career growth.',
                                        9 => 'Others',
                                    ];
                                    $purposes = json_decode($registeredMember->joining_purpose, true);
                                    if (!is_array($purposes)) {
                                        $purposes = $purposes ? [$purposes] : [];
                                    }
                                @endphp
                                <div class="inner-heading">Purpose of Joining</div>
                                @if(!empty($purposes))
                                    <ul class="purpose-list">
                                        @foreach($purposes as $purpose)
                                            @if(isset($purposeTexts[$purpose]))
                                                <li>
                                                    {{ $purposeTexts[$purpose] }}
                                                    @if($purpose == 9 && !empty($registeredMember->others_joining_purpose_reaseons))
                                                        – {{ $registeredMember->others_joining_purpose_reaseons }}
                                                    @endif
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <div class="rc-card-body edit-academic-box">
                                <div id="academic_form"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Platform Roles -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-shield"></i>
                                </div>
                                <span class="card-title-rc">Platform Roles</span>
                                <div class="card-header-right">

                                </div>
                            </div>
                            <div class="rc-card-body">
                                <div class="inner-heading">Platform Membership</div>
                                <div class="toggle-row">
                                    <span class="toggle-label">Staff Member of Research Admission?</span>
                                    <div class="toggle-group">
                                        <button class="tog {{ $registeredMember->is_staff_member == 1 ? 'active-yes' : '' }}" data-id="{{ $registeredMember->id }}"  onclick="toggle(this,'yes')" data-group="g1">Yes</button>
                                        <button class="tog {{ $registeredMember->is_staff_member == 0 ? 'active-no' : '' }}"  data-id="{{ $registeredMember->id }}"  onclick="toggle(this,'no')" data-group="g1">No</button>
                                    </div>
                                </div>
                                @if($registeredMember->is_staff_member == 1)
                                    <div class="toggle-row">
                                        <span class="toggle-label">Type of Role?</span>
                                        <div class="toggle-group">
                                            <button class="tog {{ $registeredMember->staff_role_type == 'ambassador' ? 'active-yes' : '' }}" onclick="toggle_role(this,'yes')" data-id="{{ $registeredMember->id }}" data-group="g1">Ambassador</button>
                                            <button class="tog {{ $registeredMember->staff_role_type == 'moderator' ? 'active-no' : '' }}" onclick="toggle_role(this,'no')" data-id="{{ $registeredMember->id }}" data-group="g1">Moderator</button>
                                        </div>
                                    </div>
                                    @if($registeredMember->staff_role_type == 'moderator')
                                        <div class="toggle-row">
                                            <span class="toggle-label">Moderator Portal Access</span>
                                            <div class="toggle-group">
                                                <button class="tog {{ $registeredMember->has_moderator_portal_access == 1 ? 'active-yes' : '' }}" id="modTogYes" onclick="toggle_moderator_portal(this,'yes')" data-id="{{ $registeredMember->id }}" data-group="g3">Yes</button>
                                                <button class="tog {{ $registeredMember->has_moderator_portal_access == 0 ? 'active-no' : '' }}" id="modTogNo" onclick="toggle_moderator_portal(this,'no')" data-id="{{ $registeredMember->id }}" data-group="g3">No</button>
                                            </div>
                                        </div>
                                    @endif
                                    @if($registeredMember->staff_role_type == 'ambassador')
                                        <div class="toggle-row">
                                            <span class="toggle-label">Ambassador Portal Access</span>
                                            <div class="toggle-group">
                                                <button class="tog {{ $registeredMember->has_ambassador_portal_access == 1 ? 'active-yes' : '' }}" id="modTogYes" onclick="toggle_ambassador_portal(this,'yes')" data-id="{{ $registeredMember->id }}" data-group="g3">Yes</button>
                                                <button class="tog {{ $registeredMember->has_ambassador_portal_access == 0 ? 'active-no' : '' }}" id="modTogNo" onclick="toggle_ambassador_portal(this,'no')" data-id="{{ $registeredMember->id }}" data-group="g3">No</button>
                                            </div>
                                        </div>
                                    @endif
                                @endif

                                <!-- <div class="toggle-row">
                                    <span class="toggle-label">Consultant of Research Cafe?</span>
                                    <div class="toggle-group">
                                    <button class="tog" onclick="toggle(this,'yes')" data-group="g2">Yes</button>
                                    <button class="tog active-no" onclick="toggle(this,'no')" data-group="g2">No</button>
                                    </div>
                                </div> -->
                                <div class="toggle-row">
                                    <span class="toggle-label">Peer of Research Cafe?</span>
                                    <div class="toggle-group">
                                    <button class="tog" onclick="toggle(this,'yes')" data-group="g2">Yes</button>
                                    <button class="tog active-no" onclick="toggle(this,'no')" data-group="g2">No</button>
                                    </div>
                                </div>
                                <div class="toggle-row">
                                    <span class="toggle-label">Host Dashboard Access?</span>
                                    <div class="toggle-group">
                                    <button class="tog {{ $registeredMember->host_dashboard_access == 2 ? 'active-yes' : '' }}" onclick="host_toggle(this,'yes')" data-id="{{ $registeredMember->id }}"  data-group="g2">Yes</button>
                                    <button class="tog {{ in_array($registeredMember->host_dashboard_access,[0,1]) ? 'active-no' : '' }}" onclick="host_toggle(this,'no')" data-id="{{ $registeredMember->id }}"  data-group="g2" >No</button>
                                    </div>
                                </div>
                                <div class="toggle-row">
                                    <span class="toggle-label">Ambassador Access to Communities?</span>
                                    <div class="toggle-group">
                                        <button class="tog {{ $registeredMember->hasCommunityAmbassadorAccess() ? 'active-yes' : '' }}" onclick="toggle_community_ambassador(this,'yes')" data-id="{{ $registeredMember->id }}">Yes</button>
                                        <button class="tog {{ !$registeredMember->hasCommunityAmbassadorAccess() ? 'active-no' : '' }}" onclick="toggle_community_ambassador(this,'no')" data-id="{{ $registeredMember->id }}">No</button>
                                    </div>
                                </div>
                                <div class="toggle-row">
                                    <span class="toggle-label">Advisor Access to Communities?</span>
                                    <div class="toggle-group">
                                        <button class="tog {{ $registeredMember->hasCommunityAdvisorAccess() ? 'active-yes' : '' }}" onclick="toggle_community_advisor(this,'yes')" data-id="{{ $registeredMember->id }}">Yes</button>
                                        <button class="tog {{ !$registeredMember->hasCommunityAdvisorAccess() ? 'active-no' : '' }}" onclick="toggle_community_advisor(this,'no')" data-id="{{ $registeredMember->id }}">No</button>
                                    </div>
                                </div>
                                <div class="toggle-row">
                                    <span class="toggle-label">Secretary Access to Communities?</span>
                                    <div class="toggle-group">
                                        <button class="tog {{ (int) ($registeredMember->has_community_secretary_access ?? 0) === 1 ? 'active-yes' : '' }}" onclick="toggle_community_secretary(this,'yes')" data-id="{{ $registeredMember->id }}" data-group="g2">Yes</button>
                                        <button class="tog {{ (int) ($registeredMember->has_community_secretary_access ?? 0) === 0 ? 'active-no' : '' }}" onclick="toggle_community_secretary(this,'no')" data-id="{{ $registeredMember->id }}" data-group="g2">No</button>
                                    </div>
                                </div>

                                <div class="toggle-row">
                                    <span class="toggle-label">Café Wallet Access?</span>
                                    <div class="toggle-group">
                                        <button type="button" class="tog {{ (int) ($registeredMember->has_cafe_wallet_access ?? 0) === 1 ? 'active-yes' : '' }}" onclick="toggle_cafe_wallet_access(this,'yes')" data-id="{{ $registeredMember->id }}">Yes</button>
                                        <button type="button" class="tog {{ (int) ($registeredMember->has_cafe_wallet_access ?? 0) === 0 ? 'active-no' : '' }}" onclick="toggle_cafe_wallet_access(this,'no')" data-id="{{ $registeredMember->id }}">No</button>
                                    </div>
                                </div>

                                <div class="inner-heading" style="margin-top:4px;">Admin Note</div>
                                <div class="note-wrap">
                                    <div class="note-display" id="noteDisplay" onclick="openNoteEditor()" data-note="{{ $registeredMember->admin_notes }}" title="Click to add a note">{{ $registeredMember->admin_notes ?: 'No admin notes added for this member yet.' }}</div>
                                    <div class="note-edit-wrap" id="noteEditWrap">
                                        <form class="note_form" action="{{route('admin.ajax-post',['name'=>'member_admin_note'])}}" method="POST">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="id" value="{{ $registeredMember->id }}">
                                            <textarea name="note" class="note-textarea" id="noteTextarea" placeholder="Add an admin note…">{{ $registeredMember->admin_notes }}</textarea>
                                            <div class="note-actions">
                                                <button type="button" class="note-btn note-btn-cancel" onclick="cancelNote()">Cancel</button>
                                                {{-- <button class="note-btn note-btn-save" onclick="saveNote()">Save Note</button> --}}
                                                <button type="submit" class="note-btn note-btn-save">Save Note</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(in_array($registeredMember->host_dashboard_access,[1,2]))
                    @php
                        $hostUser = $registeredMember->host_member;
                    @endphp
                    <div class="row g-3 mb-3">
                        <!-- Applicant Details -->
                        <div class="col-12">
                            <div class="rc-card h-100 host-box">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-user"></i>
                                    </div>
                                    <span class="card-title-rc">
                                        Host Profile
                                        @if(!empty($hostUser->host_code))
                                            <span class="ms-2 light-text"></span>
                                            <span class="gen-bdg-bold ms-1">Host Ref. {{ $hostUser->host_code }}</span>
                                        @endif
                                    </span>
                                    <div class="card-header-right">
                                        <button class="btn-edit open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'host_profile_edit','id'=>$hostUser->id])}}" data-title="HOST PROFILE EDIT">
                                            <i class="fi fi-rr-pencil"></i> Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="rc-card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="info-row">
                                                <span class="info-key">Field of Research</span>
                                                <span class="info-val">{{ $hostUser->field_of_research }}</span>
                                            </div>
                                            @if($hostUser->academic_profile_linkedin || $hostUser->university_profile_link || $hostUser->academic_profile_google_scholar || $hostUser->academic_profile_orcid)
                                            <div class="info-row">
                                                <span class="info-key">Academic Profile</span>
                                                <span class="info-val">
                                                    <div class="d-flex social">
                                                        @if($hostUser->university_profile_link)
                                                            <a href="{{ $hostUser->university_profile_link }}" class="act-link">University ↗</a>
                                                        @endif
                                                        @if($hostUser->academic_profile_linkedin)
                                                            <a href="{{ $hostUser->academic_profile_linkedin }}" class="act-link">LinkedIn ↗</a>
                                                        @endif
                                                        @if($hostUser->academic_profile_google_scholar)
                                                            <a href="{{ $hostUser->academic_profile_google_scholar }}" class="act-link">Google Scholar ↗</a>
                                                        @endif
                                                        @if($hostUser->academic_profile_orcid)
                                                            <a href="{{ $hostUser->academic_profile_orcid }}" class="act-link">ORCID ↗</a>
                                                        @endif
                                                    </div>
                                                </span>
                                            </div>
                                            @endif
                                            <div class="info-row">
                                                <span class="info-key">Submitted On</span>
                                                <span class="info-val">{{ $hostUser->host_submitted_at ? utc_to_ltz($hostUser->host_submitted_at, 'd M Y, g:i A', local_tz($adminUser)) : '—' }}</span>
                                            </div>
                                            @if($hostUser->approved_at)
                                            <div class="info-row">
                                                <span class="info-key">Approved On</span>
                                                <span class="info-val">{{ $hostUser->approved_at ? utc_to_ltz($hostUser->approved_at, 'd M Y, g:i A', local_tz($adminUser)) : '—' }}</span>
                                            </div>
                                            @endif
                                            <div class="info-row">
                                                <span class="info-key">Host Share</span>
                                                <span class="info-val">
                                                    <span class="gen-badge">
                                                        {{ ($hostUser->host_share !== null && $hostUser->host_share !== '') ? $hostUser->host_share . '%' : '-' }}
                                                    </span>
                                                </span>
                                                <span class="info-key">Research Café Share</span>
                                                <span class="info-val">
                                                    <span class="gen-badge">
                                                        {{ ($hostUser->research_share !== null && $hostUser->research_share !== '') ? $hostUser->research_share . '%' : '-' }}
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-row">
                                                <span class="info-key">Wants to Host</span>
                                                <span class="info-val">
                                                    @if($hostUser->like_to_host_course == 1)
                                                        <span class="gen-badge me-1">Courses</span>
                                                    @endif
                                                    @if($hostUser->like_to_host_workshop == 1)
                                                        <span class="gen-badge">Workshop</span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="info-row d-inline-block">
                                                <span class="info-key d-block mb-2">Bio / Areas of Expertise</span>
                                                <span class="info-val">
                                                    {{ $hostUser->about_yourself }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="info-row">
                                                <span class="info-key">Current Status</span>
                                                <span class="info-val">
                                                    @if($hostUser->status == 0)
                                                        <span class="gen-badge orange">Pending</span>
                                                    @elseif($hostUser->status == 1)
                                                        <span class="gen-badge green">Approved</span>
                                                    @elseif($hostUser->status == 2)
                                                        <span class="gen-badge red">Rejected</span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="info-row d-inline-block">
                                                <span class="info-key d-block mb-2">Admin Notes (internal only)</span>
                                                <span class="info-val">
                                                    {{  $hostUser->host_notes }}
                                                </span>
                                            </div>
                                            <div class="info-row">
                                                <span class="info-key">Delete this Host</span>
                                                <span class="info-val">
                                                    <button class="btn-delete-status delete_host_member" data-id="{{ $hostUser->id }}">
                                                        <i class="fi fi-rr-trash"></i> Delete
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div id="cafe-wallet-section" style="{{ (int) ($registeredMember->has_cafe_wallet_access ?? 0) === 1 ? '' : 'display:none;' }}" data-member-id="{{ $registeredMember->id }}" data-wallet-id="{{ $cafeWallet->id ?? '' }}" data-activate-url="{{ route('admin.wallet.activate', $registeredMember->id) }}" data-wallet-base-url="{{ url('/admin/wallets') }}">
                <!-- ── ROW 3 ── -->
                <div class="row g-3 mb-3" style="{{ $cafeWallet ? 'display:none;' : '' }}">
                    <!-- Wallet -->
                    <div class="col-12">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-wallet"></i>
                                </div>
                                <span class="card-title-rc">Research Café Wallet</span>
                                <span class="gen-badge">Not activated</span>
                                <div class="card-header-right">
                                    <span class="light-text">Wallet ID is assigned on activation</span>
                                </div>
                            </div>
                            <div class="rc-card-body">
                                <div class="rcw-confirm mt-3">
                                    <div class="inner">
                                        <p id="rcw-confirm-text">
                                            Activate this member's wallet with <b data-confirm="opening">no opening credit</b>,
                                            <b data-confirm="alert">an alert below £5.00</b> and
                                            <b data-confirm="limit">no per-transaction limit</b>?
                                            <span data-confirm="notify">The member will be emailed.</span>
                                        </p>
                                        <button type="button" class="btn-rc btn-rc-cancel">Back</button>
                                        <button type="button" class="btn gen_btn confirm-btn">
                                            <i class="fi fi-rr-power"></i>
                                            Confirm activation
                                        </button>
                                    </div>
                                </div>

                                <div class="rcw-act mt-3" style="{{ $cafeWallet ? 'display:none;' : '' }}">
                                    <div class="row g-0">
                                        <div class="col-lg-3 rcw-act-cell">
                                            <div class="rcw-act-col">
                                                <div class="rcw-act-hd">
                                                    <span class="inner-heading">Eligibility</span>
                                                    {{-- <span class="gen-badge green ms-auto">Eligible</span> --}}
                                                </div>
                                                <ul class="rcw-chk-list">
                                                    <li>
                                                        <i class="fi fi-rr-badge-check"></i>
                                                        <span>Email verified</span>
                                                        <span>{{ $registeredMember->email ? 'On file' : 'Not available' }}</span>
                                                    </li>
                                                    <li>
                                                        <i class="fi fi-rr-badge-check"></i>
                                                        <span>Membership Type</span>
                                                        <span>{{ $levelMap[$registeredMember->current_level] ?? 'Not specified' }}</span>
                                                    </li>
                                                    @php
                                                        $communityRoles = [];
                                                        if ($registeredMember->hasCommunityAmbassadorAccess()) {
                                                            $communityRoles[] = 'Ambassador';
                                                        }
                                                        if ($registeredMember->hasCommunityAdvisorAccess()) {
                                                            $communityRoles[] = 'Advisor';
                                                        }
                                                        if ((int) ($registeredMember->has_community_secretary_access ?? 0) === 1) {
                                                            $communityRoles[] = 'Secretary';
                                                        }
                                                    @endphp
                                                    <li class="rcw-status-row">
                                                        <i class="fi fi-rr-badge-check"></i>
                                                        <span>Research Café status</span>
                                                        <span>{{ $communityRoles ? implode(', ', $communityRoles) : '—' }}</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-lg-5 rcw-act-cell">
                                            <div class="rcw-act-col">
                                                <span class="inner-heading">Wallet settings</span>
                                                <div class="row g-2">
                                                    <div class="col-sm-6 form-group">
                                                        <label class="form-label" for="rcw-open">Opening credit</label>
                                                        <div class="rcw-money">
                                                            <span>£</span
                                                            ><input
                                                                id="rcw-open"
                                                                class="form-control rcw-inp"
                                                                type="number"
                                                                min="0"
                                                                step="0.01"
                                                                placeholder="0.00"
                                                                value=""
                                                                data-input="opening"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 form-label">
                                                        <label class="form-label" for="rcw-ctype">Credit reason</label>
                                                        <select id="rcw-ctype" class="form-control">
                                                            <option value="Welcome credit" selected>Welcome credit</option>
                                                            <option value="Complimentary credit">Complimentary credit</option>
                                                            <option value="Goodwill adjustment">Goodwill adjustment</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-6 form-group">
                                                        <label class="form-label" for="rcw-alert">Low-balance alert</label>
                                                        <select id="rcw-alert" class="form-control">
                                                            <option value="5.00" {{ !$cafeWallet || $cafeWallet->low_balance_threshold === '5.00' ? 'selected' : '' }}>Below £5.00</option>
                                                            <option value="10.00" {{ $cafeWallet && $cafeWallet->low_balance_threshold === '10.00' ? 'selected' : '' }}>Below £10.00</option>
                                                            <option value="20.00" {{ $cafeWallet && $cafeWallet->low_balance_threshold === '20.00' ? 'selected' : '' }}>Below £20.00</option>
                                                            <option value="off" {{ $cafeWallet && $cafeWallet->low_balance_threshold === null ? 'selected' : '' }}>Off</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-6 form-group">
                                                        <label class="form-label" for="rcw-limit">Per-transaction limit</label>
                                                        <select id="rcw-limit" class="form-control">
                                                            <option value="none" {{ !$cafeWallet || $cafeWallet->transaction_limit === null ? 'selected' : '' }}>No limit</option>
                                                            <option value="50.00" {{ $cafeWallet && $cafeWallet->transaction_limit === '50.00' ? 'selected' : '' }}>£50.00</option>
                                                            <option value="100.00" {{ $cafeWallet && $cafeWallet->transaction_limit === '100.00' ? 'selected' : '' }}>£100.00</option>
                                                            <option value="250.00" {{ $cafeWallet && $cafeWallet->transaction_limit === '250.00' ? 'selected' : '' }}>£250.00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 rcw-act-cell rcw-act-final">
                                            <div class="rcw-act-col">
                                                <span class="inner-heading">Activation</span>
                                                <div class="rcw-toggles">
                                                    <label class="rcw-checkline"
                                                        ><input type="checkbox" data-input="notify" checked /><span
                                                            >Email member on activation</span
                                                        ></label
                                                    >
                                                    <label class="rcw-checkline"
                                                        ><input type="checkbox" data-input="topups" /><span
                                                            >Allow member to top-up</span
                                                        ></label
                                                    >
                                                </div>
                                                <div class="rcw-recap">
                                                    <div><span>Starting balance</span><b data-recap="">£0.00</b></div>
                                                    <div><span>Activated by</span><b>{{ $adminUser->name ?? 'Admin' }}</b></div>
                                                </div>
                                                <button type="button" class="btn gen_btn activate-btn">
                                                    <i class="fi fi-rr-power"></i>
                                                    Activate Wallet
                                                </button>
                                                <span class="rcw-audit"><i class="fi fi-rr-receipt"></i> Logged to the member's audit trail</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mb-3 row-after-activation" style="{{ $cafeWallet ? '' : 'display:none;' }}">
                    <div class="col-12">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-wallet"></i>
                                </div>
                                <span class="card-title-rc">Research Café Wallet</span>
                                <span class="gen-bdg-bold">Wallet ID {{ $cafeWallet->wallet_number ?? '' }}</span>
                                <span class="gen-badge green js-badge-active" style="{{ $cafeWallet && $cafeWallet->status === 'active' ? '' : 'display:none;' }}">Active</span>
                                <label class="rcw-checkline"
                                    ><input type="checkbox" class="js-topup-toggle" {{ $cafeWallet && $cafeWallet->allow_card_topups ? 'checked' : '' }} /><span
                                        >Allow member to top-up</span
                                    ></label
                                >
                                <span class="gen-badge red js-badge-frozen" style="{{ $cafeWallet && $cafeWallet->status !== 'active' ? '' : 'display:none;' }}">{{ $cafeWallet ? ucfirst(str_replace('_', ' ', $cafeWallet->status)) : 'Frozen' }}</span>
                                <div class="card-header-right">
                                    <span class="light-text">{{ $cafeWallet ? 'Activated ' . ($cafeWallet->activated_at ? utc_to_ltz($cafeWallet->activated_at, 'd M Y, h:i A', local_tz($adminUser)) : '') . ' by ' . ($cafeWallet->activated_by_admin_id ? 'Admin' : 'System') : '' }}</span>
                                    <button type="button" class="btn-rc btn-rc-cancel js-freeze-btn" style="{{ $cafeWallet && $cafeWallet->status === 'active' ? '' : 'display:none;' }}">Freeze</button>
                                    <button type="button" class="btn-rc btn-rc-cancel js-unfreeze-btn" style="{{ $cafeWallet && !in_array($cafeWallet->status, ['active', 'closed'], true) ? '' : 'display:none;' }}">Unfreeze</button>
                                    <button type="button" class="btn gen_btn ms-1 credit-btn" style="{{ $cafeWallet && $cafeWallet->status === 'closed' ? 'display:none;' : '' }}">Add Credit</button>
                                </div>
                            </div>
                            <div class="rc-card-body">
                                <div class="rcw-add mt-3">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <div class="rcw-field">
                                                <span class="form-label">Amount</span>
                                                <div class="rcw-quick">
                                                    <button type="button" class="rcw-q" data-amount="10">£10</button>
                                                    <button type="button" class="rcw-q active" data-amount="20">£20</button>
                                                    <button type="button" class="rcw-q" data-amount="50">£50</button>
                                                    <button type="button" class="rcw-q" data-amount="100">£100</button>
                                                    <label class="visually-hidden" for="rcw-amt">Custom amount</label>
                                                    <input id="rcw-amt" class="form-control rcw-inp rcw-amt-input" type="number" min="0.01" step="0.01" value="20" data-input="amount">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="rcw-field">
                                                <label class="form-label" for="rcw-type">Credit type</label>
                                                <select id="rcw-type" class="form-control rcw-inp" data-input="method">
                                                    <option selected="">Manual top-up</option>
                                                    <option>Complimentary credit</option>
                                                    <option>Goodwill adjustment</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="rcw-field">
                                                <label class="form-label" for="rcw-note">Note to member (optional)</label>
                                                <input id="rcw-note" class="form-control rcw-inp" type="text" placeholder="e.g. Launch week credit" value="" data-input="note">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rcw-add-foot">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <span class="new-balance">New balance after credit: <strong class="js-new-balance">£20.00</strong> · This credit will be recorded in the audit trail</span>
                                                <span class="rcw-spacer"></span>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <button type="button" class="btn-rc btn-rc-cancel">Cancel</button>
                                                <button type="button" class="btn gen_btn ms-1 js-confirm-credit">Confirm Credit <span class="js-btn-amount">£20.00</span></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-lg-4">
                                        <div class="rcw-bal">
                                            <span class="inner-heading">Available balance</span>
                                            <span class="rcw-bal-amt">£{{ number_format((float) ($cafeWallet->balance ?? 0), 2) }}</span>
                                            <span class="rcw-bal-sub">£{{ number_format((float) ($cafeWallet->held_balance ?? 0), 2) }} on hold</span>
                                            <div class="rcw-bal-foot"><i class="fi fi-rr-bell"></i> {{ $cafeWallet && $cafeWallet->low_balance_threshold !== null ? 'Low-balance alert below £' . number_format((float) $cafeWallet->low_balance_threshold, 2) : 'Low-balance alert off' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row g-2 h-100">
                                            <div class="col-6">
                                                <div class="rcw-stat"><span class="inner-heading">Total credited</span><b>£{{ number_format((float) $cafeWalletSummary->total_credited, 2) }}</b></div>
                                            </div>
                                            <div class="col-6">
                                                <div class="rcw-stat"><span class="inner-heading">Total spent</span><b>£{{ number_format((float) $cafeWalletSummary->total_spent, 2) }}</b></div>
                                            </div>
                                            <div class="col-6">
                                                <div class="rcw-stat"><span class="inner-heading">Refunded</span><b>£{{ number_format((float) $cafeWalletSummary->total_refunded, 2) }}</b></div>
                                            </div>
                                            <div class="col-6">
                                                <div class="rcw-stat"><span class="inner-heading">Transactions</span><b>{{ (int) $cafeWalletSummary->transaction_count }}</b></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="rcw-last">
                                            <div class="rcw-last-row">
                                                <span class="inner-heading">Last used</span><span class="rcw-spacer"></span><span class="rcw-meta"></span>
                                            </div>
                                            <span class="rcw-empty">{{ $cafeWallet && $cafeWallet->transactions->isNotEmpty() ? $cafeWallet->transactions->first()->description . ' · ' . optional($cafeWallet->transactions->first()->created_at)->diffForHumans() : 'No spending yet. Payments for courses, workshops and events will appear here.' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="data-card mt-3">
                                    <div class="controls-row">
                                        <div class="card-header-title">
                                            <i class="fi fi-rr-receipt d-flex"></i>
                                            Transaction History
                                        </div>
                                        <div class="tabs wallet-transaction-tabs">
                                            <button type="button" class="tab wallet-transaction-filter active" data-filter="all">All <span class="cnt">{{ (int) $cafeWalletSummary->transaction_count }}</span></button>
                                            <button type="button" class="tab wallet-transaction-filter" data-filter="credits">Credits <span class="cnt">{{ (int) $cafeWalletSummary->credit_count }}</span></button>
                                            <button type="button" class="tab wallet-transaction-filter" data-filter="debits">Debits <span class="cnt">{{ (int) $cafeWalletSummary->debit_count }}</span></button>
                                            <button type="button" class="tab wallet-transaction-filter" data-filter="refunds">Refunds <span class="cnt">{{ (int) $cafeWalletSummary->refund_count }}</span></button>
                                            <button type="button" class="tab wallet-transaction-filter" data-filter="holds">Holds <span class="cnt">{{ (int) $cafeWalletSummary->hold_count }}</span></button>
                                        </div>
                                        <div class="filter-row toolbar">
                                            <select class="filter-select filter-type">
                                                <option value="all_types">Last 90 days</option>
                                                <option value="course">Last 30 days</option>
                                                <option value="workshop">Since activation</option>
                                            </select>
                                            <div class="search-wrap">
                                                <i class="fi fi-rr-search"></i>
                                                <input class="search-input search_section" type="text" placeholder="Search reference or item…">
                                            </div>
                                            <a class="act-link" href="#">Export CSV →</a>
                                        </div>
                                    </div>
                                    <div class="table-card">
                                        <div class="table-responsive">
                                            <table class="table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th style="width: auto;">Date</th>
                                                        <th>Reference</th>
                                                        <th>Description</th>
                                                        <th class="text-center">Type</th>
                                                        <th class="text-end">Amount</th>
                                                        <th class="text-end">Balance</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($cafeWallet?->transactions ?? collect()) as $transaction)
                                                        <tr class="wallet-transaction-row" data-type="{{ $transaction->type }}" data-filter="{{ in_array($transaction->type, ['activation_credit', 'credit'], true) ? 'credits' : (in_array($transaction->type, ['debit'], true) ? 'debits' : (in_array($transaction->type, ['refund'], true) ? 'refunds' : (in_array($transaction->type, ['hold', 'hold_release', 'hold_capture'], true) ? 'holds' : 'other'))) }}">
                                                            <td>
                                                                <div class="bold_text">{{ $transaction->created_at ? utc_to_ltz($transaction->created_at, 'd M Y', local_tz($adminUser)) : '' }}</div>
                                                                <span class="light-text">{{ $transaction->created_at ? utc_to_ltz($transaction->created_at, 'h:i A', local_tz($adminUser)) : '' }}</span>
                                                            </td>
                                                            <td>{{ $transaction->transaction_ref }}</td>
                                                            <td>
                                                                <div class="bold_text">{{ $transaction->source_type === 'seat_booking' && !empty($transaction->metadata['event_title']) ? $transaction->metadata['event_title'] : $transaction->description }}</div>
                                                                @if($transaction->note)<span class="light-text">{{ preg_replace_callback('/^(\d+)\s+seat\(s\)/i', fn ($m) => $m[1] . ' ' . ((int) $m[1] === 1 ? 'Seat' : 'Seats'), $transaction->note) }}</span>@endif
                                                            </td>
                                                            <td class="text-center"><span class="gen-badge">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span></td>
                                                            <td class="text-end">@if((float) $transaction->amount > 0)<span @if(in_array($transaction->type, ['debit', 'hold'])) class="text-danger" @else style="color:var(--primary)" @endif>{{ in_array($transaction->type, ['debit', 'hold']) ? '−' : '+' }}£{{ number_format((float) $transaction->amount, 2) }}</span>@else&mdash;@endif</td>
                                                            <td class="text-end">£{{ number_format((float) $transaction->balance_after, 2) }}</td>
                                                            <td class="text-center"><span class="gen-badge {{ $transaction->status === 'completed' ? 'green' : 'red' }}">{{ ucfirst($transaction->status) }}</span></td>
                                                            <td class="text-center">—</td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="8" class="text-center light-text">No wallet transactions yet.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                            <div class="pagination-bar">
                                                @php
                                                    $walletShownCount = $cafeWallet ? $cafeWallet->transactions->count() : 0;
                                                    $walletTotalCount = $cafeWallet ? $cafeWallet->transactions()->count() : 0;
                                                @endphp
                                                <span class="pagination-info">
                                                    Showing <strong>{{ $walletShownCount }}</strong> of <strong>{{ $walletTotalCount }}</strong>
                                                    {{ \Illuminate\Support\Str::plural('transaction', $walletTotalCount) }}
                                                    @if($walletTotalCount > $walletShownCount)
                                                        <span class="light-text">(latest {{ $walletShownCount }} shown)</span>
                                                    @endif
                                                </span>
                                                <div class="pagination-controls">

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
                <!-- ── ROW 3 ── -->
                <div class="row g-3 mb-3 d-none">
                    <!-- Recent Activity -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-clock"></i>
                                </div>
                                <span class="card-title-rc">Recent Activity</span>
                            </div>
                            <div class="rc-card-body">
                                <div class="timeline">
                                    <div class="tl-item">
                                        <div class="tl-dot-wrap">
                                            <div class="tl-dot" style="background:var(--success);"></div>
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
                                            <div class="tl-dot" style="background:var(--primary);"></div>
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
                                            <div class="tl-dot" style="background:var(--border);"></div>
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
                    <!-- Contact & Communication -->
                    <div class="col-6">
                        <div class="rc-card h-100">
                            <div class="card-header-rc">
                                <div class="card-icon">
                                    <i class="fi fi-rr-comment"></i>
                                </div>
                                <span class="card-title-rc">Contact &amp; Communication</span>
                                <div class="card-header-right">
                                    <button class="btn-edit" onclick="openModal('modal-contact')">
                                        <i class="fi fi-rr-pencil"></i> Edit
                                    </button>
                                </div>
                            </div>
                            <div class="rc-card-body">
                                <div class="info-row"><span class="info-key">Primary Email</span><span class="info-val" style="font-weight:500;color:#4e4b6e;"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="dfb2b0acabbeb9b6b5aaadedef9fb8b2beb6b3f1bcb0b2">[email&#160;protected]</a></span></div>
                                <div class="info-row"><span class="info-key">Phone Number</span><span class="info-val muted">Not provided</span></div>
                                <div class="info-row"><span class="info-key">LinkedIn</span><span class="info-val muted">Not linked</span></div>
                                <div class="info-row"><span class="info-key">ResearchGate</span><span class="info-val muted">Not linked</span></div>
                                <div class="info-row"><span class="info-key">ORCID</span><span class="info-val muted">Not linked</span></div>
                                <div class="info-row"><span class="info-key">Personal Website</span><span class="info-val muted">Not provided</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ── ENGAGEMENT HISTORY ── -->
                {{-- <div class="sec-label" style="margin-top:8px;">Engagement History</div>
                <div class="engage-section">
                    <div class="engage-header">
                        <div class="engage-header-top">
                            <div class="engage-title-wrap">
                                <div class="card-icon"><i class="fi fi-rr-calendar"></i></div>
                                <span class="engage-title">All Engagements</span>
                            </div>
                            <div class="engage-summary">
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
                                <i class="fi fi-rr-chalkboard-user"></i> Workshops <span class="etab-count">1</span>
                            </div>
                            <div class="etab tab-course" onclick="switchTab('courses',this)">
                                <i class="fi fi-rr-book-open-cover"></i> Courses <span class="etab-count">1</span>
                            </div>
                        </div>
                    </div>
                    <!-- EVENTS -->
                    <div id="panel-events" class="tab-panel active">
                        <div id="event_tab_table"></div>
                    </div>
                    <!-- WORKSHOPS -->
                    <div id="panel-workshops" class="tab-panel">
                        <div id="workshop_tab_table"></div>
                    </div>
                    <!-- COURSES -->
                    <div id="panel-courses" class="tab-panel">
                        <div id="course_tab_table"></div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="{{ route('admin.delete_reg_member') }}">
    @csrf
    @method('DELETE')
    <input type="hidden" name="delete_id" id="delete_id">
</form>

@endsection

@push('js')
<script>

    /**
     * SweetAlert2 confirm that also works when the legacy SweetAlert v1 script
     * (loaded after SweetAlert2 in layouts/bottom) has overwritten the global `swal`.
     * Usage: rcConfirm(msg, onConfirm, { confirmButtonClass: 'btn-success' })
     */
    window.rcConfirm = function (message, onConfirm, options) {
        options = options || {};

        var titleText = 'Are you sure?';

        // Preferred: SweetAlert2 API (v2 is loaded from CDN in the admin layout).
        if (window.Swal && typeof window.Swal.fire === 'function') {
            return window.Swal.fire({
                title: titleText,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes!',
                cancelButtonText: 'No!',
                confirmButtonColor: options.confirmButtonClass === 'btn-success' ? '#1e7a6a' : '#c0392b',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    onConfirm();
                }
            });
        }

        // Fallback: legacy SweetAlert v1.
        if (typeof window.swal === 'function') {
            return window.swal({
                title: titleText,
                text: message,
                type: 'warning',
                showCancelButton: true,
                confirmButtonClass: options.confirmButtonClass || 'btn-danger',
                cancelButtonClass: 'btn-info',
                confirmButtonText: 'Yes!',
                cancelButtonText: 'No!',
            }, function (isConfirm) {
                if (isConfirm) {
                    onConfirm();
                }
            });
        }

        // Last resort: native browser confirm.
        if (window.confirm(message)) {
            onConfirm();
        }
    };

    /**
     * Legacy bridge: layouts/bottom loads the old SweetAlert v1 script AFTER
     * SweetAlert2, which replaces window.swal with the v1 API. v1 is not
     * guaranteed to exist, which made every swal(...) call on this page silently
     * do nothing (e.g. the Active / Suspended buttons).
     *
     * This maps the v1 signature swal({options}, callback) onto SweetAlert2,
     * so all existing call sites keep working and get the modern dialog.
     */
    (function () {
        if (!window.Swal || typeof window.Swal.fire !== 'function') {
            return;
        }

        window.swal = function (options, callback) {
            options = options || {};

            var config = {
                title: options.title || options.text || '',
                text: options.text && options.title ? options.text : undefined,
                icon: options.type || options.icon || undefined,
                showCancelButton: !!options.showCancelButton,
                confirmButtonText: options.confirmButtonText || 'OK',
                cancelButtonText: options.cancelButtonText || 'Cancel',
                confirmButtonColor: options.confirmButtonClass === 'btn-success' ? '#1e7a6a'
                    : (options.confirmButtonClass === 'btn-danger' ? '#c0392b' : undefined),
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                allowOutsideClick: false,
                allowEscapeKey: true,
            };

            if (!config.text) {
                delete config.text;
            }

            return window.Swal.fire(config).then(function (result) {
                if (typeof callback === 'function') {
                    // v1 semantics: the callback receives true / false.
                    callback(result.isConfirmed);
                }
            });
        };
    })();

    $(function () {
        const $walletSection = $('#cafe-wallet-section');
        const walletBaseUrl = $walletSection.data('wallet-base-url');
        const walletId = $walletSection.data('wallet-id');
        const walletUrl = () => `${walletBaseUrl}/${walletId}`;
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });

        function walletError(xhr) {
            const message = xhr.responseJSON && xhr.responseJSON.msg
                ? xhr.responseJSON.msg
                : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Wallet request failed.');
            if (typeof pop_up_msg === 'function') pop_up_msg(message, 'error');
            else window.alert(message);
        }

        $('.rcw-add').each(function () {
            const wrap = this;
            const buttons = wrap.querySelectorAll('.rcw-q');
            const input = wrap.querySelector('.rcw-amt-input');
            const balance = wrap.querySelector('.js-new-balance');
            const btnLabel = wrap.querySelector('.js-btn-amount');
            if (!input || !balance || !btnLabel) return;

            const render = value => {
                const parsed = Number.parseFloat(value);
                const formatted = '£' + (Number.isFinite(parsed) ? parsed : 0).toFixed(2);
                balance.textContent = formatted;
                btnLabel.textContent = formatted;
                buttons.forEach(button => button.classList.toggle('active', Number(button.dataset.amount) === parsed));
            };
            buttons.forEach(button => button.addEventListener('click', function () {
                input.value = this.dataset.amount;
                render(input.value);
            }));
            input.addEventListener('input', () => render(input.value));
            render(input.value);
        });

        $('.credit-btn').on('click', function () {
            $(this).closest('.rc-card').find('.rcw-add').stop(true, true).slideToggle(200);
            $(this).toggleClass('is-open');
        });

        $(document).on('click', '.rcw-add .btn-rc-cancel', function () {
            $(this).closest('.rcw-add').slideUp(200);
            $(this).closest('.rc-card').find('.credit-btn').removeClass('is-open');
        });

        // Build the confirmation sentence from the values actually chosen above,
        // so the admin never confirms text that contradicts the form.
        function updateActivationConfirm() {
            const $activation = $('#cafe-wallet-section .rcw-act');
            if (!$activation.length) return;

            // The confirmation banner (.rcw-confirm) is a sibling of .rcw-act, so
            // look it up inside the whole wallet section instead of $activation.
            const $section = $('#cafe-wallet-section');

            const money = value => '£' + (Number.isFinite(Number.parseFloat(value)) ? Number.parseFloat(value) : 0).toFixed(2);

            const openingValue = Number.parseFloat($activation.find('#rcw-open').val());
            const opening = (Number.isFinite(openingValue) && openingValue > 0)
                ? money(openingValue) + ' opening credit'
                : 'no opening credit';

            const alertValue = $activation.find('#rcw-alert').val();
            const alert = alertValue === 'off'
                ? 'low-balance alerts turned off'
                : 'an alert below ' + money(alertValue);

            const limitValue = $activation.find('#rcw-limit').val();
            const limit = limitValue === 'none'
                ? 'no per-transaction limit'
                : 'a ' + money(limitValue) + ' per-transaction limit';

            const notify = $activation.find('[data-input="notify"]').is(':checked')
                ? 'The member will be emailed.'
                : 'The member will not be emailed.';

            $section.find('[data-confirm="opening"]').text(opening);
            $section.find('[data-confirm="alert"]').text(alert);
            $section.find('[data-confirm="limit"]').text(limit);
            $section.find('[data-confirm="notify"]').text(notify);
        }

        updateActivationConfirm();

        $('.activate-btn').on('click', function () {
            updateActivationConfirm();
            $(this).closest('.rc-card').find('.rcw-confirm').slideDown(200);
            $(this).prop('disabled', true);
        });

        $('#rcw-open, #rcw-alert, #rcw-limit, [data-input="notify"]')
            .on('input change', updateActivationConfirm);

        $(document).on('click', '.rcw-confirm .btn-rc-cancel', function () {
            $(this).closest('.rcw-confirm').slideUp(200);
            $(this).closest('.rc-card').find('.activate-btn').prop('disabled', false);
        });

        $('.confirm-btn').on('click', function () {
            const $card = $(this).closest('.rc-card');
            const $activation = $card.find('.rcw-act');
            const thresholdValue = $activation.find('#rcw-alert').val();
            const limitValue = $activation.find('#rcw-limit').val();
            const payload = {
                opening_credit: $activation.find('#rcw-open').val() || '0.00',
                opening_credit_reason: $activation.find('#rcw-ctype').val(),
                low_balance_threshold: thresholdValue === 'off' ? null : thresholdValue,
                transaction_limit: limitValue === 'none' ? null : limitValue,
                allow_card_topups: $activation.find('[data-input="topups"]').is(':checked') ? 1 : 0,
                email_on_activation: $activation.find('[data-input="notify"]').is(':checked') ? 1 : 0,
            };
            const $button = $(this).prop('disabled', true);
            $.post($walletSection.data('activate-url'), payload)
                .done(function (res) {
                    if (typeof pop_up_msg === 'function') {
                        pop_up_msg((res && res.msg) ? res.msg : 'Café Wallet activated.');
                    }
                    setTimeout(function () { window.location.reload(); }, 1600);
                })
                .fail(walletError)
                .always(() => $button.prop('disabled', false));
        });

        $('.js-freeze-btn, .js-unfreeze-btn').on('click', function () {
            const status = $(this).hasClass('js-freeze-btn') ? 'frozen' : 'active';
            const confirmText = status === 'frozen' ? 'Freeze this wallet?' : 'Unfreeze this wallet?';
            const $button = $(this);
            rcConfirm(confirmText, function () {
                $.ajax({
                    url: walletUrl() + '/status',
                    method: 'PATCH',
                    data: { status: status, reason: status === 'frozen' ? 'Frozen by admin' : null },
                }).done(function (res) {
                    if (typeof pop_up_msg === 'function') pop_up_msg((res && res.msg) ? res.msg : 'Wallet status updated.');
                    setTimeout(function () { window.location.reload(); }, 1600);
                }).fail(walletError);
            });
        });

        $('.js-topup-toggle').on('change', function () {
            const $toggle = $(this);
            const enabled = $toggle.is(':checked');
            $toggle.prop('disabled', true);
            $.ajax({
                url: walletUrl() + '/settings',
                method: 'PATCH',
                data: { allow_card_topups: enabled ? 1 : 0 },
            }).done(function () {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(enabled
                        ? 'Top-up enabled for this member'
                        : 'Top-up disabled for this member');
                }
            }).fail(function (xhr) {
                $toggle.prop('checked', !enabled);
                walletError(xhr);
            }).always(function () {
                $toggle.prop('disabled', false);
            });
        });

        $('.js-confirm-credit').on('click', function () {
            const $button = $(this).prop('disabled', true);
            const $card = $(this).closest('.rc-card');
            const amount = $card.find('.rcw-amt-input').val();
            $.post(walletUrl() + '/credit', {
                amount: amount,
                description: $card.find('#rcw-type').val(),
                note: $card.find('#rcw-note').val(),
                idempotency_key: 'admin-credit-' + walletId + '-' + Date.now() + '-' + Math.random().toString(36).slice(2),
            }).done(function (res) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg || ('Wallet credited £' + Number(amount || 0).toFixed(2)));
                }
                // Let the toast be seen before the page reloads.
                setTimeout(function () { window.location.reload(); }, 1600);
            }).fail(walletError).always(() => $button.prop('disabled', false));
        });

        $('.wallet-transaction-filter').on('click', function () {
            const filter = $(this).data('filter');
            const $rows = $('.wallet-transaction-row');
            $('.wallet-transaction-filter').removeClass('active');
            $(this).addClass('active');

            let visibleCount = 0;
            $rows.each(function () {
                const matches = filter === 'all' || $(this).data('filter') === filter;
                $(this).toggle(matches);
                if (matches) visibleCount++;
            });

            $('.wallet-empty-filter-row').remove();
            if ($rows.length > 0 && visibleCount === 0) {
                $rows.first().closest('tbody').append(
                    '<tr class="wallet-empty-filter-row"><td colspan="8" class="text-center light-text">No transactions in this category.</td></tr>'
                );
            }
        });

        $('.rcw-inp').on('input change', function () {
            const value = Number.parseFloat($(this).val());
            const formattedAmount = '£' + (Number.isFinite(value) ? value : 0).toFixed(2);
            $(this).closest('.rc-card').find('[data-recap]').text(formattedAmount);
        });
    });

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

$(function(){
    $('.photo_form').on('submit', function(event){
        event.preventDefault();
        var self = $(this);
        ajax_form(self, function(res){
            window.location.reload();
        });
    });

    $('.delete_host_member').on('click', function(){
        var id = $(this).attr("data-id");
        var form_data={
            _token: "{{ csrf_token() }}",
            delete_id: id,
        }
        swal({
            title: "Are you sure?",
            text: "This data will be permanently deleted!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
        }, function(isConfirm){
            if(isConfirm){
                $.post("{{ route('admin.ajax-post', ['name'=>'delete_host_member']) }}",form_data
                ).done(function(res){
                    pop_up_msg(res.msg);
                    window.location.reload();
                }).fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });
            }
        });
    });

});
</script>
<script>

    $(document).ready(function() {

        $("#edit_personal_form").click(function () {
            $(".personal-box").hide();
            var id = $(this).data('id');
            fetch_sub_content(
                '#personal_form',
                "{{ route('admin.sub-content', ['name'=>'edit_member_personal_form']) }}?id="+id
            );
        });

        $("#edit_academic_form").click(function () {
            $(".academic-box").hide();
            var id = $(this).data('id');
            fetch_sub_content(
                '#academic_form',
                "{{ route('admin.sub-content', ['name'=>'edit_member_academic_form']) }}?id="+id
            );
        });

        $('.moderator_btn').on('click', function(){
            var id = $(this).attr("data-id");
            var status = $(this).attr("data-val");
            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                status: status,
            }
            swal({
                title: "Are you sure?",
                text: "You want to change this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'change_moderator_status']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                            window.location.reload();
                        }, 1500); // 1.5 seconds delay
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        $('.member_type').on('click', function(){
            var id = $(this).attr("data-id");
            var status = $(this).attr("data-val");
            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                status: status,
            }
            swal({
                title: "Are you sure?",
                text: "You want to change this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'change_member_status']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                            window.location.reload();
                        }, 1500); // 1.5 seconds delay
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        $(document).on('click', '.delete_member', function () {
            let id = $(this).data('id');
            $('#delete_id').val(id);

            swal({
                title: "Are you sure?",
                text: "This data will be permanently deleted!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }, function (isConfirm) {
                if (isConfirm) {
                    $('#deleteForm').submit();
                }
            });
        });

        $('.note_form').on('submit', function(e){
            e.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
                const val = document.getElementById('noteTextarea').value.trim();
                const display = document.getElementById('noteDisplay');

                display.dataset.note = val;
                display.textContent = val || 'No admin notes added for this member yet.';
                display.style.fontStyle = val ? 'normal' : 'italic';
                display.style.color = val ? 'var(--text)' : '';

                cancelNote();
                showToast('Admin note saved');

                // Optional: if you want editor to stay open after save without page reload
                if(val) openNoteEditor();
            });
        });



        // $(".edit-academic-box").hide();
        // $(".edit-academic").click(function () {
        //     $(".academic-box").slideToggle(300);
        //     $(".edit-academic-box").slideToggle(300);
        // });
        // $(".edit-academic-box-close").click(function () {
        //     $(".edit-academic-box").slideUp(300);
        //     $(".academic-box").slideToggle(300);
        // });

    });

    function toggle(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 1 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: "You want to change this setting!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'staff_member_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);

                    // // Optional reload
                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_role(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 'ambassador' : 'moderator';

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: "You want to change this setting!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'staff_role_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);

                    // // Optional reload
                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_moderator_portal(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 1 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: "You want to change this setting!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'moderator_portal_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);

                    // // Optional reload
                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_ambassador_portal(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 1 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: "You want to change this setting!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'ambassador_portal_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);

                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_community_access(clicked, val, ajaxUrl, enableText, disableText) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 1 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: isYes ? enableText : disableText,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: isYes ? "btn-success" : "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post(ajaxUrl, form_data)
                .done(function(res){
                    pop_up_msg(res.msg);
                    setTimeout(function(){
                        window.location.reload();
                    }, 800);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_community_ambassador(clicked, val) {
        toggle_community_access(
            clicked,
            val,
            "{{ route('admin.ajax-post', ['name' => 'community_ambassador_settings']) }}",
            'Enable community Ambassador access for this member?',
            'Disable community Ambassador access for this member?'
        );
    }

    function toggle_community_advisor(clicked, val) {
        toggle_community_access(
            clicked,
            val,
            "{{ route('admin.ajax-post', ['name' => 'community_advisor_settings']) }}",
            'Enable community Advisor access for this member?',
            'Disable community Advisor access for this member?'
        );
    }

    function toggle_community_secretary(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 1 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: isYes
                ? "Enable community Secretary access for this member?"
                : "Disable community Secretary access for this member?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: isYes ? "btn-success" : "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'community_secretary_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);
                    setTimeout(function(){
                        window.location.reload();
                    }, 800);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    function toggle_cafe_wallet_access(clicked, val) {
        const isYes = val === 'yes';
        const group = clicked.closest('.toggle-group');
        const walletSection = document.getElementById('cafe-wallet-section');

        if (!group || !walletSection) return;
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) return;

        const formData = {
            _token: "{{ csrf_token() }}",
            id: $(clicked).data('id'),
            status: isYes ? 1 : 0,
        };

        rcConfirm(
            isYes
                ? "Enable Café Wallet access for this member?"
                : "Disable Café Wallet access for this member?",
            function () {
                $.post("{{ route('admin.ajax-post', ['name'=>'cafe_wallet_access_settings']) }}", formData)
                    .done(function(res) {
                        group.querySelectorAll('.tog').forEach(button => {
                            button.classList.remove('active-yes', 'active-no');
                        });
                        clicked.classList.add(isYes ? 'active-yes' : 'active-no');
                        walletSection.style.display = isYes ? '' : 'none';
                        pop_up_msg(res.msg);
                    })
                    .fail(function(err) {
                        pop_up_msg(err_msg(err), 'error');
                    });
            },
            { confirmButtonClass: isYes ? 'btn-success' : 'btn-danger' }
        );
    }

    function host_toggle(clicked, val) {

        const isYes = val === 'yes';
        if (
            (isYes && clicked.classList.contains('active-yes')) ||
            (!isYes && clicked.classList.contains('active-no'))
        ) {
            return;
        }

        var id = $(clicked).data("id");
        var status = isYes ? 2 : 0;

        var form_data = {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        };

        swal({
            title: "Are you sure?",
            text: "You want to access the Host Dashboard!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
        }, function(isConfirm){

            if(isConfirm){

                const group = clicked.closest('.toggle-group');

                group.querySelectorAll('.tog').forEach(b => {
                    b.classList.remove('active-yes','active-no');
                });

                clicked.classList.add(isYes ? 'active-yes' : 'active-no');

                $.post("{{ route('admin.ajax-post', ['name'=>'host_dashboard_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);

                    // // Optional reload
                    // setTimeout(function(){
                    //     window.location.reload();
                    // }, 1000);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });

            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Cancel button logic
        document.querySelectorAll('.note-btn-cancel').forEach(btn => {
            btn.addEventListener('click', function(e){
                e.preventDefault(); // prevent form submission
                cancelNote();
            });
        });

        // On page load: if there's a note, open editor
        const display = document.getElementById('noteDisplay');
        const editWrap = document.getElementById('noteEditWrap');
        if(display.dataset.note && display.dataset.note.trim() !== ''){
            display.classList.add('active');
            editWrap.classList.add('hidden');
            document.getElementById('noteDisplay').focus();
        }
    });

    function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow = ''; }
    document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeModal(o.id); }));

    function showToast(msg = 'Changes saved') {
        const t = document.getElementById('toast');
        t.textContent = msg; t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2500);
    }

    function saveModal(id) {
        if (id === 'modal-personal') {
        const map = { 'f-name': 'd-name', 'f-email': 'd-email', 'f-gender': 'd-gender' };
        Object.entries(map).forEach(([inp, disp]) => { const el = document.getElementById(disp); if (el) el.textContent = document.getElementById(inp).value; });
        const dobVal = document.getElementById('f-dob').value;
        if (dobVal) { const d = new Date(dobVal); document.getElementById('d-dob').textContent = d.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' }); }
        const nat = document.getElementById('f-nationality').value;
        document.getElementById('d-nationality').textContent = nat ? '🇹🇷 ' + nat : '';
        }
        closeModal(id); showToast('Changes saved');
    }

    function savePlatform() {
        const memberVal  = document.getElementById('p-member').value;
        const consultVal = document.getElementById('p-consultant').value;
        const modVal     = document.getElementById('p-mod').value;
        setToggle('g1', memberVal === 'Yes');
        setToggle('g2', consultVal === 'Yes');
        setToggle('g3', modVal === 'Yes');
        syncModeratorBtn(modVal === 'Yes');
        closeModal('modal-platform'); showToast('Platform roles updated');
    }

    function setToggle(group, isYes) {
        document.querySelectorAll(`[data-group="${group}"]`).forEach(btn => {
        btn.classList.remove('active-yes', 'active-no');
        if (btn.textContent.trim() === 'Yes') btn.classList.toggle('active-yes', isYes);
        else btn.classList.toggle('active-no', !isYes);
        });
    }

    // function toggle(clicked, val) {
    //     const group = clicked.closest('.toggle-group');
    //     group.querySelectorAll('.tog').forEach(b => b.classList.remove('active-yes','active-no'));
    //     clicked.classList.add(val === 'yes' ? 'active-yes' : 'active-no');
    //     if (clicked.dataset.group === 'g3') syncModeratorBtn(val === 'yes');
    //     if (clicked.dataset.group === 'g1') document.getElementById('p-member').value    = val === 'yes' ? 'Yes' : 'No';
    //     if (clicked.dataset.group === 'g2') document.getElementById('p-consultant').value = val === 'yes' ? 'Yes' : 'No';
    //     if (clicked.dataset.group === 'g3') document.getElementById('p-mod').value        = val === 'yes' ? 'Yes' : 'No';
    // }

    function syncModeratorBtn(isMod) {
        const btn = document.getElementById('heroModBtn');
        if (isMod) {
        btn.innerHTML = `<i class="fi fi-rr-shield-exclamation"></i> Remove Moderator`;
        btn.style.background = '#166634';
        } else {
        btn.innerHTML = `<i class="fi fi-rr-shield-check"></i> Make Moderator`;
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
        else { togYes.classList.add('active-yes'); syncModeratorBtn(true); document.getElementById('p-mod').value = 'Yes'; }
    }

    function openNoteEditor() {
        const display = document.getElementById('noteDisplay');
        const editWrap = document.getElementById('noteEditWrap');
        document.getElementById('noteTextarea').value = display.dataset.note || '';
        display.classList.add('hidden'); editWrap.classList.add('active');
        document.getElementById('noteTextarea').focus();
    }
    function cancelNote() { document.getElementById('noteDisplay').classList.remove('hidden'); document.getElementById('noteEditWrap').classList.remove('active'); }
    // function saveNote() {
    //     const val = document.getElementById('noteTextarea').value.trim();
    //     const display = document.getElementById('noteDisplay');
    //     display.dataset.note = val;
    //     display.textContent = val || 'No admin notes added for this member yet.';
    //     display.style.fontStyle = val ? 'normal' : 'italic';
    //     display.style.color = val ? 'var(--text)' : '';
    //     cancelNote(); showToast('Admin note saved');
    // }

    function switchTab(name, el) {
        // Remove active classes
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.etab').forEach(t => t.classList.remove('active'));

        // Add active class to selected tab
        document.getElementById('panel-' + name).classList.add('active');
        el.classList.add('active');

        // Load only selected tab content
        if (name === 'events') {
            fetch_sub_content(
                '#event_tab_table',
                "{{ route('admin.sub-content', ['name'=>'member_events_tab']) }}"
            );
        }

        if (name === 'workshops') {
            fetch_sub_content(
                '#workshop_tab_table',
                "{{ route('admin.sub-content', ['name'=>'member_workshops_tab']) }}"
            );
        }

        if (name === 'courses') {
            fetch_sub_content(
                '#course_tab_table',
                "{{ route('admin.sub-content', ['name'=>'member_courses_tab']) }}"
            );
        }
    }

    // DEFAULT LOAD → EVENTS TAB
    document.addEventListener("DOMContentLoaded", function () {
        let el = document.querySelector('.tab-event');
        switchTab('events', el);
    });

    // PHOTO UPLOAD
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
</script>
@endpush
