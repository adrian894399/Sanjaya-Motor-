{{-- Daftar Admin WhatsApp (Leads Tracking) — Khusus Owner --}}
<div class="sm-card p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold text-[#0B1C30]">Daftar Admin WhatsApp (Leads Tracking)</h2>
            <p class="text-xs text-muted">Kelola daftar sales/admin aktif yang muncul di Pop-up WhatsApp web pembeli (format 628...).</p>
        </div>
        <button type="button" data-open-modal="add-wa-modal" class="px-4 py-2.5 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-extrabold shadow-xs cursor-pointer">
            + Tambah Admin WA
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        @forelse ($waAdmins as $wa)
            <form action="{{ route('admin.users.wa.update', $wa) }}" method="POST" class="p-3.5 rounded-[10px] border border-line bg-canvas space-y-2.5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <input type="text" name="name" value="{{ $wa->name }}" required class="h-9 px-2.5 text-xs font-bold bg-white border border-line rounded-[6px]">
                    <input type="text" name="division" value="{{ $wa->division }}" required class="h-9 px-2.5 text-xs bg-white border border-line rounded-[6px]">
                    <input type="text" name="phone" value="{{ $wa->phone }}" required placeholder="628xxxxxxxxxx" class="h-9 px-2.5 text-xs font-mono bg-white border border-line rounded-[6px]">
                </div>
                <div class="flex flex-wrap items-center gap-3 pt-0.5 text-[11px] font-semibold text-ink">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="hidden" name="handles_marketing" value="0">
                        <input type="checkbox" name="handles_marketing" value="1" @checked($wa->handles_marketing) class="accent-[#1E3A8A]">
                        <span>Marketing &amp; Sales</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="hidden" name="handles_trade_in" value="0">
                        <input type="checkbox" name="handles_trade_in" value="1" @checked($wa->handles_trade_in) class="accent-[#EA580C]">
                        <span>Jual Beli &amp; Tukar Tambah</span>
                    </label>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3 text-xs">
                        <label class="inline-flex items-center gap-1.5 font-bold cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked($wa->is_active) class="accent-[#16A34A]">
                            <span>Aktif / Online</span>
                        </label>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-ready font-bold">{{ $wa->total_clicks }} klik leads</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="submit" class="px-3 py-1 rounded-[6px] bg-navy text-white text-xs font-bold cursor-pointer">Simpan</button>
                        <button type="submit" form="delete-wa-{{ $wa->id }}" onclick="return confirm('Hapus admin WA ini?');" class="px-2.5 py-1 rounded-[6px] bg-red-50 text-red-700 text-xs font-bold cursor-pointer">Hapus</button>
                    </div>
                </div>
            </form>
            <form id="delete-wa-{{ $wa->id }}" action="{{ route('admin.users.wa.destroy', $wa) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
        @empty
            <p class="text-sm text-muted text-center py-6 lg:col-span-2">Belum ada kontak Admin WhatsApp terdaftar.</p>
        @endforelse
    </div>
</div>

{{-- Modal Add WhatsApp Admin --}}
<div id="add-wa-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <h2 class="text-base font-extrabold">Tambah Kontak Admin WhatsApp</h2>
            <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.users.wa.store') }}" method="POST" class="p-5 space-y-3.5">
            @csrf
            <div><label class="block text-xs font-bold mb-1">Nama Sales / Admin *</label><input type="text" name="name" required placeholder="Kang Dani" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div><label class="block text-xs font-bold mb-1">Divisi *</label><input type="text" name="division" required placeholder="Sales Unit / Admin Kredit / Tim Penilai" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div><label class="block text-xs font-bold mb-1">No. WhatsApp (Format 628...) *</label><input type="tel" name="phone" required placeholder="62812xxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div class="space-y-1.5 pt-1">
                <p class="text-xs font-bold text-ink">Kategori Tampil (Pop-up WA &amp; Footer)</p>
                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-ink">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="hidden" name="handles_marketing" value="0">
                        <input type="checkbox" name="handles_marketing" value="1" checked class="accent-[#1E3A8A]">
                        <span>Marketing &amp; Sales</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="hidden" name="handles_trade_in" value="0">
                        <input type="checkbox" name="handles_trade_in" value="1" class="accent-[#EA580C]">
                        <span>Jual Beli &amp; Tukar Tambah</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-whatsapp text-white text-xs font-extrabold cursor-pointer">Simpan Admin WA</button>
            </div>
        </form>
    </div>
</div>
