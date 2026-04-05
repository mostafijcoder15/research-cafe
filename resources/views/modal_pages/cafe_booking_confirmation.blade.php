@extends('modal_pages.base')
<style>
    .conf-status-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--success-soft);
        border: 1px solid #a8dfc4;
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

    .gray-box {
        align-items: center;
        justify-content: space-between;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        position: relative;
    }
    .gray-box .label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .9px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }
    .gray-box .value {
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
        line-height: 1.35;
    }
    .gray-box .btn-rc-light-sm {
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
    .gray-box .btn-rc-light-sm:hover {
        background: #372580;
        color: #fff;
    }
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="conf-status-bar">
                <div class="conf-status-dot"></div>
                <div>
                    <div class="conf-status-text" id="confStatus">✓ Confirmed &amp; Paid</div>
                    <div class="conf-status-sub" id="confStatusSub">Your place is secured. A confirmation was sent to your registered email.</div>
                </div>
            </div>
            <div class="gray-box mb-3">
                <div>
                    <div class="label">Booking Reference</div>
                    <div class="value">RC-2026-0308-B</div>
                </div>
                <button class="btn-rc-light-sm">Copy</button>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-12">
                    <div class="gray-box">
                        <div class="label">Session</div>
                        <div class="value" id="confSession">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="gray-box">
                        <div class="label">Date</div>
                        <div class="value" id="confDate">Sunday, 8 March 2026</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="gray-box">
                        <div class="label">Time</div>
                        <div class="value" id="confTime">10:00 – 13:30 GMT</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="gray-box">
                        <div class="label">Format</div>
                        <div class="value" id="confFormat">In-Person</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="gray-box">
                        <div class="label">Amount Paid</div>
                        <div class="value" id="confAmount">£65.00</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="gray-box">
                        <div class="label">Instructor / Host</div>
                        <div class="value" id="confHost">Dr. Leon Marchetti · Centre for Academic Communication</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button class="btn-rc-light">
            <i class="fi fi-rr-envelope"></i>
            Resend Email
        </button>
        <button class="btn-rc-light">
            <i class="fi fi-rr-download"></i>
            Download PDF
        </button>
    </div>
    <button class="btn-modal-rc" onclick="closeModal()">Done</button>
</div>
@endsection
