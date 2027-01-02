<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','ShayanPOS ড্যাশবোর্ড')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet"></noscript>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ config('shayanpos.version') }}-sidebar1"></head>
<body>
@php
$user = auth()->user(); $isAdmin = $user->role === 'admin';
$icons = [
 'dash' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
 'clients' => 'M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M13 7a4 4 0 11-8 0 4 4 0 018 0zM21 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
 'key' => 'M21 2l-2 2m-7.61 7.61a5.5 5.5 0 11-7.778 7.778 5.5 5.5 0 017.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4',
 'invoice' => 'M6 2h12v20l-3-2-3 2-3-2-3 2zM9 7h6M9 11h6M9 15h4',
 'lead' => 'M22 12h-6l-2 3h-4l-2-3H2M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z',
 'ticket' => 'M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z',
 'report' => 'M3 3v18h18M8 17V9m5 8V5m5 12v-6',
 'settings' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z',
 'update' => 'M21 12a9 9 0 11-2.64-6.36M21 3v6h-6',
 'home' => 'M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2zM9 22V12h6v10',
 'logout' => 'M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9',
];
$menu = $isAdmin ? [
 ['/admin','ড্যাশবোর্ড','dash',null,'admin.dashboard'],
 ['/admin/clients','ক্লায়েন্ট','clients',null,'admin.clients'],
 ['/admin/invoices','ইনভয়েস','invoice',\App\Models\Invoice::whereIn('status',['unpaid','partial'])->count(),'admin.invoices'],
 ['/admin/leads','লিড','lead',\App\Models\Lead::where('status','new')->count(),'admin.leads'],
 ['/admin/tickets','টিকিট','ticket',\App\Models\SupportTicket::where('status','open')->count(),'admin.tickets'],
 ['/admin/reports','রিপোর্ট','report',null,'admin.reports'],
 ['/admin/releases','আপডেট / রিলিজ','update',null,'admin.releases'],
 ['#','সেটিংস','settings',null,null,[
   ['/admin/licenses','লাইসেন্স','key',null,'admin.licenses'],
   ['/admin/settings','SEO ও Tracking','settings',null,'admin.settings'],
 ]],
] : [
 ['/client','ড্যাশবোর্ড','dash',null,'client.dashboard'],
 ['/client#invoices','আমার ইনভয়েস','invoice',null,null],
 ['/client/tickets','সাপোর্ট টিকিট','ticket',null,'client.tickets'],
];
@endphp
<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar">
<a class="brand" href="/"><img class="logo-mark" src="{{ asset('images/logo-mark.svg') }}" alt="ShayanPOS logo"><b>Shayan<span>POS</span></b></a>
<div class="userbox" title="{{ $user->name }} — {{ $isAdmin ? 'সুপার অ্যাডমিন' : 'ক্লায়েন্ট' }}"><div class="avatar" aria-label="User profile">@if($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="" onerror="this.remove()">@else<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>@endif<span class="avatar-dot"></span></div>
<div class="user-meta"><b>{{ $user->name }}</b><small><span class="dot"></span>{{ $isAdmin ? 'সুপার অ্যাডমিন' : 'ক্লায়েন্ট' }}</small></div></div>
<p class="nav-label">{{ $isAdmin ? 'ম্যানেজমেন্ট' : 'আমার প্যানেল' }}</p>
<nav class="snav">
@foreach($menu as $item)
@php [$url,$label,$icon,$count,$route] = $item; $children = $item[5] ?? null;
$childActive = $children && collect($children)->contains(fn($ch) => $ch[4] && (request()->routeIs($ch[4]) || request()->routeIs($ch[4].'.*'))); @endphp
@if($children)
<div class="nav-group {{ $childActive ? 'open' : '' }}">
<button type="button" class="nav-group-btn {{ $childActive ? 'active' : '' }}" aria-expanded="{{ $childActive ? 'true' : 'false' }}">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$icon] }}"/></svg>
<span class="lbl">{{ $label }}</span>
<svg class="nav-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
</button>
<div class="nav-sub">
@foreach($children as [$curl,$clabel,$cicon,$ccount,$croute])
<a href="{{ $curl }}" class="{{ $croute && (request()->routeIs($croute) || request()->routeIs($croute.'.*')) ? 'active' : '' }}">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$cicon] }}"/></svg>
<span class="lbl">{{ $clabel }}</span></a>
@endforeach
</div>
</div>
@else
<a href="{{ $url }}" class="{{ $route && (request()->routeIs($route) || request()->routeIs($route.'.*')) ? 'active' : '' }}">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$icon] }}"/></svg>
<span class="lbl">{{ $label }}</span>@if($count)<span class="count">{{ $count }}</span>@endif</a>
@endif
@endforeach
</nav>
<div class="side-foot">
<div class="profile-menu" id="profileMenu">
<button type="button" class="profile-btn" id="profileBtn" aria-haspopup="true" aria-expanded="false" title="{{ $user->name }}">
<span class="avatar small">@if($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="" onerror="this.remove()">@else<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>@endif<span class="avatar-dot"></span></span>
<span class="profile-meta"><b>{{ $user->name }}</b><small>{{ $isAdmin ? 'সুপার অ্যাডমিন' : 'ক্লায়েন্ট' }}</small></span>
<svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 15l6-6 6 6"/></svg>
</button>
<div class="profile-drop" id="profileDrop" hidden>
<a href="{{ $isAdmin ? '/admin/profile' : '/client/profile' }}">👤 আমার প্রোফাইল</a>
<a href="{{ $isAdmin ? '/admin/profile#password' : '/client/profile#password' }}">🔐 পাসওয়ার্ড বদলান</a>
</div>
</div>
<a href="/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['home'] }}"/></svg><span>ওয়েবসাইট দেখুন</span></a>
<form method="post" action="/logout">@csrf<button type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['logout'] }}"/></svg><span>লগআউট</span></button></form>
</div>
</aside>
<div class="main">
<header class="topbar">
<button class="iconbtn" id="sideToggle" aria-label="মেনু">☰</button>
<div><h2>@yield('heading','ড্যাশবোর্ড')</h2><span class="crumb">ShayanPOS · {{ $isAdmin ? 'সুপার অ্যাডমিন' : 'ক্লায়েন্ট প্যানেল' }}</span></div>
<div class="top-actions">@include('partials.lang-switcher')<a class="btn small" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp সাপোর্ট</a></div>
</header>
<div class="content">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@yield('content')
</div>
<footer class="panel-footer">© {{ date('Y') }} ShayanPOS. {{ app()->getLocale()==='en' ? 'All rights reserved.' : 'সর্বস্বত্ব সংরক্ষিত।' }}</footer>
</div>
<script>
const toggle=document.getElementById('sideToggle');
toggle.addEventListener('click',()=>{
  if(window.innerWidth<=900){const opening=!document.body.classList.contains('side-open');document.body.classList.toggle('side-open',opening);if(opening)document.getElementById('sidebar').scrollTop=0;}
  else{document.body.classList.toggle('collapsed');localStorage.setItem('sp-side',document.body.classList.contains('collapsed')?'1':'0');}
});
document.getElementById('overlay').addEventListener('click',()=>document.body.classList.remove('side-open'));
document.querySelectorAll('.snav a').forEach(a=>a.addEventListener('click',()=>document.body.classList.remove('side-open')));
document.querySelectorAll('.nav-group-btn').forEach(b=>b.addEventListener('click',()=>{const g=b.parentElement;g.classList.toggle('open');b.setAttribute('aria-expanded',g.classList.contains('open'));}));
if(localStorage.getItem('sp-side')==='1'&&window.innerWidth>900)document.body.classList.add('collapsed');
const pBtn=document.getElementById('profileBtn'),pDrop=document.getElementById('profileDrop');
pBtn.addEventListener('click',e=>{e.stopPropagation();const open=pDrop.hidden;pDrop.hidden=!open;pBtn.setAttribute('aria-expanded',open);document.getElementById('profileMenu').classList.toggle('open',open);});
document.addEventListener('click',e=>{if(!document.getElementById('profileMenu').contains(e.target)){pDrop.hidden=true;pBtn.setAttribute('aria-expanded','false');document.getElementById('profileMenu').classList.remove('open');}});
</script>
@if(app()->getLocale()==='en')<script defer src="{{ asset('js/i18n.js') }}?v={{ config('shayanpos.version') }}"></script>@endif
</body></html>
