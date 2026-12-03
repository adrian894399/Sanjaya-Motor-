(() => {
    'use strict';

    const formatRp = (num) => 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');

    const calculateFlat = (motorPrice, dpAmount, tenor) => {
        const safeDp = Math.max(0, Math.min(dpAmount, Math.max(0, motorPrice - 500000)));
        const principal = Math.max(0, motorPrice - safeDp + tenor.admin_fee + tenor.insurance_fee);
        const totalPayable = principal + principal * tenor.flat_interest_monthly * tenor.tenor_months;
        const monthly = Math.ceil(totalPayable / tenor.tenor_months / 1000) * 1000;

        return { safeDp, principal, monthly };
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

        const state = {
            motorId: Number(config.selectedMotorId || motorcycles[0].id),
            leasingId: Number(leasings[0].id),
            tenorMonths: 23,
            dpAmount: 0,
        };

        const getMotor = () => motorcycles.find((m) => Number(m.id) === state.motorId) || motorcycles[0];
        const getLeasing = () => leasings.find((l) => Number(l.id) === state.leasingId) || leasings[0];

        const syncDpBounds = (resetToDefault = false) => {
            const motor = getMotor();
            const leasing = getLeasing();
            const minDp = Math.min(leasing.min_dp, Math.max(500000, motor.price - 1000000));
            const maxDp = Math.max(minDp + 500000, Math.round((motor.price * 0.65) / 100000) * 100000);

            dpRange.min = String(minDp);
            dpRange.max = String(maxDp);
            dpInput.min = String(minDp);
            dpInput.max = String(maxDp);
            minDpLabel.textContent = `Minimal DP ${leasing.code}: ${formatRp(minDp)}`;

            if (resetToDefault || state.dpAmount < minDp || state.dpAmount > maxDp) {
                const defaultDp = Math.max(minDp, Math.round((motor.price * 0.2) / 100000) * 100000);
                state.dpAmount = Math.min(maxDp, defaultDp);
            }

            dpInput.value = String(state.dpAmount);
            dpRange.value = String(state.dpAmount);
        };

        const render = () => {
            const motor = getMotor();
            const activeLeasing = getLeasing();

            document.getElementById('sim-motor-img').src = motor.photo;
            document.getElementById('sim-motor-name').textContent = motor.name;
            document.getElementById('sim-motor-price').textContent = formatRp(motor.price);

            // Update mini monthly estimate on all leasing cards for easy comparison
            leasings.forEach((leasing) => {
                const tenor = leasing.tenors.find((t) => t.tenor_months === state.tenorMonths) || leasing.tenors[0];
                const miniEl = document.querySelector(`[data-leasing-mini-price="${leasing.id}"]`);
                const cardEl = document.querySelector(`[data-leasing-card="${leasing.id}"]`);

                if (miniEl && tenor) {
                    const effectiveDp = Math.max(leasing.min_dp, state.dpAmount);
                    const est = calculateFlat(motor.price, effectiveDp, tenor);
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

            // Highlight active tenor button
            document.querySelectorAll('[data-tenor-btn]').forEach((btn) => {
                const active = Number(btn.dataset.tenorBtn) === state.tenorMonths;
                btn.classList.toggle('bg-navy', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('border-navy', active);
                btn.classList.toggle('bg-canvas', !active);
                btn.classList.toggle('text-ink', !active);
                btn.classList.toggle('border-line', !active);
            });

            const activeTenor =
                activeLeasing.tenors.find((t) => t.tenor_months === state.tenorMonths) || activeLeasing.tenors[0];
            if (!activeTenor) return;

            const result = calculateFlat(motor.price, state.dpAmount, activeTenor);
            const ratePercent = (activeTenor.flat_interest_monthly * 100).toFixed(2);

            document.getElementById('sim-result-monthly').textContent = `${formatRp(result.monthly)} /bln`;
            document.getElementById('sim-result-meta').textContent = `${activeLeasing.name} • Tenor ${activeTenor.tenor_months} Bulan`;
            document.getElementById('sim-detail-price').textContent = formatRp(motor.price);
            document.getElementById('sim-detail-dp').textContent = formatRp(result.safeDp);
            document.getElementById('sim-detail-admin').textContent = formatRp(activeTenor.admin_fee);
            document.getElementById('sim-detail-insurance').textContent = formatRp(activeTenor.insurance_fee);
            document.getElementById('sim-detail-principal').textContent = formatRp(result.principal);
            document.getElementById('sim-detail-interest').textContent = `${ratePercent}% flat`;

            // Sync hidden form inputs
            document.getElementById('form-credit-motor').value = String(motor.id);
            document.getElementById('form-credit-leasing').value = String(activeLeasing.id);
            document.getElementById('form-credit-dp').value = String(result.safeDp);
            document.getElementById('form-credit-tenor').value = String(activeTenor.tenor_months);

            // Sync WhatsApp consultation button context
            const waBtn = document.getElementById('sim-wa-button');
            if (waBtn) {
                const msg = `Halo Admin Kredit Sanjaya Motor Bandung, saya simulasi kredit ${motor.name} via ${activeLeasing.name} dengan DP ${formatRp(result.safeDp)}, tenor ${activeTenor.tenor_months} bln (est. ${formatRp(result.monthly)}/bln). Mohon info syarat pengajuannya.`;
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

            document.getElementById('ld-code').textContent = item.code;
            document.getElementById('leasing-detail-title').textContent = item.name;
            document.getElementById('ld-description').textContent = item.description || '';
            document.getElementById('ld-min-dp').textContent = formatRp(item.min_dp);
            document.getElementById('ld-approval').textContent = item.approval || '-';
            document.getElementById('ld-coverage').textContent = item.coverage || '-';

            const advList = document.getElementById('ld-advantages');
            advList.innerHTML = (item.advantages || [])
                .map((txt) => `<li class="flex items-start gap-2"><span class="text-ready font-extrabold">&#10003;</span><span>${txt}</span></li>`)
                .join('');

            const reqList = document.getElementById('ld-requirements');
            reqList.innerHTML = (item.requirements || [])
                .map((txt) => `<li class="flex items-start gap-2"><span class="text-navy font-extrabold">&bull;</span><span>${txt}</span></li>`)
                .join('');

            const tenorBody = document.getElementById('ld-tenors-body');
            tenorBody.innerHTML = (item.tenors || [])
                .map(
                    (t) =>
                        `<tr>
                            <td class="px-3 py-2 font-bold text-navy">${t.tenor_months} Bulan</td>
                            <td class="px-3 py-2 font-semibold">${(t.flat_interest_monthly * 100).toFixed(2)}%</td>
                            <td class="px-3 py-2">${formatRp(t.admin_fee)}</td>
                            <td class="px-3 py-2">${formatRp(t.insurance_fee)}</td>
                        </tr>`
                )
                .join('');

            const waBtn = document.getElementById('ld-wa-button');
            if (waBtn) {
                waBtn.setAttribute(
                    'data-wa-context',
                    `Halo Admin Kredit Sanjaya Motor Bandung, saya ingin bertanya lebih lanjut tentang persyaratan dan promo kredit melalui ${item.name}.`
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

        document.querySelectorAll('[data-tenor-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.tenorMonths = Number(btn.dataset.tenorBtn);
                render();
            });
        });

        document.querySelectorAll('[data-dp-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const ratio = Number(btn.dataset.dpPreset || 0.2);
                const motor = getMotor();
                const leasing = getLeasing();
                state.dpAmount = Math.max(leasing.min_dp, Math.round((motor.price * ratio) / 100000) * 100000);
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

        syncDpBounds(true);
        render();
    });
})();
