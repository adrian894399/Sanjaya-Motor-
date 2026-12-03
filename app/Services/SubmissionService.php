<?php

namespace App\Services;

use App\Models\Submission;
use Illuminate\Http\UploadedFile;

class SubmissionService
{
    public function generateTicketCode(string $type): string
    {
        $prefix = match ($type) {
            Submission::TYPE_CREDIT => 'KR',
            Submission::TYPE_TRADE_IN => 'TT',
            default => 'JM',
        };

        $datePart = now()->format('Ymd');
        $pattern = "{$prefix}-{$datePart}-%";

        $lastCount = Submission::query()
            ->where('ticket_code', 'like', $pattern)
            ->count();

        $sequence = str_pad((string) ($lastCount + 1), 2, '0', STR_PAD_LEFT);
        $candidate = "{$prefix}-{$datePart}-{$sequence}";

        while (Submission::query()->where('ticket_code', $candidate)->exists()) {
            $lastCount++;
            $sequence = str_pad((string) ($lastCount + 1), 2, '0', STR_PAD_LEFT);
            $candidate = "{$prefix}-{$datePart}-{$sequence}";
        }

        return $candidate;
    }

    /**
     * @param  array<string, UploadedFile|null>  $files
     * @return array<string, string>
     */
    public function storeUploadedPhotos(array $files): array
    {
        $stored = [];

        foreach ($files as $slot => $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $stored[$slot] = $file->store('submissions', 'public');
            }
        }

        return $stored;
    }

    public function normalizeWhatsapp(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (! str_starts_with($digits, '62') && $digits !== '') {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function createSubmission(string $type, array $attributes): Submission
    {
        return Submission::query()->create([
            'ticket_code' => $this->generateTicketCode($type),
            'type' => $type,
            'customer_name' => $attributes['customer_name'],
            'customer_wa' => $this->normalizeWhatsapp($attributes['customer_wa']),
            'customer_city' => $attributes['customer_city'] ?? null,
            'target_motorcycle_id' => $attributes['target_motorcycle_id'] ?? null,
            'payload_json' => $attributes['payload_json'] ?? [],
            'estimated_value' => $attributes['estimated_value'] ?? null,
            'status' => Submission::STATUS_PENDING,
        ]);
    }
}
