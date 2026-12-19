<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use App\Models\MotorcyclePhoto;
use App\Models\User;
use Illuminate\Database\Seeder;

class MotorcycleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $owner = User::query()->where('role', User::ROLE_OWNER)->first();
        $creatorId = $admin?->id ?? $owner?->id;

        /** @var array<int, array<string, mixed>> $units */
        $units = require __DIR__ . '/data/motorcycles_2026.php';

        foreach ($units as $unit) {
            /** @var array<int, string> $photos */
            $photos = $unit['photos'] ?? [];
            unset($unit['photos']);

            $motorcycle = Motorcycle::withTrashed()->updateOrCreate(
                ['plate_number' => $unit['plate_number']],
                [
                    ...$unit,
                    'created_by' => $creatorId,
                    'updated_by' => $creatorId,
                ]
            );

            $validPaths = [];
            foreach ($photos as $order => $relPath) {
                if (! file_exists(public_path($relPath))) {
                    continue;
                }

                $validPaths[] = $relPath;
                MotorcyclePhoto::query()->updateOrCreate(
                    [
                        'motorcycle_id' => $motorcycle->id,
                        'sort_order' => $order,
                    ],
                    [
                        'file_path' => $relPath,
                        'is_primary' => $order === 0,
                    ]
                );
            }

            if ($validPaths === []) {
                $motorcycle->photos()->delete();
                if (! $motorcycle->trashed()) {
                    $motorcycle->delete();
                }
            } else {
                if ($motorcycle->trashed()) {
                    $motorcycle->restore();
                }
                $motorcycle->photos()
                    ->where('sort_order', '>=', count($validPaths))
                    ->delete();
            }
        }
    }
}
