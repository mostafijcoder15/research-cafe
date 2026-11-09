@extends('research_cafe.layouts.master')
@push('title') {{ $community->community_name }} @endpush
@push('css')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<style>
    .hero .hero-content .sec-eyebrow::before{
        display: none;
    }
    .hero .hero-content .sec-eyebrow .fi{
        top: 1px;
        position: relative;
    }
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
    .hero .restricted-box{
        display: flex;
        gap: 11px;
    }
    .hero .restricted-box .left {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        background: var(--primary-soft);
        line-height: 32px;
        text-align: center;
        border: 1px solid #c6c2d8;
    }
    .hero .restricted-box .right {
        line-height: 1.25;
        font-size: 12.5px;
        font-weight: 500;
    }
    .hero .restricted-box .right .label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        margin-bottom: 4px;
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
        font-weight: 500;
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
        font-size: 11px;
        font-weight: 500;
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
        font-size: 13px;
        font-weight: 600;
        color: var(--primary);
        flex-shrink: 0;
        border-radius: var(--radius-sm);
        overflow: hidden;
    }
    .compose-box .compose-head .compose-av img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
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
        font-weight: 500;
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
        font-weight: 500;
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
        padding: 0;
        overflow: hidden;
    }
    .compose-box .compose-expanded .compose-toolbar .compose-tool.link-field .form-control {
        line-height: 14px;
        border: 0;
        box-shadow: none;
        background: transparent;
        height: 100%;
        min-height: 32px;
    }
    .rc-card.post .post-body-edit .compose-box.post-inline-edit {
        margin-bottom: 0;
        border: none;
        box-shadow: none;
        background: transparent;
        border-radius: 0;
    }
    .rc-card.post .post-body-edit .compose-box.post-inline-edit .compose-expanded {
        padding: 0;
        display: block;
    }
    .rc-card.post .post-body-edit .post-inline-toolbar {
        flex-wrap: wrap;
        row-gap: 10px;
        align-items: center;
    }
    .rc-card.post .post-body-edit .compose-tool-photo {
        max-width: 11rem;
        white-space: nowrap;
        overflow: hidden;
    }
    .rc-card.post .post-body-edit .compose-tool-photo .compose-tool-label {
        flex-shrink: 0;
    }
    .rc-card.post .post-body-edit .compose-tool-photo .compose-tool-hint {
        display: none;
        max-width: 5.5rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 11px;
        font-weight: 600;
        color: var(--primary);
        background: var(--primary-soft);
        border-radius: 999px;
        padding: 1px 7px;
        margin-left: 2px;
        line-height: 1.4;
    }
    .rc-card.post .post-body-edit .compose-tool-photo .compose-tool-hint.is-visible {
        display: inline-block;
    }
    .rc-card.post .post-body-edit .compose-tool-photo.has-existing {
        border-color: #b2acc9;
        background: #afaad659;
        color: #50519e;
    }
    .rc-card.post .post-body-edit .compose-toolbar-actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
        flex-shrink: 0;
    }
    .rc-card.post .post-body-edit .compose-cancel-btn {
        width: 34px;
        height: 34px;
        min-width: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        line-height: 1;
    }
    .rc-card.post .post-body-edit .compose-cancel-btn .fi {
        margin: 0;
        position: static;
        top: auto;
        font-size: 12px;
        line-height: 1;
    }
    .rc-card.post .post-body-edit .compose-submit {
        height: 34px;
        min-height: 34px;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        flex-direction: row;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        border-radius: var(--radius-sm);
    }
    .rc-card.post .post-body-edit .compose-submit .fi {
        margin: 0 !important;
        position: static;
        top: auto;
        font-size: 12px;
        line-height: 1;
    }
    .rc-card.post .post-body-edit .compose-submit span {
        line-height: 1;
    }
    .rc-card.post.event .event-body-edit .create-event-form.rc-card {
        margin-bottom: 0;
        border: none;
        box-shadow: none;
        background: transparent;
        padding: 0;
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
        font-weight: 600;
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
        line-height: 1.6;
    }
    /* .post .post-body .post-media {
        border-radius: var(--radius);
        overflow: hidden;
    }
    .post .post-body .post-media img {
        display: block;
        width: 100%;
        border-radius: var(--radius);
    } */
    .post .post-body .post-image {
        width: 100%;
        max-height: 150px;
        height: auto;
        display: block;
        object-fit: cover;
        border-radius: .75rem;
        margin-bottom: 1rem;
        margin-top: .5rem;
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
        font-weight: 400;
        color: var(--navy);
        margin-bottom: 2px;
    }
    .post .comment-thread .comment-row .comment-bubble .comment-author .role-member {
        font-size: .725rem;
        margin-left: 4px;
        font-weight: 300;
    }
    .post .comment-thread .comment-row .comment-bubble .comment-author .light-text {
        font-weight: 400;
        font-size: 11px;
        margin-left: 4px;
    }
    .post .comment-thread .comment-row .comment-bubble .comment-text {
        font-size: .8rem;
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
        font-weight: 500;
        flex-shrink: 0;
        background: var(--surface);
    }
    .post .comment-thread .comment-input-row .comment-input-av img {
        border-radius: 50%;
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
    .post .comment-thread .comment-input-row .btn-outline:hover {
        color: var(--primary);
    }
    .post .post-actions {
        padding: 10px 18px;
        border-top: 1px solid var(--border);
        background: var(--surface-alt);
        margin: 16px -16px -16px;
    }
    .post .post-actions .inner,
    .post .post-actions .post-actions-row {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .post .post-actions .post-act-btn {
        font-size: 12px;
        font-weight: 400;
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
    .post .post-actions .post-actions-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        gap: 12px;
    }
    .post .post-actions .post-act-left {
        display: inline-flex;
        align-items: center;
    }
    .post .post-actions .post-liked-by-summary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 400;
        color: var(--text-muted);
        background: none;
        border: none;
        padding: 6px 0;
        margin-left: auto;
    }
    .post .post-actions .post-liked-by-summary .post-liked-by-heart {
        color: #50519e;
        top: 1.5px;
        position: relative;
    }
    .post .post-actions .post-liked-by-summary.open_modal_page {
        cursor: pointer;
    }
    .post .post-actions .post-liked-by-summary.open_modal_page:hover {
        color: var(--primary);
    }
    .post .post-actions .post-liked-by-summary--static {
        cursor: default;
        pointer-events: none;
    }
    .post .post-actions .post-like-btn.liked .post-like-icon {
        color: var(--accent);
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
    .post.event .event-body .event-body-view {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        flex: 1;
        min-width: 0;
        width: 100%;
    }
    .post.event .event-body .event-body-edit {
        flex: 1;
        min-width: 0;
        width: 100%;
    }
    .post.event .event-body .event-date-box {
        text-align: center;
        flex-shrink: 0;
        border-radius: var(--radius-sm);
        padding: .6rem .5rem;
        border: 1px solid;
        min-width: 58px;
        background: var(--primary-soft);
        border-color: #c8c8f0;
        line-height: 1.25;
    }
    .post .flex-item .event-post-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 12px;
        margin-bottom: 2px;
    }
    .post .flex-item .event-post-meta .bold-line-sm {
        margin-bottom: 0;
    }
    .post .flex-item .event-post-meta-time {
        display: inline-flex;
        align-items: center;
        font-size: 11px;
        color: #75747e;
        font-weight: 300;
        white-space: nowrap;
    }
    .post .flex-item .event-post-meta-time .fi {
        position: relative;
        top: 1px;
        margin-right: 6px;
        font-size: 11px;
    }
    .post .flex-item .right .gen-badge {
        font-weight: 400;
    }
    .post.event .event-body .event-date-box .event-month {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--primary);
    }
    .post.event .event-body .event-date-box .event-day {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
    }
    .post.event .event-body .event-date-box .event-weekday {
        font-size: 10px;
        font-weight: 600;
        color: var(--text-muted);
        margin-top: 1px;
        text-transform: uppercase;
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
        color: var(--navy);
    }
    .post.event .event-body .event-info .suitable span {
        color: #4e4b6e;
        margin-right: 4px;
    }
    .post.event .event-body .event-info .suitable i {
        color: var(--primary);
        font-size: 14px;
        top: 2px;
        position: relative;
        margin-right: 6px;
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
        font-weight: 500;
        color: #fff;
        background: #50519e;
    }
    .post.event .post-actions .attendee-av+.attendee-av {
        margin-left: -6px;
    }
    .post.event .post-actions .event-rsvp-count {
        font-size: 12px;
        font-weight: 500;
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
        border: 1.5px solid transparent;
    }
    .post.event .post-actions .rsvp.going .fi {
        top: 1px;
        position: relative;
    }
    /* .post.event.in-person .event-body .event-date-box{
        background: var(--success-soft);
        border-color: rgba(46, 158, 97, 0.12);
    }
    .post.event.in-person .event-body .event-date-box .event-month{
        color: var(--success);
    }
    .post.event.in-person .event-body .event-date-box .event-day{
        color: var(--success);
    } */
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
        font-weight: 400;
    }
    .stat-list .stat-row .stat-val {
        color: var(--navy);
        font-weight: 400;
        margin-left: auto;
    }
    /* flex item */
    .flex-item .right .bold-line-sm a {
        color: inherit;
        text-decoration: none;
    }
    .flex-item .right .bold-line-sm a:hover {
        color: inherit;
        text-decoration: underline;
    }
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
        font-weight: 500;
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
    .tab-header .sec-label::before, .tab-header .sec-label::after{
        display: none;
    }
    /* ════════════════════════════════════════════
    RIGHT SIDE
    ════════════════════════════════════════════ */
    .right-side .about-text {
        line-height: 1.6;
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
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--primary-soft);
        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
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
    .event-list .event-item .date .year {
        font-size: 10px;
        color: var(--text-muted);
        margin-top: 1px;
        font-weight: 600;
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
    .manage-event .create-event-btn{
        text-transform: none;
        letter-spacing: .2px;
    }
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
        font-weight: 600;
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
        font-weight: 500;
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
        font-weight: 500;
    }
    .manage-event .data-card .reg-pct-muted {
        font-size: 11px;
        font-weight: 300;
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
                        <li class="breadcrumb-item"><a href="{{ route('cafe-dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('cafe-my-community-new') }}">My Community</a></li>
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
                                <div class="sec-eyebrow"><i class="fi fi-rr-marker"></i> {{ optional($community->country)->name ?? '' }}</div>
                                {{-- <div class="sec-eyebrow">{{ $type ?? '' }} Community · {{ optional($community->country)->name ?? '' }}</div> --}}
                                <h1>
                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($community,'country.iso_3166_2','')).'.svg' }}" alt="">
                                    {{ $community->community_name }}
                                </h1>
                                <p class="hero-sub">{{ $community->community_bio }}</p>
                                @php
                                    $restrictedLabels = $community->audiences
                                        ->pluck('audience')
                                        ->unique()
                                        ->map(fn ($id) => $audienceLabels[(int) $id] ?? null)
                                        ->filter()
                                        ->values();
                                @endphp
                                <div class="restricted-box">
                                    <div class="left">
                                        <i class="fi fi-rr-lock"></i>
                                    </div>
                                    <div class="right">
                                        <div class="label">Restricted To</div>
                                        {{ $restrictedLabels->isNotEmpty() ? $restrictedLabels->implode(', ') : '—' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-badges text-end mb-3">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        @if (strtolower($type ?? '') === 'country')
                                            Your local country community
                                        @else
                                            {{ $type ?? '' }}
                                        @endif
                                    </span>
                                    <span class="gen-badge green ms-1">Active</span>
                                    {{-- <span class="gen-badge orange ms-1">Draft</span>
                                    <span class="gen-badge red ms-1">Suspend</span> --}}
                                </div>
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ ((int) ($community->approved_members_count ?? 0)) > 0 ? number_format((int) $community->approved_members_count) : '—' }}</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ ((int) ($community->upcoming_events_count ?? 0)) > 0 ? number_format((int) $community->upcoming_events_count) : '—' }}</div>
                                        <div class="stat-label">Upcoming Events</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ ((int) ($community->community_posts_count ?? 0)) > 0 ? number_format((int) $community->community_posts_count) : '—' }}</div>
                                        <div class="stat-label">Posts</div>
                                    </div>
                                    <div class="stat-card">
                                        @php $resourcesSharedCount = (int) ($community->resources_shared_count ?? 0); @endphp
                                        <div class="stat-value {{ $resourcesSharedCount > 0 ? 'stat-value-warn' : '' }}">{{ $resourcesSharedCount > 0 ? number_format($resourcesSharedCount) : '—' }}</div>
                                        <div class="stat-label">Resource</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                    <!-- Tabs -->
                    <div class="tab-menu">
                        <div class="comm-tabs">
                            <button type="button" class="ctab switch_tab act" data-status="feed" onclick="switchTab('feed', this)">
                                <i class="fi fi-rr-home"></i>
                                Feed
                                <span class="ctab-badge" id="feedTabCount" @if((int)($community->feed_count ?? 0) < 1) style="display:none" @endif>{{ (int)($community->feed_count ?? 0) > 0 ? (int)$community->feed_count : '' }}</span>
                            </button>
                            <button type="button" class="ctab switch_tab" data-status="events" onclick="switchTab('events', this)">
                                <i class="fi fi-rr-calendar"></i>
                                Events
                                <span class="ctab-badge" id="eventsTabCount" @if((int)($community->upcoming_events_count ?? 0) < 1) style="display:none" @endif>{{ (int)($community->upcoming_events_count ?? 0) > 0 ? (int)$community->upcoming_events_count : '' }}</span>
                            </button>
                            <button type="button" class="ctab switch_tab" data-status="members" onclick="switchTab('members', this)">
                                <i class="fi fi-rr-users"></i>
                                Members
                                <span class="ctab-badge" id="membersCount" @if((int)($community->approved_members_count ?? 0) < 1) style="display:none" @endif>{{ (int)($community->approved_members_count ?? 0) > 0 ? (int)$community->approved_members_count : '' }}</span>
                            </button>
                            <button type="button" class="ctab switch_tab" data-status="about" onclick="switchTab('about', this)">
                                <i class="fi fi-rr-info"></i>
                                About
                            </button>
                            @if(!empty($isCommunityLeader))
                            <button type="button" class="ctab switch_tab" data-status="approval_waiting" onclick="switchTab('approval_waiting', this)">
                                <i class="fi fi-rr-info"></i>
                                Approval Waiting
                                <span class="ctab-badge" id="approvalWaitingCount" @if((int)($community->approval_waiting_count ?? 0) < 1) style="display:none" @endif>{{ (int)($community->approval_waiting_count ?? 0) > 0 ? (int)$community->approval_waiting_count : '' }}</span>
                            </button>
                            @endif
                        </div>
                        @if(!empty($isCommunityLeader))
                        <button class="btn gen_btn manage-btn">
                            <i class="fi fi-rr-process"></i>
                            Manage Event
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="row tab-content">
                    <!-- ── LEFT / FEED COLUMN ── -->
                    <div class="col-lg-8">
                        <!-- ════ FEED TAB ════ -->
                        <div id="feedContainer" class="page-tab-content active tab-container">
                            <!-- Welcome banner -->
                        </div>
                        <!-- /tab-feed -->
                        <!-- ════ EVENTS TAB ════ -->
                        <div id="eventContainer" class="page-tab-content tab-container"></div>
                        <!-- /tab-events -->
                        <div id="memberContainer" class="page-tab-content tab-container"></div>
                        <!-- /tab-members --><!-- ════ MEMBERS TAB ════ -->

                        <!-- ════ ABOUT TAB ════ -->
                        <div id="aboutContainer" class="page-tab-content tab-container"></div>
                        <!-- /tab-about -->
                         <!-- /tab-pendign -->
                        <div id="approvalContainer" class="page-tab-content tab-container"></div>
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
                                    <span class="stat-val">{{ ((int) ($community->approved_members_count ?? 0)) > 0 ? number_format((int) $community->approved_members_count) : '—' }}</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-globe"></i>
                                    <span class="stat-label">Type</span>
                                    <span class="stat-val">{{ $type ?? '' }}</span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-lock"></i>
                                    <span class="stat-label">Join Policy</span>
                                    <span class="stat-val">
                                        @if (strtolower($type ?? '') === 'country')
                                            In country members only
                                        @else
                                            {{ ucfirst($community->join_policy) }} to Join
                                        @endif
                                    </span>
                                </div>
                                <div class="stat-row">
                                    <i class="fi fi-rr-calendar"></i>
                                    <span class="stat-label">Events</span>
                                    <span class="stat-val">{{ ($community->all_events_count ?? 0) > 0 ? number_format($community->all_events_count) : '—' }}</span>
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
                                                <div class="day">{{ $day }}</div>
                                                <div class="month">{{ $month }}</div>
                                                <div class="year">{{ $startDateTime->format('Y') }}</div>
                                            </div>
                                            <div class="info">
                                                <div class="bold-line-sm">{{ $event->title}} </div>
                                                <div class="light-text mt-0">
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
                                @php
                                    $leaderAdvisors = ($community->advisors && $community->advisors->isNotEmpty())
                                        ? $community->advisors->pluck('advisor')->filter()
                                        : collect($community->advisor ? [$community->advisor] : []);
                                @endphp
                                @foreach($leaderAdvisors as $leaderAdvisor)
                                        @php
                                            $hasPhoto = !empty($leaderAdvisor->profile_photo);
                                        @endphp
                                    <div class="flex-item">
                                        <div class="left">
                                            <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                {{ strtoupper(substr($leaderAdvisor->first_name ?? '', 0, 1) . substr($leaderAdvisor->last_name ?? '', 0, 1)) }}
                                            </span>
                                            <img
                                                src="{{ tmp_aws_media($leaderAdvisor->profile_photo)}}"
                                                id="profilePreview"
                                                class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                alt="Profile">
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">
                                                <a href="javascript:void(0)">
                                                    {{ $leaderAdvisor->first_name ?? ''}} {{ $leaderAdvisor->last_name ?? ''}}
                                                </a>
                                            </div>
                                            <div class="light-text mt-0">{{ $leaderAdvisor->designation ?? ''}}</div>
                                        </div>
                                        <span class="gen-badge dark-blue">Advisor</span>
                                    </div>
                                @endforeach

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
                                            <div class="bold-line-sm">
                                                <a href="javascript:void(0)">
                                                    {{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}
                                                </a>
                                            </div>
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
                                                {{ $community->initials }}
                                            </span>
                                            <img
                                                src="{{ tmp_aws_media(optional($community->secretary)->profile_photo)}}"
                                                id="profilePreview"
                                                class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                                                alt="Profile">
                                        </div>
                                        <div class="right">
                                            <div class="bold-line-sm">
                                                <a href="javascript:void(0)">
                                                    {{ optional($community->secretary)->full_name ?? ''}}
                                                </a>
                                            </div>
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
                @if(!empty($isCommunityLeader))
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
                        <div class="create-event-form rc-card mb-4" id="community-create-event-wrap">
                            <form method="POST" action="{{route('ajax-post', ['name'=>'community_event_store'])}}" enctype="multipart/form-data" class="event_form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <input type="hidden" name="create_type" value="community_event"/>
                                <input type="hidden" name="community_id" value="{{ $community->id }}"/>
                                <div class="row">
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label">Event Title <span class="req">*</span></label>
                                        <input type="text" name="title" class="form-control" id="eTitle" placeholder="e.g. Research Methods Workshop">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="form-label">Summary <span class="req">*</span></label>
                                        <textarea id="summary-input" name="summary" class="form-control" placeholder="Brief overview of what attendees can expect…" oninput="updateSummaryCount(this)" style="resize:none; min-height:140px;"></textarea>
                                    </div>
                                    @include('research_cafe.sub_contents.partials.community_event_banner_field', ['bannerFieldKey' => 'create'])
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
                                        <input id="evt-start-date" name="start_date_online" class="form-control start_date" type="date" min="2026-10-01" onfocus="if(!this.value)this.value='2026-10-01'" oninput="setMinEndDate(this); updateBreakdownDuration(this)"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">Start Time <span class="req">*</span></label>
                                        <input id="evt-start-time" class="form-control" type="time" name="start_time_online" oninput="updateBreakdownDuration(this)"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">End Date <span class="req">*</span></label>
                                        <input id="evt-end-date" class="form-control end_date" type="date" name="end_date_online" oninput="setMinEndDate(this); updateBreakdownDuration(this)"/>
                                    </div>
                                    <div class="col-md-3 form-group mb-3">
                                        <label class="form-label">End Time <span class="req">*</span></label>
                                        <input id="evt-end-time" class="form-control" type="time" name="end_time_online" oninput="updateBreakdownDuration(this)"/>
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
                                        <input type="date" name="registration_deadline_online" id="evt-reg-deadline" class="form-control reg_deadline"/>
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
                                            <!-- <option value="">Select Type</option> -->
                                            <option value="free">Free</option>
                                            <!-- <option value="paid">Paid</option> -->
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
                        <div id="community-feed-edit-event-wrap" class="mb-4"></div>
                        <!-- Filter Bar -->
                        <div class="filter-bar mb-4">
                            <span class="filter-label">Filter:</span>
                            <button class="filter-chip active filter_section" data-status="all">All <span class="filter-count-badge">{{ $community->all_events_count ?? 0 }}</span> </button>
                            <button class="filter-chip active-green filter_section" data-status="publish">Active <span class="filter-count-badge">{{ $community->active_events_count ?? 0 }}</span></button>
                            <button class="filter-chip filter_section" data-status="draft">Draft <span class="filter-count-badge">{{ $community->draft_events_count ?? 0 }}</span></button>
                            <!-- <button class="filter-chip filter_section" data-status="paid">Paid <span class="filter-count-badge">{{ $community->paid_events_count ?? 0 }}</span></button> -->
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
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
    var community_id = "{{ $community->id }}";
    var communityRegisterMemberId = @json($registerMemberId ?? null);

    var tabConfig = {
        feed: { container: '#feedContainer', name: 'community_feed_tab_section' },
        events: { container: '#eventContainer', name: 'community_event_tab_section' },
        members: { container: '#memberContainer', name: 'community_member_tab_section' },
        about: { container: '#aboutContainer', name: 'community_about_tab_section' },
        approval_waiting: { container: '#approvalContainer', name: 'community_approval_tab_section' },
    };

    var loadedCommunityTabs = {};

    window.getCommunityTabBadgeCount = function (selector) {
        var $el = $(selector);
        if (!$el.length) return 0;
        var stored = parseInt($el.attr('data-count'), 10);
        if (!isNaN(stored)) return stored;
        return parseInt($el.text(), 10) || 0;
    };

    window.setCommunityTabBadge = function (selector, count) {
        var $el = $(selector);
        if (!$el.length) return;
        count = parseInt(count, 10) || 0;
        $el.attr('data-count', count);
        if (count > 0) {
            $el.text(count).show();
        } else {
            $el.text('').hide();
        }
    };

    function loadCommunityTab(tab_status, communityId, forceReload) {
        var config = tabConfig[tab_status];
        if (!config) return;

        var cacheKey = tab_status + '_' + communityId;
        if (!forceReload && loadedCommunityTabs[cacheKey]) {
            return;
        }

        var form_data = $.param({
            tab_status: tab_status,
            community_id: communityId
        });
        var baseRoute = "{{ route('cafe.sub-content', ['name'=>'__NAME__']) }}"
            .replace('__NAME__', config.name);

        $(config.container).load(baseRoute + "?" + form_data, null, function () {
            loadedCommunityTabs[cacheKey] = true;
            if (tab_status === 'feed') {
                if (typeof initQuillEditors === 'function') {
                    initQuillEditors();
                }
                var feedCountText = $('#feedContainer .feed-filter .filter-chip').first().find('.filter-count-badge').first().text();
                setCommunityTabBadge('#feedTabCount', feedCountText ? parseInt(feedCountText.trim(), 10) : 0);
            }
            if (tab_status === 'events') {
                var countText = $('#eventContainer .events-tab-filter[data-format="all"] .filter-count-badge').first().text();
                setCommunityTabBadge('#eventsTabCount', countText ? parseInt(countText.trim(), 10) : 0);
            }
        });
    }

    function refreshCommunityEventsTab() {
        loadCommunityTab('events', community_id, true);
    }

    function exitManageEventView() {
        var tabContent = document.querySelector('.tab-content');
        var manageEvent = document.querySelector('.manage-event');

        if (manageEvent) {
            manageEvent.classList.add('d-none');
        }
        if (tabContent) {
            tabContent.classList.remove('d-none');
        }

        $('#community-create-event-wrap').hide();
        $('#community-feed-edit-event-wrap').empty();
        $('.edit_data').addClass('d-none');
    }

    function switchTab(tab_status, btn) {
        var config = tabConfig[tab_status];
        if (!config) return;

        // Leaving Manage Event must restore Feed/Events/Members/About/Approval tabs
        exitManageEventView();

        $(".comm-tabs .ctab").removeClass("act");
        if (btn) {
            $(btn).addClass("act");
        } else {
            $('.comm-tabs .ctab[data-status="' + tab_status + '"]').addClass("act");
        }

        $(".page-tab-content").removeClass("active").hide();
        $(config.container).addClass("active").show();

        loadCommunityTab(tab_status, community_id);
    }

    $(function(){
        $('.event_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            var formEl = this;
            updateBreakdownDuration(formEl.querySelector('[name="end_date_online"]') || formEl);
            if (typeof formEl.checkValidity === 'function' && !formEl.checkValidity()) {
                formEl.reportValidity();
                return;
            }
            ajax_form(self, function(form, res){
               fetch_sub_content(
                '#manage_event_list',
                    "{!! route('cafe.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id,
                );
                refreshCommunityEventsTab();
                formEl.reset();
                if (typeof resetCommunityEventBannerField === 'function') {
                    resetCommunityEventBannerField(document.getElementById('community-create-event-wrap'));
                }
                if (typeof setMinEndDate === 'function') {
                    setMinEndDate(formEl);
                }
                $('#community-create-event-wrap').slideUp(200);
            });
        });

        loadCommunityTab('feed', community_id);

        // prefetch tab content on hover so the first click feels instant
        $(document).on("mouseenter", ".switch_tab", function () {
            loadCommunityTab($(this).attr("data-status"), community_id);
        });

        $(document).on('click', '#eventContainer .events-tab-filter', function () {
            var type = $(this).attr('data-format');
            $('#eventContainer .events-tab-filter').removeClass('act');
            $(this).addClass('act');
            $('#eventContainer .community-event-card').each(function () {
                $(this).toggle(type === 'all' || $(this).attr('data-format') === type);
            });
        });

        $(".filter_section").on("click", function(){

            var filter_status = $(this).attr("data-status");

            var obj ={
                'community_id':community_id,
                'filter_status':filter_status,
            }

            var form_data =$.param(obj);

            var url = "{{ route('cafe.sub-content', ['name'=>'manage_community_event_list']) }}?"+form_data;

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

            var url = "{{ route('cafe.sub-content', ['name'=>'manage_community_event_list']) }}?"+form_data;

            fetch_sub_content(
                '#manage_event_list',url
            );
        });

    });

    /* ── COMPOSE ── */
    function openCompose() {
        var expanded = document.getElementById('composeExpanded');
        var box = document.getElementById('composeBox');
        if (expanded) expanded.classList.add('open');
        if (box) box.classList.add('focused');
        setTimeout(function () {
            var title = document.getElementById('composeTitle');
            if (title) title.focus();
        }, 50);
    }

    function setComposeType(type, btn) {
        document.querySelectorAll('#composeBox .ctype-tab').forEach(b => b.classList.remove('act'));
        if (btn) btn.classList.add('act');
        var typeInput = document.getElementById('composeType');
        if (typeInput) typeInput.value = type;
        var linkField = document.getElementById('composeLinkField');
        if (linkField) {
            if (type === 'resource') {
                linkField.style.display = 'inline-flex';
                var linkInput = document.getElementById('composeLinkUrl');
                if (linkInput) linkInput.focus();
            } else {
                linkField.style.display = 'none';
            }
        }
        var pinWrap = document.getElementById('composePinWrap');
        var composeBox = document.getElementById('composeBox');
        var canPin = composeBox && composeBox.getAttribute('data-can-pin') === '1';
        if (pinWrap) {
            pinWrap.style.display = (canPin && type === 'post') ? '' : 'none';
            if (type !== 'post') {
                var pinCheck = document.getElementById('composePinCheck');
                var pinHidden = document.getElementById('composeIsPinned');
                if (pinCheck) pinCheck.checked = false;
                if (pinHidden) pinHidden.value = '0';
            }
        }
        var submitBtn = document.querySelector('#composeBox .compose-submit');
        if (submitBtn) {
            submitBtn.innerHTML = type === 'resource'
                ? '<i class="fi fi-rr-paper-plane me-1"></i> Share Resource'
                : '<i class="fi fi-rr-paper-plane me-1"></i> Post';
        }
    }

    function showFileName(input) {
        var fileText = document.getElementById('fileText');
        if (!fileText) return;
        fileText.innerText = (input.files && input.files.length > 0) ? input.files[0].name : '';
    }

    function submitPost() {
        // Create is handled by compose form ajax submit
    }

    /* ── LIKE ── */
    function likeMembersLabel(count) {
        count = parseInt(count, 10) || 0;
        return count === 1 ? 'Member' : 'Members';
    }

    function syncPostLikeUi(postId, liked, count) {
        count = parseInt(count, 10) || 0;
        liked = !!liked;

        document.querySelectorAll('.post-like-btn[data-post-id="' + postId + '"]').forEach(function (el) {
            el.classList.toggle('liked', liked);
            var icon = el.querySelector('.post-like-icon');
            if (icon) {
                icon.className = 'fi post-like-icon ' + (liked ? 'fi-sr-heart' : 'fi-rr-heart');
            }
            var label = el.querySelector('.post-like-label');
            if (label) {
                label.textContent = liked ? 'Liked it.' : 'Like it';
            }
        });

        document.querySelectorAll('.post-liked-by-summary[data-post-id="' + postId + '"]').forEach(function (el) {
            var countEl = el.querySelector('.post-liked-by-count');
            var membersEl = el.querySelector('.post-liked-by-members-label');
            if (count > 0) {
                el.style.display = '';
                if (countEl) countEl.textContent = count;
                if (membersEl) membersEl.textContent = likeMembersLabel(count);
                if (el.tagName === 'BUTTON') {
                    el.classList.add('open_modal_page');
                }
            } else {
                el.style.display = 'none';
                if (countEl) countEl.textContent = '';
                if (membersEl) membersEl.textContent = 'Members';
                if (el.tagName === 'BUTTON') {
                    el.classList.remove('open_modal_page');
                }
            }
        });
    }

    window.toggleLike = function (btn) {
        var postId = btn.getAttribute('data-post-id');
        if (!postId) return;

        $.post("{{ route('ajax-post', ['name' => 'community_post_like_toggle']) }}", {
            _token: "{{ csrf_token() }}",
            post_id: postId
        })
        .done(function (res) {
            syncPostLikeUi(postId, res.liked, res.likes_count);
        })
        .fail(function (err) {
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to update like.', 'error');
            }
        });
    };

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

    function formatEventRsvpCountLabel(count) {
        var n = Math.max(0, parseInt(count, 10) || 0);
        return n > 0 ? ('+' + n + ' going') : '';
    }

    function syncCommunityEventRegistrationUi(card, eventId, registered, registrationsCount) {
        if (!card) {
            return;
        }

        var registerBtn = card.querySelector('.rsvp[data-event-id="' + eventId + '"]')
            || card.querySelector('.rsvp');
        var cancelBtn = card.querySelector('.community-event-cancel-reg[data-event-id="' + eventId + '"]')
            || card.querySelector('.community-event-cancel-reg');

        if (registerBtn) {
            if (registered) {
                registerBtn.className = 'btn gen_btn rsvp going';
                registerBtn.innerHTML = '<i class="fi fi-rr-badge-check"></i> You\'ve Registered';
                registerBtn.disabled = true;
            } else {
                registerBtn.className = 'btn gen_btn rsvp';
                registerBtn.innerHTML = '<i class="fi fi-rr-check"></i> Register';
                registerBtn.disabled = false;
            }
        }

        if (cancelBtn) {
            cancelBtn.style.display = registered ? '' : 'none';
        }

        if (typeof registrationsCount !== 'undefined') {
            var countEl = card.querySelector('.event-rsvp-count[data-event-id="' + eventId + '"]')
                || card.querySelector('.event-rsvp-count');
            if (countEl) {
                var label = formatEventRsvpCountLabel(registrationsCount);
                countEl.textContent = label;
                countEl.style.display = label ? '' : 'none';
            }
        }
    }

    /* ── FREE EVENT REGISTER (seat_reservation_memberships) ── */
    function registerCommunityEvent(btn) {
        if (!btn || btn.classList.contains('going') || btn.disabled) {
            return;
        }

        var eventId = btn.getAttribute('data-event-id');
        var memberId = btn.getAttribute('data-member-id') || communityRegisterMemberId;
        var admissionType = (btn.getAttribute('data-admission-type') || 'free').toLowerCase();

        if (admissionType === 'paid') {
            return;
        }

        if (!eventId) {
            return;
        }

        swal({
            title: 'Register for this event?',
            text: 'Confirm to reserve your seat (free).',
            type: 'warning',
            showCancelButton: true,
            confirmButtonClass: 'btn-success',
            cancelButtonClass: 'btn-info',
            confirmButtonText: 'Yes, register',
            cancelButtonText: 'No, cancel',
        }, function (isConfirm) {
            if (!isConfirm) {
                return;
            }

            var registerPayload = {
                _token: "{{ csrf_token() }}",
                event_id: eventId
            };
            if (memberId) {
                registerPayload.member_id = memberId;
            }

            $.post("{{ route('ajax-post', ['name' => 'community_event_register_free']) }}", registerPayload)
            .done(function (res) {
                var card = btn.closest('.rc-card');
                syncCommunityEventRegistrationUi(card, eventId, true, res.registrations_count);

                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg || 'Registered successfully.', 'success');
                } else if (typeof showToast === 'function') {
                    showToast(res.msg || 'Registered successfully.');
                }
            })
            .fail(function (err) {
                var msg = typeof err_msg === 'function' ? err_msg(err) : 'Unable to register for this event.';
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(msg, 'error');
                }
            });
        });
    }

    function cancelCommunityEventRegistration(btn) {
        if (!btn) {
            return;
        }

        var eventId = btn.getAttribute('data-event-id');
        if (!eventId) {
            return;
        }

        swal({
            title: 'Cancel registration?',
            text: 'Are you sure you want to cancel your registration for this event?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonClass: 'btn-danger',
            cancelButtonClass: 'btn-info',
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
        }, function (isConfirm) {
            if (!isConfirm) {
                return;
            }

            $.post("{{ route('ajax-post', ['name' => 'community_event_cancel_registration']) }}", {
                _token: "{{ csrf_token() }}",
                event_id: eventId,
            })
            .done(function (res) {
                var card = btn.closest('.rc-card');
                syncCommunityEventRegistrationUi(card, eventId, false, res.registrations_count);

                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg || 'Registration cancelled.', 'success');
                } else if (typeof showToast === 'function') {
                    showToast(res.msg || 'Registration cancelled.');
                }
            })
            .fail(function (err) {
                var msg = typeof err_msg === 'function' ? err_msg(err) : 'Unable to cancel registration.';
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(msg, 'error');
                }
            });
        });
    }

    /* ── COMMENTS (window.* so feed tab AJAX markup can call them) ── */
    window.toggleComments = function (id) {
        const el = document.getElementById(id);
        if (!el) return;

        // Keep the whole thread (and write-comment field) visible; only expand/collapse the list
        el.style.display = '';
        var inputRow = el.querySelector('.comment-input-row');
        if (inputRow) inputRow.style.display = '';

        var list = el.querySelector('.comment-list');
        if (list) {
            var isHidden = list.style.display === 'none' || list.getAttribute('data-collapsed') === '1';
            if (isHidden) {
                list.style.display = '';
                list.removeAttribute('data-collapsed');
            } else {
                list.style.display = 'none';
                list.setAttribute('data-collapsed', '1');
            }
        }

        var input = el.querySelector('.comment-input');
        if (input) {
            input.focus();
            if (typeof input.scrollIntoView === 'function') {
                input.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    };

    window.updateCommentCount = function (postId, count) {
        count = parseInt(count, 10) || 0;
        document.querySelectorAll('.post-comment-btn[data-post-id="' + postId + '"]').forEach(function (btn) {
            var el = btn.querySelector('.post-comment-count');
            if (count > 0) {
                btn.style.display = '';
                if (el) {
                    el.textContent = count;
                }
            } else {
                btn.style.display = 'none';
                if (el) {
                    el.textContent = '';
                }
            }
        });
        document.querySelectorAll('.post-comment-sep[data-post-id="' + postId + '"]').forEach(function (sep) {
            sep.style.display = count > 0 ? '' : 'none';
        });
        document.querySelectorAll('.post-responded-block[data-post-id="' + postId + '"]').forEach(function (el) {
            el.style.display = count > 0 ? '' : 'none';
        });
        document.querySelectorAll('.post-responded-count[data-post-id="' + postId + '"]').forEach(function (el) {
            el.textContent = count + (count === 1 ? ' person' : ' people');
        });
    };

    window.submitComment = function (el) {
        var row = el.closest('.comment-input-row');
        var thread = el.closest('.comment-thread');
        if (!row || !thread) return;

        var input = row.querySelector('.comment-input');
        var postId = thread.getAttribute('data-post-id');
        var body = (input && input.value || '').trim();
        if (!postId || !body) return;

        var btn = row.querySelector('button');
        if (btn) btn.disabled = true;

        $.post("{{ route('ajax-post', ['name' => 'community_post_comment_store']) }}", {
            _token: "{{ csrf_token() }}",
            post_id: postId,
            body: body
        })
        .done(function (res) {
            var list = thread.querySelector('.comment-list');
            if (list && res.html) {
                list.style.display = '';
                list.removeAttribute('data-collapsed');
                list.insertAdjacentHTML('beforeend', res.html);
            }
            if (input) input.value = '';
            window.updateCommentCount(postId, res.comments_count);
        })
        .fail(function (err) {
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to post comment.', 'error');
            }
        })
        .always(function () {
            if (btn) btn.disabled = false;
        });
    };

    window.startCommentEdit = function (el) {
        var row = el.closest('.comment-row');
        if (!row) return;
        var text = row.querySelector('.comment-text');
        var wrap = row.querySelector('.comment-edit-wrap');
        var input = row.querySelector('.comment-edit-input');
        if (!text || !wrap || !input) return;
        input.value = (text.textContent || '').trim();
        text.style.display = 'none';
        wrap.style.display = 'block';
        input.focus();
    };

    window.cancelCommentEdit = function (el) {
        var row = el.closest('.comment-row');
        if (!row) return;
        var text = row.querySelector('.comment-text');
        var wrap = row.querySelector('.comment-edit-wrap');
        if (text) text.style.display = '';
        if (wrap) wrap.style.display = 'none';
    };

    window.saveCommentEdit = function (el) {
        var row = el.closest('.comment-row');
        if (!row) return;
        var commentId = row.getAttribute('data-comment-id');
        var input = row.querySelector('.comment-edit-input');
        var body = (input && input.value || '').trim();
        if (!commentId || !body) return;

        $.post("{{ route('ajax-post', ['name' => 'community_post_comment_update']) }}", {
            _token: "{{ csrf_token() }}",
            comment_id: commentId,
            body: body
        })
        .done(function (res) {
            var text = row.querySelector('.comment-text');
            if (text) {
                text.textContent = res.body || body;
                text.style.display = '';
            }
            var wrap = row.querySelector('.comment-edit-wrap');
            if (wrap) wrap.style.display = 'none';
        })
        .fail(function (err) {
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to update comment.', 'error');
            }
        });
    };

    window.deleteComment = function (el) {
        var row = el.closest('.comment-row');
        if (!row) return;
        var commentId = row.getAttribute('data-comment-id');
        if (!commentId) return;

        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this comment!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
        }, function (isConfirm) {
            if (!isConfirm) return;

            $.post("{{ route('ajax-post', ['name' => 'community_post_comment_delete']) }}", {
                _token: "{{ csrf_token() }}",
                comment_id: commentId
            })
            .done(function (res) {
                row.remove();
                if (res.post_id) {
                    window.updateCommentCount(res.post_id, res.comments_count);
                }
            })
            .fail(function (err) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to delete comment.', 'error');
                }
            });
        });
    };

    function pinCommunityPost(postId, pinned, el) {
        $.post("{{ route('ajax-post', ['name' => 'community_post_pin']) }}", {
            _token: "{{ csrf_token() }}",
            post_id: postId,
            is_pinned: pinned ? 1 : 0
        })
        .done(function (res) {
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(res.msg);
            }
            if (typeof loadedCommunityTabs !== 'undefined') {
                delete loadedCommunityTabs['feed_' + community_id];
            }
            if (typeof loadCommunityTab === 'function') {
                loadCommunityTab('feed', community_id, true);
            }
        })
        .fail(function (err) {
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to pin this post.', 'error');
            }
        });
    }

    function deleteCommunityPost(postId, el) {
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this post!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
        }, function (isConfirm) {
            if (!isConfirm) return;

            $.post("{{ route('ajax-post', ['name' => 'community_post_delete']) }}", {
                _token: "{{ csrf_token() }}",
                post_id: postId
            })
            .done(function (res) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg);
                }
                if (typeof loadedCommunityTabs !== 'undefined') {
                    delete loadedCommunityTabs['feed_' + community_id];
                }
                if (typeof loadCommunityTab === 'function') {
                    loadCommunityTab('feed', community_id, true);
                } else {
                    var card = el && el.closest ? el.closest('.rc-card.post') : null;
                    if (card) card.remove();
                }
            })
            .fail(function (err) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to delete post.', 'error');
                }
            });
        });
    }

    function deleteCommunityEvent(eventId, el) {
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
        }, function (isConfirm) {
            if (!isConfirm) return;

            $.post("{{ route('ajax-post', ['name' => 'delete_community_event']) }}", {
                _token: "{{ csrf_token() }}",
                delete_id: eventId
            })
            .done(function (res) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(res.msg);
                }
                if (typeof loadedCommunityTabs !== 'undefined') {
                    delete loadedCommunityTabs['feed_' + community_id];
                    delete loadedCommunityTabs['events_' + community_id];
                }
                if (typeof loadCommunityTab === 'function') {
                    loadCommunityTab('feed', community_id, true);
                } else {
                    var card = el && el.closest ? el.closest('.rc-card.post') : null;
                    if (card) card.remove();
                }
                if (typeof refreshCommunityEventsTab === 'function') {
                    refreshCommunityEventsTab();
                }
            })
            .fail(function (err) {
                if (typeof pop_up_msg === 'function') {
                    pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Unable to delete event.', 'error');
                }
            });
        });
    }

    function editCommunityEvent(eventId, btn) {
        if (!eventId) return;

        var $card = btn ? $(btn).closest('.rc-card.post.event') : $();
        if (!$card.length) {
            $card = $('.rc-card.post.event[data-event-id="' + eventId + '"]').first();
        }
        if (!$card.length) return;

        if (window._activeEventEditCard && window._activeEventEditCard[0] === $card[0]) {
            return;
        }

        closeCommunityEventEditForm();

        var $editSlot = $card.find('.event-body-edit').first();
        if (!$editSlot.length) return;

        $card.find('.event-body-view').hide();
        $card.find('.event-actions-view').hide();
        $editSlot.html('<div class="light-text p-2">Loading…</div>').show();
        window._activeEventEditCard = $card;

        fetch_sub_content(
            $editSlot,
            "{!! route('cafe.sub-content', ['name'=>'edit_community_event_form','action'=>'edit']) !!}&edit_id=" + eventId,
            function () {
                if (typeof initCommunityEventAudienceSelect === 'function') {
                    initCommunityEventAudienceSelect($editSlot);
                }
                if (typeof initQuillEditors === 'function') {
                    initQuillEditors();
                }
                if (typeof initCommunityEventBannerField === 'function') {
                    initCommunityEventBannerField($editSlot.get(0));
                }
            }
        );
    }

    function closeCommunityEventEditForm() {
        $('.edit_data').addClass('d-none');
        $('#community-feed-edit-event-wrap').empty();

        if (window._activeEventEditCard && window._activeEventEditCard.length) {
            window._activeEventEditCard.find('.event-body-edit').hide().empty();
            window._activeEventEditCard.find('.event-body-view').show();
            window._activeEventEditCard.find('.event-actions-view').show();
            window._activeEventEditCard = null;
        }
    }

    function initCommunityEventAudienceSelect(context) {
        var $root = context ? $(context) : $(document);
        var $form = $root.is('#edit-community-event-form')
            ? $root
            : $root.find('#edit-community-event-form').first();
        if (!$form.length) {
            $form = $('#edit-community-event-form').last();
        }
        if (!$form.length || typeof $.fn.select2 !== 'function') return;

        var $audienceSelect = $form.find('.select2-multiple');
        if (!$audienceSelect.length) return;

        if ($audienceSelect.hasClass('select2-hidden-accessible')) {
            try { $audienceSelect.select2('destroy'); } catch (e) {}
        }

        $audienceSelect.select2({
            theme: 'bootstrap-5',
            placeholder: 'Select Audience',
            allowClear: true,
            width: '100%',
            dropdownParent: $form
        });
    }

    function afterCommunityEventUpdated() {
        if (typeof closeCommunityEventEditForm === 'function') {
            closeCommunityEventEditForm();
        }
        if (typeof loadedCommunityTabs !== 'undefined') {
            delete loadedCommunityTabs['feed_' + community_id];
            delete loadedCommunityTabs['events_' + community_id];
        }
        if (typeof loadCommunityTab === 'function') {
            var $feed = $('#feedContainer');
            if ($feed.length && $feed.is(':visible')) {
                loadCommunityTab('feed', community_id, true);
            }
        }
        if (typeof refreshCommunityEventsTab === 'function') {
            refreshCommunityEventsTab();
        }
    }

    /* ── EVENT CREATE (Events tab → existing create form) ── */
    function openEventModal() {
        const tabContent = document.querySelector('.tab-content');
        const manageEvent = document.querySelector('.manage-event');
        const composeExpanded = document.getElementById('composeExpanded');

        if (composeExpanded) composeExpanded.classList.remove('open');

        if (manageEvent && manageEvent.classList.contains('d-none')) {
            if (tabContent) tabContent.classList.add('d-none');
            manageEvent.classList.remove('d-none');
            fetch_sub_content(
                '#manage_event_list',
                "{!! route('cafe.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id
            );
            document.querySelectorAll('.ctab').forEach(el => {
                el.classList.remove('act');
            });
        }

        $('#community-create-event-wrap').slideDown(200);
        const form = document.querySelector('#community-create-event-wrap .event_form') || document.querySelector('.create-event-form form');
        if (typeof setMinEndDate === 'function') {
            setMinEndDate(form);
        }
        if (form) {
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function closeEventModal() {
        $('.create-event-form').slideUp(200);
    }

    function closeModalOutside(e) {
        return;
    }

    function submitEvent() {
        return;
    }

    /* ── FEED FILTER ── */
    // function filterFeed(type, btn) {
    //     document.querySelectorAll('.feed-filter .filter-chip').forEach(b => b.classList.remove('act'));
    //     btn.classList.add('act');
    //     const cards = document.querySelectorAll('#tab-feed [data-type]');
    //     cards.forEach(c => {
    //         c.style.display = (type === 'all' || c.dataset.type === type) ? '' : 'none';
    //     });
    // }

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
    var manageBtn = document.querySelector('.manage-btn');
    if (manageBtn) manageBtn.addEventListener('click', function () {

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
                "{!! route('cafe.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id,
            );

            // remove active tabs
            document.querySelectorAll('.ctab').forEach(el => {
                el.classList.remove('act');
            });

        }
        // IF MANAGE EVENT IS ALREADY OPEN
        else {
            switchTab('feed');
        }
    });

    /* ── DATE / TIME VALIDATION (same as cafe host create course) ── */
    const MIN_EVENT_START_DATE = '2026-10-01';

    function getEventDateEls(el) {
        const form = (el && el.closest) ? el.closest('form') : document.querySelector('.event_form');
        if (!form) return {};
        return {
            startDate: form.querySelector('[name="start_date_online"]'),
            endDate: form.querySelector('[name="end_date_online"]'),
            startTime: form.querySelector('[name="start_time_online"]'),
            endTime: form.querySelector('[name="end_time_online"]'),
            regDeadline: form.querySelector('[name="registration_deadline_online"]'),
        };
    }

    function updateBreakdownDuration(el) {
        const { startDate, endDate, startTime, endTime } = getEventDateEls(el);
        if (!endDate) return;

        endDate.setCustomValidity('');

        const sd = startDate ? startDate.value : '';
        const st = startTime ? startTime.value : '';
        const ed = endDate.value;
        const et = endTime ? endTime.value : '';

        if (sd && st && ed && et) {
            const start = new Date(`${sd}T${st}`);
            const end   = new Date(`${ed}T${et}`);

            if (end <= start) {
                endDate.setCustomValidity('End date/time must be greater than start date/time');
                endDate.reportValidity();
            }
        }
    }

    function setMinEndDate(el) {
        const { startDate, endDate, regDeadline } = getEventDateEls(el);
        const startVal = startDate ? startDate.value : '';

        if (startDate) startDate.min = MIN_EVENT_START_DATE;
        if (endDate) endDate.min = startVal || MIN_EVENT_START_DATE;

        constrainRegDeadline(regDeadline, startVal);
    }

    function constrainRegDeadline(el, startDate) {
        if (!el) return;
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

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setMinEndDate(); });
    } else {
        setMinEndDate();
    }

    /* ── CREATE EVENT FORM ── */
    $("#community-create-event-wrap").hide();
    $(".create-event-btn").click(function(){
        $('#community-feed-edit-event-wrap').empty();
        $("#community-create-event-wrap").slideToggle(200, function () {
            if (typeof initCommunityEventBannerField === 'function') {
                initCommunityEventBannerField(document.getElementById('community-create-event-wrap'));
            }
        });
        setMinEndDate(document.querySelector('#community-create-event-wrap form'));
    });

    $(".cancel-event-btn").click(function () {
        $(this).closest("form")[0].reset();
        $("#community-create-event-wrap").slideUp(200);
    });

    /* ── SESSION FORMAT ── */
    const sessionFormat = document.getElementById('sessionFormat');
    const sessionLinkField = document.getElementById('sessionLinkField');
    const venueField = document.getElementById('venueField');

    if (sessionFormat) sessionFormat.addEventListener('change', function () {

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
    $('#community-create-event-wrap .select2-multiple').select2({
        theme: 'bootstrap-5',
        placeholder: "Select Audience",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#community-create-event-wrap')
    });

    if (typeof initCommunityEventBannerField === 'function') {
        var createEventWrap = document.getElementById('community-create-event-wrap');
        if (createEventWrap) initCommunityEventBannerField(createEventWrap);
    }

    /* ── ADMISSION TYPE ── */
    const admissionType = document.getElementById('admissionType');
    const ticketPrice = document.getElementById('ticketPrice');
    const admissionCurrency = document.getElementById('admissionCurrency');

    if (admissionType) admissionType.addEventListener('change', function () {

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
