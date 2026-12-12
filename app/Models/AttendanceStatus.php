<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceStatus extends Model
{
    // Explicitly define the table name to avoid pluralization error (attendance_statuses)
    protected $table = 'attendance_status';

    // Disable timestamps because the table only has created_at
    public $timestamps = false;
    
    protected $fillable = ['status_name'];
}