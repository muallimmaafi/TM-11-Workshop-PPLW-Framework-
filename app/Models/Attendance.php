<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'serial_number',
        'date',
        'time_in',
        'status',
        'subject',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}