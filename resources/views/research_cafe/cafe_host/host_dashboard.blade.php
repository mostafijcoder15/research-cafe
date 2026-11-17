@extends('research_cafe.layouts.master')
@push('title') Consultant Dashboard @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .hero h1 span {
        font-weight: 400;
    }
    .hero .hero-sub .fi {
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .hero-sub .bold {
        font-weight: 700;
    }

    .hero .welcome-flex{
        display: flex;
        gap: 16px;
        width: 100%;
    }
    .hero .welcome-flex .left{
        width: 5.5rem;
        height: 5.5rem;
        position: relative;
        /* overflow: hidden; */
    }
    .hero .welcome-flex .right{
        width: calc(100% - 4.5rem);
        align-items: center;
    }
    .hero .welcome-flex .left .user-box{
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
    .hero .welcome-flex .left .user-box img{
        height: 100%;
        border-radius: 8px;
    }
    .hero .welcome-flex .left .user-box .upload-btn{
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
    .hero .welcome-flex .right h1 span{
        font-weight: 400;
    }
    .hero .welcome-flex .right .hero-sub .fi{
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .welcome-flex .right .hero-sub img{
        width: 1.25rem;
        border-radius: .25rem;
        margin-left: .25rem;
    }
    .hero .welcome-flex .right .hero-sub .bold{
        font-weight: 500;
    }
    .hero .info-box{
        display: flex;
        gap: 12px;
        font-size: 13px;
        color: #8886aa;
        line-height: 1.6;
    }
    .hero .info-box .fi {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 13px;
    }
    .hero .stat-card.share{
        padding: 0;
    }
    .hero .stat-card.share .inner{
        display: flex;
        width: 100%;
        height: 100%;
    }
    .hero .stat-card.share .inner .part{
        width: 50%;
        padding: 16px 20px;
    }
    .hero .stat-card.share .inner .part:first-child{
        border-right: 1px solid var(--border);
        background: #e3ffc8;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    .hero .stat-card.share .inner .part:last-child{
        background: #f9eddd;
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    .hero .guide-btn{
        font-size: 12px;
        font-weight: 400;
        color: #4e4b6e;
        width: 12.5rem;
        margin-left: auto;
    }
    .hero .guide-btn .fi{
        top: 2px;
        position: relative;
        margin-right: 4px;
    }
    /* ── About Section ── */
    .about-section{
        /* background: linear-gradient(135deg, var(--primary-soft), #f0eeff);
        border: 1.5px solid rgba(91, 91, 214, 0.18); */
    }
    .about-section .sec-label .btn-rc-light{
        position: absolute;
        right: 28px;
    }
    .about-section .card-header-rc.with-sub {
        position: relative;
        align-items: start;
    }
    .about-section .card-header-rc.with-sub .light-text {
        display: block;
        position: absolute;
        left: 2.5rem;
        top: .85rem;
    }
    .about-section .card-header-rc.with-sub .card-icon {
        margin-top: 0.2rem;
    }
    .offer-msg-box{
        background: azure;
        display: flex;
        width: 100%;
        padding: 0;
    }
    .offer-msg-box .left{
        width: calc(100% - 300px);
        padding: 1rem;
    }
    .offer-msg-box .right{
        width: 300px;
    }
    .offer-msg-box .gen-badge{
        color: #007474;
        background: #c4eded;
        margin-bottom: .75rem;
        font-weight: 600;
        border: 1px solid #b0f6f6;
        font-size: 13px;
        padding: 4px 10px;
    }
    .offer-msg-box p{
        color: #3c3960;
        margin-bottom: 0.25rem;
    }
    .offer-msg-box .info-box{
        font-size: 13px;
        margin-bottom: .75rem;
        color: #007474;
        float: right;
    }
    .offer-msg-box .info-box .fi{
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .offer-msg-box .bonus-tier{
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
        line-height: 1.75;
        background: #c4eded;
        padding: 12px 16px;
        min-width: 270px;
        max-width: 100%;
        height: 100%;
    }
    .offer-msg-box .bonus-tier ul{
        list-style-type: none;
        padding-left: 0;
        margin-top: .25rem;
        margin-bottom: 0;
        font-size: .8rem;
        font-weight: 500;
        line-height: 2;
    }
    /* ── Section Controls Row ── */
    .section-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .section-controls .tab-bar {
        display: flex;
        align-items: center;
        gap: 2px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 4px;
        width: fit-content;
    }
    .section-controls .tab-bar .tab-btn {
        padding: .48rem .75rem;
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
    .section-controls .tab-bar .tab-btn#tab-approval{
        color: #d97706;
    }
    .section-controls .tab-bar .tab-btn.active {
        background: #50519e;
        color: #fff;
    }
    .section-controls .tab-bar .tab-btn.active.event {
        background: var(--primary);
    }
    .section-controls .tab-bar .tab-btn.active.workshop {
        background: var(--success);
    }
    .section-controls .tab-bar .tab-btn.active.course {
        background: var(--accent-c);
    }
    .section-controls .tab-bar .tab-btn.active.archive {
        background: #4a5568;
    }
    .section-controls .tab-bar .tab-btn.active.draft {
        background: #7a779a;
    }
    .section-controls .tab-bar .tab-btn.active.approval {
        background: #e38806;
        color: #fff !important;
    }
    .section-controls .tab-bar .tab-btn .fi {
        top: 1px;
        position: relative;
        margin-right: 2px;
    }
    .section-controls .section-filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-controls .section-filter-group .sec-filter {
        font-size: 12px;
        font-weight: 500;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 5px 28px 5px 10px;
        background: var(--surface) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%237a779a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center;
        color: #5a5780;
        outline: none;
        cursor: pointer;
        appearance: none;
    }
    .section-controls .section-filter-group .sec-filter:focus {
        border-color: var(--primary);
    }
    .section-controls .section-filter-group .bc-search {
        position: relative;
    }
    .section-controls .section-filter-group .bc-search input {
        width: 220px;
        font-family: var(--font);
        font-size: 13px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 6px 14px 6px 36px;
        background: var(--surface);
        color: var(--navy);
        outline: none;
        transition: border-color .15s;
    }
    .section-controls .section-filter-group .bc-search input:focus {
        border-color: var(--primary);
    }
    .section-controls .section-filter-group .bc-search input::placeholder {
        color: var(--text-muted);
    }
    .section-controls .section-filter-group .bc-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    /* ── Cards Grid (list-only) Old backup in NP ── */
    .list-view .item-col{
        margin-bottom: 1rem;
    }
    /* ── ITEM CARD ── */
    .list-view .item-card {
        background: var(--surface);
        border-radius: var(--radius);
        overflow: hidden;
        transition: transform .18s;
        animation: fadeUp .35s ease-out both;
        display: flex;
        flex-direction: row;
        align-items: stretch;
        min-height: 96px;
        height: 100%;
        position: relative;
    }
    .list-view .item-card .item-card-body {
        padding: 18px 20px 14px 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
        justify-content: center;
    }
    .list-view .item-card .item-card-body .flex-box{
        display: flex;
        width: 100%;
    }
    .list-view .item-card .item-card-body .flex-box .left{
        width: 5.75rem;
    }
    .list-view .item-card .item-card-body .flex-box .right{
        width: calc(100% - 5.75rem);
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box{
        background: var(--primary-soft);
        border: 1px solid #c8c8f0;
        border-radius: var(--radius-sm);
        width: 4.5rem;
        height: 4.5rem;
        text-align: center;
        align-content: space-evenly;
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box .date{
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
        color: var(--navy);
    }
    .list-view .item-card .item-card-body .flex-box .left .date-box .month{
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--navy);
    }
    .list-view .item-card .item-card-body .item-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        align-items: center;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.event {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.workshop {
        background: var(--success-soft);
        color: var(--success);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.course {
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.espresso {
        background: #d1e8ff;
        color: #0377e9;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.double-shot {
        background: #fff1cf;
        color: #8d6400;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.cafe-talk {
        background: #e0e4e4;
        color: #006a6a;
    }
    .list-view .item-card .item-card-body .item-card-head .gen-badge.green {
        text-transform: none;
        letter-spacing: normal;
        background: #ffffff;
        color: var(--text-muted);
    }
    .list-view .item-card .item-card-body .item-card-head .theme-bold {
        color: var(--navy);
        line-height: 1.3;
        flex: 1;
        margin-top: 6px;
        margin-bottom: 0;
    }
    .list-view .item-card .item-card-body .item-card-head .theme-bold a {
        color: inherit;
    }
    .list-view .item-card.event-card .item-card-body .flex-box .left .date-box{
        border-color: #c8c8f0;
    }
    .list-view .item-card.event-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.event-card .item-card-body .flex-box .left .date-box .month{
        color: var(--primary);
    }
    .list-view .item-card.event-card .item-card-body .icon-text .item i {
        color: var(--primary);
    }
    .list-view .item-card.event-card .item-card-body .icon-text .item a {
        color: var(--primary);
    }
    .list-view .item-card.course-card .item-card-body .flex-box .left .date-box{
        background: var(--accent-soft);
        border-color: #f5b89a;
    }
    .list-view .item-card.course-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.course-card .item-card-body .flex-box .left .date-box .month{
        color: var(--accent-c);
    }
    .list-view .item-card.course-card .item-card-body .icon-text .item i {
        color: var(--accent-c);
    }
    .list-view .item-card.course-card .item-card-body .icon-text .item a {
        color: var(--accent-c);
    }
    .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box{
        background: var(--success-soft);
        border-color: #a8ddd5;
    }
    .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box .date, .list-view .item-card.workshop-card .item-card-body .flex-box .left .date-box .month{
        color: var(--success);
    }
    .list-view .item-card.workshop-card .item-card-body .icon-text .item i {
        color: var(--success);
    }
    .list-view .item-card.workshop-card .item-card-body .icon-text .item a {
        color: var(--success);
    }
    .list-view .item-card.espresso .item-card-body .flex-box .left .date-box{
        background: #d1e8ff;
        border-color: #0377e9;
    }
    .list-view .item-card.espresso .item-card-body .flex-box .left .date-box .date,
    .list-view .item-card.espresso .item-card-body .flex-box .left .date-box .month{
        color: #0377e9;
    }
    .list-view .item-card.espresso .item-card-body .icon-text .item i,
    .list-view .item-card.espresso .item-card-body .icon-text .item a {
        color: #0377e9;
    }
    .list-view .item-card.double-shot .item-card-body .flex-box .left .date-box{
        background: #fff1cf;
        border-color: #8d6400;
    }
    .list-view .item-card.double-shot .item-card-body .flex-box .left .date-box .date,
    .list-view .item-card.double-shot .item-card-body .flex-box .left .date-box .month{
        color: #8d6400;
    }
    .list-view .item-card.double-shot .item-card-body .icon-text .item i,
    .list-view .item-card.double-shot .item-card-body .icon-text .item a {
        color: #8d6400;
    }
    .list-view .item-card.cafe-talk .item-card-body .flex-box .left .date-box{
        background: #e0e4e4;
        border-color: #006a6a;
    }
    .list-view .item-card.cafe-talk .item-card-body .flex-box .left .date-box .date,
    .list-view .item-card.cafe-talk .item-card-body .flex-box .left .date-box .month{
        color: #006a6a;
    }
    .list-view .item-card.cafe-talk .item-card-body .icon-text .item i,
    .list-view .item-card.cafe-talk .item-card-body .icon-text .item a {
        color: #006a6a;
    }
    .list-view .item-card .item-card-body .submitted-on {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        display: block;
        margin-top: 4px;
    }
    .list-view .item-card .item-card-body .submitted-on .fi {
        top: 2px;
        position: relative;
        margin-right: 4px;
    }
    /* Right panel */
    .list-view .item-card .item-card-footer {
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        align-items: stretch;
        justify-content: center;
        gap: 8px;
        padding: 12px 16px;
        min-width: 270px;
        max-width: 296px;
        background: #cfc4f4a6;
        border-radius: 0 var(--radius) var(--radius) 0;
    }
    .list-view .list-right {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .list-view .item-card .item-card-footer .item-stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 4px;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat {
        padding: 6px 4px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 6px;
        text-align: center;
        width: 4rem;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat .item-stat-val {
        font-size: 14px;
        font-weight: 600;
        color: var(--navy);
        display: block;
        line-height: 1;
    }
    .list-view .item-card .item-card-footer .item-stats-row .item-stat .item-stat-lbl {
        font-size: 9px;
        font-weight: 500;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: var(--text-muted);
        display: block;
        margin-top: 3px;
    }
    .list-view .item-card .item-card-footer .status-badge {
        font-size: 10.5px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .list-view .item-card .item-card-footer .status-badge::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }
    .list-view .item-card .item-card-footer .status-badge.upcoming {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .list-view .item-card .item-card-footer .status-badge.ongoing {
        background: var(--warning-soft);
        color: var(--warning);
    }
    .list-view .item-card .item-card-footer .status-badge.completed {
        background: var(--success-soft);
        color: var(--success);
    }
    .list-view .item-card .item-card-footer .status-badge.draft {
        background: var(--bg);
        color: var(--text-muted);
    }
    .list-view .item-card .item-card-footer .status-badge.approval {
        background: #fbf4d7;
        color: #d97706;
    }
    .list-view .item-card .item-card-footer .status-badge.cancelled {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .list-view .item-card .item-card-footer .card-actions {
        display: flex;
        gap: 6px;
        align-self: self-end;
    }
    /* Empty State */
    .no-results {
        text-align: center;
        padding: 48px 20px;
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }
    .no-results .no-results-icon {
        font-size: 32px;
        margin-bottom: 10px;
        opacity: .4;
    }
    .no-results .no-results p {
        font-size: 14px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 4px;
    }
    .no-results .no-results span {
        font-size: 13px;
        color: var(--text-muted);
    }
    .no-results.hidden {
        display: none !important;
    }
    /* Modal */
    .hero .btns{
        display: flex;
        gap: 10px;
        margin-left: auto;
        width: max-content;
    }
    .hero .btns .preference-btn{
        background: none;
        border: none;
        padding-top: 4px;
    }
    .hero .btns .preference-btn:hover {
        color: #f57629 !important;
    }
    /* .create-new-btn{
        position: absolute;
        bottom: -46px;
        right: 13px;
    } */
    .create-new-btn .fi{
        font-size: .6rem;
        margin-right: 4px;
    }
    .create-modal{
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        align-items: center;
        justify-content: center;
        background: rgba(30, 27, 58, .55);
        backdrop-filter: blur(4px);
    }
    .create-modal .create-modal-content{
        width: 90%;
        max-width: 328px;
        padding: 28px 30px;
        border-radius: 16px;
        background: var(--surface);
        animation: fadeUp .25s ease-out;
    }
    .create-modal .create-modal-content .create-modal-header{
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .create-modal .create-modal-content .create-modal-header .create-modal-title{
        font-size: 15px;
        font-weight: 300;
        color: var(--navy);
    }
    .create-modal .create-modal-content .create-modal-header .create-modal-close{
        border: none;
        background: none;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
        color: var(--text-muted);
    }
    .create-options{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .create-options .create-card{
        text-align: center;
        padding: 20px 10px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        cursor: pointer;
        transition: all .15s ease;
        width: 8rem;
    }
    .create-options .create-card:hover{
        transform: translateY(-2px);
    }
    .create-options .create-card .create-icon{
        font-size: 22px;
        margin-bottom: 8px;
    }
    .create-options .create-card .create-label{
        font-size: 13px;
        font-weight: 600;
    }
    .create-options .create-card .create-desc{
        margin-top: 2px;
        font-size: 12px;
        color: var(--text-muted);
    }
    .create-options .create-card.course-card .create-icon, .create-options .create-card.course-card .create-label{
        color: var(--accent-c);
    }
    .create-options .create-card.workshop-card .create-icon, .create-options .create-card.workshop-card .create-label{
        color: var(--success);
    }
    .create-options .create-card.course-card:hover{
        background: var(--accent-soft);
        border-color: #f5b89a;
    }
    .create-options .create-card.workshop-card:hover{
        background: var(--success-soft);
        border-color: #a8ddd5;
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

                                <div class="sec-eyebrow">Consultant Dashboard</div>
                                <div class="welcome-flex">
                                    <div class="left">
                                        @php
                                            $hostUserDetails = $hostUser->user;
                                            $hasPhoto = !empty($hostUserDetails->profile_photo);
                                        @endphp
                                        <form class="photo_form" method="POST" action="{{ route('ajax-post',['name'=>'profile_photo_upload']) }}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="user-box {{ $hasPhoto ? 'saved' : '' }}">

                                                    <span id="initials" class="{{ $hasPhoto ? 'd-none' : '' }}">
                                                        {{ strtoupper(substr($hostUserDetails->first_name ?? '', 0, 1) . substr($hostUserDetails->last_name ?? '', 0, 1)) }}
                                                    </span>

                                                    <img
                                                    src="{{ $hasPhoto
                                                            ? tmp_aws_media($hostUserDetails->profile_photo)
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
                                    <div class="right">
                                        <h1>Welcome back,<br><span>{{ $hostUserDetails->first_name }} {{ $hostUserDetails->last_name }}</span></h1>
                                        <span class="hero-sub">
                                            <i class="fi fi-rr-calendar-day"></i>
                                            Upcoming sessions this month <span class="bold">{{ $totalUpcomingCurrentMonth }}</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- <h1>
                                    Hello,
                                    <br>
                                    @php
                                       $hostUserDetails = $hostUser->user;
                                    @endphp
                                    <span>{{ $hostUserDetails->first_name }} {{ $hostUserDetails->last_name }}</span>
                                </h1>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar-day"></i>
                                    Upcoming sessions this month <span class="bold">{{ $totalUpcomingCurrentMonth }}</span>
                                </span> --}}
                                {{-- <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-hourglass-start"></i>
                                    Pending payment approvals <span class="bold">2</span>
                                </span> --}}
                            </div>
                            <div class="col-auto">
                                <div class="guide-btn mb-3">
                                    <i class="fi fi-rr-book-alt"></i>
                                    Read our
                                    <a href="{{ url('community-guideline') }}" class="act-link hov_clr">Community Guideline</a>
                                </div>
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalSession }}</div>
                                        <div class="stat-label">Total Sessions</div>
                                        <div class="stat-delta"> {{ $totalUpcomingCurrentMonth }} this month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value"> {{ $totalUpcoming }}</div>
                                        <div class="stat-label">Upcoming</div>
                                        <div class="stat-delta">Next: {{ $nextUpcomingDate ? \Carbon\Carbon::parse($nextUpcomingDate)->format('d M') : '' }}</div>
                                    </div>
                                    <div class="stat-card share">
                                        @php
                                            $formatSharePercent = function ($value) {
                                                if ($value === null || $value === '') {
                                                    return '0';
                                                }
                                                return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                                            };
                                            $hostSharePercent = $formatSharePercent(optional($hostUser)->host_share);
                                            $researchSharePercent = $formatSharePercent(optional($hostUser)->research_share);
                                        @endphp
                                        <div class="inner">
                                            <div class="part">
                                                <div class="stat-value"> {{ $hostSharePercent }}%</div>
                                                <div class="stat-label">Your <br> Share</div>
                                            </div>
                                            <div class="part">
                                                <div class="stat-value"> {{ $researchSharePercent }}%</div>
                                                <div class="stat-label">Platform Share</div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="stat-card">
                                        @php
                                            $formatSharePercent = function ($value) {
                                                if ($value === null || $value === '') {
                                                    return '0';
                                                }
                                                return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                                            };
                                            $hostSharePercent = $formatSharePercent(optional($hostUser)->host_share);
                                            $researchSharePercent = $formatSharePercent(optional($hostUser)->research_share);
                                        @endphp
                                        <div class="stat-value text-warning"></div>
                                        <div class="stat-label">Total Earnings</div>
                                        <div class="stat-delta">Share Split {{ $hostSharePercent }}% / {{ $researchSharePercent }}%</div>
                                    </div> --}}
                                    <div class="stat-card">
                                        <div class="stat-value text-danger">-</div>
                                        <div class="stat-label">Pending Actions</div>
                                        <div class="stat-delta text-danger">Needs attention</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="row">
                                    <div class="col-md-8">
                                        @if(!$hasPhoto)
                                            <div class="info-box">
                                                <i class="fi fi-rr-camera"></i>
                                                <div>Upload a profile photo so other members can recognize you. <br> Click the camera icon to add a photo, then click it again to save your changes. You can update your photo anytime.</div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <div class="btns">
                                            <button class="btn gen_btn create-new-btn" onclick="openCreateModal()">
                                                <i class="fi fi-rr-plus"></i> Create New Session
                                            </button>
                                            <button type="button" class="preference-btn open_modal_page" data-url="{{ route('modal-get',['name'=>'host_pereference'])}}" data-eye_brow="Service Preferences" data-title="Choose and manage your preferred services">
                                                <i class="fi fi-rr-settings" data-tooltip="Update your preference"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="rc-card about-section mb-4">
                    <div class="card-header-rc with-sub">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Short Bio / Areas of Expertise</span>
                        <span class="light-text">This help members to learn about your background and expertise before they reserve their spot.</span>
                        <div class="card-header-right">
                            <button class="btn-edit edit-about">
                                <i class="fi fi-rr-pencil"></i> Update
                            </button>
                        </div>
                    </div>

                    <p class="mt-3 mb-0 about-text">{{ $hostUser->about_yourself }}</p>
                    <form method="POST" action="{{route('ajax-post', ['name'=>'update_about_yourself'])}}"  class="update_about_form">
                        <div class="row edit-about-form mt-3">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                            <div class="col-md-10 pe-0">
                                <textarea class="form-control" name="about_yourself" id="about_yourself" rows="4"
                                placeholder="Enter text here ..."
                                onbeforeinput="return blockBioWordLimit(event, this)"
                                oninput="limitBioWords(this)"
                                >{{ $hostUser->about_yourself }}</textarea>
                                <div class="light-text text-end mt-1"><span id="bio-word-count">0</span> / 60 words</div>
                            </div>
                            <div class="col-md-2 text-center">
                                <button type="button" class="btn gen_btn_cl mt-2 close-about-form">
                                    <i class="fi fi-rr-cross"></i>
                                </button>
                                <button class="btn gen_btn mt-2">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="rc-card offer-msg-box mb-4">
                    <div class="left">
                        <div class="gen-badge">Boost your share by up to 20%</div>
                        {{-- <span class="info-box"><i class="fi fi-rr-info"></i>@if(empty(optional($hostUser)->consultant_signed_at))You're eligible.@else Applicable to you @endif</span> --}}
                        <p>Host at least one free online workshop or course (on any topic, at any point in a month) and earn a bonus on every paid session you deliver during that same month. <strong>The longer your free session, the bigger your bonus.</strong></p>
                        <p>If the monthly complimentary session is not hosted, the revenue share for that month will revert to the standard share.</p>
                        <i class="light-text"><strong>Note:</strong> Bonus applies only to sessions delivered within the same calendar month as your free workshop or course.</i>
                    </div>
                    <div class="right">
                        <div class="bonus-tier">
                            <strong>Bonus Tiers: </strong>
                            <ul class="">
                                <li>15-min session → +5% bonus</li>
                                <li>30-min session → +10% bonus</li>
                                <li>45-min session → +15% bonus</li>
                                <li>60-min session → +20% bonus</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="section-controls">
                    <div class="tab-bar">
                        <button class="tab-btn active tab_section_filter" data-status="all" id="tab-all">All <span class="tab-count" id="cnt-all">{{ $allCount }}</span></button>
                        @if($eventCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="event" id="tab-event">Events <span class="tab-count" id="cnt-event">{{ $eventCount }}</span></button>
                        @endif
                        @if($courseCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="course" id="tab-course">Courses <span class="tab-count" id="cnt-course">{{ $courseCount }}</span></button>
                        @endif
                        @if($workshopCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="workshop" id="tab-workshop">Workshops <span class="tab-count" id="cnt-workshop">{{ $workshopCount }}</span></button>
                        @endif
                        @if($archiveCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="archive" id="tab-archive">Archive <span class="tab-count" id="cnt-archive">{{ $archiveCount }}</span></button>
                        @endif
                        @if($draftCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="draft" id="tab-draft">Drafts <span class="tab-count" id="cnt-draft">{{ $draftCount }}</span></button>
                        @endif
                        @if($approvalAwaitingCount > 0)
                            <button class="tab-btn tab_section_filter" data-status="approval_awaiting" id="tab-approval"><i class="fi fi-rr-triangle-warning"></i>Approval Awaiting <span class="tab-count" id="cnt-approval">{{ $approvalAwaitingCount }}</span></button>
                        @endif
                    </div>
                    <div class="section-filter-group">
                        <div class="bc-search">
                            <i class="fi fi-rr-search"></i>
                            <input type="text" class="search_section" id="globalSearch" placeholder="Search sessions…"/>
                        </div>
                        <select class="sec-filter status_filter" id="statusFilter">
                            <option value="">All Statuses</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="draft">Draft</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="sec-filter" onchange="filterSort(this.value)">
                            <option value="date-asc">Date ↑</option>
                            <option value="date-desc">Date ↓</option>
                            <option value="members">Most Members</option>
                            <option value="earnings">Earnings</option>
                        </select>
                    </div>
                </div>
                <!-- Cards Grid -->
                <div class="list-view" id="cardsGrid">
                    <div id="manage_host_tab_list"></div>
                </div>
                <!-- /cardsGrid -->
                <!-- No Results -->
                {{-- <div id="noResults" class="no-results hidden">
                    <div class="no-results-icon" id="noResultsIcon">🔍</div>
                    <p id="noResultsTitle">No sessions found</p>
                    <span id="noResultsMsg">Try adjusting your filters or search term.</span>
                </div> --}}
            </div>
        </div>
    </div>
</div>

<!-- CREATE MODAL -->
<div id="createModal" class="create-modal">
    <div class="create-modal-content" onclick="event.stopPropagation()">
        <div class="create-modal-header">
            <div class="create-modal-title">Create New Session</div>
            <button class="create-modal-close" onclick="closeCreateModal()">×</button>
        </div>
        <div class="create-options">
            @if($hostUser->like_to_host_course == 1)
                <div class="create-card course-card">
                    <a href="{{ route('cafe-consultant-course-create')}}">
                        <div class="create-icon">
                            <i class="fi fi-rr-book-alt"></i>
                        </div>
                        <div class="create-label">Course</div>
                        <div class="create-desc">Multi-module</div>
                    </a>
                </div>
            @endif
            @if($hostUser->like_to_host_workshop == 1)
                <div class="create-card workshop-card">
                    <a href="{{ route('cafe-consultant-workshop-create')}}">
                        <div class="create-icon">
                            <i class="fi fi-rr-tools"></i>
                        </div>
                        <div class="create-label">Workshop</div>
                        <div class="create-desc">Hands-on session</div>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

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
            // window.location.reload();
            });
        });
    });

    document.querySelectorAll('.tab-btn').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        });
    });

    $(function(){
         fetch_sub_content(
            '#manage_host_tab_list',
            "{!! route('cafe.sub-content', ['name'=>'manage_host_tab_list']) !!}",
        );

        let current_filter_status = '';
        let current_search_value = '';
        let current_status_value = '';

        // TAB CLICK
        $(".tab_section_filter").on("click", function () {

            current_filter_status = $(this).attr("data-status");

            // Archive count is the full ended set. A leftover status filter or search would shrink the list below that count.
            if (current_filter_status === 'archive') {
                current_status_value = '';
                current_search_value = '';
                $('#statusFilter').val('');
                $('#globalSearch').val('');
            }

            loadData();
        });


        // SEARCH INPUT
        $(".search_section").on("keyup", function () {

            current_search_value = $(this).val();

            loadData();
        });

        $(".status_filter").on("change", function () {

            current_status_value = $(this).val();

            loadData();
        });


        // COMMON FUNCTION
        function loadData() {

            var obj = {
                filter_status: current_filter_status,
                search_value: current_search_value,
                status_value: current_status_value,
            };

            var form_data = $.param(obj);

            var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?" + form_data;

            fetch_sub_content('#manage_host_tab_list', url);
        }

        let typingTimer;

        $(".search_section").on("keyup", function () {

            clearTimeout(typingTimer);

            current_search_value = $(this).val();

            typingTimer = setTimeout(() => {
                loadData();
            }, 300);
        });

        // $(".tab_section_filter").on("click", function(){

        //     var filter_status = $(this).attr("data-status");

        //     var obj ={
        //         'filter_status':filter_status,
        //     }

        //     var form_data =$.param(obj);

        //     var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?"+form_data;

        //     fetch_sub_content(
        //         '#manage_host_tab_list',url
        //     );
        // });

        // $(".search_section").on("keyup", function(){
        //     var search_value = $(this).val();
        //     var obj ={
        //         'search_value':search_value,
        //     }

        //     var form_data =$.param(obj);

        //     var url = "{{ route('cafe.sub-content', ['name'=>'manage_host_tab_list']) }}?"+form_data;

        //     fetch_sub_content(
        //         '#manage_host_tab_list',url
        //     );
        // });

        $('.update_about_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            const bio = this.querySelector('[name="about_yourself"]');
            if (bio && countWords(bio.value) > 60) {
                if (typeof pop_up_error_msg === 'function') {
                    pop_up_error_msg('Short bio must be 60 words or fewer.');
                } else {
                    alert('Short bio must be 60 words or fewer.');
                }
                return;
            }
            ajax_form(self, function(form, res){
                $('.about-text').text(res.about_yourself);
                form.find('textarea[name="about_yourself"]').val(res.about_yourself);
                if (bio) {
                    limitBioWords(bio);
                }
                $(".edit-about-form").slideUp(300);
                $(".about-text").slideToggle(300);
            });
        });
    });



     const BIO_MAX_WORDS = 60;

    function countWords(text) {
        return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
    }

    // Hard-blocks ANY new character once the word limit is reached
    function blockBioWordLimit(e, el) {
        // Always allow deletions/backspace/cut
        if (e.inputType && e.inputType.startsWith('delete')) {
            return true;
        }

        const currentWordCount = countWords(el.value);

        if (currentWordCount >= BIO_MAX_WORDS) {
            e.preventDefault();
            return false;
        }

        return true;
    }

    // Fallback safety net (covers paste, drag-and-drop, older browsers without beforeinput)
    function limitBioWords(el) {
        const words = el.value.trim() === '' ? [] : el.value.trim().split(/\s+/);
        if (words.length > BIO_MAX_WORDS) {
            el.value = words.slice(0, BIO_MAX_WORDS).join(' ');
        }
        const countEl = document.getElementById('bio-word-count');
        if (countEl) {
            countEl.textContent = countWords(el.value);
        }
    }

    $(".edit-about-form").hide();
    $(".edit-about").click(function () {
        $(".about-text").slideToggle(300);
        $(".edit-about-form").slideToggle(300);
        const bioEl = document.getElementById('about_yourself');
        if (bioEl) {
            limitBioWords(bioEl);
        }
    });
    $(".close-about-form").click(function () {
        $(".edit-about-form").slideUp(300);
        $(".about-text").slideToggle(300);
    });

//     let activeTab = 'all',
//         activeStatus = '',
//         activeSort = 'date-asc',
//         searchQ = '';

//     const ARCHIVE_STATUSES = ['completed', 'cancelled'];
//     const DRAFT_STATUSES = ['draft'];
//     const MAIN_STATUSES = ['upcoming', 'ongoing'];

// function filterTab(type) {
//     activeTab = type;
//     const sf = document.getElementById('statusFilter');
//     if (sf) sf.value = '';
//     activeStatus = '';

//     document.querySelectorAll('.tab-btn').forEach(b => {
//         b.className = 'tab-btn';
//     });
//     const activeBtn = document.getElementById('tab-' + type);
//     if (activeBtn) {
//         activeBtn.classList.add('active'); // just 'active', no color class for 'all'
//         if (type !== 'all') {
//             activeBtn.classList.add(type); // only add type class for event/course/workshop/etc
//         }
//     }

//     if (sf) sf.style.display = (type === 'archive' || type === 'draft' || type === 'approval') ? 'none' : '';
//     applyFilters();
// }

// function filterStatus(val) {
//     activeStatus = val;
//     applyFilters();
// }

// function filterSort(val) {
//     activeSort = val;
//     applyFilters();
// }

// function globalSearchFn(val) {
//     searchQ = val.toLowerCase();
//     applyFilters();
// }

// function applyFilters() {
//     const cols = document.querySelectorAll('.item-col');
//     let visible = 0;
//     const arr = Array.from(cols);
//     const parent = document.getElementById('cardsGrid');

//     arr.sort((a, b) => {
//         if (activeSort === 'date-asc') return a.dataset.date.localeCompare(b.dataset.date);
//         if (activeSort === 'date-desc') return b.dataset.date.localeCompare(a.dataset.date);
//         if (activeSort === 'members') return parseInt(b.dataset.members) - parseInt(a.dataset.members);
//         if (activeSort === 'earnings') return parseInt(b.dataset.earn) - parseInt(a.dataset.earn);
//         return 0;
//     });
//     arr.forEach(el => parent.appendChild(el));

//     cols.forEach(col => {
//         const status = col.dataset.status;
//         const type = col.dataset.type;
//         const title = col.querySelector('.card-title')?.textContent.toLowerCase() || '';
//         const searchMatch = !searchQ || title.includes(searchQ);
//         let show = false;

//         if (activeTab === 'archive') {
//             show = ARCHIVE_STATUSES.includes(status) && searchMatch;
//         } else if (activeTab === 'draft') {
//             show = DRAFT_STATUSES.includes(status) && searchMatch;
//         } else if (activeTab === 'approval') {
//             show = status === 'approval' && searchMatch;
//         } else {
//             const typeMatch = activeTab === 'all' || type === activeTab;
//             const statusAllowed = MAIN_STATUSES.includes(status);
//             const statusMatch = !activeStatus ? statusAllowed : status === activeStatus && statusAllowed;
//             show = typeMatch && statusMatch && searchMatch;
//         }

//         col.style.display = show ? '' : 'none';
//         if (show) visible++;
//     });

//     document.getElementById('noResults').classList.toggle('hidden', visible > 0);

//     const icon = document.getElementById('noResultsIcon');
//     const title = document.getElementById('noResultsTitle');
//     const msg = document.getElementById('noResultsMsg');
//     if (activeTab === 'archive') {
//         icon.textContent = '🗄️';
//         title.textContent = 'No archived sessions';
//         msg.textContent = 'Completed and cancelled sessions will appear here.';
//     } else if (activeTab === 'draft') {
//         icon.textContent = '📝';
//         title.textContent = 'No draft sessions';
//         msg.textContent = 'Sessions saved as drafts will appear here.';
//     } else {
//         icon.textContent = '🔍';
//         title.textContent = 'No sessions found';
//         msg.textContent = 'Try adjusting your filters or search term.';
//     }

//     const banner = document.getElementById('sectionBanner');
//     banner.className = 'section-banner';
//     if (activeTab === 'archive') {
//         banner.classList.add('archive');
//         banner.innerHTML = '<i class="fi fi-rr-archive"></i> Showing completed & cancelled sessions — these are read-only records.';
//     } else if (activeTab === 'draft') {
//         banner.classList.add('draft');
//         banner.innerHTML = '<i class="fi fi-rr-edit"></i> Showing draft sessions — publish when ready to accept registrations.';
//     } else {
//         banner.classList.add('hidden');
//     }
// }

// function updateTabCounts() {
//     const cols = document.querySelectorAll('.item-col');
//     let all = 0,
//         events = 0,
//         courses = 0,
//         workshops = 0,
//         archive = 0,
//         drafts = 0,
//         approval = 0;
//     cols.forEach(col => {
//         const s = col.dataset.status,
//             t = col.dataset.type;
//         if (DRAFT_STATUSES.includes(s)) {
//             drafts++;
//             return;
//         }
//         if (ARCHIVE_STATUSES.includes(s)) {
//             archive++;
//             return;
//         }
//         all++;
//         if (t === 'event') events++;
//         if (t === 'course') courses++;
//         if (t === 'workshop') workshops++;
//         if (s === 'approval') { approval++; return; }
//     });
//     document.getElementById('cnt-all').textContent = all;
//     document.getElementById('cnt-event').textContent = events;
//     document.getElementById('cnt-course').textContent = courses;
//     document.getElementById('cnt-workshop').textContent = workshops;
//     document.getElementById('cnt-archive').textContent = archive;
//     document.getElementById('cnt-draft').textContent = drafts;
//     document.getElementById('cnt-approval').textContent = approval;
// }

// updateTabCounts();
// applyFilters();

function setView(v) {
    const grid = document.getElementById('cardsGrid');
    grid.style.gridTemplateColumns = v === 'list' ? '1fr' : '';
    document.getElementById('btn-grid').className = 'bc-view-btn' + (v === 'grid' ? ' active' : '');
    document.getElementById('btn-list').className = 'bc-view-btn' + (v === 'list' ? ' active' : '');
}

function openCreateModal() {
    const m = document.getElementById('createModal');
    m.style.display = 'flex';
    m.onclick = closeCreateModal;
}

function closeCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}

function createNew(type) {
    closeCreateModal();
    showToast('Opening ' + type + ' creator…', 'success');
}

function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type === 'success' ? ' success' : '');
    t.innerHTML = (type === 'success' ? '✓ ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transition = 'opacity .3s';
        setTimeout(() => t.remove(), 320);
    }, 3000);
}


</script>
@endpush
