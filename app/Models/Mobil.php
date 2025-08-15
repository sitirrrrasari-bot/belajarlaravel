<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    // Nama tabel di database
    protected $table = 'mobil';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'merek',
        'tipe',
        'warna',
        'jumlah_roda',
        'nomor_mesin',
        'gambar',
    ];
}
