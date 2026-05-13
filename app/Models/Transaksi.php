<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
    'nama_pelanggan', 
    'tgl_masuk', 
    'tgl_selesai', 
    'jenis_layanan', 
    'berat', 
    'total_harga', 
    'status', 
    'pembayaran', 
    'user_id'
];

// Relasi agar bisa panggil nama kasir: $transaksi->user->name
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
