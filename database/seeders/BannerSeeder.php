<?php

namespace Database\Seeders;

use App\Models\Banner;
use Database\Seeders\Support\PlaceholderAssetGenerator;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Semakin Mudah Beli Motor Bekas Sejak 1981',
                'subtitle' => null,
                'image_path' => file_exists(public_path('images/banners/banner-beli-motor-landscape.png'))
                    ? 'images/banners/banner-beli-motor-landscape.png'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-showroom.svg',
                        'SEMAKIN MUDAH BELI MOTOR BEKAS',
                        'Dikenal Sejak 1981 — Kualitas Terbaik Se-Jabar',
                        '#1E3A8A'
                    ),
                'cta_text' => 'Lihat Katalog Motor',
                'cta_link' => '/katalog',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Pusat Motor Bekas Terbesar & Terpercaya Se-Jabar',
                'subtitle' => null,
                'image_path' => file_exists(public_path('images/banners/banner-showroom-landscape.png'))
                    ? 'images/banners/banner-showroom-landscape.png'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-kredit.svg',
                        'PUSAT MOTOR BEKAS TERPERCAYA',
                        'Kualitas Terbaik Se-Jabar Sejak 1981',
                        '#068436'
                    ),
                'cta_text' => 'Jelajahi Katalog Unit',
                'cta_link' => '/katalog',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Anda Jual, Kami Beli! Semua Merk & Tipe',
                'subtitle' => null,
                'image_path' => file_exists(public_path('images/banners/banner-jual-motor-merah-landscape.png'))
                    ? 'images/banners/banner-jual-motor-merah-landscape.png'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-tradein.svg',
                        'ANDA JUAL, KAMI BELI!',
                        'Apapun Motor Anda, Pasti Kami Beli Tinggi',
                        '#D90416'
                    ),
                'cta_text' => 'Jual Motor Sekarang',
                'cta_link' => '/jual-motor',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Gak Repot Keliling! Anda Jual Motor, Biar Kami yang Datang',
                'subtitle' => null,
                'image_path' => file_exists(public_path('images/banners/banner-jual-motor-jemput-landscape.png'))
                    ? 'images/banners/banner-jual-motor-jemput-landscape.png'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-tradein.svg',
                        'ANDA JUAL MOTOR, BIAR KAMI YANG DATANG',
                        'KM Rendah & Tahun Muda Pasti Kami Beli Tinggi',
                        '#066B7A'
                    ),
                'cta_text' => 'Ajukan Jual Motor',
                'cta_link' => '/jual-motor',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(
                ['sort_order' => $banner['sort_order']],
                $banner
            );
        }
    }
}
