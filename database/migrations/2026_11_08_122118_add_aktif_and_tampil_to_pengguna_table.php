<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (!Schema::hasColumn('pengguna', 'aktif')) {
                $table->boolean('aktif')->default(true);
            }
            if (!Schema::hasColumn('pengguna', 'tampil')) {
                $table->boolean('tampil')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (Schema::hasColumn('pengguna', 'aktif')) {
                $table->dropColumn('aktif');
            }
            if (Schema::hasColumn('pengguna', 'tampil')) {
                $table->dropColumn('tampil');
            }
        });
    }
};