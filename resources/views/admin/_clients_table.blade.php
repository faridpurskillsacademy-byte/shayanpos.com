<div class="tablewrap"><table><tr><th>দোকান</th><th>মালিক</th><th>মোবাইল</th><th>ডোমেইন</th><th>প্রোডাক্ট</th><th>মডেল</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr>
@forelse($clients as $c)<tr><td>{{ $c->shop_name }}</td><td>{{ $c->owner_name }}</td><td>{{ $c->phone }}</td>
<td>{{ $c->domain }}</td><td>{{ $c->product==='pos'?'POS':'POS+ওয়েবসাইট' }}</td>
<td>{{ $c->billing_model==='lifetime'?'এককালীন':'মাসিক' }}</td><td>{{ $c->status }}</td>
<td><div class="actions"><a class="btn small ghost" href="/admin/clients/{{ $c->id }}/edit">✏️ এডিট</a>
<form method="post" action="/admin/clients/{{ $c->id }}/delete" onsubmit="return confirm('{{ $c->shop_name }} ক্লায়েন্টটি মুছে ফেলবেন? তার {{ $c->licenses_count ?? 0 }}টি লাইসেন্স ও {{ $c->invoices_count ?? 0 }}টি বিল (পেমেন্টসহ) সব মুছে যাবে। ফিরিয়ে আনা যাবে না।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form></div></td></tr>
@empty<tr><td colspan="8">কোনো ক্লায়েন্ট নেই</td></tr>@endforelse</table></div>
