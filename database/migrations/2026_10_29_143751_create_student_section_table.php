<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| [DEVELOPMENT PROGRESS] - Phase 2: Pivot Table Bug Fix
|--------------------------------------------------------------------------
| Initially, using ->withTimestamps() in the Eloquent relationship caused 
| a "Column not found: updated_at" exception because the pivot table was 
| designed with only 'created_at' (per the ERD). 
| Fix: Removed ->withTimestamps() from Models and manually passed 
| 'created_at' in the Seeder and Controller attach() methods.
| Also added a composite unique constraint (student_id, section_id) 
| to prevent duplicate enrollments at the database level.
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_section', function (Blueprint $table) {
            $table->id();
            
            // المفاتيح الخارجية
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            // تاريخ تسجيل الطالب في الشعبة
            $table->date('registration_date');
            $table->timestamp('created_at')->useCurrent();

            // قيد فريد لمنع تسجيل الطالب في نفس الشعبة مرتين
            $table->unique(['student_id', 'section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_section');
    }
};