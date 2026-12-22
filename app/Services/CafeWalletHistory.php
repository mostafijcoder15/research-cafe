<?php

namespace App\Services;

use App\Models\CafeWallet;
use App\Models\CafeWalletTransaction;
use App\Models\SeatReservationMembership;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Builds the member-side "Transaction History" view model for cafe_wallet.blade.php.
 *
 * Every row maps to the existing design kinds so the markup/CSS never changes:
 *   Payment  -> outgoing money   (arrow up-right, red box,  dark amount)
 *   Credit   -> incoming money   (arrow down-left, teal box, green amount)
 *   Refund   -> refunded payment (undo icon, indigo box, green amount)
 *   Hold     -> reserved funds   (clock icon, orange box, dark amount, "On Hold")
 */
class CafeWalletHistory
{
    /**
     * Types that must not appear as their own row in the member history:
     *  - status_change: non-monetary wallet status events (amount 0)
     *  - hold_capture : internal hold settlement; the money already left the
     *                   available balance when the hold was placed, so showing
     *                   it would double-count "Out" and the hold row itself
     *                   flips from "On Hold" to "Completed" once settled.
     */
    private const HIDDEN_TYPES = ['status_change', 'hold_capture'];

    /**
     * type => [kind, icon, label, positive]
     */
    private const TYPE_MAP = [
        'debit'             => ['Payment', 'fi-rr-arrow-up-right',   'Payment', false],
        'credit'            => ['Credit',  'fi-rr-arrow-down-left',  'Credit',  true],
        'activation_credit' => ['Credit',  'fi-rr-arrow-down-left',  'Credit',  true],
        'top_up'            => ['Credit',  'fi-rr-arrow-down-left',  'Credit',  true],
        'hold_release'      => ['Credit',  'fi-rr-arrow-down-left',  'Credit',  true],
        'refund'            => ['Refund',  'fi-rr-undo',             'Refund',  true],
        'hold'              => ['Hold',    'fi-rr-clock',            'Hold',    false],
    ];

    public const TAB_LABELS = [
        'all'     => 'All',
        'Payment' => 'Payments',
        'Credit'  => 'Credits',
        'Refund'  => 'Refunds',
        'Hold'    => 'Holds',
    ];

    /**
     * @return array{groups: array, rows: array, counts: array, months: array, total: int}
     */
    public function build(?CafeWallet $wallet): array
    {
        $counts = ['all' => 0, 'Payment' => 0, 'Credit' => 0, 'Refund' => 0, 'Hold' => 0];

        if (!$wallet) {
            return [
                'groups' => [],
                'rows' => [],
                'counts' => $counts,
                'months' => [],
                'total' => 0,
            ];
        }

        $transactions = $wallet->transactions()
            ->with('relatedTransaction')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->reject(fn (CafeWalletTransaction $tx) => in_array($tx->type, self::HIDDEN_TYPES, true))
            ->values();

        $settledByHold = $this->settledHoldAmounts($wallet);
        $bookings = $this->bookingContext($transactions);

        $rows = [];
        $groups = [];
        $months = [];

        foreach ($transactions as $transaction) {
            $row = $this->present($transaction, $settledByHold, $bookings);
            $rows[] = $row;

            $key = $row['month_key'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'label' => $row['month_label'],
                    'in' => 0,
                    'out' => 0,
                    'rows' => [],
                ];
                $months[] = ['value' => $key, 'label' => $row['month_label']];
            }

            $groups[$key]['rows'][] = $row;
            if ($row['pos']) {
                $groups[$key]['in'] += $row['cents'];
            } else {
                $groups[$key]['out'] += $row['cents'];
            }

            $counts['all']++;
            $counts[$row['kind']]++;
        }

        foreach ($groups as &$group) {
            $group['in_text'] = $this->money($group['in']);
            $group['out_text'] = $this->money($group['out']);
        }
        unset($group);

        return [
            'groups' => array_values($groups),
            'rows' => $rows,
            'counts' => $counts,
            'months' => $months,
            'total' => count($rows),
        ];
    }

    private function present(CafeWalletTransaction $tx, array $settledByHold, Collection $bookings): array
    {
        $type = $tx->type;
        $cents = $this->cents($tx->amount);

        if (isset(self::TYPE_MAP[$type])) {
            [$kind, $icon, $label, $positive] = self::TYPE_MAP[$type];
        } else {
            // Unknown future type: fall back to the money direction.
            $positive = $cents > 0;
            $kind = $positive ? 'Credit' : 'Payment';
            $icon = $positive ? 'fi-rr-arrow-down-left' : 'fi-rr-arrow-up-right';
            $label = $kind;
        }

        $pos = $positive && $cents > 0;
        [$statusText, $badgeClass] = $this->status($tx, $settledByHold);

        $booking = ($tx->source_type === 'seat_booking' && $tx->source_id)
            ? $bookings->get((int) $tx->source_id)
            : null;
        $event = $booking?->event;

        $related = '';
        if ($type === 'refund' && $tx->relatedTransaction) {
            $original = $tx->relatedTransaction;
            $related = $original->transaction_ref . ' · ' . $this->eventTitle($original);
        }

        $created = $tx->created_at ?? $tx->processed_at ?? now();

        /* seat booking rows display the booking reference instead of the ledger transaction ref */
        $bookingRef = '';
        if ($tx->source_type === 'seat_booking' && in_array($type, ['debit', 'hold'], true)) {
            $bookingRef = trim((string) ($booking?->ref_no ?? ''));
            if ($bookingRef === '') {
                $bookingRef = trim((string) ($tx->external_reference ?? ''));
            }
        }

        $title = $tx->description ?: ucfirst(str_replace('_', ' ', $type));
        /* seat booking rows show the session title only — no "Seat booking · " prefix */
        if ($event && in_array($type, ['debit', 'hold'], true)) {
            $eventTitle = trim((string) ($event->title ?? ''));
            if ($eventTitle !== '') {
                $title = $eventTitle;
            }
        } elseif (strpos($title, 'Seat booking · ') === 0) {
            $title = substr($title, strlen('Seat booking · '));
        }

        return [
            'kind' => $kind,
            'icon' => $icon,
            'label' => $label,
            'ref' => (string) $tx->transaction_ref,
            'booking_ref' => $bookingRef,
            'display_ref' => $bookingRef !== '' ? $bookingRef : (string) $tx->transaction_ref,
            'title' => $title,
            'amount_text' => $this->signedMoney($cents, $pos),
            'pos' => $pos,
            'cents' => $cents,
            'date' => $created->format('d M Y, h:i A'),
            'date_day' => $created->format('d M Y'),
            'time' => $created->format('h:i A'),
            'month_key' => $created->format('Y-m'),
            'month_label' => $created->format('F Y'),
            'session' => in_array($type, ['debit', 'hold'], true) ? $this->sessionText($event) : '',
            'sub' => $this->subText($tx, $booking, $event),
            'related' => $related,
            'status_text' => $statusText,
            'badge_class' => $badgeClass,
            'after_text' => $this->money($this->cents($tx->balance_after)),
        ];
    }

    /**
     * @return array{0: string, 1: string} [status text, badge class]
     */
    private function status(CafeWalletTransaction $tx, array $settledByHold): array
    {
        /* card top-up rows show "Success" instead of "Completed" */
        if (in_array($tx->type, ['credit', 'top_up'], true)
            && $tx->source_type === 'card'
            && $tx->status === 'completed') {
            return ['Success', 'green'];
        }

        if ($tx->type === 'hold' && $tx->status === 'completed') {
            $settled = $settledByHold[$tx->id] ?? 0;
            if ($settled < $this->cents($tx->amount)) {
                return ['On Hold', 'orange'];
            }

            return ['Completed', 'green'];
        }

        return match ($tx->status) {
            'completed' => ['Completed', 'green'],
            'pending'   => ['Pending', 'orange'],
            'failed'    => ['Failed', 'red'],
            'reversed'  => ['Reversed', 'red'],
            default     => [ucfirst((string) $tx->status), ''],
        };
    }

    /**
     * Sum of completed hold_release + hold_capture amounts per hold transaction id.
     *
     * @return array<int, int> hold id => settled cents
     */
    private function settledHoldAmounts(CafeWallet $wallet): array
    {
        $holds = $wallet->transactions()
            ->where('type', 'hold')
            ->get(['id', 'amount']);

        if ($holds->isEmpty()) {
            return [];
        }

        $settled = $wallet->transactions()
            ->whereIn('type', ['hold_release', 'hold_capture'])
            ->where('status', 'completed')
            ->whereIn('related_transaction_id', $holds->pluck('id'))
            ->get(['related_transaction_id', 'amount'])
            ->groupBy('related_transaction_id');

        $map = [];
        foreach ($holds as $hold) {
            $sum = 0;
            foreach ($settled->get($hold->id, collect()) as $entry) {
                $sum += $this->cents($entry->amount);
            }
            $map[$hold->id] = $sum;
        }

        return $map;
    }

    /**
     * Bookings (with event + host) referenced by seat_booking transactions.
     */
    private function bookingContext(Collection $transactions): Collection
    {
        $ids = $transactions
            ->filter(fn (CafeWalletTransaction $tx) => $tx->source_type === 'seat_booking' && $tx->source_id)
            ->pluck('source_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        return SeatReservationMembership::with('event.hostMember')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }

    private function subText(CafeWalletTransaction $tx, ?SeatReservationMembership $booking, $event): string
    {
        $note = trim((string) $tx->note);

        if ($event && in_array($tx->type, ['debit', 'hold'], true)) {
            /* same create_type / session_type rules as the booking list:
               workshop with a session type shows the session type label instead of "Workshop" */
            $typeLabels = ['event' => 'Event', 'workshop' => 'Workshop', 'course' => 'Course'];
            $createType = (string) ($event->create_type ?? '');
            $typeLabel = $typeLabels[$createType] ?? 'Event';

            if ($createType === 'workshop') {
                $sessionType = normalize_event_session_type($event->session_type ?? null);
                if ($sessionType) {
                    $typeLabel = event_session_type_label($sessionType);
                }
            }

            $parts = [$typeLabel];

            $qty = (int) ($tx->metadata['qty'] ?? $booking?->quantity ?? 1);
            $parts[] = $qty . ' ' . ($qty === 1 ? 'Seat' : 'Seats');

            return implode(' · ', $parts);
        }

        switch ($tx->type) {
            case 'activation_credit':
                return 'From Research Café' . ($note !== '' ? ' · ' . $note : '');

            case 'credit':
                if ($tx->source_type === 'card') {
                    return 'Manually Topped-up';
                }

                return 'Wallet credit' . ($note !== '' ? ' · ' . $note : '');

            case 'top_up':
                return 'Manually Topped-up';

            case 'refund':
                return $note !== '' ? $note : 'Returned to wallet';

            case 'hold_release':
                return $note !== '' ? $note : 'Released to wallet';

            case 'hold':
                return $note !== '' ? $note : 'Seat hold';

            default:
                if ($note !== '') {
                    return $note;
                }

                return $tx->source_type
                    ? ucfirst(str_replace('_', ' ', $tx->source_type))
                    : 'Wallet transaction';
        }
    }

    private function cardText(CafeWalletTransaction $tx): string
    {
        $meta = is_array($tx->metadata) ? $tx->metadata : [];
        $last4 = $meta['last4'] ?? $meta['card_last4'] ?? null;

        return $last4 ? 'Card •••• ' . $last4 : 'Card top-up';
    }

    private function sessionText($event): string
    {
        if (!$event || empty($event->start_date)) {
            return '';
        }

        try {
            $start = Carbon::parse($event->start_date);
        } catch (\Throwable $exception) {
            return '';
        }

        if (!empty($event->start_time) && $start->format('H:i:s') === '00:00:00') {
            try {
                $time = Carbon::parse($event->start_time);
                $start->setTime((int) $time->format('H'), (int) $time->format('i'));
            } catch (\Throwable $exception) {
                // keep the date-only value
            }
        }

        return $start->format('d M Y, h:i A');
    }

    private function eventTitle(CafeWalletTransaction $tx): string
    {
        $meta = is_array($tx->metadata) ? $tx->metadata : [];

        return (string) ($meta['event_title'] ?? $tx->description);
    }

    private function signedMoney(int $cents, bool $positive): string
    {
        if ($cents === 0) {
            return '£0.00';
        }

        // U+2212 minus matches the existing design markup.
        return ($positive ? '+' : '−') . '£' . number_format($cents / 100, 2);
    }

    private function money(int $cents): string
    {
        return '£' . number_format($cents / 100, 2);
    }

    private function cents($amount): int
    {
        $amount = trim((string) $amount);
        if (!preg_match('/^\d+(?:\.\d+)?$/', $amount)) {
            return 0;
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
