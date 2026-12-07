(() => {
    'use strict';

    const formatRp = (num) => 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');

    const formatPercent = (num) => {
        const val = Number(num || 0);
        return `${parseFloat(val.toFixed(2))}%`;
    };

    const escapeHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = String(str ?? '');
        return div.innerHTML;
    };

    const resolveMinDp = (motorPrice, minDpPercent) => {
        const raw = Math.round((motorPrice * (Number(minDpPercent || 0) / 100)) / 100000) * 100000;
        const ceiling = Math.max(500000, motorPrice - 1000000);
        return Math.max(500000, Math.min(raw, ceiling));
    };

    const calculateForRule = (motorPrice, dpAmount, rule, tenorObj) => {
        const minDp = resolveMinDp(motorPrice, rule.min_dp_persen);
        const maxDp = Math.max(minDp, Math.max(0, motorPrice - 500000));
        const safeDp = Math.max(minDp, Math.min(dpAmount, maxDp));

        const adminFee = Math.round(Number(rule.biaya_admin || 0));
        const insuranceFee = Math.round(motorPrice * (Number(rule.asuransi_persen || 0) / 100));
        const provisiFee = Math.round(Math.max(0, motorPrice - safeDp) * (Number(rule.provisi_persen || 0) / 100));

        let totalDp = safeDp;
        let principal = 0;

        if (rule.biaya_masuk_tdp) {
            totalDp = safeDp + adminFee + insuranceFee + provisiFee;
            principal = Math.max(0, motorPrice - safeDp);
        } else {
            totalDp = safeDp;
            principal = Math.max(0, motorPrice - safeDp + adminFee + insuranceFee + provisiFee);
        }

        const tenorMonths = Number(tenorObj.tenor || 1);
        const interestPercent = Number(tenorObj.bunga || 0);
        const monthlyRate = interestPercent / 100;
        const totalPayable = principal + principal * monthlyRate * tenorMonths;
        const monthly = Math.ceil(totalPayable / tenorMonths / 1000) * 1000;

        return {
            minDp,
            safeDp,
            adminFee,
            insuranceFee,
            provisiFee,
            totalDp,
            principal,
            tenorMonths,
            interestPercent,
            monthly,
        };
    };

    document.addEventListener('DOMContentLoaded', () => {
        const configEl = document.getElementById('credit-simulator-config');
        if (!configEl) return;

        const config = JSON.parse(configEl.textContent || '{}');
        const motorcycles = config.motorcycles || [];
        const leasings = config.leasings || [];
        if (motorcycles.length === 0 || leasings.length === 0) return;

        const motorSelect = document.getElementById('sim-motor-select');
        const dpInput = document.getElementById('sim-dp-input');
        const dpRange = document.getElementById('sim-dp-range');
        const minDpLabel = document.getElementById('sim-min-dp-label');
        const tenorButtonsWrap = document.getElementById('sim-tenor-buttons');

        const firstTenors = leasings[0].skema_tenor || [];
        const initialTenor =
            (firstTenors.find((t) => Number(t.tenor) === 23) || firstTenors[0] || { tenor: 23 }).tenor;

        const state = {
            motorId: Number(config.selectedMotorId || motorcycles[0].id),
            leasingId: Number(leasings[0].id),
            tenorMonths: Number(initialTenor),
            dpAmount: 0,
        };

        const getMotor = () => motorcycles.find((m) => Number(m.id) === state.motorId) || motorcycles[0];
        const getLeasing = () => leasings.find((l) => Number(l.id) === state.leasingId) || leasings[0];

        const getTenorForLeasing = (leasing, preferredTenor) => {
            const list = leasing.skema_tenor || [];
            if (list.length === 0) return null;
            return list.find((t) => Number(t.tenor) === Number(preferredTenor)) || list[0];
        };

        const syncDpBounds = (resetToDefault = false) => {
            const motor = getMotor();
            const leasing = getLeasing();
            const minDp = resolveMinDp(motor.price, leasing.min_dp_persen);
            const maxDp = Math.max(minDp + 500000, Math.round((motor.price * 0.65) / 100000) * 100000);

            dpRange.min = String(minDp);
            dpRange.max = String(maxDp);
            dpInput.min = String(minDp);
            dpInput.max = String(maxDp);
            minDpLabel.textContent = `Minimal DP ${leasing.nama_leasing} (${formatPercent(leasing.min_dp_persen)}): ${formatRp(minDp)}`;

            if (resetToDefault || state.dpAmount < minDp || state.dpAmount > maxDp) {
                const defaultDp = Math.max(minDp, Math.round((motor.price * 0.2) / 100000) * 100000);
                state.dpAmount = Math.min(maxDp, defaultDp);
            }

            dpInput.value = String(state.dpAmount);
            dpRange.value = String(state.dpAmount);
        };

        const renderTenorButtons = () => {
            if (!tenorButtonsWrap) return;
            const activeLeasing = getLeasing();
            const tenors = activeLeasing.skema_tenor || [];

            if (!tenors.some((t) => Number(t.tenor) === state.tenorMonths) && tenors.length > 0) {
                state.tenorMonths = Number(tenors[0].tenor);
            }

            tenorButtonsWrap.innerHTML = tenors
                .map((item) => {
                    const tenorVal = Number(item.tenor);
                    const active = tenorVal === state.tenorMonths;
                    const cls = active
                        ? 'bg-navy text-white border-navy'
                        : 'bg-canvas text-ink border-line hover:border-navy';
                    return `<button type="button" data-tenor-btn="${tenorVal}" class="py-2.5 rounded-[8px] border text-xs sm:text-sm font-extrabold transition cursor-pointer ${cls}">${tenorVal} bln</button>`;
                })
                .join('');

            tenorButtonsWrap.querySelectorAll('[data-tenor-btn]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    state.tenorMonths = Number(btn.dataset.tenorBtn);
                    render();
                });
            });
        };

        const render = () => {
            const motor = getMotor();
            const activeLeasing = getLeasing();

            document.getElementById('sim-motor-img').src = motor.photo;
            document.getElementById('sim-motor-name').textContent = motor.name;
            document.getElementById('sim-motor-price').textContent = formatRp(motor.price);

            // Update mini monthly estimate & min DP nominal on all leasing comparison cards & education cards
            leasings.forEach((leasing) => {
                const tenorObj = getTenorForLeasing(leasing, state.tenorMonths);
                const miniEl = document.querySelector(`[data-leasing-mini-price="${leasing.id}"]`);
                const minDpEl = document.querySelector(`[data-leasing-min-dp-amount="${leasing.id}"]`);
                const eduMinDpEl = document.querySelector(`[data-edu-min-dp="${leasing.id}"]`);
                const cardEl = document.querySelector(`[data-leasing-card="${leasing.id}"]`);

                const leasingMinDp = resolveMinDp(motor.price, leasing.min_dp_persen);
                if (minDpEl) {
                    minDpEl.textContent = `(${formatRp(leasingMinDp)})`;
                }
                if (eduMinDpEl) {
                    eduMinDpEl.textContent = `(${formatRp(leasingMinDp)})`;
                }

                if (miniEl && tenorObj) {
                    const effectiveDp = Math.max(leasingMinDp, state.dpAmount);
                    const est = calculateForRule(motor.price, effectiveDp, leasing, tenorObj);
                    miniEl.textContent = `${formatRp(est.monthly)} /bln`;
                }

                if (cardEl) {
                    const isSelected = Number(leasing.id) === state.leasingId;
                    cardEl.classList.toggle('border-cta', isSelected);
                    cardEl.classList.toggle('bg-cta-soft/60', isSelected);
                    cardEl.classList.toggle('border-line', !isSelected);
                    cardEl.classList.toggle('bg-surface', !isSelected);
                }
            });

            renderTenorButtons();

            const activeTenor = getTenorForLeasing(activeLeasing, state.tenorMonths);
            if (!activeTenor) return;

            const result = calculateForRule(motor.price, state.dpAmount, activeLeasing, activeTenor);

            const badgeEl = document.getElementById('sim-result-badge');
            if (badgeEl) {
                if (activeLeasing.badge_promo) {
                    badgeEl.textContent = activeLeasing.badge_promo;
                    badgeEl.classList.remove('hidden');
                } else {
                    badgeEl.classList.add('hidden');
                }
            }

            document.getElementById('sim-result-monthly').textContent = `${formatRp(result.monthly)} /bln`;
            document.getElementById('sim-result-meta').textContent = `${activeLeasing.nama_leasing} • Tenor ${result.tenorMonths} Bulan • ACC ${activeLeasing.estimasi_acc}`;
            document.getElementById('sim-detail-price').textContent = formatRp(motor.price);
            document.getElementById('sim-detail-dp').textContent = formatRp(result.safeDp);
            document.getElementById('sim-detail-admin').textContent = formatRp(result.adminFee);
            document.getElementById('sim-detail-insurance-label').textContent = `Asuransi TLO (${formatPercent(activeLeasing.asuransi_persen)})`;
            document.getElementById('sim-detail-insurance').textContent = formatRp(result.insuranceFee);
            document.getElementById('sim-detail-provisi-label').textContent = `Biaya Provisi (${formatPercent(activeLeasing.provisi_persen)})`;
            document.getElementById('sim-detail-provisi').textContent = formatRp(result.provisiFee);
            document.getElementById('sim-detail-tdp-mode').textContent = activeLeasing.biaya_masuk_tdp
                ? 'Masuk Total DP (TDP)'
                : 'Dilebur ke Pokok Hutang';
            document.getElementById('sim-detail-total-dp').textContent = formatRp(result.totalDp);
            document.getElementById('sim-detail-principal').textContent = formatRp(result.principal);
            document.getElementById('sim-detail-interest').textContent = `${Number(result.interestPercent).toFixed(2)}% flat`;

            // Sync hidden form inputs
            document.getElementById('form-credit-motor').value = String(motor.id);
            document.getElementById('form-credit-leasing').value = String(activeLeasing.id);
            document.getElementById('form-credit-dp').value = String(result.safeDp);
            document.getElementById('form-credit-tenor').value = String(result.tenorMonths);

            // Sync WhatsApp consultation button context
            const waBtn = document.getElementById('sim-wa-button');
            if (waBtn) {
                const msg = `Halo Admin Kredit Sanjaya Motor Bandung, saya simulasi kredit ${motor.name} via ${activeLeasing.nama_leasing} dengan DP Murni ${formatRp(result.safeDp)} (Est. TDP ${formatRp(result.totalDp)}), tenor ${result.tenorMonths} bln (est. ${formatRp(result.monthly)}/bln). Mohon info syarat pengajuannya.`;
                waBtn.setAttribute('data-wa-context', msg);
            }
        };

        motorSelect?.addEventListener('change', () => {
            state.motorId = Number(motorSelect.value);
            syncDpBounds(true);
            render();
        });

        document.querySelectorAll('[data-leasing-card]').forEach((card) => {
            card.addEventListener('click', () => {
                state.leasingId = Number(card.dataset.leasingCard);
                syncDpBounds(false);
                render();
            });
        });

        document.querySelectorAll('[data-dp-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const preset = btn.dataset.dpPreset;
                const motor = getMotor();
                const leasing = getLeasing();
                const minDp = resolveMinDp(motor.price, leasing.min_dp_persen);

                if (preset === 'min') {
                    state.dpAmount = minDp;
                } else {
                    const ratio = Number(preset || 0.2);
                    state.dpAmount = Math.max(minDp, Math.round((motor.price * ratio) / 100000) * 100000);
                }

                syncDpBounds(false);
                render();
            });
        });

        dpInput?.addEventListener('input', () => {
            state.dpAmount = Math.max(0, Number(dpInput.value || 0));
            dpRange.value = String(state.dpAmount);
            render();
        });

        dpRange?.addEventListener('input', () => {
            state.dpAmount = Number(dpRange.value || 0);
            dpInput.value = String(state.dpAmount);
            render();
        });

        // Dynamic Leasing Detail Modal
        const detailDataEl = document.getElementById('leasing-detail-dataset');
        const detailModal = document.getElementById('leasing-detail-modal');
        const detailList = JSON.parse(detailDataEl?.textContent || '[]');

        const closeLeasingDetail = () => {
            if (!detailModal) return;
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        const openLeasingDetail = (leasingId) => {
            const item = detailList.find((l) => Number(l.id) === Number(leasingId));
            if (!item || !detailModal) return;

            const motor = getMotor();
            const minDpNominal = resolveMinDp(motor.price, item.min_dp_persen);

            const badgeEl = document.getElementById('ld-badge-promo');
            badgeEl.textContent = item.badge_promo || 'Mitra Resmi';
            document.getElementById('leasing-detail-title').textContent = item.nama_leasing;
            document.getElementById('ld-description').textContent = item.deskripsi || '';
            document.getElementById('ld-min-dp').textContent = `${formatPercent(item.min_dp_persen)} (${formatRp(minDpNominal)})`;
            document.getElementById('ld-min-dp-note').textContent = `Estimasi untuk ${motor.name}`;
            document.getElementById('ld-approval').textContent = item.estimasi_acc || '-';
            document.getElementById('ld-max-age').textContent = `${item.maks_usia_motor} Tahun`;
            document.getElementById('ld-fee-mode-badge').textContent = item.biaya_masuk_tdp
                ? 'Biaya Admin & Asuransi Masuk Total DP (TDP)'
                : 'Biaya Admin & Asuransi Dilebur ke Pokok Hutang';

            const advList = document.getElementById('ld-advantages');
            advList.innerHTML = (item.kelebihan_utama || [])
                .map((txt) => `<li class="flex items-start gap-2"><span class="text-ready font-extrabold shrink-0">&#10003;</span><span>${escapeHtml(txt)}</span></li>`)
                .join('');

            const reqList = document.getElementById('ld-requirements');
            reqList.innerHTML = (item.dokumen_syarat || [])
                .map((txt) => `<li class="flex items-start gap-2"><span class="text-navy font-extrabold shrink-0">&bull;</span><span>${escapeHtml(txt)}</span></li>`)
                .join('');

            const tenorBody = document.getElementById('ld-tenors-body');
            tenorBody.innerHTML = (item.skema_tenor || [])
                .map(
                    (t) =>
                        `<tr>
                            <td class="px-3 py-2 font-bold text-navy tabular-nums">${Number(t.tenor)} Bulan</td>
                            <td class="px-3 py-2 font-semibold tabular-nums">${Number(t.bunga).toFixed(2)}%</td>
                            <td class="px-3 py-2 tabular-nums">${formatRp(item.biaya_admin)}</td>
                            <td class="px-3 py-2 tabular-nums">${formatPercent(item.asuransi_persen)}</td>
                            <td class="px-3 py-2 tabular-nums">${formatPercent(item.provisi_persen)}</td>
                        </tr>`
                )
                .join('');

            const waBtn = document.getElementById('ld-wa-button');
            if (waBtn) {
                waBtn.setAttribute(
                    'data-wa-context',
                    `Halo Admin Kredit Sanjaya Motor Bandung, saya ingin bertanya lebih lanjut tentang persyaratan dan promo kredit melalui ${item.nama_leasing}.`
                );
            }

            detailModal.classList.remove('hidden');
            detailModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        document.querySelectorAll('[data-open-leasing-detail]').forEach((card) => {
            card.addEventListener('click', () => openLeasingDetail(card.dataset.openLeasingDetail));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openLeasingDetail(card.dataset.openLeasingDetail);
                }
            });
        });

        document.querySelectorAll('[data-close-leasing-detail]').forEach((btn) => {
            btn.addEventListener('click', closeLeasingDetail);
        });
        detailModal?.addEventListener('click', (e) => {
            if (e.target === detailModal) closeLeasingDetail();
        });
        document.getElementById('ld-wa-button')?.addEventListener('click', closeLeasingDetail);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && detailModal && !detailModal.classList.contains('hidden')) {
                closeLeasingDetail();
            }
        });

        syncDpBounds(true);
        render();
    });
})();
