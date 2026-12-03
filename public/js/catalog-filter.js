(() => {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('catalog-filter-form');
        const sortSelect = document.getElementById('catalog-sort-select');
        const sortInput = document.getElementById('sidebar-sort-input');
        const statusInput = document.getElementById('sidebar-status-input');
        const styleInput = document.getElementById('sidebar-style-input');
        const priceInput = document.getElementById('sidebar-price-input');
        const mobileToggle = document.getElementById('mobile-filter-toggle');
        const filterPanel = document.getElementById('catalog-filter-panel');
        const grid = document.getElementById('catalog-grid');

        const submitForm = () => form?.submit();

        form?.querySelectorAll('[data-auto-submit]').forEach((input) => {
            input.addEventListener('change', submitForm);
        });

        form?.querySelectorAll('[data-status-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (statusInput) statusInput.value = btn.dataset.statusBtn || 'all';
                submitForm();
            });
        });

        form?.querySelectorAll('[data-style-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (styleInput) styleInput.value = btn.dataset.styleBtn || '';
                submitForm();
            });
        });

        form?.querySelectorAll('[data-price-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (priceInput) priceInput.value = btn.dataset.priceBtn || '';
                submitForm();
            });
        });

        sortSelect?.addEventListener('change', () => {
            if (sortInput) sortInput.value = sortSelect.value;
            submitForm();
        });

        mobileToggle?.addEventListener('click', () => {
            filterPanel?.classList.toggle('hidden');
        });

        const viewBtns = Array.from(document.querySelectorAll('[data-view-mode]'));
        viewBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.viewMode || 'grid';
                const isList = mode === 'list';

                if (grid) {
                    grid.classList.toggle('grid-cols-2', !isList);
                    grid.classList.toggle('md:grid-cols-2', !isList);
                    grid.classList.toggle('xl:grid-cols-3', !isList);
                    grid.classList.toggle('grid-cols-1', isList);

                    grid.querySelectorAll('.catalog-card').forEach((card) => {
                        card.classList.toggle('sm:flex-row', isList);
                    });
                    grid.querySelectorAll('.catalog-card-media').forEach((media) => {
                        media.classList.toggle('sm:w-64', isList);
                    });
                }

                viewBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-navy', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('text-muted', !active);
                });
            });
        });
    });
})();
