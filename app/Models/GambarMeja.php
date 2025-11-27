<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GambarMeja extends Model
{
    use HasFactory;

    protected $fillable = ['meja_id', 'gambar'];

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }
}
