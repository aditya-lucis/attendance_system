<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'attendance_id', 'clock_in', 'clock_out'];

    public function employee()
    {
        // karena di attendance kita simpan employee_id (varchar, bukan PK id)
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }
     
    public function histories() {
        return $this->hasMany(AttendanceHistory::class, 'attendance_id', 'attendance_id');
    }
}
