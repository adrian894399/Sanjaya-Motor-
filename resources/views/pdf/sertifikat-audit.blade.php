<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat Audit Log — SANJAYA MOTOR Bandung</title>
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
            <td style="width: 72%; vertical-align: top;">
                <table>
                    <tr>
                        @if ($logoSrc)
                            <td style="vertical-align: top; padding-right: 10px;">
                                <img src="{{ $logoSrc }}" alt="Logo" style="width: 40px; height: 40px;">
                            </td>
                        @endif
                        <td>
                            <p class="brand">SERTIFIKAT INTEGRITAS AUDIT LOG</p>
                            <p class="sub">{{ $settings['showroom_name'] ?? 'SANJAYA MOTOR' }} &bull; {{ $settings['address'] ?? 'Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Kota Bandung' }}</p>
                            <p class="sub">Dicetak: {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB &bull; Otorisasi: {{ $owner?->name }} (OWNER)</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 28%; text-align: right; vertical-align: top;">
                <span class="badge badge-navy">DOKUMEN AUDIT RESMI</span>
                <p class="sub" style="margin-top: 6px;">Total: {{ $logs->count() }} Entri Log</p>
            </td>
        </tr>
    </table>

    <div class="hash-box">
        <strong>Verifikasi Integritas SHA-256:</strong><br>
        <span style="font-family: monospace; font-size: 9px;">{{ $integrityHash }}</span><br>
        <span>Mencakup riwayat mutasi Harga Acuan Taksiran, Aturan Potongan Kondisi, dan Parameter Mitra Leasing.</span>
    </div>

    <table class="spec-table">
        <thead>
            <tr>
                <th style="width: 15%;">Waktu</th>
                <th style="width: 18%;">Pelaksana</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 23%;">Item / Aturan</th>
                <th style="width: 30%;">Mutasi Nilai (Sebelum &rarr; Sesudah)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user?->name ?? 'Sistem' }} ({{ strtoupper($log->user?->role ?? '-') }})</td>
                    <td>{{ $log->category }}</td>
                    <td>{{ $log->item_name }}</td>
                    <td>{{ $log->old_value ?: '-' }} &rarr; <strong>{{ $log->new_value }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="sig-table">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%;">
                <p style="margin: 0; font-weight: 700;">Disahkan oleh Owner Showroom,</p>
                <p class="sub">Bandung, {{ $generatedAt->translatedFormat('d F Y') }}</p>
                <div class="sig-space"></div>
                <p style="margin: 0; font-weight: 700; text-decoration: underline;">{{ $owner?->name ?? 'Owner Sanjaya Motor' }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
