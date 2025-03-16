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
        'mark',
        'semester',

    ];
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Получить предмет, к которому относится оценка.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
