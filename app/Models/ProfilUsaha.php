<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfilUsaha extends Model
{
    protected $table = 'profil_usaha';
    protected $fillable = [
        'nama_usaha', 'deskripsi', 'alamat', 'nomor_telepon', 'email',
        'instagram','facebook','tiktok',
        'jambuka', 'maps_link', 'foto_usaha_1', 'foto_usaha_2', 'foto_usaha_3'
    ];
}
