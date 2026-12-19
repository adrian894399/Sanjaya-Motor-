<div
    id="import-motorcycles-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="import-modal-title"
>
    <div class="bg-surface w-full max-w-2xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <h2 id="import-modal-title" class="text-base font-extrabold">Import Stok Motor Massal (Excel)</h2>
                <p class="text-xs text-blue-100 mt-0.5">Input atau perbarui puluhan unit sekaligus dari Microsoft Excel + opsional pasangkan foto otomatis via ZIP</p>
            </div>
            <button
                type="button"
                data-close-import-modal
                aria-label="Tutup modal import"
                class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer"
            >&times;</button>
        </div>

        <form
            id="import-motorcycles-form"
            action="{{ route('admin.motorcycles.import.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6 space-y-5 overflow-y-auto"
        >
            @csrf

            {{-- Langkah 1: Download Template Excel --}}
            <div class="p-4 rounded-[10px] bg-navy-light/70 border border-navy/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                    <p class="text-xs font-extrabold text-navy uppercase tracking-wide">Langkah 1 &bull; Siapkan File Excel (.xlsx)</p>
                    <p class="text-xs text-ink leading-relaxed">
                        Unduh template Excel resmi untuk diisi di Microsoft Excel, atau langsung unggah file Excel stok showroom berformat <strong>.xlsx</strong>.
                    </p>
                    <p class="text-[11px] text-muted">
                        Plat nomor yang sudah ada akan otomatis <strong>diperbarui</strong> (tidak dobel).
                    </p>
                </div>
                <a
                    href="{{ route('admin.motorcycles.import.template') }}"
                    class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs font-extrabold shadow-xs transition"
                >
                    <span>Download Template Excel (.xlsx)</span>
                </a>
            </div>

            {{-- Langkah 2: Upload File Data Motor --}}
            <div class="space-y-2">
                <label for="import-data-file" class="block text-xs font-extrabold text-ink">
                    Langkah 2 &bull; File Data Motor (.xlsx / .csv) <span class="text-cta">*</span>
                </label>
                <label
                    for="import-data-file"
                    class="block p-4 rounded-[10px] border-2 border-dashed border-navy/35 hover:border-cta bg-canvas transition cursor-pointer"
                >
                    <input
                        id="import-data-file"
                        type="file"
                        name="file"
                        accept=".xlsx,.csv,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                        required
                        class="sr-only"
                    >
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p id="import-data-filename" class="text-xs sm:text-sm font-bold text-navy truncate">
                                Klik untuk pilih file Excel (.xlsx) atau CSV (.csv)
                            </p>
                            <p class="text-[11px] text-muted mt-0.5">
                                Kolom wajib minimal: Merek, Model/Tipe, Tahun, Plat Nomor, Harga (tulis TERJUAL jika sudah laku). Maks. 20 MB.
                            </p>
                        </div>
                        <span class="shrink-0 px-3 py-1.5 rounded-[6px] bg-navy text-white text-[11px] font-bold">Pilih File</span>
                    </div>
                </label>
            </div>

            {{-- Langkah 3: Opsional Upload ZIP Foto Motor --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <label for="import-photos-zip" class="block text-xs font-extrabold text-ink">
                        Langkah 3 &bull; Arsip Foto Motor (.zip)
                    </label>
                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-muted text-[10px] font-bold uppercase">Opsional</span>
                </div>
                <label
                    for="import-photos-zip"
                    class="block p-4 rounded-[10px] border-2 border-dashed border-line hover:border-navy bg-canvas transition cursor-pointer"
                >
                    <input
                        id="import-photos-zip"
                        type="file"
                        name="photos_zip"
                        accept=".zip,application/zip"
                        class="sr-only"
                    >
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p id="import-zip-filename" class="text-xs sm:text-sm font-bold text-ink truncate">
                                Opsional: Pilih file FOTO.zip (pencocokan otomatis berdasarkan Plat Nomor)
                            </p>
                            <p class="text-[11px] text-muted mt-0.5">
                                Format nama foto di dalam ZIP: <code class="font-mono text-navy">D 4839 UFW.jpeg</code> (foto utama), <code class="font-mono text-navy">D 4839 UFW 1.jpeg</code> (galeri/speedometer). Maks. 200 MB.
                            </p>
                        </div>
                        <span class="shrink-0 px-3 py-1.5 rounded-[6px] bg-white border border-line text-ink text-[11px] font-bold">Pilih ZIP</span>
                    </div>
                </label>
            </div>

            {{-- Aturan Singkat --}}
            <div class="p-3.5 rounded-[10px] bg-slate-50 border border-line text-[11px] text-muted space-y-1">
                <p class="font-bold text-ink">Tips Pengisian:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <li>Merek yang didukung: <strong>Honda, Yamaha, Kawasaki, Suzuki, Vespa</strong>.</li>
                    <li>Style: <strong>Matic, Sport, Off-Road/Trail, Bebek</strong> (otomatis terdeteksi jika dikosongkan).</li>
                    <li>Isi <strong>engine_cc = 0</strong> untuk motor listrik (tampil <em>Listrik (EV)</em>), dan <strong>kilometer = 0</strong> jika KM belum dicek.</li>
                </ul>
            </div>

            <div class="pt-3 border-t border-line flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    data-close-import-modal
                    class="px-4 py-2.5 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    id="import-submit-btn"
                    class="px-5 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-extrabold shadow-xs transition cursor-pointer"
                >
                    Import Stok Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
