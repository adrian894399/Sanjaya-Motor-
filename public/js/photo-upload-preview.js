(() => {
    'use strict';

    const formatSize = (bytes) => {
        if (!bytes) return '';
        if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    const initSingleSlots = () => {
        document.querySelectorAll('[data-photo-slot]').forEach((slot) => {
            const input = slot.querySelector('[data-photo-input]');
            const emptyBtn = slot.querySelector(':scope > [data-photo-trigger]');
            const previewWrap = slot.querySelector('[data-photo-preview-wrap]');
            const previewImg = slot.querySelector('[data-photo-preview-img]');
            const fileNameEl = slot.querySelector('[data-photo-filename]');
            const clearBtn = slot.querySelector('[data-photo-clear]');
            let objectUrl = null;

            if (!input || !emptyBtn || !previewWrap || !previewImg) return;

            const showPreview = (file) => {
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);
                previewImg.src = objectUrl;
                if (fileNameEl) fileNameEl.textContent = `${file.name} (${formatSize(file.size)})`;
                emptyBtn.classList.add('hidden');
                previewWrap.classList.remove('hidden');
                slot.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                slot.querySelector('[data-photo-error]')?.remove();
            };

            const resetSlot = () => {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                input.value = '';
                previewImg.src = '';
                if (fileNameEl) fileNameEl.textContent = '';
                previewWrap.classList.add('hidden');
                emptyBtn.classList.remove('hidden');
            };

            slot.querySelectorAll('[data-photo-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => input.click());
            });

            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                if (file) {
                    showPreview(file);
                }
            });

            input.addEventListener('invalid', () => {
                slot.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                if (!slot.querySelector('[data-photo-error]')) {
                    const msg = document.createElement('p');
                    msg.dataset.photoError = '1';
                    msg.className = 'text-[11px] font-semibold text-red-600';
                    msg.textContent = 'Foto ini wajib diunggah sebelum mengirim.';
                    slot.appendChild(msg);
                }
                slot.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            clearBtn?.addEventListener('click', resetSlot);
        });
    };

    const initMultiPreview = () => {
        document.querySelectorAll('[data-multi-photo-input]').forEach((input) => {
            const container = document.getElementById(input.dataset.previewContainer || '');
            if (!container) return;

            let selectedFiles = [];

            const syncInputFiles = () => {
                const dt = new DataTransfer();
                selectedFiles.forEach((f) => dt.items.add(f));
                input.files = dt.files;
            };

            const renderList = () => {
                container.innerHTML = '';
                selectedFiles.forEach((file, idx) => {
                    const url = URL.createObjectURL(file);
                    const card = document.createElement('div');
                    card.className = 'p-2 rounded-[8px] border border-line bg-canvas space-y-1.5';
                    card.innerHTML = `
                        <img src="${url}" alt="${file.name}" class="w-full h-24 object-cover rounded-[6px]">
                        <p class="text-[10px] text-muted truncate">${file.name}</p>
                        <button type="button" data-remove-idx="${idx}" class="w-full py-1 rounded bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-[10px] font-bold cursor-pointer">Hapus Foto</button>
                    `;
                    card.querySelector('[data-remove-idx]')?.addEventListener('click', () => {
                        selectedFiles.splice(idx, 1);
                        syncInputFiles();
                        renderList();
                    });
                    container.appendChild(card);
                });
            };

            input.addEventListener('change', () => {
                const incoming = Array.from(input.files || []);
                if (incoming.length === 0) return;
                selectedFiles = selectedFiles.concat(incoming).slice(0, 6);
                syncInputFiles();
                renderList();
            });
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initSingleSlots();
        initMultiPreview();
    });
})();
