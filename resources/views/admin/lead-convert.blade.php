@extends('admin.layout')
@section('admin')<h1>লিড থেকে ক্লায়েন্ট করুন</h1>
<p class="report-sub">{{ $lead->name }} · {{ $lead->phone }} · বাছাই করা প্যাকেজ: <b>{{ config('shayanpos.products.'.$lead->product.'.name') }}</b> ({{ ($lead->billing_model ?? 'lifetime')==='monthly' ? 'মাসিক' : 'এককালীন' }}) — তথ্য অটো বসানো আছে, শুধু ডোমেইন দিন।</p>
<form method="post" action="/admin/leads/{{ $lead->id }}/convert" class="form">@csrf
  <div class="grid-form convert-grid" style="display:grid">
    <label>দোকানের নাম *<input name="shop_name" required value="{{ old('shop_name',$lead->shop_name) }}"></label>
    <label>মালিকের নাম *<input name="owner_name" required value="{{ old('owner_name',$lead->name) }}"></label>
    <label>মোবাইল *<input name="phone" required value="{{ old('phone',$lead->phone) }}"></label>
    <label>ইমেইল<input type="email" name="email" value="{{ old('email',$lead->email) }}"></label>
    <label>ডোমেইন *<input name="domain" required value="{{ old('domain') }}" placeholder="shopname.com"><small>লাইসেন্স এই ডোমেইনেই চলবে</small></label>
    <label>প্রোডাক্ট<select name="product">
      <option value="pos" @selected($lead->product==='pos')>শুধু POS</option>
      <option value="pos_website" @selected($lead->product==='pos_website')>POS + ওয়েবসাইট</option></select></label>
    <label>মডেল<select name="billing_model">
      <option value="lifetime" @selected(($lead->billing_model ?? 'lifetime')==='lifetime')>এককালীন</option>
      <option value="monthly" @selected(($lead->billing_model ?? '')==='monthly')>মাসিক</option></select></label>
    <label>হোস্টিং প্রোভাইডার<input name="hosting_provider" value="{{ old('hosting_provider', ($lead->billing_model ?? '')==='monthly' ? 'Faridpur Web Host' : '') }}" placeholder="Faridpur Web Host">
      <small>মাসিক মডেলে FWH হোস্টিং বাধ্যতামূলক</small></label>
    <label>মাসিক হলে কত মাস<select name="months"><option value="3">৩ মাস (সর্বনিম্ন)</option><option value="6">৬ মাস</option><option value="12">১২ মাস (২ মাস ফ্রি)</option></select></label>
    <label>অতিরিক্ত আউটলেট<input type="number" name="extra_outlets" min="0" max="100" value="0"><small>লাইসেন্সে আউটলেট সীমা বাড়বে; বিলে “অতিরিক্ত আউটলেট যোগ” টেমপ্লেট চাপুন</small></label>
  </div>
  <div class="convert-checks">
    <label class="switch-row"><input type="checkbox" name="create_invoice" value="1" checked>
      <span><b>সাথে বিল (ইনভয়েস) তৈরি করুন</b><small>অটো বিল হবে + ক্লায়েন্ট ইমেইলে ইনভয়েস মেইল যাবে (PDF সহ)</small></span></label>
    <label class="switch-row"><input type="checkbox" name="create_license" value="1">
      <span><b>সাথে লাইসেন্স কী তৈরি করুন</b><small>পেমেন্ট নিশ্চিত হলেই চালু করা ভালো; কী একবারই দেখাবে</small></span></label>
    <label class="switch-row"><input type="checkbox" name="create_account" value="1" checked>
      <span><b>ক্লায়েন্ট লগইন অ্যাকাউন্ট তৈরি করুন</b><small>ক্লায়েন্ট ইমেইলে লগইন মেইল যাবে অটো-জেনারেট পাসওয়ার্ডসহ; পরে প্রোফাইল থেকে বদলে নেবে</small></span></label>
  </div>
  @include('admin._bill_builder',['initialItems'=>$defaultItems,
    'advancePercent'=>($lead->billing_model ?? 'lifetime')==='monthly' ? 100 : 50,
    'dueDate'=>now()->addDays(($lead->billing_model ?? 'lifetime')==='monthly' ? 0 : 7)->toDateString()])
  <div class="settings-actions">
    <button class="btn">✅ ক্লায়েন্ট + বিল তৈরি করুন</button>
    <a class="btn ghost" href="/admin/leads">ফিরে যান</a>
  </div>
</form>@endsection
