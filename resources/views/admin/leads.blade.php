@extends('admin.layout')
@section('admin')<h1>লিড</h1><div class="tablewrap"><table><tr><th>নাম</th><th>দোকান</th><th>মোবাইল</th><th>বাছাই করা প্যাকেজ</th><th>মডেল</th><th>ঠিকানা</th><th>বার্তা</th><th>স্ট্যাটাস</th><th>সময়</th></tr>
@forelse($leads as $l)<tr><td>{{ $l->name }}</td><td>{{ $l->shop_name }}</td><td>{{ $l->phone }}</td>
<td><span class="pill">{{ config('shayanpos.products.'.$l->product.'.name', $l->product) }}</span></td>
<td>{{ ($l->billing_model ?? 'lifetime') === 'monthly' ? 'মাসিক' : 'এককালীন' }}</td>
<td>{{ $l->address ?? '—' }}</td><td>{{ $l->message }}</td><td>{{ $l->status }}</td><td>{{ $l->created_at->diffForHumans() }}</td></tr>
@empty<tr><td colspan="9">কোনো লিড নেই</td></tr>@endforelse</table></div>{{ $leads->links() }}@endsection
