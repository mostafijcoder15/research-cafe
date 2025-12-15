<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentReference extends Model
{
    protected $table = 'payment_references';

    public $fillable =['user_id','payment_refe_no'];
}
