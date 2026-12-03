@extends('layouts.admin')

@section('title', 'Banner Promo & Pengaturan Showroom — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-navy">MANAJEMEN TAMPILAN WEB</p>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight mt-0.5">Banner Promo &amp; Pengaturan Showroom</h1>
            <p class="text-sm text-muted">Atur slider banner beranda dan identitas kontak showroom Otista 128</p>
        </div>
        <span class="px-3.5 py-2 rounded-full bg-navy-light text-navy text-xs font-bold w-fit">
            &bull; Semua Perubahan Langsung Sinkron ke Web Pembeli
        </span>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Banners --}}
        <div class="xl:col-span-7 space-y-6">
            <div class="sm-card p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B1C30]">Slider Banner Halaman Utama</h2>
                        <p class="text-xs text-muted">Banner aktif akan tampil otomatis di Hero Promo Slider beranda pembeli.</p>
                    </div>
                    <button type="button" data-open-modal="upload-banner-modal" class="px-4 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">
                        + Upload Banner Baru
                    </button>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Slot Terpakai</p>
                        <p class="text-base font-extrabold text-ink mt-0.5">{{ $banners->count() }} / 5</p>
                    </div>
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Banner Aktif</p>
                        <p class="text-base font-extrabold text-cta mt-0.5">{{ $banners->where('is_active', true)->count() }} Tayang</p>
                    </div>
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Rasio Standar</p>
                        <p class="text-base font-extrabold text-navy mt-0.5">16 : 9</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse ($banners as $banner)
                        <div class="p-3.5 rounded-[10px] border border-line bg-canvas/50 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full sm:w-40 h-24 rounded-[8px] object-cover bg-slate-200 shrink-0">
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-navy-light text-navy text-[10px] font-extrabold">Urutan #{{ $banner->sort_order }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $banner->is_active ? 'bg-emerald-100 text-ready' : 'bg-slate-200 text-sold' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="text-sm font-bold text-ink truncate">{{ $banner->title }}</p>
                                <p class="text-xs text-muted line-clamp-1">{{ $banner->subtitle }}</p>
                                <div class="pt-1.5 flex items-center gap-2">
                                    <form action="{{ route('admin.showroom.banners.toggle', $banner) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded-[6px] border border-navy text-navy hover:bg-navy hover:text-white text-xs font-bold transition cursor-pointer">
                                            {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.showroom.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Hapus banner ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-muted text-center py-6">Belum ada banner promo.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Showroom Settings & Live Preview Card --}}
        <div class="xl:col-span-5 space-y-5">
            <form action="{{ route('admin.showroom.settings.update') }}" method="POST" class="sm-card p-5 space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <h2 class="text-base font-extrabold text-[#0B1C30]">Informasi &amp; Kontak Showroom</h2>
                    <p class="text-xs text-muted mt-0.5">Tampil pada topbar, footer, halaman detail, dan kop surat faktur resmi.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nama Showroom *</label>
                    <input type="text" name="showroom_name" value="{{ $settings['showroom_name'] ?? 'SANJAYA MOTOR' }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tagline Showroom *</label>
                    <input type="text" name="tagline" value="{{ $settings['tagline'] ?? '' }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Alamat Lengkap Showroom *</label>
                    <textarea name="address" rows="2" required class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]">{{ $settings['address'] ?? '' }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Hotline / Telepon *</label>
                        <input type="text" name="phone_display" value="{{ $settings['phone_display'] ?? '' }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Email Showroom *</label>
                        <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Jam Operasional *</label>
                    <input type="text" name="opening_hours" value="{{ $settings['opening_hours'] ?? '' }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Catatan Garansi Mesin</label>
                    <textarea name="warranty_note" rows="2" class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]">{{ $settings['warranty_note'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">URL Google Maps (Opsional)</label>
                    <input type="url" name="maps_url" value="{{ $settings['maps_url'] ?? '' }}" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>

                <button type="submit" class="w-full py-3 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold transition cursor-pointer">
                    Simpan Perubahan Showroom
                </button>
            </form>

            <div class="rounded-[12px] bg-[#0B1C30] text-white p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold">Cek Hasil Live</h3>
                    <span class="px-2 py-0.5 rounded bg-white/15 text-[10px] font-bold uppercase">WEB PEMBELI</span>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Lihat langsung bagaimana slider banner baru dan informasi showroom tampil bagi calon pembeli di beranda Sanjaya Motor.
                </p>
                <a href="{{ route('public.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-gold hover:underline">
                    Buka Tampilan Pengunjung &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Modal Upload Banner --}}
    <div id="upload-banner-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
            <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
                <h2 class="text-base font-extrabold">Upload Banner Promo Baru</h2>
                <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
            </div>
            <form action="{{ route('admin.showroom.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3.5">
                @csrf
                <div><label class="block text-xs font-bold mb-1">Judul Banner *</label><input type="text" name="title" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                <div><label class="block text-xs font-bold mb-1">Subjudul / Deskripsi Singkat</label><input type="text" name="subtitle" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>

                <div data-photo-slot class="relative space-y-1.5">
                    <label class="block text-xs font-bold text-ink">Gambar Banner (16:9, Maks. 4MB) *</label>
                    <input type="file" name="image" accept="image/*" required data-photo-input class="sr-only">

                    <button type="button" data-photo-trigger class="w-full h-32 rounded-[10px] border-2 border-dashed border-line hover:border-navy bg-canvas flex flex-col items-center justify-center gap-1.5 text-center p-3 transition cursor-pointer">
                        <span class="text-xs font-bold text-navy">+ Pilih Gambar Banner</span>
                        <span class="text-[11px] text-muted">Klik untuk memilih gambar 16:9 (JPG/PNG/WEBP)</span>
                    </button>

                    <div data-photo-preview-wrap class="hidden rounded-[10px] border border-line bg-canvas p-2.5 space-y-2">
                        <img data-photo-preview-img src="" alt="Preview Banner" class="w-full h-32 object-cover rounded-[8px] bg-slate-100">
                        <p data-photo-filename class="text-[11px] text-muted truncate"></p>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" data-photo-trigger class="py-1.5 rounded-[6px] bg-navy-light text-navy hover:bg-navy hover:text-white text-xs font-bold transition cursor-pointer">Ganti Foto</button>
                            <button type="button" data-photo-clear class="py-1.5 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-bold mb-1">Teks Tombol CTA</label><input type="text" name="cta_text" value="Lihat Katalog" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                    <div><label class="block text-xs font-bold mb-1">Link CTA</label><input type="text" name="cta_link" value="/katalog" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta text-white text-xs font-extrabold cursor-pointer">Unggah Banner</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
