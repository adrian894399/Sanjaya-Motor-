<div
    id="revert-sold-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="revert-sold-modal-title"
>
    <div class="bg-surface w-full max-w-md rounded-[14px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-emerald-700 px-5 py-4 flex items-center justify-between text-white">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center font-extrabold text-sm" aria-hidden="true">&#8634;</span>
                <div>
                    <h2 id="revert-sold-modal-title" class="text-sm sm:text-base font-extrabold">Kembalikan Unit ke Stok Ready</h2>
                    <p class="text-[11px] text-emerald-100">Batalkan status terjual / transaksi simulasi</p>
                </div>
            </div>
            <button
                type="button"
                data-close-revert-sold-modal
                aria-label="Tutup konfirmasi batal terjual"
                class="w-7 h-7 rounded-[6px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
            >&times;</button>
        </div>

        <form id="revert-sold-form" action="#" method="POST" class="p-5 space-y-4">
            @csrf

            <div class="space-y-2.5 text-xs sm:text-sm text-ink">
                <p>Apakah Anda yakin ingin membatalkan status terjual dan mengembalikan unit berikut ke <strong>READY STOK</strong>?</p>
                <div class="p-3 rounded-[10px] bg-emerald-50 border border-emerald-200">
                    <p id="revert-sold-unit-name" class="font-extrabold text-emerald-950">-</p>
                    <p id="revert-sold-unit-meta" class="text-[11px] text-emerald-800 mt-0.5">-</p>
                    <p id="revert-sold-invoice-wrap" class="hidden text-[11px] font-bold text-amber-800 mt-1.5 pt-1.5 border-t border-emerald-200/80">
                        Faktur terkait yang akan dihapus: <span id="revert-sold-invoice" class="font-mono">-</span>
                    </p>
                </div>
                <ul class="text-xs text-muted leading-relaxed list-disc pl-4 space-y-1">
                    <li>Status unit kembali <strong>READY</strong> dan tampil lagi di katalog publik.</li>
                    <li>Data faktur penjualan unit ini akan dihapus agar statistik <em>Unit Terjual Bulan Ini</em> &amp; omzet dashboard tetap akurat.</li>
                    <li>Jika terhubung dengan tiket pengajuan web, status pengajuan kembali ke <strong>Menunggu</strong>.</li>
                </ul>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    data-close-revert-sold-modal
                    class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted hover:bg-canvas cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-[8px] bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-xs transition cursor-pointer"
                >
                    Ya, Kembalikan ke Ready
                </button>
            </div>
        </form>
    </div>
</div>
