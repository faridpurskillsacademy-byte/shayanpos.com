@extends('layouts.panel')
@section('heading','ক্লায়েন্ট প্যানেল')
@section('content')<section><h1>ক্লায়েন্ট প্যানেল</h1>
@if(!$client)<p>আপনার অ্যাকাউন্টের সাথে এখনো কোনো দোকান যুক্ত হয়নি। যোগাযোগ করুন: {{ config('shayanpos.contact_email') }}</p>
@else<div class="card"><h3>{{ $client->shop_name }}</h3>
<p>ডোমেইন: {{ $client->domain }} · প্রোডাক্ট: {{ $client->product==='pos'?'POS':'POS+ওয়েবসাইট' }} ·
মডেল: {{ $client->billing_model==='lifetime'?'এককালীন':'মাসিক' }} · স্ট্যাটাস: {{ $client->status }}</p></div>
<h2>লাইসেন্স</h2><div class="tablewrap"><table><tr><th>ডোমেইন</th><th>আউটলেট</th><th>স্ট্যাটাস</th><th>মেয়াদ</th></tr>
@forelse($licenses as $l)<tr><td>{{ $l->domain }}</td><td>{{ $l->outlet_limit }}</td><td>{{ $l->status }}</td>
<td>{{ $l->expires_at?->format('d M Y') ?? 'আজীবন' }}</td></tr>@empty<tr><td colspan="4">নেই</td></tr>@endforelse</table></div>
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
