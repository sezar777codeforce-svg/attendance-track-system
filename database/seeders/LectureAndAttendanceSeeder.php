<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lecture;
use App\Models\Attendance;
use App\Models\Section;
use App\Models\AttendanceStatus;
use Carbon\Carbon;

class LectureAndAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insert Attendance Statuses (using firstOrCreate to avoid duplicates)
        AttendanceStatus::firstOrCreate(['status_name' => 'حاضر']);
        AttendanceStatus::firstOrCreate(['status_name' => 'غائب']);
        AttendanceStatus::firstOrCreate(['status_name' => 'متأخر']);
        AttendanceStatus::firstOrCreate(['status_name' => 'معذور']);

        // 2. Get the first Section available
        $section = Section::first();
        if (!$section) {
            return; // Cannot create lectures without a section
        }

        // 3. Insert 5 Lectures
        $lecturesData = [
            ['title' => 'Introduction to Web', 'lecture_date' => '2026-10-01', 'lecture_time' => '09:00', 'duration' => 90],
            ['title' => 'HTML & CSS Basics', 'lecture_date' => '2026-10-08', 'lecture_time' => '09:00', 'duration' => 90],
            ['title' => 'JavaScript Fundamentals', 'lecture_date' => '2026-10-15', 'lecture_time' => '10:00', 'duration' => 120],
            ['title' => 'PHP & Laravel Intro', 'lecture_date' => '2026-10-22', 'lecture_time' => '09:00', 'duration' => 90],
            ['title' => 'Database Design', 'lecture_date' => '2026-10-29', 'lecture_time' => '09:00', 'duration' => 90],
        ];

        foreach ($lecturesData as $lec) {
            $lecture = Lecture::updateOrCreate(
                ['title' => $lec['title'], 'section_id' => $section->id], // Search criteria
                [
                    'lecture_date' => $lec['lecture_date'],
                    'lecture_time' => $lec['lecture_time'],
                    'duration' => $lec['duration'],
                    'course_id' => $section->course_id,
                    'instructor_id' => $section->instructor_id,
                ]
            );

            // 4. Insert Attendance records for students in this section
            $students = $section->students; 
            foreach ($students as $index => $student) {
                $status = $index % 2 == 0 ? 'present' : 'absent';
                
                Attendance::updateOrCreate(
                    ['lecture_id' => $lecture->id, 'student_id' => $student->id],
                    ['status' => $status, 'recorded_at' => Carbon::now()]
                );
            }
        }
    }
}