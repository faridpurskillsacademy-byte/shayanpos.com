<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
@php $seo = \App\Support\SiteSettings::all(); $canonical = rtrim($seo['canonical_base'],'/').(request()->path()==='/' ? '/' : '/'.request()->path()); $ogImage = \App\Support\SiteSettings::ogImageUrl($seo); $ogW = $seo['og_image_width'] ?: 1200; $ogH = $seo['og_image_height'] ?: 630; $ogType = $seo['og_image_mime'] ?: 'image/jpeg'; @endphp
<title>@yield('title', $seo['seo_title'])</title>
<meta name="description" content="@yield('description', $seo['seo_description'])">
@if($seo['seo_keywords'])<meta name="keywords" content="{{ $seo['seo_keywords'] }}">@endif
<meta name="robots" content="{{ $seo['robots_index']==='1' ? 'index,follow' : 'noindex,nofollow' }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="website"><meta property="og:site_name" content="ShayanPOS">
<meta property="og:title" content="{{ $seo['og_title'] ?: $seo['seo_title'] }}">
<meta property="og:description" content="{{ $seo['og_description'] ?: $seo['seo_description'] }}">
<meta property="og:url" content="{{ $canonical }}">
@if($ogImage)<meta property="og:image" content="{{ $ogImage }}"><meta property="og:image:width" content="{{ $ogW }}"><meta property="og:image:height" content="{{ $ogH }}"><meta property="og:image:type" content="{{ $ogType }}"><meta property="og:image:alt" content="ShayanPOS — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['og_title'] ?: $seo['seo_title'] }}">
<meta name="twitter:description" content="{{ $seo['og_description'] ?: $seo['seo_description'] }}">
@if($ogImage)<meta name="twitter:image" content="{{ $ogImage }}">@endif
@if($seo['google_verification'])<meta name="google-site-verification" content="{{ $seo['google_verification'] }}">@endif
@if($seo['bing_verification'])<meta name="msvalidate.01" content="{{ $seo['bing_verification'] }}">@endif
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'ShayanPOS','url'=>rtrim($seo['canonical_base'],'/'),'logo'=>rtrim($seo['canonical_base'],'/').'/images/logo.png','email'=>config('shayanpos.contact_email'),'description'=>$seo['seo_description']], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
@if($seo['gtm_id'])<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $seo['gtm_id'] }}');</script>@endif
@if($seo['ga4_id'])<script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo['ga4_id'] }}"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $seo['ga4_id'] }}');</script>@endif
@if($seo['meta_pixel_id'])<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $seo['meta_pixel_id'] }}');fbq('track','PageView');</script>@endif
@if($seo['tiktok_pixel_id'])<script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"];ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load('{{ $seo['tiktok_pixel_id'] }}');ttq.page();}(window,document,'ttq');</script>@endif
@if($seo['clarity_id'])<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","{{ $seo['clarity_id'] }}");</script>@endif
@if($seo['custom_head_script']){!! $seo['custom_head_script'] !!}@endif
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;600;700&display=swap"><link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet"></noscript>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preload" as="style" href="{{ asset('css/app.css') }}?v={{ config('shayanpos.version') }}"><link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ config('shayanpos.version') }}"></head>
<body>
@if($seo['gtm_id'])<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $seo['gtm_id'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
@if($seo['meta_pixel_id'])<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $seo['meta_pixel_id'] }}&ev=PageView&noscript=1" alt=""></noscript>@endif
<div class="topwrap"><header class="top"><a class="logo" href="/"><img class="logo-mark" src="{{ asset('images/logo-mark.svg') }}" alt="ShayanPOS logo" width="38" height="38" fetchpriority="high" decoding="async">Shayan<span>POS</span></a>
<button class="burger" id="burger" aria-label="মেনু" aria-expanded="false">☰</button>
<nav id="mainnav"><a href="/#features">ফিচার</a><a href="/#demo">ডেমো</a><a href="/#pricing">প্রাইসিং</a><a href="/#faq">জিজ্ঞাসা</a>
@auth <a href="{{ auth()->user()->role==='admin' ? '/admin' : '/client' }}">ড্যাশবোর্ড</a>
<form method="post" action="/logout" class="inline">@csrf<button>লগআউট</button></form>
@else <a href="/login">লগইন</a>@endauth
@include('partials.lang-switcher')<a class="btn lime" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a></nav></header></div>
<main>@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif @yield('content')</main>
<footer><div class="foot-grid">
<div class="foot-col foot-brand"><a class="logo" href="/"><img class="logo-mark" src="{{ asset('images/logo-mark.svg') }}" alt="ShayanPOS logo" width="38" height="38" loading="lazy" decoding="async">Shayan<span>POS</span></a>
<p><strong>ShayanPOS</strong> — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে। অফলাইন দোকানের জন্য শুধু POS, আর অনলাইন দোকানের জন্য POS + ওয়েবসাইট।</p>
<div class="foot-social">
<a class="foot-social-link facebook" href="https://www.facebook.com/shayanposbd" target="_blank" rel="noopener" aria-label="Shayan POS Facebook Page" title="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5Z"/></svg></a>
<a class="foot-social-link youtube" href="https://www.youtube.com/@ShayanPOSBD" target="_blank" rel="noopener" aria-label="Shayan POS YouTube Channel" title="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.3 5 12 5 12 5s-6.3 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.5.4 7.8.4 7.8.4s6.3 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.2V8.8L15.5 12 10 15.2Z"/></svg></a>
</div></div>
<div class="foot-col"><h4>দ্রুত লিংক</h4><ul>
<li><a href="/#features">ফিচার</a></li><li><a href="/#demo">ডেমো</a></li><li><a href="/#pricing">প্রাইসিং</a></li>
<li><a href="/#faq">জিজ্ঞাসা</a></li><li><a href="/#order">অর্ডার করুন</a></li></ul></div>
<div class="foot-col"><h4>যোগাযোগ</h4><ul class="foot-contact">
<li><a class="foot-contact-link" href="mailto:{{ config('shayanpos.contact_email') }}"><span class="foot-contact-icon mail"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg></span><span>{{ config('shayanpos.contact_email') }}</span></a></li>
<li><a class="foot-contact-link" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp +{{ config('shayanpos.whatsapp') }}"><span class="foot-contact-icon whatsapp"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2Z"/></svg></span><span>+{{ config('shayanpos.whatsapp') }}</span></a></li>
</ul>
<h4 class="foot-h2">হোস্টিং ও ডোমেইন সাপোর্ট</h4><p class="fwh-link"><a class="foot-contact-link fwh-contact-link" href="https://faridpurwebhost.com" target="_blank" rel="noopener" aria-label="Faridpur Web Host"><span class="foot-contact-icon cloud"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.5 19a4.5 4.5 0 0 1-.42-8.98 6 6 0 0 1 11.58-1.26A4.75 4.75 0 0 1 17.5 19h-11Z"/></svg></span><span>Faridpur Web Host ↗</span></a></p></div>
<div class="foot-col foot-policy"><h4>পলিসি</h4><ul>
<li><a href="/privacy">প্রাইভেসি পলিসি</a></li><li><a href="/terms">শর্তাবলি</a></li><li><a href="/refund">রিফান্ড পলিসি</a></li><li><a href="/contact">যোগাযোগ করুন</a></li><li><a href="/team">আমাদের টিম</a></li></ul></div>
</div><div class="foot-bottom"><p>© {{ date('Y') }} ShayanPOS. সর্বস্বত্ব সংরক্ষিত।</p>
<p>দোকানের হিসাব, স্টক আর বিল — সব এক সফটওয়্যারে।</p></div></footer>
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
@if($seo['custom_body_script']){!! $seo['custom_body_script'] !!}@endif
@if(app()->getLocale()==='en')<script defer src="{{ asset('js/i18n.js') }}?v={{ config('shayanpos.version') }}"></script>@endif
</body></html>
