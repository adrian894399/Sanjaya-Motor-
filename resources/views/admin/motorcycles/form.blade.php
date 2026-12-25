@extends('layouts.admin')

@section('title', ($motorcycle->exists ? 'Edit Unit Motor' : 'Tambah Unit Motor') . ' — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.motorcycles.index') }}" class="text-xs font-bold text-navy hover:underline">&larr; Kembali ke Manajemen Stok</a>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] mt-1">
                {{ $motorcycle->exists ? 'Edit Unit: ' . $motorcycle->full_name : 'Tambah Unit Motor Baru' }}
            </h1>
        </div>
    </div>

    <form
        action="{{ $motorcycle->exists ? route('admin.motorcycles.update', $motorcycle) : route('admin.motorcycles.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="sm-card p-6 space-y-6"
    >
        @csrf
        @if ($motorcycle->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-ink mb-1">Merek *</label>
                <select name="brand" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected(old('brand', $motorcycle->brand) === $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Model / Tipe Unit *</label>
                <input type="text" name="model" value="{{ old('model', $motorcycle->model) }}" required placeholder="Contoh: Vario 160 ABS Grande" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Style / Kategori *</label>
                <select name="style" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    @foreach ($styles as $style)
                        <option value="{{ $style }}" @selected(old('style', $motorcycle->style) === $style)>{{ $style }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Tahun Rakitan *</label>
                <input type="number" name="year" value="{{ old('year', $motorcycle->year) }}" min="2005" max="{{ now()->year + 1 }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Warna *</label>
                <input type="text" name="color" value="{{ old('color', $motorcycle->color) }}" required placeholder="Matte Black" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Kilometer (KM) *</label>
                <input type="number" name="mileage" value="{{ old('mileage', $motorcycle->mileage ?? 5000) }}" min="0" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Kapasitas Mesin (CC, 0 jika Listrik) *</label>
                <input type="number" name="engine_cc" value="{{ old('engine_cc', $motorcycle->engine_cc ?? 150) }}" min="0" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Harga Jual Showroom (Rp) *</label>
                @php
                    $rawPrice = old('price', $motorcycle->price);
                    $priceDigits = is_scalar($rawPrice) ? preg_replace('/\D+/', '', (string) $rawPrice) : '';
                    $formattedPrice = $priceDigits !== '' ? number_format((int) $priceDigits, 0, ',', '.') : '';
                @endphp
                <input type="text" inputmode="numeric" autocomplete="off" data-currency-input name="price" value="{{ $formattedPrice }}" placeholder="Contoh: 20.000.000" required class="w-full h-10 px-3 text-sm font-extrabold text-cta bg-canvas border border-line rounded-[8px]">
            </div>

            <div>
                <label class="block text-xs font-bold text-ink mb-1">Badge Highlight (Opsional)</label>
                <select name="highlight_badge" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    <option value="">-- Tanpa Badge --</option>
                    @foreach (['KM Rendah', 'Unit Pilihan', 'Kredit Mudah', 'Tahun 2026', 'Motor Listrik'] as $badge)
                        <option value="{{ $badge }}" @selected(old('highlight_badge', $motorcycle->highlight_badge) === $badge)>{{ $badge }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Legalitas & Identitas Dokumen (Untuk Faktur A4) --}}
        <div class="pt-5 border-t border-line">
            <h2 class="text-sm font-extrabold text-navy mb-3">Legalitas Unit (Untuk Faktur Resmi A4)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nomor Polisi / Plat *</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number', $motorcycle->plate_number) }}" required placeholder="D 4821 VAF" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nomor Rangka (Opsional)</label>
                    <input type="text" name="frame_number" value="{{ old('frame_number', $motorcycle->frame_number) }}" placeholder="MH1KF0119PK..." class="w-full h-10 px-3 text-sm font-mono bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nomor Mesin (Opsional)</label>
                    <input type="text" name="engine_number" value="{{ old('engine_number', $motorcycle->engine_number) }}" placeholder="KF01E110..." class="w-full h-10 px-3 text-sm font-mono bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Status Pajak *</label>
                    <input type="text" name="tax_status" value="{{ old('tax_status', $motorcycle->tax_status ?? 'Hidup Panjang') }}" required placeholder="Hidup s.d. Agu 2027" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-ink mb-1">Deskripsi Kondisi &amp; Kelengkapan</label>
            <textarea name="description" rows="3" class="w-full p-3 text-sm bg-canvas border border-line rounded-[8px]">{{ old('description', $motorcycle->description) }}</textarea>
        </div>

        {{-- Multi-Photo Upload with Preview & Remove --}}
        <div class="pt-5 border-t border-line space-y-3">
            <div>
                <label class="block text-sm font-extrabold text-ink">Upload Foto Unit (Multi-Foto, Maks. 6 gambar, 4MB/foto)</label>
                <p class="text-xs text-muted mt-0.5">Preview foto yang baru dipilih muncul di bawah — Anda bisa menghapus atau menambah foto sebelum menyimpan.</p>
                <input
                    type="file"
                    name="photos[]"
                    multiple
                    accept="image/*"
                    data-multi-photo-input
                    data-preview-container="motor-new-photos-preview"
                    class="mt-2 w-full text-sm bg-canvas border border-dashed border-navy/40 rounded-[10px] p-4"
                >
                <div id="motor-new-photos-preview" class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3"></div>
            </div>

            @if ($motorcycle->exists && $motorcycle->photos->isNotEmpty())
                <div class="pt-2">
                    <p class="text-xs font-bold text-ink mb-2">Foto Tersimpan Saat Ini:</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ($motorcycle->photos as $photo)
                            <div class="p-2 rounded-[10px] border {{ $photo->is_primary ? 'border-cta bg-cta-soft/40' : 'border-line bg-canvas' }} space-y-2">
                                <img src="{{ $photo->url }}" alt="Foto unit" class="w-full h-24 object-cover rounded-[6px]">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="flex items-center gap-1.5 text-[11px] font-bold text-ink cursor-pointer">
                                        <input type="radio" name="primary_photo_id" value="{{ $photo->id }}" @checked($photo->is_primary) class="accent-[#EA580C]">
                                        <span>Utama</span>
                                    </label>
                                    <button
                                        type="submit"
                                        form="delete-photo-{{ $photo->id }}"
                                        onclick="return confirm('Hapus foto ini?');"
                                        class="px-2 py-0.5 rounded bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-[10px] font-bold cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-4 border-t border-line flex items-center justify-end gap-3">
            <a href="{{ route('admin.motorcycles.index') }}" class="px-5 py-2.5 rounded-[8px] border border-line text-sm font-bold text-muted">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-xs transition cursor-pointer">
                {{ $motorcycle->exists ? 'Simpan Perubahan Unit' : 'Simpan Unit ke Katalog' }}
            </button>
        </div>
    </form>

    @if ($motorcycle->exists)
        @foreach ($motorcycle->photos as $photo)
            <form id="delete-photo-{{ $photo->id }}" action="{{ route('admin.motorcycles.photo.destroy', [$motorcycle, $photo]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
