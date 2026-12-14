<div
    id="sold-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="sold-modal-title"
>
    <div class="bg-surface w-full max-w-2xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <h2 id="sold-modal-title" class="text-base font-extrabold">Tandai Unit Terjual &amp; Buat Faktur Penjualan</h2>
                <p id="sold-unit-subtitle" class="text-xs text-blue-100 mt-0.5">-</p>
            </div>
            <button type="button" data-close-sold-modal class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <form id="sold-form" action="#" method="POST" class="p-6 space-y-5 overflow-y-auto">
            @csrf

            {{-- Hybrid Auto-Fill from Website Submissions --}}
            <div class="p-4 rounded-[10px] bg-navy-light/70 border border-navy/20">
                <label for="sold-submission-select" class="block text-xs font-extrabold text-navy mb-1">
                    (Opsional) Ambil Otomatis dari Data Pengajuan Website
                </label>
                <select id="sold-submission-select" name="submission_id" class="w-full h-10 px-3 text-xs sm:text-sm bg-white border border-line rounded-[8px]">
                    <option value="">-- Pembeli Walk-in / Input Manual --</option>
                    @foreach ($webSubmissions as $sub)
                        <option value="{{ $sub['id'] }}">{{ $sub['label'] }}</option>
                    @endforeach
                </select>
                <p class="text-[11px] text-muted mt-1">Memilih pengajuan akan otomatis mengisi nama, WA, domisili, dan skema kredit pelanggan.</p>
            </div>

            {{-- Buyer KTP Identity --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Nama Pembeli (Sesuai KTP) *</label>
                    <input type="text" name="party_name" id="sold-party-name" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">NIK KTP (16 Digit) *</label>
                    <input type="text" name="party_nik" id="sold-party-nik" maxlength="16" pattern="[0-9]{16}" required placeholder="3273xxxxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp Pembeli *</label>
                    <input type="tel" name="party_wa" id="sold-party-wa" required placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tanggal Transaksi *</label>
                    <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-ink mb-1">Alamat Lengkap (Sesuai KTP) *</label>
                    <textarea name="party_address" id="sold-party-address" rows="2" required class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]"></textarea>
                </div>
            </div>

            {{-- Payment Details --}}
            <div class="pt-4 border-t border-line grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Metode Pembayaran *</label>
                    <select name="payment_method" id="sold-payment-method" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        <option value="cash">Cash / Transfer Tunai</option>
                        <option value="credit">Kredit via Mitra Leasing</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Harga Deal Akhir (Rp) *</label>
                    <input type="number" name="final_price" id="sold-final-price" min="1000000" step="50000" required class="w-full h-10 px-3 text-sm font-extrabold text-cta bg-canvas border border-line rounded-[8px]">
                </div>
            </div>

            <div id="sold-credit-fields" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-[10px] bg-cta-soft/70 border border-cta/20">
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Mitra Leasing</label>
                    <select name="leasing_id" id="sold-leasing-id" class="w-full h-10 px-2.5 text-xs bg-white border border-line rounded-[8px]">
                        <option value="">-- Pilih Leasing --</option>
                        @foreach ($leasings as $leasing)
                            <option value="{{ $leasing->id }}">{{ $leasing->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Uang Muka / DP (Rp)</label>
                    <input type="number" name="dp_amount" id="sold-dp-amount" min="0" step="100000" class="w-full h-10 px-3 text-xs bg-white border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tenor (Bulan)</label>
                    <input type="number" name="tenor_months" id="sold-tenor-months" min="1" max="60" value="23" class="w-full h-10 px-3 text-xs bg-white border border-line rounded-[8px]">
                </div>
            </div>

            {{-- Data Dokumen Tambahan Kwitansi (Opsional) --}}
            <div class="pt-4 border-t border-line space-y-3">
                <p class="text-xs font-extrabold text-navy">Data Dokumen Kwitansi (Opsional — untuk tampilan Kwitansi Penjualan)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">No. Faktur Pabrik</label>
                        <input type="text" name="factory_invoice_number" placeholder="Contoh: FH/AB/353078/I" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">No. BPKB</label>
                        <input type="text" name="bpkb_number" placeholder="Contoh: H03855184" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">An. BPKB</label>
                        <input type="text" name="bpkb_name" placeholder="Nama pemilik di BPKB" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Tgl. STNK</label>
                        <input type="text" name="stnk_date" placeholder="Contoh: 04/08/2027" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-ink mb-1">Keterangan Kwitansi</label>
                        <input type="text" name="notes" placeholder="Contoh: UANG MUKA Rp. 1.000.000,- + Sub Rp. 1.400.000,- = Rp. 2.400.000,-" class="w-full h-9 px-3 text-xs bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>
            </div>

            {{-- Handover Document Checklist --}}
            <div class="pt-4 border-t border-line">
                <p class="text-xs font-bold text-ink mb-2">Checklist Kelengkapan Serah Terima Dokumen</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    @foreach (['BPKB Asli', 'STNK Asli', 'Faktur Pembelian Asli', 'Kunci Cadangan', 'Kwitansi Bermeterai', 'Buku Servis / Garansi'] as $doc)
                        <label class="flex items-center gap-2 p-2.5 rounded-[8px] bg-canvas border border-line cursor-pointer">
                            <input type="checkbox" name="document_checklist[]" value="{{ $doc }}" checked class="accent-[#1E3A8A]">
                            <span class="font-semibold text-ink">{{ $doc }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button type="button" data-close-sold-modal class="px-4 py-2.5 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-extrabold transition cursor-pointer">
                    Simpan Transaksi &amp; Buka Kwitansi
                </button>
            </div>
        </form>
    </div>
</div>
