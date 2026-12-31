<!DOCTYPE html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $invoice->number }} — ShayanPOS ইনভয়েস</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;background:#eef3ee;font-family:'Hind Siliguri',sans-serif;color:#12241c}
.bar{max-width:820px;margin:18px auto 0;padding:0 16px;display:flex;gap:10px;justify-content:flex-end}
.bar button,.bar a{background:linear-gradient(120deg,#0e7a4d,#19b36b);color:#fff;border:0;border-radius:999px;padding:10px 22px;font:inherit;font-weight:800;cursor:pointer;text-decoration:none}
.bar a{background:#fff;color:#0b3d2e;border:2px solid #0b3d2e}
.sheet{max-width:820px;margin:16px auto 40px;background:#fff;border-radius:26px;overflow:hidden;box-shadow:0 22px 55px rgba(11,61,46,.16)}
.head{background:linear-gradient(140deg,#082e22,#0e5c42);color:#fff;padding:34px 42px;display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;border-bottom:6px solid #b8e62e}
.logo{font-family:'Baloo Da 2',sans-serif;font-size:34px;font-weight:800;display:flex;align-items:center;gap:12px}.logo span{color:#b8e62e}.logo img{width:52px;height:52px;border-radius:14px}
.head p{margin:4px 0;color:#d9f5e4}.head .inv{text-align:right}.head .inv b{font-family:'Baloo Da 2',sans-serif;font-size:30px;color:#b8e62e}
.body{padding:34px 42px}.cols{display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap;margin-bottom:28px}
.cols small{color:#5d7267;font-weight:800;letter-spacing:.1em}.cols h2{margin:6px 0 4px;font-family:'Baloo Da 2',sans-serif}
.cols p{margin:2px 0;color:#40584b}.right{text-align:right}
table{width:100%;border-collapse:collapse}th{background:#0b3d2e;color:#fff;text-align:left;padding:13px 16px}
th:last-child,td:last-child{text-align:right}td{padding:15px 16px;border-bottom:1px solid #eef3e4}
.totals{margin-left:auto;width:min(340px,100%);margin-top:18px}.totals div{display:flex;justify-content:space-between;padding:7px 4px;color:#40584b}
.totals .grand{background:#0b3d2e;color:#fff;border-radius:14px;padding:14px 16px;font-weight:800;font-size:18px;margin-top:8px}
.totals .grand span:last-child{color:#b8e62e}
.pay{background:#fff8ec;border-top:6px solid #ffb020;border-radius:18px;padding:20px 24px;margin-top:30px}
.pay b{color:#0b3d2e}.terms{margin-top:26px;color:#40584b;font-size:14px}.terms b{color:#0b3d2e}.terms ol{margin:8px 0 0;padding-left:20px}.terms li{margin:4px 0}.foot{padding:0 42px 32px;color:#5d7267}
@media print{body{background:#fff}.bar{display:none}.sheet{box-shadow:none;margin:0;max-width:none;border-radius:0}}
@media(max-width:640px){.head,.body,.foot{padding-left:22px;padding-right:22px}.right{text-align:left}}
</style></head><body>
<div class="bar"><a href="{{ $pdfUrl }}">PDF ডাউনলোড</a><button onclick="window.print()">প্রিন্ট করুন</button></div>
<div class="sheet">
<div class="head"><div><div class="logo"><img src="{{ asset('images/logo-mark.png') }}" alt="ShayanPOS logo">Shayan<span>POS</span></div>
<p>দোকানের হিসাব, স্টক আর বিল — সব এক সফটওয়্যারে</p><p>{{ config('shayanpos.contact_email') }} · shayanpos.com</p></div>
<div class="inv"><b>ইনভয়েস</b><p>{{ $invoice->number }}</p><p>স্ট্যাটাস: {{ $invoice->status }}</p></div></div>
<div class="body">
<div class="cols"><div><small>বিল যার নামে</small><h2>{{ $invoice->client->shop_name }}</h2>
<p>{{ $invoice->client->owner_name }}</p><p>{{ $invoice->client->domain }}</p>
<p>{{ $invoice->client->phone }} @if($invoice->client->email)· {{ $invoice->client->email }}@endif</p></div>
<div class="right"><small>ইনভয়েস তারিখ</small><p><b>{{ $invoice->created_at->format('d M Y') }}</b></p>
<small>পেমেন্টের শেষ তারিখ</small><p><b>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</b></p>
<small>প্রোডাক্ট</small><p><b>{{ $invoice->client->product==='pos_website' ? 'POS + ওয়েবসাইট' : 'POS' }} · {{ $invoice->client->billing_model==='monthly' ? 'মাসিক' : 'এককালীন' }}</b></p></div></div>
<table><tr><th>বিবরণ</th><th>পরিমাণ</th><th>একক দাম</th><th>মোট</th></tr>
@forelse($invoice->items as $it)
<tr><td><b>{{ $it->description }}</b></td><td>{{ $it->quantity }}</td><td>৳{{ number_format($it->unit_price) }}</td><td>৳{{ number_format($it->amount) }}</td></tr>
@empty
<tr><td><b>{{ $invoice->title }}</b><br><small>লাইসেন্স ডোমেইন: {{ $invoice->client->domain }}</small></td><td>1</td><td>৳{{ number_format($invoice->subtotal) }}</td><td>৳{{ number_format($invoice->subtotal) }}</td></tr>
@endforelse</table>
<p style="color:#5d7267">লাইসেন্স ডোমেইন: {{ $invoice->client->domain }}@if($invoice->notes) · {{ $invoice->notes }}@endif</p>
<div class="totals">
<div><span>সাবটোটাল</span><span>৳{{ number_format($invoice->subtotal) }}</span></div>
@if($invoice->discount_amount>0)<div><span>ডিসকাউন্ট{{ $invoice->discount_reason ? ' ('.$invoice->discount_reason.')' : '' }}</span><span>- ৳{{ number_format($invoice->discount_amount) }}</span></div>@endif
<div class="grand"><span>মোট</span><span>৳{{ number_format($invoice->total) }}</span></div>
@if(($invoice->advance_amount ?? 0)>0 && $invoice->advance_amount<$invoice->total)<div><span>এখন অগ্রিম প্রদেয়</span><span><b>৳{{ number_format($invoice->advance_amount) }}</b></span></div>@endif
@if($invoice->paidAmount()>0)<div><span>পরিশোধিত</span><span>৳{{ number_format($invoice->paidAmount()) }}</span></div>
<div><span><b>বকেয়া</b></span><span><b>৳{{ number_format(max($invoice->total-$invoice->paidAmount(),0)) }}</b></span></div>@endif
</div>
<div class="pay"><b>পেমেন্ট পদ্ধতি</b>
<p>bKash / Nagad: <b>01306-968286</b> · Rocket: <b>013069682865</b><br>
BRAC Bank ট্রান্সফারও গ্রহণ করা হয় — অ্যাকাউন্ট তথ্যের জন্য যোগাযোগ করুন।<br>
পেমেন্টের সময় ইনভয়েস নম্বর <b>{{ $invoice->number }}</b> উল্লেখ করুন।</p></div>
<div class="terms"><b>শর্তাবলি</b><ol>
<li>এই লাইসেন্স শুধু <b>{{ $invoice->client->domain }}</b> ডোমেইনের জন্য প্রযোজ্য। একটি লাইসেন্সে একটি ডোমেইন; অন্য ডোমেইনে ব্যবহারে আমাদের লিখিত অনুমতি লাগবে।</li>
@if($invoice->client->billing_model==='monthly')
<li>মাসিক প্যাকেজ: ন্যূনতম মেয়াদ ৩ মাস, পুরো টাকা অগ্রিম{{ $invoice->due_date ? ' '.$invoice->due_date->format('d M Y').' তারিখের মধ্যে' : '' }}, এরপর প্রতি মাসের ৫ তারিখের মধ্যে। বছর একবারে পেমেন্টে ২ মাস ফ্রি।</li>
<li>মেয়াদ শেষে ৭ দিন গ্রেস পিরিয়ড, তারপর সিস্টেম শুধু-পড়া (read-only) মোডে যাবে; ডেটা মুছে ফেলা হবে না। মাসিক প্যাকেজের হোস্টিং Faridpur Web Host থেকে নিতে হবে; ডোমেইন আলাদা এবং আপনার নামেই থাকবে।</li>
@else
<li>এককালীন প্যাকেজ: কাজ শুরুর আগে ৫০% অগ্রিম{{ $invoice->due_date ? ' '.$invoice->due_date->format('d M Y').' তারিখের মধ্যে' : '' }}, বাকি ৫০% ইনস্টল শেষ হওয়ার পর।</li>
<li>ডোমেইন ও হোস্টিংয়ের খরচ আলাদা, উপরে উল্লেখ না থাকলে এই বিলে অন্তর্ভুক্ত নয়। অন্যত্র কেনা হোস্টিংয়ের মানের দায় ShayanPOS-এর নয়।</li>
@endif
<li>ইনস্টলেশনের পর এক মাস সাপোর্ট ফ্রি। এরপর সাপোর্ট চালু রাখলে মাসে ৳{{ number_format(config('shayanpos.products.'.$invoice->client->product.'.support_monthly') ?? 2000) }}।</li>
<li>ইনস্টলেশনের ৭ দিনের মধ্যে সফটওয়্যার কাজ না করলে এবং আমরা সমাধান করতে না পারলে সম্পূর্ণ টাকা ফেরত (ডোমেইন/হোস্টিং খরচ ফেরতযোগ্য নয়)। পূর্ণ শর্ত: <a href="https://shayanpos.com/terms">shayanpos.com/terms</a></li>
</ol></div>
</div>
<div class="foot"><p><b>ShayanPOS বেছে নেওয়ার জন্য ধন্যবাদ।</b><br>
সাপোর্ট: {{ config('shayanpos.contact_email') }} · WhatsApp: +{{ config('shayanpos.whatsapp') }}</p></div>
</div></body></html>
