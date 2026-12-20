<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\Locomotive;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    // 1. Fungsi Utama untuk Halaman Beranda Sejarah
    public function index()
    {
        $stasiunBersejarah = Station::all();
        $lokomotifUap = Locomotive::orderBy('tahun_mulai_dinas', 'asc')->get();

        return view('sejarah.index', compact('stasiunBersejarah', 'lokomotifUap'));
    } // Kurung kurawal penutup fungsi index() harus di sini

    // 2. Fungsi untuk Halaman Detail Stasiun
    public function showStation($id)
    {
        $stasiun = Station::findOrFail($id);
        return view('sejarah.station_detail', compact('stasiun'));
    } // Kurung kurawal penutup fungsi showStation() di sini
} // Kurung kurawal penutup CLASS harus di paling bawah baris terakhir