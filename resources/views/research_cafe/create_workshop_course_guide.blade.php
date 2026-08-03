@extends('research_cafe.layouts.master')
@push('title') Create Workshop Course Guide @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .rc-card .card-header-rc .card-icon {
        line-height: 30px;
        font-weight: 600;
    }
    .rc-card p{
        font-size: .85rem;
    }
    .table-card{
        border-radius: 0;
    }
    .table-card table tbody td:first-child{
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
    }
    ul.clause-list {
        list-style: none;
        padding-left: 4px;
    }
    ul.clause-list li {
        position: relative;
        padding: 9px 0 9px 20px;
        font-size: 14px;
        color: #3c3960;
        line-height: 1.6;
        border-bottom: 1px solid var(--border);
    }
    ul.clause-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    ul.clause-list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 17px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--primary);
    }
    /* Callouts */
    .msg-box {
        display: flex;
        gap: 12px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 14px 16px;
        margin: 16px 0;
        font-size: 13px;
        color: #3c3960;
        line-height: 1.6;
        background: var(--surface-alt);
    }
    .msg-box .icon {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 14px;
    }
    .msg-box strong {
        font-weight: 700;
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
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('host-dashboard') }}">Host Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Consultant Guide</li>
                    </ul>
                </nav>
            </div>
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
                                <div class="sec-eyebrow">Consultant Guide</div>
                                <h1>Creating a New Workshop or Course</h1>
                                <span class="hero-sub">
                                    A step-by-step guide for consultants — whether you're a member, an academic, or an organisation, here's everything you need to get a workshop or course ready for review.
                                </span>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">4</div>
                                        <div class="stat-label">Guided Steps</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">5</div>
                                        <div class="stat-label">Required Fields</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">~10 min</div>
                                        <div class="stat-label">To Complete</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="col-md-12 mb-4">
                        <div class="rc-card">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Before You Start</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>The Create Workshop/Course form is organised into four steps, shown as a progress bar at the top of the page. You can move forward with Continue, and every step can be saved as a draft if you're not ready to submit.</p>
                                <ul class="clause-list mb-0">
                                    <li>Step 1 — Basic Info</li>
                                    <li>Step 2 — Session Details</li>
                                    <li>Step 3 — Content</li>
                                    <li>Step 4 — Review &amp; Submit</li>
                                </ul>
                                <div class="msg-box">
                                    <i class="fi fi-rr-info icon"></i>
                                    <div><strong>Tip:</strong> You don't need to finish in one sitting. Select Save as Draft on any step to come back later — your workshop or course stays private until you submit it for review.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
$(document).ready(function () { 
    $(".signature-date").flatpickr({
        dateFormat: 'd-m-Y',
        allowInput: false
    });
});
</script>
@endpush