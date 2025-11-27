<?php

// File: database/seeders/TestReservationSeeder.php
// php artisan make:seeder TestReservationSeeder

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Meja;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TestReservationSeeder extends Seeder
{
    public function run(): void
    {
        $mejas = Meja::all();
        $menus = Menu::where('stok', 'Tersedia')->get();
        
        if ($mejas->isEmpty() || $menus->isEmpty()) {
            $this->command->warn('⚠️ No tables or menus found.');
            return;
        }

        // Test reservations untuk demo time slot blocking
        $testReservations = [
            // Meja 1 - Today
            [
                'nama_pemesan' => 'Test User 1',
                'no_hp' => '081234567001',
                'tanggal_reservasi' => Carbon::today(),
                'jam_reservasi' => '19:00', // Block jam 19:00
                'jumlah_orang' => 4,
                'meja_id' => $mejas->first()->id,
                'total_pembayaran' => 100000,
                'catatan' => 'Test blocking jam 19:00',
                'status' => 'Diterima' // Will block this slot
            ],
            [
                'nama_pemesan' => 'Test User 2',
                'no_hp' => '081234567002',
                'tanggal_reservasi' => Carbon::today(),
                'jam_reservasi' => '20:00', // Block jam 20:00  
                'jumlah_orang' => 2,
                'meja_id' => $mejas->first()->id,
                'total_pembayaran' => 75000,
                'catatan' => 'Test blocking jam 20:00',
                'status' => 'Menunggu' // Will block this slot
            ],
            
            // Meja 2 - Tomorrow
            [
                'nama_pemesan' => 'Test User 3',
                'no_hp' => '081234567003',
                'tanggal_reservasi' => Carbon::tomorrow(),
                'jam_reservasi' => '18:30',
                'jumlah_orang' => 6,
                'meja_id' => $mejas->skip(1)->first()->id,
                'total_pembayaran' => 150000,
                'catatan' => 'Test tomorrow booking',
                'status' => 'Diterima'
            ],
            
            // Test cancelled reservation (should NOT block)
            [
                'nama_pemesan' => 'Test User 4 (Cancelled)',
                'no_hp' => '081234567004',
                'tanggal_reservasi' => Carbon::today(),
                'jam_reservasi' => '21:00',
                'jumlah_orang' => 2,
                'meja_id' => $mejas->first()->id,
                'total_pembayaran' => 50000,
                'catatan' => 'Test cancelled - should not block',
                'status' => 'Ditolak' // Will NOT block this slot
            ]
        ];

        foreach ($testReservations as $reservationData) {
            $reservation = Reservation::create($reservationData);
            
            // Attach random menu
            $randomMenu = $menus->random();
            $reservation->menus()->attach($randomMenu->id_menu, [
                'jumlah' => rand(1, 3),
                'harga_saat_pesan' => $randomMenu->harga
            ]);
        }

        $this->command->info('✅ Test reservations created for time slot blocking demo');
        $this->command->info('📅 Blocked slots for table 1 today: 19:00, 20:00');
        $this->command->info('📅 Available slot: 21:00 (cancelled reservation should not block)');
    }
}

// ========================================
// CARA JALANKAN SEEDER
// ========================================

// 1. Buat seeder file:
// php artisan make:seeder TestReservationSeeder

// 2. Copy code di atas ke file seeder

// 3. Jalankan seeder:
// php artisan db:seed --class=TestReservationSeeder

// 4. Test di browser:
// - Pilih meja pertama 
// - Pilih tanggal hari ini
// - Lihat dropdown jam: 19:00 dan 20:00 harus disabled
// - Jam 21:00 harus tersedia (status ditolak tidak block)