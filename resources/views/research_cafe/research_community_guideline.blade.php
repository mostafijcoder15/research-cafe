@extends('research_cafe.layouts.master')
@push('title') Community Guidelines @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .hero .hero-content .hero-sub {
        margin-bottom: 20px;
        max-width: 100%;
    }
    .msg-box {
        display: flex;
        gap: 12px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 14px 16px;
        font-size: 13px;
        color: #3c3960;
        line-height: 1.6;
        background: rgba(217, 119, 6, .1);
    }
    .msg-box .icon {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 14px;
        color: #d97706;
    }
    .rc-card p {
        font-size: .85rem;
    }
    .rc-card .can-offer .rc-card.course{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .rc-card .can-offer .rc-card.course{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .rc-card .can-offer .rc-card.course .bold-line-sm{
        color: var(--accent-c);
    }
    .rc-card .can-offer .rc-card.course .gen-badge{
        background: var(--accent-soft);
        border: 1px solid #ebc8b9;
    }
    .rc-card .can-offer .rc-card.workshop{
        background: var(--success-soft);
        color: var(--success);
    }
    .rc-card .can-offer .rc-card.workshop{
        background: var(--success-soft);
        color: var(--success);
    }
    .rc-card .can-offer .rc-card.workshop .bold-line-sm{
        color: var(--success);
    }
    .rc-card .can-offer .rc-card.workshop .gen-badge{
        background: var(--success-soft);
        border: 1px solid #b2dfbb;
    }
    .rc-card .can-offer p{
        font-size: 0.8rem;
    }
    .rc-card .gl-list { 
        padding-left: 6px; 
        display: flex; 
        flex-direction: column; 
        gap: 10px; 
    }
    .rc-card .gl-list .gl-list-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-weight: 400;
        line-height: 1.55;
        font-size: .85rem;
        color: #3c3960;
    }
    .rc-card .gl-list .gl-list-item b { 
        font-weight: 700;
        color: var(--navy);
        font-size: .825rem;
    }
    .rc-card .gl-list .gl-list-item .gl-icon {
        width: 19px; 
        height: 19px; 
        border-radius: 6px; 
        flex-shrink: 0; 
        margin-top: 1px;
        background: var(--primary-soft); 
        color: var(--primary);
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 10px; 
        font-weight: 900;
    }
    .rc-card .gl-list .gl-list-item .gl-icon.tick {
        background: var(--success-soft); 
        color: var(--success);
    }
    .rc-card .gl-list .gl-list-item .gl-icon.cross {
        background: var(--accent-soft); 
        color: var(--accent);
    }
    .contact-btn{
        width: 100%;
        margin-top: 1.5rem;
        padding: .5rem .75rem;
        font-size: .85rem;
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
                                <div class="sec-eyebrow">Community Guidelines</div>
                                <h1>Consulting Standards for Research Café</h1>
                                <p class="hero-sub">
                                    These guidelines set the standard for everything delivered on Research Café. They apply to every verified consultant and every session listed on the platform, and exist to keep the community focused, credible, and useful for PhD candidates, faculty, and researchers worldwide.
                                </p>
                                <div class="hero-badges">
                                    <span class="gen-badge dark-blue">
                                        Applies to all Verified Consultants
                                    </span>
                                    <span class="gen-badge ms-1 green">
                                        Effective for New & Existing Consultants
                                    </span>
                                </div>
                            </div>
                            <div class="col-auto">
                                
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="msg-box mb-4">
                            <i class="fi fi-rr-info icon"></i>
                            <div><strong>Consulting is limited to Courses and Workshops</strong> <br>
                            To keep Research Café focused on structured learning, consultants may list <strong>Courses</strong> and <strong>Workshops</strong> only — see Section 2 for full detail.</div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    1
                                </div>
                                <span class="card-title-rc">Purpose & Scope</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>Research Café is a global academic community built for doctoral researchers, faculty, and postdocs. Everything delivered on the platform should help members build real skills, deepen their research practice, or move their academic work forward.</p>
                                <p class="mb-0">These guidelines apply to every consultant from the moment they're verified, and to every course or workshop they list — including titles, descriptions, session content, materials, and live conduct during sessions.</p>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    2
                                </div>
                                <span class="card-title-rc">What Consultants Can Offer</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>Verified consultants may create and list two session formats:</p>
                                <div class="row can-offer">
                                    <div class="col-md-6">
                                        <div class="rc-card course">
                                            <div class="bold-line-sm mb-2">Courses</div>
                                            <p>Structured, multi-session programmes with a clear syllabus, learning outcomes, and a defined start and end — e.g. a 4-week course on qualitative coding methods.</p>
                                            <span class="gen-badge">Allowed</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="rc-card workshop">
                                            <div class="bold-line-sm mb-2">Workshops</div>
                                            <p>Single-session, hands-on sessions with a specific, practical skill or outcome — e.g. a 90-minute workshop on structuring a literature review.</p>
                                            <span class="gen-badge">Allowed</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    3
                                </div>
                                <span class="card-title-rc">Content Quality Standards</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gl-list">
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Every course or workshop must have a <b>clear title, description, and stated learning outcome</b> before it can go live.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Content must sit within the consultant's <b>stated field of research or genuine area of expertise</b> from their consultant profile.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Courses must specify session count, cadence, and duration; workshops must specify a single fixed date and duration.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Any prerequisites, required reading, or materials must be listed on the session page in advance.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>Listings may not be vague placeholders, "coming soon" pages, or duplicates of another listing.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>Titles and descriptions may not misrepresent the format — e.g. labelling a workshop as a course, or vice versa.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    4
                                </div>
                                <span class="card-title-rc">Consulting Conduct</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gl-list">
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Start and end sessions on time, and notify enrolled members promptly of any reschedule or cancellation.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Deliver the session as described in the listing — same format, scope, and outcomes members signed up for.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Treat all attendees with professionalism and respect, regardless of career stage, institution, or background.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Keep feedback constructive and academic — critique the work, not the person.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No soliciting attendees for outside paid work during a session.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No collecting personal contact details from attendees without their explicit consent.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    5
                                </div>
                                <span class="card-title-rc">Community Respect</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gl-list">
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Research Café is a global, multi-disciplinary community — sessions should welcome members from any institution, country, or career stage.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No harassment, discrimination, hate speech, or personal attacks in sessions, materials, or messages.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No plagiarised or unattributed material — cite sources and give credit for others' work.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No sharing of confidential, unpublished, or third-party research data without proper authorisation.</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No spam, unrelated promotion, or recruiting members into external platforms, groups, or services.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    6
                                </div>
                                <span class="card-title-rc">Verification & Accountability</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>Consultant status is granted after review of the information submitted at registration and can be reviewed at any time. Consultants are expected to keep their profile, institution, and field of research accurate and up to date.</p>
                                <p class="mb-0">Consistently low attendee ratings, repeated no-shows, or verified guideline breaches may result in a listing being removed, a formal warning, or — for serious or repeated violations — suspension of consultant privileges.</p>
                            </div>
                        </div>
                        <div class="rc-card">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    7
                                </div>
                                <span class="card-title-rc">Reporting a Concern</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p class="mb-0">If a session, listing, or consultant doesn't meet these guidelines, members can report it directly from the session page or by contacting the Research Café team. Reports are reviewed case by case, and the reporting member's identity is kept confidential from the consultant.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">At a Glance</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gl-list">
                                    <div class="gl-list-item">
                                        <div class="gl-icon">1</div>
                                        <div>Consultants may list <b>Courses</b> and <b>Workshops</b> only</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon">2</div>
                                        <div>Content must match the consultant's verified field of expertise</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon">3</div>
                                        <div>Sessions are delivered as listed, on time, and with respect for attendees</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Session Formats</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gl-list">
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Courses — structured, multi-session programmes with a syllabus and clear outcomes</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon tick">✓</div>
                                        <div>Workshops — single-session, hands-on sessions with a practical outcome</div>
                                    </div>
                                    <div class="gl-list-item">
                                        <div class="gl-icon cross">✕</div>
                                        <div>No other session formats are currently supported</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">FAQs</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="bold-line-sm mb-1">Why only Courses and Workshops?</div>
                                <p class="mb-0">Keeping listings to structured formats helps members find focused, outcome-driven learning and keeps quality consistent across the platform.</p>
                                <hr>
                                <div class="bold-line-sm mb-1">What happens if I break a guideline?</div>
                                <p class="mb-0">Minor issues usually start with a warning and a request to fix the listing. Serious or repeated breaches can lead to suspension.</p>
                            </div>
                        </div>
                        <button type="button" class="btn gen_btn contact-btn">Contact the Consultant Team</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection