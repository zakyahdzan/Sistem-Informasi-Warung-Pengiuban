<?php

// ========================================
// MODEL RESERVATION - FIXED
// ========================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';

    protected $fillable = [
        'nama_pemesan',
        'email',
        'no_hp',
        'tanggal_reservasi',
        'jam_reservasi',
        'jumlah_orang',
        'meja_id',
        'total_pembayaran',
        'jumlah_dp',
        'bukti_pembayaran',
        'status_pembayaran',
        'kode_invoice',
        'catatan',
        'status',
        'catatan_pembayaran', // ADDED: untuk catatan upload bukti
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
        'total_pembayaran' => 'decimal:2',
        'jumlah_dp' => 'decimal:2',
    ];

    // Relasi ke meja
    public function meja()
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }

    // Alias untuk konsistensi
    public function table()
    {
        return $this->meja();
    }

    // FIXED: Relasi ke menus dengan pivot columns yang benar
    public function menus()
    {
        return $this->belongsToMany(
            Menu::class,
            'menu_reservation',    // Table pivot
            'reservation_id',      // foreign key untuk reservation
            'menu_id',            // foreign key untuk menu (references id_menu)
            'id',                 // local key reservation
            'id_menu'             // local key menu
        )->withPivot('jumlah', 'harga_saat_pesan') // FIXED: 'jumlah' bukan 'quantity'
         ->withTimestamps();
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($reservation) {
            if (empty($reservation->kode_invoice)) {
                $reservation->kode_invoice = 'INV-' . strtoupper(uniqid());
            }
            
            if (empty($reservation->status)) {
                $reservation->status = 'Menunggu';
            }

            if (empty($reservation->status_pembayaran)) {
                $reservation->status_pembayaran = 'belum bayar';
            }

            // Auto calculate DP 50%
            if (empty($reservation->jumlah_dp) && !empty($reservation->total_pembayaran)) {
                $reservation->jumlah_dp = $reservation->total_pembayaran * 0.5;
            }
        });
    }

    // Helper methods
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_pembayaran, 0, ',', '.');
    }

    public function getFormattedDpAttribute()
    {
        return 'Rp ' . number_format($this->jumlah_dp, 0, ',', '.');
    }

    // FIXED: Update untuk menggunakan 'jumlah' bukan 'quantity'
    public function calculateTotalFromMenus()
    {
        return $this->menus->sum(function ($menu) {
            return $menu->pivot->jumlah * ($menu->pivot->harga_saat_pesan ?? $menu->harga);
        });
    }

    // FIXED: Update untuk menggunakan 'jumlah'
    public function getMenuSummary()
    {
        if ($this->menus->isEmpty()) {
            return 'Tidak ada menu';
        }

        $menuTexts = [];
        foreach ($this->menus as $menu) {
            $menuTexts[] = $menu->nama_menu . ' (' . $menu->pivot->jumlah . 'x)';
        }
        return implode(', ', $menuTexts);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_reservasi', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('tanggal_reservasi', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    // Method untuk cek konflik jadwal
    public function scopeConflictingReservations($query, $mejaId, $tanggal, $jam, $excludeId = null)
    {
        $query = $query->where('meja_id', $mejaId)
                      ->where('tanggal_reservasi', $tanggal)
                      ->where('jam_reservasi', $jam)
                      ->whereIn('status', ['Menunggu', 'Diterima']);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query;
    }

    // Static method untuk cek availability
    public static function isTimeSlotAvailable($mejaId, $tanggal, $jam, $excludeId = null)
    {
        return !self::conflictingReservations($mejaId, $tanggal, $jam, $excludeId)->exists();
    }

    // Get booked time slots
    public static function getBookedTimeSlots($mejaId, $tanggal)
    {
        return self::where('meja_id', $mejaId)
                  ->where('tanggal_reservasi', $tanggal)
                  ->whereIn('status', ['Menunggu', 'Diterima'])
                  ->pluck('jam_reservasi')
                  ->map(function($time) {
                      // Format konsisten H:i
                      return \Carbon\Carbon::createFromFormat('H:i:s', $time)->format('H:i');
                  })
                  ->toArray();
    }

    // Get available time slots
    public static function getAvailableTimeSlots($mejaId, $tanggal)
    {
        $allTimeSlots = [
            '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
            '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
            '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
            '18:00', '18:30', '19:00', '19:30', '20:00', '20:30',
            '21:00', '21:30', '22:00'
        ];

        $bookedSlots = self::getBookedTimeSlots($mejaId, $tanggal);
        
        // Filter untuk hari ini - minimal 1 jam dari sekarang
        $availableSlots = array_diff($allTimeSlots, $bookedSlots);
        
        if (\Carbon\Carbon::parse($tanggal)->isToday()) {
            $currentTime = now();
            $availableSlots = array_filter($availableSlots, function($slot) use ($currentTime) {
                $slotTime = \Carbon\Carbon::createFromFormat('H:i', $slot);
                return $slotTime->gt($currentTime->addHour());
            });
        }
        
        return array_values($availableSlots);
    }
}