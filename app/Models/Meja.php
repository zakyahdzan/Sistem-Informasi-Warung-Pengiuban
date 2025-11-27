<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    protected $table = 'mejas'; // Pastikan sama dengan nama tabel

    protected $fillable = [
        'nomor_meja',
        'kapasitas_meja',
        'status',
    ];
    public function gambarMejas()
    {
        return $this->hasMany(GambarMeja::class);
    }
    // Relasi Meja ke Reservation (satu meja bisa banyak reservasi)
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
