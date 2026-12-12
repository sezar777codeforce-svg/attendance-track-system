<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    // Fields allowed in Exam::create()/update() after controller validation.
    protected $fillable = [
        'exam_type_id', 'exam_date', 'exam_time', 'duration',
        'max_grade', 'min_grade', 'section_id', 'course_id', 'room',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'duration' => 'integer',
        'max_grade' => 'decimal:2',
        'min_grade' => 'decimal:2',
    ];

    // Each exam belongs to one type, section and course, and has many grades.
    public function examType()
    {
        return $this->belongsTo(ExamType::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
