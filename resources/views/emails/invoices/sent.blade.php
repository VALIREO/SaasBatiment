<x-mail::message>
# Bonjour {{ $invoice->client->name }},

Vous trouverez ci-joint la facture **{{ $invoice->invoice_number }}** d'un montant total de **{{ number_format($invoice->total, 2) }} {{ $invoice->currency->code }}**.

<x-mail::table>
| Description | Date d'échéance | Total |
| :--- | :--- | :--- |
| Facture {{ $invoice->invoice_number }} | {{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : 'N/A' }} | {{ number_format($invoice->total, 2) }} {{ $invoice->currency->code }} |
</x-mail::table>

<x-mail::button :url="route('invoices.print', $invoice->id)">
Voir la facture en ligne
</x-mail::button>

Merci de votre confiance.

Cordialement,<br>
L'équipe de **{{ $invoice->company->name }}**
</x-mail::message>
