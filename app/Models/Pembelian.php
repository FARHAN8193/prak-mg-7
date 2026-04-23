<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    

    protected $table = 'pembelians';

    protected $fillable = ['pembeli_id', 'tanggal_pembelian', 'total_harga'];

    // 🔗 Relasi ke Pembeli
    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class);
    }

    // 🔗 Relasi ke Detail Pembelian
    public function details()
    {
        return $this->hasMany(PembelianDetail::class);
    }

    public function pembelians()
    {
    return $this->hasMany(Pembelian::class);
    }
    
}
