@extends('research_cafe.layouts.master')
@push('title') Consultant Guide @endpush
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
    .rc-card ul.clause-list {
        list-style: none;
        padding-left: 4px;
    }
    .rc-card ul.clause-list li {
        position: relative;
        padding: 9px 0 9px 20px;
        font-size: 14px;
        color: #3c3960;
        line-height: 1.6;
        border-bottom: 1px dashed var(--border);
    }
    .rc-card ul.clause-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .rc-card ul.clause-list li::before {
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
    .rc-card .msg-box {
        display: flex;
        gap: 12px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 14px 16px;
        margin: 16px 0 0;
        font-size: 13px;
        color: #3c3960;
        line-height: 1.6;
        background: var(--surface-alt);
    }
    .rc-card .msg-box .icon {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 14px;
    }
    .rc-card .msg-box strong {
        font-weight: 700;
    }
    .rc-card .msg-box.red{
        background: rgba(212, 71, 42, 0.09);
    }
    .rc-card .msg-box.red .fi, .msg-box.red strong{
        color: #d4472a;
    }
    .rc-card .msg-box.orange{
        background: rgba(217,119,6,.1);
    }
    .rc-card .msg-box.orange .fi, .msg-box.orange strong{
        color: #d97706;
    }
    .rc-card .toc {
        list-style: none;
    }
    .rc-card .toc li a {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        color: #3f4454;
        padding: 8px 0;
        border-bottom: 1px solid var(--border);
    }
    .rc-card .toc li:last-child a {
        border-bottom: none;
    }
    .rc-card .toc li a .n {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 10px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .rc-card .toc li a:hover {
        color: #f57629;
    }
    .rc-card .support-btn .fi{
        top: 2px;
        position: relative;
    }
    .back-btn .fi{
        top: 2px;
        position: relative;
        margin-right: 6px;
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
                        <li class="breadcrumb-item"><a href="{{ url('consultant-dashboard') }}">Consultant Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Consultant Guide</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ url('consultant/workshop/create') }}" class="btn-rc-light back-btn"><i class="fi fi-rr-arrow-small-left"></i>Back to Create Workshop</a>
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
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-8">
                        <div class="rc-card mb-4" id="start">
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
                        <div class="rc-card mb-4" id="step1">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    1
                                </div>
                                <span class="card-title-rc">Basic Information</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>This is where you set the headline details that appear on the workshop or course card and its page.</p>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Title <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>A clear, descriptive title. This is the first thing attendees see.</td>
                                                </tr>
                                                <tr>
                                                    <td>Summary <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>A short overview of what attendees can expect. Limited to 150 words — a live word counter shows your progress.</td>
                                                </tr>
                                                <tr>
                                                    <td>Banner</td>
                                                    <td>Upload a banner image (PNG or JPG). Recommended size is 1200×630px.</td>
                                                </tr>
                                                <tr>
                                                    <td>Description <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>The full description — agenda, goals, and format. Use the rich text toolbar for headings and formatting.</td>
                                                </tr>
                                                <tr>
                                                    <td>Keywords</td>
                                                    <td>Add keywords (e.g. AI, Leadership, Design). Press Enter after each tag.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="msg-box">
                                        <i class="fi fi-rr-info icon"></i>
                                        <div><strong>Note:</strong> Fields marked Required must be completed before you can continue to Step 2.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4" id="step2">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    2
                                </div>
                                <span class="card-title-rc">Session Details</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>Set how and when the workshop or course takes place.</p>
                                <div class="sec-label">Format</div>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Session Link</td>
                                                    <td>Shown only for Online sessions. Enter the meeting URL (e.g. your Zoom or Meet link).</td>
                                                </tr>
                                                <tr>
                                                    <td>Venue Name / Address</td>
                                                    <td>Shown only for In Person sessions. Enter the venue name, street address, city, postcode, and country.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="sec-label mt-3">Date & Time</div>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Start Date & Time <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>When it begins.</td>
                                                </tr>
                                                <tr>
                                                    <td>End Date & Time <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>When it ends.</td>
                                                </tr>
                                                <tr>
                                                    <td>Registration Deadline</td>
                                                    <td>The last date and time members can register.</td>
                                                </tr>
                                                <tr>
                                                    <td>Timezone</td>
                                                    <td>Select the timezone the times above are shown in (e.g. UTC, EST, PST, IST, CET).</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="msg-box">
                                        <i class="fi fi-rr-info icon"></i>
                                        <div><strong>Tip:</strong> Double-check the timezone — it's easy to overlook, and it determines how the schedule displays to members in other regions.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4" id="step3">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    3
                                </div>
                                <span class="card-title-rc">Audience, Access & Consultant</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>This step covers who the workshop or course is for, who the consultant is, and what attendees will gain.</p>
                                <div class="sec-label">Audience & Access</div>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Level</td>
                                                    <td>Beginner, Intermediate, Advanced, or All Levels.</td>
                                                </tr>
                                                <tr>
                                                    <td>Target Audience</td>
                                                    <td>Student (Bachelor & Masters Level), PhD Applicant, PhD Candidate, Post Doctoral Researcher, Academic Faculties, Research Professional (Non-Academic Member)</td>
                                                </tr>
                                                <tr>
                                                    <td>Audience Country</td>
                                                    <td>e.g. United Kingdom, or Global for an international audience.</td>
                                                </tr>
                                                <tr>
                                                    <td>Language(s)</td>
                                                    <td>The language(s) it will be delivered in.</td>
                                                </tr>
                                                <tr>
                                                    <td>Participant Capacity / Registration Limit</td>
                                                    <td>Total capacity, and an optional per-member registration limit.</td>
                                                </tr>
                                                <tr>
                                                    <td>Admission Type <span class="gen-badge red ms-2">Required</span></td>
                                                    <td>Free or Paid. Selecting Paid reveals a Ticket Price field.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="sec-label mt-3">Consultant & Certificates</div>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Certificate of Completion</td>
                                                    <td>Yes/No — whether attendees who complete it receive a certificate.</td>
                                                </tr>
                                                <tr>
                                                    <td>Certificate of Participation</td>
                                                    <td>Yes/No — whether attendees who simply attend receive a certificate.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="sec-label mt-3">Content</div>
                                <p>Use this section to help attendees understand the value of the workshop or course before they register.</p>
                                <div class="table-card">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 32%;">Field</th>
                                                    <th class="text-start">What to enter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>What Attendees Will Learn</td>
                                                    <td>List key learning outcomes as separate rows (add as many as needed).</td>
                                                </tr>
                                                <tr>
                                                    <td>Skills Attendees Will Gain</td>
                                                    <td>Add skills as tags, e.g. Critical Thinking, Research Design, Academic Writing.</td>
                                                </tr>
                                                <tr>
                                                    <td>Requirements / Prerequisites</td>
                                                    <td>What attendees should already know or bring, listed as separate rows.</td>
                                                </tr>
                                                <tr>
                                                    <td>Session Breakdown</td>
                                                    <td>Break the session into agenda items, each with a topic, duration, and short description.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card mb-4" id="step4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    4
                                </div>
                                <span class="card-title-rc">Review & Submit</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>The final step shows a complete summary of everything you've entered, organised into the same sections as the form, each with an Edit button so you can jump back and fix anything.</p>
                                <ul class="clause-list mb-0">
                                    <li>Banner, title, and summary at a glance</li>
                                    <li>Basic Info — title, summary, description, Search Keywords</li>
                                    <li>Session Details — format, link/venue, all date and time fields, timezone</li>
                                    <li>Audience &amp; Access — level, target audience, admission type</li>
                                    <li>Consultant &amp; Certificates — consultant details and certificate settings</li>
                                    <li>What You'll Learn — outcomes, skills, and requirements</li>
                                    <li>Session Breakdown — the full agenda timeline</li>
                                </ul>
                                <p class="mt-3">On the right, a Completion ring shows what percentage of the form is filled in, with a checklist marking which fields are complete or still need attention.</p>
                                <div class="msg-box red">
                                    <i class="fi fi-rr-paper-plane icon"></i>
                                    <div><strong>Submit for Review:</strong> Select Submit for Review to send your workshop or course to the Research Café team, or Save as Draft to keep working on it later. Once submitted, you'll see a confirmation screen confirming it's been sent for review.</div>
                                </div>
                                <div class="msg-box orange">
                                    <i class="fi fi-rr-triangle-warning icon"></i>
                                    <div><strong>Note:</strong> The Research Café team will review and approve your content. It will only go live once it has been approved — you'll be notified of the outcome.</div>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card" id="quickref">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Quick Reference: Required Fields</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>At minimum, you'll need the following before you can submit for review:</p>
                                <ul class="clause-list mb-0">
                                    <li>Title and Summary</li>
                                    <li>Full Description</li>
                                    <li>Session Format (Online or In Person) and its corresponding link or venue</li>
                                    <li>Start and End Date & Time</li>
                                    <li>Admission Type (and Ticket Price, if Paid)</li>
                                </ul>
                                <i class="light-text d-block mt-4">Questions about consulting? Contact your platform moderator or the Research Café support team for help before you submit.</i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rc-card mb-4">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">On This Page</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <div class="gen-badge green">Guide Up to Date</div>
                                <ul class="toc ps-0 mt-2 mb-0">
                                    <li><a href="#start"><span class="n">•</span>Before You Start</a></li>
                                    <li><a href="#step1"><span class="n">1</span>Basic Information</a></li>
                                    <li><a href="#step2"><span class="n">2</span>Session Details</a></li>
                                    <li><a href="#step3"><span class="n">3</span>Audience, Access &amp; Consultant</a></li>
                                    <li><a href="#step4"><span class="n">4</span>Review &amp; Submit</a></li>
                                    <li><a href="#quickref"><span class="n">✓</span>Quick Reference</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="rc-card">
                            <div class="card-header-rc mb-3">
                                <div class="card-icon">
                                    <i class="fi fi-rr-info"></i>
                                </div>
                                <span class="card-title-rc">Need Help?</span>
                            </div>
                            <div class="rc-card-body p-0">
                                <p>If you're stuck on any step, your platform moderator or the Research Café support team can help before you submit for review.</p>
                                <div>Contact Support Team</div>
                                <div><a href="mailto:support@researchadmission.com">support@researchadmission.com</a></div>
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
<script>
$(document).ready(function () { 
    $(".signature-date").flatpickr({
        dateFormat: 'd-m-Y',
        allowInput: false
    });
});
</script>
@endpush