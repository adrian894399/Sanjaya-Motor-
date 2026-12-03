<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Motorcycle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request, defaultStatus: 'all');
        $banners = Banner::query()->active()->get();

        $query = Motorcycle::query()->with('primaryPhoto')->filter($filters);
        $this->applySorting($query, $filters['sort']);

        return view('public.home', [
            'banners' => $banners,
            'motorcycles' => $query->paginate(8)->withQueryString(),
            'filters' => $filters,
            'stats' => [
                'ready_count' => Motorcycle::query()->ready()->count(),
                'total_count' => Motorcycle::query()->count(),
            ],
            'brandCounts' => $this->brandCounts(),
            'styleCounts' => $this->styleCounts(readyOnly: true),
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
            'years' => $this->availableYears(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $filters = $this->extractFilters($request, defaultStatus: 'all');

        $query = Motorcycle::query()->with('primaryPhoto')->filter($filters);
        $this->applySorting($query, $filters['sort']);

        $readyCount = Motorcycle::query()->ready()->count();
        $soldCount = Motorcycle::query()->sold()->count();

        return view('public.catalog', [
            'motorcycles' => $query->paginate(9)->withQueryString(),
            'filters' => $filters,
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
            'brandCounts' => $this->brandCounts(),
            'styleCounts' => $this->styleCounts(readyOnly: false),
            'counts' => [
                'total' => $readyCount + $soldCount,
                'ready' => $readyCount,
                'sold' => $soldCount,
            ],
            'activeChips' => $this->buildActiveChips($request, $filters),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request, string $defaultStatus): array
    {
        $brands = array_values(array_filter((array) $request->query('brands', [])));
        $singleBrand = trim((string) $request->query('brand', ''));
        if ($brands === [] && $singleBrand !== '') {
            $brands = [$singleBrand];
        }

        $years = array_values(array_filter((array) $request->query('years', [])));
        $singleYear = trim((string) $request->query('year', ''));
        if ($years === [] && $singleYear !== '') {
            $years = [$singleYear];
        }

        return [
            'search' => trim((string) $request->query('search', '')),
            'brand' => $brands[0] ?? '',
            'brands' => $brands,
            'style' => trim((string) $request->query('style', '')),
            'year' => $years[0] ?? '',
            'years' => $years,
            'price_range' => trim((string) $request->query('price_range', '')),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'mileage_range' => trim((string) $request->query('mileage_range', 'all')),
            'status' => (string) $request->query('status', $defaultStatus),
            'sort' => (string) $request->query('sort', 'latest'),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{label: string, remove_url: string}>
     */
    private function buildActiveChips(Request $request, array $filters): array
    {
        $query = $request->query();
        $chips = [];

        if ($filters['search'] !== '') {
            $q = $query;
            unset($q['search']);
            $chips[] = ['label' => "Cari: {$filters['search']}", 'remove_url' => route('public.catalog', $q)];
        }

        foreach ($filters['brands'] as $brand) {
            $q = $query;
            unset($q['brand']);
            $q['brands'] = array_values(array_diff($filters['brands'], [$brand]));
            if ($q['brands'] === []) {
                unset($q['brands']);
            }
            $chips[] = ['label' => "Merek: {$brand}", 'remove_url' => route('public.catalog', $q)];
        }

        if ($filters['style'] !== '') {
            $q = $query;
            unset($q['style']);
            $chips[] = ['label' => "Tipe: {$filters['style']}", 'remove_url' => route('public.catalog', $q)];
        }

        if ($filters['status'] !== '' && $filters['status'] !== 'all') {
            $q = $query;
            unset($q['status']);
            $label = $filters['status'] === 'ready' ? 'Ready Stok' : 'Terjual';
            $chips[] = ['label' => "Status: {$label}", 'remove_url' => route('public.catalog', $q)];
        }

        $priceLabels = ['under_15' => '< 15 Juta', '15_25' => '15 – 25 Juta', '25_35' => '25 – 35 Juta', 'over_35' => '> 35 Juta'];
        if (isset($priceLabels[$filters['price_range']])) {
            $q = $query;
            unset($q['price_range']);
            $chips[] = ['label' => "Harga: {$priceLabels[$filters['price_range']]}", 'remove_url' => route('public.catalog', $q)];
        }

        foreach ($filters['years'] as $year) {
            $q = $query;
            unset($q['year']);
            $q['years'] = array_values(array_diff($filters['years'], [$year]));
            if ($q['years'] === []) {
                unset($q['years']);
            }
            $label = $year === 'older' ? '≤ 2020' : $year;
            $chips[] = ['label' => "Tahun: {$label}", 'remove_url' => route('public.catalog', $q)];
        }

        $kmLabels = ['under_10k' => '< 10.000 km', '10k_25k' => '10.000 – 25.000 km', 'over_25k' => '> 25.000 km'];
        if (isset($kmLabels[$filters['mileage_range']])) {
            $q = $query;
            unset($q['mileage_range']);
            $chips[] = ['label' => "KM: {$kmLabels[$filters['mileage_range']]}", 'remove_url' => route('public.catalog', $q)];
        }

        return $chips;
    }

    private function applySorting(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'mileage_asc' => $query->orderBy('mileage'),
            'year_desc' => $query->orderByDesc('year')->orderBy('price'),
            default => $query->orderByRaw("CASE WHEN status = 'ready' THEN 0 ELSE 1 END")->latest()->orderByDesc('id'),
        };
    }

    /**
     * @return array<string, int>
     */
    private function brandCounts(): array
    {
        return Motorcycle::query()
            ->selectRaw('brand, COUNT(*) as total')
            ->groupBy('brand')
            ->pluck('total', 'brand')
            ->all();
    }

    /**
     * @return array<string, int>
     */
    private function styleCounts(bool $readyOnly): array
    {
        return Motorcycle::query()
            ->when($readyOnly, fn (Builder $q) => $q->ready())
            ->selectRaw('style, COUNT(*) as total')
            ->groupBy('style')
            ->pluck('total', 'style')
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function availableYears(): array
    {
        return Motorcycle::query()->select('year')->distinct()->orderByDesc('year')->pluck('year')->all();
    }
}
