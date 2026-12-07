<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use App\Models\MotorcyclePhoto;
use App\Models\User;
use Database\Seeders\Support\PlaceholderAssetGenerator;
use Illuminate\Database\Seeder;

class MotorcycleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $owner = User::query()->where('role', User::ROLE_OWNER)->first();
        $creatorId = $admin?->id ?? $owner?->id;

        $units = [
            [
                'brand' => 'Honda', 'model' => 'Vario 160 ABS Grande', 'style' => 'Matic',
                'year' => 2023, 'color' => 'Matte Black', 'mileage' => 6800, 'engine_cc' => 160,
                'plate_number' => 'D 4821 VAF', 'frame_number' => 'MH1KF0119PK104821',
                'engine_number' => 'KF01E1104821', 'tax_status' => 'Hidup s.d. Agu 2027',
                'price' => 24800000, 'highlight_badge' => 'KM Rendah', 'status' => 'ready',
                'accent' => '#1E3A8A', 'photo_key' => 'honda-vario-160',
                'description' => 'Unit mulus tangan pertama Kota Bandung, servis rutin AHASS, ban tebal, kunci keyless 2 pcs, surat lengkap BPKB/STNK/Faktur asli.',
            ],
            [
                'brand' => 'Yamaha', 'model' => 'NMAX 155 Connected ABS', 'style' => 'Matic',
                'year' => 2023, 'color' => 'Prestige Silver', 'mileage' => 8400, 'engine_cc' => 155,
                'plate_number' => 'D 6190 ZBC', 'frame_number' => 'MH3SG5620PK206190',
                'engine_number' => 'G3L8E0206190', 'tax_status' => 'Hidup s.d. Okt 2027',
                'price' => 29500000, 'highlight_badge' => 'Unit Pilihan', 'status' => 'ready',
                'accent' => '#0F766E', 'photo_key' => 'yamaha-nmax-155',
                'description' => 'NMAX Connected ABS kondisi istimewa, mesin halus responsif, CVT senyap, cocok untuk harian dan touring Lembang-Ciwidey.',
            ],
            [
                'brand' => 'Honda', 'model' => 'PCX 160 ABS RoadSync', 'style' => 'Matic',
                'year' => 2024, 'color' => 'Pearl White', 'mileage' => 4200, 'engine_cc' => 160,
                'plate_number' => 'D 2914 UDA', 'frame_number' => 'MH1KF7125RK302914',
                'engine_number' => 'KF71E1302914', 'tax_status' => 'Hidup s.d. Jan 2028',
                'price' => 31900000, 'highlight_badge' => 'KM Rendah', 'status' => 'ready',
                'accent' => '#1D4ED8', 'photo_key' => 'honda-pcx-160',
                'description' => 'Seperti baru! KM sangat rendah 4.200 km, bebas jatuh/banjir, garansi mesin 30 hari Sanjaya Motor Bandung.',
            ],
            [
                'brand' => 'Honda', 'model' => 'Scoopy Prestige Smart Key', 'style' => 'Matic',
                'year' => 2023, 'color' => 'Prestige Green', 'mileage' => 7900, 'engine_cc' => 110,
                'plate_number' => 'D 5512 YAA', 'frame_number' => 'MH1JM0412PK405512',
                'engine_number' => 'JM04E1405512', 'tax_status' => 'Hidup s.d. Jun 2027',
                'price' => 19900000, 'highlight_badge' => 'Kredit Mudah', 'status' => 'ready',
                'accent' => '#166534', 'photo_key' => 'honda-scoopy',
                'description' => 'Scoopy warna favorit Prestige, irit BBM, keyless lengkap, body mulus orisinal pabrik, siap pakai.',
            ],
            [
                'brand' => 'Yamaha', 'model' => 'Aerox 155 CyberCity', 'style' => 'Matic',
                'year' => 2023, 'color' => 'CyberCity Blue', 'mileage' => 9100, 'engine_cc' => 155,
                'plate_number' => 'D 3308 KLM', 'frame_number' => 'MH3SG6410PK503308',
                'engine_number' => 'G3N1E0503308', 'tax_status' => 'Hidup s.d. Sep 2027',
                'price' => 25600000, 'highlight_badge' => 'Unit Pilihan', 'status' => 'ready',
                'accent' => '#4338CA', 'photo_key' => 'yamaha-aerox-155',
                'description' => 'Aerox edisi CyberCity sporty, mesin standar pabrik bertenaga, kelistrikan normal, surat lengkap plat D Kotamadya.',
            ],
            [
                'brand' => 'Honda', 'model' => 'Beat Deluxe ISS', 'style' => 'Matic',
                'year' => 2022, 'color' => 'Matte Blue', 'mileage' => 12400, 'engine_cc' => 110,
                'plate_number' => 'D 4102 SBD', 'frame_number' => 'MH1JM9118NK604102',
                'engine_number' => 'JM91E1604102', 'tax_status' => 'Hidup s.d. Mei 2027',
                'price' => 15400000, 'highlight_badge' => 'Kredit Mudah', 'status' => 'ready',
                'accent' => '#1E40AF', 'photo_key' => 'honda-beat-deluxe',
                'description' => 'Motor harian paling irit dan lincah di kelasnya, pajak panjang, DP mulai Rp 1,5 jutaan proses cepat.',
            ],
            [
                'brand' => 'Kawasaki', 'model' => 'KLX 150 BF SE Extreme', 'style' => 'Off-Road/Trail',
                'year' => 2022, 'color' => 'Lime Green', 'mileage' => 7300, 'engine_cc' => 150,
                'plate_number' => 'D 6720 UCE', 'frame_number' => 'MH4LX150GNKP06720',
                'engine_number' => 'LX150CE06720', 'tax_status' => 'Hidup s.d. Jul 2027',
                'price' => 28900000, 'highlight_badge' => 'KM Rendah', 'status' => 'ready',
                'accent' => '#15803D', 'photo_key' => 'kawasaki-klx-150',
                'description' => 'KLX 150 BF SE pemakaian aspal kota (bukan bekas trabas berat), suspensi USD kering, ban dual-purpose masih tebal.',
            ],
            [
                'brand' => 'Honda', 'model' => 'CRF150L Extreme Red', 'style' => 'Off-Road/Trail',
                'year' => 2023, 'color' => 'Extreme Red', 'mileage' => 6100, 'engine_cc' => 150,
                'plate_number' => 'D 5091 VBD', 'frame_number' => 'MH1KD1114PK705091',
                'engine_number' => 'KD11E1705091', 'tax_status' => 'Hidup s.d. Nov 2027',
                'price' => 31500000, 'highlight_badge' => 'Unit Pilihan', 'status' => 'ready',
                'accent' => '#B91C1C', 'photo_key' => 'honda-crf150l',
                'description' => 'CRF150L injeksi super terawat, rangka kokoh, kelengkapan spion dan sein orisinal tersimpan rapi.',
            ],
            [
                'brand' => 'Yamaha', 'model' => 'R15 Connected V4', 'style' => 'Sport',
                'year' => 2022, 'color' => 'Icon Blue', 'mileage' => 8800, 'engine_cc' => 155,
                'plate_number' => 'D 3982 ZAF', 'frame_number' => 'MH3RG7410NK803982',
                'engine_number' => 'G3R2E0803982', 'tax_status' => 'Hidup s.d. Agu 2027',
                'price' => 31200000, 'highlight_badge' => null, 'status' => 'ready',
                'accent' => '#1D4ED8', 'photo_key' => 'yamaha-r15-v4',
                'description' => 'Sport fairing VVA 155cc dengan Assist & Slipper Clutch, fairing mulus tanpa retak, mesin sangat halus.',
            ],
            [
                'brand' => 'Kawasaki', 'model' => 'Ninja 250 FI Smart Key', 'style' => 'Sport',
                'year' => 2021, 'color' => 'KRT Edition', 'mileage' => 11200, 'engine_cc' => 250,
                'plate_number' => 'D 2219 KRT', 'frame_number' => 'JKAEX250PMLA02219',
                'engine_number' => 'EX250PE002219', 'tax_status' => 'Hidup s.d. Des 2027',
                'price' => 48500000, 'highlight_badge' => 'Unit Pilihan', 'status' => 'ready',
                'accent' => '#166534', 'photo_key' => 'kawasaki-ninja-250',
                'description' => 'Ninja 250 2-silinder KRT Edition, perawatan rutin bengkel resmi Kawasaki Bandung, kunci smart key lengkap.',
            ],
            [
                'brand' => 'Suzuki', 'model' => 'Satria F150 FI Predator', 'style' => 'Bebek',
                'year' => 2022, 'color' => 'Titan Black', 'mileage' => 10500, 'engine_cc' => 150,
                'plate_number' => 'D 4490 SZT', 'frame_number' => 'MH8DL11AZNJ904490',
                'engine_number' => 'CGA1-ID904490', 'tax_status' => 'Hidup s.d. Apr 2027',
                'price' => 19800000, 'highlight_badge' => 'Kredit Mudah', 'status' => 'ready',
                'accent' => '#334155', 'photo_key' => 'suzuki-satria-f150',
                'description' => 'Hyper-underbone DOHC 150cc kencang dan terawat, rantai & gear baru, surat lengkap plat Bandung.',
            ],
            [
                'brand' => 'Vespa', 'model' => 'Sprint S 150 i-get ABS', 'style' => 'Matic',
                'year' => 2023, 'color' => 'Yellow Sole', 'mileage' => 5400, 'engine_cc' => 150,
                'plate_number' => 'D 6128 VSP', 'frame_number' => 'RP8M82111PV106128',
                'engine_number' => 'M821M106128', 'tax_status' => 'Hidup s.d. Okt 2027',
                'price' => 49500000, 'highlight_badge' => 'KM Rendah', 'status' => 'ready',
                'accent' => '#B45309', 'photo_key' => 'vespa-sprint-150',
                'description' => 'Vespa Sprint S 150 i-get ABS kondisi kolektor, kunci master coklat & biru lengkap, bebas baret.',
            ],
            [
                'brand' => 'Honda', 'model' => 'Supra X 125 FI CW', 'style' => 'Bebek',
                'year' => 2021, 'color' => 'Quantum Matte Black', 'mileage' => 14800, 'engine_cc' => 125,
                'plate_number' => 'D 3107 HBD', 'frame_number' => 'MH1JB9115MK113107',
                'engine_number' => 'JB91E1113107', 'tax_status' => 'Hidup s.d. Mar 2027',
                'price' => 13900000, 'highlight_badge' => null, 'status' => 'sold',
                'accent' => '#1E293B', 'photo_key' => 'honda-supra-x-125',
                'description' => 'Motor bebek legendaris super irit dan tangguh, telah terjual ke konsumen Kota Bandung.',
            ],
            [
                'brand' => 'Yamaha', 'model' => 'Fazzio Hybrid Lux', 'style' => 'Matic',
                'year' => 2023, 'color' => 'Matte Silver', 'mileage' => 6300, 'engine_cc' => 125,
                'plate_number' => 'D 5842 YFZ', 'frame_number' => 'MH3SEG710PK125842',
                'engine_number' => 'E33NE0125842', 'tax_status' => 'Hidup s.d. Sep 2027',
                'price' => 19200000, 'highlight_badge' => 'KM Rendah', 'status' => 'sold',
                'accent' => '#475569', 'photo_key' => 'yamaha-fazzio',
                'description' => 'Skutik retro modern Hybrid Lux, kondisi mulus terawat, telah terjual via kredit FIFGROUP.',
            ],
        ];

        $angles = [
            ['suffix' => 'depan', 'label' => 'Tampak Depan', 'is_primary' => true],
            ['suffix' => 'samping', 'label' => 'Samping Kanan', 'is_primary' => false],
            ['suffix' => 'extra', 'label' => 'Detail & Sudut Lain', 'is_primary' => false],
        ];

        foreach ($units as $index => $unit) {
            $accent = $unit['accent'];
            $photoKey = $unit['photo_key'];
            unset($unit['accent'], $unit['photo_key']);

            $motorcycle = Motorcycle::query()->updateOrCreate(
                ['plate_number' => $unit['plate_number']],
                [
                    ...$unit,
                    'created_by' => $creatorId,
                    'updated_by' => $creatorId,
                ]
            );

            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', "{$unit['brand']}-{$unit['model']}-{$index}"));

            foreach ($angles as $order => $angle) {
                $realRelPath = "images/motorcycles/{$photoKey}-{$angle['suffix']}.jpg";
                $path = file_exists(public_path($realRelPath))
                    ? $realRelPath
                    : PlaceholderAssetGenerator::ensureMotorcyclePhoto(
                        "motorcycles/{$slug}-{$angle['suffix']}.svg",
                        $unit['brand'],
                        $unit['model'],
                        $unit['year'],
                        $angle['label'],
                        $accent
                    );

                MotorcyclePhoto::query()->updateOrCreate(
                    [
                        'motorcycle_id' => $motorcycle->id,
                        'sort_order' => $order,
                    ],
                    [
                        'file_path' => $path,
                        'is_primary' => $angle['is_primary'],
                    ]
                );
            }
        }
    }
}
