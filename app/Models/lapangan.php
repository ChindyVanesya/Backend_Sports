<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lapangan extends Model
{
    use HasFactory;
    protected $table = 'lapangans';
      protected $fillable = [
        'nama_lapangan', 'kategori_id', 'lokasi', 'fasilitas',
        'harga_perjam', 'gambar', 'hari_buka', 'jam_buka', 'jam_tutup'
    ];


    protected $casts = [
        'gambar' => 'array',
    ];

      public function kategori()
    {
        return $this->belongsTo(KategoriLapangan::class, 'kategori_id');
    }
}