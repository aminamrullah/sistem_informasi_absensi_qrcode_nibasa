<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_penilaian_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('tb_karyawan')->onDelete('cascade');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('total_hari_kerja')->default(0);
            $table->unsignedInteger('total_hadir')->default(0);
            $table->unsignedInteger('total_terlambat_frekuensi')->default(0);
            $table->unsignedInteger('total_terlambat_menit')->default(0);
            $table->unsignedInteger('total_lembur_menit')->default(0);
            $table->unsignedInteger('total_izin_cuti')->default(0);
            $table->unsignedInteger('total_alpa')->default(0);
            $table->decimal('persentase_kehadiran', 5, 2)->default(0.00);
            $table->decimal('skor_kedisiplinan', 5, 2)->default(0.00);
            $table->enum('predikat', ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Buruk'])->default('Cukup');
            $table->unsignedInteger('peringkat')->nullable();
            $table->timestamps();

            $table->unique(['karyawan_id', 'bulan', 'tahun'], 'unq_karyawan_periode');
            $table->index(['skor_kedisiplinan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_penilaian_kinerja');
    }
};
