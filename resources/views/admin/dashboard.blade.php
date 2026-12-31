@extends('admin.layout')
@section('admin')<h1>সুপার অ্যাডমিন ড্যাশবোর্ড</h1><div class="grid">
<div class="card kpi-card"><h3>{{ $activeClients }}/{{ $clients }}</h3><p>সক্রিয় / মোট ক্লায়েন্ট</p></div>
<div class="card kpi-card"><h3>{{ $licenses }}</h3><p>সক্রিয় লাইসেন্স</p></div>
<div class="card kpi-card"><h3>৳{{ number_format($dueAmount) }}</h3><p>বকেয়া ({{ $dueInvoices }}টি ইনভয়েস)</p></div>
<div class="card kpi-card"><h3>{{ $newLeads }}</h3><p>নতুন লিড</p></div>
<div class="card kpi-card"><h3>{{ $openTickets }}</h3><p>খোলা সাপোর্ট টিকিট</p></div></div>
<h2>সাম্প্রতিক ক্লায়েন্ট</h2>@include('admin._clients_table',['clients'=>$recentClients])
<h2>মেয়াদ শেষের কাছাকাছি লাইসেন্স</h2><div class="tablewrap"><table><tr><th>ডোমেইন</th><th>প্রোডাক্ট</th><th>মেয়াদ শেষ</th><th>অ্যাকশন</th></tr>
@forelse($expiring as $l)<tr><td>{{ $l->domain }}</td><td>{{ $l->product }}</td><td>{{ $l->expires_at?->format('d M Y') }}</td><td><a class="btn small ghost" href="/admin/licenses/{{ $l->id }}/edit">✏️ এডিট</a></td></tr>
@empty<tr><td colspan="4">নেই</td></tr>@endforelse</table></div>@endsection
