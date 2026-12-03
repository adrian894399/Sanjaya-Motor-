<div
    id="wa-admin-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="wa-modal-title"
>
    <div class="bg-surface w-full max-w-lg rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between">
            <div>
                <h2 id="wa-modal-title" class="text-base font-bold text-white">Pilih Admin WhatsApp Sanjaya Motor</h2>
                <p class="text-xs text-blue-100 mt-0.5">Tim kami siap merespons cepat di jam operasional showroom</p>
            </div>
            <button
                type="button"
                data-close-wa-modal
                aria-label="Tutup pop-up"
                class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
            >
                &times;
            </button>
        </div>

        <div class="p-5 space-y-4 max-h-[80vh] overflow-y-auto">
            <div class="bg-canvas border border-line rounded-[10px] p-3.5">
                <label for="wa-message-preview" class="block text-xs font-bold text-muted uppercase tracking-wide mb-1.5">
                    Pratinjau Pesan Otomatis
                </label>
                <textarea
                    id="wa-message-preview"
                    rows="3"
                    class="w-full text-sm text-ink bg-surface border border-line rounded-[8px] p-2.5 focus:outline-none focus:border-navy"
                >Halo Admin Sanjaya Motor Bandung, saya ingin menanyakan stok motor bekas yang ready.</textarea>
            </div>

            <div class="space-y-2.5">
                @forelse ($activeWaAdmins as $admin)
                    <div
                        class="flex items-center justify-between gap-3 p-3.5 rounded-[10px] border border-line hover:border-ready/60 hover:bg-emerald-50/40 transition"
                        data-wa-admin-card
                        data-division="{{ strtolower($admin->division) }}"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-navy text-white font-bold text-sm flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($admin->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-ink truncate">{{ $admin->name }}</p>
                                <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                    <span class="text-xs font-semibold text-navy bg-navy-light px-2 py-0.5 rounded-full">
                                        {{ $admin->division }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-ready">
                                        <span class="w-1.5 h-1.5 rounded-full bg-ready animate-pulse"></span>
                                        Online
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a
                            href="{{ route('public.whatsapp.redirect', $admin) }}"
                            data-wa-base-url="{{ route('public.whatsapp.redirect', $admin) }}"
                            target="_blank"
                            rel="noopener"
                            class="wa-admin-link shrink-0 px-3.5 py-2 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-bold transition"
                        >
                            Chat Sekarang
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-muted text-center py-4">Belum ada admin WhatsApp yang aktif saat ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
