<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('alat')) {
            Schema::table('alat', function (Blueprint $table) {
                if (!Schema::hasColumn('alat', 'foto')) {
                    $table->string('foto')->nullable();
                }
                if (!Schema::hasColumn('alat', 'kode_aset')) {
                    $table->string('kode_aset')->nullable();
                }
            });
        }

        if (Schema::hasTable('ukm')) {
            Schema::table('ukm', function (Blueprint $table) {
                if (!Schema::hasColumn('ukm', 'foto_sampul')) {
                    $table->string('foto_sampul')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('alat')) {
            Schema::table('alat', function (Blueprint $table) {
                if (Schema::hasColumn('alat', 'foto')) {
                    $table->dropColumn('foto');
                }
                if (Schema::hasColumn('alat', 'kode_aset')) {
                    $table->dropColumn('kode_aset');
                }
            });
        }

        if (Schema::hasTable('ukm')) {
            Schema::table('ukm', function (Blueprint $table) {
                if (Schema::hasColumn('ukm', 'foto_sampul')) {
                    $table->dropColumn('foto_sampul');
                }
            });
        }
    }
};
