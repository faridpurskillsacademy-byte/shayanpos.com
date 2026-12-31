<?php
namespace App\Http\Controllers;
use App\Models\{Client, Invoice, Release, SupportTicket}; use Illuminate\Http\Request; use App\Services\InvoicePdf;
class ClientController extends Controller {
    private function client(): ?Client { return Client::where('user_id', auth()->id())->first(); }
    public function dashboard() {
        \App\Models\License::ensureSchema();
        $client = $this->client();
        // Latest-version notice when a newer release exists for this client.
        $update = null;
        if ($client && $client->installed_version) {
            $latest = Release::latestFor($client->product);
            if ($latest && version_compare($latest->version, $client->installed_version, '>')) {
                $update = $latest;
            }
        }
        return view('client.dashboard', ['client' => $client, 'update' => $update,
            'licenses' => $client?->licenses()->latest()->get() ?? collect(),
            'invoices' => $client?->invoices()->latest()->get() ?? collect(),
            'tickets' => SupportTicket::where(fn ($w) => $w->where('user_id', auth()->id())->when($client, fn ($x) => $x->orWhere('client_id', $client->id)))->latest('updated_at')->take(5)->get()]);
    }
    private function ownInvoice(Invoice $invoice): Invoice {
        abort_unless($this->client() && $invoice->client_id === $this->client()->id, 403);
        \App\Support\Billing::ensureSchema(); return $invoice->load(['client','items']);
    }
    public function invoicePdf(Invoice $invoice, InvoicePdf $pdf) {
        $invoice = $this->ownInvoice($invoice);
        return response($pdf->render($invoice), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$invoice->number.'.pdf"',
        ]);
    }
    public function invoicePrint(Invoice $invoice) {
        return view('invoices.print', ['invoice' => $this->ownInvoice($invoice),
            'pdfUrl' => '/client/invoices/'.$invoice->id.'/pdf']);
    }
}
