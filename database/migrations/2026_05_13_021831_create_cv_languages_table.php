<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_id')->constrained()->onDelete('cascade');
            
            $table->string('name'); // Indonesia, English, dll
            $table->enum('proficiency', [
                'native',
                'fluent',
                'advanced',
                'intermediate',
                'basic'
            ])->default('intermediate');
            $table->integer('order')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_languages');
    }
};