@extends('admin.layout')
@section('title','রিলিজ এডিট — ShayanPOS')
@section('admin')
<h1>রিলিজ এডিট — v{{ $release->version }}</h1>
@if($errors->any())<div class="alert error"><b>সেভ হয়নি:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="card settings-card">
<form method="post" action="/admin/releases/{{ $release->id }}">@csrf
@include('admin._release_form')
<div class="settings-actions">
<button class="btn" type="submit">সেভ করুন</button>
<a class="btn ghost" href="/admin/releases">← সব রিলিজ</a>
</div>
</form>
</section>
@endsection
