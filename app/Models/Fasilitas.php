<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;
    protected $fillable = ['nama_fasilitas', 'deskripsi'];

    public function gambar()
    {
        return $this->hasMany(GambarFasilitas::class);
    }
}
