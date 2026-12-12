<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Section;
use App\Models\Student;
use Carbon\Carbon;

class RichDataSeeder extends Seeder
{
    public function run(): void
    {
        $inst1 = User::create(['name' => 'Dr. Samer Ali', 'email' => 'samer@example.com', 'phone' => '0991111111', 'role' => 'مدرس', 'status' => 'نشط', 'password' => 'password123']);
        $inst2 = User::create(['name' => 'Prof. Rana Mahmoud', 'email' => 'rana@example.com', 'phone' => '0992222222', 'role' => 'مدرس', 'status' => 'نشط', 'password' => 'password123']);
        $inst3 = User::create(['name' => 'Dr. Fadi George', 'email' => 'fadi.geo@example.com', 'phone' => '0993333333', 'role' => 'مدرس', 'status' => 'نشط', 'password' => 'password123']);
        
        $dep1 = Department::where('department_name', 'Information Engineering')->first() ?? Department::first();
        $dep2 = Department::where('department_name', 'Communication Engineering')->first() ?? Department::first();
        $sem1 = Semester::first();
        
        $c1 = Course::create(['course_name' => 'Algorithms', 'course_code' => 'ALG301', 'credit_hours' => 3, 'department_id' => $dep1->id, 'instructor_id' => $inst1->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        $c2 = Course::create(['course_name' => 'Advanced Web Engineering', 'course_code' => 'WEB402', 'credit_hours' => 4, 'department_id' => $dep1->id, 'instructor_id' => $inst2->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        $c3 = Course::create(['course_name' => 'Operating Systems', 'course_code' => 'OS201', 'credit_hours' => 3, 'department_id' => $dep2->id, 'instructor_id' => $inst3->id, 'semester_id' => $sem1->id, 'academic_year' => '2026-2027', 'status' => 'active']);
        
        $algSec = Section::create(['section_name' => 'Section A', 'course_id' => $c1->id, 'instructor_id' => $inst1->id, 'semester_id' => $sem1->id, 'capacity' => 40]);
        $webSec = Section::create(['section_name' => 'Section A', 'course_id' => $c2->id, 'instructor_id' => $inst2->id, 'semester_id' => $sem1->id, 'capacity' => 30]);
        $osSec = Section::create(['section_name' => 'Section A', 'course_id' => $c3->id, 'instructor_id' => $inst3->id, 'semester_id' => $sem1->id, 'capacity' => 35]);

        $s1 = Student::create(['full_name' => 'Rami Nabil', 'university_id' => 'U2001', 'national_id' => '22345678901', 'birth_date' => '2003-01-15', 'phone' => '0981111111', 'email' => 'rami@example.com', 'department_id' => $dep1->id, 'academic_year' => '2', 'status' => 'active']);
        $s2 = Student::create(['full_name' => 'Dima Saleh', 'university_id' => 'U2002', 'national_id' => '22345678902', 'birth_date' => '2004-04-20', 'phone' => '0982222222', 'email' => 'dima@example.com', 'department_id' => $dep1->id, 'academic_year' => '1', 'status' => 'suspended']);
        $s3 = Student::create(['full_name' => 'Fadi Youssef', 'university_id' => 'U2003', 'national_id' => '22345678903', 'birth_date' => '2001-07-10', 'phone' => '0983333333', 'email' => 'fadiy@example.com', 'department_id' => $dep1->id, 'academic_year' => '4', 'status' => 'graduated']); // متخرج في السنة 4
        $s4 = Student::create(['full_name' => 'Maya Khalil', 'university_id' => 'U2004', 'national_id' => '22345678904', 'birth_date' => '2003-03-12', 'phone' => '0984444444', 'email' => 'maya@example.com', 'department_id' => $dep2->id, 'academic_year' => '2', 'status' => 'active']);
        $s5 = Student::create(['full_name' => 'Ziad Hassan', 'university_id' => 'U2005', 'national_id' => '22345678905', 'birth_date' => '2002-09-08', 'phone' => '0985555555', 'email' => 'ziad@example.com', 'department_id' => $dep1->id, 'academic_year' => '3', 'status' => 'active']);
        $s6 = Student::create(['full_name' => 'Sanaa Ali', 'university_id' => 'U2006', 'national_id' => '22345678906', 'birth_date' => '2000-11-22', 'phone' => '0986666666', 'email' => 'sanaa@example.com', 'department_id' => $dep2->id, 'academic_year' => '4', 'status' => 'graduated']); // متخرج في السنة 4
        $s7 = Student::create(['full_name' => 'Tarek Mahmoud', 'university_id' => 'U2007', 'national_id' => '22345678907', 'birth_date' => '2004-06-14', 'phone' => '0987777777', 'email' => 'tarek@example.com', 'department_id' => $dep1->id, 'academic_year' => '1', 'status' => 'suspended']);
        $s8 = Student::create(['full_name' => 'Rasha Fares', 'university_id' => 'U2008', 'national_id' => '22345678908', 'birth_date' => '2003-02-28', 'phone' => '0988888888', 'email' => 'rasha@example.com', 'department_id' => $dep1->id, 'academic_year' => '2', 'status' => 'active']);
        $s9 = Student::create(['full_name' => 'Hadi Sami', 'university_id' => 'U2009', 'national_id' => '22345678909', 'birth_date' => '2002-12-05', 'phone' => '0989999999', 'email' => 'hadi@example.com', 'department_id' => $dep2->id, 'academic_year' => '3', 'status' => 'active']);

        $algSec->students()->attach($s1->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $algSec->students()->attach($s4->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $algSec->students()->attach($s5->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $webSec->students()->attach($s2->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $webSec->students()->attach($s8->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $webSec->students()->attach($s9->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $osSec->students()->attach($s7->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $osSec->students()->attach($s3->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
        $osSec->students()->attach($s6->id, ['registration_date' => Carbon::now(), 'created_at' => Carbon::now()]);
    }
}