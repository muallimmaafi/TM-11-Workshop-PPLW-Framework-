<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrian', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor')->unique();         // Nomor urut antrian
            $table->string('nama');                     // Nama tamu
            $table->string('poli')->default('Umum');   // Poli / Layanan
            $table->enum('status', [
                'menunggu',                             // Belum dipanggil
                'dipanggil',                            // Sedang dipanggil
                'terlambat',                            // Tidak hadir saat dipanggil
                'selesai',                              // Sudah dilayani
            ])->default('menunggu');
            $table->integer('ruangan')->nullable();     // Nomor ruangan saat dipanggil
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrian');
    }
};