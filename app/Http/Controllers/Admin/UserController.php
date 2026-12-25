<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRequest;
use App\Models\User;
use App\Models\WhatsappAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $users = User::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->when($role !== '', fn ($q) => $q->where('role', $role))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'waAdmins' => WhatsappAdmin::query()->orderBy('id')->get(),
            'search' => $search,
            'role' => $role,
            'status' => $status,
        ]);
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "Akun admin {$data['name']} berhasil dibuat.");
    }

    public function update(UpdateAdminUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($user->id === $request->user()->id && $data['role'] !== User::ROLE_OWNER) {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan role akun Owner yang sedang digunakan.']);
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'is_active' => $user->id === $request->user()->id ? true : $request->boolean('is_active', true),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return back()->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "Status akun {$user->name} berhasil diubah.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return back()->with('success', "Kata sandi untuk {$user->name} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Proteksi keamanan: Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->isOwner() && User::query()->where('role', User::ROLE_OWNER)->count() <= 1) {
            return back()->withErrors(['user' => 'Minimal harus tersisa satu akun Owner aktif di sistem.']);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$name} berhasil dihapus permanen.");
    }

    public function storeWaAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'division' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'handles_marketing' => ['nullable', 'boolean'],
            'handles_trade_in' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        WhatsappAdmin::query()->create([
            'name' => $data['name'],
            'division' => $data['division'],
            'phone' => $this->normalizeWa($data['phone']),
            'handles_marketing' => $request->has('handles_marketing') ? $request->boolean('handles_marketing') : true,
            'handles_trade_in' => $request->boolean('handles_trade_in', false),
            'is_active' => $request->boolean('is_active', true),
            'total_clicks' => 0,
        ]);

        return back()->with('success', "Kontak Admin WhatsApp {$data['name']} berhasil ditambahkan.");
    }

    public function updateWaAdmin(Request $request, WhatsappAdmin $whatsappAdmin): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'division' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'handles_marketing' => ['nullable', 'boolean'],
            'handles_trade_in' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $whatsappAdmin->update([
            'name' => $data['name'],
            'division' => $data['division'],
            'phone' => $this->normalizeWa($data['phone']),
            'handles_marketing' => $request->has('handles_marketing')
                ? $request->boolean('handles_marketing')
                : $whatsappAdmin->handles_marketing,
            'handles_trade_in' => $request->has('handles_trade_in')
                ? $request->boolean('handles_trade_in')
                : $whatsappAdmin->handles_trade_in,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kontak Admin WhatsApp {$whatsappAdmin->name} berhasil diperbarui.");
    }

    public function destroyWaAdmin(WhatsappAdmin $whatsappAdmin): RedirectResponse
    {
        $name = $whatsappAdmin->name;
        $whatsappAdmin->delete();

        return back()->with('success', "Kontak Admin WhatsApp {$name} berhasil dihapus.");
    }

    private function normalizeWa(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}
