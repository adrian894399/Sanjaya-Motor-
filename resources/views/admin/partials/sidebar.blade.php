@php
    $isOwner = auth()->user()?->isOwner() ?? false;
@endphp

<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-[272px] bg-[#1E3A8A] text-white flex flex-col justify-between py-6 px-4 shadow-xl -translate-x-full lg:translate-x-0 transition-transform duration-200"
>
    <div class="space-y-6 overflow-y-auto no-scrollbar">
        <div class="flex items-center gap-3 px-2">
            <div class="w-10 h-10 rounded-[10px] bg-white p-1.5 flex items-center justify-center shadow-xs shrink-0">
                <img src="{{ asset('images/sanjaya-logo.png') }}" alt="Logo Sanjaya Motor" class="w-full h-full object-contain">
            </div>
            <div class="leading-tight">
                <p class="text-base font-extrabold tracking-tight text-white">SANJAYA MOTOR</p>
                <p class="text-[11px] font-bold tracking-wider uppercase text-[#FFE083]">ADMIN PORTAL</p>
            </div>
        </div>

        <nav class="space-y-1.5" aria-label="Menu Admin">
            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center justify-between px-4 py-2.5 rounded-[8px] text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#00236F] text-white shadow-xs' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('admin.motorcycles.index') }}"
                class="flex items-center justify-between px-4 py-2.5 rounded-[8px] text-sm font-semibold transition {{ request()->routeIs('admin.motorcycles.*') ? 'bg-[#00236F] text-white shadow-xs' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span>Manajemen Stok Motor</span>
            </a>

            <a
                href="{{ route('admin.submissions.index') }}"
                class="flex items-center justify-between px-4 py-2.5 rounded-[8px] text-sm font-semibold transition {{ request()->routeIs('admin.submissions.*') ? 'bg-[#00236F] text-white shadow-xs' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span>Pengajuan Masuk</span>
                @if (($pendingSubmissionsCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-cta text-white text-[11px] font-extrabold">
                        {{ $pendingSubmissionsCount }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('admin.master-leasing.index') }}"
                class="flex items-center justify-between px-4 py-2.5 rounded-[8px] text-sm font-semibold transition {{ request()->routeIs('admin.master-leasing.*') ? 'bg-[#00236F] text-white shadow-xs border-l-4 border-[#EA580C] pl-3' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span>Master Leasing</span>
            </a>

            <a
                href="{{ route('admin.showroom.index') }}"
                class="flex items-center justify-between px-4 py-2.5 rounded-[8px] text-sm font-semibold transition {{ request()->routeIs('admin.showroom.*') ? 'bg-[#00236F] text-white shadow-xs' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span>Banner &amp; Info Showroom</span>
            </a>

            @if ($isOwner)
                <div class="pt-2">
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="flex items-center justify-between gap-2 px-4 py-3 rounded-[10px] text-sm font-bold transition shadow-xs {{ request()->routeIs('admin.users.*') ? 'bg-white text-navy' : 'bg-white/95 text-navy hover:bg-white' }}"
                    >
                        <span class="leading-snug">Kelola Akun Admin</span>
                        <span class="px-2 py-0.5 rounded bg-gold text-gold-ink text-[10px] font-extrabold uppercase tracking-wide shrink-0">
                            OWNER
                        </span>
                    </a>
                </div>
            @endif
        </nav>
    </div>

    <div class="pt-4 border-t border-white/10 space-y-1">
        <a
            href="{{ route('public.home') }}"
            target="_blank"
            rel="noopener"
            class="flex items-center gap-2.5 px-4 py-2 rounded-[8px] text-sm font-semibold text-blue-100 hover:bg-white/10 transition"
        >
            <span>&#8599;</span>
            <span>Lihat Web Pembeli</span>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center gap-2.5 px-4 py-2 rounded-[8px] text-sm font-semibold text-[#FFDBCE] hover:bg-white/10 transition cursor-pointer"
            >
                <span>&#8617;</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
