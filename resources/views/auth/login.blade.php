@extends('layouts.app')
@section('content')<section class="narrow"><div class="auth-card"><span class="eyebrow">ShayanPOS</span><h1>লগইন</h1>
<form method="post" action="/login" class="form">@csrf
<label>ইমেইল<input type="email" name="email" required value="{{ old('email') }}"></label>
@error('email')<p class="error">{{ $message }}</p>@enderror
<label>পাসওয়ার্ড<input type="password" name="password" required></label>
<label class="check"><input type="checkbox" name="remember" value="1"> মনে রাখুন</label>
<button class="btn big">লগইন করুন</button></form></div></section>@endsection
