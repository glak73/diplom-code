<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $hidden = [

    ];
    protected $fillable = [
        'student_id',
        'subject_id',
        'mark'
    ];
}
