<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_presensi_anak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('tb_anak')->onDelete('cascade');
            $table->foreignId('dicatat_oleh')->nullable()->constrained('tb_user')->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam_datang')->nullable();
            $table->time('jam_jemput')->nullable();
            $table->string('pengantar', 100)->nullable();
            $table->string('penjemput', 100)->nullable();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->decimal('suhu_tubuh', 4, 1)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['anak_id', 'tanggal']);
        });

        Schema::create('tb_aktivitas_anak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('tb_anak')->onDelete('cascade');
            $table->foreignId('pengasuh_id')->nullable()->constrained('tb_karyawan')->nullOnDelete();
            $table->date('tanggal');
            $table->time('waktu');
            $table->enum('kategori', ['makan', 'tidur', 'kegiatan', 'kesehatan', 'toilet', 'lainnya'])->default('kegiatan');
            $table->string('judul', 120);
            $table->text('deskripsi');
            $table->enum('mood', ['ceria', 'tenang', 'aktif', 'mengantuk', 'rewel'])->default('ceria');
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->index(['anak_id', 'tanggal']);
        });

        Schema::create('tb_tumbuh_kembang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('tb_anak')->onDelete('cascade');
            $table->foreignId('dicatat_oleh')->nullable()->constrained('tb_user')->nullOnDelete();
            $table->date('tanggal_ukur');
            $table->unsignedInteger('usia_bulan');
            $table->decimal('berat_badan_kg', 5, 2);
            $table->decimal('tinggi_badan_cm', 5, 2);
            $table->decimal('lingkar_kepala_cm', 5, 2)->nullable();
            $table->enum('status_gizi', ['gizi_baik', 'gizi_kurang', 'gizi_lebih', 'risiko_stunting'])->default('gizi_baik');
            $table->text('catatan_perkembangan')->nullable();
            $table->timestamps();

            $table->index(['anak_id', 'tanggal_ukur']);
        });

        Schema::create('tb_tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tagihan', 40)->unique();
            $table->foreignId('anak_id')->constrained('tb_anak')->onDelete('cascade');
            $table->foreignId('orang_tua_id')->constrained('tb_orang_tua')->onDelete('cascade');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->string('paket_layanan', 50);
            $table->unsignedBigInteger('nominal');
            $table->unsignedBigInteger('biaya_tambahan')->default(0);
            $table->unsignedBigInteger('total_tagihan');
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['belum_lunas', 'menunggu_verifikasi', 'lunas'])->default('belum_lunas');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['anak_id', 'bulan', 'tahun']);
        });

        Schema::create('tb_notifikasi_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('tb_user')->nullOnDelete();
            $table->foreignId('anak_id')->nullable()->constrained('tb_anak')->nullOnDelete();
            $table->enum('channel', ['email', 'whatsapp'])->default('whatsapp');
            $table->enum('jenis', ['pengingat_jemput', 'pengingat_tagihan', 'pendaftaran', 'aktivitas_harian'])->default('pengingat_jemput');
            $table->string('tujuan');
            $table->text('pesan');
            $table->enum('status', ['terkirim', 'gagal', 'simulasi'])->default('simulasi');
            $table->text('response_log')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tb_api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('tb_user')->onDelete('cascade');
            $table->string('name', 100)->default('api-client');
            $table->string('token', 64)->unique();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_api_tokens');
        Schema::dropIfExists('tb_notifikasi_log');
        Schema::dropIfExists('tb_tagihan');
        Schema::dropIfExists('tb_tumbuh_kembang');
        Schema::dropIfExists('tb_aktivitas_anak');
        Schema::dropIfExists('tb_presensi_anak');
    }
};
