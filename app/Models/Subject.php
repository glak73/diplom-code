<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    public $timestamps = false;
    protected $hidden = [

    ];
    public function studentGroups()
    {
        return $this->belongsToMany(StudentGroup::class, 'group_subject', 'subject_id', 'group_id');
    }

    // Отношение к оценкам
    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    protected $casts = [
        'semesters' => 'json'
    ];
}
