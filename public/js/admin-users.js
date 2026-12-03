(() => {
    'use strict';

    const roleDescriptions = {
        owner: 'Owner (Super Admin): Akses penuh seluruh modul, transaksi & faktur A4, banner showroom, kelola akun staf, dan daftar Admin WhatsApp.',
        admin: 'Admin Showroom: Akses semua fitur operasional (Dashboard, Stok & Faktur, Pengajuan Masuk, Banner & Showroom) kecuali Kelola Akun Admin.',
    };

    document.addEventListener('DOMContentLoaded', () => {
        const createRole = document.getElementById('create-user-role');
        const createPreview = document.getElementById('create-role-preview');

        createRole?.addEventListener('change', () => {
            if (createPreview) {
                createPreview.textContent = roleDescriptions[createRole.value] || '';
            }
        });

        document.querySelectorAll('[data-edit-user]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const modal = document.getElementById('edit-user-modal');
                const form = document.getElementById('edit-user-form');
                if (!modal || !form) return;

                form.setAttribute('action', btn.dataset.action || '#');
                document.getElementById('edit-user-name').value = btn.dataset.name || '';
                document.getElementById('edit-user-email').value = btn.dataset.email || '';
                document.getElementById('edit-user-phone').value = btn.dataset.phone || '';
                document.getElementById('edit-user-role').value = btn.dataset.role || 'admin';
                document.getElementById('edit-user-active').checked = btn.dataset.active === '1';

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        document.querySelectorAll('[data-reset-user]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const modal = document.getElementById('reset-password-modal');
                const form = document.getElementById('reset-password-form');
                if (!modal || !form) return;

                form.setAttribute('action', btn.dataset.action || '#');
                document.getElementById('reset-user-label').textContent = `Masukkan kata sandi baru untuk akun: ${btn.dataset.name || ''}`;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });
    });
})();
