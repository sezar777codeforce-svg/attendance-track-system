<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Grade;
use App\Models\Section;
use Illuminate\Database\Seeder;

class ExamDataSeeder extends Seeder
{
    public function run(): void
    {
        // Previous mock data used during the UI prototype (for the doctor's discussion):
        // $mockExams = [
        //   ['exam_type' => 'نصفي', 'max_grade' => 50],
        //   ['exam_type' => 'نهائي', 'max_grade' => 100],
        //   ['exam_type' => 'عملي', 'max_grade' => 20],
        //   ['exam_type' => 'شفهي', 'max_grade' => 20],
        //   ['exam_type' => 'نصفي', 'max_grade' => 50],
        // ];
        // Replaced with real MySQL tables, relationships and Eloquent upserts below.

        $types = [];
        foreach (['نصفي', 'نهائي', 'عملي', 'شفهي'] as $name) {
            $types[] = ExamType::firstOrCreate(['type_name' => $name]);
        }

        // Never create phantom records: use real seeded sections and enrolled students.
        $sections = Section::with('students')->whereHas('students')->orderBy('id')->take(5)->get();
        if ($sections->isEmpty()) {
            if (isset($this->command)) {
                $this->command->warn('ExamDataSeeder: no enrolled sections yet; seed the base data first.');
            }
            return;
        }

        // SEEDER DATA: Five realistic exam/grade samples inserted into the DB.
        // Unlike the commented mock arrays, these records actually appear in the UI.
        $examples = [
            ['type' => 0, 'date' => '2026-10-07', 'time' => '09:00', 'duration' => 90, 'max' => 50, 'min' => 25, 'room' => 'A101', 'score' => 41],
            ['type' => 1, 'date' => '2026-10-09', 'time' => '11:00', 'duration' => 120, 'max' => 100, 'min' => 50, 'room' => 'B202', 'score' => 82],
            ['type' => 2, 'date' => '2026-10-12', 'time' => '10:00', 'duration' => 60, 'max' => 20, 'min' => 10, 'room' => 'LAB3', 'score' => 18],
            ['type' => 3, 'date' => '2026-10-14', 'time' => '13:00', 'duration' => 30, 'max' => 20, 'min' => 10, 'room' => 'C104', 'score' => 15],
            ['type' => 0, 'date' => '2026-10-19', 'time' => '12:00', 'duration' => 90, 'max' => 50, 'min' => 25, 'room' => 'A205', 'score' => 35],
        ];

        foreach ($examples as $index => $example) {
            $section = $sections[$index % $sections->count()];
            $exam = Exam::firstOrCreate(
                [
                    'exam_type_id' => $types[$example['type']]->id,
                    'section_id' => $section->id,
                    'exam_date' => $example['date'],
                ],
                [
                    'exam_time' => $example['time'], 'duration' => $example['duration'],
                    'max_grade' => $example['max'], 'min_grade' => $example['min'],
                    'course_id' => $section->course_id, 'room' => $example['room'],
                ]
            );
            $student = $section->students->first();
            Grade::firstOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $student->id],
                ['grade' => $example['score'], 'recorded_date' => '2026-10-29']
            );
        }
    }
}