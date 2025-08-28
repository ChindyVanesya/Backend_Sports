<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategoriLapangan extends Model
{
    use HasFactory;
    protected $table = 'kategori_lapangans';

    protected $primaryKey = 'id';

    public $timestamps;

    protected $fillable = [
        'nama_kategori',
        'gambar',
    ];
}