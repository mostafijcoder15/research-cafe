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
    $platform_fee = (float) ($earnings['platform_fee'] ?? 0);
    $wallet_credit = (float) ($earnings['wallet_credit'] ?? 0);
    $hostShare = (float) ($earnings['host_share'] ?? 0);
    $commissionPercent = (float) ($earnings['commission_percent'] ?? 0);
    $hostSharePercent = (float) ($earnings['host_share_percent'] ?? 0);

    // Approval status comes from events.payout_invoice_status
    $approvalStatus = $approvalStatus ?? ($event->payout_invoice_status ?: \App\Models\Event::PAYOUT_STATUS_PENDING);
    if (! in_array($approvalStatus, \App\Models\Event::payoutStatuses(), true)) {
        $approvalStatus = \App\Models\Event::PAYOUT_STATUS_PENDING;
    }

    $approvalMeta = [
        'pending' => ['label' => 'Pending', 'class' => 'orange', 'icon' => 'fi-rr-time'],
        'hold' => ['label' => 'Hold', 'class' => 'red', 'icon' => 'fi-rr-pause-circle'],
        'approved' => ['label' => 'Approved', 'class' => 'green', 'icon' => 'fi-rr-check-circle'],
    ];
    $approvalBadge = $approvalMeta[$approvalStatus];

    $invoiceNo = $payoutInvoice->invoice_no ?? null;
    $invoiceDate = $payoutInvoice->invoice_date ?? null;
    $paymentDate = $payoutInvoice->payment_date ?? null;

    // Invoice status is owned by the payout_invoices table.
    $invoiceApprovalStatus = strtolower(trim((string) ($payoutInvoice->approval_status ?? \App\Models\PayoutInvoice::APPROVAL_PENDING)));
    if (! in_array($invoiceApprovalStatus, \App\Models\PayoutInvoice::approvalStatuses(), true)) {
        $invoiceApprovalStatus = \App\Models\PayoutInvoice::APPROVAL_PENDING;
    }

    $invoiceStatusMeta = [
        \App\Models\PayoutInvoice::APPROVAL_PENDING => [
            'label' => 'Pending',
            'class' => 'orange',
            'icon' => 'fi-rr-time',
        ],
        \App\Models\PayoutInvoice::APPROVAL_PAID => [
            'label' => 'Paid',
            'class' => 'green',
            'icon' => 'fi-rr-check-circle',
        ],
    ];
    $invoiceStatusBadge = $invoiceStatusMeta[$invoiceApprovalStatus];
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
.approval-badge {
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3px;
    text-transform: uppercase;
    gap: 6px;
}
.approval-badge .fi {
    margin-right: 0;
    font-size: 13px;
}
.gen-badge.orange {
    background: rgba(217,119,6,.12);
    color: #b8690a;
}
.gen-badge.red {
    background: rgba(212,71,42,.10);
    color: #c03f24;
}
.gen-badge.green {
    background: rgba(42,158,138,.12);
    color: #1e7a6a;
}
/* flatpickr calendar skin */
.flatpickr-calendar.pay-date-calendar {
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 16px 38px rgba(24, 20, 60, .18);
    overflow: hidden;
}
.flatpickr-calendar.pay-date-calendar .flatpickr-months {
    background: var(--surface-alt);
    border-bottom: 1px solid var(--border);
}
.flatpickr-calendar.pay-date-calendar .flatpickr-month,
.flatpickr-calendar.pay-date-calendar .flatpickr-current-month {
    background: transparent;
    color: var(--navy);
    fill: var(--navy);
}
.flatpickr-calendar.pay-date-calendar .flatpickr-current-month {
    font-size: 13px;
    font-weight: 700;
    padding-top: 8px;
}
.flatpickr-calendar.pay-date-calendar .flatpickr-weekday {
    color: var(--text-muted);
    font-weight: 700;
    font-size: 11px;
}
.flatpickr-calendar.pay-date-calendar .flatpickr-day {
    color: var(--navy);
    font-weight: 600;
    border-radius: 9px;
    border-color: transparent;
}
.flatpickr-calendar.pay-date-calendar .flatpickr-day:hover {
    background: var(--primary-soft);
    border-color: var(--primary-soft);
}
.flatpickr-calendar.pay-date-calendar .flatpickr-day.today {
    border-color: var(--primary);
}
.flatpickr-calendar.pay-date-calendar .flatpickr-day.selected,
.flatpickr-calendar.pay-date-calendar .flatpickr-day.selected:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: #fff;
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
                        <span class="gen-badge {{ $approvalBadge['class'] }} approval-badge">
                            <i class="fi {{ $approvalBadge['icon'] }}"></i>
                            {{ $approvalBadge['label'] }}
                        </span>
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Destination Wallet</span>
                    <span class="stat-val">Payment to Bank</span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Invoice status</span>
                    <span class="stat-val">
                        @if($invoiceNo)
                            <span class="gen-badge {{ $invoiceStatusBadge['class'] }} approval-badge">
                                <i class="fi {{ $invoiceStatusBadge['icon'] }}"></i>
                                {{ $invoiceStatusBadge['label'] }}
                            </span>
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Payment Date</span>
                    <span class="stat-val">
                        @if($invoiceDate)
                            <span class="light-text"> {{ $invoiceDate->format('d M Y') }} </span>
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="stat-row">
                    <span class="stat-label">Invoice Number</span>
                    <span class="stat-val">
                        @if($invoiceNo)
                            {{ $invoiceNo }}
                        @else
                            —
                        @endif
                    </span>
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
                        <span class="stat-val">− {{ $currency }} {{ number_format($platform_fee, 2) }}</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Wallet credit ({{ number_format($hostSharePercent, 0) }}%)</span>
                        <span class="stat-val">{{ $currency }} {{ number_format($wallet_credit, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button type="button" class="btn-rc-light" data-bs-dismiss="modal">Cancel</button>
    </div>
    <button class="btn-modal-rc" id="savePaymentDate" @if(!$invoiceNo) disabled @endif>Save</button>
</div> --}}
@endsection

<script>
    $(document).ready(function () {
        $(".pay_date").flatpickr({
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd M Y',
            altInputClass: 'form-control flatpickr-input pay_date_alt',
            allowInput: false,
            disableMobile: true,
            monthSelectorType: 'static',
            onReady: function (selectedDates, dateStr, instance) {
                if (instance.calendarContainer) {
                    instance.calendarContainer.classList.add('pay-date-calendar');
                }
            }
        });

        $('#savePaymentDate').on('click', function () {
            const btn = $(this);
            const paymentDate = $('.pay_date').val() || '';

            btn.prop('disabled', true);

            $.post("{{ route('admin.ajax-post', ['name' => 'update_payout_invoice_payment_date']) }}", {
                _token: "{{ csrf_token() }}",
                event_id: {{ $event->id }},
                payment_date: paymentDate
            }).done(function (res) {
                pop_up_msg(res.msg);
                btn.prop('disabled', false);
            }).fail(function (err) {
                pop_up_msg(err_msg(err), 'error');
                btn.prop('disabled', false);
            });
        });
    });
</script>
