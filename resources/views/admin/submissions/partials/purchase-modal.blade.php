<div
    id="purchase-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
>
    <div class="bg-surface w-full max-w-xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <h2 id="purchase-modal-title" class="text-base font-extrabold">Proses Deal Pembelian &amp; Cetak Faktur Pembelian</h2>
                <p id="purchase-ticket-label" class="text-xs text-blue-100 mt-0.5">-</p>
            </div>
            <button type="button" data-close-purchase-modal class="w-8 h-8 rounded-[8px] bg-white/10 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form id="purchase-form" action="#" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf

            {{-- Info Ringkas Tukar Tambah (hanya muncul untuk tab Tukar Tambah) --}}
            <div id="purchase-tradein-summary" class="hidden p-3.5 rounded-[10px] bg-navy-light/70 border border-navy/20 text-xs space-y-1">
                <p class="font-extrabold text-navy uppercase text-[10px] tracking-wider">RINGKASAN UNIT TUKAR TAMBAH</p>
                <p class="text-ink"><strong>Motor Lama Pelanggan:</strong> <span id="purchase-ti-old">-</span></p>
                <p class="text-ink"><strong>Unit Incaran Showroom:</strong> <span id="purchase-ti-target">-</span></p>
                <p class="text-muted"><strong>Skema Selisih:</strong> <span id="purchase-ti-payment">-</span></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label id="purchase-party-name-label" class="block text-xs font-bold text-ink mb-1">Nama Penjual (Sesuai KTP) *</label>
                    <input type="text" name="party_name" id="purchase-party-name" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">NIK KTP (16 Digit) *</label>
                    <input type="text" name="party_nik" maxlength="16" pattern="[0-9]{16}" required placeholder="3273xxxxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp *</label>
                    <input type="tel" name="party_wa" id="purchase-party-wa" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tanggal Transaksi *</label>
                    <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-ink mb-1">Alamat Lengkap *</label>
                    <textarea name="party_address" id="purchase-party-address" rows="2" required class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]"></textarea>
                </div>
                <div>
                    <label id="purchase-price-label" class="block text-xs font-bold text-ink mb-1">Harga Beli Deal (Rp) *</label>
                    <input type="text" inputmode="numeric" autocomplete="off" data-currency-input name="final_price" id="purchase-final-price" placeholder="Contoh: 15.000.000" required class="w-full h-10 px-3 text-sm font-extrabold text-cta bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Metode Pencairan / Pembayaran *</label>
                    <select name="payment_method" id="purchase-payment-method" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        <option value="transfer">Transfer Bank</option>
                        <option value="cash">Tunai di Showroom</option>
                        <option value="trade_in">Potong Harga / DP Tukar Tambah</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-ink mb-1">Info Rekening / Catatan Pembayaran (Opsional)</label>
                    <input type="text" name="bank_account_info" placeholder="Contoh: BCA 7770451889 a.n. Nama Penjual atau Pelunasan Selisih Tunai" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">No. BPKB (Opsional)</label>
                    <input type="text" name="bpkb_number" placeholder="Contoh: H03855184" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">An. BPKB (Opsional)</label>
                    <input type="text" name="bpkb_name" placeholder="Nama pemilik di BPKB" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">No. Faktur Pabrik (Opsional)</label>
                    <input type="text" name="factory_invoice_number" placeholder="Contoh: FH/AB/353078/I" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tgl. STNK (Opsional)</label>
                    <input type="text" name="stnk_date" placeholder="Contoh: 04/08/2027" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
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
                <button type="submit" id="purchase-submit-btn" class="px-5 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">Simpan &amp; Cetak Faktur Pembelian</button>
            </div>
        </form>
    </div>
</div>
