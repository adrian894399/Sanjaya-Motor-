{{-- Modal Preview Foto Upload Pelanggan --}}
<div id="submission-photos-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/65 backdrop-blur-xs">
    <div class="bg-surface w-full max-w-4xl max-h-[90vh] rounded-[14px] border border-line shadow-2xl overflow-hidden flex flex-col">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <p id="sub-photos-ticket" class="text-[11px] font-bold uppercase tracking-wider text-gold">#TIKET</p>
                <h2 id="sub-photos-title" class="text-base font-extrabold">Foto Kondisi Unit Pelanggan</h2>
            </div>
            <button type="button" data-close-photos-modal class="w-8 h-8 rounded-[6px] bg-white/10 hover:bg-white/20 text-white font-bold cursor-pointer">&times;</button>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto p-5">
            <div id="sub-photos-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"></div>
        </div>

        <div class="px-5 py-3.5 bg-canvas border-t border-line flex justify-end shrink-0">
            <button type="button" data-close-photos-modal class="px-4 py-2 rounded-[8px] bg-navy text-white text-xs font-extrabold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
