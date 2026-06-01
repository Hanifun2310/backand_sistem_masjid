<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: SP01, KB12
            $table->enum('type', ['sapi', 'kambing']);
            $table->string('weight')->nullable(); // Bobot perkiraan (kg)
            
            // Status untuk tracking proses di Hari-H (Sangat berguna buat update WA Fonnte)
            $table->enum('status', [
                'belum_datang', 
                'di_kandang', 
                'siap_potong', 
                'sudah_dipotong', 
                'selesai_dikemas'
            ])->default('belum_datang');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};