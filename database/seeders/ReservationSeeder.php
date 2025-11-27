<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Meja;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $mejas = Meja::all();
        $menus = Menu::where('stok', 'Tersedia')->get();
        
        if ($mejas->isEmpty() || $menus->isEmpty()) {
            $this->command->warn('⚠️ No tables or menus found. Please run MejaSeeder and MenuSeeder first.');
            return;
        }

        // Sample reservations untuk testing
        $reservations = [
            [
                'nama_pemesan' => 'Budi Santoso',
                'no_hp' => '081234567890',
                'tanggal_reservasi' => Carbon::today(),
                'jam_reservasi' => '19:00',
                'jumlah_orang' => 4,
                'meja_id' => $mejas->first()->id,
                'total_pembayaran' => 150000,
                'catatan' => 'Minta tempat yang tenang',
                'status' => 'Diterima',
                'status_pembayaran' => 'dp'
            ],
            [
                'nama_pemesan' => 'Siti Nurhaliza',
                'no_hp' => '081234567891',
                'tanggal_reservasi' => Carbon::today()->addDay(),
                'jam_reservasi' => '18:30',
                'jumlah_orang' => 2,
                'meja_id' => $mejas->skip(1)->first()->id,
                'total_pembayaran' => 85000,
                'catatan' => 'Anniversary dinner',
                'status' => 'Menunggu',
                'status_pembayaran' => 'belum bayar'
            ],
            [
                'nama_pemesan' => 'Ahmad Wijaya',
                'no_hp' => '081234567892',
                'tanggal_reservasi' => Carbon::tomorrow(),
                'jam_reservasi' => '20:00',
                'jumlah_orang' => 6,
                'meja_id' => $mejas->skip(2)->first()->id,
                'total_pembayaran' => 280000,
                'catatan' => 'Acara keluarga',
                'status' => 'Diterima',
                'status_pembayaran' => 'dp'
            ]
        ];

        foreach ($reservations as $reservationData) {
            $reservation = Reservation::create($reservationData);
            
            // Attach random menus to reservation
            $randomMenus = $menus->random(rand(2, 4));
            foreach ($randomMenus as $menu) {
                $quantity = rand(1, 3);
                $reservation->menus()->attach($menu->id_menu, [
                    'jumlah' => $quantity,
                    'harga_saat_pesan' => $menu->harga,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        $this->command->info('✅ Reservation seeder completed - ' . count($reservations) . ' reservations created');
    }
}
