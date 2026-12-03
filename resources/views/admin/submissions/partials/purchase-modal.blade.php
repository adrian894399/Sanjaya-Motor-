<div
    id="purchase-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
>
    <div class="bg-surface w-full max-w-xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white">
            <div>
                <h2 class="text-base font-extrabold">Proses Deal Pembelian &amp; Cetak Faktur Pembelian</h2>
                <p id="purchase-ticket-label" class="text-xs text-blue-100 mt-0.5">-</p>
            </div>
            <button type="button" data-close-purchase-modal class="w-8 h-8 rounded-[8px] bg-white/10 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form id="purchase-form" action="#" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nama Penjual (Sesuai KTP) *</label>
                    <input type="text" name="party_name" id="purchase-party-name" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">NIK KTP Penjual (16 Digit) *</label>
                    <input type="text" name="party_nik" maxlength="16" pattern="[0-9]{16}" required placeholder="3273xxxxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp Penjual *</label>
                    <input type="tel" name="party_wa" id="purchase-party-wa" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tanggal Pembelian *</label>
                    <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-ink mb-1">Alamat Penjual *</label>
                    <textarea name="party_address" id="purchase-party-address" rows="2" required class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Harga Beli Deal (Rp) *</label>
                    <input type="number" name="final_price" id="purchase-final-price" min="1000000" step="50000" required class="w-full h-10 px-3 text-sm font-extrabold text-cta bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Metode Pencairan *</label>
                    <select name="payment_method" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        <option value="transfer">Transfer Bank</option>
                        <option value="cash">Tunai di Showroom</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-ink mb-1">Info Rekening Pencairan (Jika Transfer)</label>
                    <input type="text" name="bank_account_info" placeholder="Contoh: BCA 7770451889 a.n. Nama Penjual" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
            </div>

            <div>
                <p class="text-xs font-bold text-ink mb-2">Checklist Dokumen Diterima Showroom</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    @foreach (['BPKB Asli', 'STNK Asli', 'Faktur Asli', 'KTP Pemilik & Kwitansi Bermeterai', 'Kunci Cadangan'] as $doc)
                        <label class="flex items-center gap-2 p-2 rounded-[8px] bg-canvas border border-line">
                            <input type="checkbox" name="document_checklist[]" value="{{ $doc }}" checked class="accent-[#1E3A8A]">
                            <span>{{ $doc }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 border-t border-line flex justify-end gap-2">
                <button type="button" data-close-purchase-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">Simpan &amp; Cetak Faktur Pembelian</button>
            </div>
        </form>
    </div>
</div>
