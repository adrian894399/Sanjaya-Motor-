(() => {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('sold-modal');
        const form = document.getElementById('sold-form');
        if (!modal || !form) return;

        const dataEl = document.getElementById('sold-submissions-data');
        const submissions = JSON.parse(dataEl?.textContent || '[]');

        const subSelect = document.getElementById('sold-submission-select');
        const paymentSelect = document.getElementById('sold-payment-method');
        const creditFields = document.getElementById('sold-credit-fields');
        const subtitleEl = document.getElementById('sold-unit-subtitle');

        const toggleCreditFields = () => {
            const isCredit = paymentSelect.value === 'credit';
            creditFields.classList.toggle('hidden', !isCredit);
            document.getElementById('sold-leasing-id').required = isCredit;
            document.getElementById('sold-dp-amount').required = isCredit;
            document.getElementById('sold-tenor-months').required = isCredit;
        };

        const openModal = (btn) => {
            form.reset();
            form.setAttribute('action', btn.dataset.soldAction || '#');
            subtitleEl.textContent = btn.dataset.unitName || '';
            document.getElementById('sold-final-price').value = btn.dataset.unitPrice || '';
            toggleCreditFields();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-open-sold-modal]').forEach((btn) => {
            btn.addEventListener('click', () => openModal(btn));
        });

        document.querySelectorAll('[data-close-sold-modal]').forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeModal();
        });

        paymentSelect?.addEventListener('change', toggleCreditFields);

        subSelect?.addEventListener('change', () => {
            const subId = Number(subSelect.value || 0);
            const found = submissions.find((s) => Number(s.id) === subId);
            if (!found) return;

            document.getElementById('sold-party-name').value = found.customer_name || '';
            document.getElementById('sold-party-wa').value = found.customer_wa || '';
            document.getElementById('sold-party-address').value = found.customer_city || '';
            paymentSelect.value = found.payment_method === 'credit' ? 'credit' : 'cash';

            if (found.payment_method === 'credit') {
                if (found.leasing_id) document.getElementById('sold-leasing-id').value = String(found.leasing_id);
                if (found.dp_amount) document.getElementById('sold-dp-amount').value = String(found.dp_amount);
                if (found.tenor_months) document.getElementById('sold-tenor-months').value = String(found.tenor_months);
            }

            toggleCreditFields();
        });
    });
})();
