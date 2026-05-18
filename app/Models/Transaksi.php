<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use hashFactory;

    protected $table='transaksis';
    protected $fillable=[
        'kode_transaksi',
        'user_id',
        'mobil_id',
        'tanggal_mulai',
        'tanggal_rencana_kembali',
        'tanggal_kembali',
        'total_harga',
        'denda',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function mobil(){
        return $this->belongsTo(Mobil::class);
    }
}
