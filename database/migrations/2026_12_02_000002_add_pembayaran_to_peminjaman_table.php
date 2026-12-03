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
                if (!Schema::hasColumn('peminjaman', 'total_biaya')) {
                    $table->decimal('total_biaya', 12, 2)->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'status_pembayaran')) {
                    $table->string('status_pembayaran', 30)->default('belum_bayar');
                }
                if (!Schema::hasColumn('peminjaman', 'tanggal_bayar')) {
                    $table->timestamp('tanggal_bayar')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                $drop = [];
                foreach (['total_biaya', 'status_pembayaran', 'tanggal_bayar'] as $col) {
                    if (Schema::hasColumn('peminjaman', $col)) {
                        $drop[] = $col;
                    }
                }
                if (!empty($drop)) {
                    $table->dropColumn($drop);
                }
            });
        }
    }
};
