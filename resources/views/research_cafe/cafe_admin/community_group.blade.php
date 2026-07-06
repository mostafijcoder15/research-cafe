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
        position: relative;
    }
    .post .btns{
        position: absolute;
        right: 16px;
        display: flex;
        top: 16px;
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
        position: relative;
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
    .post .comment-thread .comment-row .comment-av img{
        border-radius: 50%;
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
    .post .comment-thread .comment-row .comment-bubble .comment-author .light-text {
        font-weight: 400;
        font-size: 11px;
        margin-left: 4px;
    }
    .post .comment-thread .comment-row .comment-bubble .comment-text {
        font-size: 12.5px;
        line-height: 1.55;
    }
    .post .comment-thread .comment-row .btns {
        position: absolute;
        right: 8px;
        display: flex;
        top: 8px;
    }
    .post .comment-thread .comment-input-row {
        display: flex;
        gap: 8px;
        margin-top: 8px;
        position: relative;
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
    .post .comment-thread .comment-input-row .btn-outline {
        position: absolute;
        right: 0;
        border-radius: 20px;
        padding: 4px 16px;
        margin: 4px;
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
    .post.event .event-body .event-info .suitable {
        font-size: 13px;
        font-weight: 500;
    }
    .post.event .event-body .event-info .suitable span {
        color: #8886aa;
        margin-right: 4px;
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
    .member-list .flex-item {
        align-items: start;
    }
    .member-list .flex-item .left {
        margin-top: 4px;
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
    .flex-item .left img {
        border-radius: 8px;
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
    /* ════════════════════════════════════════════
    MANAGE EVENT
    ════════════════════════════════════════════ */
    /* ── Select 2 ── */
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
    /* ── Filter Bar ── */
    .manage-event .filter-bar {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .manage-event .filter-bar .filter-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        white-space: nowrap;
    }
    .manage-event .filter-bar .filter-chip {
        font-size: 12px;
        font-weight: 600;
        padding: 5px 14px;
        border-radius: 20px;
        border: 1.5px solid var(--border);
        background: transparent;
        color: var(--text-muted);
        cursor: pointer;
        transition: all .15s;
        white-space: nowrap;
        display: flex;
    }
    .manage-event .filter-bar .filter-chip:hover {
        color: #50519e;
        border-color: #b2acc9;
        background: #afaad659;
    }
    .manage-event .filter-bar .filter-chip.active {
        border-color: #b2acc9;
        background: #afaad659;
        color: #50519e;
    }
    .manage-event .filter-bar .filter-chip .fi{
        top: 1.5px;
        position: relative;
        margin-right: 6px;
        font-size: 12px;
    }
    .manage-event .filter-bar .filter-chip .filter-count-badge {
        background:#fff;
        border-radius:10px;
        padding:0 6px;
        margin-left:4px;
        color: #50519e;
    }
    .manage-event .filter-bar .filter-divider {
        width: 1px;
        height: 20px;
        background: var(--border);
        flex-shrink: 0;
    }
    .manage-event .filter-bar .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--surface-alt);
        border: 1.5px solid var(--border);
        border-radius: 8px;
        padding: 5px 12px;
        flex: 1;
        min-width: 180px;
        max-width: 260px;
        transition: border-color .15s;
    }
    .manage-event .filter-bar .search-box:focus-within {
        border-color: var(--primary);
    }
    .manage-event .filter-bar .search-box i {
        font-size: 13px;
        color: var(--text-muted);
    }
    .manage-event .filter-bar .search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-family: var(--font);
        font-size: 12px;
        font-weight: 500;
        color: var(--navy);
        width: 100%;
    }
    .manage-event .filter-bar .search-box input::placeholder {
        color: var(--text-muted);
    }
    /* ============================================================
    DATA CARD (table wrapper)
    ============================================================ */
    .data-card .card-header.card-header-events .card-header-title {
        color: var(--primary);
    }
    .data-card .card-header.card-header-events .card-header-title .fi {
        color: var(--primary);
    }
    .card-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    /* ── Type tabs ── */
    .manage-event .data-card .type-tabs {
        display: flex;
        gap: 4px;
    }
    .manage-event .data-card .type-tab {
        font-size: 12px;
        font-weight: 600;
        padding: 6px 16px;
        border-radius: 8px;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: all .15s;
        color: var(--text-muted);
        background: transparent;
        font-family: var(--font);
    }
    .manage-event .data-card .type-tab:hover {
        background: var(--surface-alt);
        color: var(--navy);
    }
    .manage-event .data-card .type-tab.active {
        background: var(--primary-soft);
        color: var(--primary);
        border-color: rgba(91, 91, 214, 0.2);
    }
    .manage-event .data-card .admission-price {
        font-size: 12px;
        font-weight: 700;
        color: #c0392b;
    }
    /* ============================================================
    PROGRESS BAR
    ============================================================ */
    .manage-event .data-card .bar-track {
        height: 5px;
        background: #ece9f5;
        border-radius: 10px;
        overflow: hidden;
    }
    .manage-event .data-card .bar-fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #5b5bd6, #7c7ce8);
        animation: barFill .8s ease-out both;
        transition: width 0.6s ease;
    }

    .manage-event .data-card .bar-fill-low {
        background: linear-gradient(90deg, #e74c3c, #ff6b6b);
    }

    .manage-event .data-card .bar-fill-mid {
        background: linear-gradient(90deg, #f39c12, #f1c40f);
    }

    .manage-event .data-card .bar-fill-high {
        background: linear-gradient(90deg, #2ecc71, #27ae60);
    }
    @keyframes barFill {
        from {
            width: 0;
        }
    }
    .manage-event .data-card .reg-bar {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 100px;
    }
    .manage-event .data-card .reg-label {
        font-size: 12px;
        font-weight: 700;
        color: #1e1b3a;
    }
    .manage-event .data-card .reg-pct-muted {
        font-size: 10px;
        font-weight: 600;
        color: #7a779a;
    }
    .manage-event .data-card .reg-pct-crimson {
        font-size: 10px;
        font-weight: 600;
        color: #c0392b;
    }
    .manage-event .data-card .reg-pct-green {
        font-size: 10px;
        font-weight: 600;
        color: #2e9e61;
    }
    .manage-event .data-card .empty-state {
        padding: 10px;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
        color: #c0392b;
    }
    .manage-event .data-card .empty-state a {
        color: #5b5bd6;
        font-weight: 700;
        text-decoration: underline !important;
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
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/manage-community') }}">Manage Communities</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ optional($community->country)->name ?? '' }}</li>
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
                                <div class="sec-eyebrow">{{ $type ?? '' }} Community · {{ optional($community->country)->name ?? '' }}</div>
                                <h1>
                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($community,'country.iso_3166_2','')).'.svg' }}" alt="">
                                    {{ $community->community_name }}
                                </h1>
                                <p class="hero-sub">{{ $community->community_bio }}</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-badges text-end mb-3">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        {{ $type ?? '' }}
                                    </span>
                                    <span class="gen-badge green ms-1">Active</span>
                                    {{-- <span class="gen-badge orange ms-1">Draft</span>
                                    <span class="gen-badge red ms-1">Suspend</span> --}}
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
                            <button class="ctab" onclick="switchTab('approval_waiting',this)">
                                <i class="fi fi-rr-info"></i>
                                Approval Waiting
                                <span class="ctab-badge">12</span>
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
                                    <div class="welcome-text-sub">{{ $community->welcome_msg }}</div>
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
                                        <button type="button" class="btn gen_btn_cl ms-auto"><i class="fi fi-rr-cross"></i></button>
                                        <button class="btn gen_btn compose-submit" onclick="submitPost()"><i class="fi fi-rr-paper-plane me-1"></i> Post</button>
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
                                <div class="btns">
                                    <div class="action_btn" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="action_btn" data-tooltip="Delete">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-trash"></i>
                                        </a>
                                    </div>
                                </div>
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
                                        <button class="post-act-btn open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'community_post_liked'])}}" data-title="LIKED BY"><i class="fi fi-rr-heart"></i> 42</button>
                                        <div class="post-act-sep"></div>
                                        <button class="post-act-btn" onclick="toggleComments('c1')"><i class="fi fi-rr-comment"></i> 2</button>
                                        {{-- <div class="post-act-sep"></div>
                                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                                    </div>
                                    <div class="comment-thread" id="c1" style="display:none;">
                                        <div class="comment-row">
                                            <div class="comment-av">
                                                {{-- TN --}}
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            </div>
                                            <div class="comment-bubble">
                                                <div class="comment-author">
                                                    Tom Nguyen 
                                                    <span class="role-member">Member</span>
                                                    <span class="light-text">30 Dec 2024, 1:11 AM</span>
                                                </div>
                                                <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                            <div class="btns">
                                                <div class="action_btn" data-tooltip="Edit">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="action_btn" data-tooltip="Delete">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-row">
                                            <div class="comment-av">KL</div>
                                            <div class="comment-bubble">
                                                <div class="comment-author">
                                                    Kezia Lim 
                                                    <span class="role-member">Member</span>
                                                    <span class="light-text">30 Dec 2024, 1:11 AM</span>
                                                </div>
                                                <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                                            </div>
                                            <div class="btns">
                                                <div class="action_btn" data-tooltip="Edit">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="action_btn" data-tooltip="Delete">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                            <button class="btn btn-outline">Post</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- EVENT PREVIEW POST -->
                            <div class="rc-card post event" data-type="events">
                                <div class="btns">
                                    <div class="action_btn" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="action_btn" data-tooltip="Delete">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-trash"></i>
                                        </a>
                                    </div>
                                </div>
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
                                <div class="btns">
                                    <div class="action_btn" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="action_btn" data-tooltip="Delete">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-trash"></i>
                                        </a>
                                    </div>
                                </div>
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
                                                <div class="comment-author">
                                                    Tom Nguyen 
                                                    <span class="role-member">Member</span>
                                                    <span class="light-text">30 Dec 2024, 1:11 AM</span>
                                                </div>
                                                <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                            <div class="btns">
                                                <div class="action_btn" data-tooltip="Edit">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="action_btn" data-tooltip="Delete">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                            <button class="btn btn-outline">Post</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DISCUSSION POST -->
                            <div class="rc-card post" data-type="discussions">
                                <div class="btns">
                                    <div class="action_btn" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="action_btn" data-tooltip="Delete">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-trash"></i>
                                        </a>
                                    </div>
                                </div>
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
                                            <div class="comment-av">
                                                {{-- TN --}}
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            </div>
                                            <div class="comment-bubble">
                                                <div class="comment-author">
                                                    Tom Nguyen <span class="role-member">Member</span>
                                                    <span class="light-text">30 Dec 2024, 1:11 AM</span>
                                                </div>
                                                <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                                            </div>
                                            <div class="btns">
                                                <div class="action_btn" data-tooltip="Edit">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="action_btn" data-tooltip="Delete">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-row">
                                            <div class="comment-av">KL</div>
                                            <div class="comment-bubble">
                                                <div class="comment-author">
                                                    Kezia Lim 
                                                    <span class="role-member">Member</span>
                                                    <span class="light-text">30 Dec 2024, 1:11 AM</span>
                                                </div>
                                                <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                                            </div>
                                            <div class="btns">
                                                <div class="action_btn" data-tooltip="Edit">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="action_btn" data-tooltip="Delete">
                                                    <a href="javascript:void()">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-input-row">
                                            <div class="comment-input-av">SR</div>
                                            <input class="form-control" placeholder="Write a comment…"/>
                                            <button class="btn btn-outline">Post</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ANNOUNCEMENT POST -->
                            <div class="rc-card post" data-type="announcements">
                                <div class="btns">
                                    <div class="action_btn" data-tooltip="Edit">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="action_btn" data-tooltip="Delete">
                                        <a href="javascript:void()">
                                            <i class="fi fi-rr-trash"></i>
                                        </a>
                                    </div>
                                </div>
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
                                        <div class="suitable mt-3">
                                            <span>Suitable for:</span> PhD Students, Master's Students
                                            {{-- <span class="gen-badge me-1">
                                                <i class="fi fi-rr-flask"></i>
                                                PhD Students
                                            </span>
                                            <span class="gen-badge">
                                                <i class="fi fi-rr-book-open-cover"></i>
                                                Master's Students
                                            </span> --}}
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
                                    @if(!empty($community->advisor_id) && $community->advisor)
                                        @php
                                            $hasPhoto = !empty($community->advisor->profile_photo);
                                        @endphp
                                        <div class="flex-item">
                                            <div class="left">
                                                <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                    {{ strtoupper(substr(optional($community->advisor)->first_name ?? '', 0, 1) . substr(optional($community->advisor)->last_name ?? '', 0, 1)) }}
                                                </span>
                                                <img
                                                    src="{{ tmp_aws_media(optional($community->advisor)->profile_photo)}}"
                                                    id="profilePreview"
                                                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                    alt="Profile">
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">{{ optional($community->advisor)->first_name ?? ''}} {{ optional($community->advisor)->last_name ?? ''}}</div>
                                                <div class="light-text mt-0">{{ optional($community->advisor)->designation ?? ''}} · {{ optional($community->advisor)->university ?? ''}}</div>
                                            </div>
                                            <span class="gen-badge dark-blue">Advisor</span>
                                        </div>
                                    @endif

                                    @if(!empty($community->ambassador_id) && $community->ambassador)
                                            @php
                                                $hasPhoto = !empty($community->ambassador->profile_photo);
                                            @endphp
                                        <div class="flex-item">
                                            <div class="left">
                                                <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                    {{ strtoupper(substr(optional($community->ambassador)->first_name ?? '', 0, 1) . substr(optional($community->ambassador)->last_name ?? '', 0, 1)) }}
                                                </span>
                                                <img
                                                    src="{{ tmp_aws_media(optional($community->ambassador)->profile_photo)}}"
                                                    id="profilePreview"
                                                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                    alt="Profile">
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">{{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}</div>
                                                <div class="light-text mt-0">{{ optional($community->ambassador)->designation ?? ''}} · {{ optional($community->ambassador)->university ?? ''}}</div>
                                            </div>
                                        <span class="gen-badge red">Ambassador</span>
                                        </div>
                                    @endif

                                    @if(!empty($community->secretary_id) && $community->secretary)
                                            @php
                                                $hasPhoto = !empty($community->secretary->profile_photo);
                                            @endphp
                                        <div class="flex-item">
                                            <div class="left">
                                                <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                    {{ strtoupper(substr(optional($community->secretary)->first_name ?? '', 0, 1) . substr(optional($community->secretary)->last_name ?? '', 0, 1)) }}
                                                </span>
                                                <img
                                                    src="{{ tmp_aws_media(optional($community->secretary)->profile_photo)}}"
                                                    id="profilePreview"
                                                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                    alt="Profile">
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">{{ optional($community->secretary)->first_name ?? ''}} {{ optional($community->secretary)->last_name ?? ''}}</div>
                                                <div class="light-text mt-0">{{ optional($community->secretary)->designation ?? ''}} · {{ optional($community->secretary)->university ?? ''}}</div>
                                            </div>
                                        <span class="gen-badge">Secretary</span>
                                        </div>
                                    @endif
                                    {{-- <div class="flex-item">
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
                                    </div> --}}
                                </div>
                            </div>
                            <div class="rc-card mb-4">
                                <div class="card-header-rc">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <span class="card-title-rc">Members</span>
                                </div>
                                <div class="row mt-3 member-list">
                                    <div class="col-md-6 mb-3">
                                        <div class="flex-item">
                                            <div class="left">
                                                TN
                                            </div>
                                            <div class="right">
                                                <div class="bold-line-sm">Tom Nguyen</div>
                                                <div class="light-text mt-0">MSc Data Science</div>
                                                <div class="icon-text mt-0">
                                                    <span class="item">
                                                        {{-- <i class="fi fi-rr-calendar" title="Joined Date"></i> --}}
                                                        Joined:
                                                        13 Dec 2025
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="action_btn" data-tooltip="Delete">
                                                <a href="javascript:void()">
                                                    <i class="fi fi-rr-trash"></i>
                                                </a>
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
                                                <div class="icon-text mt-0">
                                                    <span class="item">
                                                        Joined:
                                                        13 Dec 2025
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="action_btn" data-tooltip="Delete">
                                                <a href="javascript:void()">
                                                    <i class="fi fi-rr-trash"></i>
                                                </a>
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
                                                <div class="icon-text mt-0">
                                                    <span class="item">
                                                        Joined:
                                                        13 Dec 2025
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="action_btn" data-tooltip="Delete">
                                                <a href="javascript:void()">
                                                    <i class="fi fi-rr-trash"></i>
                                                </a>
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
                                                <div class="icon-text mt-0">
                                                    <span class="item">
                                                        Joined:
                                                        13 Dec 2025
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="action_btn" data-tooltip="Delete">
                                                <a href="javascript:void()">
                                                    <i class="fi fi-rr-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /tab-members --><!-- ════ MEMBERS TAB ════ -->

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
                                    {{ $community->short_description }}
                                </p>
                                <div class="stat-list">
                                    <div class="stat-row">
                                        <i class="fi fi-rr-marker"></i>
                                        <span class="stat-label">Location</span>
                                        <span class="stat-val">{{ optional($community->country)->name ?? '' }}m</span>
                                    </div>
                                    {{-- <div class="stat-row">
                                        <i class="fi fi-rr-clock"></i>
                                        <span class="stat-label">Timezone</span>
                                        <span class="stat-val">Europe/London (GMT+0)</span>
                                    </div> --}}
                                    <div class="stat-row">
                                        <i class="fi fi-rr-eye"></i>
                                        <span class="stat-label">Visibility</span>
                                        <span class="stat-val">{{ $community->visibility == 'public' ? 'Public' : 'Unlisted'}} </span>
                                    </div>
                                    <div class="stat-row">
                                        <i class="fi fi-rr-route"></i>
                                        <span class="stat-label">Founded</span>
                                        <span class="stat-val">{{ \Carbon\Carbon::parse($community->created_at)->format('M Y') }}</span>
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
                         <!-- /tab-pendign -->
                           <div id="tab-approval_waiting" class="page-tab-content">
                            <div class="tab-header">
                                <div>
                                    <div class="bold-line">Approval Waiting Members</div>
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

                        </div>
                        <!-- /tab-pending --><!-- ════  pending TAB ════ -->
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
                                <span class="light-text">In-{{ $type ?? '' }} Community</span>
                            </div>
                            <p class="about-text">{{ $community->community_bio }}</p>
                            <div class="stat-list">
                                <div class="stat-row">
                                    <i class="fi fi-rr-users"></i>
                                    <span class="stat-label">Members</span>
                                    <span class="stat-val">1,247</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-globe"></i>
                                    <span class="stat-label">Type</span>
                                    <span class="stat-val">{{ $type ?? '' }}</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-lock"></i>
                                    <span class="stat-label">Join Policy</span>
                                    <span class="stat-val">{{ ucfirst($community->join_policy) }} to Join</span>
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
                                @if($upcommingEvents->isNotEmpty())
                                    @foreach($upcommingEvents as $event) 
                                        @php
                                            $tz = 'UTC';
                                            $now = \Carbon\Carbon::now($tz);
                                            $startDateTime = \Carbon\Carbon::parse($event->start_date, $tz);
                                            $endDateTime = \Carbon\Carbon::parse($event->end_date, $tz);
                                            $month = $startDateTime->format('M');      // May
                                            $day = $startDateTime->format('d');        // 17
                                        @endphp
                                        <div class="event-item">
                                            <div class="date">
                                                <div class="month">{{ $month }}</div>
                                                <div class="day">{{ $day }}</div>
                                            </div>
                                            <div class="info">
                                                <div class="bold-line-sm">{{ $event->title}} </div>
                                                <div class="light-text">
                                                    {{ $startDateTime->format('g:i A') }} · 
                                                    {{ $event->session_format == 'in_person' ? 'In Person' : 'Online' }}
                                                    @if($event->venueCountry)
                                                        . {{ $event->venueCountry->name }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-danger">No upcoming events</div>
                                @endif 
                            </div>
                        </div>
                        <!-- Leadership -->
                        <div class="rc-card mb-4">
                            <div class="card-header-rc with-sub">
                                <div class="card-icon">
                                    <i class="fi fi-rr-star"></i>
                                </div>
                                <span class="card-title-rc">Community Leaders</span>
                                <span class="light-text">{{$community->community_name }}</span>
                            </div>
                            <div class="flex-item-list mt-2">
                                @if(!empty($community->advisor_id) && $community->advisor)
                                        @php
                                            $hasPhoto = !empty($community->advisor->profile_photo);
                                        @endphp
                                    <div class="flex-item">
                                        <div class="left">
                                            <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                {{ strtoupper(substr(optional($community->advisor)->first_name ?? '', 0, 1) . substr(optional($community->advisor)->last_name ?? '', 0, 1)) }}
                                            </span>
                                            <img
                                                src="{{ tmp_aws_media(optional($community->advisor)->profile_photo)}}"
                                                id="profilePreview"
                                                class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                alt="Profile">
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">{{ optional($community->advisor)->first_name ?? ''}} {{ optional($community->advisor)->last_name ?? ''}}</div>
                                            <div class="light-text mt-0">{{ optional($community->advisor)->designation ?? ''}}</div>
                                        </div>
                                        <span class="gen-badge dark-blue">Advisor</span>
                                    </div>
                                @endif

                                @if(!empty($community->ambassador_id) && $community->ambassador)
                                        @php
                                            $hasPhoto = !empty($community->ambassador->profile_photo);
                                        @endphp
                                    <div class="flex-item">
                                        <div class="left">
                                            <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                {{ strtoupper(substr(optional($community->ambassador)->first_name ?? '', 0, 1) . substr(optional($community->ambassador)->last_name ?? '', 0, 1)) }}
                                            </span>
                                            <img
                                                src="{{ tmp_aws_media(optional($community->ambassador)->profile_photo)}}"
                                                id="profilePreview"
                                                class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                alt="Profile">
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">{{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}</div>
                                            <div class="light-text mt-0">{{ optional($community->ambassador)->designation ?? ''}}</div>
                                        </div>
                                       <span class="gen-badge red">Ambassador</span>
                                    </div>
                                @endif

                                @if(!empty($community->secretary_id) && $community->secretary)
                                        @php
                                            $hasPhoto = !empty($community->secretary->profile_photo);
                                        @endphp
                                    <div class="flex-item">
                                        <div class="left">
                                            <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                {{ strtoupper(substr(optional($community->secretary)->first_name ?? '', 0, 1) . substr(optional($community->secretary)->last_name ?? '', 0, 1)) }}
                                            </span>
                                            <img
                                                src="{{ tmp_aws_media(optional($community->secretary)->profile_photo)}}"
                                                id="profilePreview"
                                                class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                alt="Profile">
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">{{ optional($community->secretary)->first_name ?? ''}} {{ optional($community->secretary)->last_name ?? ''}}</div>
                                            <div class="light-text mt-0">{{ optional($community->secretary)->designation ?? ''}}</div>
                                        </div>
                                       <span class="gen-badge">Secretary</span>
                                    </div>
                                @endif
                                 
                            </div>
                        </div>
                    </div>
                    <!-- /sidebar -->
                </div>
                <div class="row manage-event d-none">
                    <div class="col-md-12">
                        <!-- Events Table -->
                        <div class="sec-label">
                            <div class="row">
                                <div class="col-md-9">
                                    All Events
                                </div>
                                <div class="col-md-3 text-end">
                                    <a href="javascript:void()" type="button" class="btn gen_btn create-event-btn">Create New Event</a>
                                </div>
                            </div>
                        </div>
                        <div class="create-event-form rc-card mb-4">
                            <form method="POST" action="{{route('admin.ajax-post', ['name'=>'community_event_store'])}}"  class="event_form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <input type="hidden" name="create_type" value="community_event"/> 
                                <input type="hidden" name="community_id" value="{{ $community->id }}"/> 
                                <div class="row">
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Event Title <span class="req">*</span></label>
                                        <input type="text" name="title" class="form-control" id="eTitle" placeholder="e.g. Research Methods Workshop">
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Summary <span class="req">*</span></label>
                                        <textarea id="summary-input" name="summary" class="form-control" placeholder="Brief overview of what attendees can expect…" oninput="updateSummaryCount(this)" style="resize:none; min-height:50px;"></textarea>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Description <span class="req">*</span></label>
                                        <textarea
                                            class="form-control description"
                                            name="description"
                                            hidden
                                        ></textarea>
                                        <div class="editor" style="height:100px;">
                                            <p>Add a Description ...</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Start Date <span class="req">*</span></label>
                                        <input id="evt-start-date" name="start_date_online" class="form-control start_date" type="date" oninput="setMinEndDate(); updateBreakdownDuration()"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Start Time <span class="req">*</span></label>
                                        <input id="evt-start-time" class="form-control" type="time" name="start_time_online" oninput="updateBreakdownDuration()"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">End Date <span class="req">*</span></label>
                                        <input id="evt-end-date" class="form-control end_date" type="date" name="end_date_online" oninput="updateBreakdownDuration()"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">End Time <span class="req">*</span></label>
                                        <input id="evt-end-time" class="form-control" type="time" name="end_time_online" oninput="updateBreakdownDuration()"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Participant Capacity</label>
                                        <input type="number" class="form-control" name="capacity" placeholder="e.g. 200"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Session Format <span class="req">*</span></label>
                                        <select name="session_format" class="form-control" id="sessionFormat">
                                            <option value="">Select Format</option>
                                            <option value="online">Online</option>
                                            <option value="in_person">In-Person</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group mb-3 d-none" id="sessionLinkField">
                                        <label class="form-label">Session Link</label>
                                        <input type="text" class="form-control" name="venue_session_link" placeholder="https://meet.example.com/your-event-link"/>
                                    </div>
                                    <div class="col-md-6 form-group mb-3 d-none" id="venueField">
                                        <label class="form-label">Venue Name</label>
                                        <input type="text" class="form-control" name="venue_name" placeholder="e.g. Grand Hyatt Convention Centre"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Registration Deadline</label>
                                        <input type="date" name="registration_deadline_online" class="form-control reg_deadline"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Deadline Time</label>
                                        <input type="time" name="registration_deadline_time_online" class="form-control"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Audience</label>
                                        <select class="form-control select2-multiple" name="audience[]" multiple="multiple">
                                            <option value="1">Student</option>
                                            <option value="2">PhD Applicant</option>
                                            <option value="3">PhD Candidate</option>
                                            <option value="4">Post Doctoral Researcher</option>
                                            <option value="5">Academic Faculty</option>
                                            <option value="6">Research Professional</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Admission Type <span class="req">*</span></label>
                                        <select name="admission_type" class="form-control" id="admissionType">
                                            <option value="">Select Type</option>
                                            <option value="free">Free</option>
                                            <option value="paid">Paid</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group mb-3 d-none" id="ticketPrice">
                                        <label class="form-label">Ticket Price <span class="req">*</span></label>
                                        <input type="number" name="admission_amount" class="form-control" placeholder="0.00" min="0" step="0.01"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3 d-none" id="admissionCurrency">
                                        <label class="form-label">Currency <span class="req">*</span></label>
                                        <select name="admission_currency" class="form-control">
                                            <option selected disabled>Select currency</option>
                                            <option value="$">$</option>
                                            <option value="£">£</option>
                                            <option value="€">€</option>
                                            <option value="৳">৳</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn gen_btn_cl me-2 cancel-event-btn">Close</button>
                                        <button class="btn gen_btn">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Filter Bar -->
                        <div class="filter-bar mb-4">
                            <span class="filter-label">Filter:</span>
                            <button class="filter-chip active filter_section" data-status="all">All <span class="filter-count-badge">{{ $community->all_events_count ?? 0 }}</span> </button>
                            <button class="filter-chip active-green filter_section" data-status="publish">Active <span class="filter-count-badge">{{ $community->active_events_count ?? 0 }}</span></button>
                            <button class="filter-chip filter_section" data-status="draft">Draft <span class="filter-count-badge">{{ $community->draft_events_count ?? 0 }}</span></button>
                            <button class="filter-chip filter_section" data-status="paid">Paid <span class="filter-count-badge">{{ $community->paid_events_count ?? 0 }}</span></button>
                            <button class="filter-chip filter_section" data-status="free">Free <span class="filter-count-badge">{{ $community->free_events_count ?? 0 }}</span></button>
                            <div class="filter-divider"></div>
                            <button class="filter-chip filter_section" data-status="in_person"><i class="fi fi-rr-users d-flex fi-2"></i>In Person <span class="filter-count-badge">{{ $community->online_events_count ?? 0 }}</span></button>
                            <button class="filter-chip filter_section" data-status="online"><i class="fi fi-rr-computer d-flex fi-2"></i>Online <span class="filter-count-badge">{{ $community->in_person_events_count ?? 0 }}</span></button>
                            <div class="filter-divider"></div>
                            <div class="search-box ms-auto">
                                <i class="fi fi-rr-search d-flex"></i>
                                <input type="text" class="search_section" placeholder="Search events…"/>
                            </div>
                        </div>
                        <div class="data-card">
                            <div class="card-header card-header-events">
                                <div class="card-header-title">
                                    <i class="fi fi-rr-clock d-flex"></i>
                                    Events List
                                    <span class="gen-badge">{{ $community->events_count ?? 0}} events</span>
                                </div>
                                <div class="card-header-right">
                                    <div class="type-tabs">
                                        <button class="type-tab active filter_section" data-status="all">All</button>
                                        <button class="type-tab filter_section" data-status="publish">Active</button>
                                        <button class="type-tab filter_section" data-status="draft">Draft</button>
                                    </div>
                                    {{-- <a class="act-link ms-3" href="#">Export CSV →</a> --}}
                                </div>
                            </div>
                            <div id="manage_event_list"></div>
                        </div>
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
    var community_id = "{{ $community->id }}";

    $(function(){ 
        $('.event_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(form, res){  
               fetch_sub_content(
                '#manage_event_list',
                    "{!! route('admin.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id,
                );
            });
        }); 

        $(".filter_section").on("click", function(){

            var filter_status = $(this).attr("data-status");

            var obj ={
                'community_id':community_id,
                'filter_status':filter_status,
            }

            var form_data =$.param(obj);

            var url = "{{ route('admin.sub-content', ['name'=>'manage_community_event_list']) }}?"+form_data;

            fetch_sub_content(
                '#manage_event_list',url
            );
        });

        $(".search_section").on("keyup", function(){
            var search_value = $(this).val();
            var obj ={
                'community_id':community_id,
                'search_value':search_value,
            }

            var form_data =$.param(obj);

            var url = "{{ route('admin.sub-content', ['name'=>'manage_community_event_list']) }}?"+form_data;

            fetch_sub_content(
                '#manage_event_list',url
            );
        });
        
    });
 
     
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
        const icon = liked ? '<i class="fi fi-rr-heart"></i>' : '<i class="fi fi-rr-heart"></i>';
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

            fetch_sub_content(
                '#manage_event_list',
                "{!! route('admin.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id,
            );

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

    /* ── CREATE EVENT FORM ── */
    $(".create-event-form").hide();
    $(".create-event-btn").click(function(){
        $(".create-event-form").slideToggle(200);
    });

    $(".cancel-event-btn").click(function () {
        $(this).closest("form")[0].reset();
        $(".create-event-form").slideUp(200);
    });

    /* ── SESSION FORMAT ── */
    const sessionFormat = document.getElementById('sessionFormat');
    const sessionLinkField = document.getElementById('sessionLinkField');
    const venueField = document.getElementById('venueField');

    sessionFormat.addEventListener('change', function () {

        // Hide both first
        sessionLinkField.classList.add('d-none');
        venueField.classList.add('d-none');

        // Show based on selection
        if (this.value === 'online') {
            sessionLinkField.classList.remove('d-none');
        }

        if (this.value === 'in_person') {
            venueField.classList.remove('d-none');
        }
    });

    /* ── SELECT 2 ── */
    $('.select2-multiple').select2({
        theme: 'bootstrap-5',
        placeholder: "Select Audiance",
        allowClear: true
    })

    /* ── ADMISSION TYPE ── */
    const admissionType = document.getElementById('admissionType');
    const ticketPrice = document.getElementById('ticketPrice');
    const admissionCurrency = document.getElementById('admissionCurrency');

    admissionType.addEventListener('change', function () {

        if (this.value === 'paid') {
            ticketPrice.classList.remove('d-none');
            admissionCurrency.classList.remove('d-none');
        } else {
            ticketPrice.classList.add('d-none');
            admissionCurrency.classList.add('d-none');
        }

    });
</script>
@endpush
