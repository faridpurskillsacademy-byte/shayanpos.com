<?php
namespace App\Http\Controllers;
use App\Models\{Client, Invoice, Lead, License, Payment, SupportTicket};
use Illuminate\Http\Request; use Illuminate\Support\Str; use App\Services\InvoicePdf; use App\Support\SiteSettings;
class AdminController extends Controller {
    public function dashboard() {
        return view('admin.dashboard', [
            'clients' => Client::count(), 'activeClients' => Client::where('status','active')->count(),
            'licenses' => License::where('status','active')->count(),
            'dueInvoices' => Invoice::whereIn('status',['unpaid','partial'])->count(),
            'dueAmount' => Invoice::whereIn('status',['unpaid','partial'])->sum('total'),
            'newLeads' => Lead::where('status','new')->count(),
            'openTickets' => SupportTicket::where('status','open')->count(),
            'recentClients' => Client::latest()->take(10)->get(),
            'expiring' => License::whereNotNull('expires_at')->where('expires_at','<=',now()->addDays(14))->orderBy('expires_at')->take(10)->get(),
        ]);
    }
    public function clients() { return view('admin.clients', ['clients' => Client::latest()->paginate(25)]); }
    public function storeClient(Request $request) {
        $data = $request->validate([
            'shop_name'=>'required|string|max:150','owner_name'=>'required|string|max:100',
            'email'=>'nullable|email','phone'=>'required|string|max:20',
            'domain'=>'required|string|max:150|unique:clients,domain',
            'product'=>'required|in:pos,pos_website','billing_model'=>'required|in:lifetime,monthly',
            'status'=>'required|in:active,pending,suspended,cancelled','hosting_provider'=>'nullable|string|max:100',
        ]);
        $data['domain'] = strtolower(preg_replace('#^https?://|/.*$#','',trim($data['domain'])));
        Client::create($data);
        return back()->with('success','ক্লায়েন্ট যোগ হয়েছে।');
    }
    public function licenses() {
        return view('admin.licenses', ['licenses' => License::with('client')->latest()->paginate(25),
            'clients' => Client::orderBy('shop_name')->get(), 'newKey' => session('newKey')]);
    }
    public function storeLicense(Request $request) {
        $data = $request->validate([
            'client_id'=>'required|exists:clients,id','outlet_limit'=>'required|integer|min:1|max:100',
            'expires_at'=>'nullable|date',
        ]);
        $client = Client::findOrFail($data['client_id']);
        $key = License::generateKey();
        License::create([
            'client_id'=>$client->id,'key_prefix'=>substr($key,0,8),'key_hash'=>License::hashKey($key),
            'domain'=>$client->domain,'product'=>$client->product,'type'=>$client->billing_model,
            'outlet_limit'=>$data['outlet_limit'],'status'=>'active','starts_at'=>now()->toDateString(),
            'expires_at'=>$client->billing_model==='monthly' ? $data['expires_at'] : null,
        ]);
        return back()->with('success','লাইসেন্স তৈরি হয়েছে। কীটি এখনই ক্লায়েন্টকে দিন, পরে আর দেখা যাবে না।')->with('newKey',$key);
    }
    public function invoices() {
        return view('admin.invoices', ['invoices' => Invoice::with('client')->latest()->paginate(25),
            'clients' => Client::orderBy('shop_name')->get()]);
    }
    public function storeInvoice(Request $request) {
        $data = $request->validate([
            'client_id'=>'required|exists:clients,id','title'=>'required|string|max:200',
            'subtotal'=>'required|integer|min:0','discount_type'=>'nullable|in:percent,fixed',
            'discount_value'=>'nullable|integer|min:0','discount_reason'=>'nullable|string|max:200',
            'due_date'=>'nullable|date',
        ]);
        $discount = 0;
        if (!empty($data['discount_type']) && !empty($data['discount_value'])) {
            abort_if(empty($data['discount_reason']), 422, 'ডিসকাউন্টের কারণ লিখতে হবে।');
            $discount = $data['discount_type']==='percent'
                ? intdiv($data['subtotal'] * min($data['discount_value'],100), 100)
                : min($data['discount_value'], $data['subtotal']);
        }
        Invoice::create($data + [
            'number'=>'SHP-INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'discount_amount'=>$discount,'total'=>$data['subtotal']-$discount,'status'=>'unpaid',
        ]);
        return back()->with('success','ইনভয়েস তৈরি হয়েছে।');
    }
    public function invoicePdf(Invoice $invoice, InvoicePdf $pdf) {
        $invoice->load('client');
        return response($pdf->render($invoice), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$invoice->number.'.pdf"',
        ]);
    }
    public function invoicePrint(Invoice $invoice) {
        $invoice->load('client');
        return view('invoices.print', ['invoice' => $invoice, 'pdfUrl' => '/admin/invoices/'.$invoice->id.'/pdf']);
    }
    public function leads() { return view('admin.leads', ['leads' => Lead::latest()->paginate(25)]); }
    public function settings() { return view('admin.settings', ['settings' => SiteSettings::all()]); }
    public function updateSettings(Request $request) {
        $data = $request->validate([
            'seo_title' => 'required|string|max:180',
            'seo_description' => 'required|string|max:320',
            'seo_keywords' => 'nullable|string|max:500',
            'canonical_base' => 'required|url|max:200',
            'og_title' => 'nullable|string|max:180',
            'og_description' => 'nullable|string|max:320',
            'og_image' => 'nullable|url|max:500',
            'google_verification' => 'nullable|string|max:200',
            'bing_verification' => 'nullable|string|max:200',
            'ga4_id' => ['nullable','string','max:30','regex:/^G-[A-Z0-9-]+$/i'],
            'gtm_id' => ['nullable','string','max:30','regex:/^GTM-[A-Z0-9]+$/i'],
            'meta_pixel_id' => ['nullable','string','max:30','regex:/^[0-9]+$/'],
            'tiktok_pixel_id' => ['nullable','string','max:50','regex:/^[A-Z0-9]+$/i'],
            'clarity_id' => ['nullable','string','max:50','regex:/^[A-Z0-9]+$/i'],
            'custom_head_script' => 'nullable|string|max:20000',
            'custom_body_script' => 'nullable|string|max:20000',
        ], [
            'ga4_id.regex' => 'GA4 ID ঠিক ফরম্যাটে দিন, যেমন G-XXXXXXXXXX',
            'gtm_id.regex' => 'GTM ID ঠিক ফরম্যাটে দিন, যেমন GTM-XXXXXXX',
            'meta_pixel_id.regex' => 'Meta Pixel ID শুধু সংখ্যা হবে।',
        ]);
        $data['canonical_base'] = rtrim($data['canonical_base'], '/');
        $data['robots_index'] = $request->boolean('robots_index') ? '1' : '0';
        SiteSettings::save($data);
        return back()->with('success', 'SEO ও Tracking সেটিংস সেভ হয়েছে। ওয়েবসাইটে সাথে সাথে চালু।');
    }

    public function reports(Request $request) {
        [$from, $to] = $this->reportRange($request);
        $paid = Payment::where('status','verified')->whereBetween('paid_at', [$from, $to]);
        $invoices = Invoice::whereBetween('created_at', [$from, $to]);
        $months = collect(range(5,0))->map(function ($i) {
            $m = now()->subMonths($i);
            return ['label' => $m->format('M Y'),
                'amount' => (int) Payment::where('status','verified')
                    ->whereYear('paid_at',$m->year)->whereMonth('paid_at',$m->month)->sum('amount')];
        });
        return view('admin.reports', [
            'from' => $from->toDateString(), 'to' => $to->toDateString(),
            'income' => (int) (clone $paid)->sum('amount'),
            'paymentCount' => (clone $paid)->count(),
            'invoiceTotal' => (int) (clone $invoices)->sum('total'),
            'invoiceCount' => (clone $invoices)->count(),
            'dueAmount' => (int) Invoice::whereIn('status',['unpaid','partial'])->sum('total'),
            'dueCount' => Invoice::whereIn('status',['unpaid','partial'])->count(),
            'newClients' => Client::whereBetween('created_at', [$from, $to])->count(),
            'totalClients' => Client::count(),
            'activeClients' => Client::where('status','active')->count(),
            'newLeads' => Lead::whereBetween('created_at', [$from, $to])->count(),
            'activeLicenses' => License::where('status','active')->count(),
            'expiringSoon' => License::whereNotNull('expires_at')->whereBetween('expires_at',[now(),now()->addDays(30)])->count(),
            'openTickets' => SupportTicket::where('status','open')->count(),
            'months' => $months, 'maxMonth' => max(1, $months->max('amount')),
            'byProduct' => Client::selectRaw('product, count(*) c')->groupBy('product')->pluck('c','product'),
            'byModel' => Client::selectRaw('billing_model, count(*) c')->groupBy('billing_model')->pluck('c','billing_model'),
            'leadStatus' => Lead::selectRaw('status, count(*) c')->groupBy('status')->pluck('c','status'),
            'invoiceStatus' => Invoice::selectRaw('status, count(*) c, coalesce(sum(total),0) t')->groupBy('status')->get()->keyBy('status'),
            'recentPayments' => Payment::with('invoice.client')->where('status','verified')->latest('paid_at')->take(10)->get(),
            'dueInvoices' => Invoice::with('client')->whereIn('status',['unpaid','partial'])->orderBy('due_date')->take(10)->get(),
            'expiring' => License::with('client')->whereNotNull('expires_at')->where('expires_at','<=',now()->addDays(30))->orderBy('expires_at')->take(10)->get(),
        ]);
    }
    public function reportsExport(Request $request) {
        [$from, $to] = $this->reportRange($request);
        $rows = [['Section','Item','Value'],
            ['Range','From',$from->toDateString()],['Range','To',$to->toDateString()],
            ['Income','Verified payments (BDT)',(int)Payment::where('status','verified')->whereBetween('paid_at',[$from,$to])->sum('amount')],
            ['Income','Payment count',Payment::where('status','verified')->whereBetween('paid_at',[$from,$to])->count()],
            ['Invoice','Invoice total (BDT)',(int)Invoice::whereBetween('created_at',[$from,$to])->sum('total')],
            ['Invoice','Due amount (BDT)',(int)Invoice::whereIn('status',['unpaid','partial'])->sum('total')],
            ['Client','New clients',Client::whereBetween('created_at',[$from,$to])->count()],
            ['Client','Total clients',Client::count()],
            ['Lead','New leads',Lead::whereBetween('created_at',[$from,$to])->count()],
            ['License','Active licenses',License::where('status','active')->count()],
            ['Support','Open tickets',SupportTicket::where('status','open')->count()]];
        $csv = collect($rows)->map(fn($r)=>collect($r)->map(fn($c)=>'"'.str_replace('"','""',$c).'"')->implode(','))->implode("\n");
        return response($csv, 200, ['Content-Type'=>'text/csv; charset=UTF-8',
            'Content-Disposition'=>'attachment; filename="shayanpos-report-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv"']);
    }
    private function reportRange(Request $request): array {
        $preset = $request->query('preset','month');
        $to = now()->endOfDay();
        $from = match($preset) {
            'today' => now()->startOfDay(),
            'week' => now()->subDays(6)->startOfDay(),
            'year' => now()->startOfYear(),
            'all' => now()->subYears(10)->startOfDay(),
            'custom' => $request->query('from') ? \Illuminate\Support\Carbon::parse($request->query('from'))->startOfDay() : now()->startOfMonth(),
            default => now()->startOfMonth(),
        };
        if ($preset === 'custom' && $request->query('to')) $to = \Illuminate\Support\Carbon::parse($request->query('to'))->endOfDay();
        if ($from->gt($to)) [$from,$to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        return [$from, $to];
    }
}
