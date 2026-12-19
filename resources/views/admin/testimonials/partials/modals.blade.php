{{-- Modal Tambah Rating & Ulasan --}}
<div
    id="create-testimonial-modal"
    data-admin-modal
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="create-testimonial-title"
>
    <div class="bg-surface w-full max-w-lg rounded-[14px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <div>
                <h2 id="create-testimonial-title" class="text-base font-extrabold">Tambah Rating &amp; Ulasan Baru</h2>
                <p class="text-[11px] text-blue-200">Otomatis masuk di urutan #1 dan sinkron ke beranda pembeli</p>
            </div>
            <button type="button" data-close-modal aria-label="Tutup modal" class="w-8 h-8 rounded-[6px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.testimonials.store') }}" method="POST" class="p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create-customer-name" class="block text-xs font-bold text-ink mb-1">Nama Pelanggan *</label>
                    <input
                        id="create-customer-name"
                        type="text"
                        name="customer_name"
                        maxlength="120"
                        required
                        placeholder="Contoh: Rizky Pratama"
                        class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"
                    >
                </div>
                <div>
                    <label for="create-unit-name" class="block text-xs font-bold text-ink mb-1">Unit Motor *</label>
                    <input
                        id="create-unit-name"
                        type="text"
                        name="unit_name"
                        maxlength="150"
                        required
                        placeholder="Contoh: Honda Vario 160 ABS"
                        class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"
                    >
                </div>
            </div>

            <div data-star-picker class="space-y-1.5">
                <label class="block text-xs font-bold text-ink">Rating Bintang *</label>
                <input type="hidden" name="rating" value="5" data-star-input>
                <div class="flex items-center gap-2">
                    <div class="inline-flex items-center gap-1 bg-canvas border border-line rounded-[8px] px-3 py-1.5">
                        @for ($s = 1; $s <= 5; $s++)
                            <button
                                type="button"
                                data-star-value="{{ $s }}"
                                aria-label="Pilih {{ $s }} bintang"
                                class="text-2xl leading-none transition hover:scale-110 cursor-pointer text-gold"
                            >&#9733;</button>
                        @endfor
                    </div>
                    <span data-star-label class="text-xs font-bold text-gold-ink">5 Bintang &mdash; Sangat Puas</span>
                </div>
            </div>

            <div>
                <label for="create-quote" class="block text-xs font-bold text-ink mb-1">Isi Ulasan Pelanggan *</label>
                <textarea
                    id="create-quote"
                    name="quote"
                    rows="3"
                    maxlength="600"
                    required
                    placeholder="Tulis pengalaman pelanggan saat beli, jual, atau tukar tambah di Sanjaya Motor..."
                    class="w-full p-3 text-sm bg-canvas border border-line rounded-[8px]"
                ></textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded border-line text-navy">
                <span>Langsung tayangkan di beranda web pembeli</span>
            </label>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:bg-canvas cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold shadow-xs transition cursor-pointer">Simpan Rating</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Rating & Ulasan --}}
<div
    id="edit-testimonial-modal"
    data-admin-modal
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="edit-testimonial-title"
>
    <div class="bg-surface w-full max-w-lg rounded-[14px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <div>
                <h2 id="edit-testimonial-title" class="text-base font-extrabold">Edit Rating &amp; Ulasan</h2>
                <p class="text-[11px] text-blue-200">Perubahan langsung sinkron ke halaman beranda pembeli</p>
            </div>
            <button type="button" data-close-modal aria-label="Tutup modal edit" class="w-8 h-8 rounded-[6px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form id="edit-testimonial-form" action="#" method="POST" class="p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit-customer-name" class="block text-xs font-bold text-ink mb-1">Nama Pelanggan *</label>
                    <input
                        id="edit-customer-name"
                        type="text"
                        name="customer_name"
                        maxlength="120"
                        required
                        class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"
                    >
                </div>
                <div>
                    <label for="edit-unit-name" class="block text-xs font-bold text-ink mb-1">Unit Motor *</label>
                    <input
                        id="edit-unit-name"
                        type="text"
                        name="unit_name"
                        maxlength="150"
                        required
                        class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"
                    >
                </div>
            </div>

            <div id="edit-testimonial-star-picker" data-star-picker class="space-y-1.5">
                <label class="block text-xs font-bold text-ink">Rating Bintang *</label>
                <input type="hidden" name="rating" value="5" data-star-input>
                <div class="flex items-center gap-2">
                    <div class="inline-flex items-center gap-1 bg-canvas border border-line rounded-[8px] px-3 py-1.5">
                        @for ($s = 1; $s <= 5; $s++)
                            <button
                                type="button"
                                data-star-value="{{ $s }}"
                                aria-label="Pilih {{ $s }} bintang"
                                class="text-2xl leading-none transition hover:scale-110 cursor-pointer text-gold"
                            >&#9733;</button>
                        @endfor
                    </div>
                    <span data-star-label class="text-xs font-bold text-gold-ink">5 Bintang &mdash; Sangat Puas</span>
                </div>
            </div>

            <div>
                <label for="edit-quote" class="block text-xs font-bold text-ink mb-1">Isi Ulasan Pelanggan *</label>
                <textarea
                    id="edit-quote"
                    name="quote"
                    rows="3"
                    maxlength="600"
                    required
                    class="w-full p-3 text-sm bg-canvas border border-line rounded-[8px]"
                ></textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input id="edit-is-active" type="checkbox" name="is_active" value="1" class="w-4 h-4 rounded border-line text-navy">
                <span>Tayangkan di beranda web pembeli</span>
            </label>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:bg-canvas cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs font-extrabold shadow-xs transition cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Rating & Ulasan --}}
<div
    id="delete-testimonial-modal"
    data-admin-modal
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-testimonial-title"
>
    <div class="bg-surface w-full max-w-md rounded-[14px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-red-600 px-5 py-4 flex items-center justify-between text-white">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center font-extrabold text-sm" aria-hidden="true">!</span>
                <div>
                    <h2 id="delete-testimonial-title" class="text-sm sm:text-base font-extrabold">Konfirmasi Hapus Rating</h2>
                    <p class="text-[11px] text-red-100">Ulasan akan dihapus dari daftar &amp; beranda</p>
                </div>
            </div>
            <button type="button" data-close-modal aria-label="Tutup konfirmasi hapus" class="w-7 h-7 rounded-[6px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form id="delete-testimonial-form" action="#" method="POST" class="p-5 space-y-4">
            @csrf
            @method('DELETE')

            <div class="space-y-2 text-xs sm:text-sm text-ink">
                <p>Apakah Anda yakin ingin menghapus ulasan pelanggan berikut?</p>
                <div class="p-3 rounded-[10px] bg-red-50 border border-red-200">
                    <p id="delete-testimonial-name" class="font-extrabold text-red-900">-</p>
                    <p id="delete-testimonial-unit" class="text-[11px] text-red-700 mt-0.5">-</p>
                </div>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:bg-canvas cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-[8px] bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold shadow-xs transition cursor-pointer">Ya, Hapus Ulasan</button>
            </div>
        </form>
    </div>
</div>
