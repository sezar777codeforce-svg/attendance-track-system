<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ERD support table (#15). No updated_at column is required for fixed exam types.
        Schema::create('exam_types', function (Blueprint $table) {
            $table->id();
            $table->string('type_name', 50)->unique();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_types');
    }
};
