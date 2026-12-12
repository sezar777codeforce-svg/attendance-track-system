<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    protected $fillable = [
        'full_name', 'university_id', 'national_id', 'birth_date', 
        'phone', 'email', 'department_id', 'academic_year', 'photo', 'status'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // علاقة الطالب بالقسم
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // علاقة الطالب بالشعب (Many-to-Many)
    public function sections()
    {
        // أزلنا withTimestamps
        return $this->belongsToMany(Section::class, 'student_section')
                    ->withPivot('registration_date');
    }

    // درجات الطالب في جميع الامتحانات المسجلة
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // Accessor لحساب العمر
    public function getAgeAttribute()
    {
        return Carbon::parse($this->birth_date)->age;
    }
}