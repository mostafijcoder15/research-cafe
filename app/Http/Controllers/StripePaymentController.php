<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeatReservationMembership;
use App\Models\Event;
use Carbon\Carbon;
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
        
        $paymentDetails = new SeatReservationMembership;
        $paymentDetails->member_id = $user->id;
        $paymentDetails->event_id = $request->event_id;
        $paymentDetails->ref_no = $bookingRef;
        $paymentDetails->card_holder_name = $request->cardholder_name ?? null;
        $paymentDetails->quantity = $request->qty;
        $paymentDetails->currency = $currency;
        $paymentDetails->total_amount = $amount;
        $paymentDetails->paid_amount = $amount;
        $paymentDetails->payment_status = $payment_status;
        $paymentDetails->transaction_id = $charge->id ?? null;
        $paymentDetails->payment_method = $payment_method;
        $paymentDetails->reserved_at = $now;
        $paymentDetails->save();

        $user->phone = $request->phone;
        $user->study_field = $request->study_field; 
        $user->save();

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

        $qty = max(1, (int) $request->qty);
        $isFree = $payment_status === 'free' || empty($amount);
        $amountDisplay = $isFree
            ? 'Free'
            : trim(($currency ? getCurrencySymbol($currency) . ' ' : '') . number_format((float) $amount, 2));

        $paidVia = $isFree
            ? 'Free'
            : ($payment_method === 'card' ? 'Card' : ($payment_method ?: 'N/A'));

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

        return redirect()->route('cafe-my-booking')
            ->with('success', 'Successfully your seat has been reserved.'); 

    }
}
