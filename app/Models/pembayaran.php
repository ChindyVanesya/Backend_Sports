<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';
    protected $primaryKey = 'id';
     protected $fillable = ['penyewaan_id', 'tanggal_pembayaran'];


     
    public function penyewaan()
    {
            return $this->belongsTo(penyewaan::class, 'penyewaan_id');
    }
}