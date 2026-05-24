<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['nim', 'name', 'class', 'photo'];

    public function nfcCards()
    {
        return $this->hasMany(NfcCard::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function activeCard()
    {
        return $this->hasOne(NfcCard::class)->where('is_active', true);
    }
}