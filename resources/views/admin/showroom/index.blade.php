@extends('layouts.admin')

@section('title', 'Banner Promo & Pengaturan Showroom — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-navy">MANAJEMEN TAMPILAN WEB</p>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight mt-0.5">Banner Promo &amp; Pengaturan Showroom</h1>
            <p class="text-sm text-muted">Atur slider banner beranda dan identitas kontak Showroom Sanjaya Motor Bandung</p>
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
                        <p class="text-xs text-muted">Mendukung banner foto landscape (1920&times;860) maupun video promosi (MP4/WEBM).</p>
                    </div>
                    <button type="button" data-open-modal="upload-banner-modal" class="px-4 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">
                        + Upload Banner Baru
                    </button>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Total Banner</p>
                        <p class="text-base font-extrabold text-ink mt-0.5">{{ $banners->count() }} Banner</p>
                    </div>
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Banner Aktif</p>
                        <p class="text-base font-extrabold text-cta mt-0.5">{{ $banners->where('is_active', true)->count() }} Tayang</p>
                    </div>
                    <div class="p-3 rounded-[8px] bg-canvas border border-line">
                        <p class="text-[10px] font-bold uppercase text-muted">Slot Banner</p>
                        <p class="text-base font-extrabold text-navy mt-0.5">Bebas (Unlimited)</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @php $totalBanners = $banners->count(); @endphp
                    @forelse ($banners as $bannerIdx => $banner)
                        <div class="p-3.5 rounded-[10px] border border-line bg-canvas/50 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                            <div class="w-full sm:w-44 aspect-[1920/860] rounded-[8px] overflow-hidden bg-slate-900 border border-line flex items-center justify-center shrink-0 relative">
                                @if ($banner->is_video)
                                    <video src="{{ $banner->image_url }}" muted playsinline preload="metadata" class="w-full h-full object-contain"></video>
                                    <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-slate-950/80 text-white text-[9px] font-extrabold tracking-wider">VIDEO</span>
                                @else
                                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'Banner Promo #' . $banner->sort_order }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-navy-light text-navy text-[10px] font-extrabold">Urutan #{{ $banner->sort_order }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $banner->is_active ? 'bg-emerald-100 text-ready' : 'bg-slate-200 text-sold' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="text-sm font-bold text-ink truncate">
                                    {{ $banner->title ?: 'Banner Promo #' . $banner->sort_order }}
                                </p>
                                @if ($banner->cta_text)
                                    <p class="text-xs text-muted truncate">
                                        Tombol CTA: <span class="font-semibold text-ink">{{ $banner->cta_text }}</span>
                                        @if ($banner->cta_link)
                                            &rarr; <span class="font-mono text-[11px]">{{ $banner->cta_link }}</span>
                                        @endif
                                    </p>
                                @elseif ($banner->cta_link)
                                    <p class="text-xs text-muted truncate">
                                        Link Banner: <span class="font-mono text-[11px]">{{ $banner->cta_link }}</span>
                                    </p>
                                @else
                                    <p class="text-xs text-muted">Full gambar promo (tanpa tombol CTA)</p>
                                @endif
                                <div class="pt-1.5 flex flex-wrap items-center gap-2">
                                    @if ($totalBanners > 1)
                                        <div class="inline-flex items-center gap-1">
                                            <form action="{{ route('admin.showroom.banners.reorder', $banner) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="up">
                                                <button
                                                    type="submit"
                                                    @disabled($bannerIdx === 0)
                                                    title="Naikkan urutan"
                                                    aria-label="Naikkan urutan banner"
                                                    class="w-7 h-7 rounded-[6px] border border-line bg-white hover:bg-navy hover:text-white text-ink text-xs font-extrabold flex items-center justify-center transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                                                >&uarr;</button>
                                            </form>
                                            <form action="{{ route('admin.showroom.banners.reorder', $banner) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="down">
                                                <button
                                                    type="submit"
                                                    @disabled($bannerIdx === $totalBanners - 1)
                                                    title="Turunkan urutan"
                                                    aria-label="Turunkan urutan banner"
                                                    class="w-7 h-7 rounded-[6px] border border-line bg-white hover:bg-navy hover:text-white text-ink text-xs font-extrabold flex items-center justify-center transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                                                >&darr;</button>
                                            </form>
                                            <form action="{{ route('admin.showroom.banners.reorder', $banner) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select
                                                    name="sort_order"
                                                    onchange="this.form.submit()"
                                                    aria-label="Pilih posisi urutan banner"
                                                    class="h-7 px-2 rounded-[6px] border border-line bg-white text-[11px] font-bold text-ink cursor-pointer"
                                                >
                                                    @for ($pos = 1; $pos <= $totalBanners; $pos++)
                                                        <option value="{{ $pos }}" @selected($bannerIdx + 1 === $pos)>Posisi #{{ $pos }}</option>
                                                    @endfor
                                                </select>
                                            </form>
                                        </div>
                                    @endif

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
            <form action="{{ route('admin.showroom.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf

                <div data-photo-slot class="relative space-y-1.5">
                    <label class="block text-xs font-bold text-ink">Foto atau Video Banner Promo (Maks. 50MB) *</label>
                    <input type="file" name="image" accept="image/*,video/mp4,video/webm,video/quicktime" required data-photo-input class="sr-only">

                    <button type="button" data-photo-trigger class="w-full h-36 rounded-[10px] border-2 border-dashed border-line hover:border-navy bg-canvas flex flex-col items-center justify-center gap-1.5 text-center p-3 transition cursor-pointer">
                        <span class="text-xs font-bold text-navy">+ Pilih Foto atau Video Promo</span>
                        <span class="text-[11px] text-muted">Foto landscape (JPG/PNG/WEBP) atau Video promosi (MP4/WEBM/MOV)</span>
                    </button>

                    <div data-photo-preview-wrap class="hidden rounded-[10px] border border-line bg-canvas p-2.5 space-y-2">
                        <div class="w-full aspect-[1920/860] rounded-[8px] overflow-hidden bg-slate-900 flex items-center justify-center">
                            <img data-photo-preview-img src="" alt="Preview Banner" class="w-full h-full object-contain">
                            <video data-photo-preview-video src="" controls muted playsinline class="hidden w-full h-full object-contain"></video>
                        </div>
                        <p data-photo-filename class="text-[11px] text-muted truncate"></p>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" data-photo-trigger class="py-1.5 rounded-[6px] bg-navy-light text-navy hover:bg-navy hover:text-white text-xs font-bold transition cursor-pointer">Ganti File</button>
                            <button type="button" data-photo-clear class="py-1.5 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Teks Tombol CTA <span class="font-normal text-muted">(Opsional)</span></label>
                            <input type="text" name="cta_text" placeholder="Contoh: Lihat Katalog" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Link CTA <span class="font-normal text-muted">(Opsional)</span></label>
                            <input type="text" name="cta_link" placeholder="Contoh: /katalog" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        </div>
                    </div>
                    <p class="text-[11px] text-muted">Kosongkan keduanya jika banner ingin tampil full foto tanpa tombol.</p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">Unggah Banner</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
