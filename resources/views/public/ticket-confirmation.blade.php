@extends('layouts.app')

@section('title', 'Konfirmasi Tiket #' . $submission->ticket_code . ' — SANJAYA MOTOR')

@section('content')
    @php
        $payload = $submission->payload_json ?? [];
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="sm-card overflow-hidden">
            <div class="bg-navy px-6 py-7 text-center text-white">
                <div class="w-14 h-14 mx-auto rounded-full bg-ready text-white flex items-center justify-center text-2xl font-extrabold shadow-md">
                    &#10003;
                </div>
                <p class="text-xs font-bold uppercase tracking-widest text-gold mt-4">Pengajuan Berhasil Tercatat</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">Tiket #{{ $submission->ticket_code }}</h1>
                <p class="text-sm text-blue-100 mt-1.5">
                    {{ $submission->typeLabel() }} • {{ $submission->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-[10px] bg-canvas border border-line">
                        <p class="text-xs font-bold text-muted uppercase">Data Pemohon</p>
                        <p class="font-extrabold text-ink mt-1">{{ $submission->customer_name }}</p>
                        <p class="text-xs text-muted mt-0.5">WA: {{ $submission->customer_wa }}</p>
                        @if ($submission->customer_city)
                            <p class="text-xs text-muted">Domisili: {{ $submission->customer_city }}</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-[10px] bg-canvas border border-line">
                        <p class="text-xs font-bold text-muted uppercase">Ringkasan Pengajuan</p>
                        @if ($submission->type === \App\Models\Submission::TYPE_CREDIT)
                            <p class="font-extrabold text-navy mt-1">{{ $submission->targetMotorcycle?->full_name }}</p>
                            <p class="text-xs text-ink mt-0.5">
                                {{ $payload['leasing_name'] ?? '-' }} • DP Rp {{ number_format((int) ($payload['dp_amount'] ?? 0), 0, ',', '.') }} • {{ $payload['tenor_months'] ?? '-' }} bln
                            </p>
                            <p class="text-xs font-bold text-cta mt-0.5">
                                Est. Angsuran: Rp {{ number_format((int) ($payload['monthly_installment'] ?? 0), 0, ',', '.') }}/bln
                            </p>
                        @elseif ($submission->type === \App\Models\Submission::TYPE_TRADE_IN)
                            <p class="font-extrabold text-navy mt-1">
                                {{ ($payload['old_brand'] ?? '') . ' ' . ($payload['old_model'] ?? '') }} ({{ $payload['old_year'] ?? '' }})
                            </p>
                            <p class="text-xs text-ink mt-0.5">&rarr; Incaran: {{ $submission->targetMotorcycle?->full_name }}</p>
                            <p class="text-xs font-bold text-cta mt-0.5">Opsi: {{ $payload['trade_in_payment'] ?? '-' }}</p>
                        @else
                            <p class="font-extrabold text-navy mt-1">
                                {{ ($payload['brand'] ?? '') . ' ' . ($payload['model'] ?? '') }} ({{ $payload['year'] ?? '' }})
                            </p>
                            <p class="text-xs text-ink mt-0.5">Skema: {{ $payload['scheme'] ?? $submission->typeLabel() }}</p>
                            <p class="text-xs font-bold text-cta mt-0.5">Menunggu Penilaian &amp; Jadwal Inspeksi Tim Showroom</p>
                        @endif
                    </div>
                </div>

                <div class="p-4 rounded-[10px] bg-emerald-50 border border-ready/30 text-sm text-emerald-950">
                    <p class="font-bold">Langkah Selanjutnya:</p>
                    <p class="text-xs sm:text-sm mt-1 leading-relaxed">
                        Simpan kode tiket <strong>#{{ $submission->ticket_code }}</strong> dan klik tombol di bawah untuk langsung terhubung ke
                        <strong>{{ $divisionHint }}</strong> Sanjaya Motor via WhatsApp dengan pesan yang sudah terisi otomatis.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button
                        type="button"
                        data-open-wa-modal
                        data-wa-context="{{ $waMessage }}"
                        class="flex-1 py-3 px-5 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-sm font-extrabold shadow-xs transition cursor-pointer"
                    >
                        Konfirmasi ke {{ $divisionHint }} via WhatsApp
                    </button>
                    <a
                        href="{{ route('public.home') }}"
                        class="py-3 px-5 rounded-[8px] border border-line bg-surface hover:bg-canvas text-center text-sm font-bold text-ink transition"
                    >
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
