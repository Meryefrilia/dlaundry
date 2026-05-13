<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    // Tentukan nama tabelnya (opsional jika nama tabelnya sudah 'layanans')
    protected $table = 'layanans';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_layanan',
        'harga',
        'satuan',
        'estimasi_hari'
    ];
}