<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
    Schema::create('locomotives', function (Blueprint $table) {
        $table->id();
        $table->string('seri'); // Contoh: CC201, D52, Kereta Kayu CR, Stainless Steel Generation 3
        $table->enum('jenis_daya', ['Uap', 'Diesel', 'Listrik', 'Gerbong Penumpang', 'Gerbong Barang']);
        $table->string('pabrikan'); // Contoh: Werkspoor, GE, INKA
        $table->year('tahun_mulai_dinas');
        $table->text('deskripsi_sejarah');
        $table->string('status_saat_ini'); // Contoh: Preservasi, Afkir, Beroperasi Aktif
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('locomotives');
    }
};
