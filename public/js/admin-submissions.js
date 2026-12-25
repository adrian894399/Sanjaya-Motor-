(() => {
    'use strict';

    const formatRp = (num) => 'Rp ' + Math.round(Number(num) || 0).toLocaleString('id-ID');
    const toRibuan = (val) => {
        if (typeof window.formatRibuan === 'function') {
            return window.formatRibuan(val);
        }
        const digits = String(val ?? '').replace(/\D+/g, '');
        if (digits === '') return '';
        return digits.replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    const initPurchaseModal = () => {
        const modal = document.getElementById('purchase-modal');
        const form = document.getElementById('purchase-form');
        if (!modal || !form) return;

        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-open-purchase-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                form.reset();
                const isTradeIn = btn.dataset.subType === 'trade_in';

                form.setAttribute('action', btn.dataset.purchaseAction || '#');
                document.getElementById('purchase-ticket-label').textContent = `Tiket ${btn.dataset.ticket || ''}`;
                document.getElementById('purchase-party-name').value = btn.dataset.partyName || '';
                document.getElementById('purchase-party-wa').value = btn.dataset.partyWa || '';
                document.getElementById('purchase-party-address').value = btn.dataset.partyCity || '';
                document.getElementById('purchase-final-price').value = toRibuan(btn.dataset.estPrice || '');

                const titleEl = document.getElementById('purchase-modal-title');
                const priceLabelEl = document.getElementById('purchase-price-label');
                const submitBtn = document.getElementById('purchase-submit-btn');
                const paymentSelect = document.getElementById('purchase-payment-method');
                const tiBox = document.getElementById('purchase-tradein-summary');

                if (isTradeIn) {
                    if (titleEl) titleEl.textContent = 'Proses Deal Tukar Tambah & Cetak Faktur';
                    if (priceLabelEl) priceLabelEl.textContent = 'Nilai Deal Motor Lama (Rp) *';
                    if (submitBtn) submitBtn.textContent = 'Simpan & Cetak Faktur Tukar Tambah';
                    if (paymentSelect) paymentSelect.value = 'trade_in';
                    if (tiBox) {
                        tiBox.classList.remove('hidden');
                        document.getElementById('purchase-ti-old').textContent = btn.dataset.unitLabel || '-';
                        document.getElementById('purchase-ti-target').textContent =
                            `${btn.dataset.targetUnit || '-'} (${formatRp(btn.dataset.targetPrice)})`;
                        document.getElementById('purchase-ti-payment').textContent = btn.dataset.tradeinPayment || '-';
                    }
                } else {
                    if (titleEl) titleEl.textContent = 'Proses Deal Pembelian & Cetak Faktur Pembelian';
                    if (priceLabelEl) priceLabelEl.textContent = 'Harga Beli Deal (Rp) *';
                    if (submitBtn) submitBtn.textContent = 'Simpan & Cetak Faktur Pembelian';
                    if (paymentSelect) paymentSelect.value = 'transfer';
                    if (tiBox) tiBox.classList.add('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        document.querySelectorAll('[data-close-purchase-modal]').forEach((btn) => btn.addEventListener('click', close));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
        });
    };

    const initPhotosModal = () => {
        const modal = document.getElementById('submission-photos-modal');
        const grid = document.getElementById('sub-photos-grid');
        if (!modal || !grid) return;

        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-open-photos-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                let items = [];
                try {
                    items = JSON.parse(btn.dataset.photos || '[]');
                } catch {
                    items = [];
                }

                document.getElementById('sub-photos-ticket').textContent = btn.dataset.ticket || '';
                document.getElementById('sub-photos-title').textContent = `Foto Unit: ${btn.dataset.unit || ''}`;
                grid.innerHTML = '';

                if (!Array.isArray(items) || items.length === 0) {
                    grid.innerHTML = '<p class="sm:col-span-3 text-center text-sm text-muted py-8">Belum ada foto yang tersimpan pada pengajuan ini.</p>';
                } else {
                    items.forEach((item) => {
                        const card = document.createElement('div');
                        card.className = 'rounded-[10px] border border-line bg-canvas overflow-hidden flex flex-col';

                        const link = document.createElement('a');
                        link.href = item.url;
                        link.target = '_blank';
                        link.rel = 'noopener';
                        link.className = 'block w-full h-44 bg-slate-100 overflow-hidden shrink-0';

                        const img = document.createElement('img');
                        img.src = item.url;
                        img.alt = item.label || 'Foto Unit';
                        img.className = 'block w-full h-full object-cover hover:scale-105 transition';

                        const caption = document.createElement('div');
                        caption.className = 'px-3 py-2 flex items-center justify-between gap-2 text-xs';
                        const labelSpan = document.createElement('span');
                        labelSpan.className = 'font-bold text-ink';
                        labelSpan.textContent = item.label || 'Foto Unit';

                        const fullLink = document.createElement('a');
                        fullLink.href = item.url;
                        fullLink.target = '_blank';
                        fullLink.rel = 'noopener';
                        fullLink.className = 'text-[11px] font-bold text-navy hover:underline';
                        fullLink.textContent = 'Buka Penuh';

                        caption.appendChild(labelSpan);
                        caption.appendChild(fullLink);
                        link.appendChild(img);
                        card.appendChild(link);
                        card.appendChild(caption);
                        grid.appendChild(card);
                    });
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        document.querySelectorAll('[data-close-photos-modal]').forEach((btn) => btn.addEventListener('click', close));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initPurchaseModal();
        initPhotosModal();
    });
})();
