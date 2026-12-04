<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_lokasi_kantor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('qr_token')->unique();
            $table->decimal('latitude', 10, 8)->default(-6.20000000);
            $table->decimal('longitude', 11, 8)->default(106.81666667);
            $table->unsignedInteger('radius_meter')->default(25);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_lokasi_kantor');
    }
};
