<div
    id="delete-motorcycle-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
>
    <div class="bg-surface w-full max-w-md rounded-[14px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-red-600 px-5 py-4 flex items-center justify-between text-white">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center font-extrabold text-sm" aria-hidden="true">!</span>
                <div>
                    <h2 id="delete-modal-title" class="text-sm sm:text-base font-extrabold">Konfirmasi Hapus Unit Motor</h2>
                    <p class="text-[11px] text-red-100">Penghapusan aman (Soft Delete)</p>
                </div>
            </div>
            <button
                type="button"
                data-close-delete-modal
                aria-label="Tutup konfirmasi hapus"
                class="w-7 h-7 rounded-[6px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
            >&times;</button>
        </div>

        <form id="delete-motorcycle-form" action="#" method="POST" class="p-5 space-y-4">
            @csrf
            @method('DELETE')

            <div class="space-y-2 text-xs sm:text-sm text-ink">
                <p>Apakah Anda yakin ingin menghapus unit berikut dari katalog dan daftar stok aktif?</p>
                <div class="p-3 rounded-[10px] bg-red-50 border border-red-200">
                    <p id="delete-unit-name" class="font-extrabold text-red-900">-</p>
                    <p id="delete-unit-meta" class="text-[11px] text-red-700 mt-0.5">-</p>
                </div>
                <p class="text-xs text-muted leading-relaxed">
                    Data unit ini <strong>tidak hilang permanen</strong> — sistem akan menyimpannya di <strong>Arsip Dihapus (Soft Delete)</strong> dan Anda bisa memulihkannya kapan saja melalui filter status <em>Arsip Dihapus</em>.
                </p>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    data-close-delete-modal
                    class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:bg-canvas cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-[8px] bg-red-600 hover:bg-red-700 text-white text-xs font-extrabold shadow-xs transition cursor-pointer"
                >
                    Ya, Hapus Unit
                </button>
            </div>
        </form>
    </div>
</div>
