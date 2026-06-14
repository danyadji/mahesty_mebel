<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ubah enum role: tambah admin_pemasaran & admin_keuangan,
     * dan konversi data lama 'admin' menjadi role yang sesuai.
     */
    public function up(): void
    {
        // Langkah 1: Ubah kolom enum agar mendukung nilai baru
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin','admin_pemasaran','admin_keuangan') NOT NULL DEFAULT 'user'");

        // Langkah 2: Konversi — admin_keuangan@gmail.com → admin_keuangan
        DB::statement("UPDATE users SET role = 'admin_keuangan' WHERE email = 'admin_keuangan@gmail.com'");

        // Langkah 3: Konversi — admin_pemasaran@gmail.com → admin_pemasaran
        DB::statement("UPDATE users SET role = 'admin_pemasaran' WHERE email = 'admin_pemasaran@gmail.com'");

        // Langkah 4: Hapus nilai 'admin' lama dari enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin_pemasaran','admin_keuangan') NOT NULL DEFAULT 'user'");
    }

    /**
     * Rollback: kembalikan ke enum lama.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin','admin_pemasaran','admin_keuangan') NOT NULL DEFAULT 'user'");
        DB::statement("UPDATE users SET role = 'admin' WHERE role IN ('admin_pemasaran','admin_keuangan')");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user'");
    }
};
