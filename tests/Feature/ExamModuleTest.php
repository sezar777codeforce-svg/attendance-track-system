<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private User $staff;
    private User $studentUser;
    private Section $section;
    private Student $student;
    private Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = $this->newUser('admin@example.com', 'مدير النظام');
        $this->staff = $this->newUser('examstaff@example.com', 'شؤون الامتحانات');
        $this->studentUser = $this->newUser('U5001', 'طالب');
        $teacher = $this->newUser('teacher@example.com', 'مدرس');
        $dept = Department::create(['department_name' => 'Engineering']);
        $semester = Semester::create([
            'semester_name' => 'Fall 2026',
            'start_date' => '2026-09-01', 'end_date' => '2027-01-15',
        ]);
        $course = Course::create([
            'course_name' => 'Web 2', 'course_code' => 'WEB222', 'credit_hours' => 3,
            'department_id' => $dept->id, 'instructor_id' => $teacher->id,
            'semester_id' => $semester->id, 'academic_year' => '2026-2027',
            'status' => 'active',
        ]);
        $this->section = Section::create([
            'section_name' => 'A', 'course_id' => $course->id,
            'instructor_id' => $teacher->id, 'semester_id' => $semester->id,
            'capacity' => 30,
        ]);
        $this->student = Student::create([
            'full_name' => 'Test Student', 'university_id' => 'U5001',
            'national_id' => '9876500001', 'birth_date' => '2003-05-15',
            'phone' => '0922222222', 'department_id' => $dept->id,
            'academic_year' => '2', 'status' => 'active',
        ]);
        $this->section->students()->attach($this->student->id, ['registration_date' => '2026-10-01']);
        $type = ExamType::create(['type_name' => 'نصفي']);
        $this->exam = Exam::create([
            'exam_type_id' => $type->id, 'exam_date' => '2026-10-07',
            'exam_time' => '09:00', 'duration' => 90,
            'max_grade' => 50, 'min_grade' => 25,
            'section_id' => $this->section->id, 'course_id' => $course->id,
            'room' => 'A101',
        ]);
    }

    private function newUser(string $email, string $role): User
    {
        return User::create([
            'name' => 'Test Account', 'email' => $email,
            'phone' => '0911111111', 'role' => $role,
            'status' => 'نشط', 'password' => 'password123',
        ]);
    }

    private function asUser(User $user): static
    {
        return $this->withSession([
            'user_id' => $user->id, 'username' => $user->name,
            'user_email' => $user->email, 'role' => $user->role,
        ]);
    }

    public function test_guest_must_log_in_and_student_cannot_manage_exams(): void
    {
        $this->get(route('exams.index'))->assertRedirect(route('login'));
        $this->asUser($this->studentUser)->get(route('exams.index'))->assertForbidden();
    }

    public function test_exam_staff_can_search_but_cannot_delete(): void
    {
        $this->asUser($this->staff)->get(route('exams.index'))->assertOk();
        $this->asUser($this->staff)->get(route('exams.index', ['course_id' => $this->section->course_id]))->assertSee('A101');
        $this->asUser($this->staff)->delete(route('exams.destroy', $this->exam))->assertForbidden();
    }

    public function test_grade_outside_maximum_and_unenrolled_student_are_rejected(): void
    {
        $this->asUser($this->staff)
            ->post(route('grades.store', $this->exam), ['grades' => [$this->student->id => 51]])
            ->assertSessionHasErrors();
        $this->assertDatabaseCount('grades', 0);

        $this->asUser($this->staff)
            ->post(route('grades.store', $this->exam), ['grades' => [999999 => 20]])
            ->assertSessionHasErrors();
        $this->assertDatabaseCount('grades', 0);
    }

    public function test_upsert_records_one_grade_per_exam_and_student(): void
    {
        $this->asUser($this->staff)
            ->post(route('grades.store', $this->exam), ['grades' => [$this->student->id => 30]])
            ->assertSessionHasNoErrors();
        $this->asUser($this->staff)
            ->post(route('grades.store', $this->exam), ['grades' => [$this->student->id => 40]])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('grades', 1);
        $this->assertDatabaseHas('grades', ['grade' => 40, 'student_id' => $this->student->id]);
    }

    public function test_manager_cannot_delete_graded_exam(): void
    {
        Grade::create([
            'exam_id' => $this->exam->id, 'student_id' => $this->student->id,
            'grade' => 40, 'recorded_date' => '2026-10-20',
        ]);
        $this->asUser($this->manager)->delete(route('exams.destroy', $this->exam))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('exams', ['id' => $this->exam->id]);
    }

    public function test_student_dashboard_only_displays_own_grade(): void
    {
        Grade::create([
            'exam_id' => $this->exam->id, 'student_id' => $this->student->id,
            'grade' => 39, 'recorded_date' => '2026-10-20',
        ]);
        $this->asUser($this->studentUser)->get(route('dashboard'))
            ->assertOk()->assertSee('39.00')->assertSee('درجاتي في الامتحانات');
    }

    public function test_only_manager_can_export_final_grades(): void
    {
        $this->asUser($this->staff)->get(route('exam-reports.export', ['section_id' => $this->section->id]))->assertForbidden();
        $this->asUser($this->manager)->get(route('exam-reports.export', ['section_id' => $this->section->id]))
            ->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}
