{{-- Create User Modal --}}
<div id="create-user-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <h2 class="text-base font-extrabold">Tambah Akun Staf Admin Baru</h2>
            <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-5 space-y-3.5">
            @csrf
            <div><label class="block text-xs font-bold mb-1">Nama Lengkap *</label><input type="text" name="name" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div><label class="block text-xs font-bold mb-1">Email Login *</label><input type="email" name="email" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold mb-1">No. WhatsApp</label><input type="tel" name="phone" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                <div>
                    <label class="block text-xs font-bold mb-1">Role / Hak Akses *</label>
                    <select name="role" id="create-user-role" required class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px]">
                        <option value="admin">Admin Showroom</option>
                        <option value="owner">Owner (Super Admin)</option>
                    </select>
                </div>
            </div>
            <p id="create-role-preview" class="text-[11px] text-navy bg-navy-light p-2.5 rounded-[8px] font-medium">
                Admin Showroom: Akses semua fitur operasional (Dashboard, Stok &amp; Faktur, Pengajuan Masuk, Banner &amp; Showroom) kecuali Kelola Akun Admin.
            </p>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold mb-1">Kata Sandi *</label><input type="password" name="password" minlength="8" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                <div><label class="block text-xs font-bold mb-1">Konfirmasi Sandi *</label><input type="password" name="password_confirmation" minlength="8" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta text-white text-xs font-extrabold cursor-pointer">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit User Modal --}}
<div id="edit-user-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <h2 class="text-base font-extrabold">Edit Akun Admin</h2>
            <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
        </div>
        <form id="edit-user-form" action="#" method="POST" class="p-5 space-y-3.5">
            @csrf
            @method('PUT')
            <div><label class="block text-xs font-bold mb-1">Nama Lengkap *</label><input type="text" name="name" id="edit-user-name" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div><label class="block text-xs font-bold mb-1">Email Login *</label><input type="email" name="email" id="edit-user-email" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold mb-1">No. WhatsApp</label><input type="tel" name="phone" id="edit-user-phone" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"></div>
                <div>
                    <label class="block text-xs font-bold mb-1">Role *</label>
                    <select name="role" id="edit-user-role" required class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px]">
                        <option value="admin">Admin Showroom</option>
                        <option value="owner">Owner (Super Admin)</option>
                    </select>
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-bold">
                <input type="checkbox" name="is_active" id="edit-user-active" value="1" class="accent-[#1E3A8A]">
                <span>Status Akun Aktif</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-navy text-white text-xs font-extrabold cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Reset Password Modal --}}
<div id="reset-password-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-surface w-full max-w-sm rounded-[12px] border border-line shadow-2xl overflow-hidden">
        <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
            <h2 class="text-base font-extrabold">Reset Kata Sandi</h2>
            <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
        </div>
        <form id="reset-password-form" action="#" method="POST" class="p-5 space-y-3.5">
            @csrf
            @method('PATCH')
            <p id="reset-user-label" class="text-xs text-muted">-</p>
            <div>
                <label class="block text-xs font-bold mb-1">Kata Sandi Baru (Min. 8 Karakter) *</label>
                <input type="password" name="new_password" minlength="8" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta text-white text-xs font-extrabold cursor-pointer">Simpan Sandi Baru</button>
            </div>
        </form>
    </div>
</div>
