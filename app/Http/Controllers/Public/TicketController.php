<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(string $ticketCode): View
    {
        $submission = Submission::query()
            ->with('targetMotorcycle.primaryPhoto')
            ->where('ticket_code', $ticketCode)
            ->firstOrFail();

        $divisionHint = match ($submission->type) {
            Submission::TYPE_CREDIT => 'Admin Kredit',
            Submission::TYPE_TRADE_IN => 'Tim Appraisal / Tukar Tambah',
            default => 'Tim Penilai',
        };

        $waMessage = $this->buildWhatsappMessage($submission);

        return view('public.ticket-confirmation', [
            'submission' => $submission,
            'divisionHint' => $divisionHint,
            'waMessage' => $waMessage,
        ]);
    }

    private function buildWhatsappMessage(Submission $submission): string
    {
        $payload = $submission->payload_json ?? [];
        $ticket = "#{$submission->ticket_code}";

        if ($submission->type === Submission::TYPE_CREDIT) {
            $unit = $submission->targetMotorcycle?->full_name ?? 'Unit Pilihan';
            $leasing = $payload['leasing_name'] ?? 'Leasing';
            $tenor = $payload['tenor_months'] ?? '-';
            $dp = number_format((int) ($payload['dp_amount'] ?? 0), 0, ',', '.');

            return "Halo Admin Kredit Sanjaya Motor, saya {$submission->customer_name} sudah mengajukan kredit via website dengan tiket {$ticket}. Unit: {$unit}, Leasing: {$leasing}, DP Rp {$dp}, Tenor {$tenor} bln. Mohon dibantu proses verifikasinya.";
        }

        if ($submission->type === Submission::TYPE_TRADE_IN) {
            $oldUnit = trim(($payload['old_brand'] ?? '') . ' ' . ($payload['old_model'] ?? '') . ' ' . ($payload['old_year'] ?? ''));
            $target = $submission->targetMotorcycle?->full_name ?? 'Unit Showroom';

            return "Halo Tim Appraisal Sanjaya Motor, saya {$submission->customer_name} mengajukan Tukar Tambah dengan tiket {$ticket}. Motor lama: {$oldUnit} -> Incaran: {$target}. Mohon info jadwal inspeksi.";
        }

        $unit = trim(($payload['brand'] ?? '') . ' ' . ($payload['model'] ?? '') . ' ' . ($payload['year'] ?? ''));
        $scheme = $payload['scheme'] ?? 'Jual Motor';

        return "Halo Tim Penilai Sanjaya Motor, saya {$submission->customer_name} mengajukan {$scheme} dengan tiket {$ticket} untuk unit {$unit}. Mohon info penilaian lebih lanjut.";
    }
}
