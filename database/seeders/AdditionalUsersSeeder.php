<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdditionalUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Users Manager',      'email' => 'users.mgr@example.com',      'phone' => '0911111101', 'role' => 'مدير المستخدمين'],
            ['name' => 'Users Employee',     'email' => 'users.emp@example.com',      'phone' => '0911111102', 'role' => 'موظف المستخدمين'],
            ['name' => 'Courses Manager',    'email' => 'courses.mgr@example.com',    'phone' => '0911111103', 'role' => 'مدير المواد'],
            ['name' => 'Courses Employee',   'email' => 'courses.emp@example.com',    'phone' => '0911111104', 'role' => 'موظف المواد'],
            ['name' => 'Students Manager',   'email' => 'students.mgr@example.com',   'phone' => '0911111105', 'role' => 'مدير الطلاب'],
            ['name' => 'Students Employee',  'email' => 'students.emp@example.com',   'phone' => '0911111106', 'role' => 'موظف الطلاب'],
            ['name' => 'Lectures Manager',   'email' => 'lectures.mgr@example.com',   'phone' => '0911111107', 'role' => 'مدير المحاضرات'],
            ['name' => 'Lectures Employee',  'email' => 'lectures.emp@example.com',   'phone' => '0911111108', 'role' => 'موظف المحاضرات'],
            ['name' => 'Exams Manager',      'email' => 'exams.mgr@example.com',      'phone' => '0911111109', 'role' => 'مدير الامتحانات'],
            ['name' => 'Exams Employee',     'email' => 'exams.emp@example.com',      'phone' => '0911111110', 'role' => 'موظف الامتحانات'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'role' => $data['role'],
                    'status' => 'نشط',
                    'password' => Hash::make('password123'),
                ]
            );
        }
    }
}