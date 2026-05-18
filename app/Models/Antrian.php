<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = [
        'nomor',
        'nama',
        'poli',
        'status',
        'ruangan',
        'dipanggil_at',
    ];

    protected $casts = [
        'dipanggil_at' => 'datetime',
    ];

    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu')->orderBy('nomor');
    }

    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat')->orderBy('nomor');
    }

    public function scopeDipanggil($query)
    {
        return $query->where('status', 'dipanggil')->orderBy('dipanggil_at', 'desc');
    }

    public static function nomorBerikutnya(): int
    {
        $max = static::whereDate('created_at', today())->max('nomor');
        return ($max ?? 0) + 1;
    }
}