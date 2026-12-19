document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('delete-motorcycle-modal');
    const form = document.getElementById('delete-motorcycle-form');
    const nameEl = document.getElementById('delete-unit-name');
    const metaEl = document.getElementById('delete-unit-meta');
    if (!modal || !form) return;

    const openModal = (btn) => {
        form.action = btn.dataset.deleteAction || '#';
        if (nameEl) nameEl.textContent = btn.dataset.deleteName || 'Unit Motor';
        if (metaEl) metaEl.textContent = btn.dataset.deleteMeta || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-delete-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn));
    });

    document.querySelectorAll('[data-close-delete-modal]').forEach((btn) => {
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
});
