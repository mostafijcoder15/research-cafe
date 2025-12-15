<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchInterestDetail extends Model
{
    protected $guarded=['id']; 

    public $timestamps = FALSE; 

    public function researchInterest() {
        return $this->belongsTo(ResearchInterest::class, 'research_int_id');
    }
}
