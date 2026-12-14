@php
    $user = auth()->user();
    $initials = collect(explode(' ', (string) $user?->name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="sticky top-0 z-30 h-16 lg:h-[76px] bg-white/90 backdrop-blur border-b border-line px-4 sm:px-6 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            id="admin-sidebar-toggle"
            aria-label="Buka menu sidebar"
            class="lg:hidden w-9 h-9 rounded-[8px] border border-line flex items-center justify-center text-navy hover:bg-canvas"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="flex items-center gap-2 min-w-0">
            <span class="hidden sm:inline-flex w-8 h-8 rounded-[8px] bg-cta-soft text-cta items-center justify-center font-bold text-sm shrink-0">&#8962;</span>
            <p class="text-sm sm:text-base font-bold text-ink truncate">Panel Manajemen Showroom Sanjaya Motor</p>
        </div>
    </div>

    <div class="flex items-center gap-4 shrink-0">
        <a
            href="{{ route('admin.submissions.index') }}"
            title="Pengajuan Menunggu"
            class="relative w-9 h-9 rounded-[8px] hover:bg-canvas flex items-center justify-center text-muted hover:text-navy transition"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if (($pendingSubmissionsCount ?? 0) > 0)
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-cta ring-2 ring-white"></span>
            @endif
        </a>

        <div class="flex items-center gap-2.5 pl-3 border-l border-line">
            <div class="text-right leading-tight hidden sm:block">
                <div class="flex items-center justify-end gap-1.5">
                    <p class="text-sm font-bold text-ink">{{ $user?->name }}</p>
                    @if ($user?->isOwner())
                        <span class="px-1.5 py-0.5 rounded bg-gold text-gold-ink text-[10px] font-extrabold uppercase">OWNER</span>
                    @endif
                </div>
                <p class="text-[11px] font-medium text-muted">{{ $user?->roleLabel() }}</p>
            </div>
            <div class="w-9 h-9 rounded-full bg-[#00236F] text-white font-extrabold text-xs flex items-center justify-center shadow-xs">
                {{ $initials ?: 'SM' }}
            </div>
        </div>
    </div>
</header>
