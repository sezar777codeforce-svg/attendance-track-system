<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Section;
use App\Models\Course;
use App\Models\User;
use App\Models\Semester;
use App\Models\Department;
use Carbon\Carbon;

class StudentAndSectionSeeder extends Seeder
{
    public function run(): void
    {
        $dep1 = Department::where('department_name', 'Information Engineering')->first() ?? Department::first();
        $dep2 = Department::where('department_name', 'Communication Engineering')->first() ?? Department::first();
        $sem1 = Semester::first();
        $sem2 = Semester::where('semester_name', 'Second Semester 2027')->first() ?? Semester::first();
        
        $wp = Course::where('course_code', 'WP201')->first();
        $db = Course::where('course_code', 'DB101')->first();
        $cn = Course::where('course_code', 'CN202')->first();
        $se = Course::where('course_code', 'SE301')->first();
        $ai = Course::where('course_code', 'AI401')->first();
        
        $instructor = User::where('role', 'مدرس')->first();

        // 9 طلاب يغطون جميع الحالات
        $s1 = Student::create(['full_name' => 'Ali Hassan', 'university_id' => 'U1001', 'national_id' => '12345678901', 'birth_date' => '2003-05-15', 'phone' => '0911111111', 'email' => 'ali@example.com', 'department_id' => $dep1->id, 'academic_year' => '2', 'status' => 'active']);
        $s2 = Student::create(['full_name' => 'Maryam Ahmed', 'university_id' => 'U1002', 'national_id' => '12345678902', 'birth_date' => '2004-08-20', 'phone' => '0922222222', 'email' => 'maryam@example.com', 'department_id' => $dep1->id, 'academic_year' => '1', 'status' => 'active']);
        $s3 = Student::create(['full_name' => 'Khaled Youssef', 'university_id' => 'U1003', 'national_id' => '12345678903', 'birth_date' => '2002-01-10', 'phone' => '0933333333', 'email' => 'khaled@example.com', 'department_id' => $dep1->id, 'academic_year' => '3', 'status' => 'suspended']);
        $s4 = Student::create(['full_name' => 'Nour Alhuda', 'university_id' => 'U1004', 'national_id' => '12345678904', 'birth_date' => '2003-11-25', 'phone' => '0944444444', 'email' => 'nour@example.com', 'department_id' => $dep1->id, 'academic_year' => '2', 'status' => 'active']);
        $s5 = Student::create(['full_name' => 'Omar Farouk', 'university_id' => 'U1005', 'national_id' => '12345678905', 'birth_date' => '2001-03-05', 'phone' => '0955555555', 'email' => 'omar@example.com', 'department_id' => $dep1->id, 'academic_year' => '4', 'status' => 'graduated']); // متخرج في السنة 4
        $s6 = Student::create(['full_name' => 'Yousef Ibrahim', 'university_id' => 'U1006', 'national_id' => '12345678906', 'birth_date' => '2003-01-15', 'phone' => '0966666666', 'email' => 'yousef@example.com', 'department_id' => $dep2->id, 'academic_year' => '2', 'status' => 'active']);
        $s7 = Student::create(['full_name' => 'Lina Samir', 'university_id' => 'U1007', 'national_id' => '12345678907', 'birth_date' => '2004-04-20', 'phone' => '0977777777', 'email' => 'lina@example.com', 'department_id' => $dep1->id, 'academic_year' => '1', 'status' => 'suspended']);
        $s8 = Student::create(['full_name' => 'Karim Maher', 'university_id' => 'U1008', 'national_id' => '12345678908', 'birth_date' => '2002-07-10', 'phone' => '0988888888', 'email' => 'karim@example.com', 'department_id' => $dep2->id, 'academic_year' => '4', 'status' => 'graduated']); // متخرج في السنة 4
        $s9 = Student::create(['full_name' => 'Hala Tarek', 'university_id' => 'U1009', 'national_id' => '12345678909', 'birth_date' => '2003-09-12', 'phone' => '0999999999', 'email' => 'hala@example.com', 'department_id' => $dep1->id, 'academic_year' => '4', 'status' => 'active']);

        // 7 شعب
        $wpSecA = Section::create(['section_name' => 'Section A', 'course_id' => $wp->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'capacity' => 30]);
        $wpSecB = Section::create(['section_name' => 'Section B', 'course_id' => $wp->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'capacity' => 25]);
        $wpSecC = Section::create(['section_name' => 'Section C', 'course_id' => $wp->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'capacity' => 3]);
        $dbSecA = Section::create(['section_name' => 'Section A', 'course_id' => $db->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'capacity' => 30]);
        $cnSecA = Section::create(['section_name' => 'Section A', 'course_id' => $cn->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem1->id, 'capacity' => 40]);
        $seSecA = Section::create(['section_name' => 'Section A', 'course_id' => $se->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem2->id, 'capacity' => 25]);
        $aiSecA = Section::create(['section_name' => 'Section A', 'course_id' => $ai->id, 'instructor_id' => $instructor->id, 'semester_id' => $sem2->id, 'capacity' => 20]);

        // تسجيلات متنوعة
        $wpSecA->students()->attach($s1->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $wpSecA->students()->attach($s2->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $wpSecB->students()->attach($s3->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $wpSecB->students()->attach($s4->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $dbSecA->students()->attach($s1->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $dbSecA->students()->attach($s5->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $cnSecA->students()->attach($s6->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $seSecA->students()->attach($s9->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        
        // اختبار السعة: شعبة C سعتها 3، سجلنا 2 (يتبقى 1 فقط)
        $wpSecC->students()->attach($s7->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $wpSecC->students()->attach($s8->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
    }
}