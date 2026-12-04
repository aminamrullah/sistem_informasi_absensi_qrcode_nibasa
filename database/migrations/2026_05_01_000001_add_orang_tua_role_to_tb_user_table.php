<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tb_user MODIFY COLUMN role ENUM('admin', 'pimpinan', 'guru', 'karyawan', 'orang_tua') NOT NULL DEFAULT 'karyawan'");
        } else {
            Schema::table('tb_user', function (Blueprint $table) {
                $table->enum('role', ['admin', 'pimpinan', 'guru', 'karyawan', 'orang_tua'])
                    ->default('karyawan')
                    ->change();
            });
        }
    }

    public function down(): void
    {
        DB::table('tb_user')->where('role', 'orang_tua')->delete();

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tb_user MODIFY COLUMN role ENUM('admin', 'pimpinan', 'guru', 'karyawan') NOT NULL DEFAULT 'karyawan'");
        } else {
            Schema::table('tb_user', function (Blueprint $table) {
                $table->enum('role', ['admin', 'pimpinan', 'guru', 'karyawan'])
                    ->default('karyawan')
                    ->change();
            });
        }
    }
};
