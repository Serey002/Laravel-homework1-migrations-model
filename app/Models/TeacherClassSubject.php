<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherClassSubject extends Model
{
    protected $fillable = [
        'subject_id',
        'classroom_id',
        'teacher_id'
    ];

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function subject() {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function classroom() {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }
}
