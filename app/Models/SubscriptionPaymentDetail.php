<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPaymentDetail extends Model
{
    protected $table = 'subscription_payment_details';

    public $fillable =['user_id','cardholder_name','payment_amount','payment_date','stripe_payment_id'];
}
