@extends('admin.layout')
@section('admin')<h1>ক্লায়েন্ট সম্পাদনা</h1>
<p class="report-sub">{{ $client->shop_name }} · {{ $client->licenses_count }}টি লাইসেন্স · {{ $client->invoices_count }}টি বিল</p>
<form method="post" action="/admin/clients/{{ $client->id }}" class="form grid-form">@csrf
<label>দোকানের নাম *<input name="shop_name" required value="{{ old('shop_name',$client->shop_name) }}"></label>
<label>মালিকের নাম *<input name="owner_name" required value="{{ old('owner_name',$client->owner_name) }}"></label>
<label>মোবাইল *<input name="phone" required value="{{ old('phone',$client->phone) }}"></label>
<label>ইমেইল<input type="email" name="email" value="{{ old('email',$client->email) }}"></label>
<label>ডোমেইন *<input name="domain" required value="{{ old('domain',$client->domain) }}"><small>ডোমেইন বদলালে লাইসেন্সের ডোমেইনও অটো আপডেট হবে</small></label>
<label>প্রোডাক্ট<select name="product">
<option value="pos" @selected($client->product==='pos')>শুধু POS</option>
<option value="pos_website" @selected($client->product==='pos_website')>POS + ওয়েবসাইট</option></select></label>
<label>মডেল<select name="billing_model">
<option value="lifetime" @selected($client->billing_model==='lifetime')>এককালীন</option>
<option value="monthly" @selected($client->billing_model==='monthly')>মাসিক</option></select></label>
<label>স্ট্যাটাস<select name="status">
@foreach(['pending'=>'Pending','active'=>'Active','suspended'=>'Suspended','cancelled'=>'Cancelled'] as $v=>$l)
<option value="{{ $v }}" @selected($client->status===$v)>{{ $l }}</option>@endforeach</select></label>
<label>হোস্টিং প্রোভাইডার<input name="hosting_provider" value="{{ old('hosting_provider',$client->hosting_provider) }}"></label>
<label>সাপোর্ট মেয়াদ<input type="date" name="support_until" value="{{ $client->support_until?->format('Y-m-d') }}"></label>
<label>ডোমেইন রিনিউ<input type="date" name="domain_renew_at" value="{{ $client->domain_renew_at?->format('Y-m-d') }}"></label>
<label>হোস্টিং রিনিউ<input type="date" name="hosting_renew_at" value="{{ $client->hosting_renew_at?->format('Y-m-d') }}"></label>
<label style="grid-column:1/-1">নোট<textarea name="notes" rows="2">{{ old('notes',$client->notes) }}</textarea></label>
<div class="actions"><button class="btn">💾 সেভ করুন</button><a class="btn ghost" href="/admin/clients">ফিরে যান</a></div>
</form>@endsection
