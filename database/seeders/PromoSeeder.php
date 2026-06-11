<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promo;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        Promo::create([
            'title' => 'Program Penjualan Daihatsu Akhir Tahun',
            'description' => 'Nikmati program penjualan Daihatsu sekarang juga. DP Ringan mulai 10% dan cicilan super hemat.',
            'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'is_active' => true,
        ]);

        Promo::create([
            'title' => 'Cashback Khusus Trade-In',
            'description' => 'Tukar tambah mobil lama Anda dengan mobil Daihatsu baru dan dapatkan extra cashback hingga 5 Juta Rupiah.',
            'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'is_active' => true,
        ]);
    }
}
