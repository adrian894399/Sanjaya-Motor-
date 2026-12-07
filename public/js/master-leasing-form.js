(() => {
    'use strict';

    const trashIconSvg = `
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
    `;

    document.addEventListener('DOMContentLoaded', () => {
        const tenorList = document.getElementById('tenor-repeater-list');
        const kelebihanList = document.getElementById('kelebihan-repeater-list');
        const dokumenList = document.getElementById('dokumen-repeater-list');

        const addTenorBtn = document.getElementById('add-tenor-row');
        const addKelebihanBtn = document.getElementById('add-kelebihan-row');
        const addDokumenBtn = document.getElementById('add-dokumen-row');

        let nextTenorIndex = Number(tenorList?.dataset.nextIndex || tenorList?.children.length || 0);

        addTenorBtn?.addEventListener('click', () => {
            if (!tenorList) return;
            const idx = nextTenorIndex++;
            const row = document.createElement('div');
            row.className = 'repeater-row grid grid-cols-12 gap-3 items-center';
            row.innerHTML = `
                <div class="col-span-5">
                    <input
                        type="number"
                        name="skema_tenor[${idx}][tenor]"
                        min="1"
                        max="120"
                        required
                        placeholder="Contoh: 23"
                        class="w-full h-10 px-3 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                    >
                </div>
                <div class="col-span-5">
                    <input
                        type="number"
                        name="skema_tenor[${idx}][bunga]"
                        step="0.01"
                        min="0"
                        max="20"
                        required
                        placeholder="Contoh: 1.85"
                        class="w-full h-10 px-3 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                    >
                </div>
                <div class="col-span-2 flex justify-end">
                    <button
                        type="button"
                        data-remove-row
                        aria-label="Hapus baris tenor"
                        class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer"
                    >
                        ${trashIconSvg}
                    </button>
                </div>
            `;
            tenorList.appendChild(row);
            row.querySelector('input')?.focus();
        });

        addKelebihanBtn?.addEventListener('click', () => {
            if (!kelebihanList) return;
            const row = document.createElement('div');
            row.className = 'repeater-row flex items-center gap-2.5';
            row.innerHTML = `
                <input
                    type="text"
                    name="kelebihan_utama[]"
                    required
                    placeholder="Masukkan poin keunggulan leasing..."
                    class="flex-1 h-10 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                >
                <button
                    type="button"
                    data-remove-row
                    aria-label="Hapus poin kelebihan"
                    class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0"
                >
                    ${trashIconSvg}
                </button>
            `;
            kelebihanList.appendChild(row);
            row.querySelector('input')?.focus();
        });

        addDokumenBtn?.addEventListener('click', () => {
            if (!dokumenList) return;
            const row = document.createElement('div');
            row.className = 'repeater-row flex items-center gap-2.5';
            row.innerHTML = `
                <input
                    type="text"
                    name="dokumen_syarat[]"
                    required
                    placeholder="Masukkan nama dokumen wajib..."
                    class="flex-1 h-10 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                >
                <button
                    type="button"
                    data-remove-row
                    aria-label="Hapus dokumen syarat"
                    class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0"
                >
                    ${trashIconSvg}
                </button>
            `;
            dokumenList.appendChild(row);
            row.querySelector('input')?.focus();
        });

        document.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('[data-remove-row]');
            if (!removeBtn) return;

            const row = removeBtn.closest('.repeater-row');
            const parent = row?.parentElement;
            if (!row || !parent) return;

            if (parent.querySelectorAll('.repeater-row').length <= 1) {
                row.querySelectorAll('input').forEach((input) => {
                    input.value = '';
                });
                row.querySelector('input')?.focus();
                return;
            }

            row.remove();
        });
    });
})();
