<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Course;
use App\Models\User;

class CourseDataSeeder extends Seeder
{
    public function run(): void
    {
        // 4 أقسام
        $dep1 = Department::create(['department_name' => 'Information Engineering']);
        $dep2 = Department::create(['department_name' => 'Communication Engineering']);
        $dep3 = Department::create(['department_name' => 'Artificial Intelligence Engineering']);
        $dep4 = Department::create(['department_name' => 'Cybersecurity Engineering']);
        
        // 3 فصول دراسية (أول، ثاني، صيفي)
        $sem1 = Semester::create(['semester_name' => 'First Semester 2026', 'start_date' => '2026-09-01', 'end_date' => '2027-01-15']);
        $sem2 = Semester::create(['semester_name' => 'Second Semester 2027', 'start_date' => '2027-02-01', 'end_date' => '2027-06-15']);
        // إضافة الفصل الصيفي
        $sem3 = Semester::create(['semester_name' => 'Summer Semester 2027', 'start_date' => '2027-07-01', 'end_date' => '2027-08-31']);

        $instructor = User::where('role', 'مدرس')->first() ?? User::first();

        // 5 مواد
        Course::create(['course_name' => 'Web Programming 2', 'course_code' => 'WP201', 'credit_hours' => 3, 'department_id' => $dep1->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        Course::create(['course_name' => 'Database Systems', 'course_code' => 'DB101', 'credit_hours' => 3, 'department_id' => $dep1->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        Course::create(['course_name' => 'Computer Networks', 'course_code' => 'CN202', 'credit_hours' => 4, 'department_id' => $dep2->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        Course::create(['course_name' => 'Software Engineering', 'course_code' => 'SE301', 'credit_hours' => 3, 'department_id' => $dep1->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem2->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        Course::create(['course_name' => 'Artificial Intelligence', 'course_code' => 'AI401', 'credit_hours' => 3, 'department_id' => $dep3->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem2->id, 'academic_year' => '2026-2027', 'status' => 'inactive']);
    }
}