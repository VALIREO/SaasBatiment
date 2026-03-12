<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Export invoices as CSV.
     */
    public function exportInvoices(Request $request): StreamedResponse
    {
        $user      = $request->user();
        $companyId = $user->current_company_id;

        $invoices = Invoice::with(['client'])
            ->where('company_id', $companyId)
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->from, fn ($q) => $q->whereDate('issue_date', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('issue_date', '<=', $request->to))
            ->orderBy('issue_date', 'desc')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="invoices_' . now()->format('Y-m-d') . '.csv"',
        ];

        return response()->streamDownload(function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for correct opening in Excel
            fputs($handle, "\xEF\xBB\xBF");

            // Header row
            fputcsv($handle, [
                'N° Facture',
                'Client',
                'Date Émission',
                'Date Échéance',
                'Statut',
                'Sous-total',
                'Taxes',
                'Remise',
                'Total',
                'Montant Payé',
                'Reste à Payer',
            ]);

            foreach ($invoices as $invoice) {
                fputcsv($handle, [
                    $invoice->invoice_number,
                    $invoice->client?->name ?? '—',
                    $invoice->issue_date?->format('d/m/Y'),
                    $invoice->due_date?->format('d/m/Y'),
                    $invoice->status,
                    number_format($invoice->subtotal, 2, '.', ''),
                    number_format($invoice->tax_amount, 2, '.', ''),
                    number_format($invoice->discount_amount, 2, '.', ''),
                    number_format($invoice->total, 2, '.', ''),
                    number_format($invoice->amount_paid, 2, '.', ''),
                    number_format($invoice->amount_due, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, 'invoices_' . now()->format('Y-m-d') . '.csv', $headers);
    }

    /**
     * Export clients as CSV.
     */
    public function exportClients(Request $request): StreamedResponse
    {
        $user      = $request->user();
        $companyId = $user->current_company_id;

        $clients = Client::withCount('invoices')
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="clients_' . now()->format('Y-m-d') . '.csv"',
        ];

        return response()->streamDownload(function () use ($clients) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nom',
                'Type',
                'Email',
                'Téléphone',
                'Ville',
                'Pays',
                'Numéro TVA',
                'Nb Factures',
                'Statut',
            ]);

            foreach ($clients as $client) {
                fputcsv($handle, [
                    $client->name,
                    $client->type,
                    $client->email ?? '—',
                    $client->phone ?? '—',
                    $client->city ?? '—',
                    $client->country ?? '—',
                    $client->tax_number ?? '—',
                    $client->invoices_count,
                    $client->is_active ? 'Actif' : 'Inactif',
                ]);
            }

            fclose($handle);
        }, 'clients_' . now()->format('Y-m-d') . '.csv', $headers);
    }
}
