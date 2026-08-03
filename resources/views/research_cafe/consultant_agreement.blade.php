@extends('research_cafe.layouts.master')
@push('title') Consultant Agreement @endpush
@push('css')
<style>
    .hero .hero-content .sec-eyebrow {
        color: var(--text-muted);
    }
    .hero .hero-content .sec-eyebrow::before {
        background: var(--text-muted);
    }
    .rc-card .party-box .item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
    }
    .rc-card .party-box .item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }
    .rc-card .party-box .item .key {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #5a5780;
    }
    .rc-card .party-box .item .val {
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
        text-align: right;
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
                        <li class="breadcrumb-item active" aria-current="page">Manage Session</li>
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
                                <div class="sec-eyebrow">Workshops · Courses · One-to-One Consultancy</div>
                                <h1>Research Café Consultant Agreement</h1>
                                <span class="hero-sub">
                                    This Agreement is entered into between Research Café, a service of Research Admission ("Research Café", "we", "us"), and the individual named below ("Consultant", "you"), and sets out the terms on which the Consultant will deliver paid sessions to Research Café members.
                                </span>
                                <div class="mt-3">
                                    <span class="gen-badge dark-blue me-1">Freelance / Self-Employed</span>
                                    <span class="gen-badge orange me-1">Free to Onboard</span>
                                    <span class="gen-badge green me-1">70/30 First 50 Consultants</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Parties</span>
                        <span class="light-text">Lorem ipsum dolor sit amet, consectetur adipisicing.</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="party-box">
                            <div class="item">
                                <span class="key">Consultant name</span>
                                <span class="val">Hello Cafe</span>
                            </div>
                            <div class="item">
                                <span class="key">Email address</span>
                                <span class="val">helc@gmail.com</span>
                            </div>
                            <div class="item">
                                <span class="key">Institution / affiliation</span>
                                <span class="val">Aston University</span>
                            </div>
                            <div class="item">
                                <span class="key">Primary subject area(s)</span>
                                <span class="val">Social Science</span>
                            </div>
                            <div class="item">
                                <span class="key">Effective date</span>
                                <span class="val">20 Jan 2025</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Role Summary</span>
                        <span class="light-text">Lorem ipsum dolor sit amet, consectetur adipisicing.</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Field</th>
                                            <th class="text-start">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Role</td>
                                            <td>Consultant, Research Café</td>
                                        </tr>
                                        <tr>
                                            <td>Engagement type</td>
                                            <td>Freelance / self-employed — not a Research Café employee</td>
                                        </tr>
                                        <tr>
                                            <td>Services</td>
                                            <td>Workshops, courses, and one-to-one consultancy (one-to-one consultancy launching soon)</td>
                                        </tr>
                                        <tr>
                                            <td>Registration cost</td>
                                            <td>Free, no fee to onboard</td>
                                        </tr>
                                        <tr>
                                            <td>Compensation model</td>
                                            <td>70/30 for the first 50 Consultants; 50/50 thereafter (see Section 5)</td>
                                        </tr>
                                        <tr>
                                            <td>Payment method</td>
                                            <td>Payment to bank</td>
                                        </tr>
                                        <tr>
                                            <td>Term</td>
                                            <td>12 months from the Effective Date, renewable (see Section 8)</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">What the Consultant Confirms</span>
                        <span class="light-text">By signing this Agreement, the Consultant confirms the following:</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <ul class="clause-list mb-0">
                            <li>I have the subject-matter expertise, qualifications, or professional experience necessary to deliver the session(s) I propose.</li>
                            <li>The content I deliver will be my own original work, or I hold the rights necessary to use and present any third-party material I include.</li>
                            <li>I understand that I am engaging with Research Café as an independent contractor and not as an employee, agent, or partner of Research Café or Research Admission.</li>
                            <li>I will keep my bank details accurate and up to date so that payments are not delayed.</li>
                            <li>I have read and will follow Research Café's community guidelines and code of conduct when interacting with members.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Minimum Activity Standards</span>
                        <span class="light-text">To remain in good standing as a Consultant, I agree to:</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <ul class="clause-list mb-0">
                            <li>Publish accurate session listings, including a clear description, format, capacity, and price, ahead of the scheduled date</li>
                            <li>Deliver every published session on time and in full, or provide reasonable advance notice to Research Café and affected members if a session must be rescheduled or cancelled</li>
                            <li>Confirm session completion and attendance promptly so that payment can be processed without delay</li>
                            <li>Respond to reasonable member questions and Research Café admin requests (including bank re-verification requests) within 5 business days</li>
                            <li>Disclose any conflict of interest relevant to a session's content before it is published</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">Compensation & Payment</span>
                        <span class="light-text">Sessions delivered under this Agreement are compensated as a share of the fees collected from paid attendees, according to the following structure:</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Tier</th>
                                            <th class="text-start">Consultant / Platform Share</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>First 50 Consultants onboarded to the platform</td>
                                            <td>70% Consultant / 30% Research Café</td>
                                        </tr>
                                        <tr>
                                            <td>All Consultants onboarded from the 51st onward</td>
                                            <td>50% Consultant / 50% Research Café</td>
                                        </tr>
                                        <tr>
                                            <td>Free sessions (where offered)</td>
                                            <td>No fee charged; no payment due either party</td>
                                        </tr>
                                    </tbody>
                                </table>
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

</script>
@endpush