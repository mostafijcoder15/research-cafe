@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Workshop Details @endpush
@push('css')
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
.espresso .hero .hero-content .info-box .info-line .gen-badge.code{
    background: #d1e8ff;
    color: #0377e9;
}
.double-shot .hero .hero-content .info-box .info-line .gen-badge.code{
    background: #fff1cf;
    color: #8d6400;
}
.cafe-talk .hero .hero-content .info-box .info-line .gen-badge.code{
    background: #e0e4e4;
    color: #006a6a;
}
.espresso .hero .hero-content .info-box .info-line .gen-badge.format{
    background: #d1e8ff;
    color: #0377e9;
}
.double-shot .hero .hero-content .info-box .info-line .gen-badge.format{
    background: #fff1cf;
    color: #8d6400;
}
.cafe-talk .hero .hero-content .info-box .info-line .gen-badge.format{
    background: #e0e4e4;
    color: #006a6a;
}
.hero .hero-content .info-box .label-line{
    font-weight: 400;
}
.espresso .hero .hero-content .info-box .label-line{
    color: #0377e9;
}
.double-shot .hero .hero-content .info-box .label-line{
    color: #8d6400;
}
.cafe-talk .hero .hero-content .info-box .label-line{
    color: #006a6a;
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
}
.hero .hero-content .event-by .bold-line-sm {
    font-weight: 500;
}

/* ── COUNTDOWN ── */
.countdown-badge {
    position: relative;
    background: rgba(255, 255, 255, .92);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(91, 91, 214, .14);
    border-radius: 12px;
    padding: .35rem .5rem;
    box-shadow: 0 4px 32px rgba(91, 91, 214, .10), 0 1px 0 rgba(255, 255, 255, .9) inset;
    text-align: center;
    min-width: 238px;
    overflow: hidden;
    max-width: max-content;
    margin-left: auto;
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
    margin-bottom: 4px;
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
    font-size: 15px;
    font-weight: 800;
    color: var(--navy);
    line-height: 1;
    background: var(--surface-alt);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 2px 4px 4px;
    letter-spacing: -1px;
    transition: color .15s;
    position: relative;
}

/* .cd-num::after {
	content: '';
	position: absolute;
	left: 0;
	right: 0;
	top: 50%;
	height: 1px;
	background: var(--border);
	opacity: .6;
} */

.cd-unit-lbl {
	display: block;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-top: 2px;
}

.cd-sep {
	font-size: 15px;
    font-weight: 800;
    color: var(--primary);
    align-self: center;
    flex-shrink: 0;
    opacity: .35;
    margin-top: -20px;
}

.cd-footer {
	position: relative;
	margin-top: 6px;
	padding-top: 10px;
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
    aspect-ratio: 16 / 9;
    border-radius: var(--radius-sm);
    background: linear-gradient(135deg, #e8e8f8, #d4d4f5, #c8c8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 0;
    overflow: hidden;
}
.review-banner-placeholder img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
.about-det-body p {
	margin-bottom: 12px;
}
.about-det-body p:last-child {
	margin-bottom: 0;
}
.meta-row {
	display: flex;
	flex-wrap: wrap;
	gap: 10px 24px;
	margin-top: 16px;
    padding-top: 16px;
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

/* Learn grid */
.learn-item {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	padding: 12px 14px;
	font-size: 13px;
	color: var(--text);
	line-height: 1.5;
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
	color: var(--text);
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
	background: var(--accent);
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

/* ── AGENDA ── */
.agenda-item {
	display: flex;
    gap: 16px;
    align-items: flex-start;
    padding: 15px 0;
    border-bottom: 1px solid var(--border);
}
.agenda-item:first-of-type {
	padding-top: 0;
}
.agenda-item:last-child {
	border-bottom: none;
	padding-bottom: 0;
}
.agenda-item .agenda-title {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
}
.agenda-item .agenda-desc {
	font-size: 12px;
    color: var(--text-muted);
    margin-top: 3px;
    line-height: 1.5;
}

/* ── SPEAKERS ── */
.speaker-card {
	display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 18px 0;
    border-bottom: 1px solid var(--border);
}
.speaker-card:first-of-type {
	padding-top: 0;
}
.speaker-card:last-child {
	border-bottom: none;
	padding-bottom: 0;
}

.speaker-card .sp-av {
	width: 42px;
	height: 42px;
	border-radius: 10px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 15px;
	font-weight: 800;
	flex-shrink: 0;
    background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
    color: #fff;
    margin-top: 4px;
}
.speaker-card .sp-av img {
	border-radius: 6px;
    width: 100%;
    height: 100%;
}
.speaker-card .sp-name {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
}
.speaker-card .sp-role {
	font-size: 12px;
	color: var(--text-muted);
    line-height: 1;
}
.speaker-card .sp-bio {
	font-size: 13px;
	color: var(--text-body);
	line-height: 1.7;
	font-weight: 500;
}

/* ── INFO LIST ── */
.info-list {
	display: flex;
	flex-direction: column;
}
.info-row {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 10px 0;
	border-bottom: 1px solid var(--border);
}
.info-row:last-child {
	border-bottom: none;
}
.info-row--block {
	flex-direction: column;
	align-items: flex-start;
	gap: 4px;
}
.info-row--block-sm {
	flex-direction: column;
	align-items: flex-start;
	gap: 2px;
}
.info-row .info-icon {
	color: var(--primary);
	flex-shrink: 0;
	font-size: 15px;
	line-height: 1;
}
.info-row .info-key {
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 1px;
	text-transform: uppercase;
	color: #5a5780;
	min-width: 72px;
}
.info-row .info-val {
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
	margin-left: auto;
	text-align: right;
}
.info-row .info-val--accent {
	color: var(--accent);
}
.info-row .info-val--primary {
	color: var(--primary);
}
.info-row .info-val--warning {
	color: var(--warning);
}
.info-row .info-row-inner {
	display: flex;
	align-items: center;
	gap: 8px;
	width: 100%;
}
.info-row .info-hint {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
	padding-left: 23px;
}
.info-row.info-row--venue {
	display: block;
	overflow: hidden;
}
.info-row.info-row--venue .info-icon,
.info-row.info-row--venue .info-key {
	float: left;
	margin-right: 8px;
	line-height: 1.45;
}
.info-row.info-row--venue .info-venue-address {
	display: block;
	clear: both;
	padding-left: 23px;
	margin-top: 4px;
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
	line-height: 1.45;
	word-break: break-word;
	white-space: normal;
}
.info-row.info-row--venue .info-venue-address span {
	display: block;
}
.info-row .info-hint--warning {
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
	background: linear-gradient(90deg, var(--success), var(--success-light));
	border-radius: 10px;
}
.info-list .capacity-remaining {
	font-size: 11px;
	font-weight: 500;
	color: var(--text-muted);
	margin-top: 4px;
}

/* ── CERT ── */
.host-row {
	display: flex;
	align-items: center;
	gap: 12px;
	margin-bottom: 14px;
    align-items: start;
}
.host-row .host-ava {
	/* width: 42px;
	height: 42px;
	border-radius: 10px;
	background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
	color: #fff;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 13px;
	font-weight: 800;
	flex-shrink: 0; */
    align-items: center;
    font-size: 18px;
    margin-top: 2px;
    color: var(--primary);
}
.host-row .host-ava img {
	border-radius: 10px;
}
.host-row .host-name {
	font-size: 13px;
	font-weight: 700;
	color: var(--text);
}
.host-row .host-role {
	font-size: 11px;
	color: var(--text-muted);
}
/* .host-row:nth-last-child(-n+2) .host-ava{
    background: var(--primary-soft);
    color: var(--primary);
} */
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
	background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
	color: #fff;
    margin-top: 4px;
}
.org-avatar img {
	border-radius: 10px;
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
.rc-card.pb {
	overflow: visible;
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

/* ------------------------------------------------------------------------------
  *
  *  # Twiter Typeahead
  *
  *  Styles for typeahead.bundle.min.js - input suggestion engine
  *
  * ---------------------------------------------------------------------------- */
    .twitter-typeahead {
        width: 100%;
    }
    .tt-hint {
        color: #999;
    }
    .tt-menu {
        width: 100%;
        margin-top: 0.125rem;
        min-width: 11.25rem;
        padding: 0.5rem 0;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, 0.15);
        max-height: 350px;
        overflow-y: auto;
        border-radius: 0.1875rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
    }
    .typeahead-scrollable .tt-menu {
        max-height: 250px;
    }
    .tt-suggestion {
        color: #333;
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: all ease-in-out 0.15s;
    }
    @media screen and (prefers-reduced-motion: reduce) {
        .tt-suggestion {
        transition: none;
        }
    }
    .tt-suggestion:hover, .tt-suggestion:focus, .tt-suggestion.tt-cursor {
        color: #333;
        background-color: #f5f5f5;
    }
    .tt-heading {
        padding: 0.5rem 1rem;
        display: block;
        font-weight: 700;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .tt-dataset-group:first-child .tt-heading:first-child {
        margin-top: 0;
    }
    .typeahead-template .empty-message {
        padding: 0.5rem 1rem;
        text-align: center;
    }

    .btn-rc-primary{
        background: var(--success) !important;
    }

    /* Host card */
    .session-user{
        background: var(--success-soft);
        border: 1px solid var(--border);
    }
    .session-user .spk-row{
        border-right: 1px solid #e0dcf2;
    }
    .session-user .host-sec-title{
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: var(--navy);
        padding: 8px 16px;
        border-radius: 8px;
        margin: -26px -28px 14px;
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
        color: #fff;
        background: linear-gradient(135deg, #40a670 0%, #d6e6de 40%, #cce9da 100%);
        position: relative;
        overflow: hidden;
    }
    .session-user .host-sec-title::before {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        border: 28px solid rgb(116 201 155 / 21%);
        right: -10px;
        top: -20px;
    }
    .session-user .host-sec-title::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 16px solid rgb(129 212 168 / 20%);
        right: 68px;
        top: 10px;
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
        background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
        color: #fff;
        margin-top: 4px;
    }
    .spk-row .spk-ava img {
        border-radius: 6px;
    }
    .spk-row .spk-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }
    .spk-row .spk-role {
        font-size: 12px;
        color: var(--text-muted);
        line-height: 1;
    }
    .spk-row .spk-bio {
        font-size: 13px;
        color: var(--text-body);
        line-height: 1.7;
        font-weight: 500;
    }
    .social{
        gap: 0.5rem;
    }
    .social a:hover{
        opacity: .5;
    }

    .hero .hero-content .action-box {
        display: flex;
        position: absolute;
        right: 1.5rem;
        margin-top: .75rem;
    }

</style>
@endpush
@section('content')
<div class="row
@if($workshopDetails->session_type == "espresso")
    espresso
@elseif($workshopDetails->session_type == "double_shot")
    double-shot
@elseif($workshopDetails->session_type == "cafe_talk")
    cafe-talk
@endif
">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-2 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('/admin/manage-workshop') }}">Manage Workshop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Details</li>
                    </ul>
                </nav>
                <!-- ── HERO ── -->

                @php
                    $featuredBannerUrl = '';
                    if (!empty($workshopDetails->banner)) {
                        $featuredBannerUrl = tmp_aws_media($workshopDetails->banner, '') ?: '';
                    }
                @endphp
                <div class="hero mb-4">
                    <div class="hero-rule"></div>

                    <div class="hero-banner {{ empty($featuredBannerUrl) ? ' no-banner' : '' }}">
                        @if(!empty($featuredBannerUrl))
                            {{-- <img src="{{ asset('web/images/1200360.png') }}" alt=""> --}}
                            <img src="{{ $featuredBannerUrl }}" alt="">
                        @endif
                    </div>

                    <span class="gen-badge audience-badge ms-2 
                    @if($workshopDetails->session_type == "espresso")
                        espresso
                    @elseif($workshopDetails->session_type == "double_shot")
                        double-shot
                    @elseif($workshopDetails->session_type == "cafe_talk")
                        cafe-talk
                    @endif
                    ">
                        {{ $workshopDetails->admission_type == "free" ? "Free" : "Paid"}}
                        <span>
                            @if($workshopDetails->session_type == "espresso")
                                <div class="session-type">
                                    <i class="fi fi-rr-mug-hot-alt me-2"></i>
                                    Espresso Session
                                </div>
                            @elseif($workshopDetails->session_type == "double_shot")
                                <div class="session-type">
                                    <i class="fi fi-rr-coffee-beans me-2"></i>
                                    Double Shot
                                </div>
                            @elseif($workshopDetails->session_type == "cafe_talk")
                                <div class="session-type">
                                    <i class="fi fi-rr-pending me-2"></i>
                                    Café Talk
                                </div>
                            @else
                                <div class="session-type">
                                    Workshop
                                </div>
                            @endif
                        </span>
                    </span>

                    <div class="px-4 hero-content">
                        @php
                            $registrationClosed = is_event_registration_closed($workshopDetails);

                            $tz = event_timezone($workshopDetails->time_zone);
                            $now = \Carbon\Carbon::now($tz); 

                            $startDateTime =  \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')
                                    ->setTimezone($tz)
                                    ->format('Y-m-d H:i:s');
                                
                            
                            $endDateTime = \Carbon\Carbon::parse($workshopDetails->end_date, 'UTC')
                                    ->setTimezone($tz)
                                    ->format('Y-m-d H:i:s'); 

                            $startDate = \Carbon\Carbon::parse($workshopDetails->start_date, $tz);

                            $endDate = \Carbon\Carbon::parse($workshopDetails->end_date, $tz); 

                            $isEnded = $now->greaterThan($startDate); 
                    

                            $isPublished = $workshopDetails->action_type == 'publish';  

                            $reg_deadline = event_registration_deadline($workshopDetails);
                            $isRegEnded = is_event_registration_closed($workshopDetails);

                            $sessionStartDateTime = event_session_start($workshopDetails);
                            $sessionEndDateTime = event_session_end($workshopDetails);
                            $nowUtc = \Carbon\Carbon::now('UTC');

                            $workshopSessionStatusLabel = 'Upcoming Workshop';
                            $isEventEnded = false;

                            if ($sessionStartDateTime && $sessionEndDateTime) {
                                $startUtc = $sessionStartDateTime->copy()->utc();
                                $endUtc = $sessionEndDateTime->copy()->utc();

                                if ($nowUtc->greaterThanOrEqualTo($endUtc)) {
                                    $workshopSessionStatusLabel = 'Expired Workshop';
                                    $isEventEnded = true;
                                } elseif ($nowUtc->greaterThanOrEqualTo($startUtc)) {
                                    $workshopSessionStatusLabel = 'Ongoing Workshop';
                                }
                            } elseif ($sessionEndDateTime && $nowUtc->greaterThanOrEqualTo($sessionEndDateTime->copy()->utc())) {
                                $workshopSessionStatusLabel = 'Expired Workshop';
                                $isEventEnded = true;
                            }

                            
                            $isOnline = $workshopDetails->session_format == 'online';
                            $isInPerson = $workshopDetails->session_format == 'in_person';

                        @endphp
                        <div class="info-box">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex">
                                        <span class="label-line me-3">{{ $workshopSessionStatusLabel }}</span>
                                        @if($isOnline || $isInPerson)
                                            <div class="info-line me-3">
                                                <span class="gen-badge format">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                                                @if($isInPerson)
                                                    <i class="fi fi-rr-marker"></i>
                                                    @if($workshopDetails->venue_city)
                                                        {{ $workshopDetails->venue_city }}
                                                        @if($workshopDetails->venue_city && $workshopDetails->venueCountry)
                                                        , 
                                                        @endif
                                                        {{ $workshopDetails->venueCountry->name }}
                                                    @endif
                                                @endif
                                            </div>
                                        @endif
                                        <div class="info-line me-3">
                                            @if($workshopDetails->generate_code)
                                                <span class="gen-badge code">
                                                    # {{ $workshopDetails->generate_code }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="info-line">
                                            <i class="fi fi-rr-calendar"></i>
                                            Created {{ date('d M Y', strtotime($workshopDetails->created_at)) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 text-end">
                                    @if($isPublished && !$isRegEnded)
                                        <span class="gen-badge green">
                                            <div class="hero-pill-dot"></div>
                                            Registration Open
                                        </span>
                                    @endif
                                    
                                    @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                        <span class="gen-badge dark-blue">In Review</span>
                                    @elseif($isPublished && !$isEventEnded)
                                        <span class="gen-badge green">Published</span>
                                    @elseif(!$isPublished && !$isEventEnded) 
                                        <span class="gen-badge orange">Draft</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <h1>{{ $workshopDetails->title }}</h1>
                        <p class="hero-sub">{{ $workshopDetails->summary }}</p>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Date</div>
                                        <div class="hero-stat-val">{{ \Carbon\Carbon::parse($workshopDetails->start_date)->format('d M') }}</div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $tz = event_timezone($workshopDetails->time_zone);

                                $start = \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')->setTimezone($tz); 

                                $end = \Carbon\Carbon::parse($workshopDetails->end_date, 'UTC')->setTimezone($tz); 
                                    
                                if ($start && $end && $end->lessThan($start)) {
                                    $end->addDay(); // handle overnight event
                                }
                            @endphp
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-clock"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Time</div>
                                        <div class="hero-stat-val">
                                            {{ $start->format('g:i A') }}
                                            -
                                            {{ $end->format('g:i A') }}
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
                                        <div class="hero-stat-val">
                                            @if($start && $end)
                                                @php
                                                    $diff = $start->diff($end);
                                                    $hours = $diff->h;
                                                    $minutes = $diff->i;
                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                @endphp 
                                                {{ $hourLabel }}{{ $minuteLabel }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $isPaid = $workshopDetails->admission_type == 'paid';
                                $amount = $workshopDetails->admission_amount;
                                $formattedAmount = fmod($amount, 1) == 0 
                                    ? number_format($amount, 0) 
                                    : number_format($amount, 2);
                            @endphp
                            @if($isPaid && !empty($amount))
                            <div class="col-md-3">
                                <div class="hero-stat">
                                    <div class="hero-stat-icon">
                                        <i class="fi fi-rr-pound"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label mt-0">Fee</div>
                                        <div class="hero-stat-val">
                                            {{ getCurrencyLabel($workshopDetails->admission_currency ?? '') }} {{ $formattedAmount}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>





                @php
                    $featuredBannerUrl = '';
                    if (!empty($workshopDetails->banner)) {
                        $featuredBannerUrl = tmp_aws_media($workshopDetails->banner, '') ?: '';
                    }
                @endphp
                <div class="hero{{ !empty($featuredBannerUrl) ? ' with-banner' : '' }} mb-4"
                    @if(!empty($featuredBannerUrl))
                        style="background-image: url('{{ $featuredBannerUrl }}');"
                    @endif
                >
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <span class="gen-badge audience-badge ms-2">
                            {{ $workshopDetails->admission_type == "free" ? "Free" : "Paid"}}
                            <span>Workshop</span>
                        </span>
                        <div class="row align-items-center g-4">
                            <div class="col-lg-12">
                                @php
                                    $registrationClosed = is_event_registration_closed($workshopDetails);

                                    $tz = event_timezone($workshopDetails->time_zone);
                                    $now = \Carbon\Carbon::now($tz); 

                                    $startDateTime =  \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')
                                            ->setTimezone($tz)
                                            ->format('Y-m-d H:i:s');
                                        
                                    
                                    $endDateTime = \Carbon\Carbon::parse($workshopDetails->end_date, 'UTC')
                                            ->setTimezone($tz)
                                            ->format('Y-m-d H:i:s'); 

                                    $startDate = \Carbon\Carbon::parse($workshopDetails->start_date, $tz);

                                    $endDate = \Carbon\Carbon::parse($workshopDetails->end_date, $tz); 

                                    $isEnded = $now->greaterThan($startDate); 
                            

                                    $isPublished = $workshopDetails->action_type == 'publish';  

                                    $reg_deadline = event_registration_deadline($workshopDetails);
                                    $isRegEnded = is_event_registration_closed($workshopDetails);

                                    $sessionStartDateTime = event_session_start($workshopDetails);
                                    $sessionEndDateTime = event_session_end($workshopDetails);
                                    $nowUtc = \Carbon\Carbon::now('UTC');

                                    $workshopSessionStatusLabel = 'Upcoming Workshop';
                                    $isEventEnded = false;

                                    if ($sessionStartDateTime && $sessionEndDateTime) {
                                        $startUtc = $sessionStartDateTime->copy()->utc();
                                        $endUtc = $sessionEndDateTime->copy()->utc();

                                        if ($nowUtc->greaterThanOrEqualTo($endUtc)) {
                                            $workshopSessionStatusLabel = 'Expired Workshop';
                                            $isEventEnded = true;
                                        } elseif ($nowUtc->greaterThanOrEqualTo($startUtc)) {
                                            $workshopSessionStatusLabel = 'Ongoing Workshop';
                                        }
                                    } elseif ($sessionEndDateTime && $nowUtc->greaterThanOrEqualTo($sessionEndDateTime->copy()->utc())) {
                                        $workshopSessionStatusLabel = 'Expired Workshop';
                                        $isEventEnded = true;
                                    }

                                    
                                    $isOnline = $workshopDetails->session_format == 'online';
                                    $isInPerson = $workshopDetails->session_format == 'in_person';

                                @endphp
                                <div class="hero-eyebrow default">
                                    <span class="hero-ey-lbl">{{ $workshopSessionStatusLabel }}</span>
                                    @if($isPublished && !$isRegEnded)
                                        <span class="gen-badge green">
                                            <div class="hero-pill-dot"></div>
                                            Registration Open
                                        </span>
                                    @endif
                                    
                                    @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                        <span class="gen-badge dark-blue">In Review</span>
                                    @elseif($isPublished && !$isEventEnded)
                                        <span class="gen-badge green">Published</span>
                                    @elseif(!$isPublished && !$isEventEnded) 
                                        <span class="gen-badge orange">Draft</span>
                                    @endif
                                </div>
                                <div class="hero-eyebrow for-banner">
                                    <span class="gen-badge me-1">{{ $workshopSessionStatusLabel }}</span>
                                    @if($isPublished && !$isRegEnded)
                                        <span class="gen-badge green me-1">
                                            <div class="hero-pill-dot"></div>
                                            Registration Open
                                        </span>
                                    @endif

                                    @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                        <span class="gen-badge dark-blue">In Review</span>
                                    @elseif($isPublished && !$isEventEnded)
                                        <span class="gen-badge green">Published</span>
                                    @elseif(!$isPublished && !$isEventEnded) 
                                        <span class="gen-badge orange">Draft</span>
                                    @endif
                                </div>
                                <h1>{{ $workshopDetails->title }}</h1>
                                <p class="hero-sub">{{ $workshopDetails->summary }}</p>
                                <div class="hero-id default"> 
                                    @if($workshopDetails->generate_code)
                                      <span class="hero-id__evtnum"># {{ $workshopDetails->generate_code }}</span>
                                    @endif
                                    <span class="hero-id__sep">·</span>
                                    <span>Created {{ date('d M Y', strtotime($workshopDetails->created_at)) }}</span>
                                    <span class="hero-id__sep">·</span>
                                    <span>{{ event_session_type_label($workshopDetails->session_type ?? null) }}</span>
                                    <span class="hero-id__sep">·</span>
                                    {{-- <span class="hero-id__status">
                                        @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                            In Review
                                        @elseif($isPublished && !$isEventEnded)
                                            Published
                                        @elseif(!$isPublished && !$isEventEnded) 
                                            Draft
                                        @endif
                                    </span> --}}
                                </div>
                                <div class="hero-id for-banner gen-badge"> 
                                    @if($workshopDetails->generate_code)
                                      <span class="hero-id__evtnum"># {{ $workshopDetails->generate_code }}</span>
                                    @endif
                                    <span class="hero-id__sep">·</span>
                                    <span>Created {{ date('d M Y', strtotime($workshopDetails->created_at)) }}</span>
                                    <span class="hero-id__sep">·</span>
                                    <span>{{ event_session_type_label($workshopDetails->session_type ?? null) }}</span>
                                    <span class="hero-id__sep">·</span>
                                    {{-- <span class="hero-id__status">
                                        @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                            In Review
                                        @elseif($isPublished && !$isEventEnded)
                                            Published
                                        @elseif(!$isPublished && !$isEventEnded) 
                                            Draft
                                        @endif
                                    </span> --}}
                                </div>
                            </div>
                            <div class="col-lg-9 mt-0">
                                <div class="stats-glass">
                                    <div class="stat-item">
                                        <span class="stat-value">
                                            {{ \Carbon\Carbon::parse($workshopDetails->start_date)->format('d M') }}
                                        </span>
                                        <span class="stat-label">Date</span>
                                    </div>
                                    <div class="stat-item">
                                        @php
                                            $tz = event_timezone($workshopDetails->time_zone);

                                            $start = \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')->setTimezone($tz); 

                                            $end = \Carbon\Carbon::parse($workshopDetails->end_date, 'UTC')->setTimezone($tz); 
                                               
                                            if ($start && $end && $end->lessThan($start)) {
                                                $end->addDay(); // handle overnight event
                                            }
                                        @endphp
                                        <span class="stat-value">
                                            {{ $start->format('g:i A') }}
                                            -
                                            {{ $end->format('g:i A') }}
                                        </span>
                                        <span class="stat-label">Time</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">
                                            @if($start && $end)
                                                @php
                                                    $diff = $start->diff($end);
                                                    $hours = $diff->h;
                                                    $minutes = $diff->i;
                                                    $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                                    $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                @endphp 
                                                {{ $hourLabel }}{{ $minuteLabel }}
                                            @endif
                                        </span>
                                        <span class="stat-label">Duration</span>
                                    </div>
                                    @php
                                        $isPaid = $workshopDetails->admission_type == 'paid';
                                        $amount = $workshopDetails->admission_amount;
                                        $formattedAmount = fmod($amount, 1) == 0 
                                            ? number_format($amount, 0) 
                                            : number_format($amount, 2);
                                    @endphp
                                    @if($isPaid && !empty($amount))
                                        <div class="stat-item">
                                            <span class="stat-value">{{ getCurrencyLabel($workshopDetails->admission_currency ?? '') }} {{ $formattedAmount}}</span>
                                            <span class="stat-label">Fee</span>
                                        </div>
                                    @endif
                                    @if($workshopDetails->venue_city)
                                    <div class="stat-item">
                                        <span class="stat-value">{{ $workshopDetails->venue_city }}</span>
                                        <span class="stat-label">Location</span>
                                    </div>
                                    @endif
                                    @if($isOnline || $isInPerson)
                                        <div class="stat-item">
                                            <span class="stat-value">{{ $isOnline ? 'Online' : 'In Person'}}</span>
                                            <span class="stat-label">Format</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-3 col-xl-3 justify-content-lg-end mt-0">
                                <div class="countdown-badge">
                                    <div class="cd-header">
                                        <div class="cd-dot"></div>
                                        <div class="cd-label"> <span id="event_duration_time"> Workshop Starts In </span></div>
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
                                    {{-- @if($workshopDetails->start_date)
                                        <div class="cd-footer">
                                            <strong>{{ $workshopDetails->start_date  ? \Carbon\Carbon::parse($workshopDetails->start_date)->format('d M Y') : '' }}</strong>
                                            <div class="cd-footer-dot"></div>
                                            <span>{{ $workshopDetails->start_date 
                                                ? \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')->setTimezone($tz)->format('g:i A')
                                                : null }}</span>
                                            <div class="cd-footer-dot"></div>
                                            <span> {{ $workshopDetails->venue_city }}</span>
                                        </div>
                                    @endif --}}
                                </div>
                            </div>
                        </div>
                        <div class="action-box">
                            @if(!$isPublished)
                                <div class="action_btn" data-tooltip="Publish">
                                    <a href="javascript:void()" class="publish_conntent" data-id="{{$workshopDetails->id}}">
                                        <i class="fi fi-rr-rocket"></i>
                                    </a>
                                </div>
                            @endif
                            <div class="action_btn" data-tooltip="Edit">
                                <a href="{{ url('/admin/workshop/edit/'.$workshopDetails->id)}}" class="">
                                    <i class="fi fi-rr-pencil"></i>
                                </a>
                            </div>
                            <div class="action_btn" data-tooltip="Delete">
                                <a href="javascript:void()" class="delete_workshop" data-id="{{$workshopDetails->id}}">
                                    <i class="fi fi-rr-trash"></i>
                                </a>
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
                        <div class="rc-card pb mb-4">
                            <div class="sec-label">Workshop Details</div>
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <div class="about-det-body">{!! $workshopDetails->description !!}</div>
                                </div>
                                {{-- @if(!empty($workshopDetails->banner))
                                    <div class="col-md-6">
                                        <div class="review-banner-placeholder">
                                            <img src="{{ tmp_aws_media($workshopDetails->banner) ?: asset('/web/images/1200360.png') }}"
                                                class="img-fluid rounded"
                                                alt="Workshop Banner">
                                        </div>
                                    </div>
                                @endif --}}
                            </div>
                            <div class="meta-row">
                                @if($workshopDetails->languages && $workshopDetails->languages->isNotEmpty())
                                    <div class="meta-item">
                                        <i class="fi fi-rr-comment-alt"></i> 
                                        Language: 
                                        <strong>{{ $workshopDetails->languages->pluck('language')->implode(', ') }}</strong>
                                    </div>
                                @endif
                                @if($workshopDetails->audiences && $workshopDetails->audiences->isNotEmpty())
                                    <div class="meta-item">
                                        <i class="fi fi-rr-users"></i> 
                                        Suitable for: 
                                        <strong>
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
                                                $workshopDetails->audiences
                                                    ->pluck('audience')
                                                    ->map(fn ($id) => $audienceList[$id] ?? '')
                                                    ->implode(', ')
                                            }}
                                        </strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if(
                            ($workshopDetails->learnings && $workshopDetails->learnings->isNotEmpty()) ||
                            ($workshopDetails->skills && $workshopDetails->skills->isNotEmpty()) ||
                            ($workshopDetails->requirements && $workshopDetails->requirements->isNotEmpty())
                        )
                            <div class="rc-card pb mb-3">
                                @if($workshopDetails->learnings && $workshopDetails->learnings->isNotEmpty())
                                    <div class="sec-label">What You'll Learn</div>
                                    <div class="row g-2 mb-3">
                                        @foreach($workshopDetails->learnings as $row)
                                            <div class="col-12 col-md-6">
                                                <div class="learn-item">
                                                    <i class="fi fi-rr-check-circle"></i>
                                                    {{ $row->learning }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($workshopDetails->skills && $workshopDetails->skills->isNotEmpty())
                                    <div class="divider"></div>
                                    <div class="sub-label">Skills You'll Gain</div>
                                    <div class="pill-row mb-3">
                                        @foreach($workshopDetails->skills as $row)
                                            <span class="gen-badge">{{ $row->skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($workshopDetails->requirements && $workshopDetails->requirements->isNotEmpty())
                                    <div class="divider"></div>
                                    <div class="sub-label">Requirements</div>
                                    @foreach($workshopDetails->requirements as $row)
                                        <div class="req-item">
                                            <div class="req-dot"></div>
                                            {{ $row->requirement }}
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                        <!-- Agenda -->
                        @if($workshopDetails->sessions && count($workshopDetails->sessions) > 0)
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">Session Agenda</div>
                                @foreach($workshopDetails->sessions as $sns)
                                    <div class="agenda-item">
                                        <div class="gen-bdg-bold">
                                            {{ \Carbon\Carbon::parse($sns->start_time)->format('h:i A') }}
                                            -
                                            {{ \Carbon\Carbon::parse($sns->end_time)->format('h:i A') }} 
                                        </div>
                                        <div style="flex: 1;">
                                            <div class="agenda-title">{{ $sns->session}}</div>
                                            <div class="agenda-desc">{{ $sns->description }}</div>
                                        </div>
                                    </div>  
                                @endforeach
                                 
                               {{-- <div class="agenda-item">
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
                                </div> --}}
                            </div>
                        @endif
                        <!-- Speakers -->
                        @if($workshopDetails->speakers && count($workshopDetails->speakers) > 0)
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">Session Speakers</div>
                                @foreach($workshopDetails->speakers as $spk)
                                    <div class="speaker-card">
                                        <div class="sp-av">
                                            @if($spk->photo)
                                                <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker">
                                            @else
                                                <i class="fi fi-rr-user" data-tooltip="Speaker"></i>
                                            @endif                  
                                        </div>
                                        <div>
                                            <div class="sp-name">{{ $spk->name}}</div>
                                            <div class="sp-role">{{ $spk->designation }}</div>
                                            <div class="sp-role mb-2">
                                                {{ $spk->university}}
                                            </div>
                                            <div class="sp-bio">{{ $spk->bio }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($workshopDetails->host_company_id) || !empty($workshopDetails->host_member_id))
                            <div class="rc-card pb mb-4 session-user">
                                @php
                                    $member = $workshopDetails->hostMember;
                                    $company = $workshopDetails->hostCompany;
                                    $host = $workshopDetails->hostMember?->host_member;

                                    $firstInitial = $member && $member->first_name ? strtoupper($member->first_name[0]) : '';
                                    $lastInitial  = $member && $member->last_name ? strtoupper($member->last_name[0]) : '';
                                @endphp
                                @if(!empty($workshopDetails->host_company_id) && $company)
                                    <div class="host-sec-title">
                                        Organizer
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="spk-row">
                                                <div class="spk-ava">
                                                    @if($workshopDetails->host_company_id && $company && $company->logo)
                                                        <img src="{{ tmp_aws_media($company->logo) }}" alt="Company" class="img-fluid">
                                                    @else
                                                        <i class="fi fi-rr-user" data-tooltip="Company"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="spk-name">
                                                        {{ $company->name ?? '' }}
                                                    </div>
                                                    <div class="spk-role">{{ $company->email ?? '' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($workshopDetails->host_member_id) && $member)
                                    <div class="host-sec-title">
                                        Tutor's Profile
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="spk-row">
                                                <div class="spk-ava">
                                                    {{ $firstInitial }}{{ $lastInitial }}
                                                </div>
                                                <div>
                                                    <a href="{{ url('admin/member-profile')}}/{{$member->id}}" class="spk-name hov_clr">{{ $member->first_name ?? '' }} {{ $member->last_name ?? '' }}</a>

                                                    <div class="spk-role my-1">{{ $member->membership_number ?? '' }}</div>
                                                    <div class="spk-role">{{ $member->designation ?? '' }}</div>
                                                    <span class="spk-role">{{ $member->university ?? '' }} &bull; </span>
                                                    <span class="spk-role">{{ optional($member->instituteCountry)->name ?? '' }}</span>
                                                    @if($host)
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
                                        </div>
                                         
                                        @if($host)
                                            <div class="col-md-7">
                                                <div class="info-row d-block">
                                                    <div class="info-key">Bio / Areas of Expertise</div>
                                                    <div class="info-val text-start">
                                                        {{ $host->about_yourself }}text-start
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                    <!-- /col-lg-8 -->
                    <!-- ── SIDEBAR ── -->
                    <div class="col-lg-4">
                        <!-- Event Info -->
                        <div class="rc-card pb mb-4">
                            <div class="sec-label sec-label--tight">Workshop Info</div>
                            <div class="info-list">
                                @php
                                    $hostTz = event_timezone($workshopDetails->time_zone);
                                    $adminTz = local_tz($adminUser ?? auth('admin')->user());
                                    $sessionStart = event_session_start($workshopDetails);
                                    $sessionEnd = event_session_end($workshopDetails);
                                    $startAdminLocal = $sessionStart ? $sessionStart->copy()->setTimezone($adminTz) : null;
                                    $endAdminLocal = $sessionEnd ? $sessionEnd->copy()->setTimezone($adminTz) : null;
                                @endphp
                                <div class="info-row">
                                <i class="fi fi-rr-calendar info-icon"></i>
                                <span class="info-key">Date</span>
                                <span class="info-val">{{ $sessionStart ? $sessionStart->format('d M Y') : ($startAdminLocal ? $startAdminLocal->format('d M Y') : '') }}</span>
                                </div>
                                <div class="info-row">
                                    <i class="fi fi-rr-clock info-icon"></i>
                                    <span class="info-key">Host Local Time</span>
                                    <span class="info-val">
                                        {{ $sessionStart ? $sessionStart->format('g:i A') : '' }}
                                        -
                                        {{ $sessionEnd ? $sessionEnd->format('g:i A') : '' }}
                                    </span>
                                </div>
                                <div class="info-row">
                                    <i class="fi fi-rr-clock info-icon"></i>
                                    <span class="info-key">Your Local Time</span>
                                    <span class="info-val">
                                        {{ $startAdminLocal ? $startAdminLocal->format('g:i A') : '' }}
                                        -
                                        {{ $endAdminLocal ? $endAdminLocal->format('g:i A') : '' }}
                                    </span>
                                </div>
                                <div class="info-row">
                                    <i class="fi fi-rr-globe info-icon"></i>
                                    <span class="info-key">Timezone</span>
                                    <span class="info-val">{{ format_event_timezone_label($workshopDetails->time_zone) }}</span>
                                </div>
                                <div class="info-row">
                                    <i class="fi fi-rr-hourglass info-icon"></i>
                                    <span class="info-key">Duration</span>
                                    @php  
                                        $start = \Carbon\Carbon::parse($workshopDetails->start_date, 'UTC')->setTimezone($hostTz);

                                        $end = \Carbon\Carbon::parse($workshopDetails->end_date, 'UTC')->setTimezone($hostTz);

                                        if ($start && $end && $end->lessThan($start)) {
                                            $end->addDay(); // handle overnight event
                                        }
                                        $diff = $start->diff($end);
                                        $hours = $diff->h;
                                        $minutes = $diff->i;
                                        $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') . ' ' : '';
                                        $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                    @endphp
                                    <span class="info-val">
                                        {{ $hourLabel }}{{ $minuteLabel }}
                                    </span>
                                </div>
                                 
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
                                    @php
                                        $venueLineOne = implode(', ', array_filter([
                                            $workshopDetails->venue_name,
                                            $workshopDetails->venue_address,
                                        ]));
                                        $venueLineTwo = implode(', ', array_filter([
                                            $workshopDetails->venue_city,
                                            $workshopDetails->venue_post_code,
                                        ]));
                                        $venueLineThree = optional($workshopDetails->venueCountry)->name;
                                        $venueFullAddress = $venueLineOne || $venueLineTwo || $venueLineThree;
                                    @endphp
                                    @if($venueFullAddress)
                                        <div class="info-row info-row--venue">
                                            <i class="fi fi-rr-home info-icon"></i>
                                            <span class="info-key">Venue</span>
                                            <span class="info-venue-address">
                                                @if($venueLineOne)
                                                    <span>{{ $venueLineOne }}</span>
                                                @endif
                                                @if($venueLineTwo)
                                                    <span>{{ $venueLineTwo }}</span>
                                                @endif
                                                @if($venueLineThree)
                                                    <span>{{ $venueLineThree }}</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                @endif

                                <div class="info-row">  
                                    <i class="fi fi-rr-marker info-icon"></i> 
                                    <span class="info-key">Country</span>
                                    <span class="info-val">
                                        {{ $workshopDetails->audience_country == 1000 || empty(optional($workshopDetails->audienceCountry)->name)
                                        ? 'Open To All'
                                        : optional($workshopDetails->audienceCountry)->name }}
                                    </span>
                                </div> 

                                @if($isPaid && !empty($amount))
                                    <div class="info-row">
                                        <i class="fi fi-rr-money-bill-wave info-icon"></i>
                                        <span class="info-key">Fee</span>
                                        <span class="info-val info-val--accent">
                                            {{ getCurrencyLabel($workshopDetails->admission_currency ?? '') }} 
                                            {{ $formattedAmount }}
                                         </span>
                                    </div>
                                @endif 
                                

                                <div class="info-row">  
                                    <i class="fi fi-rr-ticket info-icon"></i> 
                                    <span class="info-key">Registration Max Limit</span>
                                    <span class="info-val">
                                        {{ $workshopDetails->max_reservation }}
                                    </span>
                                </div>
                                @php 

                                    $totalReg = $workshopDetails->event_reg_members_count ?? 0;
                                    $maxCapacity = (int) ($workshopDetails->capacity ?? 0); 

                                    $percentage = $maxCapacity > 0
                                        ? min(100, ($totalReg / $maxCapacity) * 100)
                                        : 0; 

                                    $filledPercent = round($percentage);

                                    $remaining = max($maxCapacity - $totalReg, 0);
                                    $hasCapacityLimit = $maxCapacity > 0;
                                    $isFullyBooked = $hasCapacityLimit && $totalReg >= $maxCapacity;
                                @endphp

                                <div class="info-row info-row--block">
                                    <div class="info-row-inner">
                                        <i class="fi fi-rr-users info-icon"></i>
                                        <span class="info-key">Capacity</span>
                                        <span class="info-val ms-auto">
                                            @if($hasCapacityLimit)
                                                {{ $totalReg }} / {{ $maxCapacity }}
                                            @else
                                                No limit
                                            @endif
                                        </span>
                                    </div>

                                    @if($hasCapacityLimit)
                                        <div class="capacity-bar-wrap">
                                            <div class="capacity-bar-track">
                                                <div class="capacity-bar-fill"
                                                    style="width: {{ $filledPercent }}%;">
                                                </div>
                                            </div>

                                            <div class="capacity-remaining">
                                                @if($isFullyBooked)
                                                    Fully booked
                                                @else
                                                    {{ $remaining }} seats remaining
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if(!empty($workshopDetails->registration_deadline))
                                    <div class="info-row info-row--block-sm"> 
                                        <div class="info-row-inner">
                                            <i class="fi fi-rr-calendar-clock info-icon"></i>
                                            <span class="info-key">Reg. Deadline</span>
                                            <span class="info-val info-val--warning ms-auto">
                                                {{ \Carbon\Carbon::parse($workshopDetails->registration_deadline)->format('d M, Y')  }}
                                            </span>
                                        </div>
                                    
                                        @php
                                            $daysRemaining = event_registration_days_left($workshopDetails);
                                        @endphp
                                        @if(is_event_registration_closed($workshopDetails))
                                            <div class="info-hint--warning">
                                                <span class="gen-badge red">Registration closed</span>
                                            </div>
                                        @elseif($daysRemaining === 0)
                                            <div class="info-hint--warning">Deadline is today</div>
                                        @elseif($daysRemaining > 0)
                                            <div class="info-hint--warning">
                                                {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                            </div>
                                        @endif  
                                    </div>
                                @endif 
                                <div class="info-row info-row--block-sm">
                                    @php 
                                        $classType = $workshopDetails->action_type == 'publish'
                                            ? 'green'
                                            : (($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending') ? 'dark-blue' : 'orange');
                                    @endphp
                                    
                                    <div class="info-row-inner">
                                        @if($workshopDetails->host_status == 1 && $workshopDetails->action_type == 'pending')
                                            <span class="gen-badge {{ $classType }}">
                                                In Review
                                            </span>
                                        @elseif($isPublished && !$isEventEnded)
                                            <span class="gen-badge {{ $classType }}">
                                                Published
                                            </span>
                                        @elseif(!$isPublished && !$isEventEnded)
                                            <span class="gen-badge {{ $classType }}">
                                                Draft
                                            </span>
                                        @endif
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <!-- Credentials -->
                        @php
                            $isCompletion = $workshopDetails->certificate_completion;
                            $isParticipation = $workshopDetails->certificate_participation;
                        @endphp
                        @if(($isCompletion == 1) || ($isParticipation == 1))
                            <div class="rc-card pb mb-4">
                                @if($isCompletion == 1)
                                <div class="host-row {{ $isParticipation == 1 ? '' : 'mb-0' }}">
                                    <div class="host-ava">
                                        <i class="fi fi-rr-diploma"></i>
                                    </div>
                                    <div>
                                        <div class="host-name">
                                            <div>Completion Certificate</div>
                                            <span class="cert-box-val text-success">✓ Available</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if($isParticipation == 1)
                                <div class="host-row mb-0">
                                    <div class="host-ava">
                                        <i class="fi fi-rr-document"></i>
                                    </div>
                                    <div>
                                        <div class="host-name">
                                            <div>Participation Certificate</div>
                                            <span class="cert-box-val text-success">✓ Available</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        @endif

                        <!-- Tags -->
                        @if($workshopDetails->tags && $workshopDetails->tags != '')
                            <div class="rc-card pb mb-4">
                                <div class="sec-label">Keywords</div>
                                <div class="pill-row">
                                    @foreach($workshopDetails->tags as $tg)
                                        <span class="gen-badge">{{ $tg->tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <!-- Share -->
                        {{-- <div class="rc-card pb mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="share-lbl">Share this event</span>
                                <div class="d-flex gap-2">
                                <button class="share-btn" title="Copy link"><i class="fi fi-rr-link"></i></button>
                                <button class="share-btn" title="Email"><i class="fi fi-rr-envelope"></i></button>
                                <button class="share-btn" title="Download"><i class="fi fi-rr-download"></i></button>
                                </div>
                            </div>
                        </div> --}}
                       
                    <!-- /col-lg-4 -->
                </div>
                <!-- /row -->
                <!-- ── STATS STRIP ── -->
                <div class="col-md-12 mb-4 mt-0">
                    <div class="row">
                        <div class="col-6 col-lg-3">
                            <div class="stat-card">
                                <div class="stat-num">{{ $workshopDetails->event_reg_members_count ?? 0 }}</div>
                                <div class="stat-lbl">Registered Members</div>
                                <div class="stat-sub">
                                    @if((int) ($workshopDetails->capacity ?? 0) > 0)
                                        of {{ (int) $workshopDetails->capacity }} capacity
                                    @else
                                        No limit
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="stat-card">
                                <div class="stat-num stat-num--success">0</div>
                                <div class="stat-lbl">Attendance</div>
                                <div class="stat-sub">Total</div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="stat-card">
                                <div class="stat-num stat-num--primary">0</div>
                                <div class="stat-lbl">Revenue Collected</div>
                                <div class="stat-sub">Paid</div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="stat-card">
                                <div class="stat-num stat-num--warning"><span id="countdown"></span></div>
                                <div class="stat-lbl">Days to Workshop</div>
                                <div class="stat-sub"> 
                                    {{ $startDate->format('d M Y')}},
                                    {{ $startDate->format('g:i A')}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── MAIN ── -->
                <div class="col-md-12 mt-0">
                    <div class="rc-card pb">
                        <!-- Table header -->
                        <div class="row align-items-center g-2 mb-4">
                            <div class="col-auto">
                                <div class="tbl-title">
                                    <i class="fi fi-rr-users"></i>
                                    Registered Members List
                                   @if(($workshopDetails->event_reg_members_count ?? 0) > 0) <span class="cnt-badge"> ({{ $workshopDetails->event_reg_members_count }})</span> @endif
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end align-items-center gap-2 flex-wrap">
                                <div class="search-wrap">
                                    <i class="fi fi-rr-search"></i>
                                    <input type="text" class="search-input" id="search_input" placeholder="Search members…"/>
                                </div>
                                <select class="filter-select" id="type_filtering">
                                    <option value="">All Types</option>
                                    <option value="1">Student</option>
                                    <option value="2">PhD Applicant</option>
                                    <option value="5">Faculty</option>
                                    <option value="4">PhD Candidate</option>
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
                            <form method="POST" action="{{route('admin.ajax-post', ['name'=>'create_membership_event'])}}" class="member_form">
                                <div class="row g-2 align-items-end"> 
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                    <input type="hidden" name="event_id" value="{{ $workshopDetails->id }}" />
                                    <div class="col-md-3 form-group">
                                        <label class="form-label">Membership No. <span class="req">*</span></label>
                                        <div class="inline-input-wrap">
                                        <input id="typeahead" type="text" class="form-control inline-input" placeholder="e.g. MEM-00512" autocomplete="off"/>
                                        <input type="hidden" name="member_id" id="member_id" value="{{ old('member_id') }}">
                                        <div id="inlineSpinner" class="inline-spinner">
                                            <i class="fi fi-rr-rotate-right"></i>
                                        </div>
                                        </div>
                                        <div id="inlineHint" class="inline-hint">Enter membership number to lookup</div>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label class="form-label">Member Name</label>
                                        <input id="inlineNameInput" type="text" class="form-control inline-input inline-input--ro member_name" placeholder="Auto-filled" disabled/>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label class="form-label">Payment <span class="req">*</span></label>
                                        <select name="inline_payment" id="inlinePayment" class="form-control inline-input">
                                            <option selected disabled>— Select —</option>
                                            <option value="paid">Paid</option>
                                            <option value="waived">Waived</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Note</label>
                                        <input id="inlineNote" type="text" name="comments" class="form-control inline-input" placeholder="Optional note…"/>
                                    </div> 
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn-rc btn-rc-primary submit-btn">Add Member</button>
                                </div>
                            </form> 
                            <div id="inlineError" class="inline-error" style="display:none;"></div>
                        </div>
                        <div id="workshop_member_list"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
{{-- <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> --}}
<!-- typeahead -->
<script src="{{ asset('/web/typeahead/typeahead.bundle.min.js')}}"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
 <script>
    const eventStartStr = "{{ $startDateTime }}";
    const eventEndStr   = "{{ $endDateTime }}";

    const eventStart = eventStartStr ? new Date(eventStartStr).getTime() : null;
    const eventEnd   = eventEndStr ? new Date(eventEndStr).getTime() : null;

    function updateCountdown() {
        const now = new Date().getTime();

        // ❗ Event Ended (CHECK FIRST)
        if (eventEnd && now >= eventEnd) {
            document.getElementById("countdown-units").innerHTML = "📅";
            document.getElementById("event_duration_time").innerHTML = "Expired"; 
            return;
        }

        // 🔴 Live Event
        if (eventStart && now >= eventStart && (!eventEnd || now < eventEnd)) {
            document.getElementById("countdown-units").innerHTML = "<strong>🔴 Live Now</strong>";
            return;
        }

        // ⏳ Countdown
        if (eventStart) {
            const diff = eventStart - now;

            if (diff <= 0) return;

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);

            document.getElementById("cd-days").innerText = days;
            document.getElementById("cd-hours").innerText = hours;
            document.getElementById("cd-mins").innerText = mins;
            document.getElementById("cd-secs").innerText = secs;
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

    const eventStartAuto = eventStartStr ? new Date(eventStartStr.replace(' ', 'T')) : null;
    const eventEndAuto   = eventEndStr ? new Date(eventEndStr.replace(' ', 'T')) : null; 
  
    

    function autoDayCountdown() {
        var now = new Date().getTime();
        var countdownEl = document.getElementById('countdown');

        // Normalize today (remove time)
        var today = new Date();
        today.setHours(0,0,0,0);

        var startDay = new Date(eventStartAuto);
        startDay.setHours(0,0,0,0);

        var diffDays = Math.ceil((startDay - today) / (1000 * 60 * 60 * 24));

        if (now > eventEndAuto) {
            countdownEl.innerText = "Expired";
        } 
        else if (now >= eventStart && now <= eventEndAuto) {
            countdownEl.innerText = "Live";
        } 
        else if (diffDays > 1) {
            countdownEl.innerText = diffDays; // 5,4,3...
        } 
        else if (diffDays === 1) {
            countdownEl.innerText = "1";
        } 
        else if (diffDays === 0) {
            countdownEl.innerText = "Today";
        } 
        else {
            countdownEl.innerText = "Expired";
        }
    }

    autoDayCountdown();
    setInterval(autoDayCountdown, 60 * 60 * 1000);
</script>
<script>
    // ── COUNTDOWN ──
    function toggleAddForm() {
        const form = document.getElementById('inlineAddForm');
        // Toggle display between 'none' and 'block'
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    $(function(){

        // Bloodhound Configuration
        var states = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace('first_name', 'last_name','membership_number'),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-member-number/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        // Typeahead Initialization
        $('#typeahead').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        },
        {
            name: 'states',
            source: states,
            display: function(item) {
                return item.membership_number;
            },
            limit: 10,
            templates: {
                suggestion: function(row){
                    return "<div class='text-left'>" + row.membership_number  + "</div>";
                }
            }
        }).on('typeahead:selected', function(event, suggestion) {
            $('#typeahead').val(suggestion.membership_number);
            $('#member_id').val(suggestion.id);
            $('.member_name').val(suggestion.first_name + (suggestion.last_name ? ' ' + suggestion.last_name : ''));
        }); 
        
        $('.member_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
               window.location.reload();
            });
        });

        var event_id = "{{ $workshopDetails->id }}";
        fetch_sub_content(
            '#workshop_member_list',
            "{!! route('admin.sub-content', ['name'=>'workshop_member_list']) !!}" + "?event_id=" + event_id,
        ); 

        $("#type_filtering").on("change", function () {

            var value = $(this).val();

            var url = "{{ route('admin.sub-content', ['name'=>'workshop_member_list']) }}" + "?event_id=" + event_id;

            // Only add param if value exists
            if (value) {
                url += "&value=" + encodeURIComponent(value);
            }

            fetch_sub_content('#workshop_member_list', url);
        });

        $("#search_input").on("keyup", function () {

            var search = $(this).val();

            var url = "{{ route('admin.sub-content', ['name'=>'workshop_member_list']) }}" + "?event_id=" + event_id;

            // Only add param if value exists
            if (search) {
                url += "&search=" + encodeURIComponent(search);
            }

            fetch_sub_content('#workshop_member_list', url);
        });

        $('.delete_workshop').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_content']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.href = "{{ url('/admin/manage-workshop') }}";
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        $('.publish_conntent').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                publish_id: id,
            }
            swal({
                title: "Publish this workshop?",
                text: "It will become visible to members and registration will open.",
                type: "info",
                showCancelButton: true,
                confirmButtonClass: "btn-success",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, publish!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'publish_content']) }}",form_data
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
@endpush
