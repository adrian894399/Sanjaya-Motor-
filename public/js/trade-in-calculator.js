(() => {
    'use strict';

    const formatRp = (num) => 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');

    document.addEventListener('DOMContentLoaded', () => {
        const configEl = document.getElementById('tradein-config');
        const hiddenInput = document.getElementById('ti-target-motor-id');
        const modal = document.getElementById('tradein-motor-modal');
        if (!configEl || !hiddenInput) return;

        const config = JSON.parse(configEl.textContent || '{}');
        const motorcycles = config.motorcycles || [];
        let activeBrand = '';

        const renderTarget = (selectedId) => {
            const target = motorcycles.find((m) => Number(m.id) === Number(selectedId)) || motorcycles[0];
            if (!target) return;

            hiddenInput.value = String(target.id);
            const img = document.getElementById('ti-target-img');
            const name = document.getElementById('ti-target-name');
            const meta = document.getElementById('ti-target-meta');
            const price = document.getElementById('ti-target-price');

            if (img) img.src = target.photo;
            if (name) name.textContent = target.name;
            if (meta) meta.textContent = `${Number(target.mileage || 0).toLocaleString('id-ID')} km • Plat ${target.plate || 'D Bandung'}`;
            if (price) price.textContent = formatRp(target.price);

            document.querySelectorAll('[data-pick-ti-motor]').forEach((card) => {
                const isSelected = Number(card.dataset.pickTiMotor) === Number(target.id);
                card.classList.toggle('border-cta', isSelected);
                card.classList.toggle('bg-cta-soft/40', isSelected);
                card.classList.toggle('border-line', !isSelected);
                card.classList.toggle('bg-surface', !isSelected);

                const badge = card.querySelector('[data-picked-badge]');
                if (badge) {
                    badge.textContent = isSelected ? 'Terpilih ✓' : 'Pilih Unit';
                    badge.className = isSelected
                        ? 'text-[10px] font-extrabold px-2 py-0.5 rounded bg-cta text-white'
                        : 'text-[10px] font-extrabold px-2 py-0.5 rounded bg-navy-light text-navy';
                }
            });
        };

        const openModal = () => {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = () => {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        const applyModalFilter = () => {
            const q = (document.getElementById('ti-modal-search')?.value || '').trim().toLowerCase();
            document.querySelectorAll('[data-pick-ti-motor]').forEach((card) => {
                const brandMatch = !activeBrand || card.dataset.motorBrand === activeBrand;
                const searchMatch = !q || (card.dataset.motorSearch || '').includes(q);
                card.classList.toggle('hidden', !(brandMatch && searchMatch));
            });
        };

        document.querySelectorAll('[data-open-ti-modal]').forEach((btn) => {
            btn.addEventListener('click', openModal);
            btn.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal();
                }
            });
        });

        document.querySelectorAll('[data-close-ti-modal]').forEach((btn) => btn.addEventListener('click', closeModal));
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });

        document.querySelectorAll('[data-pick-ti-motor]').forEach((card) => {
            card.addEventListener('click', () => {
                renderTarget(card.dataset.pickTiMotor);
                closeModal();
            });
        });

        document.getElementById('ti-modal-search')?.addEventListener('input', applyModalFilter);

        document.querySelectorAll('[data-ti-brand-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeBrand = btn.dataset.tiBrandFilter || '';
                document.querySelectorAll('[data-ti-brand-filter]').forEach((b) => {
                    const active = (b.dataset.tiBrandFilter || '') === activeBrand;
                    b.classList.toggle('bg-navy', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-ink', !active);
                    b.classList.toggle('border', !active);
                });
                applyModalFilter();
            });
        });

        renderTarget(hiddenInput.value || config.selectedMotorId);
    });
})();
