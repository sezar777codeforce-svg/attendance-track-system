<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Section;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TestLectureStudentsSeeder extends Seeder
{
    public function run(): void
    {
        // البحث عن الشعبة C الخاصة بمادة Web Programming 2
        $section = Section::where('section_name', 'Section C')
            ->whereHas('course', function($q) {
                $q->where('course_code', 'WP201');
            })->first();

        if (!$section) {
            $this->command->error('لم يتم العثور على Section C لمادة Web Programming 2. تأكد من تشغيل Seeders السابقة أولاً.');
            return;
        }

        // إنشاء 5 طلاب جدد
        $studentsData = [
            ['name' => 'John Doe', 'uid' => 'STU001', 'nid' => '11111111111', 'phone' => '0911111111'],
            ['name' => 'Jane Smith', 'uid' => 'STU002', 'nid' => '22222222222', 'phone' => '0922222222'],
            ['name' => 'Mike Johnson', 'uid' => 'STU003', 'nid' => '33333333333', 'phone' => '0933333333'],
            ['name' => 'Emily Davis', 'uid' => 'STU004', 'nid' => '44444444444', 'phone' => '0944444444'],
            ['name' => 'David Wilson', 'uid' => 'STU005', 'nid' => '55555555555', 'phone' => '0955555555'],
        ];

        foreach ($studentsData as $data) {
            // 1. إنشاء حساب مستخدم للطالب (لتسجيل الدخول لاحقاً إن أردت)
            User::firstOrCreate(
                ['email' => $data['uid']], // نستخدم الرقم الجامعي كإيميل
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'phone' => $data['phone'],
                    'role' => 'طالب',
                    'status' => 'نشط',
                ]
            );

            // 2. إنشاء ملف الطالب
            $student = Student::firstOrCreate(
                ['university_id' => $data['uid']],
                [
                    'full_name' => $data['name'],
                    'national_id' => $data['nid'],
                    'birth_date' => '2002-01-01',
                    'phone' => $data['phone'],
                    'department_id' => $section->course->department_id,
                    'academic_year' => '1',
                    'status' => 'active',
                ]
            );

            // 3. تسجيل الطالب في الشعبة (Section C)
            // نستخدم syncWithoutDetaching لتجنب خطأ التكرار إذا كان مسجلاً مسبقاً
            $section->students()->syncWithoutDetaching([
                $student->id => [
                    'registration_date' => Carbon::now(),
                    'created_at' => Carbon::now()
                ]
            ]);
        }

        $this->command->info('تم إضافة 5 طلاب بنجاح إلى Section C وتسجيلهم فيها.');
    }
}