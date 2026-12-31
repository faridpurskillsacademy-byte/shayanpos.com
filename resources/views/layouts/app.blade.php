<!DOCTYPE html>
<html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','ShayanPOS — দোকানের POS সফটওয়্যার')</title>
<meta name="description" content="@yield('description','ShayanPOS — বাংলাদেশের দোকানের জন্য POS বিলিং, স্টক, বাকি, আউটলেট ও অনলাইন ওয়েবসাইট সফটওয়্যার।')">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@600;700;800&family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ config('shayanpos.version') }}"></head>
<body>
<div class="topwrap"><header class="top"><a class="logo" href="/"><img class="logo-mark" src="{{ asset('images/logo-mark.svg') }}" alt="ShayanPOS logo">Shayan<span>POS</span></a>
<button class="burger" id="burger" aria-label="মেনু" aria-expanded="false">☰</button>
<nav id="mainnav"><a href="/#features">ফিচার</a><a href="/#demo">ডেমো</a><a href="/#pricing">প্রাইসিং</a><a href="/#faq">জিজ্ঞাসা</a>
@auth <a href="{{ auth()->user()->role==='admin' ? '/admin' : '/client' }}">ড্যাশবোর্ড</a>
<form method="post" action="/logout" class="inline">@csrf<button>লগআউট</button></form>
@else <a href="/login">লগইন</a>@endauth
<a class="btn lime" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a></nav></header></div>
<main>@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif @yield('content')</main>
<footer><a class="logo" href="/"><img class="logo-mark" src="{{ asset('images/logo-mark.svg') }}" alt="ShayanPOS logo">Shayan<span>POS</span></a>
<p><strong>ShayanPOS</strong> — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে।</p>
<p><a href="mailto:{{ config('shayanpos.contact_email') }}">{{ config('shayanpos.contact_email') }}</a> ·
<a href="/privacy">প্রাইভেসি</a> · <a href="/terms">শর্তাবলি</a> · <a href="/refund">রিফান্ড</a></p>
<p>© {{ date('Y') }} ShayanPOS.</p></footer>
<script>
const burger=document.getElementById('burger'),nav=document.getElementById('mainnav');
burger.addEventListener('click',()=>{const open=nav.classList.toggle('open');burger.setAttribute('aria-expanded',open);burger.textContent=open?'✕':'☰';});
nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');burger.textContent='☰';}));
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
document.querySelectorAll('[data-count]').forEach(el=>{
  const target=parseFloat(el.dataset.count),suffix=el.dataset.suffix||'';
  const cio=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;cio.disconnect();
    const t0=performance.now();const tick=t=>{const p=Math.min((t-t0)/1200,1);
      el.textContent=Math.round(target*(1-Math.pow(1-p,3))).toLocaleString('en-IN')+suffix;
      if(p<1)requestAnimationFrame(tick);};requestAnimationFrame(tick);}),{threshold:.4});
  cio.observe(el);
});
</script>
</body></html>
