@extends('admin.layout')
@section('admin')<h1>ইনভয়েস</h1>
<form method="post" action="/admin/invoices" class="form grid-form">@csrf
<label>ক্লায়েন্ট<select name="client_id" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->shop_name }}</option>@endforeach</select></label>
<label>শিরোনাম *<input name="title" required placeholder="ShayanPOS এককালীন লাইসেন্স"></label>
<label>পরিমাণ (টাকা) *<input type="number" name="subtotal" min="0" required></label>
<label>ডিসকাউন্ট ধরন<select name="discount_type"><option value="">নেই</option><option value="percent">শতাংশ %</option><option value="fixed">নির্দিষ্ট টাকা</option></select></label>
<label>ডিসকাউন্ট মান<input type="number" name="discount_value" min="0" value="0"></label>
<label>ডিসকাউন্টের কারণ<input name="discount_reason" placeholder="লঞ্চ অফার"></label>
<label>শেষ তারিখ<input type="date" name="due_date"></label>
<button class="btn">ইনভয়েস তৈরি করুন</button></form>
<div class="tablewrap"><table><tr><th>নম্বর</th><th>ক্লায়েন্ট</th><th>শিরোনাম</th><th>মোট</th><th>ডিসকাউন্ট</th><th>স্ট্যাটাস</th><th>শেষ তারিখ</th><th>অ্যাকশন</th></tr>
@forelse($invoices as $i)<tr><td>{{ $i->number }}</td><td>{{ $i->client->shop_name }}</td><td>{{ $i->title }}</td>
<td>৳{{ number_format($i->total) }}</td><td>৳{{ number_format($i->discount_amount) }}</td><td><span class="pill {{ $i->status }}">{{ $i->status }}</span></td>
<td>{{ $i->due_date?->format('d M Y') ?? '—' }}</td>
<td><div class="actions"><a class="btn small pdf" href="/admin/invoices/{{ $i->id }}/pdf">PDF</a>
<a class="btn small ghost" href="/admin/invoices/{{ $i->id }}/print" target="_blank" rel="noopener">প্রিন্ট</a></div></td></tr>
@empty<tr><td colspan="8">কোনো ইনভয়েস নেই</td></tr>@endforelse</table></div>{{ $invoices->links() }}@endsection
