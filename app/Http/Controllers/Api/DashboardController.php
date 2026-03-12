<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->currentCompany;

        if (!$company) {
            return response()->json([
                'error' => 'Aucune entreprise active sélectionnée.',
                'stats' => [
                    'total_revenue' => '0.00',
                    'invoices_count' => 0,
                    'pending_payments' => '0.00',
                    'active_clients' => 0,
                ],
                'recent_invoices' => []
            ], 422);
        }
        
        $totalRevenue = $company->invoices()
            ->where('status', 'paid')
            ->sum('total');
            
        $invoicesCount = $company->invoices()->count();
        
        $pendingPayments = $company->invoices()
            ->whereIn('status', ['sent', 'partial'])
            ->sum('amount_due');
            
        $activeClients = $company->clients()->where('is_active', true)->count();
        
        // Recent Invoices
        $recentInvoices = $company->invoices()
            ->with('client')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function($invoice) {
                return [
                    'invoice_number' => $invoice->invoice_number,
                    'client_name' => $invoice->client->name ?? 'N/A',
                    'total' => number_format($invoice->total, 2),
                    'issue_date' => $invoice->issue_date->format('Y-m-d'),
                    'status' => $invoice->status
                ];
            });

        return response()->json([
            'stats' => [
                'total_revenue' => number_format($totalRevenue, 2),
                'invoices_count' => $invoicesCount,
                'pending_payments' => number_format($pendingPayments, 2),
                'active_clients' => $activeClients,
            ],
            'recent_invoices' => $recentInvoices
        ]);
    }
}
