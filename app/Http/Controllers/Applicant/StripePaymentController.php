<?php

namespace App\Http\Controllers\Applicant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPaymentDetail;
use Session;
use Stripe;
use Auth;

class StripePaymentController extends Controller
{
    public function stripe(){
        return view('applicant.stripe');
    }

    public function stripePost(Request $request){

        $user = Auth::user();

        $amount = $request->payment_amount;


        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $charge = Stripe\Charge::create ([
            "amount" => $amount * 100,
            "currency" => "usd",
            "source" => $request->stripeToken,
            "description" => "Premium Apply Fee"
        ]);

        $paymentDetails = new SubscriptionPaymentDetail;
        $paymentDetails->user_id = $user->id;
        $paymentDetails->cardholder_name = $request->cardholder_name;
        $paymentDetails->payment_amount = $amount;
        $paymentDetails->payment_date = now();
        $paymentDetails->stripe_payment_id = $charge->id ;
        $paymentDetails->save();

        $user->subscription_payment_status = 1;
        $user->last_subscription_date = now();
        $user->save();

        Session::flash('success', 'Payment successful!');

        return back();

    }
}
