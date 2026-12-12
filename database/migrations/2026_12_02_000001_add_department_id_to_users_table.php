
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Course;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->after('role')
                ->constrained('departments')
                ->nullOnDelete();
        });

        /*
         * Safely assign a department to existing teachers only
         * when all their assigned courses belong to one department.
         *
         * We do not guess when a teacher has courses in multiple
         * departments or has no assigned courses.
         */
        $teachers = User::where('role', 'مدرس')->get();

        foreach ($teachers as $teacher) {
            $departmentIds = Course::where('instructor_id', $teacher->id)
                ->distinct()
                ->pluck('department_id');

            if ($departmentIds->count() === 1) {
                DB::table('users')
                    ->where('id', $teacher->id)
                    ->update([
                        'department_id' => $departmentIds->first(),
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
        });
    }
};
