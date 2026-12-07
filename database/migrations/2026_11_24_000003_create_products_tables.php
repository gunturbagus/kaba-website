<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');
            $table->string('kategori', 50);
            $table->string('jenis', 20)->default('rumahan'); // rumahan | kerjasama
            $table->string('varian')->nullable(); // dipisah koma, mis. "Cokelat, Stroberi"
            $table->boolean('is_active')->default(true);
            $table->boolean('is_dikirim')->default(false);
            $table->timestamps();
        });

        Schema::create('product_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('foto_url');
            $table->boolean('is_utama')->default(false);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_photos');
        Schema::dropIfExists('products');
    }
};
