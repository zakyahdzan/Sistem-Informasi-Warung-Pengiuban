<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranKritik extends Model
{
    use HasFactory;

    protected $table = 'saran_kritik';
    protected $primaryKey = 'id_saran';
    protected $fillable = ['nama_pelanggan', 'email', 'tanggal', 'saran'];
}
