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
                'title' => 'Pusat Motor Bekas KM Rendah & Bergaransi di Bandung',
                'subtitle' => 'Ratusan pilihan unit siap pakai, surat lengkap asli, dan garansi mesin 30 hari di Jl. Otista No. 128.',
                'image_path' => file_exists(public_path('images/banners/banner-showroom.jpg'))
                    ? 'images/banners/banner-showroom.jpg'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-showroom.svg',
                        'SHOWROOM TERPERCAYA BANDUNG',
                        'Motor Bekas Berkualitas Siap Pakai',
                        '#EA580C'
                    ),
                'cta_text' => 'Lihat Katalog Unit',
                'cta_link' => '#katalog-motor',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Garansi Mesin 30 Hari & Surat Lengkap 100% Asli',
                'subtitle' => 'Setiap unit motor bekas telah lulus inspeksi 50 titik mekanik showroom dengan jaminan BPKB & STNK asli bebas sengketa.',
                'image_path' => file_exists(public_path('images/banners/banner-kredit.jpg'))
                    ? 'images/banners/banner-kredit.jpg'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-kredit.svg',
                        'GARANSI MESIN 30 HARI',
                        'Inspeksi 50 Titik & Surat Resmi',
                        '#1D4ED8'
                    ),
                'cta_text' => 'Jelajahi Katalog Motor',
                'cta_link' => '/katalog',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Jual Motor Cash Instan atau Tukar Tambah Tanpa Ribet',
                'subtitle' => 'Inspeksi transparan langsung oleh tim appraisal berpengalaman, proses cepat, dana langsung cair di tempat.',
                'image_path' => file_exists(public_path('images/banners/banner-tradein.jpg'))
                    ? 'images/banners/banner-tradein.jpg'
                    : PlaceholderAssetGenerator::ensureBannerImage(
                        'banners/banner-tradein.svg',
                        'CASH INSTAN & TUKAR TAMBAH',
                        'Penilaian Fair & Transparan',
                        '#0F766E'
                    ),
                'cta_text' => 'Ajukan Jual Motor',
                'cta_link' => '/jual-motor',
                'is_active' => true,
                'sort_order' => 3,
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
