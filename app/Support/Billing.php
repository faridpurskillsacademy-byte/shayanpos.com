<?php
namespace App\Support;
use App\Models\{Client, Invoice};
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Dynamic bill builder: preset line items from config pricing, no hand-typing amounts. */
class Billing {
    /** Live server-e migrate na choleo bill system jeno kaj kore. */
    public static function ensureSchema(): void {
        try {
            if (!Schema::hasTable('invoice_items')) Schema::create('invoice_items', function (Blueprint $t) {
                $t->id(); $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
                $t->string('code')->nullable(); $t->string('description');
                $t->unsignedInteger('quantity')->default(1); $t->unsignedInteger('unit_price')->default(0);
                $t->unsignedInteger('amount')->default(0); $t->timestamps();
            });
            if (!Schema::hasColumn('leads','client_id')) Schema::table('leads', fn (Blueprint $t) => $t->unsignedBigInteger('client_id')->nullable()->index());
            if (!Schema::hasColumn('invoices','advance_amount')) Schema::table('invoices', function (Blueprint $t) {
                $t->unsignedInteger('advance_amount')->default(0); $t->text('notes')->nullable();
            });
        } catch (\Throwable $e) { /* migration file-o ache */ }
    }

    /** All preset bill items with prices straight from config/shayanpos.php. */
    public static function presets(): array {
        $p = config('shayanpos.products'); $o = config('shayanpos.extra_outlet');
        $mk = fn ($code,$label,$en,$price) => compact('code','label','en','price');
        return [
            $mk('pos_lifetime','ShayanPOS এককালীন লাইসেন্স','ShayanPOS lifetime license',$p['pos']['lifetime_price']),
            $mk('pos_website_lifetime','ShayanPOS + ওয়েবসাইট এককালীন লাইসেন্স','ShayanPOS + Website lifetime license',$p['pos_website']['lifetime_price']),
            $mk('setup_pos','সেটআপ ফি — POS (ওয়ান-টাইম)','Setup fee - POS (one-time)',$p['pos']['setup_fee']),
            $mk('setup_pos_website','সেটআপ ফি — POS + ওয়েবসাইট (ওয়ান-টাইম)','Setup fee - POS + Website (one-time)',$p['pos_website']['setup_fee']),
            $mk('monthly_pos','মাসিক ফি — POS (প্রতি মাস)','Monthly fee - POS (per month)',$p['pos']['monthly_price']),
            $mk('monthly_pos_website','মাসিক ফি — POS + ওয়েবসাইট (প্রতি মাস)','Monthly fee - POS + Website (per month)',$p['pos_website']['monthly_price']),
            $mk('support_pos','সাপোর্ট ফি — POS (প্রতি মাস)','Support fee - POS (per month)',$p['pos']['support_monthly']),
            $mk('support_pos_website','সাপোর্ট ফি — POS + ওয়েবসাইট (প্রতি মাস)','Support fee - POS + Website (per month)',$p['pos_website']['support_monthly']),
            $mk('outlet_lifetime','অতিরিক্ত আউটলেট (এককালীন)','Extra outlet (one-time)',$o['lifetime_price']),
            $mk('outlet_monthly','অতিরিক্ত আউটলেট (প্রতি মাস)','Extra outlet (per month)',$o['monthly_price']),
            $mk('hosting','হোস্টিং (Faridpur Web Host)','Hosting (Faridpur Web Host)',0),
            $mk('domain','ডোমেইন','Domain',0),
            $mk('custom','অন্যান্য / কাস্টম','Custom item',0),
        ];
    }
    public static function preset(string $code): ?array {
        foreach (self::presets() as $x) if ($x['code'] === $code) return $x;
        return null;
    }

    /**
     * Default bill lines for a package — admin sudhu template click korbe.
     * monthly: setup + months (12 mashe 2 mash free, tai 10 masher taka), minimum 3 mash.
     */
    public static function defaultItems(string $product, string $model, int $months = 3, int $extraOutlets = 0): array {
        $p = config('shayanpos.products.'.$product); $o = config('shayanpos.extra_outlet');
        $name = $p['name'];
        if ($model === 'monthly') {
            $months = max(3, $months);
            $paid = $months >= 12 ? $months - (int) config('shayanpos.billing.yearly_free_months',2) : $months;
            $items = [
                ['code'=>'setup_'.$product,'description'=>'সেটআপ ফি — '.$name.' (ওয়ান-টাইম)','quantity'=>1,'unit_price'=>$p['setup_fee']],
                ['code'=>'monthly_'.$product,
                 'description'=>'মাসিক ফি — '.$name.' ('.$months.' মাস'.($paid<$months ? ', '.($months-$paid).' মাস ফ্রি' : '').')',
                 'quantity'=>$paid,'unit_price'=>$p['monthly_price']],
            ];
            if ($extraOutlets > 0) $items[] = ['code'=>'outlet_monthly',
                'description'=>'অতিরিক্ত আউটলেট ('.$extraOutlets.'টি × '.$paid.' মাস)','quantity'=>$extraOutlets*$paid,'unit_price'=>$o['monthly_price']];
            return $items;
        }
        $items = [['code'=>$product.'_lifetime','description'=>$name.' এককালীন লাইসেন্স (এক মাস ফ্রি সাপোর্টসহ)','quantity'=>1,'unit_price'=>$p['lifetime_price']]];
        if ($extraOutlets > 0) $items[] = ['code'=>'outlet_lifetime','description'=>'অতিরিক্ত আউটলেট','quantity'=>$extraOutlets,'unit_price'=>$o['lifetime_price']];
        return $items;
    }

    public static function titleFor(string $product, string $model): string {
        $name = config('shayanpos.products.'.$product.'.name','ShayanPOS');
        return $name.' — '.($model === 'monthly' ? 'মাসিক প্যাকেজ' : 'এককালীন প্যাকেজ');
    }
    /** Ek-kalin-e 50% advance, masik-e full advance. */
    public static function advancePercent(string $model): int { return $model === 'monthly' ? 100 : 50; }

    /** Create invoice + items from builder rows. Returns invoice. */
    public static function createInvoice(Client $client, array $rows, array $opts = []): Invoice {
        self::ensureSchema();
        $items = collect($rows)->map(function ($r) {
            $qty = max(1,(int)($r['quantity'] ?? 1)); $unit = max(0,(int)($r['unit_price'] ?? 0));
            return ['code'=>$r['code'] ?? 'custom','description'=>trim($r['description'] ?? '') ?: 'ShayanPOS',
                'quantity'=>$qty,'unit_price'=>$unit,'amount'=>$qty*$unit];
        })->filter(fn ($i) => $i['amount'] > 0 || $i['description'] !== '')->values();
        abort_if($items->isEmpty() || $items->sum('amount') <= 0, 422, 'বিলে অন্তত একটি আইটেম ও পরিমাণ দিন।');
        $subtotal = (int) $items->sum('amount');
        $discount = 0;
        if (!empty($opts['discount_type']) && !empty($opts['discount_value'])) {
            abort_if(empty($opts['discount_reason']), 422, 'ডিসকাউন্টের কারণ লিখতে হবে।');
            $discount = $opts['discount_type'] === 'percent'
                ? intdiv($subtotal * min((int)$opts['discount_value'],100), 100)
                : min((int)$opts['discount_value'], $subtotal);
        }
        $total = $subtotal - $discount;
        $advance = isset($opts['advance_percent'])
            ? intdiv($total * max(0,min(100,(int)$opts['advance_percent'])), 100)
            : $total;
        $invoice = Invoice::create([
            'client_id'=>$client->id,
            'number'=>'SHP-INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'title'=>$opts['title'] ?? self::titleFor($client->product,$client->billing_model),
            'subtotal'=>$subtotal,'discount_type'=>$opts['discount_type'] ?? null,
            'discount_value'=>(int)($opts['discount_value'] ?? 0),'discount_amount'=>$discount,
            'discount_reason'=>$opts['discount_reason'] ?? null,'total'=>$total,
            'advance_amount'=>$advance,'notes'=>$opts['notes'] ?? null,
            'due_date'=>$opts['due_date'] ?? now()->addDays($client->billing_model==='monthly' ? 0 : 7)->toDateString(),
            'status'=>'unpaid',
        ]);
        foreach ($items as $i) $invoice->items()->create($i);
        return $invoice->load('items','client');
    }
}
