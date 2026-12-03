<div
    id="tradein-motor-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="tradein-motor-modal-title"
>
    <div class="bg-surface w-full max-w-4xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <h2 id="tradein-motor-modal-title" class="text-base sm:text-lg font-extrabold">Pilih Unit Ready Incaran Sanjaya Motor</h2>
                <p class="text-xs text-blue-100 mt-0.5">Klik salah satu unit motor di bawah ini untuk dijadikan target tukar tambah Anda</p>
            </div>
            <button type="button" data-close-ti-modal class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <div class="p-4 border-b border-line bg-canvas space-y-3 shrink-0">
            <input
                type="search"
                id="ti-modal-search"
                placeholder="Cari merek, model, tahun, atau plat motor..."
                class="w-full h-10 px-3.5 text-sm bg-white border border-line rounded-[8px] focus:outline-none focus:border-navy"
            >
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                <button type="button" data-ti-brand-filter="" class="shrink-0 px-3 py-1.5 rounded-full text-xs font-bold bg-navy text-white cursor-pointer">
                    Semua Merek
                </button>
                @foreach ($brands as $brand)
                    <button type="button" data-ti-brand-filter="{{ $brand }}" class="shrink-0 px-3 py-1.5 rounded-full text-xs font-bold bg-white border border-line text-ink hover:border-navy cursor-pointer">
                        {{ $brand }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto p-5">
            <div id="ti-modal-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($motorcycles as $motor)
                    <button
                        type="button"
                        data-pick-ti-motor="{{ $motor->id }}"
                        data-motor-brand="{{ $motor->brand }}"
                        data-motor-search="{{ strtolower($motor->full_name . ' ' . $motor->year . ' ' . $motor->plate_number . ' ' . $motor->style) }}"
                        class="w-full text-left rounded-[12px] border-2 {{ $motor->id === $selectedMotorId ? 'border-cta bg-cta-soft/40' : 'border-line bg-surface hover:border-navy' }} overflow-hidden transition cursor-pointer flex flex-col"
                    >
                        <div class="relative w-full h-44 bg-slate-100 overflow-hidden shrink-0">
                            <img src="{{ $motor->primary_photo_url }}" alt="{{ $motor->full_name }}" class="block w-full h-full object-cover">
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-white/95 text-ready text-[10px] font-extrabold shadow-xs">&bull; READY</span>
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-slate-900/75 text-white text-[10px] font-bold">{{ $motor->year }} &bull; {{ $motor->style }}</span>
                        </div>
                        <div class="p-3.5 space-y-1 flex-1 flex flex-col justify-between w-full">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase text-navy">{{ $motor->brand }}</p>
                                <p class="text-sm font-extrabold text-ink line-clamp-1">{{ $motor->model }}</p>
                                <p class="text-[11px] text-muted mt-0.5">{{ number_format($motor->mileage, 0, ',', '.') }} km &bull; {{ $motor->plate_number ?: 'Plat D' }}</p>
                            </div>
                            <div class="pt-2 mt-2 border-t border-line/70 flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-cta">Rp {{ number_format($motor->price, 0, ',', '.') }}</span>
                                <span data-picked-badge class="text-[10px] font-extrabold px-2 py-0.5 rounded shrink-0 {{ $motor->id === $selectedMotorId ? 'bg-cta text-white' : 'bg-navy-light text-navy' }}">
                                    {{ $motor->id === $selectedMotorId ? 'Terpilih ✓' : 'Pilih Unit' }}
                                </span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
