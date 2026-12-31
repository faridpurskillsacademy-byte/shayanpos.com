<?php
namespace App\Http\Controllers;
use App\Models\{Client, Invoice, Lead, License, Payment, SupportTicket, User};
use Illuminate\Http\Request; use Illuminate\Support\Str; use App\Services\InvoicePdf; use App\Support\{Billing, SiteSettings};
use Illuminate\Support\Facades\{DB, Log, Mail};
use App\Mail\{ClientLoginMail, InvoiceMail};
class AdminController extends Controller {
    public function dashboard() {
        return view('admin.dashboard', [
            'clients' => Client::count(), 'activeClients' => Client::where('status','active')->count(),
            'licenses' => License::where('status','active')->count(),
            'dueInvoices' => Invoice::whereIn('status',['unpaid','partial'])->count(),
            'dueAmount' => Invoice::whereIn('status',['unpaid','partial'])->sum('total'),
            'newLeads' => Lead::where('status','new')->count(),
            'openTickets' => SupportTicket::where('status','open')->count(),
            'recentClients' => Client::withCount(['licenses','invoices'])->latest()->take(10)->get(),
            'expiring' => License::whereNotNull('expires_at')->where('expires_at','<=',now()->addDays(14))->orderBy('expires_at')->take(10)->get(),
        ]);
    }
    public function clients() { return view('admin.clients', ['clients' => Client::withCount(['licenses','invoices'])->latest()->paginate(25)]); }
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
        License::ensureSchema();
        return view('admin.licenses', ['licenses' => License::with('client')->latest()->paginate(25),
            'clients' => Client::orderBy('shop_name')->get(), 'newKey' => session('newKey')]);
    }
    public function storeLicense(Request $request) {
        $data = $request->validate([
            'client_id'=>'required|exists:clients,id','outlet_limit'=>'required|integer|min:1|max:100',
            'expires_at'=>'nullable|date',
        ]);
        $client = Client::findOrFail($data['client_id']);
        [, $key] = License::issue([
            'client_id'=>$client->id,'domain'=>$client->domain,'product'=>$client->product,
            'type'=>$client->billing_model,'outlet_limit'=>$data['outlet_limit'],
            'starts_at'=>now()->toDateString(),
            'expires_at'=>$client->billing_model==='monthly' ? $data['expires_at'] : null,
        ]);
        return back()->with('success','লাইসেন্স তৈরি হয়েছে। কীটি এই লাইসেন্স পেজ থেকেই পরে আবার দেখা ও কপি করা যাবে।')->with('newKey',$key);
    }
    public function regenerateLicense(License $license) {
        $key = $license->regenerate();
        return back()->with('success','নতুন লাইসেন্স কী তৈরি হয়েছে — পুরোনো কী এখন থেকে আর কাজ করবে না। নতুন কী ক্লায়েন্টকে দিন।')
            ->with('newKey',$key);
    }
    public function revokeLicense(License $license) {
        $license->revoke();
        return back()->with('success','লাইসেন্স বাতিল (revoke) করা হয়েছে — এই কী দিয়ে আর সফটওয়্যার চলবে না। দরকার হলে Regenerate করে নতুন কী চালু করুন।');
    }
    public function invoices(Request $request) {
        Billing::ensureSchema();
        return view('admin.invoices', ['invoices' => Invoice::with(['client','items','payments'])->latest()->paginate(25),
            'clients' => Client::orderBy('shop_name')->get(),
            'presets' => Billing::presets(), 'products' => config('shayanpos.products'),
            'preselect' => (int) $request->query('client_id', 0)]);
    }
    public function storeInvoice(Request $request) {
        $data = $request->validate([
            'client_id'=>'required|exists:clients,id','title'=>'nullable|string|max:200',
            'items'=>'nullable|array|min:1','items.*.code'=>'nullable|string|max:50',
            'items.*.description'=>'required|string|max:200','items.*.quantity'=>'required|integer|min:1|max:1000',
            'items.*.unit_price'=>'required|integer|min:0',
            'subtotal'=>'nullable|integer|min:0','discount_type'=>'nullable|in:percent,fixed',
            'discount_value'=>'nullable|integer|min:0','discount_reason'=>'nullable|string|max:200',
            'advance_percent'=>'nullable|integer|min:0|max:100','notes'=>'nullable|string|max:500',
            'due_date'=>'nullable|date',
        ]);
        $client = Client::findOrFail($data['client_id']);
        $rows = $data['items'] ?? [['code'=>'custom','description'=>$data['title'] ?? 'ShayanPOS','quantity'=>1,'unit_price'=>$data['subtotal'] ?? 0]];
        $invoice = Billing::createInvoice($client, $rows, $data + ['advance_percent'=>$data['advance_percent'] ?? Billing::advancePercent($client->billing_model)]);
        return back()->with('success','বিল তৈরি হয়েছে: '.$invoice->number.' — মোট ৳'.number_format($invoice->total).', অগ্রিম প্রদেয় ৳'.number_format($invoice->advance_amount));
    }
    public function storePayment(Request $request, Invoice $invoice) {
        $data = $request->validate([
            'amount'=>'required|integer|min:1','method'=>'required|in:bkash,rocket,nagad,bank,cash',
            'trxid'=>'nullable|string|max:60','paid_at'=>'nullable|date',
        ]);
        $due = max($invoice->total - $invoice->paidAmount(), 0);
        abort_if($due <= 0, 422, 'এই বিল ইতিমধ্যে পুরো পরিশোধিত।');
        abort_if($data['amount'] > $due, 422, 'বকেয়া ৳'.number_format($due).' — এর বেশি পেমেন্ট নেওয়া যাবে না।');
        Payment::create(['invoice_id'=>$invoice->id,'method'=>$data['method'],'amount'=>$data['amount'],
            'trxid'=>$data['trxid'] ?? null,'status'=>'verified','paid_at'=>$data['paid_at'] ?? now()]);
        $paid = $invoice->fresh()->paidAmount();
        $invoice->update(['status'=> $paid >= $invoice->total ? 'paid' : 'partial']);
        return back()->with('success','পেমেন্ট যোগ হয়েছে ৳'.number_format($data['amount']).' — বকেয়া ৳'.number_format(max($invoice->total-$paid,0)));
    }
    public function invoicePdf(Invoice $invoice, InvoicePdf $pdf) {
        Billing::ensureSchema(); $invoice->load(['client','items']);
        return response($pdf->render($invoice), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$invoice->number.'.pdf"',
        ]);
    }
    public function invoicePrint(Invoice $invoice) {
        Billing::ensureSchema(); $invoice->load(['client','items']);
        return view('invoices.print', ['invoice' => $invoice, 'pdfUrl' => '/admin/invoices/'.$invoice->id.'/pdf']);
    }
    public function leads() {
        Billing::ensureSchema();
        return view('admin.leads', ['leads' => Lead::with('client')->latest()->paginate(25)]);
    }
    public function leadStatus(Request $request, Lead $lead) {
        $data = $request->validate(['status'=>'required|in:new,contacted,lost']);
        abort_if($lead->status === 'converted', 422, 'কনভার্ট করা লিডের স্ট্যাটাস বদলানো যাবে না।');
        $lead->update($data);
        return back()->with('success','লিড স্ট্যাটাস আপডেট হয়েছে।');
    }
    public function leadConvertForm(Lead $lead) {
        Billing::ensureSchema();
        if ($lead->client_id) return redirect('/admin/invoices?client_id='.$lead->client_id)
            ->with('success','এই লিড আগেই ক্লায়েন্ট হয়েছে — এখান থেকে নতুন বিল বানান।');
        return view('admin.lead-convert', ['lead'=>$lead,'presets'=>Billing::presets(),
            'products'=>config('shayanpos.products'),
            'defaultItems'=>Billing::defaultItems($lead->product, $lead->billing_model ?? 'lifetime', 3, 0)]);
    }
    public function convertLead(Request $request, Lead $lead) {
        Billing::ensureSchema();
        abort_if($lead->client_id, 422, 'এই লিড আগেই ক্লায়েন্ট হয়েছে।');
        $data = $request->validate([
            'shop_name'=>'required|string|max:150','owner_name'=>'required|string|max:100',
            'email'=>'nullable|email','phone'=>'required|string|max:20',
            'domain'=>'required|string|max:150','product'=>'required|in:pos,pos_website',
            'billing_model'=>'required|in:lifetime,monthly','hosting_provider'=>'nullable|string|max:100',
            'extra_outlets'=>'nullable|integer|min:0|max:100','months'=>'nullable|integer|min:3|max:24',
            'create_invoice'=>'nullable|boolean','create_license'=>'nullable|boolean','create_account'=>'nullable|boolean',
            'items'=>'nullable|array','items.*.code'=>'nullable|string|max:50',
            'items.*.description'=>'required|string|max:200','items.*.quantity'=>'required|integer|min:1|max:1000',
            'items.*.unit_price'=>'required|integer|min:0',
            'discount_type'=>'nullable|in:percent,fixed','discount_value'=>'nullable|integer|min:0',
            'discount_reason'=>'nullable|string|max:200','advance_percent'=>'nullable|integer|min:0|max:100',
            'due_date'=>'nullable|date','notes'=>'nullable|string|max:500',
        ]);
        $domain = strtolower(preg_replace('#^https?://|/.*$#','',trim($data['domain'])));
        abort_if(Client::where('domain',$domain)->exists(), 422, 'এই ডোমেইনে আগেই ক্লায়েন্ট আছে।');
        $result = DB::transaction(function () use ($data,$domain,$lead) {
            $userId = null; $plainPassword = null; $accountCreated = false;
            if (!empty($data['email'])) {
                $user = User::where('email',$data['email'])->first();
                if (!$user && !empty($data['create_account'])) {
                    $plainPassword = Str::password(12, true, true, false);
                    $user = new User(['name'=>$data['owner_name'],'email'=>$data['email'],'phone'=>$data['phone'],
                        'password'=>$plainPassword]);
                    $user->forceFill(['role'=>'client'])->save();
                    $accountCreated = true;
                }
                $userId = $user?->id;
            }
            $client = Client::create([
                'user_id'=>$userId,'shop_name'=>$data['shop_name'],'owner_name'=>$data['owner_name'],
                'email'=>$data['email'] ?? null,'phone'=>$data['phone'],'domain'=>$domain,
                'product'=>$data['product'],'billing_model'=>$data['billing_model'],'status'=>'pending',
                'hosting_provider'=>$data['hosting_provider'] ?? ($data['billing_model']==='monthly' ? 'Faridpur Web Host' : null),
                'support_until'=>now()->addMonth()->toDateString(),
                'notes'=>trim(($lead->address ? 'ঠিকানা: '.$lead->address.' ' : '').($lead->message ?? '')) ?: null,
            ]);
            $lead->update(['status'=>'converted','client_id'=>$client->id]);
            $invoice = null;
            if (!empty($data['create_invoice'])) {
                $rows = $data['items'] ?? Billing::defaultItems($data['product'],$data['billing_model'],
                    (int)($data['months'] ?? 3),(int)($data['extra_outlets'] ?? 0));
                $invoice = Billing::createInvoice($client,$rows,$data + [
                    'title'=>Billing::titleFor($data['product'],$data['billing_model']),
                    'advance_percent'=>$data['advance_percent'] ?? Billing::advancePercent($data['billing_model'])]);
            }
            $key = null;
            if (!empty($data['create_license'])) {
                [, $key] = License::issue(['client_id'=>$client->id,'domain'=>$domain,
                    'product'=>$data['product'],'type'=>$data['billing_model'],
                    'outlet_limit'=>1+(int)($data['extra_outlets'] ?? 0),
                    'starts_at'=>now()->toDateString(),
                    'expires_at'=>$data['billing_model']==='monthly' ? now()->addMonths((int)($data['months'] ?? 3))->toDateString() : null]);
            }
            return [$client,$invoice,$key,$plainPassword,$accountCreated];
        });
        [$client,$invoice,$key,$plainPassword,$accountCreated] = $result;
        $msg = 'লিড থেকে ক্লায়েন্ট তৈরি হয়েছে: '.$client->shop_name;
        if ($invoice) $msg .= ' · বিল '.$invoice->number.' মোট ৳'.number_format($invoice->total).', অগ্রিম প্রদেয় ৳'.number_format($invoice->advance_amount);
        if ($key) $msg .= ' · লাইসেন্স কী তৈরি হয়েছে — লাইসেন্স পেজ থেকে পরে আবার দেখা ও কপি করা যাবে।';
        // Checkbox select thakle client mail pabe: invoice mail + login mail (auto password).
        // Mail fail holeo convert atke thakbe na — status flash-e janano hobe.
        if (!empty($data['email'])) {
            if ($invoice && !empty($data['create_invoice'])) {
                try { Mail::to($data['email'])->send(new InvoiceMail($invoice->load(['client','items'])));
                    $msg .= ' · ইনভয়েস ইমেইল পাঠানো হয়েছে (PDF সহ)।';
                } catch (\Throwable $e) { Log::error('Invoice mail failed', ['invoice'=>$invoice->number,'error'=>$e->getMessage()]);
                    $msg .= ' · ⚠️ ইনভয়েস ইমেইল যায়নি — SMTP সেটিং চেক করুন।'; }
            }
            if (!empty($data['create_account']) && $client->user_id) {
                try { Mail::to($data['email'])->send(new ClientLoginMail($client, $accountCreated ? $plainPassword : null));
                    $msg .= $accountCreated ? ' · লগইন ইমেইল পাঠানো হয়েছে অটো পাসওয়ার্ডসহ।'
                        : ' · লগইন ইমেইল পাঠানো হয়েছে (আগের পাসওয়ার্ডই চলবে)।';
                } catch (\Throwable $e) { Log::error('Client login mail failed', ['client'=>$client->id,'error'=>$e->getMessage()]);
                    $msg .= ' · ⚠️ লগইন ইমেইল যায়নি — SMTP সেটিং চেক করুন।'; }
            }
        } elseif (!empty($data['create_invoice']) || !empty($data['create_account'])) {
            $msg .= ' · ইমেইল না থাকায় কোনো মেইল পাঠানো হয়নি।';
        }
        return redirect('/admin/invoices?client_id='.$client->id)->with('success',$msg)->with('newKey',$key);
    }

    // ---------- Edit / Delete: all lists ----------
    public function editClient(Client $client) {
        return view('admin.client-edit', ['client' => $client->loadCount(['licenses','invoices'])]);
    }
    public function updateClient(Request $request, Client $client) {
        $data = $request->validate([
            'shop_name'=>'required|string|max:150','owner_name'=>'required|string|max:100',
            'email'=>'nullable|email','phone'=>'required|string|max:20',
            'domain'=>'required|string|max:150','product'=>'required|in:pos,pos_website',
            'billing_model'=>'required|in:lifetime,monthly',
            'status'=>'required|in:active,pending,suspended,cancelled',
            'hosting_provider'=>'nullable|string|max:100','notes'=>'nullable|string|max:1000',
            'support_until'=>'nullable|date','domain_renew_at'=>'nullable|date','hosting_renew_at'=>'nullable|date',
        ]);
        $data['domain'] = strtolower(preg_replace('#^https?://|/.*$#','',trim($data['domain'])));
        abort_if(Client::where('domain',$data['domain'])->whereKeyNot($client->id)->exists(), 422, 'এই ডোমেইনে আগেই অন্য ক্লায়েন্ট আছে।');
        $domainChanged = $data['domain'] !== $client->domain;
        DB::transaction(function () use ($client, $data, $domainChanged) {
            $client->update($data);
            // License domain-bound: domain bodlale license-o sync, nahole software bondho hoye jabe.
            if ($domainChanged) $client->licenses()->update(['domain' => $data['domain']]);
        });
        return redirect('/admin/clients')->with('success','ক্লায়েন্ট আপডেট হয়েছে: '.$client->shop_name.($domainChanged ? ' · লাইসেন্সের ডোমেইনও নতুন ডোমেইনে আপডেট হয়েছে।' : ''));
    }
    public function destroyClient(Client $client) {
        $name = $client->shop_name;
        DB::transaction(function () use ($client) {
            Lead::where('client_id',$client->id)->update(['client_id'=>null]);
            SupportTicket::where('client_id',$client->id)->update(['client_id'=>null]);
            $client->delete(); // licenses + invoices (+items/payments) FK cascade
        });
        return redirect('/admin/clients')->with('success','ক্লায়েন্ট মুছে ফেলা হয়েছে: '.$name.' — তার লাইসেন্স ও বিলও মুছে গেছে।');
    }
    public function editLicense(License $license) {
        License::ensureSchema();
        return view('admin.license-edit', ['license' => $license->load('client')]);
    }
    public function updateLicense(Request $request, License $license) {
        License::ensureSchema();
        $data = $request->validate([
            'domain'=>'required|string|max:150','product'=>'required|in:pos,pos_website',
            'type'=>'required|in:lifetime,monthly','outlet_limit'=>'required|integer|min:1|max:100',
            'status'=>'required|in:active,suspended,expired,revoked',
            'starts_at'=>'nullable|date','expires_at'=>'nullable|date',
        ]);
        $data['domain'] = strtolower(preg_replace('#^https?://|/.*$#','',trim($data['domain'])));
        if ($data['type'] === 'lifetime') $data['expires_at'] = null;
        $data['revoked_at'] = $data['status'] === 'revoked' ? ($license->revoked_at ?? now()) : null;
        $license->update($data);
        return redirect('/admin/licenses')->with('success','লাইসেন্স আপডেট হয়েছে: '.$license->domain);
    }
    public function destroyLicense(License $license) {
        $domain = $license->domain; $license->delete();
        return redirect('/admin/licenses')->with('success','লাইসেন্স মুছে ফেলা হয়েছে: '.$domain.' — এই কী দিয়ে আর সফটওয়্যার চলবে না।');
    }
    public function editInvoice(Invoice $invoice) {
        Billing::ensureSchema();
        return view('admin.invoice-edit', ['invoice' => $invoice->load(['client','items','payments']),
            'presets' => Billing::presets(), 'products' => config('shayanpos.products')]);
    }
    public function updateInvoice(Request $request, Invoice $invoice) {
        Billing::ensureSchema();
        $data = $request->validate([
            'title'=>'nullable|string|max:200',
            'items'=>'required|array|min:1','items.*.code'=>'nullable|string|max:50',
            'items.*.description'=>'required|string|max:200','items.*.quantity'=>'required|integer|min:1|max:1000',
            'items.*.unit_price'=>'required|integer|min:0',
            'discount_type'=>'nullable|in:percent,fixed','discount_value'=>'nullable|integer|min:0',
            'discount_reason'=>'nullable|string|max:200','advance_percent'=>'nullable|integer|min:0|max:100',
            'notes'=>'nullable|string|max:500','due_date'=>'nullable|date',
            'status'=>'nullable|in:unpaid,partial,paid,draft,cancelled',
        ]);
        $items = collect($data['items'])->map(fn ($r) => [
            'code'=>$r['code'] ?? 'custom','description'=>trim($r['description']),
            'quantity'=>max(1,(int)$r['quantity']),'unit_price'=>max(0,(int)$r['unit_price']),
            'amount'=>max(1,(int)$r['quantity'])*max(0,(int)$r['unit_price'])])->values();
        $subtotal = (int) $items->sum('amount');
        abort_if($subtotal <= 0, 422, 'বিলে অন্তত একটি আইটেম ও পরিমাণ দিন।');
        $discount = 0;
        if (!empty($data['discount_type']) && !empty($data['discount_value'])) {
            abort_if(empty($data['discount_reason']), 422, 'ডিসকাউন্টের কারণ লিখতে হবে।');
            $discount = $data['discount_type'] === 'percent'
                ? intdiv($subtotal * min((int)$data['discount_value'],100), 100)
                : min((int)$data['discount_value'], $subtotal);
        }
        $total = $subtotal - $discount;
        $paid = $invoice->paidAmount();
        abort_if($total < $paid, 422, 'এই বিলে ইতিমধ্যে ৳'.number_format($paid).' পেমেন্ট হয়েছে — মোট বিল এর কম করা যাবে না। আগে পেমেন্ট ঠিক করুন।');
        $advance = intdiv($total * max(0,min(100,(int)($data['advance_percent'] ?? 100))), 100);
        $status = $data['status'] ?? null;
        if (!in_array($status, ['draft','cancelled'], true))
            $status = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');
        DB::transaction(function () use ($invoice,$data,$items,$subtotal,$discount,$total,$advance,$status) {
            $invoice->update(['title'=>$data['title'] ?: $invoice->title,'subtotal'=>$subtotal,
                'discount_type'=>$data['discount_type'] ?? null,'discount_value'=>(int)($data['discount_value'] ?? 0),
                'discount_amount'=>$discount,'discount_reason'=>$data['discount_reason'] ?? null,
                'total'=>$total,'advance_amount'=>$advance,'notes'=>$data['notes'] ?? null,
                'due_date'=>$data['due_date'] ?? $invoice->due_date,'status'=>$status]);
            $invoice->items()->delete();
            foreach ($items as $i) $invoice->items()->create($i);
        });
        return redirect('/admin/invoices')->with('success','বিল আপডেট হয়েছে: '.$invoice->number.' — মোট ৳'.number_format($total));
    }
    public function destroyInvoice(Invoice $invoice) {
        $number = $invoice->number; $invoice->delete(); // items + payments FK cascade
        return redirect('/admin/invoices')->with('success','বিল মুছে ফেলা হয়েছে: '.$number.' — এর পেমেন্ট রেকর্ডও মুছে গেছে।');
    }
    public function updatePayment(Request $request, Payment $payment) {
        $data = $request->validate([
            'amount'=>'required|integer|min:1','method'=>'required|in:bkash,rocket,nagad,bank,cash',
            'trxid'=>'nullable|string|max:60','paid_at'=>'nullable|date',
        ]);
        $invoice = $payment->invoice;
        $others = $invoice->paidAmount() - ($payment->status === 'verified' ? $payment->amount : 0);
        abort_if($others + $data['amount'] > $invoice->total, 422, 'মোট পেমেন্ট বিলের মোট ৳'.number_format($invoice->total).'-এর বেশি হতে পারবে না।');
        $payment->update($data + ['paid_at'=>$data['paid_at'] ?? $payment->paid_at]);
        $paid = $invoice->fresh()->paidAmount();
        if (!in_array($invoice->status, ['draft','cancelled'], true))
            $invoice->update(['status'=> $paid >= $invoice->total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid')]);
        return back()->with('success','পেমেন্ট আপডেট হয়েছে ৳'.number_format($data['amount']));
    }
    public function destroyPayment(Payment $payment) {
        $invoice = $payment->invoice; $amount = $payment->amount; $payment->delete();
        $paid = $invoice->fresh()->paidAmount();
        if (!in_array($invoice->status, ['draft','cancelled'], true))
            $invoice->update(['status'=> $paid >= $invoice->total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid')]);
        return back()->with('success','পেমেন্ট মুছে ফেলা হয়েছে ৳'.number_format($amount).' — বকেয়া ৳'.number_format(max($invoice->total-$paid,0)));
    }
    public function editLead(Lead $lead) { return view('admin.lead-edit', ['lead' => $lead]); }
    public function updateLead(Request $request, Lead $lead) {
        $data = $request->validate([
            'name'=>'required|string|max:100','shop_name'=>'nullable|string|max:150',
            'phone'=>'required|string|max:20','email'=>'nullable|email',
            'product'=>'required|in:pos,pos_website','billing_model'=>'required|in:lifetime,monthly',
            'address'=>'nullable|string|max:500','message'=>'nullable|string|max:2000',
            'status'=>'required|in:new,contacted,converted,lost',
        ]);
        if ($lead->client_id) $data['status'] = 'converted';
        $lead->update($data);
        return redirect('/admin/leads')->with('success','লিড আপডেট হয়েছে: '.$lead->name);
    }
    public function destroyLead(Lead $lead) {
        $name = $lead->name; $hadClient = (bool) $lead->client_id; $lead->delete();
        return redirect('/admin/leads')->with('success','লিড মুছে ফেলা হয়েছে: '.$name.($hadClient ? ' — ক্লায়েন্ট অ্যাকাউন্ট আগের মতোই আছে।' : ''));
    }
    public function settings() {
        $settings = SiteSettings::all();
        return view('admin.settings', [
            'settings' => $settings,
            'ogHasCustom' => SiteSettings::hasCustomOgImage($settings),
            'ogPreviewUrl' => SiteSettings::ogImageUrl($settings),
        ]);
    }
    public function updateSettings(Request $request) {
        $data = $request->validate([
            'seo_title' => 'required|string|max:180',
            'seo_description' => 'required|string|max:320',
            'seo_keywords' => 'nullable|string|max:500',
            'canonical_base' => 'required|url|max:200',
            'og_title' => 'nullable|string|max:180',
            'og_description' => 'nullable|string|max:320',
            'og_image' => 'nullable|url|max:500',
            'og_image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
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
            'og_image_file.image' => 'OG ছবির ফাইল দিন (JPG, PNG বা WebP)।',
            'og_image_file.mimes' => 'OG ছবি JPG, PNG বা WebP হতে হবে।',
            'og_image_file.max' => 'OG ছবি সর্বোচ্চ ৫ MB হতে পারবে।',
        ]);
        $data['canonical_base'] = rtrim($data['canonical_base'], '/');
        $data['robots_index'] = $request->boolean('robots_index') ? '1' : '0';
        unset($data['og_image_file']);
        $ogUploaded = false;
        if ($request->hasFile('og_image_file')) {
            // Stored in DB as data URI (deploy wipes public/uploads);
            // served publicly from /og-image for og:image meta.
            [$dataUri, $mime, $width, $height] = $this->ogImageDataUri($request->file('og_image_file')->getRealPath());
            $data['og_image_data'] = $dataUri;
            $data['og_image_mime'] = $mime;
            $data['og_image_width'] = (string) $width;
            $data['og_image_height'] = (string) $height;
            $data['og_image_updated_at'] = (string) now()->timestamp;
            $ogUploaded = true;
        }
        SiteSettings::save($data);
        return back()->with('success', 'SEO ও Tracking সেটিংস সেভ হয়েছে। ওয়েবসাইটে সাথে সাথে চালু।'
            .($ogUploaded ? ' নতুন OG ছবি আপলোড হয়েছে — Facebook/WhatsApp শেয়ারে এই ছবিই দেখাবে।' : ''));
    }

    /** Remove uploaded OG image and reset to the default share image. */
    public function removeOgImage() {
        SiteSettings::save([
            'og_image_data' => '', 'og_image_mime' => '',
            'og_image_width' => '', 'og_image_height' => '',
            'og_image_updated_at' => '',
            'og_image' => SiteSettings::DEFAULT_OG_IMAGE,
        ]);
        return back()->with('success', 'আপলোড করা OG ছবি মুছে ডিফল্ট ছবিতে ফিরে গেছে ('.SiteSettings::DEFAULT_OG_IMAGE.')।');
    }

    /** Center-crop to 1200x630 JPEG (social share size). Returns [dataUri, mime, width, height]. */
    private function ogImageDataUri(string $src): array {
        $info = @getimagesize($src);
        $mime = $info['mime'] ?? 'image/jpeg';
        if (!extension_loaded('gd') || !$info) {
            return ['data:'.$mime.';base64,'.base64_encode(file_get_contents($src)),
                $mime, (int) ($info[0] ?? 1200), (int) ($info[1] ?? 630)];
        }
        $img = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($src),
            IMAGETYPE_PNG => @imagecreatefrompng($src),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
            default => false,
        };
        if (!$img) {
            return ['data:'.$mime.';base64,'.base64_encode(file_get_contents($src)),
                $mime, (int) $info[0], (int) $info[1]];
        }
        $w = imagesx($img); $h = imagesy($img);
        $targetRatio = 1200 / 630;
        if ($w / $h > $targetRatio) { $cropW = (int) round($h * $targetRatio); $cropH = $h; }
        else { $cropW = $w; $cropH = (int) round($w / $targetRatio); }
        $out = imagecreatetruecolor(1200, 630);
        $white = imagecolorallocate($out, 255, 255, 255);
        imagefill($out, 0, 0, $white);
        imagecopyresampled($out, $img, 0, 0, intdiv($w - $cropW, 2), intdiv($h - $cropH, 2), 1200, 630, $cropW, $cropH);
        ob_start();
        imagejpeg($out, null, 85);
        $jpeg = ob_get_clean();
        imagedestroy($img); imagedestroy($out);
        return ['data:image/jpeg;base64,'.base64_encode($jpeg), 'image/jpeg', 1200, 630];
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
