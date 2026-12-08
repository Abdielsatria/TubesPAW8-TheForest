<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wahanas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('tagline');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->json('tags')->nullable(); // Menyimpan array tag fasilitas sekitar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wahanas');
    }
};