<div
    id="booking-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="booking-modal-title"
>
    <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between">
            <div>
                <h2 id="booking-modal-title" class="text-base font-bold text-white">Jadwalkan Cek Unit di Showroom</h2>
                <p class="text-xs text-blue-100 mt-0.5">{{ $motorcycle->full_name }} ({{ $motorcycle->year }})</p>
            </div>
            <button
                type="button"
                data-close-booking-modal
                aria-label="Tutup modal"
                class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
            >
                &times;
            </button>
        </div>

        <form action="{{ route('public.motorcycle.booking', $motorcycle) }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="booking_name" class="block text-xs font-bold text-ink mb-1">Nama Lengkap *</label>
                <input
                    id="booking_name"
                    type="text"
                    name="customer_name"
                    value="{{ old('customer_name') }}"
                    required
                    placeholder="Contoh: Agus Setiawan"
                    class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                >
            </div>

            <div>
                <label for="booking_wa" class="block text-xs font-bold text-ink mb-1">Nomor WhatsApp Aktif *</label>
                <input
                    id="booking_wa"
                    type="tel"
                    name="customer_wa"
                    value="{{ old('customer_wa') }}"
                    required
                    placeholder="0812xxxxxxxx"
                    class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="booking_date" class="block text-xs font-bold text-ink mb-1">Tanggal Kunjungan *</label>
                    <input
                        id="booking_date"
                        type="date"
                        name="visit_date"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('visit_date', now()->addDay()->toDateString()) }}"
                        required
                        class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                    >
                </div>

                <div>
                    <label for="booking_slot" class="block text-xs font-bold text-ink mb-1">Sesi Jam *</label>
                    <select
                        id="booking_slot"
                        name="visit_slot"
                        required
                        class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                    >
                        @foreach ($bookingSlots as $slot)
                            <option value="{{ $slot }}" @selected(old('visit_slot') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="booking_notes" class="block text-xs font-bold text-ink mb-1">Catatan Tambahan (Opsional)</label>
                <textarea
                    id="booking_notes"
                    name="notes"
                    rows="2"
                    placeholder="Misal: Sekalian ingin konsultasi kredit / tukar tambah"
                    class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                >{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" data-close-booking-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:text-ink cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold transition cursor-pointer">
                    Konfirmasi Jadwal Kunjungan
                </button>
            </div>
        </form>
    </div>
</div>
