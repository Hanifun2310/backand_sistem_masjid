<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_code')->unique(); // Kode unik untuk di-generate jadi QR Code (Contoh: QR-001)
            $table->string('recipient_name')->nullable(); // Nama penerima (opsional, kadang DKM cuma sebar kupon anonim)
            $table->string('category')->default('warga'); // warga, fakir_miskin, panitia
            
            // Tracking pengambilan daging pas Hari-H pakai aplikasi Flutter
            $table->enum('status', ['belum_diambil', 'sudah_diambil'])->default('belum_diambil');
            $table->timestamp('scanned_at')->nullable(); // Waktu scan pas ambil daging
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};