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
        if (!Schema::hasTable('alat')) {
            Schema::create('alat', function (Blueprint $table) {
                $table->id();
                $table->string('kode_aset')->unique(); // Tambahan untuk kode & QR aset
                $table->string('nama_alat');
                $table->unsignedBigInteger('kategori_id')->nullable(); // Disesuaikan jadi unsignedBigInteger agar rapi
                $table->text('deskripsi')->nullable();
                $table->string('foto')->nullable(); // Tambahan untuk menyimpan path foto barang
                $table->decimal('biaya_pinjam', 12, 2)->default(0); // Tambahan untuk biaya pinjam (opsional)
                $table->enum('status', ['tersedia', 'tidak_tersedia', 'perbaikan'])->default('tersedia'); // Tambahan status ketersediaan
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};