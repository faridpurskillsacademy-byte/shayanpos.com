@extends('layouts.app')
@section('title','লগইন — ShayanPOS')
@section('content')<section class="narrow auth-wrap"><div class="auth-card">
@include('auth._auth-head', ['heading' => 'লগইন', 'sub' => 'আপনার ShayanPOS অ্যাকাউন্টে ঢুকুন'])
<form method="post" action="/login" class="form">@csrf
<label>ইমেইল<input type="email" name="email" required autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}"></label>
@error('email')<p class="error">{{ $message }}</p>@enderror
@include('auth._password-field')
<div class="auth-row">
<label class="check"><input type="checkbox" name="remember" value="1"> মনে রাখুন</label>
<a class="forgot-link" href="/forgot-password">পাসওয়ার্ড ভুলে গেছেন?</a>
</div>
<button class="btn big auth-submit">লগইন করুন</button></form>
<p class="auth-foot">অ্যাকাউন্ট নেই? <a href="/#order">অর্ডার করুন</a> · <a href="https://wa.me/{{ config('shayanpos.whatsapp') }}" target="_blank" rel="noopener">WhatsApp-এ কথা বলুন</a></p>
</div></section>
@include('auth._eye-script')
@endsection
