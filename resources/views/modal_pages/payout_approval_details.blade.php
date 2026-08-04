@extends('modal_pages.base')
<style>
.stat-list .stat-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    font-size: 0.85rem;
}
.stat-list .stat-row:last-child {
    border-bottom: none;
}
.stat-list .stat-row .stat-label {
    color: var(--text-muted);
    font-weight: 500;
}
.stat-list .stat-row .stat-val {
    color: var(--navy);
    font-weight: 700;
    margin-left: auto;
}
.gen-badge.event {
    background: var(--primary-soft);
    color: var(--primary);
}
.gen-badge.workshop {
    background: var(--success-soft);
    color: var(--success);
}
.gen-badge.course {
    background: var(--accent-soft);
    color: var(--accent-c);
}
.amount-box{
    background: var(--surface-alt);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 10px 14px;
    margin-top: .5rem;
}
.amount-box .stat-list .stat-row {
    padding: 4px 0;
    border-bottom: none;
    font-size: 0.8rem;
}
.amount-box .stat-list .stat-row:last-child {
    border-top: 1px solid var(--border);
    font-size: 1rem;
}
.amount-box .stat-list .stat-row:last-child .stat-label {
    color: var(--navy);
    font-size: .85rem;
    font-weight: 700;
}
.amount-box .stat-list .stat-row:last-child .stat-val {
    color: #2eca8b;
    font-size: 1.2rem;
    font-weight: 700;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="stat-list">
                <div class="stat-row">
                    <span class="stat-label">Session</span>
                    <span class="stat-val">Publishing in High-Impact Journals</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Session Type</span>
                    <span class="stat-val"><span class="gen-badge course">Course</span></span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Completed On</span>
                    <span class="stat-val">18 Mar 2026</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Registered / Attended</span>
                    <span class="stat-val">18 registered · 17 attended</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Approval Status</span>
                    <span class="stat-val">
                        {{-- <span class="gen-badge orange">Pending</span> --}}
                        <span class="gen-badge green">Approved</span>
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Destination Wallet</span>
                    <span class="stat-val">XXXX XXXX XXXX 1234</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Invoice status</span>
                    <span class="stat-val">
                        <span class="gen-badge orange">Pending</span>
                        {{-- <span class="gen-badge green">Paid</span>
                        <span class="gen-badge red">Cancelled</span> --}}
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Payment Date</span>
                    <span class="stat-val">23 Jun 2026</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Invoice Number</span>
                    <span class="stat-val">#54125</span>
                </div>
            </div>
            <div class="amount-box">
                <div class="stat-list">
                    <div class="stat-row">
                        <span class="stat-label">Gross session revenue</span>
                        <span class="stat-val">£1,260.00</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Platform fee (30%)</span>
                        <span class="stat-val">− £378.00</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Wallet credit (70%)</span>
                        <span class="stat-val">£882.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button type="button" class="btn-rc-light">Cancel</button>
        <button type="button" class="btn-rc-light">Hold Approval</button>
    </div>
    <button class="btn-modal-rc">Approve</button>
</div>
@endsection
