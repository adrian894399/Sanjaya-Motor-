<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ShowroomSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ShowroomController extends Controller
{
    public function index(): View
    {
        return view('admin.showroom.index', [
            'banners' => Banner::query()->orderBy('sort_order')->orderByDesc('id')->get(),
            'settings' => ShowroomSetting::getAllCached(),
        ]);
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => [
                'required',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml,video/mp4,video/webm,video/quicktime',
                'max:51200',
            ],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:99'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('banners', 'public');
        $ctaText = filled($data['cta_text'] ?? null) ? trim((string) $data['cta_text']) : null;
        $ctaLink = filled($data['cta_link'] ?? null) ? trim((string) $data['cta_link']) : null;

        if ($ctaText !== null && $ctaLink === null) {
            $ctaLink = '/katalog';
        }

        Banner::query()->create([
            'title' => filled($data['title'] ?? null) ? trim((string) $data['title']) : null,
            'subtitle' => filled($data['subtitle'] ?? null) ? trim((string) $data['subtitle']) : null,
            'image_path' => $path,
            'cta_text' => $ctaText,
            'cta_link' => $ctaLink,
            'sort_order' => (int) ($data['sort_order'] ?? ((int) Banner::query()->max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Banner promo baru berhasil diunggah dan disinkronkan ke web pembeli.');
    }

    public function toggleBanner(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'Status tampilan banner berhasil diubah.');
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        if (! str_starts_with($banner->image_path, 'http')) {
            Storage::disk('public')->delete($banner->image_path);
        }

        $banner->delete();

        return back()->with('success', 'Banner berhasil dihapus.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'showroom_name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:200'],
            'address' => ['required', 'string', 'max:300'],
            'phone_display' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'opening_hours' => ['required', 'string', 'max:160'],
            'warranty_note' => ['nullable', 'string', 'max:300'],
            'maps_url' => ['nullable', 'url', 'max:300'],
        ]);

        foreach ($data as $key => $value) {
            ShowroomSetting::setValue($key, $value);
        }

        return back()->with('success', 'Informasi profil showroom berhasil disimpan & langsung aktif di web pembeli.');
    }
}
