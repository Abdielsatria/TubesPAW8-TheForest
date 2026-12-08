<?php

namespace Database\Seeders;

use App\Models\Wahana;
use Illuminate\Database\Seeder;

class WahanaSeeder extends Seeder
{
    public function run(): void
    {
        $wahanas = [
            [
                'judul' => 'Air Pegunungan Alami',
                'tagline' => 'SEGAR & MENENANGKAN',
                'deskripsi' => 'Rasakan sensasi air alami dengan suasana hijau yang menenangkan—cocok untuk refreshing keluarga.',
                'foto' => 'images/hero.jpg',
                'tags' => ['Air Dingin Alami', 'Taman Bermain Kolam'],
            ],
            [
                'judul' => 'Kolam Teduh Beratap',
                'tagline' => 'BEBAS HUJAN & PANAS',
                'deskripsi' => 'Spot kolam utama dengan kedalaman 120 cm. Cocok untuk bersantai dan berenang santai tanpa takut terik.',
                'foto' => 'images/hero.jpg',
                'tags' => ['Kolam Dengan Atap', 'Bebas Terik & Hujan'],
            ],
            [
                'judul' => 'Kolam Umum & Wanita',
                'tagline' => 'AMAN UNTUK SEMUA USIA',
                'deskripsi' => 'Area umum dan area wanita terpisah agar privasi terjaga tanpa khawatir. Zona bebas kamera dokumentasi.',
                'foto' => 'images/hero.jpg',
                'tags' => ['Penjaga Kolam Sigap', 'Privasi Terjamin'],
            ],
            [
                'judul' => 'Taman Dinosaurus',
                'tagline' => 'NYEMIL & BERSANTAI',
                'deskripsi' => 'Rasakan indahnya taman alami dengan adanya dinosaurus dan spot santai keluarga.',
                'foto' => 'images/hero.jpg',
                'tags' => ['Patung Dinosaurus Interaktif', 'Taman Asri'],
            ],
        ];

        foreach ($wahanas as $item) {
            Wahana::create($item);
        }
    }
}