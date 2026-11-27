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
                if (!Schema::hasColumn('peminjaman', 'tanggal_disetujui')) {
                    $table->timestamp('tanggal_disetujui')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'tanggal_diambil')) {
                    $table->timestamp('tanggal_diambil')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'tanggal_dikembalikan')) {
                    $table->timestamp('tanggal_dikembalikan')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'catatan_admin')) {
                    $table->text('catatan_admin')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                if (Schema::hasColumn('peminjaman', 'tanggal_disetujui')) {
                    $table->dropColumn('tanggal_disetujui');
                }
                if (Schema::hasColumn('peminjaman', 'tanggal_diambil')) {
                    $table->dropColumn('tanggal_diambil');
                }
                if (Schema::hasColumn('peminjaman', 'tanggal_dikembalikan')) {
                    $table->dropColumn('tanggal_dikembalikan');
                }
                if (Schema::hasColumn('peminjaman', 'catatan_admin')) {
                    $table->dropColumn('catatan_admin');
                }
            });
        }
    }
};
