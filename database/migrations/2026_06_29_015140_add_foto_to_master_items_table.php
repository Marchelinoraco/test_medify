<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom "foto" (path image) pada master_items.
     * Sekaligus menambahkan index pada kolom yang sering difilter agar
     * query tetap cepat ketika data sudah mencapai jutaan baris.
     */
    public function up(): void
    {
        Schema::table('master_items', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('nama');

            // Index untuk kebutuhan filter di halaman index (scalability).
            $table->index('nama');
            $table->index('harga_beli');
            $table->index('supplier');
            $table->index('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('master_items', function (Blueprint $table) {
            $table->dropIndex(['nama']);
            $table->dropIndex(['harga_beli']);
            $table->dropIndex(['supplier']);
            $table->dropIndex(['jenis']);
            $table->dropColumn('foto');
        });
    }
};
