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
.stat-list .stat-row .stat-val .form-control {
    padding: 6px 12px;
    width: 6rem;
    background: #fff;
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
                        <select name="" class="form-control" id="">
                            <option value="">Choose one</option>
                            <option value="">Pending</option>
                            <option value="">Hold</option>
                            <option value="">Approved</option>
                        </select>
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Destination Wallet</span>
                    <span class="stat-val">Payment to Bank</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Invoice status</span>
                    <span class="stat-val">
                        <select name="" class="form-control" id="">
                            <option value="">Choose one</option>
                            <option value="">Pending</option>
                            <option value="">Paid</option>
                            <option value="">Cancelled</option>
                        </select>
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Payment Date</span>
                    <span class="stat-val">
                        <input type="text" class="form-control pay_date" name="pay_date" placeholder="Choose date" value="" autocomplete="off" readonly="readonly">
                    </span>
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
    <button class="btn-modal-rc">Save</button>
</div>
@endsection

<script>
    $(document).ready(function () { 

        $(".pay_date").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: false
        });
    });
</script>
