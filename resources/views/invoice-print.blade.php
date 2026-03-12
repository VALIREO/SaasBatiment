<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 40px; }
        .invoice-box { max-width: 800px; margin: auto; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .header h1 { margin: 0; color: #3b82f6; font-size: 2.5rem; }
        .company-info, .client-info { margin-bottom: 30px; }
        .info-label { font-weight: bold; color: #666; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 12px; text-align: left; font-size: 0.9rem; }
        td { border-bottom: 1px solid #e2e8f0; padding: 12px; font-size: 1rem; }
        .text-right { text-align: right; }
        .totals { float: right; width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; }
        .total-row.grand-total { border-top: 2px solid #3b82f6; font-weight: bold; font-size: 1.2rem; margin-top: 5px; padding-top: 15px; }
        .footer { margin-top: 100px; text-align: center; color: #94a3b8; font-size: 0.85rem; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
        .no-print { margin-bottom: 20px; text-align: right; }
        .btn { border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-print { background: #3b82f6; color: white; }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn btn-print" onclick="window.print()">Print / Save as PDF</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div>
                <h1>INVOICE</h1>
                <p>#{{ $invoice->invoice_number }}</p>
            </div>
            <div class="company-info" style="text-align: right;">
                <h2 style="margin: 0;">{{ $invoice->company->name }}</h2>
                <p>{{ $invoice->company->address ?? '' }}</p>
                <p>{{ $invoice->company->email ?? '' }}</p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <div class="client-info">
                <div class="info-label">Bill To:</div>
                <h3 style="margin: 0;">{{ $invoice->client->name }}</h3>
                <p>{{ $invoice->client->address ?? '' }}</p>
                <p>{{ $invoice->client->email ?? '' }}</p>
            </div>
            <div style="text-align: right;">
                <div class="info-label">Date Issued:</div>
                <p>{{ $invoice->issue_date->format('M d, Y') }}</p>
                <div class="info-label" style="margin-top: 10px;">Due Date:</div>
                <p>{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : '-' }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right" style="width: 100px;">Qty</th>
                    <th class="text-right" style="width: 120px;">Unit Price</th>
                    <th class="text-right" style="width: 120px;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2) }} {{ $invoice->currency->code }}</td>
                    <td class="text-right">{{ number_format($item->total, 2) }} {{ $invoice->currency->code }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span>Subtotal</span>
                <span>{{ number_format($invoice->subtotal, 2) }} {{ $invoice->currency->code }}</span>
            </div>
            @if($invoice->tax_amount > 0)
            <div class="total-row">
                <span>Tax</span>
                <span>{{ number_format($invoice->tax_amount, 2) }} {{ $invoice->currency->code }}</span>
            </div>
            @endif
            <div class="total-row grand-total">
                <span>Total</span>
                <span>{{ number_format($invoice->total, 2) }} {{ $invoice->currency->code }}</span>
            </div>
        </div>

        <div style="clear: both;"></div>

        @if($invoice->notes)
        <div style="margin-top: 40px;">
            <div class="info-label">Notes:</div>
            <p style="font-size: 0.9rem; color: #4b5563;">{{ $invoice->notes }}</p>
        </div>
        @endif

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>{{ $invoice->company->name }} | {{ $invoice->company->website ?? '' }}</p>
        </div>
    </div>
</body>
</html>
