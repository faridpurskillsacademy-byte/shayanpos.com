@extends('admin.layout')
@section('admin')<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
<h1 style="margin:0">ইনভয়েস / বিল</h1>
<button type="button" class="btn" id="toggleInvoiceForm" aria-expanded="false" aria-controls="newInvoiceForm">＋ নতুন বিল যোগ করুন</button>
</div>
<p class="report-sub">মোট {{ $invoices->total() }}টি বিল — নতুন বিল বানাতে উপরের বাটনে ক্লিক করুন।</p>
@if(session('newKey'))<div class="alert">লাইসেন্স কী: <b>{{ session('newKey') }}</b> — ক্লায়েন্টকে দিন। <a href="/admin/licenses">লাইসেন্স পেজ</a> থেকে পরে আবার দেখা ও কপি করা যাবে।</div>@endif
<section id="newInvoiceForm" hidden>
<h2>নতুন বিল</h2>
<p class="report-sub">ক্লায়েন্ট বাছলেই তার প্যাকেজ অনুযায়ী বিল অটো সাজবে। টেমপ্লেট বাটনে এককালীন / মাসিক / বার্ষিক / সাপোর্ট / আউটলেট বিল এক ক্লিকে।</p>
<form method="post" action="/admin/invoices" class="form">@csrf
  <div class="grid-form" style="display:grid">
    <label>ক্লায়েন্ট *<select name="client_id" required>
      @foreach($clients as $c)<option value="{{ $c->id }}" data-product="{{ $c->product }}" data-model="{{ $c->billing_model }}" @selected($preselect===$c->id)>{{ $c->shop_name }} — {{ config('shayanpos.products.'.$c->product.'.name') }} ({{ $c->billing_model==='monthly' ? 'মাসিক' : 'এককালীন' }})</option>@endforeach
    </select></label>
    <label>বিলের শিরোনাম<input name="title" placeholder="খালি রাখলে প্যাকেজ অনুযায়ী অটো হবে"></label>
  </div>
  @include('admin._bill_builder',['initialItems'=>[]])
  <div class="settings-actions"><button class="btn">🧾 বিল তৈরি করুন</button></div>
</form>
</section>
<div class="tablewrap"><table><tr><th>নম্বর</th><th>ক্লায়েন্ট</th><th>শিরোনাম</th><th>মোট</th><th>অগ্রিম প্রদেয়</th><th>পরিশোধিত</th><th>বকেয়া</th><th>স্ট্যাটাস</th><th>শেষ তারিখ</th><th>অ্যাকশন</th></tr>
@forelse($invoices as $i)@php($paid=$i->payments->where('status','verified')->sum('amount'))
<tr><td>{{ $i->number }}</td><td>{{ $i->client->shop_name }}</td><td>{{ $i->title }}</td>
<td>৳{{ number_format($i->total) }}</td><td>৳{{ number_format($i->advance_amount ?? $i->total) }}</td>
<td>৳{{ number_format($paid) }}</td><td><b>৳{{ number_format(max($i->total-$paid,0)) }}</b></td>
<td><span class="pill {{ $i->status }}">{{ ['unpaid'=>'বকেয়া','partial'=>'আংশিক','paid'=>'পরিশোধিত','draft'=>'খসড়া','cancelled'=>'বাতিল'][$i->status] ?? $i->status }}</span></td>
<td>{{ $i->due_date?->format('d M Y') ?? '—' }}</td>
<td><div class="actions"><a class="btn small pdf" href="/admin/invoices/{{ $i->id }}/pdf">PDF</a>
<a class="btn small ghost" href="/admin/invoices/{{ $i->id }}/print" target="_blank" rel="noopener">প্রিন্ট</a>
<a class="btn small ghost" href="/admin/invoices/{{ $i->id }}/edit">✏️ এডিট</a>
<form method="post" action="/admin/invoices/{{ $i->id }}/delete" onsubmit="return confirm('{{ $i->number }} বিলটি মুছে ফেলবেন? এর সব পেমেন্ট রেকর্ডও মুছে যাবে, ফিরিয়ে আনা যাবে না।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form></div>
@if($i->total-$paid>0)<details class="pay-box"><summary>💰 পেমেন্ট যোগ করুন</summary>
<form method="post" action="/admin/invoices/{{ $i->id }}/payments" class="pay-form">@csrf
<label>পরিমাণ (৳)<input type="number" name="amount" min="1" max="{{ $i->total-$paid }}" value="{{ min($i->advance_amount ?: $i->total, $i->total-$paid) }}" required></label>
<label>পদ্ধতি<select name="method"><option value="bkash">bKash</option><option value="nagad">Nagad</option><option value="rocket">Rocket</option><option value="bank">BRAC Bank</option><option value="cash">নগদ</option></select></label>
<label>TrxID<input name="trxid" placeholder="ঐচ্ছিক"></label>
<button class="btn small">পেমেন্ট সেভ করুন</button></form></details>@endif
</td></tr>
@empty<tr><td colspan="10">কোনো ইনভয়েস নেই</td></tr>@endforelse</table></div>{{ $invoices->links() }}

<script>
(function(){var btn=document.getElementById('toggleInvoiceForm'),box=document.getElementById('newInvoiceForm');
function setOpen(open){box.hidden=!open;btn.setAttribute('aria-expanded',open?'true':'false');btn.textContent=open?'✕ ফর্ম বন্ধ করুন':'＋ নতুন বিল যোগ করুন';}
btn.addEventListener('click',function(){var open=box.hidden;setOpen(open);if(open)box.scrollIntoView({behavior:'smooth',block:'start'});});
@if($errors->any() || request()->query('new'))setOpen(true);@endif
})();
</script>
@endsection
