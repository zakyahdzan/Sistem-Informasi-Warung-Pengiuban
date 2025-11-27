<?php

namespace Database\Seeders;

use App\Models\Meja;
use Illuminate\Database\Seeder;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        $mejas = [
            // VIP Tables
            ['nomor_meja' => 'VIP-01', 'kapasitas_meja' => 8, 'status' => 'tersedia'],
            ['nomor_meja' => 'VIP-02', 'kapasitas_meja' => 6, 'status' => 'tersedia'],
            
            // Regular Tables
            ['nomor_meja' => 'A-01', 'kapasitas_meja' => 4, 'status' => 'tersedia'],
            ['nomor_meja' => 'A-02', 'kapasitas_meja' => 4, 'status' => 'tersedia'],
            ['nomor_meja' => 'A-03', 'kapasitas_meja' => 2, 'status' => 'tersedia'],
            ['nomor_meja' => 'A-04', 'kapasitas_meja' => 2, 'status' => 'tersedia'],
            
            ['nomor_meja' => 'B-01', 'kapasitas_meja' => 6, 'status' => 'tersedia'],
            ['nomor_meja' => 'B-02', 'kapasitas_meja' => 4, 'status' => 'tersedia'],
            ['nomor_meja' => 'B-03', 'kapasitas_meja' => 4, 'status' => 'tersedia'],
            ['nomor_meja' => 'B-04', 'kapasitas_meja' => 2, 'status' => 'tersedia'],
            
            // Outdoor Tables
            ['nomor_meja' => 'OUT-01', 'kapasitas_meja' => 4, 'status' => 'tersedia'],
            ['nomor_meja' => 'OUT-02', 'kapasitas_meja' => 6, 'status' => 'tersedia'],
        ];

        foreach ($mejas as $meja) {
            Meja::create($meja);
        }

        $this->command->info('✅ Meja seeder completed - ' . count($mejas) . ' tables created');
    }
}

