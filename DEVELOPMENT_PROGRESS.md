# Development Progress Log

Based on the doctor's request, this document outlines the evolution of the code from using Mock Data to a real Database.

## Phase 1: Mock Data (Initial Prototype)
In the early stages of the project, static arrays were used to simulate the database to accelerate frontend development (Views).

### 1. Authentication (AuthController)
```php
    // Initial mock data used before creating the database
    private $mockUsers = [
        [
            'id' => 1,
            'username' => 'manager',
            'password' => 'password123',
            'role' => 'manager',
            'department' => 'الكتلة الأولى: إدارة المستخدمين'
        ],
        [
            'id' => 2,
            'username' => 'employee',
            'password' => 'password123',
            'role' => 'employee',
            'department' => 'الكتلة الأولى: إدارة المستخدمين'
        ]
    ];