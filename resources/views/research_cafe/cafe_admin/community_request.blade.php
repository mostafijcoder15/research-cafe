@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Community Request @endpush
@push('css')
<style>
    .hero .stat-delta {
        color: var(--text-muted);
    }
    .controls-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .controls-bar .tab-group {
        display: flex;
        align-items: center;
        gap: 2px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 4px;
        width: fit-content;
    }
    .controls-bar .tab-group .tab-btn {
        padding: .48rem .75rem;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border: none;
        background: transparent;
        transition: all .18s;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .controls-bar .tab-group .tab-btn.active {
        background: #50519e;
        color: #fff;
    }
    .controls-bar .search-wrap {
        position: relative;
    }
    .controls-bar .search-wrap input {
        width: 420px;
        font-size: 13px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 6px 14px 6px 36px;
        background: var(--surface);
        color: var(--navy);
        outline: none;
        transition: border-color .15s;
    }
    .controls-bar .search-wrap input:focus {
        border-color: var(--primary);
    }
    .controls-bar .search-wrap input::placeholder {
        color: var(--text-muted);
    }
    .controls-bar .search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
        pointer-events: none;
    }
    .community-request-table td.col-actions .review-btn {
        position: static;
        top: auto;
        margin-left: 0;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Community Management</div>
                                <h1>Community Request</h1>
                                <p class="hero-sub">Review community requests submitted by members who want Research Café at their university. Approve or reject each request; rejection remarks are shown on the member portal.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalCount ?? 0 }}</div>
                                        <div class="stat-label">Total Requests</div>
                                        <div class="stat-delta">All-time submissions</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
                                        <div class="stat-label">Pending Review</div>
                                        <div class="stat-delta text-warning">Awaiting decision</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $approvedCount ?? 0 }}</div>
                                        <div class="stat-label">Approved</div>
                                        <div class="stat-delta text-success">Accepted campuses</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">{{ $deniedCount ?? 0 }}</div>
                                        <div class="stat-label">Rejection</div>
                                        <div class="stat-delta text-danger">Declined with remarks</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="controls-bar">
                    <div class="tab-group" id="tabGroup">
                        <button class="tab-btn active filter_section" data-status="all">All @if(($totalCount ?? 0) > 0)<span class="count" id="count-all">{{ $totalCount }}</span>@endif</button>
                        <button class="tab-btn filter_section" data-status="pending">Pending @if(($pendingCount ?? 0) > 0)<span class="count" id="count-pending">{{ $pendingCount }}</span>@endif</button>
                        <button class="tab-btn filter_section" data-status="approved">Approved @if(($approvedCount ?? 0) > 0)<span class="count" id="count-approved">{{ $approvedCount }}</span>@endif</button>
                        <button class="tab-btn filter_section" data-status="declined">Rejection @if(($deniedCount ?? 0) > 0)<span class="count" id="count-declined">{{ $deniedCount }}</span>@endif</button>
                    </div>
                    <div class="search-wrap">
                        <i class="fi fi-rr-search"></i>
                        <input class="search-input" id="searchInput" type="text" placeholder="Search by member, university, email, or country…">
                    </div>
                </div>
                <div id="campusSuggestionTable"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(function(){
        document.querySelectorAll('.tab-btn').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
            });
        });

        fetch_sub_content(
            '#campusSuggestionTable',
            "{!! route('admin.sub-content', ['name'=>'campus_suggestion_list']) !!}"
        );

        let current_filter_status = '';
        let current_search_value = '';
        let typingTimer;

        $(".filter_section").on("click", function () {
            current_filter_status = $(this).attr("data-status");
            loadData();
        });

        function loadData() {
            var obj = {
                filter_status: current_filter_status,
                search: current_search_value,
            };
            var form_data = $.param(obj);
            let url = "{{ route('admin.sub-content', ['name'=>'campus_suggestion_list']) }}?" + form_data;
            fetch_sub_content('#campusSuggestionTable', url);
        }

        $(".search-input").on("keyup", function () {
            clearTimeout(typingTimer);
            current_search_value = $(this).val();
            typingTimer = setTimeout(() => {
                loadData();
            }, 300);
        });
    });
</script>
@endpush
