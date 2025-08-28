<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategoriPembayaran extends Model
{
    use HasFactory;
        protected $table = 'kategori_pembayarans';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_metode',
        'gambar_qr'
    ];
}