<?php

namespace Database\Seeders;

use App\Models\Station;
use App\Models\Locomotive;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === 1. DATA STASIUN SEJARAH ===
        Station::create([
            'nama_stasiun' => 'Stasiun Ambarawa',
            'kode_stasiun' => 'AMB',
            'tahun_resmian' => 1873,
            'arsitektur_gaya' => 'Indische Empire',
            'sejarah_singkat' => 'Dibangun oleh NIS dengan nama Stasiun Willem I untuk keperluan militer kolonial. Kini menjadi Museum Kereta Api Ambarawa yang menyimpan koleksi lokomotif uap terbesar.',
            'status_cagar_budaya' => 'Utama / Museum'
        ]);

        Station::create([
            'nama_stasiun' => 'Stasiun Tanjung Priuk',
            'kode_stasiun' => 'TPK',
            'tahun_resmian' => 1914,
            'arsitektur_gaya' => 'Art Deco',
            'sejarah_singkat' => 'Stasiun megah bergaya Art Deco klasik ini dibangun oleh Staatsspoorwegen (SS) untuk menghubungkan pelabuhan dengan pusat kota Batavia.',
            'status_cagar_budaya' => 'Utama'
        ]);

        // === 2. DATA LOKOMOTIF UAP (JADUL) ===
        Locomotive::create([
            'seri' => 'B2502',
            'jenis_daya' => 'Uap',
            'pabrikan' => 'Maschinenfabrik Esslingen (Jerman)',
            'tahun_mulai_dinas' => 1902,
            'deskripsi_sejarah' => 'Lokomotif uap bergigi legendaris yang bertugas melintasi jalur perbukitan curam Ambarawa-Bedono.',
            'status_saat_ini' => 'Preservasi Wisata'
        ]);

        Locomotive::create([
            'seri' => 'DD5208',
            'jenis_daya' => 'Uap',
            'pabrikan' => 'Werkspoor (Belanda)',
            'tahun_mulai_dinas' => 1923,
            'deskripsi_sejarah' => 'Dikenal sebagai "Si Marsose", lokomotif uap raksasa tipe Mallet andalan jalur pegunungan terjal Jawa Barat.',
            'status_saat_ini' => 'Preservasi (Statik Museum)'
        ]);

        // === 3. DATA LOKOMOTIF DIESEL (MODERN) ===
        Locomotive::create([
            'seri' => 'CC200',
            'jenis_daya' => 'Diesel',
            'pabrikan' => 'General Electric (AS)',
            'tahun_mulai_dinas' => 1953,
            'deskripsi_sejarah' => 'Lokomotif diesel elektrik pertama di Indonesia yang mengawali era modernisasi pengganti lokomotif uap.',
            'status_saat_ini' => 'Preservasi (Museum)'
        ]);

        Locomotive::create([
            'seri' => 'CC201',
            'jenis_daya' => 'Diesel',
            'pabrikan' => 'General Electric (AS)',
            'tahun_mulai_dinas' => 1977,
            'deskripsi_sejarah' => 'Lokomotif diesel paling ikonik dan tangguh yang menjadi tulang punggung perkeretaapian Indonesia selama puluhan tahun.',
            'status_saat_ini' => 'Beroperasi Aktif'
        ]);

        Locomotive::create([
            'seri' => 'CC206',
            'jenis_daya' => 'Diesel',
            'pabrikan' => 'General Electric Transportation',
            'tahun_mulai_dinas' => 2013,
            'deskripsi_sejarah' => 'Lokomotif diesel modern dengan ciri khas dua kabin masinis yang menjadi kekuatan utama PT KAI saat ini.',
            'status_saat_ini' => 'Beroperasi Aktif'
        ]);

        // === 4. DATA KERETA PENUMPANG (JADUL & MODERN) ===
        Locomotive::create([
            'seri' => 'Kereta Kayu Klasik (CR)',
            'jenis_daya' => 'Gerbong Penumpang',
            'pabrikan' => 'Pabrik Eropa / Balai Yasa',
            'tahun_mulai_dinas' => 1910,
            'deskripsi_sejarah' => 'Generasi awal gerbong penumpang dengan dinding luar kayu jati keras tanpa AC pada era kolonial Belanda.',
            'status_saat_ini' => 'Preservasi Wisata'
        ]);

        Locomotive::create([
            'seri' => 'Kereta Stainless Steel New Gen',
            'jenis_daya' => 'Gerbong Penumpang',
            'pabrikan' => 'PT INKA Madiun',
            'tahun_mulai_dinas' => 2023,
            'deskripsi_sejarah' => 'Kereta penumpang modern kelas Eksekutif/Ekonomi premium berbahan baja tahan karat dengan pintu geser otomatis.',
            'status_saat_ini' => 'Beroperasi Aktif'
        ]);

        // === 5. DATA KERETA BARANG (JADUL & MODERN) ===
        Locomotive::create([
            'seri' => 'Gerbong Barang Atap Kayu (GW)',
            'jenis_daya' => 'Gerbong Barang',
            'pabrikan' => 'Staatsspoorwegen (SS)',
            'tahun_mulai_dinas' => 1920,
            'deskripsi_sejarah' => 'Gerbong tertutup kuno berangka baja berlapis kayu yang digunakan untuk mengangkut hasil bumi seperti kopi dan gula.',
            'status_saat_ini' => 'Afkir / Koleksi Sejarah'
        ]);

        Locomotive::create([
            'seri' => 'Gerbong Datar Kontainer (PPCW)',
            'jenis_daya' => 'Gerbong Barang',
            'pabrikan' => 'PT INKA Madiun',
            'tahun_mulai_dinas' => 1995,
            'deskripsi_sejarah' => 'Gerbong datar khusus berkapasitas besar yang digunakan untuk mengangkut kontainer/peti kemas jalur logistik nasional.',
            'status_saat_ini' => 'Beroperasi Aktif'
        ]);

        Locomotive::create([
            'seri' => 'Gerbong Terbuka Batu Bara (YYW)',
            'jenis_daya' => 'Gerbong Barang',
            'pabrikan' => 'Pabrik Luar Negeri / KAI',
            'tahun_mulai_dinas' => 2010,
            'deskripsi_sejarah' => 'Gerbong terbuka berkapasitas muat sangat besar khusus untuk angkutan kereta api batu bara rangkaian panjang (Babaranjang).',
            'status_saat_ini' => 'Beroperasi Aktif'
        ]);
    }
}