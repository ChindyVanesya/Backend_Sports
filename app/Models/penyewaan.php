<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaans';
    protected $primaryKey = 'id';

      protected $fillable = [
        'user_id', 'lapangan_id', 'metode_id',
        'tanggal', 'jam_sewa', 'durasi',
        'total_sewa', 'status'
    ];

    protected $casts = [
        'jam_sewa' => 'array',
    ];

        public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        public function lapangan()
    {
        return $this->belongsTo(lapangan::class, 'lapangan_id');
    }
        public function metode()
    {
        return $this->belongsTo(kategoriPembayaran::class, 'metode_id');
    }
}