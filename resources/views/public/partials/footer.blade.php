<footer class="bg-surface text-ink mt-16 border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-[8px] bg-navy-light border border-line p-1.5 flex items-center justify-center">
                        <img src="{{ asset('images/sanjaya-logo.png') }}" alt="Logo Sanjaya Motor" class="w-full h-full object-contain">
                    </div>
                    <p class="font-extrabold text-navy tracking-tight">{{ $showroomSettings['showroom_name'] ?? 'SANJAYA MOTOR' }}</p>
                </div>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['tagline'] ?? 'Pusat Motor Bekas Terlengkap & Terpercaya di Bandung.' }}
                    Jual beli, tukar tambah, cash & kredit dengan unit KM rendah siap pakai.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Jam Operasional</h3>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['opening_hours'] ?? 'Senin – Sabtu: 08.30 – 17.30 WIB' }}
                </p>
                <span class="inline-flex items-center gap-1.5 mt-3 px-3 py-1 rounded-full bg-navy-light text-navy text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-cta"></span>
                    Showroom Siap Melayani
                </span>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Lokasi & Kontak</h3>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['address'] ?? 'Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung' }}
                </p>
                <p class="text-xs text-muted mt-2">Telepon: {{ $showroomSettings['phone_display'] ?? '(022) 420-8128' }}</p>
                <p class="text-xs text-muted">Email: {{ $showroomSettings['email'] ?? 'halo@sanjayamotor.id' }}</p>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Layanan Pembeli</h3>
                <ul class="space-y-2 text-xs sm:text-sm text-muted">
                    <li><a href="{{ route('public.catalog') }}" class="hover:text-navy font-medium transition">Katalog Motor Ready</a></li>
                    <li><a href="{{ route('public.credit.index') }}" class="hover:text-navy font-medium transition">Simulasi Kredit Cicilan Ringan</a></li>
                    <li><a href="{{ route('public.sell.index') }}" class="hover:text-navy font-medium transition">Jasa Titip Jual & Cash Instan</a></li>
                    <li><a href="{{ route('public.trade-in.index') }}" class="hover:text-navy font-medium transition">Tukar Tambah (Trade-In)</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-line flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-muted">
            <p>Hak Cipta &copy; {{ now()->year }} {{ $showroomSettings['showroom_name'] ?? 'SANJAYA MOTOR' }} Bandung.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-navy transition">Portal Admin</a>
            </div>
        </div>
    </div>
</footer>
