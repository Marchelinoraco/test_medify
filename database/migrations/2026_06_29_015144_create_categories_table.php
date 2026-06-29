<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel master "categories" (Kategori Items).
     * Memiliki field nama & kode. Menggunakan soft delete agar data tidak
     * benar-benar hilang dari database (keamanan / audit data).
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode')->unique();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk filter nama & kode pada halaman index.
            $table->index('nama');
            $table->index('kode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
