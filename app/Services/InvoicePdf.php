<?php
namespace App\Services;
use App\Models\Invoice;

/** Dependency-free A4 invoice PDF (works on shared hosting, no composer package). */
class InvoicePdf {
    /** @var array<int, array<int, string>> drawing ops per page */
    private array $pages = [[]];
    private int $page = 0;
    private function esc(string $s): string {
        $s = preg_replace('/[^\x20-\x7E]/', '', $s) ?? '';
        return str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], trim($s));
    }
    private function text(float $x, float $y, string $s, float $size = 11, bool $bold = false, array $rgb = [0.07,0.14,0.11]): void {
        $this->pages[$this->page][] = sprintf('BT /%s %.1f Tf %.3f %.3f %.3f rg %.1f %.1f Td (%s) Tj ET',
            $bold ? 'F2' : 'F1', $size, $rgb[0], $rgb[1], $rgb[2], $x, $y, $this->esc($s));
    }
    private function textRight(float $xRight, float $y, string $s, float $size = 11, bool $bold = false, array $rgb = [0.07,0.14,0.11]): void {
        $w = strlen($this->esc($s)) * $size * ($bold ? 0.58 : 0.52);
        $this->text($xRight - $w, $y, $s, $size, $bold, $rgb);
    }
    private function rect(float $x, float $y, float $w, float $h, array $rgb): void {
        $this->pages[$this->page][] = sprintf('%.3f %.3f %.3f rg %.1f %.1f %.1f %.1f re f', $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h);
    }
    private function line(float $x1, float $y, float $x2): void {
        $this->pages[$this->page][] = sprintf('0.85 0.90 0.85 RG 1 w %.1f %.1f m %.1f %.1f l S', $x1, $y, $x2, $y);
    }
    private function money(int $n): string { return 'BDT ' . number_format($n); }
    /** Draw the embedded logo image (XObject /Im1) at x,y with size w x h. */
    private function logo(float $x, float $y, float $w, float $h): void {
        $this->pages[$this->page][] = sprintf('q %.1f 0 0 %.1f %.1f %.1f cm /Im1 Do Q', $w, $h, $x, $y);
    }
    /** Logo JPEG bytes + dimensions, or null when the asset is missing. */
    private function logoImage(): ?array {
        $path = public_path('images/logo-mark-pdf.jpg');
        if (!is_file($path)) return null;
        $size = @getimagesize($path);
        $bytes = @file_get_contents($path);
        if (!$size || $bytes === false) return null;
        return ['w' => $size[0], 'h' => $size[1], 'bytes' => $bytes];
    }

    public function render(Invoice $invoice): string {
        $this->pages = [[]]; $this->page = 0;
        $c = $invoice->client;
        $paid = $invoice->paidAmount();
        $due = max($invoice->total - $paid, 0);
        $shop = $this->esc($c->shop_name) ?: $c->domain;
        $owner = $this->esc($c->owner_name);
        $title = $this->esc($invoice->title) ?: 'ShayanPOS Software Invoice';
        $green=[0.04,0.24,0.18]; $lime=[0.72,0.90,0.18]; $white=[1,1,1]; $muted=[0.36,0.45,0.40]; $ink=[0.07,0.14,0.11];

        // Header band (logo mark left of the wordmark)
        $logo = $this->logoImage();
        $this->rect(0, 742, 595, 100, $green);
        $this->rect(0, 736, 595, 6, $lime);
        $hx = 42;
        if ($logo) { $this->logo(42, 764, 56, 56); $hx = 112; }
        $this->text($hx, 798, 'ShayanPOS', 27, true, $white);
        $this->text($hx, 776, 'Shop billing, stock and accounts - one software', 10.5, false, [0.85,0.96,0.89]);
        $this->text($hx, 758, config('shayanpos.contact_email') . '  |  shayanpos.com', 10.5, false, [0.85,0.96,0.89]);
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
                $iy -= 35;
                $this->rect(42, $iy - 6, 511, 35, [0.96,0.99,0.96]);
                $label = \App\Support\Billing::preset($it->code ?? '')['en'] ?? $title;
                if ($it->quantity > 1) $label .= ' x ' . $it->quantity;
                $this->text(56, $iy + 12, substr($label,0,58), 11.5, true, $ink);
                $this->textRight(539, $iy + 12, $this->money($it->amount), 11.5, true, $ink);
            }
            $iy -= 20;
            $this->text(56, $iy, 'License domain: ' . $c->domain, 10, false, $muted);
        } else {
            $this->rect(42, $top - 52, 511, 52, [0.96,0.99,0.96]);
            $this->text(56, $top - 30, $title, 12.5, true, $ink);
            $this->text(56, $top - 47, 'License domain: ' . $c->domain, 10, false, $muted);
            $this->textRight(539, $top - 32, $this->money($invoice->subtotal), 12.5, true, $ink);
            $iy = $top - 52;
        }

        // Totals
        $ty = $iy - 34;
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
            $this->text(330, $ty, 'Advance payable now', 11.5, true, $ink);
            $this->textRight(539, $ty, $this->money($invoice->advance_amount - $paid), 11.5, true, $ink); $ty -= 22;
        }
        if ($paid > 0) {
            $this->text(360, $ty, 'Paid', 11.5, false, $muted);
            $this->textRight(539, $ty, $this->money($paid), 11.5, true, $ink); $ty -= 22;
            $this->text(360, $ty, 'Due', 11.5, true, $ink);
            $this->textRight(539, $ty, $this->money($due), 11.5, true, $ink); $ty -= 22;
        }

        // Payment box + terms. If the item list is long, move this block to page 2
        // instead of overlapping the footer.
        $py = min($ty - 26, 335);
        if ($py - 64 < 215) {
            $this->page++;
            $this->pages[$this->page] = [];
            $this->rect(0, 792, 595, 50, $green);
            $this->rect(0, 786, 595, 6, $lime);
            $hx2 = 42;
            if ($logo) { $this->logo(42, 797, 40, 40); $hx2 = 92; }
            $this->text($hx2, 808, 'ShayanPOS', 18, true, $white);
            $this->textRight(553, 808, $invoice->number, 12, true, $lime);
            $py = 740;
        }
        $this->rect(42, $py - 64, 511, 80, [1,0.98,0.90]);
        $this->rect(42, $py + 10, 511, 6, [1,0.69,0.13]);
        $this->text(58, $py - 16, 'PAYMENT METHODS', 11, true, $green);
        $this->text(58, $py - 36, 'bKash / Nagad: 01306-968286    Rocket: 013069682865', 11.5, true, $ink);
        $this->text(58, $py - 54, 'BRAC Bank transfer also accepted. Mention invoice ' . $invoice->number . ' when paying.', 10, false, $muted);

        // Terms & conditions (dynamic: model, domain, support fee from config)
        $supportFee = (int) (config('shayanpos.products.' . $c->product . '.support_monthly') ?? 2000);
        $dueTxt = $invoice->due_date ? ' by ' . $invoice->due_date->format('d M Y') : '';
        $terms = [
            'This license is valid only for the domain ' . $c->domain . '. One license covers one domain; using it on another domain needs our written approval.',
        ];
        if ($c->billing_model === 'monthly') {
            $terms[] = 'Monthly plan: minimum term 3 months, full amount payable in advance' . $dueTxt . ', then by the 5th of each month. Yearly payment gets 2 months free.';
            $terms[] = 'After expiry: 7-day grace period, then read-only mode; your data is never deleted. Monthly-plan hosting must be from Faridpur Web Host; domain is separate and stays in your name.';
        } else {
            $terms[] = 'One-time plan: 50% advance to start the work' . $dueTxt . ', remaining 50% payable after installation is complete.';
            $terms[] = 'Domain and hosting charges are separate and not included in this invoice unless listed above. The quality of hosting bought elsewhere is not the responsibility of ShayanPOS.';
        }
        $terms[] = 'Support is free for one month after installation. After that, support is ' . $this->money($supportFee) . ' per month if you continue it.';
        $terms[] = 'If the software does not work within 7 days of installation and we cannot fix it, full refund (domain/hosting costs non-refundable). Full terms: shayanpos.com/terms';

        $yy = $py - 86;
        $this->text(42, $yy, 'TERMS & CONDITIONS', 10.5, true, $green); $yy -= 16;
        foreach ($terms as $i => $term) {
            $lines = explode("\n", wordwrap($term, 108, "\n", true));
            foreach ($lines as $j => $ln) {
                $this->text($j === 0 ? 42 : 58, $yy, ($j === 0 ? ($i + 1) . '. ' : '') . $ln, 9, false, $muted);
                $yy -= 11;
            }
        }

        $this->text(42, $yy - 8, 'Thank you for choosing ShayanPOS.', 12, true, $green);
        $this->text(42, $yy - 26, 'Support: ' . config('shayanpos.contact_email') . '  |  WhatsApp: +' . config('shayanpos.whatsapp'), 10.5, false, $muted);

        // Footer on every page, with real page numbers
        $totalPages = count($this->pages);
        foreach (array_keys($this->pages) as $pg) {
            $this->page = $pg;
            $this->line(42, 56, 553);
            $this->text(42, 40, 'ShayanPOS - shayanpos.com', 9.5, false, $muted);
            $this->textRight(553, 40, 'Page ' . ($pg + 1) . ' of ' . $totalPages, 9.5, false, $muted);
        }

        // Build objects: 1 catalog, 2 pages, then page/content pairs, then 2 fonts, then logo image
        $font1 = 3 + $totalPages * 2;
        $font2 = $font1 + 1;
        $imgObj = $font2 + 1;
        $xobject = $logo ? ' /XObject << /Im1 ' . $imgObj . ' 0 R >>' : '';
        $kids = [];
        for ($i = 0; $i < $totalPages; $i++) $kids[] = (3 + $i * 2) . ' 0 R';
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $totalPages . ' >>',
        ];
        foreach ($this->pages as $ops) {
            $stream = implode("\n", $ops);
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents ' . (count($objects) + 2) . ' 0 R /Resources << /Font << /F1 ' . $font1 . ' 0 R /F2 ' . $font2 . ' 0 R >>' . $xobject . ' >> >>';
            $objects[] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
        }
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        if ($logo) {
            $objects[] = '<< /Type /XObject /Subtype /Image /Width ' . $logo['w'] . ' /Height ' . $logo['h']
                . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($logo['bytes'])
                . " >>\nstream\n" . $logo['bytes'] . "\nendstream";
        }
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
