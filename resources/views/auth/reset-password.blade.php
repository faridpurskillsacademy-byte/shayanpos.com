@extends('layouts.app')
@section('title','নতুন পাসওয়ার্ড সেট করুন — ShayanPOS')
@section('content')<section class="narrow auth-wrap"><div class="auth-card">
@include('auth._auth-head', ['heading' => 'নতুন পাসওয়ার্ড সেট করুন', 'sub' => 'কমপক্ষে ৮ অক্ষরের নতুন পাসওয়ার্ড দিন।'])
<form method="post" action="/reset-password" class="form">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label>ইমেইল<input type="email" name="email" required autocomplete="email" placeholder="you@example.com" value="{{ old('email', $email) }}"></label>
@error('email')<p class="error">{{ $message }}</p>@enderror
@include('auth._password-field', ['label' => 'নতুন পাসওয়ার্ড', 'autocomplete' => 'new-password', 'placeholder' => 'নতুন পাসওয়ার্ড দিন'])
@error('password')<p class="error">{{ $message }}</p>@enderror
@include('auth._password-field', ['label' => 'পাসওয়ার্ড আবার দিন', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'placeholder' => 'আবার একই পাসওয়ার্ড দিন'])
<button class="btn big auth-submit">পাসওয়ার্ড বদলান</button></form>
<p class="auth-foot"><a href="/login">← লগইনে ফিরুন</a></p>
</div></section>
@include('auth._eye-script')
@endsection
