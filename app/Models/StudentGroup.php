<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentGroup extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'group_name',
        'course_number',
        'subjects',
        'after_9th_grade',

    ];
}
