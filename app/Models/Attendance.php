<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    /*
    |--------------------------------------------------------------------------
    | [DEVELOPMENT PROGRESS] - Phase 1: Mock Data (Previous Implementation)
    |--------------------------------------------------------------------------
    | Before creating the database migrations, this array simulated the attendance 
    | records to help build and test the frontend views quickly.
    | It was later replaced by Eloquent (Attendance::all(), Attendance::create()) in Phase 2.
    |
    | private $mockAttendances = [
    |     ['id' => 1, 'lecture_id' => 1, 'student_id' => 1, 'status' => 'present'],
    |     ['id' => 2, 'lecture_id' => 1, 'student_id' => 2, 'status' => 'absent'],
    |     ['id' => 3, 'lecture_id' => 2, 'student_id' => 1, 'status' => 'late'],
    |     ['id' => 4, 'lecture_id' => 2, 'student_id' => 2, 'status' => 'excused'],
    |     ['id' => 5, 'lecture_id' => 3, 'student_id' => 1, 'status' => 'present'],
    | ];
    */

    // Explicitly define the table name to avoid pluralization error (attendances)
    protected $table = 'attendance';

    // The table doesn't have updated_at, only recorded_at
    public $timestamps = false;

    protected $fillable = [
        'lecture_id', 'student_id', 'status', 'notes', 'recorded_at'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    // Relationships
    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}