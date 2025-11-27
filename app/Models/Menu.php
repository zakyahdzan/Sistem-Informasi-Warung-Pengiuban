<?php

// ========================================
// MODEL MENU - FIXED
// ========================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'nama_menu', 
        'detail_menu', 
        'kategori', 
        'stok', 
        'harga'
    ];

    protected $casts = [
        'harga' => 'integer'
    ];

    // Relasi ke gambar menu
    public function gambar()
    {
        return $this->hasMany(GambarMenu::class, 'id_menu', 'id_menu');
    }

    // FIXED: Relasi ke reservations dengan pivot columns yang benar
    public function reservations()
    {
        return $this->belongsToMany(
            Reservation::class,
            'menu_reservation',    // Table pivot
            'menu_id',            // foreign key untuk menu (references id_menu)
            'reservation_id'      // foreign key untuk reservation
        )->withPivot('jumlah', 'harga_saat_pesan') // FIXED: 'jumlah' bukan 'quantity'
         ->withTimestamps();
    }

    // Helper methods
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function isAvailable()
    {
        return $this->stok === 'Tersedia';
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('stok', 'Tersedia');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('kategori', $category);
    }

    // Helper untuk update stok
    public function setStokHabis()
    {
        $this->update(['stok' => 'Habis']);
    }

    public function setStokTersedia()
    {
        $this->update(['stok' => 'Tersedia']);
    }
}