<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // MAKANAN UTAMA
            [
                'nama_menu' => 'Nasi Goreng Spesial',
                'detail_menu' => 'Nasi goreng dengan telur, ayam, seafood dan sayuran segar',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 35000
            ],
            [
                'nama_menu' => 'Mie Ayam Bakso',
                'detail_menu' => 'Mie dengan topping ayam, bakso, dan kuah kaldu sapi',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 28000
            ],
            [
                'nama_menu' => 'Ayam Bakar Taliwang',
                'detail_menu' => 'Ayam bakar khas Lombok dengan sambal taliwang pedas',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 45000
            ],
            [
                'nama_menu' => 'Ikan Gurame Asam Manis',
                'detail_menu' => 'Ikan gurame segar dengan saus asam manis dan sayuran',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 55000
            ],
            [
                'nama_menu' => 'Rendang Daging Sapi',
                'detail_menu' => 'Rendang daging sapi empuk dengan bumbu rempah tradisional',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 48000
            ],
            [
                'nama_menu' => 'Gado-Gado Betawi',
                'detail_menu' => 'Sayuran segar dengan bumbu kacang khas Betawi',
                'kategori' => 'Makanan Utama',
                'stok' => 'Tersedia',
                'harga' => 25000
            ],

            // APPETIZER
            [
                'nama_menu' => 'Lumpia Semarang',
                'detail_menu' => 'Lumpia isi rebung, telur, dan ayam dengan saus kacang',
                'kategori' => 'Appetizer',
                'stok' => 'Tersedia',
                'harga' => 15000
            ],
            [
                'nama_menu' => 'Kerupuk Udang',
                'detail_menu' => 'Kerupuk udang renyah sebagai pembuka selera',
                'kategori' => 'Appetizer',
                'stok' => 'Tersedia',
                'harga' => 8000
            ],
            [
                'nama_menu' => 'Tahu Isi Bandung',
                'detail_menu' => 'Tahu goreng isi sayuran dengan saus kacang',
                'kategori' => 'Appetizer',
                'stok' => 'Tersedia',
                'harga' => 12000
            ],

            // MINUMAN
            [
                'nama_menu' => 'Es Teh Manis',
                'detail_menu' => 'Teh manis dingin segar',
                'kategori' => 'Minuman',
                'stok' => 'Tersedia',
                'harga' => 8000
            ],
            [
                'nama_menu' => 'Es Jeruk Peras',
                'detail_menu' => 'Jeruk peras segar dengan es batu',
                'kategori' => 'Minuman',
                'stok' => 'Tersedia',
                'harga' => 12000
            ],
            [
                'nama_menu' => 'Jus Alpukat',
                'detail_menu' => 'Jus alpukat creamy dengan susu dan gula aren',
                'kategori' => 'Minuman',
                'stok' => 'Tersedia',
                'harga' => 18000
            ],
            [
                'nama_menu' => 'Es Cendol',
                'detail_menu' => 'Minuman tradisional dengan cendol, santan, dan gula merah',
                'kategori' => 'Minuman',
                'stok' => 'Tersedia',
                'harga' => 15000
            ],
            [
                'nama_menu' => 'Kopi Tubruk',
                'detail_menu' => 'Kopi hitam tradisional dengan gula batu',
                'kategori' => 'Minuman',
                'stok' => 'Tersedia',
                'harga' => 10000
            ],

            // DESSERT
            [
                'nama_menu' => 'Es Krim Goreng',
                'detail_menu' => 'Es krim vanilla dilapisi tepung roti dan digoreng',
                'kategori' => 'Dessert',
                'stok' => 'Tersedia',
                'harga' => 20000
            ],
            [
                'nama_menu' => 'Pisang Bakar Keju',
                'detail_menu' => 'Pisang bakar dengan topping keju dan susu kental manis',
                'kategori' => 'Dessert',
                'stok' => 'Tersedia',
                'harga' => 15000
            ],
            [
                'nama_menu' => 'Klepon',
                'detail_menu' => 'Kue tradisional isi gula merah dengan kelapa parut',
                'kategori' => 'Dessert',
                'stok' => 'Tersedia',
                'harga' => 12000
            ],

            // MENU SPESIAL (Limited)
            [
                'nama_menu' => 'Lobster Bakar Mentega',
                'detail_menu' => 'Lobster segar bakar dengan mentega dan herbs',
                'kategori' => 'Menu Spesial',
                'stok' => 'Habis', // Contoh menu habis
                'harga' => 120000
            ],
            [
                'nama_menu' => 'Bebek Goreng Kremes',
                'detail_menu' => 'Bebek goreng dengan kremes dan lalapan segar',
                'kategori' => 'Menu Spesial',
                'stok' => 'Tersedia',
                'harga' => 65000
            ]
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        $this->command->info('✅ Menu seeder completed - ' . count($menus) . ' menus created');
    }
}
