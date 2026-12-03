@php
    $leasingDetails = [
        'FIF' => [
            'approval' => '1 – 2 Hari Kerja',
            'coverage' => 'Bandung Raya, Cimahi & Jawa Barat',
            'advantages' => [
                'Suku bunga flat kompetitif, sangat ideal untuk motor Honda & multi-merek.',
                'Proses survei cepat dan fleksibel di area Kota & Kabupaten Bandung.',
                'Jaringan pembayaran angsuran sangat luas (m-banking, Alfamart, Indomaret, kantor cabang).',
                'Layanan pengambilan BPKB mudah dan aman setelah pelunasan.',
            ],
            'requirements' => [
                'e-KTP Pemohon & Pasangan (jika sudah menikah)',
                'Kartu Keluarga (KK)',
                'Slip Gaji / Bukti Usaha (SKU) / Rekening Koran 3 bulan terakhir',
                'Bukti Domisili (Rekening Listrik / PBB / PDAM)',
            ],
        ],
        'ADIRA' => [
            'approval' => '1 – 2 Hari Kerja',
            'coverage' => 'Nasional & Seluruh Bandung Raya',
            'advantages' => [
                'Perlindungan Asuransi TLO menyeluruh selama masa tenor kredit.',
                'Didukung aplikasi Adiraku untuk cek angsuran, bayar cicilan, & poin reward.',
                'Pilihan tenor lengkap hingga 35 bulan dengan DP transparan.',
                'Tersedia opsi pembayaran fleksibel dan potongan biaya pelunasan dipercepat.',
            ],
            'requirements' => [
                'e-KTP Pemohon & Pasangan / Penjamin',
                'Kartu Keluarga (KK)',
                'Slip Gaji Karyawan / Surat Keterangan Usaha (Wiraswasta)',
                'Bukti Kepemilikan Rumah / Kontrak Tempat Tinggal',
            ],
        ],
        'WOM' => [
            'approval' => 'Sameday – 1 Hari Kerja',
            'coverage' => 'Kota Bandung, Cimahi & Sekitarnya',
            'advantages' => [
                'Uang Muka (DP) ringan mulai Rp 1,5 jutaan cocok untuk motor harian.',
                'Biaya administrasi paling ekonomis dibanding mitra lainnya.',
                'Persetujuan cepat khusus domisili Bandung, Cimahi, dan KBB.',
                'Syarat dokumen sederhana dan dibantu langsung oleh tim kredit Sanjaya Motor.',
            ],
            'requirements' => [
                'e-KTP Pemohon (WNI usia 21 – 55 tahun)',
                'Kartu Keluarga (KK)',
                'Bukti Penghasilan atau Foto Tempat Usaha',
                'Nomor HP & WhatsApp aktif untuk verifikasi cepat',
            ],
        ],
        'OTO' => [
            'approval' => '1 – 2 Hari Kerja',
            'coverage' => 'Bandung Raya & Jabodetabek-Jabar',
            'advantages' => [
                'Suku bunga flat paling rendah untuk unit premium (Sport 250cc, Matic Besar, Vespa).',
                'Plafon pembiayaan tinggi untuk motor bekas kelas menengah hingga premium.',
                'Proses analisis profesional dengan pelayanan cabang Bandung yang responsif.',
                'Cocok untuk tenor panjang 29 – 35 bulan dengan angsuran stabil.',
            ],
            'requirements' => [
                'e-KTP Pemohon & Pasangan',
                'Kartu Keluarga (KK)',
                'Slip Gaji / Mutasi Rekening 3 Bulan Terakhir',
                'NPWP (untuk pembiayaan unit di atas Rp 35 juta)',
            ],
        ],
    ];

    $modalDataset = $leasings->map(function ($leasing) use ($leasingDetails): array {
        $extra = $leasingDetails[$leasing->code] ?? [
            'approval' => '1 – 2 Hari Kerja',
            'coverage' => 'Bandung Raya',
            'advantages' => [
                'Mitra pembiayaan resmi terdaftar & diawasi OJK.',
                'Proses pengajuan dibantu langsung tim kredit Sanjaya Motor.',
                'Bunga flat transparan tanpa biaya tersembunyi.',
            ],
            'requirements' => ['e-KTP Pemohon', 'Kartu Keluarga (KK)', 'Bukti Penghasilan'],
        ];

        return [
            'id' => $leasing->id,
            'name' => $leasing->name,
            'code' => $leasing->code,
            'min_dp' => $leasing->min_dp,
            'description' => $leasing->description,
            'approval' => $extra['approval'],
            'coverage' => $extra['coverage'],
            'advantages' => $extra['advantages'],
            'requirements' => $extra['requirements'],
            'tenors' => $leasing->tenors->map(fn ($t): array => [
                'tenor_months' => $t->tenor_months,
                'flat_interest_monthly' => $t->flat_interest_monthly,
                'admin_fee' => $t->admin_fee,
                'insurance_fee' => $t->insurance_fee,
            ])->values()->all(),
        ];
    })->values();
@endphp

<section class="pt-4">
    <div class="mb-5">
        <span class="text-xs font-extrabold uppercase tracking-wider text-cta">Mitra Pembiayaan Resmi</span>
        <h2 class="text-xl font-extrabold text-ink mt-0.5">Mengenal 4 Mitra Leasing Sanjaya Motor</h2>
        <p class="text-sm text-muted mt-1">Klik salah satu kartu mitra leasing di bawah untuk melihat detail kelebihan, persyaratan dokumen, dan rincian tenor resminya.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($leasings as $leasing)
            <div
                role="button"
                tabindex="0"
                data-open-leasing-detail="{{ $leasing->id }}"
                class="sm-card p-5 flex flex-col justify-between hover:border-navy hover:shadow-md transition cursor-pointer group text-left"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-navy text-white text-xs font-extrabold">{{ $leasing->code }}</span>
                        <span class="text-[11px] font-bold text-ready bg-emerald-50 px-2 py-0.5 rounded-full">Resmi OJK</span>
                    </div>
                    <h3 class="text-base font-extrabold text-ink mt-3 group-hover:text-navy transition">{{ $leasing->name }}</h3>
                    <p class="text-xs text-muted leading-relaxed mt-1.5">{{ $leasing->description }}</p>

                    <div class="mt-3 pt-3 border-t border-line/70 text-xs space-y-1">
                        <p class="text-muted">Minimal DP: <strong class="text-ink">Rp {{ number_format($leasing->min_dp, 0, ',', '.') }}</strong></p>
                        <p class="text-muted">Pilihan Tenor: <strong class="text-ink">{{ $leasing->tenors->pluck('tenor_months')->implode(', ') }} bln</strong></p>
                    </div>
                </div>

                <span class="mt-4 w-full py-2 px-3 rounded-[8px] border border-navy text-navy group-hover:bg-navy group-hover:text-white text-center text-xs font-bold transition block">
                    Lihat Detail &amp; Kelebihan &rarr;
                </span>
            </div>
        @endforeach
    </div>
</section>

{{-- Modal Detail Kelebihan Leasing --}}
<div
    id="leasing-detail-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="leasing-detail-title"
>
    <div class="bg-surface w-full max-w-2xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <span id="ld-code" class="px-2.5 py-0.5 rounded bg-gold text-gold-ink text-[11px] font-extrabold">CODE</span>
                    <span class="text-[11px] font-semibold text-blue-100">Resmi Terdaftar &amp; Diawasi OJK</span>
                </div>
                <h2 id="leasing-detail-title" class="text-lg font-extrabold mt-1">Detail Mitra Leasing</h2>
            </div>
            <button type="button" data-close-leasing-detail class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <div class="p-6 space-y-5 overflow-y-auto text-sm">
            <p id="ld-description" class="text-muted leading-relaxed"></p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Minimal DP</p>
                    <p id="ld-min-dp" class="text-sm font-extrabold text-cta mt-0.5">-</p>
                </div>
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Estimasi ACC</p>
                    <p id="ld-approval" class="text-sm font-extrabold text-navy mt-0.5">-</p>
                </div>
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Area Layanan</p>
                    <p id="ld-coverage" class="text-sm font-extrabold text-ink mt-0.5">-</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-[10px] bg-emerald-50/70 border border-ready/25">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-ready mb-2">Kelebihan Utama</h3>
                    <ul id="ld-advantages" class="space-y-1.5 text-xs text-ink"></ul>
                </div>

                <div class="p-4 rounded-[10px] bg-navy-light/60 border border-navy/15">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-navy mb-2">Persyaratan Dokumen</h3>
                    <ul id="ld-requirements" class="space-y-1.5 text-xs text-ink"></ul>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-ink mb-2">Rincian Pilihan Tenor &amp; Biaya</h3>
                <div class="overflow-x-auto border border-line rounded-[10px]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-canvas text-muted border-b border-line">
                            <tr>
                                <th class="px-3 py-2 font-bold">Tenor</th>
                                <th class="px-3 py-2 font-bold">Bunga Flat / Bln</th>
                                <th class="px-3 py-2 font-bold">Biaya Admin</th>
                                <th class="px-3 py-2 font-bold">Asuransi TLO</th>
                            </tr>
                        </thead>
                        <tbody id="ld-tenors-body" class="divide-y divide-line/80"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-canvas border-t border-line flex flex-wrap items-center justify-end gap-2.5 shrink-0">
            <button type="button" data-close-leasing-detail class="px-4 py-2 rounded-[8px] border border-line bg-white text-xs font-bold text-muted hover:text-ink cursor-pointer">
                Tutup
            </button>
            <button
                type="button"
                id="ld-wa-button"
                data-open-wa-modal
                data-wa-context="Halo Admin Kredit Sanjaya Motor Bandung, saya ingin bertanya tentang kredit leasing."
                class="px-5 py-2 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-extrabold cursor-pointer"
            >
                Tanya Admin Kredit via WA
            </button>
        </div>
    </div>
</div>

<script type="application/json" id="leasing-detail-dataset">@json($modalDataset)</script>
