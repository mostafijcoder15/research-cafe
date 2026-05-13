@extends('research_cafe.layouts.master')
@push('title') Community Group @endpush
@push('css')
<style>
.gen-badge.country {
    background: var(--primary-soft);
    color: var(--primary);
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
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('my-community') }}">Communities</a></li>
                        <li class="breadcrumb-item active" aria-current="page">United Kingdom</li>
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
                                <div class="sec-eyebrow">Country Community · United Kingdom</div>
                                <h1>United Kingdom Community</h1>
                                <p class="hero-sub">A national hub for UK-based researchers, academics & students — connecting minds, sharing knowledge and growing together across disciplines.</p>
                                
                                <div class="hero-badges">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        Country
                                    </span>
                                    <span class="gen-badge ms-1 campus">
                                        <i class="fi fi-rr-bank fi-sm"></i>
                                        Campus
                                    </span>
                                </div>
                            </div>
                            <div class="col-auto">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    
</script>
@endpush