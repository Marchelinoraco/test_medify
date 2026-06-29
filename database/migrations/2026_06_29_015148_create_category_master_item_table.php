<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pivot many-to-many antara categories <-> master_items.
     * Foreign key dengan cascade on delete agar relasi konsisten,
     * serta unique composite agar tidak ada pasangan duplikat.
     */
    public function up(): void
    {
        Schema::create('category_master_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('master_item_id')->constrained('master_items')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['category_id', 'master_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_master_item');
    }
};
