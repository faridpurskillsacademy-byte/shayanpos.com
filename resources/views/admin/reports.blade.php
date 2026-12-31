@extends('admin.layout')
@section('title','রিপোর্ট — ShayanPOS')
@section('admin')
<h1>রিপোর্ট</h1>
<p class="report-sub">{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} — {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }} পর্যন্ত হিসাব</p>

<form method="get" action="/admin/reports" class="form grid-form report-filter">
<label>সময়কাল
<select name="preset" id="presetSel">
@foreach(['today'=>'আজ','week'=>'শেষ ৭ দিন','month'=>'এই মাস','year'=>'এই বছর','all'=>'সব সময়','custom'=>'নিজের তারিখ'] as $k=>$v)
<option value="{{ $k }}" @selected(request('preset','month')===$k)>{{ $v }}</option>
@endforeach
</select></label>
<label>শুরু তারিখ<input type="date" name="from" value="{{ $from }}"></label>
<label>শেষ তারিখ<input type="date" name="to" value="{{ $to }}"></label>
<div class="report-actions">
<button class="btn" type="submit">রিপোর্ট দেখুন</button>
<a class="btn ghost" href="/admin/reports/export?{{ http_build_query(request()->query()) }}">CSV ডাউনলোড</a>
<button class="btn ghost" type="button" onclick="window.print()">প্রিন্ট</button>
</div>
</form>

<div class="grid report-kpis">
<div class="card kpi-card"><h3>৳{{ number_format($income) }}</h3><p>মোট আয় ({{ $paymentCount }}টি পেমেন্ট)</p></div>
<div class="card kpi-card"><h3>৳{{ number_format($invoiceTotal) }}</h3><p>ইনভয়েস মোট ({{ $invoiceCount }}টি)</p></div>
<div class="card kpi-card"><h3>৳{{ number_format($dueAmount) }}</h3><p>বকেয়া ({{ $dueCount }}টি ইনভয়েস)</p></div>
<div class="card kpi-card"><h3>{{ $newClients }}</h3><p>নতুন ক্লায়েন্ট (মোট {{ $totalClients }}, সক্রিয় {{ $activeClients }})</p></div>
<div class="card kpi-card"><h3>{{ $newLeads }}</h3><p>নতুন লিড</p></div>
<div class="card kpi-card"><h3>{{ $activeLicenses }}</h3><p>সক্রিয় লাইসেন্স (৩০ দিনে মেয়াদ শেষ {{ $expiringSoon }}টি)</p></div>
<div class="card kpi-card"><h3>{{ $openTickets }}</h3><p>খোলা সাপোর্ট টিকিট</p></div>
</div>

<div class="report-grid">
<section class="card">
<h2>শেষ ৬ মাসের আয়</h2>
<div class="bars">
@foreach($months as $m)
<div class="bar-col"><b>৳{{ number_format($m['amount']) }}</b>
<div class="bar-track"><div class="bar" style="height:{{ max(3, round($m['amount']/$maxMonth*100)) }}%"></div></div>
<span>{{ $m['label'] }}</span></div>
@endforeach
</div>
</section>

<section class="card">
<h2>সংক্ষেপ</h2>
<div class="tablewrap"><table>
<tr><th>বিষয়</th><th>সংখ্যা</th></tr>
<tr><td>শুধু POS ক্লায়েন্ট</td><td>{{ $byProduct['pos'] ?? 0 }}</td></tr>
<tr><td>POS + ওয়েবসাইট ক্লায়েন্ট</td><td>{{ $byProduct['pos_website'] ?? 0 }}</td></tr>
<tr><td>এককালীন মডেল</td><td>{{ $byModel['lifetime'] ?? 0 }}</td></tr>
<tr><td>মাসিক মডেল</td><td>{{ $byModel['monthly'] ?? 0 }}</td></tr>
@foreach(['new'=>'নতুন লিড','contacted'=>'যোগাযোগ হয়েছে','converted'=>'ক্লায়েন্ট হয়েছে','closed'=>'বন্ধ লিড'] as $k=>$v)
<tr><td>{{ $v }}</td><td>{{ $leadStatus[$k] ?? 0 }}</td></tr>
@endforeach
@foreach(['paid'=>'পরিশোধিত ইনভয়েস','partial'=>'আংশিক পরিশোধ','unpaid'=>'অপরিশোধিত ইনভয়েস'] as $k=>$v)
<tr><td>{{ $v }}</td><td>{{ $invoiceStatus[$k]->c ?? 0 }}টি · ৳{{ number_format($invoiceStatus[$k]->t ?? 0) }}</td></tr>
@endforeach
</table></div>
</section>
</div>

<h2>সাম্প্রতিক পেমেন্ট</h2>
<div class="tablewrap"><table><tr><th>তারিখ</th><th>ক্লায়েন্ট</th><th>ইনভয়েস</th><th>মাধ্যম</th><th>পরিমাণ</th></tr>
@forelse($recentPayments as $p)<tr><td>{{ $p->paid_at?->format('d M Y') }}</td><td>{{ $p->invoice?->client?->shop_name ?? '—' }}</td><td>{{ $p->invoice?->number ?? '—' }}</td><td>{{ strtoupper($p->method) }}</td><td>৳{{ number_format($p->amount) }}</td></tr>
@empty<tr><td colspan="5">এখনো কোনো পেমেন্ট নেই</td></tr>@endforelse</table></div>

<h2>বকেয়া ইনভয়েস</h2>
<div class="tablewrap"><table><tr><th>ইনভয়েস</th><th>ক্লায়েন্ট</th><th>শেষ তারিখ</th><th>পরিমাণ</th><th>অবস্থা</th></tr>
@forelse($dueInvoices as $i)<tr><td>{{ $i->number }}</td><td>{{ $i->client?->shop_name ?? '—' }}</td><td>{{ $i->due_date ? \Illuminate\Support\Carbon::parse($i->due_date)->format('d M Y') : '—' }}</td><td>৳{{ number_format($i->total) }}</td><td>{{ $i->status==='partial' ? 'আংশিক' : 'বকেয়া' }}</td></tr>
@empty<tr><td colspan="5">কোনো বকেয়া নেই 🎉</td></tr>@endforelse</table></div>

<h2>মেয়াদ শেষের কাছাকাছি লাইসেন্স (৩০ দিন)</h2>
<div class="tablewrap"><table><tr><th>ডোমেইন</th><th>ক্লায়েন্ট</th><th>প্রোডাক্ট</th><th>মেয়াদ শেষ</th></tr>
@forelse($expiring as $l)<tr><td>{{ $l->domain }}</td><td>{{ $l->client?->shop_name ?? '—' }}</td><td>{{ $l->product==='pos_website' ? 'POS + ওয়েবসাইট' : 'POS' }}</td><td>{{ $l->expires_at?->format('d M Y') }}</td></tr>
@empty<tr><td colspan="4">নেই</td></tr>@endforelse</table></div>

<script>
document.getElementById('presetSel').addEventListener('change',function(){
  if(this.value!=='custom') this.form.submit();
});
</script>
@endsection
