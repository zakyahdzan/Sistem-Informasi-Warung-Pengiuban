<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GambarFasilitas extends Model
{
    protected $fillable = ['fasilitas_id', 'gambar'];

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class);
    }
}
