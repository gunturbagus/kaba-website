<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_profile', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('tagline')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('keunggulan')->nullable(); // satu keunggulan per baris
            $table->string('pemilik')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kontak_wa', 30)->nullable();
            $table->string('nib', 30)->nullable();
            $table->string('skala', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('business_history', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 20);
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('foto_url')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('business_gallery', function (Blueprint $table) {
            $table->id();
            $table->string('foto_url');
            $table->string('caption')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_gallery');
        Schema::dropIfExists('business_history');
        Schema::dropIfExists('business_profile');
    }
};
