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
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'group_subject', 'group_id', 'subject_id');
    }

    // Отношение к студентам
    public function students()
    {
        return $this->hasMany(User::class, 'group_id');
    }
}
