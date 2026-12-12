<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamType extends Model
{
    public $timestamps = false; // ERD defines created_at but not updated_at.

    protected $fillable = ['type_name'];

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
