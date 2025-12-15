<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyProjectDocumentRequirement extends Model
{
    protected $guard_name = 'admin';

    protected $fillable = [
        'project_id',
        'requirement_title',
        'requirement_type',
        'required_type',
        'document_status',
        'document_file_id',
        'remarks',
        'remarks_date',
    ];

}
