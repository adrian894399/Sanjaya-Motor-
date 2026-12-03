(() => {
    'use strict';

    const initGallery = () => {
        const mainPhoto = document.getElementById('main-unit-photo');
        const thumbs = Array.from(document.querySelectorAll('[data-gallery-thumb]'));
        if (!mainPhoto || thumbs.length === 0) return;

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const nextSrc = thumb.getAttribute('data-gallery-thumb');
                if (nextSrc) {
                    mainPhoto.setAttribute('src', nextSrc);
                }

                thumbs.forEach((btn) => {
                    const active = btn === thumb;
                    btn.classList.toggle('border-cta', active);
                    btn.classList.toggle('ring-2', active);
                    btn.classList.toggle('ring-cta/25', active);
                    btn.classList.toggle('border-line', !active);
                });
            });
        });
    };

    const initBookingModal = () => {
        const modal = document.getElementById('booking-modal');
        if (!modal) return;

        const open = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-open-booking-modal]').forEach((btn) => {
            btn.addEventListener('click', open);
        });

        document.querySelectorAll('[data-close-booking-modal]').forEach((btn) => {
            btn.addEventListener('click', close);
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) close();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                close();
            }
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initGallery();
        initBookingModal();
    });
})();
