<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                if (!Schema::hasColumn('peminjaman', 'denda')) {
                    $table->decimal('denda', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('peminjaman', 'status_pengembalian')) {
                    $table->boolean('status_pengembalian')->default(false);
                }
                if (!Schema::hasColumn('peminjaman', 'lampiran')) {
                    $table->string('lampiran')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                if (Schema::hasColumn('peminjaman', 'denda')) {
                    $table->dropColumn('denda');
                }
                if (Schema::hasColumn('peminjaman', 'status_pengembalian')) {
                    $table->dropColumn('status_pengembalian');
                }
                if (Schema::hasColumn('peminjaman', 'lampiran')) {
                    $table->dropColumn('lampiran');
                }
            });
        }
    }
};
