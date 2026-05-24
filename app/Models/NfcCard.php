<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NfcCard extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'serial_number', 'is_active'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}