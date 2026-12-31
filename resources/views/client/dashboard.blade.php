@extends('layouts.app')
@section('content')<section><h1>ক্লায়েন্ট প্যানেল</h1>
@if(!$client)<p>আপনার অ্যাকাউন্টের সাথে এখনো কোনো দোকান যুক্ত হয়নি। যোগাযোগ করুন: {{ config('shayanpos.contact_email') }}</p>
@else<div class="card"><h3>{{ $client->shop_name }}</h3>
<p>ডোমেইন: {{ $client->domain }} · প্রোডাক্ট: {{ $client->product==='pos'?'POS':'POS+ওয়েবসাইট' }} ·
মডেল: {{ $client->billing_model==='lifetime'?'এককালীন':'মাসিক' }} · স্ট্যাটাস: {{ $client->status }}</p></div>
<h2>লাইসেন্স</h2><div class="tablewrap"><table><tr><th>ডোমেইন</th><th>আউটলেট</th><th>স্ট্যাটাস</th><th>মেয়াদ</th></tr>
@forelse($licenses as $l)<tr><td>{{ $l->domain }}</td><td>{{ $l->outlet_limit }}</td><td>{{ $l->status }}</td>
<td>{{ $l->expires_at?->format('d M Y') ?? 'আজীবন' }}</td></tr>@empty<tr><td colspan="4">নেই</td></tr>@endforelse</table></div>
<h2>ইনভয়েস</h2><div class="tablewrap"><table><tr><th>নম্বর</th><th>শিরোনাম</th><th>মোট</th><th>স্ট্যাটাস</th><th>শেষ তারিখ</th></tr>
@forelse($invoices as $i)<tr><td>{{ $i->number }}</td><td>{{ $i->title }}</td><td>৳{{ number_format($i->total) }}</td>
<td>{{ $i->status }}</td><td>{{ $i->due_date?->format('d M Y') ?? '—' }}</td></tr>
@empty<tr><td colspan="5">নেই</td></tr>@endforelse</table></div>@endif
<h2>সাপোর্ট টিকিট</h2><form method="post" action="/client/tickets" class="form">@csrf
<label>বিষয় *<input name="subject" required></label>
<label>বার্তা *<textarea name="message" rows="4" required></textarea></label>
<button class="btn">পাঠান</button></form></section>@endsection
