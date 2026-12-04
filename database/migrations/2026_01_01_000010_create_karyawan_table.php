<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('tb_user')->onDelete('cascade');
            $table->string('nik')->unique();
            $table->string('nama_lengkap');
            $table->enum('jabatan', ['admin', 'pimpinan', 'guru', 'karyawan'])->default('karyawan');
            $table->string('divisi')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('foto')->nullable();
            $table->string('qr_token')->unique()->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->unsignedInteger('kuota_cuti_tahunan')->default(12);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_karyawan');
    }
};
