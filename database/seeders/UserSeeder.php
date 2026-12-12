<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'phone' => '0912345678', 'role' => 'مدير النظام', 'status' => 'نشط'],
            ['name' => 'Sara Ali', 'email' => 'sara@example.com', 'phone' => '0923456789', 'role' => 'شؤون الطلاب', 'status' => 'نشط'],
            ['name' => 'Mohamed Khaled', 'email' => 'mohamed@example.com', 'phone' => '0934567890', 'role' => 'مدرس', 'status' => 'معطل'],
            ['name' => 'Laila Hassan', 'email' => 'laila@example.com', 'phone' => '0945678901', 'role' => 'شؤون الامتحانات', 'status' => 'نشط'],
            ['name' => 'Omar Youssef', 'email' => 'omar@example.com', 'phone' => '0956789012', 'role' => 'طالب', 'status' => 'نشط'],
            ['name' => 'Nour Saleh', 'email' => 'nour.s@example.com', 'phone' => '0967890123', 'role' => 'مدرس', 'status' => 'نشط'],
            ['name' => 'Hana Fares', 'email' => 'hana@example.com', 'phone' => '0978901234', 'role' => 'شؤون الطلاب', 'status' => 'معطل'],
            ['name' => 'Bassel Kamal', 'email' => 'bassel@example.com', 'phone' => '0989012345', 'role' => 'شؤون الامتحانات', 'status' => 'نشط'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'role' => $data['role'],
                    'status' => $data['status'],
                    'password' => 'password123', // سيتم تشفيرها تلقائياً بسبب $casts في الموديل
                ]
            );
        }
    }
}