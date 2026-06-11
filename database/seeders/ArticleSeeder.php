<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => 'Rekomendasi Mobil untuk Pengusaha UMKM yang Praktis dan Ekonomis',
            'content' => 'Bagi pengusaha UMKM, kendaraan bukan sekadar alat transportasi, melainkan aset penting untuk operasional bisnis. Daihatsu Gran Max Pick Up dan Minibus adalah pilihan terbaik dengan kapasitas angkut besar, bahan bakar irit, dan mesin bandel.',
            'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'published_at' => now()->subDays(2),
        ]);

        Article::create([
            'title' => 'Mulai Usaha Setelah Pensiun? Gran Max PU Siap Dukung Usaha Anda!',
            'content' => 'Masa pensiun bukan akhir dari segalanya. Justru, Anda memiliki lebih banyak waktu untuk mengelola bisnis impian. Gran Max Pick Up hadir sebagai mitra bisnis yang tangguh dan mudah dirawat, cocok untuk usaha distribusi atau toko kelontong.',
            'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'published_at' => now()->subDays(5),
        ]);

        Article::create([
            'title' => 'Membangun Kesadaran Sejak Dini, Ini Penjelasan Sales Force Daihatsu',
            'content' => 'Dalam rangka meningkatkan kesadaran masyarakat tentang pentingnya keselamatan berkendara, Sales Force Daihatsu Wonosobo mengadakan program edukasi ke sekolah-sekolah dan komunitas. Fitur Advanced Safety Assist (ASA) di Daihatsu Rocky dan Xenia menjadi sorotan utama.',
            'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'published_at' => now()->subDays(10),
        ]);
    }
}
