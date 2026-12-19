document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('import-motorcycles-modal');
    if (!modal) return;

    const form = document.getElementById('import-motorcycles-form');
    const dataInput = document.getElementById('import-data-file');
    const zipInput = document.getElementById('import-photos-zip');
    const dataLabel = document.getElementById('import-data-filename');
    const zipLabel = document.getElementById('import-zip-filename');
    const submitBtn = document.getElementById('import-submit-btn');

    const formatSize = (bytes) => {
        if (!bytes) return '0 KB';
        if (bytes >= 1048576) return `${(bytes / 1048576).toFixed(2)} MB`;
        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    };

    const openModal = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-import-modal]').forEach((btn) => {
        btn.addEventListener('click', openModal);
    });

    document.querySelectorAll('[data-close-import-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    if (dataInput && dataLabel) {
        dataInput.addEventListener('change', () => {
            const file = dataInput.files?.[0];
            dataLabel.textContent = file
                ? `${file.name} (${formatSize(file.size)})`
                : 'Klik untuk pilih file Excel (.xlsx) atau CSV (.csv)';
        });
    }

    if (zipInput && zipLabel) {
        zipInput.addEventListener('change', () => {
            const file = zipInput.files?.[0];
            zipLabel.textContent = file
                ? `${file.name} (${formatSize(file.size)})`
                : 'Opsional: Pilih file FOTO.zip (pencocokan otomatis berdasarkan Plat Nomor)';
        });
    }

    if (form && submitBtn) {
        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-70', 'cursor-wait');
            submitBtn.textContent = 'Sedang Memproses Import...';
        });
    }
});
