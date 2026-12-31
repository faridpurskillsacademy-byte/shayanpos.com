@php $locale = app()->getLocale(); @endphp
@php
$flagBn = '<svg viewBox="0 0 60 40" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="60" height="40" fill="#006a4e"/><circle cx="27" cy="20" r="11" fill="#f42a41"/></svg>';
$flagEn = '<svg viewBox="0 0 60 40" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="60" height="40" fill="#012169"/><path d="M0 0l60 40M60 0L0 40" stroke="#fff" stroke-width="8"/><path d="M0 0l60 40M60 0L0 40" stroke="#C8102E" stroke-width="3"/><path d="M30 0v40M0 20h60" stroke="#fff" stroke-width="13"/><path d="M30 0v40M0 20h60" stroke="#C8102E" stroke-width="8"/></svg>';
@endphp
<div class="lang-drop" id="langDrop">
<button type="button" class="lang-btn" id="langBtn" aria-haspopup="true" aria-expanded="false" aria-label="Language / ভাষা বাছুন" title="Language / ভাষা">
<span class="flag">{!! $locale === 'en' ? $flagEn : $flagBn !!}</span><span class="lang-code">{{ $locale === 'en' ? 'EN' : 'বাংলা' }}</span>
<svg class="lang-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
</button>
<div class="lang-menu" id="langMenu" hidden role="menu">
<a href="/lang/bn" hreflang="bn" role="menuitem" class="{{ $locale === 'bn' ? 'active' : '' }}"><span class="flag">{!! $flagBn !!}</span><span class="lang-name">বাংলা</span><small>BN</small>@if($locale === 'bn')<span class="lang-check">✓</span>@endif</a>
<a href="/lang/en" hreflang="en" role="menuitem" class="{{ $locale === 'en' ? 'active' : '' }}"><span class="flag">{!! $flagEn !!}</span><span class="lang-name">English</span><small>EN</small>@if($locale === 'en')<span class="lang-check">✓</span>@endif</a>
</div>
</div>
<script>
(function(){var d=document.getElementById('langDrop'),b=document.getElementById('langBtn'),m=document.getElementById('langMenu');
if(!d||!b||!m)return;
b.addEventListener('click',function(e){e.stopPropagation();var open=m.hidden;m.hidden=!open;b.setAttribute('aria-expanded',open);d.classList.toggle('open',open);});
document.addEventListener('click',function(e){if(!d.contains(e.target)){m.hidden=true;b.setAttribute('aria-expanded','false');d.classList.remove('open');}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){m.hidden=true;b.setAttribute('aria-expanded','false');d.classList.remove('open');}});})();
</script>
