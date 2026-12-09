@extends('modal_pages.base')
<style>
/* Amount options */
.amount-options {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-bottom: 8px;
}
.amount-options button {
    height: 44px;
    border: 1px solid #dedee6;
    border-radius: 10px;
    background: #fff;
    color: var(--navy);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.amount-options button.active {
    background: #e5e4f2;
    border-color: #50519e;
    color: #50519e;
}
/* Other amount */
.other-amount {
    height: 43px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid #dedee6;
    border-radius: 10px;
    color: #85858e;
}
.other-amount input {
    width: 100%;
    border: 0;
    outline: none;
    font-size: 13px;
    background: transparent;
}
.amount-info {
    display: block;
    margin-top: 8px;
    font-size: 11px;
    color: #888b98;
}
/* Card details */
.card-details {
    margin-top: 18px;
}
/* Balance summary */
.balance-summary {
    margin-top: 22px;
    border-radius: 10px;
    border: 1px solid var(--border);
}
.summary-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 400;
    padding: 9px 14px;
}
.new-balance {
    border-top: 1px solid #dedbed;
    background: var(--surface-alt);
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
}
.new-balance strong {
    color: #03b459;
}
.modal-footer-actions .line{
    color: var(--text-muted);
    font-size: 13px;
    gap: 8px;
    display: flex;
}
.modal-footer-actions .line .fi{
    top: 2px;
    position: relative;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            
            <div class="topup-content">
                <!-- Amount Selection -->
                <div class="mb-3">
                    <label class="text-label">AMOUNT</label>
                    <div class="amount-options">
                        <button type="button">£10</button>
                        <button type="button">£25</button>
                        <button type="button">£50</button>
                        <button type="button" class="active">£100</button>
                    </div>
                    <div class="other-amount">
                        <span>£</span>
                        <input type="number" placeholder="Other amount">
                    </div>
                    <small class="amount-info">Between £5.00 and £500.00.</small>
                </div>
                <!-- Card Details -->
                <div class="card-details">
                    <div class="mb-3">
                        <label class="text-label">CARD NUMBER</label>
                        <input type="text" class="form-control"
                            placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="text-label">EXPIRY</label>
                            <input type="text" class="form-control"
                                placeholder="MM / YY">
                        </div>
                        <div class="col-6">
                            <label class="text-label">CVC</label>
                            <input type="text" class="form-control"
                                placeholder="123">
                        </div>
                    </div>
                </div>
                <!-- Balance Summary -->
                <div class="balance-summary">
                    <div class="summary-item">
                        <span>Top-up</span>
                        <strong class="amount-gen-bold">£100.00</strong>
                    </div>
                    <div class="summary-item new-balance">
                        <span>New balance</span>
                        <strong class="amount-gen-bold">£138.50</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <div class="line">
            <i class="fi fi-rr-lock"></i>
            Secure card payment
        </div>
    </div>
    <button type="button" class="btn-rc-light">Cancel</button>
    <button type="submit" class="btn-modal-rc">Top up</button>
</div>
@endsection
