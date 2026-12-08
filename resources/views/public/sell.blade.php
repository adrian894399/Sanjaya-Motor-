@extends('layouts.app')

@section('title', 'Jual & Tukar Tambah Motor — SANJAYA MOTOR Bandung')

@section('content')
    @include('public.partials.sell-tradein-tabs', ['activeTab' => 'sell'])

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        @if ($errors->any())
            <div class="p-4 rounded-[12px] bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold">Mohon lengkapi data formulir jual motor:</p>
                <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section id="sell-form-section">
            <form action="{{ route('public.sell.store') }}" method="POST" enctype="multipart/form-data" class="sm-card p-6 sm:p-8 space-y-5">
                @csrf
                <input type="hidden" name="scheme" value="sell">

                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-line">
                    <div>
                        <h2 class="text-lg font-extrabold text-ink">Formulir Jual Motor (Cash Instan)</h2>
                        <p class="text-xs text-muted">Lengkapi data motor agar Tim Penilai kami dapat menghubungi Anda dengan penawaran terbaik.</p>
                    </div>
                    <span class="px-3 py-1.5 rounded-full text-xs font-extrabold bg-cta-soft text-cta">
                        Cash Instan (Jual Putus)
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Merek *</label>
                        <select name="brand" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            <option value="">-- Pilih Merek --</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand }}" @selected(old('brand') === $brand)>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Model / Tipe Motor *</label>
                        <input type="text" name="model" value="{{ old('model') }}" required placeholder="Contoh: Vario 160 ABS, NMAX 155" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Tahun Rakitan *</label>
                        <select name="year" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            @for ($y = now()->year; $y >= 2010; $y--)
                                <option value="{{ $y }}" @selected((int) old('year', 2022) === $y)>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Kilometer (KM) *</label>
                        <input type="number" name="mileage" value="{{ old('mileage', 12000) }}" min="0" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Plat Nomor *</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" required placeholder="Contoh: D 4521 XYZ" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div data-required-checkbox-group class="p-3.5 rounded-[10px] border {{ $errors->has('conditions') ? 'border-red-400 bg-red-50/40' : 'border-transparent p-0' }}">
                    <p class="text-xs font-bold text-ink mb-2">Kondisi Unit &amp; Surat Saat Ini * <span class="text-cta font-semibold">(Wajib pilih minimal 1)</span></p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach ($conditionOptions as $cond)
                            <label class="flex items-start gap-2.5 p-3 rounded-[8px] bg-canvas border border-line hover:border-navy cursor-pointer">
                                <input type="checkbox" name="conditions[]" value="{{ $cond }}" @checked(in_array($cond, old('conditions', []), true)) class="mt-0.5 accent-[#1E3A8A]">
                                <span class="text-xs font-semibold text-ink">{{ $cond }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('conditions')
                        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-line">
                    @include('public.partials.photo-upload-grid')
                </div>

                <div class="pt-3 border-t border-line grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Nama Pemilik *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp *</label>
                        <input type="tel" name="customer_wa" value="{{ old('customer_wa') }}" required placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Domisili *</label>
                        <input type="text" name="customer_city" value="{{ old('customer_city') }}" required placeholder="Kota Bandung / Cimahi" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Catatan Tambahan / Harga Harapan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Kelengkapan surat, riwayat servis, atau harga yang diharapkan..." class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-xs transition cursor-pointer">
                    Ajukan Penawaran &amp; Dapatkan Tiket #JM
                </button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
