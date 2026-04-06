@extends('modal_pages.base')
<style>
    .pass-type-badge {
        z-index: 1;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--border);
        color: inherit;
        margin-bottom: 10px;
        width: fit-content;
        background: var(--primary-soft);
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
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
    }
    .pass-instruction i {
        font-size: 13px;
        color: var(--primary);
        flex-shrink: 0;
        top: 2px;
        position: relative;
    }
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-8">
                    <div class="pass-type-badge">
                        <span class="pass-type-badge-dot" id="passDot"></span>
                        <span id="passTypeBadge">In-Person Event</span>
                    </div>
                    <div class="bold-line mb-3" id="passEventName">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Date</div>
                            <div class="text-value" id="passDate">Sunday, 8 March 2026</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Time</div>
                            <div class="text-value" id="passTime">10:00 – 13:30 GMT</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-label">Venue</div>
                            <div class="text-value" id="passVenue">Centre for Academic Communication, London</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-label">Hosted By</div>
                            <div class="text-value" id="passHost">Dr. Leon Marchetti</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pass-qr-box" id="passQrBox">
                        <img src="{{ asset('web/images/entry_pass_qr.png') }}" alt="QR Code">
                        <div class="text-label">Scan at entrance</div>
                    </div>
                </div>
            </div>
            <div class="pass-tear"></div>
            <div class="row mt-3">
                <div class="col-md-8">
                    <div class="text-label">Attendee</div>
                    <div class="bold-line">Demo Student Account</div>
                    <div class="text-label mb-2">Member No. 26 01 00 01</div>
                    <span class="gen-badge green">✓ &nbsp;VALID FOR ENTRY</span>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-label">Booking Reference</div>
                    <div class="text-value">RC-2026-0308-B</div>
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
        
    </div>
    <button class="btn-modal-rc">Save Pass (PDF)</button>
</div>
@endsection
