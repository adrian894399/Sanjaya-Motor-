@php
    $testimonials = $testimonials ?? collect();
    $showDedicatedLink = $showDedicatedLink ?? false;
    $totalTestimonials = $testimonials->count();
    $activeCount = $testimonials->where('is_active', true)->count();
    $avgRating = $totalTestimonials > 0 ? number_format((float) $testimonials->avg('rating'), 1, ',', '.') : '0,0';
@endphp

<section id="kelola-rating-ulasan" class="sm-card overflow-hidden">
    <div class="px-5 py-4 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-extrabold text-[#0B1C30]">Rating &amp; Ulasan Pembeli (Beranda)</h2>
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-gold-ink text-[11px] font-extrabold">
                    &#9733; {{ $avgRating }} / 5,0
                </span>
            </div>
            <p class="text-xs text-muted mt-0.5">
                Kelola testimoni &amp; bintang rating yang tayang di beranda web pembeli ({{ $activeCount }} aktif dari {{ $totalTestimonials }} ulasan)
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($showDedicatedLink)
                <a
                    href="{{ route('admin.testimonials.index') }}"
                    class="px-3.5 py-2 rounded-[8px] border border-line bg-canvas hover:bg-navy-light text-navy text-xs font-bold transition"
                >
                    Halaman Penuh &rarr;
                </a>
            @endif
            <button
                type="button"
                data-open-modal="create-testimonial-modal"
                class="px-4 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold shadow-xs transition cursor-pointer"
            >
                + Tambah Rating
            </button>
        </div>
    </div>

    <div class="p-5 space-y-4">
        {{-- Mini Summary Strip --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-center">
            <div class="p-3 rounded-[8px] bg-canvas border border-line">
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Total Ulasan</p>
                <p class="text-base font-extrabold text-ink mt-0.5">{{ $totalTestimonials }} Ulasan</p>
            </div>
            <div class="p-3 rounded-[8px] bg-canvas border border-line">
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Aktif di Beranda</p>
                <p class="text-base font-extrabold text-ready mt-0.5">{{ $activeCount }} Tayang</p>
            </div>
            <div class="p-3 rounded-[8px] bg-canvas border border-line">
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Rata-rata Rating</p>
                <p class="text-base font-extrabold text-gold-ink mt-0.5">&#9733; {{ $avgRating }} / 5,0</p>
            </div>
        </div>

        @if ($testimonials->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                @foreach ($testimonials as $idx => $item)
                    @php $stars = max(1, min(5, (int) $item->rating)); @endphp
                    <article class="rounded-[10px] border border-line bg-canvas/50 p-4 flex flex-col justify-between gap-4 {{ $item->is_active ? '' : 'opacity-75' }}">
                        <div class="space-y-3">
                            {{-- Top Meta Badges --}}
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-navy-light text-navy text-[10px] font-extrabold">
                                        Urutan #{{ $item->sort_order }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $item->is_active ? 'bg-emerald-100 text-ready' : 'bg-slate-200 text-sold' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Disembunyikan' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-0.5 text-sm" aria-label="Rating {{ $stars }} dari 5 bintang">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <span class="{{ $s <= $stars ? 'text-gold' : 'text-slate-300' }}" aria-hidden="true">&#9733;</span>
                                    @endfor
                                    <span class="ml-1 text-[11px] font-extrabold text-ink">{{ $stars }}/5</span>
                                </div>
                            </div>

                            {{-- Quote --}}
                            <p class="text-xs sm:text-sm text-muted leading-relaxed">
                                &ldquo;{{ $item->quote }}&rdquo;
                            </p>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-line/80">
                            {{-- Reviewer Identity --}}
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-navy-light text-navy font-extrabold text-xs flex items-center justify-center shrink-0">
                                    {{ $item->initials }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-sm font-extrabold text-ink truncate">{{ $item->customer_name }}</p>
                                    <p class="text-[11px] text-muted truncate">{{ $item->unit_name }}</p>
                                </div>
                            </div>

                            {{-- Controls: Reorder + Edit + Toggle + Delete --}}
                            <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                @if ($totalTestimonials > 1)
                                    <form action="{{ route('admin.testimonials.reorder', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button
                                            type="submit"
                                            @disabled($idx === 0)
                                            title="Naikkan urutan"
                                            aria-label="Naikkan urutan ulasan"
                                            class="w-7 h-7 rounded-[6px] border border-line bg-white hover:bg-navy hover:text-white text-ink text-xs font-extrabold flex items-center justify-center transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                                        >&uarr;</button>
                                    </form>
                                    <form action="{{ route('admin.testimonials.reorder', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button
                                            type="submit"
                                            @disabled($idx === $totalTestimonials - 1)
                                            title="Turunkan urutan"
                                            aria-label="Turunkan urutan ulasan"
                                            class="w-7 h-7 rounded-[6px] border border-line bg-white hover:bg-navy hover:text-white text-ink text-xs font-extrabold flex items-center justify-center transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                                        >&darr;</button>
                                    </form>
                                    <form action="{{ route('admin.testimonials.reorder', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="sort_order"
                                            onchange="this.form.submit()"
                                            aria-label="Pilih posisi urutan ulasan"
                                            class="h-7 px-1.5 rounded-[6px] border border-line bg-white text-[11px] font-bold text-ink cursor-pointer"
                                        >
                                            @for ($pos = 1; $pos <= $totalTestimonials; $pos++)
                                                <option value="{{ $pos }}" @selected($idx + 1 === $pos)>#{{ $pos }}</option>
                                            @endfor
                                        </select>
                                    </form>
                                @endif

                                <button
                                    type="button"
                                    data-open-edit-testimonial
                                    data-edit-action="{{ route('admin.testimonials.update', $item) }}"
                                    data-customer-name="{{ $item->customer_name }}"
                                    data-unit-name="{{ $item->unit_name }}"
                                    data-rating="{{ $stars }}"
                                    data-quote="{{ $item->quote }}"
                                    data-is-active="{{ $item->is_active ? '1' : '0' }}"
                                    class="px-2.5 py-1 rounded-[6px] border border-navy text-navy hover:bg-navy hover:text-white text-xs font-bold transition cursor-pointer"
                                >
                                    Edit
                                </button>

                                <form action="{{ route('admin.testimonials.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="px-2.5 py-1 rounded-[6px] border border-line bg-white hover:bg-slate-100 text-ink text-xs font-bold transition cursor-pointer"
                                    >
                                        {{ $item->is_active ? 'Sembunyikan' : 'Tayangkan' }}
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    data-open-delete-testimonial
                                    data-delete-action="{{ route('admin.testimonials.destroy', $item) }}"
                                    data-customer-name="{{ $item->customer_name }}"
                                    data-unit-name="{{ $item->unit_name }}"
                                    class="px-2.5 py-1 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-[10px] border border-dashed border-line bg-canvas p-8 text-center space-y-3">
                <p class="text-sm font-bold text-ink">Belum ada rating &amp; ulasan pelanggan</p>
                <p class="text-xs text-muted">Tambahkan ulasan pembeli agar tampil pada bagian testimoni di beranda web pembeli.</p>
                <button
                    type="button"
                    data-open-modal="create-testimonial-modal"
                    class="inline-flex items-center px-4 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer"
                >
                    + Tambah Rating Pertama
                </button>
            </div>
        @endif
    </div>
</section>
