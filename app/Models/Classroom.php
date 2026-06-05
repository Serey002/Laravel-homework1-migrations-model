<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{

    protected $fillable = ['name', 'Description'];

    public function terms(){
        return $this->belongsToMany(Term::class, 'add_class_to_terms', 'classroom_id', 'term_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_classes', 'classroom_id', 'student_id');
    }

    public function teacherClassSubjects()
    {
        return $this->hasMany(TeacherClassSubject::class, 'classroom_id');
    }
}
