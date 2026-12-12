<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Student + exam is the relationship pair for every recorded mark.
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            // Restrict deletes at DB level as a second safeguard against lost grades.
            $table->foreignId('exam_id')->constrained('exams')->restrictOnDelete();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->decimal('grade', 5, 2);
            $table->date('recorded_date');
            $table->timestamps();
            // One student can have at most one grade for each exam.
            $table->unique(['exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
