<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeatReservation;
use Session;
use Stripe;
use Auth;

class StripePaymentController extends Controller
{

    public function stripePost(Request $request){ 
 
        $user = Auth::guard('researchcafe')->user();
        $now = now(); 
        $amount = (float) $request->payment_amount;

        $currency = getCurrencyCode($request->currency);

        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $charge = Stripe\Charge::create ([
            "amount" => (int) ($amount * 100),
            "currency" => $currency,
            "source" => $request->stripeToken,
            "description" => "Reserve a seat"
        ]);

        $paymentDetails = new SeatReservation;
        $paymentDetails->user_id = $user->id;
        $paymentDetails->event_id = $request->event_id;
        $paymentDetails->card_holder_name =$request->cardholder_name; 
        $paymentDetails->quantity  = $request->qty;
        $paymentDetails->currency  = $currency;
        $paymentDetails->total_amount  = $amount;
        $paymentDetails->paid_amount = $amount;
        $paymentDetails->payment_status = 'paid';
        $paymentDetails->transaction_id = $charge->id;
        $paymentDetails->payment_method = 'card'; // Card
        $paymentDetails->reserved_at = $now;
        $paymentDetails->save();

        $user->phone = $request->phone;
        $user->study_field = $request->study_field; 
        $user->save();

        Session::flash('success', 'Payment successful!');

        return back();

    }
}
