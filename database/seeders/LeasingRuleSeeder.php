<?php

namespace Database\Seeders;

use App\Models\LeasingRule;
use Illuminate\Database\Seeder;

class LeasingRuleSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'nama_leasing' => 'FIFGROUP',
                'badge_promo' => 'ACC Kilat 1 Hari',
                'estimasi_acc' => '1 - 2 Hari Kerja',
                'deskripsi' => 'Mitra pembiayaan unggulan untuk unit Honda & multi-merek dengan proses survei cepat dan fleksibel di area Bandung Raya.',
                'min_dp_persen' => 15.00,
                'asuransi_persen' => 2.50,
                'provisi_persen' => 1.00,
                'biaya_admin' => 750000,
                'biaya_masuk_tdp' => true,
                'maks_usia_motor' => 10,
                'skema_tenor' => [
                    ['tenor' => 11, 'bunga' => 1.75],
                    ['tenor' => 17, 'bunga' => 1.80],
                    ['tenor' => 23, 'bunga' => 1.85],
                    ['tenor' => 29, 'bunga' => 1.90],
                    ['tenor' => 35, 'bunga' => 1.95],
                ],
                'kelebihan_utama' => [
                    'Suku bunga flat kompetitif, sangat ideal untuk motor Honda & multi-merek.',
                    'Proses survei cepat dan fleksibel di area Kota & Kabupaten Bandung.',
                    'Jaringan pembayaran angsuran luas via m-banking, Alfamart, Indomaret, dan kantor cabang.',
                    'Layanan pengambilan BPKB aman, transparan, dan mudah setelah pelunasan.',
                ],
                'dokumen_syarat' => [
                    'e-KTP Pemohon & Pasangan (jika sudah menikah)',
                    'Kartu Keluarga (KK)',
                    'Slip Gaji / Surat Keterangan Usaha (SKU) / Mutasi Rekening 3 bulan terakhir',
                    'Bukti Domisili (Rekening Listrik / PBB / PDAM)',
                ],
                'is_active' => true,
            ],
            [
                'nama_leasing' => 'ADIRA Finance',
                'badge_promo' => 'Bunga Ringan',
                'estimasi_acc' => '1 - 2 Hari Kerja',
                'deskripsi' => 'Jaringan pembiayaan nasional dengan pilihan tenor fleksibel hingga 35 bulan, perlindungan asuransi TLO menyeluruh, dan aplikasi Adiraku.',
                'min_dp_persen' => 15.00,
                'asuransi_persen' => 2.50,
                'provisi_persen' => 1.00,
                'biaya_admin' => 700000,
                'biaya_masuk_tdp' => true,
                'maks_usia_motor' => 10,
                'skema_tenor' => [
                    ['tenor' => 11, 'bunga' => 1.70],
                    ['tenor' => 17, 'bunga' => 1.78],
                    ['tenor' => 23, 'bunga' => 1.85],
                    ['tenor' => 29, 'bunga' => 1.92],
                    ['tenor' => 35, 'bunga' => 1.98],
                ],
                'kelebihan_utama' => [
                    'Perlindungan Asuransi TLO menyeluruh selama masa tenor kredit berlangsung.',
                    'Didukung aplikasi Adiraku untuk cek tagihan, bayar angsuran, dan poin reward.',
                    'Pilihan tenor fleksibel hingga 35 bulan dengan rincian DP transparan.',
                    'Tersedia opsi potongan bunga untuk pelunasan dipercepat.',
                ],
                'dokumen_syarat' => [
                    'e-KTP Pemohon & Pasangan / Penjamin',
                    'Kartu Keluarga (KK)',
                    'Slip Gaji Karyawan / Surat Keterangan Usaha (Wiraswasta)',
                    'Bukti Kepemilikan Rumah / Kontrak Tempat Tinggal',
                ],
                'is_active' => true,
            ],
            [
                'nama_leasing' => 'WOM Finance',
                'badge_promo' => 'DP Minim',
                'estimasi_acc' => 'Sameday - 1 Hari Kerja',
                'deskripsi' => 'Solusi kredit uang muka ringan dan biaya administrasi ekonomis dengan persetujuan kilat khusus domisili Bandung, Cimahi, dan sekitarnya.',
                'min_dp_persen' => 12.50,
                'asuransi_persen' => 2.25,
                'provisi_persen' => 1.00,
                'biaya_admin' => 650000,
                'biaya_masuk_tdp' => false,
                'maks_usia_motor' => 9,
                'skema_tenor' => [
                    ['tenor' => 11, 'bunga' => 1.85],
                    ['tenor' => 17, 'bunga' => 1.90],
                    ['tenor' => 23, 'bunga' => 1.95],
                    ['tenor' => 29, 'bunga' => 2.00],
                    ['tenor' => 35, 'bunga' => 2.05],
                ],
                'kelebihan_utama' => [
                    'Uang Muka (DP) ringan mulai 12,5% cocok untuk motor harian dan matic populer.',
                    'Biaya administrasi paling ekonomis dan bisa dilebur ke pokok pembiayaan.',
                    'Persetujuan cepat hingga Sameday khusus domisili Bandung, Cimahi, dan KBB.',
                    'Syarat dokumen sederhana dan dibantu langsung oleh tim kredit Sanjaya Motor.',
                ],
                'dokumen_syarat' => [
                    'e-KTP Pemohon (WNI usia 21 - 55 tahun)',
                    'Kartu Keluarga (KK)',
                    'Bukti Penghasilan atau Foto Tempat Usaha',
                    'Nomor HP & WhatsApp aktif untuk verifikasi cepat',
                ],
                'is_active' => true,
            ],
            [
                'nama_leasing' => 'OTO Finance',
                'badge_promo' => 'Proses Mudah',
                'estimasi_acc' => '1 - 2 Hari Kerja',
                'deskripsi' => 'Pembiayaan motor bekas pilihan dan segmen premium (Sport 250cc, Matic Besar, Vespa) dengan bunga kompetitif untuk tenor panjang.',
                'min_dp_persen' => 20.00,
                'asuransi_persen' => 2.75,
                'provisi_persen' => 1.25,
                'biaya_admin' => 800000,
                'biaya_masuk_tdp' => true,
                'maks_usia_motor' => 12,
                'skema_tenor' => [
                    ['tenor' => 11, 'bunga' => 1.65],
                    ['tenor' => 17, 'bunga' => 1.72],
                    ['tenor' => 23, 'bunga' => 1.78],
                    ['tenor' => 29, 'bunga' => 1.84],
                    ['tenor' => 35, 'bunga' => 1.90],
                ],
                'kelebihan_utama' => [
                    'Suku bunga flat paling kompetitif untuk unit premium (Sport, Matic Besar, Vespa).',
                    'Plafon pembiayaan tinggi dan menerima usia kendaraan hingga 12 tahun.',
                    'Analisis kredit profesional dengan pelayanan cabang Bandung yang responsif.',
                    'Angsuran stabil dan sangat ideal untuk pilihan tenor panjang 29 - 35 bulan.',
                ],
                'dokumen_syarat' => [
                    'e-KTP Pemohon & Pasangan',
                    'Kartu Keluarga (KK)',
                    'Slip Gaji / Mutasi Rekening 3 Bulan Terakhir',
                    'NPWP (untuk pembiayaan unit di atas Rp 35 juta)',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($partners as $partner) {
            LeasingRule::query()->updateOrCreate(
                ['nama_leasing' => $partner['nama_leasing']],
                $partner
            );
        }
    }
}
