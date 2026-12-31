<?php
namespace App\Services;
use App\Models\Invoice;

/** Dependency-free A4 invoice PDF (works on shared hosting, no composer package). */
class InvoicePdf {
    private array $ops = [];
    private function esc(string $s): string {
        $s = preg_replace('/[^\x20-\x7E]/', '', $s) ?? '';
        return str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], trim($s));
    }
    private function text(float $x, float $y, string $s, float $size = 11, bool $bold = false, array $rgb = [0.07,0.14,0.11]): void {
        $this->ops[] = sprintf('BT /%s %.1f Tf %.3f %.3f %.3f rg %.1f %.1f Td (%s) Tj ET',
            $bold ? 'F2' : 'F1', $size, $rgb[0], $rgb[1], $rgb[2], $x, $y, $this->esc($s));
    }
    private function textRight(float $xRight, float $y, string $s, float $size = 11, bool $bold = false, array $rgb = [0.07,0.14,0.11]): void {
        $w = strlen($this->esc($s)) * $size * ($bold ? 0.58 : 0.52);
        $this->text($xRight - $w, $y, $s, $size, $bold, $rgb);
    }
    private function rect(float $x, float $y, float $w, float $h, array $rgb): void {
        $this->ops[] = sprintf('%.3f %.3f %.3f rg %.1f %.1f %.1f %.1f re f', $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h);
    }
    private function line(float $x1, float $y, float $x2): void {
        $this->ops[] = sprintf('0.85 0.90 0.85 RG 1 w %.1f %.1f m %.1f %.1f l S', $x1, $y, $x2, $y);
    }
    private function money(int $n): string { return 'BDT ' . number_format($n); }

    public function render(Invoice $invoice): string {
        $c = $invoice->client;
        $paid = $invoice->paidAmount();
        $due = max($invoice->total - $paid, 0);
        $shop = $this->esc($c->shop_name) ?: $c->domain;
        $owner = $this->esc($c->owner_name);
        $title = $this->esc($invoice->title) ?: 'ShayanPOS Software Invoice';
        $green=[0.04,0.24,0.18]; $lime=[0.72,0.90,0.18]; $white=[1,1,1]; $muted=[0.36,0.45,0.40]; $ink=[0.07,0.14,0.11];

        // Header band
        $this->rect(0, 742, 595, 100, $green);
        $this->rect(0, 736, 595, 6, $lime);
        $this->text(42, 798, 'ShayanPOS', 27, true, $white);
        $this->text(42, 776, 'Shop billing, stock and accounts - one software', 10.5, false, [0.85,0.96,0.89]);
        $this->text(42, 758, config('shayanpos.contact_email') . '  |  shayanpos.com', 10.5, false, [0.85,0.96,0.89]);
        $this->textRight(553, 798, 'INVOICE', 27, true, $lime);
        $this->textRight(553, 776, $invoice->number, 12, true, $white);
        $this->textRight(553, 758, 'Status: ' . strtoupper($invoice->status), 10.5, false, [0.85,0.96,0.89]);

        // Bill to / dates
        $this->text(42, 706, 'BILL TO', 10, true, $muted);
        $this->text(42, 686, $shop, 16, true, $ink);
        $y = 666;
        if ($owner) { $this->text(42, $y, $owner, 11, false, $muted); $y -= 17; }
        $this->text(42, $y, $c->domain, 11, false, $muted); $y -= 17;
        if ($c->phone) { $this->text(42, $y, $c->phone, 11, false, $muted); $y -= 17; }
        if ($c->email) { $this->text(42, $y, $c->email, 11, false, $muted); }

        $this->textRight(553, 706, 'INVOICE DATE', 10, true, $muted);
        $this->textRight(553, 688, $invoice->created_at->format('d M Y'), 12, true, $ink);
        $this->textRight(553, 664, 'DUE DATE', 10, true, $muted);
        $this->textRight(553, 646, $invoice->due_date?->format('d M Y') ?? '-', 12, true, $ink);
        $this->textRight(553, 622, 'PRODUCT', 10, true, $muted);
        $this->textRight(553, 604, ($c->product === 'pos_website' ? 'POS + Website' : 'POS') . ' / ' . ucfirst($c->billing_model), 12, true, $ink);

        // Items table
        $top = 560;
        $this->rect(42, $top, 511, 34, $green);
        $this->text(56, $top + 12, 'DESCRIPTION', 10.5, true, $white);
        $this->textRight(539, $top + 12, 'AMOUNT', 10.5, true, $white);
        $items = $invoice->relationLoaded('items') ? $invoice->items : collect();
        $iy = $top;
        if ($items->count()) {
            foreach ($items as $it) {
                $iy -= 40;
                $this->rect(42, $iy - 6, 511, 40, [0.96,0.99,0.96]);
                $label = \App\Support\Billing::preset($it->code ?? '')['en'] ?? $title;
                if ($it->quantity > 1) $label .= ' x ' . $it->quantity;
                $this->text(56, $iy + 12, substr($label,0,58), 11.5, true, $ink);
                $this->textRight(539, $iy + 12, $this->money($it->amount), 11.5, true, $ink);
            }
            $iy -= 24;
            $this->text(56, $iy, 'License domain: ' . $c->domain, 10, false, $muted);
        } else {
            $this->rect(42, $top - 52, 511, 52, [0.96,0.99,0.96]);
            $this->text(56, $top - 30, $title, 12.5, true, $ink);
            $this->text(56, $top - 47, 'License domain: ' . $c->domain, 10, false, $muted);
            $this->textRight(539, $top - 32, $this->money($invoice->subtotal), 12.5, true, $ink);
            $iy = $top - 52;
        }

        // Totals
        $ty = $iy - 40;
        $rows = [['Subtotal', $invoice->subtotal]];
        if ($invoice->discount_amount > 0) {
            $label = 'Discount' . ($invoice->discount_reason && $this->esc($invoice->discount_reason) ? ' (' . $this->esc($invoice->discount_reason) . ')' : '');
            $rows[] = [$label, -$invoice->discount_amount];
        }
        foreach ($rows as [$label, $amount]) {
            $this->text(360, $ty, $label, 11.5, false, $muted);
            $this->textRight(539, $ty, ($amount < 0 ? '- ' : '') . $this->money(abs($amount)), 11.5, false, $ink);
            $ty -= 22;
        }
        $this->line(360, $ty + 8, 553); $ty -= 12;
        $this->rect(348, $ty - 12, 205, 40, $green);
        $this->text(362, $ty, 'TOTAL', 13, true, $white);
        $this->textRight(539, $ty, $this->money($invoice->total), 14, true, $lime);
        $ty -= 44;
        if (($invoice->advance_amount ?? 0) > 0 && $invoice->advance_amount < $invoice->total && $paid < $invoice->advance_amount) {
            $this->text(360, $ty, 'Advance payable now', 11.5, true, $ink);
            $this->textRight(539, $ty, $this->money($invoice->advance_amount - $paid), 11.5, true, $ink); $ty -= 22;
        }
        if ($paid > 0) {
            $this->text(360, $ty, 'Paid', 11.5, false, $muted);
            $this->textRight(539, $ty, $this->money($paid), 11.5, true, $ink); $ty -= 22;
            $this->text(360, $ty, 'Due', 11.5, true, $ink);
            $this->textRight(539, $ty, $this->money($due), 11.5, true, $ink); $ty -= 22;
        }

        // Payment box
        $py = min($ty - 26, 300);
        $this->rect(42, $py - 96, 511, 112, [1,0.98,0.90]);
        $this->rect(42, $py + 10, 511, 6, [1,0.69,0.13]);
        $this->text(58, $py - 18, 'PAYMENT METHODS', 11, true, $green);
        $this->text(58, $py - 40, 'bKash / Nagad: 01306-968286    Rocket: 013069682865', 11.5, true, $ink);
        $this->text(58, $py - 60, 'BRAC Bank transfer also accepted - ask us for account details.', 10.5, false, $muted);
        $this->text(58, $py - 80, 'Please mention invoice number ' . $invoice->number . ' when paying.', 10.5, false, $muted);

        $this->text(42, 92, 'Thank you for choosing ShayanPOS.', 12, true, $green);
        $this->text(42, 74, 'Support: ' . config('shayanpos.contact_email') . '  |  WhatsApp: +' . config('shayanpos.whatsapp'), 10.5, false, $muted);
        $this->line(42, 56, 553);
        $this->text(42, 40, 'ShayanPOS - shayanpos.com', 9.5, false, $muted);
        $this->textRight(553, 40, 'Page 1 of 1', 9.5, false, $muted);

        $stream = implode("\n", $this->ops);
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];
        $pdf = "%PDF-1.4\n"; $offsets = [];
        foreach ($objects as $i => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $o) $pdf .= sprintf("%010d 00000 n \n", $o);
        $pdf .= 'trailer << /Size ' . (count($objects) + 1) . ' /Root 1 0 R >>' . "\nstartxref\n" . $xref . "\n%%EOF";
        return $pdf;
    }
}
