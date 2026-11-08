<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            // Cek dulu apakah kolom 'status' sudah ada, jika belum baru ditambahkan
            if (!Schema::hasColumn('alat', 'status')) {
                $table->string('status')->default('tersedia')->after('biaya_pinjam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            if (Schema::hasColumn('alat', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};