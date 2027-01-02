@extends('layouts.app')
@section('content')
<section class="hero">
<div>
<span class="eyebrow">বাংলাদেশের দোকানের জন্য POS সফটওয়্যার</span>
<h1>দোকানের হিসাব, স্টক আর বিল — <span class="hl">সব এক সফটওয়্যারে</span></h1>
<p class="lead">অফলাইন দোকানের জন্য শুধু POS, আর অনলাইন দোকানের জন্য POS + ওয়েবসাইট। নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল, ডেটা সম্পূর্ণ আপনার কাছে।</p>
<div class="row hero-demos"><a class="btn big" href="{{ config('shayanpos.demos.pos') }}" target="_blank" rel="noopener">পস ডেমো</a>
<a class="btn big ghost" href="{{ config('shayanpos.demos.pos_website') }}" target="_blank" rel="noopener">ওয়েবসাইট ডেমো</a></div>
<div class="ticks"><span>নিজের ডোমেইনে ইনস্টল</span><span>১৪ দিন অফলাইন সুবিধা</span><span>৭ দিনের গ্যারান্টি</span></div>
<div class="stats">
<div class="stat"><b><span data-count="2">0</span>টি</b><small>লাইভ ডেমো</small></div>
<div class="stat"><b>৳<span data-count="2000">0</span></b><small>মাসিক থেকে শুরু</small></div>
<div class="stat"><b><span data-count="7">0</span> দিন</b><small>টাকা ফেরত গ্যারান্টি</small></div>
</div>
</div>
<div class="mock" aria-hidden="true">
<div class="mock-head"><b>আজকের দোকান</b><span class="live">LIVE</span></div>
<div class="kpis">
<div class="kpi g"><small>আজকের বিক্রি</small><b>৳৪৮,২৫০</b></div>
<div class="kpi o"><small>মোট বিল</small><b>১৮৬টি</b></div>
<div class="kpi b"><small>স্টকে পণ্য</small><b>৩,৪২০</b></div>
<div class="kpi p"><small>বাকি বকেয়া</small><b>৳১২,৮০০</b></div>
</div>
<div class="chart"><i style="height:42%"></i><i style="height:58%"></i><i style="height:50%"></i><i style="height:72%"></i><i style="height:64%"></i><i style="height:88%"></i><i style="height:100%"></i></div>
<div class="chip a">বিল <b>#INV-1024</b> · ৳২,৪৫০</div>
<div class="chip b">স্টক কম: <b>৫টি পণ্য</b></div>
</div>
</section>

<div class="marquee" aria-hidden="true"><div class="marquee-track">
@foreach(['POS বিলিং','বারকোড স্ক্যান','স্টক ম্যানেজমেন্ট','বাকি হিসাব','আউটলেট সিস্টেম','লাভের রিপোর্ট','লেবেল প্রিন্ট','অনলাইন ওয়েবসাইট','COD অর্ডার','মাল্টি-ইউজার'] as $m)<span>{{ $m }}</span>@endforeach
@foreach(['POS বিলিং','বারকোড স্ক্যান','স্টক ম্যানেজমেন্ট','বাকি হিসাব','আউটলেট সিস্টেম','লাভের রিপোর্ট','লেবেল প্রিন্ট','অনলাইন ওয়েবসাইট','COD অর্ডার','মাল্টি-ইউজার'] as $m)<span>{{ $m }}</span>@endforeach
</div></div>

<section id="features">
<div class="sec-head reveal"><span class="eyebrow">ফিচার</span>
<h2>এক প্ল্যাটফর্মে <span class="hl">সব মডিউল</span></h2>
<p>বিল থেকে স্টক, বাকি থেকে রিপোর্ট — দোকানের প্রতিদিনের কাজ এক জায়গায়।</p></div>
@php
$featureTabs=[
 ['বিলিং ও POS',[
  ['POS বিলিং ও বারকোড','স্ক্যান করে মুহূর্তে বিল, থার্মাল প্রিন্টার সাপোর্ট।','M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M7 8v8M11 8v8M14 8v8M17 8v8'],
  ['হোল্ড বিল ও শিফট','বিল হোল্ড রেখে পরে শেষ করুন, শিফট অনুযায়ী ক্যাশ মিলান।','M10 5v14M14 5v14M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z'],
  ['ডিসকাউন্ট ও ভ্যাট','ফিক্সড বা পার্সেন্ট ডিসকাউন্ট, ভ্যাটসহ মোট হিসাব অটো।','M19 5L5 19M6.5 9a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM17.5 20a2.5 2.5 0 100-5 2.5 2.5 0 000 5z'],
  ['বারকোড লেবেল প্রিন্ট','পণ্যের লেবেল নিজেই প্রিন্ট করুন।','M6 3h12v18H6zM9 7v6M12 7v6M15 7v6M9 17h6'],
 ]],
 ['স্টক ও আউটলেট',[
  ['স্টক ও আউটলেট অনুযায়ী স্টক','কোন আউটলেটে কত মাল, এক নজরে দেখুন।','M12 3l8 4v10l-8 4-8-4V7l8-4zM4 7l8 4 8-4M12 11v10'],
  ['আউটলেট ও স্টক ট্রান্সফার','এক আউটলেট থেকে আরেকটিতে মাল পাঠান সহজে।','M17 3l4 4-4 4M21 7H8M7 21l-4-4 4-4M3 17h13'],
  ['কম স্টকের সতর্কতা','মাল শেষ হওয়ার আগেই জানুন, অর্ডার মিস হবে না।','M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0'],
  ['স্টকের মূল্য হিসাব','গুদামে কত টাকার মাল আছে, রিপোর্টে পরিষ্কার।','M12 2v20M17 6.5c-.8-1.2-2.6-2-5-2-3 0-5 1.6-5 3.8 0 5.4 10 2.9 10 7.4 0 2.2-2.2 3.8-5 3.8-2.5 0-4.4-.9-5.2-2.2'],
 ]],
 ['হিসাব ও রিপোর্ট',[
  ['বাকি ও কাস্টমার হিসাব','কার কাছে কত বাকি, খাতা ছাড়াই হিসাব।','M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M13 7a4 4 0 11-8 0 4 4 0 018 0zM21 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75'],
  ['বিক্রি ও লাভের রিপোর্ট','দিন, মাস, পণ্য অনুযায়ী বিক্রি ও লাভ।','M4 20V10M10 20V4M16 20v-7M22 20H2'],
  ['সাপ্লায়ার ও খরচ','সাপ্লায়ারের পাওনা আর দোকানের খরচ এক জায়গায়।','M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 20a2 2 0 100-4 2 2 0 000 4zM17 20a2 2 0 100-4 2 2 0 000 4z'],
  ['ড্যাশবোর্ডে আজকের চিত্র','আজকের বিক্রি, বিল আর বাকি খুললেই সামনে।','M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z'],
 ]],
 ['ওয়েবসাইট ও টিম',[
  ['অনলাইন ওয়েবসাইট ও COD অর্ডার','ওয়েবসাইটের অর্ডার সরাসরি POS স্টকে।','M3 12a9 9 0 109-9M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18'],
  ['১০টি ওয়েবসাইট থিম','অ্যাডমিন থেকে এক ক্লিকে থিম বদলান, প্রিভিউ দেখে তারপর চালু করুন।','M12 3l9 5-9 5-9-5 9-5zM3 13l9 5 9-5M3 18l9 5 9-5'],
  ['কুপন ও অফার','কুপন কোডে ছাড় দিন, অফারে বিক্রি বাড়ান।','M3 9V7a2 2 0 012-2h14a2 2 0 012 2v2a3 3 0 000 6v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2a3 3 0 000-6zM13 5v2M13 11v2M13 17v2'],
  ['SMS নোটিফিকেশন','অর্ডার আর বাকির খবর SMS-এ কাস্টমারের মোবাইলে।','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2zM8 9h8M8 13h5'],
  ['মাল্টি-ইউজার ও পারমিশন','ক্যাশিয়ার, ম্যানেজার — যার যা অধিকার।','M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3zM9 12l2 2 4-4'],
 ]],
];
@endphp
<div class="feat-tabs reveal" role="tablist" aria-label="ফিচার">
@foreach($featureTabs as $t=>[$tabName,$items])
<button type="button" class="feat-tab{{ $t===0 ? ' active' : '' }}" role="tab" id="feat-tab-{{ $t }}" aria-controls="feat-panel-{{ $t }}" aria-selected="{{ $t===0 ? 'true' : 'false' }}" tabindex="{{ $t===0 ? '0' : '-1' }}" data-feat-tab="{{ $t }}">{{ $tabName }}</button>
@endforeach
</div>
@foreach($featureTabs as $t=>[$tabName,$items])
<div class="feat-panel" role="tabpanel" id="feat-panel-{{ $t }}" aria-labelledby="feat-tab-{{ $t }}" data-feat-panel="{{ $t }}" @if($t!==0) hidden @endif>
<div class="grid feat-grid{{ count($items)>4 ? ' feat-grid-5' : '' }}">
@foreach($items as $i=>[$title,$desc,$path])
<div class="card feat"><div class="icon c{{ $i+1 }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg></div>
<h3>{{ $title }}</h3><p>{{ $desc }}</p></div>
@endforeach
</div></div>
@endforeach
</section>
<script>
(function(){var tabs=[].slice.call(document.querySelectorAll('[data-feat-tab]'));if(!tabs.length)return;
function show(i,focus){tabs.forEach(function(tab,j){var on=i===j;tab.classList.toggle('active',on);tab.setAttribute('aria-selected',on?'true':'false');tab.tabIndex=on?0:-1;
var panel=document.querySelector('[data-feat-panel="'+j+'"]');if(panel)panel.hidden=!on;});if(focus)tabs[i].focus();}
tabs.forEach(function(tab,i){tab.addEventListener('click',function(){show(i,false);});
tab.addEventListener('keydown',function(e){var n=null;if(e.key==='ArrowRight')n=(i+1)%tabs.length;else if(e.key==='ArrowLeft')n=(i-1+tabs.length)%tabs.length;else if(e.key==='Home')n=0;else if(e.key==='End')n=tabs.length-1;if(n!==null){e.preventDefault();show(n,true);}});});})();
</script>

<section id="clients">
<div class="sec-head reveal"><span class="eyebrow">সব ধরনের দোকান</span>
<h2>যে দোকানেই হোক, <span class="hl">ShayanPOS চলবে</span></h2></div>
<div class="logo-marquee reveal" aria-label="দোকানের ধরন">
<div class="logo-track">
@php
$shopTypes=[
 ['মুদি দোকান','<path d="M5 9h14l-1.4 10.2a2 2 0 0 1-2 1.8H8.4a2 2 0 0 1-2-1.8z"/><path d="M8.5 9L12 4l3.5 5"/><path d="M9.5 13v4M14.5 13v4"/>'],
 ['ফার্মেসি','<rect x="4" y="4" width="16" height="16" rx="4.5"/><path d="M12 8.5v7M8.5 12h7"/>'],
 ['সুপার শপ','<path d="M3 4h2.2l2.3 11.2a1.8 1.8 0 0 0 1.8 1.4h7.9a1.8 1.8 0 0 0 1.8-1.4L20.5 8H6"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/>'],
 ['কসমেটিকস','<path d="M11 4l1.6 4.9L17.5 10.5l-4.9 1.6L11 17l-1.6-4.9L4.5 10.5l4.9-1.6z"/><path d="M18.5 15.5l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8z"/>'],
 ['পোশাকের দোকান','<path d="M8.2 4.2L3.5 7.8l2.7 3.2 1.8-1.2V20h8V9.8l1.8 1.2 2.7-3.2-4.7-3.6a4.1 4.1 0 0 1-7.6 0z"/>'],
 ['ইলেকট্রনিক্স','<rect x="7" y="7" width="10" height="10" rx="2"/><rect x="10.2" y="10.2" width="3.6" height="3.6" rx="1"/><path d="M10 7V4M14 7V4M10 20v-3M14 20v-3M7 10H4M7 14H4M20 10h-3M20 14h-3"/>'],
 ['বইয়ের দোকান','<path d="M12 6.2C10 4.7 7.2 4.2 4.5 4.5v14c2.7-.3 5.5.2 7.5 1.7 2-1.5 4.8-2 7.5-1.7v-14c-2.7-.3-5.5.2-7.5 1.7z"/><path d="M12 6.2v14"/>'],
 ['হার্ডওয়্যার','<path d="M14.7 6.3a4.2 4.2 0 0 1 5.5-4l-2.9 2.9 1 2.5 2.5 1 2.9-2.9a4.2 4.2 0 0 1-5.6 4.1L7.4 20.6a2 2 0 0 1-2.8-2.8L15.3 7.1a4.2 4.2 0 0 1-.6-.8z"/>'],
 ['মোবাইল শপ','<rect x="7" y="3" width="10" height="18" rx="2.2"/><path d="M10.8 17.8h2.4"/>'],
 ['বেকারি','<path d="M4.5 20.5h15M5.5 20.5v-5.2h13v5.2"/><path d="M5.5 15.3c1.7 1.3 3.3-1.3 5 0s3.3 1.3 5 0 2.3-.9 3 0"/><path d="M12 11.5V9"/><path d="M12 4.8c.9 1.1.9 2.2 0 3.2-.9-1-.9-2.1 0-3.2z"/>'],
 ['জুয়েলারি','<path d="M7.2 4h9.6L20 9l-8 11L4 9z"/><path d="M4 9h16M12 20L8.6 9l1.9-5M12 20l3.4-11-1.9-5"/>'],
 ['অনলাইন শপ','<path d="M5.8 8h12.4l1 12.2a1.8 1.8 0 0 1-1.8 1.8H6.6a1.8 1.8 0 0 1-1.8-1.8z"/><path d="M9 10.5V6.8a3 3 0 0 1 6 0v3.7"/>'],
];
@endphp
@foreach(array_merge($shopTypes,$shopTypes) as $i=>[$shop,$icon])
<span class="shop-logo sl{{ $i%6+1 }}"><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg></i>{{ $shop }}</span>
@endforeach
</div></div></section>

<section>
<div class="sec-head reveal"><span class="eyebrow">শুরু করা সহজ</span>
<h2>তিন ধাপে <span class="hl">দোকান চালু</span></h2></div>
<div class="grid">
<div class="card step s1 reveal"><span class="num">০১</span><h3>প্যাকেজ বাছুন</h3><p>শুধু POS, নাকি POS + ওয়েবসাইট — এককালীন বা মাসিক, যেটা সুবিধা।</p></div>
<div class="card step s2 reveal"><span class="num">০২</span><h3>নিজের ডোমেইনে ইনস্টল</h3><p>আপনার ডোমেইন ও হোস্টিংয়ে আমরা ইনস্টল করে দিই, ডেটা থাকে আপনার কাছেই।</p></div>
<div class="card step s3 reveal"><span class="num">০৩</span><h3>ট্রেনিং নিয়ে বিক্রি শুরু</h3><p>১ ঘণ্টা অনলাইন ট্রেনিং আর প্রোডাক্ট আপলোড গাইডসহ শুরু করুন।</p></div>
</div></section>

<section id="demo">
<div class="sec-head reveal"><span class="eyebrow">লাইভ ডেমো</span>
<h2>দুটি ডেমো, <span class="hl">নিজে চালিয়ে দেখুন</span></h2>
<p>কেনার আগে নমুনা ডেটা দিয়ে পুরো সিস্টেম ঘুরে দেখুন।</p></div>
<div class="grid two">
<div class="card demo-card d1 reveal"><h3>ShayanPOS ডেমো</h3><p>অফলাইন দোকানের জন্য। নমুনা ডেটা দিয়ে বিল, স্টক ও রিপোর্ট চালিয়ে দেখুন।</p>
<a class="btn lime" href="{{ config('shayanpos.demos.pos') }}" target="_blank" rel="noopener">ডেমো খুলুন →</a></div>
<div class="card demo-card d2 reveal"><h3>POS + ওয়েবসাইট ডেমো</h3><p>অনলাইন দোকানের জন্য। ওয়েবসাইট থেকে অর্ডার, POS-এ স্টক সিঙ্ক।</p>
<a class="btn lime" href="{{ config('shayanpos.demos.pos_website') }}" target="_blank" rel="noopener">ডেমো খুলুন →</a></div>
</div></section>

<section id="pricing">
<div class="sec-head reveal"><span class="eyebrow">প্রাইসিং</span>
<h2>সহজ ও <span class="hl">স্বচ্ছ দাম</span></h2>
<p>এককালীন কিনুন অথবা মাসিক ভাড়ায় চালান — দুটোতেই সব ফিচার।</p>
<div class="row center"><span class="toggle-wrap">
<button class="btn toggle" data-mode="lifetime">এককালীন</button>
<button class="btn ghost toggle" data-mode="monthly">মাসিক</button></span></div></div>
<div class="grid two">
@foreach($products as $key=>$p)
<div class="card price reveal {{ $key==='pos_website' ? 'pop' : '' }}">
@if($key==='pos_website')<span class="badge">জনপ্রিয়</span>@endif
<h3>{{ $p['name'] }}</h3><p>{{ $p['tagline'] }}</p>
<p class="amount" data-lifetime="৳{{ number_format($p['lifetime_price']) }}" data-monthly="৳{{ number_format($p['monthly_price']) }}/মাস">৳{{ number_format($p['lifetime_price']) }}</p>
<ul><li class="only-lifetime">৫০% অগ্রিম, ইনস্টলের পর বাকি ৫০%</li>
<li class="only-lifetime">এক মাস ফ্রি সাপোর্ট, তারপর ৳{{ number_format($p['support_monthly']) }}/মাস</li>
<li class="only-monthly" hidden>ওয়ান-টাইম সেটআপ ফি ৳{{ number_format($p['setup_fee']) }}</li>
<li class="only-monthly" hidden>ন্যূনতম ৩ মাস, সম্পূর্ণ অগ্রিম, প্রতি মাসের ৫ তারিখ শেষ তারিখ</li>
<li class="only-monthly" hidden>বার্ষিক একবারে পেমেন্টে ২ মাস ফ্রি</li>
<li>অতিরিক্ত আউটলেট: ৳৫,০০০ এককালীন / ৳৫০০ মাসিক</li>
<li>ডোমেইন ও হোস্টিং আলাদা খরচ</li></ul>
<a class="btn {{ $key==='pos_website' ? 'lime' : '' }}" href="#order" data-choose-package="{{ $key }}">এই প্যাকেজে অর্ডার করুন</a></div>@endforeach
</div>
<div class="bonus">
<div class="card b1 reveal"><h3>🎁 বোনাস</h3><p>ফ্রি ইনস্টলেশন ও সেটআপ, ১ ঘণ্টা অনলাইন ট্রেনিং, প্রোডাক্ট আপলোড গাইড, বারকোড লেবেল সেটআপ সাহায্য।</p></div>
<div class="card b2 reveal"><h3>🛡 গ্যারান্টি</h3><p>ইনস্টলেশনের ৭ দিনের মধ্যে সফটওয়্যার কাজ না করলে সম্পূর্ণ টাকা ফেরত (শর্ত প্রযোজ্য)।</p></div>
</div></section>


<section id="testimonials">
<div class="sec-head reveal"><span class="eyebrow">দোকানদারদের কথা</span>
<h2>যারা ব্যবহার করছেন, <span class="hl">তাদের অভিজ্ঞতা</span></h2></div>
<div class="carousel reveal" data-carousel>
<div class="car-track">
@php
$quotes=[
 ['আগে খাতায় বাকি হিসাব মিলাতে রাত হয়ে যেত। এখন বিলের সাথে সাথেই বাকি আপডেট হয়ে যায়।','মুদি দোকান মালিক','ফরিদপুর','user-1.webp'],
 ['স্টক কমলে আগেই বুঝতে পারি, কোন পণ্য বেশি চলছে সেটাও রিপোর্টে পরিষ্কার দেখা যায়।','ফার্মেসি মালিক','ঢাকা','user-2.webp'],
 ['ওয়েবসাইটের অর্ডার আর দোকানের স্টক একসাথে মিলে থাকে, আলাদা হিসাব রাখতে হয় না।','অনলাইন শপ মালিক','চট্টগ্রাম','user-3.webp'],
 ['ক্যাশিয়ার বদল হলেও হিসাব ঠিক থাকে, কার পারমিশন কতটা সেটা আমি ঠিক করে দিই।','সুপার শপ মালিক','খুলনা','user-4.webp'],
 ['দুটি আউটলেটের স্টক এক জায়গা থেকে দেখি, মাল ট্রান্সফারও সহজে হয়ে যায়।','কসমেটিকস শপ মালিক','রাজশাহী','user-5.webp'],
];
@endphp
@foreach($quotes as [$q,$who,$where,$avatar])
<article class="card quote"><div class="stars">★★★★★</div><p>“{{ $q }}”</p>
<div class="q-who"><img class="q-ava" src="{{ asset('images/testimonials/'.$avatar) }}" alt="{{ $who }}" width="52" height="52" loading="lazy" decoding="async">
<div><b>{{ $who }}</b><small>{{ $where }}</small></div></div></article>
@endforeach
</div>
<div class="car-nav"><button class="car-btn" data-prev aria-label="আগের">‹</button>
<span class="car-dots"></span><button class="car-btn" data-next aria-label="পরের">›</button></div>
</div></section>

<section id="faq">
<div class="sec-head reveal"><span class="eyebrow">জিজ্ঞাসা</span>
<h2>সাধারণ <span class="hl">প্রশ্নোত্তর</span></h2></div>
<div class="reveal">
<details><summary>ডোমেইন ও হোস্টিং কার নামে থাকবে?</summary><p>আপনার নিজের নামে। <a href="https://faridpurwebhost.com" target="_blank" rel="noopener">Faridpur Web Host</a> থেকে বা নিজের পছন্দের জায়গা থেকে কিনতে পারবেন। মাসিক প্যাকেজে হোস্টিং <a href="https://faridpurwebhost.com" target="_blank" rel="noopener">Faridpur Web Host</a> থেকে কেনা বাধ্যতামূলক, ডোমেইন নয়।</p></details>
<details><summary>ইন্টারনেট না থাকলে চলবে?</summary><p>লাইসেন্স যাচাইয়ের পর ১৪ দিন অফলাইনে চলার সুযোগ থাকে, যাতে দোকান না থামে।</p></details>
<details><summary>প্রিন্টার ও বারকোড স্ক্যানার চলবে?</summary><p>সাধারণ থার্মাল প্রিন্টার ও USB বারকোড স্ক্যানার সাপোর্ট করে। কেনার আগে মডেল জানালে যাচাই করে দেব।</p></details>
<details><summary>পেমেন্ট কীভাবে করব?</summary><p>bKash, Rocket, Nagad ও BRAC Bank-এর মাধ্যমে।</p></details>
</div></section>

<section id="order">
<div class="order-card reveal{{ session('lead_success') || $errors->any() ? ' in' : '' }}">
<div class="sec-head"><span class="eyebrow">অর্ডার / যোগাযোগ</span>
<h2>আজই <span class="hl">শুরু করুন</span></h2>
<p>ফর্মটি পূরণ করুন, আমরা কল করে বিস্তারিত জানিয়ে দেব।</p></div>
@if(session('lead_success'))<script>if(window.fbq){fbq('track','Lead');}</script><div class="alert" role="status" id="leadSuccess" style="text-align:center;font-size:1.08rem;margin:0 0 20px">✅ {{ session('lead_success') }}<br><span style="font-weight:600">জরুরি হলে <a href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp-এ মেসেজ করুন</a></span></div>@endif
@if($errors->any())<div class="alert" role="alert" id="leadError" style="background:linear-gradient(120deg,#ffe3e3,#ffd2d2);border-color:#f2a3a3;color:#8c1d1d;margin:0 0 20px">⚠️ ফর্মটি পাঠানো যায়নি:<ul style="margin:6px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="post" action="/lead" class="form two-col" id="orderForm" novalidate>@csrf
<div class="chosen-package full" id="chosenPackage" aria-live="polite">
<span class="chosen-label">✓ আপনার বাছাই করা প্যাকেজ</span>
<div class="chosen-main"><b id="chosenName">ShayanPOS</b><span class="chosen-mode" id="chosenMode">এককালীন</span>
<strong id="chosenPrice">৳25,000</strong></div>
<p id="chosenDetail">৫০% অগ্রিম, ইনস্টলের পর বাকি ৫০% · এক মাস ফ্রি সাপোর্ট</p>
</div>
<label>আপনার নাম *<input name="name" @error('name') style="border-color:#e05252;box-shadow:0 0 0 4px rgba(224,82,82,.18)" data-field-error="1" @enderror required value="{{ old('name') }}"></label>
<label>দোকানের নাম<input name="shop_name" value="{{ old('shop_name') }}"></label>
<label>মোবাইল নম্বর *<input name="phone" @error('phone') style="border-color:#e05252;box-shadow:0 0 0 4px rgba(224,82,82,.18)" data-field-error="1" @enderror required value="{{ old('phone') }}"></label>
<label>ইমেইল<input type="email" name="email" @error('email') style="border-color:#e05252;box-shadow:0 0 0 4px rgba(224,82,82,.18)" data-field-error="1" @enderror value="{{ old('email') }}"></label>
<label>প্যাকেজ বদলাতে চাইলে *<select name="product" id="productSelect">
@foreach($products as $key=>$p)<option value="{{ $key }}" @selected(old('product')===$key)>{{ $p['name'] }} — {{ $p['tagline'] }}</option>@endforeach
</select></label>
<label>পেমেন্ট মডেল *<select name="billing_model" id="billingSelect">
<option value="lifetime" @selected(old('billing_model')==='lifetime')>এককালীন</option>
<option value="monthly" @selected(old('billing_model')==='monthly')>মাসিক</option></select></label>
<label class="full">ঠিকানা<input name="address" value="{{ old('address') }}" placeholder="দোকানের ঠিকানা (এলাকা, জেলা)"></label>
<label class="full">বার্তা / মেসেজ<textarea name="message" rows="3" placeholder="কিছু জানতে চাইলে লিখুন">{{ old('message') }}</textarea></label>
<input name="website" class="hp" tabindex="-1" autocomplete="off">
<button class="btn big full">পাঠান</button></form>
<script>
(function(){var form=document.getElementById('orderForm');if(!form)return;
function mark(el,bad){el.style.borderColor=bad?'#e05252':'';el.style.boxShadow=bad?'0 0 0 4px rgba(224,82,82,.18)':'';}
function go(el){el.scrollIntoView({behavior:'smooth',block:'center'});setTimeout(function(){el.focus({preventScroll:true});},450);}
var firstErr=form.querySelector('[data-field-error]')||document.getElementById('leadError');
if(firstErr){setTimeout(function(){go(firstErr);},150);}
form.addEventListener('submit',function(e){
 var bad=null;
 form.querySelectorAll('[required]').forEach(function(el){var empty=!el.value.trim();mark(el,empty);if(empty&&!bad)bad=el;});
 var em=form.querySelector('input[name=email]');
 if(em&&em.value.trim()&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em.value.trim())){mark(em,true);if(!bad)bad=em;}
 if(bad){e.preventDefault();go(bad);}
});
form.addEventListener('input',function(e){if(e.target.value&&e.target.value.trim())mark(e.target,false);});
})();
</script>
</div></section>
<script>

document.querySelectorAll('[data-carousel]').forEach(car=>{
 const track=car.querySelector('.car-track'),cards=[...track.children],dots=car.querySelector('.car-dots');
 cards.forEach((_,i)=>{const d=document.createElement('button');d.setAttribute('aria-label','স্লাইড '+(i+1));
   d.onclick=()=>cards[i].scrollIntoView({behavior:'smooth',inline:'start',block:'nearest'});dots.appendChild(d);});
 const step=()=>cards[0].offsetWidth+18;
 car.querySelector('[data-next]').onclick=()=>track.scrollBy({left:step(),behavior:'smooth'});
 car.querySelector('[data-prev]').onclick=()=>track.scrollBy({left:-step(),behavior:'smooth'});
 const sync=()=>{const i=Math.round(track.scrollLeft/step());
   [...dots.children].forEach((d,j)=>d.classList.toggle('on',j===Math.min(i,cards.length-1)));};
 track.addEventListener('scroll',()=>requestAnimationFrame(sync),{passive:true});sync();
 let timer=setInterval(auto,4200);
 function auto(){if(track.scrollLeft+track.clientWidth>=track.scrollWidth-10)track.scrollTo({left:0,behavior:'smooth'});
   else track.scrollBy({left:step(),behavior:'smooth'});}
 ['pointerdown','mouseenter'].forEach(e=>car.addEventListener(e,()=>clearInterval(timer)));
 car.addEventListener('mouseleave',()=>{clearInterval(timer);timer=setInterval(auto,4200);});
});
const PACKAGES=@json($products);
const productSelect=document.getElementById('productSelect');
const billingSelect=document.getElementById('billingSelect');
let pricingMode=billingSelect.value||'lifetime';
const fmt=n=>'৳'+Number(n).toLocaleString('en-IN');
function showChosen(){
 const p=PACKAGES[productSelect.value],m=billingSelect.value;
 document.getElementById('chosenName').textContent=p.name;
 document.getElementById('chosenMode').textContent=m==='monthly'?'মাসিক':'এককালীন';
 document.getElementById('chosenPrice').textContent=m==='monthly'?fmt(p.monthly_price)+'/মাস':fmt(p.lifetime_price);
 document.getElementById('chosenDetail').textContent=m==='monthly'
  ? 'ওয়ান-টাইম সেটআপ ফি '+fmt(p.setup_fee)+' · ন্যূনতম ৩ মাস · বার্ষিক পেমেন্টে ২ মাস ফ্রি'
  : '৫০% অগ্রিম, ইনস্টলের পর বাকি ৫০% · এক মাস ফ্রি সাপোর্ট, তারপর '+fmt(p.support_monthly)+'/মাস';
 document.querySelectorAll('[data-choose-package]').forEach(a=>
   a.closest('.price').classList.toggle('chosen',a.dataset.choosePackage===productSelect.value));
}
function setMode(m){
 pricingMode=m;billingSelect.value=m;
 document.querySelectorAll('.toggle').forEach(x=>x.classList.toggle('ghost',x.dataset.mode!==m));
 document.querySelectorAll('.amount').forEach(a=>a.textContent=a.dataset[m]);
 document.querySelectorAll('.only-lifetime').forEach(e=>e.hidden=m!=='lifetime');
 document.querySelectorAll('.only-monthly').forEach(e=>e.hidden=m!=='monthly');
 showChosen();
}
document.querySelectorAll('.toggle').forEach(b=>b.onclick=()=>setMode(b.dataset.mode));
document.querySelectorAll('[data-choose-package]').forEach(a=>a.addEventListener('click',()=>{
 productSelect.value=a.dataset.choosePackage;setMode(pricingMode);
}));
productSelect.addEventListener('change',showChosen);
billingSelect.addEventListener('change',()=>setMode(billingSelect.value));
const q=new URLSearchParams(location.search);
if(PACKAGES[q.get('package')])productSelect.value=q.get('package');
setMode(['lifetime','monthly'].includes(q.get('mode'))?q.get('mode'):pricingMode);
</script>
@endsection
