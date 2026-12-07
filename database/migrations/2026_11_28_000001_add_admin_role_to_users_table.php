<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite menyimpan enum sebagai varchar, jadi tidak perlu diubah.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('guru', 'orang_tua', 'admin') NOT NULL DEFAULT 'orang_tua'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('users')->where('role', 'admin')->update(['role' => 'guru']);

        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('guru', 'orang_tua') NOT NULL DEFAULT 'orang_tua'");
    }
};
