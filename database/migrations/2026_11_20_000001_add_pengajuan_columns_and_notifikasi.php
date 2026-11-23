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
                if (!Schema::hasColumn('peminjaman', 'ukm_id')) {
                    $table->unsignedBigInteger('ukm_id')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'pengguna_id')) {
                    $table->integer('pengguna_id')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'alat_id')) {
                    $table->integer('alat_id')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'jumlah')) {
                    $table->integer('jumlah')->default(1);
                }
                if (!Schema::hasColumn('peminjaman', 'tanggal_pinjam')) {
                    $table->date('tanggal_pinjam')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'tanggal_kembali')) {
                    $table->date('tanggal_kembali')->nullable();
                }
                if (!Schema::hasColumn('peminjaman', 'keperluan')) {
                    $table->text('keperluan')->nullable();
                }
            });
        }

        if (!Schema::hasTable('notifikasi')) {
            Schema::create('notifikasi', function (Blueprint $table) {
                $table->id();
                $table->integer('pengguna_id');
                $table->string('judul');
                $table->text('pesan')->nullable();
                $table->string('tipe', 50)->nullable();
                $table->unsignedBigInteger('peminjaman_id')->nullable();
                $table->boolean('dibaca')->default(false);
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
