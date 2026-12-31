@extends('admin.layout')
@section('admin')<h1>লিড সম্পাদনা</h1>
<form method="post" action="/admin/leads/{{ $lead->id }}" class="form grid-form">@csrf
<label>নাম *<input name="name" required value="{{ old('name',$lead->name) }}"></label>
<label>দোকান<input name="shop_name" value="{{ old('shop_name',$lead->shop_name) }}"></label>
<label>মোবাইল *<input name="phone" required value="{{ old('phone',$lead->phone) }}"></label>
<label>ইমেইল<input type="email" name="email" value="{{ old('email',$lead->email) }}"></label>
<label>প্যাকেজ<select name="product">
<option value="pos" @selected($lead->product==='pos')>ShayanPOS (শুধু POS)</option>
<option value="pos_website" @selected($lead->product==='pos_website')>POS + ওয়েবসাইট</option></select></label>
<label>মডেল<select name="billing_model">
<option value="lifetime" @selected(($lead->billing_model ?? 'lifetime')==='lifetime')>এককালীন</option>
<option value="monthly" @selected($lead->billing_model==='monthly')>মাসিক</option></select></label>
<label>স্ট্যাটাস<select name="status" @disabled($lead->client_id)>
@foreach(['new'=>'নতুন','contacted'=>'যোগাযোগ হয়েছে','converted'=>'ক্লায়েন্ট হয়েছে','lost'=>'বাদ'] as $v=>$l)
<option value="{{ $v }}" @selected($lead->status===$v)>{{ $l }}</option>@endforeach</select>
@if($lead->client_id)<input type="hidden" name="status" value="converted"><small>ক্লায়েন্ট হয়ে গেছে — স্ট্যাটাস বদলানো যাবে না</small>@endif</label>
<label style="grid-column:1/-1">ঠিকানা<input name="address" value="{{ old('address',$lead->address) }}"></label>
<label style="grid-column:1/-1">বার্তা<textarea name="message" rows="3">{{ old('message',$lead->message) }}</textarea></label>
<div class="actions"><button class="btn">💾 সেভ করুন</button><a class="btn ghost" href="/admin/leads">ফিরে যান</a></div>
</form>@endsection
