<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'profile',
        'last_name',
        'first_name',
        'gender',
        'email',
        'password',
        'province',
        'generation_id'
    ];

    protected $hidden = [
        'password'
    ];

    public function generation(){
        return $this->belongsTo(Generation::class, 'generation_id');
    }

    public function classrooms(){
        return $this->belongsToMany(Classroom::class, 'student_classes', 'student_id', 'classroom_id');
    }
}
