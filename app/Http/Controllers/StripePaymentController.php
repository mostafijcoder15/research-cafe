<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CafeWallet;
use App\Models\SeatReservationMembership;
use App\Models\Event;
use App\Services\CafeWalletService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Stripe;
use Auth;
use Mail;

class StripePaymentController extends Controller
{

    public function stripePost(Request $request){ 
 
        $user = Auth::guard('researchcafe')->user();
        $now = now();

        $event = Event::with(['hostMember', 'hostCompany'])->find($request->event_id);

        if (!$event) {
            return back()->with('error', 'Session not found.');
        }

        if (is_event_registration_closed($event)) {
            return back()->with('error', 'Registration has closed for this session.');
        }

        $alreadyReserved = SeatReservationMembership::where('event_id', $event->id)
            ->where('member_id', $user->id)
            ->exists();
        if ($alreadyReserved) {
            return back()->with('error', 'You already have a reservation for this session.');
        }

        $holdingSeats = SeatReservationMembership::holdingSeat()
            ->where('event_id', $event->id)
            ->count();
        $maxCapacity = (int) ($event->capacity ?? 0);
        if ($maxCapacity > 0 && $holdingSeats >= $maxCapacity) {
            return back()->with('error', 'This session is full.');
        }

        $isFreeSession = strtolower(trim((string) ($event->admission_type ?? ''))) === 'free';
        $absenceYear = (int) now()->year;
        if ($isFreeSession && member_blocked_from_free_sessions($user->id, $absenceYear)) {
            return back()->with('error', free_session_absence_block_message(
                $absenceYear,
                member_absent_count_for_year($user->id, $absenceYear)
            ));
        }

        $payment_status = 'free';
        $payment_method = null;
        $amount = null;
        $currency = null;
        $charge = null;
        $refType = normalize_event_session_type($event->session_type ?? null) ?: $event->create_type;
        $bookingRef = bookingRefNumber($refType, $event->content_serial, $event->admission_type);
        $eventRef = $event->generate_code;

        if($request->admission_type === 'paid'){

            $amount = (float) $request->payment_amount;

            $currency = $request->currency ?: '£';
            $currencyCode = getCurrencyCode($currency);

            Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

            $charge = Stripe\Charge::create ([
                "amount" => (int) ($amount * 100),
                "currency" => $currencyCode,
                "source" => $request->stripeToken,
                "description" => "{$eventRef}, Booking Ref. {$bookingRef}"
            ]);

            $payment_status = 'paid';
            $payment_method = 'card';
        } 
        
        $paymentDetails = $this->finalizeBooking(
            $request, $event, $user, $now, $payment_status, $payment_method,
            $amount, $currency, $charge->id ?? null, $request->cardholder_name ?? null, $bookingRef
        );

        $this->sendBookingConfirmation($paymentDetails, $event, $user, $now, $amount, $payment_status, $payment_method, $currency);

        return redirect()->route('cafe-my-booking')
            ->with('success', 'Successfully your seat has been reserved.'); 

    }

    /**
     * Pay for a seat reservation from the member's Café Wallet.
     * Debits the wallet ledger and creates the booking atomically.
     */
    public function walletPost(Request $request)
    {
        $user = Auth::guard('researchcafe')->user();
        $now = now();

        $data = $request->validate([
            'event_id' => ['required', 'integer', 'min:1'],
            'qty' => ['required', 'integer', 'min:1'],
            'agree' => ['accepted'],
            'phone' => ['nullable', 'string', 'max:50'],
            'study_field' => ['nullable', 'string', 'max:255'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ]);

        $event = Event::with(['hostMember', 'hostCompany'])->find($data['event_id']);
        if (!$event) {
            return response()->json(['msg' => 'Session not found.'], 404);
        }

        if (is_event_registration_closed($event)) {
            return response()->json(['msg' => 'Registration has closed for this session.'], 422);
        }

        if (strtolower(trim((string) ($event->admission_type ?? ''))) !== 'paid') {
            return response()->json(['msg' => 'Wallet payment is only available for paid sessions.'], 422);
        }

        if ((int) $user->has_cafe_wallet_access !== 1) {
            return response()->json(['msg' => 'Café Wallet access is disabled for your account.'], 422);
        }

        $qty = (int) $data['qty'];
        if (trim((string) ($data['study_field'] ?? '')) === '') {
            return response()->json(['msg' => 'Please enter your field of study.'], 422);
        }
        if (($event->session_format ?? '') !== 'online' && trim((string) ($data['phone'] ?? '')) === '') {
            return response()->json(['msg' => 'Please enter your phone number.'], 422);
        }
        $maxReservation = (int) ($event->max_reservation ?? 0);
        if ($maxReservation > 0 && $qty > $maxReservation) {
            return response()->json(['msg' => 'You can book up to ' . $maxReservation . ' seats per registration.'], 422);
        }

        $wallet = CafeWallet::where('member_id', $user->id)->first();
        if (!$wallet) {
            return response()->json(['msg' => 'You do not have an activated Café Wallet yet.'], 422);
        }
        if ($wallet->status !== 'active') {
            return response()->json(['msg' => 'Your Café Wallet is not active and cannot be used.'], 422);
        }

        $currency = $event->admission_currency ?? '£';
        if (getCurrencyCode($currency) !== 'gbp' || strtoupper((string) $wallet->currency) !== 'GBP') {
            return response()->json(['msg' => 'This session cannot be paid with your Café Wallet (currency mismatch).'], 422);
        }

        $unitAmount = round((float) ($event->admission_amount ?? 0), 2);
        $total = round($unitAmount * $qty, 2);
        if ($total <= 0) {
            return response()->json(['msg' => 'This session has no payable amount.'], 422);
        }
        $amount = number_format($total, 2, '.', '');

        try {
            $result = DB::transaction(function () use ($request, $data, $event, $user, $now, $qty, $amount, $currency, $wallet) {
                // Serialize per-member wallet bookings so a double submit cannot book twice.
                \App\Models\ResearchCafe::whereKey($user->id)->lockForUpdate()->first();

                $alreadyReserved = SeatReservationMembership::where('event_id', $event->id)
                    ->where('member_id', $user->id)
                    ->exists();
                if ($alreadyReserved) {
                    throw new \RuntimeException('You already have a reservation for this session.');
                }

                $holdingSeats = SeatReservationMembership::holdingSeat()
                    ->where('event_id', $event->id)
                    ->count();
                $maxCapacity = (int) ($event->capacity ?? 0);
                if ($maxCapacity > 0 && ($holdingSeats + $qty) > $maxCapacity) {
                    throw new \RuntimeException('Not enough seats left for this session.');
                }

                $refType = normalize_event_session_type($event->session_type ?? null) ?: $event->create_type;
                $bookingRef = bookingRefNumber($refType, $event->content_serial, $event->admission_type);

                // Create the booking first so the ledger row can point at it by id.
                $paymentDetails = $this->finalizeBooking(
                    $request, $event, $user, $now, 'paid', 'wallet',
                    $amount, $currency, null, null, $bookingRef
                );

                $debit = app(CafeWalletService::class)->debit(
                    $wallet->id,
                    $amount,
                    'Seat booking · ' . $event->title,
                    null,
                    [
                        'source_type' => 'seat_booking',
                        'source_id' => $paymentDetails->id,
                        'external_reference' => $bookingRef,
                        'metadata' => [
                            'event_id' => $event->id,
                            'event_title' => $event->title,
                            'qty' => $qty,
                        ],
                        'idempotency_key' => $data['idempotency_key'] ?? null,
                        'note' => $qty . ' ' . ($qty === 1 ? 'Seat' : 'Seats') . ' · ' . $bookingRef,
                    ]
                );

                $paymentDetails->transaction_id = $debit->transaction_ref;
                $paymentDetails->save();

                return [
                    'booking' => $paymentDetails,
                    'wallet' => $wallet->fresh(),
                ];
            });
        } catch (\InvalidArgumentException | \RuntimeException $e) {
            return response()->json(['msg' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['msg' => 'Wallet payment could not be completed.'], 500);
        }

        $this->sendBookingConfirmation(
            $result['booking'], $event, $user, $now, $amount, 'paid', 'wallet', $currency
        );

        return response()->json([
            'msg' => 'Payment of £' . $amount . ' confirmed via RC Wallet.',
            'balance' => $result['wallet']->balance,
            'held_balance' => $result['wallet']->held_balance,
            'transaction_ref' => $result['booking']->transaction_id,
            'booking_ref' => $result['booking']->ref_no,
            'redirect' => route('cafe.wallet'),
        ]);
    }

    /**
     * Top up the member's Café Wallet by card.
     * The card is tokenised in the browser with Stripe Elements (same flow as
     * reserve-a-seat); only the token is posted here, then charged and credited
     * to the wallet ledger.
     */
    public function walletTopupPost(Request $request)
    {
        $user = Auth::guard('researchcafe')->user();

        if ((int) ($user->has_cafe_wallet_access ?? 0) !== 1) {
            return response()->json(['msg' => 'Café Wallet access is disabled for your account.'], 422);
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:5', 'max:500'],
            'stripeToken' => ['required', 'string', 'max:255'],
        ]);

        $wallet = CafeWallet::where('member_id', $user->id)->first();
        if (!$wallet) {
            return response()->json(['msg' => 'You do not have an activated Café Wallet yet.'], 422);
        }
        if ($wallet->status !== 'active') {
            return response()->json(['msg' => 'Your Café Wallet is not active and cannot be topped up.'], 422);
        }
        if (!(bool) $wallet->allow_card_topups) {
            return response()->json(['msg' => 'Card top-ups are disabled for your wallet.'], 422);
        }
        if (strtoupper((string) $wallet->currency) !== 'GBP') {
            return response()->json(['msg' => 'Card top-ups are only available for GBP wallets.'], 422);
        }

        $amount = round((float) $data['amount'], 2);
        $minor = (int) round($amount * 100);

        try {
            Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $idempotencyKey = trim((string) $request->header('X-Idempotency-Key', ''));
            $chargeOptions = $idempotencyKey !== ''
                ? ['idempotency_key' => substr('wallet-topup-' . $wallet->id . '-' . $idempotencyKey, 0, 255)]
                : [];

            $charge = Stripe\Charge::create([
                'amount' => $minor,
                'currency' => 'gbp',
                'source' => $data['stripeToken'],
                'description' => 'Café Wallet top-up ' . $wallet->wallet_number,
                'metadata' => [
                    'type' => 'wallet_topup',
                    'wallet_id' => $wallet->id,
                    'member_id' => $user->id,
                ],
            ], $chargeOptions);
        } catch (Stripe\Exception\CardException $e) {
            $message = $e->getError()->message ?? 'Your card was declined.';

            return response()->json(['msg' => $message], 422);
        } catch (\Throwable $e) {
            \Log::error('Wallet top-up charge failed', [
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['msg' => 'Card payment could not be processed. Please try again.'], 422);
        }

        $last4 = $charge->source->last4 ?? ($charge->payment_method_details->card->last4 ?? null);
        $brand = $charge->source->brand ?? ($charge->payment_method_details->card->brand ?? null);

        try {
            $transaction = app(CafeWalletService::class)->memberTopUp($wallet->id, $amount, 'Wallet top-up', [
                'source_type' => 'card',
                'external_reference' => $charge->id,
                'idempotency_key' => $charge->id,
                'metadata' => [
                    'last4' => $last4,
                    'card_brand' => $brand,
                    'charge_id' => $charge->id,
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Wallet top-up charged but ledger credit failed', [
                'wallet_id' => $wallet->id,
                'charge_id' => $charge->id,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'msg' => 'Payment succeeded but the wallet credit failed. Please contact support and quote ' . $charge->id . '.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'msg' => 'Wallet topped up successfully.',
            'balance' => $transaction->balance_after,
            'transaction_ref' => $transaction->transaction_ref,
        ]);
    }

    /**
     * Create the seat reservation row and update the member's phone / study field.
     */
    private function finalizeBooking(
        Request $request,
        Event $event,
        $user,
        $now,
        string $paymentStatus,
        ?string $paymentMethod,
        $amount,
        $currency,
        ?string $transactionId,
        ?string $cardHolderName,
        string $bookingRef
    ): SeatReservationMembership {
        $paymentDetails = new SeatReservationMembership;
        $paymentDetails->member_id = $user->id;
        $paymentDetails->event_id = $event->id;
        $paymentDetails->ref_no = $bookingRef;
        $paymentDetails->card_holder_name = $cardHolderName;
        $paymentDetails->quantity = $request->qty;
        $paymentDetails->currency = $currency;
        $paymentDetails->total_amount = $amount;
        $paymentDetails->paid_amount = $amount;
        $paymentDetails->payment_status = $paymentStatus;
        $paymentDetails->transaction_id = $transactionId;
        $paymentDetails->payment_method = $paymentMethod;
        $paymentDetails->reserved_at = $now;
        $paymentDetails->save();

        $user->phone = $request->phone;
        $user->study_field = $request->study_field;
        $user->save();

        return $paymentDetails;
    }

    /**
     * Send the booking confirmation email for a completed booking.
     */
    private function sendBookingConfirmation(
        SeatReservationMembership $paymentDetails,
        Event $event,
        $user,
        $now,
        $amount,
        string $payment_status,
        ?string $payment_method,
        $currency
    ): void {
        // Booking confirmation email
        // Colors match cai.css / session-type badges across the app
        $typeMap = [
            'event' => [
                'label' => 'Event',
                'bg' => '#eaeaf9',
                'color' => '#5b5bd6',
                'role' => 'Host',
            ],
            'workshop' => [
                'label' => 'Workshop',
                'bg' => '#e4f7ee',
                'color' => '#2e9e61',
                'role' => 'Tutor',
            ],
            'course' => [
                'label' => 'Course',
                'bg' => '#fdecea',
                'color' => '#c43e0e',
                'role' => 'Instructor',
            ],
        ];
        $sessionTypeMap = [
            Event::SESSION_TYPE_ESPRESSO => [
                'label' => 'Espresso Session',
                'bg' => '#d1e8ff',
                'color' => '#0377e9',
                'role' => 'Speaker',
            ],
            Event::SESSION_TYPE_DOUBLE_SHOT => [
                'label' => 'Double Shot',
                'bg' => '#fff1cf',
                'color' => '#8d6400',
                'role' => 'Speaker',
            ],
            Event::SESSION_TYPE_CAFE_TALK => [
                'label' => 'Café Talk',
                'bg' => '#e0e4e4',
                'color' => '#006a6a',
                'role' => 'Speaker',
            ],
        ];
        $sessionType = normalize_event_session_type($event->session_type ?? null);
        $typeMeta = $sessionTypeMap[$sessionType]
            ?? ($typeMap[$event->create_type] ?? $typeMap['event']);

        $start = event_session_start($event);
        $end = event_session_end($event);
        $memberTz = local_tz($user);
        $startLocal = $start ? $start->copy()->setTimezone($memberTz) : null;
        $endLocal = $end ? $end->copy()->setTimezone($memberTz) : null;

        $totalMinutes = ($start && $end) ? abs($start->diffInMinutes($end)) : 0;
        $hours = intdiv($totalMinutes, 60);
        $mins = $totalMinutes % 60;

        $durationParts = [];
        if ($hours > 0) {
            $durationParts[] = $hours . ' ' . ($hours === 1 ? 'hr' : 'hrs');
        }
        if ($mins > 0) {
            $durationParts[] = $mins . ' min';
        }
        $durationText = implode(' ', $durationParts);

        $timeText = ($startLocal && $endLocal)
            ? ($startLocal->format('h:i A') . ' – ' . $endLocal->format('h:i A'))
            : '';
        if ($durationText !== '') {
            $timeText .= ($timeText !== '' ? ' ' : '') . '(' . $durationText . ')';
        }

        if ($event->host_member_id && $event->hostMember) {
            $hostName = trim(($event->hostMember->first_name ?? '') . ' ' . ($event->hostMember->last_name ?? ''));
            $hostMetaParts = array_filter([
                $event->hostMember->designation ?? null,
                $event->hostMember->university ?? null,
            ]);
            $hostMeta = implode(', ', $hostMetaParts);
        } elseif ($event->host_company_id && $event->hostCompany) {
            $hostName = $event->hostCompany->name ?? '';
            $hostMeta = '';
        } else {
            $hostName = $event->event_by ?: 'Research Café';
            $hostMeta = '';
        }

        $qty = max(1, (int) $paymentDetails->quantity);
        $isFree = $payment_status === 'free' || empty($amount);
        $amountDisplay = $isFree
            ? 'Free'
            : trim(($currency ? getCurrencySymbol($currency) . ' ' : '') . number_format((float) $amount, 2));

        $paidVia = $isFree
            ? 'Free'
            : ($payment_method === 'card' ? 'Card' : ($payment_method === 'wallet' ? 'Wallet' : ($payment_method ?: 'N/A')));

        $mailData = [
            'name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
            'booking_ref' => $paymentDetails->ref_no,
            'type_label' => $typeMeta['label'],
            'type_bg' => $typeMeta['bg'],
            'type_color' => $typeMeta['color'],
            'title' => $event->title,
            'date' => $start ? $start->format('l, d M Y') : '',
            'time' => $timeText,
            'format' => $event->session_format === 'online' ? 'Online' : 'In Person',
            'role_label' => $typeMeta['role'],
            'host_name' => $hostName,
            'host_meta' => $hostMeta,
            'seat_qty' => $qty,
            'seat_amount' => $amountDisplay,
            'booked_on' => Carbon::parse($now)->format('d M Y, g:i A'),
            'total_paid' => $amountDisplay,
            'paid_via' => $paidVia,
            'booking_url' => route('cafe-my-booking'),
        ];

        $user_mail = $user->email;
        $from = 'notification@researchadmission.com';

        try {
            Mail::send('email.booking_confirmation_email', $mailData, function ($message) use ($user_mail, $from, $paymentDetails) {
                $message->from($from);
                $message->to($user_mail)->subject('Booking confirmation - ' . $paymentDetails->ref_no);
            });
        } catch (\Throwable $e) {
            \Log::error('Booking confirmation email failed: ' . $e->getMessage());
        }
    }
}
