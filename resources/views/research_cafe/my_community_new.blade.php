@extends('research_cafe.layouts.master')
@push('title') My Community @endpush
@push('css')
<style>
    .hero .hero-content .right-box {
        background: #fff;
        padding: 1rem;
        border-radius: 12px;
        line-height: 1.35;
    }
    .hero .hero-content .right-box .item-part {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .hero .hero-content .right-box .item-part .ava {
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
    .hero .hero-content .right-box .item-part .light-text {
        font-size: 13px;
    }
    .hero .hero-content .right-box .item-part .main-text {
        font-size: 0.9rem;
        font-weight: 400;
        color: var(--text);
    }
    .hero .hero-content .right-box .item-part:first-child {
        border-bottom: 1px solid #afaad64a;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .hero .hero-content .right-box .item-part:first-child {
        color: var(--primary);
    }
    .hero .hero-content .right-box .item-part:last-child {
        color: var(--accent);
    }
    .hero .hero-content .right-box .item-part:first-child .main-text {
        color: var(--primary);
    }
    .hero .hero-content .right-box .item-part:last-child .main-text {
        color: var(--accent);
    }
    .hero .hero-content .right-box .item-part .main-text img {
        width: 1.25rem;
        border-radius: .25rem;
        margin-left: .25rem;
    }
    .hero.with-invite{
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
        margin-bottom: 0 !important;
    }
    .invite-box{
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        border-bottom-left-radius: var(--radius);
        border-bottom-right-radius: var(--radius);
        padding: 12px 24px;
    }
    .invite-box .fi{
        color: #444c58c9;
        margin-right: 0.75rem;
        top: 2px;
        position: relative;
    }
    .invite-box .col-md-8{
        align-content: center;
    }
    .invite-box .col-md-4 .d-flex{
        margin-left: auto;
        width: fit-content;
        gap: 10px;
    }
    .invite-box .col-md-4 .d-flex .gen_btn.accept{
        background: #2eca8b;
        border-color: #2eca8b;
    }
    .invite-box .col-md-4 .d-flex .gen_btn.accept:hover{
        background: #fff;
        color: #2eca8b;
        border-color: #2eca8b;
    }
    .invite-box .col-md-4 .d-flex .gen_btn.decline{
        background: #e43f52;
        border-color: #e43f52;
    }
    .invite-box .col-md-4 .d-flex .gen_btn.decline:hover{
        background: #fff;
        color: #e43f52;
        border-color: #e43f52;
    }
    .strip{
        padding: 1.5rem;
        background: #fff;
        border-radius: var(--radius);
    }
    .strip .flex-box {
        display: flex;
        gap: 24px;
        align-items: center;
    }
    .strip .flex-box .flex-ava {
        width: 75px;
        height: 75px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--primary-soft);
        display: block;
        text-align: center;
        line-height: 1;
        align-content: space-around;
    }
    .strip.country .flex-box .flex-ava {
        color: var(--primary);
    }
    .strip.campus .flex-box .flex-ava {
        color: #e46822;
    }
    .strip .bold-line {
        font-family: "Host Grotesk", sans-serif;
        letter-spacing: .35px;
        position: inherit;
        font-size: 20px !important;
        line-height: 1.25;
    }
    .strip .bold-line span {
        font-weight: 200;
        font-size: .875rem;
        color: var(--text-muted);
    }
    .strip.country{
        border-left: 3px solid #5b5bd6;
        /* background: #f4f4f9f2; */
    }
    .strip.campus{
        border-left: 3px solid #e46822;
        /* background: #e9e1e2; */
    }
    .strip.country .bold-line{
        color: var(--primary);
    }
    .strip.campus .bold-line{
        color: var(--accent);
    }
    .box{
        background: #fff;
        border-radius: var(--radius);
        position: relative;
        overflow: hidden;
    }
    .box .flex-box {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .box .flex-box.top {
        padding: 1.125rem;
        /* background: var(--surface-alt);
        background: linear-gradient(180deg, #5b5bd663 0%, #eaeaf9 40%, #ffffff 100%); */
    }
    .box .flex-box.top .right {
        margin-left: auto;

        background: var(--primary);
        border-radius: 32px;
        padding: 8px 22px;
        right: 0;
        position: absolute;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .box.country .flex-box.top .right {
        background: var(--primary);
    }
    .box.campus .flex-box.top .right {
        background: #e46822;
    }
    .box .flex-box.top .right * {
        color: #fff;
    }
    .box .flex-box.top .right .icon-text .item {
        color: #fff;
    }
    .box .flex-box .flex-ava {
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
    .box .flex-box .main-line {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }
    .box .gen-badge.upcoming{
        position: absolute;
        right: 1.125rem;
        top: 1.125rem;
    }
    .box .box-body {
        display: flex;
        justify-content: space-between;
    }
    .box .box-body .part {
        flex: 1;
        padding: 1.125rem;
        position: relative;
    }
    .box .box-body .part:not(:last-child) {
        border-right: 1px solid #afaad64a;
    }
    .box .box-body .counter-box {
        display: flex;
        justify-content: space-between;
        border: 1px solid #afaad64a;
        border-radius: var(--radius);
        margin-bottom: 95px;
    }
    .box .box-body .counter-box .item {
        flex: 1;
        padding: 0.5rem 1rem;
    }
    .box .box-body .counter-box .item:not(:last-child) {
        border-right: 1px solid #afaad64a;
    }
    .box .box-body .counter-box .item .counter {
        font-size: 16px;
        font-weight: 700;
        color: var(--navy);
    }
    .box .box-body .counter-box .item .label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
    }
    .box .uppercase-title{
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .box .person-box {
        display: flex;
        gap: 11px;
        margin-bottom: 16px;
    }
    .box .person-box .flex-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        background: var(--primary-soft);
        line-height: 32px;
        text-align: center;
        margin-top: 3px;
    }
    .box .person-box .flex-icon .fi {
        font-size: 14px;
        color: var(--primary);
    }
    .box .person-box .flex-icon img {
        border-radius: 8px;
        margin-top: -5.5px;
    }
    .box .person-box .flex-info {
        line-height: 1.25;
    }
    .box .person-box .flex-info .flex-label {
        font-size: 12px;
        font-weight: 300;
        color: var(--text-muted);
    }
    .box .person-box .flex-info .bold-line-sm {
        font-size: 12px !important;
    }
    .box .box-body .part:last-child .flex-box .bold-line-sm{
        font-size: 12px !important;
    }
    .box .flex-box .flex-ava .day {
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .flex-box .flex-ava .date {
        font-size: 13px;
        font-weight: 700;
    }
    .box .flex-box .flex-ava .month {
        font-size: 9px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
    }
    .box .box-body .part .part-footer {
        position: absolute;
        bottom: 1.125rem;
        left: 1.125rem;
        right: 1.125rem;
        width: auto;
    }
    .box .box-body .part .part-footer .target .inner{
        font-size: 12px;
        font-weight: 500;
        display: flex;
    }
    .box .box-body .part .part-footer .target .inner .fi{
        color: #8886aa;
        top: 2px;
        position: relative;
        margin-right: 8px;
    }
    .box .box-body .part .part-footer .btn {
        width: 50%;
        padding: .5rem .75rem;
        font-size: .85rem;
        float: right;
    }
    .box .box-body .part .part-footer .info-box {
        font-size: .825rem;
        color: #d97706;
        font-weight: 500;
        float: right;
        background: rgba(217, 119, 6, .1);
        padding: 8px 14px;
        border-radius: 0.375rem;
    }
    .box .box-body .part .part-footer .info-box .fi {
        top: 2px;
        position: relative;
        margin-right: 4px;
    }

    .box.country .gen-badge {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .box.campus .gen-badge {
        background: var(--accent-soft);
        color: var(--accent);
    }
    .box.campus .flex-box.top{
        /* background: linear-gradient(180deg, #c0392b38 0%, #fdecea 40%, #ffffff 100%); */
    }
    .box.campus .box-body .counter-box .item .counter{
        color: #e46822;
    }
    .box.campus .person-box .flex-icon .fi{
        color: #e46822;
    }
    .box.campus .act-link{
        color: #e46822 !important;
    }
    .box.campus .box-body .part .part-footer .btn{
        background: #e46822;
        border-color: inherit;
    }
    .box.campus .box-body .part .part-footer .btn:hover{
        background: #fff;
        color: #e46822;
        border-color: #e46822;
    }
    .box.campus .box-body .part .part-footer .target .fi{
        color: #e46822;
    }
    .box .no-info{
        border: 1px solid #afaad64a;
        border-radius: 8px;
        padding: .35rem .75rem;
        font-size: .8rem;
        font-weight: 400;
        width: 100%;
        display: block;
    }

    .box.blank{
        padding: 1.125rem;
        /* height: 20rem;
        display: flex;
        align-items: center;
        justify-content: center; */
        border: 2px dashed #afaad64a;
    }
    .box.blank .blank-icon{
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 1.25rem;
        margin-bottom: .85rem;
    }
    .box.blank .blank-icon .fi{
        display: flex;
        line-height: 1;
    }
    .box.blank .blank-icon.hidden{
        visibility: hidden;
    }
    .box.blank .title{
        font-size: 15px !important;
    }

    .filter-box .bold-line{
        font-family: "Host Grotesk", sans-serif;
        letter-spacing: .35px;
        position: inherit;
        font-size: 20px !important;
        line-height: 1.25;
    }
    .filter-box .bold-line span{
        font-weight: 200;
        font-size: .875rem;
        color: var(--text-muted);
    }
    .filter-box .right-msg{
        margin-left: auto;
        width: fit-content;
        z-index: 2;
        position: relative;
        margin-top: 2rem;
    }
    .filter-box .right-msg .fi{
        top: 1px;
        position: relative;
        margin-right: 6px;
    }

    .search-part .gen_btn{
        background: #e46822;
        border-color: #e46822;
    }
    .search-part .gen_btn:hover{
        background: #fff;
        color: #e46822;
        border-color: #e46822;
    }
    .search-part .filter-box p{
        position: inherit;
    }
    .search-part .filter-box {
        position: relative;
        overflow: hidden;
        padding: 1.5rem;
        background: #e468221a;
    }
    /* Large soft curved shape */
    .search-part .filter-box::before {
        content: "";
        position: absolute;
        width: 700px;
        height: 700px;
        top: -540px;
        left: 700px;
        border-radius: 50%;
        background: rgb(234 202 195 / 37%);
    }
    /* Another curved shape */
    .search-part .filter-box::after {
        content: "";
        position: absolute;
        width: 500px;
        height: 600px;
        top: -510px;
        right: -250px;
        border-radius: 50%;
        background: #efc1b74d;
    }
    .search-part .filter-box .filter {
        display: flex;
        align-items: center;
        width: 100%;
        padding: .5rem;
        background: #fff;
        border-radius: 12px;
        z-index: 2;
        position: relative;
        margin-top: 0.75rem;
    }
    .search-part .filter-box .filter .filter-input {
        flex: 1;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 .75rem;
        border-right: 1px solid #afaad64a;
    }
    .search-part .filter-box .filter .filter-input input {
        width: 100%;
        border: 0;
        outline: 0;
    }
    .search-part .filter-box .filter .filter-input input::placeholder {
        color: #637083;
    }
    .search-part .filter-box .filter .filter-dropdown {
        width: 35%;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 1.5rem;
        border-right: 1px solid #afaad64a;
    }
    .search-part .filter-box .filter .filter-dropdown select {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        color: #637083;
        cursor: pointer;
    }
    .search-part .filter-box .filter .input-icon{
        color: #637083c9;
        margin-right: 0.75rem;
        margin-top: 3px;
    }
    .search-part .filter-box .filter .gen_btn{
        padding: .5rem .75rem;
        font-size: .85rem;
        margin: 0 .75rem 0 1.5rem;
    }

    .search-result{
        font-weight: 500;
    }
    .community-bar{
        display: flex;
        justify-content: flex-start;
        border: 1px solid #afaad64a;
        border-radius: var(--radius);
        background: #fff;
        width: 100%;
        margin-bottom: .5rem;
    }
    .community-bar .part{
        padding: 1.25rem;
        width: 20%;
    }
    .community-bar .part:not(:last-child) {
        /* border-right: 1px solid #afaad64a; */
    }
    .community-bar .part:nth-child(1) {
        width: 40%;
    }
    .community-bar .part:nth-child(2) {
        width: 21%;
    }
    .community-bar .part:nth-child(5) {
        width: 18%;
    }
    .community-bar .part .flex-box {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .community-bar .part .flex-box .flex-ava {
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
    .community-bar .part .flex-box .main-line {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }
    .community-bar .part:nth-child(n+2):nth-child(-n+5) .flex-box .flex-ava {
        width: 30px;
        height: 30px;
        border-radius: 8px;
    }

    .suggesion-bar{
        display: flex;
        justify-content: flex-start;
        border: 2px dashed #afaad64a;
        border-radius: var(--radius);
        background: #fcf6f6;
        width: 100%;
    }
    .suggesion-bar .part:nth-child(1) {
        width: 82%;
    }
    .suggesion-bar .part:nth-child(2) {
        width: 18%;
    }
    .suggesion-bar .part{
        padding: 1.25rem;
        width: 20%;
    }
    .suggesion-bar .part .flex-box {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .suggesion-bar .part .flex-box .flex-ava {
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
    .suggesion-bar .part .flex-box .main-line {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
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
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Community Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12">

                <!-- ── Hero Banner ── -->
                <div class="hero mb-4 with-invite">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col-md-7">
                                <div class="sec-eyebrow">Learn, Practice and Grow Together</div>
                                <h1>Grow with a community <br> that's already around you</h1>
                                <span class="hero-sub">
                                    From your country to your campus, local communities give you the resources, support, and connections to learn and practice alongside fellow researchers.
                                </span>
                            </div>
                            <div class="col-md-5">
                                <div class="right-box">
                                    <div class="item-part">
                                        <div class="ava">
                                            <i class="fi fi-rr-marker"></i>
                                        </div>
                                        <div>
                                            <div class="light-text mt-0">You're based in</div>
                                            <div class="main-text">
                                                {{ $cafeUser->presentLocation->name ?? 'United Kingdom' }}
                                                @php
                                                    $flagCode = strtolower($cafeUser->presentLocation->iso_3166_2 ?? 'gb');
                                                @endphp
                                                <img src="{{ asset('assets/img/flags/4x3/'.$flagCode.'.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                            </div>
                                        </div>
                                    </div>
                                    @if(in_array((int) ($cafeUser->current_level ?? 0), [1, 3], true))
                                    <div class="item-part">
                                        <div class="ava">
                                            <i class="fi fi-rr-school"></i>
                                        </div>
                                        <div>
                                            <div class="light-text mt-0">You're a student of</div>
                                            <div class="main-text">
                                                {{ $cafeUser->university ?? 'University A' }} @if(!empty($cafeUser->instituteCountry->name)), {{ $cafeUser->instituteCountry->name }}@endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="invite-box mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <i class="fi fi-rr-invite-alt"></i>You have been invited to join the community <span class="bold-line-sm">United Kingdom Community</span>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex">
                                <button type="button" class="btn gen_btn accept">Accept Invite</button>
                                <button type="button" class="btn gen_btn decline">Decline</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="strip country">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="flex-box">
                                        <div class="flex-ava">
                                            <i class="fi fi-rr-marker"></i>
                                        </div>
                                        <div>
                                            <div class="bold-line">
                                                Country Community <br>
                                                <span>Connect with researchers based in your country - share opportunities, attend local events, and grow together.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end">
                                    {{-- <div class="gen-badge dark-blue mt-4">Matched by your location</div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <div class="strip campus">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="flex-box">
                                        <div class="flex-ava">
                                            <i class="fi fi-rr-school"></i>
                                        </div>
                                        <div>
                                            <div class="bold-line">
                                                Campus Community <br>
                                                <span>Meet researchers from your own institute - matched by the university or campus on your profile.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end">
                                    {{-- <div class="gen-badge orange mt-4">Matched by your institute</div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @forelse($communities as $community)
                        @php
                            $isCountry = $community->community_type === 'country';
                            $isCampus = $community->community_type === 'campus';
                            $boxClass = $isCampus ? 'campus' : 'country';
                            $countryName = optional($community->country)->name ?? '';
                            $flagCode = strtolower(optional($community->country)->iso_3166_2 ?? 'gb');
                            $restrictedLabels = $community->audiences
                                ->pluck('audience')
                                ->unique()
                                ->map(fn ($id) => $audienceLabels[(int) $id] ?? null)
                                ->filter()
                                ->values();
                            $membership = $community->groupMembers->first();
                            $membershipStatus = $membership ? (int) $membership->status : null;
                            $upcomingEvents = $community->events->take(2);
                            $upcomingCount = $community->events->count();

                            if ($isCampus) {
                                $campusAdvisor = $community->advisor
                                    ?? optional($community->advisors->first())->advisor;
                                $advisorPeople = $campusAdvisor ? collect([$campusAdvisor]) : collect();
                            } else {
                                $advisorPeople = $community->advisors
                                    ->map(fn ($row) => $row->advisor)
                                    ->filter()
                                    ->values();
                            }
                        @endphp
                    <div class="col-md-12 {{ !$loop->first ? 'mt-4' : '' }}">
                        <div class="box {{ $boxClass }}">
                            <div class="flex-box top">
                                <div class="flex-ava">
                                    @if($isCountry)
                                        <img src="{{ asset('assets/img/flags/4x3/'.$flagCode.'.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                    @else
                                        <i class="fi fi-rr-school"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="main-line">{{ $community->community_name }}</div>
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            @if($isCampus)
                                                {{ $community->institute }}
                                                @if($community->city || $countryName)
                                                    <i class="fi fi-rr-marker ms-2"></i>
                                                    {{ collect([$community->city, $countryName])->filter()->implode(', ') }}
                                                @endif
                                            @else
                                                <i class="fi fi-rr-marker"></i>
                                                {{ $countryName }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="icon-text mt-0">
                                        <div class="item">
                                            {{ $isCampus ? 'Your on-campus community' : 'Your local country community' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="part">
                                    <p>{{ $community->short_description }}</p>
                                    <div class="counter-box">
                                        <div class="item">
                                            <div class="counter">{{ $community->members_count ?? 0 }}</div>
                                            <div class="label">Members</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">{{ $community->events_count ?? 0 }}</div>
                                            <div class="label">Events</div>
                                        </div>
                                        <div class="item">
                                            <div class="counter">{{ optional($community->created_at)->format('Y') }}</div>
                                            <div class="label">Established</div>
                                        </div>
                                    </div>
                                    <div class="part-footer">
                                        <div class="person-box">
                                            <div class="flex-icon mt-0">
                                                <i class="fi fi-rr-lock"></i>
                                            </div>
                                            <div class="flex-info">
                                                <div class="target">
                                                    <div class="uppercase-title mb-1">Restricted To</div>
                                                    <div class="inner">
                                                        {{ $restrictedLabels->isNotEmpty() ? $restrictedLabels->implode(', ') : '—' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="part">
                                    @if($advisorPeople->isNotEmpty())
                                        <div class="uppercase-title">Advisor</div>
                                        @foreach($advisorPeople as $advisor)
                                            <div class="person-box">
                                                <div class="flex-icon">
                                                    @if(!empty($advisor->profile_photo))
                                                        <img src="{{ tmp_aws_media($advisor->profile_photo) }}" class="img-fluid" alt="User">
                                                    @else
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-info">
                                                    <span class="bold-line-sm">{{ $advisor->full_name }}</span>
                                                    <div class="flex-label">
                                                        {{ $advisor->designation ?? 'Advisor' }}
                                                        @if(!empty($advisor->university))
                                                            <span class="mx-1">&bull;</span> {{ $advisor->university }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if($isCampus && $community->ambassador)
                                        <div class="uppercase-title">Ambassador</div>
                                        <div class="person-box">
                                            <div class="flex-icon">
                                                @if(!empty($community->ambassador->profile_photo))
                                                    <img src="{{ tmp_aws_media($community->ambassador->profile_photo) }}" class="img-fluid" alt="User">
                                                @else
                                                    <i class="fi fi-rr-user"></i>
                                                @endif
                                            </div>
                                            <div class="flex-info">
                                                <span class="bold-line-sm">{{ $community->ambassador->full_name }}</span>
                                                <div class="flex-label">
                                                    {{ $community->ambassador->designation ?? 'Ambassador' }}
                                                    @if(!empty($community->ambassador->university))
                                                        <span class="mx-1">&bull;</span> {{ $community->ambassador->university }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if($community->secretary)
                                        <div class="uppercase-title">Secretary</div>
                                        <div class="person-box">
                                            <div class="flex-icon">
                                                @if(!empty($community->secretary->profile_photo))
                                                    <img src="{{ tmp_aws_media($community->secretary->profile_photo) }}" class="img-fluid" alt="User">
                                                @else
                                                    <i class="fi fi-rr-user"></i>
                                                @endif
                                            </div>
                                            <div class="flex-info">
                                                <span class="bold-line-sm">{{ $community->secretary->full_name }}</span>
                                                <div class="flex-label">
                                                    {{ $community->secretary->designation ?? 'Secretary' }}
                                                    @if(!empty($community->secretary->university))
                                                        <span class="mx-1">&bull;</span> {{ $community->secretary->university }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="part">
                                    <div class="uppercase-title">What's Next</div>
                                    @if($upcomingCount > 0)
                                        <span class="gen-badge upcoming">{{ $upcomingCount }} Upcoming</span>
                                        @foreach($upcomingEvents as $event)
                                            @php
                                                $startDateTime = \Carbon\Carbon::parse($event->start_date);
                                                $endDateTime = \Carbon\Carbon::parse($event->end_date);
                                                $duration = $startDateTime->diff($endDateTime);
                                                $hours = $duration->h;
                                                $minutes = $duration->i;
                                                $hourLabel = $hours ? $hours . ' ' . ($hours == 1 ? 'hr' : 'hrs') : '';
                                                $minuteLabel = $minutes ? $minutes . ' ' . ($minutes == 1 ? 'min' : 'mins') : '';
                                                $durationLabel = trim($hourLabel . ' ' . $minuteLabel);
                                                $formats = [
                                                    'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                                                    'in_person' => ['icon' => 'fi fi-rr-users', 'label' => 'In Person'],
                                                ];
                                                $format = $formats[$event->session_format] ?? ['icon' => 'fi fi-rr-marker', 'label' => ucfirst(str_replace('_', ' ', (string) $event->session_format))];
                                            @endphp
                                            <div class="flex-box mb-3">
                                                <div class="flex-ava">
                                                    <div class="day">{{ $startDateTime->format('D') }}</div>
                                                    <div class="date">{{ $startDateTime->format('d') }}</div>
                                                    <div class="month">{{ $startDateTime->format('M') }}</div>
                                                </div>
                                                <div>
                                                    <div class="bold-line-sm">{{ $event->title }}</div>
                                                    <div class="icon-text mt-0">
                                                        <div class="item">
                                                            <i class="fi fi-rr-clock"></i>
                                                            {{ $startDateTime->format('g:i A') }}
                                                            @if($durationLabel)
                                                                &bull; {{ $durationLabel }}
                                                            @endif
                                                        </div>
                                                        <div class="item">
                                                            <i class="{{ $format['icon'] }}"></i>
                                                            {{ $format['label'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <a href="javascript:void(0)" class="act-link hov_clr mb-4 d-block">See all {{ $community->events_count ?? $upcomingCount }} events →</a>
                                    @else
                                        <span class="no-info text-danger">No event available</span>
                                    @endif
                                    <div class="part-footer" data-community-actions data-community-id="{{ $community->id }}">
                                        @php $joinPolicy = $community->join_policy ?? 'request'; @endphp
                                        @if($membershipStatus === 0 && $joinPolicy !== 'open')
                                            <div class="info-box">
                                                <i class="fi fi-rr-duration"></i>
                                                Awaiting for Approval
                                            </div>
                                        @elseif($membershipStatus === 1 || $joinPolicy === 'open')
                                            <a href="{{ route('cafe-my-community-details') }}">
                                                <button type="button" class="btn gen_btn">View</button>
                                            </a>
                                        @elseif($joinPolicy === 'invite')
                                            <div class="info-box">
                                                <i class="fi fi-rr-lock"></i>
                                                Invite only
                                            </div>
                                        @else
                                            <button type="button"
                                                class="btn gen_btn js-request-join"
                                                data-community-id="{{ $community->id }}">
                                                Request to Join
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-md-12">
                        <div class="box blank">
                            <div class="row">
                                <div class="col-md-6 text-center px-5">
                                    <div class="blank-icon">
                                        <i class="fi fi-rr-not-found-magnifying-glass"></i>
                                    </div>
                                    <div class="bold-line-sm title mb-1">We’re Not in Bangladesh Yet</div>
                                    <p>We’re looking for passionate academic leaders to help establish and represent our community in <span class="bold-line-sm">Bangladesh</span>. If you’re interested in taking an active role in building our community in the country, we’d love to hear from you.</p>
                                </div>
                                <div class="col-md-6 text-center px-5">
                                    <div class="blank-icon hidden">
                                        <i class="fi fi-rr-not-found-magnifying-glass"></i>
                                    </div>
                                    <div class="bold-line-sm title mb-1">Interested in getting involved?</div>
                                    <p>Register your interest and tell us a little about yourself. Our team will review your submission and, if there is sufficient interest, we will work with you to establish and grow our local community in <span class="bold-line-sm">Bangladesh</span>.</p>
                                </div>
                                <div class="col-md-12 text-center mt-3">
                                    <button type="button" class="btn-rc-light">Register Your Interest →</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforelse
                    
                    <div class="col-md-12 mt-4 search-part">
                        <div class="rc-card mb-4 filter-box">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="bold-line">
                                        Join our Research Café community at your campus <br>
                                        <span>Students like you are joining our on-campus communities across the world to learn, practice and exchange research skills.</span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="right-msg">
                                        <i class="fi fi-rr-marker"></i>
                                        We're now active across 10 campuses worldwide.
                                    </div>
                                </div>
                            </div>
                            <div class="filter">
                                <div class="filter-input">
                                    <i class="fi fi-rr-school input-icon"></i>
                                    <input type="text" placeholder="Search your campus">
                                </div>
                                <div class="filter-dropdown">
                                    <i class="fi fi-rr-marker input-icon"></i>
                                    <select>
                                        <option value="">All countries</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                    </select>
                                </div>
                                <button type="button" class="btn gen_btn">Search</button>
                            </div>
                        </div>
                        <div class="search-result mb-3">3 Communities found.</div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">Aston University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Aston University
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag">
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">Birmingham</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                United Kingdom
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">54</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Total Members
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">5</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Upcoming Events
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">SOAS University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                SOAS University of London
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag">
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">London</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                United Kingdom
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">15</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Total Members
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">2</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Upcoming Events
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        <div class="community-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-school"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">Liverpool University Community</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                University of Liverpool
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag">
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">Liverpool</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                United Kingdom
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">54</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Total Members
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div>
                                        <div class="bold-line-sm">13</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Upcoming Events
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn gen_btn mt-2">Request to Join</button>
                            </div>
                        </div>
                        <div class="suggesion-bar">
                            <div class="part">
                                <div class="flex-box">
                                    <div class="flex-ava">
                                        <i class="fi fi-rr-not-found-magnifying-glass"></i>
                                    </div>
                                    <div>
                                        <div class="main-line">Don't see your university?</div>
                                        <div class="icon-text mt-0">
                                            <div class="item">
                                                Suggest a campus and we'll help set up a Campus Advisor and Ambassador.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="part">
                                <button type="button" class="btn-rc-light">Suggest a Campus</button>
                            </div>
                        </div>
                        {{-- <div class="box blank">
                            <div class="inner">
                                <p class="text-danger">No campus community available</p>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Magnam explicabo dignissimos repudiandae quod nam vitae eum! Minus, eaque? Veniam fugit facilis nihil totam accusantium earum.</p>
                                <button type="button" class="btn-rc-light">Lorem Button</button>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
$(function () {
    $(document).on('click', '.js-request-join', function () {
        var $btn = $(this);
        var communityId = $btn.data('community-id');
        if (!communityId || $btn.prop('disabled')) return;

        $btn.prop('disabled', true).text('Submitting...');

        $.post("{{ route('ajax-post', ['name' => 'community_join_request']) }}", {
            _token: "{{ csrf_token() }}",
            community_id: communityId
        })
        .done(function (res) {
            var $footer = $btn.closest('[data-community-actions]');
            if (res && Number(res.membership_status) === 1) {
                $footer.html(
                    '<a href="{{ route('cafe-my-community-details') }}">' +
                        '<button type="button" class="btn gen_btn">View</button>' +
                    '</a>'
                );
            } else {
                $footer.html(
                    '<div class="info-box">' +
                        '<i class="fi fi-rr-duration"></i> Awaiting for Approval' +
                    '</div>'
                );
            }
            if (res && res.msg && typeof toastr !== 'undefined') {
                toastr.success(res.msg);
            }
        })
        .fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.msg)
                ? xhr.responseJSON.msg
                : 'Unable to submit join request.';
            if (typeof toastr !== 'undefined') {
                toastr.error(msg);
            } else {
                alert(msg);
            }
            $btn.prop('disabled', false).text('Request to Join');
        });
    });
});
</script>
@endpush
