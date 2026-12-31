@extends('layouts.panel')
@section('heading','ক্লায়েন্ট প্যানেল')
@section('content')<section><h1>ক্লায়েন্ট প্যানেল</h1>
@if(!$client)<p>আপনার অ্যাকাউন্টের সাথে এখনো কোনো দোকান যুক্ত হয়নি। যোগাযোগ করুন: {{ config('shayanpos.contact_email') }}</p>
@else<div class="card"><h3>{{ $client->shop_name }}</h3>
<p>ডোমেইন: {{ $client->domain }} · প্রোডাক্ট: {{ $client->product==='pos'?'POS':'POS+ওয়েবসাইট' }} ·
মডেল: {{ $client->billing_model==='lifetime'?'এককালীন':'মাসিক' }} · স্ট্যাটাস: {{ $client->status }}@if($client->installed_version) · ভার্সন: v{{ $client->installed_version }}@endif</p></div>
@if(!empty($update))<div class="alert update-notice">🚀 <b>নতুন আপডেট এসেছে: v{{ $update->version }}</b>
@if($update->mandatory)<span class="pill mandatory">বাধ্যতামূলক আপডেট</span>@endif
<br>আপনার সফটওয়্যার এখন v{{ $client->installed_version }} — সর্বশেষ ভার্সন v{{ $update->version }}@if($update->released_at) ({{ $update->released_at->format('d M Y') }})@endif।
@if($update->notes)<br><span style="white-space:pre-line">{{ $update->notes }}</span>@endif
@if($update->download_url)<br><a class="btn small" href="{{ $update->download_url }}" target="_blank" rel="noopener">⬇ আপডেট ডাউনলোড করুন{{ $update->file_name ? ' ('.$update->file_name.')' : '' }}</a>@endif
<br><small>আপডেট নিতে সমস্যা হলে WhatsApp-এ জানান, আমরা করে দেব।</small></div>@endif
<h2>লাইসেন্স</h2><div class="tablewrap"><table><tr><th>লাইসেন্স কী</th><th>ডোমেইন</th><th>আউটলেট</th><th>স্ট্যাটাস</th><th>মেয়াদ</th></tr>
@forelse($licenses as $l)@php $plain = $l->plainKey(); @endphp<tr>
<td>@if($plain)<code data-key="{{ $plain }}" style="font-weight:800">SHP-••••-••••-••••</code>
<button type="button" class="btn small ghost" data-eye>👁 দেখুন</button>
<button type="button" class="btn small" data-copy="{{ $plain }}">কপি</button>
@else<code>{{ $l->key_prefix }}…</code> <small>কীটি সাপোর্ট থেকে জেনে নিন</small>@endif</td>
<td>{{ $l->domain }}</td><td>{{ $l->outlet_limit }}</td>
<td>{{ ['active'=>'সক্রিয়','revoked'=>'বাতিল','suspended'=>'স্থগিত','expired'=>'মেয়াদ শেষ'][$l->status] ?? $l->status }}</td>
<td>{{ $l->expires_at?->format('d M Y') ?? 'আজীবন' }}</td></tr>@empty<tr><td colspan="5">নেই</td></tr>@endforelse</table></div>
<script>
document.querySelectorAll('[data-eye]').forEach(function(b){b.addEventListener('click',function(){
  var s=b.closest('td').querySelector('[data-key]'),show=s.textContent.indexOf('•')>-1;
  s.textContent=show?s.dataset.key:'SHP-••••-••••-••••';b.textContent=show?'🙈 লুকান':'👁 দেখুন';});});
document.querySelectorAll('[data-copy]').forEach(function(b){b.addEventListener('click',function(){
  var old=b.textContent;function done(){b.textContent='✓ কপি হয়েছে';setTimeout(function(){b.textContent=old;},1600);}
  if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(b.dataset.copy).then(done).catch(function(){prompt('কীটি কপি করুন:',b.dataset.copy);});
  else prompt('কীটি কপি করুন:',b.dataset.copy);});});
</script>
<h2 id="invoices">ইনভয়েস</h2><div class="tablewrap"><table><tr><th>নম্বর</th><th>শিরোনাম</th><th>মোট</th><th>স্ট্যাটাস</th><th>শেষ তারিখ</th><th>অ্যাকশন</th></tr>
@forelse($invoices as $i)<tr><td>{{ $i->number }}</td><td>{{ $i->title }}</td><td>৳{{ number_format($i->total) }}</td>
<td><span class="pill {{ $i->status }}">{{ $i->status }}</span></td><td>{{ $i->due_date?->format('d M Y') ?? '—' }}</td>
<td><div class="actions"><a class="btn small pdf" href="/client/invoices/{{ $i->id }}/pdf">PDF</a>
<a class="btn small ghost" href="/client/invoices/{{ $i->id }}/print" target="_blank" rel="noopener">প্রিন্ট</a></div></td></tr>
@empty<tr><td colspan="6">নেই</td></tr>@endforelse</table></div>@endif
<h2 id="support">সাপোর্ট টিকিট</h2>
@if(!empty($tickets) && $tickets->count())<div class="tablewrap"><table><tr><th>টিকিট</th><th>স্ট্যাটাস</th><th>শেষ আপডেট</th><th>অ্যাকশন</th></tr>
@foreach($tickets as $t)<tr><td style="white-space:normal"><b>#{{ $t->id }} · {{ $t->subject }}</b></td>
<td><span class="pill ticket-{{ $t->status }}">{{ \App\Support\Tickets::statusLabel($t->status) }}</span></td>
<td>{{ $t->updated_at?->diffForHumans() }}</td><td><a class="btn small" href="/client/tickets/{{ $t->id }}">দেখুন</a></td></tr>@endforeach
</table></div><p><a href="/client/tickets">সব টিকিট দেখুন →</a></p>@endif
<form method="post" action="/client/tickets" class="form grid-form">@csrf
<label>বিষয় *<input name="subject" required maxlength="200"></label>
<label>ধরন<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected($v==='normal')>{{ $l }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">বার্তা *<textarea name="message" rows="4" required maxlength="5000"></textarea></label>
<button class="btn">টিকিট পাঠান</button></form></section>@endsection
