@extends('admin.layout')
@section('title','আপডেট / রিলিজ — ShayanPOS')
@section('admin')
<h1>আপডেট / রিলিজ</h1>
<p>এখানে নতুন ভার্সন প্রকাশ করলেই ক্লায়েন্ট সফটওয়্যার আপডেট চেক করে নোটিস পাবে। আপডেট চেক API: <code>GET /api/updates/check?product=pos&amp;version=1.0.0&amp;domain=shop.com&amp;license_key=SHP-...</code></p>
@if($errors->any())<div class="alert error"><b>সেভ হয়নি:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<section class="card settings-card">
<div class="settings-head"><span class="settings-ico seo">🚀</span><div>
<h2>নতুন রিলিজ প্রকাশ করুন</h2><p>ভার্সন, changelog আর zip ডাউনলোড লিংক দিন — প্রকাশ করলেই সব ক্লায়েন্টের কাছে পৌঁছে যাবে।</p></div></div>
<form method="post" action="/admin/releases">@csrf
@include('admin._release_form')
<div class="settings-actions"><button class="btn" type="submit">🚀 রিলিজ প্রকাশ করুন</button></div>
</form>
</section>

<h2>প্রকাশিত রিলিজ</h2>
<div class="tablewrap"><table><tr><th>ভার্সন</th><th>প্রোডাক্ট</th><th>তারিখ</th><th>Changelog</th><th>ডাউনলোড</th><th>অ্যাকশন</th></tr>
@forelse($releases as $r)
<tr>
<td><b>v{{ $r->version }}</b>@if($r->mandatory)<br><span class="pill mandatory">বাধ্যতামূলক</span>@endif</td>
<td>{{ $r->productLabel() }}</td>
<td>{{ $r->released_at?->format('d M Y') ?? '—' }}</td>
<td style="white-space:normal;min-width:220px">{{ \Illuminate\Support\Str::limit($r->notes, 160) ?: '—' }}</td>
<td>@if($r->download_url)<a href="{{ $r->download_url }}" target="_blank" rel="noopener">{{ $r->file_name ?: 'zip ডাউনলোড' }}</a>@if($r->file_size)<br><small>{{ number_format($r->file_size / 1048576, 2) }} MB</small>@endif @else — @endif</td>
<td><div class="lic-actions">
<a class="btn small ghost" href="/admin/releases/{{ $r->id }}/edit">✏️ এডিট</a>
<form method="post" action="/admin/releases/{{ $r->id }}/delete" onsubmit="return confirm('v{{ $r->version }} রিলিজটি মুছে ফেলবেন? ক্লায়েন্টরা আর এই আপডেট দেখবে না।')">@csrf
<button class="btn small danger">🗑 মুছুন</button></form>
</div></td></tr>
@empty<tr><td colspan="6">এখনো কোনো রিলিজ প্রকাশ হয়নি। উপরের ফর্ম থেকে প্রথম রিলিজ প্রকাশ করুন।</td></tr>@endforelse
</table></div>{{ $releases->links() }}
@endsection
