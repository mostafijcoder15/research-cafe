@extends('modal_pages.base')
<style>
    .body-inner .bold-line{
        font-weight: 500;
    }
    .pass-type-badge {
        z-index: 1;
        border-radius: 8px;
        padding: 5px 14px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .9px;
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--border);
        color: inherit;
        margin-bottom: 10px;
        width: fit-content;
        background: var(--primary-soft);
    }
    .pass-type-badge.event {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .pass-type-badge.workshop {
        background: var(--success-soft);
        color: var(--success);
    }
    .pass-type-badge.course {
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    .pass-type-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #4ade80;
        animation: pulse 1.8s infinite;
        flex-shrink: 0;
    }
    .pass-qr-box {
        width: 120px;
        height: 120px;
        background: #fff;
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 12px rgba(91,91,214,0.10);
        margin-left: auto;
        position: relative;
    }
    .pass-qr-box .text-label {
        position: absolute;
        bottom: -28px;
    }
    .pass-tear {
        position: relative;
        margin: 24px -28px 20px;
        height: 1px;
        border-top: 2px dashed rgba(91, 91, 214, 0.2);
    }
    .pass-footer-bar {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
        padding: 10px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 24px -24px -20px;
    }
    .pass-instruction {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 400;
        color: var(--text-muted);
    }
    .pass-instruction i {
        font-size: 13px;
        color: var(--primary);
        flex-shrink: 0;
        top: 1px;
        position: relative;
    }
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12">
                    @php
                        $startDateTime = event_session_start($bookingEntryPass);
                        $endDateTime = event_session_end($bookingEntryPass);
                        $isExpired = $startDateTime && $endDateTime
                            ? \Carbon\Carbon::now('UTC')->greaterThanOrEqualTo($endDateTime->copy()->utc())
                            : false;

                        $isOnline = $bookingEntryPass->session_format == 'online';
                        $isInPerson = $bookingEntryPass->session_format == 'in_person';  

                        $create_type = [
                            'event' => 'Event',
                            'workshop' => 'Workshop',
                            'course' => 'Course',
                        ];

                        $create_type_class = [
                            'event' => 'event',
                            'workshop' => 'workshop',
                            'course' => 'course',
                        ];

                        $hostName = null;
                        $hostMeta = null;

                        if ($bookingEntryPass->host_type === 'member' && !empty($bookingEntryPass->host_member_id)) {
                            $hostMember = $bookingEntryPass->hostMember;
                            $hostName = trim(($hostMember->first_name ?? '') . ' ' . ($hostMember->last_name ?? ''));
                            $hostMeta = collect([
                                $hostMember->designation ?? null,
                                $hostMember->university ?? null,
                                optional($hostMember->country)->name ?? null,
                            ])->filter()->implode(' · ');
                        } elseif ($bookingEntryPass->host_type === 'company' && !empty($bookingEntryPass->host_company_id)) {
                            $hostName = $bookingEntryPass->hostCompany->name ?? '';
                        }
                        
                    @endphp
                    <div class="pass-type-badge {{$create_type_class[$bookingEntryPass->create_type] ?? ''}}">
                        <span class="pass-type-badge-dot" id="passDot"></span>
                        <span id="passTypeBadge">{{ $isOnline ? 'Online' : 'In Person' }} {{$create_type[$bookingEntryPass->create_type] ?? ''}}</span>
                    </div>
                    <div class="bold-line mb-3" id="passEventName">{{$bookingEntryPass->title }}</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Date</div>
                            <div class="text-value" id="passDate">{{ $startDateTime?->format('l') }}, {{ $startDateTime?->format('d M Y') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Time</div>
                            <div class="text-value" id="passTime">{{ $startDateTime?->format('g:i A') }} – {{ $endDateTime?->format('g:i A') }}</div>
                        </div>
                        @php
                            $venueParts = array_values(array_filter([
                                $bookingEntryPass->venue_name ?? null,
                                $bookingEntryPass->venue_address ?? null,
                                $bookingEntryPass->venue_city ?? null,
                                $bookingEntryPass->venue_post_code ?? null,
                                optional($bookingEntryPass->venueCountry)->name ?? null,
                            ]));
                        @endphp
                        @if(!empty($venueParts))
                            <div class="col-md-6">
                                <div class="text-label">Venue</div>
                                <div class="text-value" id="passVenue">{{ implode(', ', $venueParts) }}</div>
                            </div>
                        @endif
                        @if(!empty($hostName))
                            <div class="col-md-6">
                                <div class="text-label">Hosted By</div>
                                <div class="text-value" id="passHost">
                                    {{ $hostName }}
                                    @if(!empty($hostMeta))
                                        <span class="text-value d-block mt-1 mb-0">{{ $hostMeta }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- <div class="col-md-4">
                    <div class="pass-qr-box" id="passQrBox">
                        <img src="{{ asset('web/images/entry_pass_qr.png') }}" alt="QR Code">
                        <div class="text-label">Scan at entrance</div>
                    </div>
                </div> -->
            </div>
            <div class="pass-tear"></div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="text-label">Attendee</div>
                </div>
                <div class="col-md-8">
                    <div class="bold-line">{{$user->first_name ?? ''}} {{$user->last_name ?? ''}}</div>
                    <div class="text-label mb-2">Member No. {{$user->membership_number ?? ''}}</div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-label">Booking Reference</div>
                    <div class="text-value">{{$bookingRefNumber->ref_no ?? 'N/A'}}</div>
                </div>
            </div>
            <div class="pass-footer-bar">
                <div class="pass-instruction">
                    <i class="fi fi-rr-info"></i>
                    Present this pass or the QR code at the venue entrance
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        @if($isExpired)
            <span class="gen-badge red">Expired</span>
        @else
            <span class="gen-badge green">✓ &nbsp;VALID FOR ENTRY</span>
        @endif
    </div>
    @if(!$isExpired)
        <button class="btn-modal-rc">Save Pass (PDF)</button>
    @endif
</div>
@endsection
