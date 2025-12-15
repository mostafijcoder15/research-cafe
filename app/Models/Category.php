<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded=['id'];

    protected $table = 'categories';

     public function departments()
    {
        return $this->hasMany(Department::class, 'category_id', 'id');
    }
}
