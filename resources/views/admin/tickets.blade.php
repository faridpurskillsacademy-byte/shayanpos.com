@extends('admin.layout')
@section('title','সাপোর্ট টিকিট — ShayanPOS')
@section('admin')
<section>
<h1>🎫 সাপোর্ট টিকিট</h1>
<p class="report-sub">ক্লায়েন্টের টিকিট দেখুন, উত্তর দিন, স্ট্যাটাস বদলান। খোলা ও জরুরি টিকিট সবার আগে আসে।</p>
<div class="grid">
<div class="card kpi-card"><h3>{{ $counts['open'] }}</h3><p>খোলা (উত্তর বাকি)</p></div>
<div class="card kpi-card"><h3>{{ $counts['answered'] }}</h3><p>উত্তর দেওয়া হয়েছে</p></div>
<div class="card kpi-card"><h3>{{ $counts['urgent'] }}</h3><p>জরুরি (চলমান)</p></div>
<div class="card kpi-card"><h3>{{ $counts['closed'] }}</h3><p>বন্ধ</p></div>
</div>

<form method="get" action="/admin/tickets" class="form grid-form" style="margin-top:22px">
<label>খুঁজুন<input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="বিষয়, দোকান, মোবাইল, ডোমেইন"></label>
<label>স্ট্যাটাস<select name="status"><option value="">সব স্ট্যাটাস</option>
@foreach(\App\Support\Tickets::statuses() as $v=>$l)<option value="{{ $v }}" @selected(($filters['status'] ?? '')===$v)>{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority"><option value="">সব গুরুত্ব</option>
@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected(($filters['priority'] ?? '')===$v)>{{ $l }}</option>@endforeach</select></label>
<label>ধরন<select name="category"><option value="">সব ধরন</option>
@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}" @selected(($filters['category'] ?? '')===$v)>{{ $l }}</option>@endforeach</select></label>
<div class="actions"><button class="btn">ফিল্টার করুন</button><a class="btn ghost" href="/admin/tickets">রিসেট</a></div>
</form>

<details class="ticket-create">
<summary>➕ ক্লায়েন্টের হয়ে নতুন টিকিট তৈরি করুন</summary>
<form method="post" enctype="multipart/form-data" action="/admin/tickets" class="form grid-form">@csrf
<label>ক্লায়েন্ট *<select name="client_id" required><option value="">— ক্লায়েন্ট বাছুন —</option>
@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->shop_name }} ({{ $c->domain }})</option>@endforeach</select></label>
<label>বিষয় *<input name="subject" required maxlength="200" placeholder="যেমন: প্রিন্টারে বিল আসছে না"></label>
<label>ধরন<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected($v==='normal')>{{ $l }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">বার্তা *<textarea name="message" rows="3" required maxlength="5000"></textarea></label>
<div style="grid-column:1/-1">@include('tickets._attach-input')</div>
<button class="btn">টিকিট তৈরি করুন</button>
</form>
</details>

<div class="tablewrap"><table>
<tr><th>টিকিট</th><th>ক্লায়েন্ট</th><th>ধরন</th><th>গুরুত্ব</th><th>স্ট্যাটাস</th><th>উত্তর</th><th>শেষ আপডেট</th><th>অ্যাকশন</th></tr>
@forelse($tickets as $t)
<tr>
<td style="white-space:normal;min-width:220px"><b>#{{ $t->id }} · {{ $t->subject }}</b><br><small>{{ \Illuminate\Support\Str::limit($t->message, 70) }}</small></td>
<td style="white-space:normal">{{ $t->client?->shop_name ?? $t->user?->name ?? '—' }}<br><small>{{ $t->client?->owner_name }} {{ $t->client?->phone }}</small></td>
<td>{{ \App\Support\Tickets::categoryLabel($t->category) }}</td>
<td><span class="pill prio-{{ $t->priority ?? 'normal' }}">{{ \App\Support\Tickets::priorityLabel($t->priority) }}</span></td>
<td><span class="pill ticket-{{ $t->status }}">{{ \App\Support\Tickets::statusLabel($t->status) }}</span></td>
<td>{{ $t->replies_count }}</td>
<td>{{ $t->updated_at?->diffForHumans() }}</td>
<td><div class="actions"><a class="btn small" href="/admin/tickets/{{ $t->id }}">দেখুন / উত্তর</a>
<a class="btn small ghost" href="/admin/tickets/{{ $t->id }}/edit">✏️ এডিট</a>
<form method="post" action="/admin/tickets/{{ $t->id }}/delete" onsubmit="return confirm('#{{ $t->id }} টিকিটটি মুছে ফেলবেন? সব উত্তরও মুছে যাবে।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form></div></td>
</tr>
@empty<tr><td colspan="8">কোনো টিকিট নেই। ক্লায়েন্ট প্যানেল থেকে টিকিট এলে এখানে দেখা যাবে।</td></tr>@endforelse
</table></div>
{{ $tickets->links() }}
</section>
@endsection
