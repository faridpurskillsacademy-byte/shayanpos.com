@extends('admin.layout')
@section('admin')<h1>বিল সম্পাদনা</h1>
<p class="report-sub">{{ $invoice->number }} · {{ $invoice->client->shop_name }} ({{ $invoice->client->domain }}) · পরিশোধিত ৳{{ number_format($invoice->paidAmount()) }}</p>
<form method="post" action="/admin/invoices/{{ $invoice->id }}" class="form">@csrf
  <div class="grid-form" style="display:grid">
    <label>ক্লায়েন্ট<input value="{{ $invoice->client->shop_name }}" disabled><small>ক্লায়েন্ট বদলানো যাবে না</small></label>
    <label>বিলের শিরোনাম<input name="title" value="{{ old('title',$invoice->title) }}"></label>
    <label>স্ট্যাটাস<select name="status">
      @foreach(['unpaid'=>'বকেয়া','partial'=>'আংশিক','paid'=>'পরিশোধিত','draft'=>'খসড়া','cancelled'=>'বাতিল'] as $v=>$l)
      <option value="{{ $v }}" @selected($invoice->status===$v)>{{ $l }}</option>@endforeach</select>
      <small>খসড়া/বাতিল ছাড়া বাকি স্ট্যাটাস পেমেন্ট অনুযায়ী অটো হবে</small></label>
  </div>
  @include('admin._bill_builder',[
    'initialItems' => $invoice->items->map(fn($i)=>['code'=>$i->code,'description'=>$i->description,'quantity'=>$i->quantity,'unit_price'=>$i->unit_price])->all(),
    'advancePercent' => $invoice->total > 0 ? (int) round(($invoice->advance_amount ?? $invoice->total) * 100 / $invoice->total) : 100,
    'dueDate' => $invoice->due_date?->format('Y-m-d'),
    'discountType' => $invoice->discount_type, 'discountValue' => $invoice->discount_value,
    'discountReason' => $invoice->discount_reason, 'notes' => $invoice->notes])
  <div class="actions"><button class="btn">💾 বিল সেভ করুন</button><a class="btn ghost" href="/admin/invoices">ফিরে যান</a></div>
</form>
<h2 style="margin-top:34px">পেমেন্টসমূহ</h2>
<div class="tablewrap"><table><tr><th>তারিখ</th><th>পরিমাণ (৳)</th><th>পদ্ধতি</th><th>TrxID</th><th>অ্যাকশন</th></tr>
@forelse($invoice->payments as $pay)<tr>
<td colspan="4"><form method="post" action="/admin/payments/{{ $pay->id }}" class="actions" style="gap:10px">@csrf
<input type="date" name="paid_at" value="{{ $pay->paid_at?->format('Y-m-d') }}" style="max-width:170px">
<input type="number" name="amount" min="1" required value="{{ $pay->amount }}" style="max-width:140px">
<select name="method" style="max-width:170px">@foreach(['bkash'=>'bKash','nagad'=>'Nagad','rocket'=>'Rocket','bank'=>'BRAC Bank','cash'=>'নগদ'] as $v=>$l)
<option value="{{ $v }}" @selected($pay->method===$v)>{{ $l }}</option>@endforeach</select>
<input name="trxid" value="{{ $pay->trxid }}" placeholder="TrxID" style="max-width:180px">
<button class="btn small ghost">✏️ পেমেন্ট সেভ</button></form></td>
<td><form method="post" action="/admin/payments/{{ $pay->id }}/delete" onsubmit="return confirm('৳{{ number_format($pay->amount) }} পেমেন্টটি মুছে ফেলবেন? বকেয়া আবার বেড়ে যাবে।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form></td></tr>
@empty<tr><td colspan="5">কোনো পেমেন্ট নেই</td></tr>@endforelse</table></div>
@endsection
