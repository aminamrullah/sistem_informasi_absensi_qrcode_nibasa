<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('tb_karyawan')->onDelete('cascade');
            $table->foreignId('shift_id')->nullable()->constrained('tb_shift')->onDelete('set null');
            $table->foreignId('lokasi_kantor_id')->nullable()->constrained('tb_lokasi_kantor')->onDelete('set null');
            $table->date('tanggal');
            $table->datetime('waktu_masuk')->nullable();
            $table->datetime('waktu_keluar')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->unsignedInteger('terlambat_menit')->default(0);
            $table->unsignedInteger('pulang_awal_menit')->default(0);
            $table->unsignedInteger('durasi_kerja_menit')->nullable();
            $table->decimal('lat_masuk', 10, 8)->nullable();
            $table->decimal('long_masuk', 11, 8)->nullable();
            $table->decimal('lat_keluar', 10, 8)->nullable();
            $table->decimal('long_keluar', 11, 8)->nullable();
            $table->unsignedInteger('jarak_masuk_meter')->nullable();
            $table->unsignedInteger('jarak_keluar_meter')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['karyawan_id', 'tanggal']);
            $table->index(['karyawan_id', 'tanggal']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_absensi');
    }
};
