<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    // Each grade connects exactly one exam with one enrolled student.
    // The grades migration adds UNIQUE(exam_id, student_id).
    protected $fillable = ['exam_id', 'student_id', 'grade', 'recorded_date'];

    protected $casts = [
        'grade' => 'decimal:2',
        'recorded_date' => 'date',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
