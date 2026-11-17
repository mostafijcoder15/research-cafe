@extends('modal_pages.base')
@section('main')
<style>
.ws-book .ws-item {
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
}
.ws-book .ws-item:first-child {
    padding-top: 0;
}
.ws-book .ws-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}
.ws-book .ws-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--navy, #1e1b3a);
    line-height: 1.35;
    margin-bottom: 4px;
}
.ws-book .ws-title a {
    color: inherit;
    text-decoration: none;
}
.ws-book .ws-title a:hover {
    color: var(--primary, #50519e);
}
.ws-book .ws-meta {
    font-size: 11px;
    color: #6b689a;
    margin-bottom: 8px;
}
.ws-book .ws-status {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.ws-book .ws-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.2px;
    padding: 3px 8px;
    border-radius: 999px;
    line-height: 1.3;
}
.ws-book .ws-pill .k {
    font-weight: 600;
    opacity: 0.75;
}
.ws-book .pay-paid { background: rgba(22, 163, 74, 0.12); color: #166534; }
.ws-book .pay-free { background: rgba(217, 119, 6, 0.12); color: #b45309; }
.ws-book .pay-waived { background: rgba(37, 99, 235, 0.12); color: #1d4ed8; }
.ws-book .pay-pending { background: rgba(217, 119, 6, 0.12); color: #b45309; }
.ws-book .att-attended { background: rgba(22, 163, 74, 0.12); color: #166534; }
.ws-book .att-absent { background: rgba(220, 38, 38, 0.12); color: #b91c1c; }
.ws-book .att-pending { background: rgba(107, 104, 154, 0.14); color: #4e4b6e; }
.ws-book .att-withdrawn { background: rgba(220, 38, 38, 0.12); color: #b91c1c; }
.ws-book .att-refund { background: rgba(14, 116, 144, 0.12); color: #0e7490; }
</style>
<div class="body-inner">
    <div class="ws-book">
        @forelse(($bookings ?? collect()) as $booking)
            @php
                $event = $booking->event;
                $title = $event->title ?? 'Workshop';

                $sessionWhen = '';
                if (!empty($event->start_date)) {
                    $rawWhen = trim($event->start_date.' '.($event->start_time ?? ''));
                    try {
                        $sessionWhen = \Carbon\Carbon::parse($rawWhen)->format(
                            !empty($event->start_time) ? 'd M Y, g:i A' : 'd M Y'
                        );
                    } catch (\Throwable $e) {
                        $sessionWhen = $event->start_date;
                    }
                }

                if ($booking->payment_status === 'waived') {
                    $paymentKey = 'waived';
                    $paymentLabel = 'Waived';
                } elseif ($booking->payment_status === 'paid') {
                    $paymentKey = 'paid';
                    $paymentLabel = 'Paid';
                } elseif ($booking->payment_status === 'free') {
                    $paymentKey = 'free';
                    $paymentLabel = 'Free';
                } else {
                    $paymentKey = 'pending';
                    $paymentLabel = 'Pending';
                }

                $amountLabel = '';
                if ($paymentKey === 'paid') {
                    $payAmount = $booking->paid_amount ?? $booking->total_amount ?? optional($event)->admission_amount ?? 0;
                    if ((float) $payAmount > 0) {
                        $payCurrency = getCurrencySymbol($booking->currency ?? optional($event)->admission_currency ?? '');
                        $formatted = fmod((float) $payAmount, 1) == 0
                            ? number_format((float) $payAmount, 0)
                            : number_format((float) $payAmount, 2);
                        $amountLabel = trim($payCurrency.' '.$formatted);
                    }
                }

                $attStatus = in_array($booking->attendance_status, ['attended', 'absent', 'pending', 'withdrawn', 'refund'], true)
                    ? $booking->attendance_status
                    : 'pending';
                $attLabels = [
                    'attended' => 'Attended',
                    'absent' => 'Absent',
                    'pending' => 'Pending',
                    'withdrawn' => 'Withdrawn',
                    'refund' => 'Refund',
                ];
            @endphp
            <div class="ws-item">
                <div class="ws-title">
                    @if($event)
                        <a href="{{ route('admin-cafe-manage-session-details', ['id' => $event->id]) }}">{{ $title }}</a>
                    @else
                        {{ $title }}
                    @endif
                </div>
                <div class="ws-meta">
                    @if($sessionWhen !== '')
                        {{ $sessionWhen }}
                    @endif
                    @if(!empty($booking->ref_no))
                        @if($sessionWhen !== '')
                            <span class="mx-1">&bull;</span>
                        @endif
                        Ref: {{ $booking->ref_no }}
                    @endif
                </div>
                <div class="ws-status">
                    <span class="ws-pill pay-{{ $paymentKey }}">
                        <span class="k">Payment</span> {{ $paymentLabel }}@if($amountLabel !== '') · {{ $amountLabel }}@endif
                    </span>
                    <span class="ws-pill att-{{ $attStatus }}">
                        <span class="k">Attendance</span> {{ $attLabels[$attStatus] }}
                    </span>
                </div>
            </div>
        @empty
            <p class="light-text mb-0">This member has not booked any workshops.</p>
        @endforelse
    </div>
</div>
@endsection
