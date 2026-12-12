# Module 5 — explanation for class discussion (الكتلة الخامسة: الامتحانات والدرجات)

## What am I responsible for?

I built the part of the university Laravel application that lets exam-office staff create exams and record grades, lets managers manage exam types/deletions/reports, and lets students view **only their own** results. I did **not** build the login system or the existing user/course/student modules (1–3), and I did not build Module 4 (attendance).

## The big picture in 20 seconds

`Browser / Blade form` → `Route` → `Middleware role check` → `Controller (request validation + business logic)` → `Eloquent Model` → `Database table`. The response is another Blade page, an Ajax partial, or a CSV download.

- **Laravel**: PHP framework managing the request and database layer.
- **Blade**: HTML templates in `resources/views/`.
- **Eloquent**: Laravel ORM, letting PHP models read/write SQL rows.
- **Migration**: versioned code to create table structures.
- **Seeder**: inserts realistic demo rows into those tables.
- **Middleware**: checks whether the signed-in role can access a route.
- **Validation**: server rules that reject missing/invalid or unauthorized data.

## My tables (ERD)

| Table | Purpose | Important columns / rule |
|---|---|---|
| `exam_types` | Names like نصفي, نهائي, عملي, شفهي | `type_name` unique |
| `exams` | One scheduled exam for a section and course | `exam_type_id`, `exam_date`, `exam_time`, `duration`, `max_grade`, `min_grade`, `section_id`, `course_id`, `room` |
| `grades` | One student's mark in one exam | `exam_id`, `student_id`, `grade`, `recorded_date`; **UNIQUE(exam_id, student_id)** |

Relationships: `Exam belongsTo ExamType / Section / Course`, `Exam hasMany Grades`, `Grade belongsTo Exam / Student`, and `Student hasMany Grades`. The existing `sections` table has a many-to-many relationship with students via `student_section`. We **check** that the student belongs to the correct section before accepting the mark.

## Exact files in *my* module

### Brand-new files

- `app/Http/Controllers/ExamController.php` — exam CRUD + Ajax filters + final reports/CSV.
- `app/Http/Controllers/GradeController.php` — show roster; save, update and delete grades.
- `app/Http/Controllers/ExamTypeController.php` — manager-maintained exam type names.
- `app/Http/Middleware/EnsureExamStaff.php` — allow manager and exam-office staff only.
- `app/Models/Exam.php`, `Grade.php`, `ExamType.php` — `$fillable`, casts, relations.
- `database/migrations/2026_11_04_000001_create_exam_types_table.php`, `...000002_create_exams_table.php`, `...000003_create_grades_table.php` — the three new SQL tables.
- `database/seeders/ExamDataSeeder.php` — five realistic exams/grades and four types.
- `resources/views/exams/` (7 files including partials) — exam list, form, edit, details, report, Ajax table.
- `resources/views/grades/index.blade.php` — enter/save marks.
- `resources/views/exam_types/index.blade.php` — manage type names.
- `tests/Feature/ExamModuleTest.php` — server-side test cases.
- `database/sql/module5_mysql_reference.sql` — **reference only**, not the final project SQL dump.

### Existing shared files I changed (do not overwrite teammates' latest edits blindly)

- `routes/web.php` — new module routes and *my grades* query in dashboard.
- `bootstrap/app.php` — register `exam.staff` middleware alias.
- `resources/views/layouts/app.blade.php` — shared navigation links for module.
- `resources/views/welcome.blade.php` — students can read their own grades.
- `database/seeders/DatabaseSeeder.php` — invoke the existing seeders in correct order and seed Module 5.
- `app/Models/Course.php`, `Section.php`, `Student.php` — relationships with exams/grades.
- `.env.example` — template DB setup (not a private `.env`).

## What the professor asked about **comments / Mock Data**

Early coursework asked for arrays with **5 sample exams + 5 sample grades**, before database integration. In the finished project the controllers contain those arrays as **commented mock examples**, clearly marked **Phase 1**. They are not executed or treated as actual database rows. The **real** sample records are added by `ExamDataSeeder` (**Phase 2**) and can be edited in the UI. Show the professor the comments at the top of `ExamController`, inside `GradeController::store()`, and `ExamDataSeeder::run()`.

**Explain the difference**: `Mock Data` is a simple array used for early demonstrations/testing; a `Seeder` inserts real rows into database tables. Both examples exist so the professor can see the project's transition.

## Rules and where they are enforced

| Requirement | Code / explanation |
|---|---|
| Maximum grade must be 10–100 | `ExamController::validatedExam()` uses `between:10,100` |
| Minimum grade lower than maximum | Same function uses `lt:max_grade` |
| Student grade is 0 to exam maximum | `GradeController::store()` checks numeric/min and **checks max on server** |
| Student must be registered in section | `GradeController` gets allowed IDs from `section->students()` |
| No repeated grade for same exam/student | `Grade::updateOrCreate()` and unique constraint in migration |
| Cannot delete exam with saved grades | `ExamController::destroy()` checks `grades()->exists()`; manager route only |
| Employee vs manager permissions | `EnsureExamStaff` checks module access; `routes/web.php` further restricts deletion/reports/types to manager |
| Student sees their own grades | dashboard route matches `students.university_id = session('user_email')` and queries `Grade` by student's ID |
| Ajax searching | `exams/index.blade.php` jQuery sends filters; controller returns `exams.partials.table` on Ajax |
| CSV grade report | `ExamController::exportFinalReport()` streams CSV with UTF-8 BOM for Arabic text in Excel |

IMPORTANT: Hiding a Delete button is **not security**. The protected Laravel route must reject unauthorized requests. Browser `max=50` checks are not sufficient; Laravel also checks the number in `GradeController`.

## Example presentation to professor (Syrian spoken Arabic; feel free to adapt)

> أنا مسؤول عن الكتلة الخامسة: الامتحانات والدرجات. عندي ثلاث جداول: exam_types لأنواع الامتحانات، exams لبيانات الامتحان، و grades لتسجيل علامة كل طالب. ربطت الجداول بعلاقات Eloquent و foreign keys. عملت ExamController لإنشاء وتعديل وعرض الامتحانات، و GradeController لرصد الدرجات. أول شي كان في Mock Data من خمس سجلات كمثال، وهلأ تركت هالأمثلة كـ comments متل المطلوب، بس التطبيق الفعلي بيستخدم Seeder وقاعدة بيانات حقيقية. التحقق مو بس بالواجهة؛ بالسيرفر ما بقبل علامة فوق العظمى ولا طالب مو مسجل بالشعبة، وبمنع تكرار العلامة عن طريق updateOrCreate و unique constraint. الموظف بيقدر يرصد درجات، بس الحذف والتقارير للمدير، والطالب بيشوف درجاته هو بس. وعندي بحث Ajax بدون refresh وتصدير CSV للدرجات.

## Likely viva questions — short answers

**What is CRUD?** Create, Read, Update, Delete. In `ExamController`: `store`, `index/show`, `update`, `destroy`.

**What does `$request->validate()` do?** Rejects invalid input on Laravel's server before writing to the database; the page shows field errors.

**What is `compact()`?** It sends local PHP variables to Blade, e.g. `view('exams.index', compact('exams','examTypes','sections','courses','title'))`.

**Why relationships?** `exam->section`, `exam->grades`, and `grade->student` let us connect records by foreign keys without duplicating all student/course info.

**What is `updateOrCreate()`?** If the pair (exam_id, student_id) already exists, update its mark; otherwise insert it. This prevents a second row when staff re-save.

**Why a unique constraint?** It is a second layer of protection at database level against duplicate rows.

**What is a migration?** A PHP definition of table columns and foreign keys that Laravel applies through `php artisan migrate`.

**What is a seeder?** `ExamDataSeeder` inserts actual demo exam types, exams, and grades into the database.

**What is middleware?** Runs before the controller and checks whether the logged-in role has permission.

**Why Ajax?** The exam list/filter updates without refreshing the whole page; jQuery requests only the table partial.

**What does `DB::transaction()` do?** Groups database operations, so errors do not leave a half-updated batch.

**Can you give 60 on an exam out of 50?** No. The browser warns, and Laravel also checks on the server.

**Can you delete an exam with grades?** No. The page disables Delete and the backend checks `grades()->exists()` as well.

**Why use `session('user_email')` for students?** Teammates' login stores a student's university ID in the existing `users.email` field. We did not change their login design.

## Handoff: Mac -> Windows

The code is OS-neutral. Send **`AttendanceTrack_Module5_Commented_Patch.zip`** to teammates who already have the team's current project. ZIP paths are relative to the Laravel root. **Do not blindly overwrite** the shared files (routes, bootstrap, dashboard/layout, existing models/seeder); integrate their changes with Module 4 if it has landed. If they do not have the project, send the **complete** commented project ZIP, but note that Module 4 still needs merging.

On Windows they need PHP **8.4.1+**, Composer, a MySQL server with `pdo_mysql` enabled, and to run `composer install`, their local `.env`, `php artisan migrate`, `php artisan db:seed --class=ExamDataSeeder` (assuming teammates' base tables/data exist), and `php artisan serve`. **Do not run `migrate:fresh` on their actual team database**, because it deletes tables/data.

Do not send your Codespaces `.env`, SQLite `.sqlite` data or `vendor/`. Ask the team to generate the full database SQL export (`attendance_track.sql`) on their **MySQL** environment for final course submission. The included `module5_mysql_reference.sql` is not the professor's required full SQL export.

## Testing status

Manually verified in Codespaces conversation: login, exam list/details, editing and saving grades, browser blocking marks above maximum, exam creation form validation, student grades, manager button visibility, deletion behavior, and CSV download/content. **Server-side PHPUnit integration tests have been written but not verified as executed**. Ask the Windows teammates to run `php artisan test --filter=ExamModuleTest` when the full project is assembled.
