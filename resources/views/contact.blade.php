@extends('layouts.app')
@section('title', app()->getLocale()==='en' ? 'Contact Us — ShayanPOS' : 'যোগাযোগ করুন — ShayanPOS')
@section('description', app()->getLocale()==='en' ? 'Contact ShayanPOS for POS software, demo, pricing and support. Email, WhatsApp, Facebook and YouTube.' : 'POS সফটওয়্যার, ডেমো, প্রাইসিং ও সাপোর্টের জন্য ShayanPOS-এর সাথে যোগাযোগ করুন। ই-মেইল, WhatsApp, Facebook ও YouTube।')
@section('content')
@php($en = app()->getLocale() === 'en')
<section class="page-wrap">
<div class="contact-head">
<p class="eyebrow">{{ $en ? 'Contact Us' : 'যোগাযোগ করুন' }}</p>
<h1>{{ $en ? 'Talk to the ShayanPOS team' : 'ShayanPOS টিমের সাথে কথা বলুন' }}</h1>
<p class="page-lead">{{ $en ? 'Questions about pricing, demo, installation or support? Reach us on any channel below — we usually reply within a few hours on working days.' : 'প্রাইসিং, ডেমো, ইনস্টলেশন বা সাপোর্ট নিয়ে প্রশ্ন আছে? নিচের যেকোনো মাধ্যমে যোগাযোগ করুন — কর্মদিবসে সাধারণত কয়েক ঘণ্টার মধ্যে উত্তর দিই।' }}</p>
</div>
<div class="contact-grid">
<a class="contact-card" href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener"><span class="contact-ico whatsapp">✆</span><strong>WhatsApp</strong><span>+8801306968286</span><small>{{ $en ? 'Fastest reply — tap to chat' : 'সবচেয়ে দ্রুত উত্তর — চ্যাট শুরু করুন' }}</small></a>
<a class="contact-card" href="mailto:{{ config('shayanpos.contact_email') }}"><span class="contact-ico mail">✉</span><strong>{{ $en ? 'Email' : 'ই-মেইল' }}</strong><span>{{ config('shayanpos.contact_email') }}</span><small>{{ $en ? 'For orders, invoices and support' : 'অর্ডার, ইনভয়েস ও সাপোর্টের জন্য' }}</small></a>
<a class="contact-card" href="https://www.facebook.com/shayanposbd" target="_blank" rel="noopener"><span class="contact-ico facebook">f</span><strong>Facebook</strong><span>facebook.com/shayanposbd</span><small>{{ $en ? 'Updates, offers and inbox support' : 'আপডেট, অফার ও ইনবক্স সাপোর্ট' }}</small></a>
<a class="contact-card" href="https://www.youtube.com/@ShayanPOSBD" target="_blank" rel="noopener"><span class="contact-ico youtube">▶</span><strong>YouTube</strong><span>youtube.com/@ShayanPOSBD</span><small>{{ $en ? 'Tutorials and product demos' : 'টিউটোরিয়াল ও প্রোডাক্ট ডেমো' }}</small></a>
</div>
<div class="page-cta"><div><h2>{{ $en ? 'Want to see it first?' : 'আগে দেখে নিতে চান?' }}</h2><p>{{ $en ? 'Try the live POS demo or the POS + Website shop demo — no signup needed.' : 'লাইভ POS ডেমো অথবা POS + ওয়েবসাইট শপ ডেমো দেখুন — সাইনআপ লাগবে না।' }}</p></div>
<div class="page-cta-btns"><a class="btn lime" href="https://demo.shayanpos.com" target="_blank" rel="noopener">{{ $en ? 'POS Demo' : 'POS ডেমো' }}</a><a class="btn ghost" href="https://shopdemo.shayanpos.com" target="_blank" rel="noopener">{{ $en ? 'Shop Demo' : 'শপ ডেমো' }}</a><a class="btn ghost" href="/#order">{{ $en ? 'Order Now' : 'অর্ডার করুন' }}</a></div></div>
<p class="page-note">{{ $en ? 'ShayanPOS is a product of Faridpur Web Host, Faridpur, Bangladesh. Hosting and domain support:' : 'ShayanPOS, Faridpur Web Host-এর একটি প্রোডাক্ট, ফরিদপুর, বাংলাদেশ। হোস্টিং ও ডোমেইন সাপোর্ট:' }} <a href="https://faridpurwebhost.com" target="_blank" rel="noopener">Faridpur Web Host ↗</a></p>
</section>
@endsection
