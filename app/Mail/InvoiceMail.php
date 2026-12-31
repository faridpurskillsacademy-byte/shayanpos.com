<?php
namespace App\Mail;
use App\Models\Invoice;
use App\Services\InvoicePdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Attachment, Content, Envelope};
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable {
    use Queueable, SerializesModels;
    public function __construct(public Invoice $invoice) {}
    public function envelope(): Envelope {
        return new Envelope(subject: 'ShayanPOS ইনভয়েস '.$this->invoice->number.' — মোট ৳'.number_format($this->invoice->total));
    }
    public function content(): Content {
        $this->invoice->loadMissing(['client','items']);
        return new Content(view: 'emails.invoice', with: ['invoice' => $this->invoice]);
    }
    public function attachments(): array {
        $this->invoice->loadMissing(['client','items']);
        return [Attachment::fromData(fn () => app(InvoicePdf::class)->render($this->invoice), $this->invoice->number.'.pdf')
            ->withMime('application/pdf')];
    }
}
