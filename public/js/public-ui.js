(() => {
    'use strict';

    const initMobileMenu = () => {
        const toggle = document.getElementById('mobile-menu-toggle');
        const panel = document.getElementById('mobile-menu-panel');
        if (!toggle || !panel) return;

        toggle.addEventListener('click', () => {
            const isHidden = panel.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', String(!isHidden));
        });
    };

    const initHeroSlider = () => {
        const slider = document.getElementById('hero-slider');
        if (!slider) return;

        const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
        if (slides.length === 0) return;

        // Wire mute/unmute buttons for video slides
        slides.forEach((slide) => {
            const video = slide.querySelector('[data-hero-video]');
            const muteBtn = slide.querySelector('[data-hero-mute]');
            const label = muteBtn?.querySelector('[data-mute-label]');
            if (!video || !muteBtn) return;

            muteBtn.addEventListener('click', () => {
                video.muted = !video.muted;
                if (label) {
                    label.textContent = video.muted ? 'Suara Mati' : 'Suara Aktif';
                }
                muteBtn.setAttribute('aria-label', video.muted ? 'Aktifkan suara video' : 'Bisukan video');
            });
        });

        const syncVideos = (activeIdx) => {
            slides.forEach((slide, idx) => {
                const video = slide.querySelector('[data-hero-video]');
                if (!video) return;
                if (idx === activeIdx) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        };

        if (slides.length <= 1) {
            syncVideos(0);
            return;
        }

        let activeIndex = 0;
        let autoTimer = null;

        const goTo = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, idx) => {
                slide.classList.toggle('hidden', idx !== activeIndex);
                slide.classList.toggle('block', idx === activeIndex);
            });
            dots.forEach((dot, idx) => {
                dot.classList.toggle('w-7', idx === activeIndex);
                dot.classList.toggle('bg-navy', idx === activeIndex);
                dot.classList.toggle('w-2', idx !== activeIndex);
                dot.classList.toggle('bg-slate-300', idx !== activeIndex);
            });
            syncVideos(activeIndex);
        };

        const startAuto = () => {
            if (autoTimer) window.clearInterval(autoTimer);
            autoTimer = window.setInterval(() => goTo(activeIndex + 1), 7000);
        };

        const stopAuto = () => {
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        slider.querySelectorAll('[data-hero-prev]').forEach((btn) => {
            btn.addEventListener('click', () => {
                goTo(activeIndex - 1);
                startAuto();
            });
        });

        slider.querySelectorAll('[data-hero-next]').forEach((btn) => {
            btn.addEventListener('click', () => {
                goTo(activeIndex + 1);
                startAuto();
            });
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                goTo(Number(dot.dataset.heroDot || 0));
                startAuto();
            });
        });

        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);

        syncVideos(0);
        startAuto();
    };

    const initSmartBack = () => {
        document.querySelectorAll('[data-smart-back]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const fallback = btn.dataset.fallbackUrl || '/';
                const hasSameOriginReferrer =
                    document.referrer && document.referrer.startsWith(window.location.origin);

                if (window.history.length > 1 && hasSameOriginReferrer) {
                    window.history.back();
                } else {
                    window.location.href = fallback;
                }
            });
        });
    };

    const initWhatsappModal = () => {
        const modal = document.getElementById('wa-admin-modal');
        const preview = document.getElementById('wa-message-preview');
        if (!modal || !preview) return;

        const links = Array.from(modal.querySelectorAll('.wa-admin-link'));

        const syncLinks = () => {
            const msg = preview.value.trim();
            links.forEach((link) => {
                const base = link.dataset.waBaseUrl || link.getAttribute('href');
                const sep = base.includes('?') ? '&' : '?';
                link.setAttribute('href', `${base}${sep}message=${encodeURIComponent(msg)}`);
            });
        };

        const openModal = (contextMessage) => {
            if (contextMessage) {
                preview.value = contextMessage;
            }
            syncLinks();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.addEventListener('click', (event) => {
            const opener = event.target.closest('[data-open-wa-modal]');
            if (opener) {
                event.preventDefault();
                openModal(opener.getAttribute('data-wa-context') || '');
                return;
            }

            if (event.target.closest('[data-close-wa-modal]') || event.target === modal) {
                closeModal();
            }
        });

        preview.addEventListener('input', syncLinks);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        syncLinks();
    };

    document.addEventListener('DOMContentLoaded', () => {
        initMobileMenu();
        initHeroSlider();
        initSmartBack();
        initWhatsappModal();
    });
})();
