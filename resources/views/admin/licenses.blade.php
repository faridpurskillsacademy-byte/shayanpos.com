@extends('admin.layout')
@section('admin')<h1>লাইসেন্স</h1>
@if($newKey)<div class="alert">নতুন লাইসেন্স কী: <strong>{{ $newKey }}</strong><br>এটি এখনই ক্লায়েন্টকে দিন — পরে আর দেখা যাবে না।</div>@endif
<form method="post" action="/admin/licenses" class="form grid-form">@csrf
<label>ক্লায়েন্ট<select name="client_id" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->shop_name }} ({{ $c->domain }})</option>@endforeach</select></label>
<label>আউটলেট সীমা<input type="number" name="outlet_limit" value="1" min="1" required></label>
<label>মেয়াদ শেষ (মাসিক হলে)<input type="date" name="expires_at"></label>
<button class="btn">লাইসেন্স তৈরি করুন</button></form>
<div class="tablewrap"><table><tr><th>কী</th><th>ডোমেইন</th><th>প্রোডাক্ট</th><th>ধরন</th><th>আউটলেট</th><th>স্ট্যাটাস</th><th>মেয়াদ</th><th>শেষ যাচাই</th></tr>
@forelse($licenses as $l)<tr><td>{{ $l->key_prefix }}…</td><td>{{ $l->domain }}</td><td>{{ $l->product }}</td>
<td>{{ $l->type }}</td><td>{{ $l->outlet_limit }}</td><td>{{ $l->status }}</td>
<td>{{ $l->expires_at?->format('d M Y') ?? 'আজীবন' }}</td><td>{{ $l->last_verified_at?->diffForHumans() ?? '—' }}</td></tr>
@empty<tr><td colspan="8">কোনো লাইসেন্স নেই</td></tr>@endforelse</table></div>{{ $licenses->links() }}@endsection
