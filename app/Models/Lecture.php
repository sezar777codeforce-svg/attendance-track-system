<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    /*
    |--------------------------------------------------------------------------
    | [DEVELOPMENT PROGRESS] - Phase 1: Mock Data (Previous Implementation)
    |--------------------------------------------------------------------------
    | Before creating the database migrations, this array simulated the lectures 
    | table to help build and test the frontend views quickly.
    | It was later replaced by Eloquent (Lecture::all(), Lecture::create()) in Phase 2.
    |
    | private $mockLectures = [
    |     ['id' => 1, 'title' => 'Introduction to Web', 'lecture_date' => '2026-10-01', 'duration' => 90, 'section_id' => 1],
    |     ['id' => 2, 'title' => 'HTML & CSS Basics', 'lecture_date' => '2026-10-08', 'duration' => 90, 'section_id' => 1],
    |     ['id' => 3, 'title' => 'JavaScript Fundamentals', 'lecture_date' => '2026-10-15', 'duration' => 120, 'section_id' => 1],
    |     ['id' => 4, 'title' => 'PHP & Laravel Intro', 'lecture_date' => '2026-10-22', 'duration' => 90, 'section_id' => 1],
    |     ['id' => 5, 'title' => 'Database Design', 'lecture_date' => '2026-10-29', 'duration' => 90, 'section_id' => 1],
    | ];
    */

    protected $fillable = [
        'title', 'lecture_date', 'lecture_time', 'duration', 
        'section_id', 'course_id', 'instructor_id'
    ];

    protected $casts = [
        'lecture_date' => 'date',
    ];

    // Relationships
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}