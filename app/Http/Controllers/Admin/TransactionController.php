<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShowroomSetting;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function invoice(Transaction $transaction): View
    {
        $transaction->load(['motorcycle', 'submission.targetMotorcycle', 'leasing', 'creator']);

        return view('pdf.faktur-transaksi', [
            'transaction' => $transaction,
            'settings' => ShowroomSetting::getAllCached(),
            'isPdfMode' => false,
        ]);
    }

    public function downloadPdf(Transaction $transaction): Response
    {
        $transaction->load(['motorcycle', 'submission.targetMotorcycle', 'leasing', 'creator']);

        $pdf = Pdf::loadView('pdf.faktur-transaksi', [
            'transaction' => $transaction,
            'settings' => ShowroomSetting::getAllCached(),
            'isPdfMode' => true,
        ])->setPaper('a5', 'landscape');

        $safeFilename = str_replace('/', '-', $transaction->invoice_number) . '.pdf';

        return $pdf->download($safeFilename);
    }
}
