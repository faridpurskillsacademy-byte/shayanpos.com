@extends('admin.layout')
@section('admin')<h1>লিড</h1>
<p class="report-sub">“ক্লায়েন্ট করুন” চাপলেই লিডের তথ্য দিয়ে ক্লায়েন্ট + প্যাকেজ অনুযায়ী অটো বিল তৈরি হবে — হাতে দাম লিখতে হবে না।</p>
<div class="tablewrap"><table><tr><th>নাম</th><th>দোকান</th><th>মোবাইল</th><th>বাছাই করা প্যাকেজ</th><th>মডেল</th><th>ঠিকানা</th><th>বার্তা</th><th>স্ট্যাটাস</th><th>সময়</th><th>অ্যাকশন</th></tr>
@forelse($leads as $l)<tr><td>{{ $l->name }}</td><td>{{ $l->shop_name }}</td><td>{{ $l->phone }}</td>
<td><span class="pill">{{ config('shayanpos.products.'.$l->product.'.name', $l->product) }}</span></td>
<td>{{ ($l->billing_model ?? 'lifetime') === 'monthly' ? 'মাসিক' : 'এককালীন' }}</td>
<td>{{ $l->address ?? '—' }}</td><td>{{ $l->message }}</td>
<td><span class="pill {{ $l->status==='converted' ? 'paid' : ($l->status==='lost' ? 'unpaid' : 'partial') }}">{{ ['new'=>'নতুন','contacted'=>'যোগাযোগ হয়েছে','converted'=>'ক্লায়েন্ট হয়েছে','lost'=>'বাদ'][$l->status] ?? $l->status }}</span></td>
<td>{{ $l->created_at->diffForHumans() }}</td>
<td><div class="actions">
@if($l->client_id)
  <a class="btn small" href="/admin/invoices?client_id={{ $l->client_id }}&new=1">🧾 বিল বানান</a>
@else
  <a class="btn small" href="/admin/leads/{{ $l->id }}/convert">✅ ক্লায়েন্ট করুন</a>
  <form method="post" action="/admin/leads/{{ $l->id }}/status" class="inline-form">@csrf
    <select name="status" onchange="this.form.submit()" title="স্ট্যাটাস বদলান">
      <option value="new" @selected($l->status==='new')>নতুন</option>
      <option value="contacted" @selected($l->status==='contacted')>যোগাযোগ হয়েছে</option>
      <option value="lost" @selected($l->status==='lost')>বাদ</option>
    </select></form>
@endif
  <a class="btn small ghost" href="/admin/leads/{{ $l->id }}/edit">✏️ এডিট</a>
  <form method="post" action="/admin/leads/{{ $l->id }}/delete" onsubmit="return confirm('{{ $l->name }}-এর লিডটি মুছে ফেলবেন?{{ $l->client_id ? ' ক্লায়েন্ট অ্যাকাউন্ট মুছবে না, শুধু লিডটি যাবে।' : '' }}')">@csrf
  <button class="btn small danger">🗑 মুছুন</button></form>
  <a class="btn small ghost" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/','',str_starts_with($l->phone,'880') ? $l->phone : '880'.ltrim($l->phone,'0')) }}">WhatsApp</a>
</div></td></tr>
@empty<tr><td colspan="10">কোনো লিড নেই</td></tr>@endforelse</table></div>{{ $leads->links() }}@endsection
