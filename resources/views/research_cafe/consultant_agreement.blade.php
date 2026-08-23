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
        border-bottom: 1px dashed var(--border);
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
    .rc-card .signature-box input.form-control,.rc-card .signature-box  select.form-control{
        background: #fff;
    }
    .rc-card .signature-box .row .col-md-4:first-child input::placeholder{
        font-style: italic;
    }
    .rc-card .signature-box input.form-control.is-signed,
    .rc-card .signature-box input.form-control:disabled{
        background: #f8f8f9;
        cursor: not-allowed;
    }
    .rc-card .signature-box #consultant_signature.is-signed{
        font-weight: 700;
        font-style: italic;
        color: var(--navy);
    }
    .offer-msg-box{
        background: azure;
        display: flex;
        width: 100%;
        padding: 0;
    }
    .offer-msg-box .left{
        width: calc(100% - 300px);
        padding: 1rem;
    }
    .offer-msg-box .right{
        width: 300px;
    }
    .offer-msg-box .gen-badge{
        color: #007474;
        background: #c4eded;
        margin-bottom: .75rem;
        font-weight: 700;
        border: 1px solid #b0f6f6;
        font-size: 13px;
        padding: 4px 10px;
    }
    .offer-msg-box p{
        font-size: .825rem;
        color: #3c3960;
        margin-bottom: 0.25rem;
    }
    .offer-msg-box .info-box{
        font-size: 13px;
        margin-bottom: .75rem;
        color: #007474;
        float: right;
    }
    .offer-msg-box .info-box .fi{
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .offer-msg-box .bonus-tier{
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
        line-height: 1.75;
        background: #c4eded;
        padding: 12px 16px;
        min-width: 270px;
        max-width: 100%;
        height: 100%;
    }
    .offer-msg-box .bonus-tier ul{
        list-style-type: none;
        padding-left: 0;
        margin-top: .25rem;
        margin-bottom: 0;
        font-size: .825rem;
        font-weight: 600;
    }
    .bg-table{
        background: #f3f3f5;
        border-radius: 8px;
        height: -webkit-fill-available;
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
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Main Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('consultant-dashboard') }}">Consultant Dashboard</a></li>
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
                                    @if(empty(optional($hostUser)->consultant_signed_at))
                                        <span class="gen-badge orange me-1">You haven't signed the agreement yet</span>
                                    @else
                                        @php
                                            $agreementSignedDate = optional($hostUser)->consultant_signed_at
                                                ?: optional($hostUser)->consultant_signature_date;
                                            $agreementSignedDateFormatted = $agreementSignedDate
                                                ? \Carbon\Carbon::parse($agreementSignedDate)->format('d M Y H:i')
                                                : '';
                                        @endphp
                                        <span class="gen-badge green me-1">You have signed the agreement on {{ $agreementSignedDateFormatted }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-auto">
                                
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
            </div>
            {{-- @if($isFoundingConsultant) --}}
            <div class="col-md-12 mb-4">
                <div class="rc-card offer-msg-box">
                    <div class="left">
                        <div class="gen-badge">Boost your share by up to 20%</div>
                        {{-- <span class="info-box"><i class="fi fi-rr-info"></i>@if(empty(optional($hostUser)->consultant_signed_at))You're eligible.@else Applicable to you @endif</span> --}}
                        <p>Host at least one free online workshop or course (on any topic, at any point in a month) and earn a bonus on every paid session you deliver during that same month. <strong>The longer your free session, the bigger your bonus.</strong></p>
                        <p>If the monthly complimentary session is not hosted, the revenue share for that month will revert to the standard share.</p>
                        <i class="light-text"><strong>Note:</strong> Bonus applies only to sessions delivered within the same calendar month as your free workshop or course.</i>
                    </div>
                    <div class="right">
                        <div class="bonus-tier">
                            <strong>Bonus Tiers: </strong>
                            <ul class="">
                                <li>15-min session → +5% bonus</li>
                                <li>30-min session → +10% bonus</li>
                                <li>45-min session → +15% bonus</li>
                                <li>60-min session → +20% bonus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            {{-- @endif --}}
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
                                <div class="table-card mt-2 bg-table">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>Consultant name</td>
                                                    <td>{{ trim(($member->first_name ?? '') . ' ' . ($member->last_name ?? '')) ?: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Email address</td>
                                                    <td>{{ $member->email ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Institution</td>
                                                    <td>{{ $member->university ?: '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Role</td>
                                                    <td>Consultant, Research Café</td>
                                                </tr>
                                                <tr>
                                                    <td>Consultant ID</td>
                                                    <td>{{ $hostUser->host_code ?? '-' }}</td>
                                                </tr>
                                                @if(!empty(optional($hostUser)->consultant_signed_at))
                                                    <tr>
                                                        <td>Effective date</td>
                                                        <td>{{ date('d M Y', strtotime($hostUser->host_submitted_at)) }}</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="table-card mt-2">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <tbody> 
                                                <tr>
                                                    <td>Engagement type</td>
                                                    <td>Freelance / self-employed — not a Research Café employee</td>
                                                </tr>
                                                <tr>
                                                    <td>Services</td>
                                                    <td>
                                                        @php
                                                            $services = [];
                                                            if (optional($hostUser)->like_to_host_workshop == 1) {
                                                                $services[] = 'Workshop';
                                                            }
                                                            if (optional($hostUser)->like_to_host_course == 1) {
                                                                $services[] = 'Course';
                                                            }
                                                        @endphp
                                                        {{ !empty($services) ? implode(', ', $services) : '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Registration cost</td>
                                                    <td>Free, no fee to onboard</td>
                                                </tr>
                                                <tr>
                                                    <td>Compensation model</td>
                                                    <td>See section 4</td>
                                                </tr>
                                                <tr>
                                                    <td>Payment method</td>
                                                    <td>Payment to bank</td>
                                                </tr>
                                                <tr>
                                                    <td>Term</td>
                                                    <td>12 months from the Effective Date, renewable (See section 10)</td>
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
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            2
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
                            3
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
                            4
                        </div>
                        <span class="card-title-rc">Compensation & Payment</span>
                        <span class="light-text">Sessions delivered under this Agreement are compensated as a share of the fees collected from paid attendees, according to the following structure:</span>
                    </div>
                    <div class="rc-card-body p-0">
                        @php
                            $formatSharePercent = function ($value, $fallback) {
                                if ($value === null || $value === '') {
                                    $value = $fallback;
                                }
                                return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                            };
                            $consultantSharePercent = $formatSharePercent(optional($hostUser)->host_share, 0);
                            $platformSharePercent = $formatSharePercent(optional($hostUser)->research_share, 0);
                        @endphp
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
                                            <td>Compensation Model</td>
                                            <td>Your share  {{ $consultantSharePercent }}% /  Research Café share {{ $platformSharePercent }}%</td>
                                        </tr>
                                        <!-- <tr>
                                            <td>All Consultants onboarded from the 51st onward</td>
                                            <td>50% Consultant / 50% Research Café</td>
                                        </tr> -->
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
                        <span class="card-title-rc">Intellectual Property</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <ul class="clause-list mb-0">
                            <li>The Consultant retains ownership of the original course and workshop materials they create and deliver.</li>
                            <li>By listing a session, the Consultant grants Research Café a non-exclusive, worldwide licence to host, display, and promote the listing (title, description, and preview materials) on the platform and in its marketing.</li>
                            <li>The Consultant must have the rights to any third-party material used, and must give proper attribution where required.</li>
                            <li>The Consultant may not use Research Café branding, logos, or the Research Café name to imply endorsement beyond their status as a verified Consultant.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            7
                        </div>
                        <span class="card-title-rc">Confidentiality & Conduct</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>The Consultant agrees to keep confidential any non-public information about Research Café's members, operations, or business shared in the course of this engagement, and to use member contact details only for the purpose of delivering the agreed session(s). The Consultant will conduct all sessions professionally, inclusively, and in a manner consistent with Research Café's community guidelines.</p>
                        <p class="mb-0">Handling of personal data is also governed by Research Café's Privacy Policy, which applies in full to Consultant activity under this Agreement.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            8
                        </div>
                        <span class="card-title-rc">Cancellations & Refunds</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>If the Consultant cancels a paid session, enrolled members are entitled to a full refund. Repeated late cancellations may affect the Consultant's standing on the platform.</p>
                        <p class="mb-0">Refund requests from members for sessions that were not delivered as listed are reviewed by Research Café and may be granted at Research Café's discretion, with the corresponding amount deducted from the Consultant's payout.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            9
                        </div>
                        <span class="card-title-rc">Liability & Disclaimers</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>The Consultant acts as an independent contractor, not as an employee, agent, or representative of Research Café. Research Café is not responsible for the specific academic content, advice, or opinions the Consultant delivers in a session.</p>
                        <p class="mb-0">Research Café's platform and payment services are provided "as is." To the extent permitted by law, Research Café's liability to the Consultant in connection with this Agreement is limited to the fees actually paid to the Consultant in the twelve months preceding the claim.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            10
                        </div>
                        <span class="card-title-rc">Term, Renewal, Suspension & Termination</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>This Agreement runs for 12 months from the Effective Date and renews automatically for successive 12-month periods unless either party gives 30 days' written notice of non-renewal. Either party may terminate this Agreement earlier, with immediate effect, in the event of a material breach of its terms, or with 14 days' written notice for any other reason. Termination does not affect payment due for sessions already delivered prior to the termination date.</p>
                        <p>Research Café may issue a warning, remove a listing, suspend, or terminate Consultant status for breach of this Agreement or the Community Guidelines, misrepresentation of credentials, repeated member complaints, or non-delivery of listed sessions.</p>
                        <p class="mb-0">The Consultant may stop hosting and close their Consultant profile at any time by contacting the Research Café team. Outstanding balances remain payable subject to any active disputes.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            11
                        </div>
                        <span class="card-title-rc">Changes to This Agreement</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p class="mb-0">Research Café may update this Agreement from time to time, including the permitted session formats and fee structure. Material changes will be notified by email or in-platform notice, and continued hosting of sessions after the effective date of a change constitutes acceptance of the updated Agreement.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="rc-card">
                    <div class="card-header-rc mb-3">
                        <div class="card-icon">
                            12
                        </div>
                        <span class="card-title-rc">Governing Law & Dispute Resolution</span>
                    </div>
                    <div class="rc-card-body p-0">
                        <p>This Agreement is governed by the laws applicable to Research Café's general Terms of Service. Any dispute arising from this Agreement will first be addressed through good-faith discussion with the Research Café team before any formal proceedings.</p>
                        <p class="mb-0">Questions about this Agreement can be directed to the Consultant Team via the contact details on the Consultant's dashboard.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="rc-card">
                    <div class="card-header-rc with-sub mb-3">
                        <div class="card-icon">
                            13
                        </div>
                        <span class="card-title-rc">Signatures</span>
                        <span class="light-text">By signing below, the Consultant agrees to the terms set out in this Agreement. Fill in your details and click Sign It — your signature will be locked and time-stamped.</span>
                    </div>
                    <div class="rc-card-body p-0">
                        @php
                            $isSigned = !empty(optional($hostUser)->consultant_signed_at);
                            $signedDate = optional($hostUser)->consultant_signature_date
                                ? date('d-m-Y', strtotime($hostUser->consultant_signature_date))
                                : date('d-m-Y');
                            $defaultFullName = trim(($member->first_name ?? '') . ' ' . ($member->last_name ?? ''));
                        @endphp
                        <div class="signature-box">
                            <form method="POST" action="{{ route('ajax-post', ['name' => 'consultant_signature']) }}" class="consultant_signature_form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label" for="consultant_signature">Signature (type full name to sign)</label>
                                        <input type="text" class="form-control {{ $isSigned ? 'is-signed' : '' }}" id="consultant_signature" name="signature" placeholder="Your signature" autocomplete="off" value="{{ optional($hostUser)->consultant_signature }}" {{ $isSigned ? 'disabled' : '' }} required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="consultant_signature_date">Date</label>
                                        <input type="text" class="form-control signature-date" id="consultant_signature_date" name="signature_date" placeholder="Date" autocomplete="off" value="{{ $signedDate }}" {{ $isSigned ? 'disabled' : '' }} required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="consultant_full_name">Full name</label>
                                        <input type="text" class="form-control" id="consultant_full_name" name="full_name" placeholder="Type your full name as registered" autocomplete="off" value="{{ $isSigned ? (optional($hostUser)->consultant_full_name ?: $defaultFullName) : '' }}" {{ $isSigned ? 'disabled' : '' }} required>
                                        @if(!$isSigned)
                                            <small class="text-danger">It must match your registered name</small>
                                        @endif
                                    </div>
                                    @if(!$isSigned)
                                        <div class="col-md-12 mt-3 text-end">
                                            <button type="submit" class="btn gen_btn sign-it-btn">Sign It</button>
                                        </div>
                                    @endif
                                </div>
                            </form>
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
    @if(!$isSigned)
        $(".signature-date").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: false,
            defaultDate: 'today'
        });
    @endif

    $('.consultant_signature_form').on('submit', function(event){
        event.preventDefault();
        var self = $(this);
        var registeredName = @json($defaultFullName);
        var normalize = function(value){
            return String(value || '').trim().replace(/\s+/g, ' ').toLowerCase();
        };
        var fullName = self.find('[name="full_name"]').val();

        if(!normalize(fullName)){
            pop_up_msg('Please type your full name.', 'error');
            return;
        }

        if(normalize(fullName) !== normalize(registeredName)){
            pop_up_msg('Full name does not match your registered name.', 'error');
            return;
        }

        ajax_form(self, function(form, res){
            self.find('input').prop('disabled', true).addClass('is-signed');
            self.find('#consultant_signature').css('font-weight', '700');
            self.find('.sign-it-btn').closest('.col-md-12').hide();
            window.location.reload();
        });
    });
});
</script>
@endpush