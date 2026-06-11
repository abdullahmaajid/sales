<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_title', 'value' => 'Daihatsu Wonosobo - Banjarnegara'],
            ['key' => 'hero_image', 'value' => 'https://picsum.photos/id/1071/1920/1080'],
            ['key' => 'hero_title', 'value' => 'Wujudkan Impian <br> <span class="text-primary bg-none bg-clip-border drop-shadow-lg">Mobil Daihatsu</span> Anda'],
            ['key' => 'hero_subtitle', 'value' => 'Dapatkan harga terbaik, proses kredit mudah, dan layanan purna jual terpercaya. <strong class="text-white font-medium">Cash & Kredit dengan DP ringan.</strong>'],
            
            // Sales Profile
            ['key' => 'sales_name', 'value' => 'Ade Fatchurochman'],
            ['key' => 'sales_title', 'value' => 'Senior Sales Exec.'],
            ['key' => 'sales_phone', 'value' => '085227888956'],
            ['key' => 'sales_wa_number', 'value' => '6285227888956'],
            ['key' => 'sales_email', 'value' => 'daihatsubanjarnegara@gmail.com'],
            ['key' => 'sales_description', 'value' => 'Saya siap membantu Anda mendapatkan penawaran terbaik, proses cepat, dan pengiriman unit tepat waktu ke garasi Anda.'],
            ['key' => 'sales_photo', 'value' => ''], // Can be uploaded later
            
            // Social Media
            ['key' => 'social_facebook', 'value' => '#'],
            ['key' => 'social_instagram', 'value' => '#'],
            
            // SEO & Footer
            ['key' => 'footer_description', 'value' => 'Dealer Resmi Daihatsu area Wonosobo, Banjarnegara, dan sekitarnya. Melayani pembelian cash & credit dengan harga dan pelayanan terbaik.'],
            ['key' => 'seo_coverage', 'value' => 'Daihatsu Wonosobo, Daihatsu Banjarnegara, Daihatsu Purbalingga, Daihatsu Purwokerto, Daihatsu Cilacap, Daihatsu Kebumen, Daihatsu Purworejo, Daihatsu Magelang, Daihatsu Temanggung, Daihatsu Wonosobo Promo, Harga Daihatsu Wonosobo, Kredit Mobil Daihatsu Banjarnegara, Dealer Resmi Daihatsu Jawa Tengah, Daihatsu Ayla Wonosobo, Daihatsu Sigra Banjarnegara, Daihatsu Xenia Purwokerto, Daihatsu Terios Cilacap, Gran Max Pick Up Wonosobo, Sales Daihatsu Terbaik, Promo Daihatsu Akhir Tahun, Dealer Daihatsu Terdekat, Kredit Syariah Daihatsu, DP Ringan Daihatsu, Tukar Tambah Daihatsu.'],
            ['key' => 'seo_network', 'value' => 'Toyota Wonosobo, Honda Banjarnegara, Suzuki Purwokerto, Mitsubishi Cilacap, Wuling Magelang, Hyundai Purworejo, Isuzu Banyumas, Kia Jawa Tengah.'],
            
            // App Layout Options
            ['key' => 'leasing_partners', 'value' => 'BCA Finance,Adira Finance,MANDIRI TUNAS,ACC Finance,Clipan Finance,OTO Kredit'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], ['value' => $setting['value']]);
        }
    }
}
