<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ringkasan Eksekutif Showroom — SANJAYA MOTOR Bandung</title>
    <style>{!! file_get_contents(public_path('css/pdf-a4.css')) !!}</style>
</head>
<body>
    @php
        $logoFile = public_path('images/sanjaya-logo.png');
        $logoSrc = file_exists($logoFile)
            ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoFile))
            : '';
    @endphp

    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <table>
                    <tr>
                        @if ($logoSrc)
                            <td style="vertical-align: top; padding-right: 10px;"><img src="{{ $logoSrc }}" alt="Logo" style="width: 40px; height: 40px;"></td>
                        @endif
                        <td>
                            <p class="brand">LAPORAN RINGKASAN SHOWROOM</p>
                            <p class="sub">{{ $settings['showroom_name'] ?? 'SANJAYA MOTOR' }} &bull; {{ $settings['address'] ?? 'Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Bandung' }}</p>
                            <p class="sub">Periode {{ now()->translatedFormat('F Y') }} &bull; Dicetak oleh {{ $user->name }} ({{ $user->roleLabel() }})</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 30%; text-align: right; vertical-align: top;">
                <span class="badge">RINGKASAN EKSEKUTIF</span>
                <p class="sub" style="margin-top: 6px;">{{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
            </td>
        </tr>
    </table>

    <table class="kpi-table" style="margin-bottom: 14px;">
        <tr>
            <td style="width: 25%; padding-right: 6px;"><div class="kpi-box"><p class="kpi-label">Stok Ready</p><p class="kpi-value">{{ $kpi['ready_count'] }} Unit</p></div></td>
            <td style="width: 25%; padding: 0 3px;"><div class="kpi-box"><p class="kpi-label">Terjual Bulan Ini</p><p class="kpi-value">{{ $kpi['sold_month'] }} Unit</p></div></td>
            <td style="width: 25%; padding: 0 3px;"><div class="kpi-box"><p class="kpi-label">Omzet Bulan Ini</p><p class="kpi-value" style="font-size: 12px;">Rp {{ number_format($kpi['monthly_revenue'], 0, ',', '.') }}</p></div></td>
            <td style="width: 25%; padding-left: 6px;"><div class="kpi-box"><p class="kpi-label">Nilai Aset Ready</p><p class="kpi-value" style="font-size: 12px;">Rp {{ number_format($kpi['ready_asset_value'], 0, ',', '.') }}</p></div></td>
        </tr>
    </table>

    <div class="section-title">TRANSAKSI TERBARU (PENJUALAN &amp; PEMBELIAN)</div>
    <table class="spec-table">
        <thead>
            <tr>
                <th>No. Faktur</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Pihak Pelanggan</th>
                <th>Metode</th>
                <th>Nominal Deal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recentTransactions as $tx)
                <tr>
                    <td><strong>{{ $tx->invoice_number }}</strong></td>
                    <td>{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                    <td>{{ $tx->type === 'sale' ? 'Penjualan' : 'Pembelian' }}</td>
                    <td>{{ $tx->party_name }}</td>
                    <td style="text-transform: uppercase;">{{ $tx->payment_method }}</td>
                    <td><strong>Rp {{ number_format($tx->final_price, 0, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">STATISTIK LEADS ADMIN WHATSAPP</div>
    <table class="spec-table">
        <thead>
            <tr>
                <th>Nama Admin / Sales</th>
                <th>Divisi</th>
                <th>No. WhatsApp</th>
                <th>Status</th>
                <th>Total Klik Leads</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($waAdmins as $wa)
                <tr>
                    <td>{{ $wa->name }}</td>
                    <td>{{ $wa->division }}</td>
                    <td>{{ $wa->phone }}</td>
                    <td>{{ $wa->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td><strong>{{ $wa->total_clicks }} klik</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
