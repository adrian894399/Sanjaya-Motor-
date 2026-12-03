@extends('layouts.admin')

@section('title', 'Manajemen Akun Admin — Khusus Owner SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight">Manajemen Akun Admin</h1>
                <span class="px-3 py-1 rounded-full bg-gold text-gold-ink text-[11px] font-extrabold uppercase">KHUSUS AKSES OWNER</span>
            </div>
            <p class="text-sm text-muted mt-0.5">Kelola akun login Owner &amp; Admin Showroom, reset sandi, serta daftar Admin WhatsApp (Leads Tracking)</p>
        </div>
        <button type="button" data-open-modal="create-user-modal" class="px-4 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-extrabold shadow-sm cursor-pointer">
            + Tambah Akun Baru
        </button>
    </div>

    {{-- 2 Role Access Preview Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="sm-card p-5 border-l-4 border-l-gold">
            <span class="px-2.5 py-1 rounded bg-gold text-gold-ink text-xs font-extrabold">Owner (Super Admin)</span>
            <p class="text-xs text-muted mt-2.5 leading-relaxed">Akses penuh seluruh modul: Dashboard &amp; Export PDF, Manajemen Stok &amp; Faktur A4, Pengajuan Masuk &amp; Export Excel, Banner &amp; Info Showroom, serta Kelola Akun Admin &amp; Daftar Admin WhatsApp.</p>
        </div>
        <div class="sm-card p-5 border-l-4 border-l-navy">
            <span class="px-2.5 py-1 rounded bg-navy-light text-navy text-xs font-extrabold">Admin Showroom (admin)</span>
            <p class="text-xs text-muted mt-2.5 leading-relaxed">Akses seluruh fitur operasional admin (Dashboard &amp; Export PDF, Manajemen Stok CRUD + Terjual + Faktur A4, Pengajuan Masuk + Jadwal Cek Unit + Export Excel, serta Banner &amp; Info Showroom) kecuali menu Kelola Akun Admin.</p>
        </div>
    </div>

    {{-- Filter & Table --}}
    <div class="sm-card overflow-hidden">
        <form action="{{ route('admin.users.index') }}" method="GET" class="p-4 border-b border-line flex flex-wrap items-center gap-2.5">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau email staf..." class="flex-1 min-w-[200px] h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            <select name="role" class="h-10 px-3 text-xs sm:text-sm bg-canvas border border-line rounded-[8px]">
                <option value="">Semua Role</option>
                <option value="owner" @selected($role === 'owner')>Owner (Super Admin)</option>
                <option value="admin" @selected($role === 'admin')>Admin Showroom</option>
            </select>
            <select name="status" class="h-10 px-3 text-xs sm:text-sm bg-canvas border border-line rounded-[8px]">
                <option value="">Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="h-10 px-4 rounded-[8px] bg-navy text-white text-xs font-bold cursor-pointer">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                    <tr>
                        <th class="px-4 py-3 font-bold">Nama &amp; Email</th>
                        <th class="px-4 py-3 font-bold">Role / Hak Akses</th>
                        <th class="px-4 py-3 font-bold">No. WhatsApp</th>
                        <th class="px-4 py-3 font-bold">Status Akun</th>
                        <th class="px-4 py-3 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/80">
                    @foreach ($users as $staff)
                        @php $isSelf = $staff->id === auth()->id(); @endphp
                        <tr class="hover:bg-canvas/70">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full {{ $staff->isOwner() ? 'bg-navy text-white' : 'bg-navy-light text-navy' }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($staff->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-ink">
                                            {{ $staff->name }}
                                            @if ($isSelf)
                                                <span class="ml-1 text-[10px] font-bold text-navy">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-muted">{{ $staff->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-extrabold uppercase {{ $staff->isOwner() ? 'bg-gold text-gold-ink' : 'bg-navy-light text-navy' }}">
                                    {{ $staff->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-muted">{{ $staff->phone ?: '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($isSelf)
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-navy text-[11px] font-bold">&bull; Aktif</span>
                                @else
                                    <form action="{{ route('admin.users.toggle', $staff) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold cursor-pointer {{ $staff->is_active ? 'bg-blue-50 text-navy hover:bg-slate-200' : 'bg-slate-200 text-sold hover:bg-blue-50' }}">
                                            &bull; {{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                    <button
                                        type="button"
                                        data-edit-user
                                        data-action="{{ route('admin.users.update', $staff) }}"
                                        data-name="{{ $staff->name }}"
                                        data-email="{{ $staff->email }}"
                                        data-phone="{{ $staff->phone }}"
                                        data-role="{{ $staff->role }}"
                                        data-active="{{ $staff->is_active ? '1' : '0' }}"
                                        class="px-2.5 py-1.5 rounded-[6px] bg-navy-light text-navy hover:bg-navy hover:text-white text-xs font-bold cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        data-reset-user
                                        data-action="{{ route('admin.users.reset-password', $staff) }}"
                                        data-name="{{ $staff->name }}"
                                        class="px-2.5 py-1.5 rounded-[6px] bg-amber-100 text-gold-ink hover:bg-gold text-xs font-bold cursor-pointer"
                                    >
                                        Reset Sandi
                                    </button>
                                    @if (! $isSelf)
                                        <form action="{{ route('admin.users.destroy', $staff) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $staff->name }} secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-2.5 py-1.5 rounded-[6px] bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed" title="Proteksi anti hapus diri sendiri">
                                            Terproteksi
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Moved Section: Daftar Admin WhatsApp --}}
    @include('admin.users.partials.wa-admins-section')

    @include('admin.users.partials.modals')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-users.js') }}" defer></script>
@endpush
