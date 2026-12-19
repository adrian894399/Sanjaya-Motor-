<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin Showroom — SANJAYA MOTOR Bandung</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sanjaya-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F172A] text-ink antialiased min-h-screen">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Left Panel: Brand & Feature Showcase (Figma 4:3) --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-[#1E3A8A] via-[#172554] to-[#0F172A] p-8 sm:p-12 lg:p-14 flex flex-col justify-between text-white">
            <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-10 right-0 w-80 h-80 rounded-full bg-amber-400/10 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-[12px] bg-white p-1.5 flex items-center justify-center shadow-sm">
                    <img src="{{ asset('images/sanjaya-logo.png') }}" alt="Logo Sanjaya Motor" class="w-full h-full object-contain">
                </div>
                <div>
                    <p class="text-xl font-extrabold tracking-tight leading-none">SANJAYA MOTOR</p>
                    <p class="text-xs font-semibold tracking-[0.15em] uppercase text-blue-200/80 mt-1">ADMIN PORTAL</p>
                </div>
            </div>

            <div class="relative z-10 my-10 space-y-5 max-w-xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/20 border border-amber-300/30 text-gold text-xs font-bold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    PORTAL INTERNAL SHOWROOM
                </span>

                <h1 class="text-3xl sm:text-4xl font-extrabold leading-[1.15] tracking-tight">
                    Kelola Stok Unit &amp; Pengajuan Pelanggan dalam Satu Sistem
                </h1>

                <div class="space-y-3.5 pt-2">
                    <div class="flex items-start gap-4 p-4 rounded-[12px] bg-white/[0.06] border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-[8px] bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-200 font-bold shrink-0">01</div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-white">Update Stok &amp; Foto Unit Real-Time</h3>
                            <p class="text-xs sm:text-sm text-blue-100/75 mt-0.5">Sinkronisasi otomatis dengan katalog online pelanggan</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-[12px] bg-white/[0.06] border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-[8px] bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-gold font-bold shrink-0">02</div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-white">Pantau Pengajuan Kredit &amp; Tukar Tambah</h3>
                            <p class="text-xs sm:text-sm text-blue-100/75 mt-0.5">Respon cepat prospek buyback dan simulasi cicilan</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-[12px] bg-white/[0.06] border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-[8px] bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 font-bold shrink-0">03</div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-white">Atur Banner Promo &amp; Info Showroom</h3>
                            <p class="text-xs sm:text-sm text-blue-100/75 mt-0.5">Kontrol kampanye promosi beranda, kontak WA, dan faktur resmi A4</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-blue-200/60">
                &copy; {{ now()->year }} Sanjaya Motor &bull; Sistem Informasi Manajemen Showroom
            </p>
        </section>

        {{-- Right Panel: Auth Form (Figma 4:56) --}}
        <section class="bg-white p-8 sm:p-12 lg:p-14 flex flex-col justify-between">
            <div class="flex justify-end">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-navy transition">
                    &larr; Kembali ke Website Utama
                </a>
            </div>

            <div class="w-full max-w-[420px] mx-auto my-8 space-y-6">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-[6px] bg-[#EFF6FF] text-[#1E40AF] text-xs font-extrabold uppercase tracking-wider">
                        MASUK PORTAL
                    </span>
                    <h2 class="text-3xl font-extrabold text-ink tracking-tight">Selamat Datang Kembali</h2>
                    <p class="text-sm text-muted leading-relaxed">
                        Masuk menggunakan akun Owner atau Staf Admin yang terdaftar.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 rounded-[8px] bg-red-50 border border-red-200 text-xs font-semibold text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login-email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            USERNAME ATAU EMAIL
                        </label>
                        <input
                            id="login-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="owner@sanjayamotor.id"
                            class="w-full h-12 px-4 text-sm font-medium bg-[#F8FAFC] border border-[#CBD5E1] rounded-[8px] focus:outline-none focus:border-navy focus:bg-white transition"
                        >
                    </div>

                    <div>
                        <label for="login-password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            KATA SANDI
                        </label>
                        <div class="relative">
                            <input
                                id="login-password"
                                type="password"
                                name="password"
                                required
                                placeholder="••••••••••••"
                                class="w-full h-12 pl-4 pr-12 text-sm font-medium bg-[#F8FAFC] border border-[#CBD5E1] rounded-[8px] focus:outline-none focus:border-navy focus:bg-white transition"
                            >
                            <button
                                type="button"
                                data-toggle-password="#login-password"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-muted hover:text-navy px-1.5 py-1 cursor-pointer"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded accent-[#1E40AF]">
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="text-xs text-slate-400">Lupa sandi? Hubungi Owner</span>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-6 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-bold shadow-sm transition cursor-pointer"
                    >
                        Masuk ke Dashboard &rarr;
                    </button>

                    <p class="text-center text-xs text-slate-400">
                        Akses terbatas hanya untuk staf resmi Sanjaya Motor.
                    </p>
                </form>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                <span>SSL 256-bit Encrypted Connection</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Showroom Sanjaya Motor Bandung &bull; System v2.4
                </span>
            </div>
        </section>
    </div>

    <script src="{{ asset('js/admin-ui.js') }}" defer></script>
</body>
</html>
