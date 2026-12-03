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
                'image_path' => PlaceholderAssetGenerator::ensureBannerImage(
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
                'title' => 'Simulasi Kredit Transparan 4 Mitra Leasing Resmi',
                'subtitle' => 'Bandingkan langsung cicilan FIFGROUP, ADIRA, WOM, dan OTO Finance mulai DP ringan proses cepat.',
                'image_path' => PlaceholderAssetGenerator::ensureBannerImage(
                    'banners/banner-kredit.svg',
                    'KREDIT MUDAH & CEPAT',
                    'Bandingkan 4 Leasing Sekaligus',
                    '#1D4ED8'
                ),
                'cta_text' => 'Hitung Simulasi Kredit',
                'cta_link' => '/info-kredit',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Jual Motor Cash Instan atau Tukar Tambah Tanpa Ribet',
                'subtitle' => 'Cek estimasi harga otomatis secara online, inspeksi transparan, dana langsung cair di tempat.',
                'image_path' => PlaceholderAssetGenerator::ensureBannerImage(
                    'banners/banner-tradein.svg',
                    'CASH INSTAN & TUKAR TAMBAH',
                    'Taksiran Harga Fair & Transparan',
                    '#0F766E'
                ),
                'cta_text' => 'Cek Taksiran Motor',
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
