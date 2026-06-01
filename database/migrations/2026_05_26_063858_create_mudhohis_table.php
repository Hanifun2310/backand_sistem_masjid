<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mudhohis', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel hewan
            $table->foreignId('animal_id')->nullable()->constrained('animals')->onDelete('set null');
            $table->string('name');
            $table->string('phone_number'); // Wajib string untuk Fonnte (format: 628xxx)
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mudhohis');
    }
};