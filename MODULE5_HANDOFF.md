# AttendanceTrack — Module 5 handoff (الامتحانات والدرجات)

This project contains teammates' modules 1–3 plus **the commented Module 5**.
**Module 4 (lectures/attendance) is not included and must be supplied by its teammate.**
Nothing in Module 5 requires Windows: Laravel runs on macOS and Windows from identical PHP/Blade files.

## What is implemented

- 3 database tables/migrations: `exam_types`, `exams`, `grades`, with real FKs and unique `(exam_id, student_id)`.
- `Exam`, `Grade`, `ExamType` models and relations to existing `Section`, `Course`, `Student`.
- `ExamController`: list, Ajax search/filters, create, show, edit, update, manager-only delete, manager final-report HTML and Excel-friendly CSV export.
- `GradeController`: roster by section, bulk mark recording, mark updates without duplicates, manager-only delete.
- `ExamTypeController`: manager-only management of types.
- Validation: max grade 10–100, min grade less than max, student mark 0–max, enrollment check, no duplicate marks, no exam deletion while grades exist.
- Permission checks match current Arabic role values (`مدير النظام` and `شؤون الامتحانات`). Employees from `شؤون الطلاب` and students/teachers cannot modify exams.
- All new Views use `@extends('layouts.app')` and `@section('content')`; Ajax uses existing jQuery.
- Student dashboard now displays **that student's own grades** using the original `users.email = students.university_id` login convention.
- DatabaseSeeder updated: runs teammates' existing seeders, creates demo login accounts for seeded students, then creates 5 exam records and 5 grade records. Controllers and seeder retain comments explaining earlier mock data.
- PHPUnit feature tests added in `tests/Feature/ExamModuleTest.php`.

## Windows quick start (fresh/demo database)

1. Install **PHP 8.4.1 or newer** (the uploaded composer.lock dependencies require it), Composer and a local MySQL server (XAMPP is fine if its PHP version is new enough). Start MySQL. The Laravel dev server does *not* need Apache. Check `php -v` and `php -m` (look for `pdo_mysql`) on Windows before running migrations.
2. Extract the project to e.g. `C:\Projects\AttendanceTrack` and open a terminal there. Run:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
```

3. Create MySQL database `attendance_track` (utf8mb4_unicode_ci) in phpMyAdmin. Set `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_track
DB_USERNAME=root
DB_PASSWORD=
```

4. **Only if you want to RESET/REBUILD the demo DB (deletes all data):**

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

5. Open `http://localhost:8000`. Credentials from existing `UserSeeder`:
    - Manager: `ahmed@example.com` / `password123`
    - Exam employee: `laila@example.com` / `password123`
    - Student: `U1001` / `password123`
    - For reference, `sara@example.com` is in **student affairs**, not exam affairs.

For an **existing team database, DO NOT use `migrate:fresh`**. Run instead:

```powershell
php artisan migrate
php artisan db:seed --class=ExamDataSeeder
php artisan serve
```

`ExamDataSeeder` needs at least one section with enrolled students; otherwise it seeds only exam types. Do not re-run the original teammates' `UserSeeder`, `CourseDataSeeder`, etc. on an already-populated DB: they use `create` with fixed unique values.

## Mac start (optional; not required for code submission)

```bash
brew install php composer mysql
brew services start mysql
cp .env.example .env
composer install
php artisan key:generate
# Create DB attendance_track in MySQL and update .env credentials, then:
php artisan migrate:fresh --seed   # fresh demo DB ONLY
php artisan serve
```

Your MySQL credentials may differ from XAMPP's root/no-password setup. These commands produce the SAME application files on either OS. Never send your personal `.env`, `vendor/`, or Mac `.DS_Store` files to teammates.

## Site navigation / walkthrough

1. Log in as manager or `شؤون الامتحانات`, click **الكتل البرمجية → إدارة الامتحانات والدرجات** or visit `/exams`.
2. View the seeded 5 exams. Search / select type, course, section, date — Ajax updates the table without page refresh.
3. Click **إضافة امتحان**, choose exam type and section. Course is derived from the chosen section automatically.
4. Click **رصد الدرجات**, enter values only for the students enrolled in that section, press **حفظ جميع الدرجات**. Re-saving updates, not duplicates.
5. As manager, `/exam-reports/final?section_id=1` shows a section-wide marks sheet and exports CSV for Excel.
6. As `U1001` student, visit dashboard: **درجاتي في الامتحانات** shows that student's entered marks (not everyone's).
7. Attempt to delete an exam with grades, enter a mark greater than the maximum, or submit an unenrolled student's ID: the server blocks these actions.

## Merge into teammates' latest working copy

Use the separate **AttendanceTrack_Module5_Commented_Patch.zip**: copy its paths into the TEAM'S current Laravel root, preserving folder layout. Let teammates know BEFORE overwriting the 8 shared PHP/Blade files: `routes/web.php`, `bootstrap/app.php`, `resources/views/layouts/app.blade.php`, `resources/views/welcome.blade.php`, `database/seeders/DatabaseSeeder.php`, plus `app/Models/Course.php`, `Section.php`, and `Student.php`. If teammates edited those since this ZIP was sent, merge those specific changes rather than replacing their new work. Other original shared models (`Course.php`, `Student.php`, `Section.php`) have only new `exams()` / `grades()` relationship methods.

Module 4 can be merged independently. Avoid making a second migration that creates the same `exams`, `grades`, or `exam_types` tables.

## Tests and SQL submission

After `composer install` on a system with a database driver (PHP `pdo_sqlite` for test SQLite, or configure the test suite for MySQL):

```powershell
php artisan test --filter=ExamModuleTest
```

**Final required SQL export**: after the app is actually running and populated in MySQL, use phpMyAdmin → `attendance_track` → **Export** → **Quick / SQL**. Include the exported `attendance_track.sql` in the final class submission ZIP. `database/sql/module5_mysql_reference.sql` is only a reference of Module 5's table structures, *not* a real export of all application data. Do NOT confuse it with the class submission's full SQL export.

## What was verified here

All PHP source files pass `php -l` syntax linting. Full Laravel integration tests and a live MySQL dump could **not** be run in this environment because the project did not include `vendor/` / Composer, and the PHP installation has no PDO database driver. The feature tests are provided for the team to run after dependencies and MySQL/SQLite have been installed.

## Professor's code-comments requirement (verified)

- `app/Http/Controllers/ExamController.php`: **five commented mock exam records** (Phase 1) plus inline explanations for CRUD, Ajax, validation and safe deletion.
- `app/Http/Controllers/GradeController.php`: **five commented mock grade records** (Phase 1) plus inline explanations for enrolment checking, maximum grade, `updateOrCreate` and `DB::transaction`.
- `database/seeders/ExamDataSeeder.php`: comments distinguishing fake demonstration arrays from **five real seeded exams and grades**.
- `routes/web.php`, Models and migrations: comments explaining authorization, Eloquent relationships, foreign keys and the unique grade constraint.
- `resources/views/exams/index.blade.php`: comment explaining jQuery Ajax search.
- A separate `MODULE5_DISCUSSION_GUIDE.md` walks through these comments and provides a short Arabic presentation script.

These comments do not change runtime behavior; they make the project explainable in the oral discussion.

## Important Codespaces caveat

If you made extra edits *inside GitHub Codespaces*, they are not automatically pulled into this ZIP. The prepared archive is based on the previous complete project ZIP and includes the verified Module 5 changes above. In particular, when teammates merge, check `bootstrap/app.php` and `.env` configuration separately; their Windows localhost setup should use its own `.env` rather than your Codespaces forwarding address.
