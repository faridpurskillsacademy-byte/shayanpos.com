<!DOCTYPE html>
<html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','ShayanPOS — দোকানের POS সফটওয়্যার')</title>
<meta name="description" content="@yield('description','ShayanPOS — বাংলাদেশের দোকানের জন্য POS বিলিং, স্টক, বাকি, আউটলেট ও অনলাইন ওয়েবসাইট সফটওয়্যার।')">
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body>
<header class="top"><a class="logo" href="/">Shayan<span>POS</span></a>
<nav><a href="/#features">ফিচার</a><a href="/#demo">ডেমো</a><a href="/#pricing">প্রাইসিং</a><a href="/#faq">জিজ্ঞাসা</a>
@auth <a href="{{ auth()->user()->role==='admin' ? '/admin' : '/client' }}">ড্যাশবোর্ড</a>
<form method="post" action="/logout" class="inline">@csrf<button>লগআউট</button></form>
@else <a href="/login">লগইন</a>@endauth
<a class="btn" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a></nav></header>
<main>@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif @yield('content')</main>
<footer><p><strong>ShayanPOS</strong> — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে।</p>
<p><a href="mailto:{{ config('shayanpos.contact_email') }}">{{ config('shayanpos.contact_email') }}</a> ·
<a href="/privacy">প্রাইভেসি</a> · <a href="/terms">শর্তাবলি</a> · <a href="/refund">রিফান্ড</a></p>
<p>© {{ date('Y') }} ShayanPOS. Developed by Md. Rabby Islam.</p></footer>
</body></html>
