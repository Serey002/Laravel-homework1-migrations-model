<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentClass extends Model
{
    protected $fillable = ['classroom_id', 'student_id'];

    public function classroom(){
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function student(){
        return $this->belongsTo(Student::class, 'student_id');
    }
}
