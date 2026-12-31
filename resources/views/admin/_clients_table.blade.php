<div class="tablewrap"><table><tr><th>দোকান</th><th>মালিক</th><th>মোবাইল</th><th>ডোমেইন</th><th>প্রোডাক্ট</th><th>মডেল</th><th>স্ট্যাটাস</th></tr>
@forelse($clients as $c)<tr><td>{{ $c->shop_name }}</td><td>{{ $c->owner_name }}</td><td>{{ $c->phone }}</td>
<td>{{ $c->domain }}</td><td>{{ $c->product==='pos'?'POS':'POS+ওয়েবসাইট' }}</td>
<td>{{ $c->billing_model==='lifetime'?'এককালীন':'মাসিক' }}</td><td>{{ $c->status }}</td></tr>
@empty<tr><td colspan="7">কোনো ক্লায়েন্ট নেই</td></tr>@endforelse</table></div>
