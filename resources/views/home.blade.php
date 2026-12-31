@extends('layouts.app')
@section('content')
<section class="hero"><h1>দোকানের হিসাব, স্টক আর বিল — সব এক সফটওয়্যারে</h1>
<p>অফলাইন দোকানের জন্য শুধু POS, আর অনলাইন দোকানের জন্য POS + ওয়েবসাইট। নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল, ডেটা সম্পূর্ণ আপনার কাছে।</p>
<div class="row"><a class="btn big" href="{{ config('shayanpos.demos.pos') }}" target="_blank" rel="noopener">POS ডেমো দেখুন</a>
<a class="btn big ghost" href="{{ config('shayanpos.demos.pos_website') }}" target="_blank" rel="noopener">POS + ওয়েবসাইট ডেমো</a></div></section>

<section id="features"><h2>ফিচার</h2><div class="grid">
@foreach(['POS বিলিং ও বারকোড','স্টক ও আউটলেট অনুযায়ী স্টক','বাকি ও কাস্টমার হিসাব','আউটলেট ও স্টক ট্রান্সফার','বিক্রি ও লাভের রিপোর্ট','বারকোড লেবেল প্রিন্ট','মাল্টি-ইউজার ও পারমিশন','অনলাইন ওয়েবসাইট ও COD অর্ডার'] as $f)
<div class="card"><h3>{{ $f }}</h3></div>@endforeach</div></section>

<section id="demo"><h2>দুটি ডেমো, নিজে চালিয়ে দেখুন</h2><div class="grid two">
<div class="card"><h3>ShayanPOS ডেমো</h3><p>অফলাইন দোকানের জন্য। নমুনা ডেটা দিয়ে বিল, স্টক ও রিপোর্ট চালিয়ে দেখুন।</p>
<a class="btn" href="{{ config('shayanpos.demos.pos') }}" target="_blank" rel="noopener">ডেমো খুলুন</a></div>
<div class="card"><h3>POS + ওয়েবসাইট ডেমো</h3><p>অনলাইন দোকানের জন্য। ওয়েবসাইট থেকে অর্ডার, POS-এ স্টক সিঙ্ক।</p>
<a class="btn" href="{{ config('shayanpos.demos.pos_website') }}" target="_blank" rel="noopener">ডেমো খুলুন</a></div></div></section>

<section id="pricing"><h2>প্রাইসিং</h2>
<div class="row center"><button class="btn toggle" data-mode="lifetime">এককালীন</button>
<button class="btn ghost toggle" data-mode="monthly">মাসিক</button></div>
<div class="grid two">
@foreach($products as $key=>$p)
<div class="card price"><h3>{{ $p['name'] }}</h3><p>{{ $p['tagline'] }}</p>
<p class="amount" data-lifetime="৳{{ number_format($p['lifetime_price']) }}" data-monthly="৳{{ number_format($p['monthly_price']) }}/মাস">৳{{ number_format($p['lifetime_price']) }}</p>
<ul><li class="only-lifetime">৫০% অগ্রিম, ইনস্টলের পর বাকি ৫০%</li>
<li class="only-lifetime">১ মাস ফ্রি সাপোর্ট, তারপর ৳{{ number_format($p['support_monthly']) }}/মাস</li>
<li class="only-monthly" hidden>ওয়ান-টাইম সেটআপ ফি ৳{{ number_format($p['setup_fee']) }}</li>
<li class="only-monthly" hidden>ন্যূনতম ৩ মাস, সম্পূর্ণ অগ্রিম, প্রতি মাসের ৫ তারিখ শেষ তারিখ</li>
<li class="only-monthly" hidden>বার্ষিক একবারে পেমেন্টে ২ মাস ফ্রি</li>
<li>অতিরিক্ত আউটলেট: ৳৫,০০০ এককালীন / ৳৫০০ মাসিক</li>
<li>ডোমেইন ও হোস্টিং আলাদা খরচ</li></ul>
<a class="btn" href="#order">অর্ডার করুন</a></div>@endforeach</div>
<p class="note">বোনাস: ফ্রি ইনস্টলেশন ও সেটআপ, ১ ঘণ্টা অনলাইন ট্রেনিং, প্রোডাক্ট আপলোড গাইড, বারকোড লেবেল সেটআপ সাহায্য।
গ্যারান্টি: ইনস্টলেশনের ৭ দিনের মধ্যে সফটওয়্যার কাজ না করলে সম্পূর্ণ টাকা ফেরত (শর্ত প্রযোজ্য)।</p></section>

<section id="faq"><h2>সাধারণ জিজ্ঞাসা</h2>
<details><summary>ডোমেইন ও হোস্টিং কার নামে থাকবে?</summary><p>আপনার নিজের নামে। Faridpur Web Host থেকে বা নিজের পছন্দের জায়গা থেকে কিনতে পারবেন। মাসিক প্যাকেজে হোস্টিং Faridpur Web Host থেকে কেনা বাধ্যতামূলক, ডোমেইন নয়।</p></details>
<details><summary>ইন্টারনেট না থাকলে চলবে?</summary><p>লাইসেন্স যাচাইয়ের পর ১৪ দিন অফলাইনে চলার সুযোগ থাকে, যাতে দোকান না থামে।</p></details>
<details><summary>প্রিন্টার ও বারকোড স্ক্যানার চলবে?</summary><p>সাধারণ থার্মাল প্রিন্টার ও USB বারকোড স্ক্যানার সাপোর্ট করে। কেনার আগে মডেল জানালে যাচাই করে দেব।</p></details>
<details><summary>পেমেন্ট কীভাবে করব?</summary><p>bKash, Rocket, Nagad ও BRAC Bank-এর মাধ্যমে।</p></details></section>

<section id="order"><h2>অর্ডার / যোগাযোগ</h2>
<form method="post" action="/lead" class="form">@csrf
<label>আপনার নাম *<input name="name" required value="{{ old('name') }}"></label>
<label>দোকানের নাম<input name="shop_name" value="{{ old('shop_name') }}"></label>
<label>মোবাইল নম্বর *<input name="phone" required value="{{ old('phone') }}"></label>
<label>ইমেইল<input type="email" name="email" value="{{ old('email') }}"></label>
<label>কোনটি চান? *<select name="product"><option value="pos">শুধু POS</option>
<option value="pos_website">POS + ওয়েবসাইট</option></select></label>
<label>বার্তা<textarea name="message" rows="3">{{ old('message') }}</textarea></label>
<input name="website" class="hp" tabindex="-1" autocomplete="off">
<button class="btn big">পাঠান</button></form></section>
<script>
document.querySelectorAll('.toggle').forEach(b=>b.onclick=()=>{
 const m=b.dataset.mode;
 document.querySelectorAll('.toggle').forEach(x=>x.classList.toggle('ghost',x!==b));
 document.querySelectorAll('.amount').forEach(a=>a.textContent=a.dataset[m]);
 document.querySelectorAll('.only-lifetime').forEach(e=>e.hidden=m!=='lifetime');
 document.querySelectorAll('.only-monthly').forEach(e=>e.hidden=m!=='monthly');
});
</script>
@endsection
