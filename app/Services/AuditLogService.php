<?php

namespace App\Services;

use App\Models\RuleAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public function record(
        string $category,
        string $itemName,
        ?string $oldValue,
        ?string $newValue,
        ?User $actor = null
    ): RuleAuditLog {
        $user = $actor ?? Auth::user();

        return RuleAuditLog::query()->create([
            'user_id' => $user?->id,
            'category' => $category,
            'item_name' => $itemName,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'created_at' => now(),
        ]);
    }
}
