<?php
namespace App\Http\Controllers;
use App\Models\{Client, Invoice, SupportTicket}; use Illuminate\Http\Request; use App\Services\InvoicePdf;
class ClientController extends Controller {
    private function client(): ?Client { return Client::where('user_id', auth()->id())->first(); }
    public function dashboard() {
        $client = $this->client();
        return view('client.dashboard', ['client' => $client,
            'licenses' => $client?->licenses()->latest()->get() ?? collect(),
            'invoices' => $client?->invoices()->latest()->get() ?? collect()]);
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
    public function storeTicket(Request $request) {
        $data = $request->validate(['subject'=>'required|string|max:200','message'=>'required|string|max:5000']);
        SupportTicket::create($data + ['client_id'=>$this->client()?->id,'user_id'=>auth()->id()]);
        return back()->with('success','সাপোর্ট টিকিট পাঠানো হয়েছে।');
    }
}
