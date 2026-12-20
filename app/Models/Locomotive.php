<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locomotive extends Model
{
    use HasFactory;

    protected $fillable = [
        'seri', 
        'jenis_daya', 
        'pabrikan', 
        'tahun_mulai_dinas', 
        'deskripsi_sejarah', 
        'status_saat_ini'
    ];
}
