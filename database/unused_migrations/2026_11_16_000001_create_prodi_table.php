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
        if (!Schema::hasTable('prodi')) {
            Schema::create('prodi', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pengguna') && !Schema::hasColumn('pengguna', 'prodi_id')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->foreignId('prodi_id')->nullable()->constrained('prodi')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pengguna') && Schema::hasColumn('pengguna', 'prodi_id')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropForeign(['prodi_id']);
                $table->dropColumn('prodi_id');
            });
        }

        Schema::dropIfExists('prodi');
    }
};
