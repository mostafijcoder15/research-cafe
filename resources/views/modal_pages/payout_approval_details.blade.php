@extends('modal_pages.base')
@php
    $sessionType = normalize_event_session_type($event->session_type ?? null);
    $sessionTypeMeta = [
        \App\Models\Event::SESSION_TYPE_ESPRESSO => [
            'label' => 'Espresso Session',
            'class' => 'espresso',
        ],
        \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT => [
            'label' => 'Double Shot',
            'class' => 'double-shot',
        ],
        \App\Models\Event::SESSION_TYPE_CAFE_TALK => [
            'label' => 'Café Talk',
            'class' => 'cafe-talk',
        ],
    ];

    if ($sessionType && isset($sessionTypeMeta[$sessionType])) {
        $typeLabel = $sessionTypeMeta[$sessionType]['label'];
        $typeClass = $sessionTypeMeta[$sessionType]['class'];
    } else {
        $typeLabel = [
            'event' => 'Event',
            'course' => 'Course',
            'workshop' => 'Workshop',
        ][$event->create_type] ?? ucfirst((string) $event->create_type);
        $typeClass = $event->create_type ?: 'event';
    }

    $endDate = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : null;
    $isCompleted = $endDate ? $endDate->lt(now()) : false;
    $registeredCount = (int) ($event->event_reg_members_count ?? 0);
    $currency = $earnings['currency'] ?? '£';
    $gross = (float) ($earnings['gross'] ?? 0);
    $commission = (float) ($earnings['commission'] ?? 0);
    $hostShare = (float) ($earnings['host_share'] ?? 0);
    $commissionPercent = (float) ($earnings['commission_percent'] ?? 0);
    $hostSharePercent = (float) ($earnings['host_share_percent'] ?? 0);
@endphp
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
.gen-badge.espresso {
    background: #d1e8ff;
    color: #0377e9;
}
.gen-badge.double-shot {
    background: #fff1cf;
    color: #8d6400;
}
.gen-badge.cafe-talk {
    background: #e0e4e4;
    color: #006a6a;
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
                    <span class="stat-val">{{ $event->title }}</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Session Type</span>
                    <span class="stat-val"><span class="gen-badge {{ $typeClass }}">{{ $typeLabel }}</span></span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">{{ $isCompleted ? 'Completed On' : 'Ends On' }}</span>
                    <span class="stat-val">{{ $endDate ? $endDate->format('d M Y') : '—' }}</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Registered / Attended</span>
                    <span class="stat-val">{{ $registeredCount }} registered · {{ (int) ($attendedCount ?? 0) }} attended</span>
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
                    <span class="stat-val">—</span>
                </div>
            </div>
            <div class="amount-box">
                <div class="stat-list">
                    <div class="stat-row">
                        <span class="stat-label">Gross session revenue</span>
                        <span class="stat-val">{{ $currency }} {{ number_format($gross, 2) }}</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Platform fee ({{ number_format($commissionPercent, 0) }}%)</span>
                        <span class="stat-val">− {{ $currency }} {{ number_format($commission, 2) }}</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Wallet credit ({{ number_format($hostSharePercent, 0) }}%)</span>
                        <span class="stat-val">{{ $currency }} {{ number_format($hostShare, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button type="button" class="btn-rc-light" data-bs-dismiss="modal">Cancel</button>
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
