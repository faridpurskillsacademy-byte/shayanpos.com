@extends('layouts.app')
@section('title', app()->getLocale()==='en' ? 'Our Team — ShayanPOS' : 'আমাদের টিম — ShayanPOS')
@section('description', app()->getLocale()==='en' ? 'Meet the ShayanPOS team — developers, designers, SEO, video and marketing specialists from Faridpur, Bangladesh.' : 'ShayanPOS টিমের সাথে পরিচিত হোন — ফরিদপুর, বাংলাদেশের ডেভেলপার, ডিজাইনার, SEO, ভিডিও ও মার্কেটিং বিশেষজ্ঞরা।')
@section('content')
@php($en = app()->getLocale() === 'en')
<section class="page-wrap">
<div class="team-head">
<p class="eyebrow">{{ $en ? 'Our Team' : 'আমাদের টিম' }}</p>
<h1>{{ $en ? 'The people behind ShayanPOS' : 'ShayanPOS-এর পেছনের মানুষগুলো' }}</h1>
<p class="page-lead">{{ $en ? 'A small, focused team from Faridpur building POS and online-shop software for Bangladeshi businesses — development, design, SEO, video and marketing, all in-house.' : 'ফরিদপুরের ছোট্ট কিন্তু মনোযোগী একটি টিম — বাংলাদেশি ব্যবসার জন্য POS ও অনলাইন শপ সফটওয়্যার বানাচ্ছি। ডেভেলপমেন্ট, ডিজাইন, SEO, ভিডিও ও মার্কেটিং — সবই নিজেদের টিমে।' }}</p>
</div>
<div class="team-grid">
<div class="team-card"><img class="team-photo" src="/images/team/md-rabby-islam.jpg" alt="Md. Rabby Islam" width="480" height="480" loading="lazy" decoding="async"><strong>Md. Rabby Islam</strong><span>{{ $en ? 'Founder & Team Lead' : 'প্রতিষ্ঠাতা ও টিম লিড' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/johorul-islam.jpg" alt="Johorul Islam" width="480" height="480" loading="lazy" decoding="async"><strong>Johorul Islam</strong><span>{{ $en ? 'Web Developer' : 'ওয়েব ডেভেলপার' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/riad-hasan.jpg" alt="Riad Hasan" width="480" height="480" loading="lazy" decoding="async"><strong>Riad Hasan</strong><span>{{ $en ? 'WordPress Developer' : 'WordPress ডেভেলপার' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/benjir-ahammad.jpg" alt="Benjir Ahammad" width="480" height="480" loading="lazy" decoding="async"><strong>Benjir Ahammad</strong><span>{{ $en ? 'Laravel Developer' : 'Laravel ডেভেলপার' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/tanvir-rahman-tisan.jpg" alt="Tanvir Rahman Tisan" width="480" height="480" loading="lazy" decoding="async"><strong>Tanvir Rahman Tisan</strong><span>{{ $en ? 'Web Developer' : 'ওয়েব ডেভেলপার' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/ajmir-hossain-tuhin.jpg" alt="Ajmir Hossain Tuhin" width="480" height="480" loading="lazy" decoding="async"><strong>Ajmir Hossain Tuhin</strong><span>{{ $en ? 'SEO Expert' : 'SEO এক্সপার্ট' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/anisul-haque.jpg" alt="Anisul Haque" width="480" height="480" loading="lazy" decoding="async"><strong>Anisul Haque</strong><span>{{ $en ? 'Graphic, UI/UX & Video Editor' : 'গ্রাফিক, UI/UX ও ভিডিও এডিটর' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/sheikh-sohel.jpg" alt="Sheikh Sohel" width="480" height="480" loading="lazy" decoding="async"><strong>Sheikh Sohel</strong><span>{{ $en ? 'Video Editor' : 'ভিডিও এডিটর' }}</span></div>
<div class="team-card"><img class="team-photo" src="/images/team/mortazul-islam.jpg" alt="Mortazul Islam" width="480" height="480" loading="lazy" decoding="async"><strong>Mortazul Islam</strong><span>{{ $en ? 'Marketing Expert' : 'মার্কেটিং এক্সপার্ট' }}</span></div>
</div>
<div class="page-cta"><div><h2>{{ $en ? 'Work with us' : 'আমাদের সাথে কাজ করুন' }}</h2><p>{{ $en ? 'Tell us about your shop and we will suggest the right package.' : 'আপনার দোকানের কথা বলুন, সঠিক প্যাকেজটি সাজেস্ট করে দেব।' }}</p></div>
<div class="page-cta-btns"><a class="btn lime" href="/contact">{{ $en ? 'Contact Us' : 'যোগাযোগ করুন' }}</a><a class="btn ghost" href="/#pricing">{{ $en ? 'See Pricing' : 'প্রাইসিং দেখুন' }}</a></div></div>
</section>
@endsection
