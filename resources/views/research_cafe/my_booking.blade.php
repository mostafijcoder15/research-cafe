@extends('research_cafe.layouts.master')
@push('title') My Booking @endpush
@push('css')
<style>
:root {
    --bg:            #edeaf4;
    --surface:       #ffffff;
    --surface-alt:   #f4f2fb;
    --navy:          #1e1b3a;
    --navy-mid:      #2d2a52;
    --primary:       #5b5bd6;
    --primary-light: #7c7ce8;
    --primary-soft:  #eaeaf9;
    --accent:        #c0392b;
    --accent-light:  #e04e3f;
    --accent-soft:   #fdecea;
    --text:          #1e1b3a;
    --text-muted:    #7a779a;
    --border:        #e0dcf2;
    --success:       #2e9e61;
    --success-soft:  #e4f7ee;
    --warning:       #c97a10;
    --warning-soft:  #fef4e4;
    --tag-bg:        #eaeaf9;
    --tag-color:     #4444aa;
    --radius:        12px;
    --radius-sm:     8px;
    --font:          'Assistant', sans-serif;
    --brand:         var(--navy);
    --brand-md:      var(--primary);
    --brand-lt:      var(--primary-soft);
    --brand-bdr:     #c8c8f0;
    --teal:          #1a8a7a;
    --teal-lt:       #e8f8f5;
    --teal-bdr:      #a8ddd5;
    --green:         var(--success);
    --green-lt:      var(--success-soft);
    --green-bdr:     #a8dfc4;
    --amber:         var(--warning);
    --amber-lt:      var(--warning-soft);
    --amber-bdr:     #f0d090;
    --purple:        #6d4dc8;
    --slate:         #5a5780;
    --course-c:      #e8521a;
    --course-lt:     #fdeee8;
    --course-bdr:    #f5b89a;
    --workshop-c:    #1a8a7a;
    --workshop-lt:   #e8f8f5;
    --workshop-bdr:  #a8ddd5;
    --event-c:       var(--primary);
    --event-lt:      var(--primary-soft);
    --event-bdr:     #c8c8f0;
    --border-md:     #ccc8e8;
    --muted:         #7a779a;
    --subtle:        #9a97b8;
}


/* ─────────────────────────────────────────
   TYPE LEGEND
───────────────────────────────────────── */
.booking-type {
	display: flex;
	align-items: center;
	gap: .6rem;
	margin-bottom: 1.2rem;
	flex-wrap: wrap;
}
.booking-type .type-label {
	font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.booking-type .type-chip {
	display: flex;
	align-items: center;
	gap: .5rem;
	font-size: 12px;
	font-weight: 600;
	padding: 4px 12px;
	border-radius: .375rem;
}
.booking-type .type-chip.event {
	background: var(--primary-soft);
	color: var(--primary);
	border: 1px solid #c8c8f0;
}
.booking-type .type-chip.workshop {
	background: var(--success-soft);
	color: var(--success);
	border: 1px solid #a8ddd5;
}
.booking-type .type-chip.course {
	background: var(--accent-soft);
	color: var(--accent);
	border: 1px solid #f5b89a;
}
.booking-type .type-chip i {
	font-size: 11px;
    top: 1px;
    position: relative;
}

/* ─────────────────────────────────────────
   NEXT-UP ALERT
───────────────────────────────────────── */
.next-alert {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 1.8rem;
	box-shadow: 0 4px 32px rgba(91, 91, 214, 0.12);
}
.next-alert .next-top {
	background: linear-gradient(90deg, #1e1b3a 0%, #2d2a60 50%, #3a3580 100%);
	padding: .55rem 1.5rem;
	display: flex;
	align-items: center;
	justify-content: space-between;
}
.next-alert .next-top span {
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 1.2px;
	color: rgba(255, 255, 255, .85);
	display: flex;
	align-items: center;
	gap: .5rem;
}
.next-alert .next-top span .live-dot {
	width: 7px;
	height: 7px;
	background: var(--success);
	border-radius: 50%;
	display: inline-block;
	animation: pulse 1.4s infinite;
}
.next-alert .next-top .countdown {
	font-size: 11px;
	color: rgba(255, 255, 255, .65);
	display: flex;
	align-items: center;
	gap: .6rem;
	font-weight: 600;
}
.next-alert .next-top .countdown .cd-unit {
	background: rgba(255, 255, 255, .14);
	border-radius: var(--radius-sm);
	padding: 2px 8px;
	font-weight: 700;
	color: #fff;
	font-size: .78rem;
}
@keyframes pulse {

	0%,
	100% {
		opacity: 1
	}

	50% {
		opacity: .35
	}
}
.next-alert .next-body {
	padding: 1.4rem 1.5rem;
	display: flex;
	align-items: center;
	gap: 1.5rem;
}
/* Format icon in NSA */
.next-alert .next-body .fmt-icon {
	width: 56px;
	height: 56px;
	border-radius: var(--radius);
	display: flex;
	align-items: center;
	justify-content: center;
	flex-direction: column;
	gap: 2px;
	flex-shrink: 0;
}
.next-alert .next-body .fmt-icon i {
	font-size: 22px;
}
.next-alert .next-body .fmt-icon small {
	font-size: .55rem;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
}
.next-alert .next-body .fmt-icon.fmt-icon--online {
	background: var(--primary-soft);
}
.next-alert .next-body .fmt-icon.fmt-icon--online i,
.next-alert .next-body .fmt-icon.fmt-icon--online small {
	color: var(--primary);
}
.next-alert .next-body .next-info {
	flex: 1;
}
/* NSA inline course tag */
.gen-badge.event {
    background: var(--primary-soft);
    color: var(--primary);
    border: 1px solid #c8c8f0;
}
.gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
    border: 1px solid #a8ddd5;
}
.gen-badge.course {
    background: var(--accent-soft);
    color: var(--accent);
    border: 1px solid #f5b89a;
}
/* Link reveal box */
.next-alert .next-body .next-info .link-reveal {
	display: flex;
	align-items: center;
	gap: .85rem;
	background: var(--success-soft);
	border: 1px solid var(--green-bdr);
	border-radius: var(--radius-sm);
	padding: .65rem 1rem;
}
.next-alert .next-body .next-info .link-reveal i {
	font-size: 17px;
	color: var(--success);
	flex-shrink: 0;
}
.next-alert .next-body .next-info .link-reveal .lr-label {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
	color: var(--success);
	margin-bottom: 2px;
}
.next-alert .next-body .next-info .link-reveal .lr-url {
	font-size: 13px;
	color: var(--primary);
	font-weight: 600;
	text-decoration: none;
}
.next-alert .next-body .next-info .link-reveal .lr-url:hover {
	text-decoration: underline;
}
.next-alert .next-body .next-actions {
	display: flex;
	flex-direction: column;
	gap: .6rem;
	flex-shrink: 0;
}

/* ─────────────────────────────────────────
   CONTROLS ROW
───────────────────────────────────────── */
.controls-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 1rem;
	margin-bottom: 1.4rem;
	flex-wrap: wrap;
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
	font-weight: 600;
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
}

/* ─────────────────────────────────────────
   BOOKING CARDS
───────────────────────────────────────── */
.booking-list {
	display: flex;
	flex-direction: column;
	gap: 18px;
}

.bk-card {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	transition: transform .2s, box-shadow .2s;
}

.bk-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 28px rgba(91, 91, 214, 0.12);
}

.bk-card.past {
	opacity: .82;
}

/* Date box */
.bk-date {
	text-align: center;
	flex-shrink: 0;
}

.date-box {
	border-radius: var(--radius-sm);
	padding: .6rem .5rem;
	border: 1px solid;
	min-width: 58px;
}

.date-box .dy {
	font-family: var(--font);
	font-size: 22px;
	font-weight: 800;
	line-height: 1;
}

.date-box .mo {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
}

.date-box .yr {
	font-size: 10px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 600;
}

/* Date box colour variants */
.date-box--course {
	background: var(--course-lt);
	border-color: var(--course-bdr);
}

.date-box--course .dy,
.date-box--course .mo {
	color: var(--course-c);
}

.date-box--workshop {
	background: var(--workshop-lt);
	border-color: var(--workshop-bdr);
}

.date-box--workshop .dy,
.date-box--workshop .mo {
	color: var(--workshop-c);
}

.date-box--event {
	background: var(--event-lt);
	border-color: var(--event-bdr);
}

.date-box--event .dy,
.date-box--event .mo {
	color: var(--event-c);
}

.date-box--past {
	background: var(--surface-alt);
	border-color: var(--border);
}

.date-box--past .dy,
.date-box--past .mo {
	color: var(--text-muted);
}

.bk-time {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: .4rem;
	font-weight: 600;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: .2rem;
}

.bk-time i {
	font-size: 10px;
}

/* Tags */
.bk-top-row {
	display: flex;
	align-items: center;
	gap: .5rem;
	margin-bottom: .5rem;
	flex-wrap: wrap;
}


.fmt-tag {
	display: flex;
	align-items: center;
	gap: .3rem;
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .07em;
	padding: 4px 12px;
	border-radius: 20px;
}

.fmt-tag.online {
	background: var(--primary-soft);
	color: var(--primary);
	border: 1px solid #c8c8f0;
}

.fmt-tag.inperson {
	background: var(--teal-lt);
	color: var(--teal);
	border: 1px solid var(--teal-bdr);
}

.fmt-tag i {
	font-size: 10px;
}


/* Card body */
.bk-title {
	font-family: var(--font);
	font-size: 15px;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: .32rem;
	line-height: 1.3;
}

.bk-host-row {
	display: flex;
	align-items: center;
	gap: .5rem;
	margin-bottom: .7rem;
}

/* Avatar colour variants */
.av {
	width: 24px;
	height: 24px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: .62rem;
	font-weight: 800;
	color: #fff;
	flex-shrink: 0;
}

.av--purple {
	background: #7c3aed;
}

.av--teal {
	background: var(--teal);
}

.av--warning {
	background: var(--warning);
}

.av--primary {
	background: var(--primary);
}

.av--success {
	background: var(--success);
}

.bk-host-row span {
	font-size: 13px;
	color: var(--text-muted);
	font-weight: 500;
}

.bk-host-row strong {
	color: var(--navy);
	font-weight: 700;
}

.bk-details {
	display: flex;
	flex-wrap: wrap;
	gap: .85rem;
}

.detail {
	display: flex;
	align-items: center;
	gap: .35rem;
	font-size: 13px;
	color: var(--text-muted);
	font-weight: 500;
}

.detail i {
	font-size: 12px;
}

/* Access box */
.access-box {
	margin-top: .85rem;
	padding: .7rem 1rem;
	border-radius: var(--radius-sm);
	display: flex;
	align-items: center;
	gap: .8rem;
}

.access-box.live {
	background: var(--success-soft);
	border: 1px solid var(--green-bdr);
}

.access-box.locked {
	background: var(--surface-alt);
	border: 1px dashed var(--border);
}

.access-box.venue-live {
	background: var(--teal-lt);
	border: 1px solid var(--teal-bdr);
}

.access-box i {
	font-size: 17px;
	flex-shrink: 0;
}

.access-box--icon-live {
	color: var(--success);
}

.access-box--icon-locked {
	color: var(--text-muted);
}

.ab-label {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1px;
	margin-bottom: 2px;
	color: var(--success);
}

.ab-val {
	font-size: 13px;
	font-weight: 600;
	color: var(--navy);
}

.ab-val a {
	color: var(--primary);
	text-decoration: none;
}

.ab-sub {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 500;
}

.ab-lock-label {
	font-size: 13px;
	color: var(--text-muted);
	font-weight: 500;
}

/* Card right / actions */
.bk-actions {
	display: flex;
	flex-direction: column;
	gap: .55rem;
	align-items: flex-end;
	flex-shrink: 0;
}

.paid-badge {
	text-align: right;
	margin-bottom: .2rem;
}

.paid-badge .amount {
	font-size: 13px;
	color: var(--success);
	font-weight: 700;
	display: flex;
	align-items: center;
	gap: .3rem;
}

.paid-badge .amount i {
	font-size: 12px;
}

.paid-badge .lbl {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 600;
}


/* ─────────────────────────────────────────
   SIDEBAR
───────────────────────────────────────── */
.side-card {
	background: var(--surface);
	border-radius: var(--radius);
	overflow: hidden;
	margin-bottom: 18px;
}

.side-card-hdr {
	padding: 1rem 1.2rem .8rem;
	border-bottom: 1px solid var(--border);
	display: flex;
	align-items: center;
	justify-content: space-between;
}

.side-card-hdr h3 {
	font-size: 12px !important;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--navy);
	display: flex;
	align-items: center;
	gap: 10px;
	margin-bottom: 0;
}

.side-card-hdr h3::before {
	content: '';
	width: 3px;
	height: 16px;
	background: var(--accent);
	border-radius: 2px;
	display: block;
}

.side-card-hdr a {
	font-size: 11px;
	color: var(--primary);
	text-decoration: none;
	font-weight: 700;
}

.side-card-hdr a:hover {
	text-decoration: underline;
}

/* Type summary */
.type-summary {
	padding: .85rem 1.2rem;
}

.ts-item {
	background: var(--surface-alt);
	border-radius: var(--radius-sm);
	padding: .6rem .7rem;
	text-align: center;
	border: 1px solid var(--border);
}

.ts-n {
	font-family: var(--font);
	font-size: 16px;
	font-weight: 800;
	line-height: 1;
}

.ts-l {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
	margin-top: 3px;
}

.ts-item--course .ts-n,
.ts-item--course .ts-l {
	color: var(--course-c);
}

.ts-item--workshop .ts-n,
.ts-item--workshop .ts-l {
	color: var(--workshop-c);
}

.ts-item--event .ts-n,
.ts-item--event .ts-l {
	color: var(--event-c);
}

/* Mini calendar */
.mini-cal {
	padding: 1rem 1.2rem;
}

.cal-nav {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: .8rem;
}

.cal-nav h4 {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: 0;
}

.cal-nav button {
	background: none;
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	width: 26px;
	height: 26px;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--text-muted);
	transition: all .15s;
}

.cal-nav button:hover {
	border-color: var(--primary);
	color: var(--primary);
}

.cal-nav button i {
	font-size: 11px;
}

.cal-grid {
	display: grid;
	grid-template-columns: repeat(7, 1fr);
	gap: 2px;
}

.cal-dn {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	color: var(--text-muted);
	text-align: center;
	padding: 2px 0;
	letter-spacing: .8px;
}

.cal-d {
	font-size: 13px;
	color: var(--text-muted);
	text-align: center;
	padding: 5px 2px;
	border-radius: 6px;
	cursor: pointer;
	transition: background .15s;
	position: relative;
	font-weight: 500;
}

.cal-d:hover {
	background: var(--primary-soft);
	color: var(--primary);
}

.cal-d.today {
	background: var(--primary);
	color: #fff;
	font-weight: 800;
}

.cal-d.has-bk {
	color: var(--navy);
	font-weight: 700;
}

.cal-d.has-bk::after {
	content: '';
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translateX(-50%);
	width: 4px;
	height: 4px;
	border-radius: 50%;
	background: var(--accent);
}

.cal-d.other {
	color: var(--text-muted);
	opacity: .5;
}

/* Booking references list */
.ref-items {
	padding: .5rem .6rem .7rem;
}

.ref-item {
	display: flex;
	align-items: center;
	gap: .8rem;
	padding: .55rem .7rem;
	border-radius: var(--radius-sm);
	transition: background .15s;
}

.ref-item:hover {
	background: var(--surface-alt);
}

.ref-item--past {
	opacity: .6;
}

.ref-dot {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	flex-shrink: 0;
}

.ref-dot--green {
	background: var(--green);
}

.ref-dot--teal {
	background: var(--teal);
}

.ref-dot--amber {
	background: var(--amber);
}

.ref-dot--primary {
	background: var(--primary);
}

.ref-dot--slate {
	background: var(--slate);
}

.ref-info h4 {
	font-size: 13px !important;
	font-weight: 700;
	color: var(--navy);
	margin-bottom: 0;
}

.ref-info p {
	font-size: 11px;
	color: var(--text-muted);
	margin-top: 1px;
	font-weight: 500;
	margin-bottom: 0;
}

.ref-code {
	margin-left: auto;
	font-size: 11px;
	font-family: monospace;
	background: var(--surface-alt);
	border: 1px solid var(--border);
	border-radius: 6px;
	padding: 2px 7px;
	color: var(--text-muted);
	flex-shrink: 0;
	font-weight: 600;
}

/* Payment summary */
.pay-summary {
	padding: .8rem 1.2rem 1rem;
}

.pay-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: .42rem 0;
	border-bottom: 1px solid var(--border);
}

.pay-row:last-of-type {
	border-bottom: none;
}

.pay-row .pr-left {
	display: flex;
	align-items: center;
	gap: .5rem;
}

.pr-type {
	font-size: 10px;
	font-weight: 800;
	text-transform: uppercase;
	padding: 1px 6px;
	border-radius: 4px;
	flex-shrink: 0;
	letter-spacing: .6px;
}

.pr-type.course {
	background: var(--course-lt);
	color: var(--course-c);
}

.pr-type.workshop {
	background: var(--workshop-lt);
	color: var(--workshop-c);
}

.pr-type.event {
	background: var(--event-lt);
	color: var(--event-c);
}

.pay-row span {
	font-size: 13px;
	color: var(--text-muted);
	font-weight: 500;
}

.pay-row strong {
	font-size: 13px;
	font-weight: 700;
	color: var(--navy);
}

.pay-total {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: .55rem .8rem;
	background: var(--accent-soft);
	border: 1px solid rgba(192, 57, 43, 0.15);
	border-radius: var(--radius-sm);
	margin-top: .6rem;
}

.pay-total span {
	font-size: 13px;
	font-weight: 700;
	color: var(--accent);
}


/* ─────────────────────────────────────────
   ANIMATIONS
───────────────────────────────────────── */
@keyframes fadeUp {
	from {
		opacity: 0;
		transform: translateY(14px)
	}

	to {
		opacity: 1;
		transform: translateY(0)
	}
}

.bk-card:nth-child(1) {
	animation: fadeUp .5s .18s ease both
}

.bk-card:nth-child(2) {
	animation: fadeUp .5s .24s ease both
}

.bk-card:nth-child(3) {
	animation: fadeUp .5s .30s ease both
}

.bk-card:nth-child(4) {
	animation: fadeUp .5s .36s ease both
}

.bk-card:nth-child(5) {
	animation: fadeUp .5s .42s ease both
}

.bk-card:nth-child(6) {
	animation: fadeUp .5s .48s ease both
}

/* Entry Pass button on booking cards */
.btn-pass {
	display: flex;
	align-items: center;
	gap: .35rem;
	background: var(--teal-lt);
	color: var(--teal);
	border: 1.5px solid var(--teal-bdr);
	border-radius: 6px;
	padding: 5px 14px;
	font-size: 12px;
	font-weight: 700;
	cursor: pointer;
	font-family: var(--font);
	transition: all .18s;
	white-space: nowrap;
}

.btn-pass:hover {
	background: var(--teal);
	color: #fff;
	border-color: var(--teal);
}

.btn-pass i {
	font-size: 11px;
}

.btn-pass.past-pass {
	background: var(--surface-alt);
	color: var(--text-muted);
	border-color: var(--border);
}

.btn-pass.past-pass:hover {
	background: var(--surface-alt);
	color: var(--text-muted);
	cursor: default;
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
				<!-- ── Hero Banner ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Courses · Workshops · Events</div>
                                <h1>My <em>Bookings</em></h1>
                                <p class="hero-sub">All your confirmed and paid bookings in one place. Your session link or venue address will appear directly in your booking confirmation 2 hours before each booking begins.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">4</div>
                                        <div class="stat-label">Upcoming</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">7</div>
                                        <div class="stat-label">Attended</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">11</div>
                                        <div class="stat-label">Total<br>Bookings</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">£330</div>
                                        <div class="stat-label">Total Paid</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- Type legend -->
                <div class="booking-type">
                    <span class="type-label">Booking types:</span>
                    <span class="type-chip event"><i class="fi fi-rr-calendar"></i>Event</span>
                    <span class="type-chip workshop"><i class="fi fi-rr-tools"></i>Workshop</span>
                    <span class="type-chip course"><i class="fi fi-rr-book-alt"></i>Course</span>
                </div>
                <!-- NEXT-UP ALERT -->
                <div class="next-alert">
                    <div class="next-top">
                        <span><span class="live-dot"></span> Your next booking starts soon — access details are now live</span>
                        <div class="countdown">Starts in: <span class="cd-unit" id="cdH">01</span>h <span class="cd-unit" id="cdM">47</span>m <span class="cd-unit" id="cdS">22</span>s</div>
                    </div>
                    <div class="next-body">
                        <div class="fmt-icon fmt-icon--online">
                            <i class="fi fi-rr-wifi"></i>
                            <small>Online</small>
                        </div>
                        <div class="next-info">
                            <div class="bold-line">Advanced Qualitative Research: Grounded Theory &amp; Narrative Analysis <span class="gen-badge course ms-2">COURSE</span></div>
                            <div class="icon-text mb-2">
                                <div class="item"><i class="fi fi-rr-calendar"></i><strong>Sunday, 1 March 2026</strong></div>
                                <div class="item"><i class="fi fi-rr-clock"></i><strong>14:00 – 17:00 GMT</strong></div>
                                <div class="item"><i class="fi fi-rr-user"></i>Prof. Amara Nwosu</div>
                                <div class="item"><i class="fi fi-rr-book-alt"></i>Ref: <strong>RC-2026-0301-A</strong></div>
                            </div>
                            <div class="link-reveal">
                                <i class="fi fi-rr-video-camera"></i>
                                <div>
                                <div class="lr-label">🔓 Meeting Link — Now Active</div>
                                <a class="lr-url" href="#">https://meet.google.com/rc-qual-2026</a>
                                </div>
                                <button class="btn-rc-light-sm">Copy Link</button>
                            </div>
                        </div>
                        <div class="next-actions">
                            <button class="btn-rc btn-rc-primary"><i class="fi fi-rr-video-camera"></i>Join Now</button>
                            <button class="btn-rc-light">Confirmation</button>
                        </div>
                    </div>
                </div>
                <!-- MAIN LAYOUT -->
                <div class="row g-4 align-items-start">
                    <!-- Main column -->
                    <div class="col-12 col-lg-8 col-xl-9">
                        <!-- Controls -->
                        <div class="controls-row">
                            <div class="tabs">
                                <button class="tab active">All Bookings <span class="cnt">11</span></button>
                                <button class="tab">Upcoming <span class="cnt">4</span></button>
                                <button class="tab">Past <span class="cnt">7</span></button>
                            </div>
                            <div class="filter-row toolbar">
                                <select class="filter-select">
									<option>All Types</option>
									<option>Course</option>
									<option>Workshop</option>
									<option>Event</option>
                                </select>
                                <select class="filter-select">
									<option>All Formats</option>
									<option>Online</option>
									<option>In-Person</option>
                                </select>
                                <div class="search-wrap">
									<i class="fi fi-rr-search"></i>
									<input class="search-input" type="text" placeholder="Search bookings…">
                                </div>
                            </div>
                        </div>
                        <!-- BOOKING CARDS -->
                        <div class="booking-list">
                            <!-- 1 | COURSE · Online · Link LIVE -->
                            <div class="rc-card">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--course">
                                            <div class="dy">01</div>
                                            <div class="mo">Mar</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>14:00–17:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="gen-badge course">Course</span>
                                            <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                                            <span class="gen-bdg-bold">RC-2026-0301-A</span>
                                        </div>
                                        <div class="bk-title">Advanced Qualitative Research: Grounded Theory &amp; Narrative Analysis</div>
                                        <div class="bk-host-row">
                                            <div class="av av--purple">AN</div>
                                            <span>Led by <strong>Prof. Amara Nwosu</strong> &nbsp;·&nbsp; Dept. of Social Science Research</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-clock"></i>3 hours</div>
                                            <div class="detail"><i class="fi fi-rr-wifi"></i>Online</div>
                                            <div class="detail"><i class="fi fi-rr-book-alt"></i>Expert level</div>
                                        </div>
                                        <div class="access-box live">
                                            <i class="fi fi-rr-video-camera access-box--icon-live"></i>
                                            <div>
                                            <div class="ab-label">🔓 Meeting Link — Active Now</div>
                                            <div class="ab-val"><a href="#">https://meet.google.com/rc-qual-2026</a></div>
                                            </div>
                                            <button class="copy-btn">Copy</button>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£85.00 Paid</div>
                                            <div class="lbl">Admission fee</div>
                                        </div>
                                        <button class="btn-primary-rc btn-primary-rc--sm"><i class="fi fi-rr-video-camera"></i>Join Now</button>
                                        <button class="btn-ghost" onclick="openModal(0)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- 2 | WORKSHOP · In-Person · Venue Locked -->
                            <div class="bk-card">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--workshop">
                                            <div class="dy">08</div>
                                            <div class="mo">Mar</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>10:00–13:30</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="type-tag workshop">Workshop</span>
                                            <span class="status-tag confirmed">✓ Confirmed &amp; Paid</span>
                                            <span class="ref-tag">RC-2026-0308-B</span>
                                        </div>
                                        <div class="bk-title">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
                                        <div class="bk-host-row">
                                            <div class="av av--teal">LM</div>
                                            <span>Led by <strong>Dr. Leon Marchetti</strong> &nbsp;·&nbsp; Centre for Academic Communication</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                                            <div class="detail"><i class="fi fi-rr-marker"></i>In-Person</div>
                                            <div class="detail"><i class="fi fi-rr-tools"></i>Hands-on</div>
                                        </div>
                                        <div class="access-box locked">
                                            <i class="fi fi-rr-lock access-box--icon-locked"></i>
                                            <div>
                                            <div class="ab-lock-label">📍 Venue address will appear here 2 hours before the workshop</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£65.00 Paid</div>
                                            <div class="lbl">Admission fee</div>
                                        </div>
                                        <button class="btn-pass" onclick="openPass(1)"><i class="fi fi-rr-ticket"></i>Entry Pass</button>
                                        <button class="btn-ghost" onclick="openModal(1)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- 3 | EVENT · Online · Link Locked -->
                            <div class="bk-card">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--event">
                                            <div class="dy">14</div>
                                            <div class="mo">Mar</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>18:00–20:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="type-tag event">Event</span>
                                            <span class="status-tag confirmed">✓ Confirmed &amp; Paid</span>
                                            <span class="ref-tag">RC-2026-0314-C</span>
                                        </div>
                                        <div class="bk-title">Keynote Lecture Series: The Future of AI in Research — Ethics, Applications &amp; Governance</div>
                                        <div class="bk-host-row">
                                            <div class="av av--warning">SO</div>
                                            <span>Presented by <strong>Prof. Sarah O'Brien</strong> &nbsp;·&nbsp; Research Café Annual Keynote Series</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-clock"></i>2 hours</div>
                                            <div class="detail"><i class="fi fi-rr-wifi"></i>Online</div>
                                            <div class="detail"><i class="fi fi-rr-star"></i>Keynote &amp; Q&amp;A</div>
                                        </div>
                                        <div class="access-box locked">
                                            <i class="fi fi-rr-lock access-box--icon-locked"></i>
                                            <div>
                                            <div class="ab-lock-label">🔗 Meeting link will appear here 2 hours before the event</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£25.00 Paid</div>
                                            <div class="lbl">Event ticket</div>
                                        </div>
                                        <button class="btn-ghost" onclick="openModal(2)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- 4 | COURSE · In-Person · Venue Locked -->
                            <div class="bk-card">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--course">
                                            <div class="dy">22</div>
                                            <div class="mo">Mar</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>09:30–13:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="type-tag course">Course</span>
                                            <span class="status-tag confirmed">✓ Confirmed &amp; Paid</span>
                                            <span class="ref-tag">RC-2026-0322-D</span>
                                        </div>
                                        <div class="bk-title">Systematic Review &amp; Meta-Analysis: A Practitioner's Workshop</div>
                                        <div class="bk-host-row">
                                            <div class="av av--teal">RH</div>
                                            <span>Led by <strong>Dr. Rania Hassan</strong> &nbsp;·&nbsp; Evidence Synthesis Research Unit</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                                            <div class="detail"><i class="fi fi-rr-marker"></i>In-Person</div>
                                            <div class="detail"><i class="fi fi-rr-book-alt"></i>Expert level</div>
                                        </div>
                                        <div class="access-box locked">
                                            <i class="fi fi-rr-lock access-box--icon-locked"></i>
                                            <div>
                                            <div class="ab-lock-label">📍 Venue address will appear here 2 hours before the session</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£120.00 Paid</div>
                                            <div class="lbl">Admission fee</div>
                                        </div>
                                        <button class="btn-pass" onclick="openPass(3)"><i class="fi fi-rr-ticket"></i>Entry Pass</button>
                                        <button class="btn-ghost" onclick="openModal(3)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- 5 | WORKSHOP · Online · Link Locked -->
                            <div class="bk-card">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--workshop">
                                            <div class="dy">29</div>
                                            <div class="mo">Mar</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>15:00–18:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="type-tag workshop">Workshop</span>
                                            <span class="status-tag confirmed">✓ Confirmed &amp; Paid</span>
                                            <span class="ref-tag">RC-2026-0329-E</span>
                                        </div>
                                        <div class="bk-title">Data Visualisation Bootcamp: From Raw Data to Compelling Research Narratives</div>
                                        <div class="bk-host-row">
                                            <div class="av av--primary">JT</div>
                                            <span>Led by <strong>Prof. James Thornton</strong> &nbsp;·&nbsp; Biomedical Data Science Institute</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-clock"></i>3 hours</div>
                                            <div class="detail"><i class="fi fi-rr-wifi"></i>Online</div>
                                            <div class="detail"><i class="fi fi-rr-tools"></i>Hands-on</div>
                                        </div>
                                        <div class="access-box locked">
                                            <i class="fi fi-rr-lock access-box--icon-locked"></i>
                                            <div>
                                            <div class="ab-lock-label">🔗 Meeting link will appear here 2 hours before the workshop</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£55.00 Paid</div>
                                            <div class="lbl">Admission fee</div>
                                        </div>
                                        <button class="btn-ghost" onclick="openModal(4)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- 6 | EVENT · In-Person · Past / Attended -->
                            <div class="bk-card past">
                                <div class="p-3">
                                <div class="row g-3 align-items-start">
                                    <div class="col-auto bk-date">
                                        <div class="date-box date-box--past">
                                            <div class="dy">20</div>
                                            <div class="mo">Feb</div>
                                            <div class="yr">2026</div>
                                        </div>
                                        <div class="bk-time"><i class="fi fi-rr-clock"></i>10:00–16:00</div>
                                    </div>
                                    <div class="col card-info">
                                        <div class="bk-top-row">
                                            <span class="type-tag event">Event</span>
                                            <span class="status-tag attended">✓ Attended</span>
                                            <span class="ref-tag">RC-2026-0220-G</span>
                                        </div>
                                        <div class="bk-title">Research Ethics in the Digital Age: Annual Colloquium</div>
                                        <div class="bk-host-row">
                                            <div class="av av--success">RC</div>
                                            <span>Hosted by <strong>Research Café</strong> &nbsp;·&nbsp; Imperial College London, Great Hall</span>
                                        </div>
                                        <div class="bk-details">
                                            <div class="detail"><i class="fi fi-rr-marker"></i>Imperial College London, Great Hall</div>
                                            <div class="detail"><i class="fi fi-rr-clock"></i>6 hours</div>
                                            <div class="detail"><i class="fi fi-rr-marker"></i>In-Person</div>
                                        </div>
                                    </div>
                                    <div class="col-auto bk-actions">
                                        <div class="paid-badge">
                                            <div class="amount"><i class="fi fi-rr-check"></i>£35.00 Paid</div>
                                        </div>
                                        <button class="btn-pass past-pass" onclick="openPass(5)"><i class="fi fi-rr-ticket"></i>Entry Pass</button>
                                        <button class="btn-sm-rc"><i class="fi fi-rr-diploma"></i>Certificate</button>
                                        <button class="btn-ghost" onclick="openModal(5)">Confirmation</button>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <!-- /booking-list -->
                    </div>
                    <!-- /main col -->
                    <!-- Sidebar -->
                    <div class="col-12 col-lg-4 col-xl-3">
                        <!-- Type summary -->
                        <div class="side-card">
                            <div class="side-card-hdr">
                                <h3>Bookings by Type</h3>
                            </div>
                            <div class="type-summary">
                                <div class="row g-2 px-3 py-3">
                                <div class="col-4">
                                    <div class="ts-item ts-item--course">
                                        <div class="ts-n">4</div>
                                        <div class="ts-l">Courses</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="ts-item ts-item--workshop">
                                        <div class="ts-n">3</div>
                                        <div class="ts-l">Workshops</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="ts-item ts-item--event">
                                        <div class="ts-n">4</div>
                                        <div class="ts-l">Events</div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <!-- Mini Calendar -->
                        <div class="side-card">
                            <div class="side-card-hdr">
                                <h3>Booking Calendar</h3>
                                <a href="#">Full View</a>
                            </div>
                            <div class="mini-cal">
                                <div class="cal-nav">
                                <button><i class="fi fi-rr-angle-small-left"></i></button>
                                <h4>March 2026</h4>
                                <button><i class="fi fi-rr-angle-small-right"></i></button>
                                </div>
                                <div class="cal-grid">
                                <div class="cal-dn">M</div>
                                <div class="cal-dn">T</div>
                                <div class="cal-dn">W</div>
                                <div class="cal-dn">T</div>
                                <div class="cal-dn">F</div>
                                <div class="cal-dn">S</div>
                                <div class="cal-dn">S</div>
                                <div class="cal-d other">23</div>
                                <div class="cal-d other">24</div>
                                <div class="cal-d other">25</div>
                                <div class="cal-d other">26</div>
                                <div class="cal-d other">27</div>
                                <div class="cal-d other">28</div>
                                <div class="cal-d has-bk today">1</div>
                                <div class="cal-d">2</div>
                                <div class="cal-d">3</div>
                                <div class="cal-d">4</div>
                                <div class="cal-d">5</div>
                                <div class="cal-d">6</div>
                                <div class="cal-d">7</div>
                                <div class="cal-d has-bk">8</div>
                                <div class="cal-d">9</div>
                                <div class="cal-d">10</div>
                                <div class="cal-d">11</div>
                                <div class="cal-d">12</div>
                                <div class="cal-d">13</div>
                                <div class="cal-d has-bk">14</div>
                                <div class="cal-d">15</div>
                                <div class="cal-d">16</div>
                                <div class="cal-d">17</div>
                                <div class="cal-d">18</div>
                                <div class="cal-d">19</div>
                                <div class="cal-d">20</div>
                                <div class="cal-d">21</div>
                                <div class="cal-d has-bk">22</div>
                                <div class="cal-d">23</div>
                                <div class="cal-d">24</div>
                                <div class="cal-d">25</div>
                                <div class="cal-d">26</div>
                                <div class="cal-d">27</div>
                                <div class="cal-d">28</div>
                                <div class="cal-d has-bk">29</div>
                                <div class="cal-d">30</div>
                                <div class="cal-d">31</div>
                                </div>
                            </div>
                        </div>
                        <!-- Booking References -->
                        <div class="side-card">
                            <div class="side-card-hdr">
                                <h3>Booking References</h3>
                                <a href="#">All</a>
                            </div>
                            <div class="ref-items">
                                <div class="ref-item">
                                <div class="ref-dot ref-dot--green"></div>
                                <div class="ref-info">
                                    <h4>Qualitative Research — Mar 1</h4>
                                    <p>Course · Online · Link Active</p>
                                </div>
                                <span class="ref-code">0301-A</span>
                                </div>
                                <div class="ref-item">
                                <div class="ref-dot ref-dot--teal"></div>
                                <div class="ref-info">
                                    <h4>Writing Clinic — Mar 8</h4>
                                    <p>Workshop · In-Person · Confirmed</p>
                                </div>
                                <span class="ref-code">0308-B</span>
                                </div>
                                <div class="ref-item">
                                <div class="ref-dot ref-dot--amber"></div>
                                <div class="ref-info">
                                    <h4>AI Keynote — Mar 14</h4>
                                    <p>Event · Online · Confirmed</p>
                                </div>
                                <span class="ref-code">0314-C</span>
                                </div>
                                <div class="ref-item">
                                <div class="ref-dot ref-dot--teal"></div>
                                <div class="ref-info">
                                    <h4>Systematic Review — Mar 22</h4>
                                    <p>Course · In-Person · Confirmed</p>
                                </div>
                                <span class="ref-code">0322-D</span>
                                </div>
                                <div class="ref-item">
                                <div class="ref-dot ref-dot--primary"></div>
                                <div class="ref-info">
                                    <h4>Data Viz Bootcamp — Mar 29</h4>
                                    <p>Workshop · Online · Confirmed</p>
                                </div>
                                <span class="ref-code">0329-E</span>
                                </div>
                                <div class="ref-item ref-item--past">
                                <div class="ref-dot ref-dot--slate"></div>
                                <div class="ref-info">
                                    <h4>Ethics Colloquium — Feb 20</h4>
                                    <p>Event · In-Person · Attended</p>
                                </div>
                                <span class="ref-code">0220-G</span>
                                </div>
                            </div>
                        </div>
                        <!-- Payment Summary -->
                        <div class="side-card">
                            <div class="side-card-hdr">
                                <h3>Payment Summary</h3>
                                <a href="#">Receipts</a>
                            </div>
                            <div class="pay-summary">
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type course">Course</span><span>Qualitative Research</span></div>
                                <strong>£85.00</strong>
                                </div>
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type workshop">Workshop</span><span>Writing Clinic</span></div>
                                <strong>£65.00</strong>
                                </div>
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type event">Event</span><span>AI Keynote</span></div>
                                <strong>£25.00</strong>
                                </div>
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type course">Course</span><span>Systematic Review</span></div>
                                <strong>£120.00</strong>
                                </div>
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type workshop">Workshop</span><span>Data Viz Bootcamp</span></div>
                                <strong>£55.00</strong>
                                </div>
                                <div class="pay-row">
                                <div class="pr-left"><span class="pr-type event">Event</span><span>Ethics Colloquium</span></div>
                                <strong>£35.00</strong>
                                </div>
                                <div class="pay-total"><span>Total Paid</span><span>£385.00</span></div>
                            </div>
                        </div>
                    </div>
                    <!-- /sidebar -->
                </div>
                <!-- /main row -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
// Countdown
function tick() {
  let h = parseInt(document.getElementById('cdH').textContent);
  let m = parseInt(document.getElementById('cdM').textContent);
  let s = parseInt(document.getElementById('cdS').textContent);
  s--; if (s < 0) { s = 59; m--; }
  if (m < 0) { m = 59; h--; }
  if (h < 0) { h = 0; m = 0; s = 0; }
  document.getElementById('cdH').textContent = String(h).padStart(2,'0');
  document.getElementById('cdM').textContent = String(m).padStart(2,'0');
  document.getElementById('cdS').textContent = String(s).padStart(2,'0');
}
setInterval(tick, 1000);

// Tabs
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
  });
});

// Confirmation modal data
const bookings = [
  { ref: 'RC-2026-0301-A', title: 'Advanced Qualitative Research: Grounded Theory & Narrative Analysis', date: 'Sunday, 1 March 2026', time: '14:00 – 17:00 GMT', format: 'Online', amount: '£85.00', host: 'Prof. Amara Nwosu · Dept. of Social Science Research', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0308-B', title: 'Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals', date: 'Sunday, 8 March 2026', time: '10:00 – 13:30 GMT', format: 'In-Person', amount: '£65.00', host: 'Dr. Leon Marchetti · Centre for Academic Communication', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0314-C', title: 'Keynote Lecture Series: The Future of AI in Research — Ethics, Applications & Governance', date: 'Saturday, 14 March 2026', time: '18:00 – 20:00 GMT', format: 'Online', amount: '£25.00', host: "Prof. Sarah O'Brien · Research Café Annual Keynote Series", status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0322-D', title: "Systematic Review & Meta-Analysis: A Practitioner's Workshop", date: 'Sunday, 22 March 2026', time: '09:30 – 13:00 GMT', format: 'In-Person', amount: '£120.00', host: 'Dr. Rania Hassan · Evidence Synthesis Research Unit', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0329-E', title: 'Data Visualisation Bootcamp: From Raw Data to Compelling Research Narratives', date: 'Sunday, 29 March 2026', time: '15:00 – 18:00 GMT', format: 'Online', amount: '£55.00', host: 'Prof. James Thornton · Biomedical Data Science Institute', status: '✓ Confirmed & Paid', statusSub: 'Your place is secured. A confirmation was sent to your registered email.' },
  { ref: 'RC-2026-0220-G', title: 'Research Ethics in the Digital Age: Annual Colloquium', date: 'Friday, 20 February 2026', time: '10:00 – 16:00 GMT', format: 'In-Person', amount: '£35.00', host: 'Research Café · Imperial College London, Great Hall', status: '✓ Attended', statusSub: 'This booking has been completed. Thank you for attending.' }
];

let currentRef = '';

function openModal(index) {
  const b = bookings[index];
  currentRef = b.ref;
  document.getElementById('confModalTitle').textContent = b.title;
  document.getElementById('confRef').textContent = b.ref;
  document.getElementById('confSession').textContent = b.title;
  document.getElementById('confDate').textContent = b.date;
  document.getElementById('confTime').textContent = b.time;
  document.getElementById('confFormat').textContent = b.format;
  document.getElementById('confAmount').textContent = b.amount;
  document.getElementById('confHost').textContent = b.host;
  document.getElementById('confStatus').innerHTML = b.status;
  document.getElementById('confStatusSub').textContent = b.statusSub;

  const bar = document.querySelector('.conf-status-bar');
  if (b.status.includes('Attended')) {
    bar.style.background = 'var(--surface-alt)';
    bar.style.borderColor = 'var(--border)';
    bar.querySelectorAll('.conf-status-text, .conf-status-sub, .conf-status-dot').forEach(el => { el.style.color = 'var(--text-muted)'; });
    bar.querySelector('.conf-status-dot').style.background = 'var(--text-muted)';
    bar.querySelector('.conf-status-dot').style.animation = 'none';
  } else {
    bar.style.background = 'var(--success-soft)';
    bar.style.borderColor = 'var(--green-bdr)';
    bar.querySelectorAll('.conf-status-text, .conf-status-sub').forEach(el => { el.style.color = 'var(--success)'; });
    bar.querySelector('.conf-status-dot').style.background = 'var(--success)';
    bar.querySelector('.conf-status-dot').style.animation = 'pulse 2s infinite';
  }

  const copyBtn = document.getElementById('confRefCopy');
  copyBtn.textContent = 'Copy';
  copyBtn.classList.remove('copied');

  document.getElementById('confModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('confModal').classList.remove('open');
  document.body.style.overflow = '';
}

function copyRef() {
  navigator.clipboard.writeText(currentRef).catch(() => {});
  const btn = document.getElementById('confRefCopy');
  btn.textContent = 'Copied!';
  btn.classList.add('copied');
  setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2000);
}

function resendEmail() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Sent ✓';
  btn.style.color = 'var(--success)';
  btn.style.borderColor = 'var(--green-bdr)';
  btn.style.background = 'var(--success-soft)';
  setTimeout(() => { btn.innerHTML = orig; btn.style = ''; }, 2500);
}

function downloadPDF() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Preparing…';
  setTimeout(() => { btn.innerHTML = orig; }, 1800);
}

document.getElementById('confModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closePass(); } });

// Entry Pass
const passes = [
  null,
  { ref: 'RC-2026-0308-B', type: 'Workshop', title: 'Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals', date: 'Sunday, 8 March 2026', time: '10:00 – 13:30 GMT', venue: 'Centre for Academic Communication, London', host: 'Dr. Leon Marchetti', status: 'active' },
  null,
  { ref: 'RC-2026-0322-D', type: 'Course', title: "Systematic Review & Meta-Analysis: A Practitioner's Workshop", date: 'Sunday, 22 March 2026', time: '09:30 – 13:00 GMT', venue: 'Evidence Synthesis Research Unit, London', host: 'Dr. Rania Hassan', status: 'active' },
  null,
  { ref: 'RC-2026-0220-G', type: 'Event', title: 'Research Ethics in the Digital Age: Annual Colloquium', date: 'Friday, 20 February 2026', time: '10:00 – 16:00 GMT', venue: 'Imperial College London, Great Hall', host: 'Research Café', status: 'attended' }
];

let currentQR = null;

function openPass(index) {
  const p = passes[index];
  if (!p) return;

  document.getElementById('passEventName').textContent = p.title;
  document.getElementById('passDate').textContent = p.date;
  document.getElementById('passTime').textContent = p.time;
  document.getElementById('passVenue').textContent = p.venue;
  document.getElementById('passHost').textContent = p.host;
  document.getElementById('passRef').textContent = p.ref;
  document.getElementById('passTypeBadge').textContent = 'In-Person ' + p.type;

  const dot = document.getElementById('passDot');
  const pill = document.getElementById('passValidPill');
  const pillLabel = document.getElementById('passValidLabel');

  if (p.status === 'attended') {
    dot.style.background = '#94a3b8';
    dot.style.animation = 'none';
    pill.style.background = 'var(--surface-alt)';
    pill.style.color = 'var(--text-muted)';
    pill.style.borderColor = 'var(--border)';
    pillLabel.textContent = 'Event Attended';
  } else {
    dot.style.background = '#4ade80';
    dot.style.animation = 'pulse 1.8s infinite';
    pill.style.background = 'var(--success-soft)';
    pill.style.color = 'var(--success)';
    pill.style.borderColor = 'var(--green-bdr)';
    pillLabel.textContent = 'Valid for Entry';
  }

  const qrBox = document.getElementById('passQrBox');
  qrBox.innerHTML = '';
  const qrData = `RC-PASS|REF:${p.ref}|ATTENDEE:DEMO-STUDENT|MEM:26010001|${p.date}`;
  try {
    currentQR = new QRCode(qrBox, { text: qrData, width: 104, height: 104, colorDark: '#1e1b3a', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
  } catch(e) {
    qrBox.innerHTML = '<div style="font-size:9px;color:var(--text-muted);text-align:center;padding:8px;">QR unavailable</div>';
  }

  document.getElementById('passModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closePass() {
  document.getElementById('passModal').classList.remove('open');
  document.body.style.overflow = '';
  setTimeout(() => { document.getElementById('passQrBox').innerHTML = ''; currentQR = null; }, 300);
}

function downloadPass() {
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.textContent = 'Preparing…';
  setTimeout(() => { btn.innerHTML = orig; }, 1800);
}

document.getElementById('passModal').addEventListener('click', function(e) {
  if (e.target === this) closePass();
});
</script>
@endpush