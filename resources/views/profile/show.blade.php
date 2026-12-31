@extends('layouts.panel')
@section('title','আমার প্রোফাইল — ShayanPOS')
@section('heading','আমার প্রোফাইল')
@section('content')
@php $base = $user->role === 'admin' ? '/admin' : '/client'; @endphp
<section>
<h1>আমার প্রোফাইল</h1>
@if($errors->any())<div class="alert error"><b>সেভ হয়নি:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<div class="profile-grid">
<form method="post" action="{{ $base }}/profile" enctype="multipart/form-data" class="card profile-card">@csrf
<div class="profile-head">
<div class="profile-photo" id="photoPreview">
@if($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="" onerror="this.remove()">
@else<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>@endif
</div>
<div><h2>{{ $user->name }}</h2><p>{{ $user->email }} · {{ $user->role === 'admin' ? 'সুপার অ্যাডমিন' : 'ক্লায়েন্ট' }}</p></div>
</div>
<label>প্রোফাইল ছবি <small>JPG, PNG বা WebP — সর্বোচ্চ ২ MB, নিজে থেকে বর্গাকার (square) হয়ে যাবে</small>
<input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp"></label>
<label>নাম *<input name="name" required maxlength="120" value="{{ old('name', $user->name) }}"></label>
<label>মোবাইল নম্বর<input name="phone" maxlength="30" value="{{ old('phone', $user->phone) }}" placeholder="01XXXXXXXXX"></label>
<label>ইমেইল <small>লগইনের ইমেইল বদলানো যাবে না</small>
<input value="{{ $user->email }}" disabled></label>
<div class="profile-actions">
<button class="btn" type="submit">প্রোফাইল সেভ করুন</button>
@if($user->avatarUrl())<button class="btn ghost" type="submit" form="removePhotoForm">ছবি মুছুন</button>@endif
</div>
</form>

<form method="post" action="{{ $base }}/profile/password" class="card profile-card" id="password">@csrf
<div class="profile-head"><span class="settings-ico track">🔐</span>
<div><h2>পাসওয়ার্ড বদলান</h2><p>বর্তমান পাসওয়ার্ড দিয়ে নতুন পাসওয়ার্ড বসান। ভুলে গেলে লগআউট করে “পাসওয়ার্ড ভুলে গেছেন?” থেকে ইমেইলে রিসেট করুন।</p></div></div>
@include('auth._password-field', ['label' => 'বর্তমান পাসওয়ার্ড *', 'name' => 'current_password', 'autocomplete' => 'current-password', 'placeholder' => 'বর্তমান পাসওয়ার্ড দিন'])
@include('auth._password-field', ['label' => 'নতুন পাসওয়ার্ড * (কমপক্ষে ৮ অক্ষর)', 'name' => 'password', 'autocomplete' => 'new-password', 'placeholder' => 'নতুন পাসওয়ার্ড দিন'])
@include('auth._password-field', ['label' => 'নতুন পাসওয়ার্ড আবার *', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'placeholder' => 'আবার একই পাসওয়ার্ড দিন'])
<div class="profile-actions"><button class="btn" type="submit">পাসওয়ার্ড বদলান</button></div>
</form>
</div>
@if($user->avatarUrl())<form id="removePhotoForm" method="post" action="{{ $base }}/profile/photo/remove" onsubmit="return confirm('প্রোফাইল ছবি মুছে ফেলবেন?')">@csrf</form>@endif
</section>
@include('auth._eye-script')
<script>
document.getElementById('photoInput').addEventListener('change',function(){
  if(!this.files[0])return;
  var url=URL.createObjectURL(this.files[0]);
  document.getElementById('photoPreview').innerHTML='<img src="'+url+'" alt="Preview">';
});
</script>
@endsection
