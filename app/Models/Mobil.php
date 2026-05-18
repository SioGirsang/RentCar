<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $table = 'mobils';

    protected $fillable = [
        'merk',
        'model',
        'plat',
        'tahun',
        'harga_perhari',
        'status',
        'gambar',
        'deskripsi',
        'kapasitas',
        'transmisi'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
