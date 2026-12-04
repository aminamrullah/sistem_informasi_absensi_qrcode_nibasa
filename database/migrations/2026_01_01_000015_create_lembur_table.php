<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_lembur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('tb_karyawan')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('durasi_menit');
            $table->text('alasan_lembur');
            $table->enum('status_persetujuan', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('tb_user')->onDelete('set null');
            $table->datetime('waktu_disetujui')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['karyawan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_lembur');
    }
};
