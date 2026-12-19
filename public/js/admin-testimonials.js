(() => {
    'use strict';

    const RATING_LABELS = {
        1: '1 Bintang — Kurang Puas',
        2: '2 Bintang — Cukup',
        3: '3 Bintang — Baik',
        4: '4 Bintang — Puas',
        5: '5 Bintang — Sangat Puas',
    };

    const setStarPickerValue = (picker, value) => {
        if (!picker) return;
        const clamped = Math.max(1, Math.min(5, Number(value) || 5));
        const input = picker.querySelector('[data-star-input]');
        const label = picker.querySelector('[data-star-label]');
        if (input) input.value = String(clamped);
        if (label) label.textContent = RATING_LABELS[clamped] || `${clamped} Bintang`;

        picker.querySelectorAll('[data-star-value]').forEach((btn) => {
            const starVal = Number(btn.getAttribute('data-star-value') || 0);
            const active = starVal <= clamped;
            btn.classList.toggle('text-gold', active);
            btn.classList.toggle('text-slate-300', !active);
            btn.setAttribute('aria-pressed', String(starVal === clamped));
        });
    };

    const initStarPickers = () => {
        document.querySelectorAll('[data-star-picker]').forEach((picker) => {
            const input = picker.querySelector('[data-star-input]');
            setStarPickerValue(picker, input?.value || 5);

            picker.querySelectorAll('[data-star-value]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    setStarPickerValue(picker, btn.getAttribute('data-star-value') || 5);
                });
            });
        });
    };

    const openModalElement = (modal) => {
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const initEditModal = () => {
        const modal = document.getElementById('edit-testimonial-modal');
        const form = document.getElementById('edit-testimonial-form');
        const nameInput = document.getElementById('edit-customer-name');
        const unitInput = document.getElementById('edit-unit-name');
        const quoteInput = document.getElementById('edit-quote');
        const activeCheckbox = document.getElementById('edit-is-active');
        const starPicker = document.getElementById('edit-testimonial-star-picker');

        if (!modal || !form) return;

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-open-edit-testimonial]');
            if (!trigger) return;

            form.action = trigger.dataset.editAction || '#';
            if (nameInput) nameInput.value = trigger.dataset.customerName || '';
            if (unitInput) unitInput.value = trigger.dataset.unitName || '';
            if (quoteInput) quoteInput.value = trigger.dataset.quote || '';
            if (activeCheckbox) activeCheckbox.checked = trigger.dataset.isActive === '1';
            setStarPickerValue(starPicker, trigger.dataset.rating || 5);

            openModalElement(modal);
        });
    };

    const initDeleteModal = () => {
        const modal = document.getElementById('delete-testimonial-modal');
        const form = document.getElementById('delete-testimonial-form');
        const nameEl = document.getElementById('delete-testimonial-name');
        const unitEl = document.getElementById('delete-testimonial-unit');

        if (!modal || !form) return;

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-open-delete-testimonial]');
            if (!trigger) return;

            form.action = trigger.dataset.deleteAction || '#';
            if (nameEl) nameEl.textContent = trigger.dataset.customerName || '-';
            if (unitEl) unitEl.textContent = trigger.dataset.unitName || '-';

            openModalElement(modal);
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initStarPickers();
        initEditModal();
        initDeleteModal();
    });
})();
