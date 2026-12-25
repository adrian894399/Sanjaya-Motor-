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

        const updatePlayUi = (slide, video) => {
            const playBtn = slide.querySelector('[data-hero-play-toggle]');
            if (!playBtn) return;
            const pauseIcon = playBtn.querySelector('[data-icon-pause]');
            const playIcon = playBtn.querySelector('[data-icon-play]');
            const isPaused = video.paused;

            if (pauseIcon) pauseIcon.classList.toggle('hidden', isPaused);
            if (playIcon) playIcon.classList.toggle('hidden', !isPaused);
            playBtn.dataset.paused = isPaused ? 'true' : 'false';
            playBtn.setAttribute('aria-label', isPaused ? 'Putar video' : 'Jeda video');
        };

        const updateMuteUi = (slide, video) => {
            const muteBtn = slide.querySelector('[data-hero-mute]');
            if (!muteBtn) return;
            const label = muteBtn.querySelector('[data-mute-label]');
            const soundOnIcon = muteBtn.querySelector('[data-icon-sound-on]');
            const soundOffIcon = muteBtn.querySelector('[data-icon-sound-off]');
            const isMuted = video.muted;

            if (label) label.textContent = isMuted ? 'Suara Mati' : 'Suara Aktif';
            if (soundOnIcon) soundOnIcon.classList.toggle('hidden', isMuted);
            if (soundOffIcon) soundOffIcon.classList.toggle('hidden', !isMuted);
            muteBtn.setAttribute('aria-label', isMuted ? 'Aktifkan suara video' : 'Bisukan video');
        };

        let activeIndex = 0;
        let autoTimer = null;

        const stopAuto = () => {
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        const startAuto = () => {
            if (slides.length <= 1) return;
            const activeVideo = slides[activeIndex]?.querySelector('[data-hero-video]');
            // Do not auto-advance on a fixed timer while a video banner is active; wait until video finishes
            if (activeVideo) {
                stopAuto();
                return;
            }
            if (autoTimer) window.clearInterval(autoTimer);
            autoTimer = window.setInterval(() => goTo(activeIndex + 1), 7000);
        };

        // Wire play/pause, mute/unmute, and portrait ambient-blur backdrop for video slides
        slides.forEach((slide, slideIdx) => {
            const video = slide.querySelector('[data-hero-video]');
            const bgVideo = slide.querySelector('[data-hero-video-bg]');
            if (!video) return;

            const syncBgVideo = () => {
                if (!bgVideo || bgVideo.classList.contains('hidden')) return;
                if (video.paused) {
                    bgVideo.pause();
                } else {
                    if (Math.abs((bgVideo.currentTime || 0) - (video.currentTime || 0)) > 0.35) {
                        try {
                            bgVideo.currentTime = video.currentTime;
                        } catch (_) {}
                    }
                    bgVideo.play().catch(() => {});
                }
            };

            const applyVideoFit = () => {
                if (!video.videoWidth || !video.videoHeight) return;
                const isPortraitOrSquare = (video.videoWidth / video.videoHeight) < 1.35;

                video.classList.toggle('object-contain', isPortraitOrSquare);
                video.classList.toggle('object-cover', !isPortraitOrSquare);
                video.classList.toggle('drop-shadow-2xl', isPortraitOrSquare);

                if (bgVideo) {
                    if (isPortraitOrSquare) {
                        const targetSrc = video.currentSrc || video.getAttribute('src') || '';
                        if (targetSrc && bgVideo.getAttribute('src') !== targetSrc) {
                            bgVideo.setAttribute('src', targetSrc);
                        }
                        bgVideo.muted = true;
                        bgVideo.classList.remove('hidden');
                        syncBgVideo();
                    } else {
                        bgVideo.pause();
                        bgVideo.classList.add('hidden');
                    }
                }
            };

            video.muted = false;
            updateMuteUi(slide, video);
            updatePlayUi(slide, video);

            video.addEventListener('loadedmetadata', applyVideoFit);
            if (video.readyState >= 1) {
                applyVideoFit();
            }

            video.addEventListener('play', () => {
                updatePlayUi(slide, video);
                syncBgVideo();
            });
            video.addEventListener('pause', () => {
                updatePlayUi(slide, video);
                syncBgVideo();
            });
            video.addEventListener('seeked', syncBgVideo);
            video.addEventListener('volumechange', () => updateMuteUi(slide, video));
            video.addEventListener('ended', () => {
                if (slides.length > 1 && slideIdx === activeIndex) {
                    try {
                        video.currentTime = 0;
                        if (bgVideo) bgVideo.currentTime = 0;
                    } catch (_) {}
                    goTo(activeIndex + 1);
                    startAuto();
                }
            });

            const toggleVideoPlayback = () => {
                if (video.paused) {
                    video.dataset.userPaused = 'false';
                    if (video.dataset.userMuted !== 'true') {
                        video.muted = false;
                    }
                    video.play().catch(() => {});
                    startAuto();
                } else {
                    video.dataset.userPaused = 'true';
                    video.pause();
                    stopAuto();
                }
                updatePlayUi(slide, video);
                updateMuteUi(slide, video);
            };

            const playBtn = slide.querySelector('[data-hero-play-toggle]');
            if (playBtn) {
                playBtn.addEventListener('click', () => {
                    toggleVideoPlayback();
                    playBtn.blur();
                });
            }
            video.addEventListener('click', toggleVideoPlayback);

            const muteBtn = slide.querySelector('[data-hero-mute]');
            if (muteBtn) {
                muteBtn.addEventListener('click', () => {
                    video.muted = !video.muted;
                    video.dataset.userMuted = video.muted ? 'true' : 'false';
                    if (!video.muted && video.paused && video.dataset.userPaused !== 'true') {
                        video.play().catch(() => {});
                    }
                    updateMuteUi(slide, video);
                });
            }
        });

        const syncVideos = (activeIdx) => {
            slides.forEach((slide, idx) => {
                const video = slide.querySelector('[data-hero-video]');
                if (!video) return;

                if (idx === activeIdx) {
                    if (video.dataset.userPaused === 'true') {
                        updatePlayUi(slide, video);
                        return;
                    }

                    // Always try unmuted playback first unless user explicitly muted
                    video.muted = video.dataset.userMuted === 'true';
                    video.volume = 1;
                    updateMuteUi(slide, video);

                    const playPromise = video.play();
                    if (playPromise && typeof playPromise.catch === 'function') {
                        playPromise.catch(() => {
                            // If browser autoplay policy blocks unmuted playback on a cold fresh tab,
                            // keep video unmuted on first user gesture anywhere on the page
                            if (!video.muted) {
                                video.muted = true;
                                updateMuteUi(slide, video);
                                video.play().catch(() => {
                                    updatePlayUi(slide, video);
                                });

                                const cleanupUnlock = () => {
                                    document.removeEventListener('pointerdown', unlockAudioOnFirstGesture);
                                    document.removeEventListener('keydown', unlockAudioOnFirstGesture);
                                    document.removeEventListener('click', unlockAudioOnFirstGesture);
                                };

                                const unlockAudioOnFirstGesture = (event) => {
                                    cleanupUnlock();
                                    // Don't override if the user specifically clicked the mute button itself
                                    if (event.target?.closest?.('[data-hero-mute]')) return;
                                    if (video.dataset.userMuted === 'true') return;
                                    if (idx === activeIndex) {
                                        video.muted = false;
                                        video.volume = 1;
                                        updateMuteUi(slide, video);
                                        if (video.paused && video.dataset.userPaused !== 'true') {
                                            video.play().catch(() => {});
                                        }
                                    }
                                };

                                document.addEventListener('pointerdown', unlockAudioOnFirstGesture);
                                document.addEventListener('keydown', unlockAudioOnFirstGesture);
                                document.addEventListener('click', unlockAudioOnFirstGesture);
                            } else {
                                updatePlayUi(slide, video);
                            }
                        });
                    }
                } else {
                    video.pause();
                    video.dataset.userPaused = 'false';
                    try {
                        video.currentTime = 0;
                        const bg = slide.querySelector('[data-hero-video-bg]');
                        if (bg) {
                            bg.pause();
                            bg.currentTime = 0;
                        }
                    } catch (_) {}
                    updatePlayUi(slide, video);
                }
            });
        };

        if (slides.length <= 1) {
            syncVideos(0);
            return;
        }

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
            if (slides[activeIndex]?.querySelector('[data-hero-video]')) {
                stopAuto();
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

    const initTestimonialsCarousel = () => {
        const carousel = document.getElementById('testimonials-carousel');
        if (!carousel) return;

        const track = carousel.querySelector('[data-testimonial-track]');
        const cards = Array.from(carousel.querySelectorAll('[data-testimonial-card]'));
        const prevButtons = Array.from(carousel.querySelectorAll('[data-testimonial-prev]'));
        const nextButtons = Array.from(carousel.querySelectorAll('[data-testimonial-next]'));
        const controls = carousel.querySelector('[data-testimonial-controls]');
        const dotsWrap = carousel.querySelector('[data-testimonial-dots]');
        const counterEl = carousel.querySelector('[data-testimonial-counter]');

        if (!track || cards.length === 0) return;

        const getMetrics = () => {
            const firstCard = cards[0];
            const styles = window.getComputedStyle(track);
            const gap = parseFloat(styles.columnGap || styles.gap || '20') || 20;
            const cardWidth = firstCard.getBoundingClientRect().width;
            const step = Math.max(1, cardWidth + gap);
            const visibleCount = Math.max(1, Math.min(cards.length, Math.round((track.clientWidth + gap) / step)));
            const maxIndex = Math.max(0, cards.length - visibleCount);
            return { step, visibleCount, maxIndex };
        };

        let lastMaxIndex = -1;

        const renderDots = (maxIndex) => {
            if (!dotsWrap) return;
            if (maxIndex === lastMaxIndex) return;
            lastMaxIndex = maxIndex;
            dotsWrap.innerHTML = '';

            if (maxIndex <= 0) return;

            for (let i = 0; i <= maxIndex; i += 1) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.dataset.testimonialDot = String(i);
                dot.setAttribute('aria-label', `Geser ke ulasan ${i + 1}`);
                dot.className = 'h-2 rounded-full transition-all cursor-pointer w-2 bg-slate-300 hover:bg-slate-400';
                dot.addEventListener('click', () => {
                    const { step } = getMetrics();
                    track.scrollTo({ left: i * step, behavior: 'smooth' });
                });
                dotsWrap.appendChild(dot);
            }
        };

        const syncState = () => {
            const { step, visibleCount, maxIndex } = getMetrics();
            const hasOverflow = maxIndex > 0;
            const currentIndex = Math.max(0, Math.min(maxIndex, Math.round(track.scrollLeft / step)));

            renderDots(maxIndex);

            prevButtons.forEach((btn) => {
                btn.disabled = !hasOverflow || currentIndex <= 0;
                btn.classList.toggle('invisible', !hasOverflow);
            });
            nextButtons.forEach((btn) => {
                btn.disabled = !hasOverflow || currentIndex >= maxIndex;
                btn.classList.toggle('invisible', !hasOverflow);
            });

            if (controls) {
                controls.classList.toggle('hidden', !hasOverflow);
            }

            if (dotsWrap) {
                dotsWrap.querySelectorAll('[data-testimonial-dot]').forEach((dot, idx) => {
                    const isActive = idx === currentIndex;
                    dot.classList.toggle('w-6', isActive);
                    dot.classList.toggle('bg-navy', isActive);
                    dot.classList.toggle('w-2', !isActive);
                    dot.classList.toggle('bg-slate-300', !isActive);
                });
            }

            if (counterEl) {
                const startNum = currentIndex + 1;
                const endNum = Math.min(cards.length, currentIndex + visibleCount);
                counterEl.textContent = `${startNum}–${endNum} dari ${cards.length} ulasan`;
            }
        };

        prevButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const { step } = getMetrics();
                track.scrollBy({ left: -step, behavior: 'smooth' });
            });
        });

        nextButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const { step } = getMetrics();
                track.scrollBy({ left: step, behavior: 'smooth' });
            });
        });

        let rafPending = false;
        track.addEventListener('scroll', () => {
            if (rafPending) return;
            rafPending = true;
            window.requestAnimationFrame(() => {
                rafPending = false;
                syncState();
            });
        }, { passive: true });

        window.addEventListener('resize', syncState);
        syncState();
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
        const tabs = Array.from(modal.querySelectorAll('[data-wa-tab]'));
        const groups = Array.from(modal.querySelectorAll('[data-wa-group]'));

        const setCategoryTab = (category) => {
            const target = category || 'all';
            tabs.forEach((tab) => {
                const isActive = tab.dataset.waTab === target;
                tab.setAttribute('aria-selected', String(isActive));
                tab.classList.toggle('bg-navy', isActive && target !== 'trade_in');
                tab.classList.toggle('bg-cta', isActive && target === 'trade_in');
                tab.classList.toggle('text-white', isActive);
                tab.classList.toggle('bg-canvas', !isActive);
                tab.classList.toggle('border', !isActive);
                tab.classList.toggle('border-line', !isActive);
                tab.classList.toggle('text-muted', !isActive);
            });

            groups.forEach((group) => {
                const visible = target === 'all' || group.dataset.waGroup === target;
                group.classList.toggle('hidden', !visible);
                group.classList.toggle('border-t', target === 'all' && group.dataset.waGroup === 'trade_in');
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => setCategoryTab(tab.dataset.waTab || 'all'));
        });

        const syncLinks = () => {
            const msg = preview.value.trim();
            links.forEach((link) => {
                const base = link.dataset.waBaseUrl || link.getAttribute('href');
                const sep = base.includes('?') ? '&' : '?';
                link.setAttribute('href', `${base}${sep}message=${encodeURIComponent(msg)}`);
            });
        };

        const openModal = (contextMessage, category = 'all') => {
            if (contextMessage) {
                preview.value = contextMessage;
            }
            setCategoryTab(category);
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
                openModal(
                    opener.getAttribute('data-wa-context') || '',
                    opener.getAttribute('data-wa-category') || 'all'
                );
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

        setCategoryTab('all');
        syncLinks();
    };

    document.addEventListener('DOMContentLoaded', () => {
        initMobileMenu();
        initHeroSlider();
        initTestimonialsCarousel();
        initSmartBack();
        initWhatsappModal();
    });
})();
