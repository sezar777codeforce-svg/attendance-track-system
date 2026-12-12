<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // A migration declares the persistent SQL columns and foreign keys.
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_type_id')->constrained('exam_types')->restrictOnDelete();
            $table->date('exam_date');
            $table->time('exam_time');
            $table->unsignedInteger('duration'); // Minutes: validated as greater than zero.
            $table->decimal('max_grade', 5, 2);
            $table->decimal('min_grade', 5, 2);
            $table->foreignId('section_id')->constrained('sections')->restrictOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->string('room', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
