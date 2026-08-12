@extends('modal_pages.base')
<style>
    .consultant-term .scroll_bar {
        height: calc(100vh - 11rem);
    }
    .consultant-term .msg-box {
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
    .consultant-term .msg-box .icon {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 14px;
        color: #d97706;
    }
    .consultant-term .rc-card{
        border: 1px solid var(--border);
    }
    .consultant-term .rc-card p {
        font-size: .85rem;
    }
    .consultant-term .rc-card .bold_text {
        font-weight: 700;
    }
    .consultant-term .rc-card .gl-list { 
        padding-left: 6px; 
        display: flex; 
        flex-direction: column; 
        gap: 10px; 
    }
    .consultant-term .rc-card .gl-list .gl-list-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-weight: 400;
        line-height: 1.55;
        font-size: .85rem;
        color: #3c3960;
    }
    .consultant-term .rc-card .gl-list .gl-list-item b { 
        font-weight: 700;
        color: var(--navy);
        font-size: .825rem;
    }
    .consultant-term .rc-card .gl-list .gl-list-item .gl-icon {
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
    .consultant-term .rc-card .gl-list .gl-list-item .gl-icon.tick {
        background: var(--success-soft); 
        color: var(--success);
    }
    .consultant-term .rc-card .gl-list .gl-list-item .gl-icon.cross {
        background: var(--accent-soft); 
        color: var(--accent);
    }
    .consultant-term .rc-card p {
        font-size: .85rem;
    }
    .consultant-term .rc-card .can-offer .rc-card.course{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .consultant-term .rc-card .can-offer .rc-card.course{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .consultant-term .rc-card .can-offer .rc-card.course .bold-line-sm{
        color: var(--accent-c);
    }
    .consultant-term .rc-card .can-offer .rc-card.course .gen-badge{
        background: var(--accent-soft);
        border: 1px solid #ebc8b9;
    }
    .consultant-term .rc-card .can-offer .rc-card.workshop{
        background: var(--success-soft);
        color: var(--success);
        height: -webkit-fill-available;
    }
    .consultant-term .rc-card .can-offer .rc-card.workshop{
        background: var(--success-soft);
        color: var(--success);
    }
    .consultant-term .rc-card .can-offer .rc-card.workshop .bold-line-sm{
        color: var(--success);
    }
    .consultant-term .rc-card .can-offer .rc-card.workshop .gen-badge{
        background: var(--success-soft);
        border: 1px solid #b2dfbb;
    }
    .consultant-term .rc-card .can-offer p{
        font-size: 0.8rem;
    }
    .consultant-term .table-card {
        border-radius: 0;
    }
    .consultant-term .table-card table tbody td:first-child {
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
    }
</style>
@section('main')
<div class="body-inner consultant-term ">
    <div class="scroll_bar">
        <div class="row">
            <div class="col-md-12">
                <div class="msg-box mb-4">
                    <i class="fi fi-rr-info icon"></i>
                    <div><strong>This agreement covers Courses and Workshops only</strong> <br>
                    Research Café currently supports two consultant-hosted session formats — <strong>Courses</strong> and <strong>Workshops</strong> — as defined in Clause 3. These Terms should be read together with the <a href="{{ url('community-guideline') }}" class="bold_text hov_clr" target="__blank"><strong>Community Guidelines</strong></a>, which set out content and conduct standards in more detail.</div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            1
                        </div>
                        <span class="card-title-rc">Acceptance of Terms</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>By submitting a consultant registration, completing verification, or listing a session on Research Café, you ("the Consultant") agree to these Consultant Terms. If you do not agree, you should not register as a consultant or list sessions on the platform.</p>
                        <p class="mb-0">These Terms sit alongside, and do not replace, Research Café's general Terms of Service, Privacy Policy, and Community Guidelines. Where there is a direct conflict specific to consultant activity, these Consultant Terms govern.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            2
                        </div>
                        <span class="card-title-rc">Eligibility & Verification</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="gl-list">
                            <div class="gl-list-item">
                                <div class="gl-icon">a</div>
                                <div>You must be a PhD candidate, postdoctoral researcher, academic faculty member, or an independent or industry researcher with a genuine, verifiable field of expertise.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">b</div>
                                <div>You must provide accurate registration information, including your institution, field of research, and a valid academic or professional profile link where requested.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">c</div>
                                <div>Consultant status is granted only after review by the Research Café team, and may be declined, delayed, or later revoked at Research Café's reasonable discretion.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">d</div>
                                <div>You are responsible for keeping your profile information current. Material misrepresentation of your credentials or affiliation is a breach of these Terms.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            3
                        </div>
                        <span class="card-title-rc">Scope of Services</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>Verified consultants may create and list the following two session formats only. No other session format, arrangement, or offering may be listed, advertised, or delivered through Research Café under this agreement.</p>
                        <div class="row can-offer">
                            <div class="col-md-6">
                                <div class="rc-card course">
                                    <div class="bold-line-sm mb-2">Courses</div>
                                    <p>Structured, multi-session programmes with a defined syllabus, learning outcomes, and a fixed start and end date.</p>
                                    <span class="gen-badge">Permitted</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rc-card workshop">
                                    <div class="bold-line-sm mb-2">Workshops</div>
                                    <p>Single-session, hands-on sessions built around one specific, practical skill or outcome.</p>
                                    <span class="gen-badge">Permitted</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            4
                        </div>
                        <span class="card-title-rc">Listing & Delivery Obligations</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="gl-list">
                            <div class="gl-list-item">
                                <div class="gl-icon tick">✓</div>
                                <div>Every listing must include an accurate title, description, stated learning outcome, and schedule before it is published.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon tick">✓</div>
                                <div>Session content must fall within your declared field of research or genuine area of expertise.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon tick">✓</div>
                                <div>You must deliver the session as described — same format, scope, schedule, and outcomes members enrolled for.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon tick">✓</div>
                                <div>You must notify enrolled members promptly of any reschedule or cancellation, and honour any commitments made in the listing.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon cross">✕</div>
                                <div>Listings may not misrepresent the format, be duplicated, or act as placeholders for content that does not yet exist.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            5
                        </div>
                        <span class="card-title-rc">Fees, Payments & Payouts</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>Registering as a consultant is free — there is no charge to create a profile or apply for verification.</p>
                        <p>Where a course or workshop is paid, Research Café collects payment from members on your behalf and remits your share as set out below:</p>
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Item</th>
                                            <th class="text-start">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Consultant payout</td>
                                            <td>Gross revenue minus platform fee, credited to your bank</td>
                                        </tr>
                                        <tr>
                                            <td>Withdrawal</td>
                                            <td>Balance can be withdrawn to your registered bank account</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-3 mb-0">Payouts are processed after a session or course module is completed and approved. Research Café may withhold or reverse a payout where a session was not delivered as listed, or where a valid member dispute is upheld.</p>
                        </div>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            6
                        </div>
                        <span class="card-title-rc">Conduct & Compliance</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>You agree to comply with Research Café's Community Guidelines at all times, including standards on content quality, professional conduct, and respect for attendees. A breach of the <a href="{{ url('community-guideline') }}" class="bold_text hov_clr" target="__blank">Community Guidelines</a> is also a breach of these Terms.</p>
                        <p class="mb-0">You may not use sessions to solicit attendees for outside paid work, or to collect personal contact details without explicit consent.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            7
                        </div>
                        <span class="card-title-rc">Intellectual Property</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <div class="gl-list">
                            <div class="gl-list-item">
                                <div class="gl-icon">a</div>
                                <div>You retain ownership of the original course and workshop materials you create and deliver.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">b</div>
                                <div>By listing a session, you grant Research Café a non-exclusive, worldwide licence to host, display, and promote your listing (title, description, and preview materials) on the platform and in its marketing.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">c</div>
                                <div>You must have the rights to any third-party material you use, and must give proper attribution where required.</div>
                            </div>
                            <div class="gl-list-item">
                                <div class="gl-icon">d</div>
                                <div>You may not use Research Café branding, logos, or the Research Café name to imply endorsement beyond your status as a verified consultant.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            8
                        </div>
                        <span class="card-title-rc">Cancellations & Refunds</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>If you cancel a paid session, enrolled members are entitled to a full refund. Repeated late cancellations may affect your consultant standing.</p>
                        <p class="mb-0">Refund requests from members for sessions that were not delivered as listed are reviewed by Research Café and may be granted at Research Café's discretion, with the corresponding amount deducted from your payout.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            9
                        </div>
                        <span class="card-title-rc">Suspension & Termination</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>Research Café may issue a warning, remove a listing, suspend, or terminate consultant status for breach of these Terms or the Community Guidelines, misrepresentation of credentials, repeated member complaints, or non-delivery of listed sessions.</p>
                        <p class="mb-0">You may stop hosting and close your consultant profile at any time by contacting the Research Café team. Outstanding wallet balances remain payable subject to any active disputes.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            10
                        </div>
                        <span class="card-title-rc">Liability & Disclaimers</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>You act as an independent consultant, not as an employee, agent, or representative of Research Café. Research Café is not responsible for the specific academic content, advice, or opinions you deliver in a session.</p>
                        <p class="mb-0">Research Café's platform and payment services are provided "as is." To the extent permitted by law, Research Café's liability to you in connection with these Terms is limited to the fees actually paid to you in the twelve months preceding the claim.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            11
                        </div>
                        <span class="card-title-rc">Confidentiality & Data</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>You must keep confidential any non-public information about Research Café or its members that you access through the platform, and use member data solely to deliver the session it was provided for.</p>
                        <p class="mb-0">Handling of personal data is also governed by Research Café's Privacy Policy, which applies to consultant activity in full.</p>
                    </div>
                </div>
                <div class="rc-card mb-4">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            12
                        </div>
                        <span class="card-title-rc">Changes to These Terms</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p class="mb-0">Research Café may update these Consultant Terms from time to time, including the permitted session formats and fee structure. Material changes will be notified by email or in-platform notice, and continued hosting after the effective date constitutes acceptance.</p>
                    </div>
                </div>
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            13
                        </div>
                        <span class="card-title-rc">Governing Law & Contact</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>These Terms are governed by the laws applicable to Research Café's general Terms of Service. Any dispute arising from these Consultant Terms will first be addressed through good-faith discussion with the Research Café team before any formal proceedings.</p>
                        <p class="mb-0">Questions about these Terms can be directed to the Consultant Team via the contact details on your dashboard.</p>
                    </div>
                </div>
    
    
            </div>
        </div>
    </div>
</div>
@endsection
