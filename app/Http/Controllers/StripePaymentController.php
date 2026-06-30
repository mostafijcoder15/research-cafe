<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeatReservationMembership;
use App\Models\Event;
use Session;
use Stripe;
use Auth;

class StripePaymentController extends Controller
{

    public function stripePost(Request $request){ 
 
        $user = Auth::guard('researchcafe')->user();
        $now = now(); 

        $payment_status = 'free';
        $payment_method = null;
        $amount = null;
        $currency = null;
        $charge = null;

        if($request->admission_type === 'paid'){

            $amount = (float) $request->payment_amount;

            $currency = getCurrencyCode($request->currency); 

            Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

            $charge = Stripe\Charge::create ([
                "amount" => (int) ($amount * 100),
                "currency" => $currency,
                "source" => $request->stripeToken,
                "description" => "Reserve a seat"
            ]);

            $payment_status = 'paid';
            $payment_method = 'card';
        } 
        
        $event = Event::find($request->event_id);

        $paymentDetails = new SeatReservationMembership;
        $paymentDetails->member_id = $user->id;
        $paymentDetails->event_id = $request->event_id;
        $paymentDetails->ref_no = bookingRefNumber($event->create_type, $user->current_level, $event->admission_type);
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

        return redirect()->route('cafe-my-booking')
            ->with('success', 'Successfully your seat has been reserved.'); 

    }
}
