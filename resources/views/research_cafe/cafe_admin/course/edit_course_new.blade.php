@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Course Edit @endpush
@push('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css"rel="stylesheet"/>
{{-- <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet"> --}}
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" rel="stylesheet">

<style>
    /* ═══════════════════════════════════════
   HERO BANNER
═══════════════════════════════════════ */
.hero-panel {
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 14px;
	padding-bottom: 4px;
}
.hero-panel .hero-abstract {
	position: relative;
	width: 340px;
	height: 220px;
	flex-shrink: 0;
}
.hero-panel .hero-abstract svg {
	width: 100%;
	height: 100%;
	overflow: visible;
}
/* Floating info cards */
.hero-panel .hab-card {
	position: absolute;
	background: rgba(255, 255, 255, 0.82);
	backdrop-filter: blur(12px);
	border: 1px solid rgba(91, 91, 214, 0.18);
	border-radius: 10px;
	box-shadow: 0 4px 20px rgba(91, 91, 214, 0.10);
	padding: 9px 14px;
	display: flex;
	align-items: center;
	gap: 8px;
	animation: floatCard 4s ease-in-out infinite;
}
.hero-panel .hab-card:nth-child(2) {
	animation-delay: -1.3s;
}
.hero-panel .hab-card:nth-child(3) {
	animation-delay: -2.6s;
}
@keyframes floatCard {

	0%,
	100% {
		transform: translateY(0);
	}

	50% {
		transform: translateY(-5px);
	}
}
.hero-panel .hab-card-icon {
	width: 28px;
	height: 28px;
	border-radius: 7px;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}
.hero-panel .hab-icon-indigo {
	background: var(--accent-soft);
	color: var(--accent-c);
}
.hero-panel .hab-icon-crimson {
	background: var(--accent-soft);
	color: var(--accent-c);
}
.hero-panel .hab-icon-green {
	background: var(--accent-soft);
	color: var(--accent-c);
}
.hero-panel .hab-card-text {
	display: flex;
	flex-direction: column;
	gap: 1px;
}
.hero-panel .hab-card-label {
	font-size: 9px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
	color: var(--text-muted);
}
.hero-panel .hab-card-val {
	font-size: 12px;
	font-weight: 700;
	color: var(--navy);
}
.hero-panel .hero-rule {
	height: 3px;
	background: linear-gradient(to right, transparent 0%, rgba(91, 91, 214, 0.25) 25%, rgba(139, 92, 246, 0.2) 50%, rgba(192, 57, 43, 0.18) 75%, transparent 100%);
}

/* ═══════════════════════════════════════
   PAGE SYSTEM
═══════════════════════════════════════ */
.page {
	display: none;
	padding-bottom: 40px;
}
.page.active {
	display: block;
	animation: fadeIn 0.25s ease;
}
@keyframes fadeIn {
	from {
		opacity: 0;
		transform: translateY(8px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

/* ═══════════════════════════════════════
   FORM TOPBAR & STEP TRAIL
═══════════════════════════════════════ */
.form-topbar {
	background: linear-gradient(135deg, #fdf5ff 0%, #fce8f3 100%);
	border-radius: var(--radius);
	padding: 18px 24px;
	margin-bottom: 20px;
	border-bottom: 2px solid rgba(139, 67, 195, 0.15);
	display: flex;
	align-items: center;
	justify-content: space-between;
	flex-wrap: wrap;
	gap: 16px;
}
.form-topbar .form-topbar-left {
	display: flex;
	align-items: center;
	gap: 14px;
}
.form-topbar .form-topbar-icon {
	width: 40px;
	height: 40px;
	border-radius: var(--radius-sm);
	background: var(--accent-soft);
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--accent-c);
	flex-shrink: 0;
}
.form-topbar .form-topbar-title {
	font-size: 16px;
	font-weight: 800;
	color: var(--navy);
	letter-spacing: -0.2px;
	line-height: 1.2;
}
.form-topbar .form-topbar-sub {
	font-size: 12.5px;
	color: var(--text-muted);
	font-weight: 600;
	margin-top: 2px;
}
.form-topbar .step-trail {
	display: flex;
	align-items: center;
	gap: 0;
}
.form-topbar .step-node {
	display: flex;
	align-items: center;
	gap: 8px;
	position: relative;
}
.form-topbar .step-node+.step-node::before {
	content: '';
	width: 32px;
	height: 2px;
	background: var(--border);
	margin-right: 8px;
	flex-shrink: 0;
	border-radius: 2px;
}
.form-topbar .step-node.done+.step-node::before {
	background: linear-gradient(90deg, var(--accent-soft), var(--border));
}
.form-topbar .step-bubble {
	width: 30px;
	height: 30px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: 800;
	flex-shrink: 0;
	border: 2px solid var(--border);
	background: var(--surface);
	color: var(--text-muted);
	transition: all 0.2s;
}
.form-topbar .step-node.done .step-bubble {
	background: var(--accent-soft);
	border-color: var(--accent-soft);
	color: var(--accent-c);
}
.form-topbar .step-node.active .step-bubble {
	background: var(--accent-c);
	border-color: var(--accent-c);
	color: #fff;
	box-shadow: 0 2px 10px rgba(91, 91, 214, 0.3);
}
.form-topbar .step-node-label {
	display: flex;
	flex-direction: column;
	gap: 1px;
}
.form-topbar .step-node-name {
	font-size: 12.5px;
	font-weight: 700;
	color: var(--text-muted);
	white-space: nowrap;
}
.form-topbar .step-node-status {
	font-size: 10.5px;
	font-weight: 600;
	color: var(--text-muted);
	opacity: 0.85;
}
.form-topbar .step-node.active .step-node-name {
	color: var(--accent-c);
}
.form-topbar .step-node.active .step-node-status {
	color: var(--accent-c);
	opacity: 0.8;
}
.form-topbar .step-node.done .step-node-name {
	color: var(--accent-c);
}
.form-topbar .step-node.done .step-node-status {
	color: var(--accent-c);
	opacity: 1;
}

/* ═══════════════════════════════════════
   FORM FIELDS
═══════════════════════════════════════ */
textarea {
	resize: vertical;
	min-height: 80px;
	line-height: 1.6;
}

/* ═══════════════════════════════════════
   RICH TEXT EDITOR
═══════════════════════════════════════ */
/* Fonts */
.ql-font-sans { font-family: sans-serif; }
.ql-font-serif { font-family: serif; }
.ql-font-monospace { font-family: monospace; }
.ql-font-arial { font-family: Arial, sans-serif; }
.ql-font-roboto { font-family: 'Roboto', sans-serif; }
.ql-font-times { font-family: 'Times New Roman', serif; }
.ql-font-courier { font-family: 'Courier New', monospace; }
.ql-font-georgia { font-family: Georgia, serif; }
.ql-font-verdana { font-family: Verdana, sans-serif; }
.ql-font-tahoma { font-family: Tahoma, sans-serif; }

/* FONT LABELS */
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans-serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans-serif"]::before {
    content: "sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before {
    content: "serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before {
    content: "monospace";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="arial"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="arial"]::before {
    content: "Arial, sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="roboto"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="roboto"]::before {
    content: "'Roboto', sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="times"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="times"]::before {
    content: "'Times New Roman', serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="courier"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="courier"]::before {
    content: "'Courier New', monospace";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before {
    content: "Georgia, serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="verdana"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="verdana"]::before {
    content: "Verdana, sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="tahoma"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="tahoma"]::before {
    content: "Tahoma, sans-serif";
}

/* SIZE LABELS */
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="10px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="10px"]::before {
    content: "10";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before {
    content: "12";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before {
    content: "14";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before {
    content: "16";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before {
    content: "18";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before {
    content: "24";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before {
    content: "32";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before {
    content: "48";
}

/* Bold fix */
.ql-editor strong,
.ql-editor b {
    font-weight: 700 !important;
}
.ql-editor.ql-blank:focus::before {
    content: none !important;
}

/* ═══════════════════════════════════════
   RADIO CARDS
═══════════════════════════════════════ */
.radio-group {
	display: flex;
	gap: 12px;
	flex-wrap: wrap;
	margin-top: 4px;
}
.radio-group .radio-card {
	display: flex;
	align-items: center;
	gap: 8px;
	padding: 9px 16px;
	border-radius: var(--radius-sm);
	border: 1.5px solid var(--border);
	background: var(--surface-alt);
	cursor: pointer;
	font-size: 13.5px;
	font-weight: 600;
	color: var(--text-muted);
	transition: all 0.15s;
}
.radio-group .radio-card input {
	display: none;
}
.radio-group .radio-card:has(input:checked) {
	border-color: var(--accent-c);
	background: var(--accent-soft);
	color: var(--accent-c);
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}
.radio-group .radio-dot {
	width: 14px;
	height: 14px;
	border-radius: 50%;
	border: 2px solid var(--border);
	background: #fff;
	transition: all 0.15s;
}
.radio-group .radio-card:has(input:checked) .radio-dot {
	border-color: var(--accent-c);
	background: var(--accent-c);
}

/* ═══════════════════════════════════════
   CHECKBOXES
═══════════════════════════════════════ */
.check-group {
	display: flex;
	gap: 16px;
	align-items: center;
	flex-wrap: wrap;
	margin-top: 4px;
}
.check-group .check-item {
	display: flex;
	align-items: center;
	gap: 7px;
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
	cursor: pointer;
}
.check-group .check-item input {
	display: none;
}
.check-group .check-box {
	width: 18px;
	height: 18px;
	border-radius: 4px;
	border: 2px solid var(--border);
	background: var(--surface-alt);
	display: flex;
	align-items: center;
	justify-content: center;
	transition: all 0.15s;
}
.check-group .check-item input:checked~.check-box {
	background: var(--accent-c);
	border-color: var(--accent-c);
}
.check-group .check-item input:checked~.check-box::after {
	content: '';
	width: 5px;
	height: 9px;
	border: 2px solid #fff;
	border-top: none;
	border-left: none;
	transform: rotate(45deg) translate(-1px, -1px);
	display: block;
}

/* ═══════════════════════════════════════
   TAG INPUT
═══════════════════════════════════════ */
.tag-input-wrap {
	display: flex;
	flex-wrap: wrap;
	gap: 6px;
	align-items: center;
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 7px 10px;
	min-height: 44px;
	cursor: text;
	transition: border-color 0.18s, box-shadow 0.18s;
}
.tag-input-wrap:focus-within {
	border-color: var(--border-focus);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}
.tag-input-wrap .tag {
	color: var(--var-navy);
	font-size: 12px;
	padding: 3px 10px;
    border-radius: 4px;
    font-weight: 400;
    background: #e5e4f2;
	display: flex;
	align-items: center;
	gap: 5px;
}
.tag-input-wrap .tag-x {
	cursor: pointer;
	opacity: 0.6;
	font-size: 14px;
}
.tag-input-wrap .tag-x:hover {
	opacity: 1;
}
.tag-input-wrap .tag-input {
	border: none;
	background: transparent;
	outline: none;
	font-size: 13px;
	font-family: var(--font);
	color: var(--text);
	min-width: 80px;
	flex: 1;
}
    .tag-input-wrap .tag-input::placeholder {
        color: var(--text-placeholder);
    }
    .tag-input-wrap:has(.tag) .tag-input::placeholder,
    .tag-input-wrap.has-value .tag-input::placeholder {
        color: transparent;
        opacity: 0;
    }

/* ═══════════════════════════════════════
   SEARCH WRAP
═══════════════════════════════════════ */
.search-wrap {
	position: relative;
}
.search-wrap input {
	padding-right: 36px;
}
.search-wrap .search-icon {
	position: absolute;
	right: 12px;
	top: 50%;
	transform: translateY(-50%);
	color: var(--text-muted);
	pointer-events: none;
}

/* ═══════════════════════════════════════
   UPLOAD ZONE
═══════════════════════════════════════ */
.upload-zone {
	border: 2px dashed var(--border);
	border-radius: var(--radius-sm);
	background: var(--surface-alt);
	padding: 24px;
	text-align: center;
	cursor: pointer;
	transition: border-color 0.2s, background 0.2s;
	position: relative;
	min-height: 140px;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
}
.upload-zone:hover {
	border-color: var(--accent-c);
	background: var(--accent-soft);
}
.upload-zone .fi-rr-picture {
	font-size: 26px;
    color: var(--accent-c);
    margin: 0 auto;
    width: fit-content;
}
.upload-zone .upload-title {
	font-size: 14px;
	font-weight: 700;
	color: var(--navy);
	margin-top: 6px;
}
.upload-zone .upload-sub {
	font-size: 12.5px;
	color: var(--text-muted);
	margin-top: 3px;
	font-weight: 500;
}
.upload-zone .upload-preview {
	display: none;
	width: 100%;
	height: 100%;
	object-fit: cover;
	border-radius: var(--radius-sm);
	position: absolute;
	inset: 0;
}

/* ═══════════════════════════════════════
   FIELD FOOTER / CAPACITY HINTS
═══════════════════════════════════════ */
.field-footer {
	display: flex;
	justify-content: flex-end;
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 4px;
	font-weight: 500;
}
.capacity-hint {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 4px;
	font-weight: 500;
}

/* ═══════════════════════════════════════
   BUTTONS
═══════════════════════════════════════ */
.action-bar {
	display: flex;
	justify-content: flex-end;
	align-items: center;
	gap: 12px;
	padding-top: 8px;
}
.btn-outline {
	background: transparent;
	color: var(--accent-c);
	border: 1.5px solid var(--accent-c);
	font-size: 12px;
	font-weight: 600;
}
.btn-outline:hover {
	background: var(--accent-soft);
}
.almost-ready-notice .btn-pill-accent {
	background: var(--accent-soft);
	color: var(--accent-c);
	border: 1.5px solid rgba(192, 57, 43, 0.18);
	border-radius: 20px;
	padding: 6px 14px;
	font-size: 12px;
	font-weight: 700;
	font-family: var(--font);
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	gap: 6px;
	transition: background 0.15s;
}
.almost-ready-notice .btn-pill-accent:hover {
	background: #fbd9d6;
}
.almost-ready-notice .btn-dismiss {
	width: 28px;
	height: 28px;
	border-radius: 50%;
	background: transparent;
	border: none;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--text-muted);
	transition: background 0.15s;
}
.almost-ready-notice .btn-dismiss:hover {
	background: var(--surface-alt);
}
.publish-panel .btn {
    font-family: var(--font);
    font-size: 14px;
    font-weight: 700;
    border: none;
    border-radius: var(--radius-sm);
    padding: 11px 24px;
    cursor: pointer;
    transition: all 0.18s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.publish-panel .btn-white {
	background: #fff;
	color: var(--accent-c);
	border: none;
}
.publish-panel .btn-white:hover {
	background: var(--accent-soft);
}
.publish-panel .btn-ghost-white {
	background: transparent;
	color: rgba(255, 255, 255, 0.75);
	border: 1.5px solid rgba(255, 255, 255, 0.3);
	font-family: var(--font);
	font-size: 13px;
	font-weight: 600;
	padding: 10px;
	cursor: pointer;
	border-radius: var(--radius-sm);
	width: 100%;
	margin-top: 8px;
}

/* ═══════════════════════════════════════
   DATE / SESSION LAYOUT
═══════════════════════════════════════ */
.session-split {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 20px;
	margin-top: 20px;
	align-items: stretch;
}
.dates-col {
	grid-column: 1 / -1;
	display: flex;
	flex-direction: column;
}
.venue-col {
	display: none;
	flex-direction: column;
}
.venue-col.active {
	display: flex;
}
.dates-panel {
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 16px 18px;
	flex: 1;
}
.dates-online-inner {
	display: flex;
	gap: 24px;
}
.dates-online-inner.hidden {
	display: none;
}
.dates-inperson-inner {
	display: none;
	flex-direction: column;
	gap: 12px;
}
.dates-inperson-inner.active {
	display: flex;
}
.date-section-header {
	display: flex;
	align-items: center;
	gap: 7px;
	margin-bottom: 12px;
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
}
.date-section-header.text-primary {
	color: var(--accent-c);
}
.date-section-header.text-accent {
	color: var(--accent-c);
}
.dates-divider {
	width: 1px;
	background: var(--border);
	flex-shrink: 0;
	border-radius: 2px;
}
.dates-left,
.dates-right {
	flex: 1;
	display: flex;
	flex-direction: column;
	gap: 12px;
}
.venue-inner {
	background: #fff8f7;
	border: 1.5px solid #f5c6c6;
	border-radius: var(--radius-sm);
	padding: 14px 16px;
	display: flex;
	flex-direction: column;
	gap: 10px;
	flex: 1;
}
.venue-inner input,
.venue-inner select {
	background: #fff;
}

/* ═══════════════════════════════════════
   ACCORDION
═══════════════════════════════════════ */
.accordion {
	background: var(--surface);
	border-radius: var(--radius);
	margin-bottom: 16px;
	overflow: hidden;
	border: none;
}
.accordion .acc-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 20px 28px;
	cursor: pointer;
	transition: background 0.15s;
	border-bottom: 1.5px solid transparent;
}
.accordion .acc-header:hover {
	background: var(--surface-alt);
}
.accordion .acc-header.open {
	border-bottom-color: var(--border);
}
.accordion .acc-left {
	display: flex;
	align-items: center;
	gap: 12px;
}
.accordion .acc-icon {
	color: var(--accent-c);
	display: flex;
	align-items: center;
}
.accordion .acc-title {
	font-size: 15px;
	font-weight: 700;
	color: var(--navy);
}
.accordion .acc-sub {
	font-size: 12.5px;
	color: var(--text-muted);
	margin-top: 3px;
	font-weight: 500;
}
.accordion .acc-toggle {
	width: 32px;
	height: 32px;
	border-radius: 50%;
	border: 1.5px solid var(--border);
	background: var(--surface-alt);
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--accent-c);
	transition: all 0.2s;
	flex-shrink: 0;
}
.accordion .acc-header.open .acc-toggle {
	background: var(--accent-c);
	color: #fff;
	border-color: var(--accent-c);
	transform: rotate(45deg);
}
.accordion .acc-body {
	display: none;
	padding: 24px 28px 28px;
	animation: slideDown 0.2s ease;
}
.accordion .acc-body.open {
	display: block;
}
@keyframes slideDown {
	from {
		opacity: 0;
		transform: translateY(-6px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

/* ═══════════════════════════════════════
   ENTRY CARDS (inside accordions)
═══════════════════════════════════════ */
.entry-card {
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 18px 20px;
	margin-bottom: 12px;
	position: relative;
	animation: fadeIn 0.2s ease;
}
.entry-card .entry-card-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 14px;
}
.entry-card .entry-card-title {
	font-size: 13px;
	font-weight: 700;
	color: var(--accent-c);
}
.entry-card .entry-remove {
	width: 26px;
	height: 26px;
	border-radius: 50%;
	background: transparent;
	border: 1.5px solid var(--border);
	display: flex;
	align-items: center;
	justify-content: center;
	cursor: pointer;
	color: var(--text-muted);
	transition: all 0.15s;
}
.entry-card .entry-remove:hover {
	background: var(--accent-soft);
	border-color: var(--accent-c);
	color: var(--accent-c);
}
.accordion .add-btn {
	display: flex;
	align-items: center;
	gap: 8px;
	font-family: var(--font);
	font-size: 13px;
	font-weight: 600;
	color: var(--accent-c);
	background: var(--accent-soft);
	border: 1.5px dashed var(--accent-light);
	border-radius: var(--radius-sm);
	padding: 10px 18px;
	cursor: pointer;
	transition: all 0.15s;
	width: 100%;
	justify-content: center;
	margin-top: 4px;
}
.accordion .add-btn:hover {
	background: var(--navy-mid);
	color: #fff;
	border-color: var(--navy-mid);
	border-style: solid;
	box-shadow: 0 2px 12px rgba(30, 27, 58, 0.22);
}

/* ═══════════════════════════════════════
   SPEAKER CARD
═══════════════════════════════════════ */
.speaker-avatar {
	width: 56px;
	height: 56px;
	border-radius: 50%;
	background: var(--accent-soft);
	border: 2px dashed var(--accent-light);
	display: flex;
	align-items: center;
	justify-content: center;
	cursor: pointer;
	color: var(--accent-c);
	flex-shrink: 0;
	overflow: hidden;
	transition: background 0.15s;
}
.speaker-avatar:hover {
	background: var(--accent-c);
	color: #fff;
}
.speaker-form {
	display: grid;
	grid-template-columns: 56px 1fr;
	gap: 16px;
	align-items: start;
}

/* ═══════════════════════════════════════
   LEARN / REQUIREMENT ITEMS
═══════════════════════════════════════ */
.learn-item {
	display: flex;
	align-items: center;
	gap: 10px;
	background: #fff;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 10px 14px;
	margin-bottom: 8px;
	animation: fadeIn 0.2s ease;
	transition: border-color 0.15s, box-shadow 0.15s;
}
.learn-item:focus-within {
	border-color: var(--border-focus);
	box-shadow: 0 0 0 3px rgba(91, 91, 214, 0.08);
}
.learn-item input {
	flex: 1;
	background: transparent;
	border: none;
	font-family: var(--font);
	font-size: 14px;
	color: var(--text);
	outline: none;
}
.learn-drag {
	color: var(--border);
	cursor: grab;
	flex-shrink: 0;
}
.learn-del {
	color: var(--text-muted);
	cursor: pointer;
	flex-shrink: 0;
	transition: color 0.15s;
}
.learn-del:hover {
	color: var(--accent-c);
}

/* ═══════════════════════════════════════
   SOCIAL ROW
═══════════════════════════════════════ */
.social-row {
	display: flex;
	align-items: center;
	gap: 10px;
}
.social-prefix {
	font-size: 13px;
	color: var(--text-muted);
	font-weight: 700;
	white-space: nowrap;
	flex-shrink: 0;
	min-width: 80px;
	text-align: right;
}
/* ═══════════════════════════════════════
   SESSION BREAKDOWN DURATION BAR
═══════════════════════════════════════ */
.breakdown-bar {
	display: flex;
	align-items: center;
	gap: 0;
	background: var(--accent-soft);
	border: 1.5px solid rgba(91, 91, 214, 0.18);
	border-radius: var(--radius-sm);
	overflow: hidden;
	margin-bottom: 20px;
}
.breakdown-bar .breakdown-bar-label {
	background: rgba(91, 91, 214, 0.10);
	border-right: 1.5px solid rgba(91, 91, 214, 0.15);
	padding: 10px 16px;
	display: flex;
	align-items: center;
	gap: 7px;
	flex-shrink: 0;
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--accent-c);
	white-space: nowrap;
}
.breakdown-bar .breakdown-bar-body {
	flex: 1;
	padding: 10px 18px;
	display: flex;
	align-items: center;
	gap: 12px;
	flex-wrap: wrap;
}
.breakdown-bar .breakdown-bar-part {
	display: flex;
	align-items: center;
	gap: 6px;
}
.breakdown-bar .breakdown-bar-part-label {
	font-size: 10px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.9px;
	color: var(--accent-c);
	opacity: 0.7;
}
.breakdown-bar .breakdown-bar-part-val {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}
.breakdown-bar .breakdown-bar-arrow {
	color: rgba(91, 91, 214, 0.35);
	font-size: 13px;
}
.breakdown-bar .breakdown-duration-pill {
	display: none;
	background: rgba(91, 91, 214, 0.12);
	color: var(--accent-c);
	font-size: 11px;
	font-weight: 700;
	padding: 3px 10px;
	border-radius: 20px;
	white-space: nowrap;
}
.breakdown-bar .breakdown-bar-hint {
	padding: 10px 16px;
	border-left: 1.5px solid rgba(91, 91, 214, 0.12);
	flex-shrink: 0;
	font-size: 11px;
	color: var(--accent-c);
	font-weight: 500;
	opacity: 0.75;
}

/* ═══════════════════════════════════════
   TIME PAIR
═══════════════════════════════════════ */
.time-pair {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 10px;
}
.time-pair input {
	text-align: center;
}

/* ═══════════════════════════════════════
   REVIEW PAGE
═══════════════════════════════════════ */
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
.review-meta-key {
	font-size: 11px;
	font-weight: 600;
	color: var(--text-muted);
	text-transform: uppercase;
	letter-spacing: 0.8px;
	margin-bottom: 4px;
}
.review-meta-val {
	font-size: 14px;
	font-weight: 500;
}
.review-meta-val-lg {
	font-size: 15px;
	font-weight: 700;
	color: var(--navy);
}
.review-meta-val-link {
	font-size: 13px;
	font-weight: 500;
	color: var(--accent-c);
	word-break: break-all;
}
.review-divider {
	height: 1px;
	background: var(--border);
	margin: 14px 0;
}
.review-agenda-item {
	display: flex;
	gap: 14px;
	align-items: flex-start;
	padding: 12px 0;
	border-bottom: 1px solid var(--border);
}
.review-agenda-item:last-child {
	border-bottom: none;
}
.review-agenda-title {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
}
.review-agenda-desc {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 3px;
	line-height: 1.5;
}
.review-speaker-row {
	display: flex;
	gap: 14px;
	align-items: flex-start;
	padding: 14px 0;
	border-bottom: 1px solid var(--border);
}
.review-speaker-row:last-child {
	border-bottom: none;
}
.speaker-avatar-initials {
	width: 32px;
	height: 32px;
	border-radius: 4px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 15px;
	font-weight: 700;
	flex-shrink: 0;
}
.speaker-avatar-initials img {
	border-radius: 4px;
}
.review-speaker-name {
	font-size: 13.5px;
	font-weight: 600;
	color: #3e3b60;
}
.review-speaker-role {
	font-size: 12px;
	color: var(--text-muted);
	margin-top: 2px;
}
.review-learn-item {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	font-size: 13px;
	color: var(--text);
	line-height: 1.5;
}
.review-req-item {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	font-size: 13px;
	color: var(--text);
	line-height: 1.5;
}
.req-bullet {
	font-size: 7px;
	color: var(--text-muted);
	flex-shrink: 0;
	margin-top: 5px;
}

/* ═══════════════════════════════════════
   ALMOST READY NOTICE
═══════════════════════════════════════ */
.almost-ready-notice {
	display: flex;
	align-items: stretch;
	gap: 0;
	background: var(--surface);
	border-radius: var(--radius);
	border: 1.5px solid var(--border);
	overflow: hidden;
	margin-bottom: 20px;
	box-shadow: 0 2px 12px rgba(91, 91, 214, 0.06);
}
.almost-ready-stripe {
	width: 52px;
	flex-shrink: 0;
	background: linear-gradient(160deg, #fff8f2 0%, #fdecea 100%);
	border-right: 1.5px solid #f5c6c6;
	display: flex;
	align-items: center;
	justify-content: center;
}
.almost-ready-body {
	flex: 1;
	padding: 14px 18px;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 16px;
	flex-wrap: wrap;
}
.almost-ready-title {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: 3px;
}
.almost-ready-desc {
	font-size: 12px;
	color: var(--text-muted);
	font-weight: 400;
	line-height: 1.5;
}
.almost-ready-dismiss {
	padding: 0 14px;
	display: flex;
	align-items: center;
	justify-content: center;
	border-left: 1px solid var(--border);
}

/* ═══════════════════════════════════════
   SIDEBAR: PUBLISH PANEL
═══════════════════════════════════════ */
.publish-panel {
	border-radius: var(--radius);
	padding: 22px;
	margin-bottom: 16px;
    background: var(--accent-c);
}

.publish-panel-title {
	font-size: 14px;
	font-weight: 700;
	color: #fff;
	margin-bottom: 6px;
}

.publish-panel-desc {
	font-size: 12px;
	color: rgba(255, 255, 255, 0.72);
	line-height: 1.6;
	margin-bottom: 16px;
}

/* ═══════════════════════════════════════
   SIDEBAR: COMPLETION / SNAPSHOT
═══════════════════════════════════════ */
.sidebar-panel {
	background: var(--surface);
	border-radius: var(--radius);
	padding: 22px;
	margin-bottom: 16px;
}
.sidebar-panel-title {
	font-size: 13px;
	font-weight: 700;
	color: var(--text);
	margin-bottom: 14px;
}
.completion-ring {
	position: relative;
	width: 80px;
	height: 80px;
}
.completion-ring svg {
	transform: rotate(-90deg);
}
.completion-ring-inner {
	position: absolute;
	inset: 0;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
}
.completion-pct {
	font-size: 18px;
	font-weight: 700;
	color: var(--text);
}
.completion-label {
	font-size: 10px;
	color: var(--text-muted);
	font-weight: 500;
}
.completion-count {
	font-size: 12px;
	color: var(--text-muted);
}
.completion-item {
	display: flex;
	align-items: center;
	gap: 10px;
	font-size: 13px;
	font-weight: 500;
}
.completion-icon {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}
.completion-icon-ok {
	background: var(--accent-soft);
	color: var(--accent-c);
}
.completion-icon-warn {
	background: #fef3c7;
	color: #d97706;
}
.completion-item.text-warning {
	color: #d97706;
}
.snapshot-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 8px;
}
.snapshot-label {
	font-size: 12px;
	color: var(--text-muted);
	font-weight: 500;
}
.snapshot-val {
	font-size: 12px;
	font-weight: 600;
	color: var(--text);
}
.snapshot-val-primary {
	color: var(--accent-c);
}
.snapshot-val-success {
	color: var(--accent-c);
}

/* ═══════════════════════════════════════
   BOTTOM ACTION BAR (Review page)
═══════════════════════════════════════ */
.review-action-bar {
	display: flex;
	justify-content: space-between;
	align-items: center;
	background: var(--surface);
	border-radius: var(--radius);
	padding: 18px 26px;
	margin-top: 4px;
}

/* ═══════════════════════════════════════
   PUBLISH MODAL
═══════════════════════════════════════ */
.pub-modal-overlay {
	display: none;
	position: fixed;
	inset: 0;
	background: rgba(30, 27, 58, 0.45);
	z-index: 100;
	align-items: center;
	justify-content: center;
}
.pub-modal-overlay.active {
	display: flex;
}
.pub-modal {
	background: #fff;
	border-radius: 14px;
	padding: 36px 32px;
	max-width: 420px;
	width: 90%;
	text-align: center;
	animation: fadeIn 0.2s ease;
}
.pub-modal-icon {
	width: 60px;
	height: 60px;
	background: var(--accent-soft);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto 16px;
}
.pub-modal-title {
	font-size: 18px;
	font-weight: 700;
	color: var(--text);
	margin-bottom: 8px;
}
.pub-modal-desc {
	font-size: 13px;
	color: var(--text-muted);
	line-height: 1.6;
	margin-bottom: 24px;
}

/* ═══════════════════════════════════════
   UTILITY
═══════════════════════════════════════ */
.divider {
	height: 1px;
	background: var(--border);
	margin: 16px 0;
}
.divider-dashed {
	border-top: 1px dashed rgba(91, 91, 214, 0.2);
	margin: 14px 0;
}
.text-muted-sm {
	font-size: 14px;
	/* color: var(--text-muted); */
}

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 768px) {

	.grid-2-responsive,
	.grid-3-responsive,
	.grid-4-responsive,
	.speaker-fields,
	.dates-online-inner {
		flex-direction: column;
	}

	.speaker-form {
		grid-template-columns: 1fr;
	}

	.session-split {
		grid-template-columns: 1fr;
	}

	.card,
	.acc-body,
	.acc-header {
		padding-left: 16px;
		padding-right: 16px;
	}

	.step-trail {
		display: none;
	}
}

@media (max-width: 600px) {
	body {
		padding-bottom: 60px;
	}
}

.sticky-top {
    z-index: 2;
}
.rc-card .card-header-rc{
    margin-bottom: 1rem;
}
.fmt-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
    font-size: 14px;
}
.fmt-badge .fi {
    margin-top: 2px;
}

/* ═══════════════════════════════════════
   For Course theme
═══════════════════════════════════════ */
.hero .hero-content h1 em {
    color: var(--accent-c);
}
.hero .hero-content .sec-eyebrow{
    color: var(--accent-c);
}
.hero .hero-content .sec-eyebrow::before{
    background: var(--accent-c);
}
.btn-rc-primary {
    background: var(--accent-c);
}
.btn-rc-primary:hover {
    background: var(--accent-light);
}
.hero .hero-content  .sec-eyebrow .gen-badge.course{
    background: var(--accent-soft);
    color: var(--accent-c);
    border: 1px solid #f5b89a;
    text-transform: capitalize;
    letter-spacing: 1px;
    font-weight: 600;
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

    .select2-container--bootstrap-5 .select2-selection {
        padding: .375rem .75rem;
        min-height: calc(1.1em + .75rem + 2px);
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search .select2-search__field {
        font-size: .8rem;
        line-height: 16px;
        padding: 0;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection, .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #afaad6 !important;
        box-shadow: none;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search {
        height: 0.5rem;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice {
        padding: .25em .5em;
        font-size: .8rem;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice .select2-selection__choice__remove {
        width: .5rem;
        height: .5rem;
        margin-right: .35rem;
        margin-top: .025rem;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option {
        padding: .3rem .75rem;
        font-weight: 300;
        line-height: 1.25;
        font-size: .85rem;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected {
        color: inherit;
        background-color: #e5e4f2;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected, .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option[aria-selected=true]:not(.select2-results__option--highlighted) {
        color: inherit;
        background-color: #e5e4f2;
    }

    /* #banner-zone {
        position: relative;
    }

    #banner-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        background: red;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 16px;
        cursor: pointer;
        display: none;
        z-index: 10;
    }

    #banner-remove:hover {
        background: darkred;
    } */

    #banner-zone {
        position: relative;
        cursor: pointer;
        border: 2px dashed #ddd;
        padding: 20px;
        text-align: center;
    }

    #banner-preview {
        width: 100%;
        border-radius: 6px;
    }

    #banner-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        display: none;
        z-index: 10;
        background: red;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
    }

    #banner-crop-modal.modal.show .modal-dialog.banner-crop-dialog {
        width: min(920px, calc(100vw - 2rem)) !important;
        max-width: min(920px, calc(100vw - 2rem)) !important;
        margin-left: auto;
        margin-right: auto;
    }
    #banner-crop-modal .modal-content.banner-crop-modal {
        width: 100% !important;
        flex: 1 1 auto;
    }
    #banner-crop-modal .banner-crop-modal.modal-content {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
    }
    #banner-crop-modal .banner-crop-modal .modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        background: #f6f7fb;
        border-bottom: 1px solid #e6e8ef;
        padding: 18px 22px 14px;
        overflow: visible;
    }
    #banner-crop-modal .banner-crop-modal .modal-header::before {
        content: none;
        background: none;
    }
    #banner-crop-modal .banner-crop-modal .modal-title {
        font-size: 18px;
        font-weight: 800;
        color: #1c2434;
        letter-spacing: -0.2px;
        max-width: none;
    }
    #banner-crop-modal .banner-crop-sub {
        margin: 4px 0 0;
        font-size: 13px;
        font-weight: 500;
        color: #6b7288;
    }
    #banner-crop-modal .modal-header .btn-close {
        background: #fff url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231c2434'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e") center/0.65em auto no-repeat;
        border: 1px solid #e4e6ee;
        opacity: 1;
        box-shadow: none;
    }
    #banner-crop-modal .modal-header .btn-close:hover {
        background-color: #eef0f5;
    }
    #banner-crop-modal .banner-crop-modal .modal-body {
        padding: 16px 22px 8px;
        background: #fff;
        border-radius: 0;
    }
    .banner-crop-stage {
        height: min(460px, 58vh);
        background: #161821;
        border-radius: 12px;
        overflow: visible;
    }
    .banner-crop-stage .cropper-container {
        border-radius: 12px;
    }
    .banner-crop-stage img {
        display: block;
        max-width: 100%;
    }
    .banner-crop-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
    }
    .banner-crop-tools,
    .banner-crop-ratios {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .banner-crop-ratios {
        margin-left: auto;
    }
    .banner-crop-btn,
    .banner-crop-ratio {
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--navy);
        border-radius: 8px;
        height: 34px;
        padding: 0 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .banner-crop-btn {
        width: 34px;
        padding: 0;
        font-size: 16px;
        line-height: 1;
    }
    .banner-crop-btn:hover,
    .banner-crop-ratio:hover {
        border-color: var(--success);
        background: var(--success-soft);
    }
    .banner-crop-ratio.active {
        background: var(--success);
        border-color: var(--success);
        color: #fff;
    }
    .banner-crop-meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 10px;
        min-height: 20px;
        font-size: 12.5px;
        font-weight: 600;
    }
    #banner-crop-size {
        color: var(--navy);
    }
    #banner-crop-warning {
        color: #c0392b;
        text-align: right;
    }
    #banner-crop-modal .banner-crop-modal .modal-footer {
        border-top: 1px solid #e6e8ef;
        padding: 14px 22px 18px;
        background: #fff;
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
    }
    .banner-crop-apply {
        background: var(--success);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 700;
    }
    .banner-crop-apply:hover:not(:disabled) {
        background: var(--success-light);
    }
    .banner-crop-apply:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    @media (max-width: 640px) {
        .banner-crop-ratios {
            margin-left: 0;
            width: 100%;
        }
        .banner-crop-stage {
            height: 320px;
        }
    }

    .select2-container .select2-selection--single {
        height: 38px;
        padding: 6px 12px;
    }
    .select2-selection__rendered {
        line-height: 24px !important;
    }
    .select2-selection__arrow {
        height: 36px !important;
    }

    .hero .hero-content .hero-sub{
        max-width: 100%;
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
                        <li class="breadcrumb-item"><a href="{{ url('admin/moderator') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/manage-course') }}">All Course</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Course</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12 step_1_title">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-end g-4">
                            <div class="col-lg-8">
                                <div class="sec-eyebrow">
                                    <span class="gen-badge course">Course</span>
                                     ·
                                    <span class="gen-bdg-bold">{{ $editCourse->generate_code }}</span>
                                </div>
                                <h1>{{ $editCourse->title }}</h1>
                                <p class="hero-sub">{{ $editCourse->summary }}</p>
                                {{-- <div class="stats-glass">
                                    <div class="stat-item">
                                        <span class="stat-value">3</span>
                                        <span class="stat-label">Steps Total</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">~5 min</span>
                                        <span class="stat-label">To Complete</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value">Instant</span>
                                        <span class="stat-label">Publishing</span>
                                    </div>
                                </div> --}}
                            </div>
                            {{-- <div class="col-lg-4">
                                <div class="hero-panel">
                                    <div class="hero-abstract">
                                        <svg viewBox="0 0 340 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <circle cx="240" cy="100" r="88" stroke="rgba(91,91,214,0.12)" stroke-width="28" fill="none"/>
                                            <circle cx="240" cy="100" r="54" stroke="rgba(91,91,214,0.09)" stroke-width="12" fill="none"/>
                                            <path d="M 160 100 A 80 80 0 0 1 320 100" stroke="rgba(192,57,43,0.18)" stroke-width="3" stroke-linecap="round" fill="none"/>
                                            <circle cx="240" cy="100" r="80" stroke="rgba(91,91,214,0.15)" stroke-width="1.5" stroke-dasharray="6 10" fill="none"/>
                                            <rect x="18" y="16" width="8" height="8" rx="2" fill="rgba(91,91,214,0.12)"/>
                                            <rect x="32" y="16" width="8" height="8" rx="2" fill="rgba(91,91,214,0.08)"/>
                                            <rect x="46" y="16" width="8" height="8" rx="2" fill="rgba(91,91,214,0.05)"/>
                                            <rect x="18" y="30" width="8" height="8" rx="2" fill="rgba(91,91,214,0.08)"/>
                                            <rect x="32" y="30" width="8" height="8" rx="2" fill="rgba(91,91,214,0.14)"/>
                                            <rect x="46" y="30" width="8" height="8" rx="2" fill="rgba(91,91,214,0.06)"/>
                                            <rect x="18" y="44" width="8" height="8" rx="2" fill="rgba(91,91,214,0.05)"/>
                                            <rect x="32" y="44" width="8" height="8" rx="2" fill="rgba(91,91,214,0.06)"/>
                                            <rect x="46" y="44" width="8" height="8" rx="2" fill="rgba(91,91,214,0.10)"/>
                                            <line x1="18" y1="74" x2="130" y2="74" stroke="rgba(91,91,214,0.12)" stroke-width="1" stroke-dasharray="3 5"/>
                                            <circle cx="18"  cy="74" r="3" fill="rgba(91,91,214,0.20)"/>
                                            <circle cx="130" cy="74" r="3" fill="rgba(192,57,43,0.22)"/>
                                            <rect x="60" y="120" width="60" height="36" rx="6" transform="rotate(-12 60 120)" fill="rgba(91,91,214,0.06)" stroke="rgba(91,91,214,0.14)" stroke-width="1.2"/>
                                            <polygon points="108,168 118,178 108,188 98,178" fill="rgba(192,57,43,0.10)" stroke="rgba(192,57,43,0.20)" stroke-width="1"/>
                                            <line x1="300" y1="180" x2="300" y2="208" stroke="rgba(91,91,214,0.18)" stroke-width="2" stroke-linecap="round"/>
                                            <line x1="286" y1="194" x2="314" y2="194" stroke="rgba(91,91,214,0.18)" stroke-width="2" stroke-linecap="round"/>
                                            <circle cx="20"  cy="180" r="5"  fill="rgba(91,91,214,0.15)"/>
                                            <circle cx="36"  cy="180" r="3"  fill="rgba(91,91,214,0.10)"/>
                                            <circle cx="28"  cy="193" r="4"  fill="rgba(192,57,43,0.12)"/>
                                            <circle cx="240" cy="100" r="6"   fill="rgba(91,91,214,0.30)"/>
                                            <circle cx="240" cy="100" r="2.5" fill="rgba(91,91,214,0.70)"/>
                                        </svg>
                                        <div class="hab-card" style="top:8px;left:50px;">
                                            <div class="hab-card-icon hab-icon-indigo"><i class="fi fi-rr-calendar d-flex"></i></div>
                                            <div class="hab-card-text">
                                            <div class="hab-card-label">Session Date</div>
                                            <div class="hab-card-val">Set your schedule</div>
                                            </div>
                                        </div>
                                        <div class="hab-card" style="bottom:42px;left:22px;">
                                            <div class="hab-card-icon hab-icon-crimson"><i class="fi fi-rr-marker d-flex"></i></div>
                                            <div class="hab-card-text">
                                            <div class="hab-card-label">Location</div>
                                            <div class="hab-card-val">Online or In-person</div>
                                            </div>
                                        </div>
                                        <div class="hab-card" style="top:90px;right:0px;">
                                            <div class="hab-card-icon hab-icon-green"><i class="fi fi-rr-users d-flex"></i></div>
                                            <div class="hab-card-text">
                                            <div class="hab-card-label">Audience</div>
                                            <div class="hab-card-val">All attendees</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>


                <form method="POST" action="{{route('admin.ajax-post', ['name'=>'update_content'])}}"  class="update_content_form">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <input type="hidden" name="id" value="{{ $editCourse->id }}" />
                    <input type="hidden" id="btn_action_type" name="action_type" value="{{ $editCourse->action_type }}" />
                    <input type="hidden" id="current_step" name="current_step" value="1">
                    <!-- ══════════════════════════════════════
                    PAGE 1 — Session Details
                    ══════════════════════════════════════ -->
                    <div id="page1" class="page active">
                        <div class="page-container">
                            {{-- <div class="form-topbar">
                                <div class="form-topbar-left">
                                    <div class="form-topbar-icon">
                                    <i class="fi fi-rr-calendar d-flex" style="font-size:20px;"></i>
                                    </div>
                                    <div>
                                    <div class="form-topbar-title">Create Course</div>
                                    <div class="form-topbar-sub">Step 2 of 4 — Session Details</div>
                                    </div>
                                </div>
                                <div class="step-trail">
                                    <div class="step-node done">
                                    <div class="step-bubble"><i class="fi fi-rr-check d-flex"></i></div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Basic Info</div>
                                        <div class="step-node-status">Completed</div>
                                    </div>
                                    </div>
                                    <div class="step-node active">
                                    <div class="step-bubble">2</div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Session Details</div>
                                        <div class="step-node-status">In progress</div>
                                    </div>
                                    </div>
                                </div>
                            </div> --}}
                            <!-- Basic Info -->
                            <div class="rc-card pb mb-3">
                                <div class="sec-label">Basic Information</div>
                                <div class="row">
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Title <span class="req">*</span></label>
                                        <input type="text" name="title" value="{{ $editCourse->title }}"  class="form-control" placeholder="Enter a clear, descriptive event title"/>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6 d-flex flex-column">
                                        <div class="field-group flex-grow-1">
                                            <label class="form-label">Summary <span class="req">*</span> <span class="hint">Words Limit: 0/150</span></label>
                                            <textarea id="summary-input" name="summary" class="form-control flex-grow-1" placeholder="Brief overview of what attendees can expect…"
                                                oninput="updateSummaryCount(this)"  style="resize:none; min-height:140px;">{{ $editCourse->summary }}</textarea>
                                            <div class="field-footer"><span id="summary-count">0 / 150 words</span></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex flex-column">
                                        <div class="field-group flex-grow-1">
                                            <label class="form-label">Course Banner</label>
                                            @php $bannerUrl = !empty($editCourse->banner) ? tmp_aws_media($editCourse->banner) : ''; @endphp
                                            <input type="hidden" name="old_banner" id="old-banner"
                                                value="{{ $bannerUrl }}">

                                            <!-- REMOVE FLAG -->
                                            <input type="hidden" name="remove_banner" id="remove-banner" value="0">
                                            <div class="upload-zone flex-grow-1" id="banner-zone">

                                                <input type="file" name="banner" id="banner-input"
                                                    accept="image/*" style="display:none;" />

                                                <div id="banner-placeholder" @if($bannerUrl) style="display:none;" @endif>
                                                    <i class="fi fi-rr-picture d-flex"></i>
                                                    <div class="upload-title">Upload Banner Image</div>
                                                    <div class="upload-sub">PNG, JPG · Crop to at least 1200×630</div>
                                                </div>

                                                <img id="banner-preview" class="upload-preview"
                                                    @if($bannerUrl) src="{{ $bannerUrl }}" style="display:block;" @else style="display:none;" @endif />

                                                <button type="button" id="banner-remove"
                                                    @if($bannerUrl) style="display:block;" @endif>✕</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <label class="form-label">Description <span class="req">*</span></label>
                                        <textarea
                                            class="form-control description"
                                            name="description"
                                            hidden
                                        >{{ $editCourse->description }}</textarea>

                                        <div class="editor" style="height:250px;">
                                             {!! $editCourse->description !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 form-group mt-3">
                                        <label class="form-label">Course By<span class="req">*</span></label>
                                        <input type="text" name="event_by" value="{{ $editCourse->event_by}}" class="form-control" placeholder="Enter course by name.."/>
                                    </div>
                                </div>
                            </div>
                            <!-- Session Details -->
                            <div class="rc-card pb mb-3">
                                <div class="sec-label">Session Details</div>
                                <div class="row">
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Session Format <span class="req">*</span></label>
                                        <div class="radio-group">
                                            <label class="radio-card">
                                                <input type="radio" name="session_format" value="online" {{$editCourse->session_format === 'online' ? 'checked' : ''}} onchange="toggleVenueFields(this.value)"/>
                                                <div class="radio-dot"></div>
                                                <i class="fi fi-rr-globe d-flex"></i> Online
                                            </label>
                                            <label class="radio-card">
                                                <input type="radio" name="session_format" value="in_person" {{$editCourse->session_format === 'in_person' ? 'checked' : ''}} onchange="toggleVenueFields(this.value)"/>
                                                <div class="radio-dot"></div>
                                                <i class="fi fi-rr-marker d-flex"></i> In Person
                                            </label>
                                        </div>
                                    </div>
                                     <div class="col-md-12 form-group mb-3" id="session-link-field" style="@if($editCourse->session_format === 'in_person') display: none; @endif">
                                        <label class="form-label">Session Link</label>
                                        <input type="url" name="venue_session_link" value="{{ $editCourse->venue_session_link }}"class="form-control" placeholder="https://meet.example.com/your-event-link"/>
                                    </div>
                                </div>
                                <!-- Session split: venue + dates -->
                                <div class="session-split" id="session-split">
                                    <!-- Venue col (in-person only) -->
                                    <div id="venue-col" class="venue-col">
                                        <div class="date-section-header text-accent">
                                            <i class="fi fi-rr-marker d-flex"></i>
                                            Venue Address
                                        </div>
                                        <div class="venue-inner">
                                            <div class="row">
                                                <div class="form-group col-12 mb-3">
                                                    <label class="form-label">Venue Name</label>
                                                    <input type="text" name="venue_name" value="{{ $editCourse->venue_name }}" class="form-control" placeholder="e.g. Grand Hyatt Convention Centre"/>
                                                </div>
                                                <div class="form-group col-12 mb-3">
                                                    <label class="form-label">Street Address</label>
                                                    <input type="text" name="venue_address" value="{{ $editCourse->venue_address }}"  class="form-control" placeholder="Street address"/>
                                                </div>
                                                <div class="form-group col-6 mb-3">
                                                    <label class="form-label">City</label>
                                                    <input type="text" name="venue_city" value="{{ $editCourse->venue_city }}" class="form-control" placeholder="e.g. London"/>
                                                </div>
                                                <div class="form-group col-6 mb-3">
                                                    <label class="form-label">Postcode</label>
                                                    <input type="text" name="venue_post_code" value="{{ $editCourse->venue_post_code }}" class="form-control" placeholder="e.g. SW1A 1AA"/>
                                                </div>
                                                <div class="form-group col-6 mb-3">
                                                    <label class="form-label">Country</label>
                                                    <select class="form-control" name="venue_country">
                                                        <option value="" disabled>Select country</option>
                                                        @foreach($countries as $country)
                                                            <option value="{{ $country->id }}" {{ $editCourse->venue_country == $country->id ? 'selected' : ''}}>{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <!-- Dates col -->
                                        <div id="dates-col" class="dates-col">
                                        <div class="date-section-header text-primary">
                                            <i class="fi fi-rr-calendar d-flex"></i>
                                            Date &amp; Time
                                        </div>
                                        <!-- Online layout -->
                                        <div id="dates-online" class="dates-panel">
                                            @php
                                                $isOnline = ($editCourse->session_format === 'online');
                                                $isInPerson = ($editCourse->session_format === 'in_person');
                                                $formStartDate = $editCourse->pending_start_date ?: $editCourse->start_date;
                                                $hasPendingStart = !empty($editCourse->pending_start_date);

                                                $regDeadlineDate = '';
                                                $regDeadlineTime = '';
                                                if (!empty($editCourse->registration_deadline) && $editCourse->registration_deadline !== '0000-00-00' && $editCourse->registration_deadline !== '0000-00-00 00:00:00') {
                                                    try {
                                                        $regDt = \Carbon\Carbon::parse($editCourse->registration_deadline);
                                                        $regDeadlineDate = $regDt->format('Y-m-d');
                                                        $regDeadlineTime = $regDt->format('H:i');
                                                    } catch (\Exception $e) {
                                                        $regDeadlineDate = '';
                                                        $regDeadlineTime = '';
                                                    }
                                                }
                                            @endphp
                                            <div class="dates-online-inner">
                                                <div class="dates-left">
                                                    <div class="row g-2">
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Start Date <span class="req">*</span></label>
                                                             <input id="evt-start-date" name="start_date_online" value="{{ $isOnline && $formStartDate ? \Carbon\Carbon::parse($formStartDate)->format('Y-m-d') : ''}}"
                                                            class="form-control start_date" type="date" oninput="setMinEndDate(); updateBreakdownDuration()"/>
                                                            @if($hasPendingStart && $isOnline)
                                                                <small class="text-warning d-block mt-1">Host updated start — awaiting approval (live: {{ \Carbon\Carbon::parse($editCourse->start_date)->format('d M Y, H:i') }})</small>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Start Time <span class="req">*</span></label>
                                                            <input id="evt-start-time" class="form-control" type="time" name="start_time_online" value="{{ $isOnline && $formStartDate ? \Carbon\Carbon::parse($formStartDate)->format('H:i') : '' }}" oninput="updateBreakdownDuration()"/>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label class="form-label">End Date <span class="req">*</span></label>
                                                            <input id="evt-end-date" class="form-control end_date" type="date" name="end_date_online" value="{{ $isOnline &&$editCourse->end_date ? \Carbon\Carbon::parse($editCourse->end_date)->format('Y-m-d') : ''}}" oninput="setMinEndDate(); updateBreakdownDuration()"/>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label class="form-label">End Time <span class="req">*</span></label>
                                                            <input id="evt-end-time" class="form-control" type="time" name="end_time_online" value="{{ $isOnline && $editCourse->end_date ? \Carbon\Carbon::parse($editCourse->end_date)->format('H:i') : '' }}"  oninput="updateBreakdownDuration()"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="dates-divider"></div>
                                                <div class="dates-right">
                                                    <div class="row g-2">
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Registration Deadline</label>
                                                            <input type="date" name="registration_deadline_online" value="{{ $isOnline ? $regDeadlineDate : '' }}" id="evt-reg-deadline" class="form-control reg_deadline"/>
                                                        </div>
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Deadline Time</label>
                                                            <input type="time" name="registration_deadline_time_online" value="{{ $isOnline ? $regDeadlineTime : '' }}" class="form-control"/>
                                                        </div>
                                                        @php
                                                            $timezones = DateTimeZone::listIdentifiers();
                                                        @endphp
                                                        <div class="form-group col-12">
                                                            <label>Timezone</label>
                                                            <select name="time_zone_online" class="form-control select22">
                                                                <option value="">Select Timezone</option>
                                                                @foreach($timezones as $tz)
                                                                    @php
                                                                        $parts = explode('/', $tz);
                                                                        $country = $parts[0];
                                                                    @endphp
                                                                    <option value="{{ $tz }}" {{ ( $isOnline &&($editCourse->time_zone ?? '') == $tz) ? 'selected' : '' }}>
                                                                        {{ $tz }} ({{ $country }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- In-person layout -->
                                        <div id="dates-inperson" class="dates-panel">
                                            <div class="dates-inperson-inner active">
                                                <div class="row g-2">
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Start Date <span class="req">*</span></label>
                                                            <input id="evt-start-date-ip" type="date" name="start_date_ip" value="{{$isInPerson && $formStartDate ? \Carbon\Carbon::parse($formStartDate)->format('Y-m-d') : ''}}"  class="form-control start_date" oninput="setMinEndDate(); updateBreakdownDuration()"/>
                                                            @if($hasPendingStart && $isInPerson)
                                                                <small class="text-warning d-block mt-1">Host updated start — awaiting approval (live: {{ \Carbon\Carbon::parse($editCourse->start_date)->format('d M Y, H:i') }})</small>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-6 mb-3">
                                                            <label class="form-label">Start Time <span class="req">*</span></label>
                                                            <input id="evt-start-time-ip" type="time" name="start_time_ip" value="{{$isInPerson && $formStartDate ? \Carbon\Carbon::parse($formStartDate)->format('H:i') : '' }}" class="form-control" oninput="updateBreakdownDuration()"/>
                                                        </div>
                                                    <div class="form-group col-6 mb-3">
                                                        <label class="form-label">End Date <span class="req">*</span></label>
                                                        <input id="evt-end-date-ip" type="date" name="end_date_ip" value="{{$isInPerson && $editCourse->end_date ? \Carbon\Carbon::parse($editCourse->end_date)->format('Y-m-d') : ''}}" class="form-control end_date" oninput="setMinEndDate(); updateBreakdownDuration()"/>
                                                    </div>
                                                    <div class="form-group col-6 mb-3">
                                                        <label class="form-label">End Time <span class="req">*</span></label>
                                                        <input id="evt-end-time-ip" type="time" name="end_time_ip" value="{{$isInPerson && $editCourse->end_date ? \Carbon\Carbon::parse($editCourse->end_date)->format('H:i') : '' }}" class="form-control" oninput="updateBreakdownDuration()"/>
                                                    </div>
                                                    <div class="form-group col-6 mb-3">
                                                        <label class="form-label">Registration Deadline</label>
                                                        <input type="date" name="registration_deadline_ip" value="{{ $isInPerson ? $regDeadlineDate : '' }}" id="evt-reg-deadline-ip" class="form-control reg_deadline"/>
                                                    </div>
                                                    <div class="form-group col-6 mb-3">
                                                        <label class="form-label">Deadline Time</label>
                                                        <input type="time" name="registration_deadline_time_ip" value="{{ $isInPerson ? $regDeadlineTime : '' }}" class="form-control"/>
                                                    </div>
                                                    <div class="form-group col-12">
                                                        <label class="form-label">Timezone</label>
                                                        <select name="time_zone_ip" class="form-control select22">
                                                            <option value="">Select Timezone</option>
                                                                @foreach($timezones as $tz)
                                                                    @php
                                                                        $parts = explode('/', $tz);
                                                                        $country = $parts[0];
                                                                    @endphp
                                                                    <option value="{{ $tz }}" {{ ( $isInPerson &&($editCourse->time_zone ?? '') == $tz) ? 'selected' : '' }}>
                                                                        {{ $tz }} ({{ $country }})
                                                                    </option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Audience & Access -->
                            <div class="rc-card pb mb-3">
                                <div class="sec-label">Audience &amp; Access</div>
                                <div class="row g-3">
                                    <div class="form-group col-md-4 mb-3">
                                        <label class="form-label">Level</label>
                                        <select class="form-control" name="level">
                                            <option selected disabled>Select one</option>
                                            <option value="beginner" {{$editCourse->level == 'beginner' ? 'selected' : ''}}>Beginner</option>
                                            <option value="intermediate" {{ $editCourse->level == 'intermediate' ? 'selected' : ''}}>Intermediate</option>
                                            <option value="advanced" {{ $editCourse->level == 'advanced' ? 'selected' : ''}}>Advanced</option>
                                            <option value="all_levels" {{ $editCourse->level == 'all_levels' ? 'selected' : ''}}>All Levels</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4 mb-3">
                                        <label class="form-label">Audience</label>
                                        <select class="form-control select2-multiple" name="audience[]" multiple="multiple">
                                            <option value="1" {{ in_array(1, $selectedAudiences) ? 'selected' : '' }}>Student</option>
                                            <option value="2" {{ in_array(2, $selectedAudiences) ? 'selected' : '' }}>PhD Applicant</option>
                                            <option value="3" {{ in_array(3, $selectedAudiences) ? 'selected' : '' }}>PhD Candidate</option>
                                            <option value="4" {{ in_array(4, $selectedAudiences) ? 'selected' : '' }}>Post Doctoral Researcher</option>
                                            <option value="5" {{ in_array(5, $selectedAudiences) ? 'selected' : '' }}>Academic Faculty</option>
                                            <option value="6" {{ in_array(6, $selectedAudiences) ? 'selected' : '' }}>Research Professional</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4 mb-3">
                                        <label class="form-label">Audience Country</label>
                                        <select class="form-control" name="audience_country">
                                            <option value="1000" {{ (!isset($editCourse) || $editCourse->audience_country == 1000) ? 'selected' : '' }}>All Countries</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}" {{ (isset($editCourse) && $editCourse->audience_country == $country->id) ? 'selected' : ''}}>{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="form-group col-md-4 mb-2">
                                        <label class="form-label">Language<span class="hint">Press Enter to add</span></label>
                                        <div class="tag-input-wrap" id="p1-lang">
                                            <div class="tag">English <span class="tag-x" onclick="this.closest('.tag').remove()">×</span></div>
                                            <input class="tag-input" class="form-control" placeholder="Add language…" onkeydown="addTagLanguage(event,'p1-lang')"/>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4 mb-2">
                                        <label class="form-label">Participant Capacity</label>
                                        <input type="number" name="capacity" value="{{ old('capacity', $editCourse->capacity ?? '') }}" class="form-control" placeholder="e.g. 200"/>
                                        <div class="capacity-hint">Leave blank for unlimited</div>
                                    </div>
                                    <div class="form-group col-md-4 mb-2">
                                        <label class="form-label">Registration Limit</label>
                                        <input type="number" name="max_reservation" value="{{ old('max_reservation', $editCourse->max_reservation ?? '') }}" class="form-control" placeholder="e.g. 150"/>
                                        <div class="capacity-hint">Max registrations allowed per member</div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    @php
                                        $admissionType = old('admission_type', $editCourse->admission_type ?? 'free');
                                        $admissionCurrency = old('admission_currency', $editCourse->admission_currency ?? '');
                                        $admissionAmount = old('admission_amount', $editCourse->admission_amount ?? '');
                                    @endphp
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Admission Type <span class="req">*</span><span class="hint">Press Enter to add</span></label>
                                        <div class="radio-group">
                                            <label class="radio-card">
                                                <input type="radio" name="admission_type" value="free" {{ $admissionType == 'free' ? 'checked' : ''}}/>
                                                <div class="radio-dot"></div>
                                                Free
                                            </label>
                                            <label class="radio-card">
                                                <input type="radio" name="admission_type" value="paid" {{ $admissionType == 'paid' ? 'checked' : ''}}/>
                                                <div class="radio-dot"></div>
                                                Paid
                                            </label>
                                        </div>
                                    </div>
                                   <div class="form-group col-md-4" id="p1-price" style="{{ $admissionType == 'paid' ? '' : 'display:none;' }}">
                                        <label class="form-label">Admission Fee <span class="req">*</span><span class="hint">Per Person</span></label>
                                        <input type="number" name="admission_amount" value="{{ $admissionAmount }}" class="form-control" placeholder="0.00" min="0" step="0.01"/>
                                    </div>
                                    <div class="form-group col-md-4" id="p1-currency" style="{{ $admissionType == 'paid' ? '' : 'display:none;' }}>
                                        <label class="form-label">Currency <span class="req">*</span></label>
                                        <select name="admission_currency" class="form-control">
                                            <option selected disabled>Select currency</option>
                                            <option value="£" {{ $admissionCurrency == '£' ? 'selected' : '' }}>GBP £</option>
                                            <option value="C$" {{ $admissionCurrency == 'C$' ? 'selected' : '' }}>CAD $</option>
                                            <option value="A$" {{ $admissionCurrency == 'A$' ? 'selected' : '' }}>AUS $</option>
                                            <option value="$" {{ $admissionCurrency == '$' ? 'selected' : '' }}>US $</option>
                                            <option value="৳" {{ $admissionCurrency == '৳' ? 'selected' : '' }}>BDT ৳</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Host & Certificates -->
                            <div class="rc-card pb mb-3">
                                <div class="sec-label">Host &amp; Certificates</div>
                                <div class="row g-3">
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="form-label">Host Type <span class="req">*</span></label>
                                        <div class="radio-group">
                                            <label class="radio-card">
                                                <input class="host_type_select" type="radio" name="host_type" value="member" {{ (old('host_type', $editCourse->host_type ?? 'member') == 'member') ? 'checked' : '' }}/>
                                                <div class="radio-dot"></div>
                                                Member
                                            </label>
                                            <label class="radio-card">
                                                <input class="host_type_select" type="radio" name="host_type" value="company" {{ (old('host_type', $editCourse->host_type ?? '') == 'company') ? 'checked' : '' }}/>
                                                <div class="radio-dot"></div>
                                                Company
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="form-label">Manage Host</label>
                                        @php
                                            $hostMemberId = old('host_member_id', $editCourse->host_member_id ?? '');
                                            $hostCompanyId = old('host_company_id', $editCourse->host_company_id ?? '');
                                            $hostName = '';

                                            if ($hostMemberId && isset($editCourse->hostMember)) {

                                                $firstName = $editCourse->hostMember->first_name ?? '';
                                                $lastName  = $editCourse->hostMember->last_name ?? '';
                                                $email     = $editCourse->hostMember->email ?? '';

                                                $hostName = trim($firstName . ' ' . $lastName);

                                                if (!empty($email)) {
                                                    $hostName .= ' (' . $email . ')';
                                                }

                                            } elseif ($hostCompanyId && isset($editCourse->hostCompany)) {

                                                $Name = $editCourse->hostCompany->name ?? '';
                                                $email     = $editCourse->hostCompany->email ?? '';

                                                $hostName = trim($Name);

                                                if (!empty($email)) {
                                                    $hostName .= ' (' . $email . ')';
                                                }
                                            }
                                        @endphp
                                        <div class="search-wrap">
                                            <input type="text" value="{{ $hostName }}" id="typeahead" class="form-control" placeholder="Search host by name…" autocomplete="off"/>
                                            <span class="search-icon"><i class="fi fi-rr-search d-flex"></i></span>
                                            <input type="hidden" name="host_member_id" id="host_member_id" value="{{ $hostMemberId }}">
                                            <input type="hidden" name="host_company_id" id="host_company_id" value="{{ $hostCompanyId }}">
                                        </div>
                                    </div>
                                </div>
                                 <div class="row g-3">
                                    <div class="form-group col-md-6">
                                        <label class="form-label">Certificate of Completion</label>
                                        <div class="check-group">
                                            <label class="check-item"><input type="radio" name="certificate_completion" value="1"  {{ (old('certificate_completion', $editCourse->certificate_completion) === 1) ? 'checked' : '' }}/><span class="check-box"></span> Yes</label>
                                            <label class="check-item"><input type="radio" name="certificate_completion" value="0" {{ (old('certificate_completion', $editCourse->certificate_completion) === 0) ? 'checked' : '' }}/><span class="check-box"></span> No</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="form-label">Certificate of Participation</label>
                                        <div class="check-group">
                                            <label class="check-item"><input type="radio" name="certificate_participation" value="1" {{ (old('certificate_participation', $editCourse->certificate_participation) === 1) ? 'checked' : '' }}/><span class="check-box"></span> Yes</label>
                                            <label class="check-item"><input type="radio" type="radio" name="certificate_participation" value="0" {{ (old('certificate_participation', $editCourse->certificate_participation) === 0) ? 'checked' : '' }}/><span class="check-box"></span> No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Visibility & Tags -->
                            <div class="rc-card pb mb-3">
                                <div class="sec-label">Visibility &amp; Tags</div>
                                <div class="row g-3">
                                    <div class="form-group col-md-6">
                                        <label class="form-label">Course Category</label>
                                        <select class="form-control" name="event_category">
                                            <option selected disabled>Select category</option>
                                            <option value="Event" {{ $editCourse->event_category === 'Event' ? 'selected' : ''}}>Event</option>
                                            <option value="Conference" {{ $editCourse->event_category === 'Conference' ? 'selected' : ''}}>Conference</option>
                                            <option value="Workshop" {{ $editCourse->event_category === 'Workshop' ? 'selected' : ''}}>Workshop</option>
                                            <option value="Course" {{ $editCourse->event_category === 'Course' ? 'selected' : ''}}>Course</option>
                                            <option value="ResearchCon Student" {{ $editCourse->event_category === 'ResearchCon Student' ? 'selected' : ''}}>ResearchCon Student</option>
                                            <option value="ResearchCon Academic" {{ $editCourse->event_category === 'ResearchCon Academic' ? 'selected' : ''}}>ResearchCon Academic</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="form-label">Featured Course</label>
                                        <div class="check-group">
                                            <label class="check-item"><input type="checkbox" name="featured_status" {{ old('featured_status', $editCourse->featured_status) === 1 ? 'checked' : '' }}/><span class="check-box"></span> Yes — promote on homepage</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label class="form-label">Tags <span class="hint">Press Enter to add</span></label>
                                        <div class="tag-input-wrap" id="p1-tags">
                                            <input class="form-control tag-input" placeholder="e.g. AI, Leadership, Design…" onkeydown="addTags(event,'p1-tags')"/>
                                                <!-- Hidden container -->
                                            <div id="tags-hidden"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="action-bar">
                                <a href="{{ url('admin/manage-course')}}" class="btn-rc btn-rc-cancel">Cancel</a>
                                {{-- <button class="btn-rc btn-outline">Save as Draft</button> --}}
                                <button type="submit" class="btn-rc btn-rc-primary btn-continue" data-step="2">
                                    Continue to Speakers &amp; Content
                                    <i class="fi fi-rr-arrow-right d-flex"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- ══════════════════════════════════════
                    PAGE 2 — Speakers & Content
                    ══════════════════════════════════════ -->
                    <div id="page2" class="page">
                        <div class="page-container">
                            {{-- <div class="form-topbar">
                                <div class="form-topbar-left">
                                    <div class="form-topbar-icon">
                                    <i class="fi fi-rr-calendar d-flex" style="font-size:20px;"></i>
                                    </div>
                                    <div>
                                    <div class="form-topbar-title">Create Course</div>
                                    <div class="form-topbar-sub">Step 2 of 3 — Speakers &amp; Content</div>
                                    </div>
                                </div>
                                <div class="step-trail">
                                    <div class="step-node done">
                                    <div class="step-bubble"><i class="fi fi-rr-check d-flex"></i></div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Session Details</div>
                                        <div class="step-node-status">Completed</div>
                                    </div>
                                    </div>
                                    <div class="step-node active">
                                    <div class="step-bubble">3</div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Speakers &amp; Content</div>
                                        <div class="step-node-status">In progress</div>
                                    </div>
                                    </div>
                                    <div class="step-node">
                                    <div class="step-bubble">4</div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Review &amp; Publish</div>
                                        <div class="step-node-status">Not started</div>
                                    </div>
                                    </div>
                                </div>
                            </div> --}}
                            <!-- What You'll Learn -->
                            <div class="accordion">
                                <div class="acc-header open" onclick="toggleAcc(this)">
                                    <div class="acc-left">
                                    <div class="acc-icon"><i class="fi fi-rr-graduation-cap d-flex" style="font-size:20px;"></i></div>
                                    <div>
                                        <div class="acc-title">What you'll learn</div>
                                        <div class="acc-sub">Add key takeaways — attendees can see these before registering</div>
                                    </div>
                                    </div>
                                    <div class="acc-toggle"><i class="fi fi-rr-plus d-flex"></i></div>
                                </div>
                                <div class="acc-body open">
                                    <div id="learn-list"></div>
                                    <button type="button" class="add-btn" onclick="addLearnItem()"><i class="fi fi-rr-plus d-flex"></i>Add Learning Outcome</button>
                                </div>
                            </div>
                            <!-- Skills You'll Gain -->
                            <div class="accordion">
                                <div class="acc-header open" onclick="toggleAcc(this)">
                                    <div class="acc-left">
                                    <div class="acc-icon"><i class="fi fi-rr-star d-flex" style="font-size:20px;"></i></div>
                                    <div>
                                        <div class="acc-title">Skills you'll gain</div>
                                        <div class="acc-sub">Tag the skills attendees will develop at this event</div>
                                    </div>
                                    </div>
                                    <div class="acc-toggle"><i class="fi fi-rr-plus d-flex"></i></div>
                                </div>
                                <div class="acc-body open">
                                    <label class="form-label d-block mb-2">Skills <span class="hint">Press Enter to add each skill</span></label>
                                    <div class="tag-input-wrap" id="skills-wrap">
                                        <input type="text"  class="tag-input" placeholder="e.g. Leadership, Data Analysis, Public Speaking…" onkeydown="addTagSkills(event,'skills-wrap')"/>
                                    </div>
                                    <!-- Hidden container -->
                                    <div id="skills-hidden"></div>
                                    <div class="capacity-hint mt-2">You can add multiple skills. Press Enter after each one.</div>
                                </div>
                            </div>
                            <!-- Requirements -->
                            <div class="accordion">
                                <div class="acc-header" onclick="toggleAcc(this)">
                                    <div class="acc-left">
                                    <div class="acc-icon"><i class="fi fi-rr-document d-flex" style="font-size:20px;"></i></div>
                                    <div>
                                        <div class="acc-title">Requirements</div>
                                        <div class="acc-sub">What should attendees know or bring before joining?</div>
                                    </div>
                                    </div>
                                    <div class="acc-toggle"><i class="fi fi-rr-plus d-flex"></i></div>
                                </div>
                                <div class="acc-body">
                                    <div id="req-list"></div>
                                    <button type="button" class="add-btn" onclick="addReqItem()"><i class="fi fi-rr-plus d-flex"></i>Add Requirement</button>
                                </div>
                            </div>
                            <!-- Session Breakdown -->
                            <div class="accordion">
                                <div class="acc-header" onclick="toggleAcc(this)">
                                    <div class="acc-left">
                                    <div class="acc-icon"><i class="fi fi-rr-clock d-flex" style="font-size:20px;"></i></div>
                                    <div>
                                        <div class="acc-title">Session Breakdown</div>
                                        <div class="acc-sub">Give attendees a clear agenda with topics and time slots</div>
                                    </div>
                                    </div>
                                    <div class="acc-toggle"><i class="fi fi-rr-plus d-flex"></i></div>
                                </div>
                                <div class="acc-body">
                                    <!-- Duration bar -->
                                    <div class="breakdown-bar">
                                    <div class="breakdown-bar-label">
                                        <i class="fi fi-rr-clock d-flex" style="font-size:13px;"></i>
                                        Course Window
                                    </div>
                                    <div class="breakdown-bar-body">
                                        <div class="breakdown-bar-part">
                                            <span class="breakdown-bar-part-label">Start</span>
                                            <span id="bd-start-val" class="breakdown-bar-part-val">{{ \Carbon\Carbon::parse($editCourse->start_date)->format('h:i A') }}</span>
                                        </div>
                                        <i class="fi fi-rr-arrow-right d-flex breakdown-bar-arrow"></i>
                                        <div class="breakdown-bar-part">
                                            <span class="breakdown-bar-part-label">End</span>
                                            <span id="bd-end-val" class="breakdown-bar-part-val">{{ \Carbon\Carbon::parse($editCourse->end_date)->format('h:i A') }}</span>
                                        </div>
                                        <span id="bd-duration-pill" class="breakdown-duration-pill"></span>
                                    </div>
                                    <div class="breakdown-bar-hint">Set from Session Details</div>
                                    </div>
                                    <div id="breakdown-list"></div>
                                    <button type="button" class="add-btn" onclick="addBreakdownItem()"><i class="fi fi-rr-plus d-flex"></i>Add Session Segment</button>
                                </div>
                            </div>
                            <!-- Session Speakers -->
                            <div class="accordion">
                                <div class="acc-header" onclick="toggleAcc(this)">
                                    <div class="acc-left">
                                    <div class="acc-icon"><i class="fi fi-rr-users d-flex" style="font-size:20px;"></i></div>
                                    <div>
                                        <div class="acc-title">Session Speakers</div>
                                        <div class="acc-sub">Introduce the speakers to boost credibility and attendance</div>
                                    </div>
                                    </div>
                                    <div class="acc-toggle"><i class="fi fi-rr-plus d-flex"></i></div>
                                </div>
                                <div class="acc-body">
                                    <div id="speakers-list"></div>
                                    <button type="button" class="add-btn" onclick="addSpeaker()"><i class="fi fi-rr-plus d-flex"></i>Add Speaker</button>
                                </div>
                            </div>
                            <div class="action-bar">
                                <button type="button" class="btn-rc btn-rc-cancel" onclick="goToPage(1)"><i class="fi fi-rr-arrow-left d-flex"></i>Back</button>
                                {{-- <button class="btn-rc btn-outline" name="action" value="draft">Save as Draft</button> --}}
                                <button class="btn-rc btn-rc-primary course_continue_to_review" data-step="3">Continue to Review <i class="fi fi-rr-arrow-right d-flex"></i></button>
                            </div>
                        </div>
                    </div>
                    <!-- ══════════════════════════════════════
                    PAGE 3 — Review & Publish
                    ══════════════════════════════════════ -->
                    <div id="page3" class="page">
                        <div id="course_review_publish"></div>
                        {{-- <div class="page-container">
                            <div class="form-topbar">
                                <div class="form-topbar-left">
                                    <div class="form-topbar-icon">
                                    <i class="fi fi-rr-calendar d-flex" style="font-size:20px;"></i>
                                    </div>
                                    <div>
                                    <div class="form-topbar-title">Create Course</div>
                                    <div class="form-topbar-sub">Step 3 of 3 — Review &amp; Publish</div>
                                    </div>
                                </div>
                                <div class="step-trail">
                                    <div class="step-node done">
                                    <div class="step-bubble"><i class="fi fi-rr-check d-flex"></i></div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Speakers &amp; Content</div>
                                        <div class="step-node-status">Completed</div>
                                    </div>
                                    </div>
                                    <div class="step-node active">
                                    <div class="step-bubble">3</div>
                                    <div class="step-node-label">
                                        <div class="step-node-name">Review &amp; Publish</div>
                                        <div class="step-node-status">In progress</div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Almost ready notice -->
                            <div class="almost-ready-notice" id="almost-ready-notice">
                                <div class="almost-ready-stripe">
                                    <i class="fi fi-rr-info d-flex" style="font-size:22px;color:#c0392b;"></i>
                                </div>
                                <div class="almost-ready-body">
                                    <div>
                                    <div class="almost-ready-title">Almost ready to publish!</div>
                                    <div class="almost-ready-desc">Session Breakdown is optional but helps attendees know what to expect. You can publish now or go back to complete it.</div>
                                    </div>
                                    <button class="btn-pill-accent" onclick="goToPage(2)">
                                    <i class="fi fi-rr-arrow-left d-flex"></i>
                                    Complete Session Breakdown
                                    </button>
                                </div>
                                <div class="almost-ready-dismiss">
                                    <button class="btn-dismiss" onclick="document.getElementById('almost-ready-notice').style.display='none'">
                                    <i class="fi fi-rr-cross d-flex"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-4 align-items-start">
                                <!-- LEFT COLUMN -->
                                <div class="col-lg-8">
                                    <!-- Basic Information -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <span class="card-title-rc">Basic Information</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(1)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>

                                        <div class="review-banner-placeholder">
                                            <i class="fi fi-rr-picture d-flex"></i>
                                            <span class="text-muted-sm">Course Banner</span>
                                        </div>
                                        <div class="fw-bold fs-5 mb-2">The Future of AI in Enterprise: Strategies for 2025</div>
                                        <div class="text-muted-sm lh-base mb-3">An immersive full-day conference bringing together industry leaders, AI researchers, and enterprise decision-makers to explore the transformative potential of AI in modern business.</div>
                                        <div class="review-divider"></div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Category</div>
                                                <div class="review-meta-val">Conference</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Level</div>
                                                <div class="review-meta-val">Intermediate</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Admission</div>
                                                <div class="gen-badge green">Free</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Featured</div>
                                                <div class="gen-badge green">Free</div>
                                            </div>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="review-meta-key mb-2">Tags</div>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="gen-badge">Artificial Intelligence</span>
                                            <span class="gen-badge">Enterprise</span>
                                            <span class="gen-badge">Strategy</span>
                                            <span class="gen-badge">Leadership</span>
                                            <span class="gen-badge">Digital Transformation</span>
                                        </div>
                                    </div>
                                    <!-- Session Details -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-calendar"></i>
                                            </div>
                                            <span class="card-title-rc">Session Details</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(1)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Format</div>
                                                <span class="fmt-badge fmt-online"><i class="fi fi-rr-live-alt"></i> Online</span>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="review-meta-key">Session Link</div>
                                                <div class="review-meta-val-link">https://meet.example.com/ai-enterprise-2025</div>
                                            </div>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-6 col-md-3">
                                                <div class="review-meta-key">Start Date</div>
                                                <div class="review-meta-val-lg">15 Aug 2025</div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-meta-key">Start Time</div>
                                                <div class="review-meta-val-lg">09:00 AM</div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-meta-key">End Date</div>
                                                <div class="review-meta-val-lg">15 Aug 2025</div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-meta-key">End Time</div>
                                                <div class="review-meta-val-lg">05:00 PM</div>
                                            </div>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Reg. Deadline</div>
                                                <div class="review-meta-val-lg">10 Aug 2025 · 11:59 PM</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Timezone</div>
                                                <div class="review-meta-val-lg">IST (GMT+5:30)</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Language</div>
                                                <div class="d-flex gap-2 mt-1"><span class="gen-badge">English</span><span class="gen-badge">Hindi</span></div>
                                            </div>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Audience</div>
                                                <div class="review-meta-val">Members Only</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Country</div>
                                                <div class="review-meta-val">All Countries</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Capacity</div>
                                                <div class="review-meta-val">500 participants · 400 limit</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Host & Certificates -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <span class="card-title-rc">Host &amp; Certificates</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(1)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Host Type</div>
                                                <div class="review-meta-val">Member</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Managed By</div>
                                                <div class="review-meta-val">Dr. Ananya Krishnan</div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Cert. Completion</div>
                                                <span class="gen-badge green">Yes</span>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="review-meta-key">Cert. Participation</div>
                                                <span class="gen-badge green">Yes</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- What You'll Learn + Skills + Requirements -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-graduation-cap"></i>
                                            </div>
                                            <span class="card-title-rc">What You'll Learn</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(2)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column gap-3 mb-3">
                                            <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>Understand how enterprise AI strategies differ from academic or startup contexts</div>
                                            <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>Evaluate leading AI tools and frameworks for large-scale deployment</div>
                                            <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>Build a roadmap for responsible AI integration within your organisation</div>
                                            <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>Identify common failure points and mitigation strategies in AI rollouts</div>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="review-meta-key mb-2">Skills You'll Gain</div>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <span class="gen-badge">AI Strategy</span>
                                            <span class="gen-badge">Change Management</span>
                                            <span class="gen-badge">Data Governance</span>
                                            <span class="gen-badge">ML Ops</span>
                                            <span class="gen-badge">Stakeholder Communication</span>
                                        </div>
                                        <div class="review-divider"></div>
                                        <div class="review-meta-key mb-2">Requirements</div>
                                        <div class="d-flex flex-column gap-2">
                                            <div class="review-req-item"><i class="fi fi-rr-circle d-flex req-bullet"></i>Basic familiarity with technology concepts or business operations</div>
                                            <div class="review-req-item"><i class="fi fi-rr-circle d-flex req-bullet"></i>Laptop or desktop device for interactive sessions</div>
                                        </div>
                                    </div>
                                    <!-- Session Breakdown -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-clock"></i>
                                            </div>
                                            <span class="card-title-rc">Session Breakdown</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(2)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>
                                        <div class="review-agenda-item">
                                            <div class="gen-bdg-bold">09:00–09:30</div>
                                            <div>
                                                <div class="review-agenda-title">Opening Keynote</div>
                                                <div class="review-agenda-desc">Welcome address and vision for the day by the event host.</div>
                                            </div>
                                        </div>
                                        <div class="review-agenda-item">
                                            <div class="gen-bdg-bold">09:30–11:00</div>
                                            <div>
                                                <div class="review-agenda-title">Panel: AI Adoption Journeys</div>
                                                <div class="review-agenda-desc">Three enterprise leaders share their first-hand deployment experiences.</div>
                                            </div>
                                        </div>
                                        <div class="review-agenda-item">
                                            <div class="gen-bdg-bold">11:15–13:00</div>
                                            <div>
                                                <div class="review-agenda-title">Workshop: Building Your AI Roadmap</div>
                                                <div class="review-agenda-desc">Hands-on group exercise with facilitated breakout rooms.</div>
                                            </div>
                                        </div>
                                        <div class="review-agenda-item">
                                            <div class="gen-bdg-bold">14:00–17:00</div>
                                            <div>
                                                <div class="review-agenda-title">Deep-Dive Tracks + Q&amp;A + Closing</div>
                                                <div class="review-agenda-desc">Parallel sessions on Data Governance, MLOps, and Responsible AI.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Speakers -->
                                    <div class="rc-card pb mb-3">
                                        <div class="card-header-rc">
                                            <div class="card-icon">
                                                <i class="fi fi-rr-users"></i>
                                            </div>
                                            <span class="card-title-rc">Session Speakers</span>
                                            <div class="card-header-right">
                                                <button class="btn-edit" onclick="goToPage(2)">
                                                    <i class="fi fi-rr-pencil"></i> Edit
                                                </button>
                                            </div>
                                        </div>
                                        <div class="review-speaker-row">
                                            <div class="speaker-avatar-initials">
                                                <img src="{{ asset('assets/img/flags/4x3/ar.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Argentina">
                                            </div>
                                            <div>
                                                <div class="review-speaker-name">Dr. Ananya Krishnan</div>
                                                <div class="review-speaker-role">Chief AI Officer · TechVision Global</div>
                                                <div class="d-flex gap-2 mt-2"><span class="gen-badge">LinkedIn</span><span class="gen-badge">Twitter</span></div>
                                            </div>
                                        </div>
                                        <div class="review-speaker-row">
                                            <div class="speaker-avatar-initials">
                                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Australia">
                                            </div>
                                            <div>
                                                <div class="review-speaker-name">Marcus Reynolds</div>
                                                <div class="review-speaker-role">VP Engineering · Nexora Inc.</div>
                                                <div class="d-flex gap-2 mt-2"><span class="gen-badge">LinkedIn</span></div>
                                            </div>
                                        </div>
                                        <div class="review-speaker-row">
                                            <div class="speaker-avatar-initials">
                                                <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Azerbaijan">
                                            </div>
                                            <div>
                                                <div class="review-speaker-name">Shreya Patel</div>
                                                <div class="review-speaker-role">Research Lead · DeepMind</div>
                                                <div class="d-flex gap-2 mt-2"><span class="gen-badge">LinkedIn</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review-action-bar">
                                        <button class="btn-rc btn-rc-cancel" onclick="goToPage(2)"><i class="fi fi-rr-arrow-left d-flex"></i>Back</button>
                                        <div class="d-flex gap-3">
                                            <button class="btn-rc btn-outline">Save as Draft</button>
                                            <button class="btn-rc btn-rc-primary" onclick="document.getElementById('pub-modal').classList.add('active')">
                                            <i class="fi fi-rr-check-circle d-flex"></i>Publish Course
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /col-lg-8 -->
                                <!-- SIDEBAR -->
                                <div class="col-lg-4">
                                    <div class="sticky-top" style="top:24px;">
                                    <!-- Publish panel -->
                                    <div class="publish-panel">
                                        <div class="publish-panel-title">Ready to go live?</div>
                                        <div class="publish-panel-desc">Your event will be visible to your selected audience immediately after publishing.</div>
                                        <button class="btn btn-white w-100 justify-content-center" onclick="document.getElementById('pub-modal').classList.add('active')">
                                        <i class="fi fi-rr-check-circle d-flex"></i>Publish Course
                                        </button>
                                        <button class="btn-ghost-white w-100">Save as Draft</button>
                                    </div>
                                    <!-- Completion -->
                                    <div class="sidebar-panel">
                                        <div class="sidebar-panel-title">Completion Status</div>
                                        <div class="d-flex flex-column align-items-center mb-3 gap-2">
                                            <div class="completion-ring">
                                                <svg width="80" height="80" viewBox="0 0 80 80">
                                                <circle cx="40" cy="40" r="35" fill="none" stroke="var(--border)" stroke-width="6"/>
                                                <circle id="prog-ring" cx="40" cy="40" r="35" fill="none" stroke="var(--accent-c)" stroke-width="6" stroke-linecap="round" stroke-dasharray="219.9" stroke-dashoffset="219.9"/>
                                                </svg>
                                                <div class="completion-ring-inner">
                                                <span class="completion-pct">90%</span>
                                                <span class="completion-label">complete</span>
                                                </div>
                                            </div>
                                            <span class="completion-count">9 of 10 sections filled</span>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Title &amp; Summary
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Description
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Date &amp; Time
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Session Format
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Host Information
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Audience &amp; Access
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Learning Outcomes
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Speakers Added
                                            </div>
                                            <div class="completion-item">
                                                <div class="completion-icon completion-icon-ok"><i class="fi fi-rr-check d-flex"></i></div>
                                                Banner Uploaded
                                            </div>
                                            <div class="completion-item text-warning">
                                                <div class="completion-icon completion-icon-warn"><i class="fi fi-rr-info d-flex"></i></div>
                                                Session Breakdown
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Snapshot -->
                                    <div class="sidebar-panel">
                                        <div class="sidebar-panel-title">Course Snapshot</div>
                                        <div class="snapshot-row"><span class="snapshot-label">Date</span><span class="snapshot-val">15 Aug 2025</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Duration</span><span class="snapshot-val">8 hours</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Format</span><span class="snapshot-val snapshot-val-primary">Online</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Admission</span><span class="snapshot-val snapshot-val-success">Free</span></div>
                                        <div class="review-divider"></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Capacity</span><span class="snapshot-val">500</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Reg. Limit</span><span class="snapshot-val">400</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Speakers</span><span class="snapshot-val">3</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Certificates</span><span class="snapshot-val snapshot-val-success">Both</span></div>
                                        <div class="review-divider"></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Reg. Deadline</span><span class="snapshot-val">10 Aug 2025</span></div>
                                        <div class="snapshot-row"><span class="snapshot-label">Timezone</span><span class="snapshot-val">IST</span></div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </form>
                <!-- Publish Modal -->
                <div id="pub-modal" class="pub-modal-overlay">
                    <div class="pub-modal">
                        <div class="pub-modal-icon"><i class="fi fi-rr-check-circle d-flex" style="font-size:28px;color:var(--accent-c);"></i></div>
                        <div class="pub-modal-title">Course Published!</div>
                        <div class="pub-modal-desc">Your course <strong>"{{ $editCourse->title }}"</strong> is now live and visible to your selected audience.</div>
                        <button class="btn btn-indigo w-100 justify-content-center" onclick="document.getElementById('pub-modal').classList.remove('active')">
                        <a href="{{ url('admin/manage-course') }}">View Course →</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="banner-crop-modal" tabindex="-1" aria-labelledby="banner-crop-title" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered banner-crop-dialog">
        <div class="modal-content banner-crop-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="banner-crop-title">Crop course banner</h5>
                    <p class="banner-crop-sub">Drag the photo to reposition it. Resize the frame to choose what stays in the banner.</p>
                </div>
                <button type="button" class="btn-close" id="banner-crop-close" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="banner-crop-stage">
                    <img id="banner-crop-image" alt="Course banner to crop">
                </div>
                <div class="banner-crop-toolbar">
                    <div class="banner-crop-tools">
                        <button type="button" class="banner-crop-btn" id="banner-crop-zoom-out" title="Zoom out">−</button>
                        <button type="button" class="banner-crop-btn" id="banner-crop-zoom-in" title="Zoom in">+</button>
                        <button type="button" class="banner-crop-btn" id="banner-crop-rotate-left" title="Rotate left">↺</button>
                        <button type="button" class="banner-crop-btn" id="banner-crop-rotate-right" title="Rotate right">↻</button>
                        <button type="button" class="banner-crop-btn" id="banner-crop-reset" title="Reset" style="width:auto;padding:0 12px;font-size:12.5px;">Reset</button>
                    </div>
                    <div class="banner-crop-ratios" role="group" aria-label="Crop shape">
                        <button type="button" class="banner-crop-ratio active" data-ratio="banner">Banner 1200×630</button>
                        <button type="button" class="banner-crop-ratio" data-ratio="free">Free</button>
                    </div>
                </div>
                <div class="banner-crop-meta">
                    <span id="banner-crop-size">Select a crop</span>
                    <span id="banner-crop-warning"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-rc btn-rc-cancel" id="banner-crop-cancel">Cancel</button>
                <button type="button" class="banner-crop-apply" id="banner-crop-apply" disabled>Use this crop</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- typeahead -->
<script src="{{ asset('/web/typeahead/typeahead.bundle.min.js')}}"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

 <script>
    $(document).ready(function () {
        $('.select2-multiple').select2({
            theme: 'bootstrap-5',
            placeholder: "Select Audiance",
            allowClear: true
        });

        $('.select22').select2({
            placeholder: "Select Timezone",
            allowClear: true,
            width: '100%'
        });
    });
    /* ─── Navigation ─── */
    function goToPage(n) {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.getElementById('page' + n).classList.add('active');
        $('#current_step').val(n);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (n === 3) animateRing();
    }

    function animateRing() {
        const ring = document.getElementById('prog-ring');
        if (!ring) return;
        const c = 2 * Math.PI * 35;
        ring.style.strokeDasharray  = c;
        ring.style.strokeDashoffset = c;
        requestAnimationFrame(() => {
            ring.style.transition      = 'stroke-dashoffset 1.2s ease';
            ring.style.strokeDashoffset = c * 0.10;
        });
    }



    /* ─── Close modal on backdrop click ─── */
    document.addEventListener('click', e => {
        const modal = document.getElementById('pub-modal');
        if (modal && e.target === modal) modal.classList.remove('active');
    });

    /* ─── Breakdown duration banner ─── */
    // function updateBreakdownDuration() {
    //     const ip = document.getElementById('dates-inperson').style.display !== 'none';
    //     const sd = ip ? document.getElementById('evt-start-date-ip').value : document.getElementById('evt-start-date').value;
    //     const st = ip ? document.getElementById('evt-start-time-ip').value : document.getElementById('evt-start-time').value;
    //     const ed = ip ? document.getElementById('evt-end-date-ip').value   : document.getElementById('evt-end-date').value;
    //     const et = ip ? document.getElementById('evt-end-time-ip').value   : document.getElementById('evt-end-time').value;

    //     const fmtDate = d => d ? new Date(d + 'T00:00').toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : null;
    //     const fmtTime = t => {
    //         if (!t) return null;
    //         const [h, m] = t.split(':').map(Number);
    //         return `${h % 12 || 12}:${String(m).padStart(2,'0')} ${h >= 12 ? 'PM' : 'AM'}`;
    //     };

    //     document.getElementById('bd-start-val').textContent = [fmtDate(sd), fmtTime(st)].filter(Boolean).join(', ') || '—';
    //     document.getElementById('bd-end-val').textContent   = [fmtDate(ed), fmtTime(et)].filter(Boolean).join(', ') || '—';

    //     const pill = document.getElementById('bd-duration-pill');
    //     if (sd && st && ed && et) {
    //         const diff = new Date(`${ed}T${et}`) - new Date(`${sd}T${st}`);
    //         if (diff > 0) {
    //         const mins = Math.round(diff / 60000);
    //         pill.textContent  = `${Math.floor(mins/60) ? Math.floor(mins/60) + 'h ' : ''}${mins%60 ? mins%60 + 'm' : ''} total`.trim();
    //         pill.style.display = 'inline-block';
    //         return;
    //         }
    //     }
    //     pill.style.display = 'none';
    // }

    function updateBreakdownDuration() {
        const ip = document.getElementById('dates-inperson').style.display !== 'none';

        const sd = ip ? document.getElementById('evt-start-date-ip').value : document.getElementById('evt-start-date').value;
        const st = ip ? document.getElementById('evt-start-time-ip').value : document.getElementById('evt-start-time').value;
        const ed = ip ? document.getElementById('evt-end-date-ip').value   : document.getElementById('evt-end-date').value;
        const et = ip ? document.getElementById('evt-end-time-ip').value   : document.getElementById('evt-end-time').value;

        const startInputIp = document.getElementById('evt-start-date-ip');
        const endInputIp   = document.getElementById('evt-end-date-ip');
        const startInput = document.getElementById('evt-start-date');
        const endInput   = document.getElementById('evt-end-date');

        // 👉 Clear previous validation
        endInput.setCustomValidity('');
        endInputIp.setCustomValidity('');

        const fmtDate = d => d ? new Date(d + 'T00:00').toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : null;
        const fmtTime = t => {
            if (!t) return null;
            const [h, m] = t.split(':').map(Number);
            return `${h % 12 || 12}:${String(m).padStart(2,'0')} ${h >= 12 ? 'PM' : 'AM'}`;
        };

        document.getElementById('bd-start-val').textContent = [fmtDate(sd), fmtTime(st)].filter(Boolean).join(', ') || '—';
        document.getElementById('bd-end-val').textContent   = [fmtDate(ed), fmtTime(et)].filter(Boolean).join(', ') || '—';

        const pill = document.getElementById('bd-duration-pill');

        if (sd && st && ed && et) {
            const start = new Date(`${sd}T${st}`);
            const end   = new Date(`${ed}T${et}`);

            // 🚨 VALIDATION
            if (end <= start) {
                endInputIp.setCustomValidity('End date/time must be greater than start date/time');
                endInput.setCustomValidity('End date/time must be greater than start date/time');
                endInputIp.reportValidity();
                endInput.reportValidity();
                pill.style.display = 'none';
                return;
            }

            const diff = end - start;

            const mins = Math.round(diff / 60000);
            pill.textContent  = `${Math.floor(mins/60) ? Math.floor(mins/60) + 'h ' : ''}${mins%60 ? mins%60 + 'm' : ''} total`.trim();
            pill.style.display = 'inline-block';
            return;
        }

        pill.style.display = 'none';
    }

    function setMinEndDate() {
        const startDateIp = document.getElementById('evt-start-date-ip')?.value || '';
        const startDate = document.getElementById('evt-start-date')?.value || '';

        const endDateIpEl = document.getElementById('evt-end-date-ip');
        const endDateEl = document.getElementById('evt-end-date');
        if (endDateIpEl) endDateIpEl.min = startDateIp;
        if (endDateEl) endDateEl.min = startDate;

        // Registration deadline must be before start date (e.g. start 10th => max 9th)
        constrainRegDeadline(document.getElementById('evt-reg-deadline'), startDate);
        constrainRegDeadline(document.getElementById('evt-reg-deadline-ip'), startDateIp);
    }

    function constrainRegDeadline(el, startDate) {
        if (!el) return;
        // Block dates before today; also keep max = day before start
        const now = new Date();
        const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
        el.min = today;
        if (startDate) {
            const maxDate = new Date(startDate + 'T00:00:00');
            maxDate.setDate(maxDate.getDate() - 1);
            const yyyy = maxDate.getFullYear();
            const mm = String(maxDate.getMonth() + 1).padStart(2, '0');
            const dd = String(maxDate.getDate()).padStart(2, '0');
            el.max = `${yyyy}-${mm}-${dd}`;
            if (el.value && el.value >= startDate) el.value = '';
        } else {
            el.removeAttribute('max');
        }
        if (el.value && el.value < today) el.value = '';
    }
    document.addEventListener('DOMContentLoaded', setMinEndDate);

    /* ─── Banner crop ─── */
    const BANNER_MIN_WIDTH = 1200;
    const BANNER_MIN_HEIGHT = 630;
    const BANNER_RATIO = BANNER_MIN_WIDTH / BANNER_MIN_HEIGHT;

    const bannerInput = document.getElementById('banner-input');
    const bannerCropModalEl = document.getElementById('banner-crop-modal');
    const bannerCropImage = document.getElementById('banner-crop-image');
    const bannerCropModal = bootstrap.Modal.getOrCreateInstance(bannerCropModalEl);

    let bannerCropper = null;
    let bannerSourceUrl = null;
    let bannerPendingFile = null;
    let bannerAcceptedFile = null;
    let bannerPreviewUrl = null;
    let bannerCropCommitted = false;
    let bannerCropReady = false;

    document.getElementById('banner-zone').addEventListener('click', function (e) {
        if (e.target.closest('#banner-remove')) return;
        bannerInput.click();
    });

    function showExistingBanner() {
        const oldImage = document.getElementById('old-banner')?.value;
        if (!oldImage) return;

        const img = document.getElementById('banner-preview');
        if (!img) return;

        img.src = oldImage;
        img.style.display = 'block';
        document.getElementById('banner-placeholder').style.display = 'none';
        document.getElementById('banner-remove').style.display = 'block';
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', showExistingBanner);
    } else {
        showExistingBanner();
    }

    bannerInput.addEventListener('change', function () {
        const file = this.files?.[0];
        this.value = '';
        if (!file) return;
        openBannerCrop(file);
    });

    function openBannerCrop(file) {
        if (!file.type || file.type.indexOf('image/') !== 0) {
            pop_up_msg('Please choose a PNG or JPG image.', 'error');
            return;
        }

        const probeUrl = URL.createObjectURL(file);
        const probe = new Image();
        probe.onload = function () {
            URL.revokeObjectURL(probeUrl);
            if (probe.width < BANNER_MIN_WIDTH || probe.height < BANNER_MIN_HEIGHT) {
                pop_up_msg('Image must be at least ' + BANNER_MIN_WIDTH + '×' + BANNER_MIN_HEIGHT + '. Got ' + probe.width + '×' + probe.height + '.', 'error');
                return;
            }

            bannerPendingFile = file;
            bannerCropCommitted = false;
            bannerCropReady = false;
            if (bannerSourceUrl) URL.revokeObjectURL(bannerSourceUrl);
            bannerSourceUrl = URL.createObjectURL(file);
            bannerCropImage.src = bannerSourceUrl;
            setBannerRatio('banner');
            document.body.appendChild(bannerCropModalEl);
            bannerCropModal.show();
        };
        probe.onerror = function () {
            URL.revokeObjectURL(probeUrl);
            pop_up_msg('This image could not be opened. Please choose a PNG or JPG file.', 'error');
        };
        probe.src = probeUrl;
    }

    bannerCropModalEl.addEventListener('shown.bs.modal', function () {
        if (bannerCropper) {
            bannerCropper.destroy();
            bannerCropper = null;
        }
        bannerCropper = new Cropper(bannerCropImage, {
            aspectRatio: BANNER_RATIO,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: true,
            background: false,
            movable: true,
            zoomable: true,
            rotatable: true,
            scalable: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: true,
            ready: function () {
                bannerCropper.resize();
                bannerCropReady = true;
                updateBannerCropReadout();
            },
            crop: function () {
                if (bannerCropReady) updateBannerCropReadout();
            }
        });
    });

    bannerCropModalEl.addEventListener('hidden.bs.modal', function () {
        if (bannerCropper) {
            bannerCropper.destroy();
            bannerCropper = null;
        }
        bannerCropReady = false;
        bannerCropImage.src = '';
        if (bannerSourceUrl) {
            URL.revokeObjectURL(bannerSourceUrl);
            bannerSourceUrl = null;
        }
        if (!bannerCropCommitted) {
            restoreBannerFile(bannerAcceptedFile);
        }
        bannerPendingFile = null;
    });

    document.getElementById('banner-crop-zoom-in').addEventListener('click', function () {
        if (bannerCropper) bannerCropper.zoom(0.1);
    });
    document.getElementById('banner-crop-zoom-out').addEventListener('click', function () {
        if (bannerCropper) bannerCropper.zoom(-0.1);
    });
    document.getElementById('banner-crop-rotate-left').addEventListener('click', function () {
        if (bannerCropper) bannerCropper.rotate(-90);
    });
    document.getElementById('banner-crop-rotate-right').addEventListener('click', function () {
        if (bannerCropper) bannerCropper.rotate(90);
    });
    document.getElementById('banner-crop-reset').addEventListener('click', function () {
        if (bannerCropper) bannerCropper.reset();
    });

    document.querySelectorAll('.banner-crop-ratio').forEach(function (button) {
        button.addEventListener('click', function () {
            setBannerRatio(button.dataset.ratio);
            if (bannerCropper) {
                bannerCropper.setAspectRatio(button.dataset.ratio === 'free' ? NaN : BANNER_RATIO);
            }
        });
    });

    document.getElementById('banner-crop-cancel').addEventListener('click', function () {
        bannerCropModal.hide();
    });
    document.getElementById('banner-crop-close').addEventListener('click', function () {
        bannerCropModal.hide();
    });

    document.getElementById('banner-crop-apply').addEventListener('click', function () {
        if (!bannerCropper || !bannerPendingFile) return;

        const data = bannerCropper.getData(true);
        if (data.width < BANNER_MIN_WIDTH || data.height < BANNER_MIN_HEIGHT) {
            updateBannerCropReadout();
            return;
        }

        const maxEdge = 2400;
        let outWidth = Math.round(data.width);
        let outHeight = Math.round(data.height);
        const longestEdge = Math.max(outWidth, outHeight);
        if (longestEdge > maxEdge) {
            const scale = maxEdge / longestEdge;
            const scaledWidth = Math.round(outWidth * scale);
            const scaledHeight = Math.round(outHeight * scale);
            if (scaledWidth >= BANNER_MIN_WIDTH && scaledHeight >= BANNER_MIN_HEIGHT) {
                outWidth = scaledWidth;
                outHeight = scaledHeight;
            }
        }

        const canvas = bannerCropper.getCroppedCanvas({
            width: outWidth,
            height: outHeight,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: '#fff'
        });
        if (!canvas) return;

        const mime = bannerPendingFile.type === 'image/png' ? 'image/png' : 'image/jpeg';
        const ext = mime === 'image/png' ? 'png' : 'jpg';
        const baseName = (bannerPendingFile.name || 'banner').replace(/\.[^.]+$/, '');

        canvas.toBlob(function (blob) {
            if (!blob) {
                pop_up_msg('The crop could not be saved. Please try again.', 'error');
                return;
            }

            const cropped = new File([blob], baseName + '-banner.' + ext, {
                type: mime,
                lastModified: Date.now()
            });
            bannerCropCommitted = true;
            bannerAcceptedFile = cropped;
            restoreBannerFile(cropped);
            showBannerPreview(URL.createObjectURL(blob));
            document.getElementById('remove-banner').value = '0';
            bannerCropModal.hide();
        }, mime, mime === 'image/jpeg' ? 0.92 : undefined);
    });

    document.getElementById('banner-remove').addEventListener('click', function (e) {
        e.stopPropagation();
        bannerAcceptedFile = null;
        restoreBannerFile(null);
        clearBannerPreview();
        document.getElementById('old-banner').value = '';
        document.getElementById('remove-banner').value = '1';
    });

    function setBannerRatio(ratio) {
        document.querySelectorAll('.banner-crop-ratio').forEach(function (button) {
            button.classList.toggle('active', button.dataset.ratio === ratio);
        });
    }

    function updateBannerCropReadout() {
        if (!bannerCropper) return;
        const data = bannerCropper.getData(true);
        const width = Math.round(data.width);
        const height = Math.round(data.height);
        const valid = width >= BANNER_MIN_WIDTH && height >= BANNER_MIN_HEIGHT;
        document.getElementById('banner-crop-size').textContent = width + ' × ' + height + ' px';
        document.getElementById('banner-crop-warning').textContent = valid
            ? ''
            : 'Keep the crop at least ' + BANNER_MIN_WIDTH + '×' + BANNER_MIN_HEIGHT + '.';
        document.getElementById('banner-crop-apply').disabled = !valid;
    }

    function restoreBannerFile(file) {
        const transfer = new DataTransfer();
        if (file) transfer.items.add(file);
        bannerInput.files = transfer.files;
    }

    function showBannerPreview(url) {
        if (bannerPreviewUrl) URL.revokeObjectURL(bannerPreviewUrl);
        bannerPreviewUrl = url;
        document.getElementById('banner-placeholder').style.display = 'none';
        const img = document.getElementById('banner-preview');
        img.src = url;
        img.style.display = 'block';
        document.getElementById('banner-remove').style.display = 'block';
    }

    function clearBannerPreview() {
        if (bannerPreviewUrl) {
            URL.revokeObjectURL(bannerPreviewUrl);
            bannerPreviewUrl = null;
        }
        const img = document.getElementById('banner-preview');
        img.src = '';
        img.style.display = 'none';
        document.getElementById('banner-placeholder').style.display = 'block';
        document.getElementById('banner-remove').style.display = 'none';
    }

    /* ─── Summary word count ─── */
    function updateSummaryCount(el) {
    const words = el.value.trim() === '' ? 0 : el.value.trim().split(/\s+/).length;
    document.getElementById('summary-count').textContent = words + ' / 150 words';
    }

    /* ─── Accordion ─── */
    function toggleAcc(header) {
        header.classList.toggle('open');
        header.nextElementSibling.classList.toggle('open');
    }


    function addTagLanguage(e, wrapId) {
        if (e.key === 'Enter') {
            e.preventDefault();

            let input = e.target;
            let value = input.value.trim();

            if (value === '') return;

            // Create tag
            let tag = document.createElement('span');
            tag.className = 'tag';

            // Tag content + remove button
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTagLanguage(this)">×</span>';

            document.getElementById(wrapId).insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'languages[]';
            hidden.value = value;

            // link hidden input with tag
            tag.setAttribute('data-value', value);
            tag.hiddenInput = hidden;

            document.getElementById('language-hidden').appendChild(hidden);

            input.value = '';
        }
    }

    function removeTagLanguage(el) {
        let tag = el.closest('.tag');

        // remove hidden input also
        if (tag.hiddenInput) {
            tag.hiddenInput.remove();
        }

        tag.remove();
    }

    document.addEventListener("DOMContentLoaded", function () {

        let existingLangs = `{{ $languageList }}`; // "English,Bangla,Hindi"

        if (!existingLangs) return;

        let wrap = document.getElementById('p1-lang');
        let hiddenWrap = document.getElementById('language-hidden');
        let input = wrap.querySelector('.tag-input');

        existingLangs.split(',').forEach(lang => {

            let value = lang.trim();
            if (value === '') return;

            // Create tag
            let tag = document.createElement('span');
            tag.className = 'tag';
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTagLanguage(this)">×</span>';

            wrap.insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'languages[]';
            hidden.value = value;

            tag.hiddenInput = hidden;

            hiddenWrap.appendChild(hidden);
        });

    });

    function syncTagsPlaceholder(wrap) {
        if (!wrap) return;
        let input = wrap.querySelector('.tag-input');
        if (!input) return;

        if (!input.dataset.placeholder) {
            input.dataset.placeholder = input.getAttribute('placeholder') || 'e.g. AI, Leadership, Design…';
        }

        let hasTags = wrap.querySelectorAll('.tag').length > 0;
        let hasValue = (input.value || '').trim().length > 0;

        if (hasTags || hasValue) {
            wrap.classList.add('has-value');
            input.removeAttribute('placeholder');
        } else {
            wrap.classList.remove('has-value');
            input.setAttribute('placeholder', input.dataset.placeholder);
        }
    }

    function addTags(e, wrapId) {
        if (e.key === 'Enter') {
            e.preventDefault();

            let input = e.target;
            let value = input.value.trim();

            if (value === '') return;

            // Create tag
            let tag = document.createElement('span');
            tag.className = 'tag';

            // Tag content + remove button
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTags(this)">×</span>';

            let wrap = document.getElementById(wrapId);
            wrap.insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'tags[]';
            hidden.value = value;

            // link hidden input with tag
            tag.setAttribute('data-value', value);
            tag.hiddenInput = hidden;

            document.getElementById('tags-hidden').appendChild(hidden);

            input.value = '';
            syncTagsPlaceholder(wrap);
        } else {
            syncTagsPlaceholder(document.getElementById(wrapId));
        }
    }

    document.addEventListener("DOMContentLoaded", function () {

        let existingTags = `{{ $tags }}`; // "AI,Leadership,Design"
        let wrap = document.getElementById('p1-tags');
        let input = wrap ? wrap.querySelector('.tag-input') : null;

        if (input) {
            input.addEventListener('input', function () {
                syncTagsPlaceholder(wrap);
            });
        }

        if (!existingTags) {
            syncTagsPlaceholder(wrap);
            return;
        }

        let hiddenWrap = document.getElementById('tags-hidden');

        existingTags.split(',').forEach(tagValue => {

            let value = tagValue.trim();
            if (value === '') return;

            // Create tag UI
            let tag = document.createElement('span');
            tag.className = 'tag';
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTags(this)">×</span>';

            wrap.insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'tags[]';
            hidden.value = value;

            tag.hiddenInput = hidden;

            hiddenWrap.appendChild(hidden);
        });

        syncTagsPlaceholder(wrap);
    });

    function removeTags(el) {
        let tag = el.closest('.tag');
        let wrap = tag ? tag.closest('.tag-input-wrap') : null;

        // remove hidden input also
        if (tag.hiddenInput) {
            tag.hiddenInput.remove();
        }

        tag.remove();
        syncTagsPlaceholder(wrap);
    }

    function addTagSkills(e, wrapId) {
        if (e.key === 'Enter') {
            e.preventDefault();

            let input = e.target;
            let value = input.value.trim();

            if (value === '') return;

            // Create tag
            let tag = document.createElement('span');
            tag.className = 'tag';

            // Tag content + remove button
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTag(this)">×</span>';

            document.getElementById(wrapId).insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'skills[]';
            hidden.value = value;

            // link hidden input with tag
            tag.setAttribute('data-value', value);
            tag.hiddenInput = hidden;

            document.getElementById('skills-hidden').appendChild(hidden);

            input.value = '';
        }
    }

    function removeTag(el) {
        let tag = el.closest('.tag');

        // remove hidden input also
        if (tag.hiddenInput) {
            tag.hiddenInput.remove();
        }

        tag.remove();
    }

    document.addEventListener("DOMContentLoaded", function () {

        let existingSkills = `{{ $skillList }}`; // e.g. "PHP,Laravel,Vue"

        if (!existingSkills) return;

        let wrap = document.getElementById('skills-wrap'); // <-- fixed ID
        let hiddenWrap = document.getElementById('skills-hidden');
        let input = wrap.querySelector('.tag-input');

        existingSkills.split(',').forEach(skill => {
            let value = skill.trim();
            if (value === '') return;

            // Create tag UI
            let tag = document.createElement('span');
            tag.className = 'tag';
            tag.innerHTML = value +
                ' <span class="tag-x" onclick="removeTag(this)">×</span>';

            wrap.insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'skills[]';
            hidden.value = value;

            tag.hiddenInput = hidden;
            hiddenWrap.appendChild(hidden);
        });

    });


    let learningData = @json($learningList);

    function addLearnItem(value = '') {
        const div = document.createElement('div');
        div.className = 'learn-item';

        div.innerHTML = `
            <i class="fi fi-rr-grip-dots-vertical learn-drag d-flex"></i>
            <input type="text" name="learning[]" value="${value}" placeholder="e.g. Understand the fundamentals of machine learning…"/>
            <i class="fi fi-rr-cross learn-del d-flex" onclick="this.closest('.learn-item').remove()"></i>
        `;

        document.getElementById('learn-list').appendChild(div);
    }

    document.addEventListener('DOMContentLoaded', function () {

        if (learningData && Object.keys(learningData).length > 0) {
            Object.values(learningData).forEach(function(item) {
                addLearnItem(item);
            });
        } else {
            // optional: add one empty field
            addLearnItem();
        }

    });

    let requirementData = @json($requirementList);

    function addReqItem(value = '', id = '') {
        const div = document.createElement('div');
        div.className = 'learn-item';

        div.innerHTML = `
            <input type="hidden" name="requirement_id[]" value="${id}">
            <i class="fi fi-rr-grip-dots-vertical learn-drag d-flex"></i>
            <input type="text" name="requirements[]" value="${value}" placeholder="e.g. Basic knowledge of Python programming…"/>
            <i class="fi fi-rr-cross learn-del d-flex" onclick="this.closest('.learn-item').remove()"></i>
        `;

        document.getElementById('req-list').appendChild(div);
    }

    document.addEventListener('DOMContentLoaded', function () {

        const reqList = document.getElementById('req-list');

        if (requirementData && Object.keys(requirementData).length > 0) {

            Object.entries(requirementData).forEach(function([id, value]) {
                addReqItem(value, id);
            });

            // Add 'open' class to acc-body and acc-header
            const accBody = reqList.closest('.acc-body');
            accBody.classList.add('open');

            const accHeader = accBody.previousElementSibling; // acc-header
            accHeader.classList.add('open');
            // accHeader.querySelector('.acc-toggle i').classList.replace('fi-rr-plus', 'fi-rr-minus');

        } else {
            addReqItem(); // optional empty field
        }

    });

    /* ─── Session breakdown ─── */
    let breakdownData = @json($sessionsBreakdownList);

    let bdCount = 0;

    function addBreakdownItem(
        session = '',
        from_hour = '', from_minute = '',
        to_hour = '', to_minute = '',
        description = '', id = ''
    ) {
        bdCount++;

        const div = document.createElement('div');
        div.className = 'entry-card';

        div.innerHTML = `
            <input type="hidden" name="session_id[]" value="${id}">
            <div class="entry-card-header">
                <span class="entry-card-title">Segment ${bdCount}</span>
                <div class="entry-remove" onclick="this.closest('.entry-card').remove()">
                    <i class="fi fi-rr-cross d-flex"></i>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="form-group col-md-6">
                    <label class="form-label">Topic / Title</label>
                    <input type="text" name="session_title[]" class="form-control" value="${session}"/>
                </div>

                <div class="form-group col-md-3">
                    <label class="form-label">From</label>
                    <div class="time-pair">
                        <input type="number" name="from_hour[]" class="form-control" value="${from_hour !== '' ? from_hour : ''}" placeholder="HH" min="0" max="23"/>
                        <input type="number" name="from_minute[]" class="form-control" value="${from_minute !== '' ? from_minute : ''}" placeholder="MM" min="0" max="59"/>
                    </div>
                </div>

                <div class="form-group col-md-3">
                    <label class="form-label">To</label>
                    <div class="time-pair">
                        <input type="number" name="to_hour[]" class="form-control" value="${to_hour !== '' ? to_hour : ''}" placeholder="HH" min="0" max="23"/>
                        <input type="number" name="to_minute[]" class="form-control" value="${to_minute !== '' ? to_minute : ''}" placeholder="MM" min="0" max="59"/>
                    </div>
                </div>
            </div>

            <textarea name="session_description[]" class="form-control">${description}</textarea>
        `;

        document.getElementById('breakdown-list').appendChild(div);
    }

    document.addEventListener('DOMContentLoaded', function () {

        const bdList = document.getElementById('breakdown-list');

        if (breakdownData && breakdownData.length > 0) {

            breakdownData.forEach(function(item) {

                let from_hour = '', from_minute = '';
                let to_hour = '', to_minute = '';

                //  start_time → From
                if (item.start_time) {
                    const f = item.start_time.split(':');

                    from_hour = f[0] ?? '';
                    from_minute = f[1] ?? '';
                }

                //  end_time → To
                if (item.end_time) {
                    const t = item.end_time.split(':');

                    to_hour = t[0] ?? '';
                    to_minute = t[1] ?? '';
                }

                addBreakdownItem(
                    item.session ?? '',
                    from_hour,
                    from_minute,
                    to_hour,
                    to_minute,
                    item.description ?? '',
                    item.id ?? ''
                );
            });
            // auto-open accordion

            const accBody = bdList.closest('.acc-body');
            if (accBody) {
                accBody.classList.add('open');
                const accHeader = accBody.previousElementSibling;
                if (accHeader) accHeader.classList.add('open');
            }

        } else {
            addBreakdownItem(); // optional empty field
        }

    });

    /* ─── Speakers ─── */

    let speakerData = @json($sessionsSpeakerList);

    let spkCount = 0;

    function addSpeaker(name = '', designation = '', university = '', email = '', bio = '', social_link = '', id = '', photo = '') {
        social_link = (social_link && social_link !== 'null') ? social_link : '';
        name = name ?? '';
        designation = designation ?? '';
        university = university ?? '';
        email = email ?? '';
        bio = bio ?? '';
        id = id ?? '';
        photo = photo ?? '';
        
        spkCount++;
        const div = document.createElement('div');
        div.className = 'entry-card';

        div.innerHTML = `
            <input type="hidden" name="speakers_id[]" value="${id}">
            <div class="entry-card-header">
                <span class="entry-card-title">Speaker ${spkCount}</span>
                <div class="entry-remove" onclick="this.closest('.entry-card').remove()">
                    <i class="fi fi-rr-cross d-flex"></i>
                </div>
            </div>
            <div class="speaker-form">
                <div class="speaker-avatar"
                    onclick="this.nextElementSibling.querySelector('input').click()"
                    style="cursor:pointer; margin-bottom:10px;">

                    <img src="${photo ? photo : ''}"
                        class="speaker-preview"
                        style="width:50px;height:50px;border-radius:50%;object-fit:cover;display:${photo ? 'block' : 'none'};">


                    <div class="upload-placeholder"
                        style="display:${photo ? 'none' : 'flex'};
                            flex-direction:column;
                            align-items:center;
                            justify-content:center;
                            font-size:10px;
                            line-height:1.1;
                            text-align:center;">

                        <i class="fi fi-rr-camera" style="font-size:16px;"></i>
                        <span>Upload</span>
                        <span>Photo</span>
                    </div>
                </div>

                <div class="d-none">
                    <input type="file" name="speakers_photo[]" accept="image/*"
                        onchange="previewSpeakerImage(this)">
                </div>
                <div class="speaker-fields">
                    <div class="row g-3">
                        <div class="form-group col-md-6">
                            <label class="form-label">Full Name <span class="req">*</span></label>
                            <input type="text" name="speakers_name[]" class="form-control" placeholder="Jane Smith" value="${name}"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Designation / Title</label>
                            <input type="text" name="speakers_designation[]" class="form-control" placeholder="e.g. Senior UX Designer" value="${designation}"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Organisation</label>
                            <input type="text" name="speakers_organisation[]" class="form-control" placeholder="Company or institution" value="${university}"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Email</label>
                            <input type="text" name="speakers_email[]" class="form-control" placeholder="speaker@example.com" value="${email}"/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-2">
                <div class="form-group col-md-12">
                    <label class="form-label">Bio <span class="hint">Optional · max 200 words</span></label>
                    <textarea name="speakers_bio[]" class="form-control" placeholder="Short professional bio…" rows="2">${bio}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label class="form-label">Social Links <span class="hint">Optional</span></label>
                    <div class="social-row">
                        <span class="social-prefix">LinkedIn</span>
                        <input type="url" name="speakers_social_link[]" class="form-control" placeholder="https://linkedin.com/in/…" value="${social_link}"/>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('speakers-list').appendChild(div);
        div.querySelector('input').focus();
    }

    // IMAGE PREVIEW
    function previewSpeakerImage(input) {
        const file = input.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            const card = input.closest('.entry-card');
            const img = card.querySelector('.speaker-preview');
            const placeholder = card.querySelector('.upload-placeholder');

            // show image
            img.src = e.target.result;
            img.style.display = 'block';

            // hide placeholder
            if (placeholder) placeholder.style.display = 'none';
        };

        reader.readAsDataURL(file);
    }

    // LOAD EXISTING DATA
    document.addEventListener('DOMContentLoaded', function () {
        const spkList = document.getElementById('speakers-list');
        if (speakerData && speakerData.length > 0) {
            speakerData.forEach(item => {
                addSpeaker(
                    item.name,
                    item.designation,
                    item.university,
                    item.email,
                    item.bio,
                    item.social_link,
                    item.id,
                    item.photo // AWS URL from DB
                );

             // open accordion automatically
            const accBody = spkList.closest('.acc-body');
            accBody.classList.add('open');
            const accHeader = accBody.previousElementSibling;
            accHeader.classList.add('open');
            // accHeader.querySelector('.acc-toggle i').classList.replace('fi-rr-plus', 'fi-rr-minus');
            });
        } else {
            addSpeaker();
        }
    });

    /* ─── Venue toggle ─── */

    document.addEventListener("DOMContentLoaded", function () {

        let selected = document.querySelector('input[name="session_format"]:checked');
        if (selected) {
            toggleVenueFields(selected.value);
        }

    });

    function toggleVenueFields(val) {
        const ip = val === 'in_person';
        document.getElementById('session-link-field').style.display = ip ? 'none' : '';
        document.getElementById('venue-col').classList.toggle('active', ip);
        document.getElementById('dates-col').style.gridColumn = ip ? 'auto' : '1 / -1';
        document.getElementById('dates-online').style.display   = ip ? 'none' : '';
        document.getElementById('dates-inperson').style.display = ip ? '' : 'none';
        toggleInputs('dates-online', !ip);
        toggleInputs('dates-inperson', ip);
    }

    function toggleInputs(containerId, enable) {
        document.querySelectorAll(`#${containerId} input, #${containerId} select`).forEach(el => {
            el.disabled = !enable;
        });
    }

    /* ─── Admission radio ─── */
    document.querySelectorAll('input[name="admission_type"]').forEach(r => {
        r.addEventListener('change', () => {
            const pf = document.getElementById('p1-price');
            const pc = document.getElementById('p1-currency');

            if (pf) pf.style.display = r.value === 'paid' ? '' : 'none';
            if (pc) pc.style.display = r.value === 'paid' ? '' : 'none';
        });
    });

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
                placeholder: 'Add a Description ...',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });

        });
    }

    initQuillEditors();


    // Start Function

    $(function(){
         // Member Bloodhound
        var memberBH = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                'first_name', 'last_name', 'email', 'membership_number'
            ),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-member/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        // Company Bloodhound
        var companyBH = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                'name','email'
            ),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-company/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        function initTypeahead(sourceType) {

            $('#typeahead').typeahead('destroy'); // VERY IMPORTANT

            let source = sourceType === 'company' ? companyBH : memberBH;

            $('#typeahead').typeahead(
                {
                    hint: true,
                    highlight: true,
                    minLength: 1
                },
                {
                    name: sourceType,
                    source: source,
                    display: function (item) {
                        if (sourceType === 'company') {
                            return item.name + ' (' + item.email + ')';
                        } else {
                            return item.first_name + ' ' + (item.last_name ?? '') + ' (' + item.email + ')';
                        }
                    },
                    limit: 10,
                    templates: {
                        suggestion: function (row) {

                            if (sourceType === 'company') {
                                return `
                                    <div class="text-left">
                                        ${row.name}
                                        <strong>(${row.email})</strong>
                                    </div>
                                `;
                            }

                            return `
                                <div class="text-left">
                                    ${row.first_name} ${row.last_name ?? ''}
                                    <strong>(${row.email})</strong>
                                </div>
                            `;
                        }
                    }
                }
            ).on('typeahead:selected', function (event, suggestion) {

                if (sourceType === 'company') {
                    $('#host_company_id').val(suggestion.id);
                    $('#host_member_id').val('');
                } else {
                    $('#host_member_id').val(suggestion.id);
                    $('#host_company_id').val('');
                }

                $('#typeahead').val(suggestion.email);
            });
        }

        $('.host_type_select').on('change', function () {
            let type = $(this).val();

            // clear fields
            $('#typeahead').val('');
            $('#host_member_id').val('');
            $('#host_company_id').val('');

            initTypeahead(type);
        });

        $(document).ready(function () {
            initTypeahead('member');
        });

        var event_id = "{{ $editCourse->id }}";
        fetch_sub_content(
            '#course_review_publish',
            "{!! route('admin.sub-content', ['name'=>'course_content_review_publish_section']) !!}" + "?event_id=" + event_id,
        );

        // $(".course_continue_to_review").on('click', function(e){
        //     e.preventDefault();
        //     var event_id = "{{ $editCourse->id }}";
        //     fetch_sub_content(
        //         '#course_review_publish',
        //         "{!! route('admin.sub-content', ['name'=>'course_content_review_publish_section']) !!}" + "?event_id=" + event_id,
        //     );

        //     goToPage(3);
        // })

        var baseUrl = "{{ url('/') }}";


        $(".course_continue_to_review").on('click', function(e){
            e.preventDefault();
            var event_id = "{{ $editCourse->id }}";

            let step = $(document.activeElement).data('step');
            $("#current_step").val(step);

            ajax_form($('.update_content_form'), function(form, res){

                // Load review content
                fetch_sub_content(
                    '#course_review_publish',
                    "{!! route('admin.sub-content', ['name'=>'course_content_review_publish_section']) !!}" + "?event_id=" + event_id,
                );

                goToPage(3);
            });

        })

        var baseUrl = "{{ url('/') }}";

        $('.update_content_form').on('submit', function(event){

            event.preventDefault();
            var self = $(this);

            let clickedBtn = $(document.activeElement);

            let action = clickedBtn.data('action');

            // fallback
            if (!action) {
                action = "{{ $editCourse->action_type }}" || 'draft';
            }

            // Continue হলে action change হবে না
            if (clickedBtn.hasClass('btn-continue')) {
                action = "{{ $editCourse->action_type }}";
            }

            $('#btn_action_type').val(action);

            let step = clickedBtn.data('step');
            $("#current_step").val(step);

            ajax_form(self, function(form, res){

                //  FIRST: Continue (no redirect ever)
                if(clickedBtn.hasClass('btn-continue')){
                    goToPage(step || 2);
                    return;
                }

                //  ONLY publish button triggers redirect
                if(action === 'publish'){
                    window.location.href = baseUrl + '/admin/manage-course';
                    return;
                }

                //  Draft বা others
                goToPage(3);
            });
        });
        // $('.update_content_form').on('submit', function(event){
        //     event.preventDefault();
        //     var self = $(this);
        //     let action = document.activeElement.value;
        //     $('#btn_action_type').val(action);
        //     ajax_form(self, function(form, res){
        //         if(res.action_type && res.action_type.trim().toLowerCase() === 'publish'){
        //             window.location.href = baseUrl + '/admin/manage-course';
        //         }
        //     });
        // });

    });
</script>
@endpush
