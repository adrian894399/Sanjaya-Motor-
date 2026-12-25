document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('revert-sold-modal');
    const form = document.getElementById('revert-sold-form');
    const nameEl = document.getElementById('revert-sold-unit-name');
    const metaEl = document.getElementById('revert-sold-unit-meta');
    const invoiceWrap = document.getElementById('revert-sold-invoice-wrap');
    const invoiceEl = document.getElementById('revert-sold-invoice');
    if (!modal || !form) return;

    const openModal = (btn) => {
        form.action = btn.dataset.revertAction || '#';
        if (nameEl) nameEl.textContent = btn.dataset.revertName || 'Unit Motor';
        if (metaEl) metaEl.textContent = btn.dataset.revertMeta || '';

        const invoice = (btn.dataset.revertInvoice || '').trim();
        if (invoiceWrap && invoiceEl) {
            if (invoice !== '') {
                invoiceEl.textContent = invoice;
                invoiceWrap.classList.remove('hidden');
            } else {
                invoiceEl.textContent = '-';
                invoiceWrap.classList.add('hidden');
            }
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-revert-sold-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn));
    });

    document.querySelectorAll('[data-close-revert-sold-modal]').forEach((btn) => {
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
