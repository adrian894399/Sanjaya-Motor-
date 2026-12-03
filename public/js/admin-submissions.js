(() => {
    'use strict';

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
                form.setAttribute('action', btn.dataset.purchaseAction || '#');
                document.getElementById('purchase-ticket-label').textContent = `Tiket ${btn.dataset.ticket || ''}`;
                document.getElementById('purchase-party-name').value = btn.dataset.partyName || '';
                document.getElementById('purchase-party-wa').value = btn.dataset.partyWa || '';
                document.getElementById('purchase-party-address').value = btn.dataset.partyCity || '';
                document.getElementById('purchase-final-price').value = btn.dataset.estPrice || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        document.querySelectorAll('[data-close-purchase-modal]').forEach((btn) => btn.addEventListener('click', close));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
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

                items.forEach((item) => {
                    const card = document.createElement('div');
                    card.className = 'rounded-[10px] border border-line bg-canvas overflow-hidden flex flex-col';

                    const link = document.createElement('a');
                    link.href = item.url;
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.className = 'block aspect-[4/3] bg-slate-100 overflow-hidden';

                    const img = document.createElement('img');
                    img.src = item.url;
                    img.alt = item.label || 'Foto Unit';
                    img.className = 'w-full h-full object-cover hover:scale-105 transition';

                    const caption = document.createElement('div');
                    caption.className = 'px-3 py-2 flex items-center justify-between gap-2 text-xs';
                    caption.innerHTML = `<span class="font-bold text-ink"></span><a href="${encodeURI(item.url)}" target="_blank" rel="noopener" class="text-[11px] font-bold text-navy hover:underline">Buka Penuh</a>`;
                    caption.querySelector('span').textContent = item.label || 'Foto Unit';

                    link.appendChild(img);
                    card.appendChild(link);
                    card.appendChild(caption);
                    grid.appendChild(card);
                });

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
