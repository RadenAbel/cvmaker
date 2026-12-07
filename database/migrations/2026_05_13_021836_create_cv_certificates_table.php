<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained()->onDelete('cascade');
            
            $table->string('name');                    // Nama sertifikat
            $table->string('issuer')->nullable();      // Lembaga penerbit
            $table->date('issue_date')->nullable();    // Tanggal terbit
            $table->date('expiry_date')->nullable();   // Tanggal kadaluarsa
            $table->boolean('no_expiry')->default(false); // Tidak ada kadaluarsa
            $table->string('credential_id')->nullable(); // ID sertifikat
            $table->string('credential_url')->nullable(); // Link verifikasi
            $table->integer('order')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_certificates');
    }
};