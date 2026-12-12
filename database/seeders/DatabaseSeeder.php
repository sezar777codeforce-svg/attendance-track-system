<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. البيانات الأساسية (مستخدمين، أقسام، مواد، طلاب)
        $this->call([
            UserSeeder::class,
            CourseDataSeeder::class,
            StudentAndSectionSeeder::class,
            RichDataSeeder::class,
        ]);

        // 2. إنشاء حسابات دخول لكل الطلاب (لأن الـ Seeders تتجاوز الكنترولر)
        Student::all()->each(function (Student $student) {
            User::firstOrCreate(['email' => $student->university_id], [
                'name' => $student->full_name,
                'phone' => $student->phone,
                'role' => 'طالب',
                'status' => $student->status === 'active' ? 'نشط' : 'معطل',
                'password' => 'password123',
            ]);
        });

        // 3. المحاضرات والحضور والامتحانات
        $this->call([
            LectureAndAttendanceSeeder::class,
            ExamDataSeeder::class,
        ]);

        // 4. الحسابات الإضافية (مدراء وموظفو الكتل الخمس)
        $this->call([
            AdditionalUsersSeeder::class,
        ]);

        // 5. الطلاب الإضافيون (لاختبار الحضور في Section C)
        $this->call([
            TestLectureStudentsSeeder::class,
        ]);
    }
}