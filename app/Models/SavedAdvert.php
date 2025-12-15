<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedAdvert extends Model
{
    protected $guarded=['id']; 

    protected $table = 'saved_adverts';

    protected $fillable =[
        'project_id',
        'student_id',
        'saved_status',
    ];

    public function project()
    {
        return $this->belongsTo(MyProject::class, 'project_id', 'id');
    }

}
