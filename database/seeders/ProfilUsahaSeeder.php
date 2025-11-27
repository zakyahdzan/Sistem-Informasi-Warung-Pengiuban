<?php

namespace Database\Seeders;

use App\Models\ProfilUsaha;
use Illuminate\Database\Seeder;

class ProfilUsahaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilUsaha::create([
            'nama_usaha' => 'Rumah Makan Farhan',
            'deskripsi' => 'Rumah makan keluarga yang menyajikan masakan tradisional Indonesia dengan cita rasa autentik dan pelayanan terbaik sejak 1995.',
            'alamat' => 'Jl. Raya Kuliner No. 123, Surabaya, Jawa Timur',
            'nomor_telepon' => '031-123456789',
            'email' => 'info@rumahmakan-farhan.com',
            // 'jam_buka' => '09:00',
            // 'jam_tutup' => '22:00',
            'maps_link' => 'https://goo.gl/maps/example123',
            'instagram' => '@rumahmakan_farhan',
            'facebook' => 'Rumah Makan Farhan Official',
            // 'whatsapp' => '6281234567890'
        ]);

        $this->command->info('✅ Profil Usaha seeder completed');
    }
}
