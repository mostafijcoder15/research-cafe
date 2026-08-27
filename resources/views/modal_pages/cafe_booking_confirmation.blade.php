@extends('modal_pages.base')
<style>
    .conf-status-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--success-soft);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        margin-bottom: 18px;
    }
    .conf-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--success);
        flex-shrink: 0;
        animation: pulse 2s infinite;
    }
    .conf-status-text {
        font-size: 12px;
        font-weight: 700;
        color: var(--success);
    }
    .conf-status-sub {
        font-size: 11px;
        color: var(--success);
        opacity: .75;
        margin-top: 1px;
        font-weight: 500;
    }
    .line-box{
        border-bottom: 1px solid var(--border);
        padding: 12px 0;
        position: relative;
    }
    .line-box:last-child{
        border-bottom: none;
        padding-bottom: 0;
    }
    .line-box .btn-rc-light-sm {
        font-size: 11px;
        font-weight: 700;
        color: #372580;
        background: var(--primary-soft);
        border: 1px solid #c8c8f0;
        border-radius: 6px;
        padding: 3px 9px;
        cursor: pointer;
        flex-shrink: 0;
        transition: background .15s;
        position: absolute;
        top: 10px;
        right: 14px;
    }
    .line-box .btn-rc-light-sm:hover {
        background: #372580;
        color: #fff;
    }
    .body-inner .line-box .text-value {
        font-weight: 700;
    }
    .line-box #confHost .host-name {
        font-weight: 800;
    }
    .line-box #confHost .host-meta {
        font-weight: 600;
    }
    .line-box #confHost .avatar{
        width: 30px;
        height: 30px;
    }
    .line-box #confHost .avatar img{
        margin-top: 2px;
        border-radius: 8px;
    }

    
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            @php
                $amount = $bookingRefNumber
                    ?? \DB::table('seat_reservation_memberships')
                        ->select('paid_amount','currency')
                        ->where('event_id', $bookingConfirmation->id)
                        ->where('member_id', Auth::guard('researchcafe')->id())
                        ->first();

                $totalPaid = (float) ($amount->paid_amount ?? 0);
                $currency  = getCurrencySymbol($amount->currency ?? '');

                $formattedPaid = $totalPaid > 0
                    ? ($currency . ' ' . rtrim(rtrim(number_format($totalPaid, 2), '0'), '.'))
                    : '0';
            @endphp
            <div class="conf-status-bar">
                <div class="conf-status-dot"></div>
                <div>
                    <div class="conf-status-text" id="confStatus">✓ Reserved @if($totalPaid > 0)& Paid @endif</div>
                    <div class="conf-status-sub" id="confStatusSub">Your place is secured. A confirmation was sent to your registered email.</div>
                </div>
            </div>
            <div class="line-box">
                <div>
                    <div class="text-label">Booking Reference</div>
                    <div class="text-value">{{$bookingRefNumber->ref_no ?? 'N/A'}}</div>
                </div>
                <button class="btn-rc-light-sm">Copy</button>
            </div>
            @php
                $tz = 'UTC';
                $now = \Carbon\Carbon::now($tz);  
                $startDateTime = \Carbon\Carbon::parse($bookingConfirmation->start_date, $tz); 
                $endDateTime = \Carbon\Carbon::parse($bookingConfirmation->end_date, $tz);  
                $isEnded = $now->greaterThan($endDateTime);

                $isOnline = $bookingConfirmation->session_format == 'online';
                $isInPerson = $bookingConfirmation->session_format == 'in_person';  
                
            @endphp
            <div class="line-box">
                <div class="text-label">Session</div>
                <div class="text-value" id="confSession">{{ $bookingConfirmation->title }}</div>
            </div>
            <div class="line-box">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-label">Date</div>
                        <div class="text-value" id="confDate">{{ $startDateTime->format('l') }}, {{ $startDateTime->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-label">Time</div>
                        <div class="text-value" id="confTime">{{ $startDateTime->format('g:i A') }} – {{ $endDateTime->format('g:i A') }}</div>
                    </div>
                </div>
            </div>
            <div class="line-box">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-label">Format</div>
                        <div class="text-value" id="confFormat">{{ $isOnline ? 'Online' : 'In Person' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-label">Amount Paid</div>
                        <div class="text-value" id="confAmount">@if($totalPaid > 0){{ $formattedPaid }} @else Free @endif </div>
                    </div>
                </div>
            </div>
            @php
                $hostName = null;
                $hostMeta = null;
                $photo = null;
                $roleMeta = [
                    'event'    => 'Host',
                    'workshop' => 'Tutor',
                    'course'   => 'Instructor',
                ];
                $hostLabel = $roleMeta[$bookingConfirmation->create_type] ?? 'Host';

                if ($bookingConfirmation->host_type === 'member' && !empty($bookingConfirmation->host_member_id)) {
                    $hostMember = $bookingConfirmation->hostMember;
                    if ($hostMember) {
                        $hostName = trim(($hostMember->first_name ?? '') . ' ' . ($hostMember->last_name ?? ''));
                        $hostMeta = collect([
                            $hostMember->designation ?? null,
                            $hostMember->university ?? null,
                            optional($hostMember->country)->name ?? null,
                        ])->filter()->implode(' · ');
                        $photo = $hostMember->profile_photo ?? null;
                    }

                } elseif ($bookingConfirmation->host_type === 'company' && !empty($bookingConfirmation->host_company_id)) {
                    $hostCompany = $bookingConfirmation->hostCompany;

                    if ($hostCompany) {
                        $hostName = $hostCompany->name ?? '';
                        $photo = $hostCompany->logo ?? null;
                    }
                }
                $photoUrl = !empty($photo) ? tmp_aws_media($photo) : asset('web/images/01.jpg');
            @endphp
            <div class="line-box">
                @if(!empty($hostName))
                    <div class="text-label">{{ $hostLabel }}</div>
                    <div id="confHost">
                        <div class="d-flex gap-2">
                            <div class="avatar"> 
                                <img src="{{ $photoUrl }}" class="img-fluid" alt="{{ $hostName }}">
                            </div>
                            <div class="d-flex flex-column">
                                <div class="text-value host-name">{{ $hostName }}</div>
                                @if(!empty($hostMeta))
                                    <div class="text-value host-meta mt-1 mb-0">{{ $hostMeta }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        {{-- <button class="btn-rc-light">
            <i class="fi fi-rr-envelope"></i>
            Resend Email
        </button>
        <button class="btn-rc-light">
            <i class="fi fi-rr-download"></i>
            Download PDF
        </button> --}}
    </div>
    <button type="button" class="btn-modal-rc" data-bs-dismiss="modal">Done</button>
</div>
@endsection
