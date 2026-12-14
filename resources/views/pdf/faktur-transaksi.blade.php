<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $transaction->invoice_number }} — KWITANSI SANJAYA MOTOR</title>
    @if ($isPdfMode)
        <style>{!! file_get_contents(public_path('css/kwitansi-pdf.css')) !!}</style>
    @else
        <link rel="stylesheet" href="{{ asset('css/kwitansi-screen.css') }}">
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

        $unitBrand = $motor?->brand
            ?? ($isTradeIn ? ($subPayload['old_brand'] ?? '-') : ($subPayload['brand'] ?? '-'));
        $unitModel = $motor?->model
            ?? ($isTradeIn ? ($subPayload['old_model'] ?? '-') : ($subPayload['model'] ?? '-'));
        $unitYear = $motor?->year
            ?? ($isTradeIn ? ($subPayload['old_year'] ?? '-') : ($subPayload['year'] ?? '-'));
        $unitColor = $motor?->color ?? '-';
        $unitPlate = $motor?->plate_number
            ?? ($isTradeIn ? ($subPayload['old_plate_number'] ?? '-') : ($subPayload['plate_number'] ?? '-'));
        $frameNumber = $motor?->frame_number ?: '-';
        $engineNumber = $motor?->engine_number ?: '-';
        $factoryInvoice = $transaction->factory_invoice_number ?: $transaction->invoice_number;
        $bpkbNumber = $transaction->bpkb_number ?: '-';
        $bpkbName = $transaction->bpkb_name ?: '-';
        $stnkDate = $transaction->stnk_date ?: ($motor?->tax_status ?: '-');

        $docTitle = $isSale
            ? 'KWITANSI PENJUALAN'
            : ($isTradeIn ? 'KWITANSI TUKAR TAMBAH' : 'KWITANSI PEMBELIAN');

        $partyIntro = $isSale
            ? 'Sudah terima dari :'
            : ($isTradeIn ? 'Sudah terima / Tukar Tambah dari :' : 'Telah dibayarkan kepada :');

        $keteranganParts = [];
        if (filled($transaction->notes)) {
            $keteranganParts[] = $transaction->notes;
        } elseif ($isSale && $transaction->payment_method === 'credit') {
            $dpText = 'UANG MUKA Rp. ' . number_format((int) $transaction->dp_amount, 0, ',', '.') . ',-';
            $leasingText = $transaction->leasing?->name ? ' • ' . strtoupper($transaction->leasing->name) : '';
            $tenorText = $transaction->tenor_months ? ' (' . $transaction->tenor_months . ' X)' : '';
            $keteranganParts[] = $dpText . $leasingText . $tenorText;
        } elseif ($isTradeIn) {
            $targetText = $targetMotor ? strtoupper($targetMotor->full_name) . ' (' . $targetMotor->plate_number . ')' : '-';
            $schemeText = $subPayload['trade_in_payment'] ?? 'Tukar Tambah';
            $keteranganParts[] = "TUKAR TAMBAH KE {$targetText} • {$schemeText}";
            if (filled($transaction->bank_account_info)) {
                $keteranganParts[] = $transaction->bank_account_info;
            }
        } elseif (! $isSale) {
            $methodText = $transaction->payment_method === 'transfer' ? 'TRANSFER BANK' : 'TUNAI DI SHOWROOM';
            $keteranganParts[] = "PEMBELIAN {$methodText}";
            if (filled($transaction->bank_account_info)) {
                $keteranganParts[] = $transaction->bank_account_info;
            }
        } else {
            $keteranganParts[] = 'PEMBAYARAN TUNAI (CASH)';
        }

        if ($docs !== []) {
            $keteranganParts[] = 'Kelengkapan: ' . implode(', ', $docs);
        }

        $keteranganLine = implode(' | ', $keteranganParts);
    @endphp

    @if (! $isPdfMode)
        <div class="toolbar no-print">
            <a href="{{ $isSale ? route('admin.motorcycles.index') : route('admin.submissions.index', ['tab' => $isTradeIn ? 'trade_in' : 'sell']) }}" class="btn-back">&larr; Kembali ke Portal Admin</a>
            <div class="toolbar-actions">
                <button type="button" onclick="window.print()" class="btn-print">Cetak Kwitansi (Print)</button>
                <a href="{{ route('admin.transactions.pdf', $transaction) }}" class="btn-pdf">Unduh PDF Kwitansi</a>
            </div>
        </div>
    @endif

    <div class="kw-sheet">
        {{-- Kop Kwitansi SANJAYA MOTOR --}}
        <table class="kw-header-table">
            <tr>
                <td style="width: 68%; vertical-align: bottom;">
                    <table class="kw-brand-table">
                        <tr>
                            <td style="padding-right: 7px; vertical-align: middle;">
                                <img src="{{ $logoSrc }}" alt="Logo Sanjaya Motor" class="kw-logo">
                            </td>
                            <td style="vertical-align: middle;">
                                <p class="kw-brand-name">{{ strtoupper($settings['showroom_name'] ?? 'SANJAYA MOTOR') }}</p>
                            </td>
                        </tr>
                    </table>
                    <p class="kw-address">Jl. Ibu Inggit Garnasih (Ciateul) No. 147 Telp. (022) 5200541 Bandung</p>
                </td>
                <td class="kw-doc-title" style="width: 32%;">
                    {{ $docTitle }}
                </td>
            </tr>
        </table>

        {{-- Double-Line Tagline Ribbon --}}
        <div class="kw-tagline-ribbon">
            Jual Beli - Tukar Tambah - Cash &amp; Kredit - Segala macam Motor Baru - Bekas Kondisi 95 % ke atas
        </div>

        {{-- No. Bukti & Tenor --}}
        <table class="kw-info-table">
            <tr>
                <td class="kw-label">No. Bukti</td>
                <td class="kw-colon">:</td>
                <td style="font-weight: 700;">
                    {{ $transaction->invoice_number }}
                    @if ($isSale && $transaction->payment_method === 'credit' && $transaction->tenor_months)
                        <span style="display: inline-block; margin-left: 48px; font-weight: 600;">{{ $transaction->tenor_months }} X</span>
                    @endif
                </td>
            </tr>
        </table>

        {{-- Sudah terima dari --}}
        <div style="margin-top: 2px;">{{ $partyIntro }}</div>
        <div class="kw-payer-block">
            <p>Bpk/Ibu {{ strtoupper($transaction->party_name) }}</p>
            <p>{{ strtoupper($transaction->party_address) }}</p>
            <p>
                @if (filled($transaction->party_nik))
                    NIK. {{ $transaction->party_nik }} &nbsp;&nbsp;
                @endif
                HP. {{ $transaction->party_wa }}
            </p>
        </div>

        {{-- Sebesar (Terbilang) --}}
        <table class="kw-info-table">
            <tr>
                <td class="kw-label">Sebesar</td>
                <td class="kw-colon">:</td>
                <td>( {{ $terbilang }} )</td>
            </tr>
        </table>

        {{-- Pernyataan Unit --}}
        <p class="kw-statement">
            @if ($isSale)
                Untuk pembayaran 1 (satu) unit Sepeda Motor, Merk <strong>{{ strtoupper($unitBrand) }}</strong> Type <strong>{{ strtoupper($unitModel) }}</strong> dengan spesifikasi:
            @elseif ($isTradeIn)
                Untuk tukar tambah 1 (satu) unit Sepeda Motor, Merk <strong>{{ strtoupper($unitBrand) }}</strong> Type <strong>{{ strtoupper($unitModel) }}</strong>
                @if ($targetMotor)
                    ke unit <strong>{{ strtoupper($targetMotor->full_name) }}</strong>
                @endif
                dengan spesifikasi:
            @else
                Untuk pembelian 1 (satu) unit Sepeda Motor, Merk <strong>{{ strtoupper($unitBrand) }}</strong> Type <strong>{{ strtoupper($unitModel) }}</strong> dengan spesifikasi:
            @endif
        </p>

        {{-- 3-Column Borderless Specification Grid --}}
        <table class="kw-spec-table">
            <tr>
                <td class="kw-sp-lbl" style="width: 10%;">No. Polisi</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val" style="width: 18%;">{{ strtoupper($unitPlate) }}</td>

                <td class="kw-sp-lbl" style="width: 11%;">No. Rangka</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val" style="width: 25%;">{{ strtoupper($frameNumber) }}</td>

                <td class="kw-sp-lbl" style="width: 10%;">No. BPKB</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val" style="width: 22%; padding-right: 0;">{{ strtoupper($bpkbNumber) }}</td>
            </tr>
            <tr>
                <td class="kw-sp-lbl">Tahun</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val">{{ $unitYear }}</td>

                <td class="kw-sp-lbl">No. Mesin</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val">{{ strtoupper($engineNumber) }}</td>

                <td class="kw-sp-lbl">An. BPKB</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val" style="padding-right: 0;">{{ strtoupper($bpkbName) }}</td>
            </tr>
            <tr>
                <td class="kw-sp-lbl">Warna</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val">{{ strtoupper($unitColor) }}</td>

                <td class="kw-sp-lbl">No. Faktur</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val">{{ strtoupper($factoryInvoice) }}</td>

                <td class="kw-sp-lbl">Tgl. STNK</td>
                <td class="kw-sp-col">:</td>
                <td class="kw-sp-val" style="padding-right: 0;">{{ $stnkDate }}</td>
            </tr>
        </table>

        {{-- Keterangan --}}
        <table class="kw-notes-table">
            <tr>
                <td class="kw-label">Keterangan</td>
                <td class="kw-colon">:</td>
                <td>{{ $keteranganLine }}</td>
            </tr>
        </table>

        {{-- Jumlah Double-Rule Highlight Box --}}
        <table class="kw-total-table">
            <tr>
                <td style="width: 48%; white-space: nowrap;">Jumlah &nbsp; : &nbsp; Rp.</td>
                <td class="kw-total-amount">{{ number_format($transaction->final_price, 0, ',', '.') }}</td>
            </tr>
        </table>

        {{-- Tanda Tangan Pembeli Acc. & Penjual Acc. --}}
        <table class="kw-sig-table">
            <tr>
                <td style="width: 42%;">
                    <p style="margin: 0;">{{ $isSale ? 'Pembeli Acc.' : 'Penjual Acc.' }}</p>
                    <div class="kw-sig-space"></div>
                    <span class="kw-sig-name">{{ strtoupper($transaction->party_name) }}</span>
                </td>
                <td style="width: 24%;"></td>
                <td style="width: 34%;">
                    <p style="margin: 0;">{{ $isSale ? 'Penjual Acc.' : 'Pembeli Acc.' }}</p>
                    <p style="margin: 2px 0 0;">Bandung, {{ $transaction->transaction_date?->format('d/m/Y') }}</p>
                    <div class="kw-sig-space-right"></div>
                    <span class="kw-sig-name">{{ strtoupper($settings['showroom_name'] ?? 'SANJAYA MOTOR') }}</span>
                </td>
            </tr>
        </table>

        {{-- Disclaimer Hukum Bagian Bawah --}}
        <div class="kw-disclaimer">
            @if ($isSale)
                Setelah bukti pembayaran ini ditandatangani, maka segala bentuk resiko dari kendaraan berikut surat-suratnya menjadi tanggung jawab pembeli sepenuhnya.
            @else
                Setelah bukti pembayaran ini ditandatangani, maka segala bentuk keabsahan kendaraan berikut surat-suratnya menjadi tanggung jawab penjual sepenuhnya.
            @endif
        </div>
    </div>
</body>
</html>
