@extends('admin.layout')
@section('admin')<h1>লাইসেন্স</h1>
<style>
.lic-key{font-family:ui-monospace,Menlo,Consolas,monospace;font-weight:800;letter-spacing:.4px;background:#f2f8ec;border:1.5px dashed #9ed07a;border-radius:10px;padding:5px 10px;display:inline-block}
.lic-old{color:#9a3d00;font-weight:700;font-size:14px}
.pill.active{background:#c9f5d8;color:#065f46}.pill.revoked{background:#ffd3d3;color:#7f1d1d}
.pill.suspended{background:#fff0bf;color:#7a5200}.pill.expired{background:#ffe3d3;color:#9a3d00}
.btn.danger{background:linear-gradient(120deg,#e11d48,#f06423);box-shadow:0 9px 20px rgba(225,29,72,.3)}
.lic-actions{display:flex;gap:7px;flex-wrap:wrap}.lic-actions form{margin:0}
</style>
@if($newKey)<div class="alert">লাইসেন্স কী: <span class="lic-key">{{ $newKey }}</span>
<button type="button" class="btn small" data-copy="{{ $newKey }}">কপি করুন</button><br>
এই কী এই পেজ থেকেই পরে আবার দেখা ও কপি করা যাবে — ক্লায়েন্টকে পাঠিয়ে দিন।</div>@endif
<form method="post" action="/admin/licenses" class="form grid-form">@csrf
<label>ক্লায়েন্ট<select name="client_id" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->shop_name }} ({{ $c->domain }})</option>@endforeach</select></label>
<label>আউটলেট সীমা<input type="number" name="outlet_limit" value="1" min="1" required></label>
<label>মেয়াদ শেষ (মাসিক হলে)<input type="date" name="expires_at"></label>
<button class="btn">লাইসেন্স তৈরি করুন</button></form>
<div class="tablewrap"><table><tr><th>লাইসেন্স কী</th><th>দোকান / ডোমেইন</th><th>প্রোডাক্ট</th><th>ধরন</th><th>আউটলেট</th><th>স্ট্যাটাস</th><th>মেয়াদ</th><th>শেষ যাচাই</th><th>অ্যাকশন</th></tr>
@forelse($licenses as $l)
@php $plain = $l->plainKey(); @endphp
<tr>
<td>@if($plain)<span class="lic-key" data-key="{{ $plain }}">SHP-••••-••••-••••</span>
<div class="lic-actions" style="margin-top:6px">
<button type="button" class="btn small ghost" data-eye>👁 দেখুন</button>
<button type="button" class="btn small" data-copy="{{ $plain }}">কপি</button></div>
@else<span class="lic-key">{{ $l->key_prefix }}…</span><br>
<span class="lic-old">আগের সিস্টেমের কী — দেখা যাবে না।<br>নতুন কী পেতে Regenerate করুন।</span>@endif</td>
<td><b>{{ $l->client?->shop_name ?? '—' }}</b><br>{{ $l->domain }}</td>
<td>{{ $l->product === 'pos_website' ? 'POS + ওয়েবসাইট' : 'শুধু POS' }}</td>
<td>{{ $l->type === 'monthly' ? 'মাসিক' : 'এককালীন' }}</td><td>{{ $l->outlet_limit }}</td>
<td><span class="pill {{ $l->status }}">{{ ['active'=>'সক্রিয়','revoked'=>'বাতিল','suspended'=>'স্থগিত','expired'=>'মেয়াদ শেষ'][$l->status] ?? $l->status }}</span>
@if($l->revoked_at)<br><small>{{ $l->revoked_at->format('d M Y') }}</small>@endif</td>
<td>{{ $l->expires_at?->format('d M Y') ?? 'আজীবন' }}</td>
<td>{{ $l->last_verified_at?->diffForHumans() ?? '—' }}</td>
<td><div class="lic-actions">
<form method="post" action="/admin/licenses/{{ $l->id }}/regenerate" onsubmit="return confirm('নতুন লাইসেন্স কী তৈরি হবে, পুরোনো কী এখন থেকে আর কাজ করবে না।{{ $l->status === 'revoked' ? ' বাতিল লাইসেন্সটি আবার সক্রিয় হবে।' : '' }} ক্লায়েন্টকে নতুন কী দিতে হবে। নিশ্চিত?')">@csrf
<button class="btn small ghost">↻ Regenerate</button></form>
<a class="btn small ghost" href="/admin/licenses/{{ $l->id }}/edit">✏️ এডিট</a>
<form method="post" action="/admin/licenses/{{ $l->id }}/delete" onsubmit="return confirm('{{ $l->domain }}-এর লাইসেন্সটি পুরোপুরি মুছে ফেলবেন? এই কী দিয়ে সফটওয়্যার আর চলবে না, ফিরিয়ে আনা যাবে না।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form>
@if($l->status !== 'revoked')
<form method="post" action="/admin/licenses/{{ $l->id }}/revoke" onsubmit="return confirm('এই লাইসেন্স বাতিল (revoke) করলে এই কী দিয়ে সফটওয়্যার আর চলবে না। নিশ্চিত?')">@csrf
<button class="btn small danger">✕ Revoke</button></form>
@endif
</div></td></tr>
@empty<tr><td colspan="9">কোনো লাইসেন্স নেই</td></tr>@endforelse</table></div>{{ $licenses->links() }}
<script>
document.querySelectorAll('[data-eye]').forEach(function(b){b.addEventListener('click',function(){
  var s=b.closest('td').querySelector('[data-key]');
  var show=s.textContent.indexOf('•')>-1;
  s.textContent=show?s.dataset.key:'SHP-••••-••••-••••';
  b.textContent=show?'🙈 লুকান':'👁 দেখুন';
});});
document.querySelectorAll('[data-copy]').forEach(function(b){b.addEventListener('click',function(){
  var t=b.dataset.copy, old=b.textContent;
  function done(){b.textContent='✓ কপি হয়েছে';setTimeout(function(){b.textContent=old;},1600);}
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(done).catch(function(){fallback();});}
  else fallback();
  function fallback(){var i=document.createElement('textarea');i.value=t;document.body.appendChild(i);i.select();
    try{document.execCommand('copy');done();}catch(e){prompt('কীটি কপি করুন:',t);}i.remove();}
});});
</script>
@endsection
