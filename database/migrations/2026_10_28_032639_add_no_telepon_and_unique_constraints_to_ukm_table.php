<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom no_telepon bila belum ada
        Schema::table('ukm', function (Blueprint $table) {
            if (!Schema::hasColumn('ukm', 'no_telepon')) {
                $table->string('no_telepon', 20)->nullable();
            }
        });

        // 2. Cek dan tambahkan unique constraint bila belum ada dan data tidak ada yang duplikat
        $constraints = collect(DB::select("
            SELECT conname, contype, pg_get_constraintdef(c.oid) as def
            FROM pg_constraint c
            JOIN pg_namespace n ON n.oid = c.connamespace
            WHERE conrelid = 'ukm'::regclass
        "))->pluck('conname')->toArray();

        // Unique untuk nama_ukm
        if (!in_array('ukm_nama_ukm_unique', $constraints) && !in_array('ukm_nama_ukm_key', $constraints)) {
            $duplicateNama = DB::select("SELECT nama_ukm FROM ukm WHERE nama_ukm IS NOT NULL GROUP BY nama_ukm HAVING count(*) > 1");
            if (empty($duplicateNama)) {
                Schema::table('ukm', function (Blueprint $table) {
                    $table->unique('nama_ukm', 'ukm_nama_ukm_unique');
                });
            }
        }

        // Unique untuk email_ukm
        if (!in_array('ukm_email_ukm_unique', $constraints) && !in_array('ukm_email_ukm_key', $constraints)) {
            $duplicateEmail = DB::select("SELECT email_ukm FROM ukm WHERE email_ukm IS NOT NULL GROUP BY email_ukm HAVING count(*) > 1");
            if (empty($duplicateEmail)) {
                Schema::table('ukm', function (Blueprint $table) {
                    $table->unique('email_ukm', 'ukm_email_ukm_unique');
                });
            }
        }

        // Unique untuk admin_id
        if (!in_array('ukm_admin_id_unique', $constraints) && !in_array('ukm_admin_id_key', $constraints)) {
            $duplicateAdmin = DB::select("SELECT admin_id FROM ukm WHERE admin_id IS NOT NULL GROUP BY admin_id HAVING count(*) > 1");
            if (empty($duplicateAdmin)) {
                Schema::table('ukm', function (Blueprint $table) {
                    $table->unique('admin_id', 'ukm_admin_id_unique');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ukm', function (Blueprint $table) {
            if (Schema::hasColumn('ukm', 'no_telepon')) {
                $table->dropColumn('no_telepon');
            }
        });

        $constraints = collect(DB::select("
            SELECT conname, contype
            FROM pg_constraint c
            JOIN pg_namespace n ON n.oid = c.connamespace
            WHERE conrelid = 'ukm'::regclass
        "))->pluck('conname')->toArray();

        if (in_array('ukm_nama_ukm_unique', $constraints)) {
            Schema::table('ukm', function (Blueprint $table) {
                $table->dropUnique('ukm_nama_ukm_unique');
            });
        }
    }
};
