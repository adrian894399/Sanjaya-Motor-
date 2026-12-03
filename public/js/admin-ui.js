(() => {
    'use strict';

    const initSidebar = () => {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        const toggle = document.getElementById('admin-sidebar-toggle');
        if (!sidebar || !backdrop || !toggle) return;

        const close = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        };

        toggle.addEventListener('click', () => {
            const opening = sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !opening);
            backdrop.classList.toggle('hidden', !opening);
        });

        backdrop.addEventListener('click', close);
    };

    const initPasswordToggle = () => {
        document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.querySelector(btn.getAttribute('data-toggle-password') || '');
                if (!input) return;
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                btn.textContent = isPassword ? 'Tutup' : 'Lihat';
            });
        });
    };

    const initAlertDismiss = () => {
        document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
            btn.addEventListener('click', () => btn.closest('div')?.remove());
        });
    };

    const initGenericModals = () => {
        const closeAll = () => {
            document.querySelectorAll('[data-admin-modal]').forEach((modal) => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });
            document.body.classList.remove('overflow-hidden');
        };

        document.addEventListener('click', (event) => {
            const opener = event.target.closest('[data-open-modal]');
            if (opener) {
                const target = document.getElementById(opener.getAttribute('data-open-modal') || '');
                if (target) {
                    target.classList.remove('hidden');
                    target.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }
                return;
            }

            if (event.target.closest('[data-close-modal]') || event.target.matches('[data-admin-modal]')) {
                closeAll();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeAll();
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initSidebar();
        initPasswordToggle();
        initAlertDismiss();
        initGenericModals();
    });
})();
