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
    .rc-card .note-box {
        margin-top: 14px;
        padding: 12px 16px;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 600;
        color: #5a5780;
        font-style: italic;
        border-left: 3px solid var(--primary);
        margin-bottom: 4px;
    }
    .rc-card .signature-box{
        background: #f4f4f5;
        border-radius: var(--radius);
        padding: 1rem;
    }
    .rc-card .signature-box .btn{
        font-size: .85rem;
        padding: .6rem;
        width: 100%;
    }
    .rc-card .signature-box input.form-control,.rc-card .signature-box  select.form-control{
        background: #fff;
    }
    .rc-card .signature-box .row .col-md-4:first-child input::placeholder{
        font-style: italic;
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
                        <li class="breadcrumb-item active" aria-current="page">Consultant Agreement</li>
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
                                    <span class="gen-badge orange me-1">Draft</span>
                                    <span class="gen-badge green me-1">Active</span>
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
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            {{-- <i class="fi fi-rr-info"></i> --}}
                            1
                        </div>
                        <span class="card-title-rc">Parties & Role Summary</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="table-card mt-2">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 40%;">Field</th>
                                                    <th class="text-start">Detail</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Consultant name</td>
                                                    <td>Hello Cafe</td>
                                                </tr>
                                                <tr>
                                                    <td>Email address</td>
                                                    <td>helc@gmail.com</td>
                                                </tr>
                                                <tr>
                                                    <td>Institution</td>
                                                    <td>Aston University</td>
                                                </tr>
                                                <tr>
                                                    <td>Effective date</td>
                                                    <td>20 Jan 2025</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="table-card mt-2">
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
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            2
                        </div>
                        <span class="card-title-rc">What the Consultant Confirms</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>By signing this Agreement, the Consultant confirms the following:</p>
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
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            3
                        </div>
                        <span class="card-title-rc">Minimum Activity Standards</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>To remain in good standing as a Consultant, I agree to:</p>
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
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            4
                        </div>
                        <span class="card-title-rc">Compensation & Payment</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>Sessions delivered under this Agreement are compensated as a share of the fees collected from paid attendees, according to the following structure:</p>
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
                            <p class="mt-3">Payment is made directly to the Consultant's verified bank account after a session is completed and attendance is confirmed, subject to admin approval. Where bank details require re-verification, payment will be held until verification is complete and the Consultant has been notified.</p>
                            <div class="note-box">The compensation tier that applies to a Consultant is fixed at the time of onboarding and is based on onboarding order, not session date.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            5
                        </div>
                        <span class="card-title-rc">What This Agreement Does Not Do</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <ul class="clause-list mb-0">
                            <li>This Agreement does not create an employment relationship, partnership, or joint venture between the Consultant and Research Café or Research Admission</li>
                            <li>This Agreement does not guarantee a minimum number of sessions, members, or bookings</li>
                            <li>This Agreement does not guarantee any minimum level of income — payment depends entirely on sessions running and reaching paid capacity</li>
                            <li>This Agreement does not grant the Consultant authority to act, contract, or make commitments on behalf of Research Café or Research Admission</li>
                            <li>This Agreement does not transfer ownership of Research Café's brand, platform, or member data to the Consultant</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            6
                        </div>
                        <span class="card-title-rc">Confidentiality & Conduct</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p class="mb-0">The Consultant agrees to keep confidential any non-public information about Research Café's members, operations, or business shared in the course of this engagement, and to use member contact details only for the purpose of delivering the agreed session(s). The Consultant will conduct all sessions professionally, inclusively, and in a manner consistent with Research Café's community guidelines.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            7
                        </div>
                        <span class="card-title-rc">Term, Renewal & Termination</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p class="mb-0">This Agreement runs for 12 months from the Effective Date and renews automatically for successive 12-month periods unless either party gives 30 days' written notice of non-renewal. Either party may terminate this Agreement earlier, with immediate effect, in the event of a material breach of its terms, or with 14 days' written notice for any other reason. Termination does not affect payment due for sessions already delivered prior to the termination date.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            8
                        </div>
                        <span class="card-title-rc">Signatures</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>By signing below, the Consultant agrees to the terms set out in this Agreement. Fill in your details and click Save — your signature will be locked and time-stamped.</p>
                        <div class="signature-box">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label" for="">Signature (type full name to sign)</label>
                                    <input type="text" class="form-control" name="signature" placeholder="Your signature" autocomplete="off">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="">Date</label>
                                    <input type="text" class="form-control signature-date" name="signature_date" placeholder="Date" autocomplete="off">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="">Full name</label>
                                    <input type="text" class="form-control" name="signature" placeholder="Full name" autocomplete="off">
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="button" class="btn gen_btn">Save Consultant Signature</button>
                                </div>
                            </div>
                        </div>
                        <span class="light-text text-center d-block mt-3">Signatures are stored with this document and are visible to anyone with access to it.</span>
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