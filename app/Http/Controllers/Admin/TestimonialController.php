<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayload($request);

        DB::transaction(function () use ($data, $request): void {
            Testimonial::query()->increment('sort_order');

            Testimonial::query()->create([
                'customer_name' => trim($data['customer_name']),
                'unit_name' => trim($data['unit_name']),
                'rating' => (int) $data['rating'],
                'quote' => trim($data['quote']),
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => 1,
            ]);
        });

        return back()->with('success', 'Rating & ulasan pelanggan baru berhasil ditambahkan di urutan #1.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validatePayload($request);

        $testimonial->update([
            'customer_name' => trim($data['customer_name']),
            'unit_name' => trim($data['unit_name']),
            'rating' => (int) $data['rating'],
            'quote' => trim($data['quote']),
            'is_active' => $request->boolean('is_active', false),
        ]);

        return back()->with('success', "Ulasan dari {$testimonial->customer_name} berhasil diperbarui.");
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        $label = $testimonial->is_active ? 'ditayangkan' : 'disembunyikan';

        return back()->with('success', "Ulasan dari {$testimonial->customer_name} berhasil {$label} di beranda.");
    }

    public function reorder(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['nullable', 'in:up,down'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $testimonial): void {
            $ordered = Testimonial::query()->ordered()->get()->values();
            $currentIndex = $ordered->search(static fn (Testimonial $item): bool => $item->id === $testimonial->id);
            if ($currentIndex === false) {
                return;
            }

            $total = $ordered->count();
            $targetIndex = $currentIndex;

            if (($validated['direction'] ?? null) === 'up') {
                $targetIndex = max(0, $currentIndex - 1);
            } elseif (($validated['direction'] ?? null) === 'down') {
                $targetIndex = min($total - 1, $currentIndex + 1);
            } elseif (isset($validated['sort_order'])) {
                $targetIndex = max(0, min($total - 1, (int) $validated['sort_order'] - 1));
            }

            if ($targetIndex !== $currentIndex) {
                $moved = $ordered->pull($currentIndex);
                $reindexed = $ordered->values();
                $reindexed->splice($targetIndex, 0, [$moved]);
                $ordered = $reindexed->values();
            }

            $this->resequence($ordered);
        });

        return back()->with('success', 'Urutan ulasan pelanggan berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->customer_name;

        DB::transaction(function () use ($testimonial): void {
            $testimonial->delete();
            $this->resequence(Testimonial::query()->ordered()->get()->values());
        });

        return back()->with('success', "Ulasan dari {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'unit_name' => ['required', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:600'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'unit_name.required' => 'Nama unit motor wajib diisi.',
            'rating.required' => 'Rating bintang (1–5) wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'quote.required' => 'Isi ulasan wajib diisi.',
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Testimonial>  $ordered
     */
    private function resequence($ordered): void
    {
        $ordered->each(static function (Testimonial $item, int $idx): void {
            if ($item->sort_order !== $idx + 1) {
                $item->update(['sort_order' => $idx + 1]);
            }
        });
    }
}
