@extends('admin.layout')
@section('admin')<h1>লিড</h1><div class="tablewrap"><table><tr><th>নাম</th><th>দোকান</th><th>মোবাইল</th><th>প্রোডাক্ট</th><th>বার্তা</th><th>স্ট্যাটাস</th><th>সময়</th></tr>
@forelse($leads as $l)<tr><td>{{ $l->name }}</td><td>{{ $l->shop_name }}</td><td>{{ $l->phone }}</td>
<td>{{ $l->product }}</td><td>{{ $l->message }}</td><td>{{ $l->status }}</td><td>{{ $l->created_at->diffForHumans() }}</td></tr>
@empty<tr><td colspan="7">কোনো লিড নেই</td></tr>@endforelse</table></div>{{ $leads->links() }}@endsection
