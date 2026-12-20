<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_stasiun');
            $table->string('kode_stasiun')->unique(); // Contoh: AMB, JAKK
            $table->year('tahun_resmian');
            $table->string('arsitektur_gaya')->nullable(); // Contoh: Indische Empire
            $table->text('sejarah_singkat');
            $table->string('foto_lawas')->nullable();
            $table->string('status_cagar_budaya'); // Contoh: Utama, Madya
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
