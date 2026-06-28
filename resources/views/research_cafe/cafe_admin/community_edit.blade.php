@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Edit Community @endpush
@push('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css"rel="stylesheet"/>
{{-- <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet"> --}}
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
    .gen-badge.country {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .gen-badge.campus {
        background: var(--accent-soft);
        color: var(--accent);
    }
    /* ── TYPE CARDS ── */
    .type-card {
        border-radius: var(--radius);
        border: 2px solid var(--border);
        background: var(--surface);
        padding: 20px 22px;
        cursor: pointer;
        transition: all .18s;
        position: relative;
        overflow: hidden;
        height: 100%;
        text-align: center;
    }
    .type-card:hover {
        border-color: #d2cde5;
    }
    .type-card.active[data-target="countryForm"] {
        border-color: var(--primary);
        background: var(--primary-soft);
    }
    .type-card.active[data-target="campusForm"] {
        border-color: var(--accent);
        background: var(--accent-soft);
    }
    .type-card .type-stripe {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .type-card .type-check {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #fff;
        text-align: center;
        line-height: 22px;
    }
    .type-card.active .type-check {
        display: block;
    }
    .type-card .type-check-country {
        background: var(--primary);
    }
    .type-card .type-check-campus {
        background: var(--accent);
    }
    .type-card .type-icon {
        font-size: 26px;
        margin: 10px 0;
    }
    .type-card .type-icon .fi {
        font-size: 26px;
    }
    .type-card .type-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 4px;
    }
    .type-card .type-desc {
        font-size: 13px;
        color: var(--text-mid);
        line-height: 1.6;
    }
    .type-stripe-country {
        background: linear-gradient(90deg, #1e1b3a, var(--primary));
    }
    .type-stripe-campus {
        background: linear-gradient(90deg, var(--accent), var(--accent-light));
    }
    .type-icon-country {
        color: var(--primary);
    }
    .type-icon-campus {
        color: var(--accent);
    }
    /* ── EMPTY STATE ── */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-muted);
    }
    .empty-state .empty-state-ic {
        font-size: 32px;
        color: var(--text-faint);
        margin-bottom: 12px;
    }
    .empty-state .empty-state-t {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 4px;
    }
    .empty-state-hint {
        font-size: 13px;
        color: var(--text-muted);
    }
    /* ── FORM SECTIONS ── */
    .fsec {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        margin-bottom: 16px;
    }
    .fsec .fsec-head {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .fsec .fsec-head .fsec-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        background: var(--primary);
    }
    .fsec .fsec-head .fsec-head-icon {
        color: var(--primary);
        font-size: 20px;
        flex-shrink: 0;
        margin-top: 5px;
    }
    .fsec .fsec-head .fsec-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
    }
    .fsec .fsec-head .fsec-sub {
        font-size: 12.5px;
        color: var(--text-muted);
        font-weight: 500;
    }
    .fsec .fsec-body {
        padding: 20px 22px;
    }
    /* ── FIELDS ── */
    .field-hint {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
    }
    .hr-divider {
        border-color: var(--border);
        margin: 16px 0;
    }
    /* ── AUDIENCE TOGGLES ── */
    .aud-card {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 11px 12px;
        cursor: pointer;
        transition: all .16s;
        display: flex;
        align-items: center;
        gap: 9px;
        user-select: none;
        height: 100%;
    }
    .aud-card:hover {
        border-color: var(--border);
        background: var(--surface-alt);
    }
    .aud-card.sel-i {
        background: var(--surface-alt);
    }
    .aud-card.sel-o {
        border-color: var(--accent);
        background: var(--accent-soft);
    }
    .aud-ic {
        width: 32px;
        height: 32px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: var(--primary-soft);
    }
    .aud-ic .fi {
        font-size: 15px;
        color: var(--text-muted);
    }
    .aud-nm {
        font-size: 12px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.3;
    }
    .aud-sub {
        font-size: 10px;
        color: var(--text-muted);
        margin-top: 1px;
        font-weight: 500;
    }
    .aud-check {
        margin-left: auto;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        opacity: 0;
        transition: opacity .15s;
        background: var(--primary)
    }
    .aud-check .fi {
        font-size: 7px;
    }
    .aud-card.sel-i .aud-check,
    .aud-card.sel-o .aud-check {
        opacity: 1;
    }
    .selected-aud{
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }
    /* Preview */
    .preview-comm {
        border-radius: var(--radius-sm);
        overflow: hidden;
        border: 1px solid var(--border);
    }
    .preview-stripe {
        height: 4px;
        background: linear-gradient(90deg, rgb(30, 34, 85), rgb(59, 63, 158));
    }
    .preview-inner {
        padding: 14px;
        background: var(--surface-alt);
    }
    .preview-nm {
        font-size: 14px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 3px;
    }
    .preview-loc {
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 500;
    }
    .preview-loc .fi {
        color: #75747e;
        top: 2px;
        position: relative;
        margin-right: 2px;
    }
    .preview-desc {
        font-size: 12px;
        color: var(--text-mid);
        line-height: 1.6;
        margin-bottom: 8px;
    }
    .preview-aud {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }
    .preview-caption {
        font-size: 11px;
        color: var(--text-faint);
        text-align: center;
        margin-top: 9px;
    }
    /* Checklist */
    .checklist {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .checklist .cl-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        padding: 5px 0;
        border-bottom: 1px solid var(--border);
    }
    .checklist .cl-item:last-child {
        border-bottom: none;
    }
    .checklist .cl-item .cl-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: var(--surface-alt);
    }
    .checklist .cl-item.cl-done .cl-dot {
        background: var(--success-soft);
        color: var(--success);
    }
    .checklist .cl-item.cl-done .cl-text {
        color: var(--navy);
        font-weight: 600;
    }
    .checklist .cl-item .cl-dot .fi {
        font-size: 8px;
    }
    .cl-summary {
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        background: var(--surface-alt);
        color: var(--text-muted);
    }
    /* Tips */
    .tip-row {
        display: flex;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 10px;
    }
    .tip-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    .tip-row .fi {
        color: var(--primary);
        font-size: 13px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .tip-text {
        font-size: 12px;
        color: var(--text-mid);
        line-height: 1.65;
    }
    /* ── Search area ── */
    .search-area {
        margin-bottom: 6px;
    }
    .search-wrap {
        position: relative;
    }
    .search-wrap svg {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        stroke: #aaa;
        pointer-events: none;
    }
    /* ── Dropdown ── */
    .dropdown {
        border: 1px solid #e4e0ff;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(108, 99, 255, 0.10);
        margin-top: 5px;
        display: none;
    }
    .dropdown.open {
        display: block;
    }
    .d-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-bottom: 1px solid #f2f0ff;
        cursor: pointer;
        transition: background 0.12s;
    }
    .d-row:last-child {
        border-bottom: none;
    }
    .d-row:hover {
        background: #f7f5ff;
    }
    .d-row.hidden {
        display: none;
    }
    .avatar {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: var(--primary-soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
        border: 1.5px solid var(--border);
    }
    .d-name {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }
    .d-meta {
        font-size: 12px;
        color: #9996bb;
        margin-top: 1px;
    }
    /* No results */
    .no-results {
        padding: 16px;
        font-size: 13px;
        color: #bbb;
        text-align: center;
        display: none;
    }
    .empty-msg {
        font-size: 13px;
        color: #ccc;
    }
    /* ── Selected card ── */
    .sel-card {
        display: flex;
        align-items: center;
        gap: 12px;
        animation: popIn 0.18s ease;
        align-items: center;
        justify-content: space-between;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        position: relative;
    }
    @keyframes popIn {
        from {
            opacity: 0;
            transform: translateY(4px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .sel-avatar {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #fff;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
        border: 1.5px solid var(--border);
    }
    .sel-body {
        flex: 1;
    }
    .sel-name {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }
    .sel-role, .sel-institution {
        font-size: 12px;
        color: #7774a0;
        margin-top: 2px;
    }
    .sel-remove {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: none;
        cursor: pointer;
        font-size: 20px;
        color: #c5c2de;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: color 0.15s, background 0.15s;
    }
    .sel-remove:hover {
        color: #e04b4b;
        background: #fdeaea;
    }

    .success-wrap {
        animation: pop .3s cubic-bezier(.2,.8,.4,1);
        text-align: center;
        padding: 60px 30px;
    }
    .success-ic {
        font-size: 52px;
        color: var(--success);
        margin-bottom: 14px;
    }
    .success-t {
        font-size: 22px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 8px;
    }
    .success-s {
        font-size: 14px;
        color: var(--text-mid);
        line-height: 1.7;
        margin-bottom: 24px;
    }
    .success-btns {
        display: flex;
        gap: 10px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .success-page-hidden { display: none; }

    #campusForm .fsec .fsec-head .fsec-num{
        background: var(--accent);
    }
    #campusForm .preview-stripe {
        background: linear-gradient(90deg, rgb(184, 58, 16), rgb(233, 84, 28));
    }
    #campusForm .preview-flag {
        color: var(--accent);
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

    /* //New */

    .type-card.disabled {
        pointer-events: none;
        opacity: .7;
    }



</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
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
                                <div class="sec-eyebrow">Community Edit</div>
                                <h1>Create a Community</h1>
                                <p class="hero-sub">Set up a new country or campus community for Research Café. Choose your community type, fill in the details, and assign your team — it only takes a few minutes.</p>

                                <div class="hero-badges">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        Country Community
                                    </span>
                                    <span class="gen-badge ms-1 campus">
                                        <i class="fi fi-rr-bank fi-sm"></i>
                                        Campus Community
                                    </span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">1</div>
                                        <div class="stat-label">Pick Type</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">2</div>
                                        <div class="stat-label">Fill Details</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">3</div>
                                        <div class="stat-label">Assign People</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">4</div>
                                        <div class="stat-label">Publish</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
				<div id="mainPage">
					<!-- Community Table -->
					<div class="sec-label">
						Create a Community
					</div>
					<span class="sec-label-sub">Set up a new country or campus community. Fields marked * are required before publishing.</span>

					<!-- TYPE SELECTOR -->
                    <input type="hidden" id="communityType" value="{{ $community->community_type }}">
					<div class="row g-3 mb-4 mt-1">
						<div class="col-md-6">
							<div class="type-card" data-target="countryForm">
								<div class="type-stripe type-stripe-country"></div>
								<div class="type-check type-check-country" id="chkCountry"><i class="fi fi-rr-check"></i></div>
								<div class="type-icon"><i class="fi fi-rr-globe type-icon-country"></i></div>
								<div class="type-name">Country Community</div>
								<div class="type-desc">A national-level hub open to researchers and academics across an entire country. Includes advisor, secretary and national events.</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="type-card" data-target="campusForm">
								<div class="type-stripe type-stripe-campus"></div>
								<div class="type-check type-check-campus" id="chkCampus"><i class="fi fi-rr-check"></i></div>
								<div class="type-icon"><i class="fi fi-rr-bank type-icon-campus"></i></div>
								<div class="type-name">Campus Community</div>
								<div class="type-desc">A practice-focused hub for students at a specific university — BSc, MSc and PhD students learning and growing together on campus.</div>
							</div>
						</div>
					</div>
					<!-- EMPTY STATE -->
					<div id="emptyState" class="empty-state">
						<div class="empty-state-ic"><i class="fi fi-rr-cursor"></i></div>
						<div class="empty-state-t">Select a community type above to begin</div>
						<div class="empty-state-hint">The form will adapt based on whether you're creating a country or campus community.</div>
					</div>
					<!-- FORM AREA -->
					<div class="formArea">
						<!-- Forms -->
						<div id="countryForm" class="community-form d-none">
                            <form method="POST" action="{{route('admin.ajax-post', ['name'=>'update_community'])}}"  class="community_form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <input type="hidden" name="community_type" value="country">
                                <input type="hidden" id="btn_action_type" name="action_type" value="draft" />
                                <input type="hidden" name="community_id" value="{{ $community->id }}">
                                <div class="row g-4 align-items-start">
                                    <!-- MAIN COLUMN -->
                                    <div class="col-lg-8">
                                        <!-- 1. Basic Info -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">1</div>
                                                <i class="fi fi-rr-info fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Basic Information</div>
                                                    <div class="fsec-sub">Core details shown publicly on the community card</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <div class="row">
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Community Name <span class="req">*</span></label>
                                                        <input type="text" name="community_name" value="{{ $community->community_name }}" class="form-control" id="fName" placeholder="e.g. United Kingdom Community"/>
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Short Description <span class="req">*</span></label>
                                                        <input type="text" name="short_description" value="{{ $community->short_description }}" class="form-control" id="fShort" maxlength="120" placeholder="One sentence shown on the community card (max 120 chars)"/>
                                                        <span class="field-hint"><span id="charCount">120</span> characters remaining</span>
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Community Bio <span class="req">*</span></label>
                                                        <textarea class="form-control" name="community_bio" id="fBio" placeholder="A fuller description shown on the community profile page…">{{ $community->community_bio }}</textarea>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Country <span class="req">*</span></label>
                                                        <select class="form-control" name="country_id" id="fCountry">
                                                            <option value="">Select country…</option>
                                                            @foreach($countries as $country)
                                                                <option value="{{ $country->id }}"
                                                                    {{ $community->country_id == $country->id ? 'selected' : '' }}>
                                                                    {{ $country->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Region / City <span class="req">*</span></label>
                                                        <input type="text" name="city" value="{{ $community->city }}" class="form-control" placeholder="e.g. London, Birmingham…"/>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- 2. Target Audience -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">2</div>
                                                <i class="fi fi-rr-users fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Target Audience</div>
                                                    <div class="fsec-sub">Who is this community open to?</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <label class="form-label">Audience <span class="req">*</span></label>
                                                <div class="row g-2" id="audienceGrid">
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Bachelor\'s Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Bachelor's Students" class="d-none" {{ in_array("Bachelor's Students", $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-graduation-cap"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">Bachelor's Students</div>
                                                                <div class="aud-sub">Undergraduate (BSc / BA)</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Master\'s Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Master's Students" class="d-none" {{ in_array("Master's Students", $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-book-open-cover"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">Master's Students</div>
                                                                <div class="aud-sub">Postgraduate (MSc / MA / MBA)</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('MPhil Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="MPhil Students" class="d-none" {{ in_array('MPhil Students', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-microscope"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">MPhil Students</div>
                                                                <div class="aud-sub">Master of Philosophy</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('PhD Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="PhD Students" class="d-none" {{ in_array('PhD Students', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-flask"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">PhD Students</div>
                                                                <div class="aud-sub">Doctoral researchers</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Academics', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Academics" class="d-none" {{ in_array('Academics', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-chalkboard-user"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">Academics</div>
                                                                <div class="aud-sub">Faculty &amp; researchers</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="selected-aud mt-3" id="selectedAudienceBadges">
                                                    @foreach($selectedAudiences as $audience)
                                                        <span class="gen-badge">
                                                            {{ $audience }}
                                                        </span>
                                                    @endforeach
                                                    {{-- <span class="gen-badge">
                                                        <i class="fi fi-rr-graduation-cap"></i>
                                                        Bachelor's Students
                                                    </span>
                                                    <span class="gen-badge">
                                                        <i class="fi fi-rr-book-open-cover"></i>
                                                        Master's Students
                                                    </span>
                                                    <span class="gen-badge">
                                                        <i class="fi fi-rr-microscope"></i>
                                                        MPhil Students
                                                    </span>
                                                    <span class="gen-badge">
                                                        <i class="fi fi-rr-flask"></i>
                                                        PhD Students
                                                    </span>
                                                    <span class="gen-badge">
                                                        <i class="fi fi-rr-chalkboard-user"></i>
                                                        Academics
                                                    </span> --}}
                                                </div>
                                                <div class="field-hint mt-2">Select all that apply — at least one required</div>
                                            </div>
                                        </div>
                                        <!-- 3. People -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num" id="sec3num">3</div>
                                                <i class="fi fi-rr-user-add fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Community People</div>
                                                    <div class="fsec-sub" id="peopleSub">Assign an advisor and secretary</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <div class="field">
                                                    <label class="form-label">Community Advisor <span class="req">*</span></label>
                                                    <div class="field-hint mb-2" id="advisorHint">A senior academic who will guide the community's direction and strategy</div>
                                                    <!-- Search area (hides after selection) -->
                                                    @php
                                                        $advisorId = $community->advisor_id ?? '';
                                                        $secretaryId = $community->secretary_id ?? '';
                                                        $advisor = $community->advisor ?? '';
                                                        $secretary = $community->secretary ?? '';

                                                        $advisorName = '';
                                                        $secretaryName = '';

                                                        if(!empty($advisorId) && $advisor){
                                                            $advisorName = $advisor->first_name .' '. $advisor->last_name;
                                                        }

                                                        if(!empty($secretaryId) && $secretary){
                                                            $secretaryName = $secretary->first_name .' '. $secretary->last_name;
                                                        }

                                                    @endphp
                                                    <div class="search-area" id="searchArea">
                                                        <div class="search-wrap">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                <circle cx="11" cy="11" r="8"/>
                                                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                                            </svg>
                                                            {{-- <input type="text" class="form-control" id="searchInput" placeholder="Search by name or institution..." autocomplete="off" /> --}}
                                                            <input type="text" value="{{ $advisorName }}" class="form-control" id="typeaheadAdvisor" placeholder="Search by name or institution..." autocomplete="off"/>
                                                            <input type="hidden" name="advisor_id" id="advisor_id" value="{{ $advisorId }}">
                                                        </div>
                                                        <!-- Dropdown -->
                                                        {{-- <div class="dropdown" id="dropdown">
                                                            <div class="no-results" id="noResults">No results found</div>
                                                            <div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
                                                                <div class="avatar">RM</div>
                                                                <div>
                                                                    <div class="d-name">Dr. Rachel Moore</div>
                                                                    <div class="d-meta">Senior Research Fellow · University of Birmingham</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
                                                                <div class="avatar">JM</div>
                                                                <div>
                                                                    <div class="d-name">Prof. James Miller</div>
                                                                    <div class="d-meta">Academic Advisor · University of Oxford</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
                                                                <div class="avatar">JS</div>
                                                                <div>
                                                                    <div class="d-name">Dr. James Sullivan</div>
                                                                    <div class="d-meta">Associate Professor · University of Edinburgh</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
                                                                <div class="avatar">EC</div>
                                                                <div>
                                                                    <div class="d-name">Dr. Emily Chen</div>
                                                                    <div class="d-meta">Postdoctoral Researcher · Imperial College London</div>
                                                                </div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <!-- Selected section -->
                                                    <div id="selectedArea">
                                                        <span class="empty-msg" id="emptyMsg">No one selected yet</span>
                                                    </div>
                                                </div>
                                                <hr class="hr-divider">
                                                <div class="field">
                                                    <div class="form-label">Community Secretary <span class="req">*</span></div>
                                                    <div class="field-hint mb-2">Manages communications, records meetings and coordinates community operations</div>
                                                    {{-- Community Secretary Area --}}
                                                    <div class="search-area" id="secSearchArea">
                                                        <div class="search-wrap">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                <circle cx="11" cy="11" r="8"/>
                                                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                                            </svg>
                                                            {{-- <input type="text" class="form-control" id="secSearchInput" placeholder="Search by name or institution..." autocomplete="off" /> --}}
                                                            <input type="text" value="{{ $secretaryName }}" class="form-control" id="typeaheadSecretary" placeholder="Search by name or institution..." autocomplete="off" />
                                                            <input type="hidden" name="secretary_id" id="secretary_id" value="{{ $secretaryId }}">
                                                        </div>
                                                        <!-- Dropdown -->
                                                        {{-- <div class="dropdown" id="secDropdown">
                                                            <div class="no-results" id="secNoResults">No results found</div>
                                                            <div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
                                                                <div class="avatar">RM</div>
                                                                <div>
                                                                    <div class="d-name">Dr. Rachel Moore</div>
                                                                    <div class="d-meta">Senior Research Fellow · University of Birmingham</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
                                                                <div class="avatar">JM</div>
                                                                <div>
                                                                    <div class="d-name">Prof. James Miller</div>
                                                                    <div class="d-meta">Academic Advisor · University of Oxford</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
                                                                <div class="avatar">JS</div>
                                                                <div>
                                                                    <div class="d-name">Dr. James Sullivan</div>
                                                                    <div class="d-meta">Associate Professor · University of Edinburgh</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
                                                                <div class="avatar">EC</div>
                                                                <div>
                                                                    <div class="d-name">Dr. Emily Chen</div>
                                                                    <div class="d-meta">Postdoctoral Researcher · Imperial College London</div>
                                                                </div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <!-- Selected section -->
                                                    <div id="secSelectedArea">
                                                        <span class="empty-msg" id="secEmptyMsg">No one selected yet</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- 4. Visibility -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">4</div>
                                                <i class="fi fi-rr-eye fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Visibility &amp; Access</div>
                                                    <div class="fsec-sub">Control how this community appears and who can join</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Join Policy <span class="req">*</span></label>
                                                        <select class="form-control" name="join_policy" id="fJoinPolicy">
                                                            <option value="request" {{ $community->join_policy == 'request' ? 'selected' : '' }}>
                                                                Request to Join (Approval required)
                                                            </option>

                                                            <option value="open" {{ $community->join_policy == 'open' ? 'selected' : '' }}>
                                                                Open (Anyone can join)
                                                            </option>

                                                            <option value="invite" {{ $community->join_policy == 'invite' ? 'selected' : '' }}>
                                                                Invite Only
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Visibility</label>
                                                        <select class="form-control" name="visibility" id="fVisibility">
                                                            <option value="public" {{ $community->visibility == 'public' ? 'selected' : '' }}>
                                                                Open to all members
                                                            </option>

                                                            <option value="unlisted" {{ $community->visibility == 'unlisted' ? 'selected' : '' }}>
                                                                Restricted to specific members
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 form-group">
                                                        <label class="form-label">Welcome Message</label>
                                                        <textarea class="form-control" name="welcome_msg" id="fWelcome" placeholder="Optional — shown to new members when they join.">{{ $community->welcome_msg }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Submit -->
                                        <div class="d-flex justify-content-end gap-2 mt-1">

                                            <button class="btn-rc btn-outline" @if($community->status === 'published') disabled @endif type="submit" data-action="draft">
                                                <i class="fi fi-rr-disk"></i>
                                                Save as Draft
                                            </button>
                                            <button class="btn gen_btn publish-btn-locked" id="publishBtn" type="submit" data-action="published">
                                                <i class="fi fi-rr-rocket me-1"></i> Publish Community
                                            </button>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR -->
                                    <div class="col-lg-4">
                                        <!-- Checklist -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon">
                                                    <i class="fi fi-rr-clipboard-list-check"></i>
                                                </div>
                                                <span class="card-title-rc">Completion Status</span>
                                            </div>
                                            <ul class="checklist mt-3" id="checklist">
                                                <li class="cl-item cl-done">
                                                    <div class="cl-dot"><i class="fi fi-rr-check"></i></div>
                                                    <span class="cl-text">Community type selected</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Community name</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Short description</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Community bio</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">.</div>
                                                    <span class="cl-text">Country selected</span>
                                                </li>
                                                {{-- <li class="cl-item">
                                                    <div class="cl-dot">.</div>
                                                    <span class="cl-text">Timezone selected</span>
                                                </li> --}}
                                                <li class="cl-item">
                                                    <div class="cl-dot">.</div>
                                                    <span class="cl-text">Target audience selected</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Advisor assigned</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Secretary assigned</span>
                                                </li>
                                            </ul>
                                            <div class="cl-summary" id="clSummary">
                                                1/9 complete
                                            </div>
                                        </div>
                                        <!-- Preview -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon">
                                                    <i class="fi fi-rr-eye"></i>
                                                </div>
                                                <span class="card-title-rc">Live Preview</span>
                                            </div>
                                            <div class="preview-comm mt-3">
                                                <div class="preview-stripe" id="prevStripe"></div>
                                                <div class="preview-inner">
                                                    <span class="gen-badge country mb-1">
                                                        <i class="fi fi-rr-globe fi-sm"></i>
                                                        Country Community
                                                    </span>
                                                    <div class="preview-nm" id="prevName">Community Name</div>
                                                    <div class="preview-loc" id="prevLoc"><i class="fi fi-rr-marker"></i> —</div>
                                                    {{-- <div class="preview-desc" id="prevDesc"></div> --}}
                                                    <div class="preview-aud" id="previewAudienceBadges">
                                                        {{-- <span class="gen-badge">
                                                            <i class="fi fi-rr-graduation-cap"></i>
                                                            Bachelor's Students
                                                        </span>
                                                        <span class="gen-badge">
                                                            <i class="fi fi-rr-book-open-cover"></i>
                                                            Master's Students
                                                        </span>
                                                        <span class="gen-badge">
                                                            <i class="fi fi-rr-microscope"></i>
                                                            MPhil Students
                                                        </span>
                                                        <span class="gen-badge">
                                                            <i class="fi fi-rr-flask"></i>
                                                            PhD Students
                                                        </span>
                                                        <span class="gen-badge">
                                                            <i class="fi fi-rr-chalkboard-user"></i>
                                                            Academics
                                                        </span> --}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="preview-caption">Preview updates as you fill in fields</div>
                                        </div>
                                        <!-- Tips -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon">
                                                    <i class="fi fi-rr-bulb"></i>
                                                </div>
                                                <span class="card-title-rc">Tips</span>
                                            </div>
                                            <div class="mt-3" id="tipsBody">
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">Country communities suit broad audiences — consider selecting multiple levels.</span>
                                                </div>
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">A clear, concise bio improves join rates — keep it welcoming and specific.</span>
                                                </div>
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">Assign people who are active and reachable — they'll be the first point of contact for members.</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
						</div>

						<div id="campusForm" class="community-form d-none">
                            <form method="POST" action="{{route('admin.ajax-post', ['name'=>'update_community'])}}"  class="community_form2">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <input type="hidden" name="community_type" value="campus">
                                <input type="hidden" id="btn_action_type2" name="action_type" value="draft"/>
                                <input type="hidden" name="community_id" value="{{ $community->id }}">
                                <div class="row g-4 align-items-start">
                                     @php
                                        $advisorId2 = $community->advisor_id ?? '';
                                        $secretaryId2 = $community->secretary_id ?? '';
                                        $ambassadorId2 = $community->ambassador_id ?? '';
                                        $advisor2 = $community->advisor ?? '';
                                        $secretary2 = $community->secretary ?? '';
                                        $ambassador2 = $community->ambassador ?? '';

                                        $advisorName2 = '';
                                        $secretaryName2 = '';
                                        $ambassadorName2 = '';

                                        if(!empty($advisorId2) && $advisor2){
                                            $advisorName2 = $advisor2->first_name .' '. $advisor2->last_name;
                                        }

                                        if(!empty($secretaryId2) && $secretary2){
                                            $secretaryName2 = $secretary2->first_name .' '. $secretary2->last_name;
                                        }

                                        if(!empty($ambassador2) && $ambassador2){
                                            $ambassadorName2 = $ambassador2->first_name .' '. $ambassador2->last_name;
                                        }

                                    @endphp
                                    <!-- MAIN COLUMN -->
                                    <div class="col-lg-8">
                                        <!-- 1. Basic Info -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">1</div>
                                                <i class="fi fi-rr-info fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Basic Information</div>
                                                    <div class="fsec-sub">Core details shown publicly on the community card</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <div class="row">
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Community Name <span class="req">*</span></label>
                                                        <input type="text" name="community_name" value="{{ $community->community_name ?? '' }}" class="form-control" id="fName2" placeholder="e.g. United Kingdom Community"/>
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Short Description <span class="req">*</span></label>
                                                        <input type="text" name="short_description" value="{{ $community->short_description ?? '' }}"  class="form-control" id="fShort2" maxlength="120" placeholder="One sentence shown on the community card (max 120 chars)"/>
                                                        <span class="field-hint"><span id="charCount2">120</span> characters remaining</span>
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label class="form-label">Community Bio <span class="req">*</span></label>
                                                        <textarea name="community_bio" class="form-control" id="fBio2" placeholder="A fuller description shown on the community profile page…">{{ $community->community_bio ?? '' }}</textarea>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">University / Institution <span class="req">*</span></label>
                                                        <input type="text" name="institute" value="{{ $community->institute ?? '' }}"  class="form-control" id="fUniversity2" placeholder="University…"/>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">City <span class="req">*</span></label>
                                                        <input type="text" name="city" value="{{ $community->city ?? '' }}" class="form-control" id="fCity2" placeholder="e.g. Birmingham…"/>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Country <span class="req">*</span></label>
                                                        <select class="form-control" name="country_id" id="fCountry2">
                                                            <option value="" selected>Select country…</option>
                                                            @foreach($countries as $country)
                                                                <option value="{{ $country->id }}"
                                                                    {{ $community->country_id == $country->id ? 'selected' : '' }}>
                                                                    {{ $country->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                   <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Key words</label>
                                                        <div class="tag-input-wrap" id="p1-lang">
                                                            <input class="tag-input" class="form-control" placeholder="Add keywords…" onkeydown="addTagKeyWords(event,'p1-lang')"/>
                                                            <div id="keywords-hidden"></div>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-md-12 form-group">
                                                        <label class="form-label">Timezone <span class="req">*</span></label>
                                                        <select class="form-control" id="fTimezone2">
                                                            <option value="">Select timezone…</option>
                                                            <option>Europe/London (GMT+0)</option>
                                                            <option>Europe/Berlin (GMT+1)</option>
                                                            <option>Europe/Istanbul (GMT+3)</option>
                                                            <option>Asia/Baku (GMT+4)</option>
                                                            <option>America/New_York (GMT-5)</option>
                                                            <option>America/Los_Angeles (GMT-8)</option>
                                                            <option>Asia/Tokyo (GMT+9)</option>
                                                            <option>Australia/Sydney (GMT+11)</option>
                                                        </select>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div>
                                        <!-- 2. Target Audience -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">2</div>
                                                <i class="fi fi-rr-users fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Target Audience</div>
                                                    <div class="fsec-sub">Who is this community open to?</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <label class="form-label">Audience <span class="req">*</span></label>
                                                <div class="row g-2" id="audienceGrid2">
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Bachelor\'s Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Bachelor's Students" class="d-none" {{ in_array("Bachelor's Students", $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic"><i class="fi fi-rr-graduation-cap"></i></div>
                                                            <div>
                                                                <div class="aud-nm">Bachelor's Students</div>
                                                                <div class="aud-sub">Undergraduate (BSc / BA)</div>
                                                            </div>
                                                            <div class="aud-check"><i class="fi fi-rr-check"></i></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Master\'s Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Master's Students" class="d-none" {{ in_array("Master's Students", $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-book-open-cover"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">Master's Students</div>
                                                                <div class="aud-sub">Postgraduate (MSc / MA / MBA)</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('MPhil Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="MPhil Students" class="d-none" {{ in_array('MPhil Students', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-microscope"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">MPhil Students</div>
                                                                <div class="aud-sub">Master of Philosophy</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('PhD Students', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="PhD Students" class="d-none" {{ in_array('PhD Students', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-flask"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">PhD Students</div>
                                                                <div class="aud-sub">Doctoral researchers</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-4">
                                                        <div class="aud-card {{ in_array('Academics', $selectedAudiences) ? 'sel-i' : '' }}">
                                                            <input type="checkbox" name="audience[]" value="Academics" class="d-none" {{ in_array('Academics', $selectedAudiences) ? 'checked' : '' }}>
                                                            <div class="aud-ic">
                                                                <i class="fi fi-rr-chalkboard-user"></i>
                                                            </div>
                                                            <div>
                                                                <div class="aud-nm">Academics</div>
                                                                <div class="aud-sub">Faculty &amp; researchers</div>
                                                            </div>
                                                            <div class="aud-check">
                                                                <i class="fi fi-rr-check"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="selected-aud mt-3" id="selectedAudienceBadges2">
                                                    @foreach($selectedAudiences as $audience)
                                                        <span class="gen-badge">
                                                            {{ $audience }}
                                                        </span>
                                                    @endforeach
                                                    {{-- <span class="gen-badge"><i class="fi fi-rr-graduation-cap"></i> Bachelor's Students</span>
                                                    <span class="gen-badge"><i class="fi fi-rr-book-open-cover"></i> Master's Students</span>
                                                    <span class="gen-badge"><i class="fi fi-rr-microscope"></i> MPhil Students</span>
                                                    <span class="gen-badge"><i class="fi fi-rr-flask"></i> PhD Students</span>
                                                    <span class="gen-badge"><i class="fi fi-rr-chalkboard-user"></i> Academics</span> --}}
                                                </div>
                                                <div class="field-hint mt-2">Select all that apply — at least one required</div>
                                            </div>
                                        </div>
                                        <!-- 3. People -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">3</div>
                                                <i class="fi fi-rr-user-add fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Community People</div>
                                                    <div class="fsec-sub">Assign an advisor, secretary and student ambassador</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <!-- Advisor -->
                                                <div class="field">
                                                    <label class="form-label">Community Advisor <span class="req">*</span></label>
                                                    <div class="field-hint mb-2">A senior academic who will guide the community's direction and strategy</div>
                                                    <div class="search-area" id="searchArea2">
                                                        <div class="search-wrap">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                                            </svg>
                                                            {{-- <input type="text" class="form-control" id="searchInput2" placeholder="Search by name or institution..." autocomplete="off"/> --}}
                                                            <input type="text" value="{{ $advisorName2 }}" class="form-control" id="typeaheadAdvisor2" placeholder="Search by name or institution..." autocomplete="off"/>
                                                            <input type="hidden" name="advisor_id" id="advisor_id2" value="{{ $advisorId2 }}">
                                                        </div>
                                                        {{-- <div class="dropdown" id="dropdown2">
                                                            <div class="no-results" id="noResults2">No results found</div>
                                                            <div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
                                                                <div class="avatar">RM</div>
                                                                <div><div class="d-name">Dr. Rachel Moore</div><div class="d-meta">Senior Research Fellow · University of Birmingham</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
                                                                <div class="avatar">JM</div>
                                                                <div><div class="d-name">Prof. James Miller</div><div class="d-meta">Academic Advisor · University of Oxford</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
                                                                <div class="avatar">JS</div>
                                                                <div><div class="d-name">Dr. James Sullivan</div><div class="d-meta">Associate Professor · University of Edinburgh</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
                                                                <div class="avatar">EC</div>
                                                                <div><div class="d-name">Dr. Emily Chen</div><div class="d-meta">Postdoctoral Researcher · Imperial College London</div></div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <div id="selectedArea2">
                                                        <span class="empty-msg" id="emptyMsg2">No one selected yet</span>
                                                    </div>
                                                </div>
                                                <hr class="hr-divider">
                                                <!-- Secretary -->
                                                <div class="field">
                                                    <div class="form-label">Community Secretary <span class="req">*</span></div>
                                                    <div class="field-hint mb-2">Manages communications, records meetings and coordinates community operations</div>
                                                    <div class="search-area" id="secSearchArea2">
                                                        <div class="search-wrap">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                                            </svg>
                                                            {{-- <input type="text" class="form-control" id="secSearchInput2" placeholder="Search by name or institution..." autocomplete="off"/> --}}
                                                            <input type="text" value="{{ $secretaryName2 }}" class="form-control" id="typeaheadSecretary2" placeholder="Search by name or institution..." autocomplete="off" />
                                                            <input type="hidden" name="secretary_id" id="secretary_id2" value="{{ $secretaryId2 }}">
                                                        </div>
                                                        {{-- <div class="dropdown" id="secDropdown2">
                                                            <div class="no-results" id="secNoResults2">No results found</div>
                                                            <div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
                                                                <div class="avatar">RM</div>
                                                                <div><div class="d-name">Dr. Rachel Moore</div><div class="d-meta">Senior Research Fellow · University of Birmingham</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
                                                                <div class="avatar">JM</div>
                                                                <div><div class="d-name">Prof. James Miller</div><div class="d-meta">Academic Advisor · University of Oxford</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
                                                                <div class="avatar">JS</div>
                                                                <div><div class="d-name">Dr. James Sullivan</div><div class="d-meta">Associate Professor · University of Edinburgh</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
                                                                <div class="avatar">EC</div>
                                                                <div><div class="d-name">Dr. Emily Chen</div><div class="d-meta">Postdoctoral Researcher · Imperial College London</div></div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <div id="secSelectedArea2">
                                                        <span class="empty-msg" id="secEmptyMsg2">No one selected yet</span>
                                                    </div>
                                                </div>
                                                <hr class="hr-divider">
                                                <!-- Student Ambassador -->
                                                <div class="field">
                                                    <div class="form-label">Student Ambassador <span class="req">*</span></div>
                                                    <div class="field-hint mb-2">An active student who represents the community and recruits members on campus</div>
                                                    <div class="search-area" id="ambSearchArea2">
                                                        <div class="search-wrap">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                                            </svg>
                                                            {{-- <input type="text" class="form-control" id="ambSearchInput2" placeholder="Search by name or institution..." autocomplete="off"/> --}}
                                                            <input type="text" value="{{ $ambassadorName2 }}" class="form-control" id="typeaheadAmbassador" placeholder="Search by name or institution..." autocomplete="off" />
                                                            <input type="hidden" name="ambassador_id" id="ambassador_id" value="{{ $ambassadorId2 }}">
                                                        </div>
                                                        {{-- <div class="dropdown" id="ambDropdown2">
                                                            <div class="no-results" id="ambNoResults2">No results found</div>
                                                            <div class="d-row" data-id="1" data-name="Dr. Rachel Moore" data-role="Senior Research Fellow" data-institution="University of Birmingham" data-initials="RM" data-color="#3b3fa0" data-bg="#dddeff">
                                                                <div class="avatar">RM</div>
                                                                <div><div class="d-name">Dr. Rachel Moore</div><div class="d-meta">Senior Research Fellow · University of Birmingham</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="2" data-name="Prof. James Miller" data-role="Academic Advisor" data-institution="University of Oxford" data-initials="JM" data-color="#1a6b4a" data-bg="#ccf2e2">
                                                                <div class="avatar">JM</div>
                                                                <div><div class="d-name">Prof. James Miller</div><div class="d-meta">Academic Advisor · University of Oxford</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="3" data-name="Dr. James Sullivan" data-role="Associate Professor" data-institution="University of Edinburgh" data-initials="JS" data-color="#a33d1e" data-bg="#fdddd0">
                                                                <div class="avatar">JS</div>
                                                                <div><div class="d-name">Dr. James Sullivan</div><div class="d-meta">Associate Professor · University of Edinburgh</div></div>
                                                            </div>
                                                            <div class="d-row" data-id="4" data-name="Dr. Emily Chen" data-role="Postdoctoral Researcher" data-institution="Imperial College London" data-initials="EC" data-color="#1455a0" data-bg="#cfe4ff">
                                                                <div class="avatar">EC</div>
                                                                <div><div class="d-name">Dr. Emily Chen</div><div class="d-meta">Postdoctoral Researcher · Imperial College London</div></div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <div id="ambSelectedArea2">
                                                        <span class="empty-msg" id="ambEmptyMsg2">No one selected yet</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- 4. Visibility -->
                                        <div class="fsec">
                                            <div class="fsec-head">
                                                <div class="fsec-num">4</div>
                                                <i class="fi fi-rr-eye fsec-head-icon"></i>
                                                <div>
                                                    <div class="fsec-title">Visibility &amp; Access</div>
                                                    <div class="fsec-sub">Control how this community appears and who can join</div>
                                                </div>
                                            </div>
                                            <div class="fsec-body">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Join Policy <span class="req">*</span></label>
                                                        <select class="form-control" name="join_policy" id="fJoinPolicy2">
                                                            <option value="request" {{ $community->join_policy == 'request' ? 'selected' : '' }}>
                                                                Request to Join (Approval required)
                                                            </option>

                                                            <option value="open" {{ $community->join_policy == 'open' ? 'selected' : '' }}>
                                                                Open (Anyone can join)
                                                            </option>

                                                            <option value="invite" {{ $community->join_policy == 'invite' ? 'selected' : '' }}>
                                                                Invite Only
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group mb-3">
                                                        <label class="form-label">Visibility</label>
                                                        <select class="form-control" name="visibility" id="fVisibility2">
                                                            <option value="public" {{ $community->visibility == 'public' ? 'selected' : '' }}>
                                                               Open to all members
                                                            </option>

                                                            <option value="unlisted" {{ $community->visibility == 'unlisted' ? 'selected' : '' }}>
                                                                Restricted to specific members
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 form-group">
                                                        <label class="form-label">Welcome Message</label>
                                                        <textarea class="form-control" name="welcome_msg" id="fWelcome2" placeholder="Optional — shown to new members when they join.">{{ $community->welcome_msg }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Submit -->
                                        <div class="d-flex justify-content-end gap-2 mt-1">
                                            <button class="btn-rc btn-outline" @if($community->status === 'published') disabled @endif type="submit" data-action="draft">
                                                <i class="fi fi-rr-disk"></i> Save as Draft
                                            </button>
                                            <button class="btn gen_btn publish-btn-locked" id="publishBtn2" type="submit" data-action="published">
                                                <i class="fi fi-rr-rocket me-1"></i> Publish Community
                                            </button>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR -->
                                    <div class="col-lg-4">
                                        <!-- Checklist -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon"><i class="fi fi-rr-clipboard-list-check"></i></div>
                                                <span class="card-title-rc">Completion Status</span>
                                            </div>
                                            <ul class="checklist mt-3" id="checklist2">
                                                <li class="cl-item cl-done">
                                                    <div class="cl-dot"><i class="fi fi-rr-check"></i></div>
                                                    <span class="cl-text">Community type selected</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Community name</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Short description</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Community bio</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Institution name</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">.</div>
                                                    <span class="cl-text">Country selected</span>
                                                </li>
                                                {{-- <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Timezone selected</span>
                                                </li> --}}
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Target audience selected</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Advisor assigned</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Secretary assigned</span>
                                                </li>
                                                <li class="cl-item">
                                                    <div class="cl-dot">·</div>
                                                    <span class="cl-text">Student ambassador assigned</span>
                                                </li>
                                            </ul>
                                            <div class="cl-summary" id="clSummary2">1/10 complete</div>
                                        </div>
                                        <!-- Preview -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon"><i class="fi fi-rr-eye"></i></div>
                                                <span class="card-title-rc">Live Preview</span>
                                            </div>
                                            <div class="preview-comm mt-3">
                                                <div class="preview-stripe" id="prevStripe2"></div>
                                                <div class="preview-inner">
                                                    <span class="gen-badge campus mb-1">
                                                        <i class="fi fi-rr-bank fi-sm"></i>
                                                        Campus Community
                                                    </span>
                                                    <div class="preview-nm" id="prevName2">Community Name</div>
                                                    <div class="preview-loc" id="prevLoc2"><i class="fi fi-rr-marker"></i> —</div>
                                                    <div class="preview-aud" id="previewAudienceBadges2">
                                                    {{-- <div class="preview-desc" id="prevDesc2"></div> --}}
                                                    {{-- <div class="preview-aud" id="previewAud2">
                                                        <span class="gen-badge"><i class="fi fi-rr-graduation-cap"></i> Bachelor's Students</span>
                                                        <span class="gen-badge"><i class="fi fi-rr-book-open-cover"></i> Master's Students</span>
                                                        <span class="gen-badge"><i class="fi fi-rr-microscope"></i> MPhil Students</span>
                                                        <span class="gen-badge"><i class="fi fi-rr-flask"></i> PhD Students</span>
                                                        <span class="gen-badge"><i class="fi fi-rr-chalkboard-user"></i> Academics</span>
                                                    </div> --}}
                                                </div>
                                            </div>
                                            <div class="preview-caption">Preview updates as you fill in fields</div>
                                        </div>
                                        <!-- Tips -->
                                        <div class="rc-card mb-4">
                                            <div class="card-header-rc">
                                                <div class="card-icon"><i class="fi fi-rr-bulb"></i></div>
                                                <span class="card-title-rc">Tips</span>
                                            </div>
                                            <div class="mt-3">
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">Campus communities work best when focused on current students — select relevant degree levels.</span>
                                                </div>
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">A clear, concise bio improves join rates — keep it welcoming and specific.</span>
                                                </div>
                                                <div class="tip-row">
                                                    <i class="fi fi-rr-circle-dashed"></i>
                                                    <span class="tip-text">Assign people who are active and reachable — they'll be the first point of contact for members.</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
						</div>


					</div>
				</div>
				<!-- SUCCESS PAGE -->
				<div id="successPage" class="success-page-hidden">
					<div class="container-xl py-5">
						<div class="row justify-content-center">
							<div class="col-lg-6">
								<div class="success-wrap">
									<div class="success-ic"><i class="fi fi-rr-check-circle"></i></div>
									<div class="success-t">Community Created!</div>
									<div class="success-s" id="successMsg"></div>
									<div class="success-btns">
										<button class="btn gen_btn" id="createAnotherBtn" onclick="resetForm()">
											<i class="fi fi-rr-plus me-1"></i> Create Another
										</button>
										<button class="btn-rc btn-outline">
											<i class="fi fi-rr-arrow-left"></i>
											View All Communities
										</button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<!-- typeahead -->
<script src="{{ asset('/web/typeahead/typeahead.bundle.min.js')}}"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
    $(function(){

        function initMemberTypeahead(inputSelector, hiddenSelector) {

            var memberSource = new Bloodhound({
                datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                    'first_name',
                    'last_name',
                    'email',
                    'membership_number'
                ),

                queryTokenizer: Bloodhound.tokenizers.whitespace,

                remote: {
                    url: "{{ url('/admin/search-member') }}/%QUERY",
                    wildcard: '%QUERY'
                }
            });

            $(inputSelector).typeahead(
            {
                hint: true,
                highlight: true,
                minLength: 1
            },
            {
                name: 'members',
                source: memberSource,
                display: function(item) {

                    return item.first_name + ' ' + (item.last_name ?? '') + ' (' + item.email + ')';
                },

                limit: 10,

                templates: {
                    suggestion: function(row) {

                        return `
                            <div class="text-left">
                                ${row.first_name}
                                ${row.last_name ? ' ' + row.last_name : ''}
                                <strong>(${row.email})</strong>
                            </div>
                        `;
                    }
                }
            })
            .on('typeahead:selected', function(event, suggestion) {

                $(inputSelector).val(
                    suggestion.first_name + ' ' + (suggestion.last_name ?? '')
                );

                $(hiddenSelector).val(suggestion.id);

            });

        }

        // Advisor
        initMemberTypeahead(
            '#typeaheadAdvisor',
            '#advisor_id'
        );

        // Secretary
        initMemberTypeahead(
            '#typeaheadSecretary',
            '#secretary_id'
        );


        function initMemberCampusTypeahead(inputSelector2, hiddenSelector2) {

                var memberSource = new Bloodhound({
                    datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                        'first_name',
                        'last_name',
                        'email',
                        'membership_number'
                    ),

                    queryTokenizer: Bloodhound.tokenizers.whitespace,

                    remote: {
                        url: "{{ url('/admin/search-member') }}/%QUERY",
                        wildcard: '%QUERY'
                    }
                });

            $(inputSelector2).typeahead(
            {
                hint: true,
                highlight: true,
                minLength: 1
            },
            {
                name: 'members',
                source: memberSource,
                display: function(item) {

                    return item.first_name + ' ' + (item.last_name ?? '') + ' (' + item.email + ')';
                },

                limit: 10,

                templates: {
                    suggestion: function(row) {

                        return `
                            <div class="text-left">
                                ${row.first_name}
                                ${row.last_name ? ' ' + row.last_name : ''}
                                <strong>(${row.email})</strong>
                            </div>
                        `;
                    }
                }
            })
            .on('typeahead:selected', function(event, suggestion) {

                $(inputSelector2).val(
                    suggestion.first_name + ' ' + (suggestion.last_name ?? '')
                );

                $(hiddenSelector2).val(suggestion.id);

            });

        }

        // Advisor
        initMemberCampusTypeahead(
            '#typeaheadAdvisor2',
            '#advisor_id2'
        );

        // Secretary
        initMemberCampusTypeahead(
            '#typeaheadSecretary2',
            '#secretary_id2'
        );

        // Secretary
        initMemberCampusTypeahead(
            '#typeaheadAmbassador',
            '#ambassador_id'
        );
        //End Typeahead

        var baseUrl = "{{ url('/') }}";

        $('.community_form').on('submit', function(event){

            event.preventDefault();
            var self = $(this);

            let clickedBtn = $(document.activeElement);

            let action = clickedBtn.data('action');

            $('#btn_action_type').val(action);

            ajax_form(self, function(form, res){
                window.location.href = baseUrl + '/admin/manage-community';
            });
        });

        $('.community_form2').on('submit', function(event){

            event.preventDefault();
            var self = $(this);

            let clickedBtn = $(document.activeElement);

            let action = clickedBtn.data('action');

            $('#btn_action_type2').val(action);

            ajax_form(self, function(form, res){
                window.location.href = baseUrl + '/admin/manage-community';
            });
        });
    });
</script>
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const communityType = document.getElementById('communityType').value;

        let targetForm = '';
        let activeCard = null;

        if (communityType === 'country') {
            targetForm = 'countryForm';
            activeCard = document.querySelector('[data-target="countryForm"]');
        } else if (communityType === 'campus') {
            targetForm = 'campusForm';
            activeCard = document.querySelector('[data-target="campusForm"]');
        }

        if (activeCard) {
            // Remove all active classes
            document.querySelectorAll('.type-card').forEach(el => {
                el.classList.remove('active');
            });

            // Hide all forms
            document.querySelectorAll('.community-form').forEach(form => {
                form.classList.add('d-none');
            });

            // Activate card
            activeCard.classList.add('active');

            // Show form
            document.getElementById(targetForm)?.classList.remove('d-none');

            // Hide empty state
            document.getElementById('emptyState')?.classList.add('d-none');

            // Show form area
            document.querySelector('.formArea')?.classList.remove('d-none');
        }
    });

    document.querySelectorAll('.type-card').forEach(card => {
        card.classList.add('disabled');
    });
    /* ─── TYPE SELECTION ─── */
    document.querySelectorAll('.type-card').forEach(type => {
        type.addEventListener('click', function () {

            // remove active state
            document.querySelectorAll('.type-card').forEach(el => {
                el.classList.remove('active');
            });

            // hide all forms
            document.querySelectorAll('.community-form').forEach(form => {
                form.classList.add('d-none');
            });

            // hide empty state
            document.getElementById('emptyState').classList.add('d-none');

            // activate clicked block
            this.classList.add('active');

            // show selected form
            const target = this.getAttribute('data-target');
            document.getElementById(target).classList.remove('d-none');

			// Show form area
			document.querySelector('.formArea').classList.remove('d-none');
        });
    });

    // New code
    function updateAudienceBadges() {

        const audienceIcons = {
            "Bachelor's Students": "fi fi-rr-graduation-cap",
            "Master's Students": "fi fi-rr-book-open-cover",
            "MPhil Students": "fi fi-rr-microscope",
            "PhD Students": "fi fi-rr-flask",
            "Academics": "fi fi-rr-chalkboard-user",
        };

        const container = document.getElementById('selectedAudienceBadges');
        const previewContainer = document.getElementById('previewAudienceBadges');

        container.innerHTML = '';
        previewContainer.innerHTML = '';

        document.querySelectorAll('#audienceGrid input[type="checkbox"]:checked')
            .forEach(function (checkbox) {

                const value = checkbox.value;
                const iconClass = audienceIcons[value] || "fi fi-rr-user"; // fallback icon

                const badge = `
                    <span class="gen-badge">
                        <i class="${iconClass}"></i> ${value}
                    </span>
                `;

                container.innerHTML += badge;
                previewContainer.innerHTML += badge;
            });
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateAudienceBadges();
    });

    document.querySelectorAll('#audienceGrid .aud-card').forEach(card => {

        card.addEventListener('click', function () {

            const checkbox = this.querySelector('input[type="checkbox"]');

            checkbox.checked = !checkbox.checked;

            this.classList.toggle('sel-i', checkbox.checked);

            updateAudienceBadges();

            updateChecklist();
        });

    });

    // console.log(document.querySelectorAll('#checklist .cl-item').length);


    /* ─── CHAR COUNT ─── */
    const input = document.getElementById('fShort');
    const charCount = document.getElementById('charCount');
    const maxLength = input.getAttribute('maxlength');

    input.addEventListener('input', function () {
        const remaining = maxLength - this.value.length;
        charCount.textContent = remaining;
    });



	// ─── Checklist Field Watcher ───
    const clItems = document.querySelectorAll('#checklist .cl-item');
    const clSummary = document.getElementById('clSummary');


    const fieldChecks = {
        1: () => document.getElementById('fName')?.value.trim().length > 0,
        2: () => document.getElementById('fShort')?.value.trim().length > 0,
        3: () => document.getElementById('fBio')?.value.trim().length > 0,
        4: () => document.getElementById('fCountry')?.value !== '',
        5: () => document.querySelectorAll('#audienceGrid input[type="checkbox"]:checked').length > 0,
        6: () => document.getElementById('typeaheadAdvisor')?.value !== '',
        7: () => document.getElementById('typeaheadSecretary')?.value !== '',
    };

    document.addEventListener('DOMContentLoaded', function () {

        const countrySelect = document.getElementById('fCountry');
        const prevLoc = document.getElementById('prevLoc');

        function updateCountryPreview() {
            const countryName = countrySelect.options[countrySelect.selectedIndex]?.text || '';

            prevLoc.innerHTML = '<i class="fi fi-rr-marker"></i> ' +
                (countrySelect.value ? countryName : '—');
        }

        // Edit page load
        updateCountryPreview();

        // When country changes
        countrySelect.addEventListener('change', updateCountryPreview);

    });

    function updateChecklist() {
        let done = 0;

        clItems.forEach((item, index) => {
            let isDone;

            if (fieldChecks[index] !== undefined) {
                isDone = fieldChecks[index]();
            } else {
                // Keep existing state for items managed elsewhere (0, 6, 7, 8)
                isDone = item.classList.contains('cl-done');
            }

            item.classList.toggle('cl-done', isDone);
            item.querySelector('.cl-dot').innerHTML = isDone
                ? '<i class="fi fi-rr-check"></i>'
                : '·';

            if (isDone) done++;
        });

        clSummary.textContent = `${done}/${clItems.length} complete`;
    }

    // Attach listeners
    document.getElementById('fName')?.addEventListener('input', updateChecklist);
    document.getElementById('fShort')?.addEventListener('input', updateChecklist);
    document.getElementById('fBio')?.addEventListener('input', updateChecklist);
    document.getElementById('fCountry')?.addEventListener('change', updateChecklist);
    //document.getElementById('fTimezone')?.addEventListener('change', updateChecklist);
	// Watch Audience cards for .sel-i class changes
	const audienceGrid = document.getElementById('audienceGrid');
	if (audienceGrid) {
		new MutationObserver(updateChecklist).observe(audienceGrid, {
			attributes: true,
			attributeFilter: ['class'],
			subtree: true
		});
	}
	// Watch Advisor selected area for added/removed .sel-card
	const advisorArea = document.getElementById('selectedArea');
	if (advisorArea) {
		new MutationObserver(updateChecklist).observe(advisorArea, {
			childList: true
		});
	}
	// Watch Secretary selected area for added/removed .sel-card
	const secArea = document.getElementById('secSelectedArea');
	if (secArea) {
		new MutationObserver(updateChecklist).observe(secArea, {
			childList: true
		});
	}

    // Run once on load to sync initial state
    updateChecklist();

	// ─── Preview Country ───
	document.getElementById('fCountry')?.addEventListener('change', function () {
		const val = this.value;
		const prevLoc = document.getElementById('prevLoc');
		if (val) {
			prevLoc.innerHTML = `<i class="fi fi-rr-marker"></i> ${val}`;
		} else {
			prevLoc.innerHTML = `<i class="fi fi-rr-marker"></i> —`;
		}
	});

	document.getElementById('fName')?.addEventListener('input', function () {
		const val = this.value.trim();
		const prevLoc = document.getElementById('prevName');
		prevLoc.innerHTML = val
			? `${val}`
			: `Community Name`;
	});

	/* ─── PUBLISH BUTTON ─── */
	function handlePublish() {
		const name = document.getElementById('fName').value || 'Community';
		document.getElementById('successMsg').innerHTML =
			`<strong>${name}</strong> has been created and is now pending review.<br/>It will go live once approved by a senior admin.`;

		document.getElementById('mainPage').style.display = 'none';
		document.getElementById('successPage').style.display = 'block';
	}
	function handlePublish2() {
		const name = document.getElementById('fName').value || 'Community';
		document.getElementById('successMsg').innerHTML =
			`<strong>${name}</strong> has been created and is now pending review.<br/>It will go live once approved by a senior admin.`;

		document.getElementById('mainPage').style.display = 'none';
		document.getElementById('successPage').style.display = 'block';
	}

	function resetSearchArea(config) {
		config.set.clear();
		config.allRows.forEach(row => row.classList.remove('hidden'));
		config.selectedArea.innerHTML = '';
		config.searchArea.style.display = 'block';
		config.emptyMsg.style.display = 'block';
		config.searchInput.value = '';
		config.dropdown.classList.remove('open');
	}

	function resetForm() {
		// Swap pages
		document.getElementById('successPage').style.display = 'none';
		document.getElementById('mainPage').style.display = 'block';

		// Reset all form inputs
		document.querySelectorAll('.community-form').forEach(form => {
			form.querySelectorAll('input, textarea, select').forEach(el => el.value = '');
		});

		// Remove active class from all type cards
		document.querySelectorAll('.type-card').forEach(card => card.classList.remove('active'));

		// Hide form area, show empty state
		document.querySelector('.formArea').classList.add('d-none');
		document.querySelector('.empty-state').classList.remove('d-none');

		// Reset audience cards and badges — countryForm
		// document.querySelectorAll('#audienceGrid .aud-card').forEach(c => c.classList.remove('sel-i', 'sel-o'));
		document.querySelectorAll('#countryForm .selected-aud .gen-badge').forEach(b => b.style.display = 'none');
		document.querySelectorAll('#countryForm .preview-aud .gen-badge').forEach(b => b.style.display = 'none');

		// Reset audience cards and badges — campusForm
		document.querySelectorAll('#audienceGrid2 .aud-card').forEach(c => c.classList.remove('sel-i', 'sel-o'));
		document.querySelectorAll('#campusForm .selected-aud .gen-badge').forEach(b => b.style.display = 'none');
		document.querySelectorAll('#campusForm .preview-aud .gen-badge').forEach(b => b.style.display = 'none');

		// Reset countryForm people
		resetSearchArea({ set: selected,    allRows: allRows,     selectedArea: selectedArea,    searchArea: searchArea,    emptyMsg: emptyMsg,    searchInput: searchInput,    dropdown: dropdown });
		resetSearchArea({ set: secSelected, allRows: secAllRows,  selectedArea: secSelectedArea, searchArea: secSearchArea, emptyMsg: secEmptyMsg, searchInput: secSearchInput, dropdown: secDropdown });

		// Reset campusForm people
		resetSearchArea({ set: selected2,    allRows: allRows2,     selectedArea: selectedArea2,    searchArea: searchArea2,    emptyMsg: emptyMsg2,    searchInput: searchInput2,    dropdown: dropdown2 });
		resetSearchArea({ set: secSelected2, allRows: secAllRows2,  selectedArea: secSelectedArea2, searchArea: secSearchArea2, emptyMsg: secEmptyMsg2, searchInput: secSearchInput2, dropdown: secDropdown2 });
		resetSearchArea({ set: ambSelected2, allRows: ambAllRows2,  selectedArea: ambSelectedArea2, searchArea: ambSearchArea2, emptyMsg: ambEmptyMsg2, searchInput: ambSearchInput2, dropdown: ambDropdown2 });

		// Re-render checklists
		updateChecklist();
		updateChecklist2();
	}

	/* ─── Advisor Search ─── */

  	const searchInput  = document.getElementById('searchInput');
	const dropdown     = document.getElementById('dropdown');
	const searchArea   = document.getElementById('searchArea');
	const selectedArea = document.getElementById('selectedArea');
	const emptyMsg     = document.getElementById('emptyMsg');
	const noResults    = document.getElementById('noResults');
	const allRows      = document.querySelectorAll('#dropdown .d-row');
	const selected     = new Set();

	searchInput.addEventListener('focus', () => dropdown.classList.add('open'));
	searchInput.addEventListener('blur',  () => setTimeout(() => dropdown.classList.remove('open'), 150));

	searchInput.addEventListener('input', () => {
	const q = searchInput.value.toLowerCase().trim();
	let visible = 0;
	allRows.forEach(row => {
		if (selected.has(row.dataset.id)) { row.classList.add('hidden'); return; }
		const match = row.dataset.name.toLowerCase().includes(q) ||
					row.dataset.institution.toLowerCase().includes(q) ||
					row.dataset.role.toLowerCase().includes(q);
		row.classList.toggle('hidden', !match);
		if (match) visible++;
	});
	noResults.style.display = visible === 0 ? 'block' : 'none';
	dropdown.classList.add('open');
	});

	allRows.forEach(row => {
	row.addEventListener('mousedown', e => {
		e.preventDefault();
		const d = row.dataset;
		if (selected.has(d.id)) return;
		selected.add(d.id);
		row.classList.add('hidden');

		searchArea.style.display = 'none';
		dropdown.classList.remove('open');
		searchInput.value = '';
		emptyMsg.style.display = 'none';

		const card = document.createElement('div');
		card.className = 'sel-card';
		card.dataset.id = d.id;
		card.innerHTML = `
		<div class="sel-avatar">${d.initials}</div>
		<div class="sel-body">
			<div class="sel-name">${d.name}</div>
			<span class="sel-role">${d.role}</span>
			<span class="sel-institution"> · ${d.institution}</span>
		</div>
		<button class="sel-remove" title="Remove">&times;</button>`;

		card.querySelector('.sel-remove').addEventListener('click', () => {
		selected.delete(d.id);
		card.remove();
		row.classList.remove('hidden');
		if (selected.size === 0) {
			emptyMsg.style.display = 'block';
			searchArea.style.display = 'block';
		}
		});

		selectedArea.appendChild(card);
	});
	});

	/* ─── Secretary Search ─── */

	const secSearchInput  = document.getElementById('secSearchInput');
    const secDropdown     = document.getElementById('secDropdown');
    const secSearchArea   = document.getElementById('secSearchArea');
    const secSelectedArea = document.getElementById('secSelectedArea');
    const secEmptyMsg     = document.getElementById('secEmptyMsg');
    const secNoResults    = document.getElementById('secNoResults');
    const secAllRows      = document.querySelectorAll('#secDropdown .d-row');
    const secSelected     = new Set();

    secSearchInput.addEventListener('focus', () => secDropdown.classList.add('open'));
    secSearchInput.addEventListener('blur',  () => setTimeout(() => secDropdown.classList.remove('open'), 150));

    secSearchInput.addEventListener('input', () => {
        const q = secSearchInput.value.toLowerCase().trim();
        let visible = 0;
        secAllRows.forEach(row => {
            if (secSelected.has(row.dataset.id)) { row.classList.add('hidden'); return; }
            const match = row.dataset.name.toLowerCase().includes(q) ||
                          row.dataset.institution.toLowerCase().includes(q) ||
                          row.dataset.role.toLowerCase().includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        secNoResults.style.display = visible === 0 ? 'block' : 'none';
        secDropdown.classList.add('open');
    });

    secAllRows.forEach(row => {
        row.addEventListener('mousedown', e => {
            e.preventDefault();
            const d = row.dataset;
            if (secSelected.has(d.id)) return;
            secSelected.add(d.id);
            row.classList.add('hidden');

            secSearchArea.style.display = 'none';
            secDropdown.classList.remove('open');
            secSearchInput.value = '';
            secEmptyMsg.style.display = 'none';

            const card = document.createElement('div');
            card.className = 'sel-card';
            card.dataset.id = d.id;
            card.innerHTML = `
                <div class="sel-avatar">${d.initials}</div>
                <div class="sel-body">
                    <div class="sel-name">${d.name}</div>
                    <span class="sel-role">${d.role}</span>
                    <span class="sel-institution"> · ${d.institution}</span>
                </div>
                <button class="sel-remove" title="Remove">&times;</button>`;

            card.querySelector('.sel-remove').addEventListener('click', () => {
                secSelected.delete(d.id);
                card.remove();
                row.classList.remove('hidden');
                if (secSelected.size === 0) {
                    secEmptyMsg.style.display = 'block';
                    secSearchArea.style.display = 'block';
                }
            });

            secSelectedArea.appendChild(card);
        });
    });

</script>


<script>

    // New code



    function updateAudienceBadges2() {

        const audienceIcons = {
            "Bachelor's Students": "fi fi-rr-graduation-cap",
            "Master's Students": "fi fi-rr-book-open-cover",
            "MPhil Students": "fi fi-rr-microscope",
            "PhD Students": "fi fi-rr-flask",
            "Academics": "fi fi-rr-chalkboard-user",
        };

        const container = document.getElementById('selectedAudienceBadges2');
        const previewContainer = document.getElementById('previewAudienceBadges2');

        container.innerHTML = '';
        previewContainer.innerHTML = '';

        document.querySelectorAll('#audienceGrid2 input[type="checkbox"]:checked')
            .forEach(function (checkbox) {

                const value = checkbox.value;
                const iconClass = audienceIcons[value] || "fi fi-rr-user"; // fallback icon

                const badge = `
                    <span class="gen-badge">
                        <i class="${iconClass}"></i> ${value}
                    </span>
                `;

                container.innerHTML += badge;
                previewContainer.innerHTML += badge;
            });
    }




    document.addEventListener('DOMContentLoaded', function () {
        updateAudienceBadges2();
    });



    document.querySelectorAll('#audienceGrid2 .aud-card').forEach(card => {

        card.addEventListener('click', function () {

            const checkbox = this.parentElement.querySelector('input[type="checkbox"]');

            if (!checkbox) {
                console.log('checkbox not found');
                return;
            }

            checkbox.checked = !checkbox.checked;

            this.classList.toggle('sel-i', checkbox.checked);

            updateAudienceBadges2();

            if (typeof updateChecklist2 === 'function') {
                updateChecklist2();
            }
        });

    });

    // console.log(document.querySelectorAll('#checklist2 .cl-item').length);
    /* ─── CHAR COUNT (campusForm) ─── */
    const input2     = document.getElementById('fShort2');
    const charCount2 = document.getElementById('charCount2');
    const maxLength2 = input2.getAttribute('maxlength');

    input2.addEventListener('input', function () {
        charCount2.textContent = maxLength2 - this.value.length;
    });



    /* ─── CHECKLIST (campusForm) ─── */
    const clItems2   = document.querySelectorAll('#checklist2 .cl-item');
    const clSummary2 = document.getElementById('clSummary2');

    const fieldChecks2 = {
        1:  () => document.getElementById('fName2')?.value.trim().length > 0,
        2:  () => document.getElementById('fShort2')?.value.trim().length > 0,
        3:  () => document.getElementById('fBio2')?.value.trim().length > 0,
        4:  () => document.getElementById('fUniversity2')?.value !== '',
        5: () => document.getElementById('fCountry2')?.value !== '',
        6:  () => document.querySelectorAll('#audienceGrid2 input[type="checkbox"]:checked').length > 0,
        7:  () => document.getElementById('typeaheadAdvisor2')?.value !== '',
        8:  () => document.getElementById('typeaheadSecretary2')?.value !== '',
        9: () => document.getElementById('typeaheadAmbassador')?.value !== '',
    };

    document.addEventListener('DOMContentLoaded', function () {

        const countrySelect = document.getElementById('fCountry2');
        const prevLoc2 = document.getElementById('prevLoc2');

        function updateCountryPreview2() {
            const countryName = countrySelect.options[countrySelect.selectedIndex]?.text || '';

            prevLoc2.innerHTML = '<i class="fi fi-rr-marker"></i> ' +
                (countrySelect.value ? countryName : '—');
        }

        // Edit page load
        updateCountryPreview2();

        // When country changes
        countrySelect.addEventListener('change', updateCountryPreview2);

    });



    function updateChecklist2() {
        let done = 0;
        clItems2.forEach((item, index) => {
            const isDone = fieldChecks2[index] !== undefined
                ? fieldChecks2[index]()
                : item.classList.contains('cl-done');

            item.classList.toggle('cl-done', isDone);
            item.querySelector('.cl-dot').innerHTML = isDone
                ? '<i class="fi fi-rr-check"></i>'
                : '·';

            if (isDone) done++;
        });
        clSummary2.textContent = `${done}/${clItems2.length} complete`;
    }

    document.getElementById('fName2')?.addEventListener('input', updateChecklist2);
    document.getElementById('fShort2')?.addEventListener('input', updateChecklist2);
    document.getElementById('fBio2')?.addEventListener('input', updateChecklist2);
    document.getElementById('fUniversity2')?.addEventListener('input', updateChecklist2);
    document.getElementById('fCountry2')?.addEventListener('change', updateChecklist2);
   // document.getElementById('fTimezone2')?.addEventListener('change', updateChecklist2);

    const audienceGrid2 = document.getElementById('audienceGrid2');
    if (audienceGrid2) {
        new MutationObserver(updateChecklist2).observe(audienceGrid2, {
            attributes: true, attributeFilter: ['class'], subtree: true
        });
    }

    ['selectedArea2', 'secSelectedArea2', 'ambSelectedArea2'].forEach(id => {
        const el = document.getElementById(id);
        if (el) new MutationObserver(updateChecklist2).observe(el, { childList: true });
    });

    updateChecklist2();

    /* ─── PREVIEW: Name (campusForm) ─── */
    document.getElementById('fName2')?.addEventListener('input', function () {
        document.getElementById('prevName2').textContent = this.value || 'Community Name';
    });

    /* ─── PREVIEW: Short Description (campusForm) ─── */
    // document.getElementById('fShort2')?.addEventListener('input', function () {
    //     document.getElementById('prevDesc2').textContent = this.value;
    // });

    /* ─── PREVIEW: University → Location (campusForm) ─── */
    // document.getElementById('fUniversity2')?.addEventListener('change', function () {
    //     const prevLoc2 = document.getElementById('prevLoc2');
    //     prevLoc2.innerHTML = this.value
    //         ? `<i class="fi fi-rr-marker"></i> ${this.value}`
    //         : `<i class="fi fi-rr-marker"></i> —`;
    // });

    document.getElementById('fCountry2')?.addEventListener('change', function () {
		const val = this.value;
		const prevLoc2 = document.getElementById('prevLoc2');
		if (val) {
			prevLoc2.innerHTML = `<i class="fi fi-rr-marker"></i> ${val}`;
		} else {
			prevLoc2.innerHTML = `<i class="fi fi-rr-marker"></i> —`;
		}
	});

    /* ─── ADVISOR SEARCH (campusForm) ─── */
    const searchInput2  = document.getElementById('searchInput2');
    const dropdown2     = document.getElementById('dropdown2');
    const searchArea2   = document.getElementById('searchArea2');
    const selectedArea2 = document.getElementById('selectedArea2');
    const emptyMsg2     = document.getElementById('emptyMsg2');
    const noResults2    = document.getElementById('noResults2');
    const allRows2      = document.querySelectorAll('#dropdown2 .d-row');
    const selected2     = new Set();

    searchInput2.addEventListener('focus', () => dropdown2.classList.add('open'));
    searchInput2.addEventListener('blur',  () => setTimeout(() => dropdown2.classList.remove('open'), 150));

    searchInput2.addEventListener('input', () => {
        const q = searchInput2.value.toLowerCase().trim();
        let visible = 0;
        allRows2.forEach(row => {
            if (selected2.has(row.dataset.id)) { row.classList.add('hidden'); return; }
            const match = row.dataset.name.toLowerCase().includes(q) ||
                          row.dataset.institution.toLowerCase().includes(q) ||
                          row.dataset.role.toLowerCase().includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        noResults2.style.display = visible === 0 ? 'block' : 'none';
        dropdown2.classList.add('open');
    });

    allRows2.forEach(row => {
        row.addEventListener('mousedown', e => {
            e.preventDefault();
            const d = row.dataset;
            if (selected2.has(d.id)) return;
            selected2.add(d.id);
            row.classList.add('hidden');

            searchArea2.style.display = 'none';
            dropdown2.classList.remove('open');
            searchInput2.value = '';
            emptyMsg2.style.display = 'none';

            const card = document.createElement('div');
            card.className = 'sel-card';
            card.dataset.id = d.id;
            card.innerHTML = `
                <div class="sel-avatar">${d.initials}</div>
                <div class="sel-body">
                    <div class="sel-name">${d.name}</div>
                    <span class="sel-role">${d.role}</span>
                    <span class="sel-institution"> · ${d.institution}</span>
                </div>
                <button class="sel-remove" title="Remove">&times;</button>`;

            card.querySelector('.sel-remove').addEventListener('click', () => {
                selected2.delete(d.id);
                card.remove();
                row.classList.remove('hidden');
                if (selected2.size === 0) {
                    emptyMsg2.style.display = 'block';
                    searchArea2.style.display = 'block';
                }
            });

            selectedArea2.appendChild(card);
        });
    });

    /* ─── SECRETARY SEARCH (campusForm) ─── */
    const secSearchInput2  = document.getElementById('secSearchInput2');
    const secDropdown2     = document.getElementById('secDropdown2');
    const secSearchArea2   = document.getElementById('secSearchArea2');
    const secSelectedArea2 = document.getElementById('secSelectedArea2');
    const secEmptyMsg2     = document.getElementById('secEmptyMsg2');
    const secNoResults2    = document.getElementById('secNoResults2');
    const secAllRows2      = document.querySelectorAll('#secDropdown2 .d-row');
    const secSelected2     = new Set();

    secSearchInput2.addEventListener('focus', () => secDropdown2.classList.add('open'));
    secSearchInput2.addEventListener('blur',  () => setTimeout(() => secDropdown2.classList.remove('open'), 150));

    secSearchInput2.addEventListener('input', () => {
        const q = secSearchInput2.value.toLowerCase().trim();
        let visible = 0;
        secAllRows2.forEach(row => {
            if (secSelected2.has(row.dataset.id)) { row.classList.add('hidden'); return; }
            const match = row.dataset.name.toLowerCase().includes(q) ||
                          row.dataset.institution.toLowerCase().includes(q) ||
                          row.dataset.role.toLowerCase().includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        secNoResults2.style.display = visible === 0 ? 'block' : 'none';
        secDropdown2.classList.add('open');
    });

    secAllRows2.forEach(row => {
        row.addEventListener('mousedown', e => {
            e.preventDefault();
            const d = row.dataset;
            if (secSelected2.has(d.id)) return;
            secSelected2.add(d.id);
            row.classList.add('hidden');

            secSearchArea2.style.display = 'none';
            secDropdown2.classList.remove('open');
            secSearchInput2.value = '';
            secEmptyMsg2.style.display = 'none';

            const card = document.createElement('div');
            card.className = 'sel-card';
            card.dataset.id = d.id;
            card.innerHTML = `
                <div class="sel-avatar">${d.initials}</div>
                <div class="sel-body">
                    <div class="sel-name">${d.name}</div>
                    <span class="sel-role">${d.role}</span>
                    <span class="sel-institution"> · ${d.institution}</span>
                </div>
                <button class="sel-remove" title="Remove">&times;</button>`;

            card.querySelector('.sel-remove').addEventListener('click', () => {
                secSelected2.delete(d.id);
                card.remove();
                row.classList.remove('hidden');
                if (secSelected2.size === 0) {
                    secEmptyMsg2.style.display = 'block';
                    secSearchArea2.style.display = 'block';
                }
            });

            secSelectedArea2.appendChild(card);
        });
    });

    /* ─── AMBASSADOR SEARCH (campusForm) ─── */
    const ambSearchInput2  = document.getElementById('ambSearchInput2');
    const ambDropdown2     = document.getElementById('ambDropdown2');
    const ambSearchArea2   = document.getElementById('ambSearchArea2');
    const ambSelectedArea2 = document.getElementById('ambSelectedArea2');
    const ambEmptyMsg2     = document.getElementById('ambEmptyMsg2');
    const ambNoResults2    = document.getElementById('ambNoResults2');
    const ambAllRows2      = document.querySelectorAll('#ambDropdown2 .d-row');
    const ambSelected2     = new Set();

    ambSearchInput2.addEventListener('focus', () => ambDropdown2.classList.add('open'));
    ambSearchInput2.addEventListener('blur',  () => setTimeout(() => ambDropdown2.classList.remove('open'), 150));

    ambSearchInput2.addEventListener('input', () => {
        const q = ambSearchInput2.value.toLowerCase().trim();
        let visible = 0;
        ambAllRows2.forEach(row => {
            if (ambSelected2.has(row.dataset.id)) { row.classList.add('hidden'); return; }
            const match = row.dataset.name.toLowerCase().includes(q) ||
                          row.dataset.institution.toLowerCase().includes(q) ||
                          row.dataset.role.toLowerCase().includes(q);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        ambNoResults2.style.display = visible === 0 ? 'block' : 'none';
        ambDropdown2.classList.add('open');
    });

    ambAllRows2.forEach(row => {
        row.addEventListener('mousedown', e => {
            e.preventDefault();
            const d = row.dataset;
            if (ambSelected2.has(d.id)) return;
            ambSelected2.add(d.id);
            row.classList.add('hidden');

            ambSearchArea2.style.display = 'none';
            ambDropdown2.classList.remove('open');
            ambSearchInput2.value = '';
            ambEmptyMsg2.style.display = 'none';

            const card = document.createElement('div');
            card.className = 'sel-card';
            card.dataset.id = d.id;
            card.innerHTML = `
                <div class="sel-avatar">${d.initials}</div>
                <div class="sel-body">
                    <div class="sel-name">${d.name}</div>
                    <span class="sel-role">${d.role}</span>
                    <span class="sel-institution"> · ${d.institution}</span>
                </div>
                <button class="sel-remove" title="Remove">&times;</button>`;

            card.querySelector('.sel-remove').addEventListener('click', () => {
                ambSelected2.delete(d.id);
                card.remove();
                row.classList.remove('hidden');
                if (ambSelected2.size === 0) {
                    ambEmptyMsg2.style.display = 'block';
                    ambSearchArea2.style.display = 'block';
                }
            });

            ambSelectedArea2.appendChild(card);
        });
    });

    function addTagKeyWords(e, wrapId) {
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
                ' <span class="tag-x" onclick="removeTagKeywords(this)">×</span>';

            document.getElementById(wrapId).insertBefore(tag, input);

            // Hidden input
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'key_words[]';
            hidden.value = value;

            // link hidden input with tag
            tag.setAttribute('data-value', value);
            tag.hiddenInput = hidden;

            document.getElementById('keywords-hidden').appendChild(hidden);

            input.value = '';
        }
    }

    function removeTagKeywords(el) {
        let tag = el.closest('.tag');

        // remove hidden input also
        if (tag.hiddenInput) {
            tag.hiddenInput.remove();
        }

        tag.remove();
    }
</script>
@endpush
