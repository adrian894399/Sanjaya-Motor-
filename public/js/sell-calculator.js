(() => {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const schemeInput = document.getElementById('sell-scheme-input');
        const schemeBadge = document.getElementById('sell-scheme-badge');
        if (!schemeInput || !schemeBadge) return;

        const updateScheme = (scheme, shouldScroll = false) => {
            schemeInput.value = scheme;
            const isConsignment = scheme === 'consignment';
            schemeBadge.textContent = isConsignment
                ? 'Skema: Titip Showroom (Konsinyasi)'
                : 'Skema: Cash Instan (Jual Putus)';
            schemeBadge.className = isConsignment
                ? 'px-3 py-1.5 rounded-full text-xs font-extrabold bg-navy-light text-navy'
                : 'px-3 py-1.5 rounded-full text-xs font-extrabold bg-cta-soft text-cta';

            if (shouldScroll) {
                document.getElementById('sell-form-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        };

        document.querySelectorAll('[data-choose-scheme]').forEach((btn) => {
            btn.addEventListener('click', () => updateScheme(btn.dataset.chooseScheme || 'sell', true));
        });

        updateScheme(schemeInput.value || 'sell', false);
    });
})();
