<?php

namespace App\Services;

use App\Models\Motorcycle;
use App\Models\Submission;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function generateInvoiceNumber(string $type): string
    {
        $prefix = $type === Transaction::TYPE_PURCHASE ? 'FKT-BELI' : 'FKT-JUAL';
        $monthPart = now()->format('Ym');
        $pattern = "{$prefix}/{$monthPart}/%";

        $count = Transaction::query()
            ->where('invoice_number', 'like', $pattern)
            ->count();

        $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
        $candidate = "{$prefix}/{$monthPart}/{$sequence}";

        while (Transaction::query()->where('invoice_number', $candidate)->exists()) {
            $count++;
            $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
            $candidate = "{$prefix}/{$monthPart}/{$sequence}";
        }

        return $candidate;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function markMotorcycleAsSold(Motorcycle $motorcycle, array $data, User $actor): Transaction
    {
        return DB::transaction(function () use ($motorcycle, $data, $actor): Transaction {
            $submissionId = ! empty($data['submission_id']) ? (int) $data['submission_id'] : null;

            $transaction = Transaction::query()->create([
                'invoice_number' => $this->generateInvoiceNumber(Transaction::TYPE_SALE),
                'type' => Transaction::TYPE_SALE,
                'motorcycle_id' => $motorcycle->id,
                'submission_id' => $submissionId,
                'party_name' => $data['party_name'],
                'party_nik' => $data['party_nik'],
                'party_wa' => $this->normalizeWa($data['party_wa']),
                'party_address' => $data['party_address'],
                'payment_method' => $data['payment_method'],
                'dp_amount' => $data['payment_method'] === 'credit' ? ($data['dp_amount'] ?? null) : null,
                'tenor_months' => $data['payment_method'] === 'credit' ? ($data['tenor_months'] ?? null) : null,
                'final_price' => (int) $data['final_price'],
                'bank_account_info' => null,
                'factory_invoice_number' => $data['factory_invoice_number'] ?? null,
                'bpkb_number' => $data['bpkb_number'] ?? null,
                'bpkb_name' => $data['bpkb_name'] ?? null,
                'stnk_date' => $data['stnk_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'document_checklist_json' => array_values($data['document_checklist'] ?? []),
                'created_by' => $actor->id,
                'transaction_date' => $data['transaction_date'] ?? now()->toDateString(),
            ]);

            $motorcycle->update([
                'status' => Motorcycle::STATUS_SOLD,
                'updated_by' => $actor->id,
            ]);

            if ($submissionId) {
                Submission::query()
                    ->whereKey($submissionId)
                    ->update([
                        'status' => Submission::STATUS_DEAL,
                        'handled_by' => $actor->id,
                    ]);
            }

            return $transaction;
        });
    }

    public function revertMotorcycleSale(Motorcycle $motorcycle, User $actor): ?string
    {
        return DB::transaction(function () use ($motorcycle, $actor): ?string {
            $saleTransactions = Transaction::query()
                ->sales()
                ->where('motorcycle_id', $motorcycle->id)
                ->latest('id')
                ->get();

            $invoiceNumber = $saleTransactions->first()?->invoice_number;
            $submissionIds = $saleTransactions
                ->pluck('submission_id')
                ->filter()
                ->unique()
                ->values();

            foreach ($saleTransactions as $tx) {
                $tx->delete();
            }

            if ($submissionIds->isNotEmpty()) {
                Submission::query()
                    ->whereIn('id', $submissionIds)
                    ->whereDoesntHave('transaction')
                    ->update([
                        'status' => Submission::STATUS_PENDING,
                        'handled_by' => $actor->id,
                    ]);
            }

            $motorcycle->update([
                'status' => Motorcycle::STATUS_READY,
                'updated_by' => $actor->id,
            ]);

            return $invoiceNumber;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordPurchaseFromSubmission(Submission $submission, array $data, User $actor): Transaction
    {
        return DB::transaction(function () use ($submission, $data, $actor): Transaction {
            $transaction = Transaction::query()->create([
                'invoice_number' => $this->generateInvoiceNumber(Transaction::TYPE_PURCHASE),
                'type' => Transaction::TYPE_PURCHASE,
                'motorcycle_id' => null,
                'submission_id' => $submission->id,
                'party_name' => $data['party_name'],
                'party_nik' => $data['party_nik'],
                'party_wa' => $this->normalizeWa($data['party_wa']),
                'party_address' => $data['party_address'],
                'payment_method' => $data['payment_method'],
                'dp_amount' => null,
                'tenor_months' => null,
                'final_price' => (int) $data['final_price'],
                'bank_account_info' => $data['bank_account_info'] ?? null,
                'factory_invoice_number' => $data['factory_invoice_number'] ?? null,
                'bpkb_number' => $data['bpkb_number'] ?? null,
                'bpkb_name' => $data['bpkb_name'] ?? null,
                'stnk_date' => $data['stnk_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'document_checklist_json' => array_values($data['document_checklist'] ?? []),
                'created_by' => $actor->id,
                'transaction_date' => $data['transaction_date'] ?? now()->toDateString(),
            ]);

            $submission->update([
                'status' => Submission::STATUS_DEAL,
                'handled_by' => $actor->id,
            ]);

            return $transaction;
        });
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
