<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class MenuReservation extends Model
{

    protected $table = 'menu_reservation';

    protected $fillable = [
        'reservation_id',
        'menu_id',
        'jumlah',
    ];

    // Relasi ke Reservation
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    // Relasi ke Menu
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
