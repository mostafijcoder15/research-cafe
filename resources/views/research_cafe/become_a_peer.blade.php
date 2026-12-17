@extends('research_cafe.layouts.master')
@push('title') Become a Peer Consultant @endpush
@push('css')
<style>
.hero .hero-sub .fi {
    font-size: .75rem;
    margin-right: 4px;
    top: 1px;
    position: relative;
}

/* ===== Progress steps ===== */
.rc-glass {
    background: rgba(255, 255, 255, 0.78);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(91, 91, 214, 0.15);
    border-radius: 12px;
    box-shadow: 0 2px 18px rgba(91, 91, 214, 0.08);
}
.rc-step:not(:last-child) {
    flex: 1;
}
.rc-step:not(:last-child)::after {
    content: "";
    flex: 1;
    border-top: 1px dashed rgba(91, 91, 214, 0.3);
    margin: 0 14px;
}
.rc-step.done:not(:last-child)::after {
    border-top: 2px solid #2e9e61;
}
.rc-step-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #fff;
    border: 1.5px solid #e0dcf2;
    color: #7a779a;
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
}
.rc-step.done .rc-step-circle {
    background: var(--success);
    border-color: var(--success);
    color: #fff;
}
.rc-step.active .rc-step-circle {
    background: linear-gradient(135deg, #5b5bd6 0%, #8b5cf6 100%);
    border: 2px solid #fff;
    color: #fff;
    box-shadow: 0 2px 8px rgba(91, 91, 214, 0.25);
}
.rc-step-label {
    margin-left: 9px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #7a779a;
    white-space: nowrap;
}
.rc-step.done .rc-step-label {
    color: var(--success);
}
.rc-step.active .rc-step-label {
    color: #1e1b3a;
}

/* ===== Sidebar ===== */
.rc-side {
    position: sticky;
    top: 20px;
}
.rc-reg-card {
    background: #1e1b3a;
    border-radius: 12px;
    overflow: hidden;
    color: #fff;
}
.rc-reg-head {
    background: linear-gradient(150deg, #242065 0%, #1a1738 100%);
    padding: 20px 22px;
}
.rc-reg-head .rc-sub-label {
    color: rgba(255, 255, 255, 0.55);
}
.rc-reg-title {
    font-size: 15px;
    font-weight: 700;
}
.rc-fee-pill {
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    background: rgba(192, 57, 43, 0.18);
    color: #ff8a7a;
    border: 1px solid rgba(192, 57, 43, 0.28);
}
.rc-reg-body {
    padding: 18px 22px 22px;
}
.rc-info-row {
    padding: 10px 0;
}
.rc-info-row + .rc-info-row {
    border-top: 1px dashed rgba(255, 255, 255, 0.12);
}
.rc-info-key {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 3px;
}
.rc-info-value {
    font-size: 13px;
    font-weight: 600;
}
.rc-sum-day {
    align-items: center;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 700;
}
.rc-completion-top {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
}
.rc-completion-top span:last-child {
    color: #fff;
}
.rc-progress {
    height: 5px;
    background: rgba(255, 255, 255, 0.09);
    border-radius: 10px;
}
.rc-progress .progress-bar {
    background: linear-gradient(90deg, #c0392b, #e0604f);
    border-radius: 10px;
}
.rc-btn-cta {
    background: #c0392b;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    border: 0;
    border-radius: 8px;
    padding: 13px;
    transition:
        background 0.2s,
        box-shadow 0.2s,
        transform 0.2s;
}
.rc-btn-cta:hover {
    background: #e04e3f;
    color: #fff;
    box-shadow: 0 6px 20px rgba(192, 57, 43, 0.35);
    transform: translateY(-1px);
}
.rc-disclaimer {
    font-size: 11px;
    font-weight: 500;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.55);
}


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- Welcome Hero -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Peer-to-Peer Scheme</div>
                                <h1>Become a Peer Consultant</h1>
                                <p class="hero-sub">Share your PhD expertise with fellow students. Set your own schedule, define your rates, and help others navigate their academic journey.</p>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-clock"></i>
                                    Flexible hours
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-pound"></i>
                                    You set the fee
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-bullseye"></i>
                                    Your expertise
                                </span>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">£20–£40/hr</div>
                                        <div class="stat-label">Typical Rate</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0%</div>
                                        <div class="stat-label">Commission</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">24 hrs</div>
                                        <div class="stat-label">Profile Review</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
            </div>
            <div class="col-12 mb-4">
                <div class="rc-glass d-flex align-items-center px-3 py-3">
                    <div class="rc-step done d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">
                            <i class="fi fi-rr-check"></i>
                        </div>
                        <span class="rc-step-label d-none d-sm-inline">Account</span>
                    </div>
                    <div class="rc-step active d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">2</div>
                        <span class="rc-step-label d-none d-sm-inline">Peer Profile</span>
                    </div>
                    <div class="rc-step d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">3</div>
                        <span class="rc-step-label d-none d-sm-inline">Verification</span>
                    </div>
                    <div class="rc-step d-flex align-items-center">
                        <div class="rc-step-circle d-flex align-items-center justify-content-center">4</div>
                        <span class="rc-step-label d-none d-sm-inline">Go Live</span>
                    </div>
                </div>
            </div>
        </div>
        <form class="rc-form" action="#" method="post">
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <div class="rc-card pb mb-4">
                        <div class="sec-label">About You</div>
                        <p class="rc-sec-hint mb-3">
                            Write a short bio that students will see on your profile. What's your research focus and how can you help?
                        </p>
                        <textarea
                            class="form-control rc-input rc-textarea"
                            id="aboutText"
                            name="about"
                            rows="5"
                            maxlength="500"
                            required
                            placeholder="e.g. I'm a third-year PhD candidate in Computational Social Science, specialising in quantitative methods and data analysis. I've supported 30+ fellow researchers with everything from structuring methodology chapters to running statistical models in R and Python…"
                        ></textarea>
                        <div class="rc-hint text-end mt-2"><span id="charCount">0</span> / 500 characters</div>
                    </div>
                </div>
                <aside class="col-lg-4">
                    <div class="rc-side">
                        <div class="rc-reg-card">
                            <div class="rc-reg-head">
                                <div class="rc-sub-label mb-1">Your Peer Profile</div>
                                <div class="rc-reg-title mb-3">Registration summary</div>
                                <span class="rc-fee-pill d-inline-block" id="sumFee">£25 / hr</span>
                            </div>
                            <div class="rc-reg-body">
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Days</div>
                                    <div class="rc-info-value d-flex flex-wrap gap-1">
                                        <span class="rc-sum-none">None selected</span>
                                        <span class="rc-sum-day" data-day="Mon">Mon</span>
                                        <span class="rc-sum-day" data-day="Tue">Tue</span>
                                        <span class="rc-sum-day" data-day="Wed">Wed</span>
                                        <span class="rc-sum-day" data-day="Thu">Thu</span>
                                        <span class="rc-sum-day" data-day="Fri">Fri</span>
                                        <span class="rc-sum-day" data-day="Sat">Sat</span>
                                        <span class="rc-sum-day" data-day="Sun">Sun</span>
                                    </div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Weekly availability</div>
                                    <div class="rc-info-value" id="sumWindow">—</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Booking window</div>
                                    <div class="rc-info-value" id="sumBooking">—</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Minimum session</div>
                                    <div class="rc-info-value" id="sumDuration">1 hr</div>
                                </div>
                                <div class="rc-info-row">
                                    <div class="rc-info-key">Expertise areas</div>
                                    <div class="rc-info-value"><span class="rc-count-exp"></span> selected</div>
                                </div>

                                <div class="my-3">
                                    <div class="rc-completion-top d-flex justify-content-between mb-2">
                                        <span>Profile complete</span><span id="pctLabel">0%</span>
                                    </div>
                                    <div class="progress rc-progress">
                                        <div class="progress-bar" id="pctBar" role="progressbar" style="width: 0"></div>
                                    </div>
                                </div>

                                <button type="submit" class="rc-btn-cta btn w-100 d-flex align-items-center justify-content-center gap-2">
                                    Complete Registration <i class="fi fi-rr-arrow-right"></i>
                                </button>
                                <p class="rc-disclaimer text-center mt-3 mb-0">
                                    Your profile will be reviewed within 24 hours before going live. You'll receive an email confirmation
                                    once approved.
                                </p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>

</script>
@endpush