<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GambarMenu extends Model
{
    use HasFactory;

    protected $table = 'gambar_menu';
    protected $primaryKey = 'id_gambar';

    protected $fillable = [
        'id_menu',
        'gambar'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}