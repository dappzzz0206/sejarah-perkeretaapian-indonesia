<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_stasiun', 
        'kode_stasiun', 
        'tahun_resmian', 
        'arsitektur_gaya', 
        'sejarah_singkat', 
        'foto_lawas', 
        'status_cagar_budaya'
    ];
}
