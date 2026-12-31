@extends('layouts.app')
@section('title','পাসওয়ার্ড ভুলে গেছেন? — ShayanPOS')
@section('content')<section class="narrow auth-wrap"><div class="auth-card">
@include('auth._auth-head', ['heading' => 'পাসওয়ার্ড ভুলে গেছেন?', 'sub' => 'আপনার অ্যাকাউন্টের ইমেইল দিন — পাসওয়ার্ড রিসেটের লিংক পাঠিয়ে দেব।'])
<form method="post" action="/forgot-password" class="form">@csrf
<label>ইমেইল<input type="email" name="email" required autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}"></label>
@error('email')<p class="error">{{ $message }}</p>@enderror
<button class="btn big auth-submit">রিসেট লিংক পাঠান</button></form>
<p class="auth-foot"><a href="/login">← লগইনে ফিরুন</a></p>
</div></section>@endsection
