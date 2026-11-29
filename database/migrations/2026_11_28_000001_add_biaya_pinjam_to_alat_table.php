<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('alat', 'biaya_pinjam')) {
            Schema::table('alat', function (Blueprint $table) {
                $table->unsignedInteger('biaya_pinjam')->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('alat', 'biaya_pinjam')) {
            Schema::table('alat', function (Blueprint $table) {
                $table->dropColumn('biaya_pinjam');
            });
        }
    }
};
