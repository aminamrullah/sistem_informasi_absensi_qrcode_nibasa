<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_orang_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('tb_user')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('nik_ktp', 20)->nullable();
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->string('domisili_kecamatan', 100)->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->enum('hubungan', ['ayah', 'ibu', 'wali'])->default('ibu');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('tb_anak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orang_tua_id')->constrained('tb_orang_tua')->onDelete('cascade');
            $table->foreignId('pengasuh_id')->nullable()->constrained('tb_karyawan')->nullOnDelete();
            $table->string('kode_anak', 30)->unique();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan', 60)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->enum('kelompok_usia', ['bayi', 'toddler', 'playgroup', 'tk'])->default('toddler');
            $table->enum('paket_layanan', ['fullday', 'halfday', 'reguler'])->default('fullday');
            $table->text('alergi_catatan_medis')->nullable();
            $table->string('domisili_kecamatan', 100)->nullable();
            $table->string('foto')->nullable();
            $table->boolean('consent_foto_web')->default(false);
            $table->boolean('consent_data_medis')->default(false);
            $table->timestamp('consent_signed_at')->nullable();
            $table->enum('status', ['aktif', 'nonaktif', 'lulus'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('tb_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pendaftaran', 40)->unique();
            $table->string('nama_orang_tua');
            $table->string('email_orang_tua');
            $table->string('no_hp_orang_tua', 20);
            $table->text('alamat');
            $table->string('domisili_kecamatan', 100);
            $table->enum('hubungan', ['ayah', 'ibu', 'wali'])->default('ibu');
            $table->string('nama_anak');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir_anak');
            $table->enum('paket_layanan', ['fullday', 'halfday', 'reguler'])->default('fullday');
            $table->text('alergi_catatan_medis')->nullable();
            $table->text('catatan_tambahan')->nullable();
            $table->boolean('consent_privasi_uupdp')->default(false);
            $table->boolean('consent_foto_publikasi')->default(false);
            $table->string('consent_ip', 45)->nullable();
            $table->timestamp('consent_at')->nullable();
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('tb_user')->nullOnDelete();
            $table->foreignId('anak_id')->nullable()->constrained('tb_anak')->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pendaftaran');
        Schema::dropIfExists('tb_anak');
        Schema::dropIfExists('tb_orang_tua');
    }
};
