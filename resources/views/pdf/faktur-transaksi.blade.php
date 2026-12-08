<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $transaction->invoice_number }} — SANJAYA MOTOR Bandung</title>
    @if ($isPdfMode)
        <style>{!! file_get_contents(public_path('css/pdf-a4.css')) !!}</style>
    @else
        <link rel="stylesheet" href="{{ asset('css/print-document.css') }}">
    @endif
</head>
<body>
    @php
        $isSale = $transaction->type === \App\Models\Transaction::TYPE_SALE;
        $isTradeIn = ! $isSale && $transaction->submission?->type === \App\Models\Submission::TYPE_TRADE_IN;
        $motor = $transaction->motorcycle;
        $targetMotor = $transaction->submission?->targetMotorcycle;
        $subPayload = $transaction->submission?->payload_json ?? [];
        $docs = $transaction->document_checklist_json ?? [];
        $logoFile = public_path('images/sanjaya-logo.png');
        $logoSrc = $isPdfMode && file_exists($logoFile)
            ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoFile))
            : asset('images/sanjaya-logo.png');
        $terbilang = \App\Services\TerbilangService::rupiah((int) $transaction->final_price);

        $unitName = $motor?->full_name
            ?? ($isTradeIn
                ? trim(($subPayload['old_brand'] ?? '') . ' ' . ($subPayload['old_model'] ?? '-'))
                : trim(($subPayload['brand'] ?? '') . ' ' . ($subPayload['model'] ?? '-')));
        $unitYear = $motor?->year ?? ($isTradeIn ? ($subPayload['old_year'] ?? '-') : ($subPayload['year'] ?? '-'));
        $unitPlate = $motor?->plate_number ?? ($isTradeIn ? ($subPayload['old_plate_number'] ?? '-') : ($subPayload['plate_number'] ?? '-'));
        $unitMileage = (int) ($motor?->mileage ?? ($isTradeIn ? ($subPayload['old_mileage'] ?? 0) : ($subPayload['mileage'] ?? 0)));

        $paymentLabel = match ($transaction->payment_method) {
            'trade_in' => 'Tukar Tambah (Potong Harga / DP Unit Baru)',
            'transfer' => 'Transfer Bank',
            'credit' => 'Kredit Multi-Leasing',
            default => 'Tunai (Cash)',
        };
    @endphp

    @if (! $isPdfMode)
        <div class="toolbar no-print">
            <a href="{{ $isSale ? route('admin.motorcycles.index') : route('admin.submissions.index', ['tab' => $isTradeIn ? 'trade_in' : 'sell']) }}" class="btn-back">&larr; Kembali ke Portal Admin</a>
            <div class="toolbar-actions">
                <button type="button" onclick="window.print()" class="btn-print">Cetak A4 (Print)</button>
                <a href="{{ route('admin.transactions.pdf', $transaction) }}" class="btn-pdf">Unduh PDF Resmi</a>
            </div>
        </div>
    @endif

    <div class="sheet">
        <table class="header-table">
            <tr>
                <td style="width: 64%; vertical-align: top;">
                    <table>
                        <tr>
                            <td style="vertical-align: top; padding-right: 10px;">
                                <img src="{{ $logoSrc }}" alt="Logo Sanjaya Motor" class="brand-logo" style="width: 44px; height: 44px;">
                            </td>
                            <td style="vertical-align: top;">
                                <p class="brand">{{ $settings['showroom_name'] ?? 'SANJAYA MOTOR' }}</p>
                                <p class="sub">{{ $settings['tagline'] ?? 'Pusat Motor Bekas Terlengkap & Terpercaya' }}</p>
                                <p class="sub">{{ $settings['address'] ?? 'Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung' }}</p>
                                <p class="sub">Telp: {{ $settings['phone_display'] ?? '(022) 420-8128' }} &bull; {{ $settings['email'] ?? 'halo@sanjayamotor.id' }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 36%; text-align: right; vertical-align: top;">
                    <span class="badge {{ $isSale ? '' : 'badge-navy' }}">
                        {{ $isSale ? 'FAKTUR PENJUALAN UNIT' : ($isTradeIn ? 'FAKTUR TUKAR TAMBAH' : 'FAKTUR PEMBELIAN UNIT') }}
                    </span>
                    <p style="margin: 6px 0 0; font-weight: 700; font-size: 12px; color: #0F172A;">{{ $transaction->invoice_number }}</p>
                    <p class="sub">Tanggal: {{ $transaction->transaction_date?->translatedFormat('d F Y') }}</p>
                </td>
            </tr>
        </table>

        <div class="section-title">1. IDENTITAS {{ $isSale ? 'PEMBELI (PIHAK KEDUA)' : ($isTradeIn ? 'PEMILIK UNIT TUKAR TAMBAH (PIHAK PERTAMA)' : 'PENJUAL (PIHAK PERTAMA)') }}</div>
        <table class="spec-table">
            <tr>
                <th>Nama Lengkap (KTP)</th>
                <td><strong>{{ $transaction->party_name }}</strong></td>
                <th>NIK (16 Digit)</th>
                <td style="font-family: monospace;">{{ $transaction->party_nik }}</td>
            </tr>
            <tr>
                <th>No. WhatsApp</th>
                <td>{{ $transaction->party_wa }}</td>
                <th>Petugas Showroom</th>
                <td>{{ $transaction->creator?->name ?? 'Admin Sanjaya Motor' }}</td>
            </tr>
            <tr>
                <th>Alamat Lengkap</th>
                <td colspan="3">{{ $transaction->party_address }}</td>
            </tr>
        </table>

        <div class="section-title">2. SPESIFIKASI &amp; LEGALITAS KENDARAAN {{ $isTradeIn ? '(MOTOR LAMA DITERIMA SHOWROOM)' : '' }}</div>
        <table class="spec-table">
            <tr>
                <th>Merek &amp; Model</th>
                <td><strong>{{ $unitName }}</strong></td>
                <th>Tahun / Warna</th>
                <td>{{ $unitYear }} / {{ $motor?->color ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nomor Polisi (Plat)</th>
                <td><strong>{{ $unitPlate }}</strong></td>
                <th>Kilometer / Pajak</th>
                <td>{{ number_format($unitMileage, 0, ',', '.') }} km &bull; {{ $motor?->tax_status ?? 'Sesuai STNK' }}</td>
            </tr>
            <tr>
                <th>Nomor Rangka</th>
                <td style="font-family: monospace;">{{ $motor?->frame_number ?? 'Sesuai BPKB / STNK Asli' }}</td>
                <th>Nomor Mesin</th>
                <td style="font-family: monospace;">{{ $motor?->engine_number ?? 'Sesuai BPKB / STNK Asli' }}</td>
            </tr>
            @if ($isTradeIn)
                <tr>
                    <th>Unit Incaran Showroom</th>
                    <td><strong>{{ $targetMotor?->full_name ?? '-' }}</strong> ({{ $targetMotor?->plate_number ?? '-' }})</td>
                    <th>Harga Unit Incaran</th>
                    <td><strong>Rp {{ number_format((int) ($targetMotor?->price ?? ($subPayload['target_unit_price'] ?? 0)), 0, ',', '.') }}</strong> ({{ $subPayload['trade_in_payment'] ?? '-' }})</td>
                </tr>
            @endif
        </table>

        <div class="section-title">3. RINCIAN {{ $isSale ? 'PEMBAYARAN' : ($isTradeIn ? 'NILAI DEAL TUKAR TAMBAH' : 'PENCAIRAN DANA PEMBELIAN') }}</div>
        <table class="spec-table">
            <tr>
                <th>Metode Pembayaran</th>
                <td><strong>{{ $paymentLabel }}</strong></td>
                <th>{{ $isTradeIn ? 'Nilai Deal Motor Lama' : 'Harga Deal Akhir' }}</th>
                <td class="price-highlight">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Terbilang</th>
                <td colspan="3" class="terbilang"># {{ $terbilang }} #</td>
            </tr>
            @if ($isSale && $transaction->payment_method === 'credit')
                <tr>
                    <th>Mitra Leasing</th>
                    <td>{{ $transaction->leasing?->name ?? '-' }}</td>
                    <th>DP / Tenor</th>
                    <td>DP Rp {{ number_format((int) $transaction->dp_amount, 0, ',', '.') }} &bull; {{ $transaction->tenor_months }} Bulan</td>
                </tr>
            @elseif (! $isSale && $transaction->bank_account_info)
                <tr>
                    <th>Rekening / Catatan</th>
                    <td colspan="3">{{ $transaction->bank_account_info }}</td>
                </tr>
            @endif
            <tr>
                <th>Checklist Dokumen</th>
                <td colspan="3">
                    @foreach ($docs as $doc)
                        <span style="display: inline-block; margin-right: 10px;">[&#10003;] {{ $doc }}</span>
                    @endforeach
                </td>
            </tr>
        </table>

        <div class="notice-box">
            @if ($isSale)
                <strong style="color: #1E3A8A;">GARANSI MESIN 30 HARI SANJAYA MOTOR:</strong>
                Sanjaya Motor menjamin keabsahan dokumen kendaraan (BPKB, STNK, Faktur) serta memberikan garansi mesin selama 30 hari atau 1.000 km sejak tanggal serah terima unit (tidak mencakup kerusakan akibat kecelakaan, modifikasi, atau kelalaian penggantian oli rutin).
            @else
                <strong style="color: #1E3A8A;">PERNYATAAN LEGALITAS KEPEMILIKAN PENJUAL:</strong>
                Pihak Penjual menyatakan secara sah bahwa kendaraan yang diserahkan beserta surat-suratnya (BPKB &amp; STNK) adalah milik sendiri yang sah, tidak dalam sengketa hukum, tidak dalam jaminan fidusia/leasing bermasalah, dan bebas dari tindak pidana.
            @endif
        </div>

        <table class="sig-table">
            <tr>
                <td style="width: 50%;">
                    <p style="margin: 0; font-weight: 700;">{{ $isSale ? 'Pihak Showroom (Penjual)' : 'Pihak Showroom (Penerima)' }}</p>
                    <p class="sub">SANJAYA MOTOR BANDUNG</p>
                    <div class="sig-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline;">{{ $transaction->creator?->name ?? 'Manajemen Sanjaya Motor' }}</p>
                </td>
                <td style="width: 50%;">
                    <p style="margin: 0; font-weight: 700;">{{ $isSale ? 'Pihak Pembeli' : 'Pihak Penjual / Pemilik Unit' }}</p>
                    <p class="sub">Bandung, {{ $transaction->transaction_date?->translatedFormat('d F Y') }}</p>
                    <div class="sig-space" style="padding-top: 14px;"><span class="meterai">Meterai Rp 10.000</span></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline;">{{ $transaction->party_name }}</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
